<?php
require_once __DIR__ . '/../config.php';
if (!Auth::check()) { header('Location: ' . url('login.php')); exit; }

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action']==='create') {
    check_csrf();
    // Basic validation
    $dossier_id = intval($_POST['dossier_client_id'] ?? 0);
    $nom_mission = trim($_POST['nom_mission'] ?? '');
    $date_plan = trim($_POST['date_planification'] ?? '');
    $superviseur_id = !empty($_POST['superviseur_id']) ? intval($_POST['superviseur_id']) : null;

    if ($dossier_id <= 0 || $nom_mission === '') {
        header('Location: ' . url('missions.php'));
        exit;
    }
    // validate date if provided
    if ($date_plan !== '' && !preg_match('/^\d{4}-\d{2}-\d{2}$/', $date_plan)) {
        $date_plan = null;
    }

    $id = Mission::create([
        'dossier_client_id' => $dossier_id,
        'nom_mission' => $nom_mission,
        'date_planification' => $date_plan ?: null,
        'superviseur_id' => $superviseur_id,
        'besoins_materiels' => $_POST['besoins_materiels'] ?? '',
        'besoins_humains' => $_POST['besoins_humains'] ?? '',
        'statut' => 'en attente'
    ]);
    $u = Auth::user(); $uid = $u['id'] ?? null; log_event($uid, 'mission', $id, 'create', ['nom' => $nom_mission, 'dossier_id' => $dossier_id]);
    header('Location: ' . url('missions.php'));
    exit;
}

$missions = Mission::all();
$dossiers = DossierClient::all();
$superviseurs = Database::fetchAll("SELECT id, nom, prenom FROM users WHERE role = 'superviseur'");
$title = 'Missions';
require __DIR__ . '/../templates/layout.php';
?>
<div class="d-flex align-items-center mb-3">
  <h3 class="me-auto">Missions</h3>
  <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addModal">Nouvelle mission</button>
</div>

<div class="card">
  <div class="card-body">
    <table class="table table-striped table-hover">
      <thead><tr><th>Mission</th><th>Dossier</th><th>Superviseur</th><th>Date</th><th>Statut</th><th>Actions</th></tr></thead>
      <tbody>
        <?php foreach ($missions as $m): ?>
          <tr>
            <td><strong><?=e($m['nom_mission'])?></strong></td>
            <td><?=e($m['nom_client'])?></td>
            <td><?=e($m['superviseur_prenom'].' '.$m['superviseur_nom'])?></td>
            <td><small class="text-muted"><?= $m['date_planification'] ? date('d/m/Y', strtotime($m['date_planification'])) : '-' ?></small></td>
            <td>
              <span class="badge bg-<?= $m['statut'] === 'terminé' ? 'success' : ($m['statut'] === 'en cours' ? 'primary' : 'warning') ?>">
                <?=e($m['statut'])?>
              </span>
            </td>
            <td>
              <a class="btn btn-sm btn-outline-secondary" href="<?=url('assign_agents_page.php?mission_id='.$m['id'])?>">Affecter agents</a>
              <button type="button" class="btn btn-sm btn-outline-secondary edit-mission-btn" data-bs-toggle="modal" data-bs-target="#editMissionModal" data-id="<?=$m['id']?>" data-dossier="<?=e($m['dossier_client_id'] ?? '')?>" data-nom="<?=e($m['nom_mission'])?>" data-date="<?=e($m['date_planification'])?>" data-superviseur="<?=e($m['superviseur_id'] ?? '')?>" data-besoins-materiels="<?=e($m['besoins_materiels'])?>" data-besoins-humains="<?=e($m['besoins_humains'])?>" data-statut="<?=e($m['statut'])?>">Modifier</button>
              <button type="button" class="btn btn-sm btn-outline-primary upload-report-btn" data-bs-toggle="modal" data-bs-target="#uploadReportModal" data-id="<?=$m['id']?>">Uploader rapport</button>
              <form method="post" action="<?=url('delete_mission.php')?>" style="display:inline">
                <?=csrf_input()?>
                <input type="hidden" name="id" value="<?=$m['id']?>">
                <button class="btn btn-sm btn-danger" onclick="return confirm('Supprimer cette mission ?')">Supprimer</button>
              </form>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<!-- Add Modal -->
