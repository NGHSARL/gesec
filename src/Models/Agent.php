<?php
// src/Models/Agent.php

class Agent {
    public static function create($data) {
        Database::execute("INSERT INTO agents (nom, prenom, contact, competences, disponibilite) VALUES (?, ?, ?, ?, ?)", [$data['nom'], $data['prenom'], $data['contact'], $data['competences'] ?? '', $data['disponibilite'] ?? 'disponible']);
        return Database::lastInsertId();
    }

    public static function available() {
        return Database::fetchAll("SELECT * FROM agents WHERE disponibilite = 'disponible'");
    }

    public static function find($id) {
        return Database::fetch("SELECT * FROM agents WHERE id = ?", [$id]);
    }
}
