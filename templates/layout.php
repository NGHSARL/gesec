<?php
// templates/layout.php
if (!defined('BASE_LAYOUT_INCLUDED')) define('BASE_LAYOUT_INCLUDED', true);
$user = Auth::user();
?>
<!doctype html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?php echo APP_NAME; ?> - <?=@$title?:''?></title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
  <link href="<?=url('assets/css/styles.css')?>" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
  <div class="container-fluid">
    <a class="navbar-brand" href="<?=url('dashboard.php')?>"><?=APP_NAME?></a>
    <div class="collapse navbar-collapse">
      <?php $unread = 0; if (Auth::check()) { $r = Database::fetch("SELECT COUNT(*) as c FROM notifications WHERE user_id = ? AND lu = 0", [$_SESSION['user']['id']]); $unread = $r['c'] ?? 0; } ?>
      <ul class="navbar-nav me-auto">
        <li class="nav-item"><a class="nav-link" href="<?=url('dashboard.php')?>"><i class="bi bi-speedometer2"></i> Tableau de bord</a></li>
        <li class="nav-item"><a class="nav-link" href="<?=url('opportunites.php')?>"><i class="bi bi-briefcase"></i> Opportunités</a></li>
        <li class="nav-item"><a class="nav-link" href="<?=url('dossiers.php')?>"><i class="bi bi-folder"></i> Dossiers</a></li>
        <li class="nav-item"><a class="nav-link" href="<?=url('missions.php')?>"><i class="bi bi-clipboard-check"></i> Missions</a></li>
        <li class="nav-item"><a class="nav-link" href="<?=url('agents.php')?>"><i class="bi bi-people"></i> Agents</a></li>
        <li class="nav-item"><a class="nav-link" href="<?=url('paiements.php')?>"><i class="bi bi-currency-euro"></i> Paiements</a></li>
      </ul>
      <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a class="nav-link" href="<?=url('search.php')?>"><i class="bi bi-search"></i> Recherche</a></li>
        <li class="nav-item"><a class="nav-link position-relative" href="<?=url('notifications.php')?>"><i class="bi bi-bell"></i> Notifications <?php if ($unread): ?><span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger"><?=$unread?></span><?php endif; ?></a></li>
        <?php if (Auth::isAdmin()): ?>
          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle" href="#" id="adminDropdown" role="button" data-bs-toggle="dropdown">
              <i class="bi bi-gear"></i> Admin
            </a>
            <ul class="dropdown-menu">
              <li><a class="dropdown-item" href="<?=url('users.php')?>"><i class="bi bi-people"></i> Utilisateurs</a></li>
              <li><hr class="dropdown-divider"></li>
              <li><a class="dropdown-item" href="<?=url('admin_smtp.php')?>">SMTP</a></li>
              <li><a class="dropdown-item" href="<?=url('admin_email_templates.php')?>">Templates</a></li>
              <li><a class="dropdown-item" href="<?=url('admin_audit.php')?>">Audit</a></li>
            </ul>
          </li>
        <?php endif; ?>
        <li class="nav-item"><a class="nav-link" href="<?=url('logout.php')?>"><i class="bi bi-box-arrow-right"></i> Déconnexion</a></li>
      </ul>
    </div>
  </div>
</nav>
<div class="container mt-4">