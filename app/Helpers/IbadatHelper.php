<?php
namespace App\Helpers;

/**
 * ইবাদত ট্র্যাকিং — দৈনিক নামাজ, রোজা ও জিকির (তাসবিহ)।
 *
 * Tables (created lazily):
 *   user_prayer_log  – one row per user per day, 5 waqt flags
 *   user_fast_log    – one row per user per day, status fasted|missed|excused
 *   user_dhikr_log   – one row per user per day per phrase, running count
 *
 * সব তারিখ Asia/Dhaka ধরে হিসাব হয়, কারণ সাইটের ডিফল্ট টাইমজোন UTC।
 */
class IbadatHelper
{
    const TZ = 'Asia/Dhaka';

    const PRAYERS = [
        'fajr'    => 'ফজর',
        'dhuhr'   => 'যোহর',
        'asr'     => 'আসর',
        'maghrib' => 'মাগরিব',
        'isha'    => 'এশা',
    ];

    const DHIKR = [
        'subhanallah'  => 'সুবহানাল্লাহ',
        'alhamdulillah'=> 'আলহামদুলিল্লাহ',
        'allahuakbar'  => 'আল্লাহু আকবার',
        'lailahaillallah' => 'লা ইলাহা ইল্লাল্লাহ',
        'astaghfirullah'  => 'আস্তাগফিরুল্লাহ',
        'darood'          => 'দরুদ শরিফ',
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
                CREATE TABLE IF NOT EXISTS `user_prayer_log` (
                    `id` INT AUTO_INCREMENT PRIMARY KEY,
                    `user_id` INT NOT NULL,
                    `log_date` DATE NOT NULL,
                    `fajr` TINYINT(1) NOT NULL DEFAULT 0,
                    `dhuhr` TINYINT(1) NOT NULL DEFAULT 0,
                    `asr` TINYINT(1) NOT NULL DEFAULT 0,
                    `maghrib` TINYINT(1) NOT NULL DEFAULT 0,
                    `isha` TINYINT(1) NOT NULL DEFAULT 0,
                    `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
                    UNIQUE KEY `uq_upl_user_date` (`user_id`, `log_date`)
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
            ");
            $db->exec("
                CREATE TABLE IF NOT EXISTS `user_fast_log` (
                    `id` INT AUTO_INCREMENT PRIMARY KEY,
                    `user_id` INT NOT NULL,
                    `log_date` DATE NOT NULL,
                    `status` VARCHAR(16) NOT NULL DEFAULT 'fasted',
                    `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
                    UNIQUE KEY `uq_ufl_user_date` (`user_id`, `log_date`)
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
            ");
            $db->exec("
                CREATE TABLE IF NOT EXISTS `user_dhikr_log` (
                    `id` INT AUTO_INCREMENT PRIMARY KEY,
                    `user_id` INT NOT NULL,
                    `log_date` DATE NOT NULL,
                    `phrase` VARCHAR(60) NOT NULL DEFAULT 'subhanallah',
                    `count` INT NOT NULL DEFAULT 0,
                    `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
                    UNIQUE KEY `uq_udl_user_date_phrase` (`user_id`, `log_date`, `phrase`)
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
            ");
            $db->exec("
                CREATE TABLE IF NOT EXISTS `user_ibadat_settings` (
                    `user_id` INT NOT NULL PRIMARY KEY,
                    `started_on` DATE NULL,
                    `tracking_enabled` TINYINT(1) NOT NULL DEFAULT 0,
                    `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
            ");
            // পুরোনো ইনস্টলেশনে কলামটি না থাকলে যোগ করা হয়
            try {
                $col = $db->query("SHOW COLUMNS FROM `user_ibadat_settings` LIKE 'tracking_enabled'")->fetch();
                if (!$col) {
                    $db->exec("ALTER TABLE `user_ibadat_settings` ADD COLUMN `tracking_enabled` TINYINT(1) NOT NULL DEFAULT 0 AFTER `started_on`");
                }
            } catch (\Throwable $e2) {
                // কলাম আগে থেকেই থাকলে কিছু করার নেই
            }
        } catch (\Throwable $e) {
            error_log('IbadatHelper::ensureTables error: ' . $e->getMessage());
        }
    }

    /* ------------------------------------------------------------------
     | Helpers
     * ------------------------------------------------------------------ */

    public static function today()
    {
        $d = new \DateTime('now', new \DateTimeZone(self::TZ));
        return $d->format('Y-m-d');
    }

    public static function nowStamp()
    {
        $d = new \DateTime('now', new \DateTimeZone(self::TZ));
        return $d->format('Y-m-d H:i:s');
    }

    public static function normalizeDate($date)
    {
        $date = trim((string)$date);
        if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $date)) return self::today();
        $ts = strtotime($date . ' 00:00:00');
        if ($ts === false) return self::today();
        // Never allow a future date
        if ($date > self::today()) return self::today();
        return $date;
    }

