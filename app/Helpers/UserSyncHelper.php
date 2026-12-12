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
            $db->exec("
                CREATE TABLE IF NOT EXISTS `user_post_bookmarks` (
                    `id` INT AUTO_INCREMENT PRIMARY KEY,
                    `user_id` INT NOT NULL,
                    `post_id` INT NOT NULL,
                    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                    UNIQUE KEY `uq_user_post_bm` (`user_id`, `post_id`),
                    KEY `idx_post_bm_post` (`post_id`)
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
            ");
            $db->exec("
                CREATE TABLE IF NOT EXISTS `user_post_highlights` (
                    `id` INT AUTO_INCREMENT PRIMARY KEY,
                    `user_id` INT NOT NULL,
                    `post_id` INT NOT NULL,
                    `quote` TEXT NOT NULL,
                    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                    KEY `idx_hl_user_post` (`user_id`, `post_id`)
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

    /* ------------------------------------------------------------------
     | Article (post) bookmarks
     * ------------------------------------------------------------------ */

    public static function getPostBookmarks($userId) {
        self::ensureTables();
        $userId = (int)$userId;
        if ($userId <= 0) return [];
        $db = \Config\Database::pdoConnect();
        $sql = "SELECT b.id AS bookmark_id, b.post_id, b.created_at AS bookmarked_at,
                       p.title, p.slug, p.excerpt, p.featured_image, p.created_at AS post_date,
                       p.status
                FROM user_post_bookmarks b
                JOIN posts p ON p.id = b.post_id
                WHERE b.user_id = ? AND p.status = 'published'
                ORDER BY b.created_at DESC";
        $st = $db->prepare($sql);
        $st->execute([$userId]);
        return $st->fetchAll(\PDO::FETCH_ASSOC);
    }

    public static function getPostBookmarkIds($userId) {
        self::ensureTables();
        $userId = (int)$userId;
        if ($userId <= 0) return [];
        $db = \Config\Database::pdoConnect();
        $st = $db->prepare("SELECT post_id FROM user_post_bookmarks WHERE user_id = ?");
        $st->execute([$userId]);
        $out = [];
        foreach ($st->fetchAll(\PDO::FETCH_COLUMN) as $pid) { $out[(int)$pid] = true; }
        return $out;
    }

    public static function togglePostBookmark($userId, $postId) {
        self::ensureTables();
        $userId = (int)$userId; $postId = (int)$postId;
        if ($userId <= 0 || $postId <= 0) return false;
        $db = \Config\Database::pdoConnect();
        $st = $db->prepare("SELECT id FROM user_post_bookmarks WHERE user_id = ? AND post_id = ? LIMIT 1");
        $st->execute([$userId, $postId]);
        $row = $st->fetch(\PDO::FETCH_ASSOC);
        if ($row) {
            $db->prepare("DELETE FROM user_post_bookmarks WHERE id = ?")->execute([$row['id']]);
            return false;
        }
        $db->prepare("INSERT IGNORE INTO user_post_bookmarks (user_id, post_id) VALUES (?, ?)")->execute([$userId, $postId]);
        return true;
    }

    /* ------------------------------------------------------------------
     | Article text highlights (specific lines / paragraphs)
     * ------------------------------------------------------------------ */

    /**
     * Normalised plain-text of a post body, used to verify a saved quote
     * still exists after the admin edits the article.
     */
    public static function normalisePostText($html) {
        $txt = html_entity_decode(strip_tags((string)$html), ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $txt = str_replace(["\xc2\xa0", "\u{200b}"], ' ', $txt);
        $txt = preg_replace('/\s+/u', ' ', $txt);
        return trim($txt);
    }

    public static function highlightStillExists($quote, $postContent) {
        $q = self::normalisePostText($quote);
        if ($q === '') return false;
        $body = self::normalisePostText($postContent);
        return mb_stripos($body, $q) !== false;
    }

    /**
     * Remove highlights whose quoted text no longer appears in the article.
     * Returns number of deleted rows.
     */
    public static function pruneOrphanHighlights($userId = 0, $postId = 0) {
        self::ensureTables();
        $db = \Config\Database::pdoConnect();
        $where = [];
        $args  = [];
        if ((int)$userId > 0) { $where[] = 'h.user_id = ?'; $args[] = (int)$userId; }
        if ((int)$postId > 0) { $where[] = 'h.post_id = ?'; $args[] = (int)$postId; }
        $sql = "SELECT h.id, h.quote, p.content
                FROM user_post_highlights h
                JOIN posts p ON p.id = h.post_id"
             . ($where ? ' WHERE ' . implode(' AND ', $where) : '');
        $st = $db->prepare($sql);
        $st->execute($args);

        $delete = [];
        foreach ($st->fetchAll(\PDO::FETCH_ASSOC) as $row) {
            if (!self::highlightStillExists($row['quote'], $row['content'])) {
                $delete[] = (int)$row['id'];
            }
        }
        if ($delete) {
            $in = implode(',', array_fill(0, count($delete), '?'));
            $db->prepare("DELETE FROM user_post_highlights WHERE id IN ($in)")->execute($delete);
        }
        return count($delete);
    }

    public static function getPostHighlights($userId, $postId = 0) {
        self::ensureTables();
        $userId = (int)$userId;
        if ($userId <= 0) return [];
        // Purge stale marks first, so the panel never lists text that was edited away.
        self::pruneOrphanHighlights($userId, (int)$postId);

        $db = \Config\Database::pdoConnect();
        $sql = "SELECT h.id, h.post_id, h.quote, h.created_at,
                       p.title, p.slug
                FROM user_post_highlights h
                JOIN posts p ON p.id = h.post_id
                WHERE h.user_id = ? AND p.status = 'published'"
             . ((int)$postId > 0 ? ' AND h.post_id = ?' : '')
             . " ORDER BY h.created_at DESC";
        $st = $db->prepare($sql);
        $args = [(int)$userId];
        if ((int)$postId > 0) $args[] = (int)$postId;
        $st->execute($args);
        return $st->fetchAll(\PDO::FETCH_ASSOC);
    }

    public static function addPostHighlight($userId, $postId, $quote) {
        self::ensureTables();
        $userId = (int)$userId; $postId = (int)$postId;
        $quote = trim((string)$quote);
        if ($userId <= 0 || $postId <= 0 || $quote === '') return 0;
        if (mb_strlen($quote) > 2000) $quote = mb_substr($quote, 0, 2000);

        $db = \Config\Database::pdoConnect();
        $st = $db->prepare("SELECT id FROM user_post_highlights WHERE user_id = ? AND post_id = ? AND quote = ? LIMIT 1");
        $st->execute([$userId, $postId, $quote]);
        if ($st->fetch(\PDO::FETCH_ASSOC)) return 0;

        $db->prepare("INSERT INTO user_post_highlights (user_id, post_id, quote) VALUES (?, ?, ?)")
           ->execute([$userId, $postId, $quote]);
        return (int)$db->lastInsertId();
    }

    public static function deletePostHighlight($userId, $highlightId) {
        self::ensureTables();
        $db = \Config\Database::pdoConnect();
        $db->prepare("DELETE FROM user_post_highlights WHERE id = ? AND user_id = ?")
           ->execute([(int)$highlightId, (int)$userId]);
    }
}
