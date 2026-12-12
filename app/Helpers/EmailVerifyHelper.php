<?php
namespace App\Helpers;

class EmailVerifyHelper {
    private static $ensured = false;

    public static function ensureTables() {
        if (self::$ensured) return;
        self::$ensured = true;
        try {
            $db = \Config\Database::pdoConnect();
            $db->exec("
                CREATE TABLE IF NOT EXISTS `user_registration_codes` (
                    `id` INT AUTO_INCREMENT PRIMARY KEY,
                    `email` VARCHAR(150) NOT NULL,
                    `name` VARCHAR(100) NOT NULL,
                    `phone` VARCHAR(30) NOT NULL,
                    `password_hash` VARCHAR(255) NOT NULL,
                    `code` VARCHAR(10) NOT NULL,
                    `attempts` INT NOT NULL DEFAULT 0,
                    `expires_at` DATETIME NOT NULL,
                    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
                    KEY `idx_reg_email` (`email`)
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
            ");
        } catch (\Throwable $e) {
            error_log('EmailVerifyHelper::ensureTables error: ' . $e->getMessage());
        }
    }

    /** Is the email-verification requirement enabled from admin panel? */
    public static function isEnabled($settings = null) {
        if ($settings === null) {
            try {
                $settings = (new \App\Models\AdminModel())->getSettings();
            } catch (\Throwable $e) {
                $settings = [];
            }
        }
        return (string)($settings['user_email_verify'] ?? '0') === '1';
    }

    /** Create (or refresh) a pending registration and return the 6-digit code. */
    public static function createCode($email, $name, $phone, $passwordHash) {
        self::ensureTables();
        $db = \Config\Database::pdoConnect();
        $code = (string)random_int(100000, 999999);
        $db->prepare("DELETE FROM user_registration_codes WHERE email = ?")->execute([$email]);
        $st = $db->prepare("INSERT INTO user_registration_codes (email, name, phone, password_hash, code, expires_at) VALUES (?, ?, ?, ?, ?, DATE_ADD(NOW(), INTERVAL 15 MINUTE))");
        $st->execute([$email, $name, $phone, $passwordHash, $code]);
        return $code;
    }

    /** Latest pending row for an email. */
    public static function getPending($email) {
        self::ensureTables();
        try {
            $db = \Config\Database::pdoConnect();
            $st = $db->prepare("SELECT * FROM user_registration_codes WHERE email = ? ORDER BY id DESC LIMIT 1");
            $st->execute([$email]);
            $row = $st->fetch(\PDO::FETCH_ASSOC);
            return $row ?: null;
        } catch (\Throwable $e) {
            return null;
        }
    }

    /** Regenerate the code for an existing pending registration. Returns code or ''. */
    public static function resend($email) {
        self::ensureTables();
        $db = \Config\Database::pdoConnect();
        $row = self::getPending($email);
        if (!$row) return '';
        $code = (string)random_int(100000, 999999);
        $db->prepare("UPDATE user_registration_codes SET code = ?, attempts = 0, expires_at = DATE_ADD(NOW(), INTERVAL 15 MINUTE) WHERE id = ?")
           ->execute([$code, (int)$row['id']]);
        return $code;
    }

    /** Check a submitted code. Returns [ok => bool, error => string, row => array|null]. */
    public static function check($email, $code) {
        $row = self::getPending($email);
        if (!$row) {
            return ['ok' => false, 'error' => 'কোনো অপেক্ষমাণ রেজিস্ট্রেশন পাওয়া যায়নি। অনুগ্রহ করে আবার রেজিস্টার করুন।', 'row' => null];
        }
        $db = \Config\Database::pdoConnect();
        if (strtotime((string)$row['expires_at']) < time()) {
            return ['ok' => false, 'error' => 'ভেরিফিকেশন কোডের সময় শেষ হয়ে গেছে। নতুন কোড পাঠান।', 'row' => $row];
        }
        if ((int)$row['attempts'] >= 8) {
            return ['ok' => false, 'error' => 'অনেকবার ভুল কোড দেওয়া হয়েছে। নতুন কোড পাঠান।', 'row' => $row];
        }
        if (!hash_equals((string)$row['code'], (string)$code)) {
            $db->prepare("UPDATE user_registration_codes SET attempts = attempts + 1 WHERE id = ?")->execute([(int)$row['id']]);
            return ['ok' => false, 'error' => 'ভেরিফিকেশন কোডটি সঠিক নয়। আবার চেষ্টা করুন।', 'row' => $row];
        }
        return ['ok' => true, 'error' => '', 'row' => $row];
    }

    public static function clear($email) {
        self::ensureTables();
        try {
            $db = \Config\Database::pdoConnect();
            $db->prepare("DELETE FROM user_registration_codes WHERE email = ?")->execute([$email]);
        } catch (\Throwable $e) {}
    }

    /** HTML body of the verification email. */
    public static function buildMessage($name, $code, $settings) {
        $siteTitle = htmlspecialchars((string)($settings['site_title'] ?? 'RESPONSE WITH NUR-LAB'));
        return "
        <div style='font-family: Arial, sans-serif; max-width: 560px; margin: 0 auto; padding: 24px; border: 1px solid #e2e8f0; border-radius: 12px;'>
            <h2 style='color: #0b7c4d; text-align: center; margin-top: 0;'>" . $siteTitle . "</h2>
            <p>আসসালামু আলাইকুম <strong>" . htmlspecialchars((string)$name) . "</strong>,</p>
            <p>আপনার অ্যাকাউন্ট নিশ্চিত করতে নিচের ৬ সংখ্যার ভেরিফিকেশন কোডটি ব্যবহার করুন:</p>
            <div style='text-align: center; margin: 26px 0;'>
                <span style='display: inline-block; letter-spacing: 10px; font-size: 32px; font-weight: 800; color: #0b7c4d; background: #ecfdf5; border: 2px dashed #10b981; border-radius: 12px; padding: 14px 22px;'>" . htmlspecialchars((string)$code) . "</span>
            </div>
            <p style='color: #475569; font-size: 0.92rem;'>কোডটির মেয়াদ ১৫ মিনিট। এই কোডটি কাউকে দেবেন না।</p>
            <hr style='border: none; border-top: 1px solid #eee; margin: 24px 0;'>
            <p style='font-size: 0.8rem; color: #94a3b8; text-align: center;'>ধন্যবাদান্তে,<br>" . $siteTitle . "</p>
        </div>";
    }
}
