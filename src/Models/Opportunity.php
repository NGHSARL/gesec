<?php
// src/Models/Opportunity.php

class Opportunity {
    public static function create($data) {
        Database::execute("INSERT INTO opportunites (nom, type, contact_client, date_creation, statut) VALUES (?, ?, ?, NOW(), ?)", [$data['nom'], $data['type'], $data['contact_client'], $data['statut']]);
        $id = Database::lastInsertId();
        // auto-create dossier if accepted or client direct (only if no dossier exists yet)
        if (in_array($data['statut'], ['acceptée','client direct'])) {
            // Check if a dossier with this name already exists
            $existing = Database::fetch("SELECT id FROM dossiers_clients WHERE nom_client = ? LIMIT 1", [$data['nom']]);
            if (!$existing) {
                // create minimal dossier
                Database::execute("INSERT INTO dossiers_clients (nom_client, contact_principal, adresse_site, telephone_email, statut, date_creation) VALUES (?, ?, ?, ?, 'nouveau', NOW())", [$data['nom'], $data['contact_client'], '', '']);
            }
        }
        return $id;
    }

    public static function all() {
        return Database::fetchAll("SELECT * FROM opportunites ORDER BY date_creation DESC");
    }
}
