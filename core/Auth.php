<?php
/**
 * Authentication & Authorization Service — feito.
 * Gestão de sessões seguras, RBAC, 2FA (TOTP), rate limiting por IP com
 * atraso progressivo, expiração por inatividade e alerta de login por e-mail.
 */
require_once __DIR__ . '/Database.php';
require_once __DIR__ . '/Logger.php';
require_once __DIR__ . '/Env.php';
require_once __DIR__ . '/Security.php';
require_once __DIR__ . '/Csrf.php';
require_once __DIR__ . '/Totp.php';
require_once __DIR__ . '/Mailer.php';

class Auth {
    // Hash bcrypt válido usado apenas para equalizar o tempo quando o e-mail não existe
    private const DUMMY_HASH = '$2y$10$usesomesillystringfore7hnbRJHxXVLeakoG8K30oukPsA.ztMG';
    private static ?string $lastExpiryReason = null;

    private static function startSession(): void {
        Security::startSecureSession();
    }

    public static function attempt(string $email, string $password): array {
        self::startSession();
        $db = Database::getInstance();
        $ip = self::getClientIp();

        // 1. Verifica bloqueio e atraso progressivo por IP (não bloqueia por e-mail para evitar auto-DoS)
        $throttle = self::checkThrottle($db, $ip);
        if ($throttle['blocked']) {
            Logger::log('LOGIN_BLOCKED', 'admin', null, "Tentativa bloqueada por excesso de falhas no IP {$ip} ({$email})");
            return [
                'success' => false,
                'message' => $throttle['message']
            ];
        }

        // 2. Busca o usuário ativo
        $stmt = $db->prepare("SELECT * FROM admins WHERE LOWER(email) = LOWER(?) AND status = 'ATIVO' LIMIT 1");
        $stmt->execute([$email]);
        $admin = $stmt->fetch();

        // 3. Validação de senha (tempo constante mesmo quando o e-mail não existe)
        $hashToVerify = $admin ? (string)$admin['password_hash'] : self::DUMMY_HASH;
        $validPassword = password_verify($password, $hashToVerify);

        if (!$admin || !$validPassword) {
            self::recordFailedAttempt($db, $ip, $email);
            Logger::log('LOGIN_FAILED', 'admin', null, "Tentativa de login falha para: {$email}");
            self::checkDistributedBruteForce($db, $email);

            return [
                'success' => false,
                'message' => 'Credenciais incorretas ou usuário inativo.'
            ];
        }

        // Limpa tentativas falhas deste IP após senha correta
        self::clearAttempts($db, $ip);

        // 4. Se a conta tiver 2FA ativo, cria estado pendente sem liberar a sessão ainda
        if (!empty($admin['totp_enabled']) && !empty($admin['totp_secret'])) {
            session_regenerate_id(true);
            Csrf::rotateToken();
            unset($_SESSION['admin_user']);
            $_SESSION['admin_2fa_pending'] = [
                'id' => (int)$admin['id'],
                'email' => (string)$admin['email'],
                'name' => (string)$admin['name'],
                'expires_at' => time() + 300,
                'attempts' => 0,
            ];
            Logger::log('LOGIN_2FA_REQUIRED', 'admin', (int)$admin['id'], "Aguardando código 2FA para: {$admin['email']}", (int)$admin['id']);

            return [
                'success' => true,
                'requires_2fa' => true,
            ];
        }

        // 5. Completa o login
        self::completeLogin($db, $admin, false);

        return [
            'success' => true,
            'requires_2fa' => false,
            'must_change_password' => !empty($admin['must_change_password']),
        ];
    }

    public static function hasPendingTwoFactor(): bool {
        self::startSession();
        if (empty($_SESSION['admin_2fa_pending']['id'])) {
            return false;
        }
        if (time() > (int)($_SESSION['admin_2fa_pending']['expires_at'] ?? 0)) {
            unset($_SESSION['admin_2fa_pending']);
            return false;
        }
        return true;
    }

    public static function pendingTwoFactorEmail(): string {
        self::startSession();
        return (string)($_SESSION['admin_2fa_pending']['email'] ?? '');
    }

    public static function cancelTwoFactor(): void {
        self::startSession();
        unset($_SESSION['admin_2fa_pending']);
        Csrf::rotateToken();
    }

