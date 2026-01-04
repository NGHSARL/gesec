<?php
require_once __DIR__ . '/../config.php';
if (!Auth::isAdmin()) { header('Location: ' . url('login.php')); exit; }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    check_csrf();
    $id = $_POST['id'] ?? null;
    if ($id && $id != Auth::user()['id']) {
        $u = Auth::user(); $uid = $u['id'] ?? null;
        log_event($uid, 'user', $id, 'delete', []);
        Database::execute("DELETE FROM users WHERE id = ?", [$id]);
    }
}
header('Location: ' . url('users.php'));
exit;

