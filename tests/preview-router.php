<?php
// Roteamento público para revisão com o servidor de desenvolvimento do PHP.
$root = dirname(__DIR__);
$url = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$path = rtrim(rawurldecode(is_string($url) ? $url : '/'), '/');
$routes = [
    '' => 'index.php',
    '/blog' => 'blog.php',
    '/politica-de-privacidade' => 'politica-de-privacidade.php',
    '/projetos/gestcorp' => 'projetos/gestcorp.php',
    '/api/track' => 'api/track.php',
    '/api/send-mail' => 'api/send-mail.php',
];
if (isset($routes[$path])) {
    require $root . '/' . $routes[$path];
    return true;
}
if (preg_match('~^/blog/([a-zA-Z0-9_-]+)$~', $path, $matches)) {
    $_GET['slug'] = $matches[1];
    require $root . '/blog-post.php';
    return true;
}
if (preg_match('~(?:^|/)\.|^/(?:admin|agenio|core|includes|data|tests)(?:/|$)|\.(?:md|sqlite|db|sql|log|bak)$~i', $path)) {
    http_response_code(404);
    return true;
}
return false;
