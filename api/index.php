<?php
/**
 * JSON API entry point: GET /AutoCareHub/api/dashboard, /vehicles, /services, /reminders, /expenses ...
 * Same bootstrap, router and models as the website. Always answers with JSON, even for errors.
 */
require dirname(__DIR__) . '/app/bootstrap.php';

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');

$router = new Router(API_URL);
$router->onError = function (int $code): void {
    ApiController::fail($code === 405 ? 'Method not allowed.' : 'Endpoint not found.', $code);
};
require ROOT_PATH . '/routes/api.php';

try {
    $router->dispatch($_SERVER['REQUEST_METHOD'], $_SERVER['REQUEST_URI']);
} catch (Throwable $e) {
    error_log($e->getMessage() . ' in ' . $e->getFile() . ':' . $e->getLine());
    ApiController::fail(APP_DEBUG ? $e->getMessage() : 'Server error. Please try again.', 500);
}