    public static function verifyTwoFactor(string $code): array {
        self::startSession();
        if (!self::hasPendingTwoFactor()) {
            return [
                'success' => false,
                'expired' => true,
                'message' => 'A verificação em duas etapas expirou. Faça login novamente.'
            ];
        }

        $pending = $_SESSION['admin_2fa_pending'];
        $adminId = (int)$pending['id'];
        $db = Database::getInstance();

        $stmt = $db->prepare("SELECT * FROM admins WHERE id = ? AND status = 'ATIVO' LIMIT 1");
        $stmt->execute([$adminId]);
        $admin = $stmt->fetch();

        if (!$admin || empty($admin['totp_enabled']) || empty($admin['totp_secret'])) {
            unset($_SESSION['admin_2fa_pending']);
            return [
                'success' => false,
                'expired' => true,
                'message' => 'Sessão de verificação inválida. Faça login novamente.'
            ];
        }

        $code = trim($code);
        $lastStep = isset($admin['totp_last_step']) && $admin['totp_last_step'] !== null
            ? (int)$admin['totp_last_step']
            : null;

        // Tenta código TOTP de 6 dígitos
        $matchedStep = Totp::verify((string)$admin['totp_secret'], $code, $lastStep);
        if ($matchedStep !== null) {
            $up = $db->prepare("UPDATE admins SET totp_last_step = ? WHERE id = ?");
            $up->execute([$matchedStep, $adminId]);

            unset($_SESSION['admin_2fa_pending']);
            self::completeLogin($db, $admin, true);
            return [
                'success' => true,
                'must_change_password' => !empty($admin['must_change_password']),
            ];
        }

        // Tenta código de recuperação de uso único
        $storedHashes = json_decode((string)($admin['totp_recovery_codes'] ?? '[]'), true);
        if (is_array($storedHashes) && !empty($storedHashes)) {
            $remaining = Totp::consumeRecoveryCode($code, $storedHashes);
            if ($remaining !== null) {
                $up = $db->prepare("UPDATE admins SET totp_recovery_codes = ?, updated_at = CURRENT_TIMESTAMP WHERE id = ?");
                $up->execute([json_encode($remaining), $adminId]);

                Logger::log('2FA_RECOVERY_USED', 'admin', $adminId, "Código de recuperação 2FA utilizado (" . count($remaining) . " restantes)", $adminId);
                unset($_SESSION['admin_2fa_pending']);
                self::completeLogin($db, $admin, true);
                return [
                    'success' => true,
                    'used_recovery' => true,
                    'must_change_password' => !empty($admin['must_change_password']),
                ];
            }
        }

        // Código inválido
        $_SESSION['admin_2fa_pending']['attempts'] = (int)($pending['attempts'] ?? 0) + 1;
        self::recordFailedAttempt($db, self::getClientIp(), (string)$admin['email']);
        Logger::log('LOGIN_2FA_FAILED', 'admin', $adminId, "Código 2FA inválido para: {$admin['email']}", $adminId);

        if ($_SESSION['admin_2fa_pending']['attempts'] >= 5) {
            unset($_SESSION['admin_2fa_pending']);
            return [
                'success' => false,
                'expired' => true,
                'message' => 'Muitas tentativas inválidas de código 2FA. Faça login novamente.'
            ];
        }

        return [
            'success' => false,
            'expired' => false,
            'message' => 'Código inválido ou expirado. Tente novamente ou use um código de recuperação.'
        ];
    }

    private static function completeLogin(PDO $db, array $admin, bool $used2fa): void {
        // Regenera ID de sessão e token CSRF para prevenir session/CSRF fixation
        session_regenerate_id(true);
        Csrf::rotateToken();

        $now = time();
        $update = $db->prepare("UPDATE admins SET last_login_at = CURRENT_TIMESTAMP WHERE id = ?");
        $update->execute([(int)$admin['id']]);

        $_SESSION['admin_user'] = [
            'id' => (int)$admin['id'],
            'name' => (string)$admin['name'],
            'email' => (string)$admin['email'],
            'role' => (string)$admin['role'],
            'must_change_password' => !empty($admin['must_change_password']),
            'totp_enabled' => !empty($admin['totp_enabled']),
            'logged_at' => $now,
            'last_activity_at' => $now,
            'last_verified_at' => $now,
        ];

        $method = $used2fa ? ' (com 2FA)' : '';
        Logger::log('LOGIN_SUCCESS', 'admin', (int)$admin['id'], "Login bem-sucedido para: {$admin['email']}{$method}", (int)$admin['id']);

        try {
            $ua = (string)($_SERVER['HTTP_USER_AGENT'] ?? 'Desconhecido');
            Mailer::notifyAdminLogin($admin, self::getClientIp(), $ua, $used2fa);
        } catch (Exception $e) {
            error_log("Login alert email failed: " . $e->getMessage());
        }
    }

