<?php
require_once __DIR__ . '/../config.php';
if (!Auth::check()) { header('Location: ' . url('login.php')); exit; }
$id = $_GET['id'] ?? null;
if (!$id) { header('Location: ' . url('dossiers.php')); exit; }
$d = DossierClient::find($id);
if (!$d) { header('Location: ' . url('dossiers.php')); exit; }
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    check_csrf();
    Database::execute("UPDATE dossiers_clients SET nom_client = ?, contact_principal = ?, adresse_site = ?, telephone_email = ?, statut = ?, notes = ? WHERE id = ?", [
        $_POST['nom_client'], $_POST['contact_principal'], $_POST['adresse_site'], $_POST['telephone_email'], $_POST['statut'], $_POST['notes'], $id
    ]);
    header('Location: ' . url('dossiers.php'));
    exit;
}
$title = 'Modifier dossier';
require __DIR__ . '/../templates/layout.php';
?>
<div class="card">
  <div class="card-body">
    <h3>Modifier dossier</h3>
    <form method="post">
      <?=csrf_input()?>
      <div class="mb-3"><label class="form-label">Nom client</label><input class="form-control" name="nom_client" value="<?=e($d['nom_client'])?>" required></div>
      <div class="mb-3"><label class="form-label">Contact principal</label><input class="form-control" name="contact_principal" value="<?=e($d['contact_principal'])?>"></div>
      <div class="mb-3"><label class="form-label">Adresse site</label><input class="form-control" name="adresse_site" value="<?=e($d['adresse_site'])?>"></div>
      <div class="mb-3"><label class="form-label">Téléphone / Email</label><input class="form-control" name="telephone_email" value="<?=e($d['telephone_email'])?>"></div>
      <div class="mb-3"><label class="form-label">Statut</label><select class="form-select" name="statut"><option<?= $d['statut']=='nouveau'?' selected':''?>>nouveau</option><option<?= $d['statut']=='en cours'?' selected':''?>>en cours</option><option<?= $d['statut']=='terminé'?' selected':''?>>terminé</option></select></div>
      <div class="mb-3"><label class="form-label">Notes</label><textarea class="form-control" name="notes"><?=e($d['notes'])?></textarea></div>
      <div class="d-flex"><a class="btn btn-outline-secondary me-2" href="<?=url('dossiers.php')?>">Annuler</a><button class="btn btn-primary">Enregistrer</button></div>
    </form>
  </div>
</div>
<?php require __DIR__ . '/../templates/footer.php'; ?>