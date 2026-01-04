<?php
// src/Models/Payment.php

class Payment {
    public static function create($data) {
        $montant_du = floatval($data['montant_du']);
        $montant_paye = floatval($data['montant_paye'] ?? 0);
        $statut = $data['statut'] ?? (($montant_paye >= $montant_du) ? 'payé' : (($montant_paye > 0) ? 'partiel' : 'en retard'));
        Database::execute("INSERT INTO paiements (dossier_client_id, montant_du, montant_paye, date_echeance, statut) VALUES (?, ?, ?, ?, ?)", [$data['dossier_client_id'], $montant_du, $montant_paye, $data['date_echeance'], $statut]);
        return Database::lastInsertId();
    }

    public static function overdue() {
        return Database::fetchAll("SELECT p.*, d.nom_client FROM paiements p LEFT JOIN dossiers_clients d ON p.dossier_client_id=d.id WHERE p.date_echeance < CURDATE() AND p.montant_paye < p.montant_du");
    }

    public static function monthlyReminders() {
        return self::overdue();
    }
}
