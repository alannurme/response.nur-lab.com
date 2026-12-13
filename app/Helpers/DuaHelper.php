<?php

namespace App\Helpers;

/**
 * DuaHelper — ইউজার প্যানেলের "দুআর সংগ্রহ" এর প্রিসেট দুআগুলো
 * অ্যাডমিন প্যানেল থেকে নিয়ন্ত্রণ করার জন্য ব্যবহৃত হয়।
 *
 * টেবিল: dua_presets
 */
class DuaHelper
{
    const TABLE = 'dua_presets';

    private static $ensured = false;

    /* ------------------------------------------------------------------
     | টেবিল তৈরি ও ডিফল্ট ডাটা সিড
     * ------------------------------------------------------------------ */

    public static function ensure()
    {
        if (self::$ensured) {
            return;
        }
        try {
            $db = \Config\Database::pdoConnect();
            $db->exec("CREATE TABLE IF NOT EXISTS " . self::TABLE . " (
                id INT AUTO_INCREMENT PRIMARY KEY,
                preset_key VARCHAR(64) NOT NULL UNIQUE,
                title VARCHAR(190) NOT NULL,
                arabic TEXT NULL,
                bangla TEXT NULL,
                reference VARCHAR(190) NULL,
                note TEXT NULL,
                is_active TINYINT(1) NOT NULL DEFAULT 1,
                sort_order INT NOT NULL DEFAULT 0,
                updated_at DATETIME NULL
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");

            $count = (int)$db->query("SELECT COUNT(*) FROM " . self::TABLE)->fetchColumn();
            if ($count === 0) {
                self::seedDefaults($db);
            }
            self::$ensured = true;
        } catch (\Throwable $e) {
            // silent
        }
    }

    private static function seedDefaults($db)
    {
        try {
            require_once APPPATH . 'Helpers/UserPanelHelper.php';
            $defaults = \App\Helpers\UserPanelHelper::defaultPresets();
            $st = $db->prepare("INSERT INTO " . self::TABLE . "
                (preset_key, title, arabic, bangla, reference, is_active, sort_order, updated_at)
                VALUES (?, ?, ?, ?, ?, 1, ?, NOW())");
            $i = 0;
            foreach ($defaults as $d) {
                $st->execute([
                    (string)($d['key'] ?? ('preset_' . $i)),
                    (string)($d['title'] ?? ''),
                    (string)($d['arabic'] ?? ''),
                    (string)($d['bangla'] ?? ''),
                    (string)($d['reference'] ?? ''),
                    $i,
                ]);
                $i++;
            }
        } catch (\Throwable $e) {
            // silent
        }
    }

    /* ------------------------------------------------------------------
     | রিড
     * ------------------------------------------------------------------ */

    public static function all()
    {
        self::ensure();
        try {
            $db = \Config\Database::pdoConnect();
            $rows = $db->query("SELECT * FROM " . self::TABLE . " ORDER BY sort_order ASC, id ASC")
                       ->fetchAll(\PDO::FETCH_ASSOC);
            return $rows ?: [];
        } catch (\Throwable $e) {
            return [];
        }
    }

    /** ইউজার প্যানেলে দেখানোর জন্য শুধু সক্রিয় দুআগুলো */
    public static function activePresets()
    {
        self::ensure();
        $out = [];
        foreach (self::all() as $r) {
            if ((int)$r['is_active'] !== 1) {
                continue;
            }
            $out[] = [
                'id'        => (int)$r['id'],
                'key'       => (string)$r['preset_key'],
                'title'     => (string)$r['title'],
                'arabic'    => (string)$r['arabic'],
                'bangla'    => (string)$r['bangla'],
                'reference' => (string)$r['reference'],
                'note'      => (string)($r['note'] ?? ''),
            ];
        }
        return $out;
    }

    public static function find($id)
    {
        self::ensure();
        $id = (int)$id;
        if ($id <= 0) {
            return null;
        }
        try {
            $db = \Config\Database::pdoConnect();
            $st = $db->prepare("SELECT * FROM " . self::TABLE . " WHERE id = ? LIMIT 1");
            $st->execute([$id]);
            $row = $st->fetch(\PDO::FETCH_ASSOC);
            return $row ?: null;
        } catch (\Throwable $e) {
            return null;
        }
    }

    public static function countAll()
    {
        self::ensure();
        try {
            $db = \Config\Database::pdoConnect();
            return (int)$db->query("SELECT COUNT(*) FROM " . self::TABLE)->fetchColumn();
        } catch (\Throwable $e) {
            return 0;
        }
    }

    /* ------------------------------------------------------------------
     | রাইট
     * ------------------------------------------------------------------ */

    public static function save(array $in)
    {
        self::ensure();
        $id      = (int)($in['id'] ?? 0);
        $title   = trim((string)($in['title'] ?? ''));
        if ($title === '') {
            return false;
        }
        $arabic    = trim((string)($in['arabic'] ?? ''));
        $bangla    = trim((string)($in['bangla'] ?? ''));
        $reference = mb_substr(trim((string)($in['reference'] ?? '')), 0, 180);
        $note      = trim((string)($in['note'] ?? ''));
        $isActive  = !empty($in['is_active']) ? 1 : 0;
        $order     = (int)($in['sort_order'] ?? 0);

        try {
            $db = \Config\Database::pdoConnect();
            if ($id > 0) {
                $st = $db->prepare("UPDATE " . self::TABLE . "
                    SET title = ?, arabic = ?, bangla = ?, reference = ?, note = ?,
                        is_active = ?, sort_order = ?, updated_at = NOW()
                    WHERE id = ?");
                return (bool)$st->execute([
                    mb_substr($title, 0, 180), $arabic, $bangla, $reference, $note,
                    $isActive, $order, $id
                ]);
            }

            $key = trim((string)($in['preset_key'] ?? ''));
            if ($key === '') {
                $key = 'dua_' . date('ymdHis') . '_' . random_int(100, 999);
            }
            $key = preg_replace('/[^a-z0-9_\-]/i', '', mb_strtolower($key));
            if ($key === '') {
                $key = 'dua_' . random_int(1000, 9999);
            }

            $chk = $db->prepare("SELECT id FROM " . self::TABLE . " WHERE preset_key = ? LIMIT 1");
            $chk->execute([$key]);
            if ($chk->fetchColumn()) {
                $key .= '_' . random_int(100, 999);
            }

            $st = $db->prepare("INSERT INTO " . self::TABLE . "
                (preset_key, title, arabic, bangla, reference, note, is_active, sort_order, updated_at)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, NOW())");
            return (bool)$st->execute([
                $key, mb_substr($title, 0, 180), $arabic, $bangla, $reference, $note,
                $isActive, $order
            ]);
        } catch (\Throwable $e) {
            return false;
        }
    }

    public static function delete($id)
    {
        self::ensure();
        $id = (int)$id;
        if ($id <= 0) {
            return false;
        }
        try {
            $db = \Config\Database::pdoConnect();
            $st = $db->prepare("DELETE FROM " . self::TABLE . " WHERE id = ?");
            return (bool)$st->execute([$id]);
        } catch (\Throwable $e) {
            return false;
        }
    }

    public static function toggle($id)
    {
        self::ensure();
        $id = (int)$id;
        if ($id <= 0) {
            return false;
        }
        try {
            $db = \Config\Database::pdoConnect();
            $st = $db->prepare("UPDATE " . self::TABLE . "
                SET is_active = IF(is_active = 1, 0, 1), updated_at = NOW() WHERE id = ?");
            return (bool)$st->execute([$id]);
        } catch (\Throwable $e) {
            return false;
        }
    }

    /** অ্যাডমিন লিস্টে দেখানোর জন্য ইউজার কতজন এই দুআটি নিজের কালেকশনে রেখেছেন */
    public static function usageCounts()
    {
        $out = [];
        try {
            $db = \Config\Database::pdoConnect();
            $rows = $db->query("SELECT title, COUNT(*) AS c FROM user_dua_collection GROUP BY title")
                       ->fetchAll(\PDO::FETCH_ASSOC);
            foreach ($rows as $r) {
                $out[(string)$r['title']] = (int)$r['c'];
            }
        } catch (\Throwable $e) {
            // table may not exist yet
        }
        return $out;
    }
}
