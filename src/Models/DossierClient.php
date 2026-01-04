<?php
// src/Models/DossierClient.php

class DossierClient {
    public static function create($data) {
        Database::execute("INSERT INTO dossiers_clients (nom_client, contact_principal, adresse_site, telephone_email, statut, date_creation, notes) VALUES (?, ?, ?, ?, ?, NOW(), ?)", [$data['nom_client'], $data['contact_principal'], $data['adresse_site'], $data['telephone_email'], $data['statut'] ?? 'nouveau', $data['notes'] ?? '']);
        return Database::lastInsertId();
    }

    public static function find($id) {
        return Database::fetch("SELECT * FROM dossiers_clients WHERE id = ?", [$id]);
    }

    public static function all() {
        return Database::fetchAll("SELECT * FROM dossiers_clients ORDER BY date_creation DESC");
    }
}
