# GESEC - Système de gestion de sécurité

Application web complète pour gérer une entreprise de sécurité avec interface moderne, responsive et facile à utiliser.

## 🚀 Fonctionnalités

### Modules principaux
- **Opportunités** : Gestion des appels d'offre et clients directs avec workflow automatique
- **Dossiers Clients** : Gestion complète des dossiers clients avec filtres
- **Missions de Supervision** : Planification, affectation de superviseurs, rapports
- **Agents** : Gestion des agents avec disponibilités et compétences
- **Paiements** : Suivi des paiements avec récapitulatif mensuel et rappels automatiques
- **Utilisateurs** : Gestion des utilisateurs (admin, superviseur, agent)

### Fonctionnalités avancées
- **Dashboard interactif** : Graphiques et statistiques avec filtres (site, superviseur, statut)
- **Recherche globale** : Recherche dans toutes les entités (dossiers, missions, agents, paiements)
- **Notifications** : Système de notifications internes + emails
- **Workflow automatique** :
  - Création automatique de dossier client depuis opportunité acceptée
  - Notifications automatiques aux superviseurs et agents
  - Rappels automatiques de paiements
- **Audit et sécurité** : Journalisation des actions, protection CSRF, sécurisation des uploads

## 📋 Prérequis

- **PHP 8.0+** (PDO, mbstring, session)
- **MySQL 5.7+** ou **MariaDB 10.3+**
- **Apache 2.4+** avec mod_rewrite
- **Composer** (optionnel, pour PHPMailer/SMTP)

## ⚡ Installation rapide

### Sur XAMPP/WAMP (Local)

1. **Copier les fichiers** dans `C:\xampp\htdocs\gesec` (ou équivalent)
2. **Importer la base de données** :
   - Via phpMyAdmin : Importer `migrations/schema.sql`
   - Ou en ligne de commande : `mysql -u root -p < migrations/schema.sql`
3. **Configurer l'application** :
   ```bash
   cp config.example.php config.php
   # Éditez config.php avec vos paramètres
   ```
4. **Créer l'admin** : `php setup.php`
5. **Accéder** : `http://localhost/gesec/public`
   - Email : `admin@example.com`
   - Mot de passe : `Admin123!`

📖 **Guide d'installation complet** : Voir [INSTALL.md](INSTALL.md) pour les instructions détaillées (local et production).

## 🏗️ Structure du projet

```
gesec/
├── config.php              # Configuration (créer à partir de config.example.php)
├── config.example.php      # Template de configuration
├── setup.php               # Script d'installation
├── migrations/
│   └── schema.sql          # Schéma de base de données
├── public/                 # Point d'entrée public
│   ├── index.php
│   ├── login.php
│   ├── dashboard.php
│   ├── *.php               # Pages de l'application
│   └── assets/             # CSS, JS, images
├── src/                    # Code source
│   ├── Database.php        # Gestion de la base de données
│   ├── Auth.php            # Authentification
│   ├── Mailer.php          # Envoi d'emails
│   ├── helpers.php         # Fonctions utilitaires
│   └── Models/             # Modèles de données
├── storage/
│   ├── uploads/            # Fichiers uploadés
│   └── logs/               # Logs de l'application
├── templates/
│   ├── layout.php          # Template principal
│   ├── footer.php          # Footer
│   └── emails/             # Templates d'emails
└── scripts/
    ├── cron_reminders.php  # Script CRON pour rappels
    └── test_mail.php       # Test d'envoi d'email
```

## 🔒 Sécurité

- ✅ Protection CSRF sur tous les formulaires
- ✅ Requêtes préparées PDO (protection SQL injection)
- ✅ Hashage des mots de passe (bcrypt)
- ✅ Validation et nettoyage des entrées
- ✅ Fichiers .htaccess pour protéger storage/ et migrations/
- ✅ Séparation des rôles (admin, superviseur, agent)
- ✅ Journalisation des actions (audit_logs)

## 📧 Configuration Email

### PHP mail() (par défaut)
Fonctionne directement, configurez `MAIL_FROM` dans `config.php`.

### SMTP (recommandé pour production)
1. Installer PHPMailer : `composer require phpmailer/phpmailer`
2. Configurer dans `config.php` :
   ```php
   define('SMTP_HOST', 'smtp.votre-domaine.com');
   define('SMTP_USER', 'noreply@votre-domaine.com');
   define('SMTP_PASS', 'votre_mot_de_passe');
   define('SMTP_PORT', 587);
   ```

Tester l'envoi : `php scripts/test_mail.php votre@email.com`

## 📊 Dashboard

Le dashboard offre :
- **Statistiques en temps réel** : Missions en cours, agents disponibles, paiements en retard
- **Graphiques** : Évolution des missions (6 mois), répartition par statut
- **Filtres** : Par site (dossier), superviseur, statut de mission
- **Récapitulatif mensuel** : Statistiques détaillées des paiements

## 🔔 Notifications

- **Notifications internes** : Système de notifications dans l'interface
- **Emails automatiques** : 
  - Affectation de superviseur à une mission
  - Affectation d'agents à une mission
  - Rappels de paiements en retard
- **Templates d'emails** : Templates HTML et texte personnalisables

## 📝 Workflow

1. **Opportunité** → Si acceptée → **Dossier Client** créé automatiquement
2. **Dossier Client** → Création de **Missions**
3. **Mission** → Affectation d'un **Superviseur** → Notification automatique
4. **Mission** → Rapport complété → **Agents** proposés automatiquement
5. **Agents** → Affectation → Notifications internes + emails
6. **Paiements** → Rappels automatiques mensuels via CRON

## 🛠️ Maintenance

### Sauvegarde de la base de données
```bash
mysqldump -u user -p gesec > backup_$(date +%Y%m%d).sql
```

### CRON pour rappels mensuels
```bash
0 9 1 * * /usr/bin/php /chemin/vers/gesec/scripts/cron_reminders.php
```

### Logs
- Logs Apache : `/var/log/apache2/error.log`
- Logs application : `storage/logs/`
- Logs audit : Accessible via Admin > Audit

## 📚 Documentation

- **[INSTALL.md](INSTALL.md)** : Guide d'installation détaillé (local et production)
- **config.example.php** : Template de configuration commenté

## 🆘 Support & Dépannage

Consultez [INSTALL.md](INSTALL.md) pour :
- Guide de dépannage
- Vérification des prérequis
- Configuration SSL/HTTPS
- Optimisations de sécurité

## 📄 Licence

Ce projet est fourni tel quel pour usage interne.

## 👥 Rôles et permissions

- **Admin** : Accès complet (gestion utilisateurs, SMTP, audit)
- **Superviseur** : Gestion des missions, affectation d'agents
- **Agent** : Consultation des missions assignées

---

**Note** : N'oubliez pas de changer le mot de passe admin par défaut après la première connexion !

