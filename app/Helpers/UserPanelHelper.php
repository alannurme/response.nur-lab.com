<?php
/**
 * UserPanelHelper — পড়ার প্ল্যান, দুআর সংগ্রহ, প্যানেল সেটিংস ও আমার মন্তব্য।
 */

namespace App\Helpers;

class UserPanelHelper
{
    public const TZ = 'Asia/Dhaka';

    /** প্রতি সূরার আয়াতসংখ্যা (১–১১৪)। মোট ৬২৩৬। */
    public const SURAH_AYAHS = [
        7, 286, 200, 176, 120, 165, 206, 75, 129, 109,
        123, 111, 43, 52, 99, 128, 111, 110, 98, 135,
        112, 78, 118, 64, 77, 227, 93, 88, 69, 60,
        34, 30, 73, 54, 45, 83, 182, 88, 75, 85,
        54, 53, 89, 59, 37, 35, 38, 29, 18, 45,
        60, 49, 62, 55, 78, 96, 29, 22, 24, 13,
        14, 11, 11, 18, 12, 12, 30, 52, 52, 44,
        28, 28, 20, 56, 40, 31, 50, 40, 46, 42,
        29, 19, 36, 25, 22, 17, 19, 26, 30, 20,
        15, 21, 11, 8, 8, 19, 5, 8, 8, 11,
        11, 8, 3, 9, 5, 4, 7, 3, 6, 3,
        5, 4, 5, 6,
    ];

    public const SURAH_NAMES = [
        'আল-ফাতিহা', 'আল-বাকারা', 'আলি ইমরান', 'আন-নিসা', 'আল-মায়িদা', 'আল-আনআম', 'আল-আরাফ', 'আল-আনফাল', 'আত-তাওবা', 'ইউনুস',
        'হুদ', 'ইউসুফ', 'আর-রাদ', 'ইবরাহিম', 'আল-হিজর', 'আন-নাহল', 'আল-ইসরা', 'আল-কাহফ', 'মারইয়াম', 'ত্বা-হা',
        'আল-আম্বিয়া', 'আল-হাজ্জ', 'আল-মুমিনুন', 'আন-নুর', 'আল-ফুরকান', 'আশ-শুআরা', 'আন-নামল', 'আল-কাসাস', 'আল-আনকাবুত', 'আর-রুম',
        'লুকমান', 'আস-সাজদা', 'আল-আহযাব', 'সাবা', 'ফাতির', 'ইয়াসিন', 'আস-সাফফাত', 'সাদ', 'আজ-জুমার', 'গাফির',
        'হা-মিম সাজদা', 'আশ-শুরা', 'আজ-জুখরুফ', 'আদ-দুখান', 'আল-জাসিয়া', 'আল-আহকাফ', 'মুহাম্মদ', 'আল-ফাতহ', 'আল-হুজুরাত', 'কাফ',
        'আজ-জারিয়াত', 'আত-তুর', 'আন-নাজম', 'আল-কামার', 'আর-রাহমান', 'আল-ওয়াকিয়া', 'আল-হাদিদ', 'আল-মুজাদালা', 'আল-হাশর', 'আল-মুমতাহিনা',
        'আস-সাফ', 'আল-জুমা', 'আল-মুনাফিকুন', 'আত-তাগাবুন', 'আত-তালাক', 'আত-তাহরিম', 'আল-মুলক', 'আল-কালাম', 'আল-হাক্কা', 'আল-মাআরিজ',
        'নূহ', 'আল-জিন', 'আল-মুজাম্মিল', 'আল-মুদ্দাসসির', 'আল-কিয়ামা', 'আল-ইনসান', 'আল-মুরসালাত', 'আন-নাবা', 'আন-নাযিআত', 'আবাসা',
        'আত-তাকভির', 'আল-ইনফিতার', 'আল-মুতাফফিফিন', 'আল-ইনশিকাক', 'আল-বুরুজ', 'আত-তারিক', 'আল-আলা', 'আল-গাশিয়া', 'আল-ফাজর', 'আল-বালাদ',
        'আশ-শামস', 'আল-লাইল', 'আদ-দুহা', 'আশ-শারহ', 'আত-তিন', 'আল-আলাক', 'আল-কদর', 'আল-বাইয়িনা', 'আজ-জিলযাল', 'আল-আদিয়াত',
        'আল-কারিআ', 'আত-তাকাসুর', 'আল-আসর', 'আল-হুমাযা', 'আল-ফিল', 'কুরাইশ', 'আল-মাউন', 'আল-কাউসার', 'আল-কাফিরুন', 'আন-নাসর',
        'আল-লাহাব', 'আল-ইখলাস', 'আল-ফালাক', 'আন-নাস',
    ];

