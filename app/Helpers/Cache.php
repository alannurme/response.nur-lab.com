<?php
namespace App\Helpers;

/**
 * দুই স্তরের ক্যাশ: Redis (প্রধান) + ফাইল (ফলব্যাক)
 *
 * লাইভ সার্ভারে Redis থাকলে সব ক্যাশ Redis-এ যাবে, না থাকলে বা কানেকশন
 * ব্যর্থ হলে স্বয়ংক্রিয়ভাবে ফাইল ক্যাশে নেমে আসবে — কোনো এরর ছোঁড়াবে না।
 *
 * কনফিগ (যেকোনো একটি উপায়ে):
 *   ১) app/Config/cache.config.php  → return ['host'=>..,'port'=>..,'password'=>..,'db'=>..,'prefix'=>..];
 *   ২) env: REDIS_HOST / REDIS_PORT / REDIS_PASSWORD / REDIS_DB / REDIS_PREFIX
 *   ৩) কিছু না দিলে ডিফল্ট 127.0.0.1:6379, db 0, prefix 'nurlab:'
 *
 * CACHE_DRIVER=redis|file|auto (ডিফল্ট auto)
 */
class Cache {
    private static $cache_dir = APPROOT . '/cache';
    private static $default_expiry = 300;      // ৫ মিনিট
    private static $redis = null;
    private static $redis_checked = false;
    private static $driver = null;             // 'redis' | 'file'
    private static $config = null;
    private static $prefix = null;

    /* ------------------------------------------------------------------ */
    /* কনফিগ                                                              */
    /* ------------------------------------------------------------------ */

    private static function config() {
        if (self::$config !== null) {
            return self::$config;
        }

        $cfg = [
            'host'     => '127.0.0.1',
            'port'     => 6379,
            'socket'   => '',
            'password' => '',
            'db'       => 0,
            'prefix'   => 'nurlab:',
            'timeout'  => 0.6,
            'driver'   => 'auto',
        ];

        $file = APPPATH . 'Config/cache.config.php';
        if (is_file($file)) {
            try {
                $custom = require $file;
                if (is_array($custom)) {
                    $cfg = array_merge($cfg, array_intersect_key($custom, $cfg));
                }
            } catch (\Throwable $e) {
                // কনফিগ ফাইল নষ্ট হলেও ডিফল্টে চলবে
            }
        }

        $envMap = [
            'host'     => 'REDIS_HOST',
            'port'     => 'REDIS_PORT',
            'socket'   => 'REDIS_SOCKET',
            'password' => 'REDIS_PASSWORD',
            'db'       => 'REDIS_DB',
            'prefix'   => 'REDIS_PREFIX',
            'timeout'  => 'REDIS_TIMEOUT',
            'driver'   => 'CACHE_DRIVER',
        ];
        foreach ($envMap as $k => $envKey) {
            $v = self::envValue($envKey);
            if ($v !== null && $v !== '') {
                $cfg[$k] = $v;
            }
        }

        $cfg['port']    = (int) $cfg['port'];
        $cfg['db']      = (int) $cfg['db'];
        $cfg['timeout'] = (float) $cfg['timeout'];
        $cfg['driver']  = strtolower((string) $cfg['driver']);

        self::$config = $cfg;
        return self::$config;
    }

    private static function envValue($name) {
        if (isset($_ENV[$name]) && $_ENV[$name] !== '') return $_ENV[$name];
        if (isset($_SERVER[$name]) && $_SERVER[$name] !== '') return $_SERVER[$name];
        $v = getenv($name);
        return ($v === false || $v === '') ? null : $v;
    }

    public static function prefix() {
        if (self::$prefix === null) {
            $cfg = self::config();
            self::$prefix = (string) $cfg['prefix'];
        }
        return self::$prefix;
    }

    private static function k($key) {
        return self::prefix() . $key;
    }

