<?php
require_once __DIR__ . '/../config.php';
if (!Auth::check()) { header('Location: ' . url('login.php')); exit; }

$title = 'Tableau de bord';

// Get filter parameters
$filter_dossier = $_GET['dossier'] ?? '';
$filter_superviseur = $_GET['superviseur'] ?? '';
$filter_statut = $_GET['statut'] ?? '';

// Build WHERE clause for filters
$where_conditions = [];
$params = [];
if ($filter_dossier) {
    $where_conditions[] = "m.dossier_client_id = ?";
    $params[] = $filter_dossier;
}
if ($filter_superviseur) {
    $where_conditions[] = "m.superviseur_id = ?";
    $params[] = $filter_superviseur;
}
if ($filter_statut) {
    $where_conditions[] = "m.statut = ?";
    $params[] = $filter_statut;
}
$where_clause = !empty($where_conditions) ? "WHERE " . implode(" AND ", $where_conditions) : "";

// Get filtered stats
$missions_en_cours_query = "SELECT COUNT(*) as c FROM missions_supervision m $where_clause AND m.statut = 'en cours'";
$missions_en_cours = Database::fetch($missions_en_cours_query, $params);
$agents_disponibles = Database::fetch("SELECT COUNT(*) as c FROM agents WHERE disponibilite = 'disponible'");
$paiements_en_retard = Database::fetch("SELECT COUNT(*) as c FROM paiements WHERE date_echeance < CURDATE() AND montant_paye < montant_du");

// Data for charts - missions per month (last 6 months) with filters
$missions_data_params = $params;
$missions_data_query = "
    SELECT DATE_FORMAT(m.date_creation, '%Y-%m') as month, COUNT(*) as count 
    FROM missions_supervision m
    $where_clause AND m.date_creation >= DATE_SUB(NOW(), INTERVAL 6 MONTH)
    GROUP BY DATE_FORMAT(m.date_creation, '%Y-%m')
    ORDER BY month ASC
";
$missions_data = Database::fetchAll($missions_data_query, $missions_data_params);

// Missions by status with filters
$missions_by_status_query = "
    SELECT m.statut, COUNT(*) as count 
    FROM missions_supervision m
    $where_clause
    GROUP BY m.statut
";
$missions_by_status = Database::fetchAll($missions_by_status_query, $params);

// Get lists for filters
$dossiers = DossierClient::all();
$superviseurs = Database::fetchAll("SELECT id, nom, prenom FROM users WHERE role = 'superviseur' ORDER BY nom");

// Prepare chart data
$chart_labels = [];
$chart_data = [];
$currentMonth = date('Y-m');
for ($i = 5; $i >= 0; $i--) {
    $month = date('Y-m', strtotime("-$i months"));
    $chart_labels[] = date('M Y', strtotime($month . '-01'));
    $found = false;
    foreach ($missions_data as $m) {
        if ($m['month'] === $month) {
            $chart_data[] = (int)$m['count'];
            $found = true;
            break;
        }
    }
    if (!$found) {
        $chart_data[] = 0;
    }
}

// Status chart data
$status_labels = [];
$status_data = [];
$status_colors = ['en attente' => '#ffc107', 'en cours' => '#0d6efd', 'terminé' => '#198754'];
foreach ($missions_by_status as $s) {
    $status_labels[] = ucfirst($s['statut']);
    $status_data[] = (int)$s['count'];
}

require __DIR__ . '/../templates/layout.php';
?>
<!-- Filtres -->
<div class="card mb-4">
  <div class="card-header">
    <h5 class="mb-0"><i class="bi bi-funnel"></i> Filtres</h5>
  </div>
  <div class="card-body">
    <form method="get" class="row g-3">
      <div class="col-md-3">
        <label class="form-label">Site (Dossier)</label>
        <select name="dossier" class="form-select">
          <option value="">Tous les sites</option>
          <?php foreach ($dossiers as $d): ?>
            <option value="<?=$d['id']?>" <?= $filter_dossier == $d['id'] ? 'selected' : '' ?>>
              <?=e($d['nom_client'])?>
            </option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="col-md-3">
        <label class="form-label">Superviseur</label>
        <select name="superviseur" class="form-select">
          <option value="">Tous les superviseurs</option>
          <?php foreach ($superviseurs as $s): ?>
            <option value="<?=$s['id']?>" <?= $filter_superviseur == $s['id'] ? 'selected' : '' ?>>
              <?=e($s['prenom'] . ' ' . $s['nom'])?>
            </option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="col-md-3">
        <label class="form-label">Statut</label>
        <select name="statut" class="form-select">
          <option value="">Tous les statuts</option>
          <option value="en attente" <?= $filter_statut == 'en attente' ? 'selected' : '' ?>>En attente</option>
          <option value="en cours" <?= $filter_statut == 'en cours' ? 'selected' : '' ?>>En cours</option>
          <option value="terminé" <?= $filter_statut == 'terminé' ? 'selected' : '' ?>>Terminé</option>
        </select>
      </div>
      <div class="col-md-3 d-flex align-items-end">
        <button type="submit" class="btn btn-primary me-2"><i class="bi bi-search"></i> Filtrer</button>
        <a href="<?=url('dashboard.php')?>" class="btn btn-outline-secondary"><i class="bi bi-x-circle"></i> Réinitialiser</a>
      </div>
    </form>
  </div>
