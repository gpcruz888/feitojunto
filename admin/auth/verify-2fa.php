<?php
require_once __DIR__ . '/../../core/Security.php';
Security::sendHeaders(true);

require_once __DIR__ . '/../../core/Schema.php';
require_once __DIR__ . '/../../core/Auth.php';
require_once __DIR__ . '/../../core/Csrf.php';
require_once __DIR__ . '/../../core/Helpers.php';

try {
    Schema::up();
} catch (Exception $e) {
    error_log("Schema initialization in verify-2fa failed: " . $e->getMessage());
}

if (Auth::check()) {
    header('Location: /admin/dashboard');
    exit;
}

if (isset($_GET['cancel'])) {
    Auth::cancelTwoFactor();
    header('Location: /admin/login');
    exit;
}

if (!Auth::hasPendingTwoFactor()) {
    header('Location: /admin/login');
    exit;
}

$errorMessage = '';
$pendingEmail = Auth::pendingTwoFactorEmail();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!Csrf::validate()) {
        $errorMessage = 'Sessão do formulário expirada. Recarregue a página e tente novamente.';
    } else {
        $code = trim((string)($_POST['totp_code'] ?? ''));
        if ($code === '') {
            $errorMessage = 'Digite o código de 6 dígitos ou um código de recuperação.';
        } else {
            $result = Auth::verifyTwoFactor($code);
            if ($result['success']) {
                if (!empty($result['must_change_password'])) {
                    header('Location: /admin/alterar-senha');
                } else {
                    header('Location: /admin/dashboard');
                }
                exit;
            }
            if (!empty($result['expired'])) {
                header('Location: /admin/login?reason=2fa_expired');
                exit;
            }
            $errorMessage = $result['message'];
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
  <title>Verificação em Duas Etapas | feito.</title>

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

    <h2 class="admin-login-title">Verificação 2FA<span style="color: var(--accent);">.</span></h2>
    <p class="admin-login-desc">
      Abra seu app autenticador e digite o código de 6 dígitos para <strong><?= Helpers::e($pendingEmail); ?></strong> (ou informe um código de recuperação).
    </p>

    <?php if (!empty($errorMessage)): ?>
      <div class="admin-alert admin-alert--error">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
        <span><?= Helpers::e($errorMessage); ?></span>
      </div>
    <?php endif; ?>

    <form method="POST" action="/admin/verificar-2fa" class="admin-form">
      <?= Csrf::input(); ?>

      <div>
        <label class="admin-label" for="totp_code">Código de verificação</label>
        <input
          type="text"
          id="totp_code"
          name="totp_code"
          class="admin-input"
          placeholder="000000 ou xxxxx-xxxxx"
          autocomplete="one-time-code"
          inputmode="text"
          maxlength="20"
          required
          autofocus
          style="letter-spacing: 0.14em; font-size: 16px; text-align: center;"
        >
      </div>

      <button type="submit" class="btn btn-primary" style="width: 100%; justify-content: center; margin-top: 8px;">
        Confirmar Acesso
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3"/></svg>
      </button>
    </form>

    <div style="margin-top: 28px; text-align: center; border-top: 1px solid var(--hairline); padding-top: 18px;">
      <a href="/admin/verificar-2fa?cancel=1" style="font-size: 12px; color: var(--text-white-40); text-decoration: none;">← Cancelar e voltar ao login</a>
    </div>
  </div>

</body>
</html>
