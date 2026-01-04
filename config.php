<?php
// config.php - modify with your environment settings

define('APP_NAME', 'GESEC');

define('DB_HOST', '127.0.0.1');
define('DB_NAME', 'gesec');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_CHARSET', 'utf8mb4');

// Site base URL (no trailing slash), e.g. http://localhost/gesec/public
define('BASE_URL', 'http://localhost/gesec/public');

// Uploads
define('UPLOAD_DIR', __DIR__ . '/storage/uploads');

// Mail settings (simple) - configure SMTP if using PHPMailer
define('MAIL_FROM', 'no-reply@example.com');
define('MAIL_FROM_NAME', 'GESEC');

define('SMTP_HOST', 'smtp.example.com');
define('SMTP_USER', 'user@example.com');
define('SMTP_PASS', 'password');
define('SMTP_PORT', 587);

// Other
ini_set('display_errors', 1);
error_reporting(E_ALL);
session_start();

require_once __DIR__ . '/src/Database.php';
require_once __DIR__ . '/src/Auth.php';
require_once __DIR__ . '/src/Mailer.php';
require_once __DIR__ . '/src/helpers.php';

// Simple autoloader for Models and classes in src/
spl_autoload_register(function ($class) {
    $candidates = [
        __DIR__ . '/src/Models/' . $class . '.php',
        __DIR__ . '/src/' . $class . '.php'
    ];
    foreach ($candidates as $file) {
        if (file_exists($file)) {
            require_once $file;
            return;
        }
    }
});

// helper
function url($path = '') {
    return rtrim(BASE_URL, '/') . '/' . ltrim($path, '/');
}