    private static $ensured = false;

    /* ------------------------------------------------------------------
     | Setup
     * ------------------------------------------------------------------ */

    public static function ensureTables()
    {
        if (self::$ensured) return;
        self::$ensured = true;
        try {
            $db = \Config\Database::pdoConnect();
            $db->exec("
                CREATE TABLE IF NOT EXISTS `user_quran_plan` (
                    `user_id` INT NOT NULL PRIMARY KEY,
                    `daily_goal` INT NOT NULL DEFAULT 0,
                    `khatm_days` INT NOT NULL DEFAULT 0,
                    `start_date` DATE NULL,
                    `start_surah` INT NOT NULL DEFAULT 1,
                    `start_ayah` INT NOT NULL DEFAULT 1,
                    `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
            ");
            $db->exec("
                CREATE TABLE IF NOT EXISTS `user_quran_daily` (
                    `id` INT AUTO_INCREMENT PRIMARY KEY,
                    `user_id` INT NOT NULL,
                    `log_date` DATE NOT NULL,
                    `ayahs` INT NOT NULL DEFAULT 0,
                    `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
                    UNIQUE KEY `uq_uqd_user_date` (`user_id`, `log_date`)
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
            ");
            $db->exec("
                CREATE TABLE IF NOT EXISTS `user_dua_collection` (
                    `id` INT AUTO_INCREMENT PRIMARY KEY,
                    `user_id` INT NOT NULL,
                    `title` VARCHAR(180) NOT NULL,
                    `arabic` TEXT NULL,
                    `bangla` TEXT NULL,
                    `reference` VARCHAR(180) NULL,
                    `note` TEXT NULL,
                    `is_favorite` TINYINT(1) NOT NULL DEFAULT 0,
                    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
                    KEY `idx_udc_user` (`user_id`)
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
            ");
            $db->exec("
                CREATE TABLE IF NOT EXISTS `user_panel_settings` (
                    `user_id` INT NOT NULL PRIMARY KEY,
                    `notif_community` TINYINT(1) NOT NULL DEFAULT 1,
                    `notif_posts` TINYINT(1) NOT NULL DEFAULT 1,
                    `notif_ibadat` TINYINT(1) NOT NULL DEFAULT 1,
                    `notif_answers` TINYINT(1) NOT NULL DEFAULT 1,
                    `notif_quran` TINYINT(1) NOT NULL DEFAULT 1,
                    `digest_weekly` TINYINT(1) NOT NULL DEFAULT 0,
                    `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
            ");
            // comments.user_id (nullable) — "আমার মন্তব্য" তালিকার জন্য
            $col = $db->query("SHOW COLUMNS FROM `comments` LIKE 'user_id'")->fetch();
            if (!$col) {
                $db->exec("ALTER TABLE `comments` ADD COLUMN `user_id` INT NULL DEFAULT NULL, ADD KEY `idx_comments_user` (`user_id`)");
            }
        } catch (\Throwable $e) {
            error_log('UserPanelHelper::ensureTables error: ' . $e->getMessage());
        }
    }

    /* ------------------------------------------------------------------
     | Helpers
     * ------------------------------------------------------------------ */

    public static function today()
    {
        return (new \DateTime('now', new \DateTimeZone(self::TZ)))->format('Y-m-d');
    }

    public static function bnNumber($n)
    {
        $map = ['0' => '০', '1' => '১', '2' => '২', '3' => '৩', '4' => '৪', '5' => '৫', '6' => '৬', '7' => '৭', '8' => '৮', '9' => '৯'];
        return strtr((string)$n, $map);
    }

    public static function bnDate($ymd)
    {
        $ymd = substr((string)$ymd, 0, 10);
        $ts = strtotime($ymd);
        if (!$ts) return $ymd;
        $months = ['জানুয়ারি', 'ফেব্রুয়ারি', 'মার্চ', 'এপ্রিল', 'মে', 'জুন', 'জুলাই', 'আগস্ট', 'সেপ্টেম্বর', 'অক্টোবর', 'নভেম্বর', 'ডিসেম্বর'];
        return self::bnNumber((int)date('j', $ts)) . ' ' . $months[(int)date('n', $ts) - 1] . ' ' . self::bnNumber(date('Y', $ts));
    }

    public static function totalAyahs()
    {
        return array_sum(self::SURAH_AYAHS);
    }

    /** সূরা+আয়াত → পরম ক্রমিক (১ থেকে ৬২৩৬)। */
    public static function absAyah($surah, $ayah)
    {
        $surah = max(1, min(114, (int)$surah));
        $ayah  = max(1, min((int)self::SURAH_AYAHS[$surah - 1], (int)$ayah));
        $base  = 0;
        for ($i = 0; $i < $surah - 1; $i++) { $base += self::SURAH_AYAHS[$i]; }
        return $base + $ayah;
    }

    /** পরম ক্রমিক → [সূরা, আয়াত]। */
    public static function positionFromAbs($abs)
    {
        $abs = max(1, min(self::totalAyahs(), (int)$abs));
        $left = $abs;
        for ($i = 0; $i < 114; $i++) {
            if ($left <= self::SURAH_AYAHS[$i]) {
                return ['surah' => $i + 1, 'ayah' => $left];
            }
            $left -= self::SURAH_AYAHS[$i];
        }
        return ['surah' => 114, 'ayah' => 6];
    }

    public static function surahName($surah)
    {
        $surah = (int)$surah;
        return self::SURAH_NAMES[$surah - 1] ?? ('সূরা ' . $surah);
    }

    public static function refLabel($surah, $ayah)
    {
        return 'সূরা ' . self::surahName($surah) . ' : ' . self::bnNumber($ayah);
    }

    /* ------------------------------------------------------------------
     | পড়ার প্ল্যান
     * ------------------------------------------------------------------ */

    public static function plan($userId)
    {
        $userId = (int)$userId;
        $default = [
            'daily_goal' => 0, 'khatm_days' => 0, 'start_date' => '',
            'start_surah' => 1, 'start_ayah' => 1,
        ];
        if ($userId <= 0) return $default;
        self::ensureTables();
        try {
            $db = \Config\Database::pdoConnect();
            $st = $db->prepare("SELECT * FROM user_quran_plan WHERE user_id = ? LIMIT 1");
            $st->execute([$userId]);
            $row = $st->fetch(\PDO::FETCH_ASSOC);
            if (!$row) return $default;
            return [
                'daily_goal'  => (int)$row['daily_goal'],
                'khatm_days'  => (int)$row['khatm_days'],
                'start_date'  => (string)($row['start_date'] ?? ''),
                'start_surah' => (int)$row['start_surah'],
                'start_ayah'  => (int)$row['start_ayah'],
            ];
        } catch (\Throwable $e) {
            return $default;
        }
    }

    public static function savePlan($userId, array $in)
    {
        $userId = (int)$userId;
        if ($userId <= 0) return false;
        self::ensureTables();

        $daily = (int)($in['daily_goal'] ?? 0);
        $daily = max(0, min(300, $daily));
        $khatm = (int)($in['khatm_days'] ?? 0);
        $khatm = max(0, min(3650, $khatm));

        $startSurah = max(1, min(114, (int)($in['start_surah'] ?? 1)));
        $startAyah  = max(1, min((int)self::SURAH_AYAHS[$startSurah - 1], (int)($in['start_ayah'] ?? 1)));

        $startDate = trim((string)($in['start_date'] ?? ''));
        if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $startDate)) { $startDate = self::today(); }

        try {
            $db = \Config\Database::pdoConnect();
            $st = $db->prepare("INSERT INTO user_quran_plan (user_id, daily_goal, khatm_days, start_date, start_surah, start_ayah)
                                VALUES (?, ?, ?, ?, ?, ?)
                                ON DUPLICATE KEY UPDATE daily_goal = VALUES(daily_goal), khatm_days = VALUES(khatm_days),
                                    start_date = VALUES(start_date), start_surah = VALUES(start_surah), start_ayah = VALUES(start_ayah)");
            return (bool)$st->execute([$userId, $daily, $khatm, $startDate, $startSurah, $startAyah]);
        } catch (\Throwable $e) {
            return false;
        }
    }

    /** আজ কত আয়াত পড়া হয়েছে (প্ল্যানের হিসাব)। */
    public static function todayAyahs($userId)
    {
        $userId = (int)$userId;
        if ($userId <= 0) return 0;
        self::ensureTables();
        try {
            $db = \Config\Database::pdoConnect();
            $st = $db->prepare("SELECT ayahs FROM user_quran_daily WHERE user_id = ? AND log_date = ? LIMIT 1");
            $st->execute([$userId, self::today()]);
            return (int)$st->fetchColumn();
        } catch (\Throwable $e) {
            return 0;
        }
    }

    /** পড়ার অগ্রগতি যোগ করুন (last_read আপডেটের সময় ডাকা হয়)। */
    public static function addReading($userId, $surah, $ayah)
    {
        $userId = (int)$userId;
        if ($userId <= 0) return;
        self::ensureTables();
        try {
            $db = \Config\Database::pdoConnect();
            $st = $db->prepare("SELECT surah_num, ayah_num FROM user_quran_last_read WHERE user_id = ? LIMIT 1");
            $st->execute([$userId]);
            $prev = $st->fetch(\PDO::FETCH_ASSOC);
            $newAbs = self::absAyah($surah, $ayah);
            if (!$prev) return;
            $oldAbs = self::absAyah($prev['surah_num'], $prev['ayah_num']);
            $delta = $newAbs - $oldAbs;
            if ($delta <= 0 || $delta > 300) return; // লাফালাফি উপেক্ষা
            $db->prepare("INSERT INTO user_quran_daily (user_id, log_date, ayahs) VALUES (?, ?, ?)
                          ON DUPLICATE KEY UPDATE ayahs = ayahs + VALUES(ayahs)")
               ->execute([$userId, self::today(), $delta]);
        } catch (\Throwable $e) {
            // নীরব
        }
    }

    /** সাপ্তাহিক মোট পড়া। */
    public static function weekAyahs($userId)
    {
        $userId = (int)$userId;
        if ($userId <= 0) return 0;
        self::ensureTables();
        try {
            $db = \Config\Database::pdoConnect();
            $from = date('Y-m-d', strtotime(self::today() . ' -6 days'));
            $st = $db->prepare("SELECT COALESCE(SUM(ayahs),0) FROM user_quran_daily WHERE user_id = ? AND log_date BETWEEN ? AND ?");
            $st->execute([$userId, $from, self::today()]);
            return (int)$st->fetchColumn();
        } catch (\Throwable $e) {
            return 0;
        }
    }

    /** গত ৭ দিনের প্রতিদিনের পড়া। */
    public static function last7Days($userId)
    {
        $userId = (int)$userId;
        $out = [];
        for ($i = 6; $i >= 0; $i--) {
            $d = date('Y-m-d', strtotime(self::today() . " -{$i} days"));
            $out[$d] = 0;
        }
        if ($userId <= 0) return $out;
        self::ensureTables();
        try {
            $db = \Config\Database::pdoConnect();
            $st = $db->prepare("SELECT log_date, ayahs FROM user_quran_daily WHERE user_id = ? AND log_date >= ?");
            $st->execute([$userId, array_key_first($out)]);
            foreach ($st->fetchAll(\PDO::FETCH_ASSOC) as $r) {
                $out[substr((string)$r['log_date'], 0, 10)] = (int)$r['ayahs'];
            }
        } catch (\Throwable $e) {
            // নীরব
        }
        return $out;
    }

    /**
     * প্ল্যানের সারসংক্ষেপ।
     * $lastRead = ['surah'=>, 'ayah'=>] অথবা null
     */
    public static function planProgress($userId, $lastRead)
    {
        $plan = self::plan($userId);
        $total = self::totalAyahs();
        $startAbs = self::absAyah($plan['start_surah'], $plan['start_ayah']);
        $curAbs   = $lastRead ? self::absAyah($lastRead['surah'], $lastRead['ayah']) : $startAbs;
        $curAbs   = max($startAbs, min($total, $curAbs));

        $read      = max(0, $curAbs - $startAbs);
        $remaining = max(0, $total - $curAbs);
        $goalTotal = max(1, $total - $startAbs);

        $daily = (int)$plan['daily_goal'];
        if ($daily <= 0 && (int)$plan['khatm_days'] > 0) {
            $daily = (int)ceil($goalTotal / max(1, (int)$plan['khatm_days']));
        }
        if ($daily <= 0) { $daily = 20; }

        $todayAyahs = self::todayAyahs($userId);
        $pct = $goalTotal > 0 ? round(($read / $goalTotal) * 100, 1) : 0;
        $todayPct = $daily > 0 ? min(100, (int)round(($todayAyahs / $daily) * 100)) : 0;

        // আজকের অংশ: current → current + daily
        $from = self::positionFromAbs($curAbs + 1 > $total ? $total : $curAbs + 1);
        $to   = self::positionFromAbs(min($total, $curAbs + $daily));

        $daysElapsed = 0;
        if (!empty($plan['start_date'])) {
            $a = strtotime($plan['start_date'] . ' 00:00:00');
            $b = strtotime(self::today() . ' 00:00:00');
            if ($a && $b) { $daysElapsed = max(0, (int)round(($b - $a) / 86400) + 1); }
        }
        $daysLeft = $daily > 0 ? (int)ceil($remaining / $daily) : 0;
        $finish   = $daysLeft > 0 ? date('Y-m-d', strtotime(self::today() . " +{$daysLeft} days")) : self::today();

        return [
            'daily'         => $daily,
            'khatm_days'    => (int)$plan['khatm_days'],
            'read'          => $read,
            'remaining'     => $remaining,
            'total'         => $goalTotal,
            'pct'           => $pct,
            'today_ayahs'   => $todayAyahs,
            'today_pct'     => $todayPct,
            'today_from'    => $from,
            'today_to'      => $to,
            'today_from_lbl'=> self::refLabel($from['surah'], $from['ayah']),
            'today_to_lbl'  => self::refLabel($to['surah'], $to['ayah']),
            'days_elapsed'  => $daysElapsed,
            'days_left'     => $daysLeft,
            'finish'        => $finish,
            'week_ayahs'    => self::weekAyahs($userId),
            'last7'         => self::last7Days($userId),
            'start_date'    => $plan['start_date'],
            'start_label'   => $plan['start_date'] !== '' ? self::bnDate($plan['start_date']) : '',
            'current'       => $lastRead ? self::refLabel($lastRead['surah'], $lastRead['ayah']) : '',
            'active'        => ((int)$plan['daily_goal'] > 0 || (int)$plan['khatm_days'] > 0),
        ];
    }

    /* ------------------------------------------------------------------
     | দুআর সংগ্রহ
     * ------------------------------------------------------------------ */

    /** ইউজার প্যানেলে দেখানো প্রিসেট দুআ (অ্যাডমিন প্যানেল থেকে নিয়ন্ত্রিত) */
    public static function presetDuas()
    {
        require_once APPPATH . 'Helpers/DuaHelper.php';
        return \App\Helpers\DuaHelper::activePresets();
    }

    /** সিস্টেমের ডিফল্ট প্রিসেট দুআ — dua_presets টেবিল সিড করার জন্য */
    public static function defaultPresets()
    {
        return [
            [
                'key' => 'sleep', 'title' => 'ঘুমানোর আগে',
                'arabic' => 'بِاسْمِكَ اللَّهُمَّ أَمُوتُ وَأَحْيَا',
                'bangla' => 'হে আল্লাহ! আপনার নামে আমি মরি ও জীবিত হই।',
                'reference' => 'সহিহ বুখারি ৬৩২৪',
            ],
            [
                'key' => 'wake', 'title' => 'ঘুম থেকে উঠে',
                'arabic' => 'الْحَمْدُ لِلَّهِ الَّذِي أَحْيَانَا بَعْدَ مَا أَمَاتَنَا وَإِلَيْهِ النُّشُورُ',
                'bangla' => 'সকল প্রশংসা আল্লাহর, যিনি মৃত্যুর পর আমাদের জীবন দান করেছেন এবং তাঁর কাছেই প্রত্যাবর্তন।',
                'reference' => 'সহিহ বুখারি ৬৩১২',
            ],
            [
                'key' => 'eat_before', 'title' => 'খাওয়ার আগে',
                'arabic' => 'بِسْمِ اللَّهِ',
                'bangla' => 'আল্লাহর নামে (শুরু করছি)।',
                'reference' => 'আবু দাউদ ৩৭৬৭',
            ],
            [
                'key' => 'eat_after', 'title' => 'খাওয়া শেষে',
                'arabic' => 'الْحَمْدُ لِلَّهِ الَّذِي أَطْعَمَنَا وَسَقَانَا وَجَعَلَنَا مُسْلِمِينَ',
                'bangla' => 'সকল প্রশংসা আল্লাহর, যিনি আমাদের খাওয়ালেন, পান করালেন এবং মুসলিম বানালেন।',
                'reference' => 'তিরমিজি ৩৪৫৭',
            ],
            [
                'key' => 'sorrow', 'title' => 'দুশ্চিন্তা ও দুঃখে',
                'arabic' => 'اللَّهُمَّ إِنِّي أَعُوذُ بِكَ مِنَ الْهَمِّ وَالْحَزَنِ',
                'bangla' => 'হে আল্লাহ! আমি দুশ্চিন্তা ও দুঃখ থেকে আপনার আশ্রয় চাই।',
                'reference' => 'সহিহ বুখারি ৬৩৬৩',
            ],
            [
                'key' => 'debt', 'title' => 'ঋণ থেকে মুক্তি',
                'arabic' => 'اللَّهُمَّ اكْفِنِي بِحَلَالِكَ عَنْ حَرَامِكَ وَأَغْنِنِي بِفَضْلِكَ عَمَّنْ سِوَاكَ',
                'bangla' => 'হে আল্লাহ! আপনার হালাল দ্বারা আমাকে হারাম থেকে রক্ষা করুন এবং আপনার অনুগ্রহে আপনি ছাড়া সবাই থেকে অমুখাপেক্ষী করুন।',
                'reference' => 'তিরমিজি ৩৫৬৩',
            ],
            [
                'key' => 'shifa', 'title' => 'রোগ থেকে আরোগ্য',
                'arabic' => 'اللَّهُمَّ رَبَّ النَّاسِ أَذْهِبِ الْبَاسَ اشْفِ أَنْتَ الشَّافِي',
                'bangla' => 'হে মানবজাতির রব! কষ্ট দূর করুন, আরোগ্য দিন; আপনিই আরোগ্যদাতা।',
                'reference' => 'সহিহ বুখারি ৫৬৭৫',
            ],
            [
                'key' => 'travel', 'title' => 'সফরের দুআ',
                'arabic' => 'سُبْحَانَ الَّذِي سَخَّرَ لَنَا هَذَا وَمَا كُنَّا لَهُ مُقْرِنِينَ وَإِنَّا إِلَى رَبِّنَا لَمُنْقَلِبُونَ',
                'bangla' => 'পবিত্র তিনি, যিনি এটি আমাদের অধীন করেছেন, আমরা এতে সক্ষম ছিলাম না; নিশ্চয় আমরা আমাদের রবের কাছে ফিরে যাব।',
                'reference' => 'সহিহ মুসলিম ১৩৪২',
            ],
            [
                'key' => 'dunya_akhirah', 'title' => 'দুনিয়া ও আখিরাতের কল্যাণ',
                'arabic' => 'رَبَّنَا آتِنَا فِي الدُّنْيَا حَسَنَةً وَفِي الْآخِرَةِ حَسَنَةً وَقِنَا عَذَابَ النَّارِ',
                'bangla' => 'হে আমাদের রব! দুনিয়ায় কল্যাণ দিন, আখিরাতেও কল্যাণ দিন এবং জাহান্নামের আজাব থেকে রক্ষা করুন।',
                'reference' => 'সূরা আল-বাকারা ২০১',
            ],
            [
                'key' => 'istighfar', 'title' => 'সাইয়িদুল ইস্তিগফার',
                'arabic' => 'اللَّهُمَّ أَنْتَ رَبِّي لَا إِلَهَ إِلَّا أَنْتَ خَلَقْتَنِي وَأَنَا عَبْدُكَ وَأَنَا عَلَى عَهْدِكَ وَوَعْدِكَ مَا اسْتَطَعْتُ أَعُوذُ بِكَ مِنْ شَرِّ مَا صَنَعْتُ أَبُوءُ لَكَ بِنِعْمَتِكَ عَلَيَّ وَأَبُوءُ بِذَنْبِي فَاغْفِرْ لِي فَإِنَّهُ لَا يَغْفِرُ الذُّنُوبَ إِلَّا أَنْتَ',
                'bangla' => 'হে আল্লাহ! আপনি আমার রব, আপনি ছাড়া কোনো ইলাহ নেই। আপনি আমাকে সৃষ্টি করেছেন, আমি আপনার বান্দা... আপনার নিয়ামতের স্বীকারোক্তি করছি এবং আমার গুনাহও স্বীকার করছি; আমাকে ক্ষমা করুন।',
                'reference' => 'সহিহ বুখারি ৬৩০৬',
            ],
        ];
    }

    public static function duas($userId)
    {
        $userId = (int)$userId;
        if ($userId <= 0) return [];
        self::ensureTables();
        try {
            $db = \Config\Database::pdoConnect();
            $st = $db->prepare("SELECT * FROM user_dua_collection WHERE user_id = ? ORDER BY is_favorite DESC, id DESC");
            $st->execute([$userId]);
            return $st->fetchAll(\PDO::FETCH_ASSOC);
        } catch (\Throwable $e) {
            return [];
        }
    }

    public static function duaCount($userId)
    {
        $userId = (int)$userId;
        if ($userId <= 0) return 0;
        self::ensureTables();
        try {
            $db = \Config\Database::pdoConnect();
            $st = $db->prepare("SELECT COUNT(*) FROM user_dua_collection WHERE user_id = ?");
            $st->execute([$userId]);
            return (int)$st->fetchColumn();
        } catch (\Throwable $e) {
            return 0;
        }
    }

    public static function addDua($userId, array $in)
    {
        $userId = (int)$userId;
        if ($userId <= 0) return false;
        $title = trim((string)($in['title'] ?? ''));
        if ($title === '') return false;
        self::ensureTables();
        try {
            $db = \Config\Database::pdoConnect();
            $st = $db->prepare("INSERT INTO user_dua_collection (user_id, title, arabic, bangla, reference, note, is_favorite)
                                VALUES (?, ?, ?, ?, ?, ?, ?)");
            return (bool)$st->execute([
                $userId,
                mb_substr($title, 0, 180),
                trim((string)($in['arabic'] ?? '')),
                trim((string)($in['bangla'] ?? '')),
                mb_substr(trim((string)($in['reference'] ?? '')), 0, 180),
                trim((string)($in['note'] ?? '')),
                !empty($in['is_favorite']) ? 1 : 0,
            ]);
        } catch (\Throwable $e) {
            return false;
        }
    }

    public static function addPresetDua($userId, $key)
    {
        foreach (self::presetDuas() as $p) {
            if ($p['key'] === $key) {
                return self::addDua($userId, [
                    'title' => $p['title'], 'arabic' => $p['arabic'],
                    'bangla' => $p['bangla'], 'reference' => $p['reference'],
                ]);
            }
        }
        return false;
    }

    public static function deleteDua($userId, $id)
    {
        $userId = (int)$userId; $id = (int)$id;
        if ($userId <= 0 || $id <= 0) return false;
        self::ensureTables();
        try {
            $db = \Config\Database::pdoConnect();
            $st = $db->prepare("DELETE FROM user_dua_collection WHERE id = ? AND user_id = ?");
            return (bool)$st->execute([$id, $userId]);
        } catch (\Throwable $e) {
            return false;
        }
    }

    public static function toggleFavorite($userId, $id)
    {
        $userId = (int)$userId; $id = (int)$id;
        if ($userId <= 0 || $id <= 0) return false;
        self::ensureTables();
        try {
            $db = \Config\Database::pdoConnect();
            $st = $db->prepare("UPDATE user_dua_collection SET is_favorite = 1 - is_favorite WHERE id = ? AND user_id = ?");
            return (bool)$st->execute([$id, $userId]);
        } catch (\Throwable $e) {
            return false;
        }
    }

    /* ------------------------------------------------------------------
     | প্যানেল সেটিংস
     * ------------------------------------------------------------------ */

    public static function settings($userId)
    {
        $userId = (int)$userId;
        $default = [
            'notif_community' => 1, 'notif_posts' => 1, 'notif_ibadat' => 1,
            'notif_answers' => 1, 'notif_quran' => 1, 'digest_weekly' => 0,
        ];
        if ($userId <= 0) return $default;
        self::ensureTables();
        try {
            $db = \Config\Database::pdoConnect();
            $st = $db->prepare("SELECT * FROM user_panel_settings WHERE user_id = ? LIMIT 1");
            $st->execute([$userId]);
            $row = $st->fetch(\PDO::FETCH_ASSOC);
            if (!$row) return $default;
            foreach ($default as $k => $v) { $default[$k] = (int)($row[$k] ?? $v); }
            return $default;
        } catch (\Throwable $e) {
            return $default;
        }
    }

    public static function saveSettings($userId, array $in)
    {
        $userId = (int)$userId;
        if ($userId <= 0) return false;
        self::ensureTables();
        $keys = ['notif_community', 'notif_posts', 'notif_ibadat', 'notif_answers', 'notif_quran', 'digest_weekly'];
        $vals = [];
        foreach ($keys as $k) { $vals[$k] = !empty($in[$k]) ? 1 : 0; }
        try {
            $db = \Config\Database::pdoConnect();
            $st = $db->prepare("INSERT INTO user_panel_settings
                (user_id, notif_community, notif_posts, notif_ibadat, notif_answers, notif_quran, digest_weekly)
                VALUES (?, ?, ?, ?, ?, ?, ?)
                ON DUPLICATE KEY UPDATE notif_community = VALUES(notif_community), notif_posts = VALUES(notif_posts),
                    notif_ibadat = VALUES(notif_ibadat), notif_answers = VALUES(notif_answers),
                    notif_quran = VALUES(notif_quran), digest_weekly = VALUES(digest_weekly)");
            return (bool)$st->execute([
                $userId, $vals['notif_community'], $vals['notif_posts'], $vals['notif_ibadat'],
                $vals['notif_answers'], $vals['notif_quran'], $vals['digest_weekly'],
            ]);
        } catch (\Throwable $e) {
            return false;
        }
    }

    /* ------------------------------------------------------------------
     | আমার মন্তব্য
     * ------------------------------------------------------------------ */

    public static function myComments($userId, $email, $limit = 50)
    {
        $userId = (int)$userId;
        if ($userId <= 0) return [];
        self::ensureTables();
        try {
            $db = \Config\Database::pdoConnect();
            $sql = "SELECT c.id, c.post_id, c.comment, c.status, c.created_at, p.title, p.slug
                    FROM comments c LEFT JOIN posts p ON p.id = c.post_id
                    WHERE c.user_id = ?";
            $params = [$userId];
            if ($email !== '') { $sql .= " OR c.email = ?"; $params[] = $email; }
            $sql .= " ORDER BY c.created_at DESC, c.id DESC LIMIT " . (int)$limit;
            $st = $db->prepare($sql);
            $st->execute($params);
            return $st->fetchAll(\PDO::FETCH_ASSOC);
        } catch (\Throwable $e) {
            return [];
        }
    }

    public static function commentCount($userId, $email)
    {
        return count(self::myComments($userId, $email, 200));
    }
}
