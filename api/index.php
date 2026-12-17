<?php
/**
 * Vercel Serverless Front Controller — feito.
 * Roteia requisições dinâmicas (site público, blog, cases, APIs e /admin)
 * quando o projeto é executado na Vercel com vercel-php.
 */
$root = dirname(__DIR__);

$rawUri = $_SERVER['REQUEST_URI'] ?? '/';
$parsedPath = parse_url($rawUri, PHP_URL_PATH);
$path = is_string($parsedPath) ? rawurldecode($parsedPath) : '/';
$path = '/' . trim($path, '/');

// Bloqueia acesso direto a diretórios e arquivos internos sensíveis
if (preg_match('~^/(?:core|includes|data|tests|agenio)(?:/|$)|(?:^|/)\.|^/admin/(?:views|auth)(?:/|$)~i', $path)) {
    http_response_code(403);
    header('Content-Type: text/plain; charset=utf-8');
    echo 'Forbidden';
    exit;
}

// Rotas públicas fixas
$staticRoutes = [
    '/' => '/index.php',
    '/index.php' => '/index.php',
    '/blog' => '/blog.php',
    '/blog.php' => '/blog.php',
    '/politica-de-privacidade' => '/politica-de-privacidade.php',
    '/politica-de-privacidade.php' => '/politica-de-privacidade.php',
    '/api/track' => '/api/track.php',
    '/api/track.php' => '/api/track.php',
    '/api/send-mail' => '/api/send-mail.php',
    '/api/send-mail.php' => '/api/send-mail.php',
];

if (isset($staticRoutes[$path])) {
    chdir($root);
    require $root . $staticRoutes[$path];
    exit;
}

// Artigo do blog (/blog/{slug})
if (preg_match('~^/blog/([a-zA-Z0-9_-]+)$~', $path, $matches)) {
    $_GET['slug'] = $matches[1];
    chdir($root);
    require $root . '/blog-post.php';
    exit;
}

// Cases de projetos (/projetos/{slug})
if (preg_match('~^/projetos/([a-zA-Z0-9_-]+)$~', $path, $matches)) {
    $caseFile = $root . '/projetos/' . $matches[1] . '.php';
    if (is_file($caseFile)) {
        chdir($root);
        require $caseFile;
        exit;
    }
}

// Endpoints da API administrativa (/admin/api/{endpoint}.php)
if (preg_match('~^/admin/api/(lead-note|lead-status|upload)\.php$~', $path, $matches)) {
    chdir($root . '/admin/api');
    require $root . '/admin/api/' . $matches[1] . '.php';
    exit;
}

// Painel administrativo (/admin e /admin/{route})
if ($path === '/admin' || str_starts_with($path, '/admin/')) {
    $subRoute = trim(substr($path, strlen('/admin')), '/');
    $_GET['route'] = $subRoute !== '' ? $subRoute : 'dashboard';
    chdir($root . '/admin');
    require $root . '/admin/index.php';
    exit;
}

http_response_code(404);
header('Content-Type: text/plain; charset=utf-8');
echo 'Not Found';
