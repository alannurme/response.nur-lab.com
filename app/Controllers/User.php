<?php
namespace App\Controllers;
use App\Core\Controller;

class User extends Controller {
    public function __construct() {
        if (ini_get('session.gc_maxlifetime') < 31536000) {
            @ini_set('session.gc_maxlifetime', '31536000');
        }
        service('session');
        try {
            require_once APPPATH . 'Helpers/AuthorRequestHelper.php';
            \App\Helpers\AuthorRequestHelper::ensureTables();
        } catch (\Throwable $e) {
            error_log('User::__construct author helper error: ' . $e->getMessage());
        }
    }

    private function ensureCustomerTable() {
        require_once APPPATH . 'Helpers/UserSyncHelper.php';
        \App\Helpers\UserSyncHelper::ensureTables();
        try {
            $db = \Config\Database::pdoConnect();
            $cols = $db->query("SHOW COLUMNS FROM customer_users")->fetchAll(\PDO::FETCH_COLUMN);
            if (!in_array('username', $cols, true)) {
                $db->exec("ALTER TABLE customer_users ADD COLUMN username VARCHAR(80) NULL UNIQUE AFTER name");
            }
            $db->exec("ALTER TABLE customer_users MODIFY COLUMN phone VARCHAR(20) NULL DEFAULT NULL");
        } catch (\Throwable $e) {}
    }

    private function getLoggedInUserId() {
        if (!empty($_SESSION['site_user_id'])) return (int)$_SESSION['site_user_id'];
        if (!empty($_SESSION['user_id']) && empty($_SESSION['admin_id'])) return (int)$_SESSION['user_id'];
        return 0;
    }

    private function baseLayoutData($title) {
        $adminModel = $this->model('AdminModel');
        return [
            'title'         => $title,
            'settings'      => $adminModel->getSettings(),
            'menus'         => $adminModel->getMenus(),
            'sub_menus'     => $adminModel->getSubMenus(),
            'breaking_news' => $adminModel->getBreakingNews(),
            'prayer_times'  => $adminModel->getPrayerTimes(),
        ];
    }

    public function login() {
        if ($this->getLoggedInUserId() > 0) {
            $redir = trim((string)($_GET['redirect'] ?? ''));
            if ($redir !== '' && (strpos($redir, URLROOT) === 0 || strpos($redir, '/') === 0)) {
                header('Location: ' . $redir);
            } else {
                header('Location: ' . URLROOT . '/user/panel');
            }
            exit;
        }
        $this->ensureCustomerTable();
        $error = '';
        $success = $_SESSION['user_flash_success'] ?? '';
        unset($_SESSION['user_flash_success']);

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $identifier = trim((string)($_POST['identifier'] ?? $_POST['email'] ?? ''));
            $password = (string)($_POST['password'] ?? '');
            if ($identifier === '' || $password === '') {
                $error = 'দয়া করে ইমেইল অথবা ইউজারনেম এবং পাসওয়ার্ড দিন।';
            } else {
                $db = \Config\Database::pdoConnect();
                $st = $db->prepare("SELECT * FROM customer_users WHERE email = ? OR username = ? LIMIT 1");
                $st->execute([$identifier, strtolower($identifier)]);
                $user = $st->fetch(\PDO::FETCH_ASSOC);
                $passOk = false;
                if ($user) {
                    $storedPass = (string)($user['password'] ?? '');
                    if (password_verify($password, $storedPass)) {
                        $passOk = true;
                    } elseif ($storedPass !== '' && ($storedPass === $password || $storedPass === md5($password))) {
                        $passOk = true;
                        $db->prepare("UPDATE customer_users SET password = ? WHERE id = ?")
                            ->execute([password_hash($password, PASSWORD_DEFAULT), (int)$user['id']]);
                    }
                }
                if (!$user || !$passOk) {
                    $error = 'ভুল ইমেইল/ইউজারনেম অথবা পাসওয়ার্ড!';
                } elseif (!empty($user['is_banned'])) {
                    $error = 'আপনার অ্যাকাউন্টটি সাময়িকভাবে স্থগিত করা হয়েছে।';
                } else {
                    $_SESSION['site_user_id']  = (int)$user['id'];
                    $_SESSION['user_id']       = (int)$user['id'];
                    $_SESSION['user_name']     = $user['name'];
                    $_SESSION['user_username'] = $user['username'] ?? '';
                    $_SESSION['user_phone']    = $user['phone'];
                    $_SESSION['user_email']    = $user['email'] ?? '';
                    $rawRedirect = trim((string)($_POST['redirect'] ?? $_GET['redirect'] ?? ''));
                    $redirect = ($rawRedirect !== '' && (strpos($rawRedirect, URLROOT) === 0 || strpos($rawRedirect, '/') === 0)) ? $rawRedirect : (URLROOT . '/user/panel');
                    header('Location: ' . $redirect);
                    exit;
                }
            }
        }

