<?php
// src/helpers.php

function csrf_token() {
    if (empty($_SESSION['_csrf'])) {
        $_SESSION['_csrf'] = bin2hex(random_bytes(16));
    }
    return $_SESSION['_csrf'];
}

function csrf_input() {
    $t = csrf_token();
    return '<input type="hidden" name="_csrf" value="'.htmlspecialchars($t).'">';
}

function check_csrf() {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $token = $_POST['_csrf'] ?? '';
        if (!$token || !hash_equals($_SESSION['_csrf'] ?? '', $token)) {
            die('Invalid CSRF token');
        }
    }
}

function e($s) { return htmlspecialchars($s, ENT_QUOTES, 'UTF-8'); }

function log_event($userId, $entityType, $entityId, $action, $data = null) {
    Database::execute("INSERT INTO audit_logs (user_id, entity_type, entity_id, action, data, date_creation) VALUES (?, ?, ?, ?, ?, NOW())", [$userId, $entityType, $entityId, $action, $data ? json_encode($data) : null]);
}
