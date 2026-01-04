<?php
require_once __DIR__ . '/../config.php';
if (!Auth::check() || !Auth::isAdmin()) { header('Location: ' . url('login.php')); exit; }

$sent = null;
$error = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    check_csrf();
    $to = $_POST['to'] ?? '';
    $subject = $_POST['subject'] ?? '['.APP_NAME.'] Test';
    $body = $_POST['body'] ?? '<p>Test SMTP</p>';
    if (!filter_var($to, FILTER_VALIDATE_EMAIL)) {
        $error = 'Adresse email invalide';
    } else {
        if (Mailer::send($to, $subject, $body)) {
            $sent = true;
        } else {
            $sent = false;
            $error = 'Envoi échoué (vérifiez la configuration SMTP ou les logs)';
        }
    }
}

// check PHPMailer availability
$phpmailer_installed = class_exists('\PHPMailer\PHPMailer\PHPMailer');

$title = 'SMTP / Test d\'envoi';
require __DIR__ . '/../templates/layout.php';
?>
<div class="card">
  <div class="card-body">
    <h3>SMTP / Test d'envoi</h3>
    <p>PHPMailer détecté: <strong><?= $phpmailer_installed ? 'Oui' : 'Non' ?></strong></p>
    <p>SMTP configuré: <strong><?= !empty(SMTP_HOST) ? SMTP_HOST : '<em>non configuré</em>' ?></strong></p>
    <?php if ($error): ?><div class="alert alert-danger"><?=e($error)?></div><?php endif; ?>
    <?php if ($sent === true): ?><div class="alert alert-success">Email envoyé avec succès.</div><?php endif; ?>

    <form method="post">
      <?=csrf_input()?>
      <div class="mb-3"><label class="form-label">Destinataire</label><input class="form-control" name="to" required type="email"></div>
      <div class="mb-3"><label class="form-label">Sujet</label><input class="form-control" name="subject"></div>
      <div class="mb-3"><label class="form-label">Contenu (HTML)</label><textarea class="form-control" name="body" rows="4">&lt;p&gt;Test d'envoi depuis GESEC&lt;/p&gt;</textarea></div>
      <div class="mb-3"><button class="btn btn-primary">Envoyer un e-mail de test</button></div>
    </form>

    <hr>
    <h5>Instructions</h5>
    <ul>
      <li>Installez PHPMailer via Composer: <code>composer require phpmailer/phpmailer</code></li>
      <li>Configurez <code>SMTP_HOST</code>, <code>SMTP_USER</code>, <code>SMTP_PASS</code>, <code>SMTP_PORT</code> dans <code>config.php</code>.</li>
      <li>Le système utilisera PHPMailer automatiquement si présent; sinon il utilisera <code>mail()</code> en fallback.</li>
    </ul>
  </div>
</div>

<?php require __DIR__ . '/../templates/footer.php'; ?>