    public static function check(): bool {
        self::startSession();
        self::$lastExpiryReason = null;

        if (empty($_SESSION['admin_user']['id'])) {
            return false;
        }

        $now = time();

        // 1. Verifica expiração absoluta da sessão (padrão 6 horas)
        $maxLifetime = max(1, (int)Env::get('SESSION_LIFETIME_HOURS', 6)) * 3600;
        if (isset($_SESSION['admin_user']['logged_at']) && ($now - (int)$_SESSION['admin_user']['logged_at'] > $maxLifetime)) {
            self::$lastExpiryReason = 'expired';
            self::logout('SESSION_EXPIRED');
            return false;
        }

        // 2. Verifica expiração por inatividade (padrão 30 minutos)
        $idleTimeout = max(1, (int)Env::get('SESSION_IDLE_MINUTES', 30)) * 60;
        $lastActivity = (int)($_SESSION['admin_user']['last_activity_at'] ?? $_SESSION['admin_user']['logged_at'] ?? $now);
        if ($now - $lastActivity > $idleTimeout) {
            self::$lastExpiryReason = 'idle';
            self::logout('SESSION_IDLE_TIMEOUT');
            return false;
        }

        // 3. Revalida status ativo, papel (RBAC) e flags de segurança no banco para revogação imediata
        try {
            $db = Database::getInstance();
            $stmt = $db->prepare("SELECT id, name, email, role, status, must_change_password, totp_enabled FROM admins WHERE id = ? LIMIT 1");
            $stmt->execute([(int)$_SESSION['admin_user']['id']]);
            $freshAdmin = $stmt->fetch();

            if (!$freshAdmin || $freshAdmin['status'] !== 'ATIVO') {
                self::logout('SESSION_REVOKED');
                return false;
            }

            $_SESSION['admin_user']['name'] = $freshAdmin['name'];
            $_SESSION['admin_user']['email'] = $freshAdmin['email'];
            $_SESSION['admin_user']['role'] = $freshAdmin['role'];
            $_SESSION['admin_user']['must_change_password'] = !empty($freshAdmin['must_change_password']);
            $_SESSION['admin_user']['totp_enabled'] = !empty($freshAdmin['totp_enabled']);
            $_SESSION['admin_user']['last_activity_at'] = $now;
            $_SESSION['admin_user']['last_verified_at'] = $now;
        } catch (Exception $e) {
            error_log("Session revalidation failed: " . $e->getMessage());
            return false;
        }

        return true;
    }

    public static function user(): ?array {
        if (!self::check()) {
            return null;
        }
        return $_SESSION['admin_user'];
    }

    public static function id(): ?int {
        return $_SESSION['admin_user']['id'] ?? null;
    }

    public static function role(): ?string {
        return $_SESSION['admin_user']['role'] ?? null;
    }

    public static function isSuperAdmin(): bool {
        return self::role() === 'SUPER_ADMIN';
    }

    public static function mustChangePassword(): bool {
        return !empty($_SESSION['admin_user']['must_change_password']);
    }

    public static function requireLogin(bool $allowPasswordChangePage = false): void {
        if (!self::check()) {
            if (self::isAjax()) {
                http_response_code(401);
                header('Content-Type: application/json; charset=utf-8');
                $msg = self::$lastExpiryReason === 'idle'
                    ? 'Sessão encerrada por inatividade. Faça login novamente.'
                    : 'Sessão expirada. Faça login novamente.';
                echo json_encode(['success' => false, 'message' => $msg]);
                exit;
            }
            $query = self::$lastExpiryReason ? ('?reason=' . urlencode(self::$lastExpiryReason)) : '';
            header('Location: /admin/login' . $query);
            exit;
        }

        if (!$allowPasswordChangePage && self::mustChangePassword()) {
            if (self::isAjax()) {
                http_response_code(403);
                header('Content-Type: application/json; charset=utf-8');
                echo json_encode(['success' => false, 'message' => 'É necessário alterar sua senha inicial antes de continuar.']);
                exit;
            }
            header('Location: /admin/alterar-senha');
            exit;
        }
    }

    public static function requireRole(string ...$roles): void {
        self::requireLogin();
        $userRole = self::role();

        if (!in_array($userRole, $roles, true)) {
            if (self::isAjax()) {
                http_response_code(403);
                header('Content-Type: application/json; charset=utf-8');
                echo json_encode(['success' => false, 'message' => 'Acesso não autorizado para seu nível de usuário.']);
                exit;
            }
            http_response_code(403);
            require_once __DIR__ . '/../admin/views/403.php';
            exit;
        }
    }

