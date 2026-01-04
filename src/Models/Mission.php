<?php
// src/Models/Mission.php

class Mission {
    public static function create($data) {
        Database::execute("INSERT INTO missions_supervision (dossier_client_id, nom_mission, date_planification, superviseur_id, rapport_mission, besoins_materiels, besoins_humains, statut) VALUES (?, ?, ?, ?, ?, ?, ?, ?)", [$data['dossier_client_id'], $data['nom_mission'], $data['date_planification'], $data['superviseur_id'], $data['rapport_mission'] ?? '', $data['besoins_materiels'] ?? '', $data['besoins_humains'] ?? '', $data['statut'] ?? 'en attente']);
        $id = Database::lastInsertId();
        // notify supervisor with structured payload
        if (!empty($data['superviseur_id'])) {
            $payload = ['mission' => ['id' => $id, 'titre' => $data['nom_mission'], 'date_planification' => $data['date_planification'] ?? null]];
            Mailer::notifyUser($data['superviseur_id'], 'mission', $payload);
        }
        return $id;
    }

    public static function all() {
        return Database::fetchAll("SELECT m.*, d.nom_client, u.nom AS superviseur_nom, u.prenom AS superviseur_prenom FROM missions_supervision m LEFT JOIN dossiers_clients d ON m.dossier_client_id=d.id LEFT JOIN users u ON m.superviseur_id=u.id ORDER BY m.date_planification DESC");
    }

    public static function find($id) {
        return Database::fetch("SELECT * FROM missions_supervision WHERE id = ?", [$id]);
    }
}