</div>

<div class="row">
  <div class="col-md-4">
    <div class="card text-white bg-warning mb-3">
      <div class="card-body">
        <div class="d-flex justify-content-between align-items-center">
          <div>
            <h5 class="card-title mb-1"><i class="bi bi-clipboard-check"></i> Missions en cours</h5>
            <p class="card-text h2 mb-0"><?= $missions_en_cours['c'] ?? 0 ?></p>
          </div>
          <div class="fs-1 opacity-50"><i class="bi bi-clipboard-check"></i></div>
        </div>
      </div>
    </div>
  </div>
  <div class="col-md-4">
    <div class="card text-white bg-success mb-3">
      <div class="card-body">
        <div class="d-flex justify-content-between align-items-center">
          <div>
            <h5 class="card-title mb-1"><i class="bi bi-people"></i> Agents disponibles</h5>
            <p class="card-text h2 mb-0"><?= $agents_disponibles['c'] ?? 0 ?></p>
          </div>
          <div class="fs-1 opacity-50"><i class="bi bi-people"></i></div>
        </div>
      </div>
    </div>
  </div>
  <div class="col-md-4">
    <div class="card text-white bg-danger mb-3">
      <div class="card-body">
        <div class="d-flex justify-content-between align-items-center">
          <div>
            <h5 class="card-title mb-1"><i class="bi bi-exclamation-triangle"></i> Paiements en retard</h5>
            <p class="card-text h2 mb-0"><?= $paiements_en_retard['c'] ?? 0 ?></p>
          </div>
          <div class="fs-1 opacity-50"><i class="bi bi-exclamation-triangle"></i></div>
        </div>
      </div>
    </div>
  </div>
</div>

<div class="row">
  <div class="col-md-8">
    <div class="card mb-4">
      <div class="card-body">
        <h5>Évolution des missions (6 derniers mois)</h5>
        <canvas id="missionsChart" height="80"></canvas>
      </div>
    </div>
  </div>
  <div class="col-md-4">
    <div class="card mb-4">
      <div class="card-body">
        <h5>Missions par statut</h5>
        <canvas id="statusChart"></canvas>
      </div>
    </div>
  </div>
</div>

<?php require __DIR__ . '/../templates/footer.php'; ?>

<script>
// Missions evolution chart
const ctx = document.getElementById('missionsChart');
if (ctx) {
  new Chart(ctx, {
    type: 'line',
    data: {
      labels: <?= json_encode($chart_labels) ?>,
      datasets: [{
        label: 'Missions créées',
        data: <?= json_encode($chart_data) ?>,
        borderColor: '#0d6efd',
        backgroundColor: 'rgba(13,110,253,0.1)',
        tension: 0.4,
        fill: true
      }]
    },
    options: {
      responsive: true,
      maintainAspectRatio: true,
      plugins: {
        legend: {
          display: true
        }
      },
      scales: {
        y: {
          beginAtZero: true,
          ticks: {
            stepSize: 1
          }
        }
      }
    }
  });
}

// Status pie chart
const statusCtx = document.getElementById('statusChart');
if (statusCtx) {
  new Chart(statusCtx, {
    type: 'doughnut',
    data: {
      labels: <?= json_encode($status_labels) ?>,
      datasets: [{
        data: <?= json_encode($status_data) ?>,
        backgroundColor: ['#ffc107', '#0d6efd', '#198754']
      }]
    },
    options: {
      responsive: true,
      maintainAspectRatio: true,
      plugins: {
        legend: {
          position: 'bottom'
        }
      }
    }
  });
}
</script>