    public static function logout(string $reason = 'LOGOUT'): void {
        self::startSession();
        if (isset($_SESSION['admin_user']['id'])) {
            $desc = match ($reason) {
                'SESSION_IDLE_TIMEOUT' => 'Sessão encerrada por inatividade',
                'SESSION_EXPIRED'      => 'Sessão encerrada por tempo máximo',
                'SESSION_REVOKED'      => 'Sessão revogada (conta inativa)',
                default                => 'Logout efetuado',
            };
            Logger::log($reason, 'admin', (int)$_SESSION['admin_user']['id'], $desc, (int)$_SESSION['admin_user']['id']);
        }

        $_SESSION = [];

        if (ini_get("session.use_cookies")) {
            $params = session_get_cookie_params();
            if (!headers_sent()) {
                setcookie(session_name(), '', [
                    'expires' => time() - 42000,
                    'path' => $params['path'],
                    'domain' => $params['domain'],
                    'secure' => $params['secure'],
                    'httponly' => $params['httponly'],
                    'samesite' => $params['samesite'] ?? 'Strict'
                ]);
                header('Clear-Site-Data: "cookies", "storage"');
            }
        }

        session_destroy();
    }

    /**
     * Rate limiting por IP com atraso progressivo (3ª falha = 15s, 4ª = 45s, 5ª+ = bloqueio completo).
     * Não bloqueia por e-mail, impedindo que terceiros tranquem o administrador fora do painel.
     */
    private static function checkThrottle(PDO $db, string $ip): array {
        $windowMinutes = max(1, (int)Env::get('LOGIN_LOCKOUT_MINUTES', 15));
        $maxAttempts = max(3, (int)Env::get('LOGIN_MAX_ATTEMPTS', 5));

        $stmt = $db->prepare("
            SELECT COUNT(*) AS total, MAX(attempted_at) AS last_attempt
            FROM login_attempts
            WHERE ip_address = ?
              AND email NOT LIKE 'rate:%'
              AND attempted_at > datetime('now', '-' || ? || ' minutes')
        ");
        $stmt->execute([$ip, $windowMinutes]);
        $row = $stmt->fetch();

        $attempts = (int)($row['total'] ?? 0);
        if ($attempts >= $maxAttempts) {
            return [
                'blocked' => true,
                'message' => "Muitas tentativas inválidas deste endereço. Aguarde {$windowMinutes} minuto(s) para tentar novamente."
            ];
        }

        if ($attempts >= 3 && !empty($row['last_attempt'])) {
            $cooldownSeconds = ($attempts === 3) ? 15 : 45;
            $lastTs = strtotime($row['last_attempt'] . ' UTC');
            if ($lastTs !== false) {
                $wait = ($lastTs + $cooldownSeconds) - time();
                if ($wait > 0) {
                    return [
                        'blocked' => true,
                        'message' => "Aguarde {$wait} segundo(s) antes de tentar novamente."
                    ];
                }
            }
        }

        return ['blocked' => false, 'message' => ''];
    }

    /**
     * Registra alerta de auditoria caso um e-mail receba muitas falhas distribuídas em vários IPs,
     * sem bloquear o acesso legítimo do administrador.
     */
    private static function checkDistributedBruteForce(PDO $db, string $email): void {
        try {
            $stmt = $db->prepare("
                SELECT COUNT(*) FROM login_attempts
                WHERE LOWER(email) = LOWER(?)
                  AND attempted_at > datetime('now', '-15 minutes')
            ");
            $stmt->execute([$email]);
            $count = (int)$stmt->fetchColumn();
            if ($count === 15 || ($count > 15 && $count % 25 === 0)) {
                Logger::log('LOGIN_BRUTE_FORCE_ALERT', 'admin', null, "Volume incomum de falhas ({$count} em 15 min) para o e-mail: {$email}");
            }
        } catch (Exception $e) {
            // Silencia para não impactar o fluxo de login
        }
    }

    private static function recordFailedAttempt(PDO $db, string $ip, string $email): void {
        $stmt = $db->prepare("INSERT INTO login_attempts (ip_address, email) VALUES (?, ?)");
        $stmt->execute([$ip, strtolower($email)]);
    }

    private static function clearAttempts(PDO $db, string $ip): void {
        $stmt = $db->prepare("DELETE FROM login_attempts WHERE ip_address = ? AND email NOT LIKE 'rate:%'");
        $stmt->execute([$ip]);
    }

    private static function getClientIp(): string {
        return Security::getClientIp();
    }

    private static function isAjax(): bool {
        return (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest') ||
               (isset($_SERVER['HTTP_ACCEPT']) && str_contains($_SERVER['HTTP_ACCEPT'], 'application/json'));
    }
}
