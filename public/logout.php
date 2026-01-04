<?php
require_once __DIR__ . '/../config.php';
Auth::logout();
header('Location: ' . url('login.php'));
exit;