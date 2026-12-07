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
                        `tafsir_166` LONGTEXT NULL,
                        `tafsir_164` LONGTEXT NULL,
                        `tafsir_381` LONGTEXT NULL,
                        `audio_url` VARCHAR(500) NULL DEFAULT '',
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
                        `audio_url` VARCHAR(500) NULL DEFAULT '',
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
                    `tafsir_166` LONGTEXT NULL,
                    `tafsir_164` LONGTEXT NULL,
                    `tafsir_381` LONGTEXT NULL,
                    `audio_url` VARCHAR(500) NULL DEFAULT '',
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
                    `audio_url` VARCHAR(500) NULL DEFAULT '',
                    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
                    UNIQUE KEY `uniq_book_hadith` (`book_key`, `hadith_num`)
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
            ");
            try { $db->query("SELECT audio_url FROM quran_overrides LIMIT 1"); } catch (\Throwable $e) {
                try { $db->exec("ALTER TABLE quran_overrides ADD COLUMN audio_url VARCHAR(500) NULL DEFAULT '' AFTER tafsir"); } catch (\Throwable $ignore) {}
            }
            try { $db->query("SELECT tafsir_166 FROM quran_overrides LIMIT 1"); } catch (\Throwable $e) {
                try { $db->exec("ALTER TABLE quran_overrides ADD COLUMN tafsir_166 LONGTEXT NULL AFTER tafsir, ADD COLUMN tafsir_164 LONGTEXT NULL AFTER tafsir_166, ADD COLUMN tafsir_381 LONGTEXT NULL AFTER tafsir_164"); } catch (\Throwable $ignore) {}
            }
            try { $db->query("SELECT audio_url FROM hadith_overrides LIMIT 1"); } catch (\Throwable $e) {
                try { $db->exec("ALTER TABLE hadith_overrides ADD COLUMN audio_url VARCHAR(500) NULL DEFAULT '' AFTER grade_note"); } catch (\Throwable $ignore) {}
            }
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
                    foreach (['arabic', 'bangla', 'transliteration', 'tafsir', 'tafsir_166', 'tafsir_164', 'tafsir_381', 'audio_url'] as $col) {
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

    public static function saveAyahOverride($surahNum, $ayahNum, $arabic, $bangla, $translit, $tafsir, $audioUrl = '', $tafsir166 = '', $tafsir164 = '', $tafsir381 = '') {
        self::ensureTables();
        $db = \Config\Database::pdoConnect();
        $st = $db->prepare("
            INSERT INTO `quran_overrides` (`surah_num`, `ayah_num`, `arabic`, `bangla`, `transliteration`, `tafsir`, `tafsir_166`, `tafsir_164`, `tafsir_381`, `audio_url`)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
            ON DUPLICATE KEY UPDATE
                `arabic` = VALUES(`arabic`),
                `bangla` = VALUES(`bangla`),
                `transliteration` = VALUES(`transliteration`),
                `tafsir` = VALUES(`tafsir`),
                `tafsir_166` = VALUES(`tafsir_166`),
                `tafsir_164` = VALUES(`tafsir_164`),
                `tafsir_381` = VALUES(`tafsir_381`),
                `audio_url` = VALUES(`audio_url`)
        ");
        $st->execute([
            (int)$surahNum,
            (int)$ayahNum,
            $arabic !== '' ? $arabic : null,
            $bangla !== '' ? $bangla : null,
            $translit !== '' ? $translit : null,
            $tafsir !== '' ? $tafsir : null,
            $tafsir166 !== '' ? $tafsir166 : null,
            $tafsir164 !== '' ? $tafsir164 : null,
            $tafsir381 !== '' ? $tafsir381 : null,
            trim((string)$audioUrl),
        ]);

        // Also mirror into custom Quran DB if connected
        try {
            $custom = self::connectCustomDb('quran');
            if ($custom) {
                $table = self::getDbConfig()['quran']['table'] ?: 'quran_ayahs';
                try { $custom->query("SELECT audio_url FROM `{$table}` LIMIT 1"); } catch (\Throwable $e) {
                    try { $custom->exec("ALTER TABLE `{$table}` ADD COLUMN audio_url VARCHAR(500) NULL DEFAULT '' AFTER tafsir"); } catch (\Throwable $ignore) {}
                }
                try { $custom->query("SELECT tafsir_166 FROM `{$table}` LIMIT 1"); } catch (\Throwable $e) {
                    try { $custom->exec("ALTER TABLE `{$table}` ADD COLUMN tafsir_166 LONGTEXT NULL AFTER tafsir, ADD COLUMN tafsir_164 LONGTEXT NULL AFTER tafsir_166, ADD COLUMN tafsir_381 LONGTEXT NULL AFTER tafsir_164"); } catch (\Throwable $ignore) {}
                }
                $cst = $custom->prepare("
                    INSERT INTO `{$table}` (`surah_num`, `ayah_num`, `arabic`, `bangla`, `transliteration`, `tafsir`, `tafsir_166`, `tafsir_164`, `tafsir_381`, `audio_url`)
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
                    ON DUPLICATE KEY UPDATE
                        `arabic` = VALUES(`arabic`),
                        `bangla` = VALUES(`bangla`),
                        `transliteration` = VALUES(`transliteration`),
                        `tafsir` = VALUES(`tafsir`),
                        `tafsir_166` = VALUES(`tafsir_166`),
                        `tafsir_164` = VALUES(`tafsir_164`),
                        `tafsir_381` = VALUES(`tafsir_381`),
                        `audio_url` = VALUES(`audio_url`)
                ");
                $cst->execute([
                    (int)$surahNum,
                    (int)$ayahNum,
                    $arabic !== '' ? $arabic : null,
                    $bangla !== '' ? $bangla : null,
                    $translit !== '' ? $translit : null,
                    $tafsir !== '' ? $tafsir : null,
                    $tafsir166 !== '' ? $tafsir166 : null,
                    $tafsir164 !== '' ? $tafsir164 : null,
                    $tafsir381 !== '' ? $tafsir381 : null,
                    trim((string)$audioUrl),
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
                    foreach (['text_ar', 'text_bn', 'text_en', 'grade_note', 'audio_url'] as $col) {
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

    public static function saveHadithOverride($bookKey, $hadithNum, $textAr, $textBn, $textEn, $gradeNote = '', $audioUrl = '') {
        self::ensureTables();
        $normKey = self::normalizeBookKey($bookKey);
        $db = \Config\Database::pdoConnect();
        $st = $db->prepare("
            INSERT INTO `hadith_overrides` (`book_key`, `hadith_num`, `text_ar`, `text_bn`, `text_en`, `grade_note`, `audio_url`)
            VALUES (?, ?, ?, ?, ?, ?, ?)
            ON DUPLICATE KEY UPDATE
                `text_ar` = VALUES(`text_ar`),
                `text_bn` = VALUES(`text_bn`),
                `text_en` = VALUES(`text_en`),
                `grade_note` = VALUES(`grade_note`),
                `audio_url` = VALUES(`audio_url`)
        ");
        $st->execute([
            $normKey,
            (int)$hadithNum,
            $textAr !== '' ? $textAr : null,
            $textBn !== '' ? $textBn : null,
            $textEn !== '' ? $textEn : null,
            mb_substr(trim((string)$gradeNote), 0, 250, 'UTF-8'),
            trim((string)$audioUrl),
        ]);

        // Also mirror into custom Hadith DB if connected
        try {
            $custom = self::connectCustomDb('hadith');
            if ($custom) {
                $table = self::getDbConfig()['hadith']['table'] ?: 'hadiths';
                try { $custom->query("SELECT audio_url FROM `{$table}` LIMIT 1"); } catch (\Throwable $e) {
                    try { $custom->exec("ALTER TABLE `{$table}` ADD COLUMN audio_url VARCHAR(500) NULL DEFAULT '' AFTER grade_note"); } catch (\Throwable $ignore) {}
                }
                $cst = $custom->prepare("
                    INSERT INTO `{$table}` (`book_key`, `hadith_num`, `text_ar`, `text_bn`, `text_en`, `grade_note`, `audio_url`)
                    VALUES (?, ?, ?, ?, ?, ?, ?)
                    ON DUPLICATE KEY UPDATE
                        `text_ar` = VALUES(`text_ar`),
                        `text_bn` = VALUES(`text_bn`),
                        `text_en` = VALUES(`text_en`),
                        `grade_note` = VALUES(`grade_note`),
                        `audio_url` = VALUES(`audio_url`)
                ");
                $cst->execute([
                    $normKey,
                    (int)$hadithNum,
                    $textAr !== '' ? $textAr : null,
                    $textBn !== '' ? $textBn : null,
                    $textEn !== '' ? $textEn : null,
                    mb_substr(trim((string)$gradeNote), 0, 250, 'UTF-8'),
                    trim((string)$audioUrl),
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

    public static function getSurahFromCustomDb($surahNum) {
        try {
            $custom = self::connectCustomDb('quran');
            if (!$custom) return [];
            $table = self::getDbConfig()['quran']['table'] ?: 'quran_ayahs';
            $st = $custom->prepare("SELECT * FROM `{$table}` WHERE `surah_num` = ? ORDER BY `ayah_num` ASC");
            $st->execute([(int)$surahNum]);
            return $st->fetchAll() ?: [];
        } catch (\Throwable $e) {
            return [];
        }
    }

    public static function saveSurahToCustomDb($surahNum, array $ayahs) {
        if (empty($ayahs)) return 0;
        try {
            $custom = self::connectCustomDb('quran');
            if (!$custom) return 0;
            $table = self::getDbConfig()['quran']['table'] ?: 'quran_ayahs';
            try { $custom->query("SELECT audio_url FROM `{$table}` LIMIT 1"); } catch (\Throwable $e) {
                try { $custom->exec("ALTER TABLE `{$table}` ADD COLUMN audio_url VARCHAR(500) NULL DEFAULT '' AFTER tafsir"); } catch (\Throwable $ignore) {}
            }
            try { $custom->query("SELECT tafsir_166 FROM `{$table}` LIMIT 1"); } catch (\Throwable $e) {
                try { $custom->exec("ALTER TABLE `{$table}` ADD COLUMN tafsir_166 LONGTEXT NULL AFTER tafsir, ADD COLUMN tafsir_164 LONGTEXT NULL AFTER tafsir_166, ADD COLUMN tafsir_381 LONGTEXT NULL AFTER tafsir_164"); } catch (\Throwable $ignore) {}
            }
            $custom->beginTransaction();
            $st = $custom->prepare("
                INSERT INTO `{$table}` (`surah_num`, `ayah_num`, `arabic`, `bangla`, `transliteration`, `tafsir`, `tafsir_166`, `tafsir_164`, `tafsir_381`, `audio_url`)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
                ON DUPLICATE KEY UPDATE
                    `arabic` = COALESCE(NULLIF(`arabic`, ''), VALUES(`arabic`)),
                    `bangla` = COALESCE(NULLIF(`bangla`, ''), VALUES(`bangla`)),
                    `transliteration` = COALESCE(NULLIF(`transliteration`, ''), VALUES(`transliteration`)),
                    `tafsir` = COALESCE(NULLIF(`tafsir`, ''), VALUES(`tafsir`)),
                    `tafsir_166` = COALESCE(NULLIF(`tafsir_166`, ''), VALUES(`tafsir_166`)),
                    `tafsir_164` = COALESCE(NULLIF(`tafsir_164`, ''), VALUES(`tafsir_164`)),
                    `tafsir_381` = COALESCE(NULLIF(`tafsir_381`, ''), VALUES(`tafsir_381`)),
                    `audio_url` = COALESCE(NULLIF(`audio_url`, ''), VALUES(`audio_url`))
            ");
            $count = 0;
            $sPad = str_pad((int)$surahNum, 3, '0', STR_PAD_LEFT);
            foreach ($ayahs as $a) {
                $num = (int)($a['num'] ?? $a['ayah_num'] ?? 0);
                if ($num <= 0) continue;
                $aPad = str_pad($num, 3, '0', STR_PAD_LEFT);
                $audioUrl = !empty($a['audio']) ? $a['audio'] : (!empty($a['audio_url']) ? $a['audio_url'] : "https://everyayah.com/data/Alafasy_128kbps/{$sPad}{$aPad}.mp3");
                $st->execute([
                    (int)$surahNum,
                    $num,
                    $a['arabic'] ?? null,
                    $a['bangla'] ?? null,
                    $a['transliteration'] ?? null,
                    $a['tafsir'] ?? null,
                    $a['tafsir_166'] ?? null,
                    $a['tafsir_164'] ?? null,
                    $a['tafsir_381'] ?? null,
                    $audioUrl,
                ]);
                $count++;
            }
            $custom->commit();
            return $count;
        } catch (\Throwable $e) {
            return 0;
        }
    }

    public static function saveTafsirToCustomDb($surahNum, $ayahNum, $tafsir) {
        if (trim((string)$tafsir) === '') return;
        try {
            $custom = self::connectCustomDb('quran');
            if (!$custom) return;
            $table = self::getDbConfig()['quran']['table'] ?: 'quran_ayahs';
            $st = $custom->prepare("
                INSERT INTO `{$table}` (`surah_num`, `ayah_num`, `tafsir`)
                VALUES (?, ?, ?)
                ON DUPLICATE KEY UPDATE `tafsir` = COALESCE(NULLIF(`tafsir`, ''), VALUES(`tafsir`))
            ");
            $st->execute([(int)$surahNum, (int)$ayahNum, $tafsir]);
        } catch (\Throwable $e) {}
    }

    public static function saveHadithBatchToCustomDb($bookKey, array $items) {
        if (empty($items)) return 0;
        try {
            $custom = self::connectCustomDb('hadith');
            if (!$custom) return 0;
            $table = self::getDbConfig()['hadith']['table'] ?: 'hadiths';
            try { $custom->query("SELECT audio_url FROM `{$table}` LIMIT 1"); } catch (\Throwable $e) {
                try { $custom->exec("ALTER TABLE `{$table}` ADD COLUMN audio_url VARCHAR(500) NULL DEFAULT '' AFTER grade_note"); } catch (\Throwable $ignore) {}
            }
            $normKey = self::normalizeBookKey($bookKey);
            $count = 0;
            foreach (array_chunk($items, 500) as $chunk) {
                $custom->beginTransaction();
                $st = $custom->prepare("
                    INSERT INTO `{$table}` (`book_key`, `hadith_num`, `text_ar`, `text_bn`, `text_en`, `grade_note`)
                    VALUES (?, ?, ?, ?, ?, ?)
                    ON DUPLICATE KEY UPDATE
                        `text_ar` = COALESCE(NULLIF(`text_ar`, ''), VALUES(`text_ar`)),
                        `text_bn` = COALESCE(NULLIF(`text_bn`, ''), VALUES(`text_bn`)),
                        `text_en` = COALESCE(NULLIF(`text_en`, ''), VALUES(`text_en`)),
                        `grade_note` = COALESCE(NULLIF(`grade_note`, ''), VALUES(`grade_note`))
                ");
                foreach ($chunk as $it) {
                    $num = (int)($it['num'] ?? $it['hadith_num'] ?? 0);
                    if ($num <= 0) continue;
                    $ar = $it['ara'] ?? $it['text_ar'] ?? null;
                    $bn = $it['ben'] ?? $it['text_bn'] ?? null;
                    $en = $it['eng'] ?? $it['text_en'] ?? null;
                    if (($ar === null || $ar === '') && ($bn === null || $bn === '') && ($en === null || $en === '')) continue;
                    $st->execute([$normKey, $num, $ar, $bn, $en, mb_substr((string)($it['grade_note'] ?? ''), 0, 250, 'UTF-8')]);
                    $count++;
                }
                $custom->commit();
            }
            return $count;
        } catch (\Throwable $e) {
            return 0;
        }
    }

    public static function getQuranDbStats() {
        $stats = [
            'connected' => false,
            'total_surahs' => 0,
            'total_ayahs' => 0,
            'total_tafsirs' => 0,
            'total_audios' => 0,
            'per_surah' => [],
        ];
        try {
            $custom = self::connectCustomDb('quran');
            if (!$custom) return $stats;
            $stats['connected'] = true;
            $table = self::getDbConfig()['quran']['table'] ?: 'quran_ayahs';
            $rows = $custom->query("
                SELECT surah_num,
                       COUNT(*) as ayahs,
                       SUM(CASE WHEN tafsir IS NOT NULL AND tafsir != '' THEN 1 ELSE 0 END) as tafsirs,
                       SUM(CASE WHEN audio_url IS NOT NULL AND audio_url != '' THEN 1 ELSE 0 END) as audios
                FROM `{$table}`
                GROUP BY surah_num
            ")->fetchAll();
            foreach ($rows as $r) {
                $s = (int)$r['surah_num'];
                $ay = (int)$r['ayahs'];
                $tf = (int)$r['tafsirs'];
                $au = (int)$r['audios'];
                $stats['per_surah'][$s] = ['ayahs' => $ay, 'tafsirs' => $tf, 'audios' => $au];
                if ($ay > 0) $stats['total_surahs']++;
                $stats['total_ayahs'] += $ay;
                $stats['total_tafsirs'] += $tf;
                $stats['total_audios'] += $au;
            }
        } catch (\Throwable $e) {}
        return $stats;
    }

    public static function getHadithDbStats() {
        $stats = [
            'connected' => false,
            'total_books' => 0,
            'total_hadiths' => 0,
            'total_bangla' => 0,
            'total_arabic' => 0,
            'total_notes' => 0,
            'total_audios' => 0,
            'per_book' => [],
        ];
        try {
            $custom = self::connectCustomDb('hadith');
            if (!$custom) return $stats;
            $stats['connected'] = true;
            $table = self::getDbConfig()['hadith']['table'] ?: 'hadiths';
            $rows = $custom->query("
                SELECT book_key,
                       COUNT(*) as cnt,
                       SUM(CASE WHEN text_bn IS NOT NULL AND text_bn != '' THEN 1 ELSE 0 END) as bn_cnt,
                       SUM(CASE WHEN text_ar IS NOT NULL AND text_ar != '' THEN 1 ELSE 0 END) as ar_cnt,
                       SUM(CASE WHEN grade_note IS NOT NULL AND grade_note != '' THEN 1 ELSE 0 END) as note_cnt,
                       SUM(CASE WHEN audio_url IS NOT NULL AND audio_url != '' THEN 1 ELSE 0 END) as audio_cnt
                FROM `{$table}`
                GROUP BY book_key
            ")->fetchAll();
            foreach ($rows as $r) {
                $bk = $r['book_key'];
                $cnt = (int)$r['cnt'];
                $bn = (int)$r['bn_cnt'];
                $ar = (int)$r['ar_cnt'];
                $nt = (int)$r['note_cnt'];
                $au = (int)$r['audio_cnt'];
                $stats['per_book'][$bk] = ['count' => $cnt, 'bn' => $bn, 'ar' => $ar, 'notes' => $nt, 'audios' => $au];
                if ($cnt > 0) $stats['total_books']++;
                $stats['total_hadiths'] += $cnt;
                $stats['total_bangla'] += $bn;
                $stats['total_arabic'] += $ar;
                $stats['total_notes'] += $nt;
                $stats['total_audios'] += $au;
            }
        } catch (\Throwable $e) {}
        return $stats;
    }
}
