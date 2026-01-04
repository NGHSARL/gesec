<?php
// src/Models/User.php

class User {
    public static function create($data) {
        $hash = password_hash($data['password'], PASSWORD_DEFAULT);
        Database::execute("INSERT INTO users (nom, prenom, email, mot_de_passe_hash, role) VALUES (?, ?, ?, ?, ?)", [$data['nom'], $data['prenom'], $data['email'], $hash, $data['role']]);
        return Database::lastInsertId();
    }

    public static function find($id) {
        return Database::fetch("SELECT id, nom, prenom, email, role FROM users WHERE id = ?", [$id]);
    }

    public static function all() {
        return Database::fetchAll("SELECT id, nom, prenom, email, role FROM users ORDER BY nom");
    }

    public static function update($id, $data) {
        if (isset($data['password']) && !empty($data['password'])) {
            $hash = password_hash($data['password'], PASSWORD_DEFAULT);
            Database::execute("UPDATE users SET nom = ?, prenom = ?, email = ?, mot_de_passe_hash = ?, role = ? WHERE id = ?", [
                $data['nom'], $data['prenom'], $data['email'], $hash, $data['role'], $id
            ]);
        } else {
            Database::execute("UPDATE users SET nom = ?, prenom = ?, email = ?, role = ? WHERE id = ?", [
                $data['nom'], $data['prenom'], $data['email'], $data['role'], $id
            ]);
        }
    }
}
