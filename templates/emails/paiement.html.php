<?php
// templates/emails/paiement.html.php
// Available variables: $dossier
?>
<p>Bonjour,</p>
<p>Nous vous informons d'un paiement en retard pour le dossier <strong><?= htmlspecialchars($dossier['nom_client'] ?? '') ?></strong>.</p>
<ul>
  <li><strong>Montant dû:</strong> <?= htmlspecialchars($dossier['montant_du'] ?? '') ?></li>
  <li><strong>Montant payé:</strong> <?= htmlspecialchars($dossier['montant_paye'] ?? '') ?></li>
  <li><strong>Échéance:</strong> <?= htmlspecialchars($dossier['date_echeance'] ?? '') ?></li>
</ul>
<p>Merci de bien vouloir prendre les mesures nécessaires.</p>
<p>Cordialement,<br><?= APP_NAME ?></p>