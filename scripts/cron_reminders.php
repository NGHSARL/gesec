<?php
// scripts/cron_reminders.php
require_once __DIR__ . '/../config.php';

// This script should be executed monthly via cron (or Windows Task Scheduler)
$overdue = Payment::monthlyReminders();
foreach ($overdue as $p) {
    // find contact user(s) for the dossier - here we notify all admins and superviseurs
    $users = Database::fetchAll("SELECT id, email FROM users WHERE role IN ('admin','superviseur')");
    $msg = "Paiement en retard pour le dossier: {$p['nom_client']}. Montant dû: {$p['montant_du']}, payé: {$p['montant_paye']}, échéance: {$p['date_echeance']}";
    foreach ($users as $u) {
        Mailer::notifyUser($u['id'], 'paiement', ['dossier' => $p]);
    }
    // optionally log
    error_log('Reminder sent for paiement id: '.$p['id']);
}
