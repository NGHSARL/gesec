<?php
require_once __DIR__ . '/../config.php';
if (!Auth::check()) { header('Location: ' . url('login.php')); exit; }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    check_csrf();
    if (isset($_POST['action']) && $_POST['action'] === 'create') {
        $dossier_id = intval($_POST['dossier_client_id'] ?? 0);
        $montant_du = floatval($_POST['montant_du'] ?? 0);
        $montant_paye = floatval($_POST['montant_paye'] ?? 0);
        $date_echeance = trim($_POST['date_echeance'] ?? '');
        if ($dossier_id <= 0 || $montant_du <= 0) {
            header('Location: ' . url('paiements.php'));
            exit;
        }
        // normalize statut
        $statut = ($montant_paye >= $montant_du) ? 'payé' : (($montant_paye > 0) ? 'partiel' : 'en retard');
        $pid = Payment::create([
            'dossier_client_id' => $dossier_id,
            'montant_du' => $montant_du,
            'montant_paye' => $montant_paye,
            'date_echeance' => $date_echeance ?: null,
            'statut' => $statut
        ]);
        $u = Auth::user(); $uid = $u['id'] ?? null; log_event($uid, 'paiement', $pid, 'create', ['montant_du' => $montant_du, 'montant_paye' => $montant_paye]);
        header('Location: ' . url('paiements.php'));
        exit;
    } elseif (isset($_POST['action']) && $_POST['action'] === 'mark_paid') {
        $id = $_POST['id'];
        $p = Database::fetch("SELECT * FROM paiements WHERE id = ?", [$id]);
        if ($p) {
            $due = $p['montant_du'];
            Database::execute("UPDATE paiements SET montant_paye = ?, statut = 'payé' WHERE id = ?", [$due, $id]);
        }
        header('Location: ' . url('paiements.php'));
        exit;
    }
}

$pay = Database::fetchAll("SELECT p.*, d.nom_client FROM paiements p LEFT JOIN dossiers_clients d ON p.dossier_client_id=d.id ORDER BY p.date_echeance DESC");
$dossiers = DossierClient::all();

