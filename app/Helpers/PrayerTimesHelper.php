<?php
namespace App\Helpers;

/**
 * Prayer time provider.
 *
 * Pulls today's times from the Aladhan public API (https://aladhan.com/prayer-times-api)
 * and caches the result on disk for the rest of the day. When the API is
 * unreachable the last cached copy — or the manually stored row in the
 * `prayer_times` table — is used so the dashboard widget never goes blank.
 */
class PrayerTimesHelper
{
    const TZ = 'Asia/Dhaka';

    /** Names used in the widget, in display order. */
    const LABELS = [
        'imsak'   => 'সেহরি',
        'fajr'    => 'ফজর',
        'sunrise' => 'সূর্যোদয়',
        'dhuhr'   => 'যোহর',
        'asr'     => 'আসর',
        'sunset'  => 'সূর্যাস্ত',
        'maghrib' => 'মাগরিব (ইফতার)',
        'isha'    => 'এশা',
    ];

    public static function settings($siteSettings = [])
    {
        return [
            'city'    => trim((string)($siteSettings['prayer_city'] ?? '')) ?: 'Dhaka',
            'country' => trim((string)($siteSettings['prayer_country'] ?? '')) ?: 'Bangladesh',
            'method'  => trim((string)($siteSettings['prayer_method'] ?? '')) ?: '1',
        ];
    }

    private static function cacheDir()
    {
        $dir = rtrim(WRITEPATH, '/\\') . DIRECTORY_SEPARATOR . 'cache';
        if (!is_dir($dir)) {
            @mkdir($dir, 0775, true);
        }
        return $dir . DIRECTORY_SEPARATOR;
    }

    private static function cacheFile($conf, $date)
    {
        return self::cacheDir() . 'prayer_' . md5($conf['city'] . '|' . $conf['country'] . '|' . $conf['method'] . '|' . $date) . '.json';
    }

    /**
     * Today's prayer data.
     *
     * @return array{fajr:string,sunrise:string,dhuhr:string,asr:string,maghrib:string,isha:string,
     *               imsak:string,sunset:string,city:string,country:string,date:string,hijri:string,
     *               timezone:string,source:string,updated_at:string,times:array}
     */
    public static function today($siteSettings = [], $forceRefresh = false)
    {
        $tz   = new \DateTimeZone(self::TZ);
        $now  = new \DateTime('now', $tz);
        $date = $now->format('d-m-Y');
        $conf = self::settings($siteSettings);
        $file = self::cacheFile($conf, $date);

        if (!$forceRefresh && is_file($file)) {
            $cached = json_decode((string)@file_get_contents($file), true);
            if (is_array($cached) && !empty($cached['times'])) {
                $cached['source'] = 'cache';
                return $cached;
            }
        }

        $url = sprintf(
            'https://api.aladhan.com/v1/timingsByCity/%s?city=%s&country=%s&method=%s',
            rawurlencode($date),
            rawurlencode($conf['city']),
            rawurlencode($conf['country']),
            rawurlencode($conf['method'])
        );

        $json = self::httpGet($url);
        $data = $json !== '' ? json_decode($json, true) : null;

        if (is_array($data) && !empty($data['data']['timings'])) {
            $t = $data['data']['timings'];
            $clean = function ($v) {
                $v = trim((string)$v);
                // API may return "05:11 (BST)" – keep the clock part only.
                return preg_match('/^\d{1,2}:\d{2}/', $v, $m) ? $m[0] : $v;
            };
            $times = [
                'imsak'   => $clean($t['Imsak'] ?? ''),
                'fajr'    => $clean($t['Fajr'] ?? ''),
                'sunrise' => $clean($t['Sunrise'] ?? ''),
                'dhuhr'   => $clean($t['Dhuhr'] ?? ''),
                'asr'     => $clean($t['Asr'] ?? ''),
                'sunset'  => $clean($t['Sunset'] ?? ''),
                'maghrib' => $clean($t['Maghrib'] ?? ''),
                'isha'    => $clean($t['Isha'] ?? ''),
            ];
            $hijri = '';
            $hijriDay = 0;
            $hijriMonth = 0;
            $hijriYear = 0;
            if (!empty($data['data']['date']['hijri'])) {
                $h = $data['data']['date']['hijri'];
                $hijri = trim(((int)($h['day'] ?? 0)) . ' ' . ($h['month']['ar'] ?? $h['month']['en'] ?? '') . ' ' . ($h['year'] ?? ''));
                $hijriDay   = (int)($h['day'] ?? 0);
                $hijriMonth = (int)($h['month']['number'] ?? 0);
                $hijriYear  = (int)($h['year'] ?? 0);
            }
            $payload = [
                'times'      => $times,
                'city'       => $conf['city'],
                'country'    => $conf['country'],
                'date'       => $date,
                'date_iso'   => $now->format('Y-m-d'),
                'hijri'      => $hijri,
                'hijri_day'  => $hijriDay,
                'hijri_month' => $hijriMonth,
                'hijri_year' => $hijriYear,
                'timezone'   => (string)($data['data']['meta']['timezone'] ?? self::TZ),
                'source'     => 'api',
                'updated_at' => $now->format('Y-m-d H:i:s'),
            ];
            @file_put_contents($file, json_encode($payload, JSON_UNESCAPED_UNICODE));
            return $payload;
        }

        // API failed – reuse yesterday's/older cache for this city if present.
        $pattern = self::cacheDir() . 'prayer_*.json';
        $fallbackFiles = glob($pattern) ?: [];
        $best = null;
        foreach ($fallbackFiles as $f) {
            $c = json_decode((string)@file_get_contents($f), true);
            if (is_array($c) && !empty($c['times']) && ($c['city'] ?? '') === $conf['city']) {
                $mtime = @filemtime($f);
                if ($best === null || $mtime > $best[0]) {
                    $best = [$mtime, $c];
                }
            }
        }
        if ($best !== null) {
            $c = $best[1];
            $c['source'] = 'cache-stale';
            return $c;
        }

        return self::fromDatabase($conf, $now);
    }