        $data = $this->baseLayoutData('ইউজার লগইন | User Panel');
        $data['error'] = $error;
        $data['success'] = $success;
        $data['redirect'] = $_POST['redirect'] ?? $_GET['redirect'] ?? '';
        $this->view('user/login', $data);
    }

    public function register() {
        if ($this->getLoggedInUserId() > 0) {
            header('Location: ' . URLROOT . '/user/panel');
            exit;
        }
        $this->ensureCustomerTable();
        require_once APPPATH . 'Helpers/EmailVerifyHelper.php';
        require_once APPPATH . 'Helpers/Mailer.php';
        $settings = $this->model('AdminModel')->getSettings();
        $verifyOn = \App\Helpers\EmailVerifyHelper::isEnabled($settings);
        $error = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name     = trim((string)($_POST['name'] ?? ''));
            $username = strtolower(trim((string)($_POST['username'] ?? '')));
            $email    = trim((string)($_POST['email'] ?? ''));
            $password = (string)($_POST['password'] ?? '');
            $phone    = null;

            if ($name === '' || $username === '' || $email === '' || strlen($password) < 4) {
                $error = 'নাম, ইউজারনেম, ইমেইল এবং কমপক্ষে ৪ অক্ষরের পাসওয়ার্ড দিন।';
            } elseif (!preg_match('/^[a-z0-9_-]{3,40}$/', $username)) {
                $error = 'ইউজারনেম ৩–৪০ অক্ষরের মধ্যে হতে হবে (শুধু ইংরেজি ছোট হাতের অক্ষর, সংখ্যা, - এবং _)।';
            } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $error = 'অনুগ্রহ করে একটি সঠিক ইমেইল ঠিকানা দিন।';
            } else {
                $client_ip = $_SERVER['HTTP_CLIENT_IP'] ?? $_SERVER['HTTP_X_FORWARDED_FOR'] ?? $_SERVER['REMOTE_ADDR'] ?? null;
                if ($client_ip && strpos($client_ip, ',') !== false) {
                    $client_ip = trim(explode(',', $client_ip)[0]);
                }
                $db = \Config\Database::pdoConnect();
                $stChk = $db->prepare("SELECT id, email, username FROM customer_users WHERE email = ? OR username = ? LIMIT 1");
                $stChk->execute([$email, $username]);
                $dup = $stChk->fetch(\PDO::FETCH_ASSOC);
                if ($dup) {
                    $error = (strtolower((string)($dup['email'] ?? '')) === strtolower($email)) ? 'এই ইমেইল দিয়ে আগেই অ্যাকাউন্ট খোলা হয়েছে!' : 'এই ইউজারনেমটি আগেই নেওয়া হয়েছে, অন্য একটি দিন।';
                } elseif ($verifyOn) {
                    if (true) {
                        try {
                            $code = \App\Helpers\EmailVerifyHelper::createCode($email, $name, '', password_hash($password, PASSWORD_DEFAULT));
                            $_SESSION['pending_reg_email']    = $email;
                            $_SESSION['pending_reg_name']     = $name;
                            $_SESSION['pending_reg_username'] = $username;
                            $_SESSION['pending_reg_redirect'] = trim((string)($_POST['redirect'] ?? $_GET['redirect'] ?? ''));
                            $subject = 'আপনার ভেরিফিকেশন কোড — ' . ($settings['site_title'] ?? 'RESPONSE WITH NUR-LAB');
                            $body    = \App\Helpers\EmailVerifyHelper::buildMessage($name, $code, $settings);
                            $sent    = false;
                            try {
                                $sent = \App\Helpers\Mailer::send($email, $subject, $body, $settings);
                            } catch (\Throwable $e) {
                                $sent = false;
                            }
                            if ($sent) {
                                header('Location: ' . URLROOT . '/user/verify');
                                exit;
                            }
                            $error = 'ভেরিফিকেশন ইমেইল পাঠানো সম্ভব হয়নি। অ্যাডমিন প্যানেলের SMTP সেটিংস যাচাই করুন।';
                        } catch (\Throwable $e) {
                            $error = 'ভেরিফিকেশন কোড তৈরি করা সম্ভব হয়নি, আবার চেষ্টা করুন।';
                        }
                    }
                } else {
                    try {
                        $st = $db->prepare("INSERT INTO customer_users (name, username, phone, email, password, ip_address) VALUES (?, ?, ?, ?, ?, ?)");
                        $st->execute([
                            $name,
                            $username,
                            null,
                            $email,
                            password_hash($password, PASSWORD_DEFAULT),
                            $client_ip,
                        ]);
                        $newId = (int)$db->lastInsertId();
                        $_SESSION['site_user_id'] = $newId;
                        $_SESSION['user_id']      = $newId;
                        $_SESSION['user_name']    = $name;
                        $_SESSION['user_username'] = $username;
                        $_SESSION['user_phone']   = '';
                        $_SESSION['user_email']   = $email;
                        $rawRedir = trim((string)($_POST['redirect'] ?? $_GET['redirect'] ?? ''));
                        $redir = ($rawRedir !== '' && (strpos($rawRedir, URLROOT) === 0 || strpos($rawRedir, '/') === 0)) ? $rawRedir : (URLROOT . '/user/panel');
                        header('Location: ' . $redir);
                        exit;
                    } catch (\PDOException $e) {
                        $error = 'এই মোবাইল নম্বর বা ইমেইল দিয়ে আগেই অ্যাকাউন্ট খোলা হয়েছে!';
                    }
                }
            }
        }

        $data = $this->baseLayoutData('নতুন অ্যাকাউন্ট তৈরি | Register');
        $data['error'] = $error;
        $data['verify_on'] = $verifyOn;
        $data['redirect'] = $_POST['redirect'] ?? $_GET['redirect'] ?? '';
        $this->view('user/register', $data);
    }

    public function verify() {
        if ($this->getLoggedInUserId() > 0) {
            header('Location: ' . URLROOT . '/user/panel');
            exit;
        }
        $this->ensureCustomerTable();
        require_once APPPATH . 'Helpers/EmailVerifyHelper.php';

        $email = trim((string)($_SESSION['pending_reg_email'] ?? ''));
        if ($email === '') {
            header('Location: ' . URLROOT . '/user/register');
            exit;
        }

        $error = '';
        $success = (string)($_SESSION['verify_success'] ?? '');
        if ($error === '' && !empty($_SESSION['verify_error'])) { $error = (string)$_SESSION['verify_error']; }
        unset($_SESSION['verify_success'], $_SESSION['verify_error']);

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $code = preg_replace('/\D/', '', (string)($_POST['code'] ?? ''));
            if (strlen($code) !== 6) {
                $error = 'অনুগ্রহ করে ৬ সংখ্যার ভেরিফিকেশন কোডটি দিন।';
            } else {
                $res = \App\Helpers\EmailVerifyHelper::check($email, $code);
                if (!empty($res['ok'])) {
                    $row = $res['row'];
                    $db = \Config\Database::pdoConnect();
                    try {
                        $client_ip = $_SERVER['HTTP_CLIENT_IP'] ?? $_SERVER['HTTP_X_FORWARDED_FOR'] ?? $_SERVER['REMOTE_ADDR'] ?? null;
                        if ($client_ip && strpos($client_ip, ',') !== false) {
                            $client_ip = trim(explode(',', $client_ip)[0]);
                        }
                        $pendingUn = !empty($_SESSION['pending_reg_username']) ? $_SESSION['pending_reg_username'] : null;
                        $st = $db->prepare("INSERT INTO customer_users (name, username, phone, email, password, ip_address) VALUES (?, ?, ?, ?, ?, ?)");
                        $st->execute([$row['name'], $pendingUn, null, $row['email'], $row['password_hash'], $client_ip]);
                        $newId = (int)$db->lastInsertId();
                        \App\Helpers\EmailVerifyHelper::clear($email);
                        unset($_SESSION['pending_reg_email'], $_SESSION['pending_reg_name']);
                        $_SESSION['site_user_id'] = $newId;
                        $_SESSION['user_id']      = $newId;
                        $_SESSION['user_name']    = $row['name'];
                        $_SESSION['user_phone']   = $row['phone'];
                        $_SESSION['user_email']   = $row['email'];
                        $_SESSION['user_panel_flash_success'] = 'আপনার ইমেইল সফলভাবে ভেরিফাই হয়েছে এবং অ্যাকাউন্ট তৈরি হয়েছে।';
                        header('Location: ' . URLROOT . '/user/panel');
                        exit;
                    } catch (\PDOException $e) {
                        $error = 'এই মোবাইল নম্বর বা ইমেইল দিয়ে আগেই অ্যাকাউন্ট খোলা হয়েছে!';
                    }
                } else {
                    $error = $res['error'];
                }
            }
        }

        $data = $this->baseLayoutData('ইমেইল ভেরিফিকেশন | Verify Email');
        $data['error'] = $error;
        $data['success'] = $success;
        $data['email'] = $email;
        $data['name'] = (string)($_SESSION['pending_reg_name'] ?? '');
        $this->view('user/verify', $data);
    }

    public function resend_code() {
        require_once APPPATH . 'Helpers/EmailVerifyHelper.php';
        require_once APPPATH . 'Helpers/Mailer.php';
        $email = trim((string)($_SESSION['pending_reg_email'] ?? ''));
        if ($email === '' || $_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . URLROOT . '/user/register');
            exit;
        }
        $settings = $this->model('AdminModel')->getSettings();
        $code = \App\Helpers\EmailVerifyHelper::resend($email);
        if ($code === '') {
            $_SESSION['verify_error'] = 'কোনো অপেক্ষমাণ রেজিস্ট্রেশন পাওয়া যায়নি। আবার রেজিস্টার করুন।';
            header('Location: ' . URLROOT . '/user/register');
            exit;
        }
        $name = (string)($_SESSION['pending_reg_name'] ?? '');
        $subject = 'আপনার নতুন ভেরিফিকেশন কোড — ' . ($settings['site_title'] ?? 'RESPONSE WITH NUR-LAB');
        $body = \App\Helpers\EmailVerifyHelper::buildMessage($name, $code, $settings);
        try {
            \App\Helpers\Mailer::send($email, $subject, $body, $settings);
            $_SESSION['verify_success'] = 'নতুন ভেরিফিকেশন কোড পাঠানো হয়েছে।';
        } catch (\Throwable $e) {
            $_SESSION['verify_error'] = 'কোড পাঠানো সম্ভব হয়নি। SMTP সেটিংস যাচাই করুন।';
        }
        header('Location: ' . URLROOT . '/user/verify');
        exit;
    }

    public function logout() {
        unset($_SESSION['site_user_id'], $_SESSION['user_id'], $_SESSION['user_name'], $_SESSION['user_phone'], $_SESSION['user_email']);
        header('Location: ' . URLROOT . '/user/login');
        exit;
    }

    public function panel() {
        require_once APPPATH . 'Helpers/UserSyncHelper.php';
        $this->ensureCustomerTable();

        $isAdmin = !empty($_SESSION['admin_id']);
        $previewUserId = isset($_GET['preview_user']) ? (int)$_GET['preview_user'] : 0;
        $loggedUserId = $this->getLoggedInUserId();

        if ($isAdmin && $previewUserId > 0) {
            $targetUserId = $previewUserId;
            $isAdminPreview = true;
        } elseif ($loggedUserId > 0) {
            $targetUserId = $loggedUserId;
            $isAdminPreview = false;
        } elseif ($isAdmin) {
            // Admin opened /user/panel directly without preview_user -> preview first user or empty demo
            $customers = $this->model('AdminModel')->getCustomers();
            $targetUserId = !empty($customers[0]['id']) ? (int)$customers[0]['id'] : 0;
            $isAdminPreview = true;
        } else {
            header('Location: ' . URLROOT . '/user/login?redirect=' . urlencode(URLROOT . '/user/panel'));
            exit;
        }

        $db = \Config\Database::pdoConnect();
        $user = null;
        if ($targetUserId > 0) {
            $st = $db->prepare("SELECT * FROM customer_users WHERE id = ? LIMIT 1");
            $st->execute([$targetUserId]);
            $user = $st->fetch(\PDO::FETCH_ASSOC);
        }

        if (!$user && !$isAdminPreview) {
            unset($_SESSION['user_id']);
            header('Location: ' . URLROOT . '/user/login');
            exit;
        }

        $flashSuccess = '';
        $flashError = '';

        // Handle profile update or bookmark deletion (only for logged-in user, not read-only preview unless own account)
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && !$isAdminPreview && $user) {
            $action = $_POST['action'] ?? '';
            if ($action === 'update_profile') {
                $name  = trim((string)($_POST['name'] ?? ''));
                $email = trim((string)($_POST['email'] ?? ''));
                $pass  = (string)($_POST['password'] ?? '');
                $avatar = trim((string)($_POST['avatar'] ?? ''));
                $phone = trim((string)($_POST['phone'] ?? ''));
                $bio = trim((string)($_POST['bio'] ?? ''));
                $occupation = trim((string)($_POST['occupation'] ?? ''));
                $address = trim((string)($_POST['address'] ?? ''));
                $fb = trim((string)($_POST['facebook_url'] ?? ''));
                $tw = trim((string)($_POST['twitter_url'] ?? ''));
                $yt = trim((string)($_POST['youtube_url'] ?? ''));
                $li = trim((string)($_POST['linkedin_url'] ?? ''));
                $ig = trim((string)($_POST['instagram_url'] ?? ''));
                $tg = trim((string)($_POST['telegram_url'] ?? ''));
                $web = trim((string)($_POST['website_url'] ?? ''));
                $education   = trim((string)($_POST['education'] ?? ''));
                $institution = trim((string)($_POST['institution'] ?? ''));
                $dob         = trim((string)($_POST['date_of_birth'] ?? ''));
                $gender      = trim((string)($_POST['gender'] ?? ''));
                $nidNumber   = trim((string)($_POST['nid_number'] ?? ''));
                $skills      = trim((string)($_POST['skills'] ?? ''));

                if (mb_strlen($avatar) > 500) { $avatar = mb_substr($avatar, 0, 500); }
                if (mb_strlen($occupation) > 150) { $occupation = mb_substr($occupation, 0, 150); }
                if (mb_strlen($address) > 255) { $address = mb_substr($address, 0, 255); }
                if (mb_strlen($bio) > 2000) { $bio = mb_substr($bio, 0, 2000); }
                if (mb_strlen($education) > 200) { $education = mb_substr($education, 0, 200); }
                if (mb_strlen($institution) > 200) { $institution = mb_substr($institution, 0, 200); }
                if (mb_strlen($nidNumber) > 50) { $nidNumber = mb_substr($nidNumber, 0, 50); }
                if (mb_strlen($skills) > 255) { $skills = mb_substr($skills, 0, 255); }
                if ($gender !== '' && !in_array($gender, ['পুরুষ', 'মহিলা', 'অন্যান্য'], true)) { $gender = ''; }
                $dobValid = true;
                if ($dob !== '') {
                    $dobDate = \DateTime::createFromFormat('Y-m-d', $dob);
                    if (!$dobDate || $dobDate->format('Y-m-d') !== $dob) {
                        $dobValid = false;
                    }
                }
                foreach (['fb' => &$fb, 'tw' => &$tw, 'yt' => &$yt, 'li' => &$li, 'ig' => &$ig, 'tg' => &$tg, 'web' => &$web] as &$linkRef) {
                    if (mb_strlen($linkRef) > 255) { $linkRef = mb_substr($linkRef, 0, 255); }
                }
                unset($linkRef);

                if ($name === '') {
                    $flashError = 'নাম খালি রাখা যাবে না।';
                } elseif ($phone === '') {
                    $flashError = 'মোবাইল নম্বর খালি রাখা যাবে না।';
                } elseif (!$dobValid) {
                    $flashError = 'জন্মতারিখ সঠিক ফরম্যাটে দিন (যেমন 2000-01-31)।';
                } else {
                    try {
                        $stChk = $db->prepare("SELECT id FROM customer_users WHERE phone = ? AND id <> ? LIMIT 1");
                        $stChk->execute([$phone, $targetUserId]);
                        if ($stChk->fetchColumn()) {
                            throw new \PDOException('duplicate phone');
                        }

                        $profileFields = [
                            'name' => $name,
                            'phone' => $phone,
                            'email' => $email !== '' ? $email : null,
                            'avatar' => $avatar !== '' ? $avatar : null,
                            'bio' => $bio !== '' ? $bio : null,
                            'occupation' => $occupation !== '' ? $occupation : null,
                            'address' => $address !== '' ? $address : null,
                            'facebook_url' => $fb !== '' ? $fb : null,
                            'twitter_url' => $tw !== '' ? $tw : null,
                            'youtube_url' => $yt !== '' ? $yt : null,
                            'linkedin_url' => $li !== '' ? $li : null,
                            'instagram_url' => $ig !== '' ? $ig : null,
                            'telegram_url' => $tg !== '' ? $tg : null,
                            'website_url' => $web !== '' ? $web : null,
                            'education' => $education !== '' ? $education : null,
                            'institution' => $institution !== '' ? $institution : null,
                            'date_of_birth' => ($dob !== '' && $dobValid) ? $dob : null,
                            'gender' => $gender !== '' ? $gender : null,
                            'nid_number' => $nidNumber !== '' ? $nidNumber : null,
                            'skills' => $skills !== '' ? $skills : null,
                        ];

                        if ($pass !== '') {
                            $profileFields['password'] = password_hash($pass, PASSWORD_DEFAULT);
                        }

                        $setParts = [];
                        $bindValues = [];
                        foreach ($profileFields as $col => $val) {
                            $setParts[] = "`{$col}` = ?";
                            $bindValues[] = $val;
                        }
                        $bindValues[] = $targetUserId;
                        $st = $db->prepare("UPDATE customer_users SET " . implode(', ', $setParts) . " WHERE id = ?");
                        $st->execute($bindValues);

                        $_SESSION['user_name'] = $name;
                        $_SESSION['user_email'] = $email;
                        $_SESSION['user_avatar'] = $avatar;
                        $flashSuccess = 'প্রোফাইল তথ্য সফলভাবে আপডেট করা হয়েছে।';
                        $st = $db->prepare("SELECT * FROM customer_users WHERE id = ? LIMIT 1");
                        $st->execute([$targetUserId]);
                        $user = $st->fetch(\PDO::FETCH_ASSOC);
                    } catch (\PDOException $e) {
                        $flashError = 'এই মোবাইল নম্বর বা ইমেইলটি অন্য অ্যাকাউন্টে ব্যবহৃত হচ্ছে।';
                    }
                }
            } elseif ($action === 'update_author_slug') {
                $rawSlug = trim((string)($_POST['author_slug'] ?? ''));
                if (!\App\Helpers\AuthorRequestHelper::isApprovedAuthor($targetUserId)) {
                    $flashError = 'শুধুমাত্র অনুমোদিত লেখক নিজের ইউজারনেম পরিবর্তন করতে পারবেন।';
                } else {
                    $slugResult = \App\Helpers\AuthorRequestHelper::setAuthorSlug($targetUserId, $rawSlug);
                    if (!empty($slugResult['ok'])) {
                        $flashSuccess = 'আপনার পাবলিক ইউজারনেম সফলভাবে সংরক্ষণ করা হয়েছে: ' . $slugResult['slug'];
                    } else {
                        $flashError = $slugResult['error'];
                    }
                }
            } elseif ($action === 'delete_quran_bm') {
                $s = (int)($_POST['surah_num'] ?? 0);
                $a = (int)($_POST['ayah_num'] ?? 0);
                $db->prepare("DELETE FROM user_quran_bookmarks WHERE user_id = ? AND surah_num = ? AND ayah_num = ?")->execute([$targetUserId, $s, $a]);
                $flashSuccess = 'কুরআন বুকমার্ক মুছে ফেলা হয়েছে।';
            } elseif ($action === 'delete_quran_note') {
                $s = (int)($_POST['surah_num'] ?? 0);
                $a = (int)($_POST['ayah_num'] ?? 0);
                $db->prepare("DELETE FROM user_quran_notes WHERE user_id = ? AND surah_num = ? AND ayah_num = ?")->execute([$targetUserId, $s, $a]);
                $flashSuccess = 'আয়াত নোট মুছে ফেলা হয়েছে।';
            } elseif ($action === 'delete_hadith_bm') {
                $id = (int)($_POST['id'] ?? 0);
                $db->prepare("DELETE FROM user_hadith_bookmarks WHERE user_id = ? AND id = ?")->execute([$targetUserId, $id]);
                $flashSuccess = 'হাদিস বুকমার্ক মুছে ফেলা হয়েছে।';
            } elseif ($action === 'delete_post_bm') {
                $pid = (int)($_POST['post_id'] ?? 0);
                $db->prepare("DELETE FROM user_post_bookmarks WHERE user_id = ? AND post_id = ?")->execute([$targetUserId, $pid]);
                $flashSuccess = 'আর্টিকেল বুকমার্ক মুছে ফেলা হয়েছে।';
            } elseif ($action === 'delete_post_highlight') {
                $hid = (int)($_POST['id'] ?? 0);
                require_once APPPATH . 'Helpers/UserSyncHelper.php';
                \App\Helpers\UserSyncHelper::deletePostHighlight($targetUserId, $hid);
                $flashSuccess = 'মার্ক করা অংশটি মুছে ফেলা হয়েছে।';
            } elseif ($action === 'mark_notifications_read') {
                require_once APPPATH . 'Helpers/NotifyHelper.php';
                \App\Helpers\NotifyHelper::markAllRead($targetUserId);
                $flashSuccess = 'সব নোটিফিকেশন পঠিত হিসেবে চিহ্নিত করা হয়েছে।';
            } elseif ($action === 'delete_notification') {
                require_once APPPATH . 'Helpers/NotifyHelper.php';
                \App\Helpers\NotifyHelper::delete($targetUserId, (int)($_POST['id'] ?? 0));
                $flashSuccess = 'নোটিফিকেশনটি মুছে ফেলা হয়েছে।';
            } elseif ($action === 'community_send') {
                require_once APPPATH . 'Helpers/CommunityHelper.php';
                $cSettings = \App\Helpers\CommunityHelper::settings($this->model('AdminModel')->getSettings());
                $msg = trim((string)($_POST['message'] ?? ''));
                if (!$cSettings['enabled']) {
                    $_SESSION['user_panel_flash_error'] = 'কমিউনিটি মেসেজিং বর্তমানে বন্ধ আছে।';
                } elseif ($msg === '') {
                    $_SESSION['user_panel_flash_error'] = 'মেসেজ খালি রাখা যাবে না।';
                } else {
                    $verdict = \App\Helpers\CommunityHelper::moderate($msg, $cSettings);
                    if (!$verdict['ok']) {
                        $_SESSION['user_panel_flash_error'] = $verdict['error'];
                    } else {
                        $saved = \App\Helpers\CommunityHelper::add($targetUserId, (string)($user['name'] ?? ''), $msg, $verdict['hidden']);
                        if ($saved === null) {
                            $_SESSION['user_panel_flash_error'] = 'মেসেজ পাঠানো সম্ভব হয়নি, আবার চেষ্টা করুন।';
                        } else {
                            $_SESSION['user_panel_flash_success'] = $verdict['hidden']
                                ? 'আপনার মেসেজটি মডারেশনে আটকে দেওয়া হয়েছে।'
                                : 'মেসেজ পাঠানো হয়েছে।';
                        }
                    }
                }
                header('Location: ' . URLROOT . '/user/community');
                exit;
            } elseif ($action === 'community_report') {
                require_once APPPATH . 'Helpers/CommunityHelper.php';
                $messageId = (int)($_POST['message_id'] ?? 0);
                $reason    = trim((string)($_POST['reason'] ?? ''));
                $res = \App\Helpers\CommunityHelper::report($messageId, $targetUserId, (string)($user['name'] ?? ''), $reason);
                if (!empty($res['ok'])) {
                    $_SESSION['user_panel_flash_success'] = !empty($res['already'])
                        ? 'আপনি ইতিমধ্যে এই মেসেজটি রিপোর্ট করেছেন।'
                        : 'রিপোর্টটি অ্যাডমিনের কাছে পাঠানো হয়েছে।';
                } else {
                    $err = (string)($res['error'] ?? 'db');
                    if ($err === 'own_message') {
                        $_SESSION['user_panel_flash_error'] = 'নিজের মেসেজ রিপোর্ট করা যাবে না।';
                    } elseif ($err === 'not_found') {
                        $_SESSION['user_panel_flash_error'] = 'মেসেজটি পাওয়া যায়নি।';
                    } else {
                        $_SESSION['user_panel_flash_error'] = 'রিপোর্ট পাঠানো সম্ভব হয়নি, আবার চেষ্টা করুন।';
                    }
                }
                header('Location: ' . URLROOT . '/user/community');
                exit;
            } elseif ($action === 'ibadat_prayer') {
                require_once APPPATH . 'Helpers/IbadatHelper.php';
                $date = (string)($_POST['log_date'] ?? '');
                $waqt = (string)($_POST['waqt'] ?? '');
                $done = !empty($_POST['done']);
                $ok = \App\Helpers\IbadatHelper::setPrayer($targetUserId, $date, $waqt, $done);
                $_SESSION[$ok ? 'user_panel_flash_success' : 'user_panel_flash_error'] =
                    $ok ? 'নামাজের হিসাব সংরক্ষণ করা হয়েছে।' : 'সংরক্ষণ করা সম্ভব হয়নি।';
                header('Location: ' . URLROOT . '/user/ibadat?view=namaz');
                exit;
            } elseif ($action === 'ibadat_fast') {
                require_once APPPATH . 'Helpers/IbadatHelper.php';
                $date   = (string)($_POST['log_date'] ?? '');
                $status = (string)($_POST['status'] ?? '');
                $ok = \App\Helpers\IbadatHelper::setFast($targetUserId, $date, $status);
                $_SESSION[$ok ? 'user_panel_flash_success' : 'user_panel_flash_error'] =
                    $ok ? 'রোজার হিসাব সংরক্ষণ করা হয়েছে।' : 'সংরক্ষণ করা সম্ভব হয়নি।';
                header('Location: ' . URLROOT . '/user/ibadat?view=roja');
                exit;
            } elseif ($action === 'ibadat_start') {
                require_once APPPATH . 'Helpers/IbadatHelper.php';
                $mode = (string)($_POST['start_mode'] ?? 'today');
                if ($mode === 'off') {
                    $ok = \App\Helpers\IbadatHelper::setTrackingEnabled($targetUserId, false);
                    $_SESSION[$ok ? 'user_panel_flash_success' : 'user_panel_flash_error'] =
                        $ok ? 'ইবাদত ট্র্যাকিং বন্ধ করা হয়েছে।' : 'পরিবর্তন করা সম্ভব হয়নি।';
                } elseif ($mode === 'on') {
                    $ok = \App\Helpers\IbadatHelper::setTrackingEnabled($targetUserId, true);
                    if ($ok && empty(\App\Helpers\IbadatHelper::trackingStart($targetUserId))) {
                        $ok = \App\Helpers\IbadatHelper::setTrackingStart($targetUserId, \App\Helpers\IbadatHelper::today());
                    }
                    $_SESSION[$ok ? 'user_panel_flash_success' : 'user_panel_flash_error'] =
                        $ok ? 'ইবাদত ট্র্যাকিং চালু করা হয়েছে।' : 'পরিবর্তন করা সম্ভব হয়নি।';
                } elseif ($mode === 'clear') {
                    $ok = \App\Helpers\IbadatHelper::setTrackingStart($targetUserId, '');
                    $_SESSION[$ok ? 'user_panel_flash_success' : 'user_panel_flash_error'] =
                        $ok ? 'ট্র্যাকিং শুরুর তারিখ সরানো হয়েছে।' : 'পরিবর্তন করা সম্ভব হয়নি।';
                } else {
                    $date = $mode === 'custom' ? (string)($_POST['start_date'] ?? '') : \App\Helpers\IbadatHelper::today();
                    if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $date)) {
                        $_SESSION['user_panel_flash_error'] = 'সঠিক তারিখ নির্বাচন করুন।';
                    } else {
                        $ok = \App\Helpers\IbadatHelper::setTrackingStart($targetUserId, $date);
                        if ($ok) { \App\Helpers\IbadatHelper::setTrackingEnabled($targetUserId, true); }
                        $_SESSION[$ok ? 'user_panel_flash_success' : 'user_panel_flash_error'] =
                            $ok ? ($mode === 'restart'
                                    ? 'ট্র্যাকিং আজ থেকে আবার শুরু হয়েছে।'
                                    : 'ট্র্যাকিং শুরুর তারিখ সংরক্ষণ করা হয়েছে।')
                                : 'সংরক্ষণ করা সম্ভব হয়নি।';
                    }
                }
                header('Location: ' . URLROOT . '/user/ibadat?view=report');
                exit;
            } elseif ($action === 'quran_plan_save') {
                require_once APPPATH . 'Helpers/UserPanelHelper.php';
                $ok = \App\Helpers\UserPanelHelper::savePlan($targetUserId, [
                    'daily_goal'  => (int)($_POST['daily_goal'] ?? 0),
                    'khatm_days'  => (int)($_POST['khatm_days'] ?? 0),
                    'start_surah' => (int)($_POST['start_surah'] ?? 1),
                    'start_ayah'  => (int)($_POST['start_ayah'] ?? 1),
                    'start_date'  => (string)($_POST['start_date'] ?? ''),
                ]);
                $_SESSION[$ok ? 'user_panel_flash_success' : 'user_panel_flash_error'] =
                    $ok ? 'পড়ার প্ল্যান সংরক্ষণ করা হয়েছে।' : 'প্ল্যান সংরক্ষণ করা সম্ভব হয়নি।';
                header('Location: ' . URLROOT . '/user/quran_plan');
                exit;
            } elseif ($action === 'dua_add') {
                require_once APPPATH . 'Helpers/UserPanelHelper.php';
                $ok = \App\Helpers\UserPanelHelper::addDua($targetUserId, $_POST);
                $_SESSION[$ok ? 'user_panel_flash_success' : 'user_panel_flash_error'] =
                    $ok ? 'দুআটি সংগ্রহে যোগ করা হয়েছে।' : 'দুআ যোগ করা সম্ভব হয়নি — শিরোনাম লিখুন।';
                header('Location: ' . URLROOT . '/user/duas');
                exit;
            } elseif ($action === 'dua_preset') {
                require_once APPPATH . 'Helpers/UserPanelHelper.php';
                $ok = \App\Helpers\UserPanelHelper::addPresetDua($targetUserId, (string)($_POST['preset_key'] ?? ''));
                $_SESSION[$ok ? 'user_panel_flash_success' : 'user_panel_flash_error'] =
                    $ok ? 'দুআটি সংগ্রহে যোগ করা হয়েছে।' : 'দুআ যোগ করা সম্ভব হয়নি।';
                header('Location: ' . URLROOT . '/user/duas');
                exit;
            } elseif ($action === 'dua_delete') {
                require_once APPPATH . 'Helpers/UserPanelHelper.php';
                $ok = \App\Helpers\UserPanelHelper::deleteDua($targetUserId, (int)($_POST['dua_id'] ?? 0));
                $_SESSION[$ok ? 'user_panel_flash_success' : 'user_panel_flash_error'] =
                    $ok ? 'দুআটি মুছে ফেলা হয়েছে।' : 'মুছে ফেলা সম্ভব হয়নি।';
                header('Location: ' . URLROOT . '/user/duas');
                exit;
            } elseif ($action === 'dua_favorite') {
                require_once APPPATH . 'Helpers/UserPanelHelper.php';
                \App\Helpers\UserPanelHelper::toggleFavorite($targetUserId, (int)($_POST['dua_id'] ?? 0));
                header('Location: ' . URLROOT . '/user/duas');
                exit;
            } elseif ($action === 'settings_save') {
                require_once APPPATH . 'Helpers/UserPanelHelper.php';
                $ok = \App\Helpers\UserPanelHelper::saveSettings($targetUserId, $_POST);
                $_SESSION[$ok ? 'user_panel_flash_success' : 'user_panel_flash_error'] =
                    $ok ? 'সেটিংস সংরক্ষণ করা হয়েছে।' : 'সেটিংস সংরক্ষণ করা সম্ভব হয়নি।';
                header('Location: ' . URLROOT . '/user/settings');
                exit;
            } elseif ($action === 'change_password') {
                $cur = (string)($_POST['current_password'] ?? '');
                $new = (string)($_POST['new_password'] ?? '');
                $rep = (string)($_POST['confirm_password'] ?? '');
                $stored = (string)($user['password'] ?? '');
                $valid = ($stored !== '' && password_verify($cur, $stored)) || ($stored !== '' && ($stored === $cur || $stored === md5($cur)));
                if (!$valid) {
                    $_SESSION['user_panel_flash_error'] = 'বর্তমান পাসওয়ার্ড সঠিক নয়।';
                } elseif (strlen($new) < 6) {
                    $_SESSION['user_panel_flash_error'] = 'নতুন পাসওয়ার্ড অন্তত ৬ অক্ষরের হতে হবে।';
                } elseif ($new !== $rep) {
                    $_SESSION['user_panel_flash_error'] = 'নতুন পাসওয়ার্ড ও নিশ্চিতকরণ মিলছে না।';
                } else {
                    try {
                        $dbPw = \Config\Database::pdoConnect();
                        $dbPw->prepare("UPDATE customer_users SET password = ? WHERE id = ?")
                             ->execute([password_hash($new, PASSWORD_DEFAULT), (int)$targetUserId]);
                        $_SESSION['user_panel_flash_success'] = 'পাসওয়ার্ড পরিবর্তন করা হয়েছে।';
                    } catch (\Throwable $e) {
                        $_SESSION['user_panel_flash_error'] = 'পাসওয়ার্ড পরিবর্তন করা সম্ভব হয়নি।';
                    }
                }
                header('Location: ' . URLROOT . '/user/settings');
                exit;
            } elseif ($action === 'ask_question') {
                $qText = trim((string)($_POST['question'] ?? ''));
                $catId = !empty($_POST['category_id']) ? (int)$_POST['category_id'] : null;
                if (mb_strlen($qText) < 10) {
                    $flashError = 'প্রশ্নটি অন্তত ১০ অক্ষরের হতে হবে।';
                } else {
                    $qData = [
                        'user_id' => $targetUserId,
                        'name' => $user['name'] ?? 'ব্যবহারকারী',
                        'email' => $user['email'] ?? '',
                        'question' => $qText,
                        'category_id' => $catId,
                    ];
                    if ($this->model('AdminModel')->addUserQuestion($qData)) {
                        $_SESSION['user_panel_flash_success'] = 'আপনার প্রশ্নটি সফলভাবে জমা দেওয়া হয়েছে! উত্তর দেওয়া হলে এখানে দেখতে পাবেন।';
                        header('Location: ' . URLROOT . '/user/panel');
                        exit;
                    } else {
                        $flashError = 'প্রশ্ন জমা দেওয়া সম্ভব হয়নি, আবার চেষ্টা করুন।';
                    }
                }
            }
        }

        $quranState = $targetUserId > 0 ? \App\Helpers\UserSyncHelper::getQuranState($targetUserId) : ['bookmarks' => [], 'notes' => [], 'hifz' => [], 'last_read' => null];
        $hadithBookmarks = $targetUserId > 0 ? \App\Helpers\UserSyncHelper::getHadithBookmarks($targetUserId) : [];

        $qaBookmarkIds = [];
        $myQuestions = [];
        $bookmarkedQuestions = [];
        if ($targetUserId > 0) {
            try {
                $qaBookmarkIds = $this->model('AdminModel')->getBookmarkedQuestionIds($targetUserId);
            } catch (\Throwable $e) {}
            try {
                // Strictly by user_id so a user never sees another person's question
                // (an email match could pull in a guest/imported question).
                $stQ = $db->prepare("SELECT q.*, c.name as category_name FROM user_questions q LEFT JOIN question_categories c ON q.category_id = c.id WHERE q.user_id = ? ORDER BY q.created_at DESC");
                $stQ->execute([$targetUserId]);
                $myQuestions = $stQ->fetchAll(\PDO::FETCH_ASSOC);
            } catch (\Throwable $e) {}
            try {
                $stB = $db->prepare("SELECT q.*, c.name as category_name FROM customer_bookmarked_questions b JOIN user_questions q ON b.question_id = q.id LEFT JOIN question_categories c ON q.category_id = c.id WHERE b.user_id = ? ORDER BY b.created_at DESC");
                $stB->execute([$targetUserId]);
                $bookmarkedQuestions = $stB->fetchAll(\PDO::FETCH_ASSOC);
            } catch (\Throwable $e) {}
        }

        $data = $this->baseLayoutData('ইউজার প্যানেল | User Dashboard');
        $data['user'] = $user ?: ['id' => 0, 'name' => 'ডেমো প্রিভিউ', 'phone' => '-', 'email' => '-'];
        $data['is_admin_preview'] = $isAdminPreview;
        $data['all_customers'] = $isAdmin ? $this->model('AdminModel')->getCustomers() : [];
        $data['quran_state'] = $quranState;
        $data['hadith_bookmarks'] = $hadithBookmarks;
        $data['qa_bookmark_count'] = count($qaBookmarkIds);
        $data['my_questions'] = $myQuestions;
        $data['bookmarked_questions'] = $bookmarkedQuestions;

        // Article bookmarks & saved text highlights
        require_once APPPATH . 'Helpers/UserSyncHelper.php';
        $postBookmarks  = $targetUserId > 0 ? \App\Helpers\UserSyncHelper::getPostBookmarks($targetUserId) : [];
        $postHighlights = $targetUserId > 0 ? \App\Helpers\UserSyncHelper::getPostHighlights($targetUserId) : [];
        $data['post_bookmarks']      = $postBookmarks;
        $data['post_highlights']     = $postHighlights;
        $data['post_bookmark_count'] = count($postBookmarks);
        $data['post_highlight_count'] = count($postHighlights);

        // In-panel notifications (needed by the widgets below)
        require_once APPPATH . 'Helpers/NotifyHelper.php';
        $notifications = $targetUserId > 0 ? \App\Helpers\NotifyHelper::forUser($targetUserId, 40) : [];
        $data['notifications']        = $notifications;
        $data['notification_unread']  = $targetUserId > 0 ? \App\Helpers\NotifyHelper::unreadCount($targetUserId) : 0;

        /* ------------------------------------------------------------------
         | Dashboard widgets
         * ------------------------------------------------------------------ */
        $tzD = new \DateTimeZone('Asia/Dhaka');
        $activity = [];
        $activityDays = [];
        $pushAct = function ($at, $icon, $color, $text, $link) use (&$activity, &$activityDays, $tzD) {
            $at = trim((string)$at);
            if ($at === '' || strpos($at, '0000-00-00') === 0) return;
            $ts = strtotime($at);
            if (!$ts) return;
            $activity[] = ['ts' => $ts, 'icon' => $icon, 'color' => $color, 'text' => $text, 'link' => $link];
            $day = (new \DateTime('@' . $ts))->setTimezone($tzD)->format('Y-m-d');
            $activityDays[$day] = true;
        };

        foreach (($quranState['bookmarks'] ?? []) as $bm) {
            $s = (int)($bm['surah'] ?? 0);
            $a = (int)($bm['ayah'] ?? 0);
            $pushAct(date('Y-m-d H:i:s', (int)round(((int)($bm['ts'] ?? 0)) / 1000)), 'fa-star', '#b45309',
                'কুরআন আয়াত বুকমার্ক: ' . (($bm['surahName'] ?? '') ?: ('সূরা ' . $s)) . ' (' . $s . ':' . $a . ')',
                URLROOT . '/quran/' . $s . '/' . $a);
        }
        foreach ($hadithBookmarks as $hb) {
            $pushAct($hb['created_at'] ?? '', 'fa-bookmark', '#1d4ed8',
                'হাদিস বুকমার্ক: ' . (($hb['book_name'] ?? '') ?: ($hb['book_key'] ?? '')) . ' — #' . ($hb['hadith_num'] ?? ''),
                URLROOT . '/hadith/' . rawurlencode((string)($hb['book_key'] ?? '')) . '/1');
        }
        foreach ($postBookmarks as $pb) {
            $pushAct($pb['bookmarked_at'] ?? '', 'fa-bookmark', '#0f766e',
                'আর্টিকেল বুকমার্ক: ' . mb_substr((string)($pb['title'] ?? ''), 0, 60),
                URLROOT . '/' . rawurlencode((string)($pb['slug'] ?? '')));
        }
        foreach ($postHighlights as $ph) {
            $pushAct($ph['created_at'] ?? '', 'fa-highlighter', '#ca8a04',
                'লেখা মার্ক করেছেন: “' . mb_substr(trim((string)($ph['quote'] ?? '')), 0, 50) . '”',
                URLROOT . '/' . rawurlencode((string)($ph['slug'] ?? '')));
        }
        foreach ($notifications as $n) {
            $pushAct($n['created_at'] ?? '', 'fa-bell', '#dc2626', (string)($n['title'] ?? 'নোটিফিকেশন'), URLROOT . '/user/notifications');
        }
        foreach ($myQuestions as $mq) {
            $pushAct($mq['created_at'] ?? '', 'fa-circle-question', '#db2777',
                'প্রশ্ন জমা দিয়েছেন: ' . mb_substr((string)($mq['question'] ?? ''), 0, 50), URLROOT . '/user/questions');
            if (($mq['status'] ?? '') === 'answered' && !empty($mq['answered_at'])) {
                $pushAct($mq['answered_at'], 'fa-circle-check', '#059669',
                    'উত্তর পেয়েছেন: ' . mb_substr((string)($mq['question'] ?? ''), 0, 50), URLROOT . '/question/' . (int)($mq['id'] ?? 0));
            }
        }
        $qLastReadCtrl = $quranState['last_read'] ?? null;
        if (!empty($qLastReadCtrl)) {
            $pushAct(date('Y-m-d H:i:s', (int)round(((int)($qLastReadCtrl['ts'] ?? 0)) / 1000)), 'fa-book-open', '#0f766e',
                'কুরআন পড়েছেন: ' . (($qLastReadCtrl['surahName'] ?? '') ?: ('সূরা ' . (int)($qLastReadCtrl['surah'] ?? 0))) . ' — আয়াত ' . (int)($qLastReadCtrl['ayah'] ?? 0),
                URLROOT . '/quran/' . (int)($qLastReadCtrl['surah'] ?? 0) . '/' . (int)($qLastReadCtrl['ayah'] ?? 0));
        }
        usort($activity, function ($x, $y) { return $y['ts'] <=> $x['ts']; });
        $data['activity_timeline'] = array_slice($activity, 0, 8);

        // Reading streak (consecutive days with at least one activity)
        $todayKey = (new \DateTime('now', $tzD))->format('Y-m-d');
        $cursor = new \DateTime('now', $tzD);
        if (!isset($activityDays[$todayKey])) {
            $cursor->modify('-1 day');
        }
        $streak = 0;
        while (isset($activityDays[$cursor->format('Y-m-d')]) && $streak < 3650) {
            $streak++;
            $cursor->modify('-1 day');
        }
        $data['read_streak'] = $streak;
        $data['active_today'] = isset($activityDays[$todayKey]);

        // Quran memorisation / engagement progress
        $totalAyahs = 6236;
        $hifzCount  = count($quranState['hifz'] ?? []);
        $data['quran_total_ayahs'] = $totalAyahs;
        $data['quran_hifz_count']  = $hifzCount;
        $data['quran_progress_pct'] = $totalAyahs > 0 ? round(($hifzCount / $totalAyahs) * 100, 2) : 0;
        $data['quran_touched'] = count($quranState['bookmarks'] ?? []) + count($quranState['notes'] ?? []) + $hifzCount;

        // Latest published articles
        $recentPosts = [];
        try {
            $stR = $db->query("SELECT id, title, slug, excerpt, featured_image, created_at FROM posts WHERE status = 'published' ORDER BY created_at DESC LIMIT 4");
            $recentPosts = $stR->fetchAll(\PDO::FETCH_ASSOC);
        } catch (\Throwable $e) {}
        $data['recent_posts'] = $recentPosts;

        // Profile completeness (based on existing profile fields only)
        $completenessFields = [
            'name' => 'নাম', 'phone' => 'মোবাইল', 'email' => 'ইমেইল', 'avatar' => 'ছবি',
            'bio' => 'বায়ো', 'occupation' => 'পেশা', 'address' => 'ঠিকানা',
            'education' => 'শিক্ষা', 'skills' => 'দক্ষতা',
        ];
        $filled = 0;
        $missing = [];
        foreach ($completenessFields as $f => $label) {
            if (trim((string)($user[$f] ?? '')) !== '') { $filled++; } else { $missing[] = $label; }
        }
        $data['profile_completeness'] = (int)round(($filled / max(1, count($completenessFields))) * 100);
        $data['profile_missing'] = $missing;

        // Prayer times (API backed, cached per day)
        $data['prayer'] = null;
        try {
            require_once APPPATH . 'Helpers/PrayerTimesHelper.php';
            $data['prayer'] = \App\Helpers\PrayerTimesHelper::forWidget($data['settings'] ?? []);
        } catch (\Throwable $e) {
            error_log('User::panel prayer widget error: ' . $e->getMessage());
        }

        $data['question_categories'] = $this->model('AdminModel')->getQuestionCategories();

        // Community group chat
        require_once APPPATH . 'Helpers/CommunityHelper.php';
        $communitySettings = \App\Helpers\CommunityHelper::settings($data['settings'] ?? []);
        try { \App\Helpers\CommunityHelper::purge($communitySettings['retention_days']); } catch (\Throwable $e) {}
        $communityMessages = $communitySettings['read_enabled'] ? \App\Helpers\CommunityHelper::messages(0, 80) : [];
        $data['community'] = [
            'settings'   => $communitySettings,
            'messages'   => array_map(function ($r) use ($targetUserId) {
                return \App\Helpers\CommunityHelper::present($r, $targetUserId);
            }, $communityMessages),
            'count'      => \App\Helpers\CommunityHelper::count(),
            'active_now' => \App\Helpers\CommunityHelper::activeNow(),
            'users'      => \App\Helpers\CommunityHelper::totalUsers(),
        ];

        // ইবাদত — নামাজ, রোজা, জিকির
        require_once APPPATH . 'Helpers/IbadatHelper.php';
        $ibadatToday = \App\Helpers\IbadatHelper::today();
        $ibadatDhikr = \App\Helpers\IbadatHelper::dayDhikr($targetUserId);

        // হিজরি ক্যালেন্ডার (এপিআইয়ের সাথে সামঞ্জস্যপূর্ণ)
        $hijriSummary = \App\Helpers\IbadatHelper::hijriSummary();
        $hYear  = (int)($_GET['hy'] ?? $hijriSummary['year']);
        $hMonth = (int)($_GET['hm'] ?? $hijriSummary['month']);
        $hijriCalendar = \App\Helpers\IbadatHelper::hijriMonth($hYear, $hMonth);

        $data['ibadat'] = [
            'today'   => $ibadatToday,
            'today_label' => \App\Helpers\IbadatHelper::bnDate($ibadatToday),
            'prayers' => \App\Helpers\IbadatHelper::dayPrayers($targetUserId),
            'fast'    => \App\Helpers\IbadatHelper::dayFast($targetUserId),
            'dhikr'   => $ibadatDhikr,
            'reports' => \App\Helpers\IbadatHelper::allReports($targetUserId),
            'hijri'   => $hijriSummary,
            'started_on' => \App\Helpers\IbadatHelper::trackingStart($targetUserId),
            'tracking_enabled' => \App\Helpers\IbadatHelper::trackingEnabled($targetUserId),
            'calendar' => $hijriCalendar,
            'weekday_labels' => \App\Helpers\IbadatHelper::HIJRI_WEEKDAYS,
            'names'   => [
                'prayers' => \App\Helpers\IbadatHelper::PRAYERS,
                'dhikr'   => \App\Helpers\IbadatHelper::DHIKR,
            ],
        ];

        // পড়ার প্ল্যান, দুআর সংগ্রহ, প্যানেল সেটিংস ও আমার মন্তব্য
        require_once APPPATH . 'Helpers/UserPanelHelper.php';
        $qLastReadForPlan = $quranState['last_read'] ?? null;
        $data['quran_plan'] = \App\Helpers\UserPanelHelper::plan($targetUserId);
        $data['quran_plan_progress'] = \App\Helpers\UserPanelHelper::planProgress($targetUserId, $qLastReadForPlan);
        $data['duas'] = \App\Helpers\UserPanelHelper::duas($targetUserId);
        $data['dua_presets'] = \App\Helpers\UserPanelHelper::presetDuas();
        $data['panel_settings'] = \App\Helpers\UserPanelHelper::settings($targetUserId);
        $data['my_comments'] = \App\Helpers\UserPanelHelper::myComments($targetUserId, (string)($user['email'] ?? ''));
        $data['surah_ayahs'] = \App\Helpers\UserPanelHelper::SURAH_AYAHS;
        $data['surah_names'] = \App\Helpers\UserPanelHelper::SURAH_NAMES;

        if (!empty($_SESSION['user_panel_flash_success'])) {
            $flashSuccess = $_SESSION['user_panel_flash_success'];
            unset($_SESSION['user_panel_flash_success']);
        }
        if (!empty($_SESSION['user_panel_flash_error'])) {
            $flashError = $_SESSION['user_panel_flash_error'];
            unset($_SESSION['user_panel_flash_error']);
        }
        $data['flash_success'] = $flashSuccess;
        $data['flash_error'] = $flashError;
        $data['active_tab'] = trim((string)($_GET['tab'] ?? ''));
        if ($data['active_tab'] === '') {
            $path = trim((string)service('request')->getUri()->getPath(), '/');
            // Some setups expose the front controller in the URI (index.php/user/notes).
            $path = preg_replace('#^index\.php/#i', '', $path);
            $path = trim((string)$path, '/');
            $tabMap = [
                'user/panel'            => 'overview',
                'user/bookmarks'        => 'quran-bookmarks',
                'user/notes'            => 'quran-notes',
                'user/hifz'             => 'quran-hifz',
                'user/hadith_bookmarks' => 'hadith-bookmarks',
                'user/saved_posts'      => 'saved-posts',
                'user/highlights'       => 'highlights',
                'user/notifications'    => 'notifications',
                'user/community'        => 'community',
                'user/ibadat'           => 'ibadat',
                'user/quran_plan'       => 'quran-plan',
                'user/duas'             => 'duas',
                'user/settings'         => 'settings',
                'user/comments'         => 'my-comments',
                'user/questions'        => 'qa',
                'user/profile'          => 'profile',
                'user/author'           => 'author',
                'user/my_posts'         => 'my_posts',
                'user/public_profile'   => 'public_profile',
                'user/quran'            => 'quran-reader',
                'user/hadith'           => 'hadith-reader',
            ];
            $data['active_tab'] = $tabMap[$path] ?? 'overview';
        }
        $data['author_request'] = $targetUserId > 0 ? \App\Helpers\AuthorRequestHelper::getLatestRequest($targetUserId) : null;
        $data['is_author'] = $targetUserId > 0 ? \App\Helpers\AuthorRequestHelper::isApprovedAuthor($targetUserId) : false;
        $data['author_slug'] = '';
        if (!empty($data['is_author']) && $targetUserId > 0) {
            try {
                $data['author_slug'] = \App\Helpers\AuthorRequestHelper::ensureAuthorSlug($targetUserId, (string)($user['name'] ?? ''));
            } catch (\Throwable $e) {
                error_log('User::panel author slug error: ' . $e->getMessage());
            }
        }

        // In-panel writing experience for approved authors
        $data['author_categories'] = [];
        $data['author_my_posts']   = [];
        $data['author_edit_post']  = null;
        if (!empty($data['is_author']) && $targetUserId > 0) {
            try {
                $authorModel = $this->model('AuthorModel');
                $data['author_categories'] = $authorModel->getCategories();
                $data['author_my_posts']   = $authorModel->getPostsByAuthor($targetUserId);
                $editId = isset($_GET['edit']) ? (int)$_GET['edit'] : 0;
                if ($editId > 0) {
                    $editPost = $authorModel->getPostByIdForAuthor($editId, $targetUserId);
                    if (!empty($editPost)) {
                        $data['author_edit_post'] = $editPost;
                        $data['active_tab'] = 'author';
                    }
                }
            } catch (\Throwable $e) {
                error_log('User::panel author data error: ' . $e->getMessage());
            }
        }

        $this->view('user/panel', $data);
    }

    public function author_request() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . URLROOT . '/user/panel');
            exit;
        }

        $uid = $this->getLoggedInUserId();
        if ($uid <= 0) {
            header('Location: ' . URLROOT . '/user/login');
            exit;
        }

        try {
            require_once APPPATH . 'Helpers/AuthorRequestHelper.php';
            \App\Helpers\AuthorRequestHelper::ensureTables();

            $post = function (string $key, int $max = 255) {
                $v = trim((string)($_POST[$key] ?? ''));
                if (mb_strlen($v) > $max) { $v = mb_substr($v, 0, $max); }
                return $v;
            };

            $fullName       = $post('full_name', 150);
            $fatherName     = $post('father_name', 150);
            $motherName     = $post('mother_name', 150);
            $dateOfBirth    = $post('date_of_birth', 20);
            $gender         = $post('gender', 20);
            $nidNumber      = $post('nid_number', 50);
            $nidDocUrl      = $post('nid_document_url', 500);
            $photoUrl       = $post('photo_url', 500);
            $presentAddress = $post('present_address', 255);
            $permanentAddr  = $post('permanent_address', 255);
            $education      = $post('education', 200);
            $institution    = $post('institution', 200);
            $profession     = $post('profession', 150);
            $workplace      = $post('workplace', 200);
            $experience     = $post('writing_experience', 2000);
            $sampleLinks    = $post('sample_links', 1500);
            $note           = $post('verification_note', 2000);
            $message        = $post('message', 1000);

            // Verification document uploads (NID scan and passport-size photo)
            $nidFile   = \App\Helpers\AuthorRequestHelper::saveUpload($_FILES['nid_file'] ?? null, 'nid');
            $photoFile = \App\Helpers\AuthorRequestHelper::saveUpload($_FILES['photo_file'] ?? null, 'photo');
            if ($nidFile !== null)   { $nidDocUrl = $nidFile; }
            if ($photoFile !== null) { $photoUrl = $photoFile; }

            $errors = [];
            if ($fullName === '' && $message !== '' && mb_strlen($message) < 2) { $fullName = ''; }
            if ($fullName === '')       { $errors[] = 'পূর্ণ নাম (এনআইডি অনুযায়ী) আবশ্যক।'; }
            if ($fatherName === '')     { $errors[] = 'পিতার নাম আবশ্যক।'; }
            if ($dateOfBirth === '')    { $errors[] = 'জন্ম তারিখ আবশ্যক।'; }
            elseif (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $dateOfBirth)) { $errors[] = 'জন্ম তারিখ সঠিক নয়।'; }
            if ($gender === '')         { $errors[] = 'লিঙ্গ নির্বাচন করুন।'; }
            if ($nidNumber === '')      { $errors[] = 'জাতীয় পরিচয়পত্র (এনআইডি) নম্বর আবশ্যক।'; }
            elseif (!preg_match('/^[0-9]{10,17}$/', $nidNumber)) { $errors[] = 'এনআইডি নম্বর ১০ থেকে ১৭ সংখ্যার হতে হবে।'; }
            if ($nidDocUrl === '')      { $errors[] = 'এনআইডি/পরিচয়পত্রের ছবির লিঙ্ক আবশ্যক।'; }
            if ($presentAddress === '') { $errors[] = 'বর্তমান ঠিকানা আবশ্যক।'; }
            if ($education === '')      { $errors[] = 'শিক্ষাগত যোগ্যতা আবশ্যক।'; }
            if ($profession === '')     { $errors[] = 'পেশা আবশ্যক।'; }
            if ($experience === '')     { $errors[] = 'লেখালেখির অভিজ্ঞতা লিখুন (না থাকলে "নতুন" লিখুন)।'; }
            if (empty($_POST['agree_terms'])) { $errors[] = 'শর্তাবলীতে সম্মতি দিন।'; }

            if (!empty($errors)) {
                $_SESSION['author_post_msg'] = 'রিকোয়েস্ট পাঠানো যায়নি: ' . implode(' ', array_slice($errors, 0, 3));
                $_SESSION['author_post_msg_tab'] = 'author';
                header('Location: ' . URLROOT . '/user/author');
                exit;
            }

            $ok = \App\Helpers\AuthorRequestHelper::createRequest($uid, $message, [
                'full_name' => $fullName,
                'father_name' => $fatherName,
                'mother_name' => $motherName,
                'date_of_birth' => $dateOfBirth,
                'gender' => $gender,
                'nid_number' => $nidNumber,
                'nid_document_url' => $nidDocUrl,
                'photo_url' => $photoUrl,
                'present_address' => $presentAddress,
                'permanent_address' => $permanentAddr,
                'education' => $education,
                'institution' => $institution,
                'profession' => $profession,
                'workplace' => $workplace,
                'writing_experience' => $experience,
                'sample_links' => $sampleLinks,
                'verification_note' => $note,
                'phone_verified' => !empty($_POST['phone_verified']),
                'email_verified' => !empty($_POST['email_verified']),
                'nid_verified' => 1,
                'doc_verified' => 1,
            ]);
        } catch (\Throwable $e) {
            $ok = false;
        }

        if ($ok) {
            $_SESSION['author_request_msg'] = 'আপনার লেখক হওয়ার রিকোয়েস্ট পাঠানো হয়েছে। অ্যাডমিন অনুমোদন করলে আপনি লেখা জমা দিতে পারবেন।';
        } else {
            $_SESSION['author_request_msg'] = 'রিকোয়েস্ট পাঠানো সম্ভব হয়নি। হয়তো ইতিমধ্যে একটি রিকোয়েস্ট অপেক্ষমাণ আছে।';
        }

        header('Location: ' . URLROOT . '/user/panel');
        exit;
    }

    private function requireAuthor() {
        $uid = $this->getLoggedInUserId();
        if ($uid <= 0) {
            header('Location: ' . URLROOT . '/user/login');
            exit;
        }

        $approved = false;
        try {
            require_once APPPATH . 'Helpers/AuthorRequestHelper.php';
            $approved = (bool)\App\Helpers\AuthorRequestHelper::isApprovedAuthor($uid);
        } catch (\Throwable $e) {
            $approved = false;
        }

        if (!$approved) {
            try {
                $db = \Config\Database::pdoConnect();
                $st = $db->prepare("SELECT is_author FROM customer_users WHERE id = ? LIMIT 1");
                $st->execute([$uid]);
                $approved = (int)($st->fetchColumn() ?: 0) === 1;
            } catch (\Throwable $e) {
                $approved = false;
            }
        }

        if (!$approved) {
            $_SESSION['author_request_msg'] = 'আপনি এখনো অনুমোদিত লেখক নন।';
            header('Location: ' . URLROOT . '/user/panel');
            exit;
        }

        return $uid;
    }

    public function author_post_save() {
        $userId = $this->requireAuthor();
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . URLROOT . '/user/panel');
            exit;
        }

        $title         = trim((string)($_POST['title'] ?? ''));
        $slugInput     = trim((string)($_POST['slug'] ?? ''));
        $categoryId    = !empty($_POST['category_id']) ? (int)$_POST['category_id'] : null;
        $content       = (string)($_POST['content'] ?? '');
        $excerpt       = trim((string)($_POST['excerpt'] ?? ''));
        $featuredImage = trim((string)($_POST['featured_image'] ?? ''));
        $seoTitle      = trim((string)($_POST['seo_title'] ?? ''));
        $seoDesc       = trim((string)($_POST['seo_description'] ?? ''));
        $seoKeywords   = trim((string)($_POST['seo_keywords'] ?? ''));

        $saveAction = (string)($_POST['save_action'] ?? 'submit');
        $isDraft = ($saveAction === 'draft');

        if (!$isDraft && ($title === '' || trim(strip_tags($content)) === '')) {
            $_SESSION['author_post_msg'] = 'শিরোনাম এবং মূল লেখা অবশ্যই পূরণ করতে হবে।';
            $_SESSION['author_post_msg_tab'] = 'author';
            header('Location: ' . URLROOT . '/user/author');
            exit;
        }

        $slugSource = $slugInput !== '' ? $slugInput : $title;
        $slug = '';
        if ($slugSource !== '') {
            $slug = trim(preg_replace('~[^\p{L}\p{N}\p{M}]+~u', '-', mb_strtolower($slugSource, 'UTF-8')), '-');
        }
        if ($slug === '') {
            $slug = 'draft-' . (int)$userId . '-' . time();
        }

        $postData = [
            'title'           => $title,
            'slug'            => $slug,
            'category_id'     => $categoryId,
            'content'         => $content,
            'excerpt'         => $excerpt,
            'featured_image'  => $featuredImage,
            'seo_title'       => $seoTitle,
            'seo_description' => $seoDesc,
            'seo_keywords'    => $seoKeywords,
            'status'          => $isDraft ? 'draft' : 'pending',
        ];

        $ok = false;
        $isUpdate = false;
        $savedId = 0;
        try {
            $authorModel = $this->model('AuthorModel');
            $postId = (int)($_POST['post_id'] ?? 0);
            if ($postId > 0 && $authorModel->getPostByIdForAuthor($postId, $userId)) {
                $isUpdate = true;
                $ok = (bool)$authorModel->updatePost($postId, $userId, $postData);
                $savedId = $ok ? $postId : 0;
            } else {
                $authorName = trim((string)($_SESSION['user_name'] ?? ''));
                if ($authorName === '') {
                    try {
                        $db = \Config\Database::pdoConnect();
                        $st = $db->prepare("SELECT name FROM customer_users WHERE id = ? LIMIT 1");
                        $st->execute([$userId]);
                        $authorName = (string)($st->fetchColumn() ?: '');
                    } catch (\Throwable $e) {}
                }
                $postData['author'] = $authorName;
                $postData['author_user_id'] = $userId;
                $savedId = (int)$authorModel->createPost($postData);
                $ok = $savedId > 0;
            }
        } catch (\Throwable $e) {
            error_log('User::author_post_save error: ' . $e->getMessage());
            $ok = false;
        }

        if ($ok) {
            if ($isDraft) {
                $_SESSION['author_post_msg'] = 'খসড়া সংরক্ষিত হয়েছে। আপনি যেকোনো সময় ফিরে এসে লেখাটি সম্পূর্ণ করে জমা দিতে পারবেন।';
                $_SESSION['author_post_msg_tab'] = 'author';
                header('Location: ' . URLROOT . '/user/author?edit=' . (int)$savedId);
                exit;
            }
            $_SESSION['author_post_msg'] = $isUpdate
                ? 'লেখা আপডেট হয়েছে। অ্যাডমিন অনুমোদনের পরে তা প্রকাশিত হবে।'
                : 'লেখা জমা হয়েছে। অ্যাডমিন অনুমোদনের পরে তা প্রকাশিত হবে।';
        } else {
            $_SESSION['author_post_msg'] = 'লেখাটি সংরক্ষণ করা সম্ভব হয়নি। আবার চেষ্টা করুন।';
        }

        header('Location: ' . URLROOT . '/user/my_posts');
        exit;
    }

    public function author_post_delete($id = 0) {
        $userId = $this->requireAuthor();
        $ok = false;
        try {
            $ok = (bool)$this->model('AuthorModel')->deletePost((int)$id, $userId);
        } catch (\Throwable $e) {
            error_log('User::author_post_delete error: ' . $e->getMessage());
            $ok = false;
        }

        $_SESSION['author_post_msg'] = $ok ? 'লেখাটি মুছে ফেলা হয়েছে।' : 'লেখাটি মোছা সম্ভব হয়নি।';        header('Location: ' . URLROOT . '/user/my_posts');
        exit;
    }

    public function api_quran_state() {
        header('Content-Type: application/json; charset=utf-8');
        $uid = $this->getLoggedInUserId();
        if ($uid <= 0) {
            echo json_encode(['logged_in' => false]);
            exit;
        }
        require_once APPPATH . 'Helpers/UserSyncHelper.php';
        $state = \App\Helpers\UserSyncHelper::getQuranState($uid);
        echo json_encode(array_merge(['logged_in' => true, 'user_name' => $_SESSION['user_name'] ?? ''], $state), JSON_UNESCAPED_UNICODE);
        exit;
    }

    public function api_quran_sync() {
        header('Content-Type: application/json; charset=utf-8');
        $userId = $this->getLoggedInUserId();
        if ($userId <= 0) {
            echo json_encode(['success' => false, 'error' => 'not_logged_in']);
            exit;
        }
        require_once APPPATH . 'Helpers/UserSyncHelper.php';
        \App\Helpers\UserSyncHelper::ensureTables();
        $raw = file_get_contents('php://input');
        $payload = json_decode($raw, true);
        if (!is_array($payload)) $payload = $_POST;

        $type = $payload['type'] ?? '';
        $surah = (int)($payload['surah'] ?? 0);
        $ayah  = (int)($payload['ayah'] ?? 0);
        $surahName = trim((string)($payload['surahName'] ?? ''));

        if ($surah < 1 || $ayah < 1) {
            echo json_encode(['success' => false, 'error' => 'invalid_ref']);
            exit;
        }

        $db = \Config\Database::pdoConnect();
        if ($type === 'bookmark') {
            $active = !empty($payload['active']);
            if ($active) {
                $db->prepare("INSERT INTO user_quran_bookmarks (user_id, surah_num, ayah_num, surah_name) VALUES (?, ?, ?, ?) ON DUPLICATE KEY UPDATE surah_name = VALUES(surah_name)")
                    ->execute([$userId, $surah, $ayah, $surahName]);
            } else {
                $db->prepare("DELETE FROM user_quran_bookmarks WHERE user_id = ? AND surah_num = ? AND ayah_num = ?")
                    ->execute([$userId, $surah, $ayah]);
            }
        } elseif ($type === 'note') {
            $note = trim((string)($payload['note'] ?? ''));
            if ($note !== '') {
                $db->prepare("INSERT INTO user_quran_notes (user_id, surah_num, ayah_num, note_text) VALUES (?, ?, ?, ?) ON DUPLICATE KEY UPDATE note_text = VALUES(note_text)")
                    ->execute([$userId, $surah, $ayah, $note]);
            } else {
                $db->prepare("DELETE FROM user_quran_notes WHERE user_id = ? AND surah_num = ? AND ayah_num = ?")
                    ->execute([$userId, $surah, $ayah]);
            }
        } elseif ($type === 'hifz') {
            $active = !empty($payload['active']);
            if ($active) {
                $db->prepare("INSERT IGNORE INTO user_quran_hifz (user_id, surah_num, ayah_num) VALUES (?, ?, ?)")
                    ->execute([$userId, $surah, $ayah]);
            } else {
                $db->prepare("DELETE FROM user_quran_hifz WHERE user_id = ? AND surah_num = ? AND ayah_num = ?")
                    ->execute([$userId, $surah, $ayah]);
            }
        } elseif ($type === 'last_read') {
            $db->prepare("INSERT INTO user_quran_last_read (user_id, surah_num, ayah_num, surah_name) VALUES (?, ?, ?, ?) ON DUPLICATE KEY UPDATE surah_num = VALUES(surah_num), ayah_num = VALUES(ayah_num), surah_name = VALUES(surah_name)")
                ->execute([$userId, $surah, $ayah, $surahName]);
            // পড়ার প্ল্যানের দৈনিক হিসাব আপডেট
            require_once APPPATH . 'Helpers/UserPanelHelper.php';
            \App\Helpers\UserPanelHelper::addReading($userId, $surah, $ayah);
        }

        echo json_encode(['success' => true]);
        exit;
    }

    public function api_hadith_bookmarks() {
        header('Content-Type: application/json; charset=utf-8');
        $uid = $this->getLoggedInUserId();
        if ($uid <= 0) {
            echo json_encode(['logged_in' => false, 'items' => []]);
            exit;
        }
        require_once APPPATH . 'Helpers/UserSyncHelper.php';
        $items = \App\Helpers\UserSyncHelper::getHadithBookmarks($uid);
        echo json_encode(['logged_in' => true, 'items' => $items], JSON_UNESCAPED_UNICODE);
        exit;
    }

    public function api_hadith_bookmark() {
        header('Content-Type: application/json; charset=utf-8');
        $userId = $this->getLoggedInUserId();
        if ($userId <= 0) {
            echo json_encode(['success' => false, 'error' => 'not_logged_in']);
            exit;
        }
        require_once APPPATH . 'Helpers/UserSyncHelper.php';
        \App\Helpers\UserSyncHelper::ensureTables();
        $raw = file_get_contents('php://input');
        $payload = json_decode($raw, true);
        if (!is_array($payload)) $payload = $_POST;

        $bookKey   = trim((string)($payload['book_key'] ?? ''));
        $bookName  = trim((string)($payload['book_name'] ?? ''));
        $hadithNum = trim((string)($payload['hadith_num'] ?? ''));
        $hadithTxt = trim((string)($payload['hadith_text'] ?? ''));
        if ($bookKey === '' || $hadithNum === '') {
            echo json_encode(['success' => false, 'error' => 'invalid_hadith']);
            exit;
        }

        $db = \Config\Database::pdoConnect();
        $st = $db->prepare("SELECT id FROM user_hadith_bookmarks WHERE user_id = ? AND book_key = ? AND hadith_num = ? LIMIT 1");
        $st->execute([$userId, $bookKey, $hadithNum]);
        $exists = $st->fetch(\PDO::FETCH_ASSOC);
        if ($exists) {
            $db->prepare("DELETE FROM user_hadith_bookmarks WHERE id = ?")->execute([$exists['id']]);
            echo json_encode(['success' => true, 'bookmarked' => false]);
        } else {
            $snippet = mb_substr(strip_tags($hadithTxt), 0, 500);
            $db->prepare("INSERT INTO user_hadith_bookmarks (user_id, book_key, book_name, hadith_num, hadith_text) VALUES (?, ?, ?, ?, ?)")
                ->execute([$userId, $bookKey, $bookName, $hadithNum, $snippet]);
            echo json_encode(['success' => true, 'bookmarked' => true]);
        }
        exit;
    }

    /* ==================================================================
     | Article (post) bookmarks + text highlights
     * ================================================================== */

    public function api_post_bookmark() {
        header('Content-Type: application/json; charset=utf-8');
        $userId = $this->getLoggedInUserId();
        if ($userId <= 0) {
            echo json_encode(['success' => false, 'error' => 'not_logged_in']);
            exit;
        }
        require_once APPPATH . 'Helpers/UserSyncHelper.php';
        $payload = json_decode(file_get_contents('php://input'), true);
        if (!is_array($payload)) $payload = $_POST;

        $postId = (int)($payload['post_id'] ?? 0);
        if ($postId <= 0) {
            echo json_encode(['success' => false, 'error' => 'invalid_post']);
            exit;
        }
        $db = \Config\Database::pdoConnect();
        $st = $db->prepare("SELECT id FROM posts WHERE id = ? AND status = 'published' LIMIT 1");
        $st->execute([$postId]);
        if (!$st->fetch(\PDO::FETCH_ASSOC)) {
            echo json_encode(['success' => false, 'error' => 'post_not_found']);
            exit;
        }

        $nowBookmarked = \App\Helpers\UserSyncHelper::togglePostBookmark($userId, $postId);
        echo json_encode(['success' => true, 'bookmarked' => $nowBookmarked]);
        exit;
    }

    public function api_post_highlights() {
        header('Content-Type: application/json; charset=utf-8');
        $userId = $this->getLoggedInUserId();
        if ($userId <= 0) {
            echo json_encode(['logged_in' => false, 'items' => []]);
            exit;
        }
        require_once APPPATH . 'Helpers/UserSyncHelper.php';
        $postId = (int)($_GET['post_id'] ?? 0);
        $items  = \App\Helpers\UserSyncHelper::getPostHighlights($userId, $postId);
        echo json_encode(['logged_in' => true, 'items' => $items], JSON_UNESCAPED_UNICODE);
        exit;
    }

    public function api_post_highlight() {
        header('Content-Type: application/json; charset=utf-8');
        $userId = $this->getLoggedInUserId();
        if ($userId <= 0) {
            echo json_encode(['success' => false, 'error' => 'not_logged_in']);
            exit;
        }
        require_once APPPATH . 'Helpers/UserSyncHelper.php';
        $payload = json_decode(file_get_contents('php://input'), true);
        if (!is_array($payload)) $payload = $_POST;

        $postId = (int)($payload['post_id'] ?? 0);
        $quote  = trim((string)($payload['quote'] ?? ''));
        if ($postId <= 0 || $quote === '') {
            echo json_encode(['success' => false, 'error' => 'invalid_highlight']);
            exit;
        }

        $db = \Config\Database::pdoConnect();
        $st = $db->prepare("SELECT content FROM posts WHERE id = ? AND status = 'published' LIMIT 1");
        $st->execute([$postId]);
        $row = $st->fetch(\PDO::FETCH_ASSOC);
        if (!$row) {
            echo json_encode(['success' => false, 'error' => 'post_not_found']);
            exit;
        }
        if (!\App\Helpers\UserSyncHelper::highlightStillExists($quote, $row['content'])) {
            echo json_encode(['success' => false, 'error' => 'quote_not_found']);
            exit;
        }

        $id = \App\Helpers\UserSyncHelper::addPostHighlight($userId, $postId, $quote);
        echo json_encode(['success' => true, 'id' => $id, 'already' => $id === 0], JSON_UNESCAPED_UNICODE);
        exit;
    }

    public function api_notifications_read() {
        header('Content-Type: application/json; charset=utf-8');
        $userId = $this->getLoggedInUserId();
        if ($userId <= 0) {
            echo json_encode(['success' => false, 'error' => 'not_logged_in']);
            exit;
        }
        require_once APPPATH . 'Helpers/NotifyHelper.php';
        $marked = \App\Helpers\NotifyHelper::markAllRead($userId);
        echo json_encode(['success' => true, 'marked' => $marked, 'unread' => 0], JSON_UNESCAPED_UNICODE);
        exit;
    }

    /**
     * Live prayer times for the dashboard widget.
     * GET /api/prayer_times  (add ?refresh=1 to bypass the daily cache)
     */
    public function api_prayer_times() {
        header('Content-Type: application/json; charset=utf-8');
        header('Cache-Control: no-store, max-age=0');
        try {
            require_once APPPATH . 'Helpers/PrayerTimesHelper.php';
            $settings = [];
            try {
                $settings = $this->model('AdminModel')->getSettings();
            } catch (\Throwable $e) {}
            $refresh = !empty($_GET['refresh']);
            if ($refresh) {
                // force a fresh API pull, then build the widget payload from it
                \App\Helpers\PrayerTimesHelper::today($settings, true);
            }
            $payload = \App\Helpers\PrayerTimesHelper::forWidget($settings);
            echo json_encode(['success' => true] + $payload, JSON_UNESCAPED_UNICODE);
        } catch (\Throwable $e) {
            http_response_code(500);
            echo json_encode(['success' => false, 'error' => 'prayer_times_unavailable'], JSON_UNESCAPED_UNICODE);
        }
        exit;
    }

    /**
     * Poller for the community chat.
     * GET /api/user/community/messages?after=<lastId>
     */
    public function api_community_messages() {
        header('Content-Type: application/json; charset=utf-8');
        header('Cache-Control: no-store, max-age=0');
        $userId = $this->getLoggedInUserId();
        if ($userId <= 0) {
            echo json_encode(['success' => false, 'error' => 'not_logged_in'], JSON_UNESCAPED_UNICODE);
            exit;
        }
        require_once APPPATH . 'Helpers/CommunityHelper.php';
        $settings = [];
        try {
            $settings = $this->model('AdminModel')->getSettings();
        } catch (\Throwable $e) {}
        $cSettings = \App\Helpers\CommunityHelper::settings($settings);
        if (!$cSettings['read_enabled']) {
            echo json_encode([
                'success'   => true,
                'messages'  => [],
                'last_id'   => (int)($_GET['after'] ?? 0),
                'read_only' => true,
                'closed'    => true,
            ], JSON_UNESCAPED_UNICODE);
            exit;
        }
        $after = (int)($_GET['after'] ?? 0);
        $rows  = \App\Helpers\CommunityHelper::messages($after, 60);
        $out   = [];
        $lastId = $after;
        foreach ($rows as $r) {
            $lastId = max($lastId, (int)$r['id']);
            $out[]  = \App\Helpers\CommunityHelper::present($r, $userId);
        }
        echo json_encode([
            'success'   => true,
            'messages'  => $out,
            'last_id'   => $lastId,
            'can_post'  => (bool)$cSettings['enabled'],
        ], JSON_UNESCAPED_UNICODE);
        exit;
    }

    /**
     * Tasbih counter — increments today's dhikr count.
     * POST /api/user/ibadat/dhikr  {phrase, delta}
     */
    public function api_ibadat_dhikr() {
        header('Content-Type: application/json; charset=utf-8');
        header('Cache-Control: no-store, max-age=0');
        $userId = $this->getLoggedInUserId();
        if ($userId <= 0) {
            echo json_encode(['success' => false, 'error' => 'not_logged_in'], JSON_UNESCAPED_UNICODE);
            exit;
        }
        require_once APPPATH . 'Helpers/IbadatHelper.php';
        $phrase = (string)($_POST['phrase'] ?? '');
        $delta  = (int)($_POST['delta'] ?? 1);
        $reset  = !empty($_POST['reset']);
        if ($reset) {
            \App\Helpers\IbadatHelper::resetDhikr($userId, $phrase);
        } else {
            \App\Helpers\IbadatHelper::addDhikr($userId, $phrase, $delta);
        }
        $today = \App\Helpers\IbadatHelper::dayDhikr($userId);
        echo json_encode([
            'success'   => true,
            'phrase'    => $phrase,
            'count'     => (int)($today['by_phrase'][$phrase] ?? 0),
            'total'     => (int)$today['total'],
            'by_phrase' => $today['by_phrase'],
        ], JSON_UNESCAPED_UNICODE);
        exit;
    }

    /**
     * Toggle a prayer for a date — AJAX, no page reload.
     * POST /api/user/ibadat/prayer  {waqt, done, log_date}
     */
    public function api_ibadat_prayer() {
        header('Content-Type: application/json; charset=utf-8');
        header('Cache-Control: no-store, max-age=0');
        $userId = $this->getLoggedInUserId();
        if ($userId <= 0) {
            echo json_encode(['success' => false, 'error' => 'not_logged_in'], JSON_UNESCAPED_UNICODE);
            exit;
        }
        require_once APPPATH . 'Helpers/IbadatHelper.php';
        $waqt = (string)($_POST['waqt'] ?? '');
        $date = \App\Helpers\IbadatHelper::normalizeDate((string)($_POST['log_date'] ?? ''));
        $done = !empty($_POST['done']);
        if (!array_key_exists($waqt, \App\Helpers\IbadatHelper::PRAYERS)) {
            echo json_encode(['success' => false, 'error' => 'bad_waqt'], JSON_UNESCAPED_UNICODE);
            exit;
        }
        $ok = \App\Helpers\IbadatHelper::setPrayer($userId, $date, $waqt, $done);
        $prayers = \App\Helpers\IbadatHelper::dayPrayers($userId, $date);
        $doneCount = 0;
        foreach (array_keys(\App\Helpers\IbadatHelper::PRAYERS) as $k) {
            if (!empty($prayers[$k])) { $doneCount++; }
        }
        echo json_encode([
            'success' => (bool)$ok,
            'waqt'    => $waqt,
            'done'    => (bool)$done,
            'prayers' => $prayers,
            'count'   => $doneCount,
            'total'   => 5,
            'pct'     => (int)round(($doneCount / 5) * 100),
        ], JSON_UNESCAPED_UNICODE);
        exit;
    }

    /**
     * Set today's fast status — AJAX, no page reload.
     * POST /api/user/ibadat/fast  {status, log_date}
     */
    public function api_ibadat_fast() {
        header('Content-Type: application/json; charset=utf-8');
        header('Cache-Control: no-store, max-age=0');
        $userId = $this->getLoggedInUserId();
        if ($userId <= 0) {
            echo json_encode(['success' => false, 'error' => 'not_logged_in'], JSON_UNESCAPED_UNICODE);
            exit;
        }
        require_once APPPATH . 'Helpers/IbadatHelper.php';
        $status = (string)($_POST['status'] ?? '');
        $date   = \App\Helpers\IbadatHelper::normalizeDate((string)($_POST['log_date'] ?? ''));
        if (!in_array($status, ['fasted', 'missed', 'excused'], true)) {
            echo json_encode(['success' => false, 'error' => 'bad_status'], JSON_UNESCAPED_UNICODE);
            exit;
        }
        $ok = \App\Helpers\IbadatHelper::setFast($userId, $date, $status);
        echo json_encode([
            'success' => (bool)$ok,
            'status'  => $status,
            'fast'    => \App\Helpers\IbadatHelper::dayFast($userId, $date),
        ], JSON_UNESCAPED_UNICODE);
        exit;
    }
}
