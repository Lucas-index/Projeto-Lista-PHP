<?php
/**
 * Router unificado — serve estáticos e delega o resto pra API.
 * --------------------------------------------------------------
 *  /app.html          -> front-end
 *  /mapa.html         -> mapa conceitual (interativo)
 *  /mapa-diagrama.svg -> mapa conceitual (estático)
 *  /tasks, etc.       -> api.php   (rotas da API)
 *
 * O servidor embutido do PHP chama este arquivo pra toda
 * requisição. Se for um arquivo real (na lista), devolve
 * ele; senão, inclui o api.php (que tem o roteamento da API).
 */
$uri = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';

// whitelist de arquivos estáticos servidos na raiz
$estaticos = [
    '/app.html'          => __DIR__ . '/app.html',
    '/mapa.html'         => __DIR__ . '/mapa.html',
    '/mapa-diagrama.svg' => __DIR__ . '/mapa-diagrama.svg',
];

if (isset($estaticos[$uri]) && is_file($estaticos[$uri])) {
    $ext = strtolower(pathinfo($estaticos[$uri], PATHINFO_EXTENSION));
    $mime = [
        'html' => 'text/html; charset=UTF-8',
        'svg'  => 'image/svg+xml',
    ][$ext] ?? 'application/octet-stream';

    http_response_code(200);
    header('Content-Type: ' . $mime);
    header('Content-Length: ' . filesize($estaticos[$uri]));
    readfile($estaticos[$uri]);
    exit;
}

// qualquer outra rota cai pro api.php (rotas da API)
require __DIR__ . '/api.php';
