<?php
require_once __DIR__ . '/../config.php';
if (!Auth::check()) { header('Location: ' . url('login.php')); exit; }
$user = Auth::user();
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'mark') {
    check_csrf();
    Notification::markRead($_POST['id']);
    header('Location: ' . url('notifications.php'));
    exit;
}
$notifs = Notification::allForUser($user['id']);
$title = 'Notifications';
require __DIR__ . '/../templates/layout.php';
?>
<div class="d-flex align-items-center mb-3">
  <h3 class="me-auto">Notifications</h3>
</div>
<div class="card">
  <div class="card-body">
    <?php foreach ($notifs as $n): ?>
      <div class="d-flex justify-content-between align-items-start border-bottom py-2">
        <div>
          <div><strong><?=e($n['type'])?></strong></div>
          <div><?=nl2br(e($n['message']))?></div>
          <small class="text-muted"><?=e($n['date_creation'])?></small>
        </div>
        <?php if (!$n['lu']): ?>
          <form method="post">
            <?=csrf_input()?>
            <input type="hidden" name="action" value="mark">
            <input type="hidden" name="id" value="<?=$n['id']?>">
            <button class="btn btn-sm btn-outline-primary">Marquer lu</button>
          </form>
        <?php endif; ?>
      </div>
    <?php endforeach; ?>
  </div>
</div>

<?php require __DIR__ . '/../templates/footer.php'; ?>