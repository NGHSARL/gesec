<?php
/**
 * Script de vérification des prérequis
 * Vérifie que tous les prérequis sont satisfaits avant l'installation
 */

echo "========================================\n";
echo "   GESEC - Vérification des prérequis\n";
echo "========================================\n\n";

$errors = [];
$warnings = [];
$success = [];

// Vérifier la version PHP
echo "--- Vérification PHP ---\n";
$phpVersion = phpversion();
$minVersion = '8.0.0';
if (version_compare($phpVersion, $minVersion, '>=')) {
    echo "✓ PHP $phpVersion (minimum requis : $minVersion)\n";
    $success[] = "PHP";
} else {
    echo "✗ PHP $phpVersion (minimum requis : $minVersion)\n";
    $errors[] = "Version PHP insuffisante ($phpVersion < $minVersion)";
}

// Vérifier les extensions PHP
echo "\n--- Extensions PHP ---\n";
$requiredExtensions = [
    'pdo' => 'PDO',
    'pdo_mysql' => 'PDO MySQL',
    'mbstring' => 'mbstring',
    'session' => 'Session',
    'json' => 'JSON'
];

$optionalExtensions = [
    'curl' => 'cURL (optionnel, pour Composer)',
    'openssl' => 'OpenSSL (optionnel, pour HTTPS)'
];

foreach ($requiredExtensions as $ext => $name) {
    if (extension_loaded($ext)) {
        echo "✓ $name\n";
        $success[] = $name;
    } else {
        echo "✗ $name (requis)\n";
        $errors[] = "Extension PHP manquante : $name";
    }
}

foreach ($optionalExtensions as $ext => $name) {
    if (extension_loaded($ext)) {
        echo "✓ $name\n";
    } else {
        echo "⚠ $name (non installée)\n";
        $warnings[] = $name . " non installée";
    }
}

// Vérifier les permissions
echo "\n--- Permissions des dossiers ---\n";
$dirs = [
    'storage' => 'storage/',
    'storage/uploads' => 'storage/uploads/',
    'storage/logs' => 'storage/logs/'
];

foreach ($dirs as $name => $dir) {
    if (!is_dir($dir)) {
        if (mkdir($dir, 0755, true)) {
            echo "✓ Dossier $name créé\n";
            $success[] = "Dossier $name";
        } else {
            echo "✗ Impossible de créer le dossier $name\n";
            $errors[] = "Impossible de créer le dossier $name";
        }
    } else {
        echo "✓ Dossier $name existe\n";
        if (is_writable($dir)) {
            echo "  ✓ Accessible en écriture\n";
        } else {
            echo "  ⚠ Non accessible en écriture (chmod 775 recommandé)\n";
            $warnings[] = "Dossier $name non accessible en écriture";
        }
    }
}

// Vérifier le fichier config.php
echo "\n--- Configuration ---\n";
if (file_exists('config.php')) {
    echo "✓ Fichier config.php existe\n";
    require_once 'config.php';
    
    // Vérifier les constantes essentielles
    $requiredConstants = ['DB_HOST', 'DB_NAME', 'DB_USER', 'BASE_URL'];
    foreach ($requiredConstants as $const) {
        if (defined($const)) {
            echo "  ✓ $const défini\n";
        } else {
            echo "  ✗ $const non défini\n";
            $errors[] = "Constante $const non définie";
        }
    }
    
    // Test de connexion à la base de données
    if (defined('DB_HOST') && defined('DB_NAME')) {
        echo "\n--- Test de connexion à la base de données ---\n";
        try {
            require_once 'src/Database.php';
            $pdo = Database::getPDO();
            echo "✓ Connexion à la base de données réussie\n";
            $success[] = "Connexion DB";
        } catch (Exception $e) {
            echo "✗ Erreur de connexion : " . $e->getMessage() . "\n";
            $errors[] = "Impossible de se connecter à la base de données";
        }
    }
} else {
    echo "⚠ Fichier config.php manquant\n";
    echo "  Créez-le à partir de config.example.php\n";
    $warnings[] = "config.php manquant";
}

// Vérifier Composer (optionnel)
echo "\n--- Composer (optionnel) ---\n";
$composerPath = '';
if (file_exists('composer.json')) {
    echo "✓ composer.json trouvé\n";
    if (file_exists('vendor/autoload.php')) {
        echo "✓ Dépendances installées\n";
    } else {
        echo "⚠ Dépendances non installées (exécutez: composer install)\n";
        $warnings[] = "Dépendances Composer non installées";
    }
} else {
    echo "ℹ Composer non utilisé (optionnel pour PHPMailer)\n";
}

// Résumé
echo "\n========================================\n";
echo "   Résumé\n";
echo "========================================\n\n";

if (empty($errors)) {
    echo "✓ Tous les prérequis sont satisfaits !\n\n";
    if (!empty($warnings)) {
        echo "⚠ Avertissements :\n";
        foreach ($warnings as $warning) {
            echo "  - $warning\n";
        }
        echo "\n";
    }
    echo "Vous pouvez maintenant exécuter : php setup.php\n";
    exit(0);
} else {
    echo "✗ Des erreurs ont été détectées :\n\n";
    foreach ($errors as $error) {
        echo "  - $error\n";
    }
    if (!empty($warnings)) {
        echo "\n⚠ Avertissements :\n";
        foreach ($warnings as $warning) {
            echo "  - $warning\n";
        }
    }
    echo "\nCorrigez ces erreurs avant de continuer.\n";
    exit(1);
}

