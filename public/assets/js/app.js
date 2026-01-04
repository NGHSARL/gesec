// public/assets/js/app.js
console.log('GESEC app loaded');
// Modal population handlers
document.addEventListener('DOMContentLoaded', function(){
  // Opportunité
  var editOpModal = document.getElementById('editOpModal');
  if (editOpModal) {
    editOpModal.addEventListener('show.bs.modal', function (event) {
      var btn = event.relatedTarget;
      document.getElementById('editOpId').value = btn.getAttribute('data-id');
      document.getElementById('editOpNom').value = btn.getAttribute('data-nom') || '';
      document.getElementById('editOpType').value = btn.getAttribute('data-type') || ''; 
      document.getElementById('editOpContact').value = btn.getAttribute('data-contact') || '';
      document.getElementById('editOpStatut').value = btn.getAttribute('data-statut') || '';
      document.getElementById('editOpForm').action = 'edit_opportunite.php?id=' + btn.getAttribute('data-id');
    });
  }

  // Dossier
  var editDossierModal = document.getElementById('editDossierModal');
  if (editDossierModal) {
    editDossierModal.addEventListener('show.bs.modal', function (event) {
      var btn = event.relatedTarget;
      document.getElementById('editDossierId').value = btn.getAttribute('data-id');
      document.getElementById('editDossierNom').value = btn.getAttribute('data-nom_client') || '';
      document.getElementById('editDossierContact').value = btn.getAttribute('data-contact_principal') || '';
      document.getElementById('editDossierAdresse').value = btn.getAttribute('data-adresse_site') || '';
      document.getElementById('editDossierTel').value = btn.getAttribute('data-telephone_email') || '';
      document.getElementById('editDossierStatut').value = btn.getAttribute('data-statut') || '';
      document.getElementById('editDossierNotes').value = btn.getAttribute('data-notes') || '';
      document.getElementById('editDossierForm').action = 'edit_dossier.php?id=' + btn.getAttribute('data-id');
    });
  }

  // Agent
  var editAgentModal = document.getElementById('editAgentModal');
  if (editAgentModal) {
    editAgentModal.addEventListener('show.bs.modal', function (event) {
      var btn = event.relatedTarget;
      document.getElementById('editAgentId').value = btn.getAttribute('data-id');
      document.getElementById('editAgentNom').value = btn.getAttribute('data-nom') || '';
      document.getElementById('editAgentPrenom').value = btn.getAttribute('data-prenom') || '';
      document.getElementById('editAgentContact').value = btn.getAttribute('data-contact') || '';
      document.getElementById('editAgentCompetences').value = btn.getAttribute('data-competences') || '';
      document.getElementById('editAgentDisponibilite').value = btn.getAttribute('data-disponibilite') || '';
      document.getElementById('editAgentForm').action = 'edit_agent.php?id=' + btn.getAttribute('data-id');
    });
  }

  // Mission
  var editMissionModal = document.getElementById('editMissionModal');
  if (editMissionModal) {
    editMissionModal.addEventListener('show.bs.modal', function (event) {
      var btn = event.relatedTarget;
      document.getElementById('editMissionId').value = btn.getAttribute('data-id');
      document.getElementById('editMissionNom').value = btn.getAttribute('data-nom') || '';
      document.getElementById('editMissionDate').value = btn.getAttribute('data-date') || '';
      document.getElementById('editMissionMat').value = btn.getAttribute('data-besoins-materiels') || '';
      document.getElementById('editMissionHum').value = btn.getAttribute('data-besoins-humains') || '';
      document.getElementById('editMissionStatut').value = btn.getAttribute('data-statut') || '';
      // select dossier and superviseur if provided
      var dossier = btn.getAttribute('data-dossier'); if (dossier) document.getElementById('editMissionDossier').value = dossier;
      var sup = btn.getAttribute('data-superviseur'); if (sup) document.getElementById('editMissionSuperviseur').value = sup;
      document.getElementById('editMissionForm').action = 'edit_mission.php?id=' + btn.getAttribute('data-id');
    });
  }

  // Upload report modal
  var uploadModal = document.getElementById('uploadReportModal');
  if (uploadModal) {
    uploadModal.addEventListener('show.bs.modal', function (event) {
      var btn = event.relatedTarget;
      document.getElementById('uploadMissionId').value = btn.getAttribute('data-id');
    });
  }

  // Paiement
  var editPaiementModal = document.getElementById('editPaiementModal');
  if (editPaiementModal) {
    editPaiementModal.addEventListener('show.bs.modal', function (event) {
      var btn = event.relatedTarget;
      document.getElementById('editPaiementId').value = btn.getAttribute('data-id');
      document.getElementById('editPaiementMontantDu').value = btn.getAttribute('data-montant-du') || '';
      document.getElementById('editPaiementMontantPaye').value = btn.getAttribute('data-montant-paye') || '';
      document.getElementById('editPaiementDate').value = btn.getAttribute('data-date-echeance') || '';
      document.getElementById('editPaiementStatut').value = btn.getAttribute('data-statut') || '';
      var dossier = btn.getAttribute('data-dossier'); if (dossier) document.getElementById('editPaiementDossier').value = dossier;
      document.getElementById('editPaiementForm').action = 'edit_paiement.php?id=' + btn.getAttribute('data-id');
    });
  }

});
