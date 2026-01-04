<?php
require_once __DIR__ . '/../config.php';
if (!Auth::check()) { header('Location: ' . url('login.php')); exit; }
$id = $_GET['id'] ?? null;
if (!$id) { header('Location: ' . url('paiements.php')); exit; }
$p = Database::fetch("SELECT * FROM paiements WHERE id = ?", [$id]);
if (!$p) { header('Location: ' . url('paiements.php')); exit; }
$dossiers = DossierClient::all();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    check_csrf();
    Database::execute("UPDATE paiements SET dossier_client_id = ?, montant_du = ?, montant_paye = ?, date_echeance = ?, statut = ? WHERE id = ?", [
        $_POST['dossier_client_id'], $_POST['montant_du'], $_POST['montant_paye'], $_POST['date_echeance'], $_POST['statut'], $id
    ]);
    header('Location: ' . url('paiements.php'));
    exit;
}
$title = 'Modifier paiement';
require __DIR__ . '/../templates/layout.php';
?>
<div class="card">
  <div class="card-body">
    <h3>Modifier paiement</h3>
    <form method="post">
      <?=csrf_input()?>
      <div class="mb-3"><label class="form-label">Dossier</label><select class="form-select" name="dossier_client_id"><?php foreach ($dossiers as $d): ?><option value="<?=$d['id']?>"<?= $p['dossier_client_id']==$d['id']?' selected':''?>><?=e($d['nom_client'])?></option><?php endforeach; ?></select></div>
      <div class="mb-3"><label class="form-label">Montant dû</label><input class="form-control" name="montant_du" value="<?=e($p['montant_du'])?>" required></div>
      <div class="mb-3"><label class="form-label">Montant payé</label><input class="form-control" name="montant_paye" value="<?=e($p['montant_paye'])?>"></div>
      <div class="mb-3"><label class="form-label">Date échéance</label><input type="date" class="form-control" name="date_echeance" value="<?=e($p['date_echeance'])?>"></div>
      <div class="mb-3"><label class="form-label">Statut</label><select class="form-select" name="statut"><option<?= $p['statut']=='payé'?' selected':''?>>payé</option><option<?= $p['statut']=='partiel'?' selected':''?>>partiel</option><option<?= $p['statut']=='en retard'?' selected':''?>>en retard</option></select></div>
      <div class="d-flex"><a class="btn btn-outline-secondary me-2" href="<?=url('paiements.php')?>">Annuler</a><button class="btn btn-primary">Enregistrer</button></div>
    </form>
  </div>
</div>
<?php require __DIR__ . '/../templates/footer.php'; ?>