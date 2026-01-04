<?php
require_once __DIR__ . '/../config.php';
if (!Auth::check()) { header('Location: ' . url('login.php')); exit; }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    Database::execute("INSERT INTO agents (nom, prenom, contact, competences, disponibilite) VALUES (?, ?, ?, ?, ?)", [$_POST['nom'], $_POST['prenom'], $_POST['contact'], $_POST['competences'] ?? '', $_POST['disponibilite'] ?? 'disponible']);
    header('Location: ' . url('agents.php'));
    exit;
}
$agents = Database::fetchAll("SELECT * FROM agents ORDER BY nom");
$title = 'Agents';
require __DIR__ . '/../templates/layout.php';
?>
<div class="d-flex align-items-center mb-3">
  <h3 class="me-auto">Agents</h3>
  <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addModal">Nouvel agent</button>
</div>

<div class="card">
  <div class="card-body">
    <table class="table table-striped table-hover">
      <thead><tr><th>Nom</th><th>Contact</th><th>Compétences</th><th>Disponibilité</th><th>Actions</th></tr></thead>
      <tbody>
        <?php foreach ($agents as $a): ?>
          <tr>
            <td><strong><?=htmlspecialchars($a['prenom'].' '.$a['nom'])?></strong></td>
            <td><?=htmlspecialchars($a['contact'])?></td>
            <td><small><?=htmlspecialchars($a['competences'])?></small></td>
            <td>
              <span class="badge bg-<?= $a['disponibilite'] === 'disponible' ? 'success' : ($a['disponibilite'] === 'occupé' ? 'warning' : 'secondary') ?>">
                <?=htmlspecialchars($a['disponibilite'])?>
              </span>
            </td>
            <td>
              <button type="button" class="btn btn-sm btn-outline-secondary edit-agent-btn" data-bs-toggle="modal" data-bs-target="#editAgentModal" data-id="<?=$a['id']?>" data-nom="<?=e($a['nom'])?>" data-prenom="<?=e($a['prenom'])?>" data-contact="<?=e($a['contact'])?>" data-competences="<?=e($a['competences'])?>" data-disponibilite="<?=e($a['disponibilite'])?>">Modifier</button>
              <form method="post" action="<?=url('delete_agent.php')?>" style="display:inline">
                <?=csrf_input()?>
                <input type="hidden" name="id" value="<?=$a['id']?>">
                <button class="btn btn-sm btn-danger" onclick="return confirm('Supprimer cet agent ?')">Supprimer</button>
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
          <h5 class="modal-title">Nouvel agent</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <div class="mb-3"><label class="form-label">Nom</label><input class="form-control" name="nom" required></div>
          <div class="mb-3"><label class="form-label">Prénom</label><input class="form-control" name="prenom" required></div>
          <div class="mb-3"><label class="form-label">Contact</label><input class="form-control" name="contact"></div>
          <div class="mb-3"><label class="form-label">Compétences</label><input class="form-control" name="competences"></div>
          <div class="mb-3"><label class="form-label">Disponibilité</label><select class="form-select" name="disponibilite"><option>disponible</option><option>occupé</option><option>congé</option></select></div>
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
<div class="modal fade" id="editAgentModal" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      <form method="post" id="editAgentForm">
        <?=csrf_input()?>
        <input type="hidden" name="id" id="editAgentId">
        <div class="modal-header">
          <h5 class="modal-title">Modifier agent</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <div class="mb-3"><label class="form-label">Nom</label><input class="form-control" name="nom" id="editAgentNom" required></div>
          <div class="mb-3"><label class="form-label">Prénom</label><input class="form-control" name="prenom" id="editAgentPrenom" required></div>
          <div class="mb-3"><label class="form-label">Contact</label><input class="form-control" name="contact" id="editAgentContact"></div>
          <div class="mb-3"><label class="form-label">Compétences</label><input class="form-control" name="competences" id="editAgentCompetences"></div>
          <div class="mb-3"><label class="form-label">Disponibilité</label><select class="form-select" name="disponibilite" id="editAgentDisponibilite"><option>disponible</option><option>occupé</option><option>congé</option></select></div>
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