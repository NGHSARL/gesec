<?php
require_once __DIR__ . '/../config.php';
if (!Auth::check()) { header('Location: ' . url('login.php')); exit; }
$mission_id = $_GET['mission_id'] ?? null;
if (!$mission_id) { header('Location: ' . url('missions.php')); exit; }
$mission = Mission::find($mission_id);
$available = Agent::available();
$title = 'Affecter agents';
require __DIR__ . '/../templates/layout.php';
?>
<div class="mb-3">
  <h3>Affecter agents à : <?=e($mission['nom_mission'])?></h3>
</div>
<form method="post" action="<?=url('assign_agents.php')?>">
  <?=csrf_input()?>
  <input type="hidden" name="mission_id" value="<?=e($mission_id)?>">
  <div class="mb-3">
    <label class="form-label">Agents disponibles</label>
    <div class="list-group">
      <?php foreach ($available as $a): ?>
        <label class="list-group-item"><input type="checkbox" name="agents[]" value="<?=$a['id']?>"> <?=e($a['nom'].' '.$a['prenom'])?> — <?=e($a['competences'])?></label>
      <?php endforeach; ?>
    </div>
  </div>
  <div class="mb-3">
    <button class="btn btn-primary">Affecter sélection</button>
    <a class="btn btn-outline-secondary" href="<?=url('missions.php')?>">Retour</a>
  </div>
</form>
<?php require __DIR__ . '/../templates/footer.php'; ?>