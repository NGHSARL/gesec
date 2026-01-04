<?php
require_once __DIR__ . '/../config.php';
if (!Auth::check()) { header('Location: ' . url('login.php')); exit; }
$id = $_GET['id'] ?? null;
if (!$id) { header('Location: ' . url('missions.php')); exit; }
$m = Mission::find($id);
if (!$m) { header('Location: ' . url('missions.php')); exit; }
$dossiers = DossierClient::all();
$superviseurs = Database::fetchAll("SELECT id, nom, prenom FROM users WHERE role = 'superviseur'");
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    check_csrf();
    Database::execute("UPDATE missions_supervision SET dossier_client_id = ?, nom_mission = ?, date_planification = ?, superviseur_id = ?, besoins_materiels = ?, besoins_humains = ?, statut = ? WHERE id = ?", [
        $_POST['dossier_client_id'], $_POST['nom_mission'], $_POST['date_planification'] ?: null, $_POST['superviseur_id'] ?: null, $_POST['besoins_materiels'], $_POST['besoins_humains'], $_POST['statut'], $id
    ]);
    // notify superviseur about assignment if changed
    if (!empty($_POST['superviseur_id'])) {
        $payload = ['mission' => ['id' => $id, 'titre' => $_POST['nom_mission']]];
        Mailer::notifyUser($_POST['superviseur_id'], 'mission', $payload);
    }
    header('Location: ' . url('missions.php'));
    exit;
}
$title = 'Modifier mission';
require __DIR__ . '/../templates/layout.php';
?>
<div class="card">
  <div class="card-body">
    <h3>Modifier mission</h3>
    <form method="post">
      <?=csrf_input()?>
      <div class="mb-3"><label class="form-label">Dossier</label><select class="form-select" name="dossier_client_id"><?php foreach ($dossiers as $d): ?><option value="<?=$d['id']?>"<?= $m['dossier_client_id']==$d['id']?' selected':''?>><?=e($d['nom_client'])?></option><?php endforeach; ?></select></div>
      <div class="mb-3"><label class="form-label">Nom mission</label><input class="form-control" name="nom_mission" value="<?=e($m['nom_mission'])?>" required></div>
      <div class="mb-3"><label class="form-label">Date planification</label><input type="date" class="form-control" name="date_planification" value="<?=e($m['date_planification'])?>"></div>
      <div class="mb-3"><label class="form-label">Superviseur</label><select class="form-select" name="superviseur_id"><option value="">--</option><?php foreach ($superviseurs as $s): ?><option value="<?=$s['id']?>"<?= $m['superviseur_id']==$s['id']?' selected':''?>><?=e($s['prenom'].' '.$s['nom'])?></option><?php endforeach; ?></select></div>
      <div class="mb-3"><label class="form-label">Besoins matériels</label><textarea class="form-control" name="besoins_materiels"><?=e($m['besoins_materiels'])?></textarea></div>
      <div class="mb-3"><label class="form-label">Besoins humains</label><textarea class="form-control" name="besoins_humains"><?=e($m['besoins_humains'])?></textarea></div>
      <div class="mb-3"><label class="form-label">Statut</label><select class="form-select" name="statut"><option<?= $m['statut']=='en attente'?' selected':''?>>en attente</option><option<?= $m['statut']=='en cours'?' selected':''?>>en cours</option><option<?= $m['statut']=='terminé'?' selected':''?>>terminé</option></select></div>
      <div class="d-flex"><a class="btn btn-outline-secondary me-2" href="<?=url('missions.php')?>">Annuler</a><button class="btn btn-primary">Enregistrer</button></div>
    </form>
  </div>
</div>
<?php require __DIR__ . '/../templates/footer.php'; ?>