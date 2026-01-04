<?php
require_once __DIR__ . '/../config.php';
if (!Auth::check()) { header('Location: ' . url('login.php')); exit; }
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    check_csrf();
    $mission_id = intval($_POST['mission_id'] ?? 0);
    $agents = $_POST['agents'] ?? [];
    if ($mission_id <= 0 || empty($agents) || !is_array($agents)) { header('Location: ' . url('missions.php')); exit; }
    $mission = Mission::find($mission_id);
    $missionName = $mission['nom_mission'] ?? "Mission #$mission_id";
    foreach ($agents as $a) {
        $aid = intval($a);
        if ($aid <= 0) continue;

        Database::execute("INSERT IGNORE INTO mission_agents (mission_id, agent_id) VALUES (?, ?)", [$mission_id, $aid]);
        // mark agent as occupied
        Database::execute("UPDATE agents SET disponibilite = 'occupé' WHERE id = ?", [$aid]);

        // notify agent via contact email and internal notification if user exists
        $agent = Agent::find($aid);
        if ($agent && !empty($agent['contact'])) {
            $message = "Vous avez été affecté à la mission : $missionName";
            
            // Check if agent contact email matches a user email for internal notification
            $user = Database::fetch("SELECT id FROM users WHERE email = ?", [$agent['contact']]);
            if ($user) {
                $payload = ['mission' => ['id' => $mission_id, 'titre' => $missionName], 'message' => $message];
                Mailer::notifyUser($user['id'], 'mission', $payload);
            } else {
                // Only send email if no user account found
                Mailer::send($agent['contact'], 'Nouvelle affectation', $message);
            }
        }
    }
    // notify mission superviseur if present
    $u = Auth::user(); $uid = $u['id'] ?? null;
    if ($mission && !empty($mission['superviseur_id'])) {
        $payload = ['mission' => ['id' => $mission_id, 'titre' => $missionName], 'message' => 'Des agents ont été affectés à votre mission'];
        Mailer::notifyUser($mission['superviseur_id'], 'mission', $payload);
    }
    log_event($uid, 'mission', $mission_id, 'assign_agents', ['agents' => $agents]);
    header('Location: ' . url('missions.php'));
    exit;
}
header('Location: ' . url('missions.php'));
exit;