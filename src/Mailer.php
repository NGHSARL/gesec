<?php
// src/Mailer.php

class Mailer {
    public static function send($to, $subject, $message, $headers = []) {
        // If PHPMailer is available and SMTP configured, use it
        if (!empty(SMTP_HOST) && class_exists('\PHPMailer\PHPMailer\PHPMailer')) {
            try {
                $mail = new \PHPMailer\PHPMailer\PHPMailer(true);
                $mail->isSMTP();
                $mail->Host = SMTP_HOST;
                $mail->SMTPAuth = true;
                $mail->Username = SMTP_USER;
                $mail->Password = SMTP_PASS;
                $mail->SMTPSecure = 'tls';
                $mail->Port = SMTP_PORT;
                $mail->setFrom(MAIL_FROM, MAIL_FROM_NAME);
                $mail->addAddress($to);
                $mail->isHTML(true);
                $mail->Subject = $subject;
                $mail->Body = $message;
                if (isset($headers['AltBody'])) {
                    $mail->AltBody = $headers['AltBody'];
                }
                $mail->send();
                return true;
            } catch (\PHPMailer\PHPMailer\Exception $e) {
                error_log('PHPMailer error: ' . $e->getMessage());
            }
        }

        // Fallback to mail()
        $hdrs = array_merge([
            'From' => MAIL_FROM,
            'MIME-Version' => '1.0',
            'Content-type' => 'text/html; charset=utf-8'
        ], $headers);

        $rawHeaders = '';
        foreach ($hdrs as $k => $v) {
            $rawHeaders .= "$k: $v\r\n";
        }

        if (mail($to, $subject, $message, $rawHeaders)) {
            return true;
        }

        error_log("Mailer: mail() failed for $to ($subject)");
        return false;
    }

    public static function renderTemplate($name, $data = [], $format = 'html') {
        $ext = $format === 'html' ? 'html' : 'txt';
        $file = __DIR__ . '/../templates/emails/' . $name . '.' . $ext . '.php';
        if (!file_exists($file)) return false;
        extract($data, EXTR_SKIP);
        ob_start();
        include $file;
        return ob_get_clean();
    }

    public static function sendTemplate($to, $subject, $templateName, $data = []) {
        $html = self::renderTemplate($templateName, $data, 'html');
        $txt = self::renderTemplate($templateName, $data, 'txt');
        if ($html === false && $txt === false) return false;

        // Prefer HTML when available
        if (!empty(SMTP_HOST) && class_exists('\PHPMailer\PHPMailer\PHPMailer')) {
            try {
                $mail = new \PHPMailer\PHPMailer\PHPMailer(true);
                $mail->isSMTP();
                $mail->Host = SMTP_HOST;
                $mail->SMTPAuth = true;
                $mail->Username = SMTP_USER;
                $mail->Password = SMTP_PASS;
                $mail->SMTPSecure = 'tls';
                $mail->Port = SMTP_PORT;
                $mail->setFrom(MAIL_FROM, MAIL_FROM_NAME);
                $mail->addAddress($to);
                $mail->isHTML(true);
                $mail->Subject = $subject;
                $mail->Body = $html ?: nl2br($txt);
                if ($txt) $mail->AltBody = $txt;
                $mail->send();
                return true;
            } catch (\PHPMailer\PHPMailer\Exception $e) {
                error_log('PHPMailer error: ' . $e->getMessage());
            }
        }

        // fallback
        $body = $html ?: nl2br($txt ?: '');
        $headers = ['Content-type' => 'text/html; charset=utf-8'];
        if ($txt) $headers['AltBody'] = $txt;
        return self::send($to, $subject, $body, $headers);
    }

    public static function notifyUser($userId, $type, $payload) {
        // allow payload to be string (message) or array
        $message = is_string($payload) ? $payload : (isset($payload['message']) ? $payload['message'] : json_encode($payload));
        Database::execute("INSERT INTO notifications (user_id, type, message, lu, date_creation) VALUES (?, ?, ?, 0, NOW())", [$userId, $type, $message]);

        $user = Database::fetch("SELECT id, email, nom, prenom FROM users WHERE id = ?", [$userId]);
        if ($user && !empty($user['email'])) {
            $subject = '[' . APP_NAME . '] ' . ucfirst($type);
            $data = is_array($payload) ? $payload : ['message' => $message];
            // use template if exists
            if (self::renderTemplate($type, $data, 'html') !== false) {
                $ok = self::sendTemplate($user['email'], $subject, $type, $data);
                $currentUserId = Auth::user()['id'] ?? null;
                log_event($currentUserId, 'email', $userId, 'sent', ['type' => $type, 'template' => $type, 'ok' => (int)$ok]);
            } else {
                $body = "<p>Bonjour " . htmlspecialchars($user['prenom'] ?? $user['nom']) . ",</p>";
                $body .= "<p>" . nl2br(htmlspecialchars($message)) . "</p>";
                $ok = self::send($user['email'], $subject, $body);
                $currentUserId = Auth::user()['id'] ?? null;
                log_event($currentUserId, 'email', $userId, 'sent', ['type' => $type, 'template' => null, 'ok' => (int)$ok]);
            }
        }
    }
}
