<?php
require_once __DIR__ . '/../config.php';
if (!Auth::check()) { header('Location: ' . url('login.php')); exit; }
check_csrf();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'] ?? null;
    if ($id) {
        Database::execute("DELETE FROM dossiers_clients WHERE id = ?", [$id]);
    }
}
header('Location: ' . url('dossiers.php'));
exit;