    /** বাংলা তারিখ, যেমন "১৩ ডিসেম্বর ২০২৬" */
    public static function bnDate($date)
    {
        $ts = strtotime($date . ' 00:00:00');
        if ($ts === false) return $date;
        $months = [1=>'জানুয়ারি',2=>'ফেব্রুয়ারি',3=>'মার্চ',4=>'এপ্রিল',5=>'মে',6=>'জুন',
                   7=>'জুলাই',8=>'আগস্ট',9=>'সেপ্টেম্বর',10=>'অক্টোবর',11=>'নভেম্বর',12=>'ডিসেম্বর'];
        $days = ['Sunday'=>'রবিবার','Monday'=>'সোমবার','Tuesday'=>'মঙ্গলবার','Wednesday'=>'বুধবার',
                 'Thursday'=>'বৃহস্পতিবার','Friday'=>'শুক্রবার','Saturday'=>'শনিবার'];
        return $days[date('l', $ts)] . ', ' . self::bnNumber((int)date('j', $ts)) . ' ' . $months[(int)date('n', $ts)] . ' ' . self::bnNumber((int)date('Y', $ts));
    }

    public static function bnNumber($n)
    {
        $map = ['0'=>'০','1'=>'১','2'=>'২','3'=>'৩','4'=>'৪','5'=>'৫','6'=>'৬','7'=>'৭','8'=>'৮','9'=>'৯'];
        return strtr((string)$n, $map);
    }

    /* ------------------------------------------------------------------
     | হিজরি (আরবি) ক্যালেন্ডার — Kuwaiti algorithm, কোনো API ছাড়াই
     * ------------------------------------------------------------------ */

    const HIJRI_MONTHS = [
        1  => 'মুহাররম',
        2  => 'সফর',
        3  => 'রবিউল আউয়াল',
        4  => 'রবিউস সানি',
        5  => 'জমাদিউল আউয়াল',
        6  => 'জমাদিউস সানি',
        7  => 'রজব',
        8  => 'শাবান',
        9  => 'রমজান',
        10 => 'শাওয়াল',
        11 => 'জিলকদ',
        12 => 'জিলহজ',
    ];

    const HIJRI_MONTHS_AR = [
        1  => 'مُحَرَّم',
        2  => 'صَفَر',
        3  => 'رَبِيع الأَوَّل',
        4  => 'رَبِيع الثَّانِي',
        5  => 'جُمَادَى الأُولَى',
        6  => 'جُمَادَى الآخِرَة',
        7  => 'رَجَب',
        8  => 'شَعْبَان',
        9  => 'رَمَضَان',
        10 => 'شَوَّال',
        11 => 'ذُو القَعْدَة',
        12 => 'ذُو الحِجَّة',
    ];

    const HIJRI_WEEKDAYS = ['শনি', 'রবি', 'সোম', 'মঙ্গল', 'বুধ', 'বৃহস্পতি', 'শুক্র'];

    /** Gregorian (Y,m,d) → Julian Day Number */
    public static function gregorianToJD($y, $m, $d)
    {
        if ($m < 3) { $y -= 1; $m += 12; }
        $a = (int)floor($y / 100);
        $b = 2 - $a + (int)floor($a / 4);
        return (int)floor(365.25 * ($y + 4716)) + (int)floor(30.6001 * ($m + 1)) + $d + $b - 1524;
    }

    /** Julian Day Number → [hijri year, month, day] (Kuwaiti algorithm) */
    public static function jdToHijri($jd)
    {
        $l0 = (int)$jd - 1948440 + 10632;
        $n  = (int)floor(($l0 - 1) / 10631);
        $l  = $l0 - 10631 * $n + 354;
        $j  = ((int)floor((10985 - $l) / 5316)) * ((int)floor((50 * $l) / 17719))
            + ((int)floor($l / 5670)) * ((int)floor((43 * $l) / 15238));
        $l  = $l - ((int)floor((30 - $j) / 15)) * ((int)floor((17719 * $j) / 50))
            - ((int)floor($j / 16)) * ((int)floor((15238 * $j) / 43)) + 29;
        $m  = (int)floor((24 * $l) / 709);
        $d  = $l - (int)floor((709 * $m) / 24);
        $y  = 30 * $n + $j - 30;
        return [(int)$y, (int)$m, (int)$d];
    }

