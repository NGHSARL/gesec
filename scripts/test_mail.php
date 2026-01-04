<?php
require_once __DIR__ . '/../config.php';

// Usage: php scripts/test_mail.php recipient@example.com
$to = $argv[1] ?? MAIL_FROM;
$template = $argv[2] ?? null;
if ($template) {
    $subject = '['.APP_NAME.'] Test template: '.$template;
    $data = ['dossier'=>['nom_client'=>'Client Demo','montant_du'=>'1000','montant_paye'=>'0','date_echeance'=>date('Y-m-d')]];
    if (Mailer::sendTemplate($to, $subject, $template, $data)) {
        echo "Email template '$template' envoyé à $to\n";
    } else {
        echo "Échec envoi template $template à $to\n";
    }
} else {
    $subject = '['.APP_NAME.'] Test email';
    $body = '<p>Ceci est un test d\'envoi depuis GESEC.</p>';
    if (Mailer::send($to, $subject, $body)) {
        echo "Email envoyé à $to\n";
    } else {
        echo "Échec envoi email à $to\n";
    }
}
