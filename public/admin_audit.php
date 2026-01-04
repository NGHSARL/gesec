<?php
require_once __DIR__ . '/../config.php';
if (!Auth::isAdmin()) { header('Location: '.url('login.php')); exit; }

// Filters
$user_id = $_GET['user_id'] ?? '';
$entity = $_GET['entity'] ?? '';
action = $_GET['action'] ?? '';
$date_from = $_GET['date_from'] ?? '';
$date_to = $_GET['date_to'] ?? '';
$page = max(1, (int)($_GET['page'] ?? 1));
$perPage = 25;
$offset = ($page - 1) * $perPage;

$where = [];
$params = [];
if ($user_id !== '') { $where[] = 'a.user_id = ?'; $params[] = $user_id; }
if ($entity !== '') { $where[] = 'a.entity = ?'; $params[] = $entity; }
if ($action !== '') { $where[] = 'a.action = ?'; $params[] = $action; }
if ($date_from !== '') { $where[] = 'a.date_creation >= ?'; $params[] = $date_from . ' 00:00:00'; }
if ($date_to !== '') { $where[] = 'a.date_creation <= ?'; $params[] = $date_to . ' 23:59:59'; }
$where_sql = $where ? 'WHERE ' . implode(' AND ', $where) : '';

// Count total
$totalRow = Database::fetch("SELECT COUNT(*) as c FROM audit_logs a $where_sql", $params);
$total = $totalRow['c'] ?? 0;

// Fetch page
$sql = "SELECT a.*, u.nom AS user_nom, u.prenom AS user_prenom FROM audit_logs a LEFT JOIN users u ON a.user_id=u.id $where_sql ORDER BY a.date_creation DESC LIMIT $perPage OFFSET $offset";
$rows = Database::fetchAll($sql, $params);

// Export CSV
if (isset($_GET['export']) && $_GET['export'] === 'csv') {
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="audit_logs.csv"');
    $out = fopen('php://output', 'w');
    fputcsv($out, ['id','date_creation','user','action','entity','entity_id','data']);
    foreach ($rows as $r) {
        fputcsv($out, [$r['id'], $r['date_creation'], trim(($r['user_prenom'] ?? '').' '.($r['user_nom'] ?? '')), $r['action'], $r['entity'], $r['entity_id'], $r['data']]);
    }
    fclose($out);
    exit;
}

include __DIR__ . '/../templates/layout.php';
?>
<div class="container">
  <h1>Journaux d'audit</h1>

  <form method="get" class="row g-2 mb-3">
    <div class="col-md-2"><input class="form-control" name="user_id" placeholder="ID utilisateur" value="<?=htmlspecialchars($user_id)?>"></div>
    <div class="col-md-2"><input class="form-control" name="entity" placeholder="Entité" value="<?=htmlspecialchars($entity)?>"></div>
    <div class="col-md-2"><input class="form-control" name="action" placeholder="Action" value="<?=htmlspecialchars($action)?>"></div>
    <div class="col-md-2"><input class="form-control" type="date" name="date_from" value="<?=htmlspecialchars($date_from)?>"></div>
    <div class="col-md-2"><input class="form-control" type="date" name="date_to" value="<?=htmlspecialchars($date_to)?>"></div>
    <div class="col-md-2"><button class="btn btn-primary" type="submit">Filtrer</button> <a class="btn btn-outline-secondary" href="?">Reset</a></div>
  </form>

  <div class="mb-2">
    <a class="btn btn-sm btn-outline-secondary" href="?<?=http_build_query(array_merge($_GET, ['export'=>'csv']))?>">Exporter CSV</a>
  </div>

  <div class="table-responsive">
    <table class="table table-striped table-sm">
      <thead><tr><th>ID</th><th>Date</th><th>Utilisateur</th><th>Action</th><th>Entité</th><th>Entity ID</th><th>Data</th><th></th></tr></thead>
      <tbody>
        <?php foreach ($rows as $r): ?>
          <tr>
            <td><?=htmlspecialchars($r['id'])?></td>
            <td><?=htmlspecialchars($r['date_creation'])?></td>
            <td><?=htmlspecialchars(trim(($r['user_prenom'] ?? '').' '.($r['user_nom'] ?? '')))?></td>
            <td><?=htmlspecialchars($r['action'])?></td>
            <td><?=htmlspecialchars($r['entity'])?></td>
            <td><?=htmlspecialchars($r['entity_id'])?></td>
            <td><?=htmlspecialchars(substr($r['data'],0,80))?><?php if (strlen($r['data'])>80) echo '...'; ?></td>
            <td><button class="btn btn-sm btn-secondary view-json" data-json="<?=htmlspecialchars(htmlspecialchars($r['data']))?>">Voir</button></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>

  <?php
  $pages = ceil($total / $perPage);
  if ($pages > 1):
  ?>
    <nav aria-label="Pagination"><ul class="pagination">
      <?php for ($i=1;$i<=$pages;$i++): ?>
        <li class="page-item <?php if ($i==$page) echo 'active' ?>"><a class="page-link" href="?<?=http_build_query(array_merge($_GET, ['page'=>$i]))?>"><?=$i?></a></li>
      <?php endfor; ?>
    </ul></nav>
  <?php endif; ?>

</div>

<!-- Modal -->
<div class="modal fade" id="jsonModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header"><h5 class="modal-title">Détails</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
      <div class="modal-body"><pre id="jsonContent" style="white-space:pre-wrap"></pre></div>
    </div>
  </div>
</div>

<script>
document.querySelectorAll('.view-json').forEach(function(btn){
  btn.addEventListener('click', function(){
    var raw = btn.getAttribute('data-json');
    try { var j = JSON.parse(raw); document.getElementById('jsonContent').textContent = JSON.stringify(j, null, 2); }
    catch(e) { document.getElementById('jsonContent').textContent = raw; }
    var m = new bootstrap.Modal(document.getElementById('jsonModal')); m.show();
  });
});
</script>
<?php include __DIR__ . '/../templates/footer.php'; ?>