    /** [hijri y,m,d] → Julian Day Number */
    public static function hijriToJD($y, $m, $d)
    {
        return (int)floor((11 * $y + 3) / 30) + 354 * $y + 30 * $m
            - (int)floor(($m - 1) / 2) + $d + 1948440 - 385;
    }

    /** Julian Day Number → Gregorian 'Y-m-d' */
    public static function jdToGregorian($jd)
    {
        $jd = (int)$jd;
        $l  = $jd + 68569;
        $n  = (int)floor((4 * $l) / 146097);
        $l  = $l - (int)floor((146097 * $n + 3) / 4);
        $i  = (int)floor((4000 * ($l + 1)) / 1461001);
        $l  = $l - (int)floor((1461 * $i) / 4) + 31;
        $j  = (int)floor((80 * $l) / 2447);
        $d  = $l - (int)floor((2447 * $j) / 80);
        $l  = (int)floor($j / 11);
        $m  = $j + 2 - 12 * $l;
        $y  = 100 * ($n - 49) + $i + $l;
        return sprintf('%04d-%02d-%02d', $y, $m, $d);
    }

    /** Today's hijri date as [y, m, d]. */
    public static function hijriToday()
    {
        $g = explode('-', self::today());
        return self::jdToHijri(self::gregorianToJD((int)$g[0], (int)$g[1], (int)$g[2]) + self::hijriOffset());
    }

    /**
     * Day difference between the tabular (Kuwaiti) calendar and the official
     * Umm al-Qura calendar used by the prayer-times API. Read once per day from
     * the cached prayer payload and stored, so the calendar matches the API.
     */
    public static function hijriOffset()
    {
        static $offset = null;
        if ($offset !== null) return $offset;

        $today = self::today();
        $file  = self::cacheDir() . 'hijri_offset.json';
        if (is_file($file)) {
            $c = json_decode((string)@file_get_contents($file), true);
            if (is_array($c) && ($c['date'] ?? '') === $today && isset($c['offset'])) {
                return $offset = (int)$c['offset'];
            }
        }

        $offset = 0;
        try {
            $g = explode('-', $today);
            $local = self::jdToHijri(self::gregorianToJD((int)$g[0], (int)$g[1], (int)$g[2]));

            $files = glob(self::cacheDir() . 'prayer_*.json') ?: [];
            foreach ($files as $f) {
                $c = json_decode((string)@file_get_contents($f), true);
                if (!is_array($c)) continue;
                if (($c['date_iso'] ?? '') !== $today) continue;
                $ay = (int)($c['hijri_year'] ?? 0);
                $am = (int)($c['hijri_month'] ?? 0);
                $ad = (int)($c['hijri_day'] ?? 0);
                if ($ay > 0 && $am > 0 && $ad > 0) {
                    $offset = self::hijriToJD($ay, $am, $ad) - self::hijriToJD($local[0], $local[1], $local[2]);
                    break;
                }
            }
        } catch (\Throwable $e) {
            $offset = 0;
        }

        if ($offset < -3 || $offset > 3) $offset = 0;
        try {
            @file_put_contents($file, json_encode(['date' => $today, 'offset' => $offset]));
        } catch (\Throwable $e) {}

        return $offset;
    }

    private static function cacheDir()
    {
        $dir = WRITEPATH . 'cache' . DIRECTORY_SEPARATOR;
        if (!is_dir($dir)) { @mkdir($dir, 0777, true); }
        return $dir;
    }

    /** Gregorian 'Y-m-d' → [hijri y,m,d], honouring the API offset. */
    public static function hijriFromGregorian($ymd)
    {
        $g = explode('-', (string)$ymd);
        if (count($g) !== 3) { $g = explode('-', self::today()); }
        return self::jdToHijri(self::gregorianToJD((int)$g[0], (int)$g[1], (int)$g[2]) + self::hijriOffset());
    }

    /** [hijri y,m,d] → Gregorian 'Y-m-d', honouring the API offset. */
    public static function gregorianFromHijri($hy, $hm, $hd)
    {
        return self::jdToGregorian(self::hijriToJD((int)$hy, (int)$hm, (int)$hd) - self::hijriOffset());
    }

