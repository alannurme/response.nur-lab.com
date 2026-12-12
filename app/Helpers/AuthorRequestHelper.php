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

            // Extended profile details (bio, address, social links, etc.)
            $extraProfileColumns = [
                'bio'            => "TEXT NULL",
                'occupation'     => "VARCHAR(150) NULL DEFAULT NULL",
                'address'        => "VARCHAR(255) NULL DEFAULT NULL",
                'facebook_url'   => "VARCHAR(255) NULL DEFAULT NULL",
                'twitter_url'    => "VARCHAR(255) NULL DEFAULT NULL",
                'youtube_url'    => "VARCHAR(255) NULL DEFAULT NULL",
                'linkedin_url'   => "VARCHAR(255) NULL DEFAULT NULL",
                'instagram_url'  => "VARCHAR(255) NULL DEFAULT NULL",
                'telegram_url'   => "VARCHAR(255) NULL DEFAULT NULL",
                'website_url'    => "VARCHAR(255) NULL DEFAULT NULL",
                'education'      => "VARCHAR(200) NULL DEFAULT NULL",
                'institution'    => "VARCHAR(200) NULL DEFAULT NULL",
                'date_of_birth'  => "DATE NULL DEFAULT NULL",
                'gender'         => "VARCHAR(20) NULL DEFAULT NULL",
                'nid_number'     => "VARCHAR(50) NULL DEFAULT NULL",
                'skills'         => "VARCHAR(255) NULL DEFAULT NULL",
            ];
            foreach ($extraProfileColumns as $colName => $colDef) {
                try {
                    $db->exec("ALTER TABLE `customer_users` ADD COLUMN `{$colName}` {$colDef}");
                } catch (\Throwable $ignore) {}
            }

            // Verification details collected with each author request
            try {
                $db->exec("ALTER TABLE `customer_users` ADD COLUMN `author_slug` VARCHAR(120) NULL DEFAULT NULL");
            } catch (\Throwable $ignore) {}
            try {
                $db->exec("ALTER TABLE `customer_users` ADD UNIQUE INDEX idx_customer_author_slug (`author_slug`)");
            } catch (\Throwable $ignore) {}

            $verificationColumns = [
                'full_name'         => "VARCHAR(150) NULL DEFAULT NULL",
                'father_name'       => "VARCHAR(150) NULL DEFAULT NULL",
                'mother_name'       => "VARCHAR(150) NULL DEFAULT NULL",
                'date_of_birth'     => "DATE NULL DEFAULT NULL",
                'gender'            => "VARCHAR(20) NULL DEFAULT NULL",
                'nid_number'        => "VARCHAR(50) NULL DEFAULT NULL",
                'nid_document_url'  => "VARCHAR(500) NULL DEFAULT NULL",
                'photo_url'         => "VARCHAR(500) NULL DEFAULT NULL",
                'present_address'   => "VARCHAR(255) NULL DEFAULT NULL",
                'permanent_address' => "VARCHAR(255) NULL DEFAULT NULL",
                'education'         => "VARCHAR(200) NULL DEFAULT NULL",
                'institution'       => "VARCHAR(200) NULL DEFAULT NULL",
                'profession'        => "VARCHAR(150) NULL DEFAULT NULL",
                'workplace'         => "VARCHAR(200) NULL DEFAULT NULL",
                'writing_experience'=> "TEXT NULL",
                'sample_links'      => "TEXT NULL",
                'phone_verified'    => "TINYINT(1) NOT NULL DEFAULT 0",
                'email_verified'    => "TINYINT(1) NOT NULL DEFAULT 0",
                'nid_verified'      => "TINYINT(1) NOT NULL DEFAULT 0",
                'doc_verified'      => "TINYINT(1) NOT NULL DEFAULT 0",
                'verification_note' => "TEXT NULL",
            ];
            foreach ($verificationColumns as $colName => $colDef) {
                try {
                    $db->exec("ALTER TABLE `author_requests` ADD COLUMN `{$colName}` {$colDef}");
                } catch (\Throwable $ignore) {}
            }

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
            $st = $db->prepare("SELECT * FROM author_requests WHERE user_id = ? ORDER BY id DESC LIMIT 1");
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

    public static function createRequest($userId, $message, array $verification = []) {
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

            $cols = [
                'user_id', 'message', 'status',
                'full_name', 'father_name', 'mother_name', 'date_of_birth', 'gender',
                'nid_number', 'nid_document_url', 'photo_url',
                'present_address', 'permanent_address',
                'education', 'institution', 'profession', 'workplace',
                'writing_experience', 'sample_links',
                'phone_verified', 'email_verified', 'nid_verified', 'doc_verified',
                'verification_note',
            ];
            $limits = [
                'full_name' => 150, 'father_name' => 150, 'mother_name' => 150, 'gender' => 20,
                'nid_number' => 50, 'nid_document_url' => 500, 'photo_url' => 500,
                'present_address' => 255, 'permanent_address' => 255,
                'education' => 200, 'institution' => 200, 'profession' => 150, 'workplace' => 200,
            ];
            $flagCols = ['phone_verified', 'email_verified', 'nid_verified', 'doc_verified'];

            $values = [];
            $placeholders = [];
            foreach ($cols as $col) {
                $placeholders[] = '?';
                if ($col === 'user_id') {
                    $values[] = $userId;
                } elseif ($col === 'message') {
                    $values[] = $message !== '' ? $message : null;
                } elseif ($col === 'status') {
                    $values[] = 'pending';
                } elseif (in_array($col, $flagCols, true)) {
                    $values[] = !empty($verification[$col]) ? 1 : 0;
                } else {
                    $val = trim((string)($verification[$col] ?? ''));
                    if ($val === '') {
                        $values[] = null;
                    } else {
                        if (isset($limits[$col]) && mb_strlen($val) > $limits[$col]) {
                            $val = mb_substr($val, 0, $limits[$col]);
                        }
                        if (in_array($col, ['writing_experience', 'verification_note'], true) && mb_strlen($val) > 2000) {
                            $val = mb_substr($val, 0, 2000);
                        }
                        if ($col === 'sample_links' && mb_strlen($val) > 1500) {
                            $val = mb_substr($val, 0, 1500);
                        }
                        $values[] = $val;
                    }
                }
            }

            $sql = "INSERT INTO author_requests (`" . implode('`, `', $cols) . "`) VALUES (" . implode(', ', $placeholders) . ")";
            $ins = $db->prepare($sql);
            $ins->execute($values);
            return true;
        } catch (\Throwable $e) {
            error_log('AuthorRequestHelper::createRequest error: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Handles an uploaded verification document/image.
     * Returns a relative path such as "public/uploads/authors/123_photo.jpg" or null on failure.
     */
    public static function saveUpload($file, $prefix = 'doc') {
        if (!is_array($file) || ($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
            return null;
        }
        if (empty($file['tmp_name']) || !is_uploaded_file($file['tmp_name'])) {
            return null;
        }
        if ((int)($file['size'] ?? 0) > 5 * 1024 * 1024) {
            return null;
        }

        $allowed = ['jpg' => 'image/jpeg', 'jpeg' => 'image/jpeg', 'png' => 'image/png', 'webp' => 'image/webp', 'gif' => 'image/gif', 'pdf' => 'application/pdf'];
        $ext = strtolower(pathinfo((string)($file['name'] ?? ''), PATHINFO_EXTENSION));
        if (!isset($allowed[$ext])) {
            return null;
        }
        $mime = null;
        if (function_exists('mime_content_type')) {
            $mime = @mime_content_type($file['tmp_name']) ?: null;
        }
        if ($mime !== null && !in_array($mime, array_values($allowed), true)) {
            return null;
        }

        $dir = PUBROOT . '/uploads/authors/';
        if (!is_dir($dir) && !@mkdir($dir, 0775, true) && !is_dir($dir)) {
            return null;
        }
        $name = $prefix . '_' . date('Ymd_His') . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
        if (!@move_uploaded_file($file['tmp_name'], $dir . $name)) {
            return null;
        }
        return 'public/uploads/authors/' . $name;
    }

    /** Builds a unique, URL-safe author slug from a display name. */
    public static function makeUniqueAuthorSlug($name, $userId = 0) {
        $db = \Config\Database::pdoConnect();
        $base = trim((string)$name);
        if ($base === '') { $base = 'author'; }
        $slug = strtolower(preg_replace('/[^a-zA-Z0-9]+/', '-', $base));
        $slug = trim($slug, '-');
        if ($slug === '') { $slug = 'author-' . (int)$userId; }
        if (mb_strlen($slug) > 90) { $slug = mb_substr($slug, 0, 90); }
        $slug = rtrim($slug, '-');

        $candidate = $slug;
        $i = 2;
        while (true) {
            $st = $db->prepare("SELECT id FROM customer_users WHERE author_slug = ? AND id <> ? LIMIT 1");
            $st->execute([$candidate, (int)$userId]);
            if (!$st->fetchColumn()) { return $candidate; }
            $candidate = $slug . '-' . $i;
            $i++;
            if ($i > 500) { return $slug . '-' . bin2hex(random_bytes(3)); }
        }
    }

    /** Returns the author's slug, creating and storing one if missing. */
    public static function ensureAuthorSlug($userId, $name = '') {
        $userId = (int)$userId;
        if ($userId <= 0) return '';
        try {
            self::ensureTables();
            $db = \Config\Database::pdoConnect();
            $st = $db->prepare("SELECT author_slug, name FROM customer_users WHERE id = ? LIMIT 1");
            $st->execute([$userId]);
            $row = $st->fetch(\PDO::FETCH_ASSOC);
            if (!$row) return '';
            $existing = trim((string)($row['author_slug'] ?? ''));
            if ($existing !== '') return $existing;

            $slug = self::makeUniqueAuthorSlug($name !== '' ? $name : (string)($row['name'] ?? ''), $userId);
            $up = $db->prepare("UPDATE customer_users SET author_slug = ? WHERE id = ?");
            $up->execute([$slug, $userId]);
            return $slug;
        } catch (\Throwable $e) {
            error_log('AuthorRequestHelper::ensureAuthorSlug error: ' . $e->getMessage());
            return '';
        }
    }

    /** Slugs that must never be used as an author username. */
    public static function reservedSlugs() {
        return ['admin','administrator','user','users','author','authors','login','logout','register','signup','api','post','posts','blog','donate','donation','contact','about','quran','hadith','videos','records','join','ask','qa','profile','panel','sitemap','assets','public','uploads','static','support','help','terms','privacy','news','media','settings','search','category','tag','feed','rss','index','home','new','edit','delete'];
    }

    /** Converts free text into a URL-safe author username. */
    public static function normalizeAuthorSlug($raw) {
        $slug = strtolower(trim((string)$raw));
        $slug = preg_replace('/[^a-z0-9\-_]+/', '-', $slug);
        $slug = preg_replace('/[\-_]{2,}/', '-', (string)$slug);
        $slug = trim((string)$slug, '-_');
        return $slug;
    }

    /**
     * Sets a custom author username (slug).
     * @return array ['ok' => bool, 'slug' => string, 'error' => string]
     */
    public static function setAuthorSlug($userId, $raw) {
        $userId = (int)$userId;
        if ($userId <= 0) {
            return ['ok' => false, 'slug' => '', 'error' => 'ব্যবহারকারী শনাক্ত করা যায়নি।'];
        }
        $slug = self::normalizeAuthorSlug($raw);
        if ($slug === '') {
            return ['ok' => false, 'slug' => '', 'error' => 'ইউজারনেম খালি রাখা যাবে না — শুধু ইংরেজি ছোট হাতের অক্ষর, সংখ্যা ও হাইফেন ব্যবহার করুন।'];
        }
        if (mb_strlen($slug) < 3) {
            return ['ok' => false, 'slug' => '', 'error' => 'ইউজারনেম কমপক্ষে ৩ অক্ষরের হতে হবে।'];
        }
        if (mb_strlen($slug) > 40) {
            return ['ok' => false, 'slug' => '', 'error' => 'ইউজারনেম সর্বোচ্চ ৪০ অক্ষরের হতে পারবে।'];
        }
        if (in_array($slug, self::reservedSlugs(), true)) {
            return ['ok' => false, 'slug' => '', 'error' => 'এই ইউজারনেমটি সংরক্ষিত, অন্য একটি বেছে নিন।'];
        }
        try {
            self::ensureTables();
            $db = \Config\Database::pdoConnect();
            $st = $db->prepare("SELECT id FROM customer_users WHERE author_slug = ? AND id <> ? LIMIT 1");
            $st->execute([$slug, $userId]);
            if ($st->fetchColumn()) {
                return ['ok' => false, 'slug' => '', 'error' => 'এই ইউজারনেমটি ইতিমধ্যে অন্য একজন ব্যবহার করছেন।'];
            }
            $up = $db->prepare("UPDATE customer_users SET author_slug = ? WHERE id = ?");
            $up->execute([$slug, $userId]);
            return ['ok' => true, 'slug' => $slug, 'error' => ''];
        } catch (\Throwable $e) {
            error_log('AuthorRequestHelper::setAuthorSlug error: ' . $e->getMessage());
            return ['ok' => false, 'slug' => '', 'error' => 'ইউজারনেম সংরক্ষণ করা সম্ভব হয়নি। আবার চেষ্টা করুন।'];
        }
    }

    /** Full request row (all verification fields) by id. */
    public static function getRequestById($id) {
        $id = (int)$id;
        if ($id <= 0) return null;
        try {
            self::ensureTables();
            $db = \Config\Database::pdoConnect();
            $st = $db->prepare("SELECT * FROM author_requests WHERE id = ? LIMIT 1");
            $st->execute([$id]);
            $row = $st->fetch(\PDO::FETCH_ASSOC);
            return $row ?: null;
        } catch (\Throwable $e) {
            error_log('AuthorRequestHelper::getRequestById error: ' . $e->getMessage());
            return null;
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
