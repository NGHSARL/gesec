<?php
// config.example.php - Template de configuration
// Copiez ce fichier en config.php et modifiez les valeurs selon votre environnement

define('APP_NAME', 'GESEC');

// Configuration de la base de données
define('DB_HOST', '127.0.0.1');
define('DB_NAME', 'gesec');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_CHARSET', 'utf8mb4');

// URL de base de l'application (sans slash final)
// Exemple pour XAMPP : http://localhost/gesec/public
// Exemple pour serveur production : https://votre-domaine.com/public
define('BASE_URL', 'http://localhost/gesec/public');

// Répertoire d'upload (créé automatiquement si nécessaire)
define('UPLOAD_DIR', __DIR__ . '/storage/uploads');

// Configuration email (simple - via PHP mail())
define('MAIL_FROM', 'no-reply@example.com');
define('MAIL_FROM_NAME', 'GESEC');

// Configuration SMTP (optionnel - nécessite PHPMailer)
// Laisser vide si vous n'utilisez pas SMTP
define('SMTP_HOST', '');
define('SMTP_USER', '');
define('SMTP_PASS', '');
define('SMTP_PORT', 587);

// Configuration environnement
// En production, mettre display_errors à 0
ini_set('display_errors', 1);
error_reporting(E_ALL);
session_start();

require_once __DIR__ . '/src/Database.php';
require_once __DIR__ . '/src/Auth.php';
require_once __DIR__ . '/src/Mailer.php';
require_once __DIR__ . '/src/helpers.php';

// Autoloader simple pour les classes Models et src/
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

// Fonction helper pour générer les URLs
function url($path = '') {
    return rtrim(BASE_URL, '/') . '/' . ltrim($path, '/');
}

