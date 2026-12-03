<?php
require_once __DIR__ . '/../core/Security.php';
Security::sendHeaders(false);
header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Método não permitido']);
    exit;
}

require_once __DIR__ . '/../core/Schema.php';
require_once __DIR__ . '/../core/Database.php';
require_once __DIR__ . '/../core/Mailer.php';
require_once __DIR__ . '/../core/Logger.php';

// Inclui folga para UTF-8 e JSON escapado sem ler corpos arbitrariamente grandes.
if ((int)($_SERVER['CONTENT_LENGTH'] ?? 0) > 65536) {
    http_response_code(413);
    echo json_encode(['success' => false, 'message' => 'Mensagem muito grande.']);
    exit;
}

$inputJSON = file_get_contents('php://input', false, null, 0, 65537);
if (is_string($inputJSON) && strlen($inputJSON) > 65536) {
    http_response_code(413);
    echo json_encode(['success' => false, 'message' => 'Mensagem muito grande.']);
    exit;
}
$input = is_string($inputJSON) && $inputJSON !== '' ? json_decode($inputJSON, true) : null;

if (!is_array($input) || empty($input)) {
    $input = $_POST;
}

// 1. Anti-spam: Honeypot check (se preenchido, é um bot)
if (!empty($input['company_website']) || !empty($input['_hp'])) {
    // Retorna sucesso falso para enganar o bot sem processar
    echo json_encode(['success' => true, 'message' => 'Briefing recebido com sucesso!']);
    exit;
}

// 2. Sanitização e limitação de tamanho dos campos.
$read = static function (string $key, string $default = '') use ($input): string {
    $value = $input[$key] ?? $default;
    return is_string($value) ? trim($value) : '';
};
$clean = static function (string $value, int $limit): string {
    return mb_substr(trim(strip_tags($value)), 0, $limit);
};
$source = $clean($read('source', 'site_modal'), 50);
$fromHome = $source === 'site_home';
$nome = $clean($read('nome'), 120);
$email = $read('email');
if (!$fromHome) {
    $email = mb_substr(filter_var($email, FILTER_SANITIZE_EMAIL), 0, 150);
}
$whatsapp = $clean($read('whatsapp'), 40);
$invalidHomePhone = $fromHome && $whatsapp !== ''
    && (!preg_match('/^\+?[0-9 ().-]+$/D', $whatsapp)
        || !preg_match('/^[0-9]{7,15}$/D', preg_replace('/\D/', '', $whatsapp)));
$empresa = $clean($read('empresa'), 120);
$tipoProjeto = $clean($read('tipo_projeto', $fromHome ? '' : 'Geral'), 80);
$orcamento = $clean($read('prazo_orcamento', $read('orcamento', 'Não especificado')), 120);
$mensagem = $clean($read('mensagem', $fromHome ? '' : 'Sem mensagem'), 4000);
$invalidHomeType = false;
if ($fromHome) {
    $projectTypes = require __DIR__ . '/../includes/home/service-types.php';
    $invalidHomeType = $tipoProjeto !== '' && !isset($projectTypes[$tipoProjeto]);
    $tipoProjeto = $projectTypes[$tipoProjeto] ?? 'Geral';
}

// 3. Validação dos campos obrigatórios
if ($invalidHomePhone) {
    http_response_code(400);
    echo json_encode(['success' => false, 'field' => 'whatsapp', 'message' => 'Telefone inválido.']);
    exit;
}
if ($nome === '' || strlen($email) > 150 || !filter_var($email, FILTER_VALIDATE_EMAIL)
    || ($fromHome ? ($mensagem === '' || $invalidHomeType) : $whatsapp === '')) {
    http_response_code(400);
    echo json_encode([
        'success' => false,
        'message' => 'Por favor, preencha todos os campos obrigatórios com informações válidas.'
    ]);
    exit;
}

// 4. Rate Limiting de envio (máximo 10 requisições por hora por IP e 60 globais por hora)
$ip = Security::getClientIp();

try {
    Schema::up();
    $db = Database::getInstance();

    if (Security::isRateLimited($db, 'lead_submit', $ip, 10, 60)) {
        Logger::log('LEAD_RATE_LIMITED', 'lead', null, "Submissão de lead bloqueada por rate limit (IP: {$ip})");
        http_response_code(429);
        echo json_encode([
            'success' => false,
            'message' => 'Muitas solicitações enviadas recentemente. Aguarde alguns minutos ou chame no WhatsApp.'
        ]);
        exit;
    }

    // Verifica limite global de submissões na última hora contra ataques distribuídos
    $rateStmt = $db->prepare("
        SELECT COUNT(*) FROM leads 
        WHERE created_at > datetime('now', '-1 hour')
    ");
    $rateStmt->execute();
    $hourlyLeads = (int)$rateStmt->fetchColumn();
    if ($hourlyLeads >= 60) {
        Logger::log('LEAD_GLOBAL_THROTTLE', 'lead', null, "Limite global de leads por hora atingido");
        http_response_code(429);
        echo json_encode([
            'success' => false,
            'message' => 'Serviço temporariamente sobrecarregado. Por favor, entre em contato via WhatsApp.'
        ]);
        exit;
    }

    Security::recordRateLimitHit($db, 'lead_submit', $ip);

    // 5. Confirma o recebimento somente depois de persistir o lead e seu histórico.
    $db->beginTransaction();
    $stmt = $db->prepare("
        INSERT INTO leads (nome, email, whatsapp, empresa, tipo_projeto, prazo_orcamento, mensagem, source, status)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, 'NOVO')
    ");
    $stmt->execute([
        $nome,
        $email,
        $whatsapp,
        $empresa,
        $tipoProjeto,
        $orcamento,
        $mensagem,
        $source
    ]);
    $leadId = (int)$db->lastInsertId();

    // 6. Registra no histórico do lead
    $histStmt = $db->prepare("
        INSERT INTO lead_history (lead_id, action, description)
        VALUES (?, 'STATUS_CHANGED', 'Lead recebido através do formulário do site')
    ");
    $histStmt->execute([$leadId]);
    $db->commit();

    // Monta dados completos para notificação
    $leadData = [
        'id' => $leadId,
        'nome' => $nome,
        'email' => $email,
        'whatsapp' => $whatsapp,
        'empresa' => $empresa,
        'tipo_projeto' => $tipoProjeto,
        'prazo_orcamento' => $orcamento,
        'mensagem' => $mensagem,
        'source' => $source
    ];

    // Falhas no e-mail não invalidam um lead já salvo no painel.
    try {
        Mailer::notifyNewLead($leadData);
        Mailer::sendAutoReply($leadData);
    } catch (Throwable $e) {
        error_log("Lead email error: " . $e->getMessage());
    }

    echo json_encode([
        'success' => true,
        'received' => true,
        'message' => 'Briefing recebido com sucesso! Nossa equipe entrará em contato em breve.'
    ]);

} catch (Throwable $e) {
    if (isset($db) && $db->inTransaction()) {
        $db->rollBack();
    }
    error_log("Lead submission error: " . $e->getMessage());
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Ocorreu um erro interno ao processar sua solicitação. Por favor tente novamente ou entre em contato pelo WhatsApp.'
    ]);
}
