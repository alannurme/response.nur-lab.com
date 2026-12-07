<?php
namespace App\Controllers;
use App\Core\Controller;

class User extends Controller {
    public function __construct() {
        if (ini_get('session.gc_maxlifetime') < 31536000) {
            @ini_set('session.gc_maxlifetime', '31536000');
        }
        service('session');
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
        $error = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name     = trim((string)($_POST['name'] ?? ''));
            $phone    = trim((string)($_POST['phone'] ?? ''));
            $email    = trim((string)($_POST['email'] ?? ''));
            $password = (string)($_POST['password'] ?? '');

            if ($name === '' || $phone === '' || strlen($password) < 4) {
                $error = 'নাম, মোবাইল নম্বর এবং কমপক্ষে ৪ অক্ষরের পাসওয়ার্ড দিন।';
            } else {
                $client_ip = $_SERVER['HTTP_CLIENT_IP'] ?? $_SERVER['HTTP_X_FORWARDED_FOR'] ?? $_SERVER['REMOTE_ADDR'] ?? null;
                if ($client_ip && strpos($client_ip, ',') !== false) {
                    $client_ip = trim(explode(',', $client_ip)[0]);
                }
                $db = \Config\Database::pdoConnect();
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

        $data = $this->baseLayoutData('নতুন অ্যাকাউন্ট তৈরি | Register');
        $data['error'] = $error;
        $this->view('user/register', $data);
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
                if ($name === '') {
                    $flashError = 'নাম খালি রাখা যাবে না।';
                } else {
                    try {
                        if ($pass !== '') {
                            $st = $db->prepare("UPDATE customer_users SET name = ?, email = ?, password = ? WHERE id = ?");
                            $st->execute([$name, $email !== '' ? $email : null, password_hash($pass, PASSWORD_DEFAULT), $targetUserId]);
                        } else {
                            $st = $db->prepare("UPDATE customer_users SET name = ?, email = ? WHERE id = ?");
                            $st->execute([$name, $email !== '' ? $email : null, $targetUserId]);
                        }
                        $_SESSION['user_name'] = $name;
                        $_SESSION['user_email'] = $email;
                        $flashSuccess = 'প্রোফাইল তথ্য সফলভাবে আপডেট করা হয়েছে।';
                        $st = $db->prepare("SELECT * FROM customer_users WHERE id = ? LIMIT 1");
                        $st->execute([$targetUserId]);
                        $user = $st->fetch(\PDO::FETCH_ASSOC);
                    } catch (\PDOException $e) {
                        $flashError = 'এই ইমেইলটি অন্য অ্যাকাউন্টে ব্যবহৃত হচ্ছে।';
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
        $data['question_categories'] = $this->model('AdminModel')->getQuestionCategories();
        if (!empty($_SESSION['user_panel_flash_success'])) {
            $flashSuccess = $_SESSION['user_panel_flash_success'];
            unset($_SESSION['user_panel_flash_success']);
        }
        $data['flash_success'] = $flashSuccess;
        $data['flash_error'] = $flashError;
        $data['active_tab'] = trim((string)($_GET['tab'] ?? 'overview'));

        $this->view('user/panel', $data);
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
}
