<?php
namespace App\Helpers;

class NotifyHelper {
    private static $ensured = false;

    public static function ensureTables() {
        if (self::$ensured) return;
        self::$ensured = true;
        try {
            $db = \Config\Database::pdoConnect();
            $db->exec("
                CREATE TABLE IF NOT EXISTS `user_notifications` (
                    `id` INT AUTO_INCREMENT PRIMARY KEY,
                    `user_id` INT NOT NULL,
                    `type` VARCHAR(40) NOT NULL DEFAULT 'general',
                    `title` VARCHAR(255) NOT NULL,
                    `message` TEXT NULL,
                    `link` VARCHAR(500) NULL,
                    `is_read` TINYINT(1) NOT NULL DEFAULT 0,
                    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
                    KEY `idx_notif_user` (`user_id`, `is_read`),
                    KEY `idx_notif_created` (`created_at`)
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
            ");
        } catch (\Throwable $e) {
            error_log('NotifyHelper::ensureTables error: ' . $e->getMessage());
        }
    }

    /** Insert a notification for a site user. Returns insert id or 0. */
    public static function add($userId, $title, $message = '', $link = '', $type = 'general') {
        $userId = (int)$userId;
        if ($userId <= 0) return 0;
        self::ensureTables();
        try {
            $db = \Config\Database::pdoConnect();
            $st = $db->prepare("INSERT INTO user_notifications (user_id, type, title, message, link) VALUES (?, ?, ?, ?, ?)");
            $st->execute([$userId, mb_substr((string)$type, 0, 40), mb_substr((string)$title, 0, 255), (string)$message, mb_substr((string)$link, 0, 500)]);
            return (int)$db->lastInsertId();
        } catch (\Throwable $e) {
            error_log('NotifyHelper::add error: ' . $e->getMessage());
            return 0;
        }
    }

    /**
     * Resolve the site-user id behind a question row.
     *
     * Only the question's own `user_id` is trusted. We deliberately do NOT fall
     * back to matching the email column: a guest/imported question may carry an
     * email that belongs to some unrelated registered user, which used to put
     * "your question was answered" notifications into the wrong user's panel.
     */
    public static function resolveUserId($question) {
        if (empty($question)) return 0;
        $userId = (int)($question['user_id'] ?? 0);
        return $userId > 0 ? $userId : 0;
    }

    public static function forUser($userId, $limit = 30) {
        $userId = (int)$userId;
        if ($userId <= 0) return [];
        self::ensureTables();
        try {
            $db = \Config\Database::pdoConnect();
            $limit = max(1, min(200, (int)$limit));
            $st = $db->prepare("SELECT * FROM user_notifications WHERE user_id = ? ORDER BY id DESC LIMIT {$limit}");
            $st->execute([$userId]);
            return $st->fetchAll(\PDO::FETCH_ASSOC);
        } catch (\Throwable $e) {
            return [];
        }
    }

    public static function unreadCount($userId) {
        $userId = (int)$userId;
        if ($userId <= 0) return 0;
        self::ensureTables();
        try {
            $db = \Config\Database::pdoConnect();
            $st = $db->prepare("SELECT COUNT(*) FROM user_notifications WHERE user_id = ? AND is_read = 0");
            $st->execute([$userId]);
            return (int)$st->fetchColumn();
        } catch (\Throwable $e) {
            return 0;
        }
    }

    public static function markAllRead($userId) {
        $userId = (int)$userId;
        if ($userId <= 0) return 0;
        self::ensureTables();
        try {
            $db = \Config\Database::pdoConnect();
            $st = $db->prepare("UPDATE user_notifications SET is_read = 1 WHERE user_id = ? AND is_read = 0");
            $st->execute([$userId]);
            return $st->rowCount();
        } catch (\Throwable $e) {
            return 0;
        }
    }

    public static function delete($userId, $id) {
        $userId = (int)$userId;
        $id = (int)$id;
        if ($userId <= 0 || $id <= 0) return false;
        self::ensureTables();
        try {
            $db = \Config\Database::pdoConnect();
            $st = $db->prepare("DELETE FROM user_notifications WHERE user_id = ? AND id = ?");
            $st->execute([$userId, $id]);
            return $st->rowCount() > 0;
        } catch (\Throwable $e) {
            return false;
        }
    }

    /**
     * Notify a site user that their question was answered — in-panel notification + email.
     * Safe to call from any answer path (admin panel, bulk approve, MCP/AI API).
     */
    public static function notifyQuestionAnswered($question, $answerText, $siteSettings = [], $title = 'আপনার প্রশ্নের উত্তর দেওয়া হয়েছে') {
        if (empty($question)) return false;
        $userId = self::resolveUserId($question);
        $preview = trim(preg_replace('/\s+/u', ' ', strip_tags((string)$answerText)));
        $preview = mb_substr($preview, 0, 220);
        $link = (defined('URLROOT') ? URLROOT : '') . '/question/' . (int)($question['id'] ?? 0);

        if ($userId > 0) {
            // Only notify when the question really belongs to this site user.
            $qOwner = (int)($question['user_id'] ?? 0);
            if ($qOwner === $userId) {
                self::add($userId, $title, $preview, $link, 'question_answered');
            }
        }

        $email = trim((string)($question['email'] ?? ''));
        if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return $userId > 0;
        }

        $siteTitle = htmlspecialchars((string)($siteSettings['site_title'] ?? 'RESPONSE WITH NUR-LAB'));
        $message = "
        <div style='font-family: Arial, sans-serif; max-width: 600px; margin: 0 auto; padding: 20px; border: 1px solid #e2e8f0; border-radius: 12px;'>
            <h2 style='color: #0b7c4d; text-align: center;'>" . $siteTitle . "</h2>
            <p>আসসালামু আলাইকুম <strong>" . htmlspecialchars((string)($question['name'] ?? '')) . "</strong>,</p>
            <p>আপনার পাঠানো প্রশ্নটির উত্তর দেওয়া হয়েছে।</p>
            <div style='background: #f8fafc; padding: 15px; border-radius: 8px; margin: 20px 0; border-left: 4px solid #0b7c4d;'>
                <strong>আপনার প্রশ্ন:</strong><br>" . nl2br(htmlspecialchars((string)($question['question'] ?? ''))) . "
            </div>
            <div style='background: #f8fafc; padding: 15px; border-radius: 8px; margin: 20px 0; border-left: 4px solid #2563eb;'>
                <strong>উত্তর:</strong><br>" . nl2br(htmlspecialchars((string)$answerText)) . "
            </div>
            <p style='text-align: center; margin: 30px 0;'>
                <a href='" . $link . "' style='background: #0b7c4d; color: white; padding: 12px 25px; border-radius: 50px; text-decoration: none; font-weight: bold;'>উত্তরটি দেখতে এখানে ক্লিক করুন</a>
            </p>
            <hr style='border: none; border-top: 1px solid #eee; margin: 25px 0;'>
            <p style='font-size: 0.8rem; color: #94a3b8; text-align: center;'>ধন্যবাদান্তে,<br>" . $siteTitle . "</p>
        </div>";

        try {
            require_once APPPATH . 'Helpers/Mailer.php';
            \App\Helpers\Mailer::sendAsync($email, $title . ' - ' . ($siteSettings['site_title'] ?? 'RESPONSE WITH NUR-LAB'), $message, $siteSettings);
        } catch (\Throwable $e) {
            error_log('notifyQuestionAnswered mail error: ' . $e->getMessage());
        }

        return true;
    }
}
