<?php
require_once __DIR__ . '/../config.php';
if (!Auth::check()) { header('Location: ' . url('login.php')); exit; }
$q = $_GET['q'] ?? '';
$results = [];
if ($q !== '') {
    $like = '%' . $q . '%';
    $results['dossiers'] = Database::fetchAll("SELECT id, nom_client AS title, contact_principal AS sub FROM dossiers_clients WHERE nom_client LIKE ? OR contact_principal LIKE ? LIMIT 50", [$like, $like]);
    $results['opps'] = Database::fetchAll("SELECT id, nom AS title, type AS sub FROM opportunites WHERE nom LIKE ? OR contact_client LIKE ? LIMIT 50", [$like, $like]);
    $results['missions'] = Database::fetchAll("SELECT id, nom_mission AS title, statut AS sub FROM missions_supervision WHERE nom_mission LIKE ? LIMIT 50", [$like]);
    $results['agents'] = Database::fetchAll("SELECT id, CONCAT(prenom, ' ', nom) AS title, contact AS sub FROM agents WHERE nom LIKE ? OR prenom LIKE ? OR contact LIKE ? LIMIT 50", [$like, $like, $like]);
    $results['paiements'] = Database::fetchAll("SELECT p.id, CONCAT('Paiement #', p.id, ' - ', d.nom_client) AS title, CONCAT(p.montant_du, '€') AS sub FROM paiements p LEFT JOIN dossiers_clients d ON p.dossier_client_id = d.id WHERE d.nom_client LIKE ? LIMIT 50", [$like]);
}
$title = 'Recherche';
require __DIR__ . '/../templates/layout.php';
?>
<div class="d-flex align-items-center mb-3">
  <h3 class="me-auto">Recherche</h3>
</div>
<form class="mb-3" method="get">
  <div class="input-group">
    <input type="text" name="q" value="<?=htmlspecialchars($q)?>" class="form-control" placeholder="Rechercher...">
    <button class="btn btn-outline-secondary">Rechercher</button>
  </div>
</form>

<?php if ($q !== ''): ?>
  <?php 
  $links = [
    'dossiers' => 'dossiers.php',
    'opps' => 'opportunites.php',
    'missions' => 'missions.php',
    'agents' => 'agents.php',
    'paiements' => 'paiements.php'
  ];
  ?>
  <div class="row">
    <?php foreach ($results as $k => $rows): ?>
      <?php if (!empty($rows)): ?>
        <div class="col-md-4 mb-3">
          <h5><?=ucfirst($k === 'opps' ? 'opportunités' : $k)?></h5>
          <ul class="list-group">
            <?php foreach ($rows as $r): ?>
              <li class="list-group-item">
                <a href="<?=url($links[$k] ?? '#')?>" class="text-decoration-none">
                  <strong><?=e($r['title'])?></strong><br>
                  <small class="text-muted"><?=e($r['sub'] ?? '')?></small>
                </a>
              </li>
            <?php endforeach; ?>
          </ul>
        </div>
      <?php endif; ?>
    <?php endforeach; ?>
    <?php if (empty(array_filter($results))): ?>
      <div class="col-12">
        <div class="alert alert-info">Aucun résultat trouvé pour "<?=e($q)?>"</div>
      </div>
    <?php endif; ?>
  </div>
<?php endif; ?>

<?php require __DIR__ . '/../templates/footer.php'; ?>