    /** Days in a hijri month (29 or 30). */
    public static function hijriMonthDays($hy, $hm)
    {
        $start = self::hijriToJD($hy, $hm, 1);
        if ($hm === 12) { $next = self::hijriToJD($hy + 1, 1, 1); }
        else            { $next = self::hijriToJD($hy, $hm + 1, 1); }
        return max(29, min(30, $next - $start));
    }

    /** Bengali label for a hijri date, e.g. "৪ রজব ১৪৪৮". */
    public static function bnHijri($hy, $hm, $hd)
    {
        $name = self::HIJRI_MONTHS[$hm] ?? '';
        return self::bnNumber($hd) . ' ' . $name . ' ' . self::bnNumber($hy) . ' হিজরি';
    }

    /**
     * A full hijri month grid, ready for the calendar UI.
     * Each day: hijri d/m/y, gregorian date, weekday index (0=Sat), is_today,
     * plus any recommended fast for that day.
     */
    public static function hijriMonth($hy = null, $hm = null)
    {
        if ($hy === null || $hm === null) {
            [$hy, $hm] = self::hijriToday();
        }
        $hy = (int)$hy;
        $hm = (int)$hm;
        if ($hm < 1 || $hm > 12) $hm = 1;
        if ($hy < 1300 || $hy > 1600) $hy = self::hijriToday()[0];

        $todayG = self::today();
        $startG = self::gregorianFromHijri($hy, $hm, 1);
        $startJd = self::gregorianToJD((int)substr($startG, 0, 4), (int)substr($startG, 5, 2), (int)substr($startG, 8, 2));
        $days = self::hijriMonthDays($hy, $hm);

        $cells = [];
        $leading = (int)date('w', strtotime($startG . ' 00:00:00'));
        // Convert Sunday-first (0=Sun) to Saturday-first (0=Sat) for the header row.
        $leading = ($leading + 1) % 7;

        for ($i = 0; $i < $leading; $i++) {
            $cells[] = ['empty' => true];
        }
        for ($d = 1; $d <= $days; $d++) {
            $g = self::jdToGregorian($startJd + $d - 1);
            $dowSun = (int)date('w', strtotime($g . ' 00:00:00')); // 0=Sun
            $cells[] = [
                'empty'    => false,
                'day'      => $d,
                'day_bn'   => self::bnNumber($d),
                'greg'     => $g,
                'greg_day' => (int)substr($g, 8, 2),
                'dow'      => $dowSun,
                'is_today' => $g === $todayG,
                'fast'     => self::recommendedFast($hy, $hm, $d, $dowSun),
                'past'     => $g < $todayG,
            ];
        }

        return [
            'year'       => $hy,
            'month'      => $hm,
            'month_name' => self::HIJRI_MONTHS[$hm] ?? '',
            'month_ar'   => self::HIJRI_MONTHS_AR[$hm] ?? '',
            'year_bn'    => self::bnNumber($hy),
            'days'       => $days,
            'cells'      => $cells,
            'prev'       => $hm === 1 ? ['y' => $hy - 1, 'm' => 12] : ['y' => $hy, 'm' => $hm - 1],
            'next'       => $hm === 12 ? ['y' => $hy + 1, 'm' => 1] : ['y' => $hy, 'm' => $hm + 1],
            'start_greg' => $startG,
            'end_greg'   => self::jdToGregorian($startJd + $days - 1),
        ];
    }

    /**
     * Which fasts are recommended on a given hijri day.
     * @return array{type:string,label:string,color:string}|null
     */
    public static function recommendedFast($hy, $hm, $hd, $dowSun)
    {
        if ($hm === 9) {
            return ['type' => 'ramadan', 'label' => 'রমজান', 'color' => '#15803d'];
        }
        if ($hm === 10 && $hd === 1) {
            return ['type' => 'eid', 'label' => 'ঈদুল ফিতর', 'color' => '#b45309'];
        }
        if ($hm === 12 && $hd === 10) {
            return ['type' => 'eid', 'label' => 'ঈদুল আজহা', 'color' => '#b45309'];
        }
        if ($hm === 12 && $hd === 9) {
            return ['type' => 'arafah', 'label' => 'আরাফাহ', 'color' => '#7c3aed'];
        }
        if ($hm === 1 && $hd === 10) {
            return ['type' => 'ashura', 'label' => 'আশুরা', 'color' => '#0891b2'];
        }
        if ($hm === 1 && $hd === 9) {
            return ['type' => 'tasua', 'label' => 'তাসুআ', 'color' => '#0891b2'];
        }
        // Ayyam al-Bid: 13, 14, 15 of every hijri month
        if (in_array($hd, [13, 14, 15], true)) {
            return ['type' => 'bidh', 'label' => 'আইয়ামে বীজ', 'color' => '#0f766e'];
        }
        // Mondays (1) and Thursdays (4) in the Sunday-first week
        if ($dowSun === 1 || $dowSun === 4) {
            return ['type' => 'sunnah', 'label' => 'সুন্নত', 'color' => '#64748b'];
        }
        return null;
    }

