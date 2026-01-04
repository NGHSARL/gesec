<?php
require_once __DIR__ . '/../config.php';
if (!Auth::isAdmin()) { header('Location: ' . url('login.php')); exit; }

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'create') {
    check_csrf();
    $nom = trim($_POST['nom'] ?? '');
    $prenom = trim($_POST['prenom'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $role = $_POST['role'] ?? 'agent';
    
    if ($nom && $prenom && $email && $password) {
        // Check if email already exists
        $existing = Database::fetch("SELECT id FROM users WHERE email = ?", [$email]);
        if (!$existing) {
            $id = User::create([
                'nom' => $nom,
                'prenom' => $prenom,
                'email' => $email,
                'password' => $password,
                'role' => $role
            ]);
            $u = Auth::user(); $uid = $u['id'] ?? null;
            log_event($uid, 'user', $id, 'create', ['email' => $email, 'role' => $role]);
        }
    }
    header('Location: ' . url('users.php'));
    exit;
}

$users = User::all();
$title = 'Gestion des utilisateurs';
require __DIR__ . '/../templates/layout.php';
?>
<div class="d-flex align-items-center mb-3">
  <h3 class="me-auto">Gestion des utilisateurs</h3>
  <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addModal"><i class="bi bi-person-plus"></i> Nouvel utilisateur</button>
</div>

<div class="card">
  <div class="card-body">
    <table class="table table-striped table-hover">
      <thead>
        <tr>
          <th>Nom</th>
          <th>Prénom</th>
          <th>Email</th>
          <th>Rôle</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($users as $u): ?>
          <tr>
            <td><strong><?=e($u['nom'])?></strong></td>
            <td><strong><?=e($u['prenom'])?></strong></td>
            <td><?=e($u['email'])?></td>
            <td>
              <span class="badge bg-<?= $u['role'] === 'admin' ? 'danger' : ($u['role'] === 'superviseur' ? 'warning' : 'info') ?>">
                <?=e($u['role'])?>
              </span>
            </td>
            <td>
              <button type="button" class="btn btn-sm btn-outline-secondary edit-user-btn" data-bs-toggle="modal" data-bs-target="#editUserModal" 
                data-id="<?=$u['id']?>" 
                data-nom="<?=e($u['nom'])?>" 
                data-prenom="<?=e($u['prenom'])?>" 
                data-email="<?=e($u['email'])?>" 
                data-role="<?=e($u['role'])?>">
                Modifier
              </button>
              <?php if ($u['id'] != Auth::user()['id']): ?>
                <form method="post" action="<?=url('delete_user.php')?>" style="display:inline">
                  <?=csrf_input()?>
                  <input type="hidden" name="id" value="<?=$u['id']?>">
                  <button class="btn btn-sm btn-danger" onclick="return confirm('Supprimer cet utilisateur ?')">Supprimer</button>
                </form>
              <?php endif; ?>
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
          <h5 class="modal-title">Nouvel utilisateur</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <div class="mb-3">
            <label class="form-label">Nom *</label>
            <input type="text" class="form-control" name="nom" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Prénom *</label>
            <input type="text" class="form-control" name="prenom" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Email *</label>
            <input type="email" class="form-control" name="email" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Mot de passe *</label>
            <input type="password" class="form-control" name="password" required minlength="6">
          </div>
          <div class="mb-3">
            <label class="form-label">Rôle *</label>
            <select class="form-select" name="role" required>
              <option value="agent">Agent</option>
              <option value="superviseur">Superviseur</option>
              <option value="admin">Admin</option>
            </select>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
          <button type="submit" class="btn btn-primary">Créer</button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- Edit Modal -->
<div class="modal fade" id="editUserModal" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      <form method="post" id="editUserForm">
        <?=csrf_input()?>
        <input type="hidden" name="id" id="editUserId">
        <div class="modal-header">
          <h5 class="modal-title">Modifier utilisateur</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <div class="mb-3">
            <label class="form-label">Nom *</label>
            <input type="text" class="form-control" name="nom" id="editUserNom" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Prénom *</label>
            <input type="text" class="form-control" name="prenom" id="editUserPrenom" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Email *</label>
            <input type="email" class="form-control" name="email" id="editUserEmail" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Nouveau mot de passe (laisser vide pour ne pas changer)</label>
            <input type="password" class="form-control" name="password" minlength="6">
          </div>
          <div class="mb-3">
            <label class="form-label">Rôle *</label>
            <select class="form-select" name="role" id="editUserRole" required>
              <option value="agent">Agent</option>
              <option value="superviseur">Superviseur</option>
              <option value="admin">Admin</option>
            </select>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
          <button type="submit" class="btn btn-primary">Enregistrer</button>
        </div>
      </form>
    </div>
  </div>
</div>

<?php require __DIR__ . '/../templates/footer.php'; ?>

<script>
document.addEventListener('DOMContentLoaded', function(){
  var editUserModal = document.getElementById('editUserModal');
  if (editUserModal) {
    editUserModal.addEventListener('show.bs.modal', function (event) {
      var btn = event.relatedTarget;
      document.getElementById('editUserId').value = btn.getAttribute('data-id');
      document.getElementById('editUserNom').value = btn.getAttribute('data-nom') || '';
      document.getElementById('editUserPrenom').value = btn.getAttribute('data-prenom') || '';
      document.getElementById('editUserEmail').value = btn.getAttribute('data-email') || '';
      document.getElementById('editUserRole').value = btn.getAttribute('data-role') || 'agent';
      document.getElementById('editUserForm').action = 'edit_user.php?id=' + btn.getAttribute('data-id');
    });
  }
});
</script>

