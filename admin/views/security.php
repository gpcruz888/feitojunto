<?php
$adminTitle = 'Minha Segurança';

require_once dirname(__DIR__, 2) . '/core/Database.php';
require_once dirname(__DIR__, 2) . '/core/Helpers.php';
require_once dirname(__DIR__, 2) . '/core/Auth.php';
require_once dirname(__DIR__, 2) . '/core/Csrf.php';
require_once dirname(__DIR__, 2) . '/core/Logger.php';
require_once dirname(__DIR__, 2) . '/core/Totp.php';
require_once dirname(__DIR__, 2) . '/core/QrCode.php';

Auth::requireLogin();

$db = Database::getInstance();
$userId = (int)Auth::id();

$stmt = $db->prepare("SELECT id, name, email, password_hash, totp_enabled, totp_secret, totp_recovery_codes, last_login_at FROM admins WHERE id = ? LIMIT 1");
$stmt->execute([$userId]);
$me = $stmt->fetch();

if (!$me) {
    Auth::logout();
    header('Location: /admin/login');
    exit;
}

$message = '';
$messageType = '';
$freshRecoveryCodes = null;

if (isset($_GET['password_updated'])) {
    $message = 'Senha atualizada com sucesso!';
    $messageType = 'success';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!Csrf::validate()) {
        $message = 'Sessão do formulário expirada. Recarregue a página.';
        $messageType = 'error';
    } else {
        $action = (string)($_POST['action'] ?? '');

        if ($action === 'enable_2fa') {
            $pendingSecret = (string)($_SESSION['totp_setup_secret'] ?? '');
            $currentPassword = (string)($_POST['current_password'] ?? '');
            $code = trim((string)($_POST['totp_code'] ?? ''));

            if ($pendingSecret === '') {
                $message = 'A chave de configuração expirou. Recarregue a página e tente novamente.';
                $messageType = 'error';
            } elseif (!password_verify($currentPassword, (string)$me['password_hash'])) {
                $message = 'Senha atual incorreta.';
                $messageType = 'error';
            } elseif (($matchedStep = Totp::verify($pendingSecret, $code)) === null) {
                $message = 'Código de 6 dígitos inválido. Confira o horário do celular e tente novamente.';
                $messageType = 'error';
            } else {
                $recoveryCodes = Totp::generateRecoveryCodes(8);
                $hashes = array_map([Totp::class, 'hashRecoveryCode'], $recoveryCodes);

                $up = $db->prepare("
                    UPDATE admins
                    SET totp_secret = ?, totp_enabled = 1, totp_last_step = ?, totp_recovery_codes = ?, updated_at = CURRENT_TIMESTAMP
                    WHERE id = ?
                ");
                $up->execute([$pendingSecret, $matchedStep, json_encode($hashes), $userId]);

                unset($_SESSION['totp_setup_secret']);
                $_SESSION['admin_user']['totp_enabled'] = true;
                Csrf::rotateToken();

                $me['totp_enabled'] = 1;
                $me['totp_secret'] = $pendingSecret;
                $me['totp_recovery_codes'] = json_encode($hashes);
                $freshRecoveryCodes = $recoveryCodes;

                Logger::log('2FA_ENABLED', 'admin', $userId, 'Verificação em duas etapas (2FA) ativada', $userId);
                $message = 'Verificação em duas etapas (2FA) ativada! Guarde seus códigos de recuperação abaixo em um local seguro.';
                $messageType = 'success';
            }
        } elseif ($action === 'regenerate_recovery') {
            $currentPassword = (string)($_POST['current_password'] ?? '');
            $code = trim((string)($_POST['totp_code'] ?? ''));

            if (empty($me['totp_enabled']) || empty($me['totp_secret'])) {
                $message = 'Ative o 2FA antes de gerar novos códigos de recuperação.';
                $messageType = 'error';
            } elseif (!password_verify($currentPassword, (string)$me['password_hash'])) {
                $message = 'Senha atual incorreta.';
                $messageType = 'error';
            } elseif (($matchedStep = Totp::verify((string)$me['totp_secret'], $code)) === null) {
                $message = 'Código 2FA inválido.';
                $messageType = 'error';
            } else {
                $recoveryCodes = Totp::generateRecoveryCodes(8);
                $hashes = array_map([Totp::class, 'hashRecoveryCode'], $recoveryCodes);

                $up = $db->prepare("
                    UPDATE admins
                    SET totp_recovery_codes = ?, totp_last_step = ?, updated_at = CURRENT_TIMESTAMP
                    WHERE id = ?
                ");
                $up->execute([json_encode($hashes), $matchedStep, $userId]);

                $me['totp_recovery_codes'] = json_encode($hashes);
                $freshRecoveryCodes = $recoveryCodes;
                Csrf::rotateToken();

                Logger::log('2FA_RECOVERY_REGENERATED', 'admin', $userId, 'Novos códigos de recuperação 2FA gerados', $userId);
                $message = 'Novos códigos de recuperação gerados. Os códigos anteriores foram invalidados.';
                $messageType = 'success';
            }
        } elseif ($action === 'disable_2fa') {
            $currentPassword = (string)($_POST['current_password'] ?? '');
            $code = trim((string)($_POST['totp_code'] ?? ''));

            if (empty($me['totp_enabled']) || empty($me['totp_secret'])) {
                $message = 'O 2FA já está desativado nesta conta.';
                $messageType = 'error';
            } elseif (!password_verify($currentPassword, (string)$me['password_hash'])) {
                $message = 'Senha atual incorreta.';
                $messageType = 'error';
            } elseif (Totp::verify((string)$me['totp_secret'], $code) === null) {
                $message = 'Código 2FA inválido.';
                $messageType = 'error';
            } else {
                $up = $db->prepare("
                    UPDATE admins
                    SET totp_secret = NULL, totp_enabled = 0, totp_last_step = NULL, totp_recovery_codes = NULL, updated_at = CURRENT_TIMESTAMP
                    WHERE id = ?
                ");
                $up->execute([$userId]);

                $_SESSION['admin_user']['totp_enabled'] = false;
                $me['totp_enabled'] = 0;
                $me['totp_secret'] = null;
                $me['totp_recovery_codes'] = null;
                Csrf::rotateToken();

                Logger::log('2FA_DISABLED', 'admin', $userId, 'Verificação em duas etapas (2FA) desativada pelo usuário', $userId);
                $message = 'Verificação em duas etapas desativada.';
                $messageType = 'success';
            }
        }
    }
}

$is2faEnabled = !empty($me['totp_enabled']) && !empty($me['totp_secret']);
$remainingRecoveryCount = 0;
if ($is2faEnabled) {
    $decoded = json_decode((string)($me['totp_recovery_codes'] ?? '[]'), true);
    if (is_array($decoded)) {
        $remainingRecoveryCount = count($decoded);
    }
}

$setupSecret = '';
$setupQrSvg = '';
if (!$is2faEnabled) {
    if (empty($_SESSION['totp_setup_secret'])) {
        $_SESSION['totp_setup_secret'] = Totp::generateSecret();
    }
    $setupSecret = (string)$_SESSION['totp_setup_secret'];
    $uri = Totp::provisioningUri($setupSecret, (string)$me['email'], 'feito.');
    $setupQrSvg = QrCode::svg($uri, 5, '#090909', '#ffffff');
}

require_once __DIR__ . '/layout/header.php';
?>

<?php if (!empty($message)): ?>
  <div class="admin-alert admin-alert--<?= Helpers::e($messageType); ?>" style="margin-bottom: 24px;">
    <span><?= Helpers::e($message); ?></span>
  </div>
<?php endif; ?>

<?php if (is_array($freshRecoveryCodes)): ?>
  <div class="admin-card" style="padding: 28px; margin-bottom: 24px; border-color: rgba(171, 236, 0, 0.4);">
    <h3 class="admin-card__title" style="margin-bottom: 8px;">Códigos de Recuperação (Uso Único)</h3>
    <p style="font-size: 13px; color: var(--text-white-60); margin-bottom: 16px;">
      Salve estes códigos agora (por exemplo, no seu gerenciador de senhas). Eles <strong>não serão exibidos novamente</strong> e permitem entrar caso você perca o celular.
    </p>
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(140px, 1fr)); gap: 10px; font-family: monospace; font-size: 14px;">
      <?php foreach ($freshRecoveryCodes as $rc): ?>
        <div style="background: rgba(255,255,255,0.05); border: 1px solid var(--hairline); border-radius: 8px; padding: 10px 12px; text-align: center; letter-spacing: 0.08em; color: var(--accent);">
          <?= Helpers::e($rc); ?>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
<?php endif; ?>

<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(320px, 1fr)); gap: 24px;">
  <!-- Card 2FA -->
  <div class="admin-card" style="padding: 28px;">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 14px;">
      <h3 class="admin-card__title" style="margin: 0;">Verificação em Duas Etapas (2FA)</h3>
      <?php if ($is2faEnabled): ?>
        <span class="admin-badge" style="background: rgba(34, 197, 94, 0.15); color: #4ade80; border: 1px solid rgba(34, 197, 94, 0.3);">Ativo</span>
      <?php else: ?>
        <span class="admin-badge" style="background: rgba(245, 158, 11, 0.15); color: #fbbf24; border: 1px solid rgba(245, 158, 11, 0.3);">Desativado</span>
      <?php endif; ?>
    </div>

    <?php if (!$is2faEnabled): ?>
      <p style="font-size: 13px; color: var(--text-white-60); line-height: 1.6; margin-bottom: 20px;">
        Escaneie o QR Code abaixo com o Google Authenticator, Authy, 1Password ou Microsoft Authenticator e digite o código gerado para ativar.
      </p>

      <div style="display: flex; flex-direction: column; align-items: center; gap: 12px; margin-bottom: 20px;">
        <div style="background: #ffffff; padding: 12px; border-radius: 12px; display: inline-flex;">
          <?= $setupQrSvg; ?>
        </div>
        <div style="font-size: 12px; color: var(--text-white-40); text-align: center;">
          Ou digite a chave manualmente:<br>
          <code style="display: inline-block; margin-top: 6px; padding: 6px 10px; background: rgba(255,255,255,0.06); border-radius: 6px; color: var(--text-white); letter-spacing: 0.08em; font-size: 13px;"><?= Helpers::e(Totp::formatSecret($setupSecret)); ?></code>
        </div>
      </div>

      <form method="POST" class="admin-form">
        <?= Csrf::input(); ?>
        <input type="hidden" name="action" value="enable_2fa">

        <div>
          <label class="admin-label" for="enable_password">Sua senha atual</label>
          <input type="password" id="enable_password" name="current_password" class="admin-input" required autocomplete="current-password">
        </div>

        <div>
          <label class="admin-label" for="enable_totp">Código de 6 dígitos do aplicativo</label>
          <input type="text" id="enable_totp" name="totp_code" class="admin-input" placeholder="000000" inputmode="numeric" maxlength="10" required>
        </div>

        <button type="submit" class="btn btn-primary" style="width: 100%; justify-content: center;">
          Ativar Verificação em Duas Etapas
        </button>
      </form>
    <?php else: ?>
      <p style="font-size: 13px; color: var(--text-white-60); line-height: 1.6; margin-bottom: 16px;">
        Sua conta está protegida por aplicativo autenticador. Você possui <strong><?= $remainingRecoveryCount; ?></strong> código(s) de recuperação restante(s).
      </p>

      <details style="margin-bottom: 16px; border: 1px solid var(--hairline); border-radius: 10px; padding: 14px;">
        <summary style="cursor: pointer; font-size: 13px; font-weight: 600; color: var(--text-white);">Gerar novos códigos de recuperação</summary>
        <form method="POST" class="admin-form" style="margin-top: 14px;">
          <?= Csrf::input(); ?>
          <input type="hidden" name="action" value="regenerate_recovery">
          <div>
            <label class="admin-label" for="regen_password">Senha atual</label>
            <input type="password" id="regen_password" name="current_password" class="admin-input" required>
          </div>
          <div>
            <label class="admin-label" for="regen_totp">Código 2FA atual</label>
            <input type="text" id="regen_totp" name="totp_code" class="admin-input" placeholder="000000" inputmode="numeric" required>
          </div>
          <button type="submit" class="btn btn--glass" style="width: 100%; justify-content: center;">Regenerar Códigos</button>
        </form>
      </details>

      <details style="border: 1px solid rgba(239, 68, 68, 0.25); border-radius: 10px; padding: 14px;">
        <summary style="cursor: pointer; font-size: 13px; font-weight: 600; color: #f87171;">Desativar verificação em duas etapas</summary>
        <form method="POST" class="admin-form" style="margin-top: 14px;">
          <?= Csrf::input(); ?>
          <input type="hidden" name="action" value="disable_2fa">
          <div>
            <label class="admin-label" for="disable_password">Senha atual</label>
            <input type="password" id="disable_password" name="current_password" class="admin-input" required>
          </div>
          <div>
            <label class="admin-label" for="disable_totp">Código 2FA atual</label>
            <input type="text" id="disable_totp" name="totp_code" class="admin-input" placeholder="000000" inputmode="numeric" required>
          </div>
          <button type="submit" class="btn btn--glass" style="width: 100%; justify-content: center; color: #f87171; border-color: rgba(239,68,68,0.35);">Desativar 2FA</button>
        </form>
      </details>
    <?php endif; ?>
  </div>

  <!-- Card Senha e Sessão -->
  <div class="admin-card" style="padding: 28px; display: flex; flex-direction: column; justify-content: space-between; gap: 20px;">
    <div>
      <h3 class="admin-card__title" style="margin-bottom: 12px;">Senha e Sessão</h3>
      <p style="font-size: 13px; color: var(--text-white-60); line-height: 1.6; margin-bottom: 20px;">
        Mantenha uma senha exclusiva de pelo menos 12 caracteres. Por segurança, sua sessão é encerrada automaticamente após <?= (int)Env::get('SESSION_IDLE_MINUTES', 30); ?> minutos de inatividade e novos logins geram alerta por e-mail.
      </p>

      <div style="border-top: 1px solid var(--hairline); border-bottom: 1px solid var(--hairline); padding: 14px 0; font-size: 13px; color: var(--text-white-60); display: grid; gap: 8px;">
        <div><strong style="color: var(--text-white);">Conta:</strong> <?= Helpers::e($me['email']); ?></div>
        <div><strong style="color: var(--text-white);">Último login:</strong> <?= $me['last_login_at'] ? Helpers::formatDate($me['last_login_at']) : 'Agora'; ?></div>
        <div><strong style="color: var(--text-white);">Tempo de inatividade:</strong> <?= (int)Env::get('SESSION_IDLE_MINUTES', 30); ?> minutos</div>
      </div>
    </div>

    <div>
      <a href="/admin/alterar-senha" class="btn btn-primary" style="width: 100%; justify-content: center;">
        Alterar Minha Senha
      </a>
    </div>
  </div>
</div>

<?php require_once __DIR__ . '/layout/footer.php'; ?>
