<?php
/**
 * Script d'installation GESEC
 * 
 * Ce script :
 * - Crée l'utilisateur administrateur par défaut
 * - Crée des données de démonstration
 */

require_once __DIR__ . '/config.php';

echo "========================================\n";
echo "   GESEC - Script d'installation\n";
echo "========================================\n\n";

// Vérifier la connexion à la base de données
try {
    Database::getPDO();
    echo "✓ Connexion à la base de données réussie\n";
} catch (Exception $e) {
    echo "✗ Erreur de connexion à la base de données : " . $e->getMessage() . "\n";
    echo "  Vérifiez vos paramètres dans config.php\n";
    exit(1);
}

// Créer l'utilisateur admin
echo "\n--- Création de l'utilisateur administrateur ---\n";
$admin = Database::fetch("SELECT * FROM users WHERE email = ?", ['admin@example.com']);
if (!$admin) {
    $password = 'Admin123!';
    $hash = password_hash($password, PASSWORD_DEFAULT);
    Database::execute("INSERT INTO users (nom, prenom, email, mot_de_passe_hash, role) VALUES (?, ?, ?, ?, ?)", ['Admin', 'System', 'admin@example.com', $hash, 'admin']);
    echo "✓ Utilisateur admin créé :\n";
    echo "  Email : admin@example.com\n";
    echo "  Mot de passe : Admin123!\n";
    echo "  ⚠️  IMPORTANT : Changez ce mot de passe après la première connexion !\n";
} else {
    echo "⚠ L'utilisateur admin existe déjà\n";
}

// Créer des données de démonstration
echo "\n--- Données de démonstration ---\n";

if (!Database::fetch("SELECT * FROM dossiers_clients LIMIT 1")) {
    Database::execute("INSERT INTO dossiers_clients (nom_client, contact_principal, adresse_site, telephone_email, statut, date_creation) VALUES (?, ?, ?, ?, 'nouveau', NOW())", ['ACME Corp', 'Mme Dupond', '1 rue Exemple, 75001 Paris', 'contact@acme.example']);
    echo "✓ Dossier client de démonstration créé\n";
} else {
    echo "ℹ Des dossiers clients existent déjà\n";
}

if (!Database::fetch("SELECT * FROM agents LIMIT 1")) {
    Database::execute("INSERT INTO agents (nom, prenom, contact, competences, disponibilite) VALUES (?, ?, ?, ?, 'disponible')", ['Martin', 'Paul', 'paul.martin@example.com', 'Surveillance, Première intervention, Rondes']);
    echo "✓ Agent de démonstration créé\n";
} else {
    echo "ℹ Des agents existent déjà\n";
}

// Créer un superviseur de démonstration
$superviseur = Database::fetch("SELECT * FROM users WHERE email = ?", ['superviseur@example.com']);
if (!$superviseur) {
    $password = 'Superviseur123!';
    $hash = password_hash($password, PASSWORD_DEFAULT);
    Database::execute("INSERT INTO users (nom, prenom, email, mot_de_passe_hash, role) VALUES (?, ?, ?, ?, ?)", ['Dupont', 'Jean', 'superviseur@example.com', $hash, 'superviseur']);
    echo "✓ Utilisateur superviseur de démonstration créé :\n";
    echo "  Email : superviseur@example.com\n";
    echo "  Mot de passe : Superviseur123!\n";
}

// Vérifier les permissions des dossiers
echo "\n--- Vérification des dossiers ---\n";
$uploadDir = UPLOAD_DIR;
if (!is_dir($uploadDir)) {
    if (mkdir($uploadDir, 0755, true)) {
        echo "✓ Dossier uploads créé : $uploadDir\n";
    } else {
        echo "⚠ Impossible de créer le dossier uploads. Créez-le manuellement avec les permissions 755\n";
    }
} else {
    echo "✓ Dossier uploads existe\n";
}

if (!is_writable($uploadDir)) {
    echo "⚠ Le dossier uploads n'est pas accessible en écriture. Modifiez les permissions (chmod 775)\n";
} else {
    echo "✓ Dossier uploads accessible en écriture\n";
}

echo "\n========================================\n";
echo "   Installation terminée !\n";
echo "========================================\n\n";
echo "Accédez à l'application : " . BASE_URL . "\n";
echo "Email admin : admin@example.com\n";
echo "Mot de passe : Admin123!\n\n";
echo "⚠️  PENSEZ À :\n";
echo "   1. Changer le mot de passe admin\n";
echo "   2. Configurer SMTP si nécessaire\n";
echo "   3. Configurer le CRON pour les rappels mensuels\n";
echo "   4. Désactiver display_errors en production\n\n";
