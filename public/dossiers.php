<?php
require_once __DIR__ . '/../config.php';
if (!Auth::check()) { header('Location: ' . url('login.php')); exit; }

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'create') {
    check_csrf();
    $id = DossierClient::create([
        'nom_client' => $_POST['nom_client'],
        'contact_principal' => $_POST['contact_principal'],
        'adresse_site' => $_POST['adresse_site'],
        'telephone_email' => $_POST['telephone_email'],
        'statut' => $_POST['statut'] ?? 'nouveau',
        'notes' => $_POST['notes'] ?? ''
    ]);
    $u = Auth::user(); $uid = $u['id'] ?? null; log_event($uid, 'dossier', $id, 'create', ['nom' => $_POST['nom_client']]);
    header('Location: ' . url('dossiers.php'));
    exit;
}

$dossiers = DossierClient::all();
$title = 'Dossiers clients';
require __DIR__ . '/../templates/layout.php';
?>
<div class="d-flex align-items-center mb-3">
  <h3 class="me-auto">Dossiers clients</h3>
  <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addModal">Nouveau dossier</button>
</div>

<div class="card">
  <div class="card-body">
    <table class="table table-striped table-hover">
      <thead><tr><th>Client</th><th>Contact</th><th>Site</th><th>Statut</th><th>Date</th><th>Actions</th></tr></thead>
      <tbody>
        <?php foreach ($dossiers as $d): ?>
          <tr>
            <td><strong><?=e($d['nom_client'])?></strong></td>
            <td><?=e($d['contact_principal'])?></td>
            <td><?=e($d['adresse_site'])?></td>
            <td>
              <span class="badge bg-<?= $d['statut'] === 'terminé' ? 'success' : ($d['statut'] === 'en cours' ? 'primary' : 'secondary') ?>">
                <?=e($d['statut'])?>
              </span>
            </td>
            <td><small class="text-muted"><?=date('d/m/Y', strtotime($d['date_creation']))?></small></td>
            <td>
              <button type="button" class="btn btn-sm btn-outline-secondary edit-dossier-btn" data-bs-toggle="modal" data-bs-target="#editDossierModal" data-id="<?=$d['id']?>" data-nom_client="<?=e($d['nom_client'])?>" data-contact_principal="<?=e($d['contact_principal'])?>" data-adresse_site="<?=e($d['adresse_site'])?>" data-telephone_email="<?=e($d['telephone_email'])?>" data-statut="<?=e($d['statut'])?>" data-notes="<?=e($d['notes'])?>">Modifier</button>
              <form method="post" action="<?=url('delete_dossier.php')?>" style="display:inline">
                <?=csrf_input()?>
                <input type="hidden" name="id" value="<?=$d['id']?>">
                <button class="btn btn-sm btn-danger" onclick="return confirm('Supprimer ce dossier ?')">Supprimer</button>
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
          <h5 class="modal-title">Nouveau dossier client</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <div class="mb-3"><label class="form-label">Nom client</label><input class="form-control" name="nom_client" required></div>
          <div class="mb-3"><label class="form-label">Contact principal</label><input class="form-control" name="contact_principal"></div>
          <div class="mb-3"><label class="form-label">Adresse site</label><input class="form-control" name="adresse_site"></div>
          <div class="mb-3"><label class="form-label">Téléphone / Email</label><input class="form-control" name="telephone_email"></div>
          <div class="mb-3"><label class="form-label">Notes</label><textarea class="form-control" name="notes"></textarea></div>
        </div>
        <div class="modal-footer">
          <button class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
          <button class="btn btn-primary">Créer</button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- Edit Modal -->
<div class="modal fade" id="editDossierModal" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      <form method="post" id="editDossierForm">
        <?=csrf_input()?>
        <input type="hidden" name="id" id="editDossierId">
        <div class="modal-header">
          <h5 class="modal-title">Modifier dossier client</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <div class="mb-3"><label class="form-label">Nom client</label><input class="form-control" name="nom_client" id="editDossierNom" required></div>
          <div class="mb-3"><label class="form-label">Contact principal</label><input class="form-control" name="contact_principal" id="editDossierContact"></div>
          <div class="mb-3"><label class="form-label">Adresse site</label><input class="form-control" name="adresse_site" id="editDossierAdresse"></div>
          <div class="mb-3"><label class="form-label">Téléphone / Email</label><input class="form-control" name="telephone_email" id="editDossierTel"></div>
          <div class="mb-3"><label class="form-label">Statut</label><select class="form-select" name="statut" id="editDossierStatut"><option>nouveau</option><option>en cours</option><option>terminé</option></select></div>
          <div class="mb-3"><label class="form-label">Notes</label><textarea class="form-control" name="notes" id="editDossierNotes"></textarea></div>
        </div>
        <div class="modal-footer">
          <button class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
          <button class="btn btn-primary">Enregistrer</button>
        </div>
      </form>
    </div>
  </div>
</div>
<?php require __DIR__ . '/../templates/footer.php'; ?>