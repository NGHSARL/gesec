<?php
require_once __DIR__ . '/../config.php';
if (!Auth::check()) { header('Location: ' . url('login.php')); exit; }
$id = $_GET['id'] ?? null;
if (!$id) { header('Location: ' . url('opportunites.php')); exit; }
$op = Database::fetch("SELECT * FROM opportunites WHERE id = ?", [$id]);
if (!$op) { header('Location: ' . url('opportunites.php')); exit; }
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    check_csrf();
    $nom = $_POST['nom'] ?? $op['nom'];
    $type = $_POST['type'] ?? $op['type'];
    $contact = $_POST['contact_client'] ?? $op['contact_client'];
    $statut = $_POST['statut'] ?? $op['statut'];
    $old_statut = $op['statut'];
    Database::execute("UPDATE opportunites SET nom = ?, type = ?, contact_client = ?, statut = ? WHERE id = ?", [$nom, $type, $contact, $statut, $id]);
    // if accepted -> create dossier (only if status changed to accepted/client direct and no dossier exists yet)
    if (in_array($statut, ['acceptée','client direct']) && !in_array($old_statut, ['acceptée','client direct'])) {
        // Check if a dossier with this name already exists
        $existing = Database::fetch("SELECT id FROM dossiers_clients WHERE nom_client = ? LIMIT 1", [$nom]);
        if (!$existing) {
            Database::execute("INSERT INTO dossiers_clients (nom_client, contact_principal, adresse_site, telephone_email, statut, date_creation) VALUES (?, ?, ?, ?, 'nouveau', NOW())", [$nom, $contact, '', '']);
            $dlast = Database::lastInsertId();
            $u = Auth::user(); $uid = $u['id'] ?? null;
            log_event($uid, 'dossier', $dlast, 'create_auto_from_opportunite', ['opportunite_id' => $id]);
        }
    }
    header('Location: ' . url('opportunites.php'));
    exit;
}
$title = 'Modifier opportunité';
require __DIR__ . '/../templates/layout.php';
?>
<div class="card">
  <div class="card-body">
    <h3>Modifier opportunité</h3>
    <form method="post">
      <?=csrf_input()?>
      <div class="mb-3"><label class="form-label">Nom</label><input class="form-control" name="nom" value="<?=e($op['nom'])?>" required></div>
      <div class="mb-3"><label class="form-label">Type</label><input class="form-control" name="type" value="<?=e($op['type'])?>"></div>
      <div class="mb-3"><label class="form-label">Contact client</label><input class="form-control" name="contact_client" value="<?=e($op['contact_client'])?>"></div>
      <div class="mb-3"><label class="form-label">Statut</label><select class="form-select" name="statut"><option<?= $op['statut']=='en attente'?' selected':''?>>en attente</option><option<?= $op['statut']=='acceptée'?' selected':''?>>acceptée</option><option<?= $op['statut']=='refusée'?' selected':''?>>refusée</option><option<?= $op['statut']=='client direct'?' selected':''?>>client direct</option></select></div>
      <div class="d-flex"><a class="btn btn-outline-secondary me-2" href="<?=url('opportunites.php')?>">Annuler</a><button class="btn btn-primary">Enregistrer</button></div>
    </form>
  </div>
</div>
<?php require __DIR__ . '/../templates/footer.php'; ?>