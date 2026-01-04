<?php
require_once __DIR__ . '/../config.php';
if (!Auth::check()) { header('Location: ' . url('login.php')); exit; }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // simple validation
    $nom = $_POST['nom'] ?? '';
    $type = $_POST['type'] ?? 'client direct';
    $contact = $_POST['contact_client'] ?? '';
    $statut = $_POST['statut'] ?? 'en attente';
    
    Database::execute("INSERT INTO opportunites (nom, type, contact_client, date_creation, statut) VALUES (?, ?, ?, NOW(), ?)", [$nom, $type, $contact, $statut]);
    $last = Database::lastInsertId();
    $u = Auth::user(); $uid = $u['id'] ?? null; log_event($uid, 'opportunite', $last, 'create', ['nom' => $nom, 'statut' => $statut]);
    if (in_array($statut, ['acceptée','client direct'])) {
        // Check if a dossier with this name already exists
        $existing = Database::fetch("SELECT id FROM dossiers_clients WHERE nom_client = ? LIMIT 1", [$nom]);
        if (!$existing) {
            Database::execute("INSERT INTO dossiers_clients (nom_client, contact_principal, adresse_site, telephone_email, statut, date_creation) VALUES (?, ?, ?, ?, 'nouveau', NOW())", [$nom, $contact, '', '']);
            $dlast = Database::lastInsertId();
            log_event($uid, 'dossier', $dlast, 'create_auto_from_opportunite', ['opportunite_id' => $last]);
        }
    }
    header('Location: ' . url('opportunites.php'));
    exit;
}
$ops = Database::fetchAll("SELECT * FROM opportunites ORDER BY date_creation DESC");
$title = 'Opportunités';
require __DIR__ . '/../templates/layout.php';
?>
<div class="d-flex align-items-center mb-3">
  <h3 class="me-auto">Opportunités</h3>
  <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addModal">Nouvelle opportunité</button>
</div>

<div class="card">
  <div class="card-body">
    <table class="table table-striped table-hover">
      <thead><tr><th>Nom</th><th>Type</th><th>Contact</th><th>Statut</th><th>Date</th><th>Actions</th></tr></thead>
      <tbody>
        <?php foreach ($ops as $o): ?>
          <tr>
            <td><strong><?=htmlspecialchars($o['nom'])?></strong></td>
            <td><span class="badge bg-info"><?=htmlspecialchars($o['type'])?></span></td>
            <td><?=htmlspecialchars($o['contact_client'])?></td>
            <td>
              <span class="badge bg-<?= $o['statut'] === 'acceptée' || $o['statut'] === 'client direct' ? 'success' : ($o['statut'] === 'refusée' ? 'danger' : 'warning') ?>">
                <?=htmlspecialchars($o['statut'])?>
              </span>
            </td>
            <td><small class="text-muted"><?=date('d/m/Y', strtotime($o['date_creation']))?></small></td>
            <td>
              <button type="button" class="btn btn-sm btn-outline-secondary edit-op-btn" data-bs-toggle="modal" data-bs-target="#editOpModal" data-id="<?=$o['id']?>" data-nom="<?=e($o['nom'])?>" data-type="<?=e($o['type'])?>" data-contact="<?=e($o['contact_client'])?>" data-statut="<?=e($o['statut'])?>">Modifier</button>
              <form method="post" action="<?=url('delete_opportunite.php')?>" style="display:inline">
                <?=csrf_input()?>
                <input type="hidden" name="id" value="<?=$o['id']?>">
                <button class="btn btn-sm btn-danger" onclick="return confirm('Supprimer cette opportunité ?')">Supprimer</button>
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
        <div class="modal-header">
          <h5 class="modal-title">Nouvelle opportunité</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <div class="mb-3"><label class="form-label">Nom</label><input class="form-control" name="nom" required></div>
          <div class="mb-3"><label class="form-label">Type</label><select class="form-select" name="type"><option>appel d\'offre</option><option>client direct</option></select></div>
          <div class="mb-3"><label class="form-label">Contact client</label><input class="form-control" name="contact_client"></div>
          <div class="mb-3"><label class="form-label">Statut</label><select class="form-select" name="statut"><option>en attente</option><option>acceptée</option><option>refusée</option><option>client direct</option></select></div>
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
<div class="modal fade" id="editOpModal" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      <form method="post" id="editOpForm">
        <?=csrf_input()?>
        <input type="hidden" name="id" id="editOpId">
        <div class="modal-header">
          <h5 class="modal-title">Modifier opportunité</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <div class="mb-3"><label class="form-label">Nom</label><input class="form-control" name="nom" id="editOpNom" required></div>
          <div class="mb-3"><label class="form-label">Type</label><select class="form-select" name="type" id="editOpType"><option>appel d\'offre</option><option>client direct</option></select></div>
          <div class="mb-3"><label class="form-label">Contact client</label><input class="form-control" name="contact_client" id="editOpContact"></div>
          <div class="mb-3"><label class="form-label">Statut</label><select class="form-select" name="statut" id="editOpStatut"><option>en attente</option><option>acceptée</option><option>refusée</option><option>client direct</option></select></div>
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