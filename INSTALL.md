# Guide d'installation - GESEC

Guide complet pour installer GESEC sur un serveur LAMP/XAMPP ou VPS.

## Prérequis

- **PHP 8.0 ou supérieur** (avec extensions : PDO, PDO_MySQL, mbstring, session)
- **MySQL 5.7+ ou MariaDB 10.3+**
- **Apache 2.4+** avec mod_rewrite activé
- **Composer** (optionnel, uniquement si vous utilisez PHPMailer pour SMTP)

## Installation sur XAMPP/WAMP (Windows/Local)

### 1. Préparer l'environnement

1. Téléchargez et installez XAMPP si ce n'est pas déjà fait
2. Démarrez Apache et MySQL depuis le panneau de contrôle XAMPP

### 2. Copier les fichiers

1. Copiez le dossier `gesec` dans le répertoire `htdocs` de XAMPP :
   - Windows : `C:\xampp\htdocs\gesec`
   - Linux/Mac : `/opt/lampp/htdocs/gesec`

### 3. Configuration de la base de données

1. Ouvrez phpMyAdmin : `http://localhost/phpmyadmin`
2. Créez une nouvelle base de données ou importez le fichier SQL :
   - Cliquez sur "Importer"
   - Sélectionnez le fichier `migrations/schema.sql`
   - Cliquez sur "Exécuter"

   **OU** via la ligne de commande :
   ```bash
   mysql -u root -p < migrations/schema.sql
   ```

### 4. Configuration de l'application

1. Copiez le fichier `config.example.php` vers `config.php` :
   ```bash
   cp config.example.php config.php
   ```
   
   Ou sur Windows, renommez simplement `config.example.php` en `config.php`

2. Éditez `config.php` et modifiez :
   - `DB_HOST` : généralement `127.0.0.1` pour local
   - `DB_USER` : généralement `root` pour XAMPP
   - `DB_PASS` : laissez vide `''` pour XAMPP par défaut
   - `BASE_URL` : `http://localhost/gesec/public`

### 5. Créer l'utilisateur administrateur

Ouvrez un terminal/CMD dans le dossier du projet et exécutez :

```bash
php setup.php
```

Cela créera :
- Un utilisateur admin : `admin@example.com` / `Admin123!`
- Des données de démonstration (dossier client et agent exemple)

**⚠️ IMPORTANT : Changez le mot de passe admin après la première connexion !**

### 6. Permissions des dossiers (Linux/Mac uniquement)

Si vous êtes sur Linux/Mac, assurez-vous que les dossiers sont accessibles en écriture :

```bash
chmod -R 755 storage/
chmod -R 755 storage/uploads/
chmod -R 755 storage/logs/
```

### 7. Accéder à l'application

Ouvrez votre navigateur et allez à :
```
http://localhost/gesec/public
```

Connectez-vous avec :
- **Email** : `admin@example.com`
- **Mot de passe** : `Admin123!`

## Installation sur VPS/Serveur de production

### 1. Préparer le serveur

```bash
# Mettre à jour le système (Ubuntu/Debian)
sudo apt update && sudo apt upgrade -y

# Installer Apache, PHP et MySQL
sudo apt install apache2 mysql-server php php-mysql php-mbstring php-xml -y

# Installer Composer (optionnel, pour PHPMailer)
curl -sS https://getcomposer.org/installer | php
sudo mv composer.phar /usr/local/bin/composer
```

### 2. Copier les fichiers

```bash
# Via Git ou SCP/FTP
# Si via Git :
git clone votre-repo /var/www/gesec
cd /var/www/gesec

# Ou copiez les fichiers via SCP/FTP vers /var/www/gesec
```

### 3. Configuration Apache

Créez un fichier de configuration Apache :

```bash
sudo nano /etc/apache2/sites-available/gesec.conf
```

Ajoutez :

```apache
<VirtualHost *:80>
    ServerName votre-domaine.com
    DocumentRoot /var/www/gesec/public
    
    <Directory /var/www/gesec/public>
        Options -Indexes +FollowSymLinks
        AllowOverride All
        Require all granted
    </Directory>
    
    ErrorLog ${APACHE_LOG_DIR}/gesec_error.log
    CustomLog ${APACHE_LOG_DIR}/gesec_access.log combined
</VirtualHost>
```

Activez le site :

```bash
sudo a2ensite gesec.conf
sudo a2enmod rewrite
sudo systemctl reload apache2
```

### 4. Configuration MySQL

```bash
# Connectez-vous à MySQL
sudo mysql

# Créez une base de données et un utilisateur
CREATE DATABASE gesec CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE USER 'gesec_user'@'localhost' IDENTIFIED BY 'votre_mot_de_passe_securise';
GRANT ALL PRIVILEGES ON gesec.* TO 'gesec_user'@'localhost';
FLUSH PRIVILEGES;
EXIT;

# Importez le schéma
mysql -u gesec_user -p gesec < migrations/schema.sql
```

