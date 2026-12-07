<?php
namespace App\Helpers;

class ScriptureOverrideHelper {
    private static $ensured = false;

    public static function getConfigFile() {
        $dir = APPPATH . 'cache';
        if (!is_dir($dir)) @mkdir($dir, 0775, true);
        return $dir . '/scripture_db_config.json';
    }

    public static function getDbConfig() {
        $defaults = [
            'quran' => [
                'enabled'  => false,
                'host'     => '127.0.0.1',
                'port'     => '3306',
                'database' => '',
                'username' => '',
                'password' => '',
                'table'    => 'quran_ayahs',
            ],
            'hadith' => [
                'enabled'  => false,
                'host'     => '127.0.0.1',
                'port'     => '3306',
                'database' => '',
                'username' => '',
                'password' => '',
                'table'    => 'hadiths',
            ],
        ];
        $file = self::getConfigFile();
        if (is_file($file)) {
            $json = json_decode(@file_get_contents($file), true);
            if (is_array($json)) {
                if (isset($json['quran']) && is_array($json['quran'])) {
                    $defaults['quran'] = array_merge($defaults['quran'], $json['quran']);
                }
                if (isset($json['hadith']) && is_array($json['hadith'])) {
                    $defaults['hadith'] = array_merge($defaults['hadith'], $json['hadith']);
                }
            }
        }
        return $defaults;
    }

    public static function saveDbConfig($type, array $cfg) {
        $all = self::getDbConfig();
        if (!in_array($type, ['quran', 'hadith'], true)) return false;
        $prevPass = $all[$type]['password'] ?? '';
        $newPass = isset($cfg['password']) && $cfg['password'] !== '' ? (string)$cfg['password'] : $prevPass;

        $all[$type] = [
            'enabled'  => !empty($cfg['enabled']),
            'host'     => trim((string)($cfg['host'] ?? '127.0.0.1')) ?: '127.0.0.1',
            'port'     => trim((string)($cfg['port'] ?? '3306')) ?: '3306',
            'database' => trim((string)($cfg['database'] ?? '')),
            'username' => trim((string)($cfg['username'] ?? '')),
            'password' => $newPass,
            'table'    => preg_replace('/[^a-zA-Z0-9_]/', '', trim((string)($cfg['table'] ?? ($type === 'quran' ? 'quran_ayahs' : 'hadiths')))) ?: ($type === 'quran' ? 'quran_ayahs' : 'hadiths'),
        ];
        return (bool)@file_put_contents(self::getConfigFile(), json_encode($all, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT));
    }

    public static function connectCustomDb($type, $overrideCfg = null) {
        $all = self::getDbConfig();
        $cfg = $overrideCfg ?: ($all[$type] ?? null);
        if (!$cfg || (empty($overrideCfg) && empty($cfg['enabled']))) return null;
        if (empty($cfg['database']) || empty($cfg['username'])) return null;

        try {
            $dsn = sprintf(
                'mysql:host=%s;port=%s;dbname=%s;charset=utf8mb4',
                $cfg['host'] ?: '127.0.0.1',
                $cfg['port'] ?: '3306',
                $cfg['database']
            );
            $pdo = new \PDO($dsn, $cfg['username'], $cfg['password'] ?? '', [
                \PDO::ATTR_ERRMODE => \PDO::ERRMODE_EXCEPTION,
                \PDO::ATTR_DEFAULT_FETCH_MODE => \PDO::FETCH_ASSOC,
                \PDO::ATTR_TIMEOUT => 3,
            ]);
            return $pdo;
        } catch (\Throwable $e) {
            return null;
        }
    }

    public static function testCustomDb($type, array $cfg) {
        try {
            $dsn = sprintf(
                'mysql:host=%s;port=%s;dbname=%s;charset=utf8mb4',
                trim($cfg['host'] ?: '127.0.0.1'),
                trim($cfg['port'] ?: '3306'),
                trim($cfg['database'])
            );
            $pdo = new \PDO($dsn, trim($cfg['username']), $cfg['password'] ?? '', [
                \PDO::ATTR_ERRMODE => \PDO::ERRMODE_EXCEPTION,
                \PDO::ATTR_TIMEOUT => 4,
            ]);
            $table = preg_replace('/[^a-zA-Z0-9_]/', '', trim($cfg['table'] ?? ''));
            $rowCount = null;
            if ($table !== '') {
                $chk = $pdo->query("SHOW TABLES LIKE " . $pdo->quote($table))->fetchColumn();
                if ($chk) {
                    $rowCount = (int)$pdo->query("SELECT COUNT(*) FROM `{$table}`")->fetchColumn();
                }
            }
            return ['success' => true, 'table_exists' => $rowCount !== null, 'row_count' => $rowCount];
        } catch (\Throwable $e) {
            return ['success' => false, 'error' => $e->getMessage()];
        }
    }

