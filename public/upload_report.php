<?php
require_once __DIR__ . '/../config.php';
if (!Auth::check()) { header('Location: ' . url('login.php')); exit; }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    check_csrf();
    $mission_id = $_POST['mission_id'] ?? null;
    if (!$mission_id) { die('Missing mission id'); }

    if (!empty($_FILES['file'])) {
    $file = $_FILES['file'];
    if ($file['error'] === UPLOAD_ERR_OK) {
        // basic validation: max 5MB, allowed extensions
        $max = 5 * 1024 * 1024;
        if ($file['size'] > $max) { http_response_code(400); echo 'Fichier trop volumineux'; exit; }
        $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        $allowed = ['pdf','doc','docx','jpg','jpeg','png'];
        if (!in_array($ext, $allowed)) { http_response_code(400); echo 'Type de fichier non autorisé'; exit; }
        $safe = bin2hex(random_bytes(8)) . '.' . $ext;
        $dest = UPLOAD_DIR . '/' . $safe;
        if (!is_dir(UPLOAD_DIR)) mkdir(UPLOAD_DIR, 0755, true);
        if (move_uploaded_file($file['tmp_name'], $dest)) {
            // append filename to mission rapport_fichiers (JSON array)
            $m = Mission::find($mission_id);
            $files = [];
            if ($m && !empty($m['rapport_fichiers'])) $files = json_decode($m['rapport_fichiers'], true) ?: [];
            $files[] = $safe;
            Database::execute("UPDATE missions_supervision SET rapport_fichiers = ? WHERE id = ?", [json_encode($files), $mission_id]);
            echo "Fichier uploadé";
            exit;
        }
    }
    http_response_code(400);
    echo "Erreur upload";
    exit;
}
http_response_code(400);
echo "Méthode non autorisée";
