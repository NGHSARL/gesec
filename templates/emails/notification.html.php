<?php
// templates/emails/notification.html.php
// Available variables: $message
?>
<p>Bonjour,</p>
<p><?= nl2br(htmlspecialchars($message)) ?></p>
<p>Cordialement,<br><?= APP_NAME ?></p>