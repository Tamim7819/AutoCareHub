<?php
/**
 * Copy this file to config.php and adjust the values.
 * config.php is ignored by Git so real credentials are never pushed.
 */
define('APP_NAME', 'AutoCareHub');
define('APP_TIMEZONE', 'Asia/Dhaka');   // used for "today" and reminder dates

// Database (XAMPP defaults)
define('DB_HOST', 'localhost');
define('DB_NAME', 'autocarehub_db');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_CHARSET', 'utf8mb4');

// URL of the public folder, no trailing slash
define('BASE_URL', '/AutoCareHub/public');
// URL of the JSON API folder, no trailing slash
define('API_URL', '/AutoCareHub/api');

// Reminder is "Due Soon" when due within this many days
define('REMINDER_DUE_SOON_DAYS', 7);

// Show PHP errors only while developing. Set to false for submission/demo.
define('APP_DEBUG', true);
