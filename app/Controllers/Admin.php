<?php
namespace App\Controllers;
use App\Core\Controller;

class Admin extends Controller {
    protected $adminModel;
    protected $siteSettings;

    public function __construct() {
        if (ini_get('session.gc_maxlifetime') < 31536000) {
            @ini_set('session.gc_maxlifetime', '31536000');
        }

        service('session');

        $this->adminModel = $this->model('AdminModel');

        // Seamless auto-login if session dropped but valid remember cookie exists
        if (empty($_SESSION['admin_id']) && !empty($_COOKIE['admin_remember'])) {
            $user = $this->adminModel->getUserByRememberToken($_COOKIE['admin_remember']);
            if ($user) {
                $_SESSION['admin_id'] = $user['id'];
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['username'] = $user['username'];
                // Refresh cookie expiration for another year
                setcookie('admin_remember', $_COOKIE['admin_remember'], [
                    'expires' => time() + (365 * 24 * 3600),
                    'path' => '/',
                    'httponly' => true,
                    'samesite' => 'Lax',
                    'secure' => (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off'),
                ]);
            }
        }

        // If currently logged in but doesn't have remember cookie yet, grant one automatically
        if (!empty($_SESSION['admin_id']) && empty($_COOKIE['admin_remember'])) {
            $token = bin2hex(random_bytes(32));
            $this->adminModel->saveRememberToken($_SESSION['admin_id'], $token);
            setcookie('admin_remember', $token, [
                'expires' => time() + (365 * 24 * 3600),
                'path' => '/',
                'httponly' => true,
                'samesite' => 'Lax',
                'secure' => (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off'),
            ]);
        }

        $uri = service('request')->getUri()->getPath();
        $isLoginRoute = (strpos($uri, 'login') !== false || (isset($_GET['url']) && strpos($_GET['url'], 'login') !== false) || strpos($uri, 'gdrive_oauth_callback') !== false || strpos($uri, 'copy_image_proxy') !== false);

        $isAjaxRoute = (strpos($uri, 'ajax_') !== false || strpos($uri, '_ajax') !== false || (isset($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest'));

        if (!$isLoginRoute && empty($_SESSION['admin_id'])) {
            if ($isAjaxRoute) {
                header('Content-Type: application/json; charset=utf-8');
                echo json_encode(['success' => false, 'error' => 'Unauthorized']);
                exit;
            }
            header('Location: ' . base_url('admin/login'));
            exit;
        }

        $this->siteSettings = $this->adminModel->getSettings();
    }

    public function proxy_tts() {
        $text = isset($_GET['text']) ? trim($_GET['text']) : '';
        if (empty($text)) {
            header("HTTP/1.1 400 Bad Request");
            exit("Text is required");
        }
        
        $lang = isset($_GET['lang']) ? trim($_GET['lang']) : 'bn';
        
        $url = "https://translate.google.com/translate_tts?ie=UTF-8&tl=" . urlencode($lang) . "&client=tw-ob&q=" . urlencode($text);
        
        $audio = false;

        // Try cURL first with SSL verification disabled for local XAMPP/localhost support
        if (function_exists('curl_init')) {
            $ch = curl_init();
            curl_setopt($ch, CURLOPT_URL, $url);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_USERAGENT, 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/100.0.0.0 Safari/537.36');
            curl_setopt($ch, CURLOPT_TIMEOUT, 10);
            curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
            curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
            curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
            $audio = curl_exec($ch);
            curl_close($ch);
        }

        if ($audio === false) {
            $options = [
                "http" => [
                    "header" => "User-Agent: Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/100.0.0.0 Safari/537.36\r\n"
                ]
            ];
            $context = stream_context_create($options);
            $audio = @file_get_contents($url, false, $context);
        }

        if ($audio === false) {
            header("HTTP/1.1 500 Internal Server Error");
            exit("Failed to retrieve audio from TTS engine");
        }
        
        header("Content-Type: audio/mpeg");
        header("Content-Length: " . strlen($audio));
        echo $audio;
        exit;
    }

    // ------------------------------------------------------------------
    // Author requests — site users applying to become writers
    // ------------------------------------------------------------------
    public function author_requests() {
        if (file_exists(APPPATH . 'Helpers/AuthorRequestHelper.php')) {
            require_once APPPATH . 'Helpers/AuthorRequestHelper.php';
            if (class_exists('\App\Helpers\AuthorRequestHelper')) {
                try {
                    \App\Helpers\AuthorRequestHelper::ensureTables();
                } catch (\Throwable $e) {
                }
            }
        }

        $rows = [];
        $counts = ['pending' => 0, 'approved' => 0, 'rejected' => 0, 'total' => 0];

        try {
            $db = \Config\Database::pdoConnect();

            $stmt = $db->query("SELECT r.*,
                                       u.name AS user_name, u.email AS user_email, u.phone AS user_phone, u.author_slug
                                FROM author_requests r
                                LEFT JOIN customer_users u ON u.id = r.user_id
                                ORDER BY FIELD(r.status, 'pending', 'approved', 'rejected'), r.created_at DESC");
            $rows = $stmt ? ($stmt->fetchAll(\PDO::FETCH_ASSOC) ?: []) : [];

            $countStmt = $db->query("SELECT status, COUNT(*) AS total FROM author_requests GROUP BY status");
            if ($countStmt) {
                foreach (($countStmt->fetchAll(\PDO::FETCH_ASSOC) ?: []) as $countRow) {
                    $statusKey = (string)($countRow['status'] ?? '');
                    if (in_array($statusKey, ['pending', 'approved', 'rejected'], true)) {
                        $counts[$statusKey] = (int)($countRow['total'] ?? 0);
                    }
                }
            }
            $counts['total'] = $counts['pending'] + $counts['approved'] + $counts['rejected'];
        } catch (\Throwable $e) {
            $rows = [];
            $counts = ['pending' => 0, 'approved' => 0, 'rejected' => 0, 'total' => 0];
        }

        $this->view('admin/author_requests', [
            'requests'     => $rows,
            'counts'       => $counts,
            'settings'     => $this->siteSettings,
            'current_page' => 'author_requests'
        ]);
    }

    public function approve_author_request($id = null) {
        $requestId = (int)$id;
        $note = isset($_POST['admin_note']) ? trim((string)$_POST['admin_note']) : '';
        if ($note === '') {
            $note = null;
        }

        try {
            if ($requestId > 0) {
                if (file_exists(APPPATH . 'Helpers/AuthorRequestHelper.php')) {
                    require_once APPPATH . 'Helpers/AuthorRequestHelper.php';
                    if (class_exists('\App\Helpers\AuthorRequestHelper')) {
                        try {
                            \App\Helpers\AuthorRequestHelper::ensureTables();
                        } catch (\Throwable $e) {
                        }
                    }
                }

                $db = \Config\Database::pdoConnect();

                $db->prepare("UPDATE author_requests SET status='approved', reviewed_at=NOW(), admin_note=:note WHERE id=:id")
                   ->execute([':note' => $note, ':id' => $requestId]);

                $db->prepare("UPDATE customer_users SET is_author=1 WHERE id = (SELECT user_id FROM author_requests WHERE id=:id)")
                   ->execute([':id' => $requestId]);

                // Every approved author gets their own public profile link
                try {
                    $stReq = $db->prepare("SELECT user_id, full_name FROM author_requests WHERE id = :id LIMIT 1");
                    $stReq->execute([':id' => $requestId]);
                    $reqRow = $stReq->fetch(\PDO::FETCH_ASSOC);
                    if ($reqRow && !empty($reqRow['user_id'])) {
                        \App\Helpers\AuthorRequestHelper::ensureAuthorSlug((int)$reqRow['user_id'], (string)($reqRow['full_name'] ?? ''));
                    }
                } catch (\Throwable $eSlug) {
                }
            }
            $_SESSION['author_request_flash'] = 'রিকোয়েস্ট অনুমোদিত হয়েছে। ব্যবহারকারী এখন লেখক হিসেবে লেখা জমা দিতে পারবেন এবং নিজস্ব পাবলিক লেখক লিঙ্ক পাবেন।';
        } catch (\Throwable $e) {
            $_SESSION['author_request_flash'] = 'দুঃখিত, রিকোয়েস্টটি অনুমোদন করা যায়নি। আবার চেষ্টা করুন।';
        }

        header('Location: ' . base_url('admin/author_requests'));
        exit;
    }

    public function reject_author_request($id = null) {
        $requestId = (int)$id;
        $note = $_POST['admin_note'] ?? ($_GET['note'] ?? null);
        $note = $note !== null ? trim((string)$note) : '';
        if ($note === '') {
            $note = null;
        }

        try {
            if ($requestId > 0) {
                if (file_exists(APPPATH . 'Helpers/AuthorRequestHelper.php')) {
                    require_once APPPATH . 'Helpers/AuthorRequestHelper.php';
                    if (class_exists('\App\Helpers\AuthorRequestHelper')) {
                        try {
                            \App\Helpers\AuthorRequestHelper::ensureTables();
                        } catch (\Throwable $e) {
                        }
                    }
                }

                $db = \Config\Database::pdoConnect();

                $db->prepare("UPDATE author_requests SET status='rejected', reviewed_at=NOW(), admin_note=:note WHERE id=:id")
                   ->execute([':note' => $note, ':id' => $requestId]);

                $db->prepare("UPDATE customer_users SET is_author=0 WHERE id = (SELECT user_id FROM author_requests WHERE id=:id)")
                   ->execute([':id' => $requestId]);
            }
            $_SESSION['author_request_flash'] = 'রিকোয়েস্ট বাতিল করা হয়েছে।';
        } catch (\Throwable $e) {
            $_SESSION['author_request_flash'] = 'দুঃখিত, রিকোয়েস্টটি বাতিল করা যায়নি। আবার চেষ্টা করুন।';
        }

        header('Location: ' . base_url('admin/author_requests'));
        exit;
    }

    public function set_author_slug($userId = null) {
        $userId = (int)$userId;
        $rawSlug = trim((string)($_POST['author_slug'] ?? ''));

        try {
            if ($userId > 0) {
                if (file_exists(APPPATH . 'Helpers/AuthorRequestHelper.php')) {
                    require_once APPPATH . 'Helpers/AuthorRequestHelper.php';
                }
                $result = \App\Helpers\AuthorRequestHelper::setAuthorSlug($userId, $rawSlug);
                if (!empty($result['ok'])) {
                    $_SESSION['author_request_flash'] = 'লেখকের ইউজারনেম সংরক্ষণ করা হয়েছে: ' . $result['slug'] . ' — পাবলিক লিংক: ' . base_url('author/' . $result['slug']);
                } else {
                    $_SESSION['author_request_flash'] = 'ইউজারনেম সংরক্ষণ ব্যর্থ: ' . ($result['error'] ?? 'অজানা ত্রুটি');
                }
            }
        } catch (\Throwable $e) {
            $_SESSION['author_request_flash'] = 'ইউজারনেম সংরক্ষণ করা যায়নি। আবার চেষ্টা করুন।';
        }

        header('Location: ' . base_url('admin/author_requests'));
        exit;
    }

    public function index() {
        $postModel = $this->model('PostModel');
        $adminModel = $this->model('AdminModel');
        
        $posts = $postModel->getAllPosts(5); // Show only last 5 on dashboard
        $stats = $adminModel->getStats();
        $chartData = $adminModel->getChartData();
        
        // Fetch pending comments (limit to 5)
        $allComments = $adminModel->getComments();
        $pendingComments = array_slice(array_filter($allComments, function($c) {
            return $c['status'] === 'pending';
        }), 0, 5);

        // Fetch unread messages (limit to 5)
        $allMessages = $adminModel->getMessages();
        $unreadMessages = array_slice(array_filter($allMessages, function($m) {
            return $m['status'] === 'unread';
        }), 0, 5);

        // Fetch unanswered questions (limit to 5)
        $unansweredQuestions = $adminModel->getUserQuestions(5, 'pending');

        // Fetch orders stats (E-commerce disabled)
        $totalSales = 0;
        $pendingOrdersCount = 0;
        $recentOrders = [];

        // Fetch donations stats
        $donations = $adminModel->getDonations();
        $totalDonationsAmount = 0;
        $pendingDonationsCount = 0;
        foreach ($donations as $donation) {
            if ($donation['status'] === 'completed') {
                $totalDonationsAmount += $donation['amount'];
            }
            if ($donation['status'] === 'pending') {
                $pendingDonationsCount++;
            }
        }
        $recentDonations = array_slice($donations, 0, 5);

        // Fetch subscribers
        $subscribers = $adminModel->getSubscribers();
        $totalSubscribersCount = count($subscribers);

        // Fetch pending questions & guest answers counts
        $pendingQuestionsCount = count($adminModel->getUserQuestions(null, 'pending'));
        $pendingGuestAnswersCount = count($adminModel->getAllAnswers('pending'));

        // Top viewed posts & Real-time latest viewed posts
        $topPosts = $adminModel->getTopPosts(5);
        $latestViewedPosts = $adminModel->getLatestViewedPosts(5);

        // Draft posts count
        $draftPostsCount = $adminModel->getDraftPostsCount();

        // Category distribution for donut chart
        $categoryDistribution = $adminModel->getCategoryDistribution();

        // Monthly posts chart (12 months)
        $monthlyChartData = $adminModel->getMonthlyPostsChart();

        // Content health check
        $contentHealth = $adminModel->getContentHealth();

        // Recent subscribers
        $recentSubscribers = $adminModel->getRecentSubscribers(5);

        // Media stats
        $mediaStats = $adminModel->getMediaStats();

        // Server info
        $projectPath = dirname(APPROOT);
        $serverInfo = [
            'php_version'  => PHP_VERSION,
            'disk_total'   => function_exists('disk_total_space') ? @disk_total_space($projectPath) : 0,
            'disk_free'    => function_exists('disk_free_space') ? @disk_free_space($projectPath) : 0,
            'memory_limit' => ini_get('memory_limit'),
            'upload_max'   => ini_get('upload_max_filesize'),
        ];

        // Google Drive storage quotas
        $googleDrivesQuota = [];
        $drivesJson = $this->siteSettings['google_drives'] ?? '[]';
        $googleDrives = json_decode($drivesJson, true) ?: [];
        if (!empty($googleDrives)) {
            require_once APPPATH . 'Helpers/GoogleDrive.php';
            foreach ($googleDrives as $gd) {
                if (($gd['status'] ?? 'active') === 'active') {
                    $driveName = $gd['name'] ?? 'Google Drive';
                    $driveId   = $gd['id'] ?? '';
                    try {
                        $quota = \App\Helpers\GoogleDrive::getStorageQuota($gd);
                        $quota['id']   = $driveId;
                        $quota['name'] = $driveName;
                        $googleDrivesQuota[] = $quota;
                    } catch (\Exception $e) {
                        $googleDrivesQuota[] = [
                            'id'         => $driveId,
                            'name'       => $driveName,
                            'total_gb'   => 0,
                            'used_gb'    => 0,
                            'free_gb'    => 0,
                            'percent'    => 0,
                            'unlimited'  => false,
                            'user_name'  => '',
                            'user_email' => '',
                            'error'      => $e->getMessage()
                        ];
                    }
                }
            }
        }

        $this->view('admin/dashboard', [
            'title' => 'Admin Dashboard',
            'posts' => $posts,
            'stats' => $stats,
            'chartData' => $chartData,
            'top_posts' => $topPosts,
            'latest_viewed_posts' => $latestViewedPosts,
            'least_viewed_posts' => $latestViewedPosts,
            'draft_posts_count' => $draftPostsCount,
            'category_distribution' => $categoryDistribution,
            'monthly_chart' => $monthlyChartData,
            'content_health' => $contentHealth,
            'recent_subscribers' => $recentSubscribers,
            'media_stats' => $mediaStats,
            'server_info' => $serverInfo,
            'google_drives_quota' => $googleDrivesQuota,
            'pending_comments' => $pendingComments,
            'unread_messages' => $unreadMessages,
            'unanswered_questions' => $unansweredQuestions,
            'total_sales' => $totalSales,
            'pending_orders_count' => $pendingOrdersCount,
            'recent_orders' => $recentOrders,
            'total_donations_amount' => $totalDonationsAmount,
            'pending_donations_count' => $pendingDonationsCount,
            'recent_donations' => $recentDonations,
            'total_subscribers_count' => $totalSubscribersCount,
            'pending_questions_count' => $pendingQuestionsCount,
            'pending_guest_answers_count' => $pendingGuestAnswersCount,
            'daily_views_chart' => $adminModel->getDailyViewsChart(7),
            'visitor_today' => (int)\Config\Database::pdoConnect()->query("SELECT COUNT(*) FROM visitor_logs WHERE DATE(visited_at) = CURDATE()")->fetchColumn(),
            'visitor_unique_today' => (int)\Config\Database::pdoConnect()->query("SELECT COUNT(DISTINCT ip_address) FROM visitor_logs WHERE DATE(visited_at) = CURDATE()")->fetchColumn(),
            'search_analytics' => $adminModel->getSearchAnalytics(6),
            'category_views_leaderboard' => $adminModel->getCategoryViewsLeaderboard(6),
            'db_health' => $adminModel->getDatabaseHealth(),
            'most_discussed' => $adminModel->getMostDiscussedArticles(5),
            'current_page' => 'dashboard',
            'settings' => $this->siteSettings
        ]);
    }

    public function quick_db_backup() {
        $root = dirname(APPROOT);
        $zipFile = $root . '/response_database_backup.zip';
        $sqlFile = $root . '/response_database_backup.sql';
        
        $fileToDownload = file_exists($zipFile) ? $zipFile : (file_exists($sqlFile) ? $sqlFile : null);
        if ($fileToDownload && file_exists($fileToDownload)) {
            while (ob_get_level()) {
                ob_end_clean();
            }
            header('Content-Description: File Transfer');
            header('Content-Type: application/octet-stream');
            header('Content-Disposition: attachment; filename="' . basename($fileToDownload) . '"');
            header('Expires: 0');
            header('Cache-Control: must-revalidate');
            header('Pragma: public');
            header('Content-Length: ' . filesize($fileToDownload));
            readfile($fileToDownload);
            exit;
        }
        
        header('Location: ' . URLROOT . '/admin');
        exit;
    }

    public function visitor_overview() {
        $this->renderVisitorTracking('overview');
    }

    public function visitor_searches() {
        $this->renderVisitorTracking('searches');
    }

    public function visitor_locations() {
        $this->renderVisitorTracking('locations');
    }

    public function visitor_visits() {
        $this->renderVisitorTracking('visits');
    }

    public function visitor_reports() {
        $this->renderVisitorTracking('reports');
    }

    public function visitor_security() {
        $this->renderVisitorTracking('security');
    }

    private function buildVisitorDateFilter($col = 'visited_at') {
        $period   = $_GET['period'] ?? 'all';
        $month    = trim($_GET['month'] ?? date('Y-m'));
        $year     = trim($_GET['year'] ?? date('Y'));
        $dateFrom = trim($_GET['date_from'] ?? '');
        $dateTo   = trim($_GET['date_to'] ?? '');

        $where = '1=1';
        $params = [];
        $label = 'এ পর্যন্ত সকল ডাটা (All Time)';

        if ($period === 'today') {
            $where = "DATE($col) = CURDATE()";
            $label = 'আজকের ডাটা (' . date('d M Y') . ')';
        } elseif ($period === 'monthly' && preg_match('/^\d{4}-\d{2}$/', $month)) {
            $where = "DATE_FORMAT($col, '%Y-%m') = :m";
            $params[':m'] = $month;
            $label = 'মাসিক: ' . $month;
        } elseif ($period === 'yearly' && preg_match('/^\d{4}$/', $year)) {
            $where = "YEAR($col) = :y";
            $params[':y'] = (int)$year;
            $label = 'বাৎসরিক: ' . $year;
        } elseif ($period === 'custom' && ($dateFrom !== '' || $dateTo !== '')) {
            $parts = [];
            if ($dateFrom !== '' && preg_match('/^\d{4}-\d{2}-\d{2}$/', $dateFrom)) {
                $parts[] = "DATE($col) >= :df";
                $params[':df'] = $dateFrom;
            }
            if ($dateTo !== '' && preg_match('/^\d{4}-\d{2}-\d{2}$/', $dateTo)) {
                $parts[] = "DATE($col) <= :dt";
                $params[':dt'] = $dateTo;
            }
            if (!empty($parts)) {
                $where = implode(' AND ', $parts);
                $label = ($dateFrom ?: '...') . ' থেকে ' . ($dateTo ?: '...');
            }
        }
        return [
            'where' => $where,
            'params' => $params,
            'period' => $period,
            'month' => $month,
            'year' => $year,
            'date_from' => $dateFrom,
            'date_to' => $dateTo,
            'label' => $label,
        ];
    }

    public function visitor_export() {
        require_once APPPATH . 'Helpers/VisitorTracker.php';
        \App\Helpers\VisitorTracker::ensureTables();
        $db = \Config\Database::pdoConnect();

        $reportType = $_GET['report_type'] ?? 'all_visits';
        $col = ($reportType === 'searches') ? 'searched_at' : 'visited_at';
        $df = $this->buildVisitorDateFilter($col);
        $where = $df['where'];
        $params = $df['params'];

        $filename = 'visitor_report_' . $reportType . '_' . date('Y-m-d_His') . '.csv';
        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        echo "\xEF\xBB\xBF"; // UTF-8 BOM for Excel

        $out = fopen('php://output', 'w');

        if ($reportType === 'monthly') {
            fputcsv($out, ['Month (YYYY-MM)', 'Total Visits', 'Unique IPs', 'Unique Countries']);
            $st = $db->prepare("
                SELECT DATE_FORMAT(visited_at, '%Y-%m') as period_key,
                       COUNT(*) as total_visits,
                       COUNT(DISTINCT ip_address) as unique_ips,
                       COUNT(DISTINCT NULLIF(NULLIF(country, ''), 'Unknown')) as unique_countries
                FROM visitor_logs
                WHERE $where
                GROUP BY period_key
                ORDER BY period_key DESC
            ");
            $st->execute($params);
            while ($row = $st->fetch(\PDO::FETCH_ASSOC)) {
                fputcsv($out, [$row['period_key'], $row['total_visits'], $row['unique_ips'], $row['unique_countries']]);
            }
        } elseif ($reportType === 'yearly') {
            fputcsv($out, ['Year', 'Total Visits', 'Unique IPs', 'Unique Countries']);
            $st = $db->prepare("
                SELECT YEAR(visited_at) as period_key,
                       COUNT(*) as total_visits,
                       COUNT(DISTINCT ip_address) as unique_ips,
                       COUNT(DISTINCT NULLIF(NULLIF(country, ''), 'Unknown')) as unique_countries
                FROM visitor_logs
                WHERE $where
                GROUP BY period_key
                ORDER BY period_key DESC
            ");
            $st->execute($params);
            while ($row = $st->fetch(\PDO::FETCH_ASSOC)) {
                fputcsv($out, [$row['period_key'], $row['total_visits'], $row['unique_ips'], $row['unique_countries']]);
            }
        } elseif ($reportType === 'ip_summary') {
            fputcsv($out, ['IP Address', 'Country', 'City', 'ISP', 'ASN/Org', 'VPN/Proxy', 'Lat', 'Lon', 'Visitor Name', 'Visitor Email', 'Total Visits', 'Device', 'Browser', 'Last Page', 'Last Seen']);
            $st = $db->prepare("
                SELECT ip_address, MAX(country) as country, MAX(city) as city, MAX(isp) as isp,
                       MAX(org_asn) as org_asn, MAX(is_proxy) as is_proxy, MAX(lat) as lat, MAX(lon) as lon,
                       MAX(visitor_name) as visitor_name, MAX(visitor_email) as visitor_email,
                       COUNT(*) as visit_count, MAX(device_type) as device_type, MAX(browser) as browser,
                       MAX(page_url) as last_page, MAX(visited_at) as last_seen
                FROM visitor_logs
                WHERE $where
                GROUP BY ip_address
                ORDER BY visit_count DESC, last_seen DESC
            ");
            $st->execute($params);
            while ($row = $st->fetch(\PDO::FETCH_ASSOC)) {
                fputcsv($out, [$row['ip_address'], $row['country'], $row['city'], $row['isp'], $row['org_asn'], !empty($row['is_proxy']) ? 'Yes' : 'No', $row['lat'], $row['lon'], $row['visitor_name'], $row['visitor_email'], $row['visit_count'], $row['device_type'], $row['browser'], $row['last_page'], $row['last_seen']]);
            }
        } elseif ($reportType === 'searches') {
            fputcsv($out, ['ID', 'Query', 'Results Count', 'IP Address', 'Country', 'Source', 'Searched At']);
            $st = $db->prepare("SELECT id, query, results_count, ip_address, country, source, searched_at FROM visitor_search_events WHERE $where ORDER BY id DESC");
            $st->execute($params);
            while ($row = $st->fetch(\PDO::FETCH_ASSOC)) {
                fputcsv($out, [$row['id'], $row['query'], $row['results_count'], $row['ip_address'], $row['country'], $row['source'], $row['searched_at']]);
            }
        } else {
            fputcsv($out, ['ID', 'Visited At', 'IP Address', 'Visitor Name', 'Visitor Email', 'Country', 'City', 'ISP', 'VPN/Proxy', 'Lat', 'Lon', 'Page URL', 'Referrer', 'Device', 'Browser', 'OS', 'Screen', 'Timezone', 'Language', 'Duration (s)']);
            $st = $db->prepare("SELECT id, visited_at, ip_address, visitor_name, visitor_email, country, city, isp, is_proxy, lat, lon, page_url, referrer, device_type, browser, os, screen_res, timezone, language, duration_sec FROM visitor_logs WHERE $where ORDER BY id DESC");
            $st->execute($params);
            while ($row = $st->fetch(\PDO::FETCH_ASSOC)) {
                fputcsv($out, [$row['id'], $row['visited_at'], $row['ip_address'], $row['visitor_name'], $row['visitor_email'], $row['country'], $row['city'], $row['isp'], !empty($row['is_proxy']) ? 'Yes' : 'No', $row['lat'], $row['lon'], $row['page_url'], $row['referrer'], $row['device_type'], $row['browser'], $row['os'], $row['screen_res'], $row['timezone'], $row['language'], $row['duration_sec']]);
            }
        }
        fclose($out);
        exit;
    }

    public function visitor_block_ip() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . URLROOT . '/admin/visitor_security');
            exit;
        }
        require_once APPPATH . 'Helpers/VisitorTracker.php';
        \App\Helpers\VisitorTracker::ensureTables();
        $ip = trim($_POST['ip_address'] ?? '');
        $reason = trim($_POST['reason'] ?? 'Manual block from Visitor Tracking');
        $redirect = trim($_POST['redirect'] ?? '/admin/visitor_security');

        if (filter_var($ip, FILTER_VALIDATE_IP)) {
            $myIp = \App\Helpers\VisitorTracker::getClientIp();
            if ($ip === $myIp) {
                header('Location: ' . URLROOT . $redirect . (strpos($redirect, '?') !== false ? '&' : '?') . 'msg=self_ip_error');
                exit;
            }
            $db = \Config\Database::pdoConnect();
            $db->prepare("INSERT INTO blocked_ips (ip_address, reason, blocked_by) VALUES (?, ?, 'Admin') ON DUPLICATE KEY UPDATE reason = VALUES(reason), blocked_at = CURRENT_TIMESTAMP")
               ->execute([$ip, mb_substr($reason, 0, 250, 'UTF-8')]);
            \App\Helpers\VisitorTracker::syncBlockedIpsCache();
        }
        header('Location: ' . URLROOT . $redirect . (strpos($redirect, '?') !== false ? '&' : '?') . 'msg=ip_blocked');
        exit;
    }

    public function visitor_unblock_ip() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . URLROOT . '/admin/visitor_security');
            exit;
        }
        require_once APPPATH . 'Helpers/VisitorTracker.php';
        \App\Helpers\VisitorTracker::ensureTables();
        $ip = trim($_POST['ip_address'] ?? '');
        $redirect = trim($_POST['redirect'] ?? '/admin/visitor_security');
        if ($ip !== '') {
            $db = \Config\Database::pdoConnect();
            $db->prepare("DELETE FROM blocked_ips WHERE ip_address = ?")->execute([$ip]);
            \App\Helpers\VisitorTracker::syncBlockedIpsCache();
        }
        header('Location: ' . URLROOT . $redirect . (strpos($redirect, '?') !== false ? '&' : '?') . 'msg=ip_unblocked');
        exit;
    }

    public function visitor_security_save() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            require_once APPPATH . 'Helpers/VisitorTracker.php';
            $settings = [
                'rate_limit_enabled' => !empty($_POST['rate_limit_enabled']),
                'rate_limit_max' => max(10, intval($_POST['rate_limit_max'] ?? 120)),
                'block_scrapers' => !empty($_POST['block_scrapers']),
                'auto_block_on_rate_limit' => !empty($_POST['auto_block_on_rate_limit']),
            ];
            \App\Helpers\VisitorTracker::saveSecuritySettings($settings);
        }
        header('Location: ' . URLROOT . '/admin/visitor_security?msg=sec_saved');
        exit;
    }

    public function visitor_security_clear_log() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            require_once APPPATH . 'Helpers/VisitorTracker.php';
            $file = \App\Helpers\VisitorTracker::getSecurityCacheDir() . '/security_block_log.json';
            @file_put_contents($file, '[]');
        }
        header('Location: ' . URLROOT . '/admin/visitor_security?msg=sec_cleared');
        exit;
    }

    public function clear_visitor_logs() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . URLROOT . '/admin/visitor_overview');
            exit;
        }
        require_once APPPATH . 'Helpers/VisitorTracker.php';
        \App\Helpers\VisitorTracker::ensureTables();
        $db = \Config\Database::pdoConnect();
        $type = $_POST['type'] ?? 'visits';
        if ($type === 'searches') {
            $db->exec("TRUNCATE TABLE visitor_search_events");
            $db->exec("TRUNCATE TABLE search_logs");
            header('Location: ' . URLROOT . '/admin/visitor_searches?msg=cleared');
        } else {
            $db->exec("TRUNCATE TABLE visitor_logs");
            header('Location: ' . URLROOT . '/admin/visitor_overview?msg=cleared');
        }
        exit;
    }

    private function renderVisitorTracking($tab) {
        require_once APPPATH . 'Helpers/VisitorTracker.php';
        \App\Helpers\VisitorTracker::ensureTables();
        if ($tab === 'overview' || $tab === 'locations') {
            \App\Helpers\VisitorTracker::resolvePendingGeoIps(10);
        }

        $db = \Config\Database::pdoConnect();
        $searchFilter = trim($_GET['q'] ?? '');
        $zeroOnly = isset($_GET['zero']) && $_GET['zero'] === '1';

        $summary = [
            'total_visits' => (int)$db->query("SELECT COUNT(*) FROM visitor_logs")->fetchColumn(),
            'today_visits' => (int)$db->query("SELECT COUNT(*) FROM visitor_logs WHERE DATE(visited_at) = CURDATE()")->fetchColumn(),
            'unique_ips'   => (int)$db->query("SELECT COUNT(DISTINCT ip_address) FROM visitor_logs")->fetchColumn(),
            'unique_countries' => (int)$db->query("SELECT COUNT(DISTINCT country) FROM visitor_logs WHERE country != '' AND country != 'Unknown'")->fetchColumn(),
            'total_searches' => (int)$db->query("SELECT COALESCE(SUM(hits), 0) FROM search_logs")->fetchColumn(),
            'zero_result_searches' => (int)$db->query("SELECT COUNT(*) FROM search_logs WHERE results_count = 0")->fetchColumn(),
        ];

        $dailyChart = [];
        for ($i = 6; $i >= 0; $i--) {
            $d = date('Y-m-d', strtotime("-$i days"));
            $dailyChart[$d] = ['label' => date('d M', strtotime($d)), 'visits' => 0, 'searches' => 0];
        }
        foreach ($db->query("SELECT DATE(visited_at) as d, COUNT(*) as cnt FROM visitor_logs WHERE visited_at >= DATE_SUB(CURDATE(), INTERVAL 6 DAY) GROUP BY DATE(visited_at)")->fetchAll(\PDO::FETCH_ASSOC) as $r) {
            if (isset($dailyChart[$r['d']])) $dailyChart[$r['d']]['visits'] = (int)$r['cnt'];
        }
        foreach ($db->query("SELECT DATE(searched_at) as d, COUNT(*) as cnt FROM visitor_search_events WHERE searched_at >= DATE_SUB(CURDATE(), INTERVAL 6 DAY) GROUP BY DATE(searched_at)")->fetchAll(\PDO::FETCH_ASSOC) as $r) {
            if (isset($dailyChart[$r['d']])) $dailyChart[$r['d']]['searches'] = (int)$r['cnt'];
        }

        $topSearches = [];
        $recentSearches = [];
        if ($tab === 'searches' || $tab === 'overview') {
            $whereParts = [];
            $params = [];
            if ($searchFilter !== '') {
                $whereParts[] = "query LIKE :sq";
                $params[':sq'] = '%' . $searchFilter . '%';
            }
            if ($zeroOnly) {
                $whereParts[] = "results_count = 0";
            }
            $whereSql = !empty($whereParts) ? ('WHERE ' . implode(' AND ', $whereParts)) : '';
            $st1 = $db->prepare("SELECT * FROM search_logs $whereSql ORDER BY hits DESC, last_searched_at DESC LIMIT 100");
            $st1->execute($params);
            $topSearches = $st1->fetchAll(\PDO::FETCH_ASSOC);

            $recentSearches = $db->query("SELECT * FROM visitor_search_events ORDER BY id DESC LIMIT 80")->fetchAll(\PDO::FETCH_ASSOC);
        }

        $countryStats = [];
        $ipLogs = [];
        if ($tab === 'locations' || $tab === 'overview') {
            $countryStats = $db->query("
                SELECT COALESCE(NULLIF(country, ''), 'Unknown') as country, country_code, COUNT(*) as visits, COUNT(DISTINCT ip_address) as unique_ips
                FROM visitor_logs
                GROUP BY country, country_code
                ORDER BY visits DESC
                LIMIT 25
            ")->fetchAll(\PDO::FETCH_ASSOC);

            $ipLogs = $db->query("
                SELECT ip_address, MAX(country) as country, MAX(city) as city, MAX(isp) as isp,
                       MAX(org_asn) as org_asn, MAX(is_proxy) as is_proxy, MAX(lat) as lat, MAX(lon) as lon,
                       MAX(visitor_name) as visitor_name, MAX(visitor_email) as visitor_email,
                       COUNT(*) as visit_count, MAX(page_url) as last_page, MAX(device_type) as device_type,
                       MAX(browser) as browser, MAX(visited_at) as last_seen
                FROM visitor_logs
                GROUP BY ip_address
                ORDER BY last_seen DESC
                LIMIT 100
            ")->fetchAll(\PDO::FETCH_ASSOC);
        }

        $topPages = [];
        $topReferrers = [];
        $deviceBreakdown = [];
        $recentVisits = [];
        if ($tab === 'visits' || $tab === 'overview') {
            $topPages = $db->query("
                SELECT page_url, COUNT(*) as hits, COUNT(DISTINCT ip_address) as unique_visitors
                FROM visitor_logs
                GROUP BY page_url
                ORDER BY hits DESC
                LIMIT 20
            ")->fetchAll(\PDO::FETCH_ASSOC);

            $topReferrers = $db->query("
                SELECT COALESCE(NULLIF(referrer, ''), 'Direct / Bookmark') as ref_source, COUNT(*) as hits
                FROM visitor_logs
                GROUP BY ref_source
                ORDER BY hits DESC
                LIMIT 15
            ")->fetchAll(\PDO::FETCH_ASSOC);

            $deviceBreakdown = $db->query("
                SELECT device_type, browser, os, COUNT(*) as hits
                FROM visitor_logs
                GROUP BY device_type, browser, os
                ORDER BY hits DESC
                LIMIT 15
            ")->fetchAll(\PDO::FETCH_ASSOC);

            $recentVisits = $db->query("
                SELECT * FROM visitor_logs ORDER BY id DESC LIMIT 100
            ")->fetchAll(\PDO::FETCH_ASSOC);
        }

        $pageMap = [
            'overview'  => 'visitor_overview',
            'searches'  => 'visitor_searches',
            'locations' => 'visitor_locations',
            'visits'    => 'visitor_visits',
            'reports'   => 'visitor_reports',
            'security'  => 'visitor_security',
        ];

        $blockedIpsList = [];
        $blockedIpsMap = [];
        try {
            $blockedIpsList = $db->query("SELECT * FROM blocked_ips ORDER BY id DESC")->fetchAll(\PDO::FETCH_ASSOC);
            foreach ($blockedIpsList as $bi) {
                $blockedIpsMap[$bi['ip_address']] = true;
            }
        } catch (\Throwable $e) {}

        $reportData = [];
        if ($tab === 'reports') {
            $reportType = $_GET['report_type'] ?? 'all_visits';
            $col = ($reportType === 'searches') ? 'searched_at' : 'visited_at';
            $df = $this->buildVisitorDateFilter($col);
            $where = $df['where'];
            $params = $df['params'];

            $page = max(1, intval($_GET['page'] ?? 1));
            $perPage = 100;
            $offset = ($page - 1) * $perPage;
            $totalRows = 0;
            $rows = [];

            if ($reportType === 'monthly') {
                $st = $db->prepare("
                    SELECT DATE_FORMAT(visited_at, '%Y-%m') as period_key,
                           COUNT(*) as total_visits,
                           COUNT(DISTINCT ip_address) as unique_ips,
                           COUNT(DISTINCT NULLIF(NULLIF(country, ''), 'Unknown')) as unique_countries
                    FROM visitor_logs
                    WHERE $where
                    GROUP BY period_key
                    ORDER BY period_key DESC
                ");
                $st->execute($params);
                $rows = $st->fetchAll(\PDO::FETCH_ASSOC);
                $totalRows = count($rows);
            } elseif ($reportType === 'yearly') {
                $st = $db->prepare("
                    SELECT YEAR(visited_at) as period_key,
                           COUNT(*) as total_visits,
                           COUNT(DISTINCT ip_address) as unique_ips,
                           COUNT(DISTINCT NULLIF(NULLIF(country, ''), 'Unknown')) as unique_countries
                    FROM visitor_logs
                    WHERE $where
                    GROUP BY period_key
                    ORDER BY period_key DESC
                ");
                $st->execute($params);
                $rows = $st->fetchAll(\PDO::FETCH_ASSOC);
                $totalRows = count($rows);
            } elseif ($reportType === 'ip_summary') {
                $cntSt = $db->prepare("SELECT COUNT(DISTINCT ip_address) FROM visitor_logs WHERE $where");
                $cntSt->execute($params);
                $totalRows = (int)$cntSt->fetchColumn();

                $st = $db->prepare("
                    SELECT ip_address, MAX(country) as country, MAX(city) as city, MAX(isp) as isp,
                           MAX(org_asn) as org_asn, MAX(is_proxy) as is_proxy, MAX(lat) as lat, MAX(lon) as lon,
                           MAX(visitor_name) as visitor_name, MAX(visitor_email) as visitor_email,
                           COUNT(*) as visit_count, MAX(device_type) as device_type, MAX(browser) as browser,
                           MAX(page_url) as last_page, MAX(visited_at) as last_seen
                    FROM visitor_logs
                    WHERE $where
                    GROUP BY ip_address
                    ORDER BY visit_count DESC, last_seen DESC
                    LIMIT $perPage OFFSET $offset
                ");
                $st->execute($params);
                $rows = $st->fetchAll(\PDO::FETCH_ASSOC);
            } elseif ($reportType === 'searches') {
                $cntSt = $db->prepare("SELECT COUNT(*) FROM visitor_search_events WHERE $where");
                $cntSt->execute($params);
                $totalRows = (int)$cntSt->fetchColumn();

                $st = $db->prepare("SELECT * FROM visitor_search_events WHERE $where ORDER BY id DESC LIMIT $perPage OFFSET $offset");
                $st->execute($params);
                $rows = $st->fetchAll(\PDO::FETCH_ASSOC);
            } else {
                $cntSt = $db->prepare("SELECT COUNT(*) FROM visitor_logs WHERE $where");
                $cntSt->execute($params);
                $totalRows = (int)$cntSt->fetchColumn();

                $st = $db->prepare("SELECT * FROM visitor_logs WHERE $where ORDER BY id DESC LIMIT $perPage OFFSET $offset");
                $st->execute($params);
                $rows = $st->fetchAll(\PDO::FETCH_ASSOC);
            }

            $reportData = [
                'report_type' => $reportType,
                'filter' => $df,
                'rows' => $rows,
                'total_rows' => $totalRows,
                'page' => $page,
                'per_page' => $perPage,
                'total_pages' => max(1, (int)ceil($totalRows / $perPage)),
            ];
        }

        $securityData = [];
        if ($tab === 'security') {
            $securityData = [
                'blocked_ips' => $blockedIpsList,
                'settings' => \App\Helpers\VisitorTracker::getSecuritySettings(),
                'events' => \App\Helpers\VisitorTracker::getSecurityEvents(),
                'my_ip' => \App\Helpers\VisitorTracker::getClientIp(),
            ];
        }

        $this->view('admin/visitor_tracking', [
            'current_page' => $pageMap[$tab] ?? 'visitor_overview',
            'active_tab' => $tab,
            'summary' => $summary,
            'daily_chart' => array_values($dailyChart),
            'top_searches' => $topSearches,
            'recent_searches' => $recentSearches,
            'country_stats' => $countryStats,
            'ip_logs' => $ipLogs,
            'top_pages' => $topPages,
            'top_referrers' => $topReferrers,
            'device_breakdown' => $deviceBreakdown,
            'recent_visits' => $recentVisits,
            'search_filter' => $searchFilter,
            'zero_only' => $zeroOnly,
            'blocked_ips_map' => $blockedIpsMap,
            'report_data' => $reportData,
            'security_data' => $securityData,
            'settings' => $this->siteSettings
        ]);
    }

    public function get_post_ajax($id) {
        header('Content-Type: application/json; charset=utf-8');
        $postModel = $this->model('PostModel');
        $post = $postModel->getPostById($id);
        if ($post) {
            $data = [
                'success' => true,
                'id' => $post['id'],
                'title' => $post['title'] ?? '',
                'content' => !empty($post['content']) ? preg_replace('/<\/blockquote>\s*<blockquote[^>]*>/i', '<br>', $post['content']) : '',
                'image' => !empty($post['featured_image']) ? ((strpos($post['featured_image'], 'http://') === 0 || strpos($post['featured_image'], 'https://') === 0) ? $post['featured_image'] : resolve_dynamic_url($post['featured_image'], '/public/img/')) : '',
                'created_at' => !empty($post['created_at']) ? date('Y/m/d', strtotime($post['created_at'])) : '',
                'status' => $post['status'] ?? 'published',
                'slug' => $post['slug'] ?? ''
            ];
            
            $json = json_encode($data, JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE);
            if ($json === false) {
                echo json_encode([
                    'success' => false,
                    'error' => 'JSON encoding failed: ' . json_last_error_msg()
                ]);
            } else {
                echo $json;
            }
        } else {
            echo json_encode(['success' => false, 'error' => 'Post not found']);
        }
        exit;
    }
        

    public function ajax_search_posts() {
        header('Content-Type: application/json; charset=utf-8');
        
        // Check for admin session (admin uses admin_id or user_id)
        if (empty($_SESSION['admin_id']) && empty($_SESSION['user_id'])) {
            echo json_encode(['success' => false, 'error' => 'Unauthorized'], JSON_UNESCAPED_UNICODE);
            exit;
        }

        $query = isset($_GET['q']) ? trim($_GET['q']) : (isset($_POST['q']) ? trim($_POST['q']) : '');
        if (empty($query)) {
            $query = isset($_GET['search']) ? trim($_GET['search']) : '';
        }

        if (mb_strlen($query, 'UTF-8') < 1) {
            echo json_encode([
                'success' => true,
                'total' => 0,
                'posts' => []
            ], JSON_UNESCAPED_UNICODE);
            exit;
        }

        $categoryId = isset($_GET['category_id']) && $_GET['category_id'] !== '' ? (int)$_GET['category_id'] : null;

        $postModel = $this->model('PostModel');
        $posts = $postModel->searchPostsFast($query, 60, true, $categoryId);

        echo json_encode([
            'success' => true,
            'query' => $query,
            'total' => count($posts),
            'posts' => $posts
        ], JSON_UNESCAPED_UNICODE);
        exit;
    }

    public function ajax_hybrid_search() {
        header('Content-Type: application/json; charset=utf-8');
        if (empty($_SESSION['admin_id']) && empty($_SESSION['user_id'])) {
            echo json_encode(['success' => false, 'error' => 'Unauthorized'], JSON_UNESCAPED_UNICODE);
            exit;
        }

        $query = isset($_GET['q']) ? trim($_GET['q']) : (isset($_POST['q']) ? trim($_POST['q']) : '');
        if ($query === '') {
            echo json_encode(['success' => true, 'total' => 0, 'posts' => []], JSON_UNESCAPED_UNICODE);
            exit;
        }

        $categoryId = isset($_GET['category_id']) && $_GET['category_id'] !== '' ? (int)$_GET['category_id'] : null;
        require_once APPPATH . 'Helpers/VectorSearch.php';
        $start = microtime(true);
        $posts = \App\Helpers\VectorSearch::hybridSearch($query, 60, true, $categoryId);
        $elapsedMs = round((microtime(true) - $start) * 1000, 1);

        echo json_encode([
            'success' => true,
            'engine' => 'hybrid_vector_rrf',
            'query' => $query,
            'total' => count($posts),
            'elapsed_ms' => $elapsedMs,
            'posts' => $posts
        ], JSON_UNESCAPED_UNICODE);
        exit;
    }

    public function ajax_rebuild_vectors() {
        header('Content-Type: application/json; charset=utf-8');
        if (empty($_SESSION['admin_id']) && empty($_SESSION['user_id'])) {
            echo json_encode(['success' => false, 'error' => 'Unauthorized'], JSON_UNESCAPED_UNICODE);
            exit;
        }

        require_once APPPATH . 'Helpers/VectorSearch.php';
        $res = \App\Helpers\VectorSearch::rebuildAll();
        echo json_encode([
            'success' => true,
            'indexed' => $res['indexed'],
            'elapsed_ms' => $res['elapsed_ms']
        ], JSON_UNESCAPED_UNICODE);
        exit;
    }

    public function ajax_all_posts_index() {
        header('Content-Type: application/json; charset=utf-8');
        header('Cache-Control: private, max-age=300');
        if (empty($_SESSION['admin_id']) && empty($_SESSION['user_id'])) {
            echo json_encode(['success' => false, 'error' => 'Unauthorized'], JSON_UNESCAPED_UNICODE);
            exit;
        }
        $postModel = $this->model('PostModel');
        $catalog = $postModel->getAllPostsForSearchCatalog();
        echo json_encode([
            'success' => true,
            'total' => count($catalog),
            'posts' => $catalog
        ], JSON_UNESCAPED_UNICODE);
        exit;
    }

    public function get_folder_posts_ajax($category_id) {
        header('Content-Type: application/json; charset=utf-8');
        $db = \Config\Database::pdoConnect();
        $stmt = $db->prepare("SELECT p.id, p.title, p.status, p.slug 
                              FROM posts p 
                              LEFT JOIN post_categories pc ON p.id = pc.post_id 
                              WHERE p.category_id = :cat_id OR pc.category_id = :cat_id 
                              GROUP BY p.id 
                              ORDER BY p.title ASC");
        $stmt->execute(['cat_id' => (int)$category_id]);
        $posts = $stmt->fetchAll();
        echo json_encode([
            'success' => true,
            'posts' => $posts
        ]);
        exit;
    }

    public function get_post_categories_ajax($post_id) {
        header('Content-Type: application/json; charset=utf-8');
        $post_id = (int)$post_id;
        $db = \Config\Database::pdoConnect();
        
        $stmt_main = $db->prepare("SELECT id, title, category_id FROM posts WHERE id = :post_id");
        $stmt_main->execute(['post_id' => $post_id]);
        $post = $stmt_main->fetch();
        
        if (!$post) {
            echo json_encode(['success' => false, 'error' => 'Post not found']);
            exit;
        }
        
        $stmt_cats = $db->prepare("SELECT category_id FROM post_categories WHERE post_id = :post_id");
        $stmt_cats->execute(['post_id' => $post_id]);
        $assigned_ids = $stmt_cats->fetchAll(\PDO::FETCH_COLUMN);
        
        if (!empty($post['category_id']) && !in_array((int)$post['category_id'], $assigned_ids)) {
            $assigned_ids[] = (int)$post['category_id'];
        }
        
        echo json_encode([
            'success' => true,
            'post_id' => (int)$post['id'],
            'title' => $post['title'],
            'main_category_id' => !empty($post['category_id']) ? (int)$post['category_id'] : null,
            'category_ids' => array_map('intval', $assigned_ids)
        ], JSON_UNESCAPED_UNICODE);
        exit;
    }

    public function update_post_categories_ajax() {
        header('Content-Type: application/json; charset=utf-8');
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            echo json_encode(['success' => false, 'error' => 'Invalid request method']);
            exit;
        }

        $input = json_decode(file_get_contents('php://input'), true);
        if (!$input) {
            $input = $_POST;
        }

        $post_id = !empty($input['post_id']) ? (int)$input['post_id'] : null;
        $category_ids = isset($input['category_ids']) && is_array($input['category_ids']) ? array_map('intval', $input['category_ids']) : [];
        $main_category_id = !empty($input['main_category_id']) ? (int)$input['main_category_id'] : null;

        if (!$post_id) {
            echo json_encode(['success' => false, 'error' => 'Post ID is required']);
            exit;
        }

        if (!empty($category_ids) && empty($main_category_id)) {
            $main_category_id = $category_ids[0];
        }

        $db = \Config\Database::pdoConnect();

        // Auto-calculate full parent ancestor chain so the sub-category's parent is automatically linked
        if ($main_category_id) {
            $curr = $main_category_id;
            $all_chain = [$curr];
            while ($curr) {
                $p_stmt = $db->prepare("SELECT parent_id FROM categories WHERE id = :cid");
                $p_stmt->execute(['cid' => $curr]);
                $pid = $p_stmt->fetchColumn();
                if ($pid && !in_array((int)$pid, $all_chain)) {
                    $all_chain[] = (int)$pid;
                    $curr = (int)$pid;
                } else {
                    $curr = null;
                }
            }
            $category_ids = $all_chain;
        } else {
            $category_ids = [];
            $main_category_id = null;
        }

        // 1. Update main category on posts table
        $stmt_post = $db->prepare("UPDATE posts SET category_id = :cat_id WHERE id = :post_id");
        $stmt_post->execute([
            'cat_id' => $main_category_id,
            'post_id' => $post_id
        ]);

        // 2. Delete existing relations
        $stmt_del = $db->prepare("DELETE FROM post_categories WHERE post_id = :post_id");
        $stmt_del->execute(['post_id' => $post_id]);

        // 3. Insert new relations (leaf sub-category + parents)
        if (!empty($category_ids)) {
            $stmt_ins = $db->prepare("INSERT INTO post_categories (post_id, category_id) VALUES (:post_id, :cat_id)");
            foreach ($category_ids as $cid) {
                if ($cid > 0) {
                    $stmt_ins->execute(['post_id' => $post_id, 'cat_id' => $cid]);
                }
            }
        }

        \App\Helpers\Cache::clear();

        // Fetch updated category details for live UI response
        $main_cat_name = null;
        $other_cat_names = [];
        
        if ($main_category_id) {
            $stmt_m = $db->prepare("SELECT name FROM categories WHERE id = :id");
            $stmt_m->execute(['id' => $main_category_id]);
            $main_cat_name = $stmt_m->fetchColumn() ?: null;
        }

        if (!empty($category_ids)) {
            $other_ids = array_values(array_filter($category_ids, fn($id) => (int)$id !== (int)$main_category_id));
            if (!empty($other_ids)) {
                $in = implode(',', array_map('intval', $other_ids));
                $stmt_o = $db->query("SELECT name FROM categories WHERE id IN ($in) ORDER BY name ASC");
                $other_cat_names = $stmt_o->fetchAll(\PDO::FETCH_COLUMN);
            }
        }

        echo json_encode([
            'success' => true,
            'message' => 'Categories updated successfully',
            'post_id' => $post_id,
            'main_category_id' => $main_category_id,
            'main_category' => $main_cat_name,
            'other_categories' => $other_cat_names,
            'category_ids' => $category_ids
        ], JSON_UNESCAPED_UNICODE);
        exit;
    }

    public function sync_all_post_categories() {
        if (empty($_SESSION['admin_id'])) {
            if (isset($_SERVER['HTTP_X_REQUESTED_WITH']) || (isset($_SERVER['HTTP_ACCEPT']) && strpos($_SERVER['HTTP_ACCEPT'], 'application/json') !== false)) {
                header('Content-Type: application/json; charset=utf-8');
                echo json_encode(['success' => false, 'error' => 'Unauthorized']);
                exit;
            }
            header('Location: ' . base_url('admin/login'));
            exit;
        }

        $db = \Config\Database::pdoConnect();
        $cats = $db->query("SELECT id, parent_id FROM categories")->fetchAll(\PDO::FETCH_KEY_PAIR);
        $posts = $db->query("SELECT id, category_id FROM posts WHERE category_id IS NOT NULL AND category_id > 0")->fetchAll(\PDO::FETCH_ASSOC);

        $db->beginTransaction();
        $stmtDel = $db->prepare("DELETE FROM post_categories WHERE post_id = :post_id");
        $stmtIns = $db->prepare("INSERT INTO post_categories (post_id, category_id) VALUES (:post_id, :category_id)");

        $count = 0;
        foreach ($posts as $p) {
            $postId = (int)$p['id'];
            $catId = (int)$p['category_id'];

            $chain = [$catId];
            $curr = $catId;
            while (!empty($cats[$curr])) {
                $parent = (int)$cats[$curr];
                if (!in_array($parent, $chain)) {
                    $chain[] = $parent;
                }
                $curr = $parent;
            }

            $stmtDel->execute(['post_id' => $postId]);
            foreach ($chain as $cid) {
                $stmtIns->execute(['post_id' => $postId, 'category_id' => $cid]);
            }
            $count++;
        }
        $db->commit();
        if (class_exists('\App\Helpers\Cache')) {
            \App\Helpers\Cache::clear();
        }

        $msg = "🎉 সফল! মোট {$count}টি পোস্টের ক্যাটাগরি স্বয়ংক্রিয়ভাবে ক্লিন ও সিঙ্ক করা হয়েছে।";

        if (isset($_SERVER['HTTP_X_REQUESTED_WITH']) || (isset($_SERVER['HTTP_ACCEPT']) && strpos($_SERVER['HTTP_ACCEPT'], 'application/json') !== false)) {
            header('Content-Type: application/json; charset=utf-8');
            echo json_encode([
                'success' => true,
                'count' => $count,
                'message' => $msg
            ], JSON_UNESCAPED_UNICODE);
            exit;
        }

        $_SESSION['flash_message'] = $msg;
        header('Location: ' . URLROOT . '/admin/posts');
        exit;
    }

    public function posts() {
        $postModel = $this->model('PostModel');
        $adminModel = $this->model('AdminModel');
        
        $categoryId = isset($_GET['category_id']) && $_GET['category_id'] !== '' ? (int)$_GET['category_id'] : null;
        
        $allCategories = $adminModel->getCategories();
        
        // Find current category info if not root
        $currentCategory = null;
        if ($categoryId !== null) {
            foreach ($allCategories as $cat) {
                if ((int)$cat['id'] === $categoryId) {
                    $currentCategory = $cat;
                    break;
                }
            }
            if (!$currentCategory) {
                header('Location: ' . URLROOT . '/admin/posts');
                exit;
            }
        }
        
        // Filter subfolders (categories where parent_id matches current categoryId)
        $subFolders = array_filter($allCategories, function($cat) use ($categoryId) {
            if ($categoryId === null) {
                return $cat['parent_id'] === null || $cat['parent_id'] == 0;
            }
            return (int)$cat['parent_id'] === $categoryId;
        });

        // Compute post and subfolder counts for all categories
        $db = \Config\Database::pdoConnect();
        $stmt_counts = $db->query("
            SELECT category_id, COUNT(DISTINCT post_id) as cnt
            FROM post_categories
            GROUP BY category_id
        ");
        $postCountMap = $stmt_counts->fetchAll(\PDO::FETCH_KEY_PAIR);

        $stmt_sub_counts = $db->query("
            SELECT parent_id, COUNT(*) as cnt
            FROM categories
            WHERE parent_id IS NOT NULL
            GROUP BY parent_id
        ");
        $subCountMap = $stmt_sub_counts->fetchAll(\PDO::FETCH_KEY_PAIR);

        if (!empty($subFolders)) {
            foreach ($subFolders as &$f) {
                $f['post_count'] = (int)($postCountMap[$f['id']] ?? 0);
                $f['sub_count'] = (int)($subCountMap[$f['id']] ?? 0);
            }
            unset($f);
        }
        
        // Build breadcrumbs
        $breadcrumbs = [];
        $tempId = $categoryId;
        while ($tempId !== null) {
            $found = false;
            foreach ($allCategories as $c) {
                if ((int)$c['id'] === $tempId) {
                    array_unshift($breadcrumbs, $c);
                    $tempId = $c['parent_id'] ? (int)$c['parent_id'] : null;
                    $found = true;
                    break;
                }
            }
            if (!$found) break;
        }
        
        // Pagination logic
        $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
        if ($page < 1) $page = 1;
        $limit = 40;
        $offset = ($page - 1) * $limit;
        
        $showMode = 'all';
        if (isset($_GET['show_mode'])) {
            $showMode = $_GET['show_mode'] === 'primary' ? 'primary' : 'all';
            setcookie('show_mode', $showMode, time() + (86400 * 30), "/");
        } elseif (isset($_COOKIE['show_mode'])) {
            $showMode = $_COOKIE['show_mode'] === 'primary' ? 'primary' : 'all';
        }
        
        $filterStatus = $_GET['status'] ?? 'all';
        if (!in_array($filterStatus, ['all', 'published', 'draft'], true)) {
            $filterStatus = 'all';
        }
        $filterImage = $_GET['image'] ?? 'all';
        if (!in_array($filterImage, ['all', 'with_image', 'no_image'], true)) {
            $filterImage = 'all';
        }
        $filterSeo = $_GET['seo'] ?? 'all';
        if (!in_array($filterSeo, ['all', 'missing_seo', 'has_schema', 'no_schema'], true)) {
            $filterSeo = 'all';
        }
        $sortBy = $_GET['sort'] ?? 'newest';
        if (!in_array($sortBy, ['newest', 'oldest', 'most_viewed', 'least_viewed', 'title_asc'], true)) {
            $sortBy = 'newest';
        }

        $filters = [
            'status' => $filterStatus,
            'image'  => $filterImage,
            'seo'    => $filterSeo,
            'sort'   => $sortBy,
        ];

        // Fetch posts inside this folder
        $posts = $postModel->getPostsByCategoryForAdmin($categoryId, $limit, $offset, $showMode, $filters);
        
        // Get total counts
        $totalCount = $postModel->getPostsCountByCategoryForAdmin($categoryId, $showMode, $filters);
        $totalPages = ceil($totalCount / $limit);
        
        // Fetch posts only for the active folder tree branch to populate the tree on load
        $allPosts = [];
        if ($categoryId !== null) {
            $db = \Config\Database::pdoConnect();
            $stmt_all = $db->prepare("SELECT p.id, p.title, p.status, p.slug, p.category_id 
                                    FROM posts p 
                                    LEFT JOIN post_categories pc ON p.id = pc.post_id
                                    WHERE p.category_id = :cat_id OR pc.category_id = :cat_id
                                    GROUP BY p.id
                                    ORDER BY p.title ASC");
            $stmt_all->execute(['cat_id' => $categoryId]);
            $allPosts = $stmt_all->fetchAll();
            foreach ($allPosts as &$p) {
                $p['category_id'] = $categoryId;
            }
        }

        // Fetch categories that contain posts to know if we should show chevron toggles
        $db = \Config\Database::pdoConnect();
        $stmt_cats_with_posts = $db->query("
            SELECT category_id FROM posts WHERE category_id IS NOT NULL
            UNION
            SELECT category_id FROM post_categories
        ");
        $catsWithPosts = $stmt_cats_with_posts->fetchAll(\PDO::FETCH_COLUMN);

        $allPostsSearchIndex = $postModel->getAllPostsForSearchCatalog();

        $this->view('admin/posts', [
            'title' => $currentCategory ? htmlspecialchars($currentCategory['name']) : 'All Posts (Root)',
            'posts' => $posts,
            'subFolders' => $subFolders,
            'breadcrumbs' => $breadcrumbs,
            'categoryId' => $categoryId,
            'currentCategory' => $currentCategory,
            'allCategories' => $allCategories,
            'allPosts' => $allPosts,
            'allPostsSearchIndex' => $allPostsSearchIndex,
            'catsWithPosts' => $catsWithPosts,
            'postCountMap' => $postCountMap,
            'current_page' => 'posts',
            'currentPageNum' => $page,
            'totalPages' => $totalPages,
            'totalCount' => $totalCount,
            'showMode' => $showMode,
            'filters' => $filters,
            'settings' => $this->siteSettings
        ]);
    }

    public function add_folder() {
        $adminModel = $this->model('AdminModel');
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name = trim($_POST['name'] ?? '');
            $parent_id = !empty($_POST['parent_id']) ? (int)$_POST['parent_id'] : null;
            if ($name !== '') {
                $adminModel->addCategory($name, $parent_id);
            }
            $redirectUrl = URLROOT . '/admin/posts' . ($parent_id !== null ? '?category_id=' . $parent_id : '');
            header('Location: ' . $redirectUrl);
            exit;
        }
    }

    public function rename_folder() {
        $adminModel = $this->model('AdminModel');
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = (int)$_POST['id'];
            $name = trim($_POST['name'] ?? '');
            $parent_id = !empty($_POST['parent_id']) ? (int)$_POST['parent_id'] : null;
            if ($name !== '') {
                $adminModel->updateCategory($id, $name, $parent_id);
            }
            $redirectUrl = URLROOT . '/admin/posts' . ($parent_id !== null ? '?category_id=' . $parent_id : '');
            header('Location: ' . $redirectUrl);
            exit;
        }
    }

    public function delete_folder($id = null) {
        try {
            $adminModel = $this->model('AdminModel');
            $id = $id !== null ? (int)$id : (isset($_POST['id']) ? (int)$_POST['id'] : (isset($_GET['id']) ? (int)$_GET['id'] : null));
            $parent_id = isset($_POST['parent_id']) && $_POST['parent_id'] !== '' 
                ? (int)$_POST['parent_id'] 
                : (isset($_GET['parent_id']) && $_GET['parent_id'] !== '' ? (int)$_GET['parent_id'] : null);
            
            if ($id !== null) {
                $adminModel->deleteCategory($id);
            }
            $redirectUrl = URLROOT . '/admin/posts' . ($parent_id !== null ? '?category_id=' . $parent_id : '');
            header('Location: ' . $redirectUrl);
            exit;
        } catch (\Throwable $e) {
            log_message('error', 'Error in delete_folder: ' . $e->getMessage());
            $redirectUrl = URLROOT . '/admin/posts' . (!empty($parent_id) ? '?category_id=' . $parent_id : '');
            header('Location: ' . $redirectUrl);
            exit;
        }
    }

    public function get_available_posts_ajax() {
        header('Content-Type: application/json; charset=utf-8');
        
        $db = \Config\Database::pdoConnect();
        $stmt = $db->prepare("
            SELECT p.id, p.title, c.name as category_name, p.category_id 
            FROM posts p 
            LEFT JOIN categories c ON p.category_id = c.id
            ORDER BY p.title ASC
        ");
        $stmt->execute();
        $posts = $stmt->fetchAll();
        echo json_encode([
            'success' => true,
            'posts' => $posts
        ]);
        exit;
    }

    public function create_category_ajax() {
        if (!headers_sent()) {
            header('Content-Type: application/json; charset=utf-8');
        }
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            echo json_encode(['success' => false, 'error' => 'Invalid request method']);
            exit;
        }

        $name = trim($_POST['name'] ?? '');
        $parent_id = !empty($_POST['parent_id']) ? (int)$_POST['parent_id'] : null;
        $parent_name = trim($_POST['parent_name'] ?? '');

        if ($name === '') {
            echo json_encode(['success' => false, 'error' => 'Category name is required']);
            exit;
        }

        $db = \Config\Database::pdoConnect();
        $createdParentObj = null;

        // 1. Comprehensive taxonomy fallback map for automatic parenting
        $knownMap = [
            // সনাতন ও হিন্দু ধর্ম
            'হিন্দু ধর্মের স্ববিরোধিতা' => 'হিন্দু ধর্ম',
            'উৎসব ও পার্বণ' => 'হিন্দু ধর্ম',
            'ঋষি' => 'হিন্দু ধর্ম',
            'কৃষ্ণ' => 'হিন্দু ধর্ম',
            'দেব-দেবী' => 'হিন্দু ধর্ম',
            'নারী কেলেঙ্কারী' => 'হিন্দু ধর্ম',
            'পূজা' => 'হিন্দু ধর্ম',
            'বিষ্ণু' => 'হিন্দু ধর্ম',
            'ব্রহ্মা' => 'হিন্দু ধর্ম',
            'মহাভারত' => 'হিন্দু ধর্ম',
            'রাম' => 'হিন্দু ধর্ম',
            'রীতি-নীতি ও আচার' => 'হিন্দু ধর্ম',
            'শিব' => 'হিন্দু ধর্ম',
            'হিন্দু ধর্ম' => 'ধর্মতত্ব',

            // খ্রিষ্টান ধর্ম
            'বাইবেলের স্ববিরোধিতা' => 'খ্রিষ্টান ধর্ম',
            'যিশুর চরিত্র ও ঐতিহাসিকতা' => 'খ্রিষ্টান ধর্ম',
            'ত্রিত্ববাদ ও ঈশ্বরতত্ত্ব' => 'খ্রিষ্টান ধর্ম',
            'আদি পাপ ও প্রায়শ্চিত্ত মতবাদ' => 'খ্রিষ্টান ধর্ম',
            'চার্চের ইতিহাস ও কাউন্সিলসমূহ' => 'খ্রিষ্টান ধর্ম',
            'বাইবেল সংকলন ও টেক্সচুয়াল ক্রিটিসিজম' => 'খ্রিষ্টান ধর্ম',
            'পুরাতন নিয়ম ও তোরাহ বিধান' => 'খ্রিষ্টান ধর্ম',
            'বাইবেল' => 'খ্রিষ্টান ধর্ম',
            'যিশু' => 'খ্রিষ্টান ধর্ম',
            'খ্রিষ্টধর্ম' => 'ধর্মতত্ব',
            'খ্রিষ্টান ধর্ম' => 'ধর্মতত্ব',

            // বৌদ্ধ ধর্ম
            'বৌদ্ধ ধর্মের স্ববিরোধিতা' => 'বৌদ্ধ ধর্ম',
            'তিপিটক ও বৌদ্ধ শাস্ত্র' => 'বৌদ্ধ ধর্ম',
            'গৌতম বুদ্ধের জীবন ও ঐতিহাসিকতা' => 'বৌদ্ধ ধর্ম',
            'অনাত্মদৃষ্টি ও বৌদ্ধ দর্শন' => 'বৌদ্ধ ধর্ম',
            'কর্মফল ও পুনর্জন্ম' => 'বৌদ্ধ ধর্ম',
            'তিপিটক' => 'বৌদ্ধ ধর্ম',
            'বুদ্ধ' => 'বৌদ্ধ ধর্ম',
            'বৌদ্ধ ধর্ম' => 'ধর্মতত্ব',

            // বিজ্ঞান ও দর্শন
            'বিজ্ঞান ও দর্শন' => 'ধর্মতত্ব',
            'দর্শন ও যুক্তি' => 'বিজ্ঞান ও দর্শন',
            'বিজ্ঞান' => 'বিজ্ঞান ও দর্শন',
            'যুক্তিবিদ্যা' => 'বিজ্ঞান ও দর্শন',
            'জীববিজ্ঞান' => 'বিজ্ঞান ও দর্শন',
            'পদার্থবিজ্ঞান' => 'বিজ্ঞান ও দর্শন',
            'সমাজবিজ্ঞান' => 'বিজ্ঞান ও দর্শন',
            'বিবর্তনবাদ' => 'বিজ্ঞান ও দর্শন',

            // ধর্মতত্ব
            'তুলনামূলক ধর্মতত্ত্ব' => 'ধর্মতত্ব',
            'নাস্তিক্যবাদ' => 'ধর্মতত্ব',
            'নারীবাদ' => 'ধর্মতত্ব',

            // নারীবাদ
            'নারীবাদী দর্শন ও ইতিহাস' => 'নারীবাদ',
            'জীববিজ্ঞান ও লিঙ্গভেদ' => 'নারীবাদ',
            'পরিবার ধ্বংস ও সমাজতাত্ত্বিক সংকট' => 'নারীবাদ',
            'পুঁজিবাদ, পণ্যকরণ ও ওক আগ্রাসন' => 'নারীবাদ',
            'আইনি বৈষম্য ও পুরুষবিদ্বেষ' => 'নারীবাদ',
            'কুরআনের আয়াত ও নারীবাদী সংশয়' => 'নারীবাদ',
            'হাদিস শাস্ত্র ও নারী সংক্রান্ত তাহকীক' => 'নারীবাদ',
            'সীরাত ও রাসুলুল্লাহর দাম্পত্য জীবন' => 'নারীবাদ',
            'ইসলামী পারিবারিক আইন ও দাম্পত্য' => 'নারীবাদ',
            'উত্তরাধিকার ও নারীর অর্থনৈতিক অধিকার' => 'নারীবাদ',
            'পর্দা, শালীনতা ও হিজাব বিধান' => 'নারীবাদ',
            'নারী সাহাবী ও ইলমের সোনালী ইতিহাস' => 'নারীবাদ',
            'ইসলামিক ফেমিনিজম ও সমকালীন বিভ্রান্তি' => 'নারীবাদ',

            // স্রষ্টা ও সৃষ্টি
            'স্রষ্টা' => 'স্রষ্টা ও সৃষ্টি',
            'সৃষ্টি' => 'স্রষ্টা ও সৃষ্টি',
            'স্রষ্টার অস্তিত্বের প্রমাণ ও যুক্তি' => 'স্রষ্টা',
            'ঐশ্বরিক গুণাবলী ও সংশয় নিরসন' => 'স্রষ্টা',

            // সামাজিক ও পারিবারিক বিধান
            'গানবাজনা ও সঙ্গীত বিধান' => 'সামাজিক ও পারিবারিক বিধান',
            'গানবাজনা' => 'সামাজিক ও পারিবারিক বিধান',
            'সঙ্গীত বিধান' => 'সামাজিক ও পারিবারিক বিধান',
            'উত্তরাধিকার ও ফারায়েজ' => 'সামাজিক ও পারিবারিক বিধান',
            'উত্তরাধিকার' => 'সামাজিক ও পারিবারিক বিধান',
            'ফারায়েজ' => 'সামাজিক ও পারিবারিক বিধান',
            'অমুসলিমদের সাথে সহাবস্থান' => 'সামাজিক ও পারিবারিক বিধান',
            'আধুনিক চিকিৎসা ও অঙ্গদান' => 'সামাজিক ও পারিবারিক বিধান',
            'দাসপ্রথা ও যুদ্ধবন্দী বিধান' => 'সামাজিক ও পারিবারিক বিধান',
            'ইসলামে প্রাণীর অধিকার' => 'সামাজিক ও পারিবারিক বিধান',
            'সামাজিক নিরাপত্তা ও অধিকার' => 'সামাজিক ও পারিবারিক বিধান',
            'সন্তান প্রতিপালন ও পারিবারিক শিক্ষা' => 'সামাজিক ও পারিবারিক বিধান',
            'পারিবারিক বিধান' => 'সামাজিক ও পারিবারিক বিধান',
            'সামাজিক বিধান' => 'সামাজিক ও পারিবারিক বিধান',

            // কুরআন সম্পর্কিত
            'কুরআন ও বিজ্ঞান' => 'কুরআন সম্পর্কিত',
            'কুরআন সংকলন ও সংরক্ষণ' => 'কুরআন সম্পর্কিত',
            'কুরআনের চ্যালেঞ্জ ও অলৌকিকত্ব' => 'কুরআন সম্পর্কিত',
            'কুরআন শিক্ষা ও বিধান' => 'কুরআন সম্পর্কিত',

            // রাসুল (সাঃ) সম্পর্কিত
            'রাসুলের বংশ ও পরিবার' => 'রাসুল (সাঃ) সম্পর্কিত',
            'নবুওয়ত ও ওহীর সূচনা' => 'রাসুল (সাঃ) সম্পর্কিত',
            'নবুওয়তপূর্ব জীবন ও চরিত্র' => 'রাসুল (সাঃ) সম্পর্কিত',
            'মাক্কী জীবন ও দাওয়াত' => 'রাসুল (সাঃ) সম্পর্কিত',
            'রাসুলের জীবিকা ও অর্থনীতি' => 'রাসুল (সাঃ) সম্পর্কিত',
            'নবুওয়তের সত্যতা ও মিথ্যা দাবিদার' => 'রাসুল (সাঃ) সম্পর্কিত',
            'নবীর চরিত্র ও নৈতিক দর্শন' => 'রাসুল (সাঃ) সম্পর্কিত',
            'সুন্নাহ' => 'রাসুল (সাঃ) সম্পর্কিত',

            // ঈমান,তাকদীর ও ইলম
            'তাকদীর' => 'ঈমান,তাকদীর ও ইলম',
            'ঈমান' => 'ঈমান,তাকদীর ও ইলম',
            'ইলম' => 'ঈমান,তাকদীর ও ইলম',
            'শিরক ও তাওহীদ' => 'ঈমান,তাকদীর ও ইলম',
            'তাওহীদ' => 'ঈমান,তাকদীর ও ইলম',
            'শিরক' => 'ঈমান,তাকদীর ও ইলম',

            // সালাত,সাওম ও হজ্জ
            'মসজিদের আদব ও বিধান' => 'সালাত,সাওম ও হজ্জ',

            // বিবাহ, তালাক ও যিনা
            'বিবাহ' => 'বিবাহ, তালাক ও যিনা',
            'তালাক' => 'বিবাহ, তালাক ও যিনা',
            'যিনা' => 'বিবাহ, তালাক ও যিনা',
            'সমকামিতা' => 'বিবাহ, তালাক ও যিনা',

            // ইতিহাস
            'ইসলামিক ইতিহাস' => 'ইতিহাস',
        ];

        // 2. If parent_id not provided, try resolving from parent_name if supplied
        if (empty($parent_id) && $parent_name !== '') {
            $pStmt = $db->prepare("SELECT id, name FROM categories WHERE LOWER(TRIM(name)) = LOWER(:pname) LIMIT 1");
            $pStmt->execute(['pname' => $parent_name]);
            $foundParent = $pStmt->fetch(\PDO::FETCH_ASSOC);
            if ($foundParent) {
                $parent_id = (int)$foundParent['id'];
            } else {
                // Parent does not exist in DB yet! Auto-create the parent category too!
                $grandParentId = null;
                $grandParentName = $knownMap[$parent_name] ?? null;
                if ($grandParentName) {
                    $gpStmt = $db->prepare("SELECT id FROM categories WHERE LOWER(TRIM(name)) = LOWER(:gpname) LIMIT 1");
                    $gpStmt->execute(['gpname' => $grandParentName]);
                    $foundGrandParent = $gpStmt->fetchColumn();
                    if ($foundGrandParent) {
                        $grandParentId = (int)$foundGrandParent;
                    }
                }
                
                $adminModel = $this->model('AdminModel');
                $newParentId = $adminModel->addCategory($parent_name, $grandParentId);
                if ($newParentId) {
                    $parent_id = (int)$newParentId;
                    $createdParentObj = [
                        'id' => $parent_id,
                        'name' => $parent_name,
                        'parent_id' => $grandParentId
                    ];
                }
            }
        }

        // If parent_id still empty, resolve from known taxonomy map
        if (empty($parent_id)) {
            $matchedParentName = $knownMap[$name] ?? null;
            if (!$matchedParentName) {
                foreach ($knownMap as $k => $p) {
                    if (mb_stripos($name, $k) !== false || mb_stripos($k, $name) !== false) {
                        $matchedParentName = $p;
                        break;
                    }
                }
            }

            if ($matchedParentName) {
                $pStmt = $db->prepare("SELECT id FROM categories WHERE LOWER(TRIM(name)) = LOWER(:pname) LIMIT 1");
                $pStmt->execute(['pname' => $matchedParentName]);
                $foundParent = $pStmt->fetchColumn();
                if ($foundParent) {
                    $parent_id = (int)$foundParent;
                } else {
                    // Auto-create that parent too under its grandParent if possible
                    $grandParentId = null;
                    $grandParentName = $knownMap[$matchedParentName] ?? null;
                    if ($grandParentName) {
                        $gpStmt = $db->prepare("SELECT id FROM categories WHERE LOWER(TRIM(name)) = LOWER(:gpname) LIMIT 1");
                        $gpStmt->execute(['gpname' => $grandParentName]);
                        $foundGrandParent = $gpStmt->fetchColumn();
                        if ($foundGrandParent) {
                            $grandParentId = (int)$foundGrandParent;
                        }
                    }
                    $adminModel = $this->model('AdminModel');
                    $newParentId = $adminModel->addCategory($matchedParentName, $grandParentId);
                    if ($newParentId) {
                        $parent_id = (int)$newParentId;
                        $createdParentObj = [
                            'id' => $parent_id,
                            'name' => $matchedParentName,
                            'parent_id' => $grandParentId
                        ];
                    }
                }
            }
        }

        // 3. Check if category with this name already exists
        $stmt_check = $db->prepare("SELECT id, name, parent_id FROM categories WHERE LOWER(TRIM(name)) = LOWER(:name) LIMIT 1");
        $stmt_check->execute(['name' => $name]);
        $existing = $stmt_check->fetch(\PDO::FETCH_ASSOC);

        if ($existing) {
            // Auto-heal / Update parent_id if target parent is determined and differs from existing
            if (!empty($parent_id) && (int)$existing['parent_id'] !== (int)$parent_id) {
                $uStmt = $db->prepare("UPDATE categories SET parent_id = :pid WHERE id = :id");
                $uStmt->execute(['pid' => $parent_id, 'id' => $existing['id']]);
                $existing['parent_id'] = $parent_id;
            }

            $parentName = null;
            if (!empty($existing['parent_id'])) {
                $pStmt = $db->prepare("SELECT name FROM categories WHERE id = :pid LIMIT 1");
                $pStmt->execute(['pid' => $existing['parent_id']]);
                $parentName = $pStmt->fetchColumn() ?: null;
            }

            $resp = [
                'success' => true,
                'is_new' => false,
                'category' => [
                    'id' => (int)$existing['id'],
                    'name' => $existing['name'],
                    'parent_id' => $existing['parent_id'] !== null ? (int)$existing['parent_id'] : null,
                    'parent_name' => $parentName
                ]
            ];
            if ($createdParentObj) {
                $resp['created_parent'] = $createdParentObj;
            }
            echo json_encode($resp);
            exit;
        }

        // 4. Ultimate fallback to root 'ইসলাম' (id 39) only if parent_id could not be resolved anywhere
        if (empty($parent_id)) {
            $defaultParent = $db->query("SELECT id FROM categories WHERE name = 'ইসলাম' LIMIT 1")->fetchColumn();
            if ($defaultParent) {
                $parent_id = (int)$defaultParent;
            }
        }

        $adminModel = $this->model('AdminModel');
        $newId = $adminModel->addCategory($name, $parent_id);

        if ($newId) {
            $resolvedParentName = null;
            if (!empty($parent_id)) {
                $pStmt = $db->prepare("SELECT name FROM categories WHERE id = :pid LIMIT 1");
                $pStmt->execute(['pid' => $parent_id]);
                $resolvedParentName = $pStmt->fetchColumn() ?: null;
            }

            $resp = [
                'success' => true,
                'is_new' => true,
                'category' => [
                    'id' => (int)$newId,
                    'name' => $name,
                    'parent_id' => $parent_id,
                    'parent_name' => $resolvedParentName
                ]
            ];
            if ($createdParentObj) {
                $resp['created_parent'] = $createdParentObj;
            }
            echo json_encode($resp);
            exit;
        }

        echo json_encode(['success' => false, 'error' => 'Failed to create category in database']);
        exit;
    }

    public function add_posts_to_folder() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $folder_id = !empty($_POST['folder_id']) ? (int)$_POST['folder_id'] : null;
            $post_ids = !empty($_POST['post_ids']) ? $_POST['post_ids'] : [];
            
            if ($folder_id !== null && !empty($post_ids)) {
                $db = \Config\Database::pdoConnect();
                $stmt_post = $db->prepare("UPDATE posts SET category_id = :folder_id WHERE id = :post_id");
                $stmt_check = $db->prepare("SELECT COUNT(*) FROM post_categories WHERE post_id = :post_id AND category_id = :category_id");
                $stmt_ins_cat = $db->prepare("INSERT INTO post_categories (post_id, category_id) VALUES (:post_id, :category_id)");
                
                foreach ($post_ids as $post_id) {
                    $post_id = (int)$post_id;
                    $stmt_post->execute(['folder_id' => $folder_id, 'post_id' => $post_id]);
                    
                    // Only insert mapping if it doesn't exist to keep existing categories intact
                    $stmt_check->execute(['post_id' => $post_id, 'category_id' => $folder_id]);
                    if ($stmt_check->fetchColumn() == 0) {
                        $stmt_ins_cat->execute(['post_id' => $post_id, 'category_id' => $folder_id]);
                    }
                }
                
                \App\Helpers\Cache::clear();
                
                header('Location: ' . URLROOT . '/admin/posts?category_id=' . $folder_id . '&msg=posts_added');
                exit;
            }
            
            $redirectUrl = URLROOT . '/admin/posts' . ($folder_id !== null ? '?category_id=' . $folder_id : '');
            header('Location: ' . $redirectUrl);
            exit;
        }
    }


    public function categories() {
        $adminModel = $this->model('AdminModel');
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $parent_id = !empty($_POST['parent_id']) ? $_POST['parent_id'] : null;
            $slug = !empty($_POST['slug']) ? $_POST['slug'] : null;
            $adminModel->addCategory($_POST['name'], $parent_id, $slug);
            header('Location: ' . URLROOT . '/admin/categories');
            exit;
        }
        $categories = $adminModel->getCategories();
        $this->view('admin/categories', [
            'categories' => $categories,
            'current_page' => 'categories',
            'settings' => $this->siteSettings
        ]);
    }

    public function delete_category($id) {
        $adminModel = $this->model('AdminModel');
        $adminModel->deleteCategory($id);
        header('Location: ' . URLROOT . '/admin/categories');
        exit;
    }

    public function edit_category($id) {
        $adminModel = $this->model('AdminModel');
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $parent_id = !empty($_POST['parent_id']) ? $_POST['parent_id'] : null;
            $slug = !empty($_POST['slug']) ? $_POST['slug'] : null;
            $adminModel->updateCategory($id, $_POST['name'], $parent_id, $slug);
            header('Location: ' . URLROOT . '/admin/categories');
            exit;
        }
        $category = $adminModel->getCategoryById($id);
        $categories = $adminModel->getCategories();
        $this->view('admin/edit_category', [
            'category' => $category,
            'categories' => $categories,
            'settings' => $this->siteSettings
        ]);
    }

    public function authors() {
        $adminModel = $this->model('AdminModel');
        $authors = $adminModel->getAuthors();
        $this->view('admin/authors', [
            'authors' => $authors,
            'current_page' => 'authors',
            'settings' => $this->siteSettings
        ]);
    }

    public function add_author() {
        $adminModel = $this->model('AdminModel');
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name = trim($_POST['name'] ?? '');
            $email = trim($_POST['email'] ?? '');
            $image = trim($_POST['image'] ?? '');

            if (empty($name)) {
                $_SESSION['author_error'] = 'Author name is required.';
                header('Location: ' . URLROOT . '/admin/authors');
                exit;
            }

            if (!empty($email) && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $_SESSION['author_error'] = 'Please enter a valid email address.';
                header('Location: ' . URLROOT . '/admin/authors');
                exit;
            }

            $data = [
                'name' => $name,
                'email' => !empty($email) ? $email : null,
                'image' => !empty($image) ? $image : null
            ];

            if ($adminModel->addAuthor($data)) {
                $_SESSION['author_success'] = 'Author added successfully!';
            } else {
                $_SESSION['author_error'] = 'Failed to add author.';
            }
            header('Location: ' . URLROOT . '/admin/authors');
            exit;
        }
        $this->view('admin/add_author', [
            'current_page' => 'authors',
            'settings' => $this->siteSettings
        ]);
    }

    public function edit_author($id) {
        $adminModel = $this->model('AdminModel');
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name = trim($_POST['name'] ?? '');
            $email = trim($_POST['email'] ?? '');
            $image = trim($_POST['image'] ?? '');

            if (empty($name)) {
                $_SESSION['author_error'] = 'Author name cannot be empty.';
                header('Location: ' . URLROOT . '/admin/edit_author/' . $id);
                exit;
            }

            if (!empty($email) && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $_SESSION['author_error'] = 'Please enter a valid email address.';
                header('Location: ' . URLROOT . '/admin/edit_author/' . $id);
                exit;
            }

            $data = [
                'name' => $name,
                'email' => !empty($email) ? $email : null,
                'image' => !empty($image) ? $image : null
            ];

            if ($adminModel->updateAuthor($id, $data)) {
                $_SESSION['author_success'] = 'Author updated successfully!';
                header('Location: ' . URLROOT . '/admin/authors');
                exit;
            } else {
                $_SESSION['author_error'] = 'Failed to update author.';
            }
        }
        $author = $adminModel->getAuthorById($id);
        if (!$author) {
            header('Location: ' . URLROOT . '/admin/authors');
            exit;
        }
        $this->view('admin/edit_author', [
            'author' => $author,
            'current_page' => 'authors',
            'settings' => $this->siteSettings
        ]);
    }

    public function delete_author($id) {
        $adminModel = $this->model('AdminModel');
        $author = $adminModel->getAuthorById($id);
        if ($author && $author['name'] === 'Admin') {
            $_SESSION['author_error'] = 'The primary Admin author cannot be deleted.';
        } else {
            if ($adminModel->deleteAuthor($id)) {
                $_SESSION['author_success'] = 'Author deleted safely. Linked articles were reassigned.';
            } else {
                $_SESSION['author_error'] = 'Failed to delete author.';
            }
        }
        header('Location: ' . URLROOT . '/admin/authors');
        exit;
    }


    public function comments() {
        $adminModel = $this->model('AdminModel');
        $comments = $adminModel->getComments();
        $this->view('admin/comments', [
            'title'        => 'মন্তব্য পরিচালনা (Comments)',
            'comments'     => $comments,
            'current_page' => 'comments',
            'settings'     => $this->siteSettings
        ]);
    }

    public function approve_comment($id) {
        $adminModel = $this->model('AdminModel');
        $adminModel->approveComment($id);
        \App\Helpers\Cache::clear();
        header('Location: ' . URLROOT . '/admin/comments?msg=approved');
        exit;
    }

    public function delete_comment($id) {
        $adminModel = $this->model('AdminModel');
        $adminModel->deleteComment($id);
        \App\Helpers\Cache::clear();
        header('Location: ' . URLROOT . '/admin/comments?msg=deleted');
        exit;
    }

    public function bulk_comments() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $action = $_POST['action'] ?? '';
            $ids = $_POST['comment_ids'] ?? [];
            if (!empty($ids) && is_array($ids)) {
                $ids = array_map('intval', $ids);
                $adminModel = $this->model('AdminModel');
                if ($action === 'delete') {
                    $adminModel->bulkDeleteComments($ids);
                    \App\Helpers\Cache::clear();
                    header('Location: ' . URLROOT . '/admin/comments?msg=bulk_deleted');
                    exit;
                } elseif ($action === 'approve') {
                    $adminModel->bulkApproveComments($ids);
                    \App\Helpers\Cache::clear();
                    header('Location: ' . URLROOT . '/admin/comments?msg=bulk_approved');
                    exit;
                }
            }
        }
        header('Location: ' . URLROOT . '/admin/comments');
        exit;
    }

    public function media() {
        $adminModel = $this->model('AdminModel');
        
        $is_ajax = (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest' || isset($_GET['ajax']));

        // Handle Upload
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (isset($_FILES['media_file'])) {
                $file = $_FILES['media_file'];
                if ($file['error'] !== UPLOAD_ERR_OK) {
                    $errors = [
                        UPLOAD_ERR_INI_SIZE => 'The uploaded file exceeds the upload_max_filesize directive in php.ini.',
                        UPLOAD_ERR_FORM_SIZE => 'The uploaded file exceeds the MAX_FILE_SIZE directive that was specified in the HTML form.',
                        UPLOAD_ERR_PARTIAL => 'The uploaded file was only partially uploaded.',
                        UPLOAD_ERR_NO_FILE => 'No file was uploaded.',
                        UPLOAD_ERR_NO_TMP_DIR => 'Missing a temporary folder.',
                        UPLOAD_ERR_CANT_WRITE => 'Failed to write file to disk.',
                        UPLOAD_ERR_EXTENSION => 'A PHP extension stopped the file upload.'
                    ];
                    $error_msg = $errors[$file['error']] ?? 'Unknown upload error.';
                    if ($is_ajax) {
                        header('Content-Type: application/json');
                        echo json_encode(['success' => false, 'error' => $error_msg]);
                        exit;
                    }
                } else {
                    $upload_dir = \PUBROOT . '/img/';
                    if (!is_dir($upload_dir)) {
                        if (!mkdir($upload_dir, 0777, true)) {
                            if ($is_ajax) {
                                header('Content-Type: application/json');
                                echo json_encode(['success' => false, 'error' => 'Failed to create upload directory: ' . $upload_dir]);
                                exit;
                            }
                        }
                    }
                    if (!is_writable($upload_dir)) {
                        if ($is_ajax) {
                            header('Content-Type: application/json');
                            echo json_encode(['success' => false, 'error' => 'Upload directory is not writable: ' . $upload_dir]);
                            exit;
                        }
                    }
                    
                    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
                    $forbidden_exts = ['php', 'phtml', 'php3', 'php4', 'php5', 'phps', 'phar', 'htaccess', 'htpasswd', 'pl', 'py', 'cgi', 'asp', 'aspx', 'exe', 'bat', 'cmd', 'sh', 'vbs'];
                    if (in_array($ext, $forbidden_exts, true)) {
                        if ($is_ajax) {
                            header('Content-Type: application/json');
                            echo json_encode(['success' => false, 'error' => 'Executable file type .' . $ext . ' is strictly forbidden for security reasons.']);
                            exit;
                        } else {
                            $data['error'] = 'Executable file type .' . $ext . ' is strictly forbidden!';
                            $file_name = null;
                        }
                    } else {
                        $file_name = time() . '_' . preg_replace('/[^a-zA-Z0-9_\.-]/', '_', $file['name']);
                    }
                    
                    if (!empty($file_name) && move_uploaded_file($file['tmp_name'], $upload_dir . $file_name)) {
                        $file_url = URLROOT . '/public/img/' . $file_name;

                        // Cloud Storage check (Google Drive)
                        $uploadDestination = $_POST['upload_destination'] ?? '';
                        $currentSettings = $this->siteSettings;
                        $shouldUploadToGdrive = ($uploadDestination === 'google_drive') || (empty($uploadDestination) && ($currentSettings['storage_provider'] ?? 'local') === 'google_drive');

                        if ($shouldUploadToGdrive) {
                            try {
                                require_once APPPATH . 'Helpers/GoogleDrive.php';
                                $mime = mime_content_type($upload_dir . $file_name) ?: 'image/jpeg';
                                
                                // Check if a specific target drive was requested
                                $targetDriveId = trim($_POST['target_drive_id'] ?? '');
                                $drivesJson = $currentSettings['google_drives'] ?? '[]';
                                $drives = json_decode($drivesJson, true) ?: [];
                                $matchedDrive = null;
                                if (!empty($targetDriveId)) {
                                    foreach ($drives as $d) {
                                        if (($d['id'] ?? '') === $targetDriveId && ($d['status'] ?? 'active') === 'active') {
                                            $matchedDrive = $d;
                                            break;
                                        }
                                    }
                                }

                                if ($matchedDrive) {
                                    $driveResult = \App\Helpers\GoogleDrive::uploadFile($upload_dir . $file_name, $file_name, $mime, $matchedDrive);
                                } else {
                                    $driveResult = \App\Helpers\GoogleDrive::uploadWithFallback($upload_dir . $file_name, $file_name, $mime, $currentSettings);
                                }

                                if (!empty($driveResult['url'])) {
                                    $file_url = $driveResult['url'];
                                }
                                // If uploaded specifically to google_drive tab or sync is off, always delete the temporary local file
                                if ($uploadDestination === 'google_drive' || ($currentSettings['gdrive_sync_local'] ?? '0') !== '1') {
                                    @unlink($upload_dir . $file_name);
                                }
                            } catch (\Exception $e) {
                                error_log("Google Drive upload error: " . $e->getMessage());
                                if ($uploadDestination === 'google_drive') {
                                    @unlink($upload_dir . $file_name);
                                    if ($is_ajax) {
                                        header('Content-Type: application/json');
                                        echo json_encode(['success' => false, 'error' => 'গুগল ড্রাইভ আপলোড ব্যর্থ: ' . $e->getMessage()]);
                                        exit;
                                    }
                                    $data['error'] = 'গুগল ড্রাইভ আপলোড ব্যর্থ: ' . $e->getMessage();
                                    $file_name = null;
                                }
                            }
                        }

                        if (!empty($file_name)) {
                            if ($is_ajax) {
                                header('Content-Type: application/json');
                                header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
                                header('Pragma: no-cache');
                                header('Expires: 0');
                                echo json_encode(['success' => true, 'url' => $file_url]);
                                exit;
                            }
                            $data['success'] = "Image uploaded successfully!";
                        }
                    } else {
                        if ($is_ajax) {
                            header('Content-Type: application/json');
                            echo json_encode(['success' => false, 'error' => 'Failed to move uploaded file. Check directory permissions.']);
                            exit;
                        }
                    }
                }
            } else {
                if ($is_ajax) {
                    header('Content-Type: application/json');
                    echo json_encode(['success' => false, 'error' => 'No media_file field found in request.']);
                    exit;
                }
            }
        }

        $currentSettings = $this->siteSettings;
        $activeTab = isset($_GET['tab']) ? trim($_GET['tab']) : 'local';
        if (!in_array($activeTab, ['local', 'google_drive'])) {
            $activeTab = 'local';
        }

        // Available Google Drive accounts from settings
        $drivesJson = $currentSettings['google_drives'] ?? '[]';
        $googleDrives = json_decode($drivesJson, true) ?: [];
        $selectedDriveId = isset($_GET['drive_id']) ? trim($_GET['drive_id']) : '';

        // Pick default drive if not specified
        $selectedDrive = null;
        if (!empty($googleDrives)) {
            if (!empty($selectedDriveId)) {
                foreach ($googleDrives as $d) {
                    if (($d['id'] ?? '') === $selectedDriveId) {
                        $selectedDrive = $d;
                        break;
                    }
                }
            }
            if (!$selectedDrive) {
                // Find first default or active drive
                foreach ($googleDrives as $d) {
                    if (!empty($d['is_default'])) {
                        $selectedDrive = $d;
                        break;
                    }
                }
                if (!$selectedDrive && !empty($googleDrives[0])) {
                    $selectedDrive = $googleDrives[0];
                }
            }
            if ($selectedDrive) {
                $selectedDriveId = $selectedDrive['id'] ?? '';
            }
        }

        $search = isset($_GET['search']) ? trim($_GET['search']) : '';
        $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
        if ($page < 1) $page = 1;
        $limit = 24;

        $files = [];
        $total_files = 0;
        $total_pages = 1;
        $gdrive_error = '';

        if ($activeTab === 'google_drive') {
            if (!$selectedDrive) {
                $gdrive_error = 'কোনো গুগল ড্রাইভ অ্যাকাউন্ট পাওয়া যায়নি। সেটিংস থেকে ড্রাইভ অ্যাকাউন্ট যুক্ত করুন।';
            } else {
                try {
                    require_once APPPATH . 'Helpers/GoogleDrive.php';
                    $driveResult = \App\Helpers\GoogleDrive::listFiles($selectedDrive, 100, null, $search);
                    $driveFiles = $driveResult['files'] ?? [];

                    $total_files = count($driveFiles);
                    $total_pages = ceil($total_files / $limit) ?: 1;
                    if ($page > $total_pages && $total_pages > 0) $page = $total_pages;

                    $offset = ($page - 1) * $limit;
                    $files = array_slice($driveFiles, $offset, $limit);
                } catch (\Exception $e) {
                    $gdrive_error = 'গুগল ড্রাইভ ফাইল লোড করতে সমস্যা: ' . $e->getMessage();
                }
            }
        } else {
            // Local Host Storage
            $dirs_to_scan = [
                \PUBROOT . '/img',
                \PUBROOT . '/uploads/settings',
                \PUBROOT . '/uploads/products',
                \PUBROOT . '/uploads/pdf',
                \PUBROOT . '/uploads'
            ];
            
            $all_files = [];
            $scanned_paths = [];

            foreach ($dirs_to_scan as $dir) {
                if (is_dir($dir)) {
                    $items = array_diff(scandir($dir), array('..', '.'));
                    foreach ($items as $item) {
                        $path = $dir . '/' . $item;
                        if (is_file($path) && !isset($scanned_paths[$path])) {
                            $scanned_paths[$path] = true;
                            
                            $relPath = str_replace('\\', '/', substr($path, strlen(\PUBROOT)));
                            $url = URLROOT . '/public' . $relPath;

                            $all_files[] = [
                                'name' => $item,
                                'url' => $url,
                                'path' => $path,
                                'mtime' => filemtime($path)
                            ];
                        }
                    }
                }
            }

            if ($search !== '') {
                $all_files = array_filter($all_files, function($f) use ($search) {
                    return mb_stripos($f['name'], $search) !== false;
                });
            }

            usort($all_files, function($a, $b) {
                return $b['mtime'] - $a['mtime'];
            });

            $total_files = count($all_files);
            $total_pages = ceil($total_files / $limit) ?: 1;
            if ($page > $total_pages && $total_pages > 0) $page = $total_pages;
            
            $offset = ($page - 1) * $limit;
            $sliced_files = array_slice($all_files, $offset, $limit);

            foreach ($sliced_files as $file) {
                $size = '0 KB';
                if (file_exists($file['path'])) {
                    $size = round(filesize($file['path']) / 1024, 2) . ' KB';
                }
                $files[] = [
                    'name' => $file['name'],
                    'url' => $file['url'],
                    'path' => $file['path'],
                    'size' => $size,
                    'storage' => 'local'
                ];
            }
        }

        $this->view('admin/media', [
            'files'            => $files,
            'page'             => $page,
            'total_pages'      => $total_pages,
            'total_files'      => $total_files,
            'search'           => $search,
            'active_tab'       => $activeTab,
            'google_drives'    => $googleDrives,
            'selected_drive_id'=> $selectedDriveId,
            'selected_drive'   => $selectedDrive,
            'gdrive_error'     => $gdrive_error,
            'current_page'     => 'media',
            'settings'         => $this->siteSettings,
            'success'          => $data['success'] ?? '',
            'error'            => $data['error'] ?? ''
        ]);
    }

    public function api_media() {
        $storage = $_GET['storage'] ?? 'all';
        $all_files = [];
        $scanned_paths = [];

        // 1. Local Files
        if ($storage === 'all' || $storage === 'local') {
            $dirs_to_scan = [
                \PUBROOT . '/img',
                \PUBROOT . '/uploads/settings',
                \PUBROOT . '/uploads/products',
                \PUBROOT . '/uploads/pdf',
                \PUBROOT . '/uploads'
            ];
            
            foreach ($dirs_to_scan as $dir) {
                if (is_dir($dir)) {
                    $items = array_diff(scandir($dir), array('..', '.'));
                    foreach ($items as $item) {
                        $path = $dir . '/' . $item;
                        if (is_file($path) && !isset($scanned_paths[$path])) {
                            $scanned_paths[$path] = true;
                            
                            $relPath = str_replace('\\', '/', substr($path, strlen(\PUBROOT)));
                            $url = URLROOT . '/public' . $relPath;

                            $all_files[] = [
                                'name' => $item,
                                'url' => $url,
                                'storage' => 'local',
                                'mtime' => filemtime($path)
                            ];
                        }
                    }
                }
            }
        }

        // 2. Google Drive Files
        if ($storage === 'all' || $storage === 'google_drive') {
            $drivesJson = $this->siteSettings['google_drives'] ?? '[]';
            $googleDrives = json_decode($drivesJson, true) ?: [];
            if (!empty($googleDrives)) {
                try {
                    require_once APPPATH . 'Helpers/GoogleDrive.php';
                    foreach ($googleDrives as $drive) {
                        if (($drive['status'] ?? 'active') === 'active') {
                            $res = \App\Helpers\GoogleDrive::listFiles($drive, 50);
                            foreach ($res['files'] ?? [] as $gf) {
                                $all_files[] = [
                                    'id'      => $gf['id'],
                                    'name'    => $gf['name'],
                                    'url'     => $gf['url'],
                                    'storage' => 'google_drive',
                                    'mtime'   => $gf['mtime'] ?? time()
                                ];
                            }
                        }
                    }
                } catch (\Exception $e) {}
            }
        }

        // Sort by modification time descending (newest first)
        usort($all_files, function($a, $b) {
            return ($b['mtime'] ?? 0) - ($a['mtime'] ?? 0);
        });

        // Limit the JSON response to prevent frontend rendering lag in modals (e.g. latest 200 items)
        $limit = 200;
        $sliced_files = array_slice($all_files, 0, $limit);

        header('Content-Type: application/json');
        header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
        header('Pragma: no-cache');
        header('Expires: 0');
        echo json_encode($sliced_files);
        exit;
    }

    public function delete_media() {
        $storage = $_POST['storage'] ?? 'local';

        if ($storage === 'google_drive') {
            $fileId = trim($_POST['file_id'] ?? '');
            $driveId = trim($_POST['drive_id'] ?? '');

            if (!empty($fileId)) {
                try {
                    require_once APPPATH . 'Helpers/GoogleDrive.php';
                    $drivesJson = $this->siteSettings['google_drives'] ?? '[]';
                    $googleDrives = json_decode($drivesJson, true) ?: [];
                    $targetDrive = null;
                    if (!empty($driveId)) {
                        foreach ($googleDrives as $d) {
                            if (($d['id'] ?? '') === $driveId) {
                                $targetDrive = $d;
                                break;
                            }
                        }
                    }
                    if (!$targetDrive && !empty($googleDrives[0])) {
                        $targetDrive = $googleDrives[0];
                    }

                    if ($targetDrive) {
                        \App\Helpers\GoogleDrive::deleteFile($fileId, $targetDrive);
                        $_SESSION['media_success'] = 'গুগল ড্রাইভ থেকে ফাইল সফলভাবে মুছে ফেলা হয়েছে!';
                    } else {
                        $_SESSION['media_error'] = 'ড্রাইভ অ্যাকাউন্ট পাওয়া যায়নি।';
                    }
                } catch (\Exception $e) {
                    $_SESSION['media_error'] = 'গুগল ড্রাইভ ফাইল ডিলিট ব্যর্থ: ' . $e->getMessage();
                }
            } else {
                $_SESSION['media_error'] = 'সঠিক ফাইল আইডি পাওয়া যায়নি।';
            }
            header('Location: ' . URLROOT . '/admin/media?tab=google_drive' . (!empty($driveId) ? '&drive_id=' . urlencode($driveId) : ''));
            exit;
        }

        // Local deletion
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['file_path'])) {
            $path = $_POST['file_path'];
            $realPath = realpath($path);
            $realPubroot = realpath(\PUBROOT);
            // Security: Ensure path is within public directory (case-insensitive check for Windows drive letter compatibility)
            if ($realPath && $realPubroot && strpos(strtolower($realPath), strtolower($realPubroot)) === 0 && file_exists($realPath)) {
                if (unlink($realPath)) {
                    $_SESSION['media_success'] = 'Media asset deleted successfully!';
                } else {
                    $_SESSION['media_error'] = 'Failed to delete file from disk.';
                }
            } else {
                $_SESSION['media_error'] = 'Invalid file path or file does not exist.';
            }
        }
        header('Location: ' . URLROOT . '/admin/media?tab=local');
        exit;
    }

    /**
     * API to migrate local files to Google Drive in batches
     * Safely updates GoogleDriveMapping and frees local disk space
     */
    public function api_migrate_to_gdrive() {
        header('Content-Type: application/json');
        
        if (empty($_SESSION['admin_id'])) {
            echo json_encode(['success' => false, 'error' => 'অনুমতি নেই। অনুগ্রহ করে লগইন করুন।']);
            exit;
        }

        require_once APPPATH . 'Helpers/GoogleDrive.php';
        require_once APPPATH . 'Helpers/GoogleDriveMapping.php';

        $action = $_GET['action'] ?? ($_POST['action'] ?? 'status');
        $currentSettings = $this->siteSettings;
        $drivesJson = $currentSettings['google_drives'] ?? '[]';
        $googleDrives = json_decode($drivesJson, true) ?: [];
        $activeDrive = null;
        
        $targetDriveId = trim($_POST['drive_id'] ?? ($_GET['drive_id'] ?? ''));
        if (!empty($googleDrives)) {
            if (!empty($targetDriveId)) {
                foreach ($googleDrives as $d) {
                    if (($d['id'] ?? '') === $targetDriveId && ($d['status'] ?? 'active') === 'active') {
                        $activeDrive = $d;
                        break;
                    }
                }
            }
            if (!$activeDrive) {
                foreach ($googleDrives as $d) {
                    if (!empty($d['is_default']) && ($d['status'] ?? 'active') === 'active') {
                        $activeDrive = $d;
                        break;
                    }
                }
            }
            if (!$activeDrive && !empty($googleDrives[0]) && ($googleDrives[0]['status'] ?? 'active') === 'active') {
                $activeDrive = $googleDrives[0];
            }
        }

        $dirs_to_scan = [
            \PUBROOT . '/img',
            \PUBROOT . '/uploads/settings',
            \PUBROOT . '/uploads/products',
            \PUBROOT . '/uploads/pdf',
            \PUBROOT . '/uploads'
        ];

        $ignored_files = [
            '.htaccess', 'index.html', 'robots.txt', 'manifest.php', 'manifest.json', 'sw.js'
        ];

        $getLocalFiles = function() use ($dirs_to_scan, $ignored_files) {
            $files = [];
            $seen = [];
            foreach ($dirs_to_scan as $dir) {
                if (is_dir($dir)) {
                    $items = array_diff(scandir($dir), array('..', '.'));
                    foreach ($items as $item) {
                        $fullPath = $dir . '/' . $item;
                        if (is_file($fullPath) && !in_array(strtolower($item), $ignored_files, true)) {
                            $real = realpath($fullPath);
                            if ($real && !isset($seen[$real])) {
                                $seen[$real] = true;
                                $relPath = str_replace('\\', '/', substr($real, strlen(realpath(\PUBROOT))));
                                $relPath = ltrim($relPath, '/');
                                $files[] = [
                                    'path'      => $real,
                                    'name'      => $item,
                                    'rel_path'  => $relPath,
                                    'size'      => filesize($real),
                                    'mtime'     => filemtime($real)
                                ];
                            }
                        }
                    }
                }
            }
            return $files;
        };

        if ($action === 'status') {
            $localFiles = $getLocalFiles();
            $totalBytes = 0;
            foreach ($localFiles as $lf) {
                $totalBytes += $lf['size'];
            }
            $mappings = \App\Helpers\GoogleDriveMapping::getAll();
            $uniqueMapped = [];
            foreach ($mappings as $k => $v) {
                if (isset($v['file_id'])) {
                    $uniqueMapped[$v['file_id']] = true;
                }
            }

            echo json_encode([
                'success'           => true,
                'has_active_drive'  => !empty($activeDrive),
                'active_drive'      => $activeDrive ? [
                    'id'    => $activeDrive['id'] ?? '',
                    'name'  => $activeDrive['name'] ?? 'Google Drive',
                    'email' => $activeDrive['user_email'] ?? ($activeDrive['client_email'] ?? '')
                ] : null,
                'local_count'       => count($localFiles),
                'local_bytes'       => $totalBytes,
                'local_size_formatted' => $totalBytes >= 1048576 ? round($totalBytes / 1048576, 2) . ' MB' : round($totalBytes / 1024, 2) . ' KB',
                'migrated_count'    => count($uniqueMapped)
            ]);
            exit;
        }

        if ($action === 'migrate_batch') {
            if (!$activeDrive) {
                echo json_encode([
                    'success' => false,
                    'error'   => 'কোনো সক্রিয় Google Drive পাওয়া যায়নি। অনুগ্রহ করে Settings থেকে একটি গুগল ড্রাইভ যুক্ত করুন।'
                ]);
                exit;
            }

            $batchSize = max(1, min(15, (int)($_POST['batch_size'] ?? 3)));
            $localFiles = $getLocalFiles();
            $totalLocal = count($localFiles);

            if ($totalLocal === 0) {
                echo json_encode([
                    'success'     => true,
                    'processed'   => 0,
                    'remaining'   => 0,
                    'is_finished' => true,
                    'message'     => 'স্থানান্তর করার মতো কোনো লোকাল ফাইল অবশিষ্ট নেই।'
                ]);
                exit;
            }

            $batch = array_slice($localFiles, 0, $batchSize);
            $processedCount = 0;
            $migratedItems = [];
            $errors = [];

            foreach ($batch as $fileInfo) {
                $filePath = $fileInfo['path'];
                $fileName = $fileInfo['name'];
                $relPath  = $fileInfo['rel_path'];

                try {
                    $mime = mime_content_type($filePath) ?: 'application/octet-stream';
                    $driveResult = \App\Helpers\GoogleDrive::uploadFile($filePath, $fileName, $mime, $activeDrive);

                    if (!empty($driveResult['url'])) {
                        \App\Helpers\GoogleDriveMapping::set($relPath, [
                            'file_id'     => $driveResult['file_id'],
                            'url'         => $driveResult['url'],
                            'export_url'  => $driveResult['export_url'] ?? '',
                            'file_name'   => $fileName,
                            'migrated_at' => date('Y-m-d H:i:s')
                        ]);

                        @unlink($filePath);

                        $processedCount++;
                        $migratedItems[] = [
                            'name' => $fileName,
                            'url'  => $driveResult['url'],
                            'size' => $fileInfo['size']
                        ];
                    } else {
                        $errors[] = "ফাইল {$fileName} ড্রাইভে আপলোড ব্যর্থ হয়েছে।";
                    }
                } catch (\Exception $e) {
                    $errors[] = "ফাইল {$fileName}: " . $e->getMessage();
                    error_log("Migration error for {$fileName}: " . $e->getMessage());
                }
            }

            $remainingFiles = $getLocalFiles();
            $remainingCount = count($remainingFiles);

            echo json_encode([
                'success'      => true,
                'processed'    => $processedCount,
                'remaining'    => $remainingCount,
                'is_finished'  => ($remainingCount === 0),
                'migrated'     => $migratedItems,
                'errors'       => $errors,
                'message'      => "{$processedCount} টি ফাইল ড্রাইভে সফলভাবে সরানো হয়েছে।"
            ]);
            exit;
        }

        echo json_encode(['success' => false, 'error' => 'অজ্ঞাত অ্যাকশন।']);
        exit;
    }

    /**
     * API to migrate files BACK from Google Drive to Localhost
     * Downloads files to local storage, clears mapping, and frees Google Drive quota
     */
    public function api_migrate_from_gdrive() {
        header('Content-Type: application/json');
        
        if (empty($_SESSION['admin_id'])) {
            echo json_encode(['success' => false, 'error' => 'অনুমতি নেই। অনুগ্রহ করে লগইন করুন।']);
            exit;
        }

        require_once APPPATH . 'Helpers/GoogleDrive.php';
        require_once APPPATH . 'Helpers/GoogleDriveMapping.php';

        $action = $_GET['action'] ?? ($_POST['action'] ?? 'status');
        $currentSettings = $this->siteSettings;
        $drivesJson = $currentSettings['google_drives'] ?? '[]';
        $googleDrives = json_decode($drivesJson, true) ?: [];
        $activeDrive = null;
        
        $targetDriveId = trim($_POST['drive_id'] ?? ($_GET['drive_id'] ?? ''));
        if (!empty($googleDrives)) {
            if (!empty($targetDriveId)) {
                foreach ($googleDrives as $d) {
                    if (($d['id'] ?? '') === $targetDriveId && ($d['status'] ?? 'active') === 'active') {
                        $activeDrive = $d;
                        break;
                    }
                }
            }
            if (!$activeDrive) {
                foreach ($googleDrives as $d) {
                    if (!empty($d['is_default']) && ($d['status'] ?? 'active') === 'active') {
                        $activeDrive = $d;
                        break;
                    }
                }
            }
            if (!$activeDrive && !empty($googleDrives[0]) && ($googleDrives[0]['status'] ?? 'active') === 'active') {
                $activeDrive = $googleDrives[0];
            }
        }

        if ($action === 'status') {
            if (!$activeDrive) {
                echo json_encode([
                    'success'          => true,
                    'has_active_drive' => false,
                    'active_drive'     => null,
                    'gdrive_count'     => 0,
                    'gdrive_bytes'     => 0,
                    'gdrive_size_formatted' => '0 B'
                ]);
                exit;
            }

            try {
                $driveRes = \App\Helpers\GoogleDrive::listFiles($activeDrive, 100);
                $files = $driveRes['files'] ?? [];
                $totalBytes = 0;
                foreach ($files as $f) {
                    $totalBytes += ($f['size_bytes'] ?? 0);
                }

                echo json_encode([
                    'success'          => true,
                    'has_active_drive' => true,
                    'active_drive'     => [
                        'id'    => $activeDrive['id'] ?? '',
                        'name'  => $activeDrive['name'] ?? 'Google Drive',
                        'email' => $activeDrive['user_email'] ?? ($activeDrive['client_email'] ?? '')
                    ],
                    'gdrive_count'     => count($files),
                    'gdrive_bytes'     => $totalBytes,
                    'gdrive_size_formatted' => $totalBytes >= 1048576 ? round($totalBytes / 1048576, 2) . ' MB' : round($totalBytes / 1024, 2) . ' KB'
                ]);
            } catch (\Exception $e) {
                echo json_encode([
                    'success' => false,
                    'error'   => 'গুগল ড্রাইভ ফাইল চেক করতে সমস্যা: ' . $e->getMessage()
                ]);
            }
            exit;
        }

        if ($action === 'migrate_batch') {
            if (!$activeDrive) {
                echo json_encode([
                    'success' => false,
                    'error'   => 'কোনো সক্রিয় Google Drive পাওয়া যায়নি।'
                ]);
                exit;
            }

            $batchSize = max(1, min(10, (int)($_POST['batch_size'] ?? 3)));
            
            try {
                $driveRes = \App\Helpers\GoogleDrive::listFiles($activeDrive, $batchSize);
                $files = $driveRes['files'] ?? [];

                if (empty($files)) {
                    echo json_encode([
                        'success'     => true,
                        'processed'   => 0,
                        'remaining'   => 0,
                        'is_finished' => true,
                        'message'     => 'গুগল ড্রাইভে কোনো ফাইল অবশিষ্ট নেই।'
                    ]);
                    exit;
                }

                $processedCount = 0;
                $migratedItems = [];
                $errors = [];

                foreach ($files as $f) {
                    $fileId = $f['id'];
                    $fileName = $f['name'];
                    
                    // Check mapping to find original folder
                    $mapping = \App\Helpers\GoogleDriveMapping::get($fileName);
                    $relPath = !empty($mapping['rel_path']) ? $mapping['rel_path'] : ('img/' . $fileName);
                    $targetLocalPath = \PUBROOT . '/' . ltrim($relPath, '/');

                    try {
                        \App\Helpers\GoogleDrive::downloadFile($fileId, $targetLocalPath, $activeDrive);
                        
                        // Successfully downloaded to local disk; remove from mapping
                        \App\Helpers\GoogleDriveMapping::remove($fileName);
                        if (!empty($mapping['rel_path'])) {
                            \App\Helpers\GoogleDriveMapping::remove($mapping['rel_path']);
                        }

                        // Remove from Google Drive to free cloud space
                        try {
                            \App\Helpers\GoogleDrive::deleteFile($fileId, $activeDrive);
                        } catch (\Exception $delEx) {
                            error_log("Could not delete from Google Drive after download: " . $delEx->getMessage());
                        }

                        $processedCount++;
                        $migratedItems[] = [
                            'name' => $fileName,
                            'path' => $relPath,
                            'size' => $f['size'] ?? ''
                        ];
                    } catch (\Exception $e) {
                        $errors[] = "ফাইল {$fileName}: " . $e->getMessage();
                        error_log("Error restoring {$fileName} from Google Drive: " . $e->getMessage());
                    }
                }

                // Check remaining
                $remainingCheck = \App\Helpers\GoogleDrive::listFiles($activeDrive, 10);
                $remainingFiles = $remainingCheck['files'] ?? [];
                $remainingCount = count($remainingFiles);

                echo json_encode([
                    'success'      => true,
                    'processed'    => $processedCount,
                    'remaining'    => $remainingCount,
                    'is_finished'  => ($remainingCount === 0),
                    'migrated'     => $migratedItems,
                    'errors'       => $errors,
                    'message'      => "{$processedCount} টি ফাইল গুগল ড্রাইভ থেকে লোকালহোস্টে সফলভাবে ফিরিয়ে আনা হয়েছে।"
                ]);
            } catch (\Exception $e) {
                echo json_encode(['success' => false, 'error' => $e->getMessage()]);
            }
            exit;
        }

        echo json_encode(['success' => false, 'error' => 'অজ্ঞাত অ্যাকশন।']);
        exit;
    }

    public function prayer_times() {
        $adminModel = $this->model('AdminModel');
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'fajr' => $_POST['fajr'],
                'sunrise' => $_POST['sunrise'],
                'dhuhr' => $_POST['dhuhr'],
                'asr' => $_POST['asr'],
                'maghrib' => $_POST['maghrib'],
                'isha' => $_POST['isha']
            ];
            $adminModel->updatePrayerTimes($data);
            $data['success'] = 'Prayer times updated successfully';
        }
        $times = $adminModel->getPrayerTimes();
        if (!is_file(APPPATH . 'Views/admin/prayer_times.php')) { header('Location: ' . URLROOT . '/admin'); exit; }
        $this->view('admin/prayer_times', [
            'times' => $times, 
            'success' => $data['success'] ?? '',
            'current_page' => 'prayer_times',
            'settings' => $this->siteSettings
        ]);
    }

    public function subscribers() {
        $adminModel = $this->model('AdminModel');
        $subscribers = $adminModel->getSubscribers();
        $this->view('admin/subscribers', [
            'title'        => 'নিউজলেটার সাবস্ক্রাইবার (Subscribers)',
            'subscribers'  => $subscribers,
            'current_page' => 'subscribers',
            'settings'     => $this->siteSettings
        ]);
    }

    /* ==================================================================
     | Community messaging control
     * ================================================================== */
    public function community() {
        require_once APPPATH . 'Helpers/CommunityHelper.php';
        $adminModel = $this->model('AdminModel');

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $action = (string)($_POST['action'] ?? '');
            $ok = false;
            $msg = '';
            try {
                if ($action === 'save_settings') {
                    $mode = (string)($_POST['community_block_mode'] ?? 'block');
                    if (!in_array($mode, ['block', 'auto_delete'], true)) $mode = 'block';
                    $days = (int)($_POST['community_retention_days'] ?? 30);
                    if ($days <= 0) $days = 30;
                    if ($days > 3650) $days = 3650;
                    $vals = [
                        'community_enabled'        => !empty($_POST['community_enabled']) ? '1' : '0',
                        'community_read_enabled'   => !empty($_POST['community_read_enabled']) ? '1' : '0',
                        'community_block_mode'     => $mode,
                        'community_retention_days' => (string)$days,
                        'community_banned_words'   => trim((string)($_POST['community_banned_words'] ?? '')),
                    ];
                    $adminModel->updateSettings($vals);
                    $this->siteSettings = array_merge((array)$this->siteSettings, $vals);
                    $ok = true;
                    $msg = 'কমিউনিটি সেটিংস সংরক্ষণ করা হয়েছে।';
                } elseif ($action === 'delete_message') {
                    $ok = \App\Helpers\CommunityHelper::delete((int)($_POST['id'] ?? 0), 'admin');
                    $msg = $ok ? 'মেসেজটি মুছে ফেলা হয়েছে।' : 'মেসেজটি পাওয়া যায়নি।';
                } elseif ($action === 'bulk_delete') {
                    $n = \App\Helpers\CommunityHelper::bulkDelete((array)($_POST['ids'] ?? []), 'admin');
                    $ok = $n > 0;
                    $msg = $n > 0 ? $n . 'টি মেসেজ মুছে ফেলা হয়েছে।' : 'কোনো মেসেজ নির্বাচন করা হয়নি।';
                } elseif ($action === 'clear_all') {
                    \App\Helpers\CommunityHelper::clearAll();
                    $ok = true;
                    $msg = 'সব কমিউনিটি মেসেজ ডেটাবেস থেকে মুছে ফেলা হয়েছে।';
                } elseif ($action === 'run_purge') {
                    $s = \App\Helpers\CommunityHelper::settings($adminModel->getSettings());
                    $n = \App\Helpers\CommunityHelper::purge($s['retention_days']);
                    $ok = true;
                    $msg = $n . 'টি পুরোনো মেসেজ মুছে ফেলা হয়েছে।';
                } elseif ($action === 'resolve_report') {
                    $status = (string)($_POST['status'] ?? 'resolved');
                    $ok = \App\Helpers\CommunityHelper::resolveReport((int)($_POST['id'] ?? 0), $status);
                    $msg = $ok ? 'রিপোর্ট নিষ্পত্তি করা হয়েছে।' : 'রিপোর্টটি পাওয়া যায়নি।';
                } elseif ($action === 'ban_user') {
                    $uid = (int)($_POST['user_id'] ?? 0);
                    $ok = \App\Helpers\CommunityHelper::setUserBanned($uid, true);
                    $msg = $ok ? 'ব্যবহারকারীকে ব্যান করা হয়েছে।' : 'ব্যান করা সম্ভব হয়নি।';
                } elseif ($action === 'unban_user') {
                    $uid = (int)($_POST['user_id'] ?? 0);
                    $ok = \App\Helpers\CommunityHelper::setUserBanned($uid, false);
                    $msg = $ok ? 'ব্যান প্রত্যাহার করা হয়েছে।' : 'করা সম্ভব হয়নি।';
                }
            } catch (\Throwable $e) {
                $ok = false;
                $msg = 'সমস্যা হয়েছে: ' . $e->getMessage();
            }
            $_SESSION[$ok ? 'admin_community_flash' : 'admin_community_error'] = $msg;
            header('Location: ' . URLROOT . '/admin/community');
            exit;
        }

        $flashSuccess = '';
        $flashError   = '';
        if (!empty($_SESSION['admin_community_flash'])) {
            $flashSuccess = (string)$_SESSION['admin_community_flash'];
            unset($_SESSION['admin_community_flash']);
        }
        if (!empty($_SESSION['admin_community_error'])) {
            $flashError = (string)$_SESSION['admin_community_error'];
            unset($_SESSION['admin_community_error']);
        }

        $settings = $adminModel->getSettings();
        $cSettings = \App\Helpers\CommunityHelper::settings($settings);

        // Keep the database clean whenever the admin opens this page.
        $purged = 0;
        try { $purged = \App\Helpers\CommunityHelper::purge($cSettings['retention_days']); } catch (\Throwable $e) {}

        $search  = trim((string)($_GET['q'] ?? ''));
        $page    = max(1, (int)($_GET['page'] ?? 1));
        $listing = \App\Helpers\CommunityHelper::adminList($search, $page, 30);
        $reports = \App\Helpers\CommunityHelper::reports('pending', 100);
        $allReports = \App\Helpers\CommunityHelper::reports('all', 30);

        $this->view('admin/community', [
            'title'          => 'Community Messages',
            'current_page'   => 'community',
            'settings'       => $settings,
            'c_settings'     => $cSettings,
            'c_rows'         => $listing['rows'],
            'c_total'        => $listing['total'],
            'c_page'         => $listing['page'],
            'c_per_page'     => $listing['per_page'],
            'c_search'       => $search,
            'c_reports'      => $reports,
            'c_all_reports'  => $allReports,
            'c_pending'      => \App\Helpers\CommunityHelper::pendingReportCount(),
            'c_count'        => \App\Helpers\CommunityHelper::count(),
            'c_hidden'       => \App\Helpers\CommunityHelper::hiddenCount(),
            'c_purged'       => $purged,
            'flash_success'  => $flashSuccess,
            'flash_error'    => $flashError,
        ]);
    }

    /* ==================================================================
     | দুআ ব্যবস্থাপনা (ইউজার প্যানেলের প্রিসেট দুআ নিয়ন্ত্রণ)
     * ================================================================== */
    public function duas() {
        require_once APPPATH . 'Helpers/DuaHelper.php';
        $adminModel = $this->model('AdminModel');

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $action = (string)($_POST['action'] ?? '');
            $ok = false;
            $msg = '';
            try {
                if ($action === 'save') {
                    $id = (int)($_POST['id'] ?? 0);
                    $ok = \App\Helpers\DuaHelper::save($_POST);
                    $msg = $ok
                        ? ($id > 0 ? 'দুআটি হালনাগাদ করা হয়েছে।' : 'নতুন দুআ যোগ করা হয়েছে।')
                        : 'সংরক্ষণ করা যায়নি — শিরোনাম লিখুন।';
                } elseif ($action === 'delete') {
                    $ok = \App\Helpers\DuaHelper::delete((int)($_POST['id'] ?? 0));
                    $msg = $ok ? 'দুআটি মুছে ফেলা হয়েছে।' : 'দুআটি পাওয়া যায়নি।';
                } elseif ($action === 'toggle') {
                    $ok = \App\Helpers\DuaHelper::toggle((int)($_POST['id'] ?? 0));
                    $msg = $ok ? 'দুআটির অবস্থা পরিবর্তন করা হয়েছে।' : 'অবস্থা পরিবর্তন করা যায়নি।';
                }
            } catch (\Throwable $e) {
                $ok = false;
                $msg = 'একটি সমস্যা হয়েছে: ' . $e->getMessage();
            }
            $_SESSION[$ok ? 'admin_dua_flash' : 'admin_dua_error'] = $msg;
            header('Location: ' . URLROOT . '/admin/duas');
            exit;
        }

        $flashSuccess = '';
        $flashError   = '';
        if (!empty($_SESSION['admin_dua_flash'])) {
            $flashSuccess = (string)$_SESSION['admin_dua_flash'];
            unset($_SESSION['admin_dua_flash']);
        }
        if (!empty($_SESSION['admin_dua_error'])) {
            $flashError = (string)$_SESSION['admin_dua_error'];
            unset($_SESSION['admin_dua_error']);
        }

        $rows = \App\Helpers\DuaHelper::all();
        $activeCount = 0;
        foreach ($rows as $r) {
            if ((int)$r['is_active'] === 1) { $activeCount++; }
        }

        $this->view('admin/duas', [
            'title'        => 'Dua Management',
            'current_page' => 'duas',
            'settings'     => $this->siteSettings,
            'd_rows'       => $rows,
            'd_total'      => count($rows),
            'd_active'     => $activeCount,
            'd_usage'      => \App\Helpers\DuaHelper::usageCounts(),
            'flash_success'=> $flashSuccess,
            'flash_error'  => $flashError,
        ]);
    }

    public function export_subscribers() {
        $adminModel = $this->model('AdminModel');
        $subscribers = $adminModel->getSubscribers();

        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename=newsletter_subscribers_' . date('Y-m-d') . '.csv');

        $output = fopen('php://output', 'w');
        // Add UTF-8 BOM for Excel compatibility
        fputs($output, "\xEF\xBB\xBF");
        fputcsv($output, ['ID', 'Email Address', 'Subscription Date']);

        foreach ($subscribers as $sub) {
            fputcsv($output, [
                $sub['id'],
                $sub['email'],
                date('Y-m-d H:i:s', strtotime($sub['created_at']))
            ]);
        }
        fclose($output);
        exit;
    }

    public function delete_subscriber($id) {
        $adminModel = $this->model('AdminModel');
        $adminModel->deleteSubscriber($id);
        header('Location: ' . URLROOT . '/admin/subscribers?msg=deleted');
        exit;
    }

    public function bulk_delete_subscribers() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $ids = $_POST['subscriber_ids'] ?? [];
            if (!empty($ids) && is_array($ids)) {
                $ids = array_map('intval', $ids);
                $adminModel = $this->model('AdminModel');
                $adminModel->bulkDeleteSubscribers($ids);
                header('Location: ' . URLROOT . '/admin/subscribers?msg=bulk_deleted');
                exit;
            }
        }
        header('Location: ' . URLROOT . '/admin/subscribers');
        exit;
    }

    public function messages() {
        $adminModel = $this->model('AdminModel');
        $messages = $adminModel->getMessages();
        $this->view('admin/messages', [
            'title'        => 'ইনবক্স মেসেজ (Inbox Messages)',
            'messages'     => $messages,
            'current_page' => 'messages',
            'settings'     => $this->siteSettings
        ]);
    }

    public function bulk_messages() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $action = $_POST['action'] ?? '';
            $ids = $_POST['message_ids'] ?? [];
            if (!empty($ids) && is_array($ids)) {
                $ids = array_map('intval', $ids);
                $adminModel = $this->model('AdminModel');
                if ($action === 'delete') {
                    $adminModel->bulkDeleteMessages($ids);
                    header('Location: ' . URLROOT . '/admin/messages?msg=bulk_deleted');
                    exit;
                } elseif ($action === 'read') {
                    $adminModel->bulkMarkMessagesRead($ids);
                    header('Location: ' . URLROOT . '/admin/messages?msg=bulk_read');
                    exit;
                }
            }
        }
        header('Location: ' . URLROOT . '/admin/messages');
        exit;
    }

    public function mark_read($id) {
        $adminModel = $this->model('AdminModel');
        $adminModel->markMessageRead($id);
        header('Location: ' . URLROOT . '/admin/messages?msg=read');
        exit;
    }

    public function delete_message($id) {
        $adminModel = $this->model('AdminModel');
        $adminModel->deleteMessage($id);
        header('Location: ' . URLROOT . '/admin/messages?msg=deleted');
        exit;
    }

    public function breaking_news() {
        header('Location: ' . URLROOT . '/admin');
        exit;
    }

    public function delete_breaking_news($id) {
        header('Location: ' . URLROOT . '/admin');
        exit;
    }

    public function clear_cache() {
        \App\Helpers\Cache::clear();
        header('Location: ' . URLROOT . '/admin?msg=cache_cleared');
        exit;
    }

    public function backup() {
        // Simple backup info page
        $this->view('admin/backup', [
            'current_page' => 'backup',
            'settings' => $this->siteSettings
        ]);
    }

    public function export_db() {
        // Prevent execution timeout and increase memory limit
        @set_time_limit(0);
        @ini_set('memory_limit', '512M');

        try {
            $pdo = \Config\Database::pdoConnect();
            
            // Get all tables
            $tables = [];
            $query = $pdo->query("SHOW TABLES");
            while ($row = $query->fetch(\PDO::FETCH_NUM)) {
                $tables[] = $row[0];
            }
            
            // Send headers for download
            $dbConfig = config('Database')->default;
            $dbName = !empty($dbConfig['database']) ? $dbConfig['database'] : 'response';
            $filename = 'backup_' . $dbName . '_' . date('Y-m-d_H-i-s') . '.sql';

            header('Content-Type: application/octet-stream');
            header('Content-Disposition: attachment; filename="' . $filename . '"');
            header('Pragma: no-cache');
            header('Expires: 0');
            
            // Clean output buffering to start streaming immediately
            if (ob_get_level()) {
                ob_end_clean();
            }
            
            echo "-- Islamic Nur-Lab Database Backup\n";
            echo "-- Generated: " . date('Y-m-d H:i:s') . "\n";
            echo "-- ------------------------------------------------------\n\n";
            echo "SET FOREIGN_KEY_CHECKS=0;\n\n";
            
            foreach ($tables as $table) {
                // Table structure
                echo "--\n";
                echo "-- Table structure for table `$table`\n";
                echo "--\n\n";
                echo "DROP TABLE IF EXISTS `$table`;\n";
                
                $showCreate = $pdo->query("SHOW CREATE TABLE `$table`")->fetch(\PDO::FETCH_ASSOC);
                echo $showCreate['Create Table'] . ";\n\n";
                
                // Table data
                echo "--\n";
                echo "-- Dumping data for table `$table`\n";
                echo "--\n\n";
                
                // Use unbuffered query style by using query() and fetching row by row to save memory
                $stmt = $pdo->query("SELECT * FROM `$table`");
                $first = true;
                
                while ($row = $stmt->fetch(\PDO::FETCH_ASSOC)) {
                    if ($first) {
                        echo "INSERT INTO `$table` VALUES\n";
                        $first = false;
                    } else {
                        echo ",\n";
                    }
                    
                    $values = [];
                    foreach ($row as $val) {
                        if (is_null($val)) {
                            $values[] = "NULL";
                        } else {
                            $values[] = $pdo->quote($val);
                        }
                    }
                    echo "(" . implode(", ", $values) . ")";
                }
                
                if (!$first) {
                    echo ";\n";
                }
                echo "\n-- ------------------------------------------------------\n\n";
                
                // Flush outputs to browser
                flush();
            }
            
            echo "SET FOREIGN_KEY_CHECKS=1;\n";
            exit;
        } catch (\Exception $e) {
            die("Backup failed: " . $e->getMessage());
        }
    }

    public function login() {
        // Auto-login from remember_me cookie if session expired
        if (!isset($_SESSION['admin_id']) && isset($_COOKIE['admin_remember'])) {
            $adminModel = $this->model('AdminModel');
            $token = $_COOKIE['admin_remember'];
            $user = $adminModel->getUserByRememberToken($token);
            if ($user) {
                $_SESSION['admin_id'] = $user['id'];
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['username'] = $user['username'];
                // Refresh cookie lifetime
                setcookie('admin_remember', $token, [
                    'expires' => time() + (365 * 24 * 3600),
                    'path' => '/',
                    'httponly' => true,
                    'samesite' => 'Lax',
                    'secure' => (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off'),
                ]);
                header('Location: ' . base_url('admin'));
                exit;
            }
        }

        if (isset($_SESSION['admin_id'])) {
            header('Location: ' . base_url('admin'));
            exit;
        }

        $adminModel = $this->model('AdminModel');
        $data['settings'] = $adminModel->getSettings();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $username = $_POST['username'];
            $password = $_POST['password'];

            $user = $adminModel->login($username, $password);

            if ($user) {
                $_SESSION['admin_id'] = $user['id'];
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['username'] = $user['username'];

                // Always persist remember-me session (1 year) unless manual logout
                $token = bin2hex(random_bytes(32));
                $adminModel->saveRememberToken($user['id'], $token);
                setcookie('admin_remember', $token, [
                    'expires' => time() + (365 * 24 * 3600),
                    'path' => '/',
                    'httponly' => true,
                    'samesite' => 'Lax',
                    'secure' => (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off'),
                ]);

                header('Location: ' . base_url('admin'));
                exit;
            } else {
                $data['error'] = 'Invalid username or password';
            }
        }

        $this->view('admin/login', $data);
    }

    public function logout() {
        // Clear remember-me cookie and token from DB
        if (isset($_COOKIE['admin_remember'])) {
            $adminModel = $this->model('AdminModel');
            $adminModel->clearRememberToken($_COOKIE['admin_remember']);
            setcookie('admin_remember', '', [
                'expires' => time() - 3600,
                'path' => '/',
                'httponly' => true,
                'samesite' => 'Lax',
                'secure' => (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off'),
            ]);
        }
        unset($_SESSION['admin_id']);
        unset($_SESSION['username']);
        session_destroy();
        header('Location: ' . base_url('admin/login'));
        exit;
    }

    public function add_post() {
        $postModel = $this->model('PostModel');
        $adminModel = $this->model('AdminModel');
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $slug = !empty($_POST['slug']) ? $_POST['slug'] : $_POST['title'];
            $data = [
                'category_ids' => $_POST['category_ids'] ?? [],
                'category_id' => !empty($_POST['main_category_id']) ? (int)$_POST['main_category_id'] : null,
                'author_ids' => $_POST['author_ids'] ?? [],
                'title' => $_POST['title'] ?? '',
                'slug' => trim(preg_replace('~[^\p{L}\p{N}\p{M}]+~u', '-', mb_strtolower($slug, 'UTF-8')), '-'),
                'content' => !empty($_POST['content']) ? preg_replace('/<\/blockquote>\s*<blockquote[^>]*>/i', '<br>', $_POST['content']) : '',
                'excerpt' => $_POST['excerpt'] ?? '',
                'featured_image' => $_POST['featured_image'] ?? '',
                'post_type' => 'blog',
                'fake_views' => !empty($_POST['fake_views']) ? intval($_POST['fake_views']) : 0,
                'status' => $_POST['status'] ?? 'published',
                'created_at' => !empty($_POST['created_at']) ? date('Y-m-d H:i:s', strtotime($_POST['created_at'])) : date('Y-m-d H:i:s'),
                'views' => !empty($_POST['views']) ? intval($_POST['views']) : 0,
                'seo_title' => !empty($_POST['seo_title']) ? trim($_POST['seo_title']) : null,
                'seo_description' => !empty($_POST['seo_description']) ? trim($_POST['seo_description']) : null,
                'seo_keywords' => !empty($_POST['seo_keywords']) ? trim($_POST['seo_keywords']) : null,
                'schema_data' => !empty($_POST['schema_data']) ? $_POST['schema_data'] : null
            ];

            if ($adminModel->createPost($data)) {
                header('Location: ' . URLROOT . '/admin/posts');
                exit;
            }
        }

        $categories = $postModel->getCategories();
        $authors = $adminModel->getAuthors();
        $this->view('admin/add_post', [
            'categories' => $categories,
            'authors' => $authors,
            'settings' => $this->siteSettings,
            'current_page' => 'add_post'
        ]);
    }




    public function parse_doc_ajax() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || empty($_FILES['doc_file'])) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'ফাইল আপলোড করা হয়নি।']);
        }

        $file = $_FILES['doc_file'];
        if ($file['error'] !== UPLOAD_ERR_OK) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'ফাইল আপলোডে ত্রুটি হয়েছে।']);
        }

        $tmpPath = $file['tmp_name'];
        $fileName = $file['name'];
        $ext = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
        $rawText = '';
        $rawHtml = '';

        if ($ext === 'docx') {
            $zip = new \ZipArchive();
            if ($zip->open($tmpPath) === true) {
                if (($xmlIndex = $zip->locateName('word/document.xml')) !== false) {
                    $xmlData = $zip->getFromIndex($xmlIndex);
                    $dom = new \DOMDocument();
                    @$dom->loadXML($xmlData);
                    $paragraphs = $dom->getElementsByTagName('p');
                    foreach ($paragraphs as $para) {
                        $pStyle = '';
                        $pStyleNodes = $para->getElementsByTagName('pStyle');
                        if ($pStyleNodes->length > 0) {
                            $pStyle = $pStyleNodes->item(0)->getAttribute('w:val');
                        }
                        $textNodes = $para->getElementsByTagName('t');
                        $paraText = '';
                        foreach ($textNodes as $t) {
                            $paraText .= $t->nodeValue;
                        }
                        $paraTrimmed = trim($paraText);
                        if ($paraTrimmed !== '') {
                            $rawText .= $paraTrimmed . "\n";
                            $escaped = htmlspecialchars($paraTrimmed, ENT_QUOTES, 'UTF-8');
                            if (stripos($pStyle, 'Heading1') !== false || stripos($pStyle, '1') === 0) {
                                $rawHtml .= '<h1>' . $escaped . '</h1>';
                            } elseif (stripos($pStyle, 'Heading2') !== false || stripos($pStyle, '2') === 0) {
                                $rawHtml .= '<h2>' . $escaped . '</h2>';
                            } elseif (stripos($pStyle, 'Heading3') !== false || stripos($pStyle, '3') === 0) {
                                $rawHtml .= '<h3>' . $escaped . '</h3>';
                            } else {
                                $rawHtml .= '<p>' . $escaped . '</p>';
                            }
                        }
                    }
                }
                $zip->close();
            } else {
                $rawText = file_get_contents($tmpPath);
            }
        } else {
            // .md, .txt or fallback
            $rawText = file_get_contents($tmpPath);
        }

        return $this->response->setJSON([
            'status' => 'success',
            'filename' => $fileName,
            'text' => $rawText,
            'html' => $rawHtml
        ]);
    }

    public function import_doc() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['doc_file'])) {
            $categoryId = !empty($_POST['category_id']) ? (int)$_POST['category_id'] : null;
            $file = $_FILES['doc_file'];
            $tmpPath = $file['tmp_name'];
            $fileName = $file['name'];
            $title = pathinfo($fileName, PATHINFO_FILENAME); // Fallback title
            
            $content = '';
            
            // DOCX files are zip packages containing word/document.xml
            $zip = new \ZipArchive();
            if ($zip->open($tmpPath) === true) {
                if (($xmlIndex = $zip->locateName('word/document.xml')) !== false) {
                    $xmlData = $zip->getFromIndex($xmlIndex);
                    
                    // Simple XML Parser to strip styling but maintain paragraphs
                    $dom = new \DOMDocument();
                    // Suppress warning/errors for invalid XML markup structures
                    @$dom->loadXML($xmlData);
                    
                    $paragraphs = $dom->getElementsByTagName('p');
                    $firstParaText = '';
                    
                    foreach ($paragraphs as $para) {
                        $textNodes = $para->getElementsByTagName('t');
                        $paraText = '';
                        foreach ($textNodes as $t) {
                            $paraText .= $t->nodeValue;
                        }
                        
                        $paraText = trim($paraText);
                        if (!empty($paraText)) {
                            // First populated paragraph in docx is often the heading/title
                            if (empty($firstParaText)) {
                                $firstParaText = $paraText;
                            }
                            $content .= '<p>' . htmlspecialchars($paraText, ENT_QUOTES, 'UTF-8') . '</p>';
                        }
                    }
                    
                    if (!empty($firstParaText)) {
                        $title = $firstParaText;
                        // Strip the first heading paragraph from content body to avoid duplicate titles
                        $content = preg_replace('/^<p>' . preg_quote(htmlspecialchars($firstParaText, ENT_QUOTES, 'UTF-8'), '/') . '<\/p>/u', '', $content);
                    }
                }
                $zip->close();
            } else {
                // If it's a legacy .doc file or binary raw text fallback
                $contentStr = file_get_contents($tmpPath);
                $lines = explode("\n", $contentStr);
                foreach ($lines as $line) {
                    $trimmed = trim(strip_tags($line));
                    if (!empty($trimmed)) {
                        $content .= '<p>' . htmlspecialchars($trimmed, ENT_QUOTES, 'UTF-8') . '</p>';
                    }
                }
            }

            // Create Post Draft
            $adminModel = $this->model('AdminModel');
            
            // Get default Admin/Staff author ID as fallback
            $authors = $adminModel->getAuthors();
            $authorId = !empty($authors) ? $authors[0]['id'] : 1;
            
            // Clean content to ensure it is not empty
            if (empty(trim($content))) {
                $content = '<p>Imported Content</p>';
            }

            // Generate clean slug
            $slug = trim(preg_replace('~[^\p{L}\p{N}\p{M}]+~u', '-', mb_strtolower($title, 'UTF-8')), '-');
            if (empty($slug)) {
                $slug = 'imported-post-' . time();
            }

            $postData = [
                'category_ids' => $categoryId ? [$categoryId] : [],
                'author_ids' => [$authorId],
                'title' => $title,
                'slug' => $slug,
                'content' => $content,
                'excerpt' => mb_substr(strip_tags($content), 0, 150, 'UTF-8'),
                'featured_image' => '',
                'post_type' => 'blog',
                'fake_views' => 0,
                'status' => 'draft', // Saved as Draft for safety
                'created_at' => date('Y-m-d H:i:s'),
                'views' => 0,
                'seo_title' => $title,
                'seo_description' => mb_substr(strip_tags($content), 0, 150, 'UTF-8'),
                'seo_keywords' => ''
            ];

            $adminModel->createPost($postData);
            
            // Redirect back to current folder explorer
            $redirectUrl = URLROOT . '/admin/posts';
            if ($categoryId) {
                $redirectUrl .= '?category_id=' . $categoryId;
            }
            header('Location: ' . $redirectUrl);
            exit;
        }
    }

    public function youtube() {
        if (!class_exists(\App\Helpers\YouTubeService::class)) {
            require_once APPPATH . 'Helpers/YouTubeService.php';
        }
        $adminModel = $this->model('AdminModel');
        $success = null;
        $error = null;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            try {
                if (!empty($_POST['settings']) && is_array($_POST['settings'])) {
                    $postSettings = $_POST['settings'];

                    // Auto mode defaults for 100% automation
                    $postSettings['youtube_status'] = 'auto';
                    $postSettings['youtube_auto_live'] = 'yes';
                    $postSettings['youtube_auto_sync'] = 'yes';

                    $adminModel->updateSettings($postSettings);
                    \App\Helpers\Cache::clear();
                    $this->siteSettings = $adminModel->getSettings();
                    $success = 'YouTube সেটিংস সফলভাবে সংরক্ষিত হয়েছে!';
                }
            } catch (\Throwable $e) {
                $error = 'সেটিংস সংরক্ষণে ত্রুটি: ' . $e->getMessage();
            }
        }

        $settings = $this->siteSettings ?? $adminModel->getSettings();

        $this->view('admin/youtube', [
            'settings'     => $settings,
            'current_page' => 'youtube',
            'success'      => $success,
            'error'        => $error
        ]);
    }

    public function sync_yt_videos_ajax() {
        header('Content-Type: application/json; charset=utf-8');
        try {
            if (!class_exists(\App\Helpers\YouTubeService::class)) {
                require_once APPPATH . 'Helpers/YouTubeService.php';
            }
            $adminModel = $this->model('AdminModel');
            $settings = $adminModel->getSettings();

            $apiKey = !empty($_POST['api_key']) ? trim($_POST['api_key']) : ($settings['youtube_api_key'] ?? '');
            $channelId = !empty($_POST['channel_id']) ? trim($_POST['channel_id']) : ($settings['youtube_channel_id'] ?? '');

            if (empty($apiKey) || empty($channelId)) {
                echo json_encode([
                    'success' => false,
                    'error'   => 'YouTube API Key এবং Channel ID উভয়টি প্রয়োজন। অনুগ্রহ করে আগে সেটিংস ফর্মে এগুলো সংরক্ষণ করুন।'
                ], JSON_UNESCAPED_UNICODE);
                exit;
            }

            $res = \App\Helpers\YouTubeService::syncVideosToDatabase($apiKey, $channelId);
            echo json_encode($res, JSON_UNESCAPED_UNICODE);
            exit;
        } catch (\Throwable $e) {
            echo json_encode([
                'success' => false,
                'error'   => 'সার্ভার ত্রুটি: ' . $e->getMessage()
            ], JSON_UNESCAPED_UNICODE);
            exit;
        }
    }

    public function test_yt_live_ajax() {
        header('Content-Type: application/json; charset=utf-8');
        try {
            if (!class_exists(\App\Helpers\YouTubeService::class)) {
                require_once APPPATH . 'Helpers/YouTubeService.php';
            }
            $adminModel = $this->model('AdminModel');
            $settings = $adminModel->getSettings();

            $apiKey = !empty($_POST['api_key']) ? trim($_POST['api_key']) : ($settings['youtube_api_key'] ?? '');
            $channelId = !empty($_POST['channel_id']) ? trim($_POST['channel_id']) : ($settings['youtube_channel_id'] ?? '');

            if (empty($apiKey) || empty($channelId)) {
                echo json_encode([
                    'success' => false,
                    'error'   => 'YouTube API Key এবং Channel ID উভয়টি প্রয়োজন।'
                ], JSON_UNESCAPED_UNICODE);
                exit;
            }

            $live = \App\Helpers\YouTubeService::checkLiveStream($apiKey, $channelId, true);

            // Persist detected live status into DB settings so frontend immediately mirrors it
            if (!empty($live['is_live']) && !empty($live['video_id'])) {
                $adminModel->updateSetting('youtube_status', 'active');
                $adminModel->updateSetting('youtube_video_id', $live['video_id']);
                if (!empty($live['title'])) {
                    $adminModel->updateSetting('youtube_title', $live['title']);
                }
                $adminModel->updateSetting('youtube_auto_live', 'yes');
                \App\Helpers\Cache::clear();
            } else {
                if (($settings['youtube_status'] ?? '') === 'active') {
                    $adminModel->updateSetting('youtube_status', 'auto');
                    \App\Helpers\Cache::clear();
                }
            }

            echo json_encode([
                'success'   => true,
                'is_live'   => !empty($live['is_live']),
                'video_id'  => $live['video_id'] ?? null,
                'title'     => $live['title'] ?? null,
                'checked_at'=> $live['checked_at'] ?? date('Y-m-d H:i:s')
            ], JSON_UNESCAPED_UNICODE);
            exit;
        } catch (\Throwable $e) {
            echo json_encode([
                'success' => false,
                'error'   => 'সার্ভার ত্রুটি: ' . $e->getMessage()
            ], JSON_UNESCAPED_UNICODE);
            exit;
        }
    }

    public function settings() {
        $adminModel = $this->model('AdminModel');
        $data = [];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (isset($_POST['settings'])) {
                $settings = $_POST['settings'];

                // Handle multi-select sub categories
                if (isset($settings['dont_miss_sub_categories']) && is_array($settings['dont_miss_sub_categories'])) {
                    $settings['dont_miss_sub_categories'] = implode(',', $settings['dont_miss_sub_categories']);
                } else if (!isset($settings['dont_miss_sub_categories'])) {
                    $settings['dont_miss_sub_categories'] = '';
                }

                // Handle File Uploads
                $upload_dir = \PUBROOT . '/uploads/settings/';
                if (!is_dir($upload_dir)) {
                    mkdir($upload_dir, 0777, true);
                }

                foreach (['site_logo', 'site_favicon'] as $file_key) {
                    if (!empty($_FILES[$file_key]['name']) && $_FILES[$file_key]['error'] === UPLOAD_ERR_OK) {
                        $ext = strtolower(pathinfo($_FILES[$file_key]['name'], PATHINFO_EXTENSION));
                        $allowed_exts = ['jpg', 'jpeg', 'png', 'gif', 'webp', 'ico', 'svg'];
                        if (in_array($ext, $allowed_exts, true)) {
                            $safe_name = preg_replace('/[^a-zA-Z0-9_\.-]/', '_', pathinfo($_FILES[$file_key]['name'], PATHINFO_FILENAME));
                            $file_name = time() . '_' . $safe_name . '.' . $ext;
                            $target_file = $upload_dir . $file_name;
                            if (move_uploaded_file($_FILES[$file_key]['tmp_name'], $target_file)) {
                                $settings[$file_key] = 'public/uploads/settings/' . $file_name;
                                if (($settings['storage_provider'] ?? 'local') === 'google_drive') {
                                    try {
                                        require_once APPPATH . 'Helpers/GoogleDrive.php';
                                        $mime = mime_content_type($target_file) ?: 'image/png';
                                        $driveRes = \App\Helpers\GoogleDrive::uploadWithFallback($target_file, $file_name, $mime, $this->siteSettings);
                                        if (!empty($driveRes['url'])) {
                                            $settings[$file_key] = $driveRes['url'];
                                            @unlink($target_file);
                                        }
                                    } catch (\Exception $e) {
                                        error_log("Settings Google Drive upload failed: " . $e->getMessage());
                                    }
                                }
                            }
                        }
                    }
                }

                // Handle show_scopes checkbox fallback
                if (!isset($settings['show_scopes'])) {
                    $settings['show_scopes'] = '0';
                }

                // Handle Google Drive / Storage settings fallback
                if (!isset($settings['storage_provider'])) {
                    $settings['storage_provider'] = 'local';
                }
                if (!isset($settings['gdrive_auto_fallback'])) {
                    $settings['gdrive_auto_fallback'] = '0';
                }
                if (!isset($settings['gdrive_sync_local'])) {
                    $settings['gdrive_sync_local'] = '0';
                }
                if (!isset($settings['google_drives'])) {
                    $settings['google_drives'] = '[]';
                }

                // Handle Muslim Ad Network settings fallback
                if (!isset($settings['man_enabled'])) {
                    $settings['man_enabled'] = '0';
                }

                // Preserve existing SMTP password if left empty
                if (empty($settings['smtp_pass'])) {
                    unset($settings['smtp_pass']);
                }

                $adminModel->updateSettings($settings);
                \App\Helpers\Cache::clear();
                $data['success'] = 'Settings updated successfully';
            }
        }

        $data['settings'] = $adminModel->getSettings();
        $data['categories'] = $adminModel->getCategories();
        $data['current_page'] = 'settings';
        $this->view('admin/settings', $data);
    }

    public function storage_settings() {
        $adminModel = $this->model('AdminModel');
        $data = [];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (isset($_POST['settings'])) {
                $settings = $_POST['settings'];

                if (!isset($settings['storage_provider'])) {
                    $settings['storage_provider'] = 'local';
                }
                if (!isset($settings['gdrive_auto_fallback'])) {
                    $settings['gdrive_auto_fallback'] = '0';
                }
                if (!isset($settings['gdrive_sync_local'])) {
                    $settings['gdrive_sync_local'] = '0';
                }
                if (!isset($settings['google_drives'])) {
                    $settings['google_drives'] = '[]';
                }

                $adminModel->updateSettings($settings);
                \App\Helpers\Cache::clear();
                $data['success'] = 'গুগল ড্রাইভ ও ক্লাউড স্টোরেজ সেটিংস সফলভাবে সংরক্ষণ করা হয়েছে।';
            }
        }

        $flashSuccess = $_SESSION['flash_success'] ?? null;
        $flashError   = $_SESSION['flash_error'] ?? null;
        unset($_SESSION['flash_success'], $_SESSION['flash_error']);

        $data['success'] = $data['success'] ?? $flashSuccess;
        $data['error']   = $data['error'] ?? $flashError;
        $data['settings'] = $adminModel->getSettings();
        $data['current_page'] = 'storage_settings';
        $data['title'] = 'Google Drive & Storage Settings';
        $this->view('admin/storage_settings', $data);
    }

    public function mcp() {
        $adminModel = $this->model('AdminModel');
        $data = [];

        $settings = $adminModel->getSettings();
        $apiKey = $settings['post_api_key'] ?? $settings['mcp_api_key'] ?? '';

        if (empty($apiKey)) {
            $apiKey = 'nur_9612d5f473da855dbfd00b555d7844fb';
            $adminModel->updateSettings(['post_api_key' => $apiKey, 'mcp_api_key' => $apiKey]);
            $settings['post_api_key'] = $apiKey;
            $settings['mcp_api_key'] = $apiKey;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (isset($_POST['regenerate_key'])) {
                $apiKey = 'nur_' . bin2hex(random_bytes(16));
                $adminModel->updateSettings(['post_api_key' => $apiKey, 'mcp_api_key' => $apiKey]);
                $settings['post_api_key'] = $apiKey;
                $settings['mcp_api_key'] = $apiKey;
                \App\Helpers\Cache::clear();
                $data['success'] = 'নতুন MCP API কী সফলভাবে তৈরি করা হয়েছে।';
            } elseif (isset($_POST['custom_api_key'])) {
                $customKey = trim($_POST['custom_api_key']);
                if (!empty($customKey)) {
                    $apiKey = $customKey;
                    $adminModel->updateSettings(['post_api_key' => $apiKey, 'mcp_api_key' => $apiKey]);
                    $settings['post_api_key'] = $apiKey;
                    $settings['mcp_api_key'] = $apiKey;
                    \App\Helpers\Cache::clear();
                    $data['success'] = 'MCP API কী সফলভাবে আপডেট করা হয়েছে।';
                }
            }
        }

        $db = \Config\Database::pdoConnect();
        $totalPosts = 0;
        $totalCats = 0;
        $totalQuestions = 0;
        $totalComments = 0;

        try { $totalPosts = (int)$db->query("SELECT COUNT(*) FROM posts")->fetchColumn(); } catch (\Throwable $e) {}
        try { $totalCats = (int)$db->query("SELECT COUNT(*) FROM categories")->fetchColumn(); } catch (\Throwable $e) {}
        try { 
            $totalQuestions = (int)$db->query("SELECT COUNT(*) FROM user_questions")->fetchColumn(); 
        } catch (\Throwable $e) {
            try { $totalQuestions = (int)$db->query("SELECT COUNT(*) FROM questions")->fetchColumn(); } catch (\Throwable $e2) {}
        }
        try { $totalComments = (int)$db->query("SELECT COUNT(*) FROM comments")->fetchColumn(); } catch (\Throwable $e) {}

        $data['mcp_api_key'] = $apiKey;
        $data['api_endpoint'] = rtrim(URLROOT, '/') . '/api/mcp';
        $data['stats'] = [
            'total_posts' => $totalPosts,
            'total_categories' => $totalCats,
            'total_questions' => $totalQuestions,
            'total_comments' => $totalComments
        ];
        $data['settings'] = $settings;
        $data['current_page'] = 'mcp';
        $data['title'] = 'Model Context Protocol (MCP) Server & API';
        $this->view('admin/mcp', $data);
    }

    public function system_update() {
        $adminModel = $this->model('AdminModel');
        $data = [];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // Check for System Update ZIP upload
            if (isset($_FILES['update_zip']) && $_FILES['update_zip']['error'] === UPLOAD_ERR_OK) {
                $zipFile = $_FILES['update_zip']['tmp_name'];
                
                $tempExtractDir = \PUBROOT . '/uploads/update_temp_' . time() . '/';
                if (!is_dir($tempExtractDir)) {
                    mkdir($tempExtractDir, 0777, true);
                }
                
                $zip = new \ZipArchive();
                if ($zip->open($zipFile) === TRUE) {
                    $zip->extractTo($tempExtractDir);
                    $zip->close();

                    // Database Auto-Update check
                    $dbUpdateError = null;
                    $dbUpdateMessage = "";
                    try {
                        $pdo = \Config\Database::pdoConnect();
                        
                        // 1. Check for update.sql
                        $sqlFile = $tempExtractDir . 'update.sql';
                        if (file_exists($sqlFile)) {
                            $sql = file_get_contents($sqlFile);
                            if (!empty(trim($sql))) {
                                $pdo->exec($sql);
                                $dbUpdateMessage .= "Executed database update queries (update.sql). ";
                            }
                        }
                        
                        // 2. Check for update.php
                        $phpFile = $tempExtractDir . 'update.php';
                        if (file_exists($phpFile)) {
                            include $phpFile;
                            $dbUpdateMessage .= "Executed database update script (update.php). ";
                        }

                        // 3. Automatically clean up legacy folder prefixes (like islamic.nur-lab.com) from settings & other tables
                        $tables = [];
                        $q_tables = $pdo->query("SHOW TABLES");
                        while ($row = $q_tables->fetch(\PDO::FETCH_NUM)) {
                            $tables[] = $row[0];
                        }
                        foreach ($tables as $table) {
                            $columns = $pdo->query("SHOW COLUMNS FROM `$table`")->fetchAll(\PDO::FETCH_COLUMN);
                            foreach ($columns as $column) {
                                try {
                                    $update_stmt = $pdo->prepare("UPDATE `$table` SET `$column` = REPLACE(REPLACE(`$column`, '/islamic.nur-lab.com/', ''), 'islamic.nur-lab.com/', '') WHERE `$column` LIKE '%islamic.nur-lab.com%'");
                                    $update_stmt->execute();
                                } catch (\Exception $e_col) {
                                    // Skip column error
                                }
                            }
                        }
                    } catch (\Exception $e) {
                        $dbUpdateError = "Database update error: " . $e->getMessage();
                    }
                    
                    $rootDir = dirname(APPROOT) . '/';
                    $copyCount = 0;
                    $errorCount = 0;
                    
                    $iterator = new \RecursiveIteratorIterator(
                         new \RecursiveDirectoryIterator($tempExtractDir, \RecursiveDirectoryIterator::SKIP_DOTS),
                         \RecursiveIteratorIterator::SELF_FIRST
                    );
                    
                    foreach ($iterator as $item) {
                        $subPath = substr($item->getPathname(), strlen($tempExtractDir));
                        $normalizedSubPath = str_replace('\\', '/', $subPath);
                        
                        // Rule 1: Protect config directory from being overwritten
                        if (strpos($normalizedSubPath, 'app/Config/') === 0) {
                            continue;
                        }
                        
                        // Rule 2: Protect the system update page view itself so it remains untouched
                        if ($normalizedSubPath === 'app/Views/admin/system_update.php') {
                            continue;
                        }
                        
                        // Rule 3: Skip DB update scripts so they aren't copied to destination
                        if ($normalizedSubPath === 'update.sql' || $normalizedSubPath === 'update.php') {
                            continue;
                        }
                        
                        $destPath = $rootDir . $subPath;
                        
                        if ($item->isDir()) {
                            if (!is_dir($destPath)) {
                                mkdir($destPath, 0777, true);
                            }
                        } else {
                            $destDir = dirname($destPath);
                            if (!is_dir($destDir)) {
                                mkdir($destDir, 0777, true);
                            }
                            
                            // Copy file and overwrite (destination directories public/img and public/uploads are NOT cleared)
                            if (copy($item->getPathname(), $destPath)) {
                                $copyCount++;
                            } else {
                                $errorCount++;
                            }
                        }
                    }
                    
                    // Clean up temp folder recursively
                    $files = new \RecursiveIteratorIterator(
                        new \RecursiveDirectoryIterator($tempExtractDir, \RecursiveDirectoryIterator::SKIP_DOTS),
                        \RecursiveIteratorIterator::CHILD_FIRST
                    );
                    
                    foreach ($files as $fileinfo) {
                        $todo = ($fileinfo->isDir() ? 'rmdir' : 'unlink');
                        $todo($fileinfo->getRealPath());
                    }
                    rmdir($tempExtractDir);
                    
                    // Run database schema synchronization automatically
                    \App\Core\SchemaSync::sync();
                    
                    if ($dbUpdateError) {
                        $data['error'] = "Files updated successfully ($copyCount files), but database update failed. " . $dbUpdateError;
                    } else {
                        $dbMsg = !empty($dbUpdateMessage) ? " Database: " . trim($dbUpdateMessage) : "";
                        if ($errorCount === 0) {
                            $data['success'] = "System updated successfully! Overwrote $copyCount files.{$dbMsg} Config directory and uploaded images were preserved.";
                        } else {
                            $data['success'] = "System update completed with warnings. Copied $copyCount files, failed to copy $errorCount files.{$dbMsg}";
                        }
                    }
                } else {
                    $data['error'] = 'Failed to open the uploaded ZIP file.';
                }
            } else {
                $data['error'] = 'Please select a valid update ZIP file.';
            }
        }

        $data['settings'] = $adminModel->getSettings();
        $data['current_page'] = 'system_update';
        $data['title'] = 'System Update';
        $this->view('admin/system_update', $data);
    }

    public function facebook_pixel() {
        $adminModel = $this->model('AdminModel');
        $data = [];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (isset($_POST['settings'])) {
                $settings = $_POST['settings'];
                $adminModel->updateSettings($settings);
                \App\Helpers\Cache::clear();
                $data['success'] = 'Facebook Pixel settings updated successfully';
            }
        }

        $data['settings'] = $adminModel->getSettings();
        $data['current_page'] = 'facebook_pixel';
        $this->view('admin/facebook_pixel', $data);
    }

    public function google_analytics() {
        $adminModel = $this->model('AdminModel');
        $data = [];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (isset($_POST['settings'])) {
                $settings = $_POST['settings'];
                $adminModel->updateSettings($settings);
                \App\Helpers\Cache::clear();
                $data['success'] = 'Google Analytics settings updated successfully';
            }
        }

        $data['settings'] = $adminModel->getSettings();
        $data['current_page'] = 'google_analytics';
        $this->view('admin/google_analytics', $data);
    }

    public function payment_settings() {
        $this->payment_methods();
    }

    public function payment_gateway() {
        $this->payment_methods();
    }

    public function payment_methods() {
        $adminModel = $this->model('AdminModel');
        $data = [];

        // AJAX: Test PipraPay 10 BDT Payment Link Generation
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'test_piprapay') {
            header('Content-Type: application/json');
            $baseUrl = trim($_POST['base_url'] ?? '');
            $apiKey = trim($_POST['api_key'] ?? '');
            $amount = floatval($_POST['amount'] ?? 10);

            if (empty($baseUrl)) {
                $baseUrl = 'http://localhost/pay.nur-lab.com';
            }
            // Strip any trailing /api/checkout/redirect or /api or trailing slashes
            $baseUrl = preg_replace('#/api(/checkout(/redirect)?)?/?$#i', '', rtrim($baseUrl, '/'));

            if (empty($apiKey)) {
                echo json_encode([
                    'status' => 'error',
                    'message' => 'API Key প্রদান করা হয়নি। দয়া করে API Key প্রদান করুন।'
                ]);
                exit;
            }

            $endpoint = rtrim($baseUrl, '/') . '/api/checkout/redirect';
            $absoluteRoot = str_replace('://www.', '://', URLROOT);

            $postData = [
                'full_name'     => 'Admin Test Payment',
                'email_address' => 'admin@nur-lab.com',
                'mobile_number' => '01711111111',
                'amount'        => number_format($amount > 0 ? $amount : 10, 2, '.', ''),
                'currency'      => 'BDT',
                'return_url'    => $absoluteRoot . '/admin/payment_settings?test=success',
                'webhook_url'   => $absoluteRoot . '/admin/payment_settings?test=webhook',
                'metadata'      => [
                    'source' => 'admin_test',
                    'initiated_at' => date('Y-m-d H:i:s')
                ]
            ];

            $ch = curl_init($endpoint);
            curl_setopt_array($ch, [
                CURLOPT_POST           => true,
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_HTTPHEADER     => [
                    'Content-Type: application/json',
                    'Authorization: Bearer ' . $apiKey,
                    'MHS-PIPRAPAY-API-KEY: ' . $apiKey,
                    'X-API-KEY: ' . $apiKey
                ],
                CURLOPT_POSTFIELDS     => json_encode($postData),
                CURLOPT_SSL_VERIFYPEER => false,
                CURLOPT_TIMEOUT        => 15
            ]);

            $response = curl_exec($ch);
            $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            $err = curl_error($ch);
            curl_close($ch);

            if ($err) {
                echo json_encode([
                    'status' => 'error',
                    'message' => 'কানেকশন এরর: ' . $err
                ]);
                exit;
            }

            $result = json_decode($response, true);
            if ($httpCode === 200 && isset($result['pp_url'])) {
                echo json_encode([
                    'status' => 'success',
                    'pp_id' => $result['pp_id'] ?? '',
                    'pp_url' => $result['pp_url'],
                    'message' => '১০ টাকার টেস্ট পেমেন্ট লিঙ্ক সফলভাবে তৈরি হয়েছে!'
                ]);
                exit;
            } else {
                $errMsg = $result['error']['message'] ?? $result['message'] ?? ('HTTP Status ' . $httpCode . ': ' . $response);
                echo json_encode([
                    'status' => 'error',
                    'message' => 'PipraPay এরর: ' . $errMsg
                ]);
                exit;
            }
        }

        // AJAX: Verify PipraPay Payment ID
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'verify_test_piprapay') {
            header('Content-Type: application/json');
            $baseUrl = trim($_POST['base_url'] ?? '');
            $apiKey = trim($_POST['api_key'] ?? '');
            $ppId = trim($_POST['pp_id'] ?? '');

            if (empty($baseUrl)) {
                $baseUrl = 'http://localhost/pay.nur-lab.com';
            }
            $baseUrl = preg_replace('#/api(/verify-payment)?/?$#i', '', rtrim($baseUrl, '/'));

            if (empty($ppId)) {
                echo json_encode(['status' => 'error', 'message' => 'Payment ID (pp_id) প্রদান করুন।']);
                exit;
            }

            $endpoint = rtrim($baseUrl, '/') . '/api/verify-payment';
            $ch = curl_init($endpoint);
            curl_setopt_array($ch, [
                CURLOPT_POST           => true,
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_HTTPHEADER     => [
                    'Content-Type: application/json',
                    'Authorization: Bearer ' . $apiKey,
                    'MHS-PIPRAPAY-API-KEY: ' . $apiKey,
                    'X-API-KEY: ' . $apiKey
                ],
                CURLOPT_POSTFIELDS     => json_encode(['pp_id' => $ppId]),
                CURLOPT_SSL_VERIFYPEER => false,
                CURLOPT_TIMEOUT        => 15
            ]);
            $response = curl_exec($ch);
            $err = curl_error($ch);
            curl_close($ch);

            if ($err) {
                echo json_encode(['status' => 'error', 'message' => 'কানেকশন এরর: ' . $err]);
                exit;
            }

            $result = json_decode($response, true);
            echo json_encode(['status' => 'success', 'data' => $result]);
            exit;
        }

        // Save Settings
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['settings'])) {
            $settings = $_POST['settings'];

            if (!empty($settings['piprapay_base_url'])) {
                $baseUrl = rtrim(trim($settings['piprapay_base_url']), '/');
                // Automatically strip trailing /api, /api/checkout/redirect, etc. so user can enter https://pay.nur-lab.com, https://pay.nur-lab.com/api/, or full URL
                $cleanBaseUrl = preg_replace('#/api(/checkout(/redirect)?)?/?$#i', '', $baseUrl);
                $settings['piprapay_base_url'] = $cleanBaseUrl;
                $settings['piprapay_api_url'] = $cleanBaseUrl . '/api/checkout/redirect';
            }

            $adminModel->updateSettings($settings);
            \App\Helpers\Cache::clear();
            $data['success'] = 'পেমেন্ট মেথড সেটিংস সফলভাবে সংরক্ষণ করা হয়েছে!';
        }

        $data['settings'] = $adminModel->getSettings();
        $data['current_page'] = 'payment_settings';
        $this->view('admin/payment_settings', $data);
    }

    public function social_links() {
        $adminModel = $this->model('AdminModel');
        $social_links = $adminModel->getSocialLinks();

        $this->view('admin/social_links', [
            'social_links' => $social_links,
            'current_page' => 'social_links',
            'settings' => $this->siteSettings
        ]);
    }

    public function add_social_link() {
        $adminModel = $this->model('AdminModel');
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'name' => $_POST['name'],
                'icon' => $_POST['icon'],
                'url' => $_POST['url'],
                'order_index' => $_POST['order_index']
            ];
            if ($adminModel->addSocialLink($data)) {
                header('Location: ' . URLROOT . '/admin/social_links');
                exit;
            }
        }
        $this->view('admin/add_social_link', [
            'current_page' => 'social_links',
            'settings' => $this->siteSettings
        ]);
    }

    public function edit_social_link($id) {
        $adminModel = $this->model('AdminModel');
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'name' => $_POST['name'],
                'icon' => $_POST['icon'],
                'url' => $_POST['url'],
                'order_index' => $_POST['order_index']
            ];
            if ($adminModel->updateSocialLink($id, $data)) {
                header('Location: ' . URLROOT . '/admin/social_links');
                exit;
            }
        }
        $link = $adminModel->getSocialLinkById($id);
        $this->view('admin/edit_social_link', [
            'link' => $link,
            'current_page' => 'social_links',
            'settings' => $this->siteSettings
        ]);
    }

    public function delete_social_link($id) {
        $adminModel = $this->model('AdminModel');
        if ($adminModel->deleteSocialLink($id)) {
            header('Location: ' . URLROOT . '/admin/social_links');
            exit;
        }
    }

    public function hero_section() {
        $adminModel = $this->model('AdminModel');
        $success = null;
        $error = null;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (isset($_POST['settings']) && is_array($_POST['settings'])) {
                foreach ($_POST['settings'] as $key => $val) {
                    $adminModel->updateSetting($key, $val);
                }
                \App\Helpers\Cache::clear();
                $success = 'Hero Section settings updated successfully!';
            }
        }

        $settings = $adminModel->getSettings();
        $this->view('admin/hero_section', [
            'settings' => $settings,
            'success' => $success,
            'error' => $error,
            'current_page' => 'hero_section'
        ]);
    }

    public function slides() {
        header('Location: ' . URLROOT . '/admin/dashboard');
        exit;
    }

    public function add_slide() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'title' => $_POST['title'],
                'subtitle' => $_POST['subtitle'],
                'image' => $_POST['image'],
                'link' => $_POST['link'],
                'btn_text' => $_POST['btn_text'] ?? null,
                'order_index' => $_POST['order_index']
            ];

            $adminModel = $this->model('AdminModel');
            if ($adminModel->addSlide($data)) {
                header('Location: ' . URLROOT . '/admin/slides');
                exit;
            }
        }
        $this->view('admin/add_slide', ['settings' => $this->siteSettings]);
    }

    public function edit_slide($id) {
        $adminModel = $this->model('AdminModel');
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'title' => $_POST['title'],
                'subtitle' => $_POST['subtitle'],
                'image' => $_POST['image'],
                'link' => $_POST['link'],
                'btn_text' => $_POST['btn_text'] ?? null,
                'order_index' => $_POST['order_index']
            ];

            if ($adminModel->updateSlide($id, $data)) {
                header('Location: ' . URLROOT . '/admin/slides');
                exit;
            }
        }

        $slide = $adminModel->getSlideById($id);
        $this->view('admin/edit_slide', [
            'slide' => $slide,
            'settings' => $this->siteSettings
        ]);
    }

    public function delete_slide($id) {
        $adminModel = $this->model('AdminModel');
        if ($adminModel->deleteSlide($id)) {
            header('Location: ' . URLROOT . '/admin/slides');
            exit;
        }
    }

    public function sidebar_slides() {
        $adminModel = $this->model('AdminModel');
        $slides = $adminModel->getSidebarSlides();
        $this->view('admin/sidebar_slides', [
            'title' => 'Sidebar Slider (1:1) Management',
            'slides' => $slides,
            'current_page' => 'sidebar_slides',
            'settings' => $this->siteSettings
        ]);
    }

    public function add_sidebar_slide() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'image' => $_POST['image'],
                'link' => $_POST['link'],
                'order_index' => $_POST['order_index']
            ];

            $adminModel = $this->model('AdminModel');
            if ($adminModel->addSidebarSlide($data)) {
                \App\Helpers\Cache::clear();
                header('Location: ' . URLROOT . '/admin/sidebar_slides');
                exit;
            }
        }
        $this->view('admin/add_sidebar_slide', [
            'title' => 'Add Sidebar Slide',
            'current_page' => 'sidebar_slides',
            'settings' => $this->siteSettings
        ]);
    }

    public function edit_sidebar_slide($id) {
        $adminModel = $this->model('AdminModel');
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'image' => $_POST['image'],
                'link' => $_POST['link'],
                'order_index' => $_POST['order_index']
            ];

            if ($adminModel->updateSidebarSlide($id, $data)) {
                \App\Helpers\Cache::clear();
                header('Location: ' . URLROOT . '/admin/sidebar_slides');
                exit;
            }
        }

        $slide = $adminModel->getSidebarSlideById($id);
        $this->view('admin/edit_sidebar_slide', [
            'title' => 'Edit Sidebar Slide',
            'slide' => $slide,
            'current_page' => 'sidebar_slides',
            'settings' => $this->siteSettings
        ]);
    }

    public function delete_sidebar_slide($id) {
        $adminModel = $this->model('AdminModel');
        if ($adminModel->deleteSidebarSlide($id)) {
            \App\Helpers\Cache::clear();
            header('Location: ' . URLROOT . '/admin/sidebar_slides');
            exit;
        }
    }

    public function users() {
        $adminModel = $this->model('AdminModel');
        $users = $adminModel->getUsers();
        $this->view('admin/users', [
            'users' => $users,
            'current_page' => 'users',
            'settings' => $this->siteSettings
        ]);
    }

    public function permissions($id = null) {
        $adminModel = $this->model('AdminModel');

        if ($_SERVER['REQUEST_METHOD'] === 'POST' && $id) {
            $data = [
                'id' => $id,
                'username' => $_POST['username'], // Keep existing username
                'role' => $_POST['role'],
                'permissions' => $_POST['permissions'] ?? []
            ];
            if ($adminModel->updateUser($data)) {
                header('Location: ' . URLROOT . '/admin/permissions');
                exit;
            }
        }

        if ($id) {
            $user = $adminModel->getUserById($id);
            $this->view('admin/manage_permissions', [
                'user' => $user,
                'current_page' => 'permissions',
                'settings' => $this->siteSettings
            ]);
        } else {
            $users = $adminModel->getUsers();
            $this->view('admin/permissions', [
                'users' => $users,
                'current_page' => 'permissions',
                'settings' => $this->siteSettings
            ]);
        }
    }

    public function add_user() {
        $adminModel = $this->model('AdminModel');

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'username' => $_POST['username'],
                'email' => $_POST['email'] ?? '',
                'password' => password_hash($_POST['password'], PASSWORD_DEFAULT),
                'role' => $_POST['role']
            ];

            if ($adminModel->addUser($data)) {
                header('Location: ' . URLROOT . '/admin/users');
                exit;
            }
        }

        $this->view('admin/add_user', [
            'current_page' => 'users',
            'settings' => $this->siteSettings
        ]);
    }

    public function edit_user($id) {
        $adminModel = $this->model('AdminModel');
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'id' => $id,
                'username' => $_POST['username'],
                'email' => $_POST['email'] ?? '',
                'password' => !empty($_POST['password']) ? password_hash($_POST['password'], PASSWORD_DEFAULT) : null
            ];
            if ($adminModel->updateUser($data)) {
                header('Location: ' . URLROOT . '/admin/users');
                exit;
            }
        }
        $user = $adminModel->getUserById($id);
        $this->view('admin/edit_user', [
            'user' => $user,
            'current_page' => 'users',
            'settings' => $this->siteSettings
        ]);
    }

    // ==============================================================
    // Author submitted posts (verification workflow)
    // ==============================================================

    public function author_posts() {
        // Make sure author-post tables/columns exist (helper may not be present yet)
        if (file_exists(APPPATH . 'Helpers/AuthorRequestHelper.php')) {
            try {
                require_once APPPATH . 'Helpers/AuthorRequestHelper.php';
                if (class_exists('\App\Helpers\AuthorRequestHelper')) {
                    \App\Helpers\AuthorRequestHelper::ensureTables();
                }
            } catch (\Throwable $e) {
                // Helper not available / failed: continue with an empty listing
            }
        }

        $posts  = [];
        $counts = ['pending' => 0, 'published' => 0, 'rejected' => 0, 'total' => 0];

        try {
            $db = \Config\Database::pdoConnect();
            $stmt = $db->query("SELECT p.id, p.category_id, p.title, p.slug, p.status, p.created_at, p.featured_image, p.excerpt, c2.name AS cat_name, u.name AS author_username
                FROM posts p
                LEFT JOIN categories c2 ON p.category_id = c2.id
                LEFT JOIN customer_users u ON u.id = p.author_user_id
                WHERE p.author_user_id IS NOT NULL AND p.status <> 'draft'
                ORDER BY FIELD(p.status, 'pending', 'published', 'rejected'), p.created_at DESC");
            $posts = $stmt ? ($stmt->fetchAll(\PDO::FETCH_ASSOC) ?: []) : [];

            $countStmt = $db->query("SELECT status, COUNT(*) AS cnt FROM posts WHERE author_user_id IS NOT NULL AND status <> 'draft' GROUP BY status");
            if ($countStmt) {
                foreach (($countStmt->fetchAll(\PDO::FETCH_ASSOC) ?: []) as $row) {
                    $statusKey = (string)($row['status'] ?? '');
                    $statusCnt = (int)($row['cnt'] ?? 0);
                    if (array_key_exists($statusKey, $counts)) {
                        $counts[$statusKey] = $statusCnt;
                    }
                    $counts['total'] += $statusCnt;
                }
            }
        } catch (\Throwable $e) {
            $posts  = [];
        }

        $this->view('admin/author_posts', [
            'posts'        => $posts,
            'counts'       => $counts,
            'settings'     => $this->siteSettings,
            'current_page' => 'author_posts',
        ]);
    }

    public function approve_author_post($id = null) {
        $id = (int)$id;
        if ($id > 0) {
            try {
                $db = \Config\Database::pdoConnect();
                $stmt = $db->prepare("UPDATE posts SET status = 'published', updated_at = NOW() WHERE id = :id AND author_user_id IS NOT NULL");
                $stmt->execute([':id' => $id]);
            } catch (\Throwable $e) {
                error_log('approve_author_post error: ' . $e->getMessage());
            }
            $_SESSION['author_post_msg'] = 'লেখাটি অনুমোদিত ও প্রকাশিত হয়েছে।';
        }
        header('Location: ' . base_url('admin/author_posts'));
        exit;
    }

    public function reject_author_post($id = null) {
        $id = (int)$id;
        if ($id > 0) {
            try {
                $db = \Config\Database::pdoConnect();
                $stmt = $db->prepare("UPDATE posts SET status = 'rejected', updated_at = NOW() WHERE id = :id AND author_user_id IS NOT NULL");
                $stmt->execute([':id' => $id]);
            } catch (\Throwable $e) {
                error_log('reject_author_post error: ' . $e->getMessage());
            }
            $_SESSION['author_post_msg'] = 'লেখাটি বাতিল করা হয়েছে।';
        }
        header('Location: ' . base_url('admin/author_posts'));
        exit;
    }

    public function site_users() {
        $users = $this->adminModel->getCustomers();
        $this->view('admin/site_users', [
            'title' => 'Registered Users',
            'customers' => $users,
            'current_page' => 'site_users',
            'settings' => $this->siteSettings
        ]);
    }

    public function customers() {
        $this->site_users();
    }

    public function add_site_user() {
        require_once APPPATH . 'Helpers/UserSyncHelper.php';
        \App\Helpers\UserSyncHelper::ensureTables();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $client_ip = $_SERVER['HTTP_CLIENT_IP'] ?? $_SERVER['HTTP_X_FORWARDED_FOR'] ?? $_SERVER['REMOTE_ADDR'] ?? null;
            if ($client_ip && strpos($client_ip, ',') !== false) {
                $client_ip = trim(explode(',', $client_ip)[0]);
            }

            $name  = trim((string)($_POST['name'] ?? ''));
            $phone = trim((string)($_POST['phone'] ?? ''));
            $email = trim((string)($_POST['email'] ?? ''));
            $pass  = (string)($_POST['password'] ?? '');

            $data = [
                'name' => $name,
                'phone' => $phone,
                'email' => $email !== '' ? $email : null,
                'password' => password_hash($pass, PASSWORD_DEFAULT),
                'ip_address' => $client_ip
            ];
            
            $db = \Config\Database::pdoConnect();
            $stmt = $db->prepare("INSERT INTO customer_users (name, phone, email, password, ip_address) VALUES (:name, :phone, :email, :password, :ip_address)");
            try {
                $stmt->execute($data);
                header('Location: ' . URLROOT . '/admin/site_users');
                exit;
            } catch (\PDOException $e) {
                $_SESSION['admin_user_error'] = 'এই মোবাইল বা ইমেইল ইতিমধ্যে ব্যবহৃত হচ্ছে!';
            }
        }
        $this->view('admin/add_site_user', [
            'current_page' => 'site_users',
            'settings' => $this->siteSettings
        ]);
    }

    public function add_customer() {
        $this->add_site_user();
    }

    public function edit_site_user($id) {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'id' => $id,
                'name' => $_POST['name'],
                'phone' => $_POST['phone'],
                'email' => !empty($_POST['email']) ? $_POST['email'] : null,
                'password' => !empty($_POST['password']) ? password_hash($_POST['password'], PASSWORD_DEFAULT) : null,
                'is_banned' => isset($_POST['is_banned']) ? intval($_POST['is_banned']) : 0
            ];
            if ($this->adminModel->updateCustomer($data)) {
                header('Location: ' . URLROOT . '/admin/site_users');
                exit;
            }
        }
        $customer = $this->adminModel->getCustomerById($id);
        $this->view('admin/edit_site_user', [
            'customer' => $customer,
            'current_page' => 'site_users',
            'settings' => $this->siteSettings
        ]);
    }

    public function edit_customer($id) {
        $this->edit_site_user($id);
    }

    public function delete_site_user($id) {
        if ($this->adminModel->deleteCustomer($id)) {
            header('Location: ' . URLROOT . '/admin/site_users');
            exit;
        }
    }

    public function delete_customer($id) {
        $this->delete_site_user($id);
    }

    public function ban_site_user($id) {
        if ($this->adminModel->banCustomer($id)) {
            header('Location: ' . URLROOT . '/admin/site_users');
            exit;
        }
    }

    public function ban_customer($id) {
        $this->ban_site_user($id);
    }

    public function unban_site_user($id) {
        if ($this->adminModel->unbanCustomer($id)) {
            header('Location: ' . URLROOT . '/admin/site_users');
            exit;
        }
    }

    public function unban_customer($id) {
        $this->unban_site_user($id);
    }

    public function edit_post($id) {
        $adminModel = $this->model('AdminModel');
        $postModel = $this->model('PostModel');

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $slug = !empty($_POST['slug']) ? $_POST['slug'] : ($_POST['title'] ?? '');
            $data = [
                'id' => $id,
                'title' => $_POST['title'] ?? '',
                'category_ids' => $_POST['category_ids'] ?? [],
                'author_ids' => $_POST['author_ids'] ?? [],
                'content' => !empty($_POST['content']) ? preg_replace('/<\/blockquote>\s*<blockquote[^>]*>/i', '<br>', $_POST['content']) : '',
                'excerpt' => $_POST['excerpt'] ?? '',
                'featured_image' => $_POST['featured_image'] ?? '',
                'slug' => trim(preg_replace('~[^\p{L}\p{N}\p{M}]+~u', '-', mb_strtolower($slug, 'UTF-8')), '-'),
                'fake_views' => !empty($_POST['fake_views']) ? intval($_POST['fake_views']) : 0,
                'status' => $_POST['status'] ?? 'published',
                'created_at' => !empty($_POST['created_at']) ? date('Y-m-d H:i:s', strtotime($_POST['created_at'])) : date('Y-m-d H:i:s'),
                'views' => !empty($_POST['views']) ? intval($_POST['views']) : 0,
                'seo_title' => !empty($_POST['seo_title']) ? trim($_POST['seo_title']) : null,
                'seo_description' => !empty($_POST['seo_description']) ? trim($_POST['seo_description']) : null,
                'seo_keywords' => !empty($_POST['seo_keywords']) ? trim($_POST['seo_keywords']) : null,
                'schema_data' => !empty($_POST['schema_data']) ? $_POST['schema_data'] : null
            ];

            if ($adminModel->updatePost($data)) {
                $page = isset($_GET['page']) ? intval($_GET['page']) : 1;
                header('Location: ' . URLROOT . '/admin/edit_post/' . $id . '?page=' . $page . '&msg=success');
                exit;
            }
        }

        $post = $postModel->getPostById($id);
        if (!$post) {
            $page = isset($_GET['page']) ? intval($_GET['page']) : 1;
            header('Location: ' . URLROOT . '/admin/posts?page=' . $page . '&error=not_found');
            exit;
        }
        $categories = $adminModel->getCategories();
        $authors = $adminModel->getAuthors();
        $post_category_ids = $adminModel->getPostCategoryIds($id);
        $post_author_ids = $adminModel->getPostAuthorIds($id);
        
        $this->view('admin/edit_post', [
            'current_page' => 'edit_post',
            'post' => $post,
            'categories' => $categories,
            'authors' => $authors,
            'post_category_ids' => $post_category_ids,
            'post_author_ids' => $post_author_ids,
            'settings' => $this->siteSettings
        ]);
    }

    public function delete_post($id) {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . URLROOT . '/admin/posts');
            exit;
        }

        $adminModel = $this->model('AdminModel');
        $ids = explode(',', $id);
        foreach ($ids as $singleId) {
            $singleId = trim($singleId);
            if (is_numeric($singleId)) {
                $adminModel->deletePost($singleId);
            }
        }

        $redirectUrl = !empty($_POST['redirect_url']) ? $_POST['redirect_url'] : URLROOT . '/admin/posts';
        if (strpos($redirectUrl, URLROOT) !== 0 && strpos($redirectUrl, '/') !== 0) {
            $redirectUrl = URLROOT . '/admin/posts';
        }

        header('Location: ' . $redirectUrl);
        exit;
    }

    public function toggle_post_status() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            header('Content-Type: application/json; charset=utf-8');
            echo json_encode(['success' => false, 'message' => 'Method not allowed']);
            exit;
        }

        header('Content-Type: application/json; charset=utf-8');

        $input = json_decode(file_get_contents('php://input'), true);
        $id = $input['id'] ?? $_POST['id'] ?? null;
        $targetStatus = $input['status'] ?? $_POST['status'] ?? null;

        if (!$id) {
            echo json_encode(['success' => false, 'message' => 'Post ID is required']);
            exit;
        }

        $postModel = $this->model('PostModel');
        $post = $postModel->getPostById((int)$id);
        if (!$post) {
            echo json_encode(['success' => false, 'message' => 'Post not found']);
            exit;
        }

        if (!$targetStatus) {
            $currentStatus = strtolower($post['status'] ?? 'published');
            $newStatus = ($currentStatus === 'published') ? 'draft' : 'published';
        } else {
            $newStatus = ($targetStatus === 'published') ? 'published' : 'draft';
        }

        $adminModel = $this->model('AdminModel');
        if ($adminModel->updatePostStatus($id, $newStatus)) {
            echo json_encode([
                'success' => true,
                'id' => (int)$id,
                'status' => $newStatus,
                'is_published' => ($newStatus === 'published'),
                'status_label' => ($newStatus === 'published') ? 'Published' : 'Unpublished',
                'message' => ($newStatus === 'published')
                    ? 'আর্টিকেলটি সবার জন্য দৃশ্যমান করা হয়েছে (Published)'
                    : 'আর্টিকেলটি আনপাবলিশ করা হয়েছে (শুধুমাত্র লিঙ্ক দিয়ে দেখা যাবে)'
            ], JSON_UNESCAPED_UNICODE);
            exit;
        }

        echo json_encode(['success' => false, 'message' => 'Failed to update post status']);
        exit;
    }

    public function bulk_post_status() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . URLROOT . '/admin/posts');
            exit;
        }

        $status = $_POST['status'] ?? '';
        $ids = $_POST['ids'] ?? '';
        if (in_array($status, ['published', 'draft']) && !empty($ids)) {
            $idArray = explode(',', $ids);
            $adminModel = $this->model('AdminModel');
            $adminModel->bulkUpdatePostStatus($idArray, $status);
        }

        $redirectUrl = !empty($_POST['redirect_url']) ? $_POST['redirect_url'] : URLROOT . '/admin/posts';
        header('Location: ' . $redirectUrl);
        exit;
    }

    public function team() {
        $adminModel = $this->model('AdminModel');
        $members = $adminModel->getTeamMembers();
        $this->view('admin/team', [
            'members' => $members,
            'current_page' => 'team',
            'settings' => $this->siteSettings
        ]);
    }

    public function add_team_member() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $adminModel = $this->model('AdminModel');
            $data = [
                'name' => $_POST['name'],
                'designation' => $_POST['designation'],
                'image' => $_POST['image'],
                'facebook_link' => $_POST['facebook_link'] ?? null,
                'twitter_link' => $_POST['twitter_link'] ?? null,
                'linkedin_link' => $_POST['linkedin_link'] ?? null,
                'order_index' => $_POST['order_index'] ?? 0
            ];
            if ($adminModel->addTeamMember($data)) {
                \App\Helpers\Cache::clear();
                header('Location: ' . URLROOT . '/admin/team');
                exit;
            }
        }
        $this->view('admin/add_team_member', ['settings' => $this->siteSettings]);
    }

    public function edit_team_member($id) {
        $adminModel = $this->model('AdminModel');
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'name' => $_POST['name'],
                'designation' => $_POST['designation'],
                'image' => $_POST['image'],
                'facebook_link' => $_POST['facebook_link'] ?? null,
                'twitter_link' => $_POST['twitter_link'] ?? null,
                'linkedin_link' => $_POST['linkedin_link'] ?? null,
                'order_index' => $_POST['order_index'] ?? 0
            ];
            if ($adminModel->updateTeamMember($id, $data)) {
                \App\Helpers\Cache::clear();
                header('Location: ' . URLROOT . '/admin/team');
                exit;
            }
        }
        $member = $adminModel->getTeamMemberById($id);
        $this->view('admin/edit_team_member', [
            'member' => $member,
            'settings' => $this->siteSettings
        ]);
    }

    public function delete_team_member($id) {
        $adminModel = $this->model('AdminModel');
        if ($adminModel->deleteTeamMember($id)) {
            \App\Helpers\Cache::clear();
            header('Location: ' . URLROOT . '/admin/team');
            exit;
        }
    }

    public function scopes() {
        $adminModel = $this->model('AdminModel');
        $scopes = $adminModel->getScopes();
        $this->view('admin/scopes', [
            'scopes' => $scopes,
            'current_page' => 'scopes',
            'settings' => $this->siteSettings
        ]);
    }

    public function add_scope() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $adminModel = $this->model('AdminModel');
            $data = [
                'title' => $_POST['title'],
                'icon' => $_POST['icon'],
                'description' => $_POST['description'],
                'order_index' => $_POST['order_index']
            ];
            if ($adminModel->addScope($data)) {
                header('Location: ' . URLROOT . '/admin/scopes');
                exit;
            }
        }
        $this->view('admin/add_scope', ['settings' => $this->siteSettings]);
    }

    public function edit_scope($id) {
        $adminModel = $this->model('AdminModel');
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'title' => $_POST['title'],
                'icon' => $_POST['icon'],
                'description' => $_POST['description'],
                'order_index' => $_POST['order_index']
            ];
            if ($adminModel->updateScope($id, $data)) {
                header('Location: ' . URLROOT . '/admin/scopes');
                exit;
            }
        }
        $scope = $adminModel->getScopeById($id);
        $this->view('admin/edit_scope', [
            'scope' => $scope,
            'settings' => $this->siteSettings
        ]);
    }

    public function delete_scope($id) {
        $adminModel = $this->model('AdminModel');
        if ($adminModel->deleteScope($id)) {
            header('Location: ' . URLROOT . '/admin/scopes');
            exit;
        }
    }

    public function join_cards() {
        header('Location: ' . URLROOT . '/admin');
        exit;
    }

    public function add_join_card() {
        header('Location: ' . URLROOT . '/admin');
        exit;
    }

    public function edit_join_card($id = null) {
        header('Location: ' . URLROOT . '/admin');
        exit;
    }

    public function delete_join_card($id = null) {
        header('Location: ' . URLROOT . '/admin');
        exit;
    }

    public function about_sections() {
        $adminModel = $this->model('AdminModel');
        $about_sections = $adminModel->getAboutSections();
        $this->view('admin/about_sections', [
            'about_sections' => $about_sections,
            'current_page' => 'about_sections',
            'settings' => $this->siteSettings
        ]);
    }

    public function add_about_section() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $adminModel = $this->model('AdminModel');
            $data = [
                'image' => $_POST['image'],
                'subtitle' => $_POST['subtitle'],
                'title' => $_POST['title'],
                'highlight_title' => $_POST['highlight_title'],
                'description' => $_POST['description'],
                'order_index' => $_POST['order_index']
            ];
            if ($adminModel->addAboutSection($data)) {
                header('Location: ' . URLROOT . '/admin/about_sections');
                exit;
            }
        }
        $this->view('admin/add_about_section', ['settings' => $this->siteSettings]);
    }

    public function edit_about_section($id) {
        $adminModel = $this->model('AdminModel');
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'image' => $_POST['image'],
                'subtitle' => $_POST['subtitle'],
                'title' => $_POST['title'],
                'highlight_title' => $_POST['highlight_title'],
                'description' => $_POST['description'],
                'order_index' => $_POST['order_index']
            ];
            if ($adminModel->updateAboutSection($id, $data)) {
                header('Location: ' . URLROOT . '/admin/about_sections');
                exit;
            }
        }
        $about = $adminModel->getAboutSectionById($id);
        $this->view('admin/edit_about_section', [
            'about' => $about,
            'settings' => $this->siteSettings
        ]);
    }

    public function delete_about_section($id) {
        $adminModel = $this->model('AdminModel');
        if ($adminModel->deleteAboutSection($id)) {
            header('Location: ' . URLROOT . '/admin/about_sections');
            exit;
        }
    }

    public function reviews() {
        $adminModel = $this->model('AdminModel');
        $reviews = $adminModel->getReviews();
        $this->view('admin/reviews', [
            'reviews' => $reviews,
            'current_page' => 'reviews',
            'settings' => $this->siteSettings
        ]);
    }

    public function add_review() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $adminModel = $this->model('AdminModel');
            $data = [
                'name' => $_POST['name'],
                'designation' => $_POST['designation'],
                'image' => $_POST['image'],
                'rating' => $_POST['rating'],
                'review_text' => $_POST['review_text'],
                'order_index' => $_POST['order_index']
            ];
            if ($adminModel->addReview($data)) {
                header('Location: ' . URLROOT . '/admin/reviews');
                exit;
            }
        }
        $this->view('admin/add_review', ['settings' => $this->siteSettings]);
    }

    public function edit_review($id) {
        $adminModel = $this->model('AdminModel');
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'name' => $_POST['name'],
                'designation' => $_POST['designation'],
                'image' => $_POST['image'],
                'rating' => $_POST['rating'],
                'review_text' => $_POST['review_text'],
                'order_index' => $_POST['order_index']
            ];
            if ($adminModel->updateReview($id, $data)) {
                header('Location: ' . URLROOT . '/admin/reviews');
                exit;
            }
        }
        $review = $adminModel->getReviewById($id);
        $this->view('admin/edit_review', [
            'review' => $review,
            'settings' => $this->siteSettings
        ]);
    }

    public function delete_review($id) {
        $adminModel = $this->model('AdminModel');
        if ($adminModel->deleteReview($id)) {
            header('Location: ' . URLROOT . '/admin/reviews');
            exit;
        }
    }

    public function menus() {
        $adminModel = $this->model('AdminModel');
        $menus = $adminModel->getMenus();
        $menu = !empty($menus) ? $menus[0] : null;
        $post_categories = $adminModel->getCategories();
        $this->view('admin/menus', [
            'menus' => $menus,
            'menu' => $menu,
            'post_categories' => $post_categories,
            'current_page' => 'menus',
            'settings' => $this->siteSettings
        ]);
    }

    public function blog_manager() {
        header('Location: ' . base_url('admin'));
        exit;
    }

    public function add_menu() {
        $adminModel = $this->model('AdminModel');
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $type = $_POST['menu_type'] ?? 'custom';
            $cats = [];
            if ($type === 'post_mega') {
                $cats = $_POST['post_cats'] ?? [];
            }
            $data = [
                'title' => trim($_POST['title']),
                'url' => trim($_POST['url']),
                'order_index' => (int)($_POST['order_index'] ?? 1),
                'parent_id' => !empty($_POST['parent_id']) ? (int)$_POST['parent_id'] : null,
                'icon' => !empty($_POST['icon']) ? trim($_POST['icon']) : null,
                'menu_type' => $type,
                'category_source' => !empty($cats) ? json_encode(array_values(array_map('intval', $cats))) : null
            ];
            if ($adminModel->addMenu($data)) {
                if (class_exists('\\App\\Helpers\\Cache')) {
                    \App\Helpers\Cache::clear();
                }
                header('Location: ' . URLROOT . '/admin/menus?msg=created');
                exit;
            }
        }
        $menus = $adminModel->getMenus();
        $post_categories = $adminModel->getCategories();
        $this->view('admin/add_menu', [
            'menus' => $menus,
            'post_categories' => $post_categories,
            'current_page' => 'menus',
            'settings' => $this->siteSettings
        ]);
    }

    public function edit_menu($id) {
        $adminModel = $this->model('AdminModel');
        $menu = $adminModel->getMenuById($id);
        if (!$menu) {
            header('Location: ' . URLROOT . '/admin/menus');
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $type = $_POST['menu_type'] ?? ($menu['menu_type'] ?? 'custom');
            $cats = $_POST['post_cats'] ?? [];
            $data = [
                'title' => !empty(trim($_POST['title'] ?? '')) ? trim($_POST['title']) : $menu['title'],
                'url' => !empty(trim($_POST['url'] ?? '')) ? trim($_POST['url']) : ($menu['url'] ?: '#'),
                'order_index' => (int)($_POST['order_index'] ?? 1),
                'parent_id' => !empty($_POST['parent_id']) ? (int)$_POST['parent_id'] : null,
                'icon' => !empty(trim($_POST['icon'] ?? '')) ? trim($_POST['icon']) : null,
                'menu_type' => $type,
                'category_source' => ($type === 'post_mega' && !empty($cats)) ? json_encode(array_values(array_map('intval', $cats))) : null
            ];
            if ($adminModel->updateMenu($id, $data)) {
                if (class_exists('\\App\\Helpers\\Cache')) {
                    \App\Helpers\Cache::clear();
                }
                header('Location: ' . URLROOT . '/admin/menus?msg=updated');
                exit;
            }
        }

        $menus = $adminModel->getMenus();
        $post_categories = $adminModel->getCategories();
        $this->view('admin/edit_menu', [
            'menu' => $menu,
            'menus' => $menus,
            'post_categories' => $post_categories,
            'current_page' => 'menus',
            'settings' => $this->siteSettings
        ]);
    }

    public function delete_menu($id) {
        $adminModel = $this->model('AdminModel');
        $menu = $adminModel->getMenuById($id);
        if ($menu && (trim($menu['title']) === 'সবগুলো নিবন্ধ' || ($menu['menu_type'] ?? '') === 'post_mega')) {
            header('Location: ' . URLROOT . '/admin/menus?msg=protected');
            exit;
        }
        if ($adminModel->deleteMenu($id)) {
            if (class_exists('\\App\\Helpers\\Cache')) {
                \App\Helpers\Cache::clear();
            }
            header('Location: ' . URLROOT . '/admin/menus?msg=deleted');
            exit;
        }
        header('Location: ' . URLROOT . '/admin/menus');
        exit;
    }

    public function reorder_categories() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $json = file_get_contents('php://input');
            $data = json_decode($json, true);
            $ids = $data['ids'] ?? [];
            if (!empty($ids) && is_array($ids)) {
                $adminModel = $this->model('AdminModel');
                $adminModel->updateCategoriesOrder($ids);
                echo json_encode(['status' => 'success']);
                exit;
            }
        }
        echo json_encode(['status' => 'error']);
        exit;
    }

    public function move_folder() {
        $adminModel = $this->model('AdminModel');
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = (int)$_POST['id'];
            $parent_id = isset($_POST['new_parent_id']) && $_POST['new_parent_id'] !== '' ? (int)$_POST['new_parent_id'] : null;
            
            // Check safety to prevent cyclic dependency
            $category = $adminModel->getCategoryById($id);
            if ($category) {
                $allCategories = $adminModel->getCategories();
                $forbiddenIds = [$id];
                $toCheck = [$id];
                while (!empty($toCheck)) {
                    $next = array_pop($toCheck);
                    foreach ($allCategories as $cat) {
                        if ($cat['parent_id'] == $next) {
                            $forbiddenIds[] = $cat['id'];
                            $toCheck[] = $cat['id'];
                        }
                    }
                }
                
                if (!in_array($parent_id, $forbiddenIds)) {
                    $adminModel->updateCategoryParent($id, $parent_id);
                }
            }
            
            $redirectUrl = URLROOT . '/admin/posts' . ($parent_id !== null ? '?category_id=' . $parent_id : '');
            header('Location: ' . $redirectUrl);
            exit;
        }
    }

    public function move_and_reorder_category() {
        header('Content-Type: application/json; charset=utf-8');
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $json = file_get_contents('php://input');
            $data = json_decode($json, true);
            $id = isset($data['id']) ? (int)$data['id'] : null;
            $parent_id = isset($data['parent_id']) && $data['parent_id'] !== '' ? (int)$data['parent_id'] : null;
            $sibling_ids = $data['sibling_ids'] ?? [];

            $adminModel = $this->model('AdminModel');
            if ($id !== null) {
                $category = $adminModel->getCategoryById($id);
                if ($category) {
                    $allCategories = $adminModel->getCategories();
                    $forbiddenIds = [$id];
                    $toCheck = [$id];
                    while (!empty($toCheck)) {
                        $next = array_pop($toCheck);
                        foreach ($allCategories as $cat) {
                            if ($cat['parent_id'] == $next) {
                                $forbiddenIds[] = $cat['id'];
                                $toCheck[] = $cat['id'];
                            }
                        }
                    }
                    
                    if (!in_array($parent_id, $forbiddenIds)) {
                        $adminModel->updateCategoryParent($id, $parent_id);
                    } else {
                        echo json_encode(['status' => 'error', 'message' => 'Cyclic hierarchy not allowed']);
                        exit;
                    }
                }
            }

            if (!empty($sibling_ids) && is_array($sibling_ids)) {
                $adminModel->updateCategoriesOrder($sibling_ids);
            }

            echo json_encode([
                'status' => 'success',
                'success' => true,
                'message' => 'ফোল্ডার স্থানান্তরিত এবং পোস্টসমূহ সফলভাবে সিঙ্ক হয়েছে!'
            ], JSON_UNESCAPED_UNICODE);
            exit;
        }
        echo json_encode(['status' => 'error', 'success' => false, 'message' => 'Invalid request']);
        exit;
    }

    public function reorder_menus() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $json = file_get_contents('php://input');
            $data = json_decode($json, true);
            $ids = $data['ids'] ?? [];
            if (!empty($ids) && is_array($ids)) {
                $adminModel = $this->model('AdminModel');
                $adminModel->updateMenusOrder($ids);
                echo json_encode(['status' => 'success']);
                exit;
            }
        }
        echo json_encode(['status' => 'error']);
        exit;
    }

    public function create_menu_from_category($id) {
        $adminModel = $this->model('AdminModel');
        $category = $adminModel->getCategoryById($id);
        if (!$category) {
            header('Location: ' . URLROOT . '/admin/categories');
            exit;
        }
        // Check if a menu with the same URL already exists
        $all_menus = $adminModel->getMenus();
        $cat_url = '/' . $category['slug'];
        foreach ($all_menus as $m) {
            if (rtrim($m['url'], '/') === rtrim($cat_url, '/')) {
                // Menu already exists - redirect to menus list
                header('Location: ' . URLROOT . '/admin/menus?msg=already_exists');
                exit;
            }
        }
        // Get order_index for new menu (append to end)
        $top_menus = array_filter($all_menus, function($m) { return empty($m['parent_id']); });
        $max_order = count($top_menus) > 0 ? max(array_column(array_values($top_menus), 'order_index')) : 0;
        
        $data = [
            'title' => $category['name'],
            'url'   => $cat_url,
            'order_index' => $max_order + 1,
            'parent_id'   => null,
            'icon'   => null,
            'menu_type' => 'custom',
            'category_source' => null
        ];
        $adminModel->addMenu($data);
        header('Location: ' . URLROOT . '/admin/menus?msg=created');
        exit;
    }

    public function sub_menus() {
        $adminModel = $this->model('AdminModel');
        $menus = $adminModel->getSubMenus();
        $this->view('admin/sub_menus', [
            'menus' => $menus,
            'current_page' => 'sub_menus',
            'settings' => $this->siteSettings
        ]);
    }

    public function add_sub_menu() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $adminModel = $this->model('AdminModel');
            $data = [
                'title' => $_POST['title'],
                'url' => $_POST['url'],
                'order_index' => $_POST['order_index']
            ];
            if ($adminModel->addSubMenu($data)) {
                header('Location: ' . URLROOT . '/admin/sub_menus');
                exit;
            }
        }
        $this->view('admin/add_sub_menu', [
            'current_page' => 'sub_menus',
            'settings' => $this->siteSettings
        ]);
    }

    public function edit_sub_menu($id) {
        $adminModel = $this->model('AdminModel');
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'title' => $_POST['title'],
                'url' => $_POST['url'],
                'order_index' => $_POST['order_index']
            ];
            if ($adminModel->updateSubMenu($id, $data)) {
                header('Location: ' . URLROOT . '/admin/sub_menus');
                exit;
            }
        }
        $menu = $adminModel->getSubMenuById($id);
        $this->view('admin/edit_sub_menu', [
            'menu' => $menu,
            'current_page' => 'sub_menus',
            'settings' => $this->siteSettings
        ]);
    }

    public function delete_sub_menu($id) {
        $adminModel = $this->model('AdminModel');
        if ($adminModel->deleteSubMenu($id)) {
            header('Location: ' . URLROOT . '/admin/sub_menus');
            exit;
        }
    }

    // ==========================================
    // Records Section (Formerly Open Database)
    // ==========================================
    private function ensureRecordsTableExists($db) {
        // 1. Persons Table
        $db->exec("
            CREATE TABLE IF NOT EXISTS `records_persons` (
                `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
                `name` VARCHAR(255) NOT NULL,
                `alias` VARCHAR(255) NULL,
                `nid_passport` VARCHAR(100) NULL,
                `gender` VARCHAR(50) DEFAULT 'Male',
                `age` INT NULL,
                `height_cm` INT NULL,
                `phone` VARCHAR(100) NULL,
                `social_media` VARCHAR(500) NULL,
                `address` TEXT NULL,
                `is_most_wanted` TINYINT(1) DEFAULT 0,
                `is_public` TINYINT(1) NOT NULL DEFAULT 1,
                `photo` VARCHAR(1000) NULL,
                `created_at` DATETIME NULL,
                `updated_at` DATETIME NULL
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
        ");

        // 2. Records Table (with person_id)
        try {
            $db->query("SELECT is_public FROM `records_persons` LIMIT 1");
        } catch (\Throwable $e) {
            try {
                $db->exec("ALTER TABLE `records_persons` ADD COLUMN `is_public` TINYINT(1) NOT NULL DEFAULT 1 AFTER `is_most_wanted`");
            } catch (\Throwable $e2) {}
        }
        $db->exec("
            CREATE TABLE IF NOT EXISTS `records` (
                `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
                `person_id` INT UNSIGNED NULL,
                `name` VARCHAR(255) NOT NULL,
                `alias` VARCHAR(255) NULL,
                `nid_passport` VARCHAR(100) NULL,
                `gender` VARCHAR(50) NULL,
                `age` INT NULL,
                `height_cm` INT NULL,
                `phone` VARCHAR(100) NULL,
                `social_media` VARCHAR(500) NULL,
                `address` TEXT NULL,
                `crime_type` TEXT NULL,
                `status` VARCHAR(50) DEFAULT 'Active',
                `is_most_wanted` TINYINT(1) DEFAULT 0,
                `is_public` TINYINT(1) NOT NULL DEFAULT 1,
                `photo` VARCHAR(1000) NULL,
                `gallery` LONGTEXT NULL,
                `videos` LONGTEXT NULL,
                `video_url` VARCHAR(500) NULL,
                `documents` LONGTEXT NULL,
                `description` LONGTEXT NULL,
                `created_at` DATETIME NULL,
                `updated_at` DATETIME NULL
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
        ");

        // Ensure person_id column exists if table was created previously
        try {
            $cols = $db->query("SHOW COLUMNS FROM `records` LIKE 'person_id'")->fetchAll();
            if (empty($cols)) {
                $db->exec("ALTER TABLE `records` ADD COLUMN `person_id` INT UNSIGNED NULL AFTER `id`");
            }
        } catch (\Exception $e) {}
    }

    public function records() {
        $db = \Config\Database::pdoConnect();
        $this->ensureRecordsTableExists($db);

        // Handle POST submission from records_add
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            require_once APPPATH . 'Helpers/GoogleDrive.php';
            $now = date('Y-m-d H:i:s');
            $upload_dir = FCPATH . 'public/img/records/';
            if (!is_dir($upload_dir)) {
                @mkdir($upload_dir, 0777, true);
            }

            // Helper to upload single file (preferring Google Drive)
            $uploadSingleFile = function($tmpName, $origName, $mimeType = null) use ($upload_dir) {
                if (empty($tmpName) || !file_exists($tmpName)) {
                    return null;
                }
                $ext = pathinfo($origName, PATHINFO_EXTENSION);
                $cleanName = time() . '_' . bin2hex(random_bytes(4)) . '.' . ($ext ?: 'bin');
                $localTarget = $upload_dir . $cleanName;
                if (!@move_uploaded_file($tmpName, $localTarget)) {
                    if (!@copy($tmpName, $localTarget)) {
                        return null;
                    }
                }
                $mime = $mimeType ?: (mime_content_type($localTarget) ?: 'application/octet-stream');
                $finalUrl = URLROOT . '/public/img/records/' . $cleanName;

                // Upload to Google Drive (Records files always strictly go to Google Drive, no local backup)
                try {
                    $driveRes = \App\Helpers\GoogleDrive::uploadWithFallback($localTarget, $cleanName, $mime, $this->siteSettings);
                    if (!empty($driveRes['url'])) {
                        $finalUrl = $driveRes['url'];
                        // Always unlink local temporary file immediately
                        @unlink($localTarget);
                    }
                } catch (\Exception $e) {
                    error_log("Google drive upload for record media failed: " . $e->getMessage());
                    $_SESSION['gdrive_last_error'] = $e->getMessage();
                }
                return $finalUrl;
            };

            // 1. Process Video links (Direct URLs, YouTube, Google Drive File/Folder Links)
            $uploadedVideos = [];
            $rawVideoLines = preg_split('/\r\n|\r|\n/', trim($_POST['video_links_text'] ?? ''));
            foreach ($rawVideoLines as $line) {
                $u = trim($line);
                if ($u !== '') {
                    $uploadedVideos[] = ['name' => basename(parse_url($u, PHP_URL_PATH) ?: $u) ?: 'Video Link', 'url' => $u];
                }
            }
            if (!empty($_POST['selected_drive_videos'])) {
                $selVideos = is_array($_POST['selected_drive_videos']) ? $_POST['selected_drive_videos'] : json_decode($_POST['selected_drive_videos'], true);
                if (is_array($selVideos)) {
                    foreach ($selVideos as $sv) {
                        $vUrl = is_array($sv) ? ($sv['url'] ?? '') : $sv;
                        $vName = is_array($sv) ? ($sv['name'] ?? basename($vUrl)) : basename($vUrl);
                        if ($vUrl) $uploadedVideos[] = ['name' => $vName, 'url' => $vUrl];
                    }
                }
            }

            // 2. Process Document / PDF links (Direct PDF, Google Drive File/Folder Links)
            $uploadedDocs = [];
            $rawDocLines = preg_split('/\r\n|\r|\n/', trim($_POST['document_links_text'] ?? ''));
            foreach ($rawDocLines as $line) {
                $u = trim($line);
                if ($u !== '') {
                    $uploadedDocs[] = ['name' => basename(parse_url($u, PHP_URL_PATH) ?: $u) ?: 'Document Link', 'url' => $u];
                }
            }
            if (!empty($_POST['selected_drive_documents'])) {
                $selDocs = is_array($_POST['selected_drive_documents']) ? $_POST['selected_drive_documents'] : json_decode($_POST['selected_drive_documents'], true);
                if (is_array($selDocs)) {
                    foreach ($selDocs as $sd) {
                        $dUrl = is_array($sd) ? ($sd['url'] ?? '') : $sd;
                        $dName = is_array($sd) ? ($sd['name'] ?? basename($dUrl)) : basename($dUrl);
                        if ($dUrl) $uploadedDocs[] = ['name' => $dName, 'url' => $dUrl];
                    }
                }
            }

            // 3. Process Gallery Photo links (Direct Image URLs or Google Drive Folder Links)
            $uploadedGallery = [];
            $rawGalLines = preg_split('/\r\n|\r|\n/', trim($_POST['gallery_links_text'] ?? ''));
            foreach ($rawGalLines as $line) {
                $u = trim($line);
                if ($u !== '') {
                    $uploadedGallery[] = $u;
                }
            }
            if (!empty($_POST['selected_drive_gallery'])) {
                $selGal = is_array($_POST['selected_drive_gallery']) ? $_POST['selected_drive_gallery'] : json_decode($_POST['selected_drive_gallery'], true);
                if (is_array($selGal)) {
                    foreach ($selGal as $sg) {
                        if (!empty($sg)) {
                            $uploadedGallery[] = is_array($sg) ? ($sg['url'] ?? '') : $sg;
                        }
                    }
                }
            }
            $uploadedGallery = array_values(array_unique(array_filter($uploadedGallery)));

            // Crime types
            $crimeTypeInput = $_POST['crime_type'] ?? [];
            $crimeTypeStr = is_array($crimeTypeInput) ? implode(', ', array_filter($crimeTypeInput)) : trim($crimeTypeInput);

            $videoUrlInput = trim($_POST['video_url'] ?? '');
            $mainDesc = trim($_POST['description'] ?? '');

            // Person details (Single person per record)
            $personId = !empty($_POST['person_id']) ? intval($_POST['person_id']) : null;
            $personName = trim($_POST['name'] ?? '');
            $alias = trim($_POST['alias'] ?? '');
            $nid = trim($_POST['nid_passport'] ?? '');
            $gender = trim($_POST['gender'] ?? 'Male');
            $age = !empty($_POST['age']) ? intval($_POST['age']) : null;
            $height = !empty($_POST['height_cm']) ? intval($_POST['height_cm']) : null;
            $phone = trim($_POST['phone'] ?? '');
            $social = trim($_POST['social_media'] ?? '');
            $address = trim($_POST['address'] ?? '');
            $isMostWanted = !empty($_POST['is_most_wanted']) ? 1 : 0;
            $status = 'Active';

            // Profile Photo URL
            $photoUrl = trim($_POST['photo_url'] ?? ($_POST['selected_drive_photo'] ?? ''));

            // If an existing person was chosen:
            if ($personId > 0) {
                $pStmt = $db->prepare("SELECT * FROM `records_persons` WHERE `id` = ?");
                $pStmt->execute([$personId]);
                $existingPerson = $pStmt->fetch(\PDO::FETCH_ASSOC);

                if ($existingPerson) {
                    if (empty($personName)) $personName = $existingPerson['name'];
                    if (empty($alias)) $alias = $existingPerson['alias'];
                    if (empty($nid)) $nid = $existingPerson['nid_passport'];
                    if (empty($phone)) $phone = $existingPerson['phone'];
                    if (empty($address)) $address = $existingPerson['address'];
                    if (empty($social)) $social = $existingPerson['social_media'];
                    if (empty($photoUrl)) $photoUrl = $existingPerson['photo'];
                    if (empty($age)) $age = $existingPerson['age'];
                    if (empty($height)) $height = $existingPerson['height_cm'];
                    if (empty($_POST['gender'])) $gender = $existingPerson['gender'];

                    // Update existing person with any newly provided photo or info
                    $uStmt = $db->prepare("
                        UPDATE `records_persons` SET 
                            `name` = ?, `alias` = ?, `nid_passport` = ?, `gender` = ?, `age` = ?, 
                            `height_cm` = ?, `phone` = ?, `social_media` = ?, `address` = ?, 
                            `is_most_wanted` = ?, `photo` = ?, `updated_at` = ?
                        WHERE `id` = ?
                    ");
                    $uStmt->execute([
                        $personName, $alias, $nid, $gender, $age,
                        $height, $phone, $social, $address,
                        $isMostWanted, $photoUrl, $now, $personId
                    ]);
                }
            } else if (!empty($personName)) {
                // Create new person in records_persons
                $pIns = $db->prepare("
                    INSERT INTO `records_persons` 
                    (`name`, `alias`, `nid_passport`, `gender`, `age`, `height_cm`, `phone`, `social_media`, `address`, `is_most_wanted`, `photo`, `created_at`, `updated_at`)
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
                ");
                $pIns->execute([
                    $personName, $alias, $nid, $gender, $age,
                    $height, $phone, $social, $address,
                    $isMostWanted, $photoUrl, $now, $now
                ]);
                $personId = $db->lastInsertId();
            }

            if (!empty($personName)) {
                $insertStmt = $db->prepare("
                    INSERT INTO `records` 
                    (`person_id`, `name`, `alias`, `nid_passport`, `gender`, `age`, `height_cm`, `phone`, `social_media`, `address`, `crime_type`, `status`, `is_most_wanted`, `photo`, `gallery`, `videos`, `video_url`, `documents`, `description`, `created_at`, `updated_at`)
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
                ");

                $insertStmt->execute([
                    $personId,
                    $personName,
                    $alias,
                    $nid,
                    $gender,
                    $age,
                    $height,
                    $phone,
                    $social,
                    $address,
                    $crimeTypeStr,
                    $status,
                    $isMostWanted,
                    $photoUrl,
                    !empty($uploadedGallery) ? json_encode($uploadedGallery, JSON_UNESCAPED_SLASHES) : null,
                    !empty($uploadedVideos) ? json_encode($uploadedVideos, JSON_UNESCAPED_SLASHES) : null,
                    $videoUrlInput ?: null,
                    !empty($uploadedDocs) ? json_encode($uploadedDocs, JSON_UNESCAPED_SLASHES) : null,
                    $mainDesc,
                    $now,
                    $now
                ]);

                $_SESSION['record_flash_success'] = "রেকর্ড ও লিংকসমূহ সফলভাবে সংরক্ষণ করা হয়েছে!";
            } else {
                $_SESSION['record_flash_error'] = "রেকর্ড সংরক্ষণ করা সম্ভব হয়নি। ব্যক্তির নাম বা তথ্য প্রদান করুন।";
            }

            header('Location: ' . URLROOT . '/admin/records');
            exit;
        }

        // Fetch records and grouped persons
        $records = [];
        $persons = [];
        $search = trim($_GET['q'] ?? '');
        try {
            $stmt = $db->query("
                SELECT r.*, p.name AS person_master_name, p.photo AS person_master_photo 
                FROM `records` r 
                LEFT JOIN `records_persons` p ON r.person_id = p.id 
                ORDER BY r.id DESC
            ");
            if ($stmt) {
                $records = $stmt->fetchAll(\PDO::FETCH_ASSOC);
            }

            // Fetch Persons with counts of records, gallery, videos, documents, and first record ID for direct edit
            $pQuery = "
                SELECT 
                    p.*,
                    COUNT(r.id) AS total_records,
                    MAX(r.id) AS latest_record_id,
                    GROUP_CONCAT(r.gallery SEPARATOR '||') AS all_galleries,
                    GROUP_CONCAT(r.videos SEPARATOR '||') AS all_videos,
                    GROUP_CONCAT(r.documents SEPARATOR '||') AS all_docs
                FROM `records_persons` p
                LEFT JOIN `records` r ON r.person_id = p.id
            ";
            $params = [];
            if (!empty($search)) {
                $pQuery .= " WHERE p.name LIKE ? OR p.alias LIKE ? OR p.nid_passport LIKE ? OR p.phone LIKE ? OR p.address LIKE ? ";
                $params = ["%$search%", "%$search%", "%$search%", "%$search%", "%$search%"];
            }
            $pQuery .= " GROUP BY p.id ORDER BY p.id DESC";

            $pStmt = $db->prepare($pQuery);
            $pStmt->execute($params);
            $rawPersons = $pStmt->fetchAll(\PDO::FETCH_ASSOC);

            foreach ($rawPersons as $rp) {
                // Count total files across all records of this person
                $totalGallery = 0;
                $totalVideos = 0;
                $totalDocs = 0;

                if (!empty($rp['all_galleries'])) {
                    foreach (explode('||', $rp['all_galleries']) as $gJson) {
                        $arr = json_decode($gJson, true);
                        if (is_array($arr)) $totalGallery += count($arr);
                    }
                }
                if (!empty($rp['all_videos'])) {
                    foreach (explode('||', $rp['all_videos']) as $vJson) {
                        $arr = json_decode($vJson, true);
                        if (is_array($arr)) $totalVideos += count($arr);
                    }
                }
                if (!empty($rp['all_docs'])) {
                    foreach (explode('||', $rp['all_docs']) as $dJson) {
                        $arr = json_decode($dJson, true);
                        if (is_array($arr)) $totalDocs += count($arr);
                    }
                }

                $rp['total_gallery'] = $totalGallery;
                $rp['total_videos'] = $totalVideos;
                $rp['total_docs'] = $totalDocs;
                $persons[] = $rp;
            }
        } catch (\Exception $e) {
            $records = [];
            $persons = [];
        }

        $flashSuccess = $_SESSION['record_flash_success'] ?? null;
        $flashError   = $_SESSION['record_flash_error'] ?? null;
        unset($_SESSION['record_flash_success'], $_SESSION['record_flash_error']);

        $this->view('admin/records', [
            'current_page'  => 'records',
            'title'         => 'Record List | Records',
            'records'       => $records,
            'persons'       => $persons,
            'search'        => $search,
            'flash_success' => $flashSuccess,
            'flash_error'   => $flashError,
            'settings'      => $this->siteSettings
        ]);
    }

    public function records_persons() {
        header('Location: ' . URLROOT . '/admin/records');
        exit;
    }

    public function records_expand_folder() {
        header('Content-Type: application/json; charset=utf-8');
        $rawUrl = trim($_GET['url'] ?? $_POST['url'] ?? '');
        if ($rawUrl === '') {
            echo json_encode(['success' => false, 'items' => []]);
            exit;
        }
        require_once APPPATH . 'Helpers/RecordMediaHelper.php';
        $type = $_GET['type'] ?? $_POST['type'] ?? null;
        $items = \App\Helpers\RecordMediaHelper::expandLinks([$rawUrl], $type ?: null, $this->siteSettings);
        echo json_encode(['success' => true, 'items' => $items], JSON_UNESCAPED_UNICODE);
        exit;
    }

    public function records_toggle_public() {
        header('Content-Type: application/json; charset=utf-8');
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            echo json_encode(['success' => false, 'error' => 'Method not allowed']);
            exit;
        }
        $input = json_decode(file_get_contents('php://input'), true);
        $personId = intval($input['person_id'] ?? $_POST['person_id'] ?? 0);
        if ($personId <= 0) {
            echo json_encode(['success' => false, 'error' => 'Invalid person ID']);
            exit;
        }
        try {
            $db = \Config\Database::pdoConnect();
            $this->ensureRecordsTableExists($db);
            $cur = $db->prepare("SELECT is_public FROM `records_persons` WHERE `id` = ?");
            $cur->execute([$personId]);
            $val = $cur->fetchColumn();
            if ($val === false) {
                echo json_encode(['success' => false, 'error' => 'Person not found']);
                exit;
            }
            $newVal = ((int)$val === 1) ? 0 : 1;
            $up = $db->prepare("UPDATE `records_persons` SET `is_public` = ? WHERE `id` = ?");
            $up->execute([$newVal, $personId]);
            echo json_encode(['success' => true, 'is_public' => $newVal]);
        } catch (\Throwable $e) {
            echo json_encode(['success' => false, 'error' => $e->getMessage()]);
        }
        exit;
    }

    public function records_person_view($id) {
        $id = intval($id);
        $db = \Config\Database::pdoConnect();
        $this->ensureRecordsTableExists($db);

        $stmt = $db->prepare("SELECT * FROM `records_persons` WHERE `id` = ?");
        $stmt->execute([$id]);
        $person = $stmt->fetch(\PDO::FETCH_ASSOC);

        if (!$person) {
            $_SESSION['record_flash_error'] = 'ব্যক্তি খুঁজে পাওয়া যায়নি।';
            header('Location: ' . URLROOT . '/admin/records');
            exit;
        }

        // Fetch all records related to this person
        $rStmt = $db->prepare("SELECT * FROM `records` WHERE `person_id` = ? ORDER BY `id` DESC");
        $rStmt->execute([$id]);
        $records = $rStmt->fetchAll(\PDO::FETCH_ASSOC);

        $this->view('admin/records_person_view', [
            'current_page' => 'records_person_view',
            'title'        => $person['name'] . ' - Profile & Records',
            'person'       => $person,
            'records'      => $records,
            'settings'     => $this->siteSettings
        ]);
    }

    public function records_person_edit($id) {
        $id = intval($id);
        $db = \Config\Database::pdoConnect();
        $this->ensureRecordsTableExists($db);

        if ($_SERVER['REQUEST_METHOD'] === 'POST' && $id > 0) {
            $name         = trim($_POST['name'] ?? '');
            $alias        = trim($_POST['alias'] ?? '');
            $nid          = trim($_POST['nid_passport'] ?? '');
            $gender       = trim($_POST['gender'] ?? 'Male');
            $age          = !empty($_POST['age']) ? intval($_POST['age']) : null;
            $height       = !empty($_POST['height_cm']) ? intval($_POST['height_cm']) : null;
            $phone        = trim($_POST['phone'] ?? '');
            $social       = trim($_POST['social_media'] ?? '');
            $address      = trim($_POST['address'] ?? '');
            $photoUrl     = trim($_POST['photo_url'] ?? '');
            $isMostWanted = !empty($_POST['is_most_wanted']) ? 1 : 0;
            $isPublic     = isset($_POST['is_public']) ? (!empty($_POST['is_public']) ? 1 : 0) : 1;
            $now          = date('Y-m-d H:i:s');

            if ($name !== '') {
                $db->prepare("
                    UPDATE `records_persons` SET
                        `name` = ?, `alias` = ?, `nid_passport` = ?, `gender` = ?, `age` = ?,
                        `height_cm` = ?, `phone` = ?, `social_media` = ?, `address` = ?,
                        `is_most_wanted` = ?, `is_public` = ?, `photo` = ?, `updated_at` = ?
                    WHERE `id` = ?
                ")->execute([
                    $name, $alias, $nid, $gender, $age,
                    $height, $phone, $social, $address,
                    $isMostWanted, $isPublic, $photoUrl, $now, $id
                ]);

                // Sync person profile fields to linked records as well
                $db->prepare("
                    UPDATE `records` SET
                        `name` = ?, `alias` = ?, `nid_passport` = ?, `gender` = ?, `age` = ?,
                        `height_cm` = ?, `phone` = ?, `social_media` = ?, `address` = ?,
                        `is_most_wanted` = ?, `photo` = ?, `updated_at` = ?
                    WHERE `person_id` = ?
                ")->execute([
                    $name, $alias, $nid, $gender, $age,
                    $height, $phone, $social, $address,
                    $isMostWanted, $photoUrl, $now, $id
                ]);

                $_SESSION['record_flash_success'] = 'ব্যক্তির তথ্য সফলভাবে আপডেট করা হয়েছে!';
            }
        }
        header('Location: ' . URLROOT . '/admin/records_person_view/' . $id);
        exit;
    }

    public function records_person_delete($id) {
        $id = intval($id);
        if ($id > 0) {
            try {
                $db = \Config\Database::pdoConnect();
                $this->ensureRecordsTableExists($db);
                $stmt = $db->prepare("DELETE FROM `records_persons` WHERE `id` = ?");
                $stmt->execute([$id]);
                // Set person_id to NULL on their records
                $db->prepare("UPDATE `records` SET `person_id` = NULL WHERE `person_id` = ?")->execute([$id]);
                $_SESSION['record_flash_success'] = 'ব্যক্তি তালিকা থেকে সফলভাবে মুছে ফেলা হয়েছে!';
            } catch (\Exception $e) {
                $_SESSION['record_flash_error'] = 'ব্যক্তি ডিলিট করা যায়নি: ' . $e->getMessage();
            }
        }
        header('Location: ' . URLROOT . '/admin/records');
        exit;
    }

    public function records_delete($id = null) {
        $id = $id ? intval($id) : intval($_POST['id'] ?? 0);
        if ($id > 0) {
            try {
                $db = \Config\Database::pdoConnect();
                $this->ensureRecordsTableExists($db);
                $stmt = $db->prepare("DELETE FROM `records` WHERE `id` = ?");
                $stmt->execute([$id]);
                $_SESSION['record_flash_success'] = 'রেকর্ড সফলভাবে মুছে ফেলা হয়েছে!';
            } catch (\Exception $e) {
                $_SESSION['record_flash_error'] = 'রেকর্ড মোছা সম্ভব হয়নি: ' . $e->getMessage();
            }
        }
        header('Location: ' . URLROOT . '/admin/records');
        exit;
    }

    public function records_add() {
        $locationsFile = APPPATH . 'cache/locations.json';
        $locations = file_exists($locationsFile) ? json_decode(file_get_contents($locationsFile), true) : [];

        $db = \Config\Database::pdoConnect();
        $this->ensureRecordsTableExists($db);

        $preSelectedPersonId = intval($_GET['person_id'] ?? 0);
        $selectedPerson = null;
        if ($preSelectedPersonId > 0) {
            $pStmt = $db->prepare("SELECT * FROM `records_persons` WHERE `id` = ?");
            $pStmt->execute([$preSelectedPersonId]);
            $selectedPerson = $pStmt->fetch(\PDO::FETCH_ASSOC);
        }

        // Fetch categories dynamically from open_database_categories table
        $categories = [];
        try {
            $stmt = $db->query("SELECT * FROM `open_database_categories` ORDER BY `id` ASC");
            if ($stmt) {
                $categories = $stmt->fetchAll(\PDO::FETCH_ASSOC);
            }
        } catch (\Exception $e) {
            $categories = [];
        }

        // Fetch existing persons for selection
        $persons = [];
        try {
            $pStmt = $db->query("SELECT * FROM `records_persons` ORDER BY `name` ASC");
            if ($pStmt) {
                $persons = $pStmt->fetchAll(\PDO::FETCH_ASSOC);
            }
        } catch (\Exception $e) {
            $persons = [];
        }

        $this->view('admin/records_add', [
            'current_page'    => 'records_add',
            'title'           => 'নতুন ডাটা রেকর্ড যোগ করুন (Add Record)',
            'categories'      => $categories,
            'locations'       => $locations,
            'persons'         => $persons,
            'selected_person' => $selectedPerson,
            'settings'        => $this->siteSettings
        ]);
    }

    public function records_edit($id) {
        $id = intval($id);
        $db = \Config\Database::pdoConnect();
        $this->ensureRecordsTableExists($db);

        $stmt = $db->prepare("SELECT * FROM `records` WHERE `id` = ?");
        $stmt->execute([$id]);
        $record = $stmt->fetch(\PDO::FETCH_ASSOC);

        if (!$record) {
            $_SESSION['record_flash_error'] = 'রেকর্ডটি পাওয়া যায়নি।';
            header('Location: ' . URLROOT . '/admin/records');
            exit;
        }

        // Handle POST update
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            require_once APPPATH . 'Helpers/GoogleDrive.php';
            $now = date('Y-m-d H:i:s');
            $upload_dir = FCPATH . 'public/img/records/';
            if (!is_dir($upload_dir)) {
                @mkdir($upload_dir, 0777, true);
            }

            $uploadSingleFile = function($tmpName, $origName, $mimeType = null) use ($upload_dir) {
                if (empty($tmpName) || !file_exists($tmpName)) return null;
                $ext = pathinfo($origName, PATHINFO_EXTENSION);
                $cleanName = time() . '_' . bin2hex(random_bytes(4)) . '.' . ($ext ?: 'bin');
                $localTarget = $upload_dir . $cleanName;
                if (!@move_uploaded_file($tmpName, $localTarget)) {
                    if (!@copy($tmpName, $localTarget)) return null;
                }
                $mime = $mimeType ?: (mime_content_type($localTarget) ?: 'application/octet-stream');
                $finalUrl = URLROOT . '/public/img/records/' . $cleanName;

                try {
                    $driveRes = \App\Helpers\GoogleDrive::uploadWithFallback($localTarget, $cleanName, $mime, $this->siteSettings);
                    if (!empty($driveRes['url'])) {
                        $finalUrl = $driveRes['url'];
                        @unlink($localTarget);
                    }
                } catch (\Exception $e) {
                    error_log("Google drive upload error: " . $e->getMessage());
                    $_SESSION['gdrive_last_error'] = $e->getMessage();
                }
                return $finalUrl;
            };

            // Videos (link-based)
            if (isset($_POST['video_links_text'])) {
                $existingVideos = [];
                foreach (preg_split('/\r\n|\r|\n/', trim($_POST['video_links_text'])) as $line) {
                    $u = trim($line);
                    if ($u !== '') $existingVideos[] = ['name' => basename(parse_url($u, PHP_URL_PATH) ?: $u) ?: 'Video Link', 'url' => $u];
                }
            } else {
                $existingVideos = !empty($record['videos']) ? json_decode($record['videos'], true) : [];
                if (!is_array($existingVideos)) $existingVideos = [];
            }

            // Docs (link-based)
            if (isset($_POST['document_links_text'])) {
                $existingDocs = [];
                foreach (preg_split('/\r\n|\r|\n/', trim($_POST['document_links_text'])) as $line) {
                    $u = trim($line);
                    if ($u !== '') $existingDocs[] = ['name' => basename(parse_url($u, PHP_URL_PATH) ?: $u) ?: 'Document Link', 'url' => $u];
                }
            } else {
                $existingDocs = !empty($record['documents']) ? json_decode($record['documents'], true) : [];
                if (!is_array($existingDocs)) $existingDocs = [];
            }

            // Gallery (link-based)
            if (isset($_POST['gallery_links_text'])) {
                $existingGallery = [];
                foreach (preg_split('/\r\n|\r|\n/', trim($_POST['gallery_links_text'])) as $line) {
                    $u = trim($line);
                    if ($u !== '' && !in_array($u, $existingGallery)) $existingGallery[] = $u;
                }
            } else {
                $existingGallery = !empty($record['gallery']) ? json_decode($record['gallery'], true) : [];
                if (!is_array($existingGallery)) $existingGallery = [];
            }

            // Person info & Photo
            $personId = !empty($_POST['person_id']) ? intval($_POST['person_id']) : $record['person_id'];
            $personName = trim($_POST['name'] ?? $record['name']);
            $alias = trim($_POST['alias'] ?? '');
            $nid = trim($_POST['nid_passport'] ?? '');
            $gender = trim($_POST['gender'] ?? 'Male');
            $age = !empty($_POST['age']) ? intval($_POST['age']) : null;
            $height = !empty($_POST['height_cm']) ? intval($_POST['height_cm']) : null;
            $phone = trim($_POST['phone'] ?? '');
            $social = trim($_POST['social_media'] ?? '');
            $address = trim($_POST['address'] ?? '');
            $isMostWanted = !empty($_POST['is_most_wanted']) ? 1 : 0;

            $photoUrl = isset($_POST['photo_url']) ? trim($_POST['photo_url']) : (trim($_POST['selected_drive_photo'] ?? '') ?: $record['photo']);

            $crimeTypeInput = $_POST['crime_type'] ?? [];
            $crimeTypeStr = is_array($crimeTypeInput) ? implode(', ', array_filter($crimeTypeInput)) : trim($crimeTypeInput);
            $videoUrlInput = trim($_POST['video_url'] ?? '');
            $mainDesc = trim($_POST['description'] ?? '');

            // Update records table
            $upStmt = $db->prepare("
                UPDATE `records` SET 
                    `person_id` = ?, `name` = ?, `alias` = ?, `nid_passport` = ?, `gender` = ?, `age` = ?, 
                    `height_cm` = ?, `phone` = ?, `social_media` = ?, `address` = ?, `crime_type` = ?, 
                    `is_most_wanted` = ?, `photo` = ?, `gallery` = ?, `videos` = ?, `video_url` = ?, 
                    `documents` = ?, `description` = ?, `updated_at` = ?
                WHERE `id` = ?
            ");
            $upStmt->execute([
                $personId, $personName, $alias, $nid, $gender, $age,
                $height, $phone, $social, $address, $crimeTypeStr,
                $isMostWanted, $photoUrl,
                !empty($existingGallery) ? json_encode($existingGallery, JSON_UNESCAPED_SLASHES) : null,
                !empty($existingVideos) ? json_encode($existingVideos, JSON_UNESCAPED_SLASHES) : null,
                $videoUrlInput ?: null,
                !empty($existingDocs) ? json_encode($existingDocs, JSON_UNESCAPED_SLASHES) : null,
                $mainDesc, $now, $id
            ]);

            // Also update person profile if exists
            if ($personId > 0) {
                $db->prepare("
                    UPDATE `records_persons` SET 
                        `name` = ?, `alias` = ?, `nid_passport` = ?, `gender` = ?, `age` = ?, 
                        `height_cm` = ?, `phone` = ?, `social_media` = ?, `address` = ?, 
                        `is_most_wanted` = ?, `photo` = ?, `updated_at` = ?
                    WHERE `id` = ?
                ")->execute([
                    $personName, $alias, $nid, $gender, $age,
                    $height, $phone, $social, $address,
                    $isMostWanted, $photoUrl, $now, $personId
                ]);
            }

            if (!empty($_SESSION['gdrive_last_error'])) {
                $_SESSION['record_flash_success'] = "রেকর্ড সফলভাবে আপডেট করা হয়েছে (ফাইল লোকাল স্টোরেজে সংরক্ষিত হয়েছে)। সতর্কতা: Google Drive আপলোড ব্যর্থ হয়েছে (" . htmlspecialchars($_SESSION['gdrive_last_error']) . ")।";
                unset($_SESSION['gdrive_last_error']);
            } else {
                $_SESSION['record_flash_success'] = 'রেকর্ড সফলভাবে আপডেট করা হয়েছে!';
            }
            header('Location: ' . URLROOT . '/admin/records');
            exit;
        }

        $locationsFile = APPPATH . 'cache/locations.json';
        $locations = file_exists($locationsFile) ? json_decode(file_get_contents($locationsFile), true) : [];

        $categories = [];
        try {
            $stmt = $db->query("SELECT * FROM `open_database_categories` ORDER BY `id` ASC");
            if ($stmt) $categories = $stmt->fetchAll(\PDO::FETCH_ASSOC);
        } catch (\Exception $e) {}

        $persons = [];
        try {
            $pStmt = $db->query("SELECT * FROM `records_persons` ORDER BY `name` ASC");
            if ($pStmt) $persons = $pStmt->fetchAll(\PDO::FETCH_ASSOC);
        } catch (\Exception $e) {}

        $this->view('admin/records_edit', [
            'current_page' => 'records',
            'title'        => 'রেকর্ড সম্পাদনা (Edit Record) - #' . $record['id'],
            'record'       => $record,
            'categories'   => $categories,
            'locations'    => $locations,
            'persons'      => $persons,
            'settings'     => $this->siteSettings
        ]);
    }

    public function records_categories() {
        $categories = [];
        try {
            $db = \Config\Database::pdoConnect();
            $stmt = $db->query("SELECT * FROM `open_database_categories` ORDER BY `id` DESC");
            if ($stmt) {
                $categories = $stmt->fetchAll(\PDO::FETCH_ASSOC);
            }
        } catch (\Exception $e) {
            $categories = [];
        }

        $flashSuccess = $_SESSION['flash_success'] ?? null;
        $flashError   = $_SESSION['flash_error'] ?? null;
        unset($_SESSION['flash_success'], $_SESSION['flash_error']);

        $this->view('admin/records_categories', [
            'current_page'  => 'records_categories',
            'title'         => 'ক্যাটাগরি ব্যবস্থাপনা | Records',
            'categories'    => $categories,
            'flash_success' => $flashSuccess,
            'flash_error'   => $flashError,
            'settings'      => $this->siteSettings
        ]);
    }

    public function records_categories_save() {
        $isAjax = (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest') || isset($_POST['ajax']);

        $id = !empty($_POST['id']) ? intval($_POST['id']) : null;
        $name = trim($_POST['name'] ?? '');
        $description = trim($_POST['description'] ?? '');

        if (empty($name)) {
            if ($isAjax) {
                header('Content-Type: application/json');
                echo json_encode(['success' => false, 'error' => 'ক্যাটাগরির নাম দেওয়া বাধ্যতামূলক।']);
                exit;
            }
            $_SESSION['flash_error'] = 'ক্যাটাগরির নাম দেওয়া বাধ্যতামূলক।';
            header('Location: ' . URLROOT . '/admin/records_categories');
            exit;
        }

        try {
            $db = \Config\Database::pdoConnect();
            $now = date('Y-m-d H:i:s');

            if ($id) {
                $stmt = $db->prepare("UPDATE `open_database_categories` SET `name` = ?, `description` = ?, `updated_at` = ? WHERE `id` = ?");
                $stmt->execute([$name, $description, $now, $id]);
                $message = 'ক্যাটাগরি সফলভাবে আপডেট করা হয়েছে।';
            } else {
                $stmt = $db->prepare("INSERT INTO `open_database_categories` (`name`, `description`, `created_at`, `updated_at`) VALUES (?, ?, ?, ?)");
                $stmt->execute([$name, $description, $now, $now]);
                $id = $db->lastInsertId();
                $message = 'নতুন ক্যাটাগরি সফলভাবে যুক্ত করা হয়েছে।';
            }

            if ($isAjax) {
                header('Content-Type: application/json');
                echo json_encode([
                    'success'  => true,
                    'message'  => $message,
                    'category' => [
                        'id'          => $id,
                        'name'        => $name,
                        'description' => $description
                    ]
                ]);
                exit;
            }

            $_SESSION['flash_success'] = $message;
            header('Location: ' . URLROOT . '/admin/records_categories');
            exit;
        } catch (\Exception $e) {
            if ($isAjax) {
                header('Content-Type: application/json');
                echo json_encode(['success' => false, 'error' => 'ডাটাবেজ সমস্যা: ' . $e->getMessage()]);
                exit;
            }
            $_SESSION['flash_error'] = 'ডাটাবেজ সমস্যা: ' . $e->getMessage();
            header('Location: ' . URLROOT . '/admin/records_categories');
            exit;
        }
    }

    public function records_categories_delete($id = null) {
        $id = $id ? intval($id) : intval($_POST['id'] ?? 0);
        $isAjax = (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest') || isset($_POST['ajax']);

        if (!$id) {
            if ($isAjax) {
                header('Content-Type: application/json');
                echo json_encode(['success' => false, 'error' => 'সঠিক ক্যাটাগরি আইডি পাওয়া যায়নি।']);
                exit;
            }
            header('Location: ' . URLROOT . '/admin/records_categories');
            exit;
        }

        try {
            $db = \Config\Database::pdoConnect();
            $stmt = $db->prepare("DELETE FROM `open_database_categories` WHERE `id` = ?");
            $stmt->execute([$id]);

            if ($isAjax) {
                header('Content-Type: application/json');
                echo json_encode(['success' => true, 'message' => 'ক্যাটাগরি সফলভাবে মুছে ফেলা হয়েছে।']);
                exit;
            }
            $_SESSION['flash_success'] = 'ক্যাটাগরি সফলভাবে মুছে ফেলা হয়েছে।';
            header('Location: ' . URLROOT . '/admin/records_categories');
            exit;
        } catch (\Exception $e) {
            if ($isAjax) {
                header('Content-Type: application/json');
                echo json_encode(['success' => false, 'error' => 'মুছে ফেলতে ব্যর্থ হয়েছে: ' . $e->getMessage()]);
                exit;
            }
            $_SESSION['flash_error'] = 'মুছে ফেলতে ব্যর্থ হয়েছে: ' . $e->getMessage();
            header('Location: ' . URLROOT . '/admin/records_categories');
            exit;
        }
    }

    public function records_verification() {
        $this->view('admin/records_verification', [
            'current_page' => 'records_verification',
            'title'        => 'Verification Section | Records',
            'settings'     => $this->siteSettings
        ]);
    }

    // Aliases for Backward Compatibility
    public function open_database() {
        header('Location: ' . URLROOT . '/admin/records');
        exit;
    }

    public function open_database_records() {
        return $this->records();
    }

    public function open_database_add() {
        return $this->records_add();
    }

    public function open_database_categories() {
        return $this->records_categories();
    }

    public function open_database_categories_save() {
        return $this->records_categories_save();
    }

    public function open_database_categories_delete($id = null) {
        return $this->records_categories_delete($id);
    }

    public function open_database_verification() {
        return $this->records_verification();
    }

    // YouTube Video Management
    public function yt_videos() {
        $adminModel = $this->model('AdminModel');
        $videos = $adminModel->getYTVideos();
        $this->view('admin/yt_videos', [
            'videos' => $videos,
            'current_page' => 'yt_videos',
            'settings' => $this->siteSettings
        ]);
    }

    public function add_yt_video() {
        $adminModel = $this->model('AdminModel');
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'category_id' => $_POST['category_id'],
                'title' => $_POST['title'],
                'video_url' => $_POST['video_url'],
                'description' => $_POST['description']
            ];
            if ($adminModel->addYTVideo($data)) {
                \App\Helpers\Cache::clear();
                header('Location: ' . URLROOT . '/admin/yt_videos');
                exit;
            }
        }
        $categories = $adminModel->getYTSubCategories();
        $this->view('admin/add_yt_video', [
            'categories' => $categories,
            'current_page' => 'add_yt_video',
            'settings' => $this->siteSettings
        ]);
    }

    public function edit_yt_video($id) {
        $adminModel = $this->model('AdminModel');
        $video = $adminModel->getYTVideoById($id);
        if (!$video) {
            header('Location: ' . URLROOT . '/admin/yt_videos');
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'category_id' => !empty($_POST['category_id']) ? $_POST['category_id'] : null,
                'title'       => $_POST['title'] ?? '',
                'video_url'   => $_POST['video_url'] ?? '',
                'description' => $_POST['description'] ?? ''
            ];
            if ($adminModel->updateYTVideo($id, $data)) {
                \App\Helpers\Cache::clear();
                header('Location: ' . URLROOT . '/admin/yt_videos?msg=updated');
                exit;
            }
        }

        $categories = $adminModel->getYTSubCategories();
        $this->view('admin/edit_yt_video', [
            'video'        => $video,
            'categories'   => $categories,
            'current_page' => 'yt_videos',
            'settings'     => $this->siteSettings
        ]);
    }

    public function delete_yt_video($id) {
        $adminModel = $this->model('AdminModel');
        if ($adminModel->deleteYTVideo($id)) {
            \App\Helpers\Cache::clear();
            header('Location: ' . URLROOT . '/admin/yt_videos');
            exit;
        }
    }

    public function yt_categories() {
        $adminModel = $this->model('AdminModel');
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name = trim($_POST['name'] ?? '');
            $slug = trim($_POST['slug'] ?? '');
            if (!empty($name)) {
                $data = ['name' => $name, 'slug' => $slug];
                if ($adminModel->addYTCategory($data)) {
                    \App\Helpers\Cache::clear();
                    header('Location: ' . URLROOT . '/admin/yt_categories?msg=added');
                    exit;
                }
            }
        }
        $categories = $adminModel->getYTSubCategories();
        $this->view('admin/yt_categories', [
            'categories' => $categories,
            'current_page' => 'yt_categories',
            'settings' => $this->siteSettings
        ]);
    }

    public function edit_yt_category($id) {
        $adminModel = $this->model('AdminModel');
        $category = $adminModel->getYTCategoryById($id);
        if (!$category) {
            header('Location: ' . URLROOT . '/admin/yt_categories');
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name = trim($_POST['name'] ?? '');
            $slug = trim($_POST['slug'] ?? '');
            if (!empty($name)) {
                $adminModel->updateYTCategory($id, $name, $slug);
                \App\Helpers\Cache::clear();
                header('Location: ' . URLROOT . '/admin/yt_categories?msg=updated');
                exit;
            }
        }

        $this->view('admin/edit_yt_category', [
            'category' => $category,
            'current_page' => 'yt_categories',
            'settings' => $this->siteSettings
        ]);
    }

    public function delete_yt_category($id) {
        $adminModel = $this->model('AdminModel');
        if ($adminModel->deleteYTCategory($id)) {
            \App\Helpers\Cache::clear();
            header('Location: ' . URLROOT . '/admin/yt_categories?msg=deleted');
            exit;
        }
    }

    // E-Commerce Products CRUD
    public function products() {
        $productModel = $this->model('ProductModel');
        $products = $productModel->getProducts('all');
        if (!is_file(APPPATH . 'Views/admin/products.php')) { header('Location: ' . URLROOT . '/admin'); exit; }
        $this->view('admin/products', [
            'products' => $products,
            'current_page' => 'products',
            'settings' => $this->siteSettings
        ]);
    }

    public function add_product() {
        $productModel = $this->model('ProductModel');
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $image_url = $_POST['image_url'] ?? '';
            
            // Handle image upload
            if (!empty($_FILES['image']['name']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
                $ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
                $allowed_img_exts = ['jpg', 'jpeg', 'png', 'gif', 'webp', 'svg'];
                if (in_array($ext, $allowed_img_exts, true)) {
                    $upload_dir = \PUBROOT . '/uploads/products/';
                    if (!is_dir($upload_dir)) {
                        mkdir($upload_dir, 0777, true);
                    }
                    $safe_name = preg_replace('/[^a-zA-Z0-9_\.-]/', '_', pathinfo($_FILES['image']['name'], PATHINFO_FILENAME));
                    $file_name = time() . '_' . $safe_name . '.' . $ext;
                    $target_file = $upload_dir . $file_name;
                    if (move_uploaded_file($_FILES['image']['tmp_name'], $target_file)) {
                        $image_url = URLROOT . '/public/uploads/products/' . $file_name;
                        if (($this->siteSettings['storage_provider'] ?? 'local') === 'google_drive') {
                            try {
                                require_once APPPATH . 'Helpers/GoogleDrive.php';
                                $mime = mime_content_type($target_file) ?: 'image/jpeg';
                                $driveRes = \App\Helpers\GoogleDrive::uploadWithFallback($target_file, $file_name, $mime, $this->siteSettings);
                                if (!empty($driveRes['url'])) {
                                    $image_url = $driveRes['url'];
                                    @unlink($target_file);
                                }
                            } catch (\Exception $e) {}
                        }
                    }
                }
            }

            $pdf_preview = $_POST['pdf_preview_url'] ?? '';
            
            // Handle PDF upload
            if (!empty($_FILES['pdf_preview']['name']) && $_FILES['pdf_preview']['error'] === UPLOAD_ERR_OK) {
                $ext = strtolower(pathinfo($_FILES['pdf_preview']['name'], PATHINFO_EXTENSION));
                if ($ext === 'pdf') {
                    $upload_dir = \PUBROOT . '/uploads/pdf/';
                    if (!is_dir($upload_dir)) {
                        mkdir($upload_dir, 0777, true);
                    }
                    $safe_name = preg_replace('/[^a-zA-Z0-9_\.-]/', '_', pathinfo($_FILES['pdf_preview']['name'], PATHINFO_FILENAME));
                    $file_name = time() . '_' . $safe_name . '.pdf';
                    $target_file = $upload_dir . $file_name;
                    if (move_uploaded_file($_FILES['pdf_preview']['tmp_name'], $target_file)) {
                        $pdf_preview = URLROOT . '/public/uploads/pdf/' . $file_name;
                        if (($this->siteSettings['storage_provider'] ?? 'local') === 'google_drive') {
                            try {
                                require_once APPPATH . 'Helpers/GoogleDrive.php';
                                $mime = 'application/pdf';
                                $driveRes = \App\Helpers\GoogleDrive::uploadWithFallback($target_file, $file_name, $mime, $this->siteSettings);
                                if (!empty($driveRes['url'])) {
                                    $pdf_preview = $driveRes['url'];
                                    @unlink($target_file);
                                }
                            } catch (\Exception $e) {}
                        }
                    }
                }
            }

            $data = [
                'category_id' => $_POST['category_id'],
                'title' => $_POST['title'],
                'description' => $_POST['description'],
                'price' => $_POST['price'],
                'sale_price' => !empty($_POST['sale_price']) ? $_POST['sale_price'] : null,
                'delivery_charge' => !empty($_POST['delivery_charge']) ? floatval($_POST['delivery_charge']) : 0.00,
                'image' => $image_url,
                'pdf_preview' => $pdf_preview,
                'author' => !empty($_POST['author']) ? $_POST['author'] : null,
                'publisher' => !empty($_POST['publisher']) ? $_POST['publisher'] : null,
                'isbn' => !empty($_POST['isbn']) ? $_POST['isbn'] : null,
                'edition' => !empty($_POST['edition']) ? $_POST['edition'] : null,
                'pages' => !empty($_POST['pages']) ? $_POST['pages'] : null,
                'country' => !empty($_POST['country']) ? $_POST['country'] : null,
                'language' => !empty($_POST['language']) ? $_POST['language'] : null,
                'stock' => $_POST['stock'],
                'status' => $_POST['status']
            ];
            if ($productModel->addProduct($data)) {
                header('Location: ' . URLROOT . '/admin/products');
                exit;
            }
        }
        $categories = $productModel->getCategories();
        if (!is_file(APPPATH . 'Views/admin/add_product.php')) { header('Location: ' . URLROOT . '/admin'); exit; }
        $this->view('admin/add_product', [
            'categories' => $categories,
            'current_page' => 'products',
            'settings' => $this->siteSettings
        ]);
    }

    public function edit_product($id) {
        $productModel = $this->model('ProductModel');
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $image_url = $_POST['image_url'] ?? '';
            
            // Handle image upload
            if (!empty($_FILES['image']['name']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
                $ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
                $allowed_img_exts = ['jpg', 'jpeg', 'png', 'gif', 'webp', 'svg'];
                if (in_array($ext, $allowed_img_exts, true)) {
                    $upload_dir = \PUBROOT . '/uploads/products/';
                    if (!is_dir($upload_dir)) {
                        mkdir($upload_dir, 0777, true);
                    }
                    $safe_name = preg_replace('/[^a-zA-Z0-9_\.-]/', '_', pathinfo($_FILES['image']['name'], PATHINFO_FILENAME));
                    $file_name = time() . '_' . $safe_name . '.' . $ext;
                    $target_file = $upload_dir . $file_name;
                    if (move_uploaded_file($_FILES['image']['tmp_name'], $target_file)) {
                        $image_url = URLROOT . '/public/uploads/products/' . $file_name;
                        if (($this->siteSettings['storage_provider'] ?? 'local') === 'google_drive') {
                            try {
                                require_once APPPATH . 'Helpers/GoogleDrive.php';
                                $mime = mime_content_type($target_file) ?: 'image/jpeg';
                                $driveRes = \App\Helpers\GoogleDrive::uploadWithFallback($target_file, $file_name, $mime, $this->siteSettings);
                                if (!empty($driveRes['url'])) {
                                    $image_url = $driveRes['url'];
                                    @unlink($target_file);
                                }
                            } catch (\Exception $e) {}
                        }
                    }
                }
            }

            $pdf_preview = $_POST['pdf_preview_url'] ?? '';
            
            // Handle PDF upload
            if (!empty($_FILES['pdf_preview']['name']) && $_FILES['pdf_preview']['error'] === UPLOAD_ERR_OK) {
                $ext = strtolower(pathinfo($_FILES['pdf_preview']['name'], PATHINFO_EXTENSION));
                if ($ext === 'pdf') {
                    $upload_dir = \PUBROOT . '/uploads/pdf/';
                    if (!is_dir($upload_dir)) {
                        mkdir($upload_dir, 0777, true);
                    }
                    $safe_name = preg_replace('/[^a-zA-Z0-9_\.-]/', '_', pathinfo($_FILES['pdf_preview']['name'], PATHINFO_FILENAME));
                    $file_name = time() . '_' . $safe_name . '.pdf';
                    $target_file = $upload_dir . $file_name;
                    if (move_uploaded_file($_FILES['pdf_preview']['tmp_name'], $target_file)) {
                        $pdf_preview = URLROOT . '/public/uploads/pdf/' . $file_name;
                        if (($this->siteSettings['storage_provider'] ?? 'local') === 'google_drive') {
                            try {
                                require_once APPPATH . 'Helpers/GoogleDrive.php';
                                $mime = 'application/pdf';
                                $driveRes = \App\Helpers\GoogleDrive::uploadWithFallback($target_file, $file_name, $mime, $this->siteSettings);
                                if (!empty($driveRes['url'])) {
                                    $pdf_preview = $driveRes['url'];
                                    @unlink($target_file);
                                }
                            } catch (\Exception $e) {}
                        }
                    }
                }
            }

            $data = [
                'category_id' => $_POST['category_id'],
                'title' => $_POST['title'],
                'description' => $_POST['description'],
                'price' => $_POST['price'],
                'sale_price' => !empty($_POST['sale_price']) ? $_POST['sale_price'] : null,
                'delivery_charge' => !empty($_POST['delivery_charge']) ? floatval($_POST['delivery_charge']) : 0.00,
                'image' => $image_url,
                'pdf_preview' => $pdf_preview,
                'author' => !empty($_POST['author']) ? $_POST['author'] : null,
                'publisher' => !empty($_POST['publisher']) ? $_POST['publisher'] : null,
                'isbn' => !empty($_POST['isbn']) ? $_POST['isbn'] : null,
                'edition' => !empty($_POST['edition']) ? $_POST['edition'] : null,
                'pages' => !empty($_POST['pages']) ? $_POST['pages'] : null,
                'country' => !empty($_POST['country']) ? $_POST['country'] : null,
                'language' => !empty($_POST['language']) ? $_POST['language'] : null,
                'stock' => $_POST['stock'],
                'status' => $_POST['status']
            ];
            if ($productModel->updateProduct($id, $data)) {
                header('Location: ' . URLROOT . '/admin/products');
                exit;
            }
        }
        $product = $productModel->getProductById($id);
        $categories = $productModel->getCategories();
        if (!is_file(APPPATH . 'Views/admin/edit_product.php')) { header('Location: ' . URLROOT . '/admin'); exit; }
        $this->view('admin/edit_product', [
            'product' => $product,
            'categories' => $categories,
            'current_page' => 'products',
            'settings' => $this->siteSettings
        ]);
    }

    public function delete_product($id) {
        $productModel = $this->model('ProductModel');
        if ($productModel->deleteProduct($id)) {
            header('Location: ' . URLROOT . '/admin/products');
            exit;
        }
    }

    // E-Commerce Categories CRUD
    public function product_categories() {
        $productModel = $this->model('ProductModel');
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name = $_POST['name'];
            $slug = strtolower(str_replace(' ', '-', $name));
            if ($productModel->addCategory(['name' => $name, 'slug' => $slug])) {
                header('Location: ' . URLROOT . '/admin/product_categories');
                exit;
            }
        }
        $categories = $productModel->getCategories();
        if (!is_file(APPPATH . 'Views/admin/product_categories.php')) { header('Location: ' . URLROOT . '/admin'); exit; }
        $this->view('admin/product_categories', [
            'categories' => $categories,
            'current_page' => 'product_categories',
            'settings' => $this->siteSettings
        ]);
    }

    public function delete_product_category($id) {
        $productModel = $this->model('ProductModel');
        if ($productModel->deleteCategory($id)) {
            header('Location: ' . URLROOT . '/admin/product_categories');
            exit;
        }
    }

    // E-Commerce Orders Log
    public function orders() {
        if (!is_file(APPPATH . 'Views/admin/orders.php')) { header('Location: ' . URLROOT . '/admin'); exit; }
        $orderModel = $this->model('OrderModel');
        $orders = $orderModel->getOrders();
        if (!is_file(APPPATH . 'Views/admin/orders.php')) { header('Location: ' . URLROOT . '/admin'); exit; }
        $this->view('admin/orders', [
            'orders' => $orders,
            'current_page' => 'orders',
            'settings' => $this->siteSettings
        ]);
    }

    public function order_detail($id) {
        if (!is_file(APPPATH . 'Views/admin/order_detail.php')) { header('Location: ' . URLROOT . '/admin'); exit; }
        $orderModel = $this->model('OrderModel');
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['status'])) {
            $orderModel->updateOrderStatus($id, $_POST['status']);
            header('Location: ' . URLROOT . '/admin/order_detail/' . $id);
            exit;
        }
        $order = $orderModel->getOrderById($id);
        $items = $orderModel->getOrderItems($id);
        if (!is_file(APPPATH . 'Views/admin/order_detail.php')) { header('Location: ' . URLROOT . '/admin'); exit; }
        $this->view('admin/order_detail', [
            'order' => $order,
            'items' => $items,
            'current_page' => 'orders',
            'settings' => $this->siteSettings
        ]);
    }

    public function donations() {
        $adminModel = $this->model('AdminModel');
        $donations = $adminModel->getDonations();
        
        $data = [
            'title' => 'Donation Logs',
            'donations' => $donations,
            'current_page' => 'donations',
            'settings' => $this->siteSettings
        ];
        
        if (isset($_SESSION['success'])) {
            $data['success'] = $_SESSION['success'];
            unset($_SESSION['success']);
        }
        
        $this->view('admin/donations', $data);
    }

    public function update_donation_status($id) {
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['status'])) {
            $adminModel = $this->model('AdminModel');
            $adminModel->updateDonationStatus($id, $_POST['status']);
            $_SESSION['success'] = 'Donation status updated successfully';
        }
        header('Location: ' . URLROOT . '/admin/donations');
        exit;
    }

    public function delete_donation($id) {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $adminModel = $this->model('AdminModel');
            if ($adminModel->deleteDonation($id)) {
                $_SESSION['success'] = 'Donation deleted successfully';
            }
        }
        header('Location: ' . URLROOT . '/admin/donations');
        exit;
    }

    public function bulk_donations() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $action = $_POST['action'] ?? '';
            $ids = $_POST['donation_ids'] ?? [];
            if (!empty($ids) && is_array($ids)) {
                $ids = array_map('intval', $ids);
                $adminModel = $this->model('AdminModel');
                if ($action === 'delete') {
                    if ($adminModel->bulkDeleteDonations($ids)) {
                        $_SESSION['success'] = 'Selected donations deleted successfully';
                    }
                } elseif ($action === 'completed') {
                    if ($adminModel->bulkUpdateDonationsStatus($ids, 'completed')) {
                        $_SESSION['success'] = 'Selected donations marked as completed';
                    }
                } elseif ($action === 'failed') {
                    if ($adminModel->bulkUpdateDonationsStatus($ids, 'failed')) {
                        $_SESSION['success'] = 'Selected donations marked as failed';
                    }
                }
            }
        }
        header('Location: ' . URLROOT . '/admin/donations');
        exit;
    }

    public function faqs() {
        $adminModel = $this->model('AdminModel');
        $faqs = $adminModel->getFaqs();
        $this->view('admin/faqs', [
            'faqs' => $faqs,
            'current_page' => 'faqs',
            'settings' => $this->siteSettings
        ]);
    }

    public function add_faq() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $adminModel = $this->model('AdminModel');
            $data = [
                'question' => $_POST['question'],
                'answer' => $_POST['answer'],
                'status' => $_POST['status'],
                'order_index' => $_POST['order_index']
            ];
            if ($adminModel->addFaq($data)) {
                header('Location: ' . URLROOT . '/admin/faqs');
                exit;
            }
        }
        $this->view('admin/add_faq', ['settings' => $this->siteSettings]);
    }

    public function edit_faq($id) {
        $adminModel = $this->model('AdminModel');
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'question' => $_POST['question'],
                'answer' => $_POST['answer'],
                'status' => $_POST['status'],
                'order_index' => $_POST['order_index']
            ];
            if ($adminModel->updateFaq($id, $data)) {
                header('Location: ' . URLROOT . '/admin/faqs');
                exit;
            }
        }
        $faq = $adminModel->getFaqById($id);
        $this->view('admin/edit_faq', [
            'faq' => $faq,
            'settings' => $this->siteSettings
        ]);
    }

    public function delete_faq($id) {
        $adminModel = $this->model('AdminModel');
        if ($adminModel->deleteFaq($id)) {
            header('Location: ' . URLROOT . '/admin/faqs');
            exit;
        }
    }

    public function delivery_charges() {
        $adminModel = $this->model('AdminModel');
        $charges = $adminModel->getDeliveryCharges();
        
        if (!is_file(APPPATH . 'Views/admin/delivery_charges.php')) { header('Location: ' . URLROOT . '/admin'); exit; }
        $this->view('admin/delivery_charges', [
            'title' => 'Delivery Charges',
            'charges' => $charges,
            'current_page' => 'delivery_charges',
            'settings' => $this->siteSettings
        ]);
    }

    public function add_delivery_charge() {
        $adminModel = $this->model('AdminModel');
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $location = trim($_POST['location']);
            $team = !empty($_POST['team']) ? trim($_POST['team']) : 'Default';
            $charge = floatval($_POST['charge']);

            if (!empty($location)) {
                $adminModel->addDeliveryCharge($location, $team, $charge);
                header('Location: ' . URLROOT . '/admin/delivery_charges?msg=added');
                exit;
            }
        }
        if (!is_file(APPPATH . 'Views/admin/add_delivery_charge.php')) { header('Location: ' . URLROOT . '/admin'); exit; }
        $this->view('admin/add_delivery_charge', [
            'title' => 'Add Delivery Charge',
            'current_page' => 'delivery_charges',
            'settings' => $this->siteSettings
        ]);
    }

    public function edit_delivery_charge($id) {
        $adminModel = $this->model('AdminModel');
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $location = trim($_POST['location']);
            $team = !empty($_POST['team']) ? trim($_POST['team']) : 'Default';
            $charge = floatval($_POST['charge']);

            if (!empty($location)) {
                $adminModel->updateDeliveryCharge($id, $location, $team, $charge);
                header('Location: ' . URLROOT . '/admin/delivery_charges?msg=updated');
                exit;
            }
        }
        $charge_rule = $adminModel->getDeliveryChargeById($id);
        if (!is_file(APPPATH . 'Views/admin/edit_delivery_charge.php')) { header('Location: ' . URLROOT . '/admin'); exit; }
        $this->view('admin/edit_delivery_charge', [
            'title' => 'Edit Delivery Charge',
            'charge' => $charge_rule,
            'current_page' => 'delivery_charges',
            'settings' => $this->siteSettings
        ]);
    }

    public function delete_delivery_charge($id) {
        $adminModel = $this->model('AdminModel');
        $adminModel->deleteDeliveryCharge($id);
        header('Location: ' . URLROOT . '/admin/delivery_charges?msg=deleted');
        exit;
    }

    // User Questions Management
    public function questions() {
        $questions = $this->adminModel->getUserQuestions(null);
        
        foreach ($questions as &$q) {
            $q['pending_answers'] = $this->adminModel->getQuestionAnswers($q['id'], 'pending');
        }

        $categories = $this->adminModel->getQuestionCategories();
        
        $this->view('admin/questions', [
            'title'        => 'User Questions',
            'questions'    => $questions,
            'categories'   => $categories,
            'current_page' => 'questions',
            'settings'     => $this->siteSettings
        ]);
    }

    public function add_question() {
        $adminModel = $this->model('AdminModel');

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name = trim($_POST['name'] ?? 'এডমিন');
            $email = trim($_POST['email'] ?? ($this->siteSettings['site_email'] ?? 'admin@nur-lab.com'));
            $question = trim($_POST['question'] ?? '');
            $category_id = !empty($_POST['category_id']) ? (int)$_POST['category_id'] : null;
            $answer = trim($_POST['answer'] ?? '');
            $status = !empty($answer) ? 'answered' : ((isset($_POST['status']) && $_POST['status'] === 'answered') ? 'answered' : 'pending');
            $answered_at = ($status === 'answered') ? date('Y-m-d H:i:s') : null;

            if (!empty($question)) {
                $pdo = \Config\Database::pdoConnect();
                $stmt = $pdo->prepare("INSERT INTO user_questions (name, email, question, answer, category_id, status, answered_at, created_at) VALUES (:name, :email, :question, :answer, :category_id, :status, :answered_at, NOW())");
                $stmt->execute([
                    'name'        => !empty($name) ? $name : 'এডমিন',
                    'email'       => !empty($email) ? $email : 'admin@nur-lab.com',
                    'question'    => $question,
                    'answer'      => !empty($answer) ? $answer : null,
                    'category_id' => $category_id,
                    'status'      => $status,
                    'answered_at' => $answered_at
                ]);
                $newQId = (int)$pdo->lastInsertId();
                \App\Helpers\Cache::clear();

                if ($status === 'answered' && !empty($answer) && $newQId > 0) {
                    try {
                        require_once APPPATH . 'Helpers/NotifyHelper.php';
                        \App\Helpers\NotifyHelper::notifyQuestionAnswered(
                            ['id' => $newQId, 'name' => $name, 'email' => $email, 'question' => $question],
                            $answer,
                            $this->siteSettings
                        );
                    } catch (\Throwable $e) {
                        error_log('add_question notification error: ' . $e->getMessage());
                    }
                }

                header('Location: ' . URLROOT . '/admin/questions?msg=added');
                exit;
            }
        }

        $categories = $adminModel->getQuestionCategories();
        $this->view('admin/add_question', [
            'title'        => 'নতুন প্রশ্ন যোগ করুন',
            'categories'   => $categories,
            'current_page' => 'questions',
            'settings'     => $this->siteSettings
        ]);
    }

    public function answer_question($id) {
        $question = $this->adminModel->getUserQuestionById($id);
        if (!$question) {
            header('Location: ' . URLROOT . '/admin/questions');
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $answer = trim($_POST['answer']);
            if (!empty($answer)) {
                $this->adminModel->answerUserQuestion($id, $answer);

                // Send email notification to user
                $protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https://' : 'http://';
                $host = $_SERVER['HTTP_HOST'];
                $question_url = $protocol . $host . URLROOT . '/question/' . $id;

                $subject = "আপনার প্রশ্নের উত্তর দেওয়া হয়েছে - " . ($this->siteSettings['site_title'] ?? 'Islamic News Portal');
                $message = "
                <div style='font-family: Arial, sans-serif; max-width: 600px; margin: 0 auto; padding: 20px; border: 1px solid #e2e8f0; border-radius: 12px;'>
                    <h2 style='color: #0b7c4d; text-align: center;'>" . htmlspecialchars($this->siteSettings['site_title'] ?? 'Islamic News Portal') . "</h2>
                    <p>আসসালামু আলাইকুম <strong>" . htmlspecialchars($question['name']) . "</strong>,</p>
                    <p>আপনার পাঠানো প্রশ্নটির উত্তর দেওয়া হয়েছে।</p>
                    
                    <div style='background: #f8fafc; padding: 15px; border-radius: 8px; margin: 20px 0; border-left: 4px solid #0b7c4d;'>
                        <strong>আপনার প্রশ্ন:</strong><br>
                        " . nl2br(htmlspecialchars($question['question'])) . "
                    </div>

                    <div style='background: #f8fafc; padding: 15px; border-radius: 8px; margin: 20px 0; border-left: 4px solid #2563eb;'>
                        <strong>উত্তর:</strong><br>
                        " . $answer . "
                    </div>

                    <p style='text-align: center; margin: 30px 0;'>
                        <a href='" . $question_url . "' style='background: #0b7c4d; color: white; padding: 12px 25px; border-radius: 50px; text-decoration: none; font-weight: bold;'>উত্তরটি দেখতে এখানে ক্লিক করুন</a>
                    </p>

                    <p style='color: #64748b; font-size: 0.95rem;'>যদি উপরের বাটনটি কাজ না করে, তবে নিচের লিংকটি কপি করে আপনার ব্রাউজারে প্রবেশ করান:</p>
                    <p style='word-break: break-all; font-size: 0.9rem; color: #0b7c4d;'><a href='" . $question_url . "'>" . $question_url . "</a></p>
                    
                    <hr style='border: none; border-top: 1px solid #eee; margin: 25px 0;'>
                    <p style='font-size: 0.8rem; color: #94a3b8; text-align: center;'>ধন্যবাদান্তে,<br>" . htmlspecialchars($this->siteSettings['site_title'] ?? 'Islamic News Portal') . "</p>
                </div>";

                try {
                    \App\Helpers\Mailer::sendAsync($question['email'], $subject, $message, $this->siteSettings);
                } catch (\Exception $e) {
                    // Ignore mail error on local environment
                }

                // In-panel notification for the logged-in asker
                try {
                    require_once APPPATH . 'Helpers/NotifyHelper.php';
                    $nUserId = \App\Helpers\NotifyHelper::resolveUserId($question);
                    if ($nUserId > 0) {
                        $preview = trim(preg_replace('/\s+/u', ' ', strip_tags((string)$answer)));
                        \App\Helpers\NotifyHelper::add(
                            $nUserId,
                            'আপনার প্রশ্নের উত্তর দেওয়া হয়েছে',
                            mb_substr($preview, 0, 220),
                            URLROOT . '/question/' . (int)$id,
                            'question_answered'
                        );
                    }
                } catch (\Throwable $e) {
                    error_log('Answer notification error: ' . $e->getMessage());
                }

                header('Location: ' . URLROOT . '/admin/questions?msg=answered');
                exit;
            }
        }

        $answers = $this->adminModel->getQuestionAnswers($id);

        $this->view('admin/answer_question', [
            'title' => 'Answer Question',
            'question' => $question,
            'answers' => $answers,
            'current_page' => 'questions',
            'settings' => $this->siteSettings
        ]);
    }

    public function approve_question($id) {
        $this->adminModel->answerUserQuestion($id, '');
        header('Location: ' . URLROOT . '/admin/questions?msg=answered');
        exit;
    }

    public function delete_question($id) {
        $this->adminModel->deleteUserQuestion($id);
        header('Location: ' . URLROOT . '/admin/questions?msg=deleted');
        exit;
    }

    public function bulk_questions() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $action = $_POST['action'] ?? '';
            $ids = $_POST['question_ids'] ?? [];
            if (!empty($ids) && is_array($ids)) {
                $ids = array_map('intval', $ids);
                if ($action === 'delete') {
                    $this->adminModel->bulkDeleteUserQuestions($ids);
                    header('Location: ' . URLROOT . '/admin/questions?msg=deleted');
                    exit;
                } elseif ($action === 'approve') {
                    $this->adminModel->bulkApproveUserQuestions($ids);
                    header('Location: ' . URLROOT . '/admin/questions?msg=approved');
                    exit;
                }
            }
        }
        header('Location: ' . URLROOT . '/admin/questions');
        exit;
    }

    // Question Categories CRUD
    public function question_categories() {
        $adminModel = $this->model('AdminModel');
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name = trim($_POST['name'] ?? '');
            $slug = trim($_POST['slug'] ?? '');
            if (empty($slug)) {
                $slug = trim(preg_replace('~[^\p{L}\p{N}\p{M}]+~u', '-', mb_strtolower($name, 'UTF-8')), '-');
            } else {
                $slug = trim(preg_replace('~[^\p{L}\p{N}\p{M}]+~u', '-', mb_strtolower($slug, 'UTF-8')), '-');
            }
            if (!empty($name)) {
                $adminModel->addQuestionCategory($name, $slug);
                \App\Helpers\Cache::clear();
                header('Location: ' . URLROOT . '/admin/question_categories?msg=added');
                exit;
            }
        }
        $categories = $adminModel->getQuestionCategories();
        $this->view('admin/question_categories', [
            'categories' => $categories,
            'current_page' => 'question_categories',
            'settings' => $this->siteSettings
        ]);
    }

    public function edit_question_category($id) {
        $adminModel = $this->model('AdminModel');
        $category = $adminModel->getQuestionCategoryById($id);
        if (!$category) {
            header('Location: ' . URLROOT . '/admin/question_categories');
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name = trim($_POST['name'] ?? '');
            $slug = trim($_POST['slug'] ?? '');
            if (empty($slug)) {
                $slug = trim(preg_replace('~[^\p{L}\p{N}\p{M}]+~u', '-', mb_strtolower($name, 'UTF-8')), '-');
            } else {
                $slug = trim(preg_replace('~[^\p{L}\p{N}\p{M}]+~u', '-', mb_strtolower($slug, 'UTF-8')), '-');
            }
            if (!empty($name)) {
                $adminModel->updateQuestionCategory($id, $name, $slug);
                \App\Helpers\Cache::clear();
                header('Location: ' . URLROOT . '/admin/question_categories?msg=updated');
                exit;
            }
        }

        $this->view('admin/edit_question_category', [
            'category' => $category,
            'current_page' => 'question_categories',
            'settings' => $this->siteSettings
        ]);
    }

    public function delete_question_category($id) {
        $adminModel = $this->model('AdminModel');
        $adminModel->deleteQuestionCategory($id);
        \App\Helpers\Cache::clear();
        header('Location: ' . URLROOT . '/admin/question_categories?msg=deleted');
        exit;
    }

    // Guest Answers Approval & Moderation
    public function approve_answer($id) {
        $adminModel = $this->model('AdminModel');
        $answer = $adminModel->getQuestionAnswerById($id);
        if (!$answer) {
            header('Location: ' . URLROOT . '/admin/questions');
            exit;
        }

        $adminModel->approveQuestionAnswer($id);

        // Notify asker if email exists
        $question = $adminModel->getUserQuestionById($answer['question_id']);
        if ($question) {
            if ($question['status'] === 'pending') {
                $adminModel->answerUserQuestion($question['id'], 'অন্যান্য উত্তর দেখুন।');
            }

            $protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https://' : 'http://';
            $host = $_SERVER['HTTP_HOST'];
            $question_url = $protocol . $host . URLROOT . '/question/' . $question['id'];

            $subject = "আপনার প্রশ্নের একটি নতুন উত্তর অ্যাপ্রুভ করা হয়েছে - " . ($this->siteSettings['site_title'] ?? 'Islamic News Portal');
            $message = "
            <div style='font-family: Arial, sans-serif; max-width: 600px; margin: 0 auto; padding: 20px; border: 1px solid #e2e8f0; border-radius: 12px;'>
                <h2 style='color: #0b7c4d; text-align: center;'>" . htmlspecialchars($this->siteSettings['site_title'] ?? 'Islamic News Portal') . "</h2>
                <p>আসসালামু আলাইকুম <strong>" . htmlspecialchars($question['name']) . "</strong>,</p>
                <p>আপনার পাঠানো প্রশ্নটির একটি নতুন উত্তর এডমিন প্যানেল থেকে অ্যাপ্রুভ করা হয়েছে।</p>
                
                <div style='background: #f8fafc; padding: 15px; border-radius: 8px; margin: 20px 0; border-left: 4px solid #0b7c4d;'>
                    <strong>আপনার প্রশ্ন:</strong><br>
                    " . nl2br(htmlspecialchars($question['question'])) . "
                </div>

                <div style='background: #f8fafc; padding: 15px; border-radius: 8px; margin: 20px 0; border-left: 4px solid #2563eb;'>
                    <strong>নতুন উত্তর (অ্যাপ্রুভকৃত):</strong><br>
                    " . nl2br(htmlspecialchars($answer['answer'])) . "
                </div>

                <p style='text-align: center; margin: 30px 0;'>
                    <a href='" . $question_url . "' style='background: #0b7c4d; color: white; padding: 12px 25px; border-radius: 50px; text-decoration: none; font-weight: bold;'>উত্তরটি দেখতে এখানে ক্লিক করুন</a>
                </p>

                <p style='color: #64748b; font-size: 0.95rem;'>যদি উপরের বাটনটি কাজ না করে, তবে নিচের লিংকটি কপি করে আপনার ব্রাউজারে প্রবেশ করান:</p>
                <p style='word-break: break-all; font-size: 0.9rem; color: #0b7c4d;'><a href='" . $question_url . "'>" . $question_url . "</a></p>
                
                <hr style='border: none; border-top: 1px solid #eee; margin: 25px 0;'>
                <p style='font-size: 0.8rem; color: #94a3b8; text-align: center;'>ধন্যবাদান্তে,<br>" . htmlspecialchars($this->siteSettings['site_title'] ?? 'Islamic News Portal') . "</p>
            </div>";

            try {
                \App\Helpers\Mailer::sendAsync($question['email'], $subject, $message, $this->siteSettings);
            } catch (\Exception $e) {
                // Ignore mail error
            }

            // In-panel notification for the logged-in asker
            try {
                require_once APPPATH . 'Helpers/NotifyHelper.php';
                $nUserId = \App\Helpers\NotifyHelper::resolveUserId($question);
                if ($nUserId > 0) {
                    $preview = trim(preg_replace('/\s+/u', ' ', strip_tags((string)$answer['answer'])));
                    \App\Helpers\NotifyHelper::add(
                        $nUserId,
                        'আপনার প্রশ্নে একটি নতুন উত্তর অনুমোদিত হয়েছে',
                        mb_substr($preview, 0, 220),
                        URLROOT . '/question/' . (int)$question['id'],
                        'question_answered'
                    );
                }
            } catch (\Throwable $e) {
                error_log('Approve answer notification error: ' . $e->getMessage());
            }
        }

        $redirect = isset($_GET['redirect']) ? $_GET['redirect'] : 'answer_question/' . $answer['question_id'];
        header('Location: ' . URLROOT . '/admin/' . $redirect . (strpos($redirect, '?') !== false ? '&' : '?') . 'msg=approved');
        exit;
    }

    public function edit_answer($id) {
        $adminModel = $this->model('AdminModel');
        $answer = $adminModel->getQuestionAnswerById($id);
        if (!$answer) {
            header('Location: ' . URLROOT . '/admin/questions');
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $new_answer = trim($_POST['answer']);
            if (!empty($new_answer)) {
                $adminModel->updateQuestionAnswer($id, $new_answer);
                $redirect = isset($_GET['redirect']) ? $_GET['redirect'] : 'answer_question/' . $answer['question_id'];
                header('Location: ' . URLROOT . '/admin/' . $redirect . (strpos($redirect, '?') !== false ? '&' : '?') . 'msg=updated');
                exit;
            }
        }

        $this->view('admin/edit_answer', [
            'answer' => $answer,
            'current_page' => 'questions',
            'settings' => $this->siteSettings
        ]);
    }

    public function delete_answer($id) {
        $adminModel = $this->model('AdminModel');
        $answer = $adminModel->getQuestionAnswerById($id);
        if ($answer) {
            $adminModel->deleteQuestionAnswer($id);
            $redirect = isset($_GET['redirect']) ? $_GET['redirect'] : 'answer_question/' . $answer['question_id'];
            $msg = ($redirect === 'questions') ? 'ans_deleted' : 'deleted';
            header('Location: ' . URLROOT . '/admin/' . $redirect . (strpos($redirect, '?') !== false ? '&' : '?') . 'msg=' . $msg);
            exit;
        }
        header('Location: ' . URLROOT . '/admin/questions');
        exit;
    }

    public function send_test_email() {
        header('Content-Type: application/json');

        if (empty($_SESSION['admin_id']) && empty($_COOKIE['admin_remember'])) {
            echo json_encode(['success' => false, 'message' => 'অননুমোদিত অনুরোধ। আগে অ্যাডমিন হিসেবে লগইন করুন।']);
            exit;
        }
        
        $json = file_get_contents('php://input');
        $data = json_decode((string)$json, true);
        if (!is_array($data) || empty($data)) {
            $data = $_POST;
        }
        if (!is_array($data)) { $data = []; }

        // Some setups consume the raw body before the controller runs; fall back to CI's parsed input.
        if (empty($data['test_email'])) {
            try {
                $req = service('request');
                $fromReq = $req->getJSON(true);
                if (is_array($fromReq) && !empty($fromReq['test_email'])) {
                    $data = $fromReq;
                }
            } catch (\Throwable $e) {}
        }
        
        $to = trim($data['test_email'] ?? '');
        
        if (empty($to)) {
            echo json_encode(['success' => false, 'message' => 'অনুগ্রহ করে একটি সঠিক ইমেইল ঠিকানা প্রদান করুন।']);
            exit;
        }
        
        $settings = [
            'mail_method'    => $data['mail_method'] ?? 'smtp',
            'mail_from_email'=> $data['mail_from_email'] ?? '',
            'smtp_host'      => $data['smtp_host'] ?? '',
            'smtp_port'      => $data['smtp_port'] ?? '',
            'smtp_user'      => $data['smtp_user'] ?? '',
            'smtp_pass'      => $data['smtp_pass'] ?? '',
            'smtp_encryption'=> $data['smtp_encryption'] ?? '',
            'smtp_from_name' => $data['smtp_from_name'] ?? '',
            'site_title'     => $this->siteSettings['site_title'] ?? 'Response with Nur-Lab'
        ];
        
        $subject = "মেইল সার্ভার টেস্ট (SMTP Live Connection Test)";
        $message = "
        <div style='font-family: Arial, sans-serif; padding: 20px; border: 1px solid #eee; border-radius: 10px; max-width: 500px; margin: 0 auto;'>
            <h2 style='color: #10b981; text-align: center;'>" . htmlspecialchars($settings['site_title']) . "</h2>
            <p>আসসালামু আলাইকুম,</p>
            <p>আপনার মেইল সার্ভার কনফিগারেশন সফলভাবে কাজ করছে! এটি একটি লাইভ টেস্ট ইমেইল।</p>
            <hr style='border: none; border-top: 1px solid #eee; margin: 20px 0;'>
            <p style='font-size: 0.8rem; color: #94a3b8; text-align: center;'>ধন্যবাদান্তে,<br>" . htmlspecialchars($settings['site_title']) . "</p>
        </div>";
        
        try {
            if (\App\Helpers\Mailer::send($to, $subject, $message, $settings)) {
                echo json_encode(['success' => true, 'message' => 'টেস্ট ইমেইল সফলভাবে পাঠানো হয়েছে! অনুগ্রহ করে ' . htmlspecialchars($to) . ' ঠিকানার ইনবক্স বা স্প্যাম ফোল্ডার চেক করুন।']);
            } else {
                echo json_encode(['success' => false, 'message' => 'টেস্ট মেইল পাঠাতে ব্যর্থ হয়েছে! আপনার SMTP হোস্ট, পোর্ট, ইউজারনেম বা পাসওয়ার্ড চেক করুন।']);
            }
        } catch (\Exception $e) {
            echo json_encode(['success' => false, 'message' => 'SMTP সংযোগ ত্রুটি: ' . $e->getMessage()]);
        }
        exit;
    }

    public function gdrive_oauth_init() {
        $clientId = trim($this->siteSettings['gdrive_oauth_client_id'] ?? '');
        $clientSecret = trim($this->siteSettings['gdrive_oauth_client_secret'] ?? '');

        if (empty($clientId) || empty($clientSecret)) {
            $_SESSION['flash_error'] = 'দয়া করে প্রথমে Google OAuth Client ID এবং Client Secret কনফিগার করুন।';
            header('Location: ' . URLROOT . '/admin/storage_settings');
            exit;
        }

        $protocol = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https://' : 'http://';
        $redirectUri = $protocol . ($_SERVER['HTTP_HOST'] ?? 'response.nur-lab.com') . '/admin/gdrive_oauth_callback';
        $state = bin2hex(random_bytes(16));
        $_SESSION['gdrive_oauth_state'] = $state;

        $params = [
            'client_id'             => $clientId,
            'redirect_uri'          => $redirectUri,
            'response_type'         => 'code',
            'scope'                 => 'https://www.googleapis.com/auth/drive https://www.googleapis.com/auth/userinfo.email https://www.googleapis.com/auth/userinfo.profile',
            'access_type'           => 'offline',
            'prompt'                => 'consent select_account',
            'state'                 => $state
        ];

        $authUrl = 'https://accounts.google.com/o/oauth2/v2/auth?' . http_build_query($params);
        header('Location: ' . $authUrl);
        exit;
    }

    public function gdrive_oauth_callback() {
        $code = $_GET['code'] ?? '';
        $state = $_GET['state'] ?? '';
        $error = $_GET['error'] ?? '';

        if (!empty($error)) {
            $_SESSION['flash_error'] = 'গুগল ড্রাইভ অথোরাইজেশন বাতিল হয়েছে: ' . htmlspecialchars($error);
            header('Location: ' . URLROOT . '/admin/storage_settings');
            exit;
        }

        if (empty($code)) {
            $_SESSION['flash_error'] = 'অথোরাইজেশন কোড পাওয়া যায়নি। আবার চেষ্টা করুন।';
            header('Location: ' . URLROOT . '/admin/storage_settings');
            exit;
        }
        unset($_SESSION['gdrive_oauth_state']);

        $clientId = trim($this->siteSettings['gdrive_oauth_client_id'] ?? '');
        $clientSecret = trim($this->siteSettings['gdrive_oauth_client_secret'] ?? '');
        // Ensure redirectUri matches exact origin of current request (http vs https)
        $redirectUri = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off' ? 'https://' : 'http://') . ($_SERVER['HTTP_HOST'] ?? 'response.nur-lab.com') . '/admin/gdrive_oauth_callback';

        // Exchange authorization code for tokens
        $ch = curl_init('https://oauth2.googleapis.com/token');
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query([
            'code'          => $code,
            'client_id'     => $clientId,
            'client_secret' => $clientSecret,
            'redirect_uri'  => $redirectUri,
            'grant_type'    => 'authorization_code'
        ]));
        curl_setopt($ch, CURLOPT_TIMEOUT, 20);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        $resp = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        $tokens = json_decode($resp, true);
        if ($httpCode !== 200 || empty($tokens['refresh_token'])) {
            $errMsg = $tokens['error_description'] ?? ($tokens['error'] ?? ('HTTP ' . $httpCode . ' ' . $resp));
            $_SESSION['flash_error'] = 'গুগল ড্রাইভ টোকেন এরর: ' . $errMsg;
            header('Location: ' . URLROOT . '/admin/storage_settings');
            exit;
        }

        $refreshToken = $tokens['refresh_token'];
        $accessToken = $tokens['access_token'] ?? '';

        // Get user profile email
        $userEmail = 'Google Account';
        $userName = 'Google User';
        if ($accessToken) {
            $ch = curl_init('https://www.googleapis.com/oauth2/v2/userinfo');
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_HTTPHEADER, ['Authorization: Bearer ' . $accessToken]);
            curl_setopt($ch, CURLOPT_TIMEOUT, 10);
            curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
            $uResp = curl_exec($ch);
            curl_close($ch);
            $uData = json_decode($uResp, true);
            if (!empty($uData['email'])) {
                $userEmail = $uData['email'];
                $userName = $uData['name'] ?? $userEmail;
            }
        }

        // Auto-create / ensure root upload folder in user's Drive
        require_once APPPATH . 'Helpers/GoogleDrive.php';
        $tempDriveConfig = [
            'id'            => 'temp_oauth',
            'auth_type'     => 'oauth2',
            'client_id'     => $clientId,
            'client_secret' => $clientSecret,
            'refresh_token' => $refreshToken
        ];

        $folderName = 'Response Records Storage';
        $autoFolderId = '';
        try {
            $autoFolderId = \App\Helpers\GoogleDrive::createFolder($folderName, $tempDriveConfig);
        } catch (\Exception $e) {
            error_log("Failed to auto-create folder: " . $e->getMessage());
        }

        // Add this new drive to existing drives list
        $drivesJson = $this->siteSettings['google_drives'] ?? '[]';
        $drives = json_decode($drivesJson, true) ?: [];

        // Set as default drive and make sure storage provider is set to google_drive
        foreach ($drives as &$d) {
            $d['is_default'] = 0;
        }
        unset($d);

        $newDrive = [
            'id'            => 'gdrive_oauth_' . time(),
            'name'          => 'Google Drive (' . $userEmail . ')',
            'auth_type'     => 'oauth2',
            'client_id'     => $clientId,
            'client_secret' => $clientSecret,
            'refresh_token' => $refreshToken,
            'folder_id'     => $autoFolderId,
            'is_default'    => 1,
            'status'        => 'active'
        ];
        $drives[] = $newDrive;

        // Save updated settings using AdminModel
        $this->adminModel->updateSettings([
            'google_drives'    => json_encode($drives, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE),
            'storage_provider' => 'google_drive'
        ]);

        $_SESSION['flash_success'] = "গুগল ড্রাইভ ({$userEmail}) সফলভাবে ১-ক্লিকে যুক্ত ও সক্রিয় হয়েছে! স্বয়ংক্রিয়ভাবে '{$folderName}' ফোল্ডার তৈরি ও কনফিগার করা হয়েছে।";
        header('Location: ' . URLROOT . '/admin/storage_settings');
        exit;
    }

    public function test_gdrive_connection() {
        header('Content-Type: application/json');

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            echo json_encode(['success' => false, 'message' => 'Invalid request method.']);
            exit;
        }

        $json = file_get_contents('php://input');
        $data = json_decode($json, true);
        if (!$data && !empty($_POST)) {
            $data = $_POST;
        }

        if (empty($data)) {
            echo json_encode(['success' => false, 'message' => 'কোনো ড্রাইভ ডাটা পাওয়া যায়নি।']);
            exit;
        }

        try {
            require_once APPPATH . 'Helpers/GoogleDrive.php';
            $res = \App\Helpers\GoogleDrive::testConnection($data);
            if (!empty($res['success'])) {
                echo json_encode([
                    'success'     => true,
                    'message'     => $res['message'] ?? 'গুগল ড্রাইভ সফলভাবে কানেক্ট হয়েছে!',
                    'folder_name' => $res['folder_name'] ?? null
                ]);
            } else {
                echo json_encode([
                    'success' => false,
                    'message' => $res['error'] ?? 'গুগল ড্রাইভ কানেকশন ব্যর্থ হয়েছে।'
                ]);
            }
        } catch (\Exception $e) {
            echo json_encode([
                'success' => false,
                'message' => 'কানেকশন ত্রুটি: ' . $e->getMessage()
            ]);
        }
        exit;
    }

    public function delete_gdrive() {
        header('Content-Type: application/json');

        if (empty($_SESSION['admin_id']) && empty($_SESSION['user_id'])) {
            echo json_encode(['success' => false, 'message' => 'অননুমোদিত অ্যাক্সেস। অনুগ্রহ করে লগইন করুন।']);
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            echo json_encode(['success' => false, 'message' => 'Invalid request method.']);
            exit;
        }

        $json = file_get_contents('php://input');
        $input = json_decode($json, true);
        if (!$input && !empty($_POST)) {
            $input = $_POST;
        }

        $driveId = $input['id'] ?? null;
        $driveIndex = isset($input['index']) ? (int)$input['index'] : null;

        $adminModel = $this->model('AdminModel');
        $settings = $adminModel->getSettings();
        $drives = json_decode($settings['google_drives'] ?? '[]', true) ?: [];

        $found = false;
        if (!empty($driveId)) {
            $newDrives = [];
            foreach ($drives as $d) {
                if (($d['id'] ?? '') === $driveId) {
                    $found = true;
                } else {
                    $newDrives[] = $d;
                }
            }
            $drives = $newDrives;
        }

        if (!$found && $driveIndex !== null && isset($drives[$driveIndex])) {
            array_splice($drives, $driveIndex, 1);
            $found = true;
        }

        // Ensure at least one remaining drive is default
        if (!empty($drives)) {
            $hasDefault = false;
            foreach ($drives as $d) {
                if (!empty($d['is_default'])) {
                    $hasDefault = true;
                    break;
                }
            }
            if (!$hasDefault) {
                $drives[0]['is_default'] = 1;
            }
        }

        $jsonDrives = json_encode(array_values($drives), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
        $adminModel->updateSetting('google_drives', $jsonDrives);
        \App\Helpers\Cache::clear();

        echo json_encode([
            'success' => true,
            'message' => 'গুগল ড্রাইভ অ্যাকাউন্টটি সফলভাবে মুছে ফেলা হয়েছে!',
            'drives'  => array_values($drives)
        ]);
        exit;
    }

    public function sitemap() {
        $adminModel = $this->model('AdminModel');
        $data = [];
        
        // Handle regeneration request
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['generate'])) {
            try {
                $db = \Config\Database::pdoConnect();
                
                // Get all published posts
                $stmt = $db->query("SELECT slug, created_at FROM posts WHERE status = 'published' ORDER BY created_at DESC");
                $posts = $stmt->fetchAll();
                
                // Get all categories
                $stmt = $db->query("SELECT slug FROM categories ORDER BY name ASC");
                $categories = $stmt->fetchAll();
                
                // Get all answered questions
                $stmt = $db->query("SELECT id, question, created_at FROM user_questions WHERE status = 'answered' ORDER BY created_at DESC");
                $questions = $stmt->fetchAll();
                
                // Base static pages
                $staticUrls = [
                    '',
                    'about',
                    'contact',
                    'donate',
                    'join',
                    'ask',
                    'qa',
                    'quran',
                    'hadith',
                    'prophets-tree',
                    'videos',
                    'blog'
                ];
                
                // Start building XML
                $xml = '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
                $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
                
                // Add static pages
                foreach ($staticUrls as $url) {
                    $xml .= '  <url>' . "\n";
                    $xml .= '    <loc>' . URLROOT . ($url !== '' ? '/' . $url : '') . '</loc>' . "\n";
                    $xml .= '    <changefreq>daily</changefreq>' . "\n";
                    $xml .= '    <priority>1.00</priority>' . "\n";
                    $xml .= '  </url>' . "\n";
                }
                
                // Add posts
                foreach ($posts as $post) {
                    $xml .= '  <url>' . "\n";
                    $xml .= '    <loc>' . URLROOT . '/' . htmlspecialchars($post['slug']) . '</loc>' . "\n";
                    $xml .= '    <lastmod>' . date('Y-m-d', strtotime($post['created_at'])) . '</lastmod>' . "\n";
                    $xml .= '    <changefreq>weekly</changefreq>' . "\n";
                    $xml .= '    <priority>0.80</priority>' . "\n";
                    $xml .= '  </url>' . "\n";
                }
                
                // Add post categories
                foreach ($categories as $cat) {
                    $xml .= '  <url>' . "\n";
                    $xml .= '    <loc>' . URLROOT . '/' . htmlspecialchars($cat['slug']) . '</loc>' . "\n";
                    $xml .= '    <changefreq>weekly</changefreq>' . "\n";
                    $xml .= '    <priority>0.70</priority>' . "\n";
                    $xml .= '  </url>' . "\n";
                }
                
                // Add questions
                foreach ($questions as $q) {
                    $trimmed_question = mb_strimwidth($q['question'], 0, 100);
                    $correct_slug = trim(preg_replace('~[^\p{L}\p{N}\p{M}]+~u', '-', mb_strtolower($trimmed_question, 'UTF-8')), '-');
                    
                    $xml .= '  <url>' . "\n";
                    $xml .= '    <loc>' . URLROOT . '/question/' . $q['id'] . '/' . urlencode($correct_slug) . '</loc>' . "\n";
                    $xml .= '    <lastmod>' . date('Y-m-d', strtotime($q['created_at'])) . '</lastmod>' . "\n";
                    $xml .= '    <changefreq>weekly</changefreq>' . "\n";
                    $xml .= '    <priority>0.64</priority>' . "\n";
                    $xml .= '  </url>' . "\n";
                }
                
                $xml .= '</urlset>';
                
                // Write XML to root directory (htdocs/response.nur-lab.com/sitemap.xml)
                if (file_put_contents(APPROOT . '/../sitemap.xml', $xml)) {
                    $data['success'] = 'Sitemap (sitemap.xml) generated successfully!';
                } else {
                    $data['error'] = 'Could not write sitemap.xml. Check file permissions.';
                }
            } catch (\Exception $e) {
                $data['error'] = 'Error generating sitemap: ' . $e->getMessage();
            }
        }
        
        // Fetch sitemap stats for viewing
        $data['sitemap_exists'] = file_exists(APPROOT . '/../sitemap.xml');
        if ($data['sitemap_exists']) {
            $data['sitemap_last_modified'] = date("Y-m-d H:i:s", filemtime(APPROOT . '/../sitemap.xml'));
            $data['sitemap_size'] = round(filesize(APPROOT . '/../sitemap.xml') / 1024, 2) . ' KB';
        } else {
            $data['sitemap_last_modified'] = 'Never';
            $data['sitemap_size'] = '0 KB';
        }
        
        try {
            $db = \Config\Database::pdoConnect();
            $data['count_posts'] = $db->query("SELECT COUNT(*) FROM posts WHERE status = 'published'")->fetchColumn();
            $data['count_categories'] = $db->query("SELECT COUNT(*) FROM categories")->fetchColumn();
            $data['count_questions'] = $db->query("SELECT COUNT(*) FROM user_questions WHERE status = 'answered'")->fetchColumn();
        } catch (\Exception $ex) {
            $data['count_posts'] = 0;
            $data['count_categories'] = 0;
            $data['count_questions'] = 0;
        }
        
        $data['settings'] = $this->siteSettings;
        $data['current_page'] = 'sitemap';
        
        $this->view('admin/sitemap', $data);
    }

    public function restore_db() {
        set_time_limit(0);
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['backup_file'])) {
            $file = $_FILES['backup_file'];
            
            if ($file['error'] !== UPLOAD_ERR_OK) {
                $_SESSION['restore_error'] = 'File upload failed with error code ' . $file['error'];
                header('Location: ' . URLROOT . '/admin/backup');
                exit;
            }
            
            $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
            if (strtolower($ext) !== 'sql') {
                $_SESSION['restore_error'] = 'Invalid file type. Only .sql files are allowed.';
                header('Location: ' . URLROOT . '/admin/backup');
                exit;
            }
            
            try {
                $dbConfig = config('Database')->default;
                $dbUser = $dbConfig['username'] ?? 'root';
                $dbPass = $dbConfig['password'] ?? '';
                $dbName = $dbConfig['database'] ?? 'response';
                $dbHost = $dbConfig['hostname'] ?? 'localhost';
                
                $mysqlBin = 'C:\\xampp\\mysql\\bin\\mysql.exe';
                $restoredViaCli = false;

                // Try ultra-fast and reliable CLI restore if mysql.exe exists
                if (file_exists($mysqlBin)) {
                    $passArg = ($dbPass !== '') ? (' -p' . escapeshellarg($dbPass)) : '';
                    $cmd = sprintf(
                        '"%s" -h %s -u %s%s --default-character-set=utf8mb4 %s < %s',
                        $mysqlBin,
                        escapeshellarg($dbHost),
                        escapeshellarg($dbUser),
                        $passArg,
                        escapeshellarg($dbName),
                        escapeshellarg($file['tmp_name'])
                    );
                    
                    $output = [];
                    $returnVar = 0;
                    exec($cmd, $output, $returnVar);
                    if ($returnVar === 0) {
                        $restoredViaCli = true;
                    }
                }

                // Fallback to streaming PDO execution
                if (!$restoredViaCli) {
                    $db = \Config\Database::pdoConnect();
                    $db->exec("SET FOREIGN_KEY_CHECKS=0;");
                    
                    $handle = fopen($file['tmp_name'], "r");
                    if ($handle) {
                        $current_query = '';
                        while (($line = fgets($handle)) !== false) {
                            $trimmed = trim($line);
                            if (substr($trimmed, 0, 2) === '--' || substr($trimmed, 0, 2) === '/*' || $trimmed === '') {
                                continue;
                            }
                            $current_query .= $line;
                            if (substr($trimmed, -1) === ';') {
                                if (trim($current_query) !== '') {
                                    $db->exec($current_query);
                                }
                                $current_query = '';
                            }
                        }
                        if (trim($current_query) !== '') {
                            $db->exec($current_query);
                        }
                        fclose($handle);
                    }
                    $db->exec("SET FOREIGN_KEY_CHECKS=1;");
                }
                
                $_SESSION['restore_success'] = 'Database restored successfully!';
                header('Location: ' . URLROOT . '/admin/backup');
                exit;
            } catch (\Exception $e) {
                try {
                    \Config\Database::pdoConnect()->exec("SET FOREIGN_KEY_CHECKS=1;");
                } catch (\Exception $ex) {}
                
                $_SESSION['restore_error'] = 'Database restore failed: ' . $e->getMessage();
                header('Location: ' . URLROOT . '/admin/backup');
                exit;
            }
        }
        
        header('Location: ' . URLROOT . '/admin/backup');
        exit;
    }

    public function auto_generate_seo() {
        $adminModel = $this->model('AdminModel');
        $count = $adminModel->bulkGenerateMissingSeo();
        if ($count !== false) {
            header('Location: ' . URLROOT . '/admin/index?msg=seo_generated&count=' . $count);
        } else {
            header('Location: ' . URLROOT . '/admin/index?msg=seo_error');
        }
        exit;
    }

    /* -------------------------------------------------------------------------
     * MODULES (মডিউল) MANAGEMENT
     * ------------------------------------------------------------------------- */
    public function modules() {
        if (!is_file(APPPATH . 'Views/admin/modules.php')) { header('Location: ' . URLROOT . '/admin'); exit; }
        $modules = $this->adminModel->getModules();
        $data = [
            'title' => 'Modules (মডিউল)',
            'settings' => $this->siteSettings,
            'current_page' => 'modules',
            'modules' => $modules
        ];
        if (!is_file(APPPATH . 'Views/admin/modules.php')) { header('Location: ' . URLROOT . '/admin'); exit; }
        $this->view('admin/modules', $data);
    }

    public function add_module() {
        if (!is_file(APPPATH . 'Views/admin/add_module.php')) { header('Location: ' . URLROOT . '/admin'); exit; }
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $title = trim($_POST['title'] ?? '');
            $icon = trim($_POST['icon'] ?? 'fas fa-cube');
            $url = trim($_POST['url'] ?? '#');
            $content = $_POST['content'] ?? '';
            $order_index = intval($_POST['order_index'] ?? 0);
            $status = $_POST['status'] ?? 'active';

            if (!empty($title)) {
                $this->adminModel->addModule([
                    'title' => $title,
                    'icon' => $icon,
                    'url' => $url,
                    'content' => $content,
                    'order_index' => $order_index,
                    'status' => $status
                ]);
                header('Location: ' . URLROOT . '/admin/modules?msg=added');
                exit;
            }
        }

        $data = [
            'title' => 'Add New Module (নতুন মডিউল যোগ করুন)',
            'settings' => $this->siteSettings,
            'current_page' => 'modules'
        ];
        if (!is_file(APPPATH . 'Views/admin/add_module.php')) { header('Location: ' . URLROOT . '/admin'); exit; }
        $this->view('admin/add_module', $data);
    }

    public function edit_module($id = null) {
        if (!is_file(APPPATH . 'Views/admin/edit_module.php')) { header('Location: ' . URLROOT . '/admin'); exit; }
        if (!$id) {
            header('Location: ' . URLROOT . '/admin/modules');
            exit;
        }

        $module = $this->adminModel->getModuleById($id);
        if (!$module) {
            header('Location: ' . URLROOT . '/admin/modules');
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $title = trim($_POST['title'] ?? '');
            $icon = trim($_POST['icon'] ?? 'fas fa-cube');
            $url = trim($_POST['url'] ?? '#');
            $content = $_POST['content'] ?? '';
            $order_index = intval($_POST['order_index'] ?? 0);
            $status = $_POST['status'] ?? 'active';

            if (!empty($title)) {
                $this->adminModel->updateModule($id, [
                    'title' => $title,
                    'icon' => $icon,
                    'url' => $url,
                    'content' => $content,
                    'order_index' => $order_index,
                    'status' => $status
                ]);
                header('Location: ' . URLROOT . '/admin/modules?msg=updated');
                exit;
            }
        }

        $data = [
            'title' => 'Edit Module (মডিউল এডিট করুন)',
            'settings' => $this->siteSettings,
            'current_page' => 'modules',
            'module' => $module
        ];
        if (!is_file(APPPATH . 'Views/admin/edit_module.php')) { header('Location: ' . URLROOT . '/admin'); exit; }
        $this->view('admin/edit_module', $data);
    }

    public function delete_module($id = null) {
        if ($id) {
            $this->adminModel->deleteModule($id);
        }
        header('Location: ' . URLROOT . '/admin/modules?msg=deleted');
        exit;
    }

    public function sync_islamic() {
        header('Location: ' . URLROOT . '/admin');
        exit;
    }

    // Static Pages Management
    public function pages() {
        $adminModel = $this->model('AdminModel');
        $pages = $adminModel->getPages();
        $this->view('admin/pages', [
            'pages' => $pages,
            'current_page' => 'pages',
            'settings' => $this->siteSettings
        ]);
    }

    public function add_page() {
        $adminModel = $this->model('AdminModel');

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $title = trim($_POST['title'] ?? '');
            $content = trim($_POST['content'] ?? '');

            if (!empty($title) && !empty($content)) {
                $adminModel->addPage([
                    'title' => $title,
                    'content' => $content
                ]);
                header('Location: ' . URLROOT . '/admin/pages?msg=created');
                exit;
            }
        }

        $this->view('admin/add_page', [
            'current_page' => 'pages',
            'settings' => $this->siteSettings
        ]);
    }

    public function edit_page($id) {
        $adminModel = $this->model('AdminModel');
        $page = $adminModel->getPageById($id);

        if (!$page) {
            header('Location: ' . URLROOT . '/admin/pages');
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $title = trim($_POST['title'] ?? '');
            $content = trim($_POST['content'] ?? '');

            if (!empty($title) && !empty($content)) {
                $adminModel->updatePage($id, [
                    'title' => $title,
                    'content' => $content
                ]);
                header('Location: ' . URLROOT . '/admin/pages?msg=updated');
                exit;
            }
        }

        $this->view('admin/edit_page', [
            'page' => $page,
            'current_page' => 'pages',
            'settings' => $this->siteSettings
        ]);
    }

    public function delete_page($id) {
        $adminModel = $this->model('AdminModel');
        $adminModel->deletePage($id);
        header('Location: ' . URLROOT . '/admin/pages?msg=deleted');
        exit;
    }

    // ==========================================
    // Seerah Books Management (সীরাত গ্রন্থসমূহ)
    // ==========================================
    public function seerah_books() {
        $adminModel = $this->model('AdminModel');
        $books = $adminModel->getSeerahBooks();
        $this->view('admin/seerah_books', [
            'books' => $books,
            'current_page' => 'seerah_books',
            'settings' => $this->siteSettings
        ]);
    }

    public function add_seerah_book() {
        $adminModel = $this->model('AdminModel');
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $title = trim($_POST['title'] ?? '');
            $author = trim($_POST['author'] ?? '');
            $description = trim($_POST['description'] ?? '');
            $drive_link = trim($_POST['drive_link'] ?? '');
            $cover_image = trim($_POST['cover_image'] ?? '');
            $color = trim($_POST['color'] ?? '#10b981');
            $sort_order = (int)($_POST['sort_order'] ?? 0);
            $status = in_array($_POST['status'] ?? '', ['active', 'inactive']) ? $_POST['status'] : 'active';

            if (empty($title)) {
                $_SESSION['seerah_error'] = 'গ্রন্থের নাম দেওয়া আবশ্যক।';
                header('Location: ' . URLROOT . '/admin/seerah_books');
                exit;
            }

            $data = [
                'title' => $title,
                'author' => $author,
                'description' => $description,
                'drive_link' => $drive_link,
                'cover_image' => $cover_image,
                'color' => $color,
                'sort_order' => $sort_order,
                'status' => $status
            ];

            if ($adminModel->addSeerahBook($data)) {
                $_SESSION['seerah_success'] = 'সীরাত গ্রন্থটি সফলভাবে যুক্ত হয়েছে!';
            } else {
                $_SESSION['seerah_error'] = 'গ্রন্থটি যুক্ত করতে সমস্যা হয়েছে।';
            }
            header('Location: ' . URLROOT . '/admin/seerah_books');
            exit;
        }

        $this->view('admin/add_seerah_book', [
            'current_page' => 'seerah_books',
            'settings' => $this->siteSettings
        ]);
    }

    public function edit_seerah_book($id) {
        $adminModel = $this->model('AdminModel');
        $book = $adminModel->getSeerahBookById($id);
        if (!$book) {
            $_SESSION['seerah_error'] = 'গ্রন্থটি পাওয়া যায়নি।';
            header('Location: ' . URLROOT . '/admin/seerah_books');
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $title = trim($_POST['title'] ?? '');
            $author = trim($_POST['author'] ?? '');
            $description = trim($_POST['description'] ?? '');
            $drive_link = trim($_POST['drive_link'] ?? '');
            $cover_image = trim($_POST['cover_image'] ?? '');
            $color = trim($_POST['color'] ?? '#10b981');
            $sort_order = (int)($_POST['sort_order'] ?? 0);
            $status = in_array($_POST['status'] ?? '', ['active', 'inactive']) ? $_POST['status'] : 'active';

            if (empty($title)) {
                $_SESSION['seerah_error'] = 'গ্রন্থের নাম ফাঁকা রাখা যাবে না।';
                header('Location: ' . URLROOT . '/admin/edit_seerah_book/' . $id);
                exit;
            }

            $data = [
                'title' => $title,
                'author' => $author,
                'description' => $description,
                'drive_link' => $drive_link,
                'cover_image' => $cover_image,
                'color' => $color,
                'sort_order' => $sort_order,
                'status' => $status
            ];

            if ($adminModel->updateSeerahBook($id, $data)) {
                $_SESSION['seerah_success'] = 'সীরাত গ্রন্থের তথ্য সফলভাবে আপডেট হয়েছে!';
                header('Location: ' . URLROOT . '/admin/seerah_books');
                exit;
            } else {
                $_SESSION['seerah_error'] = 'আপডেট ব্যর্থ হয়েছে।';
            }
        }

        $this->view('admin/edit_seerah_book', [
            'book' => $book,
            'current_page' => 'seerah_books',
            'settings' => $this->siteSettings
        ]);
    }

    public function delete_seerah_book($id) {
        $adminModel = $this->model('AdminModel');
        if ($adminModel->deleteSeerahBook($id)) {
            $_SESSION['seerah_success'] = 'সীরাত গ্রন্থটি সফলভাবে ডিলিট করা হয়েছে!';
        } else {
            $_SESSION['seerah_error'] = 'ডিলিট করতে সমস্যা হয়েছে।';
        }
        header('Location: ' . URLROOT . '/admin/seerah_books');
        exit;
    }

    // ==========================================
    // Book Writing Management
    // ==========================================
    private function handleBookFileUpload($fieldName = 'book_file') {
        if (empty($_FILES[$fieldName]) || $_FILES[$fieldName]['error'] === UPLOAD_ERR_NO_FILE) {
            return ['error' => 'Please select a PDF, DOC, or DOCX file to upload.'];
        }
        $file = $_FILES[$fieldName];
        if ($file['error'] !== UPLOAD_ERR_OK) {
            return ['error' => 'File upload failed (error code: ' . (int)$file['error'] . ').'];
        }
        $maxBytes = 50 * 1024 * 1024; // 50 MB
        if ((int)$file['size'] <= 0 || (int)$file['size'] > $maxBytes) {
            return ['error' => 'File size must be between 1 byte and 50 MB.'];
        }
        $originalName = basename($file['name'] ?? 'book');
        $ext = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));
        $allowedExt = ['pdf', 'doc', 'docx'];
        if (!in_array($ext, $allowedExt, true)) {
            return ['error' => 'Only PDF, DOC, and DOCX files are allowed.'];
        }

        // Basic magic-byte check to prevent disguised executables/HTML
        $head = @file_get_contents($file['tmp_name'], false, null, 0, 8);
        if ($head === false) {
            return ['error' => 'Could not read uploaded file.'];
        }
        if ($ext === 'pdf' && strpos($head, '%PDF') !== 0) {
            return ['error' => 'Invalid PDF file signature.'];
        }
        if ($ext === 'docx' && strpos($head, "PK\x03\x04") !== 0) {
            return ['error' => 'Invalid DOCX file signature.'];
        }

        $uploadDir = FCPATH . 'uploads/books/';
        if (!is_dir($uploadDir)) {
            @mkdir($uploadDir, 0755, true);
        }
        if (!file_exists($uploadDir . 'index.html')) {
            @file_put_contents($uploadDir . 'index.html', '');
        }

        $baseSlug = preg_replace('/[^a-zA-Z0-9_-]+/', '-', pathinfo($originalName, PATHINFO_FILENAME));
        $baseSlug = trim((string)$baseSlug, '-');
        if ($baseSlug === '') {
            $baseSlug = 'book';
        }
        $baseSlug = substr($baseSlug, 0, 60);
        $newName = time() . '_' . bin2hex(random_bytes(4)) . '_' . $baseSlug . '.' . $ext;
        $destPath = $uploadDir . $newName;

        $moved = @move_uploaded_file($file['tmp_name'], $destPath);
        if (!$moved && is_file($file['tmp_name'])) {
            $moved = @copy($file['tmp_name'], $destPath);
        }
        if (!$moved) {
            return ['error' => 'Failed to save uploaded file on server.'];
        }

        return [
            'file_path'     => 'uploads/books/' . $newName,
            'original_name' => $originalName,
            'file_type'     => $ext,
            'file_size'     => (int)$file['size'],
        ];
    }

    public function book_writing() {
        $adminModel = $this->model('AdminModel');
        $books = $adminModel->getBooks();
        $this->view('admin/book_writing', [
            'books'        => $books,
            'current_page' => 'book_writing',
            'settings'     => $this->siteSettings,
        ]);
    }

    public function add_book() {
        $adminModel = $this->model('AdminModel');
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $title       = trim($_POST['title'] ?? '');
            $author      = trim($_POST['author'] ?? '');
            $category    = trim($_POST['category'] ?? '');
            $description = trim($_POST['description'] ?? '');
            $coverImage  = trim($_POST['cover_image'] ?? '');
            $status      = in_array($_POST['status'] ?? '', ['published', 'draft'], true) ? $_POST['status'] : 'published';

            if ($title === '') {
                $_SESSION['book_error'] = 'Book title is required.';
                header('Location: ' . URLROOT . '/admin/add_book');
                exit;
            }

            $upload = $this->handleBookFileUpload('book_file');
            if (!empty($upload['error'])) {
                $_SESSION['book_error'] = $upload['error'];
                header('Location: ' . URLROOT . '/admin/add_book');
                exit;
            }

            $data = [
                'title'         => $title,
                'author'        => $author,
                'category'      => $category,
                'description'   => $description,
                'file_path'     => $upload['file_path'],
                'original_name' => $upload['original_name'],
                'file_type'     => $upload['file_type'],
                'file_size'     => $upload['file_size'],
                'cover_image'   => $coverImage,
                'status'        => $status,
            ];

            if ($adminModel->addBook($data)) {
                $_SESSION['book_success'] = 'Book uploaded successfully!';
                header('Location: ' . URLROOT . '/admin/book_writing');
                exit;
            } else {
                @unlink(FCPATH . $upload['file_path']);
                $_SESSION['book_error'] = 'Database error while saving the book.';
                header('Location: ' . URLROOT . '/admin/add_book');
                exit;
            }
        }

        $this->view('admin/add_book', [
            'current_page' => 'add_book',
            'settings'     => $this->siteSettings,
        ]);
    }

    public function edit_book($id) {
        $adminModel = $this->model('AdminModel');
        $book = $adminModel->getBookById($id);
        if (!$book) {
            $_SESSION['book_error'] = 'Book not found.';
            header('Location: ' . URLROOT . '/admin/book_writing');
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $title       = trim($_POST['title'] ?? '');
            $author      = trim($_POST['author'] ?? '');
            $category    = trim($_POST['category'] ?? '');
            $description = trim($_POST['description'] ?? '');
            $coverImage  = trim($_POST['cover_image'] ?? '');
            $status      = in_array($_POST['status'] ?? '', ['published', 'draft'], true) ? $_POST['status'] : 'published';

            if ($title === '') {
                $_SESSION['book_error'] = 'Book title is required.';
                header('Location: ' . URLROOT . '/admin/edit_book/' . (int)$id);
                exit;
            }

            $filePath     = $book['file_path'];
            $originalName = $book['original_name'];
            $fileType     = $book['file_type'];
            $fileSize     = (int)$book['file_size'];
            $newUploaded  = false;

            if (!empty($_FILES['book_file']) && $_FILES['book_file']['error'] !== UPLOAD_ERR_NO_FILE) {
                $upload = $this->handleBookFileUpload('book_file');
                if (!empty($upload['error'])) {
                    $_SESSION['book_error'] = $upload['error'];
                    header('Location: ' . URLROOT . '/admin/edit_book/' . (int)$id);
                    exit;
                }
                $filePath     = $upload['file_path'];
                $originalName = $upload['original_name'];
                $fileType     = $upload['file_type'];
                $fileSize     = $upload['file_size'];
                $newUploaded  = true;
            }

            $data = [
                'title'         => $title,
                'author'        => $author,
                'category'      => $category,
                'description'   => $description,
                'file_path'     => $filePath,
                'original_name' => $originalName,
                'file_type'     => $fileType,
                'file_size'     => $fileSize,
                'cover_image'   => $coverImage,
                'status'        => $status,
            ];

            if ($adminModel->updateBook($id, $data)) {
                if ($newUploaded && !empty($book['file_path']) && $book['file_path'] !== $filePath) {
                    $oldFull = FCPATH . ltrim($book['file_path'], '/');
                    if (is_file($oldFull)) {
                        @unlink($oldFull);
                    }
                }
                $_SESSION['book_success'] = 'Book updated successfully!';
                header('Location: ' . URLROOT . '/admin/book_writing');
                exit;
            } else {
                if ($newUploaded) {
                    @unlink(FCPATH . $filePath);
                }
                $_SESSION['book_error'] = 'Failed to update book.';
            }
        }

        $this->view('admin/edit_book', [
            'book'         => $book,
            'current_page' => 'book_writing',
            'settings'     => $this->siteSettings,
        ]);
    }

    public function delete_book($id) {
        $adminModel = $this->model('AdminModel');
        $book = $adminModel->getBookById($id);
        if ($book && $adminModel->deleteBook($id)) {
            if (!empty($book['file_path'])) {
                $full = FCPATH . ltrim($book['file_path'], '/');
                if (is_file($full)) {
                    @unlink($full);
                }
            }
            $_SESSION['book_success'] = 'Book deleted successfully!';
        } else {
            $_SESSION['book_error'] = 'Failed to delete book.';
        }
        header('Location: ' . URLROOT . '/admin/book_writing');
        exit;
    }

    public function download_book($id) {
        $adminModel = $this->model('AdminModel');
        $book = $adminModel->getBookById($id);
        if (!$book || empty($book['file_path'])) {
            header('HTTP/1.1 404 Not Found');
            exit('Book file not found.');
        }
        $fullPath = FCPATH . ltrim($book['file_path'], '/');
        if (!is_file($fullPath)) {
            header('HTTP/1.1 404 Not Found');
            exit('File missing on disk.');
        }

        $ext = strtolower((string)($book['file_type'] ?? pathinfo($fullPath, PATHINFO_EXTENSION)));
        $mimeMap = [
            'pdf'  => 'application/pdf',
            'doc'  => 'application/msword',
            'docx' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
        ];
        $mime = $mimeMap[$ext] ?? 'application/octet-stream';
        $downloadName = !empty($book['original_name']) ? basename($book['original_name']) : basename($fullPath);
        $disposition = (!empty($_GET['view']) && $ext === 'pdf') ? 'inline' : 'attachment';

        header('Content-Type: ' . $mime);
        header('Content-Disposition: ' . $disposition . '; filename="' . str_replace('"', '', $downloadName) . '"');
        header('Content-Length: ' . filesize($fullPath));
        readfile($fullPath);
        exit;
    }

    /**
     * Dedicated CORS-enabled Image Proxy & PNG Converter for Clipboard Copy
     * Resolves local files, Google Drive mappings/URLs, and external image URLs,
     * converting them to pure PNG with CORS headers so browsers can copy them directly to clipboard.
     */
    public function copy_image_proxy() {
        // Set CORS headers
        header('Access-Control-Allow-Origin: *');
        header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
        header('Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With');

        if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
            exit(0);
        }

        $url = trim($_GET['url'] ?? $_POST['url'] ?? '');
        if (empty($url)) {
            http_response_code(400);
            echo 'Missing image url parameter';
            exit;
        }

        $rawImage = null;
        $contentType = null;

        // 1. Check if it's a relative or local file path
        $cleanPath = $url;
        $hosts = [
            parse_url(URLROOT, PHP_URL_HOST),
            'response.nur-lab.com',
            'localhost',
            '127.0.0.1'
        ];
        $parsed = parse_url($url);
        if (!empty($parsed['host']) && in_array(strtolower($parsed['host']), array_filter($hosts))) {
            $cleanPath = $parsed['path'] ?? '';
        }
        $cleanPath = ltrim(str_replace('\\', '/', $cleanPath), '/');
        if (strpos($cleanPath, 'public/') === 0) {
            $cleanPath = substr($cleanPath, 7);
        }

        // Try local disk paths
        $candidates = [
            \PUBROOT . '/' . $cleanPath,
            \PUBROOT . '/img/' . basename($cleanPath),
            FCPATH . $cleanPath,
            FCPATH . 'public/' . $cleanPath,
            FCPATH . 'public/img/' . basename($cleanPath),
            WRITEPATH . 'uploads/' . basename($cleanPath)
        ];

        foreach ($candidates as $candidate) {
            if (is_file($candidate)) {
                $rawImage = file_get_contents($candidate);
                break;
            }
        }

        // 2. If not on local disk, check GoogleDriveMapping
        if ($rawImage === null) {
            require_once APPPATH . 'Helpers/GoogleDriveMapping.php';
            $mapping = \App\Helpers\GoogleDriveMapping::get($cleanPath);
            if (empty($mapping)) {
                $mapping = \App\Helpers\GoogleDriveMapping::get(basename($cleanPath));
            }

            if (!empty($mapping['url'])) {
                $url = $mapping['url'];
            }
        }

        // 3. Fetch from remote URL (Google Drive, external CDN, or live host)
        if ($rawImage === null && (filter_var($url, FILTER_VALIDATE_URL) || strpos($url, 'http') === 0)) {
            // If it's a Google Drive share link, convert to direct export link
            if (strpos($url, 'drive.google.com/file/d/') !== false) {
                if (preg_match('/\/file\/d\/([a-zA-Z0-9_-]+)/', $url, $m)) {
                    $url = 'https://drive.google.com/uc?export=view&id=' . $m[1];
                }
            }

            $ch = curl_init();
            curl_setopt($ch, CURLOPT_URL, $url);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
            curl_setopt($ch, CURLOPT_MAXREDIRS, 5);
            curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
            curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
            curl_setopt($ch, CURLOPT_TIMEOUT, 20);
            curl_setopt($ch, CURLOPT_USERAGENT, 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/120.0.0.0 Safari/537.36');
            $rawImage = curl_exec($ch);
            $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            $contentType = curl_getinfo($ch, CURLINFO_CONTENT_TYPE);
            curl_close($ch);

            if ($httpCode !== 200 || empty($rawImage)) {
                $rawImage = null;
            }
        }

        if (empty($rawImage)) {
            http_response_code(404);
            header('Content-Type: text/plain; charset=utf-8');
            echo 'Image not found or could not be loaded.';
            exit;
        }

        // 4. Convert image to PNG using GD
        if (extension_loaded('gd') && function_exists('imagecreatefromstring')) {
            $im = @imagecreatefromstring($rawImage);
            if ($im !== false) {
                // Enable alpha blending and save alpha
                imagealphablending($im, false);
                imagesavealpha($im, true);
                header('Content-Type: image/png');
                header('Cache-Control: public, max-age=86400');
                imagepng($im);
                imagedestroy($im);
                exit;
            }
        }

        // Fallback: output raw image
        $mime = $contentType ?: 'image/png';
        header('Content-Type: ' . $mime);
        header('Content-Length: ' . strlen($rawImage));
        header('Cache-Control: public, max-age=86400');
        echo $rawImage;
        exit;
    }

    public function resequence_posts() {
        if (empty($_SESSION['admin_id']) && empty($_SESSION['user_id'])) {
            http_response_code(403);
            echo json_encode(['status' => 'error', 'message' => 'Unauthorized']);
            exit;
        }

        header('Content-Type: application/json; charset=utf-8');
        $db = \Config\Database::pdoConnect();

        try {
            $stmt = $db->query("SELECT id, created_at FROM posts ORDER BY id ASC");
            $posts = $stmt->fetchAll(\PDO::FETCH_ASSOC);

            if (empty($posts)) {
                echo json_encode(['status' => 'success', 'message' => 'কোনো পোস্ট পাওয়া যায়নি।'], JSON_UNESCAPED_UNICODE);
                exit;
            }

            $firstTime = !empty($posts[0]['created_at']) ? strtotime($posts[0]['created_at']) : 0;
            if ($firstTime <= 0) {
                $firstTime = strtotime('2026-01-01 00:00:00');
            }

            $upd = $db->prepare("UPDATE posts SET created_at = :cat WHERE id = :id");

            $curr = $firstTime;
            $count = 0;

            foreach ($posts as $p) {
                $curr += 60; // 1 minute increment
                $newDate = date('Y-m-d H:i:s', $curr);
                $upd->execute([
                    'cat' => $newDate,
                    'id' => (int)$p['id']
                ]);
                $count++;
            }

            \App\Helpers\Cache::clear();

            echo json_encode([
                'status' => 'success',
                'count' => $count,
                'message' => "মোট {$count}টি পোস্টের টাইমস্ট্যাম্প ১ মিনিট ব্যবধানে ক্রমানুসারে (ID ASC) সফলভাবে সাজানো হয়েছে!"
            ], JSON_UNESCAPED_UNICODE);
        } catch (\Throwable $e) {
            http_response_code(500);
            echo json_encode(['status' => 'error', 'message' => $e->getMessage()], JSON_UNESCAPED_UNICODE);
        }
        exit;
    }

    public function quran_manage() {
        require_once APPPATH . 'Helpers/ScriptureOverrideHelper.php';
        $dbConfig = \App\Helpers\ScriptureOverrideHelper::getDbConfig();
        $surahList = [
            [1,'আল-ফাতিহা','Al-Fatihah','الفاتحة',7],[2,'আল-বাকারা','Al-Baqarah','البقرة',286],[3,'আলে-ইমরান','Ali \'Imran','آل عمران',200],[4,'আন-নিসা','An-Nisa','النساء',176],
            [5,'আল-মায়িদাহ','Al-Ma\'idah','المائدة',120],[6,'আল-আনআম','Al-An\'am','الأنعام',165],[7,'আল-আরাফ','Al-A\'raf','الأعراف',206],[8,'আল-আনফাল','Al-Anfal','الأنفال',75],
            [9,'আত-তাওবাহ','At-Tawbah','التوبة',129],[10,'ইউনুস','Yunus','يونس',109],[11,'হুদ','Hud','هود',123],[12,'ইউসুফ','Yusuf','يوسف',111],
            [13,'আর-রাদ','Ar-Ra\'d','الرعد',43],[14,'ইবরাহীম','Ibrahim','إبراهيم',52],[15,'আল-হিজর','Al-Hijr','الحجر',99],[16,'আন-নাহল','An-Nahl','النحل',128],
            [17,'বনী-ইসরাঈল','Al-Isra','الإسراء',111],[18,'আল-কাহফ','Al-Kahf','الكهف',110],[19,'মারইয়াম','Maryam','مريم',98],[20,'ত্বা-হা','Taha','طه',135],
            [21,'আল-আম্বিয়া','Al-Anbya','الأنبياء',112],[22,'আল-হজ্জ','Al-Hajj','الحج',78],[23,'আল-মুমিনুন','Al-Mu\'minun','المؤمنون',118],[24,'আন-নূর','An-Nur','النور',64],
            [25,'আল-ফুরকান','Al-Furqan','الفرقان',77],[26,'আশ-শুআরা','Ash-Shu\'ara','الشعراء',227],[27,'আন-নামল','An-Naml','النمل',93],[28,'আল-কাসাস','Al-Qasas','القصص',88],
            [29,'আল-আনকাবূত','Al-\'Ankabut','العنكبوت',69],[30,'আর-রূম','Ar-Rum','الروم',60],[31,'লুকমান','Luqman','لقمان',34],[32,'আস-সাজদাহ','As-Sajdah','السجدة',30],
            [33,'আল-আহযাব','Al-Ahzab','الأحزاب',73],[34,'সাবা','Saba','سبإ',54],[35,'ফাতির','Fatir','فاطر',45],[36,'ইয়াসীন','Ya-Sin','يس',83],
            [37,'আস-সাফফাত','As-Saffat','الصافات',182],[38,'সোয়াদ','Sad','ص',88],[39,'আয-যুমার','Az-Zumar','الزمر',75],[40,'আল-মুমিন','Ghafir','غافر',85],
            [41,'হা-মীম সাজদাহ','Fussilat','فصلت',54],[42,'আশ-শূরা','Ash-Shuraa','الشورى',53],[43,'আয-যুখরুফ','Az-Zukhruf','الزخرف',89],[44,'আদ-দুখান','Ad-Dukhan','الدخان',59],
            [45,'আল-জাসিয়াহ','Al-Jathiyah','الجاثية',37],[46,'আল-আহকাফ','Al-Ahqaf','الأحقاف',35],[47,'মুহাম্মাদ','Muhammad','محمد',38],[48,'আল-ফাতহ','Al-Fath','الفتح',29],
            [49,'আল-হুজুরাত','Al-Hujurat','الحجرات',18],[50,'ক্বাফ','Qaf','ق',45],[51,'আয-যারিয়াত','Adh-Dhariyat','الذاريات',60],[52,'আত-তূর','At-Tur','الطور',49],
            [53,'আন-নাজম','An-Najm','النجم',62],[54,'আল-কামার','Al-Qamar','القمر',55],[55,'আর-রহমান','Ar-Rahman','الرحمن',78],[56,'আল-ওয়াকিয়াহ','Al-Waqi\'ah','الواقعة',96],
            [57,'আল-হাদীদ','Al-Hadid','الحديد',29],[58,'আল-মুজাদিলাহ','Al-Mujadila','المجادلة',22],[59,'আল-হাশর','Al-Hashr','الحشر',24],[60,'আল-মুমতাহিনাহ','Al-Mumtahanah','الممتحنة',13],
            [61,'আস-সাফ','As-Saf','الصف',14],[62,'আল-জুমুআহ','Al-Jumu\'ah','الجمعة',11],[63,'আল-মুনাফিকুন','Al-Munafiqun','المنافقون',11],[64,'আত-তাগাবুন','At-Taghabun','التغابن',18],
            [65,'আত-তালাক','At-Talaq','الطلاق',12],[66,'আত-তাহরীম','At-Tahrim','التحريم',12],[67,'আল-মুলক','Al-Mulk','الملك',30],[68,'আল-কলম','Al-Qalam','القلم',52],
            [69,'আল-হাক্কাহ','Al-Haqqah','الحاقة',52],[70,'আল-মাআরিজ','Al-Ma\'arij','المعارج',44],[71,'নূহ','Nuh','نوح',28],[72,'আল-জিন','Al-Jinn','الجن',28],
            [73,'আল-মুযযাম্মিল','Al-Muzzammil','المزمل',20],[74,'আল-মুদ্দাসসির','Al-Muddaththir','المدثر',56],[75,'আল-কিয়ামাহ','Al-Qiyamah','القيامة',40],[76,'আদ-দাহর','Al-Insan','الإنسان',31],
            [77,'আল-মুরসালাত','Al-Mursalat','المرسلات',50],[78,'আন-নাবা','An-Naba','النبإ',40],[79,'আন-নাযিয়াত','An-Nazi\'at','النازعات',46],[80,'আবাসা','\'Abasa','عبس',42],
            [81,'আত-তাকবীর','At-Takwir','التكوير',29],[82,'আল-ইনফিতার','Al-Infitar','الإنفطار',19],[83,'আল-মুতাফফিফীন','Al-Mutaffifin','المطففين',36],[84,'আল-ইনশিকাক','Al-Inshiqaq','الإنشقاق',25],
            [85,'আল-বুরূজ','Al-Buruj','البروج',22],[86,'আত-তারিক','At-Tariq','الطارق',17],[87,'আল-আলা','Al-A\'la','الأعلى',19],[88,'আল-গাশিয়াহ','Al-Ghashiyah','الغاشية',26],
            [89,'আল-ফজর','Al-Fajr','الفجر',30],[90,'আল-বালাদ','Al-Balad','البلد',20],[91,'আশ-শামস','Ash-Shams','الشمس',15],[92,'আল-লাইল','Al-Layl','الليل',21],
            [93,'আদ-দুহা','Ad-Duhaa','الضحى',11],[94,'আল-ইনশিরাহ','Ash-Sharh','الشرح',8],[95,'আত-তীন','At-Tin','التين',8],[96,'আল-আলাক','Al-\'Alaq','العلق',19],
            [97,'আল-কদর','Al-Qadr','القدر',5],[98,'আল-বাইয়্যিনাহ','Al-Bayyinah','البينة',8],[99,'আয-যিলযাল','Az-Zalzalah','الزلزلة',8],[100,'আল-আদিয়াত','Al-\'Adiyat','العاديات',11],
            [101,'আল-কারিয়াহ','Al-Qari\'ah','القارعة',11],[102,'আত-তাকাসুর','At-Takathur','التكاثر',8],[103,'আল-আসর','Al-\'Asr','العصر',3],[104,'আল-হুমাযাহ','Al-Humazah','الهمزة',9],
            [105,'আল-ফীল','Al-Fil','الفيل',5],[106,'কুরাইশ','Quraysh','قريش',4],[107,'আল-মাউন','Al-Ma\'un','الماعون',7],[108,'আল-কাউসার','Al-Kawthar','الكوثر',3],
            [109,'আল-কাফিরুন','Al-Kafirun','الكافرون',6],[110,'আন-নাসর','An-Nasr','النصر',3],[111,'আল-লাহাব','Al-Masad','المسد',5],[112,'আল-ইখলাস','Al-Ikhlas','الإخلاص',4],
            [113,'আল-ফালাক','Al-Falaq','الفلق',5],[114,'আন-নাস','An-Nas','الناس',6]
        ];

        $surahNum = isset($_GET['surah']) ? max(1, min(114, (int)$_GET['surah'])) : 0;
        $ayahs = [];
        $surahName = '';

        if ($surahNum > 0) {
            $overrides = \App\Helpers\ScriptureOverrideHelper::getSurahOverrides($surahNum);
            $cacheFile = APPPATH . "cache/quran/surah_{$surahNum}.json";
            $rawJson = is_file($cacheFile) ? @file_get_contents($cacheFile) : null;
            if (!$rawJson && function_exists('curl_init')) {
                $ch = curl_init("https://api.alquran.cloud/v1/surah/{$surahNum}/editions/quran-uthmani,bn.bengali,en.transliteration");
                curl_setopt_array($ch, [
                    CURLOPT_RETURNTRANSFER => true,
                    CURLOPT_TIMEOUT => 12,
                    CURLOPT_FOLLOWLOCATION => true,
                    CURLOPT_SSL_VERIFYPEER => false,
                    CURLOPT_USERAGENT => 'Mozilla/5.0 NurLabApp/1.0',
                ]);
                $resp = curl_exec($ch);
                curl_close($ch);
                if ($resp) {
                    $cJson = json_decode($resp, true);
                    if (isset($cJson['data'][0]['ayahs']) && isset($cJson['data'][1]['ayahs'])) {
                        $uth = $cJson['data'][0];
                        $bn  = $cJson['data'][1];
                        $tr  = $cJson['data'][2] ?? null;
                        $built = [];
                        $sPad = str_pad($surahNum, 3, '0', STR_PAD_LEFT);
                        foreach ($uth['ayahs'] as $idx => $a) {
                            $aNum = (int)$a['numberInSurah'];
                            $aPad = str_pad($aNum, 3, '0', STR_PAD_LEFT);
                            $built[] = [
                                'num' => $aNum,
                                'arabic' => $a['text'] ?? '',
                                'bangla' => $bn['ayahs'][$idx]['text'] ?? '',
                                'transliteration' => $tr['ayahs'][$idx]['text'] ?? '',
                                'tafsir' => null,
                                'audio_url' => "https://everyayah.com/data/Alafasy_128kbps/{$sPad}{$aPad}.mp3",
                            ];
                        }
                        $rawJson = json_encode([
                            'success' => true,
                            'surah' => $surahNum,
                            'surah_name_bn' => $uth['englishName'] ?? "Surah {$surahNum}",
                            'surah_name_ar' => $uth['name'] ?? '',
                            'total_ayahs' => (int)($uth['numberOfAyahs'] ?? count($built)),
                            'ayahs' => $built,
                        ], JSON_UNESCAPED_UNICODE);
                        if (!is_dir(dirname($cacheFile))) @mkdir(dirname($cacheFile), 0775, true);
                        @file_put_contents($cacheFile, $rawJson);
                        \App\Helpers\ScriptureOverrideHelper::saveSurahToCustomDb($surahNum, $built);
                    }
                }
            }
            if ($rawJson) {
                $parsed = json_decode($rawJson, true);
                if (!empty($parsed['ayahs'])) {
                    $existingCustom = \App\Helpers\ScriptureOverrideHelper::getSurahFromCustomDb($surahNum);
                    if (empty($existingCustom)) {
                        \App\Helpers\ScriptureOverrideHelper::saveSurahToCustomDb($surahNum, $parsed['ayahs']);
                    }
                    // Auto-fetch all 4 Bengali Tafsirs by chapter if missing in custom DB
                    $tafsirCols = ['165' => 'tafsir', '166' => 'tafsir_166', '164' => 'tafsir_164', '381' => 'tafsir_381'];
                    $missingTafsirs = [];
                    foreach ($tafsirCols as $tid => $colName) {
                        $foundCol = false;
                        foreach ($overrides as $ovRow) {
                            if (!empty($ovRow[$colName])) { $foundCol = true; break; }
                        }
                        if (!$foundCol) $missingTafsirs[$tid] = $colName;
                    }
                    if (!empty($missingTafsirs) && function_exists('curl_init')) {
                        $tAyahMap = [];
                        foreach ($missingTafsirs as $tid => $colName) {
                            $chT = curl_init("https://api.quran.com/api/v4/tafsirs/{$tid}/by_chapter/{$surahNum}?per_page=300");
                            curl_setopt_array($chT, [
                                CURLOPT_RETURNTRANSFER => true,
                                CURLOPT_TIMEOUT => 10,
                                CURLOPT_FOLLOWLOCATION => true,
                                CURLOPT_SSL_VERIFYPEER => false,
                                CURLOPT_USERAGENT => 'Mozilla/5.0 NurLabApp/1.0',
                            ]);
                            $tResp = curl_exec($chT);
                            curl_close($chT);
                            $tJson = $tResp ? json_decode($tResp, true) : null;
                            if (!empty($tJson['tafsirs']) && is_array($tJson['tafsirs'])) {
                                foreach ($tJson['tafsirs'] as $tf) {
                                    if (!empty($tf['verse_key']) && !empty($tf['text'])) {
                                        $parts = explode(':', $tf['verse_key']);
                                        if (isset($parts[1])) {
                                            $an = (int)$parts[1];
                                            if (!isset($tAyahMap[$an])) $tAyahMap[$an] = ['num' => $an];
                                            $tAyahMap[$an][$colName] = $tf['text'];
                                            if (!isset($overrides[$an])) $overrides[$an] = [];
                                            $overrides[$an][$colName] = $tf['text'];
                                        }
                                    }
                                }
                            }
                        }
                        if (!empty($tAyahMap)) {
                            \App\Helpers\ScriptureOverrideHelper::saveSurahToCustomDb($surahNum, array_values($tAyahMap));
                        }
                    }
                    $sInfo = $surahList[$surahNum - 1] ?? null;
                    $surahName = $sInfo ? ($sInfo[1] . ' (' . $sInfo[2] . ') — ' . $sInfo[3]) : ($parsed['surah_name_bn'] ?? "Surah {$surahNum}");
                    $sPad = str_pad($surahNum, 3, '0', STR_PAD_LEFT);
                    foreach ($parsed['ayahs'] as $a) {
                        $num = (int)$a['num'];
                        $aPad = str_pad($num, 3, '0', STR_PAD_LEFT);
                        $ov = $overrides[$num] ?? null;
                        $ayahs[] = [
                            'num' => $num,
                            'arabic' => !empty($ov['arabic']) ? $ov['arabic'] : ($a['arabic'] ?? ''),
                            'bangla' => !empty($ov['bangla']) ? $ov['bangla'] : ($a['bangla'] ?? ''),
                            'transliteration' => !empty($ov['transliteration']) ? $ov['transliteration'] : ($a['transliteration'] ?? ''),
                            'tafsir' => $ov['tafsir'] ?? '',
                            'tafsir_166' => $ov['tafsir_166'] ?? '',
                            'tafsir_164' => $ov['tafsir_164'] ?? '',
                            'tafsir_381' => $ov['tafsir_381'] ?? '',
                            'audio_url' => !empty($ov['audio_url']) ? $ov['audio_url'] : ($a['audio_url'] ?? $a['audio'] ?? "https://everyayah.com/data/Alafasy_128kbps/{$sPad}{$aPad}.mp3"),
                            'is_edited' => !empty($ov['_edited']),
                        ];
                    }
                }
            }
        }

        $dbStats = \App\Helpers\ScriptureOverrideHelper::getQuranDbStats();

        $this->view('admin/quran_manage', [
            'current_page' => 'quran_manage',
            'title' => 'আল-কুরআন কন্ট্রোল ও অনুবাদ এডিট',
            'surah_list' => $surahList,
            'surah_num' => $surahNum,
            'surah_name' => $surahName,
            'ayahs' => $ayahs,
            'db_config' => $dbConfig['quran'],
            'db_stats' => $dbStats,
            'settings' => $this->siteSettings,
        ]);
    }

    public function quran_save_features() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $adminModel = $this->model('AdminModel');
            $keys = [
                'quran_feat_juz',
                'quran_feat_bookmarks',
                'quran_feat_wbw',
                'quran_feat_tajweed',
                'quran_feat_compare_tr',
                'quran_feat_ayah_card',
                'quran_feat_hifz',
            ];
            $update = [];
            foreach ($keys as $k) {
                $update[$k] = !empty($_POST[$k]) ? '1' : '0';
            }
            $adminModel->updateSettings($update);
            \App\Helpers\Cache::clear();
            header('Location: ' . URLROOT . '/admin/quran_manage?msg=features_saved');
            exit;
        }
        header('Location: ' . URLROOT . '/admin/quran_manage');
        exit;
    }

    public function quran_save_override() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            require_once APPPATH . 'Helpers/ScriptureOverrideHelper.php';
            $surahNum = max(1, min(114, (int)($_POST['surah_num'] ?? 1)));
            $ayahNum  = max(1, (int)($_POST['ayah_num'] ?? 1));
            \App\Helpers\ScriptureOverrideHelper::saveAyahOverride(
                $surahNum,
                $ayahNum,
                trim($_POST['arabic'] ?? ''),
                trim($_POST['bangla'] ?? ''),
                trim($_POST['transliteration'] ?? ''),
                trim($_POST['tafsir'] ?? ''),
                trim($_POST['audio_url'] ?? ''),
                trim($_POST['tafsir_166'] ?? ''),
                trim($_POST['tafsir_164'] ?? ''),
                trim($_POST['tafsir_381'] ?? '')
            );
            header('Location: ' . URLROOT . '/admin/quran_manage?surah=' . $surahNum . '&msg=saved#ayah-' . $ayahNum);
            exit;
        }
        header('Location: ' . URLROOT . '/admin/quran_manage');
        exit;
    }

    public function quran_delete_override() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            require_once APPPATH . 'Helpers/ScriptureOverrideHelper.php';
            $surahNum = max(1, min(114, (int)($_POST['surah_num'] ?? 1)));
            $ayahNum  = max(1, (int)($_POST['ayah_num'] ?? 1));
            \App\Helpers\ScriptureOverrideHelper::deleteAyahOverride($surahNum, $ayahNum);
            header('Location: ' . URLROOT . '/admin/quran_manage?surah=' . $surahNum . '&msg=reset');
            exit;
        }
        header('Location: ' . URLROOT . '/admin/quran_manage');
        exit;
    }

    public function hadith_manage() {
        require_once APPPATH . 'Helpers/ScriptureOverrideHelper.php';
        $books = [
            'ben-bukhari' => ['name' => 'সহীহ বুখারী', 'en' => 'Sahih al-Bukhari', 'total' => 7529],
            'ben-muslim'  => ['name' => 'সহীহ মুসলিম', 'en' => 'Sahih Muslim', 'total' => 7360],
            'ben-nasai'   => ['name' => 'নাসাঈ', 'en' => 'Sunan an-Nasa\'i', 'total' => 5656],
            'ben-abudawud'=> ['name' => 'আবু দাউদ', 'en' => 'Sunan Abu Dawud', 'total' => 5270],
            'ben-tirmidhi'=> ['name' => 'তিরমিযী', 'en' => 'Jami at-Tirmidhi', 'total' => 3895],
            'ben-ibnmajah'=> ['name' => 'ইবনু মাজাহ', 'en' => 'Sunan Ibn Majah', 'total' => 4336],
            'ben-malik'   => ['name' => 'মুয়াত্তা মালিক', 'en' => 'Muwatta Malik', 'total' => 1749],
            'ben-nawawi'  => ['name' => '৪০ হাদিস (ইমাম নববী)', 'en' => 'Forty Hadith Nawawi', 'total' => 42],
        ];
        $bookKey = trim($_GET['book'] ?? '');
        if ($bookKey !== '' && !isset($books[$bookKey])) $bookKey = 'ben-bukhari';
        $page = max(1, (int)($_GET['page'] ?? 1));
        $jumpNum = isset($_GET['num']) ? max(1, (int)$_GET['num']) : 0;

        $hadithItems = [];
        $totalInBook = $bookKey !== '' ? ($books[$bookKey]['total'] ?? 100) : 0;
        $perPage = 15;

        if ($bookKey !== '') {
            if ($jumpNum > 0) {
                $nums = [$jumpNum];
            } else {
                $start = ($page - 1) * $perPage + 1;
                $end = min($totalInBook, $start + $perPage - 1);
                $nums = $start <= $end ? range($start, $end) : [];
            }

            $ovMap = \App\Helpers\ScriptureOverrideHelper::getHadithOverridesBatch($bookKey, $nums);
            $rawKey = preg_replace('/^(ben|ara|eng)-/', '', $bookKey);
            $fetchCdn = function($url) {
                if (!function_exists('curl_init')) return '';
                $ch = curl_init($url);
                curl_setopt_array($ch, [
                    CURLOPT_RETURNTRANSFER => true,
                    CURLOPT_TIMEOUT => 4,
                    CURLOPT_FOLLOWLOCATION => true,
                    CURLOPT_SSL_VERIFYPEER => false,
                    CURLOPT_USERAGENT => 'Mozilla/5.0 NurLabApp/1.0',
                ]);
                $r = curl_exec($ch);
                curl_close($ch);
                $j = $r ? json_decode($r, true) : null;
                return $j['hadiths'][0]['text'] ?? '';
            };

            $toSync = [];
            foreach ($nums as $n) {
                $ov = $ovMap[$n] ?? null;
                $ar = $ov['text_ar'] ?? '';
                $bn = $ov['text_bn'] ?? '';
                $en = $ov['text_en'] ?? '';
                if ($bn === '' && $ar === '') {
                    $bn = $fetchCdn("https://cdn.jsdelivr.net/gh/fawazahmed0/hadith-api@1/editions/{$bookKey}/{$n}.json");
                    $ar = $fetchCdn("https://cdn.jsdelivr.net/gh/fawazahmed0/hadith-api@1/editions/ara-{$rawKey}/{$n}.json");
                    if ($bn !== '' || $ar !== '') {
                        $toSync[] = ['num' => $n, 'text_bn' => $bn, 'text_ar' => $ar];
                    }
                }
                $hadithItems[] = [
                    'num' => $n,
                    'text_ar' => $ar,
                    'text_bn' => $bn,
                    'text_en' => $en,
                    'grade_note' => $ov['grade_note'] ?? '',
                    'audio_url' => $ov['audio_url'] ?? '',
                    'is_edited' => !empty($ov['_edited']),
                ];
            }
            if (!empty($toSync)) {
                \App\Helpers\ScriptureOverrideHelper::saveHadithBatchToCustomDb($bookKey, $toSync);
            }
        }

        $editedList = \App\Helpers\ScriptureOverrideHelper::listHadithOverrides();
        $dbConfig = \App\Helpers\ScriptureOverrideHelper::getDbConfig();
        $dbStats = \App\Helpers\ScriptureOverrideHelper::getHadithDbStats();

        $this->view('admin/hadith_manage', [
            'current_page' => 'hadith_manage',
            'title' => 'আল-হাদিস কন্ট্রোল ও অনুবাদ এডিট',
            'books' => $books,
            'book_key' => $bookKey,
            'page' => $page,
            'per_page' => $perPage,
            'jump_num' => $jumpNum,
            'hadith_items' => $hadithItems,
            'edited_list' => $editedList,
            'db_config' => $dbConfig['hadith'],
            'db_stats' => $dbStats,
            'settings' => $this->siteSettings,
        ]);
    }

    public function hadith_save_override() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            require_once APPPATH . 'Helpers/ScriptureOverrideHelper.php';
            $bookKey = trim($_POST['book_key'] ?? 'ben-bukhari');
            $hadithNum = max(1, (int)($_POST['hadith_num'] ?? 1));
            $page = max(1, (int)($_POST['return_page'] ?? 1));
            \App\Helpers\ScriptureOverrideHelper::saveHadithOverride(
                $bookKey,
                $hadithNum,
                trim($_POST['text_ar'] ?? ''),
                trim($_POST['text_bn'] ?? ''),
                trim($_POST['text_en'] ?? ''),
                trim($_POST['grade_note'] ?? ''),
                trim($_POST['audio_url'] ?? '')
            );
            header('Location: ' . URLROOT . '/admin/hadith_manage?book=' . urlencode($bookKey) . '&page=' . $page . '&msg=saved#hadith-' . $hadithNum);
            exit;
        }
        header('Location: ' . URLROOT . '/admin/hadith_manage');
        exit;
    }

    public function hadith_delete_override() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            require_once APPPATH . 'Helpers/ScriptureOverrideHelper.php';
            $bookKey = trim($_POST['book_key'] ?? 'ben-bukhari');
            $hadithNum = max(1, (int)($_POST['hadith_num'] ?? 1));
            \App\Helpers\ScriptureOverrideHelper::deleteHadithOverride($bookKey, $hadithNum);
            header('Location: ' . URLROOT . '/admin/hadith_manage?book=' . urlencode($bookKey) . '&num=' . $hadithNum . '&msg=reset');
            exit;
        }
        header('Location: ' . URLROOT . '/admin/hadith_manage');
        exit;
    }

    public function scripture_db_save() {
        require_once APPPATH . 'Helpers/ScriptureOverrideHelper.php';
        $type = ($_POST['db_type'] ?? 'quran') === 'hadith' ? 'hadith' : 'quran';
        \App\Helpers\ScriptureOverrideHelper::saveDbConfig($type, $_POST);
        $redirect = ($type === 'hadith') ? '/admin/hadith_manage?msg=db_saved' : '/admin/quran_manage?msg=db_saved';
        header('Location: ' . URLROOT . $redirect);
        exit;
    }

    public function scripture_db_test() {
        header('Content-Type: application/json; charset=utf-8');
        require_once APPPATH . 'Helpers/ScriptureOverrideHelper.php';
        $type = ($_POST['db_type'] ?? 'quran') === 'hadith' ? 'hadith' : 'quran';
        $cfg = $_POST;
        if (empty($cfg['password'])) {
            $saved = \App\Helpers\ScriptureOverrideHelper::getDbConfig();
            $cfg['password'] = $saved[$type]['password'] ?? '';
        }
        echo json_encode(\App\Helpers\ScriptureOverrideHelper::testCustomDb($type, $cfg), JSON_UNESCAPED_UNICODE);
        exit;
    }

    public function scripture_db_create_table() {
        header('Content-Type: application/json; charset=utf-8');
        require_once APPPATH . 'Helpers/ScriptureOverrideHelper.php';
        $type = ($_POST['db_type'] ?? 'quran') === 'hadith' ? 'hadith' : 'quran';
        echo json_encode(\App\Helpers\ScriptureOverrideHelper::createStandardTable($type), JSON_UNESCAPED_UNICODE);
        exit;
    }

    public function quran_sync_surah() {
        header('Content-Type: application/json; charset=utf-8');
        require_once APPPATH . 'Helpers/ScriptureOverrideHelper.php';
        $surahNum = max(1, min(114, (int)($_POST['surah'] ?? 1)));
        $cacheFile = APPPATH . "cache/quran/surah_{$surahNum}.json";
        $ayahs = [];
        if (is_file($cacheFile)) {
            $p = json_decode(@file_get_contents($cacheFile), true);
            if (!empty($p['ayahs'])) $ayahs = $p['ayahs'];
        }
        if (empty($ayahs) && function_exists('curl_init')) {
            $ch = curl_init("https://api.alquran.cloud/v1/surah/{$surahNum}/editions/quran-uthmani,bn.bengali,en.transliteration");
            curl_setopt_array($ch, [
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_TIMEOUT => 15,
                CURLOPT_FOLLOWLOCATION => true,
                CURLOPT_SSL_VERIFYPEER => false,
                CURLOPT_USERAGENT => 'Mozilla/5.0 NurLabApp/1.0',
            ]);
            $resp = curl_exec($ch);
            curl_close($ch);
            if ($resp) {
                $cJson = json_decode($resp, true);
                if (isset($cJson['data'][0]['ayahs']) && isset($cJson['data'][1]['ayahs'])) {
                    $uth = $cJson['data'][0];
                    $bn  = $cJson['data'][1];
                    $tr  = $cJson['data'][2] ?? null;
                    foreach ($uth['ayahs'] as $idx => $a) {
                        $ayahs[] = [
                            'num' => (int)$a['numberInSurah'],
                            'arabic' => $a['text'] ?? '',
                            'bangla' => $bn['ayahs'][$idx]['text'] ?? '',
                            'transliteration' => $tr['ayahs'][$idx]['text'] ?? '',
                            'tafsir' => null,
                        ];
                    }
                    if (!is_dir(dirname($cacheFile))) @mkdir(dirname($cacheFile), 0775, true);
                    @file_put_contents($cacheFile, json_encode(['success' => true, 'surah' => $surahNum, 'ayahs' => $ayahs], JSON_UNESCAPED_UNICODE));
                }
            }
        }
        // Also fetch all 4 Bangla Tafsirs for the whole surah from Quran.com API
        if (!empty($ayahs) && function_exists('curl_init')) {
            $tafsirCols = ['165' => 'tafsir', '166' => 'tafsir_166', '164' => 'tafsir_164', '381' => 'tafsir_381'];
            foreach ($tafsirCols as $tid => $colName) {
                $chT = curl_init("https://api.quran.com/api/v4/tafsirs/{$tid}/by_chapter/{$surahNum}?per_page=300");
                curl_setopt_array($chT, [
                    CURLOPT_RETURNTRANSFER => true,
                    CURLOPT_TIMEOUT => 12,
                    CURLOPT_FOLLOWLOCATION => true,
                    CURLOPT_SSL_VERIFYPEER => false,
                    CURLOPT_USERAGENT => 'Mozilla/5.0 NurLabApp/1.0',
                ]);
                $tResp = curl_exec($chT);
                curl_close($chT);
                $tJson = $tResp ? json_decode($tResp, true) : null;
                if (!empty($tJson['tafsirs']) && is_array($tJson['tafsirs'])) {
                    $tMap = [];
                    foreach ($tJson['tafsirs'] as $tf) {
                        if (!empty($tf['verse_key']) && !empty($tf['text'])) {
                            $parts = explode(':', $tf['verse_key']);
                            if (isset($parts[1])) $tMap[(int)$parts[1]] = $tf['text'];
                        }
                    }
                    foreach ($ayahs as &$ay) {
                        $n = (int)($ay['num'] ?? 0);
                        if (empty($ay[$colName]) && isset($tMap[$n])) {
                            $ay[$colName] = $tMap[$n];
                        }
                    }
                    unset($ay);
                }
            }
        }
        $saved = \App\Helpers\ScriptureOverrideHelper::saveSurahToCustomDb($surahNum, $ayahs);
        echo json_encode(['success' => $saved > 0, 'surah' => $surahNum, 'saved' => $saved], JSON_UNESCAPED_UNICODE);
        exit;
    }

    public function hadith_sync_book() {
        header('Content-Type: application/json; charset=utf-8');
        @set_time_limit(240);
        @ini_set('memory_limit', '512M');
        require_once APPPATH . 'Helpers/ScriptureOverrideHelper.php';
        $bookKey = trim($_POST['book'] ?? 'ben-bukhari');
        $rawKey = preg_replace('/^(ben|ara|eng)-/', '', $bookKey);
        $fetchUrl = function($url) {
            if (!function_exists('curl_init')) return null;
            $ch = curl_init($url);
            curl_setopt_array($ch, [
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_ENCODING       => '',
                CURLOPT_TIMEOUT        => 90,
                CURLOPT_CONNECTTIMEOUT => 10,
                CURLOPT_FOLLOWLOCATION => true,
                CURLOPT_SSL_VERIFYPEER => false,
                CURLOPT_USERAGENT      => 'Mozilla/5.0 NurLabApp/1.0',
            ]);
            $r = curl_exec($ch);
            curl_close($ch);
            return $r ? json_decode($r, true) : null;
        };

        $bnData = $fetchUrl("https://cdn.jsdelivr.net/gh/fawazahmed0/hadith-api@1/editions/ben-{$rawKey}.min.json")
               ?: $fetchUrl("https://cdn.jsdelivr.net/gh/fawazahmed0/hadith-api@1/editions/ben-{$rawKey}.json");
        $arData = $fetchUrl("https://cdn.jsdelivr.net/gh/fawazahmed0/hadith-api@1/editions/ara-{$rawKey}.min.json")
               ?: $fetchUrl("https://cdn.jsdelivr.net/gh/fawazahmed0/hadith-api@1/editions/ara-{$rawKey}.json");
        $enData = $fetchUrl("https://cdn.jsdelivr.net/gh/fawazahmed0/hadith-api@1/editions/eng-{$rawKey}.min.json");

        $extractGrade = function($h) {
            if (empty($h['grades']) || !is_array($h['grades'])) return '';
            $g = $h['grades'][0];
            $rawGrade = trim((string)($g['grade'] ?? ''));
            $scholar  = trim((string)($g['name'] ?? ''));
            if ($rawGrade === '') return '';
            $bnGrade = $rawGrade;
            if (stripos($rawGrade, 'Hasan Sahih') !== false || stripos($rawGrade, 'Sahih Hasan') !== false) {
                $bnGrade = 'হাসান সহীহ';
            } elseif (stripos($rawGrade, 'Sahih') !== false || stripos($rawGrade, 'صحيح') !== false) {
                $bnGrade = 'সহীহ';
            } elseif (stripos($rawGrade, 'Hasan') !== false || stripos($rawGrade, 'حسن') !== false) {
                $bnGrade = 'হাসান';
            } elseif (stripos($rawGrade, 'Mawdu') !== false || stripos($rawGrade, 'Fabricated') !== false || stripos($rawGrade, 'موضوع') !== false) {
                $bnGrade = 'জাল (মাওযূ)';
            } elseif (stripos($rawGrade, 'Daif') !== false || stripos($rawGrade, 'Weak') !== false || stripos($rawGrade, 'ضعيف') !== false) {
                $bnGrade = 'যঈফ';
            }
            return $scholar !== '' ? "{$bnGrade} ({$scholar})" : $bnGrade;
        };

        $byNum = [];
        foreach ($bnData['hadiths'] ?? [] as $h) {
            $n = (int)($h['hadithnumber'] ?? 0);
            if ($n > 0) {
                if (!isset($byNum[$n])) $byNum[$n] = ['num' => $n, 'text_bn' => '', 'text_ar' => '', 'text_en' => '', 'grade_note' => ''];
                $txt = trim((string)($h['text'] ?? ''));
                if ($txt !== '') $byNum[$n]['text_bn'] = $byNum[$n]['text_bn'] !== '' ? ($byNum[$n]['text_bn'] . "\n" . $txt) : $txt;
                if ($byNum[$n]['grade_note'] === '') $byNum[$n]['grade_note'] = $extractGrade($h);
            }
        }
        foreach ($arData['hadiths'] ?? [] as $h) {
            $n = (int)($h['hadithnumber'] ?? 0);
            if ($n > 0) {
                if (!isset($byNum[$n])) $byNum[$n] = ['num' => $n, 'text_bn' => '', 'text_ar' => '', 'text_en' => '', 'grade_note' => ''];
                $txt = trim((string)($h['text'] ?? ''));
                if ($txt !== '') $byNum[$n]['text_ar'] = $byNum[$n]['text_ar'] !== '' ? ($byNum[$n]['text_ar'] . "\n" . $txt) : $txt;
                if ($byNum[$n]['grade_note'] === '') $byNum[$n]['grade_note'] = $extractGrade($h);
            }
        }
        foreach ($enData['hadiths'] ?? [] as $h) {
            $n = (int)($h['hadithnumber'] ?? 0);
            if ($n > 0) {
                if (!isset($byNum[$n])) $byNum[$n] = ['num' => $n, 'text_bn' => '', 'text_ar' => '', 'text_en' => '', 'grade_note' => ''];
                $txt = trim((string)($h['text'] ?? ''));
                if ($txt !== '') $byNum[$n]['text_en'] = $byNum[$n]['text_en'] !== '' ? ($byNum[$n]['text_en'] . "\n" . $txt) : $txt;
                if ($byNum[$n]['grade_note'] === '') $byNum[$n]['grade_note'] = $extractGrade($h);
            }
        }
        if (in_array($rawKey, ['bukhari', 'muslim'], true)) {
            foreach ($byNum as &$item) {
                if ($item['grade_note'] === '') $item['grade_note'] = 'সহীহ';
            }
            unset($item);
        }
        $saved = \App\Helpers\ScriptureOverrideHelper::saveHadithBatchToCustomDb($bookKey, array_values($byNum));
        echo json_encode([
            'success' => $saved > 0,
            'book' => $bookKey,
            'saved' => $saved,
            'ben_count' => count($bnData['hadiths'] ?? []),
            'ar_count' => count($arData['hadiths'] ?? []),
            'en_count' => count($enData['hadiths'] ?? []),
        ], JSON_UNESCAPED_UNICODE);
        exit;
    }
}