    /** Compact hijri summary for the dashboard widget. */
    public static function hijriSummary()
    {
        [$hy, $hm, $hd] = self::hijriToday();
        $cal = self::hijriMonth($hy, $hm);
        return [
            'year'       => $hy,
            'month'      => $hm,
            'day'        => $hd,
            'month_name' => $cal['month_name'],
            'month_ar'   => $cal['month_ar'],
            'label'      => self::bnHijri($hy, $hm, $hd),
            'day_bn'     => self::bnNumber($hd),
            'year_bn'    => self::bnNumber($hy),
            'month_bn'   => $cal['month_name'],
            'is_ramadan' => $hm === 9,
            'month_days' => $cal['days'],
            'days_left'  => max(0, $cal['days'] - $hd),
            'today_fast' => self::recommendedFast($hy, $hm, $hd, (int)date('w', strtotime(self::today() . ' 00:00:00'))),
        ];
    }

    /* ------------------------------------------------------------------
     | Prayer
     * ------------------------------------------------------------------ */

    /** @return array<string,int> waqt => 0|1 */
    public static function dayPrayers($userId, $date = null)
    {
        $date = $date ? self::normalizeDate($date) : self::today();
        $out  = array_fill_keys(array_keys(self::PRAYERS), 0);
        $userId = (int)$userId;
        if ($userId <= 0) return $out;
        self::ensureTables();
        try {
            $db = \Config\Database::pdoConnect();
            $st = $db->prepare("SELECT fajr, dhuhr, asr, maghrib, isha FROM user_prayer_log WHERE user_id = ? AND log_date = ? LIMIT 1");
            $st->execute([$userId, $date]);
            $row = $st->fetch(\PDO::FETCH_ASSOC);
            if ($row) {
                foreach ($out as $k => $v) { $out[$k] = (int)($row[$k] ?? 0); }
            }
        } catch (\Throwable $e) {
            error_log('IbadatHelper::dayPrayers error: ' . $e->getMessage());
        }
        return $out;
    }

