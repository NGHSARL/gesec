<?php
require_once __DIR__ . '/../config.php';
if (!Auth::isAdmin()) { header('Location: ' . url('login.php')); exit; }

$id = $_GET['id'] ?? null;
if (!$id) { header('Location: ' . url('users.php')); exit; }

$user = User::find($id);
if (!$user) { header('Location: ' . url('users.php')); exit; }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    check_csrf();
    $nom = trim($_POST['nom'] ?? '');
    $prenom = trim($_POST['prenom'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $role = $_POST['role'] ?? 'agent';
    
    if ($nom && $prenom && $email) {
        // Check if email already exists for another user
        $existing = Database::fetch("SELECT id FROM users WHERE email = ? AND id != ?", [$email, $id]);
        if (!$existing) {
            $data = [
                'nom' => $nom,
                'prenom' => $prenom,
                'email' => $email,
                'role' => $role
            ];
            if (!empty($_POST['password'])) {
                $data['password'] = $_POST['password'];
            }
            User::update($id, $data);
            $u = Auth::user(); $uid = $u['id'] ?? null;
            log_event($uid, 'user', $id, 'update', ['email' => $email, 'role' => $role]);
        }
    }
    header('Location: ' . url('users.php'));
    exit;
}

$title = 'Modifier utilisateur';
require __DIR__ . '/../templates/layout.php';
?>
<div class="card">
  <div class="card-body">
    <h3>Modifier utilisateur</h3>
    <form method="post">
      <?=csrf_input()?>
      <div class="mb-3">
        <label class="form-label">Nom *</label>
        <input type="text" class="form-control" name="nom" value="<?=e($user['nom'])?>" required>
      </div>
      <div class="mb-3">
        <label class="form-label">Prénom *</label>
        <input type="text" class="form-control" name="prenom" value="<?=e($user['prenom'])?>" required>
      </div>
      <div class="mb-3">
        <label class="form-label">Email *</label>
        <input type="email" class="form-control" name="email" value="<?=e($user['email'])?>" required>
      </div>
      <div class="mb-3">
        <label class="form-label">Nouveau mot de passe (laisser vide pour ne pas changer)</label>
        <input type="password" class="form-control" name="password" minlength="6">
      </div>
      <div class="mb-3">
        <label class="form-label">Rôle *</label>
        <select class="form-select" name="role" required>
          <option value="agent" <?= $user['role'] === 'agent' ? 'selected' : '' ?>>Agent</option>
          <option value="superviseur" <?= $user['role'] === 'superviseur' ? 'selected' : '' ?>>Superviseur</option>
          <option value="admin" <?= $user['role'] === 'admin' ? 'selected' : '' ?>>Admin</option>
        </select>
      </div>
      <div class="d-flex">
        <a class="btn btn-outline-secondary me-2" href="<?=url('users.php')?>">Annuler</a>
        <button type="submit" class="btn btn-primary">Enregistrer</button>
      </div>
    </form>
  </div>
</div>
<?php require __DIR__ . '/../templates/footer.php'; ?>

