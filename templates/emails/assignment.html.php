<?php
// templates/emails/assignment.html.php
// Available variables: $mission, $agent, $dossier
?>
<p>Bonjour <?= htmlspecialchars($agent['prenom'] ?? $agent['nom'] ?? '') ?>,</p>
<p>Vous avez été assigné(e) à la mission <strong><?= htmlspecialchars($mission['titre'] ?? 'Mission') ?></strong> pour le client <strong><?= htmlspecialchars($dossier['nom_client'] ?? '') ?></strong>.</p>
<p>Dates: <?= htmlspecialchars($mission['date_debut'] ?? '-') ?> &mdash; <?= htmlspecialchars($mission['date_fin'] ?? '-') ?></p>
<p>Merci de confirmer la prise en charge.</p>
<p>Cordialement,<br><?= APP_NAME ?></p>