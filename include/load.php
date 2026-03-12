<?php


// Load Composer Autoloader (Stripe, PHPMailer, etc.)
require_once __DIR__ . '/../vendor/autoload.php';
// include/load.php
// ===============================
// APP ENVIRONMENT CONFIG
// ===============================
define('APP_ENV', 'production'); // development | production

if (APP_ENV === 'production') {
    // Hide errors from users_new
    ini_set('display_errors', 0);
    ini_set('log_errors', 1);

    // Log errors to a file
    ini_set('error_log', __DIR__ . '/../error_log.txt');
} else {
    // Show errors while developing
    ini_set('display_errors', 1);
}


require_once __DIR__ . '/session.php';
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/helper.php';
require_once __DIR__ . '/auth.php';
