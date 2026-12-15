<?php
require_once __DIR__ . '/../../core/Security.php';
Security::sendHeaders(true);

require_once __DIR__ . '/../../core/Database.php';
require_once __DIR__ . '/../../core/Auth.php';
require_once __DIR__ . '/../../core/Csrf.php';
require_once __DIR__ . '/../../core/Helpers.php';
require_once __DIR__ . '/../../core/Logger.php';

Auth::requireLogin(true);

$user = Auth::user();
$isMandatory = Auth::mustChangePassword();
$errorMessage = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!Csrf::validate()) {
        $errorMessage = 'Sessão do formulário expirada. Recarregue a página e tente novamente.';
    } else {
        $currentPass = (string)($_POST['current_password'] ?? '');
        $newPass = (string)($_POST['new_password'] ?? '');
        $confirmPass = (string)($_POST['confirm_password'] ?? '');

        $db = Database::getInstance();
        $stmt = $db->prepare("SELECT password_hash FROM admins WHERE id = ? LIMIT 1");
        $stmt->execute([(int)$user['id']]);
        $currentHash = (string)$stmt->fetchColumn();

        if (!password_verify($currentPass, $currentHash)) {
            $errorMessage = 'A senha atual informada está incorreta.';
        } elseif ($newPass === $currentPass) {
            $errorMessage = 'A nova senha deve ser diferente da senha atual.';
        } elseif (($policyError = Security::validateStrongPassword($newPass)) !== null) {
            $errorMessage = $policyError;
        } elseif ($newPass !== $confirmPass) {
            $errorMessage = 'A confirmação não coincide com a nova senha.';
        } else {
            $newHash = password_hash($newPass, PASSWORD_DEFAULT);
            $up = $db->prepare("
                UPDATE admins
                SET password_hash = ?, must_change_password = 0, updated_at = CURRENT_TIMESTAMP
                WHERE id = ?
            ");
            $up->execute([$newHash, (int)$user['id']]);

            $_SESSION['admin_user']['must_change_password'] = false;
            session_regenerate_id(true);
            Csrf::rotateToken();

            Logger::log('PASSWORD_CHANGED', 'admin', (int)$user['id'], 'Senha alterada pelo próprio administrador', (int)$user['id']);

            header('Location: /admin/seguranca?password_updated=1');
            exit;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="robots" content="noindex, nofollow">
  <title>Alterar Senha | feito.</title>

  <link rel="preconnect" href="https://api.fontshare.com">
  <link href="https://api.fontshare.com/v2/css?f[]=satoshi@900,700,600,500,400,300&display=swap" rel="stylesheet">

  <link rel="stylesheet" href="/css/variables.css?v=<?= time(); ?>">
  <link rel="stylesheet" href="/css/components/buttons.css?v=<?= time(); ?>">
  <link rel="stylesheet" href="/admin/assets/css/admin.css?v=<?= time(); ?>">
  <link rel="icon" type="image/png" href="/assets/favicon.png?v=4">
</head>
<body class="admin-login-body">

  <div class="admin-login-card">
    <div class="admin-login-logo">
      <a href="/">
        <img src="/assets/feitojunto logo/1.png" alt="feito.">
      </a>
    </div>

    <h2 class="admin-login-title">Defina sua Senha<span style="color: var(--accent);">.</span></h2>
    <p class="admin-login-desc">
      <?php if ($isMandatory): ?>
        Por segurança, troque a senha inicial antes de acessar o painel administrativo.
      <?php else: ?>
        Escolha uma senha pessoal forte para manter sua conta protegida.
      <?php endif; ?>
    </p>

    <?php if (!empty($errorMessage)): ?>
      <div class="admin-alert admin-alert--error">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
        <span><?= Helpers::e($errorMessage); ?></span>
      </div>
    <?php endif; ?>

    <form method="POST" action="/admin/alterar-senha" class="admin-form">
      <?= Csrf::input(); ?>

      <div>
        <label class="admin-label" for="current_password">Senha atual</label>
        <input type="password" id="current_password" name="current_password" class="admin-input" required autocomplete="current-password" autofocus>
      </div>

      <div>
        <label class="admin-label" for="new_password">Nova senha forte</label>
        <input type="password" id="new_password" name="new_password" class="admin-input" required minlength="12" maxlength="128" autocomplete="new-password">
        <div class="admin-input-hint">Mínimo de 12 caracteres, com maiúscula, minúscula, número e símbolo.</div>
      </div>

      <div>
        <label class="admin-label" for="confirm_password">Confirme a nova senha</label>
        <input type="password" id="confirm_password" name="confirm_password" class="admin-input" required minlength="12" maxlength="128" autocomplete="new-password">
      </div>

      <button type="submit" class="btn btn-primary" style="width: 100%; justify-content: center; margin-top: 8px;">
        Salvar Nova Senha
      </button>
    </form>

    <div style="margin-top: 24px; text-align: center; border-top: 1px solid var(--hairline); padding-top: 16px;">
      <?php if ($isMandatory): ?>
        <a href="/admin/logout" style="font-size: 12px; color: var(--text-white-40); text-decoration: none;">Sair da conta</a>
      <?php else: ?>
        <a href="/admin/seguranca" style="font-size: 12px; color: var(--text-white-40); text-decoration: none;">← Voltar para Minha Segurança</a>
      <?php endif; ?>
    </div>
  </div>

</body>
</html>
