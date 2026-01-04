<?php
// src/Auth.php

class Auth {
    public static function attempt($email, $password) {
        $user = Database::fetch("SELECT * FROM users WHERE email = ? LIMIT 1", [$email]);
        if ($user && password_verify($password, $user['mot_de_passe_hash'])) {
            // store minimal user data in session
            $_SESSION['user'] = [
                'id' => $user['id'],
                'email' => $user['email'],
                'role' => $user['role'],
                'nom' => $user['nom'],
                'prenom' => $user['prenom']
            ];
            return true;
        }
        return false;
    }

    public static function check() {
        return isset($_SESSION['user']);
    }

    public static function user() {
        return $_SESSION['user'] ?? null;
    }

    public static function logout() {
        unset($_SESSION['user']);
    }

    public static function isAdmin() {
        return self::check() && ($_SESSION['user']['role'] === 'admin');
    }
}
