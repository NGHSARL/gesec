<?php
require_once __DIR__ . '/../config.php';
if (!Auth::check()) { header('Location: ' . url('login.php')); exit; }
$id = $_GET['id'] ?? null;
if (!$id) { header('Location: ' . url('agents.php')); exit; }
$a = Agent::find($id);
if (!$a) { header('Location: ' . url('agents.php')); exit; }
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    check_csrf();
    Database::execute("UPDATE agents SET nom = ?, prenom = ?, contact = ?, competences = ?, disponibilite = ? WHERE id = ?", [$_POST['nom'], $_POST['prenom'], $_POST['contact'], $_POST['competences'], $_POST['disponibilite'], $id]);
    header('Location: ' . url('agents.php'));
    exit;
}
$title = 'Modifier agent';
require __DIR__ . '/../templates/layout.php';
?>
<div class="card">
  <div class="card-body">
    <h3>Modifier agent</h3>
    <form method="post">
      <?=csrf_input()?>
      <div class="mb-3"><label class="form-label">Nom</label><input class="form-control" name="nom" value="<?=e($a['nom'])?>" required></div>
      <div class="mb-3"><label class="form-label">Prénom</label><input class="form-control" name="prenom" value="<?=e($a['prenom'])?>" required></div>
      <div class="mb-3"><label class="form-label">Contact</label><input class="form-control" name="contact" value="<?=e($a['contact'])?>"></div>
      <div class="mb-3"><label class="form-label">Compétences</label><input class="form-control" name="competences" value="<?=e($a['competences'])?>"></div>
      <div class="mb-3"><label class="form-label">Disponibilité</label><select class="form-select" name="disponibilite"><option<?= $a['disponibilite']=='disponible'?' selected':''?>>disponible</option><option<?= $a['disponibilite']=='occupé'?' selected':''?>>occupé</option><option<?= $a['disponibilite']=='congé'?' selected':''?>>congé</option></select></div>
      <div class="d-flex"><a class="btn btn-outline-secondary me-2" href="<?=url('agents.php')?>">Annuler</a><button class="btn btn-primary">Enregistrer</button></div>
    </form>
  </div>
</div>
<?php require __DIR__ . '/../templates/footer.php'; ?>