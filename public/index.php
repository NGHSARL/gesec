<?php
require_once __DIR__ . '/../config.php';

if (!Auth::check()) {
    header('Location: ' . url('login.php'));
    exit;
}

header('Location: ' . url('dashboard.php'));
exit;