<div class="modal fade" id="addModal" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      <form method="post">
        <?=csrf_input()?>
        <input type="hidden" name="action" value="create">
        <div class="modal-header">
          <h5 class="modal-title">Nouvelle mission</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <div class="mb-3"><label class="form-label">Dossier</label><select class="form-select" name="dossier_client_id"><?php foreach ($dossiers as $d): ?><option value="<?=$d['id']?>"><?=e($d['nom_client'])?></option><?php endforeach; ?></select></div>
          <div class="mb-3"><label class="form-label">Nom mission</label><input class="form-control" name="nom_mission" required></div>
          <div class="mb-3"><label class="form-label">Date planification</label><input type="date" class="form-control" name="date_planification"></div>
          <div class="mb-3"><label class="form-label">Superviseur</label><select class="form-select" name="superviseur_id"><option value="">--</option><?php foreach ($superviseurs as $s): ?><option value="<?=$s['id']?>"><?=e($s['prenom'].' '.$s['nom'])?></option><?php endforeach; ?></select></div>
          <div class="mb-3"><label class="form-label">Besoins matériels</label><textarea class="form-control" name="besoins_materiels"></textarea></div>
          <div class="mb-3"><label class="form-label">Besoins humains</label><textarea class="form-control" name="besoins_humains"></textarea></div>
        </div>
        <div class="modal-footer">
          <button class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
          <button class="btn btn-primary">Créer</button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- Edit Mission Modal -->
<div class="modal fade" id="editMissionModal" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      <form method="post" id="editMissionForm">
        <?=csrf_input()?>
        <input type="hidden" name="id" id="editMissionId">
        <div class="modal-header">
          <h5 class="modal-title">Modifier mission</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <div class="mb-3"><label class="form-label">Dossier</label><select class="form-select" name="dossier_client_id" id="editMissionDossier"><?php foreach ($dossiers as $d): ?><option value="<?=$d['id']?>"><?=e($d['nom_client'])?></option><?php endforeach; ?></select></div>
          <div class="mb-3"><label class="form-label">Nom mission</label><input class="form-control" name="nom_mission" id="editMissionNom" required></div>
          <div class="mb-3"><label class="form-label">Date planification</label><input type="date" class="form-control" name="date_planification" id="editMissionDate"></div>
          <div class="mb-3"><label class="form-label">Superviseur</label><select class="form-select" name="superviseur_id" id="editMissionSuperviseur"><option value="">--</option><?php foreach ($superviseurs as $s): ?><option value="<?=$s['id']?>"><?=e($s['prenom'].' '.$s['nom'])?></option><?php endforeach; ?></select></div>
          <div class="mb-3"><label class="form-label">Besoins matériels</label><textarea class="form-control" name="besoins_materiels" id="editMissionMat"></textarea></div>
          <div class="mb-3"><label class="form-label">Besoins humains</label><textarea class="form-control" name="besoins_humains" id="editMissionHum"></textarea></div>
          <div class="mb-3"><label class="form-label">Statut</label><select class="form-select" name="statut" id="editMissionStatut"><option>en attente</option><option>en cours</option><option>terminé</option></select></div>
        </div>
        <div class="modal-footer">
          <button class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
          <button class="btn btn-primary">Enregistrer</button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- Upload Report Modal -->
<div class="modal fade" id="uploadReportModal" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      <form method="post" enctype="multipart/form-data" action="<?=url('upload_report.php')?>">
        <?=csrf_input()?>
        <input type="hidden" name="mission_id" id="uploadMissionId">
        <div class="modal-header">
          <h5 class="modal-title">Uploader un rapport</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <div class="mb-3"><input type="file" name="file" required></div>
        </div>
        <div class="modal-footer">
          <button class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
          <button class="btn btn-primary">Uploader</button>
        </div>
      </form>
    </div>
  </div>
</div>
<?php require __DIR__ . '/../templates/footer.php'; ?>