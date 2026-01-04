<?php
// src/Models/Notification.php

class Notification {
    public static function allForUser($userId) {
        return Database::fetchAll("SELECT * FROM notifications WHERE user_id = ? ORDER BY date_creation DESC", [$userId]);
    }

    public static function markRead($id) {
        Database::execute("UPDATE notifications SET lu = 1 WHERE id = ?", [$id]);
    }
}
