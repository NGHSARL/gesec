<?php
// templates/emails/mission.txt.php
// Available variables: $message, optionally $mission
?>
<?= isset($message) ? $message : "Une mission a été créée ou mise à jour." ?>

Cordialement,
<?= APP_NAME ?>