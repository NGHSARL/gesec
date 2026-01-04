<?php
// templates/emails/paiement.txt.php
// Available variables: $dossier
?>
Bonjour,

Nous vous informons d'un paiement en retard pour le dossier: <?= htmlspecialchars($dossier['nom_client'] ?? '') ?>

Montant dû: <?= htmlspecialchars($dossier['montant_du'] ?? '') ?>
Montant payé: <?= htmlspecialchars($dossier['montant_paye'] ?? '') ?>
Échéance: <?= htmlspecialchars($dossier['date_echeance'] ?? '') ?>

Merci de prendre les mesures nécessaires.

Cordialement,
<?= APP_NAME ?>