    /* ------------------------------------------------------------------ */
    /* Redis কানেকশন                                                      */
    /* ------------------------------------------------------------------ */

    private static function redis() {
        if (self::$redis_checked) {
            return self::$redis;
        }
        self::$redis_checked = true;

        $cfg = self::config();
        if ($cfg['driver'] === 'file') {
            return null;
        }

        if (!extension_loaded('redis') || !class_exists('\Redis')) {
            return null;
        }

        // Redis ডাউন থাকলে প্রতি রিকোয়েস্টে কানেক্ট করার চেষ্টা করে সময় নষ্ট না করা
        $marker = self::$cache_dir . '/.redis_off';
        if (is_file($marker) && (time() - (int) @filemtime($marker)) < 30) {
            self::$driver = 'file';
            return null;
        }

        try {
            $r = new \Redis();

            if (!empty($cfg['socket'])) {
                $ok = @$r->connect($cfg['socket'], 0, $cfg['timeout']);
            } else {
                $ok = @$r->connect($cfg['host'], $cfg['port'], $cfg['timeout']);
            }
            if (!$ok) {
                self::markOffline($marker);
                return null;
            }

            if (!empty($cfg['password'])) {
                $auth = @$r->auth($cfg['password']);
                if ($auth === false) {
                    self::markOffline($marker);
                    return null;
                }
            }

            if (!empty($cfg['db'])) {
                @$r->select($cfg['db']);
            }

            // কানেকশন সত্যিই জীবিত কিনা
            if (@$r->ping() === false) {
                self::markOffline($marker);
                return null;
            }

            @unlink($marker);
            self::$redis = $r;
            self::$driver = 'redis';
        } catch (\Throwable $e) {
            self::$redis = null;
            self::$driver = 'file';
            self::markOffline($marker);
        }

        return self::$redis;
    }

    private static function markOffline($marker) {
        self::$driver = 'file';
        self::init();
        @file_put_contents($marker, (string) time());
    }

    public static function driver() {
        if (self::$driver !== null) {
            return self::$driver;
        }
        self::redis();
        if (self::$driver === null) {
            self::$driver = 'file';
        }
        return self::$driver;
    }

    /** হেলথ চেক — Redis জীবিত কিনা (bool) */
    public static function ping() {
        $r = self::redis();
        if (!$r) return false;
        try {
            return @$r->ping() !== false;
        } catch (\Throwable $e) {
            return false;
        }
    }

    /* ------------------------------------------------------------------ */
    /* ফাইল ক্যাশ                                                          */
    /* ------------------------------------------------------------------ */

    private static function init() {
        if (!is_dir(self::$cache_dir)) {
            @mkdir(self::$cache_dir, 0777, true);
            @file_put_contents(
                self::$cache_dir . '/index.html',
                '<!DOCTYPE html><html><head><title>403 Forbidden</title></head><body><p>Directory browsing is forbidden.</p></body></html>'
            );
        }
    }

    private static function filePath($key) {
        return self::$cache_dir . '/' . md5(self::k($key)) . '.cache';
    }

    /* ------------------------------------------------------------------ */
    /* মূল API                                                            */
    /* ------------------------------------------------------------------ */

    /** [found(bool), value(mixed)] — ক্যাশে null-ও সংরক্ষণ করা যায় */
    private static function fetch($key) {
        $r = self::redis();
        if ($r) {
            try {
                $raw = @$r->get(self::k($key));
                if ($raw !== false && $raw !== null) {
                    $val = @unserialize($raw);
                    return [true, $val];
                }
                return [false, null];
            } catch (\Throwable $e) {
                // ফাইলে ফলব্যাক
            }
        }

        self::init();
        $file = self::filePath($key);
        if (is_file($file)) {
            $content = @file_get_contents($file);
            if ($content !== false && $content !== '') {
                $data = @unserialize($content);
                if (is_array($data) && array_key_exists('expiry', $data) && array_key_exists('value', $data)) {
                    if ($data['expiry'] > time()) {
                        return [true, $data['value']];
                    }
                    @unlink($file);
                }
            }
        }
        return [false, null];
    }

