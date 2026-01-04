<?php
// templates/emails/assignment.txt.php
// Available variables: $mission, $agent, $dossier
?>
Bonjour <?= htmlspecialchars($agent['prenom'] ?? $agent['nom'] ?? '') ?>,

Vous avez été assigné(e) à la mission: <?= htmlspecialchars($mission['titre'] ?? 'Mission') ?>
Client: <?= htmlspecialchars($dossier['nom_client'] ?? '') ?>
Dates: <?= htmlspecialchars($mission['date_debut'] ?? '-') ?> - <?= htmlspecialchars($mission['date_fin'] ?? '-') ?>

Merci.

Cordialement,
<?= APP_NAME ?>