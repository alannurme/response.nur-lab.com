<?php
namespace App\Helpers;

class AuthorRequestHelper {
    private static $ensured = false;

    public static function ensureTables() {
        if (self::$ensured) return;
        self::$ensured = true;
        try {
            $db = \Config\Database::pdoConnect();
            $db->exec("
                CREATE TABLE IF NOT EXISTS `author_requests` (
                    `id` INT AUTO_INCREMENT PRIMARY KEY,
                    `user_id` INT NOT NULL,
                    `message` TEXT NULL,
                    `status` ENUM('pending','approved','rejected') NOT NULL DEFAULT 'pending',
                    `admin_note` TEXT NULL,
                    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
                    `reviewed_at` TIMESTAMP NULL DEFAULT NULL,
                    INDEX idx_author_requests_user (`user_id`, `status`),
                    INDEX idx_author_requests_status (`status`)
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
            ");
            try {
                $db->exec("ALTER TABLE `customer_users` ADD COLUMN `is_author` TINYINT(1) NOT NULL DEFAULT 0");
            } catch (\Throwable $ignore) {}
            try {
                $db->exec("ALTER TABLE `customer_users` ADD COLUMN `avatar` VARCHAR(500) NULL DEFAULT NULL");
            } catch (\Throwable $ignore) {}

            // Author-submitted posts need a pending/rejected workflow and an owner column
            try {
                $db->exec("ALTER TABLE `posts` MODIFY COLUMN `status` ENUM('published','draft','pending','rejected') NOT NULL DEFAULT 'published'");
            } catch (\Throwable $ignore) {}
            try {
                $db->exec("ALTER TABLE `posts` ADD COLUMN `author_user_id` INT NULL DEFAULT NULL");
            } catch (\Throwable $ignore) {}
            try {
                $db->exec("ALTER TABLE `posts` ADD INDEX idx_posts_author_user (`author_user_id`, `status`)");
            } catch (\Throwable $ignore) {}
        } catch (\Throwable $e) {
            error_log('AuthorRequestHelper::ensureTables error: ' . $e->getMessage());
        }
    }

    public static function getLatestRequest($userId) {
        $userId = (int)$userId;
        if ($userId <= 0) return null;
        try {
            self::ensureTables();
            $db = \Config\Database::pdoConnect();
            $st = $db->prepare("SELECT id, user_id, message, status, admin_note, created_at, reviewed_at FROM author_requests WHERE user_id = ? ORDER BY id DESC LIMIT 1");
            $st->execute([$userId]);
            $row = $st->fetch(\PDO::FETCH_ASSOC);
            return $row ?: null;
        } catch (\Throwable $e) {
            error_log('AuthorRequestHelper::getLatestRequest error: ' . $e->getMessage());
            return null;
        }
    }

    public static function isApprovedAuthor($userId) {
        $userId = (int)$userId;
        if ($userId <= 0) return false;
        try {
            self::ensureTables();
            $db = \Config\Database::pdoConnect();
            $st = $db->prepare("SELECT status FROM author_requests WHERE user_id = ? ORDER BY id DESC LIMIT 1");
            $st->execute([$userId]);
            $status = $st->fetchColumn();
            if ($status === 'approved') return true;
            try {
                $st2 = $db->prepare("SELECT `is_author` FROM customer_users WHERE id = ? LIMIT 1");
                $st2->execute([$userId]);
                $flag = $st2->fetchColumn();
                return (int)$flag === 1;
            } catch (\Throwable $e2) {
                return false;
            }
        } catch (\Throwable $e) {
            error_log('AuthorRequestHelper::isApprovedAuthor error: ' . $e->getMessage());
            return false;
        }
    }

    public static function createRequest($userId, $message) {
        $userId = (int)$userId;
        if ($userId <= 0) return false;
        try {
            self::ensureTables();
            $db = \Config\Database::pdoConnect();
            $st = $db->prepare("SELECT id FROM author_requests WHERE user_id = ? AND status IN ('pending','approved') LIMIT 1");
            $st->execute([$userId]);
            if ($st->fetch(\PDO::FETCH_ASSOC)) return false;

            $message = trim((string)$message);
            if (mb_strlen($message) > 1000) {
                $message = mb_substr($message, 0, 1000);
            }
            $ins = $db->prepare("INSERT INTO author_requests (user_id, message, status) VALUES (?, ?, 'pending')");
            $ins->execute([$userId, $message !== '' ? $message : null]);
            return true;
        } catch (\Throwable $e) {
            error_log('AuthorRequestHelper::createRequest error: ' . $e->getMessage());
            return false;
        }
    }

    public static function countRequests() {
        $out = ['pending' => 0, 'approved' => 0, 'rejected' => 0, 'total' => 0];
        try {
            self::ensureTables();
            $db = \Config\Database::pdoConnect();
            $rows = $db->query("SELECT status, COUNT(*) AS c FROM author_requests GROUP BY status")->fetchAll(\PDO::FETCH_ASSOC);
            foreach ($rows as $r) {
                $s = (string)($r['status'] ?? '');
                $c = (int)($r['c'] ?? 0);
                if (isset($out[$s])) $out[$s] = $c;
                $out['total'] += $c;
            }
        } catch (\Throwable $e) {
            error_log('AuthorRequestHelper::countRequests error: ' . $e->getMessage());
        }
        return $out;
    }
}
