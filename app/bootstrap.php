<?php
/**
 * Shared start-up code. Used by public/index.php (web pages) and api/index.php (JSON API).
 * Order: config -> timezone/errors -> helpers -> autoload -> security headers -> session.
 */
define('ROOT_PATH', dirname(__DIR__));
define('APP_PATH', __DIR__);

$configFile = ROOT_PATH . '/config/config.php';
if (!is_file($configFile)) {
    http_response_code(500);
    exit('Missing config/config.php. Copy config/config.example.php to config/config.php.');
}
require $configFile;

// Dates ("today", reminder status) must follow the user's timezone, not the server default.
date_default_timezone_set(defined('APP_TIMEZONE') ? APP_TIMEZONE : 'Asia/Dhaka');

error_reporting(E_ALL);
ini_set('display_errors', APP_DEBUG ? '1' : '0');   // never show PHP errors to visitors in production
ini_set('log_errors', '1');

require APP_PATH . '/core/helpers.php';

// Autoload: load app/core, app/controllers and app/models classes on demand
spl_autoload_register(function (string $class): void {
    foreach (['core', 'controllers', 'models'] as $dir) {
        $file = APP_PATH . "/$dir/$class.php";
        if (is_file($file)) {
            require $file;
            return;
        }
    }
});

// Browser security headers
header('X-Content-Type-Options: nosniff');          // do not guess file types
header('X-Frame-Options: DENY');                    // cannot be shown inside an <iframe> (clickjacking)
header('Referrer-Policy: same-origin');
header("Content-Security-Policy: default-src 'self'; img-src 'self' data:; base-uri 'self'; form-action 'self'; frame-ancestors 'none'");
header_remove('X-Powered-By');

Session::start();
