<?php
// templates/emails/mission.html.php
// Available variables: $message, optionally $mission, $dossier, $agent
?>
<p>Bonjour,</p>
<?php if (!empty($message)): ?>
  <p><?= nl2br(htmlspecialchars($message)) ?></p>
<?php else: ?>
  <p>Une mission a été créée ou mise à jour.</p>
  <?php if (!empty($mission)): ?>
    <p><strong><?= htmlspecialchars($mission['titre'] ?? 'Mission') ?></strong></p>
    <p>Du <?= htmlspecialchars($mission['date_debut'] ?? '-') ?> au <?= htmlspecialchars($mission['date_fin'] ?? '-') ?></p>
  <?php endif; ?>
<?php endif; ?>
<p>Cordialement,<br><?= APP_NAME ?></p>