<?php
namespace App\Helpers;

class UserSyncHelper {
    private static $ensured = false;

    public static function ensureTables() {
        if (self::$ensured) return;
        self::$ensured = true;
        try {
            $db = \Config\Database::pdoConnect();
            $db->exec("
                CREATE TABLE IF NOT EXISTS `customer_users` (
                    `id` INT AUTO_INCREMENT PRIMARY KEY,
                    `name` VARCHAR(100) NOT NULL,
                    `phone` VARCHAR(30) NOT NULL UNIQUE,
                    `email` VARCHAR(150) NULL UNIQUE,
                    `password` VARCHAR(255) NOT NULL,
                    `is_banned` TINYINT(1) DEFAULT 0,
                    `ip_address` VARCHAR(45) NULL,
                    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
            ");
            try { $db->exec("ALTER TABLE `customer_users` MODIFY COLUMN `password` VARCHAR(255) NOT NULL"); } catch (\Throwable $ignore) {}
            try { $db->query("SELECT `email` FROM `customer_users` LIMIT 1"); } catch (\Throwable $e) {
                try { $db->exec("ALTER TABLE `customer_users` ADD COLUMN `email` VARCHAR(150) NULL UNIQUE AFTER `phone`"); } catch (\Throwable $ignore) {}
            }
            try { $db->query("SELECT `is_banned` FROM `customer_users` LIMIT 1"); } catch (\Throwable $e) {
                try { $db->exec("ALTER TABLE `customer_users` ADD COLUMN `is_banned` TINYINT(1) DEFAULT 0"); } catch (\Throwable $ignore) {}
            }
            try { $db->query("SELECT `ip_address` FROM `customer_users` LIMIT 1"); } catch (\Throwable $e) {
                try { $db->exec("ALTER TABLE `customer_users` ADD COLUMN `ip_address` VARCHAR(45) NULL"); } catch (\Throwable $ignore) {}
            }
            try { $db->query("SELECT `user_id` FROM `user_questions` LIMIT 1"); } catch (\Throwable $e) {
                try { $db->exec("ALTER TABLE `user_questions` ADD COLUMN `user_id` INT NULL DEFAULT NULL AFTER `id`"); } catch (\Throwable $ignore) {}
            }
            $db->exec("
                CREATE TABLE IF NOT EXISTS `user_quran_bookmarks` (
                    `id` INT AUTO_INCREMENT PRIMARY KEY,
                    `user_id` INT NOT NULL,
                    `surah_num` INT NOT NULL,
                    `ayah_num` INT NOT NULL,
                    `surah_name` VARCHAR(120) DEFAULT '',
                    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                    UNIQUE KEY `uq_user_bm` (`user_id`, `surah_num`, `ayah_num`)
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
            ");
            $db->exec("
                CREATE TABLE IF NOT EXISTS `user_quran_notes` (
                    `id` INT AUTO_INCREMENT PRIMARY KEY,
                    `user_id` INT NOT NULL,
                    `surah_num` INT NOT NULL,
                    `ayah_num` INT NOT NULL,
                    `note_text` TEXT NOT NULL,
                    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
                    UNIQUE KEY `uq_user_note` (`user_id`, `surah_num`, `ayah_num`)
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
            ");
            $db->exec("
                CREATE TABLE IF NOT EXISTS `user_quran_hifz` (
                    `id` INT AUTO_INCREMENT PRIMARY KEY,
                    `user_id` INT NOT NULL,
                    `surah_num` INT NOT NULL,
                    `ayah_num` INT NOT NULL,
                    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                    UNIQUE KEY `uq_user_hifz` (`user_id`, `surah_num`, `ayah_num`)
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
            ");
            $db->exec("
                CREATE TABLE IF NOT EXISTS `user_quran_last_read` (
                    `user_id` INT PRIMARY KEY,
                    `surah_num` INT NOT NULL,
                    `ayah_num` INT NOT NULL,
                    `surah_name` VARCHAR(120) DEFAULT '',
                    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
            ");
            $db->exec("
                CREATE TABLE IF NOT EXISTS `user_hadith_bookmarks` (
                    `id` INT AUTO_INCREMENT PRIMARY KEY,
                    `user_id` INT NOT NULL,
                    `book_key` VARCHAR(60) NOT NULL,
                    `book_name` VARCHAR(160) DEFAULT '',
                    `hadith_num` VARCHAR(40) NOT NULL,
                    `hadith_text` TEXT NULL,
                    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                    UNIQUE KEY `uq_user_hadith` (`user_id`, `book_key`, `hadith_num`)
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
            ");
        } catch (\Throwable $e) {
            error_log('UserSyncHelper::ensureTables error: ' . $e->getMessage());
        }
    }

    public static function getQuranState($userId) {
        self::ensureTables();
        $userId = (int)$userId;
        $db = \Config\Database::pdoConnect();
        $bookmarks = [];
        $st = $db->prepare("SELECT surah_num, ayah_num, surah_name, created_at FROM user_quran_bookmarks WHERE user_id = ? ORDER BY created_at DESC");
        $st->execute([$userId]);
        foreach ($st->fetchAll(\PDO::FETCH_ASSOC) as $r) {
            $k = $r['surah_num'] . ':' . $r['ayah_num'];
            $bookmarks[$k] = [
                'surah' => (int)$r['surah_num'],
                'ayah' => (int)$r['ayah_num'],
                'surahName' => $r['surah_name'],
                'ts' => strtotime($r['created_at']) * 1000,
            ];
        }

        $notes = [];
        $st = $db->prepare("SELECT surah_num, ayah_num, note_text FROM user_quran_notes WHERE user_id = ?");
        $st->execute([$userId]);
        foreach ($st->fetchAll(\PDO::FETCH_ASSOC) as $r) {
            $notes[$r['surah_num'] . ':' . $r['ayah_num']] = $r['note_text'];
        }

        $hifz = [];
        $st = $db->prepare("SELECT surah_num, ayah_num FROM user_quran_hifz WHERE user_id = ?");
        $st->execute([$userId]);
        foreach ($st->fetchAll(\PDO::FETCH_ASSOC) as $r) {
            $hifz[$r['surah_num'] . ':' . $r['ayah_num']] = true;
        }

        $st = $db->prepare("SELECT surah_num, ayah_num, surah_name, updated_at FROM user_quran_last_read WHERE user_id = ? LIMIT 1");
        $st->execute([$userId]);
        $lr = $st->fetch(\PDO::FETCH_ASSOC);
        $lastRead = $lr ? [
            'surah' => (int)$lr['surah_num'],
            'ayah' => (int)$lr['ayah_num'],
            'surahName' => $lr['surah_name'],
            'ts' => strtotime($lr['updated_at']) * 1000,
        ] : null;

        return [
            'bookmarks' => $bookmarks,
            'notes' => $notes,
            'hifz' => $hifz,
            'last_read' => $lastRead,
        ];
    }

    public static function getHadithBookmarks($userId) {
        self::ensureTables();
        $db = \Config\Database::pdoConnect();
        $st = $db->prepare("SELECT id, book_key, book_name, hadith_num, hadith_text, created_at FROM user_hadith_bookmarks WHERE user_id = ? ORDER BY created_at DESC");
        $st->execute([(int)$userId]);
        return $st->fetchAll(\PDO::FETCH_ASSOC);
    }
}