### 5. Configuration de l'application

```bash
# Copiez le fichier de configuration
cp config.example.php config.php

# Éditez config.php
nano config.php
```

Modifiez :
- `DB_HOST` : `127.0.0.1`
- `DB_USER` : `gesec_user`
- `DB_PASS` : votre mot de passe MySQL
- `BASE_URL` : `https://votre-domaine.com/public`
- `display_errors` : `0` (en production)
- `error_reporting` : `E_ALL & ~E_DEPRECATED & ~E_STRICT`

### 6. Permissions

```bash
# Propriétaire et permissions
sudo chown -R www-data:www-data /var/www/gesec
sudo chmod -R 755 /var/www/gesec
sudo chmod -R 775 /var/www/gesec/storage
```

### 7. Configuration SSL (HTTPS) - Recommandé

```bash
# Installez Certbot
sudo apt install certbot python3-certbot-apache -y

# Obtenez un certificat SSL
sudo certbot --apache -d votre-domaine.com
```

Mettez à jour `BASE_URL` dans `config.php` pour utiliser HTTPS.

### 8. Créer l'utilisateur admin

```bash
php setup.php
```

### 9. Configuration SMTP (optionnel mais recommandé)

Pour utiliser SMTP au lieu de PHP mail() :

```bash
cd /var/www/gesec
composer require phpmailer/phpmailer
```

Puis configurez dans `config.php` :
```php
define('SMTP_HOST', 'smtp.votre-domaine.com');
define('SMTP_USER', 'noreply@votre-domaine.com');
define('SMTP_PASS', 'votre_mot_de_passe_smtp');
define('SMTP_PORT', 587);
```

### 10. Configuration du CRON pour les rappels mensuels

```bash
# Éditez le crontab
sudo crontab -e

# Ajoutez cette ligne pour exécuter le script mensuellement (le 1er de chaque mois à 9h)
0 9 1 * * /usr/bin/php /var/www/gesec/scripts/cron_reminders.php >> /var/www/gesec/storage/logs/cron.log 2>&1
```

## Vérification de l'installation

### Vérifier les prérequis PHP

Créez un fichier `info.php` dans `public/` (à supprimer après) :

```php
<?php phpinfo(); ?>
```

Accédez à `http://localhost/gesec/public/info.php` et vérifiez :
- PHP Version 8.0+
- PDO support
- pdo_mysql enabled
- mbstring enabled
- session enabled

### Tests de base

1. **Connexion** : Connectez-vous avec le compte admin
2. **Modules** : Vérifiez que tous les modules sont accessibles (Opportunités, Dossiers, Missions, Agents, Paiements)
3. **Création** : Testez la création d'une opportunité, d'un dossier, etc.
4. **Notifications** : Vérifiez que les notifications fonctionnent
5. **Email** : Testez l'envoi d'email via l'interface Admin > SMTP

## Dépannage

### Erreur de connexion à la base de données

- Vérifiez les identifiants dans `config.php`
- Vérifiez que MySQL est démarré
- Vérifiez que la base de données existe

### Erreur 500 / Page blanche

- Vérifiez les logs Apache : `/var/log/apache2/error.log`
- Vérifiez les permissions des dossiers
- Activez `display_errors` temporairement dans `config.php`

### Les modals ne s'ouvrent pas

- Vérifiez que Bootstrap JS est chargé (console navigateur)
- Vérifiez que JavaScript n'est pas bloqué

### Les images/feuilles de style ne se chargent pas

- Vérifiez que `BASE_URL` est correct dans `config.php`
- Vérifiez les permissions du dossier `public/assets/`

### Upload de fichiers ne fonctionne pas

- Vérifiez les permissions du dossier `storage/uploads/`
- Vérifiez `upload_max_filesize` et `post_max_size` dans php.ini

## Sécurité en production

1. ✅ Changez le mot de passe admin par défaut
2. ✅ Utilisez HTTPS (SSL/TLS)
3. ✅ Désactivez `display_errors` dans `config.php`
4. ✅ Utilisez des mots de passe forts pour MySQL
5. ✅ Limitez l'accès à phpMyAdmin (si utilisé)
6. ✅ Configurez un firewall (UFW)
7. ✅ Faites des sauvegardes régulières de la base de données
8. ✅ Mettez à jour régulièrement PHP et les dépendances

## Support

Pour toute question ou problème, consultez les logs :
- Logs Apache : `/var/log/apache2/error.log`
- Logs PHP : Vérifiez `php.ini` pour `error_log`
- Logs application : `storage/logs/` (si configuré)

