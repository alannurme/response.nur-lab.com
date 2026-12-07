<?php
namespace App\Helpers;

class VisitorTracker {
    private static $tablesEnsured = false;

    public static function ensureTables() {
        if (self::$tablesEnsured) return;
        try {
            $db = \Config\Database::pdoConnect();
            $db->exec("
                CREATE TABLE IF NOT EXISTS `visitor_logs` (
                    `id` BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
                    `ip_address` VARCHAR(64) NOT NULL,
                    `country` VARCHAR(100) NULL DEFAULT 'Unknown',
                    `country_code` VARCHAR(10) NULL DEFAULT '',
                    `city` VARCHAR(100) NULL DEFAULT '',
                    `isp` VARCHAR(150) NULL DEFAULT '',
                    `page_url` VARCHAR(500) NOT NULL,
                    `referrer` VARCHAR(500) NULL DEFAULT '',
                    `device_type` VARCHAR(30) NULL DEFAULT 'Desktop',
                    `browser` VARCHAR(50) NULL DEFAULT 'Other',
                    `os` VARCHAR(50) NULL DEFAULT 'Other',
                    `user_agent` VARCHAR(500) NULL DEFAULT '',
                    `visited_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                    INDEX `idx_visited_at` (`visited_at`),
                    INDEX `idx_ip` (`ip_address`),
                    INDEX `idx_country` (`country`)
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
            ");
            $db->exec("
                CREATE TABLE IF NOT EXISTS `visitor_search_events` (
                    `id` BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
                    `query` VARCHAR(255) NOT NULL,
                    `results_count` INT NOT NULL DEFAULT 0,
                    `ip_address` VARCHAR(64) NULL DEFAULT '',
                    `country` VARCHAR(100) NULL DEFAULT 'Unknown',
                    `source` VARCHAR(30) NULL DEFAULT 'live_popup',
                    `searched_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                    INDEX `idx_searched_at` (`searched_at`),
                    INDEX `idx_query` (`query`(100))
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
            ");
            $db->exec("
                CREATE TABLE IF NOT EXISTS `search_logs` (
                    `id` INT AUTO_INCREMENT PRIMARY KEY,
                    `query` VARCHAR(255) NOT NULL UNIQUE,
                    `results_count` INT DEFAULT 0,
                    `hits` INT DEFAULT 1,
                    `last_searched_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
            ");
            $db->exec("
                CREATE TABLE IF NOT EXISTS `ip_geo_cache` (
                    `ip_address` VARCHAR(64) PRIMARY KEY,
                    `country` VARCHAR(100) NULL DEFAULT 'Unknown',
                    `country_code` VARCHAR(10) NULL DEFAULT '',
                    `city` VARCHAR(100) NULL DEFAULT '',
                    `isp` VARCHAR(150) NULL DEFAULT '',
                    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
            ");
            $db->exec("
                CREATE TABLE IF NOT EXISTS `blocked_ips` (
                    `id` INT AUTO_INCREMENT PRIMARY KEY,
                    `ip_address` VARCHAR(64) NOT NULL UNIQUE,
                    `reason` VARCHAR(255) NULL DEFAULT '',
                    `blocked_by` VARCHAR(100) NULL DEFAULT 'Admin',
                    `blocked_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                    INDEX `idx_ip_block` (`ip_address`)
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
            ");
            self::$tablesEnsured = true;
        } catch (\Throwable $e) {
            // Silently ignore so frontend never breaks
        }
    }

    public static function getClientIp() {
        $keys = ['HTTP_CF_CONNECTING_IP', 'HTTP_X_FORWARDED_FOR', 'HTTP_X_REAL_IP', 'REMOTE_ADDR'];
        foreach ($keys as $key) {
            if (!empty($_SERVER[$key])) {
                $parts = explode(',', $_SERVER[$key]);
                $ip = trim($parts[0]);
                if (filter_var($ip, FILTER_VALIDATE_IP)) {
                    return $ip;
                }
            }
        }
        return $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';
    }

    public static function isBot($ua) {
        if (empty($ua)) return true;
        return (bool)preg_match('/(bot|crawl|spider|slurp|facebookexternalhit|facebot|whatsapp|twitterbot|telegrambot|linkedinbot|discordbot|skypeuripreview|slackbot|pinterest|googlebot|bingbot|applebot|yandex|duckduckbot|baiduspider|semrushbot|ahrefsbot|mj12bot|dotbot|petalbot|bytespider|curl|wget|python-requests|headless|lighthouse|uptimerobot)/i', $ua);
    }

    public static function parseUserAgent($ua) {
        $device = 'Desktop';
        if (preg_match('/(tablet|ipad|playbook|silk)|(android(?!.*mobi))/i', $ua)) {
            $device = 'Tablet';
        } elseif (preg_match('/(mobile|iphone|ipod|android|blackberry|opera mini|iemobile|wpdesktop)/i', $ua)) {
            $device = 'Mobile';
        }

        $browser = 'Other';
        if (strpos($ua, 'Edg') !== false) $browser = 'Edge';
        elseif (strpos($ua, 'OPR') !== false || strpos($ua, 'Opera') !== false) $browser = 'Opera';
        elseif (strpos($ua, 'Chrome') !== false) $browser = 'Chrome';
        elseif (strpos($ua, 'Firefox') !== false) $browser = 'Firefox';
        elseif (strpos($ua, 'Safari') !== false) $browser = 'Safari';

        $os = 'Other';
        if (stripos($ua, 'Windows') !== false) $os = 'Windows';
        elseif (stripos($ua, 'Android') !== false) $os = 'Android';
        elseif (stripos($ua, 'iPhone') !== false || stripos($ua, 'iPad') !== false) $os = 'iOS';
        elseif (stripos($ua, 'Mac OS') !== false || stripos($ua, 'Macintosh') !== false) $os = 'macOS';
        elseif (stripos($ua, 'Linux') !== false) $os = 'Linux';

        return ['device' => $device, 'browser' => $browser, 'os' => $os];
    }

    public static function resolveGeoIp($ip, $allowRemoteFetch = false) {
        if ($ip === '127.0.0.1' || $ip === '::1' || strpos($ip, '192.168.') === 0 || strpos($ip, '10.') === 0) {
            return ['country' => 'Localhost', 'country_code' => 'LOCAL', 'city' => 'Local Network', 'isp' => 'Local'];
        }

        try {
            $db = \Config\Database::pdoConnect();
            $stmt = $db->prepare("SELECT country, country_code, city, isp FROM ip_geo_cache WHERE ip_address = :ip LIMIT 1");
            $stmt->execute(['ip' => $ip]);
            $cached = $stmt->fetch(\PDO::FETCH_ASSOC);
            if ($cached) {
                return $cached;
            }

            if (!$allowRemoteFetch) {
                return ['country' => 'Unknown', 'country_code' => '', 'city' => '', 'isp' => ''];
            }

            $geo = ['country' => 'Unknown', 'country_code' => '', 'city' => '', 'isp' => ''];
            if (function_exists('curl_init')) {
                $ch = curl_init("http://ip-api.com/json/" . urlencode($ip) . "?fields=status,country,countryCode,city,isp");
                curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
                curl_setopt($ch, CURLOPT_TIMEOUT, 2);
                curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 1);
                $resp = curl_exec($ch);
                curl_close($ch);
                if ($resp) {
                    $json = json_decode($resp, true);
                    if (is_array($json) && ($json['status'] ?? '') === 'success') {
                        $geo = [
                            'country' => $json['country'] ?? 'Unknown',
                            'country_code' => $json['countryCode'] ?? '',
                            'city' => $json['city'] ?? '',
                            'isp' => $json['isp'] ?? ''
                        ];
                    }
                }
            }

            $ins = $db->prepare("
                INSERT INTO ip_geo_cache (ip_address, country, country_code, city, isp)
                VALUES (:ip, :country, :cc, :city, :isp)
                ON DUPLICATE KEY UPDATE country = VALUES(country), country_code = VALUES(country_code), city = VALUES(city), isp = VALUES(isp)
            ");
            $ins->execute([
                'ip' => $ip,
                'country' => $geo['country'],
                'cc' => $geo['country_code'],
                'city' => $geo['city'],
                'isp' => $geo['isp']
            ]);

            return $geo;
        } catch (\Throwable $e) {
            return ['country' => 'Unknown', 'country_code' => '', 'city' => '', 'isp' => ''];
        }
    }

    public static function trackVisit() {
        try {
            $uri = $_SERVER['REQUEST_URI'] ?? '/';
            if (strpos($uri, '/admin') !== false || strpos($uri, 'ajax_') !== false || strpos($uri, '/api/') !== false) {
                return;
            }
            $ua = $_SERVER['HTTP_USER_AGENT'] ?? '';
            if (self::isBot($ua)) {
                return;
            }

            self::ensureTables();
            $ip = self::getClientIp();
            $geo = self::resolveGeoIp($ip, false);
            $parsed = self::parseUserAgent($ua);
            $ref = $_SERVER['HTTP_REFERER'] ?? '';

            $db = \Config\Database::pdoConnect();
            $stmt = $db->prepare("
                INSERT INTO visitor_logs (ip_address, country, country_code, city, isp, page_url, referrer, device_type, browser, os, user_agent)
                VALUES (:ip, :country, :cc, :city, :isp, :url, :ref, :device, :browser, :os, :ua)
            ");
            $stmt->execute([
                'ip' => $ip,
                'country' => $geo['country'] ?? 'Unknown',
                'cc' => $geo['country_code'] ?? '',
                'city' => $geo['city'] ?? '',
                'isp' => $geo['isp'] ?? '',
                'url' => mb_substr($uri, 0, 490, 'UTF-8'),
                'ref' => mb_substr($ref, 0, 490, 'UTF-8'),
                'device' => $parsed['device'],
                'browser' => $parsed['browser'],
                'os' => $parsed['os'],
                'ua' => mb_substr($ua, 0, 490, 'UTF-8')
            ]);
        } catch (\Throwable $e) {
            // Never block frontend rendering
        }
    }

    public static function trackSearch($query, $resultsCount = 0, $source = 'live_popup') {
        $q = trim((string)$query);
        if ($q === '' || mb_strlen($q, 'UTF-8') < 1) return;

        try {
            self::ensureTables();
            $db = \Config\Database::pdoConnect();
            $ip = self::getClientIp();
            $geo = self::resolveGeoIp($ip, false);
            $normQ = mb_strtolower($q, 'UTF-8');

            $stmtAgg = $db->prepare("
                INSERT INTO search_logs (query, results_count, hits)
                VALUES (:q, :cnt, 1)
                ON DUPLICATE KEY UPDATE hits = hits + 1, results_count = :cnt2, last_searched_at = CURRENT_TIMESTAMP
            ");
            $stmtAgg->execute(['q' => $normQ, 'cnt' => (int)$resultsCount, 'cnt2' => (int)$resultsCount]);

            $stmtEv = $db->prepare("
                INSERT INTO visitor_search_events (query, results_count, ip_address, country, source)
                VALUES (:q, :cnt, :ip, :country, :source)
            ");
            $stmtEv->execute([
                'q' => mb_substr($q, 0, 250, 'UTF-8'),
                'cnt' => (int)$resultsCount,
                'ip' => $ip,
                'country' => $geo['country'] ?? 'Unknown',
                'source' => $source
            ]);
        } catch (\Throwable $e) {
            // Ignore
        }
    }

    /**
     * Resolve unknown public IPs lazily from the admin panel (up to 10 IPs per view load)
     */
    public static function resolvePendingGeoIps($limit = 10) {
        try {
            self::ensureTables();
            $db = \Config\Database::pdoConnect();
            $stmt = $db->prepare("
                SELECT DISTINCT ip_address
                FROM visitor_logs
                WHERE (country = 'Unknown' OR country = '' OR country IS NULL)
                  AND ip_address NOT IN ('127.0.0.1', '::1', '0.0.0.0')
                ORDER BY id DESC
                LIMIT :lim
            ");
            $stmt->bindValue(':lim', (int)$limit, \PDO::PARAM_INT);
            $stmt->execute();
            $ips = $stmt->fetchAll(\PDO::FETCH_COLUMN);

            foreach ($ips as $ip) {
                $geo = self::resolveGeoIp($ip, true);
                if (!empty($geo['country']) && $geo['country'] !== 'Unknown') {
                    $up1 = $db->prepare("UPDATE visitor_logs SET country = :c, country_code = :cc, city = :city, isp = :isp WHERE ip_address = :ip");
                    $up1->execute(['c' => $geo['country'], 'cc' => $geo['country_code'], 'city' => $geo['city'], 'isp' => $geo['isp'], 'ip' => $ip]);

                    $up2 = $db->prepare("UPDATE visitor_search_events SET country = :c WHERE ip_address = :ip AND (country = 'Unknown' OR country = '')");
                    $up2->execute(['c' => $geo['country'], 'ip' => $ip]);
                }
            }
        } catch (\Throwable $e) {}
    }

    public static function getSecurityCacheDir() {
        $dir = dirname(__DIR__, 2) . '/writable/cache';
        if (!is_dir($dir)) @mkdir($dir, 0775, true);
        return $dir;
    }

    public static function syncBlockedIpsCache() {
        try {
            self::ensureTables();
            $db = \Config\Database::pdoConnect();
            $rows = $db->query("SELECT ip_address, reason, blocked_at FROM blocked_ips ORDER BY id DESC")->fetchAll(\PDO::FETCH_ASSOC);
            $map = [];
            foreach ($rows as $r) {
                $map[$r['ip_address']] = [
                    'reason' => $r['reason'] ?? '',
                    'blocked_at' => $r['blocked_at'] ?? ''
                ];
            }
            @file_put_contents(self::getSecurityCacheDir() . '/blocked_ips.json', json_encode($map, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES));
        } catch (\Throwable $e) {}
    }

    public static function getSecuritySettings() {
        $defaults = [
            'rate_limit_enabled' => false,
            'rate_limit_max' => 120,
            'block_scrapers' => false,
            'blocked_countries' => '',
            'auto_block_on_rate_limit' => false,
        ];
        $file = self::getSecurityCacheDir() . '/visitor_security.json';
        if (is_file($file)) {
            $data = json_decode(@file_get_contents($file), true);
            if (is_array($data)) return array_merge($defaults, $data);
        }
        return $defaults;
    }

    public static function saveSecuritySettings(array $settings) {
        $file = self::getSecurityCacheDir() . '/visitor_security.json';
        @file_put_contents($file, json_encode($settings, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES));
    }

    public static function logSecurityEvent($ip, $reason, $uri = '') {
        try {
            $file = self::getSecurityCacheDir() . '/security_block_log.json';
            $logs = is_file($file) ? (json_decode(@file_get_contents($file), true) ?: []) : [];
            array_unshift($logs, [
                'ip' => $ip,
                'reason' => $reason,
                'uri' => mb_substr((string)$uri, 0, 200, 'UTF-8'),
                'ua' => mb_substr((string)($_SERVER['HTTP_USER_AGENT'] ?? ''), 0, 160, 'UTF-8'),
                'time' => date('Y-m-d H:i:s'),
            ]);
            if (count($logs) > 200) $logs = array_slice($logs, 0, 200);
            @file_put_contents($file, json_encode($logs, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES));
        } catch (\Throwable $e) {}
    }

    public static function getSecurityEvents() {
        $file = self::getSecurityCacheDir() . '/security_block_log.json';
        if (is_file($file)) {
            $logs = json_decode(@file_get_contents($file), true);
            if (is_array($logs)) return $logs;
        }
        return [];
    }

    public static function enforceFrontSecurity() {
        $uri = $_SERVER['REQUEST_URI'] ?? '/';
        if (strpos($uri, '/admin') !== false) {
            return;
        }
        $ip = self::getClientIp();
        $cacheDir = self::getSecurityCacheDir();

        // 1. Check blocked IPs cache
        $blockedFile = $cacheDir . '/blocked_ips.json';
        if (is_file($blockedFile)) {
            $blocked = json_decode(@file_get_contents($blockedFile), true);
            if (is_array($blocked) && isset($blocked[$ip])) {
                self::logSecurityEvent($ip, 'Blocked IP: ' . ($blocked[$ip]['reason'] ?: 'Manual Block'), $uri);
                self::sendForbiddenResponse('আপনার IP ঠিকানা (' . htmlspecialchars($ip) . ') নিরাপত্তাজনিত কারণে ব্লক করা হয়েছে।');
            }
        }

        // 2. Check security rules
        $sec = self::getSecuritySettings();
        $ua = $_SERVER['HTTP_USER_AGENT'] ?? '';

        if (!empty($sec['block_scrapers']) && $ua !== '') {
            if (preg_match('/(python-requests|scrapy|curl\/|wget\/|nikto|sqlmap|masscan|nmap|acunetix|dirbuster|gobuster|bytespider|ahrefsbot|semrushbot)/i', $ua)) {
                self::logSecurityEvent($ip, 'Blocked Scraper / Suspicious Bot', $uri);
                self::sendForbiddenResponse('Access denied: Automated scraper traffic is blocked.');
            }
        }

        // 3. Rate limiting per IP (per minute)
        if (!empty($sec['rate_limit_enabled'])) {
            $maxReq = max(10, intval($sec['rate_limit_max'] ?? 120));
            $rlDir = $cacheDir . '/ratelimit';
            if (!is_dir($rlDir)) @mkdir($rlDir, 0775, true);
            $rlFile = $rlDir . '/' . md5($ip) . '.json';
            $now = time();
            $bucket = ['window' => $now, 'count' => 0];
            if (is_file($rlFile)) {
                $old = json_decode(@file_get_contents($rlFile), true);
                if (is_array($old) && ($now - ($old['window'] ?? 0)) < 60) {
                    $bucket = $old;
                }
            }
            $bucket['count']++;
            @file_put_contents($rlFile, json_encode($bucket));
            if ($bucket['count'] > $maxReq) {
                self::logSecurityEvent($ip, "Rate Limit Exceeded ({$bucket['count']}/min)", $uri);
                if (!empty($sec['auto_block_on_rate_limit'])) {
                    try {
                        self::ensureTables();
                        $db = \Config\Database::pdoConnect();
                        $db->prepare("INSERT IGNORE INTO blocked_ips (ip_address, reason, blocked_by) VALUES (?, ?, 'Auto-RateLimit')")
                           ->execute([$ip, "Auto-blocked: exceeded {$maxReq} req/min"]);
                        self::syncBlockedIpsCache();
                    } catch (\Throwable $e) {}
                }
                header('HTTP/1.1 429 Too Many Requests');
                echo '<!DOCTYPE html><html><head><meta charset="utf-8"><title>429 Too Many Requests</title></head><body style="font-family:sans-serif;text-align:center;padding:60px;"><h2>429 - Too Many Requests</h2><p>অনুগ্রহ করে কিছুক্ষণ পর আবার চেষ্টা করুন।</p></body></html>';
                exit;
            }
        }
    }

    private static function sendForbiddenResponse($msg) {
        header('HTTP/1.1 403 Forbidden');
        echo '<!DOCTYPE html><html><head><meta charset="utf-8"><title>403 Access Denied</title></head><body style="font-family:sans-serif;text-align:center;padding:60px;background:#f8fafc;color:#0f172a;"><div style="max-width:480px;margin:0 auto;background:#fff;padding:30px;border-radius:14px;border:1px solid #e2e8f0;"><h2>403 - Access Denied</h2><p style="color:#475569;">' . $msg . '</p></div></body></html>';
        exit;
    }
}