    public static function setPrayer($userId, $date, $waqt, $done)
    {
        $userId = (int)$userId;
        $date   = self::normalizeDate($date);
        if ($userId <= 0 || !array_key_exists($waqt, self::PRAYERS)) return false;
        self::ensureTables();
        try {
            $db = \Config\Database::pdoConnect();
            $st = $db->prepare("INSERT INTO user_prayer_log (user_id, log_date, {$waqt}) VALUES (?, ?, ?)
                                ON DUPLICATE KEY UPDATE {$waqt} = VALUES({$waqt})");
            $st->execute([$userId, $date, $done ? 1 : 0]);
            return true;
        } catch (\Throwable $e) {
            error_log('IbadatHelper::setPrayer error: ' . $e->getMessage());
            return false;
        }
    }

    /* ------------------------------------------------------------------
     | Fasting
     * ------------------------------------------------------------------ */

    public static function dayFast($userId, $date = null)
    {
        $date = $date ? self::normalizeDate($date) : self::today();
        $userId = (int)$userId;
        if ($userId <= 0) return '';
        self::ensureTables();
        try {
            $db = \Config\Database::pdoConnect();
            $st = $db->prepare("SELECT status FROM user_fast_log WHERE user_id = ? AND log_date = ? LIMIT 1");
            $st->execute([$userId, $date]);
            return (string)($st->fetchColumn() ?: '');
        } catch (\Throwable $e) {
            return '';
        }
    }

    public static function setFast($userId, $date, $status)
    {
        $userId = (int)$userId;
        $date   = self::normalizeDate($date);
        if ($userId <= 0) return false;
        if (!in_array($status, ['fasted', 'missed', 'excused'], true)) return false;
        self::ensureTables();
        try {
            $db = \Config\Database::pdoConnect();
            $st = $db->prepare("INSERT INTO user_fast_log (user_id, log_date, status) VALUES (?, ?, ?)
                                ON DUPLICATE KEY UPDATE status = VALUES(status)");
            $st->execute([$userId, $date, $status]);
            return true;
        } catch (\Throwable $e) {
            error_log('IbadatHelper::setFast error: ' . $e->getMessage());
            return false;
        }
    }

    /* ------------------------------------------------------------------
     | Dhikr
     * ------------------------------------------------------------------ */

    /** @return array{by_phrase:array<string,int>, total:int} */
    public static function dayDhikr($userId, $date = null)
    {
        $date = $date ? self::normalizeDate($date) : self::today();
        $userId = (int)$userId;
        $by = array_fill_keys(array_keys(self::DHIKR), 0);
        if ($userId <= 0) return ['by_phrase' => $by, 'total' => 0];
        self::ensureTables();
        try {
            $db = \Config\Database::pdoConnect();
            $st = $db->prepare("SELECT phrase, count FROM user_dhikr_log WHERE user_id = ? AND log_date = ?");
            $st->execute([$userId, $date]);
            foreach ($st->fetchAll(\PDO::FETCH_ASSOC) as $r) {
                $p = (string)$r['phrase'];
                if (!isset($by[$p])) $by[$p] = 0;
                $by[$p] = (int)$r['count'];
            }
        } catch (\Throwable $e) {
            error_log('IbadatHelper::dayDhikr error: ' . $e->getMessage());
        }
        return ['by_phrase' => $by, 'total' => array_sum($by)];
    }

    /** Increment a dhikr counter. Returns the new count for that phrase today. */
    public static function addDhikr($userId, $phrase, $delta = 1)
    {
        $userId = (int)$userId;
        $delta  = (int)$delta;
        if ($userId <= 0) return 0;
        if (!array_key_exists($phrase, self::DHIKR)) return 0;
        if ($delta < 1) $delta = 1;
        if ($delta > 1000) $delta = 1000;
        $date = self::today();
        self::ensureTables();
        try {
            $db = \Config\Database::pdoConnect();
            $st = $db->prepare("INSERT INTO user_dhikr_log (user_id, log_date, phrase, count) VALUES (?, ?, ?, ?)
                                ON DUPLICATE KEY UPDATE count = count + VALUES(count)");
            $st->execute([$userId, $date, $phrase, $delta]);
            $q = $db->prepare("SELECT count FROM user_dhikr_log WHERE user_id = ? AND log_date = ? AND phrase = ? LIMIT 1");
            $q->execute([$userId, $date, $phrase]);
            return (int)$q->fetchColumn();
        } catch (\Throwable $e) {
            error_log('IbadatHelper::addDhikr error: ' . $e->getMessage());
            return 0;
        }
    }

    public static function resetDhikr($userId, $phrase)
    {
        $userId = (int)$userId;
        if ($userId <= 0 || !array_key_exists($phrase, self::DHIKR)) return false;
        self::ensureTables();
        try {
            $db = \Config\Database::pdoConnect();
            $st = $db->prepare("DELETE FROM user_dhikr_log WHERE user_id = ? AND log_date = ? AND phrase = ?");
            $st->execute([$userId, self::today(), $phrase]);
            return true;
        } catch (\Throwable $e) {
            return false;
        }
    }

    /* ------------------------------------------------------------------
     | Tracking start date (custom)
     * ------------------------------------------------------------------ */

    /** User-chosen tracking start date (Y-m-d) or null when not set. */
    public static function trackingStart($userId)
    {
        $userId = (int)$userId;
        if ($userId <= 0) return null;
        self::ensureTables();
        try {
            $db = \Config\Database::pdoConnect();
            $st = $db->prepare("SELECT started_on FROM user_ibadat_settings WHERE user_id = ? LIMIT 1");
            $st->execute([$userId]);
            $d = $st->fetchColumn();
            return ($d && $d !== '0000-00-00') ? (string)$d : null;
        } catch (\Throwable $e) {
            return null;
        }
    }

    /** ট্র্যাকিং চালু আছে কি না (নতুন অ্যাকাউন্টে ডিফল্ট: বন্ধ)। */
    public static function trackingEnabled($userId)
    {
        $userId = (int)$userId;
        if ($userId <= 0) return false;
        self::ensureTables();
        try {
            $db = \Config\Database::pdoConnect();
            $st = $db->prepare("SELECT tracking_enabled FROM user_ibadat_settings WHERE user_id = ? LIMIT 1");
            $st->execute([$userId]);
            $v = $st->fetchColumn();
            if ($v === false || $v === null) return false;
            return (int)$v === 1;
        } catch (\Throwable $e) {
            return false;
        }
    }

    /** ট্র্যাকিং চালু / বন্ধ করা। */
    public static function setTrackingEnabled($userId, $enabled)
    {
        $userId = (int)$userId;
        if ($userId <= 0) return false;
        self::ensureTables();
        try {
            $db = \Config\Database::pdoConnect();
            $st = $db->prepare("INSERT INTO user_ibadat_settings (user_id, tracking_enabled) VALUES (?, ?)
                                ON DUPLICATE KEY UPDATE tracking_enabled = VALUES(tracking_enabled)");
            return (bool)$st->execute([$userId, $enabled ? 1 : 0]);
        } catch (\Throwable $e) {
            return false;
        }
    }

    /** Save the user-chosen start date. Pass null/'' to clear it. */
    public static function setTrackingStart($userId, $date)
    {
        $userId = (int)$userId;
        if ($userId <= 0) return false;
        $date = trim((string)$date);
        $val  = $date === '' ? null : self::normalizeDate($date);
        if ($date !== '' && !preg_match('/^\d{4}-\d{2}-\d{2}$/', (string)$val)) return false;
        self::ensureTables();
        try {
            $db = \Config\Database::pdoConnect();
            $st = $db->prepare("INSERT INTO user_ibadat_settings (user_id, started_on) VALUES (?, ?)
                                ON DUPLICATE KEY UPDATE started_on = VALUES(started_on)");
            return (bool)$st->execute([$userId, $val]);
        } catch (\Throwable $e) {
            return false;
        }
    }

    /* ------------------------------------------------------------------
     | Reports
     * ------------------------------------------------------------------ */

    /** First day the user ever logged anything (or today). */
    public static function firstActivityDate($userId)
    {
        $userId = (int)$userId;
        if ($userId <= 0) return self::today();
        self::ensureTables();
        $first = self::today();
        try {
            $db = \Config\Database::pdoConnect();
            $sql = "SELECT MIN(d) FROM (
                        SELECT MIN(log_date) AS d FROM user_prayer_log WHERE user_id = ?
                        UNION ALL SELECT MIN(log_date) FROM user_fast_log WHERE user_id = ?
                        UNION ALL SELECT MIN(log_date) FROM user_dhikr_log WHERE user_id = ?
                    ) t";
            $st = $db->prepare($sql);
            $st->execute([$userId, $userId, $userId]);
            $d = $st->fetchColumn();
            if ($d) { $first = (string)$d; }
        } catch (\Throwable $e) {
            // keep today
        }
        $custom = self::trackingStart($userId);
        if ($custom && $custom > $first) { $first = $custom; }
        return $first;
    }

    /**
     * Aggregate prayer / fast / dhikr between two dates (inclusive).
     */
    public static function reportRange($userId, $start, $end)
    {
        $userId = (int)$userId;
        $start  = self::normalizeDate($start);
        $end    = self::normalizeDate($end);
        if ($start > $end) { $tmp = $start; $start = $end; $end = $tmp; }

        $startTs = strtotime($start . ' 00:00:00');
        $endTs   = strtotime($end . ' 00:00:00');
        $days    = max(1, (int)round(($endTs - $startTs) / 86400) + 1);

        $byWaqt = array_fill_keys(array_keys(self::PRAYERS), 0);
        $missedDates = [];
        $fastCounts = ['fasted' => 0, 'missed' => 0, 'excused' => 0];
        $fastMissedDates = [];
        $dhikrTotal = 0;
        $dhikrByPhrase = array_fill_keys(array_keys(self::DHIKR), 0);
        $dhikrDays = [];

        if ($userId <= 0) {
            return [
                'start' => $start, 'end' => $end, 'days' => $days,
                'prayer' => ['done' => 0, 'expected' => $days * 5, 'missed' => $days * 5, 'pct' => 0, 'by_waqt' => $byWaqt, 'missed_dates' => []],
                'fast'   => ['fasted' => 0, 'missed' => 0, 'excused' => 0, 'expected' => $days, 'pct' => 0, 'missed_dates' => []],
                'dhikr'  => ['total' => 0, 'by_phrase' => $dhikrByPhrase, 'days' => 0],
            ];
        }

        self::ensureTables();
        try {
            $db = \Config\Database::pdoConnect();

            $st = $db->prepare("SELECT log_date, fajr, dhuhr, asr, maghrib, isha FROM user_prayer_log
                                WHERE user_id = ? AND log_date BETWEEN ? AND ?");
            $st->execute([$userId, $start, $end]);
            $prayerRows = [];
            foreach ($st->fetchAll(\PDO::FETCH_ASSOC) as $r) {
                $prayerRows[(string)$r['log_date']] = $r;
                foreach ($byWaqt as $k => $v) { $byWaqt[$k] += (int)($r[$k] ?? 0); }
            }

            // Walk each day and note the missing waqt
            for ($ts = $startTs; $ts <= $endTs; $ts += 86400) {
                $d = date('Y-m-d', $ts);
                $row = $prayerRows[$d] ?? null;
                $missing = [];
                foreach (array_keys(self::PRAYERS) as $k) {
                    if (!$row || (int)($row[$k] ?? 0) !== 1) $missing[] = self::PRAYERS[$k];
                }
                if (!empty($missing)) {
                    $missedDates[] = ['date' => $d, 'label' => self::bnDate($d), 'missing' => $missing];
                }
            }

            $st = $db->prepare("SELECT log_date, status FROM user_fast_log WHERE user_id = ? AND log_date BETWEEN ? AND ?");
            $st->execute([$userId, $start, $end]);
            $fastRows = [];
            foreach ($st->fetchAll(\PDO::FETCH_ASSOC) as $r) {
                $fastRows[(string)$r['log_date']] = (string)$r['status'];
                $s = (string)$r['status'];
                if (isset($fastCounts[$s])) $fastCounts[$s]++;
            }
            for ($ts = $startTs; $ts <= $endTs; $ts += 86400) {
                $d = date('Y-m-d', $ts);
                if (($fastRows[$d] ?? '') !== 'fasted') {
                    $fastMissedDates[] = ['date' => $d, 'label' => self::bnDate($d), 'status' => $fastRows[$d] ?? ''];
                }
            }

            $st = $db->prepare("SELECT log_date, phrase, count FROM user_dhikr_log WHERE user_id = ? AND log_date BETWEEN ? AND ?");
            $st->execute([$userId, $start, $end]);
            foreach ($st->fetchAll(\PDO::FETCH_ASSOC) as $r) {
                $c = (int)$r['count'];
                $dhikrTotal += $c;
                $p = (string)$r['phrase'];
                if (!isset($dhikrByPhrase[$p])) $dhikrByPhrase[$p] = 0;
                $dhikrByPhrase[$p] += $c;
                $dhikrDays[(string)$r['log_date']] = true;
            }
        } catch (\Throwable $e) {
            error_log('IbadatHelper::reportRange error: ' . $e->getMessage());
        }

        $prayerDone     = array_sum($byWaqt);
        $prayerExpected = $days * 5;
        $prayerMissed   = max(0, $prayerExpected - $prayerDone);

        return [
            'start'  => $start,
            'end'    => $end,
            'days'   => $days,
            'prayer' => [
                'done'         => $prayerDone,
                'expected'     => $prayerExpected,
                'missed'       => $prayerMissed,
                'pct'          => $prayerExpected > 0 ? (int)round(($prayerDone / $prayerExpected) * 100) : 0,
                'by_waqt'      => $byWaqt,
                'missed_dates' => $missedDates,
            ],
            'fast'   => [
                'fasted'       => $fastCounts['fasted'],
                'missed'       => $fastCounts['missed'],
                'excused'      => $fastCounts['excused'],
                'expected'     => $days,
                'pct'          => $days > 0 ? (int)round(($fastCounts['fasted'] / $days) * 100) : 0,
                'missed_dates' => $fastMissedDates,
            ],
            'dhikr'  => [
                'total'     => $dhikrTotal,
                'by_phrase' => $dhikrByPhrase,
                'days'      => count($dhikrDays),
            ],
        ];
    }

    /** Weekly / monthly / yearly bundles for the dashboard section. */
    public static function allReports($userId)
    {
        $today = self::today();
        $first = self::firstActivityDate($userId);

        $weekStart = date('Y-m-d', strtotime($today . ' -6 days'));
        $monthStart = date('Y-m-01', strtotime($today));
        $yearStart  = date('Y-01-01', strtotime($today));

        if ($weekStart < $first)  $weekStart  = $first;
        if ($monthStart < $first) $monthStart = $first;
        if ($yearStart < $first)  $yearStart  = $first;

        return [
            'weekly'  => self::reportRange($userId, $weekStart, $today),
            'monthly' => self::reportRange($userId, $monthStart, $today),
            'yearly'  => self::reportRange($userId, $yearStart, $today),
        ];
    }
}
