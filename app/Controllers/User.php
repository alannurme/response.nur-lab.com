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
            header('Location: ' . URLROOT . '/user/panel');
            exit;
        }
        $this->ensureCustomerTable();
        $error = '';
        $success = $_SESSION['user_flash_success'] ?? '';
        unset($_SESSION['user_flash_success']);

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $identifier = trim((string)($_POST['identifier'] ?? ''));
            $password = (string)($_POST['password'] ?? '');
            if ($identifier === '' || $password === '') {
                $error = 'দয়া করে মোবাইল নম্বর/ইমেইল এবং পাসওয়ার্ড দিন।';
            } else {
                $db = \Config\Database::pdoConnect();
                $st = $db->prepare("SELECT * FROM customer_users WHERE phone = ? OR email = ? LIMIT 1");
                $st->execute([$identifier, $identifier]);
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
                    $error = 'ভুল মোবাইল নম্বর/ইমেইল অথবা পাসওয়ার্ড!';
                } elseif (!empty($user['is_banned'])) {
                    $error = 'আপনার অ্যাকাউন্টটি সাময়িকভাবে স্থগিত করা হয়েছে।';
                } else {
                    $_SESSION['site_user_id'] = (int)$user['id'];
                    $_SESSION['user_id']      = (int)$user['id'];
                    $_SESSION['user_name']    = $user['name'];
                    $_SESSION['user_phone']   = $user['phone'];
                    $_SESSION['user_email']   = $user['email'] ?? '';
                    $redirect = !empty($_POST['redirect']) ? (string)$_POST['redirect'] : (URLROOT . '/user/panel');
                    header('Location: ' . $redirect);
                    exit;
                }
            }
        }

        $data = $this->baseLayoutData('ইউজার লগইন | User Panel');
        $data['error'] = $error;
        $data['success'] = $success;
        $data['redirect'] = $_GET['redirect'] ?? '';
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
            $phone    = trim((string)($_POST['phone'] ?? ''));
            $email    = trim((string)($_POST['email'] ?? ''));
            $password = (string)($_POST['password'] ?? '');

            if ($name === '' || $phone === '' || strlen($password) < 4) {
                $error = 'নাম, মোবাইল নম্বর এবং কমপক্ষে ৪ অক্ষরের পাসওয়ার্ড দিন।';
            } elseif ($verifyOn && ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL))) {
                $error = 'ইমেইল ভেরিফিকেশন চালু আছে — অনুগ্রহ করে একটি সঠিক ইমেইল ঠিকানা দিন।';
            } else {
                $client_ip = $_SERVER['HTTP_CLIENT_IP'] ?? $_SERVER['HTTP_X_FORWARDED_FOR'] ?? $_SERVER['REMOTE_ADDR'] ?? null;
                if ($client_ip && strpos($client_ip, ',') !== false) {
                    $client_ip = trim(explode(',', $client_ip)[0]);
                }
                $db = \Config\Database::pdoConnect();

                if ($verifyOn) {
                    // Email verification required: hold the registration until the code is confirmed.
                    $stChk = $db->prepare("SELECT id FROM customer_users WHERE phone = ? OR (email IS NOT NULL AND email = ?) LIMIT 1");
                    $stChk->execute([$phone, $email]);
                    if ($stChk->fetchColumn()) {
                        $error = 'এই মোবাইল নম্বর বা ইমেইল দিয়ে আগেই অ্যাকাউন্ট খোলা হয়েছে!';
                    } else {
                        try {
                            $code = \App\Helpers\EmailVerifyHelper::createCode($email, $name, $phone, password_hash($password, PASSWORD_DEFAULT));
                            $_SESSION['pending_reg_email'] = $email;
                            $_SESSION['pending_reg_name']  = $name;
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
                        $st = $db->prepare("INSERT INTO customer_users (name, phone, email, password, ip_address) VALUES (?, ?, ?, ?, ?)");
                        $st->execute([
                            $name,
                            $phone,
                            $email !== '' ? $email : null,
                            password_hash($password, PASSWORD_DEFAULT),
                            $client_ip,
                        ]);
                        $newId = (int)$db->lastInsertId();
                        $_SESSION['site_user_id'] = $newId;
                        $_SESSION['user_id']      = $newId;
                        $_SESSION['user_name']    = $name;
                        $_SESSION['user_phone']   = $phone;
                        $_SESSION['user_email']   = $email;
                        header('Location: ' . URLROOT . '/user/panel');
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
                        $st = $db->prepare("INSERT INTO customer_users (name, phone, email, password, ip_address) VALUES (?, ?, ?, ?, ?)");
                        $st->execute([$row['name'], $row['phone'], $row['email'], $row['password_hash'], $client_ip]);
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
                $uEmail = trim((string)($user['email'] ?? ''));
                if ($uEmail !== '') {
                    $stQ = $db->prepare("SELECT q.*, c.name as category_name FROM user_questions q LEFT JOIN question_categories c ON q.category_id = c.id WHERE q.user_id = ? OR q.email = ? ORDER BY q.created_at DESC");
                    $stQ->execute([$targetUserId, $uEmail]);
                } else {
                    $stQ = $db->prepare("SELECT q.*, c.name as category_name FROM user_questions q LEFT JOIN question_categories c ON q.category_id = c.id WHERE q.user_id = ? ORDER BY q.created_at DESC");
                    $stQ->execute([$targetUserId]);
                }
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

        // In-panel notifications
        require_once APPPATH . 'Helpers/NotifyHelper.php';
        $notifications = $targetUserId > 0 ? \App\Helpers\NotifyHelper::forUser($targetUserId, 40) : [];
        $data['notifications']        = $notifications;
        $data['notification_unread']  = $targetUserId > 0 ? \App\Helpers\NotifyHelper::unreadCount($targetUserId) : 0;
        $data['question_categories'] = $this->model('AdminModel')->getQuestionCategories();
        if (!empty($_SESSION['user_panel_flash_success'])) {
            $flashSuccess = $_SESSION['user_panel_flash_success'];
            unset($_SESSION['user_panel_flash_success']);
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
                'user/questions'        => 'qa',
                'user/profile'          => 'profile',
                'user/author'           => 'author',
                'user/my_posts'         => 'my_posts',
                'user/public_profile'   => 'public_profile',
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
}
