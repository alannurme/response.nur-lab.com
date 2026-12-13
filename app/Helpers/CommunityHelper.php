<?php
namespace App\Helpers;

/**
 * Community (group) chat shared by all registered site users.
 *
 * One public room: every logged-in user can read every message and post their
 * own. Messages are stored in `community_messages`; the dashboard polls the
 * JSON API for anything newer than the last id it has seen.
 *
 * Everything is admin-controlled through the `settings` key/value table:
 *   community_enabled       1|0     – can users post at all
 *   community_read_enabled  1|0     – can users open/read the room
 *   community_banned_words  text    – one word/phrase per line
 *   community_block_mode    block|auto_delete – reject the message or store+hide it
 *   community_retention_days int    – auto-remove messages older than N days (default 30)
 */
class CommunityHelper
{
    private static $ensured = false;

    const DEFAULT_RETENTION_DAYS = 30;

    public static function ensureTable()
    {
        if (self::$ensured) return;
        self::$ensured = true;
        try {
            $db = \Config\Database::pdoConnect();
            $db->exec("
                CREATE TABLE IF NOT EXISTS `community_messages` (
                    `id` INT AUTO_INCREMENT PRIMARY KEY,
                    `user_id` INT NOT NULL,
                    `name` VARCHAR(120) NOT NULL DEFAULT '',
                    `message` TEXT NOT NULL,
                    `is_deleted` TINYINT(1) NOT NULL DEFAULT 0,
                    `deleted_by` VARCHAR(20) NULL DEFAULT NULL,
                    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
                    KEY `idx_cm_created` (`id`),
                    KEY `idx_cm_user` (`user_id`)
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
            ");
            $db->exec("
                CREATE TABLE IF NOT EXISTS `community_reports` (
                    `id` INT AUTO_INCREMENT PRIMARY KEY,
                    `message_id` INT NOT NULL,
                    `reporter_id` INT NOT NULL,
                    `reporter_name` VARCHAR(120) NOT NULL DEFAULT '',
                    `reason` VARCHAR(255) NULL DEFAULT NULL,
                    `status` VARCHAR(20) NOT NULL DEFAULT 'pending',
                    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
                    `handled_at` TIMESTAMP NULL DEFAULT NULL,
                    KEY `idx_cr_status` (`status`),
                    KEY `idx_cr_msg` (`message_id`)
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
            ");
        } catch (\Throwable $e) {
            error_log('CommunityHelper::ensureTable error: ' . $e->getMessage());
        }
    }

    /* ------------------------------------------------------------------
     | Settings & moderation
     * ------------------------------------------------------------------ */

    public static function settings($siteSettings = [])
    {
        $raw = (string)($siteSettings['community_banned_words'] ?? '');
        $words = preg_split('/[\r\n,]+/', $raw) ?: [];
        $words = array_values(array_unique(array_filter(array_map(function ($w) {
            return trim(mb_strtolower((string)$w));
        }, $words), function ($w) {
            return $w !== '';
        })));

        $retention = (int)($siteSettings['community_retention_days'] ?? self::DEFAULT_RETENTION_DAYS);
        if ($retention <= 0) $retention = self::DEFAULT_RETENTION_DAYS;
        if ($retention > 3650) $retention = 3650;

        $mode = (string)($siteSettings['community_block_mode'] ?? 'block');
        if (!in_array($mode, ['block', 'auto_delete'], true)) $mode = 'block';

        return [
            'enabled'        => (string)($siteSettings['community_enabled'] ?? '1') === '1',
            'read_enabled'   => (string)($siteSettings['community_read_enabled'] ?? '1') === '1',
            'banned_words'   => $words,
            'block_mode'     => $mode,
            'retention_days' => $retention,
        ];
    }

    /** Which banned word (if any) appears in the text. */
    public static function findBannedWord($text, $words)
    {
        $hay = mb_strtolower((string)$text);
        foreach ((array)$words as $w) {
            if ($w === '') continue;
            if (mb_strpos($hay, $w) !== false) return $w;
        }
        return '';
    }

    /**
     * Validate a message against the moderation settings.
     * @return array{ok:bool,error:string,hidden:bool,word:string}
     */
    public static function moderate($text, $settings)
    {
        $word = self::findBannedWord($text, $settings['banned_words'] ?? []);
        if ($word === '') {
            return ['ok' => true, 'error' => '', 'hidden' => false, 'word' => ''];
        }
        if (($settings['block_mode'] ?? 'block') === 'auto_delete') {
            // Store it but immediately hide it from everyone (kept for admin audit).
            return ['ok' => true, 'error' => '', 'hidden' => true, 'word' => $word];
        }
        return ['ok' => false, 'error' => 'আপনার মেসেজে নিষিদ্ধ শব্দ রয়েছে, তাই এটি পাঠানো হয়নি।', 'hidden' => false, 'word' => $word];
    }

    /* ------------------------------------------------------------------
     | Writing / reading
     * ------------------------------------------------------------------ */

    /** Post a message. Returns the inserted row (or null). */
    public static function add($userId, $name, $message, $hidden = false)
    {
        $userId  = (int)$userId;
        $message = trim((string)$message);
        if ($userId <= 0 || $message === '') return null;

        $message = mb_substr($message, 0, 2000);
        $name    = trim((string)$name);
        if ($name === '') $name = 'ব্যবহারকারী';
        $name    = mb_substr($name, 0, 120);

        self::ensureTable();
        try {
            $db = \Config\Database::pdoConnect();
            $st = $db->prepare("INSERT INTO community_messages (user_id, name, message, is_deleted, deleted_by) VALUES (?, ?, ?, ?, ?)");
            $st->execute([$userId, $name, $message, $hidden ? 1 : 0, $hidden ? 'moderation' : null]);
            $id = (int)$db->lastInsertId();
            $row = $db->prepare("SELECT * FROM community_messages WHERE id = ?");
            $row->execute([$id]);
            $out = $row->fetch(\PDO::FETCH_ASSOC);
            return $out ?: null;
        } catch (\Throwable $e) {
            error_log('CommunityHelper::add error: ' . $e->getMessage());
            return null;
        }
    }

    /**
     * Latest visible messages, oldest first (so the chat renders top-to-bottom).
     * $afterId > 0 returns only newer messages (used by the poller).
     */
    public static function messages($afterId = 0, $limit = 60)
    {
        $afterId = (int)$afterId;
        $limit   = max(1, min(200, (int)$limit));
        self::ensureTable();
        try {
            $db = \Config\Database::pdoConnect();
            if ($afterId > 0) {
                $st = $db->prepare("SELECT * FROM community_messages WHERE id > ? AND is_deleted = 0 ORDER BY id ASC LIMIT {$limit}");
                $st->execute([$afterId]);
                return $st->fetchAll(\PDO::FETCH_ASSOC);
            }
            $st = $db->query("SELECT * FROM community_messages WHERE is_deleted = 0 ORDER BY id DESC LIMIT {$limit}");
            $rows = $st->fetchAll(\PDO::FETCH_ASSOC);
            return array_reverse($rows);
        } catch (\Throwable $e) {
            error_log('CommunityHelper::messages error: ' . $e->getMessage());
            return [];
        }
    }

    /** Admin listing (includes hidden/moderated rows). */
    public static function adminList($search = '', $page = 1, $perPage = 40)
    {
        $page    = max(1, (int)$page);
        $perPage = max(1, min(200, (int)$perPage));
        $offset  = ($page - 1) * $perPage;
        $search  = trim((string)$search);
        self::ensureTable();
        try {
            $db = \Config\Database::pdoConnect();
            $where = '';
            $params = [];
            if ($search !== '') {
                $where = " WHERE (message LIKE ? OR name LIKE ?)";
                $params[] = '%' . $search . '%';
                $params[] = '%' . $search . '%';
            }
            $st = $db->prepare("SELECT * FROM community_messages" . $where . " ORDER BY id DESC LIMIT {$perPage} OFFSET {$offset}");
            $st->execute($params);
            $rows = $st->fetchAll(\PDO::FETCH_ASSOC);

            $cnt = $db->prepare("SELECT COUNT(*) FROM community_messages" . $where);
            $cnt->execute($params);
            return ['rows' => $rows, 'total' => (int)$cnt->fetchColumn(), 'page' => $page, 'per_page' => $perPage];
        } catch (\Throwable $e) {
            error_log('CommunityHelper::adminList error: ' . $e->getMessage());
            return ['rows' => [], 'total' => 0, 'page' => 1, 'per_page' => $perPage];
        }
    }

    public static function count()
    {
        self::ensureTable();
        try {
            $db = \Config\Database::pdoConnect();
            return (int)$db->query("SELECT COUNT(*) FROM community_messages WHERE is_deleted = 0")->fetchColumn();
        } catch (\Throwable $e) {
            return 0;
        }
    }

    public static function hiddenCount()
    {
        self::ensureTable();
        try {
            $db = \Config\Database::pdoConnect();
            return (int)$db->query("SELECT COUNT(*) FROM community_messages WHERE is_deleted = 1")->fetchColumn();
        } catch (\Throwable $e) {
            return 0;
        }
    }

    /** Number of distinct users who posted in the last 15 minutes (simple "active now"). */
    public static function activeNow()
    {
        self::ensureTable();
        try {
            $db = \Config\Database::pdoConnect();
            return (int)$db->query("SELECT COUNT(DISTINCT user_id) FROM community_messages WHERE created_at >= (NOW() - INTERVAL 15 MINUTE)")->fetchColumn();
        } catch (\Throwable $e) {
            return 0;
        }
    }

    public static function totalUsers()
    {
        try {
            $db = \Config\Database::pdoConnect();
            return (int)$db->query("SELECT COUNT(*) FROM customer_users")->fetchColumn();
        } catch (\Throwable $e) {
            return 0;
        }
    }

    /* ------------------------------------------------------------------
     | Admin actions
     * ------------------------------------------------------------------ */

    /** Soft-delete a single message. */
    public static function delete($id, $by = 'admin')
    {
        $id = (int)$id;
        if ($id <= 0) return false;
        self::ensureTable();
        try {
            $db = \Config\Database::pdoConnect();
            $st = $db->prepare("UPDATE community_messages SET is_deleted = 1, deleted_by = ? WHERE id = ?");
            $st->execute([(string)$by, $id]);
            return $st->rowCount() > 0;
        } catch (\Throwable $e) {
            return false;
        }
    }

    public static function bulkDelete($ids, $by = 'admin')
    {
        $ids = array_values(array_filter(array_map('intval', (array)$ids), function ($i) { return $i > 0; }));
        if (empty($ids)) return 0;
        self::ensureTable();
        try {
            $db = \Config\Database::pdoConnect();
            $in = implode(',', array_fill(0, count($ids), '?'));
            $params = array_merge([(string)$by], $ids);
            $st = $db->prepare("UPDATE community_messages SET is_deleted = 1, deleted_by = ? WHERE id IN ($in)");
            $st->execute($params);
            return $st->rowCount();
        } catch (\Throwable $e) {
            return 0;
        }
    }

    /** Permanently remove every message (fresh start). */
    public static function clearAll()
    {
        self::ensureTable();
        try {
            $db = \Config\Database::pdoConnect();
            return (int)$db->exec("DELETE FROM community_messages");
        } catch (\Throwable $e) {
            return 0;
        }
    }

    /**
     * Permanently delete messages older than the retention window.
     * Called on every community page load and from the admin panel, so the
     * database cleans itself without needing a cron job.
     */
    public static function purge($days = self::DEFAULT_RETENTION_DAYS)
    {
        $days = (int)$days;
        if ($days <= 0) $days = self::DEFAULT_RETENTION_DAYS;
        self::ensureTable();
        try {
            $db = \Config\Database::pdoConnect();
            $st = $db->prepare("DELETE FROM community_messages WHERE created_at < (NOW() - INTERVAL ? DAY)");
            $st->execute([$days]);
            return $st->rowCount();
        } catch (\Throwable $e) {
            error_log('CommunityHelper::purge error: ' . $e->getMessage());
            return 0;
        }
    }

    /* ------------------------------------------------------------------
     | Reports (Report to admin)
     * ------------------------------------------------------------------ */

    /** A user reports a message. One report per user per message. */
    public static function report($messageId, $reporterId, $reporterName, $reason = '')
    {
        $messageId  = (int)$messageId;
        $reporterId = (int)$reporterId;
        if ($messageId <= 0 || $reporterId <= 0) return ['ok' => false, 'error' => 'invalid'];
        self::ensureTable();
        try {
            $db = \Config\Database::pdoConnect();

            // message must exist and be visible
            $m = $db->prepare("SELECT id, user_id, message FROM community_messages WHERE id = ? AND is_deleted = 0 LIMIT 1");
            $m->execute([$messageId]);
            $msg = $m->fetch(\PDO::FETCH_ASSOC);
            if (!$msg) return ['ok' => false, 'error' => 'not_found'];
            if ((int)$msg['user_id'] === $reporterId) return ['ok' => false, 'error' => 'own_message'];

            $chk = $db->prepare("SELECT id FROM community_reports WHERE message_id = ? AND reporter_id = ? AND status = 'pending' LIMIT 1");
            $chk->execute([$messageId, $reporterId]);
            if ($chk->fetchColumn()) return ['ok' => true, 'already' => true];

            $st = $db->prepare("INSERT INTO community_reports (message_id, reporter_id, reporter_name, reason) VALUES (?, ?, ?, ?)");
            $st->execute([$messageId, $reporterId, mb_substr((string)$reporterName, 0, 120), mb_substr(trim((string)$reason), 0, 255)]);
            return ['ok' => true, 'already' => false];
        } catch (\Throwable $e) {
            error_log('CommunityHelper::report error: ' . $e->getMessage());
            return ['ok' => false, 'error' => 'db'];
        }
    }

    /** Pending reports with the reported message and its author. */
    public static function reports($status = 'pending', $limit = 100)
    {
        $limit = max(1, min(300, (int)$limit));
        self::ensureTable();
        try {
            $db = \Config\Database::pdoConnect();
            $sql = "SELECT r.*, m.message, m.name AS author_name, m.user_id AS author_id, m.created_at AS message_at
                    FROM community_reports r
                    LEFT JOIN community_messages m ON m.id = r.message_id";
            $params = [];
            if ($status !== 'all') {
                $sql .= " WHERE r.status = ?";
                $params[] = $status;
            }
            $sql .= " ORDER BY r.id DESC LIMIT {$limit}";
            $st = $db->prepare($sql);
            $st->execute($params);
            return $st->fetchAll(\PDO::FETCH_ASSOC);
        } catch (\Throwable $e) {
            error_log('CommunityHelper::reports error: ' . $e->getMessage());
            return [];
        }
    }

    public static function pendingReportCount()
    {
        self::ensureTable();
        try {
            $db = \Config\Database::pdoConnect();
            return (int)$db->query("SELECT COUNT(*) FROM community_reports WHERE status = 'pending'")->fetchColumn();
        } catch (\Throwable $e) {
            return 0;
        }
    }

    public static function resolveReport($id, $status = 'resolved')
    {
        $id = (int)$id;
        if ($id <= 0) return false;
        if (!in_array($status, ['resolved', 'dismissed'], true)) $status = 'resolved';
        self::ensureTable();
        try {
            $db = \Config\Database::pdoConnect();
            $st = $db->prepare("UPDATE community_reports SET status = ?, handled_at = NOW() WHERE id = ?");
            $st->execute([$status, $id]);
            return $st->rowCount() > 0;
        } catch (\Throwable $e) {
            return false;
        }
    }

    /** Ban / unban a site user (used from the reports view). */
    public static function setUserBanned($userId, $banned = true)
    {
        $userId = (int)$userId;
        if ($userId <= 0) return false;
        try {
            $db = \Config\Database::pdoConnect();
            $st = $db->prepare("UPDATE customer_users SET is_banned = ? WHERE id = ?");
            $st->execute([$banned ? 1 : 0, $userId]);
            return true;
        } catch (\Throwable $e) {
            return false;
        }
    }

    /** Format a row for the browser. */
    public static function present($row, $viewerId = 0)
    {
        $name = trim((string)($row['name'] ?? '')) ?: 'ব্যবহারকারী';
        $ts   = !empty($row['created_at']) ? strtotime((string)$row['created_at']) : time();
        return [
            'id'         => (int)($row['id'] ?? 0),
            'user_id'    => (int)($row['user_id'] ?? 0),
            'name'       => $name,
            'initial'    => mb_substr($name, 0, 1),
            'message'    => (string)($row['message'] ?? ''),
            'mine'       => ((int)($row['user_id'] ?? 0) === (int)$viewerId),
            'created_at' => (string)($row['created_at'] ?? ''),
            'time'       => date('h:i A', $ts),
            'date'       => date('d M Y', $ts),
            'ts'         => $ts * 1000,
        ];
    }
}
