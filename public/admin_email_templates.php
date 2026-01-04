<?php
require_once __DIR__.'/../config.php';
if (!Auth::isAdmin()) { header('Location: '.url('login.php')); exit; }
$templatesDir = __DIR__ . '/../templates/emails';
$files = glob($templatesDir . '/*.php');
$names = [];
foreach ($files as $f) { $names[] = basename($f); }
$selected = $_GET['t'] ?? $names[0] ?? null;
$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    check_csrf();
    $file = $_POST['file'] ?? '';
    $content = $_POST['content'] ?? '';
    // sanitize filename
    if (!preg_match('#^[a-z0-9_\.\-]+\.php$#i', $file)) {
        $message = 'Nom de fichier invalide.';
    } else {
        $path = realpath($templatesDir) . DIRECTORY_SEPARATOR . basename($file);
        if (strpos($path, realpath($templatesDir)) !== 0) {
            $message = 'Chemin invalide.';
        } else {
            file_put_contents($path, $content);
            $message = 'Template sauvegardé.';
            $selected = $file;
        }
    }
}
$contents = '';
if ($selected) {
    $contents = file_get_contents($templatesDir . '/' . $selected);
}

// Preview data: small sample
$sampleData = ['dossier' => ['nom_client'=>'Client Demo','montant_du'=>'1500','montant_paye'=>'300','date_echeance'=>date('Y-m-d')],
               'mission' => ['titre'=>'Inspection site','date_debut'=>date('Y-m-d'),'date_fin'=>date('Y-m-d', strtotime('+2 days'))],
               'agent' => ['nom'=>'Dupont','prenom'=>'Jean'],
               'message' => "Ceci est un message de test."];
$previewHtml = '';
if ($selected) {
    $name = preg_replace('/\.html\.php$|\.txt\.php$/', '', $selected);
    // render if html template
    if (preg_match('/\.html\.php$/', $selected)) {
        $previewHtml = Mailer::renderTemplate($name, $sampleData, 'html');
    }
}

include __DIR__ . '/../templates/layout.php';
?>
<div class="container">
  <h1>Gestion des templates d'email</h1>
  <?php if ($message): ?><div class="alert alert-info"><?php echo htmlspecialchars($message) ?></div><?php endif; ?>
  <div class="row">
    <div class="col-md-4">
      <h5>Fichiers</h5>
      <ul class="list-group">
        <?php foreach ($names as $n): ?>
          <li class="list-group-item <?php if ($n===$selected) echo 'active' ?>"><a class="d-block text-decoration-none <?php if ($n===$selected) echo 'text-white' ?>" href="?t=<?php echo urlencode($n) ?>"><?php echo htmlspecialchars($n) ?></a></li>
        <?php endforeach; ?>
      </ul>
    </div>
    <div class="col-md-8">
      <form method="post">
        <?php echo csrf_input() ?>
        <input type="hidden" name="file" value="<?php echo htmlspecialchars($selected) ?>">
        <div class="mb-2">
          <label class="form-label">Contenu du template (édition)</label>
          <textarea name="content" rows="12" class="form-control"><?php echo htmlspecialchars($contents) ?></textarea>
        </div>
        <div class="d-flex gap-2">
          <button class="btn btn-primary" type="submit">Sauvegarder</button>
          <a class="btn btn-secondary" href="?t=<?php echo urlencode($selected) ?>">Recharger</a>
        </div>
      </form>
      <hr>
      <h5>Aperçu</h5>
      <?php if ($previewHtml): ?>
        <div class="border rounded p-3 bg-white"><?php echo $previewHtml ?></div>
      <?php else: ?>
        <div class="text-muted">Aucun aperçu disponible pour ce fichier.</div>
      <?php endif; ?>
    </div>
  </div>
</div>
<?php include __DIR__ . '/../templates/footer.php'; ?>