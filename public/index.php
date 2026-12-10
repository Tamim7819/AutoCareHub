<?php
/**
 * Front controller: every page request enters here.
 * Flow: bootstrap -> routes -> Router -> Controller -> View
 */
require dirname(__DIR__) . '/app/bootstrap.php';

$router = new Router(BASE_URL);
require ROOT_PATH . '/routes/web.php';

try {
    $router->dispatch($_SERVER['REQUEST_METHOD'], $_SERVER['REQUEST_URI']);
} catch (Throwable $e) {
    while (ob_get_level() > 0) { ob_end_clean(); }   // drop half-rendered output
    error_log($e->getMessage() . ' in ' . $e->getFile() . ':' . $e->getLine());
    http_response_code(500);
    $debugMessage = APP_DEBUG ? $e->getMessage() : null;
    require APP_PATH . '/views/errors/500.php';
}