    public static function get($key) {
        $hit = self::fetch($key);
        return $hit[0] ? $hit[1] : null;
    }

    public static function has($key) {
        $hit = self::fetch($key);
        return $hit[0];
    }

    public static function set($key, $value, $expiry = null) {
        $ttl = $expiry ? (int) $expiry : self::$default_expiry;
        if ($ttl <= 0) {
            return $value;
        }

        $payload = @serialize($value);

        $r = self::redis();
        if ($r && $payload !== false) {
            try {
                if (@$r->setex(self::k($key), $ttl, $payload)) {
                    return $value;
                }
            } catch (\Throwable $e) {
                // ফাইলে ফলব্যাক
            }
        }

        self::init();
        @file_put_contents(self::filePath($key), serialize([
            'expiry' => time() + $ttl,
            'value'  => $value,
        ]));

        return $value;
    }

    /** ক্যাশে থাকলে সেটাই, না থাকলে callback চালিয়ে সংরক্ষণ */
    public static function remember($key, $ttl, $callback) {
        $hit = self::fetch($key);
        if ($hit[0]) {
            return $hit[1];
        }
        $val = call_user_func($callback);
        self::set($key, $val, $ttl);
        return $val;
    }

    public static function delete($key) {
        $r = self::redis();
        if ($r) {
            try {
                @$r->del(self::k($key));
            } catch (\Throwable $e) {}
        }

        self::init();
        $file = self::filePath($key);
        if (is_file($file)) {
            @unlink($file);
        }
        return true;
    }

    /** delete() এর সমার্থক */
    public static function forget($key) {
        return self::delete($key);
    }

    /**
     * শুধু এই অ্যাপের ক্যাশ মুছে ফেলে।
     * Redis-এ flushDB করা হয় না — prefix দিয়ে SCAN করে key-by-key DEL করা হয়,
     * যাতে শেয়ার্ড Redis-এ অন্য অ্যাপের ডেটা নষ্ট না হয়।
     */
    public static function clear() {
        $r = self::redis();
        if ($r) {
            try {
                $pattern = self::prefix() . '*';
                $iterator = null;
                $batch = [];
                do {
                    $keys = @$r->scan($iterator, $pattern, 500);
                    if (is_array($keys)) {
                        foreach ($keys as $kk) {
                            $batch[] = $kk;
                            if (count($batch) >= 500) {
                                @$r->del($batch);
                                $batch = [];
                            }
                        }
                    }
                    if ($iterator === 0) break;
                } while ($iterator !== 0);

                if (!empty($batch)) {
                    @$r->del($batch);
                }
            } catch (\Throwable $e) {
                // নীরবে ফাইল ক্যাশ পরিষ্কারে যাবে
            }
        }

        self::init();
        $files = glob(self::$cache_dir . '/*.cache');
        if ($files) {
            foreach ($files as $file) {
                @unlink($file);
            }
        }
        return true;
    }

    /** ডায়াগনস্টিক তথ্য */
    public static function stats() {
        $cfg = self::config();
        $out = [
            'driver' => self::driver(),
            'prefix' => self::prefix(),
            'host'   => $cfg['host'],
            'port'   => $cfg['port'],
            'db'     => $cfg['db'],
            'ping'   => self::ping(),
            'keys'   => 0,
        ];

        $r = self::redis();
        if ($r) {
            try {
                $it = null;
                $count = 0;
                do {
                    $keys = @$r->scan($it, self::prefix() . '*', 500);
                    if (is_array($keys)) $count += count($keys);
                    if ($it === 0) break;
                } while ($it !== 0);
                $out['keys'] = $count;
            } catch (\Throwable $e) {}
        }

        return $out;
    }
}