// Récapitulatif mensuel (mois en cours et mois précédent)
$currentMonth = date('Y-m');
$lastMonth = date('Y-m', strtotime('-1 month'));
$currentMonthData = Database::fetch("
    SELECT 
        COUNT(*) as total,
        SUM(montant_du) as total_du,
        SUM(montant_paye) as total_paye,
        SUM(CASE WHEN statut = 'payé' THEN 1 ELSE 0 END) as nb_payes,
        SUM(CASE WHEN statut = 'partiel' THEN 1 ELSE 0 END) as nb_partiels,
        SUM(CASE WHEN statut = 'en retard' THEN 1 ELSE 0 END) as nb_retard
    FROM paiements 
    WHERE DATE_FORMAT(date_echeance, '%Y-%m') = ?
", [$currentMonth]);
$lastMonthData = Database::fetch("
    SELECT 
        COUNT(*) as total,
        SUM(montant_du) as total_du,
        SUM(montant_paye) as total_paye,
        SUM(CASE WHEN statut = 'payé' THEN 1 ELSE 0 END) as nb_payes,
        SUM(CASE WHEN statut = 'partiel' THEN 1 ELSE 0 END) as nb_partiels,
        SUM(CASE WHEN statut = 'en retard' THEN 1 ELSE 0 END) as nb_retard
    FROM paiements 
    WHERE DATE_FORMAT(date_echeance, '%Y-%m') = ?
", [$lastMonth]);

$title = 'Paiements';
require __DIR__ . '/../templates/layout.php';
?>
<div class="d-flex align-items-center mb-3">
  <h3 class="me-auto">Paiements</h3>
  <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addModal">Nouveau paiement</button>
</div>

<!-- Récapitulatif mensuel -->
<div class="row mb-4">
  <div class="col-md-6">
    <div class="card">
      <div class="card-header bg-primary text-white">
        <h5 class="mb-0">Mois en cours (<?=date('F Y')?>)</h5>
      </div>
      <div class="card-body">
        <table class="table table-sm mb-0">
          <tr>
            <td>Total dû:</td>
            <td class="text-end"><strong><?=number_format($currentMonthData['total_du'] ?? 0, 2, ',', ' ')?> €</strong></td>
          </tr>
          <tr>
            <td>Total payé:</td>
            <td class="text-end text-success"><strong><?=number_format($currentMonthData['total_paye'] ?? 0, 2, ',', ' ')?> €</strong></td>
          </tr>
          <tr>
            <td>Reste à payer:</td>
            <td class="text-end text-danger"><strong><?=number_format(($currentMonthData['total_du'] ?? 0) - ($currentMonthData['total_paye'] ?? 0), 2, ',', ' ')?> €</strong></td>
          </tr>
          <tr>
            <td colspan="2"><hr></td>
          </tr>
          <tr>
            <td>Payés:</td>
            <td class="text-end"><span class="badge bg-success"><?=$currentMonthData['nb_payes'] ?? 0?></span></td>
          </tr>
          <tr>
            <td>Partiels:</td>
            <td class="text-end"><span class="badge bg-warning"><?=$currentMonthData['nb_partiels'] ?? 0?></span></td>
          </tr>
          <tr>
            <td>En retard:</td>
            <td class="text-end"><span class="badge bg-danger"><?=$currentMonthData['nb_retard'] ?? 0?></span></td>
          </tr>
        </table>
      </div>
    </div>
  </div>
  <div class="col-md-6">
    <div class="card">
      <div class="card-header bg-secondary text-white">
        <h5 class="mb-0">Mois précédent (<?=date('F Y', strtotime('-1 month'))?>)</h5>
      </div>
      <div class="card-body">
        <table class="table table-sm mb-0">
          <tr>
            <td>Total dû:</td>
            <td class="text-end"><strong><?=number_format($lastMonthData['total_du'] ?? 0, 2, ',', ' ')?> €</strong></td>
          </tr>
          <tr>
            <td>Total payé:</td>
            <td class="text-end text-success"><strong><?=number_format($lastMonthData['total_paye'] ?? 0, 2, ',', ' ')?> €</strong></td>
          </tr>
          <tr>
            <td>Reste à payer:</td>
            <td class="text-end text-danger"><strong><?=number_format(($lastMonthData['total_du'] ?? 0) - ($lastMonthData['total_paye'] ?? 0), 2, ',', ' ')?> €</strong></td>
          </tr>
          <tr>
            <td colspan="2"><hr></td>
          </tr>
          <tr>
            <td>Payés:</td>
            <td class="text-end"><span class="badge bg-success"><?=$lastMonthData['nb_payes'] ?? 0?></span></td>
          </tr>
          <tr>
            <td>Partiels:</td>
            <td class="text-end"><span class="badge bg-warning"><?=$lastMonthData['nb_partiels'] ?? 0?></span></td>
          </tr>
          <tr>
            <td>En retard:</td>
            <td class="text-end"><span class="badge bg-danger"><?=$lastMonthData['nb_retard'] ?? 0?></span></td>
          </tr>
        </table>
      </div>
    </div>
  </div>
</div>

<div class="card">
  <div class="card-body">
    <table class="table table-striped table-hover">
      <thead><tr><th>Dossier</th><th>Montant dû</th><th>Montant payé</th><th>Echéance</th><th>Statut</th><th>Actions</th></tr></thead>
      <tbody>
        <?php foreach ($pay as $p): ?>
          <tr class="<?=($p['date_echeance'] && $p['date_echeance'] < date('Y-m-d') && $p['montant_paye'] < $p['montant_du']) ? 'table-danger' : ''?>">
            <td><strong><?=e($p['nom_client'])?></strong></td>
            <td><strong><?=number_format($p['montant_du'], 2, ',', ' ')?> €</strong></td>
            <td class="<?= $p['montant_paye'] >= $p['montant_du'] ? 'text-success' : '' ?>"><?=number_format($p['montant_paye'], 2, ',', ' ')?> €</td>
            <td><small class="text-muted"><?= $p['date_echeance'] ? date('d/m/Y', strtotime($p['date_echeance'])) : '-' ?></small></td>
            <td>
              <span class="badge bg-<?= $p['statut'] === 'payé' ? 'success' : ($p['statut'] === 'partiel' ? 'warning' : 'danger') ?>">
                <?=e($p['statut'])?>
              </span>
            </td>
            <td>
              <?php if ($p['montant_paye'] < $p['montant_du']): ?>
                <form method="post" style="display:inline">
                  <?=csrf_input()?>
                  <input type="hidden" name="action" value="mark_paid"><input type="hidden" name="id" value="<?=$p['id']?>">
                  <button class="btn btn-sm btn-success">Marquer payé</button>
                </form>
              <?php endif; ?>
              <button type="button" class="btn btn-sm btn-outline-secondary edit-paiement-btn" data-bs-toggle="modal" data-bs-target="#editPaiementModal" data-id="<?=$p['id']?>" data-dossier="<?=e($p['dossier_client_id'])?>" data-montant-du="<?=e($p['montant_du'])?>" data-montant-paye="<?=e($p['montant_paye'])?>" data-date-echeance="<?=e($p['date_echeance'])?>" data-statut="<?=e($p['statut'])?>">Modifier</button>
              <form method="post" action="<?=url('delete_paiement.php')?>" style="display:inline">
                <?=csrf_input()?>
                <input type="hidden" name="id" value="<?=$p['id']?>">
                <button class="btn btn-sm btn-danger" onclick="return confirm('Supprimer ce paiement ?')">Supprimer</button>
              </form>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<!-- Add Modal -->
<div class="modal fade" id="addModal" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      <form method="post">
        <?=csrf_input()?>
        <input type="hidden" name="action" value="create">
        <div class="modal-header">
          <h5 class="modal-title">Nouveau paiement</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <div class="mb-3"><label class="form-label">Dossier</label><select class="form-select" name="dossier_client_id"><?php foreach ($dossiers as $d): ?><option value="<?=$d['id']?>"><?=e($d['nom_client'])?></option><?php endforeach; ?></select></div>
          <div class="mb-3"><label class="form-label">Montant dû</label><input class="form-control" name="montant_du" required></div>
          <div class="mb-3"><label class="form-label">Montant payé</label><input class="form-control" name="montant_paye"></div>
          <div class="mb-3"><label class="form-label">Date échéance</label><input type="date" class="form-control" name="date_echeance"></div>
        </div>
        <div class="modal-footer">
          <button class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
          <button class="btn btn-primary">Créer</button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- Edit Modal -->
<div class="modal fade" id="editPaiementModal" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      <form method="post" id="editPaiementForm">
        <?=csrf_input()?>
        <input type="hidden" name="id" id="editPaiementId">
        <div class="modal-header">
          <h5 class="modal-title">Modifier paiement</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <div class="mb-3"><label class="form-label">Dossier</label><select class="form-select" name="dossier_client_id" id="editPaiementDossier"><?php foreach ($dossiers as $d): ?><option value="<?=$d['id']?>"><?=e($d['nom_client'])?></option><?php endforeach; ?></select></div>
          <div class="mb-3"><label class="form-label">Montant dû</label><input class="form-control" name="montant_du" id="editPaiementMontantDu" required></div>
          <div class="mb-3"><label class="form-label">Montant payé</label><input class="form-control" name="montant_paye" id="editPaiementMontantPaye"></div>
          <div class="mb-3"><label class="form-label">Date échéance</label><input type="date" class="form-control" name="date_echeance" id="editPaiementDate"></div>
          <div class="mb-3"><label class="form-label">Statut</label><select class="form-select" name="statut" id="editPaiementStatut"><option>payé</option><option>partiel</option><option>en retard</option></select></div>
        </div>
        <div class="modal-footer">
          <button class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
          <button class="btn btn-primary">Enregistrer</button>
        </div>
      </form>
    </div>
  </div>
</div>
<?php require __DIR__ . '/../templates/footer.php'; ?>