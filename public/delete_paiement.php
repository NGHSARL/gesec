<?php
require_once __DIR__ . '/../config.php';
if (!Auth::check()) { header('Location: ' . url('login.php')); exit; }
check_csrf();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'] ?? null;
    if ($id) {
        Database::execute("DELETE FROM paiements WHERE id = ?", [$id]);
    }
}
header('Location: ' . url('paiements.php'));
exit;