    public static function createStandardTable($type) {
        $all = self::getDbConfig();
        $cfg = $all[$type] ?? null;
        if (!$cfg || empty($cfg['database']) || empty($cfg['username'])) {
            return ['success' => false, 'error' => 'আগে ডাটাবেজ নাম ও ইউজারনেম সেভ করুন।'];
        }
        try {
            $dsn = sprintf('mysql:host=%s;port=%s;dbname=%s;charset=utf8mb4', $cfg['host'], $cfg['port'], $cfg['database']);
            $pdo = new \PDO($dsn, $cfg['username'], $cfg['password'] ?? '', [\PDO::ATTR_ERRMODE => \PDO::ERRMODE_EXCEPTION]);
            $table = $cfg['table'] ?: ($type === 'quran' ? 'quran_ayahs' : 'hadiths');
            if ($type === 'quran') {
                $pdo->exec("
                    CREATE TABLE IF NOT EXISTS `{$table}` (
                        `id` INT AUTO_INCREMENT PRIMARY KEY,
                        `surah_num` INT NOT NULL,
                        `ayah_num` INT NOT NULL,
                        `arabic` LONGTEXT NULL,
                        `bangla` LONGTEXT NULL,
                        `transliteration` LONGTEXT NULL,
                        `tafsir` LONGTEXT NULL,
                        `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
                        UNIQUE KEY `uniq_surah_ayah` (`surah_num`, `ayah_num`)
                    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
                ");
            } else {
                $pdo->exec("
                    CREATE TABLE IF NOT EXISTS `{$table}` (
                        `id` INT AUTO_INCREMENT PRIMARY KEY,
                        `book_key` VARCHAR(50) NOT NULL,
                        `hadith_num` INT NOT NULL,
                        `text_ar` LONGTEXT NULL,
                        `text_bn` LONGTEXT NULL,
                        `text_en` LONGTEXT NULL,
                        `grade_note` VARCHAR(255) NULL DEFAULT '',
                        `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
                        UNIQUE KEY `uniq_book_hadith` (`book_key`, `hadith_num`)
                    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
                ");
            }
            return ['success' => true, 'table' => $table];
        } catch (\Throwable $e) {
            return ['success' => false, 'error' => $e->getMessage()];
        }
    }

    public static function ensureTables() {
        if (self::$ensured) return;
        try {
            $db = \Config\Database::pdoConnect();
            $db->exec("
                CREATE TABLE IF NOT EXISTS `quran_overrides` (
                    `id` INT AUTO_INCREMENT PRIMARY KEY,
                    `surah_num` INT NOT NULL,
                    `ayah_num` INT NOT NULL,
                    `arabic` LONGTEXT NULL,
                    `bangla` LONGTEXT NULL,
                    `transliteration` LONGTEXT NULL,
                    `tafsir` LONGTEXT NULL,
                    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
                    UNIQUE KEY `uniq_surah_ayah` (`surah_num`, `ayah_num`)
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
            ");
            $db->exec("
                CREATE TABLE IF NOT EXISTS `hadith_overrides` (
                    `id` INT AUTO_INCREMENT PRIMARY KEY,
                    `book_key` VARCHAR(50) NOT NULL,
                    `hadith_num` INT NOT NULL,
                    `text_ar` LONGTEXT NULL,
                    `text_bn` LONGTEXT NULL,
                    `text_en` LONGTEXT NULL,
                    `grade_note` VARCHAR(255) NULL DEFAULT '',
                    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
                    UNIQUE KEY `uniq_book_hadith` (`book_key`, `hadith_num`)
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
            ");
            self::$ensured = true;
        } catch (\Throwable $e) {}
    }

    public static function getSurahOverrides($surahNum) {
        self::ensureTables();
        $map = [];
        // 1. Custom separate Quran DB if enabled
        try {
            $custom = self::connectCustomDb('quran');
            if ($custom) {
                $cfg = self::getDbConfig()['quran'];
                $table = $cfg['table'] ?: 'quran_ayahs';
                $st = $custom->prepare("SELECT * FROM `{$table}` WHERE `surah_num` = ?");
                $st->execute([(int)$surahNum]);
                foreach ($st->fetchAll() as $r) {
                    $map[(int)$r['ayah_num']] = $r;
                }
            }
        } catch (\Throwable $e) {}

        // 2. Admin overrides (highest priority)
        try {
            $db = \Config\Database::pdoConnect();
            $st = $db->prepare("SELECT * FROM `quran_overrides` WHERE `surah_num` = ?");
            $st->execute([(int)$surahNum]);
            foreach ($st->fetchAll(\PDO::FETCH_ASSOC) as $r) {
                $aNum = (int)$r['ayah_num'];
                if (isset($map[$aNum])) {
                    foreach (['arabic', 'bangla', 'transliteration', 'tafsir'] as $col) {
                        if (!empty($r[$col])) $map[$aNum][$col] = $r[$col];
                    }
                    $map[$aNum]['_edited'] = true;
                } else {
                    $r['_edited'] = true;
                    $map[$aNum] = $r;
                }
            }
        } catch (\Throwable $e) {}
        return $map;
    }

    public static function getAyahOverride($surahNum, $ayahNum) {
        $all = self::getSurahOverrides($surahNum);
        return $all[(int)$ayahNum] ?? null;
    }

    public static function saveAyahOverride($surahNum, $ayahNum, $arabic, $bangla, $translit, $tafsir) {
        self::ensureTables();
        $db = \Config\Database::pdoConnect();
        $st = $db->prepare("
            INSERT INTO `quran_overrides` (`surah_num`, `ayah_num`, `arabic`, `bangla`, `transliteration`, `tafsir`)
            VALUES (?, ?, ?, ?, ?, ?)
            ON DUPLICATE KEY UPDATE
                `arabic` = VALUES(`arabic`),
                `bangla` = VALUES(`bangla`),
                `transliteration` = VALUES(`transliteration`),
                `tafsir` = VALUES(`tafsir`)
        ");
        $st->execute([
            (int)$surahNum,
            (int)$ayahNum,
            $arabic !== '' ? $arabic : null,
            $bangla !== '' ? $bangla : null,
            $translit !== '' ? $translit : null,
            $tafsir !== '' ? $tafsir : null,
        ]);

        // Also mirror into custom Quran DB if connected
        try {
            $custom = self::connectCustomDb('quran');
            if ($custom) {
                $table = self::getDbConfig()['quran']['table'] ?: 'quran_ayahs';
                $cst = $custom->prepare("
                    INSERT INTO `{$table}` (`surah_num`, `ayah_num`, `arabic`, `bangla`, `transliteration`, `tafsir`)
                    VALUES (?, ?, ?, ?, ?, ?)
                    ON DUPLICATE KEY UPDATE
                        `arabic` = VALUES(`arabic`),
                        `bangla` = VALUES(`bangla`),
                        `transliteration` = VALUES(`transliteration`),
                        `tafsir` = VALUES(`tafsir`)
                ");
                $cst->execute([
                    (int)$surahNum,
                    (int)$ayahNum,
                    $arabic !== '' ? $arabic : null,
                    $bangla !== '' ? $bangla : null,
                    $translit !== '' ? $translit : null,
                    $tafsir !== '' ? $tafsir : null,
                ]);
            }
        } catch (\Throwable $e) {}
    }

    public static function deleteAyahOverride($surahNum, $ayahNum) {
        self::ensureTables();
        $db = \Config\Database::pdoConnect();
        $st = $db->prepare("DELETE FROM `quran_overrides` WHERE `surah_num` = ? AND `ayah_num` = ?");
        $st->execute([(int)$surahNum, (int)$ayahNum]);
    }

    public static function normalizeBookKey($bookKey) {
        $k = trim((string)$bookKey);
        if (strpos($k, 'ben-') !== 0 && strpos($k, 'ara-') !== 0 && strpos($k, 'eng-') !== 0) {
            $k = 'ben-' . $k;
        }
        return $k;
    }

    public static function getHadithOverride($bookKey, $hadithNum) {
        $batch = self::getHadithOverridesBatch($bookKey, [(int)$hadithNum]);
        return $batch[(int)$hadithNum] ?? null;
    }

    public static function getHadithOverridesBatch($bookKey, array $nums) {
        self::ensureTables();
        $nums = array_values(array_unique(array_filter(array_map('intval', $nums), fn($n) => $n > 0)));
        if (empty($nums)) return [];
        $normKey = self::normalizeBookKey($bookKey);
        $ph = implode(',', array_fill(0, count($nums), '?'));
        $params = array_merge([$normKey], $nums);
        $map = [];

        // 1. Custom separate Hadith DB if enabled
        try {
            $custom = self::connectCustomDb('hadith');
            if ($custom) {
                $table = self::getDbConfig()['hadith']['table'] ?: 'hadiths';
                $st = $custom->prepare("SELECT * FROM `{$table}` WHERE `book_key` = ? AND `hadith_num` IN ($ph)");
                $st->execute($params);
                foreach ($st->fetchAll() as $r) {
                    $map[(int)$r['hadith_num']] = $r;
                }
            }
        } catch (\Throwable $e) {}

        // 2. Admin overrides (highest priority)
        try {
            $db = \Config\Database::pdoConnect();
            $st = $db->prepare("SELECT * FROM `hadith_overrides` WHERE `book_key` = ? AND `hadith_num` IN ($ph)");
            $st->execute($params);
            foreach ($st->fetchAll(\PDO::FETCH_ASSOC) as $r) {
                $hNum = (int)$r['hadith_num'];
                if (isset($map[$hNum])) {
                    foreach (['text_ar', 'text_bn', 'text_en', 'grade_note'] as $col) {
                        if (!empty($r[$col])) $map[$hNum][$col] = $r[$col];
                    }
                    $map[$hNum]['_edited'] = true;
                } else {
                    $r['_edited'] = true;
                    $map[$hNum] = $r;
                }
            }
        } catch (\Throwable $e) {}

        return $map;
    }

    public static function listHadithOverrides($bookKey = '') {
        self::ensureTables();
        try {
            $db = \Config\Database::pdoConnect();
            if ($bookKey !== '') {
                $st = $db->prepare("SELECT * FROM `hadith_overrides` WHERE `book_key` = ? ORDER BY `updated_at` DESC LIMIT 200");
                $st->execute([self::normalizeBookKey($bookKey)]);
            } else {
                $st = $db->query("SELECT * FROM `hadith_overrides` ORDER BY `updated_at` DESC LIMIT 200");
            }
            return $st->fetchAll(\PDO::FETCH_ASSOC);
        } catch (\Throwable $e) {
            return [];
        }
    }

    public static function saveHadithOverride($bookKey, $hadithNum, $textAr, $textBn, $textEn, $gradeNote = '') {
        self::ensureTables();
        $normKey = self::normalizeBookKey($bookKey);
        $db = \Config\Database::pdoConnect();
        $st = $db->prepare("
            INSERT INTO `hadith_overrides` (`book_key`, `hadith_num`, `text_ar`, `text_bn`, `text_en`, `grade_note`)
            VALUES (?, ?, ?, ?, ?, ?)
            ON DUPLICATE KEY UPDATE
                `text_ar` = VALUES(`text_ar`),
                `text_bn` = VALUES(`text_bn`),
                `text_en` = VALUES(`text_en`),
                `grade_note` = VALUES(`grade_note`)
        ");
        $st->execute([
            $normKey,
            (int)$hadithNum,
            $textAr !== '' ? $textAr : null,
            $textBn !== '' ? $textBn : null,
            $textEn !== '' ? $textEn : null,
            mb_substr(trim((string)$gradeNote), 0, 250, 'UTF-8'),
        ]);

        // Also mirror into custom Hadith DB if connected
        try {
            $custom = self::connectCustomDb('hadith');
            if ($custom) {
                $table = self::getDbConfig()['hadith']['table'] ?: 'hadiths';
                $cst = $custom->prepare("
                    INSERT INTO `{$table}` (`book_key`, `hadith_num`, `text_ar`, `text_bn`, `text_en`, `grade_note`)
                    VALUES (?, ?, ?, ?, ?, ?)
                    ON DUPLICATE KEY UPDATE
                        `text_ar` = VALUES(`text_ar`),
                        `text_bn` = VALUES(`text_bn`),
                        `text_en` = VALUES(`text_en`),
                        `grade_note` = VALUES(`grade_note`)
                ");
                $cst->execute([
                    $normKey,
                    (int)$hadithNum,
                    $textAr !== '' ? $textAr : null,
                    $textBn !== '' ? $textBn : null,
                    $textEn !== '' ? $textEn : null,
                    mb_substr(trim((string)$gradeNote), 0, 250, 'UTF-8'),
                ]);
            }
        } catch (\Throwable $e) {}
    }

    public static function deleteHadithOverride($bookKey, $hadithNum) {
        self::ensureTables();
        $db = \Config\Database::pdoConnect();
        $st = $db->prepare("DELETE FROM `hadith_overrides` WHERE `book_key` = ? AND `hadith_num` = ?");
        $st->execute([self::normalizeBookKey($bookKey), (int)$hadithNum]);
    }
}
