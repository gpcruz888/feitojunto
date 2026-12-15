<?php
/**
 * Mailer Service — feito.
 * Disparo resiliente de e-mails para novos leads e confirmações.
 */
require_once __DIR__ . '/Database.php';
require_once __DIR__ . '/Env.php';
require_once __DIR__ . '/Logger.php';
require_once __DIR__ . '/Security.php';

class Mailer {
    /**
     * Envia notificação para a equipe feito. quando um lead é cadastrado
     */
    public static function notifyNewLead(array $lead): bool {
        $db = Database::getInstance();

        // Obtém destinatários das configurações ou .env
        $stmt = $db->prepare("SELECT value FROM settings WHERE key = 'notification_email'");
        $stmt->execute();
        $toConfig = $stmt->fetchColumn();

        $toRaw = !empty($toConfig) ? $toConfig : Env::get('ADMIN_NOTIFICATION_EMAIL', 'gabriel@feitojunto.com, contato@feitojunto.com');
        $to = Security::sanitizeMailHeader((string)$toRaw);
        $fromEmail = Security::sanitizeMailHeader((string)Env::get('MAIL_FROM_EMAIL', 'noreply@feitojunto.com'));
        if (!filter_var($fromEmail, FILTER_VALIDATE_EMAIL)) {
            $fromEmail = 'noreply@feitojunto.com';
        }
        $fromName = Security::sanitizeMailHeader((string)Env::get('MAIL_FROM_NAME', 'feito. Notificações'));

        $rawNome = Security::sanitizeMailHeader((string)($lead['nome'] ?? 'Não informado'));
        $rawEmail = Security::sanitizeMailHeader((string)($lead['email'] ?? ''));

        $nome = htmlspecialchars($rawNome, ENT_QUOTES, 'UTF-8');
        $email = htmlspecialchars($rawEmail ?: 'Não informado', ENT_QUOTES, 'UTF-8');
        $rawPhone = (string)($lead['whatsapp'] ?? '');
        $phoneDigits = preg_replace('/\D/', '', $rawPhone);
        $phoneLabel = htmlspecialchars($rawPhone, ENT_QUOTES, 'UTF-8');
        $phoneLink = $phoneDigits !== '' ? "<a href='https://wa.me/{$phoneDigits}' target='_blank'>{$phoneLabel}</a>" : 'Não informado';
        $whatsappAction = $phoneDigits !== '' ? "<a href='https://wa.me/{$phoneDigits}' class='btn-wa'>Chamar no WhatsApp</a>" : '';
        $tipo = htmlspecialchars($lead['tipo_projeto'] ?? 'Geral', ENT_QUOTES, 'UTF-8');
        $orcamento = htmlspecialchars($lead['prazo_orcamento'] ?? 'Não informado', ENT_QUOTES, 'UTF-8');
        $mensagem = nl2br(htmlspecialchars($lead['mensagem'] ?? 'Sem mensagem', ENT_QUOTES, 'UTF-8'));
        $data = date('d/m/Y \à\s H:i');
        $leadId = (int)($lead['id'] ?? 0);
        $appUrl = rtrim((string)Env::get('APP_URL', 'https://feitojunto.com'), '/');
        $leadUrl = "{$appUrl}/admin/leads/view?id={$leadId}";

        $subject = "=?UTF-8?B?" . base64_encode("Novo Lead no Site: {$rawNome} — feito.") . "?=";

        $body = "
        <!DOCTYPE html>
        <html>
        <head>
          <meta charset='utf-8'>
          <title>Novo Lead — feito.</title>
          <style>
            body { margin: 0; padding: 32px 16px; background-color: #090909; font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif; color: #ffffff; }
            .card { max-width: 600px; margin: 0 auto; background-color: #141414; border: 1px solid #282830; border-radius: 16px; padding: 36px; box-shadow: 0 10px 30px rgba(0,0,0,0.5); }
            .badge { display: inline-block; padding: 4px 10px; border-radius: 999px; background-color: rgba(171, 236, 0, 0.15); color: #ABEC00; font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; margin-bottom: 12px; }
            h2 { color: #ffffff; margin: 0 0 24px 0; font-size: 22px; font-weight: 700; }
            h2 span { color: #ABEC00; }
            .grid { margin-bottom: 24px; border-top: 1px solid #222228; }
            .row { padding: 12px 0; border-bottom: 1px solid #222228; }
            .label { font-size: 11px; color: #888899; text-transform: uppercase; font-weight: 600; letter-spacing: 0.04em; }
            .val { font-size: 15px; color: #ffffff; margin-top: 4px; }
            .val a { color: #ABEC00; text-decoration: none; }
            .msg-box { background: rgba(255, 255, 255, 0.03); border: 1px solid #222228; border-radius: 10px; padding: 14px; margin-top: 6px; font-size: 14px; line-height: 1.5; color: #e4e4e7; }
            .actions { margin-top: 28px; text-align: left; }
            .btn { display: inline-block; background-color: #ffffff; color: #090909; padding: 12px 24px; border-radius: 999px; text-decoration: none; font-weight: 700; font-size: 13px; margin-right: 12px; }
            .btn-wa { display: inline-block; background-color: #25d366; color: #ffffff; padding: 12px 24px; border-radius: 999px; text-decoration: none; font-weight: 700; font-size: 13px; }
            .footer { margin-top: 32px; font-size: 12px; color: #666677; text-align: center; }
          </style>
        </head>
        <body>
          <div class='card'>
            <div class='badge'>• novo lead recebido</div>
            <h2>projeto recebido pelo site<span>.</span></h2>
            
            <div class='grid'>
              <div class='row'>
                <div class='label'>Nome do Contato:</div>
                <div class='val'>{$nome}</div>
              </div>
              <div class='row'>
                <div class='label'>E-mail:</div>
                <div class='val'><a href='mailto:{$email}'>{$email}</a></div>
              </div>
              <div class='row'>
                <div class='label'>WhatsApp:</div>
                <div class='val'>{$phoneLink}</div>
              </div>
              <div class='row'>
                <div class='label'>Tipo de Projeto:</div>
                <div class='val'>{$tipo}</div>
              </div>
              <div class='row'>
                <div class='label'>Investimento / Prazo:</div>
                <div class='val'>{$orcamento}</div>
              </div>
              <div class='row'>
                <div class='label'>Mensagem / Detalhes:</div>
                <div class='msg-box'>{$mensagem}</div>
              </div>
              <div class='row'>
                <div class='label'>Data & Hora:</div>
                <div class='val'>{$data}</div>
              </div>
            </div>

            <div class='actions'>
              <a href='{$leadUrl}' class='btn'>Abrir no Painel Admin</a>
              {$whatsappAction}
            </div>

            <div class='footer'>
              feito. — presença digital feita do jeito certo.<br>
              Este é um e-mail automático gerado pelo sistema.
            </div>
          </div>
        </body>
        </html>
        ";

        $headers = [
            'MIME-Version: 1.0',
            'Content-type: text/html; charset=UTF-8',
            "From: {$fromName} <{$fromEmail}>"
        ];
        if (!empty($rawEmail) && filter_var($rawEmail, FILTER_VALIDATE_EMAIL)) {
            $safeReplyName = preg_replace('/["<>]/', '', $rawNome);
            $headers[] = "Reply-To: \"{$safeReplyName}\" <{$rawEmail}>";
        }

        $sent = @mail($to, $subject, $body, implode("\r\n", $headers));

        // Atualiza status do e-mail no lead
        if ($leadId > 0) {
            $upStmt = $db->prepare("
                UPDATE leads 
                SET mail_notified = ?, mail_error = ? 
                WHERE id = ?
            ");
            $upStmt->execute([
                $sent ? 1 : 0,
                $sent ? null : 'Falha no envio via mail() nativo do servidor',
                $leadId
            ]);
        }

        return $sent;
    }

    /**
     * Envia e-mail de confirmação automática para o próprio lead (se ativado nas configurações)
     */
    public static function sendAutoReply(array $lead): bool {
        $db = Database::getInstance();

        $stmt = $db->prepare("SELECT key, value FROM settings WHERE key IN ('auto_reply_enabled', 'auto_reply_subject', 'auto_reply_message')");
        $stmt->execute();
        $configs = $stmt->fetchAll(PDO::FETCH_KEY_PAIR);

        if (($configs['auto_reply_enabled'] ?? '0') !== '1') {
            return false;
        }

        $to = Security::sanitizeMailHeader((string)($lead['email'] ?? ''));
        if (empty($to) || !filter_var($to, FILTER_VALIDATE_EMAIL)) {
            return false;
        }

        $fromEmail = Security::sanitizeMailHeader((string)Env::get('MAIL_FROM_EMAIL', 'noreply@feitojunto.com'));
        if (!filter_var($fromEmail, FILTER_VALIDATE_EMAIL)) {
            $fromEmail = 'noreply@feitojunto.com';
        }
        $fromName = Security::sanitizeMailHeader((string)Env::get('MAIL_FROM_NAME', 'feito.'));
        $subjectText = Security::sanitizeMailHeader((string)($configs['auto_reply_subject'] ?? 'Recebemos seu projeto — feito.'));
        $subject = "=?UTF-8?B?" . base64_encode($subjectText) . "?=";
        $messageBody = nl2br(htmlspecialchars($configs['auto_reply_message'] ?? 'Recebemos sua mensagem com sucesso.', ENT_QUOTES, 'UTF-8'));

        $body = "
        <!DOCTYPE html>
        <html>
        <body style='background-color:#090909; color:#ffffff; font-family:sans-serif; padding:24px;'>
          <div style='max-width:550px; margin:0 auto; background-color:#141414; border:1px solid #282830; border-radius:16px; padding:32px;'>
            <h2 style='color:#ffffff; margin-top:0;'>feito<span style='color:#ABEC00;'>.</span></h2>
            <div style='font-size:15px; line-height:1.6; color:#e0e0e0;'>{$messageBody}</div>
            <div style='margin-top:24px; padding-top:16px; border-top:1px solid #282830; font-size:12px; color:#888899;'>
              feito. CNPJ 65.988.531/0001-80 — sua presença digital, feita do jeito certo.
            </div>
          </div>
        </body>
        </html>
        ";

        $headers = [
            'MIME-Version: 1.0',
            'Content-type: text/html; charset=UTF-8',
            "From: {$fromName} <{$fromEmail}>"
        ];

        return @mail($to, $subject, $body, implode("\r\n", $headers));
    }

    /**
     * Envia alerta por e-mail quando um novo login é efetuado no painel administrativo.
     */
    public static function notifyAdminLogin(array $admin, string $ip, string $userAgent, bool $used2fa = false): bool {
        $enabled = strtolower((string)Env::get('LOGIN_ALERT_EMAIL_ENABLED', 'true'));
        if ($enabled === 'false' || $enabled === '0' || $enabled === 'off') {
            return false;
        }

        $targetEmail = Security::sanitizeMailHeader((string)($admin['email'] ?? ''));
        if ($targetEmail === '' || !filter_var($targetEmail, FILTER_VALIDATE_EMAIL)) {
            return false;
        }

        $recipients = [$targetEmail];
        if (strtolower($targetEmail) === 'admin@feitojunto.com') {
            $recipients[] = 'gabriel@feitojunto.com';
        }
        $to = implode(', ', array_unique($recipients));

        $fromEmail = Security::sanitizeMailHeader((string)Env::get('MAIL_FROM_EMAIL', 'noreply@feitojunto.com'));
        if (!filter_var($fromEmail, FILTER_VALIDATE_EMAIL)) {
            $fromEmail = 'noreply@feitojunto.com';
        }
        $fromName = Security::sanitizeMailHeader((string)Env::get('MAIL_FROM_NAME', 'feito. Segurança'));

        $nome = htmlspecialchars((string)($admin['name'] ?? 'Administrador'), ENT_QUOTES, 'UTF-8');
        $emailHtml = htmlspecialchars($targetEmail, ENT_QUOTES, 'UTF-8');
        $ipHtml = htmlspecialchars($ip, ENT_QUOTES, 'UTF-8');
        $uaHtml = htmlspecialchars(substr($userAgent, 0, 220), ENT_QUOTES, 'UTF-8');
        $data = date('d/m/Y \à\s H:i:s');
        $metodo = $used2fa ? 'Senha + 2FA (app autenticador)' : 'Apenas senha';
        $appUrl = rtrim((string)Env::get('APP_URL', 'https://feitojunto.com'), '/');
        $securityUrl = "{$appUrl}/admin/seguranca";

        $subject = "=?UTF-8?B?" . base64_encode("Novo acesso ao painel admin — feito.") . "?=";

        $body = "
        <!DOCTYPE html>
        <html>
        <body style='margin:0; padding:32px 16px; background-color:#090909; font-family:-apple-system, BlinkMacSystemFont, \"Segoe UI\", Roboto, sans-serif; color:#ffffff;'>
          <div style='max-width:560px; margin:0 auto; background-color:#141414; border:1px solid #282830; border-radius:16px; padding:32px;'>
            <div style='display:inline-block; padding:4px 10px; border-radius:999px; background-color:rgba(171,236,0,0.15); color:#ABEC00; font-size:11px; font-weight:700; text-transform:uppercase; margin-bottom:12px;'>• alerta de segurança</div>
            <h2 style='margin:0 0 16px 0; font-size:20px; color:#ffffff;'>novo login no painel<span style='color:#ABEC00;'>.</span></h2>
            <p style='margin:0 0 20px 0; font-size:14px; color:#cccccc; line-height:1.6;'>
              Olá, {$nome}. Detectamos um novo acesso à sua conta administrativa (<strong>{$emailHtml}</strong>).
            </p>
            <div style='border-top:1px solid #222228; border-bottom:1px solid #222228; padding:12px 0; margin-bottom:20px; font-size:13px; color:#e4e4e7; line-height:1.8;'>
              <div><strong style='color:#888899;'>Data e hora:</strong> {$data}</div>
              <div><strong style='color:#888899;'>Endereço IP:</strong> {$ipHtml}</div>
              <div><strong style='color:#888899;'>Método:</strong> {$metodo}</div>
              <div><strong style='color:#888899;'>Navegador:</strong> {$uaHtml}</div>
            </div>
            <p style='margin:0 0 20px 0; font-size:13px; color:#a1a1aa; line-height:1.5;'>
              Se foi você, pode ignorar este aviso. Caso não reconheça este acesso, altere sua senha imediatamente e ative a verificação em duas etapas (2FA).
            </p>
            <a href='{$securityUrl}' style='display:inline-block; background-color:#ffffff; color:#090909; padding:10px 20px; border-radius:999px; text-decoration:none; font-weight:700; font-size:13px;'>Revisar Segurança da Conta</a>
          </div>
        </body>
        </html>
        ";

        $headers = [
            'MIME-Version: 1.0',
            'Content-type: text/html; charset=UTF-8',
            "From: {$fromName} <{$fromEmail}>",
        ];

        return @mail($to, $subject, $body, implode("\r\n", $headers), "-f{$fromEmail}");
    }
}
