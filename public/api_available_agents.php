<?php
require_once __DIR__ . '/../config.php';
header('Content-Type: application/json');
$q = $_GET['q'] ?? '';
if ($q === '') {
    $list = Agent::available();
} else {
    $like = '%' . $q . '%';
    $list = Database::fetchAll("SELECT * FROM agents WHERE disponibilite = 'disponible' AND (nom LIKE ? OR prenom LIKE ? OR competences LIKE ?) LIMIT 50", [$like, $like, $like]);
}
echo json_encode($list);