    /** Last-resort fallback: the manually maintained prayer_times row. */
    private static function fromDatabase($conf, \DateTime $now)
    {
        $times = [
            'imsak' => '', 'fajr' => '', 'sunrise' => '', 'dhuhr' => '',
            'asr' => '', 'sunset' => '', 'maghrib' => '', 'isha' => '',
        ];
        try {
            $db = \Config\Database::pdoConnect();
            $row = $db->query("SELECT * FROM prayer_times WHERE id = 1")->fetch(\PDO::FETCH_ASSOC);
            if ($row) {
                foreach (['fajr', 'sunrise', 'dhuhr', 'asr', 'maghrib', 'isha'] as $k) {
                    $times[$k] = self::to24h((string)($row[$k] ?? ''));
                }
                $times['sunset'] = $times['maghrib'];
            }
        } catch (\Throwable $e) {
            error_log('PrayerTimesHelper db fallback: ' . $e->getMessage());
        }

        return [
            'times'      => $times,
            'city'       => $conf['city'],
            'country'    => $conf['country'],
            'date'       => $now->format('d-m-Y'),
            'date_iso'   => $now->format('Y-m-d'),
            'hijri'      => '',
            'timezone'   => self::TZ,
            'source'     => 'database',
            'updated_at' => $now->format('Y-m-d H:i:s'),
        ];
    }

    /** "3:54 AM" -> "03:54" */
    public static function to24h($value)
    {
        $value = trim($value);
        if ($value === '') return '';
        if (preg_match('/^(\d{1,2}):(\d{2})$/', $value, $m)) {
            return sprintf('%02d:%02d', (int)$m[1], (int)$m[2]);
        }
        $ts = strtotime($value);
        return $ts ? date('H:i', $ts) : $value;
    }

    private static function httpGet($url)
    {
        try {
            if (function_exists('curl_init')) {
                $c = curl_init($url);
                curl_setopt($c, CURLOPT_RETURNTRANSFER, true);
                curl_setopt($c, CURLOPT_TIMEOUT, 12);
                curl_setopt($c, CURLOPT_CONNECTTIMEOUT, 6);
                curl_setopt($c, CURLOPT_FOLLOWLOCATION, true);
                curl_setopt($c, CURLOPT_SSL_VERIFYPEER, false);
                curl_setopt($c, CURLOPT_USERAGENT, 'NurLab-CMS/1.0');
                $out = curl_exec($c);
                $code = (int)curl_getinfo($c, CURLINFO_HTTP_CODE);
                if ($out !== false && $code >= 200 && $code < 300) {
                    return (string)$out;
                }
            }
            $ctx = stream_context_create(['http' => ['timeout' => 12, 'user_agent' => 'NurLab-CMS/1.0'], 'ssl' => ['verify_peer' => false, 'verify_peer_name' => false]]);
            $out = @file_get_contents($url, false, $ctx);
            return $out === false ? '' : (string)$out;
        } catch (\Throwable $e) {
            error_log('PrayerTimesHelper http: ' . $e->getMessage());
            return '';
        }
    }

    /** Widget-ready payload for the browser (times + ISO instants for the countdown). */
    public static function forWidget($siteSettings = [])
    {
        $data = self::today($siteSettings);
        $tz   = new \DateTimeZone(self::TZ);
        $day  = new \DateTime($data['date_iso'] . ' 00:00:00', $tz);

        $iso = [];
        foreach ($data['times'] as $key => $hm) {
            if ($hm === '' || !preg_match('/^(\d{1,2}):(\d{2})$/', $hm, $m)) {
                $iso[$key] = null;
                continue;
            }
            $d = clone $day;
            $d->setTime((int)$m[1], (int)$m[2]);
            $iso[$key] = $d->format(\DateTime::ATOM);
        }

        return [
            'city'       => $data['city'],
            'country'    => $data['country'],
            'date'       => $data['date_iso'],
            'hijri'      => $data['hijri'],
            'hijri_day'  => (int)($data['hijri_day'] ?? 0),
            'hijri_month' => (int)($data['hijri_month'] ?? 0),
            'hijri_year' => (int)($data['hijri_year'] ?? 0),
            'timezone'   => self::TZ,
            'source'     => $data['source'],
            'updated_at' => $data['updated_at'],
            'times'      => $data['times'],
            'labels'     => self::LABELS,
            'iso'        => $iso,
            'now_iso'    => (new \DateTime('now', $tz))->format(\DateTime::ATOM),
        ];
    }
}
