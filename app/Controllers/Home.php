<?php
namespace App\Controllers;
use App\Core\Controller;

class Home extends Controller {
    public function __construct() {
        service('session');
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

        // Try cURL first (which works on live hosts where allow_url_fopen is disabled)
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

        // Fallback to file_get_contents if cURL was disabled or failed
        if ($audio === false) {
            $options = [
                "http" => [
                    "header" => "User-Agent: Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/100.0.0.0 Safari/537.36\r\n",
                    "timeout" => 10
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

    public function index() {
        $data = \App\Helpers\Cache::get('home_page');
        if ($data === null) {
            $postModel = $this->model('PostModel');
            $adminModel = $this->model('AdminModel');
            
            $data = [
                'title' => 'Home',
                'posts' => $postModel->getAllPosts(12),
                'slides' => $adminModel->getSlides(),
                'breaking_news' => $adminModel->getBreakingNews(),
                'prayer_times' => $adminModel->getPrayerTimes(),
                'team' => $adminModel->getTeamMembers(),
                'scopes' => $adminModel->getScopes(),
                'about_sections' => $adminModel->getAboutSections(),
                'reviews' => $adminModel->getReviews(),
                'faqs' => $adminModel->getFaqs(true),
                'menus' => $adminModel->getMenus(),
                'sub_menus' => $adminModel->getSubMenus(),
                'settings' => $adminModel->getSettings(),
                'yt_videos' => $adminModel->getYTVideos(),
                'recent_questions' => $adminModel->getUserQuestions(18, 'answered'),
                'sidebar_slides' => $adminModel->getSidebarSlides()
            ];
            \App\Helpers\Cache::set('home_page', $data, 300);
        }

        // Fetch dynamic randomized posts for each main category on every page reload
        $postModel = $this->model('PostModel');
        $data['category_sections'] = $postModel->getRandomPostsForMainCategories(12);

        // YouTube Auto Live & Auto Sync Handling
        if (!class_exists(\App\Helpers\YouTubeService::class)) {
            require_once APPPATH . 'Helpers/YouTubeService.php';
        }
        $ytSettings = $data['settings'] ?? [];
        $ytApiKey = !empty($ytSettings['youtube_api_key']) ? trim($ytSettings['youtube_api_key']) : '';
        $ytChannelId = !empty($ytSettings['youtube_channel_id']) ? trim($ytSettings['youtube_channel_id']) : '';

        if (!empty($ytApiKey) && !empty($ytChannelId)) {
            // Check Auto Live Stream
            $currentStatus = $ytSettings['youtube_status'] ?? '';
            if ($currentStatus !== 'disabled') {
                $liveStatus = \App\Helpers\YouTubeService::checkLiveStream($ytApiKey, $ytChannelId);
                if (!empty($liveStatus['is_live']) && !empty($liveStatus['video_id'])) {
                    $data['settings']['youtube_status'] = 'active';
                    $data['settings']['youtube_video_id'] = $liveStatus['video_id'];
                    if (!empty($liveStatus['title'])) {
                        $data['settings']['youtube_title'] = $liveStatus['title'];
                    }
                    if ($currentStatus !== 'active' || ($ytSettings['youtube_video_id'] ?? '') !== $liveStatus['video_id']) {
                        $adminModel->updateSetting('youtube_status', 'active');
                        $adminModel->updateSetting('youtube_video_id', $liveStatus['video_id']);
                        if (!empty($liveStatus['title'])) {
                            $adminModel->updateSetting('youtube_title', $liveStatus['title']);
                        }
                    }
                } else if ($currentStatus === 'auto' || $currentStatus === 'active') {
                    $data['settings']['youtube_status'] = 'inactive';
                    if ($currentStatus === 'active') {
                        $adminModel->updateSetting('youtube_status', 'auto');
                    }
                }
            }

            // Periodic Auto Sync of Videos (Runs in background every 6 hours if enabled)
            if (($ytSettings['youtube_auto_sync'] ?? '') === 'yes') {
                $lastSync = $ytSettings['youtube_last_sync'] ?? null;
                if (empty($lastSync) || (time() - strtotime($lastSync) > 21600)) {
                    \App\Helpers\YouTubeService::syncVideosToDatabase($ytApiKey, $ytChannelId);
                }
            }
        }

        $this->view('home/index', $data);
    }

    public function check_yt_live_ajax() {
        header('Content-Type: application/json; charset=utf-8');
        try {
            if (!class_exists(\App\Helpers\YouTubeService::class)) {
                require_once APPPATH . 'Helpers/YouTubeService.php';
            }
            $adminModel = $this->model('AdminModel');
            $settings = $adminModel->getSettings();

            $apiKey = !empty($settings['youtube_api_key']) ? trim($settings['youtube_api_key']) : '';
            $channelId = !empty($settings['youtube_channel_id']) ? trim($settings['youtube_channel_id']) : '';

            if (empty($apiKey) || empty($channelId)) {
                echo json_encode(['is_live' => false, 'error' => 'API credentials not configured']);
                exit;
            }

            $live = \App\Helpers\YouTubeService::checkLiveStream($apiKey, $channelId, false);

            if (!empty($live['is_live']) && !empty($live['video_id'])) {
                if (($settings['youtube_status'] ?? '') !== 'active' || ($settings['youtube_video_id'] ?? '') !== $live['video_id']) {
                    $adminModel->updateSetting('youtube_status', 'active');
                    $adminModel->updateSetting('youtube_video_id', $live['video_id']);
                    if (!empty($live['title'])) {
                        $adminModel->updateSetting('youtube_title', $live['title']);
                    }
                    \App\Helpers\Cache::clear();
                }
            } else {
                if (($settings['youtube_status'] ?? '') === 'active') {
                    $adminModel->updateSetting('youtube_status', 'auto');
                    \App\Helpers\Cache::clear();
                }
            }

            $chanUrl = !empty($settings['youtube_channel_url']) 
                ? $settings['youtube_channel_url'] 
                : (!empty($channelId) ? 'https://www.youtube.com/channel/' . $channelId : 'https://www.youtube.com');

            echo json_encode([
                'is_live'     => !empty($live['is_live']),
                'video_id'    => $live['video_id'] ?? null,
                'title'       => $live['title'] ?? ($settings['youtube_title'] ?? 'আমরা এখন লাইভে আছি!'),
                'channel_url' => $chanUrl
            ], JSON_UNESCAPED_UNICODE);
            exit;
        } catch (\Throwable $e) {
            echo json_encode(['is_live' => false, 'error' => $e->getMessage()]);
            exit;
        }
    }

    public function post($slug) {
        $cache_key = 'post_page_' . $slug;
        $data = \App\Helpers\Cache::get($cache_key);
        
        $postModel = $this->model('PostModel');
        
        if ($data === null) {
            $post = \App\Helpers\Cache::get('post_lookup_' . $slug);
            if ($post === null) {
                $post = $postModel->getPostBySlug($slug);
                if ($post) {
                    \App\Helpers\Cache::set('post_lookup_' . $slug, $post, 300);
                }
            }
            
            if (!$post) {
                header('Location: ' . URLROOT);
                exit;
            }

            $adminModel = $this->model('AdminModel');
            $db = \Config\Database::pdoConnect();
            $stmt = $db->prepare("SELECT * FROM comments WHERE post_id = ? AND status = 'approved' ORDER BY created_at ASC");
            $stmt->execute([$post['id']]);
            $comments = $stmt->fetchAll();

            $data = [
                'title' => $post['title'],
                'post' => $post,
                'post_categories' => $postModel->getPostCategories($post['id']),
                'post_authors' => $postModel->getPostAuthors($post['id']),
                'related_posts' => $postModel->getRelatedPosts($post['category_id'], $post['id'], 5),
                'recent_posts' => $postModel->getAllPosts(5),
                'popular_posts' => $postModel->getPopularPosts(5),
                'comments' => $comments,
                'sidebar_slides' => $adminModel->getSidebarSlides(),
                'recent_questions' => $adminModel->getUserQuestions(5, 'answered'),
                'settings' => $adminModel->getSettings(),
                'menus' => $adminModel->getMenus(),
                'sub_menus' => $adminModel->getSubMenus(),
                'breaking_news' => $adminModel->getBreakingNews(),
                'prayer_times' => $adminModel->getPrayerTimes()
            ];
            \App\Helpers\Cache::set($cache_key, $data, 300);
        }

        // Increment views and load live view count from database to bypass cache
        $postModel->incrementViews($data['post']['id']);
        $data['post']['views'] = $postModel->getPostViews($data['post']['id']);

        // Per-user bookmark / highlight state (kept outside the page cache)
        $data['post_is_bookmarked'] = false;
        $data['post_user_highlights'] = [];
        try { session(); } catch (\Throwable $e) {}
        $uid = (int)($_SESSION['user_id'] ?? $_SESSION['site_user_id'] ?? 0);
        if ($uid > 0) {
            try {
                require_once APPPATH . 'Helpers/UserSyncHelper.php';
                $bmIds = \App\Helpers\UserSyncHelper::getPostBookmarkIds($uid);
                $data['post_is_bookmarked'] = isset($bmIds[(int)$data['post']['id']]);
                $data['post_user_highlights'] = \App\Helpers\UserSyncHelper::getPostHighlights($uid, (int)$data['post']['id']);
            } catch (\Throwable $e) {
                error_log('Home::post user bookmark state error: ' . $e->getMessage());
            }
        }

        $this->view('home/post', $data);
    }

    public function videos() {
        $data = \App\Helpers\Cache::get('videos_page');
        if ($data === null) {
            $adminModel = $this->model('AdminModel');
            $data = [
                'title' => 'সবগুলো ভিডিও',
                'yt_videos' => $adminModel->getYTVideos(),
                'yt_categories' => $adminModel->getYTSubCategories(),
                'breaking_news' => $adminModel->getBreakingNews(),
                'slides' => $adminModel->getSlides(),
                'settings' => $adminModel->getSettings(),
                'menus' => $adminModel->getMenus(),
                'sub_menus' => $adminModel->getSubMenus(),
                'prayer_times' => $adminModel->getPrayerTimes()
            ];
            \App\Helpers\Cache::set('videos_page', $data, 300);
        }

        $this->view('home/videos', $data);
    }

    public function ajax_search() {
        header('Content-Type: application/json; charset=utf-8');
        $query = isset($_GET['q']) ? trim($_GET['q']) : (isset($_POST['q']) ? trim($_POST['q']) : '');
        if (empty($query)) {
            $query = isset($_GET['search']) ? trim($_GET['search']) : '';
        }

        if (mb_strlen($query, 'UTF-8') < 1) {
            echo json_encode([
                'status' => 'success',
                'query' => '',
                'total' => 0,
                'posts' => [],
                'questions' => []
            ], JSON_UNESCAPED_UNICODE);
            exit;
        }

        $postModel = $this->model('PostModel');
        $adminModel = $this->model('AdminModel');

        $posts = $postModel->searchPostsFast($query, 8, false, null);
        $questions = $adminModel->getFilteredUserQuestions(6, 0, 'answered', null, $query, null, false);
        $totalResults = count($posts) + count($questions);

        // Log search query for Visitor Tracking & dashboard analytics
        require_once APPPATH . 'Helpers/VisitorTracker.php';
        \App\Helpers\VisitorTracker::trackSearch($query, $totalResults, 'live_popup');

        $results = [
            'status' => 'success',
            'query' => $query,
            'total' => $totalResults,
            'posts' => $posts,
            'questions' => $questions
        ];

        echo json_encode($results, JSON_UNESCAPED_UNICODE);
        exit;
    }

    public function blog($category_slug = null) {
        $search = isset($_GET['search']) ? trim($_GET['search']) : '';
        $page = isset($_GET['page']) ? intval($_GET['page']) : 1;
        if ($page < 1) $page = 1;
        
        // Never serve stale cached page when searching
        $cache_key = empty($search) ? ('blog_page_' . ($category_slug ?? 'all') . '_page_' . $page) : null;
        
        $data = $cache_key ? \App\Helpers\Cache::get($cache_key) : null;
        
        if ($data === null) {
            $postModel = $this->model('PostModel');
            $adminModel = $this->model('AdminModel');
            
            $category_id = null;
            $category_name = 'সবগুলো নিবন্ধ';
            $questions = [];
            
            if ($category_slug !== null) {
                $db = \Config\Database::pdoConnect();
                $stmt = $db->prepare("SELECT * FROM categories WHERE slug = :slug");
                $stmt->execute(['slug' => $category_slug]);
                $category = $stmt->fetch();
                if ($category) {
                    $category_id = $category['id'];
                    $category_name = $category['name'];
                }
            }
            
            if (!empty($search)) {
                $category_name = 'সার্চ ফলাফল: "' . htmlspecialchars($search) . '"';
                $posts = $postModel->searchPostsFast($search, 200, false, null);
                foreach ($posts as &$post) {
                    $post['category_name'] = $post['main_category'] ?? ($post['secondary_categories'] ?? 'সাধারণ');
                }
                $questions = $adminModel->getFilteredUserQuestions(50, 0, 'answered', null, $search, null, false);
                require_once APPPATH . 'Helpers/VisitorTracker.php';
                \App\Helpers\VisitorTracker::trackSearch($search, count($posts) + count($questions), 'blog_search');
            } elseif ($category_id !== null) {
                $db = \Config\Database::pdoConnect();
                $stmt = $db->prepare("SELECT p.id, p.category_id, p.title, p.slug, p.excerpt, SUBSTRING(p.content, 1, 300) AS content, p.featured_image, p.post_type, p.views, p.fake_views, p.status, p.created_at, GROUP_CONCAT(c.name SEPARATOR ', ') as category_name 
                                      FROM posts p 
                                      LEFT JOIN post_categories pc ON p.id = pc.post_id
                                      LEFT JOIN categories c ON pc.category_id = c.id 
                                      WHERE p.status = 'published' 
                                      AND (p.category_id = :category_id OR p.id IN (SELECT post_id FROM post_categories WHERE category_id = :category_id))
                                      GROUP BY p.id
                                      ORDER BY p.created_at DESC");
                $stmt->execute(['category_id' => $category_id]);
                $posts = $stmt->fetchAll();

                foreach ($posts as &$post) {
                    if (empty($post['category_name']) && !empty($post['category_id'])) {
                        $stmt2 = $db->prepare("SELECT name FROM categories WHERE id = :cat_id");
                        $stmt2->execute(['cat_id' => $post['category_id']]);
                        $post['category_name'] = $stmt2->fetchColumn();
                    }
                }
            } else {
                $posts = $postModel->getAllPosts(2000);
            }
            
            // Pagination logic (40 posts per page)
            $limit = 40;
            $total_posts = count($posts);
            $total_pages = ceil($total_posts / $limit);
            if ($page > $total_pages && $total_pages > 0) $page = $total_pages;
            $offset = ($page - 1) * $limit;
            $paginated_posts = array_slice($posts, $offset, $limit);
            
            $settings = $adminModel->getSettings();
            
            $dont_miss_posts = [];
            $dont_miss_slug = $settings['dont_miss_category'] ?? '';
            if (!empty($dont_miss_slug)) {
                $db = \Config\Database::pdoConnect();
                $stmt = $db->prepare("SELECT p.id, p.category_id, p.title, p.slug, p.excerpt, SUBSTRING(p.content, 1, 300) AS content, p.featured_image, p.post_type, p.views, p.fake_views, p.status, p.created_at, GROUP_CONCAT(c.name SEPARATOR ', ') as category_name 
                                      FROM posts p 
                                      LEFT JOIN post_categories pc ON p.id = pc.post_id
                                      LEFT JOIN categories c ON pc.category_id = c.id 
                                      WHERE p.status = 'published' 
                                      AND (c.slug = :slug OR p.category_id IN (SELECT id FROM categories WHERE slug = :slug))
                                      GROUP BY p.id
                                      ORDER BY p.created_at DESC LIMIT 5");
                $stmt->execute(['slug' => $dont_miss_slug]);
                $dont_miss_posts = $stmt->fetchAll();
                
                foreach ($dont_miss_posts as &$post) {
                    if (empty($post['category_name']) && !empty($post['category_id'])) {
                        $stmt2 = $db->prepare("SELECT name FROM categories WHERE id = :cat_id");
                        $stmt2->execute(['cat_id' => $post['category_id']]);
                        $post['category_name'] = $stmt2->fetchColumn();
                    }
                }
            }
            
            $data = [
                'title' => $category_name,
                'posts' => $paginated_posts,
                'current_page' => $page,
                'total_pages' => $total_pages,
                'total_posts' => $total_posts,
                'search_questions' => $questions,
                'search_questions_count' => count($questions),
                'search_posts_count' => $total_posts,
                'dont_miss_posts' => $dont_miss_posts,
                'categories' => $postModel->getCategories(),
                'popular_posts' => $postModel->getPopularPosts(5),
                'breaking_news' => $adminModel->getBreakingNews(),
                'settings' => $settings,
                'menus' => $adminModel->getMenus(),
                'sub_menus' => $adminModel->getSubMenus(),
                'prayer_times' => $adminModel->getPrayerTimes(),
                'category_slug' => $category_slug,
                'search' => $search,
                'sidebar_slides' => $adminModel->getSidebarSlides(),
                'recent_questions' => $adminModel->getUserQuestions(5, 'answered'),
                'recent_posts' => $postModel->getAllPosts(5)
            ];
            
            if ($cache_key) {
                \App\Helpers\Cache::set($cache_key, $data, 300);
            }
        }

        $this->view('home/blog', $data);
    }

    public function dont_miss_posts_ajax() {
        $slug = $_GET['category'] ?? '';
        if (empty($slug)) {
            echo '<div style="grid-column: 1 / span 2; padding: 40px; text-align: center; color: #64748b; font-style: italic;">No category selected.</div>';
            exit;
        }

        $cache_key = 'ajax_dont_miss_' . $slug;
        $html = \App\Helpers\Cache::get($cache_key);
        if ($html !== null) {
            echo $html;
            exit;
        }

        ob_start();
        $db = \Config\Database::pdoConnect();
        $stmt = $db->prepare("SELECT p.id, p.category_id, p.title, p.slug, p.excerpt, SUBSTRING(p.content, 1, 300) AS content, p.featured_image, p.post_type, p.views, p.fake_views, p.status, p.created_at, GROUP_CONCAT(c.name SEPARATOR ', ') as category_name 
                              FROM posts p 
                              LEFT JOIN post_categories pc ON p.id = pc.post_id
                              LEFT JOIN categories c ON pc.category_id = c.id 
                              WHERE p.status = 'published' 
                              AND (c.slug = :slug OR p.category_id IN (SELECT id FROM categories WHERE slug = :slug))
                              GROUP BY p.id
                              ORDER BY p.created_at DESC LIMIT 5");
        $stmt->execute(['slug' => $slug]);
        $posts = $stmt->fetchAll();
        
        foreach ($posts as &$post) {
            if (empty($post['category_name']) && !empty($post['category_id'])) {
                $stmt2 = $db->prepare("SELECT name FROM categories WHERE id = :cat_id");
                $stmt2->execute(['cat_id' => $post['category_id']]);
                $post['category_name'] = $stmt2->fetchColumn();
            }
        }

        if (empty($posts)) {
            echo '<div style="grid-column: 1 / span 2; padding: 40px; text-align: center; color: #64748b; font-style: italic;">No posts found in this category.</div>';
            $html = ob_get_clean();
            \App\Helpers\Cache::set($cache_key, $html, 300);
            echo $html;
            exit;
        }

        $resolve_image = function($img) {
            if (empty($img)) {
                return URLROOT . '/public/img/placeholder.jpg';
            }
            if (strpos($img, 'http') === 0) {
                return $img;
            }
            $clean_name = basename($img);
            return URLROOT . '/public/img/' . $clean_name;
        };

        $left_html = '';
        $right_html = '';

        if (isset($posts[0])) {
            $dm_feat = $posts[0];
            $dm_feat_img = $resolve_image($dm_feat['featured_image']);
            $feat_url = URLROOT . '/' . $dm_feat['slug'];
            $feat_cat = htmlspecialchars($dm_feat['category_name'] ?? 'ইসলামিক');
            $feat_title = htmlspecialchars($dm_feat['title']);
            $feat_date = date('d M, Y', strtotime($dm_feat['created_at']));
            $feat_excerpt = htmlspecialchars(strip_tags(!empty($dm_feat['excerpt']) ? $dm_feat['excerpt'] : $dm_feat['content']));
            if (mb_strlen($feat_excerpt) > 180) {
                $feat_excerpt = mb_substr($feat_excerpt, 0, 180) . '...';
            }

            $left_html = '
            <div style="display: flex; flex-direction: column;">
                <div style="position: relative; overflow: hidden; height: 350px; background: #f1f5f9; border-radius: 2px; margin-bottom: 15px;">
                    <a href="' . $feat_url . '" style="display: block; width: 100%; height: 100%;">
                        <img src="' . $dm_feat_img . '" alt="' . $feat_title . '" style="width: 100%; height: 100%; object-fit: cover; transition: transform 0.6s ease;" onmouseover="this.style.transform=\'scale(1.05)\';" onmouseout="this.style.transform=\'scale(1)\';">
                    </a>
                    <span style="position: absolute; bottom: 15px; left: 15px; background: #111; color: #fff; padding: 3px 8px; font-size: 0.7rem; font-weight: 700; text-transform: uppercase;">
                        ' . $feat_cat . '
                    </span>
                </div>
                <h3 style="font-family: \'Noto Serif Bengali\', serif; font-size: 1.7rem; font-weight: 700; line-height: 1.3; margin-bottom: 10px;">
                    <a href="' . $feat_url . '" style="color: #111; text-decoration: none; transition: 0.2s;" onmouseover="this.style.color=\'#FFC81E\';" onmouseout="this.style.color=\'#111\';">
                        ' . $feat_title . '
                    </a>
                </h3>
                <div style="font-size: 0.75rem; color: #64748b; font-weight: 700; display: flex; align-items: center; gap: 10px; margin-bottom: 15px;">
                    <span style="color: #111;">এডমিন</span>
                    <span>-</span>
                    <span>' . $feat_date . '</span>
                    <span>-</span>
                    <span style="background: #111; color: #fff; padding: 2px 6px; font-size: 0.65rem; font-weight: 700; border-radius: 2px;">
                        <i class="far fa-comments"></i> 0
                    </span>
                </div>
                <p style="font-size: 0.92rem; color: #64748b; line-height: 1.6; display: -webkit-box; -webkit-line-clamp: 3; -webkit-box-orient: vertical; overflow: hidden; margin-bottom: 15px;">
                    ' . $feat_excerpt . '
                </p>
                <div style="display: flex; gap: 5px;">
                    <button style="border: 1px solid #e2e8f0; background: #fff; width: 32px; height: 30px; display: flex; align-items: center; justify-content: center; color: #64748b; font-size: 0.75rem; cursor: pointer; transition: 0.2s;" onmouseover="this.style.borderColor=\'#111\'; this.style.color=\'#111\';" onmouseout="this.style.borderColor=\'#e2e8f0\'; this.style.color=\'#64748b\';">
                        <i class="fas fa-chevron-left"></i>
                    </button>
                    <button style="border: 1px solid #e2e8f0; background: #fff; width: 32px; height: 30px; display: flex; align-items: center; justify-content: center; color: #64748b; font-size: 0.75rem; cursor: pointer; transition: 0.2s;" onmouseover="this.style.borderColor=\'#111\'; this.style.color=\'#111\';" onmouseout="this.style.borderColor=\'#e2e8f0\'; this.style.color=\'#64748b\';">
                        <i class="fas fa-chevron-right"></i>
                    </button>
                </div>
            </div>
            ';
        }

        $right_html = '<div style="display: flex; flex-direction: column; gap: 20px;">';
        foreach (array_slice($posts, 1) as $dm_post) {
            $dm_post_img = $resolve_image($dm_post['featured_image']);
            $post_url = URLROOT . '/' . $dm_post['slug'];
            $post_title = htmlspecialchars($dm_post['title']);
            $post_date = date('M d, Y', strtotime($dm_post['created_at']));
            
            $right_html .= '
            <div style="display: flex; gap: 15px; align-items: flex-start;">
                <div style="flex: 0 0 140px; height: 95px; overflow: hidden; background: #f1f5f9; border-radius: 2px;">
                    <a href="' . $post_url . '" style="display: block; width: 100%; height: 100%;">
                        <img src="' . $dm_post_img . '" alt="' . $post_title . '" style="width: 100%; height: 100%; object-fit: cover; transition: transform 0.6s ease;" onmouseover="this.style.transform=\'scale(1.05)\';" onmouseout="this.style.transform=\'scale(1)\';">
                    </a>
                </div>
                <div style="flex: 1;">
                    <h4 style="font-family: \'Noto Serif Bengali\', serif; font-size: 1.05rem; font-weight: 700; line-height: 1.3; margin-bottom: 6px;">
                        <a href="' . $post_url . '" style="color: #111; text-decoration: none; transition: 0.2s;" onmouseover="this.style.color=\'#FFC81E\';" onmouseout="this.style.color=\'#111\';">
                            ' . $post_title . '
                        </a>
                    </h4>
                    <span style="font-size: 0.75rem; color: #64748b; font-weight: 500;">
                        ' . $post_date . '
                    </span>
                </div>
            </div>
            ';
        }
        $right_html .= '</div>';

        echo $left_html . $right_html;
        $html = ob_get_clean();
        \App\Helpers\Cache::set($cache_key, $html, 300);
        echo $html;
        exit;
    }

    public function category_posts_ajax() {
        $slug = $_GET['category'] ?? '';
        if (empty($slug)) {
            echo '<div style="grid-column: 1 / span 2; padding: 40px; text-align: center; color: #64748b; font-style: italic;">No category selected.</div>';
            exit;
        }

        $cache_key = 'ajax_category_posts_' . $slug;
        $html = \App\Helpers\Cache::get($cache_key);
        if ($html !== null) {
            echo $html;
            exit;
        }

        ob_start();
        $db = \Config\Database::pdoConnect();
        
        $stmt_cat = $db->prepare("SELECT id, name FROM categories WHERE slug = ? LIMIT 1");
        $stmt_cat->execute([$slug]);
        $category = $stmt_cat->fetch();
        if (!$category) {
            echo '<div style="grid-column: 1 / span 2; padding: 40px; text-align: center; color: #64748b; font-style: italic;">Category not found.</div>';
            $html = ob_get_clean();
            \App\Helpers\Cache::set($cache_key, $html, 300);
            echo $html;
            exit;
        }
        $category_id = $category['id'];
        $category_name = $category['name'];

        $stmt = $db->prepare("SELECT p.id, p.category_id, p.title, p.slug, p.excerpt, SUBSTRING(p.content, 1, 300) AS content, p.featured_image, p.post_type, p.views, p.fake_views, p.status, p.created_at, GROUP_CONCAT(c.name SEPARATOR ', ') as category_name 
                              FROM posts p 
                              LEFT JOIN post_categories pc ON p.id = pc.post_id
                              LEFT JOIN categories c ON pc.category_id = c.id 
                              WHERE p.status = 'published' 
                              AND (p.category_id = :category_id OR p.id IN (SELECT post_id FROM post_categories WHERE category_id = :category_id))
                              GROUP BY p.id
                              ORDER BY p.created_at DESC LIMIT 6");
        $stmt->execute(['category_id' => $category_id]);
        $posts_list = $stmt->fetchAll();

        foreach ($posts_list as &$post) {
            if (empty($post['category_name']) && !empty($post['category_id'])) {
                $stmt2 = $db->prepare("SELECT name FROM categories WHERE id = :cat_id");
                $stmt2->execute(['cat_id' => $post['category_id']]);
                $post['category_name'] = $stmt2->fetchColumn();
            }
        }

        if (empty($posts_list)) {
            echo '<div style="grid-column: 1 / span 2; padding: 40px; text-align: center; color: #64748b; font-style: italic;">No posts found in this category.</div>';
            $html = ob_get_clean();
            \App\Helpers\Cache::set($cache_key, $html, 300);
            echo $html;
            exit;
        }

        $resolve_image = function($img) {
            if (empty($img)) {
                return URLROOT . '/public/img/earth.jpg';
            }
            if (strpos($img, 'http') === 0) {
                return $img;
            }
            return URLROOT . '/public/img/' . basename($img);
        };

        echo '<div>';
        if (isset($posts_list[0])) {
            $p = $posts_list[0];
            $img = $resolve_image($p['featured_image']);
            $excerpt = strip_tags(!empty($p['excerpt']) ? $p['excerpt'] : $p['content']);
            if (mb_strlen($excerpt) > 180) {
                $excerpt = mb_substr($excerpt, 0, 180) . '...';
            }
            echo '
            <div class="np-post-card">
                <div class="np-post-image">
                    <img src="' . $img . '" alt="' . htmlspecialchars($p['title']) . '">
                </div>
                <h3 class="np-post-title"><a href="' . URLROOT . '/' . $p['slug'] . '">' . htmlspecialchars($p['title']) . '</a></h3>
                <div class="np-post-meta">
                    <span>Admin</span>
                    <span>-</span>
                    <span>' . date('M d, Y', strtotime($p['created_at'])) . '</span>
                </div>
                <p class="np-post-excerpt">' . $excerpt . '</p>
            </div>';
        }

        for ($i = 2; $i <= 3; $i++) {
            if (isset($posts_list[$i])) {
                $p = $posts_list[$i];
                $img = $resolve_image($p['featured_image']);
                echo '
                <div class="np-list-item">
                    <div class="np-list-thumb">
                        <img src="' . $img . '" alt="' . htmlspecialchars($p['title']) . '">
                    </div>
                    <div>
                        <h4 class="np-list-title"><a href="' . URLROOT . '/' . $p['slug'] . '">' . htmlspecialchars($p['title']) . '</a></h4>
                        <div class="np-list-meta">' . date('M d, Y', strtotime($p['created_at'])) . '</div>
                    </div>
                </div>';
            }
        }
        echo '</div>';

        echo '<div>';
        if (isset($posts_list[1])) {
            $p = $posts_list[1];
            $img = $resolve_image($p['featured_image']);
            $excerpt = strip_tags(!empty($p['excerpt']) ? $p['excerpt'] : $p['content']);
            if (mb_strlen($excerpt) > 180) {
                $excerpt = mb_substr($excerpt, 0, 180) . '...';
            }
            echo '
            <div class="np-post-card">
                <div class="np-post-image">
                    <img src="' . $img . '" alt="' . htmlspecialchars($p['title']) . '">
                </div>
                <h3 class="np-post-title"><a href="' . URLROOT . '/' . $p['slug'] . '">' . htmlspecialchars($p['title']) . '</a></h3>
                <div class="np-post-meta">
                    <span>Admin</span>
                    <span>-</span>
                    <span>' . date('M d, Y', strtotime($p['created_at'])) . '</span>
                </div>
                <p class="np-post-excerpt">' . $excerpt . '</p>
            </div>';
        }

        for ($i = 4; $i <= 5; $i++) {
            if (isset($posts_list[$i])) {
                $p = $posts_list[$i];
                $img = $resolve_image($p['featured_image']);
                echo '
                <div class="np-list-item">
                    <div class="np-list-thumb">
                        <img src="' . $img . '" alt="' . htmlspecialchars($p['title']) . '">
                    </div>
                    <div>
                        <h4 class="np-list-title"><a href="' . URLROOT . '/' . $p['slug'] . '">' . htmlspecialchars($p['title']) . '</a></h4>
                        <div class="np-list-meta">' . date('M d, Y', strtotime($p['created_at'])) . '</div>
                    </div>
                </div>';
            }
        }
        echo '</div>';
        $html = ob_get_clean();
        \App\Helpers\Cache::set($cache_key, $html, 300);
        echo $html;
        exit;
    }

    public function author($slug = '') {
        $slug = trim((string)$slug);
        if ($slug === '') {
            header('Location: ' . URLROOT);
            exit;
        }

        $db = \Config\Database::pdoConnect();
        $st = $db->prepare("SELECT * FROM customer_users WHERE author_slug = ? AND is_author = 1 LIMIT 1");
        $st->execute([$slug]);
        $author = $st->fetch(\PDO::FETCH_ASSOC);

        if (!$author) {
            try { $this->response->setStatusCode(404); } catch (\Throwable $e) { http_response_code(404); }
            $adminModel = $this->model('AdminModel');
            $data = [
                'title' => 'লেখক খুঁজে পাওয়া যায়নি',
                'author' => null,
                'author_request' => null,
                'author_posts' => [],
                'settings' => $adminModel->getSettings(),
                'menus' => $adminModel->getMenus(),
                'sub_menus' => $adminModel->getSubMenus(),
                'breaking_news' => $adminModel->getBreakingNews(),
                'prayer_times' => $adminModel->getPrayerTimes()
            ];
            $this->view('home/author', $data);
            return;
        }

        $posts = [];
        try {
            $ps = $db->prepare(
                "SELECT p.id, p.title, p.slug, p.excerpt, p.featured_image, p.created_at, p.views,
                        c.name AS category_name, c.slug AS category_slug
                 FROM posts p
                 LEFT JOIN categories c ON c.id = p.category_id
                 WHERE p.author_user_id = ? AND p.status = 'published'
                 ORDER BY p.created_at DESC
                 LIMIT 60"
            );
            $ps->execute([(int)$author['id']]);
            $posts = $ps->fetchAll(\PDO::FETCH_ASSOC);
        } catch (\Throwable $e) {
            error_log('Home::author posts error: ' . $e->getMessage());
        }

        // Latest approved author request carries the extra public details (education, profession, etc.)
        $req = null;
        try {
            $rs = $db->prepare("SELECT * FROM author_requests WHERE user_id = ? AND status = 'approved' ORDER BY reviewed_at DESC, id DESC LIMIT 1");
            $rs->execute([(int)$author['id']]);
            $req = $rs->fetch(\PDO::FETCH_ASSOC) ?: null;
        } catch (\Throwable $e) {
            error_log('Home::author request error: ' . $e->getMessage());
        }

        $adminModel = $this->model('AdminModel');
        $data = [
            'title' => (string)($author['name'] ?? 'লেখক'),
            'author' => $author,
            'author_request' => $req,
            'author_posts' => $posts,
            'settings' => $adminModel->getSettings(),
            'menus' => $adminModel->getMenus(),
            'sub_menus' => $adminModel->getSubMenus(),
            'breaking_news' => $adminModel->getBreakingNews(),
            'prayer_times' => $adminModel->getPrayerTimes()
        ];
        $this->view('home/author', $data);
    }

    public function about() {
        $adminModel = $this->model('AdminModel');
        $data = [
            'title' => 'আমাদের সম্পর্কে',
            'settings' => $adminModel->getSettings(),
            'menus' => $adminModel->getMenus(),
            'sub_menus' => $adminModel->getSubMenus(),
            'about_sections' => $adminModel->getAboutSections(),
            'team' => $adminModel->getTeamMembers(),
            'scopes' => $adminModel->getScopes(),
            'yt_videos' => $adminModel->getYTVideos(),
            'breaking_news' => $adminModel->getBreakingNews(),
            'prayer_times' => $adminModel->getPrayerTimes()
        ];
        $this->view('home/about', $data);
    }

    public function records() {
        $adminModel = $this->model('AdminModel');
        $db = \Config\Database::pdoConnect();
        $search = trim($_GET['q'] ?? '');
        $filter = $_GET['filter'] ?? 'all';

        $persons = [];
        $records = [];
        try {
            $hasTables = $db->query("SHOW TABLES LIKE 'records_persons'")->fetchColumn();
            if ($hasTables) {
                $pQuery = "
                    SELECT 
                        p.*,
                        COUNT(r.id) AS total_records,
                        MAX(r.id) AS latest_record_id,
                        GROUP_CONCAT(DISTINCT r.crime_type SEPARATOR ', ') AS all_crime_types,
                        MAX(r.status) AS latest_status
                    FROM `records_persons` p
                    LEFT JOIN `records` r ON r.person_id = p.id
                ";
                $conds = ["COALESCE(p.is_public, 1) = 1"];
                $params = [];
                if ($search !== '') {
                    $conds[] = "(p.name LIKE ? OR p.alias LIKE ? OR p.address LIKE ? OR r.crime_type LIKE ? OR r.description LIKE ?)";
                    $like = "%$search%";
                    $params = [$like, $like, $like, $like, $like];
                }
                if ($filter === 'wanted') {
                    $conds[] = "p.is_most_wanted = 1";
                }
                if (!empty($conds)) {
                    $pQuery .= " WHERE " . implode(' AND ', $conds);
                }
                $pQuery .= " GROUP BY p.id ORDER BY p.is_most_wanted DESC, p.id DESC";

                $pStmt = $db->prepare($pQuery);
                $pStmt->execute($params);
                $persons = $pStmt->fetchAll(\PDO::FETCH_ASSOC) ?: [];

                // Fetch all records belonging to public persons mapped by person_id
                $rStmt = $db->query("
                    SELECT r.* FROM `records` r
                    INNER JOIN `records_persons` p ON r.person_id = p.id
                    WHERE COALESCE(p.is_public, 1) = 1
                    ORDER BY r.id DESC
                ");
                if ($rStmt) {
                    $records = $rStmt->fetchAll(\PDO::FETCH_ASSOC) ?: [];
                }
            }
        } catch (\Throwable $e) {
            $persons = [];
            $records = [];
        }

        $recordsByPerson = [];
        foreach ($records as $rec) {
            $pid = (int)($rec['person_id'] ?? 0);
            $recordsByPerson[$pid][] = $rec;
        }

        $data = [
            'title' => 'Records | উন্মুক্ত তথ্যভাণ্ডার',
            'persons' => $persons,
            'records' => $records,
            'records_by_person' => $recordsByPerson,
            'search' => $search,
            'filter' => $filter,
            'settings' => $adminModel->getSettings(),
            'menus' => $adminModel->getMenus(),
            'sub_menus' => $adminModel->getSubMenus(),
            'breaking_news' => $adminModel->getBreakingNews(),
            'prayer_times' => $adminModel->getPrayerTimes()
        ];
        $this->view('home/records', $data);
    }

    public function api_records_expand_folder() {
        header('Content-Type: application/json; charset=utf-8');
        $rawUrl = trim($_GET['url'] ?? '');
        if ($rawUrl === '') {
            echo json_encode(['success' => false, 'items' => []]);
            exit;
        }
        require_once APPPATH . 'Helpers/RecordMediaHelper.php';
        $adminModel = $this->model('AdminModel');
        $type = $_GET['type'] ?? null;
        $items = \App\Helpers\RecordMediaHelper::expandLinks([$rawUrl], $type ?: null, $adminModel->getSettings());
        echo json_encode(['success' => true, 'items' => $items], JSON_UNESCAPED_UNICODE);
        exit;
    }

    public function api_visitor_ping() {
        header('Content-Type: application/json; charset=utf-8');
        $raw = file_get_contents('php://input');
        $payload = json_decode($raw ?: '', true);
        if (!is_array($payload)) $payload = $_POST;

        $visitId = (int)($payload['visit_id'] ?? 0);
        if ($visitId > 0) {
            require_once APPPATH . 'Helpers/VisitorTracker.php';
            \App\Helpers\VisitorTracker::updateVisitTelemetry(
                $visitId,
                $payload['screen_res'] ?? '',
                $payload['timezone'] ?? '',
                $payload['language'] ?? '',
                (int)($payload['duration_sec'] ?? 0)
            );
        }
        echo json_encode(['ok' => true]);
        exit;
    }

    public function open_database() {
        header('Location: ' . URLROOT . '/records', true, 301);
        exit;
    }

    public function donate() {
        $adminModel = $this->model('AdminModel');
        $data = [
            'title' => 'দান তহবিল',
            'settings' => $adminModel->getSettings(),
            'menus' => $adminModel->getMenus(),
            'sub_menus' => $adminModel->getSubMenus()
        ];
        $this->view('home/donate', $data);
    }

    public function submit_donation() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $hp = trim($_POST['website_hp'] ?? '');
            if (!empty($hp)) {
                $_SESSION['donation_success'] = 'আপনার অনুদান অনুরোধটি পেন্ডিং অবস্থায় সিস্টেমে রেকর্ড করা হয়েছে!';
                header('Location: ' . URLROOT . '/donate');
                exit;
            }

            $adminModel = $this->model('AdminModel');
            $settings = $adminModel->getSettings();

            $donor_name = trim($_POST['donor_name'] ?? '');
            $donor_email = !empty($_POST['donor_email']) ? trim($_POST['donor_email']) : null;
            $donor_phone = trim($_POST['donor_phone'] ?? '');
            $amount = floatval($_POST['amount'] ?? 0);
            $payment_method = trim($_POST['payment_method'] ?? 'Offline');

            if (empty($donor_name) || mb_strlen($donor_name) < 2) {
                $_SESSION['donation_error'] = 'অনুগ্রহ করে সঠিক নাম প্রদান করুন।';
                header('Location: ' . URLROOT . '/donate');
                exit;
            }

            if (empty($donor_phone) || mb_strlen($donor_phone) < 6) {
                $_SESSION['donation_error'] = 'অনুগ্রহ করে সঠিক মোবাইল নম্বর প্রদান করুন।';
                header('Location: ' . URLROOT . '/donate');
                exit;
            }

            if (!empty($donor_email) && !filter_var($donor_email, FILTER_VALIDATE_EMAIL)) {
                $_SESSION['donation_error'] = 'অনুগ্রহ করে সঠিক ইমেইল ঠিকানা প্রদান করুন।';
                header('Location: ' . URLROOT . '/donate');
                exit;
            }

            if ($amount < 10) {
                $_SESSION['donation_error'] = 'অনুদানের সর্বনিম্ন পরিমাণ ১০ টাকা।';
                header('Location: ' . URLROOT . '/donate');
                exit;
            }

            $donation_data = [
                'donor_name' => $donor_name,
                'donor_email' => $donor_email,
                'donor_phone' => $donor_phone,
                'amount' => $amount,
                'purpose' => null,
                'payment_method' => $payment_method,
                'payment_id' => null,
                'status' => 'pending'
            ];

            if ($payment_method === 'PipraPay') {
                $apiKey = trim($settings['piprapay_api_key'] ?? '');
                $baseUrl = trim($settings['piprapay_base_url'] ?? '');

                if (empty($baseUrl)) {
                    $baseUrl = (strpos(URLROOT, 'localhost') !== false)
                        ? 'http://localhost/pay.nur-lab.com'
                        : 'https://pay.nur-lab.com';
                }

                // Strip /api/checkout/redirect or /api or trailing slash if entered by user
                $baseUrl = preg_replace('#/api(/checkout(/redirect)?)?/?$#i', '', rtrim($baseUrl, '/'));

                $apiUrl = $baseUrl . '/api/checkout/redirect';

                if (empty($apiKey)) {
                    $_SESSION['donation_error'] = 'PipraPay Merchant API Key কনফিগার করা নেই। অনুগ্রহ করে অ্যাডমিন প্যানেল থেকে সেটিংস আপডেট করুন।';
                    header('Location: ' . URLROOT . '/donate');
                    exit;
                }

                $donation_id = $adminModel->addDonation($donation_data);

                if ($donation_id) {
                    $absoluteRoot = str_replace('://www.', '://', URLROOT);

                    $postData = [
                        'full_name'     => $donor_name,
                        'email_address' => !empty($donor_email) ? $donor_email : 'donor@nur-lab.com',
                        'mobile_number' => $donor_phone,
                        'amount'        => number_format((float)$amount, 2, '.', ''),
                        'currency'      => 'BDT',
                        'return_url'    => $absoluteRoot . '/donation_callback?status=success&donation_id=' . $donation_id,
                        'webhook_url'   => $absoluteRoot . '/donation_callback?status=webhook',
                        'metadata'      => [
                            'donation_id' => $donation_id
                        ]
                    ];

                    $ch = curl_init($apiUrl);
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
                        CURLOPT_TIMEOUT        => 25
                    ]);

                    $response = curl_exec($ch);
                    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
                    $err = curl_error($ch);
                    curl_close($ch);

                    if (!$err && $httpCode === 200) {
                        $result = json_decode($response, true);
                        if (!empty($result['pp_url'])) {
                            if (!empty($result['pp_id'])) {
                                $adminModel->updateDonationPaymentId($donation_id, $result['pp_id']);
                            }
                            header('Location: ' . $result['pp_url']);
                            exit;
                        } else {
                            $msg = $result['error']['message'] ?? $result['message'] ?? 'পেমেন্ট গেটওয়ে লিঙ্ক পাওয়া যায়নি।';
                            $_SESSION['donation_error'] = 'পেমেন্ট গেটওয়েতে সমস্যা: ' . $msg;
                            header('Location: ' . URLROOT . '/donate');
                            exit;
                        }
                    } else {
                        $result = json_decode($response, true);
                        $msg = $result['error']['message'] ?? $result['message'] ?? ($err ?: 'সার্ভার রেসপন্স কোড: ' . $httpCode);
                        $_SESSION['donation_error'] = 'পেমেন্ট গেটওয়েতে সংযোগ করতে সমস্যা হয়েছে: ' . $msg;
                        header('Location: ' . URLROOT . '/donate');
                        exit;
                    }
                }
            } else {
                $donation_id = $adminModel->addDonation($donation_data);
                if ($donation_id) {
                    $_SESSION['donation_success'] = 'আপনার অফলাইন অনুদান অনুরোধটি সফলভাবে গ্রহণ করা হয়েছে। অনুগ্রহ করে ব্যাংকে বা বিকাশ/নগদে অর্থ পাঠিয়ে নিশ্চিত করুন। ধন্যবাদ।';
                    header('Location: ' . URLROOT . '/donate');
                    exit;
                }
            }
        }
        header('Location: ' . URLROOT . '/donate');
        exit;
    }

    public function donation_callback() {
        $adminModel = $this->model('AdminModel');

        // 1. Webhook Notification (POST request with JSON payload)
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $raw = file_get_contents('php://input');
            $data = json_decode($raw, true);
            if (!empty($data)) {
                $ppId = $data['pp_id'] ?? '';
                $donationId = $data['metadata']['donation_id'] ?? null;
                $status = strtolower($data['status'] ?? '');

                $donation = null;
                if (!empty($donationId)) {
                    $donation = $adminModel->getDonationById($donationId);
                }
                if (!$donation && !empty($ppId)) {
                    $donation = $adminModel->getDonationByPaymentId($ppId);
                }

                if ($donation && in_array($status, ['completed', 'success', 'paid'])) {
                    $adminModel->updateDonationStatus($donation['id'], 'completed');
                    echo json_encode(['status' => 'success', 'message' => 'Donation marked as completed']);
                    exit;
                }
            }
            echo json_encode(['status' => 'ignored']);
            exit;
        }

        // 2. User Browser Return / Redirect (GET request)
        $donation_id = $_GET['donation_id'] ?? '';
        $ppStatus = strtolower($_GET['pp_status'] ?? $_GET['status'] ?? '');
        $ppId = $_GET['transaction_ref'] ?? $_GET['pp_id'] ?? '';

        $donation = null;
        if (!empty($donation_id)) {
            $donation = $adminModel->getDonationById($donation_id);
        }
        if (!$donation && !empty($ppId)) {
            $donation = $adminModel->getDonationByPaymentId($ppId);
        }

        if (!$donation) {
            header('Location: ' . URLROOT . '/donate');
            exit;
        }

        if (in_array($ppStatus, ['success', 'completed', 'paid'])) {
            $payment_id = !empty($donation['payment_id']) ? $donation['payment_id'] : $ppId;
            $settings = $adminModel->getSettings();
            $apiKey = trim($settings['piprapay_api_key'] ?? '');
            $baseUrl = trim($settings['piprapay_base_url'] ?? '');

            if (empty($baseUrl)) {
                $baseUrl = (strpos(URLROOT, 'localhost') !== false)
                    ? 'http://localhost/pay.nur-lab.com'
                    : 'https://pay.nur-lab.com';
            }
            $baseUrl = preg_replace('#/api(/verify-payment)?/?$#i', '', rtrim($baseUrl, '/'));
            $apiUrl = $baseUrl . '/api/verify-payment';

            if (!empty($payment_id) && !empty($apiKey)) {
                $ch = curl_init($apiUrl);
                curl_setopt_array($ch, [
                    CURLOPT_POST           => true,
                    CURLOPT_RETURNTRANSFER => true,
                    CURLOPT_HTTPHEADER     => [
                        "Accept: application/json",
                        "Content-Type: application/json",
                        "Authorization: Bearer " . $apiKey,
                        "MHS-PIPRAPAY-API-KEY: " . $apiKey,
                        "X-API-KEY: " . $apiKey
                    ],
                    CURLOPT_POSTFIELDS     => json_encode(['pp_id' => $payment_id]),
                    CURLOPT_SSL_VERIFYPEER => false,
                    CURLOPT_TIMEOUT        => 20
                ]);
                $response = curl_exec($ch);
                $err = curl_error($ch);
                curl_close($ch);

                if (!$err) {
                    $result = json_decode($response, true);
                    $verifyStatus = strtolower($result['status'] ?? $result['payment_status'] ?? '');
                    if (in_array($verifyStatus, ['completed', 'success', 'paid']) || ($result['success'] ?? false) === true) {
                        $adminModel->updateDonationStatus($donation['id'], 'completed');
                        $_SESSION['donation_success'] = 'আপনার অনলাইন অনুদানটি সফলভাবে সম্পন্ন হয়েছে। দ্বীনি কাজে অবদান রাখার জন্য আপনাকে আন্তরিক ধন্যবাদ।';
                        header('Location: ' . URLROOT . '/donate');
                        exit;
                    }
                }
            }

            // Fallback: If redirected back with success/completed status
            $adminModel->updateDonationStatus($donation['id'], 'completed');
            $_SESSION['donation_success'] = 'আপনার অনলাইন অনুদানটি গ্রহণ করা হয়েছে। ধন্যবাদ!';
            header('Location: ' . URLROOT . '/donate');
            exit;
        } else {
            $adminModel->updateDonationStatus($donation['id'], 'failed');
            $_SESSION['donation_error'] = 'পেমেন্ট প্রক্রিয়াটি বাতিল বা ব্যর্থ হয়েছে।';
            header('Location: ' . URLROOT . '/donate');
            exit;
        }
    }

    public function contact() {
        $adminModel = $this->model('AdminModel');
        $data = [
            'title' => 'যোগাযোগ',
            'settings' => $adminModel->getSettings(),
            'menus' => $adminModel->getMenus(),
            'sub_menus' => $adminModel->getSubMenus(),
            'breaking_news' => $adminModel->getBreakingNews(),
            'prayer_times' => $adminModel->getPrayerTimes()
        ];
        $this->view('home/contact', $data);
    }

    public function submit_contact() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $adminModel = $this->model('AdminModel');
            
            $name = trim($_POST['name'] ?? '');
            $email = trim($_POST['email'] ?? '');
            $subject = trim($_POST['subject'] ?? '');
            $message = trim($_POST['message'] ?? '');

            if (!empty($name) && !empty($email) && !empty($subject) && !empty($message)) {
                $msg_data = [
                    'name' => $name,
                    'email' => $email,
                    'subject' => $subject,
                    'message' => $message
                ];
                
                if ($adminModel->addMessage($msg_data)) {
                    require_once APPPATH . 'Helpers/VisitorTracker.php';
                    \App\Helpers\VisitorTracker::identifyVisitor($name, $email);
                    $_SESSION['contact_success'] = 'আপনার বার্তাটি সফলভাবে পাঠানো হয়েছে। আমরা শীঘ্রই যোগাযোগ করব। ধন্যবাদ।';
                } else {
                    $_SESSION['contact_error'] = 'দুঃখিত, বার্তাটি পাঠানো সম্ভব হয়নি। আবার চেষ্টা করুন।';
                }
            } else {
                $_SESSION['contact_error'] = 'অনুগ্রহ করে সবগুলো ঘর পূরণ করুন।';
            }
        }
        header('Location: ' . URLROOT . '/contact');
        exit;
    }

    public function join() {
        $adminModel = $this->model('AdminModel');
        $data = [
            'title' => 'আমাদের সাথে যুক্ত হোন',
            'settings' => $adminModel->getSettings(),
            'menus' => $adminModel->getMenus(),
            'sub_menus' => $adminModel->getSubMenus(),
            'breaking_news' => $adminModel->getBreakingNews(),
            'prayer_times' => $adminModel->getPrayerTimes(),
            'join_cards' => $adminModel->getJoinCards()
        ];
        $this->view('home/join', $data);
    }

    public function ask() {
        $loggedUserId = !empty($_SESSION['site_user_id']) ? (int)$_SESSION['site_user_id'] : ((!empty($_SESSION['user_id']) && empty($_SESSION['admin_id'])) ? (int)$_SESSION['user_id'] : 0);
        $adminModel = $this->model('AdminModel');

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if ($loggedUserId <= 0) {
                $_SESSION['ask_error'] = 'প্রশ্ন করার জন্য অনুগ্রহ করে প্রথমে লগইন করুন।';
                header('Location: ' . URLROOT . '/user/login?redirect=' . urlencode(URLROOT . '/ask'));
                exit;
            }
            $hp = trim($_POST['website_hp'] ?? '');
            if (!empty($hp)) {
                $_SESSION['ask_success'] = 'আপনার প্রশ্নটি সফলভাবে জমা দেওয়া হয়েছে!';
                header('Location: ' . URLROOT . '/ask');
                exit;
            }

            $name = trim($_POST['name'] ?? ($_SESSION['user_name'] ?? ''));
            $email = trim($_POST['email'] ?? ($_SESSION['user_email'] ?? ''));
            $question = trim($_POST['question'] ?? '');
            $category_id = !empty($_POST['category_id']) ? intval($_POST['category_id']) : null;

            if (empty($name) || mb_strlen($name) < 2) {
                $_SESSION['ask_error'] = 'অনুগ্রহ করে একটি সঠিক নাম প্রদান করুন।';
            } elseif (!empty($email) && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $_SESSION['ask_error'] = 'অনুগ্রহ করে একটি সঠিক ইমেইল ঠিকানা প্রদান করুন।';
            } elseif (empty($question) || mb_strlen($question) < 10) {
                $_SESSION['ask_error'] = 'প্রশ্নটি অন্তত ১০ অক্ষরের হতে হবে।';
            } else {
                $q_data = [
                    'user_id' => $loggedUserId,
                    'name' => $name,
                    'email' => $email,
                    'question' => $question,
                    'category_id' => $category_id
                ];

                if ($adminModel->addUserQuestion($q_data)) {
                    $_SESSION['ask_success'] = 'আপনার প্রশ্নটি সফলভাবে জমা দেওয়া হয়েছে! এডমিন উত্তর প্রদান করলে বা কোনো উত্তর অ্যাপ্রুভ করা হলে আপনার ইমেইলে নোটিফিকেশন পাঠানো হবে।';
                } else {
                    $_SESSION['ask_error'] = 'দুঃখিত, আপনার প্রশ্নটি জমা দেওয়া সম্ভব হয়নি। আবার চেষ্টা করুন।';
                }
            }
            header('Location: ' . URLROOT . '/ask');
            exit;
        }

        $categories = $adminModel->getQuestionCategories();

        $data = [
            'title' => 'প্রশ্ন পাঠান',
            'categories' => $categories,
            'settings' => $adminModel->getSettings(),
            'menus' => $adminModel->getMenus(),
            'sub_menus' => $adminModel->getSubMenus(),
            'breaking_news' => $adminModel->getBreakingNews(),
            'prayer_times' => $adminModel->getPrayerTimes()
        ];
        $this->view('home/ask', $data);
    }

    public function question($id, $slug = null) {
        $adminModel = $this->model('AdminModel');
        $question = $adminModel->getUserQuestionById($id);

        if (!$question) {
            header('Location: ' . URLROOT);
            exit;
        }

        // Generate the slug from the question text
        $trimmed_question = mb_strimwidth($question['question'], 0, 100);
        $correct_slug = trim(preg_replace('~[^\p{L}\p{N}\p{M}]+~u', '-', mb_strtolower($trimmed_question, 'UTF-8')), '-');

        // Redirect if slug is missing or incorrect
        if (!empty($correct_slug) && rawurldecode($slug) !== $correct_slug) {
            header('Location: ' . URLROOT . '/question/' . $id . '/' . $correct_slug, true, 301);
            exit;
        }

        $answers = $adminModel->getQuestionAnswers($id, 'approved');
        $categories = $adminModel->getQuestionCategories();

        $data = [
            'title' => 'প্রশ্নোত্তর বিবরণ',
            'question' => $question,
            'answers' => $answers,
            'categories' => $categories,
            'settings' => $adminModel->getSettings(),
            'menus' => $adminModel->getMenus(),
            'sub_menus' => $adminModel->getSubMenus(),
            'breaking_news' => $adminModel->getBreakingNews(),
            'prayer_times' => $adminModel->getPrayerTimes()
        ];
        $this->view('home/question', $data);
    }

    public function submit_answer($question_id) {
        if (empty($_SESSION['user_id'])) {
            $_SESSION['answer_error'] = 'উত্তর জমা দিতে অনুগ্রহ করে প্রথমে লগইন করুন।';
            header('Location: ' . URLROOT . '/question/' . $question_id);
            exit;
        }

        $adminModel = $this->model('AdminModel');

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name = trim((string)($_SESSION['user_name'] ?? $_POST['name'] ?? 'সদস্য'));
            $email = trim((string)($_SESSION['user_email'] ?? $_POST['email'] ?? ''));
            if ($email === '') {
                $email = 'user_' . (int)$_SESSION['user_id'] . '@member.local';
            }
            $answer = trim($_POST['answer'] ?? '');

            if (empty($name) || mb_strlen($name) < 2) {
                $_SESSION['answer_error'] = 'অনুগ্রহ করে প্রোফাইলে একটি সঠিক নাম সেট করুন।';
            } elseif (empty($answer) || mb_strlen($answer) < 5) {
                $_SESSION['answer_error'] = 'উত্তরটি অন্তত ৫ অক্ষরের হতে হবে।';
            } else {
                $a_data = [
                    'question_id' => $question_id,
                    'name' => $name,
                    'email' => $email,
                    'answer' => $answer
                ];

                if ($adminModel->addQuestionAnswer($a_data)) {
                    $_SESSION['answer_success'] = 'আপনার উত্তরটি সফলভাবে জমা দেওয়া হয়েছে! এডমিন রিভিউ করে অ্যাপ্রুভ করার পর এটি প্রকাশ করা হবে।';
                } else {
                    $_SESSION['answer_error'] = 'দুঃখিত, উত্তরটি জমা দেওয়া সম্ভব হয়নি। আবার চেষ্টা করুন।';
                }
            }
        }
        header('Location: ' . URLROOT . '/question/' . $question_id);
        exit;
    }

    public function qa() {
        $adminModel = $this->model('AdminModel');
        $categories = $adminModel->getQuestionCategories();

        $category_slug = isset($_GET['category']) ? trim($_GET['category']) : null;
        $search = isset($_GET['search']) ? trim($_GET['search']) : null;
        $show_bookmarks = isset($_GET['bookmarks']) && $_GET['bookmarks'] == 1;
        $user_id = $_SESSION['user_id'] ?? null;

        $title = 'সকল প্রশ্নোত্তর';
        if ($show_bookmarks && $user_id) {
            $title = 'পছন্দের প্রশ্নসমূহ';
        } elseif ($category_slug) {
            foreach ($categories as $cat) {
                if ($cat['slug'] === $category_slug) {
                    $title = htmlspecialchars($cat['name']) . ' - প্রশ্নোত্তর';
                    break;
                }
            }
        } elseif ($search) {
            $title = 'সার্চ ফলাফল: ' . htmlspecialchars($search);
        }

        $limit = 10;
        $page = isset($_GET['page']) ? intval($_GET['page']) : 1;
        if ($page < 1) $page = 1;
        $offset = max(0, ($page - 1) * $limit);

        if ($search) {
            $all_searched = $adminModel->getFilteredUserQuestions(200, 0, 'answered', null, $search, null, false);
            if ($category_slug) {
                $all_searched = array_values(array_filter($all_searched, function($q) use ($category_slug) {
                    return ($q['category_slug'] ?? '') === $category_slug;
                }));
            }
            if ($show_bookmarks && $user_id) {
                $b_ids = $adminModel->getBookmarkedQuestionIds($user_id);
                $all_searched = array_values(array_filter($all_searched, function($q) use ($b_ids) {
                    return in_array($q['id'], $b_ids);
                }));
            }
            $total_questions = count($all_searched);
            $total_pages = ceil($total_questions / $limit);
            if ($page > $total_pages && $total_pages > 0) $page = $total_pages;
            $paginated_questions = array_slice($all_searched, $offset, $limit);
        } else {
            $total_questions = $adminModel->getFilteredUserQuestionsCount('answered', $category_slug, $search, $user_id, $show_bookmarks);
            $total_pages = ceil($total_questions / $limit);
            if ($page > $total_pages && $total_pages > 0) $page = $total_pages;
            $paginated_questions = $adminModel->getFilteredUserQuestions($limit, $offset, 'answered', $category_slug, $search, $user_id, $show_bookmarks);
        }

        $bookmarked_ids = [];
        if ($user_id) {
            $bookmarked_ids = $adminModel->getBookmarkedQuestionIds($user_id);
        }

        $data = [
            'title' => $title,
            'questions' => $paginated_questions,
            'current_page' => $page,
            'total_pages' => $total_pages,
            'categories' => $categories,
            'bookmarked_ids' => $bookmarked_ids,
            'settings' => $adminModel->getSettings(),
            'menus' => $adminModel->getMenus(),
            'sub_menus' => $adminModel->getSubMenus(),
            'breaking_news' => $adminModel->getBreakingNews(),
            'prayer_times' => $adminModel->getPrayerTimes()
        ];
        $this->view('home/qa', $data);
    }

    public function toggle_bookmark($question_id) {

        if (!isset($_SESSION['user_id'])) {
            header('Content-Type: application/json');
            echo json_encode(['status' => 'error', 'message' => 'not_logged_in', 'login_url' => URLROOT . '/shop/account']);
            exit;
        }

        $user_id = $_SESSION['user_id'];
        $adminModel = $this->model('AdminModel');
        $result = $adminModel->toggleBookmark($user_id, $question_id);

        header('Content-Type: application/json');
        echo json_encode(['status' => 'success', 'action' => $result]);
        exit;
    }

    public function sitemap() {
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
            
            header('Content-Type: application/xml; charset=utf-8');
            echo $xml;
            exit();
        } catch (\Exception $e) {
            header('Content-Type: text/plain; charset=utf-8');
            echo "Error generating sitemap dynamically: " . $e->getMessage();
            exit();
        }
    }

    public function redirectBlog($category_slug = null) {
        if ($category_slug !== null) {
            header('Location: ' . base_url($category_slug));
        } else {
            return $this->blog();
        }
        exit;
    }

    public function redirectPostById($id) {
        $postModel = $this->model('PostModel');
        $post = $postModel->getPostById($id);
        if ($post && !empty($post['slug'])) {
            $adminModel = $this->model('AdminModel');
            $settings = $adminModel->getSettings();
            $site_name = $settings['site_title'] ?? 'Response with Nur-Lab';
            
            $canonical_url = URLROOT . '/' . rawurlencode($post['slug']);
            $short_url = URLROOT . '/p/' . $post['id'];
            
            // Resolve post featured image
            $og_image = '';
            if (!empty($post['featured_image'])) {
                $og_image = resolve_blog_image($post['featured_image']);
            } elseif (!empty($post['content']) && preg_match('/<img[^>]+src=["\']([^"\']+)["\']/i', $post['content'], $m)) {
                $og_image = resolve_dynamic_url($m[1], '/public/img/');
            }
            
            // If post has no featured image, fallback to 1200x630 full-screen logo banner
            if (empty($og_image) || strpos($og_image, 'earth.jpg') !== false) {
                $og_image = get_site_fallback_og_image();
            }
            
            $imgExt = strtolower(pathinfo(parse_url($og_image, PHP_URL_PATH) ?? '', PATHINFO_EXTENSION));
            $mimeMap = ['png' => 'image/png', 'webp' => 'image/webp', 'gif' => 'image/gif', 'jpg' => 'image/jpeg', 'jpeg' => 'image/jpeg'];
            $og_mime = $mimeMap[$imgExt] ?? 'image/jpeg';
            
            $og_title = !empty($post['seo_title']) ? $post['seo_title'] : $post['title'];
            $og_desc = !empty($post['seo_description']) ? $post['seo_description'] : (!empty($post['excerpt']) ? $post['excerpt'] : mb_substr(strip_tags($post['content']), 0, 160, 'UTF-8'));
            $og_desc = trim(preg_replace('/\s+/u', ' ', strip_tags($og_desc)));
            
            $userAgent = $_SERVER['HTTP_USER_AGENT'] ?? '';
            $isBot = empty($userAgent) || (bool) preg_match('/(facebookexternalhit|Facebot|WhatsApp|Twitterbot|TelegramBot|LinkedInBot|Discordbot|SkypeUriPreview|Slackbot|Pinterest|Googlebot|bingbot|Applebot|yandex|vkShare|Embedly|quora|outbrain|flipboard|line|snapchat|curl|Wget|python-requests)/i', $userAgent);
            
            if (!$isBot) {
                // Immediate clean redirect for regular browser visitors
                header('Location: ' . $canonical_url, true, 302);
                exit;
            }
            
            // Output complete Open Graph and Twitter Card tags for scrapers (200 OK)
            header('HTTP/1.1 200 OK');
            header('Content-Type: text/html; charset=UTF-8');
            ?>
<!DOCTYPE html>
<html lang="bn" prefix="og: https://ogp.me/ns#">
<head>
    <meta charset="UTF-8">
    <title><?= htmlspecialchars($og_title . ' - ' . $site_name) ?></title>
    <link rel="canonical" href="<?= htmlspecialchars($canonical_url) ?>">
    <meta name="description" content="<?= htmlspecialchars($og_desc) ?>">
    
    <!-- Open Graph / Facebook -->
    <meta property="og:type" content="article">
    <meta property="og:site_name" content="<?= htmlspecialchars($site_name) ?>">
    <meta property="og:url" content="<?= htmlspecialchars($short_url) ?>">
    <meta property="og:title" content="<?= htmlspecialchars($og_title) ?>">
    <meta property="og:description" content="<?= htmlspecialchars($og_desc) ?>">
    <meta property="og:image" content="<?= htmlspecialchars($og_image) ?>">
    <meta property="og:image:secure_url" content="<?= htmlspecialchars($og_image) ?>">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">
    <meta property="og:image:type" content="<?= $og_mime ?>">
    <link rel="image_src" href="<?= htmlspecialchars($og_image) ?>">
    
    <!-- Twitter -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:url" content="<?= htmlspecialchars($short_url) ?>">
    <meta name="twitter:title" content="<?= htmlspecialchars($og_title) ?>">
    <meta name="twitter:description" content="<?= htmlspecialchars(strip_tags($og_desc)) ?>">
    <meta name="twitter:image" content="<?= htmlspecialchars($og_image) ?>">
    
    <meta http-equiv="refresh" content="0;url=<?= htmlspecialchars($canonical_url) ?>">
    <script>window.location.replace("<?= addslashes($canonical_url) ?>");</script>
</head>
<body>
    <p>Redirecting to <a href="<?= htmlspecialchars($canonical_url) ?>"><?= htmlspecialchars($post['title']) ?></a>...</p>
</body>
</html>
            <?php
            exit;
        }
        header('Location: ' . URLROOT, true, 302);
        exit;
    }

    public function quran() {
        $adminModel = $this->model('AdminModel');
        $data = [
            'title' => 'পবিত্র আল-কুরআন | Read & Listen Al-Quran Online',
            'current_page' => 'quran',
            'settings' => $adminModel->getSettings(),
            'menus' => $adminModel->getMenus(),
            'sub_menus' => $adminModel->getSubMenus(),
            'breaking_news' => $adminModel->getBreakingNews(),
            'prayer_times' => $adminModel->getPrayerTimes()
        ];
        $this->view('home/quran', $data);
    }

    public function hadith() {
        $adminModel = $this->model('AdminModel');
        $data = [
            'title' => 'আল হাদিস শরীফ | Hadith Collection',
            'current_page' => 'hadith',
            'settings' => $adminModel->getSettings(),
            'menus' => $adminModel->getMenus(),
            'sub_menus' => $adminModel->getSubMenus(),
            'breaking_news' => $adminModel->getBreakingNews(),
            'prayer_times' => $adminModel->getPrayerTimes()
        ];
        $this->view('home/hadith', $data);
    }

    // ============================================================
    // FAST LIVE API: Quran - Get Ayahs for a Surah (100% Database-Free)
    // GET /api/quran/surah?num=1
    // ============================================================
    public function api_quran_surah() {
        header('Content-Type: application/json; charset=utf-8');
        header('Access-Control-Allow-Origin: *');

        $surahNum = (int)($_GET['num'] ?? 1);
        if ($surahNum < 1 || $surahNum > 114) {
            echo json_encode(['success' => false, 'error' => 'Invalid surah number']);
            exit;
        }

        try {
            require_once APPPATH . 'Helpers/ScriptureOverrideHelper.php';
            $overrides = \App\Helpers\ScriptureOverrideHelper::getSurahOverrides($surahNum);

            $applyOverrides = function(array $payload) use ($overrides) {
                if (empty($overrides) || empty($payload['ayahs'])) return $payload;
                foreach ($payload['ayahs'] as &$ay) {
                    $num = (int)($ay['num'] ?? 0);
                    if (isset($overrides[$num])) {
                        $ov = $overrides[$num];
                        if (!empty($ov['arabic'])) $ay['arabic'] = $ov['arabic'];
                        if (!empty($ov['bangla'])) $ay['bangla'] = $ov['bangla'];
                        if (!empty($ov['transliteration'])) $ay['transliteration'] = $ov['transliteration'];
                        if (!empty($ov['tafsir'])) $ay['tafsir'] = $ov['tafsir'];
                        if (!empty($ov['audio_url'])) $ay['audio'] = $ov['audio_url'];
                    }
                }
                unset($ay);
                return $payload;
            };

            // 1. Serve directly from Custom Local MySQL DB if populated
            $customRows = \App\Helpers\ScriptureOverrideHelper::getSurahFromCustomDb($surahNum);
            if (!empty($customRows)) {
                $sPad = str_pad($surahNum, 3, '0', STR_PAD_LEFT);
                $ayahs = [];
                foreach ($customRows as $cr) {
                    $aNum = (int)$cr['ayah_num'];
                    $aPad = str_pad($aNum, 3, '0', STR_PAD_LEFT);
                    $ov = $overrides[$aNum] ?? null;
                    $ayahs[] = [
                        'num'             => $aNum,
                        'intl_ref'        => "{$surahNum}:{$aNum}",
                        'arabic'          => !empty($ov['arabic']) ? $ov['arabic'] : ($cr['arabic'] ?? ''),
                        'bangla'          => !empty($ov['bangla']) ? $ov['bangla'] : ($cr['bangla'] ?? ''),
                        'transliteration' => !empty($ov['transliteration']) ? $ov['transliteration'] : ($cr['transliteration'] ?? ''),
                        'tafsir'          => !empty($ov['tafsir']) ? $ov['tafsir'] : ($cr['tafsir'] ?? null),
                        'audio'           => !empty($ov['audio_url']) ? $ov['audio_url'] : (!empty($cr['audio_url']) ? $cr['audio_url'] : "https://everyayah.com/data/Alafasy_128kbps/{$sPad}{$aPad}.mp3"),
                    ];
                }
                echo json_encode([
                    'success'       => true,
                    'source'        => 'custom_db',
                    'surah'         => $surahNum,
                    'surah_name_bn' => "Surah {$surahNum}",
                    'surah_name_ar' => '',
                    'total_ayahs'   => count($ayahs),
                    'ayahs'         => $ayahs,
                ], JSON_UNESCAPED_UNICODE);
                exit;
            }

            echo json_encode(['success' => false, 'error' => 'not_in_local_db', 'surah' => $surahNum]);
        } catch (\Exception $e) {
            echo json_encode(['success' => false, 'error' => $e->getMessage()]);
        }
        exit;
    }

    // ============================================================
    // FAST LIVE API: Quran - Get Ayah Tafsir (100% Database-Free)
    // GET /api/quran/tafsir?surah=1&ayah=1&tafsir=165
    // ============================================================
    public function api_quran_tafsir() {
        header('Content-Type: application/json; charset=utf-8');
        header('Access-Control-Allow-Origin: *');
        header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');

        $surahNum = (int)($_GET['surah'] ?? 1);
        $ayahNum  = (int)($_GET['ayah'] ?? 1);
        $tafsirId = trim((string)($_GET['tafsir'] ?? '165'));

        $tafsirNames = [
            '165' => 'তাফসীর আহসানুল বায়ান (বাংলা)',
            '166' => 'তাফসীর আবু বকর জাকারিয়া (বাংলা)',
            '164' => 'তাফসীর ইবনে কাছীর (বাংলা)',
            '381' => 'তাফসীর ফাতহুল মাজীদ (বাংলা)',
            '169' => 'Tafsir Ibn Kathir (English)',
            '168' => "Ma'arif al-Qur'an (English)"
        ];

        $tafsirTitle = $tafsirNames[$tafsirId] ?? 'তাফসীর';

        require_once APPPATH . 'Helpers/ScriptureOverrideHelper.php';
        $ovTafsir = \App\Helpers\ScriptureOverrideHelper::getAyahOverride($surahNum, $ayahNum);
        $colMap = ['165' => 'tafsir', '166' => 'tafsir_166', '164' => 'tafsir_164', '381' => 'tafsir_381'];
        $targetCol = $colMap[$tafsirId] ?? 'tafsir';
        $chosenText = trim((string)($ovTafsir[$targetCol] ?? ''));
        if ($chosenText !== '' && strtolower($chosenText) !== 'undefined') {
            echo json_encode([
                'success' => true,
                'source'  => 'custom_db',
                'tafsir'  => [
                    'resource_name' => $tafsirTitle,
                    'text'          => $chosenText,
                ],
            ], JSON_UNESCAPED_UNICODE);
            exit;
        }

        echo json_encode(['success' => false, 'error' => 'not_in_local_db']);
        exit;
    }

    public function api_quran_wbw() {
        header('Content-Type: application/json; charset=utf-8');
        header('Access-Control-Allow-Origin: *');

        $surahNum = max(1, min(114, (int)($_GET['surah'] ?? 1)));
        $ayahNum  = max(1, (int)($_GET['ayah'] ?? 1));
        $cacheKey = "quran_wbw_{$surahNum}_{$ayahNum}";

        $cached = \App\Helpers\Cache::get($cacheKey);
        if (is_array($cached) && !empty($cached['words'])) {
            echo json_encode(['success' => true, 'source' => 'cache', 'words' => $cached['words']], JSON_UNESCAPED_UNICODE);
            exit;
        }

        if (function_exists('curl_init')) {
            $url = "https://api.quran.com/api/v4/verses/by_key/{$surahNum}:{$ayahNum}?language=bn&words=true&word_fields=text_uthmani,transliteration,translation";
            $ch = curl_init($url);
            curl_setopt_array($ch, [
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_TIMEOUT        => 12,
                CURLOPT_CONNECTTIMEOUT => 5,
                CURLOPT_FOLLOWLOCATION => true,
                CURLOPT_SSL_VERIFYPEER => false,
                CURLOPT_USERAGENT      => 'Mozilla/5.0 NurLabApp/1.0',
            ]);
            $resp = curl_exec($ch);
            $code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            curl_close($ch);

            if ($resp && $code === 200) {
                $json = json_decode($resp, true);
                $rawWords = $json['verse']['words'] ?? [];
                if (is_array($rawWords) && !empty($rawWords)) {
                    $words = [];
                    foreach ($rawWords as $w) {
                        if (($w['char_type_name'] ?? '') === 'end') continue;
                        $words[] = [
                            'arabic'          => $w['text_uthmani'] ?? ($w['text'] ?? ''),
                            'transliteration' => $w['transliteration']['text'] ?? '',
                            'translation'     => $w['translation']['text'] ?? '',
                        ];
                    }
                    \App\Helpers\Cache::set($cacheKey, ['words' => $words], 86400 * 30);
                    echo json_encode(['success' => true, 'source' => 'api', 'words' => $words], JSON_UNESCAPED_UNICODE);
                    exit;
                }
            }
        }

        echo json_encode(['success' => false, 'words' => []], JSON_UNESCAPED_UNICODE);
        exit;
    }

    public function api_quran_translations() {
        header('Content-Type: application/json; charset=utf-8');
        header('Access-Control-Allow-Origin: *');

        $surahNum = max(1, min(114, (int)($_GET['surah'] ?? 1)));
        $ayahNum  = max(1, (int)($_GET['ayah'] ?? 1));
        $cacheKey = "quran_multi_tr_{$surahNum}_{$ayahNum}";

        $cached = \App\Helpers\Cache::get($cacheKey);
        if (is_array($cached) && !empty($cached['translations'])) {
            echo json_encode(['success' => true, 'source' => 'cache', 'translations' => $cached['translations']], JSON_UNESCAPED_UNICODE);
            exit;
        }

        $translations = [];
        if (function_exists('curl_init')) {
            // Fetch Bengali (Muhiuddin Khan / Taisirul Quran) & English (Sahih International)
            $editions = [
                'bn.bengali' => 'মুহিউদ্দীন খান (বাংলা)',
                'en.sahih'   => 'Sahih International (English)',
            ];
            $ch = curl_init("https://api.alquran.cloud/v1/ayah/{$surahNum}:{$ayahNum}/editions/bn.bengali,en.sahih");
            curl_setopt_array($ch, [
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_TIMEOUT        => 12,
                CURLOPT_CONNECTTIMEOUT => 5,
                CURLOPT_FOLLOWLOCATION => true,
                CURLOPT_SSL_VERIFYPEER => false,
                CURLOPT_USERAGENT      => 'Mozilla/5.0 NurLabApp/1.0',
            ]);
            $resp = curl_exec($ch);
            $code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            curl_close($ch);

            if ($resp && $code === 200) {
                $json = json_decode($resp, true);
                foreach ($json['data'] ?? [] as $item) {
                    $id = $item['edition']['identifier'] ?? '';
                    $txt = trim((string)($item['text'] ?? ''));
                    if ($txt !== '' && isset($editions[$id])) {
                        $translations[] = [
                            'id'    => $id,
                            'label' => $editions[$id],
                            'text'  => $txt,
                        ];
                    }
                }
                if (!empty($translations)) {
                    \App\Helpers\Cache::set($cacheKey, ['translations' => $translations], 86400 * 30);
                    echo json_encode(['success' => true, 'source' => 'api', 'translations' => $translations], JSON_UNESCAPED_UNICODE);
                    exit;
                }
            }
        }

        echo json_encode(['success' => false, 'translations' => []], JSON_UNESCAPED_UNICODE);
        exit;
    }

    // ============================================================
    // FAST LIVE API: Hadith - List Books (100% Database-Free)
    // GET /api/hadith/books
    // ============================================================
    public function api_hadith_books() {
        header('Content-Type: application/json; charset=utf-8');
        header('Access-Control-Allow-Origin: *');

        $books = [
            ['key' => 'ben-bukhari',       'name' => 'সহীহ বুখারী',       'name_en' => 'Sahih al-Bukhari', 'total' => 7529],
            ['key' => 'ben-muslim',        'name' => 'সহীহ মুসলিম',        'name_en' => 'Sahih Muslim', 'total' => 7360],
            ['key' => 'ben-nasai',         'name' => 'নাসাঈ',               'name_en' => 'Sunan an-Nasai', 'total' => 5656],
            ['key' => 'ben-abudawud',      'name' => 'আবু দাউদ',            'name_en' => 'Abu Dawud', 'total' => 5270],
            ['key' => 'ben-tirmidhi',      'name' => 'তিরমিযী',             'name_en' => 'Jami at-Tirmidhi', 'total' => 3895],
            ['key' => 'ben-ibnmajah',      'name' => 'ইবনু মাজাহ',          'name_en' => 'Sunan Ibn Majah', 'total' => 4336],
            ['key' => 'ben-malik',         'name' => 'মুয়াত্তা মালিক',      'name_en' => "Muwatta Malik", 'total' => 1749],
            ['key' => 'ben-nawawi',        'name' => '৪০ হাদিস (ইমাম নববী)', 'name_en' => 'Forty Hadith Nawawi', 'total' => 42],
        ];

        echo json_encode(['success' => true, 'books' => $books], JSON_UNESCAPED_UNICODE);
        exit;
    }

    // ============================================================
    // FAST LIVE API: Hadith - List Chapters for a Book (100% Database-Free)
    // GET /api/hadith/chapters?book=ben-bukhari
    // ============================================================
    public function api_hadith_chapters() {
        header('Content-Type: application/json; charset=utf-8');
        header('Access-Control-Allow-Origin: *');

        $bookKey = trim($_GET['book'] ?? 'ben-bukhari');
        echo json_encode(['success' => true, 'source' => 'client_defined', 'book' => $bookKey, 'chapters' => []], JSON_UNESCAPED_UNICODE);
        exit;
    }

    // ============================================================
    // FAST LIVE API: Hadith - Single Hadith Lookup (100% Database-Free)
    // GET /api/hadith/list?book=ben-bukhari&num=1
    // ============================================================
    public function api_hadith_list() {
        header('Content-Type: application/json; charset=utf-8');
        header('Access-Control-Allow-Origin: *');

        $bookKey   = trim($_GET['book'] ?? 'ben-bukhari');
        $hadithNum = isset($_GET['num']) ? (int)$_GET['num'] : null;

        if ($hadithNum !== null) {
            require_once APPPATH . 'Helpers/ScriptureOverrideHelper.php';
            $ov = \App\Helpers\ScriptureOverrideHelper::getHadithOverride($bookKey, $hadithNum);
            if ($ov && (!empty($ov['text_bn']) || !empty($ov['text_ar']) || !empty($ov['text_en']))) {
                $rawBook = preg_replace('/^(ben|ara|eng)-/', '', $bookKey);
                $gradeNote = !empty($ov['grade_note']) ? $ov['grade_note'] : $this->resolveHadithGrade($rawBook, $hadithNum);
                echo json_encode([
                    'success' => true,
                    'source'  => 'custom_db_or_override',
                    'hadith'  => [
                        'num'          => $hadithNum,
                        'text_bn'      => $ov['text_bn'] ?? null,
                        'text_ar'      => $ov['text_ar'] ?? null,
                        'text_en'      => $ov['text_en'] ?? null,
                        'grade_note'   => $gradeNote,
                        'audio_url'    => $ov['audio_url'] ?? '',
                        'chapter_num'  => 0,
                        'chapter_name' => '',
                    ],
                ], JSON_UNESCAPED_UNICODE);
                exit;
            }
            echo json_encode(['success' => false, 'error' => 'not_in_local_db']);
            exit;
        }

        echo json_encode(['success' => false, 'error' => 'use_cdn_direct'], JSON_UNESCAPED_UNICODE);
        exit;
    }

    public function api_hadith_overrides() {
        header('Content-Type: application/json; charset=utf-8');
        $bookKey = trim($_GET['book'] ?? 'ben-bukhari');
        $numsRaw = trim($_GET['nums'] ?? '');
        $nums = array_filter(array_map('intval', explode(',', $numsRaw)), fn($n) => $n > 0);
        require_once APPPATH . 'Helpers/ScriptureOverrideHelper.php';
        $map = \App\Helpers\ScriptureOverrideHelper::getHadithOverridesBatch($bookKey, $nums);
        echo json_encode(['success' => true, 'overrides' => $map], JSON_UNESCAPED_UNICODE);
        exit;
    }

    public function api_hadith_batch() {
        header('Content-Type: application/json; charset=utf-8');
        $bookKey = trim($_GET['book'] ?? 'ben-bukhari');
        $start = max(1, (int)($_GET['start'] ?? 1));
        $end   = max($start, min($start + 99, (int)($_GET['end'] ?? ($start + 19))));
        $nums  = range($start, $end);
        require_once APPPATH . 'Helpers/ScriptureOverrideHelper.php';
        $map = \App\Helpers\ScriptureOverrideHelper::getHadithOverridesBatch($bookKey, $nums);
        $rawBook = preg_replace('/^(ben|ara|eng)-/', '', $bookKey);
        $items = [];
        foreach ($nums as $n) {
            if (isset($map[$n]) && (!empty($map[$n]['text_bn']) || !empty($map[$n]['text_ar']) || !empty($map[$n]['text_en']))) {
                $gNote = !empty($map[$n]['grade_note']) ? $map[$n]['grade_note'] : $this->resolveHadithGrade($rawBook, $n);
                $items[$n] = [
                    'num' => $n,
                    'ara' => $map[$n]['text_ar'] ?? null,
                    'ben' => $map[$n]['text_bn'] ?? null,
                    'eng' => $map[$n]['text_en'] ?? null,
                    'grade_note' => $gNote,
                    'audio_url' => $map[$n]['audio_url'] ?? '',
                ];
            }
        }
        echo json_encode(['success' => true, 'source' => 'custom_db', 'items' => $items], JSON_UNESCAPED_UNICODE);
        exit;
    }

    private function resolveHadithGrade($rawBook, $hadithNum) {
        if (in_array($rawBook, ['bukhari', 'muslim', 'nawawi'], true)) {
            return 'সহীহ';
        }
        $cacheKey = "hadith_grades_map_{$rawBook}";
        $gradesMap = \App\Helpers\Cache::get($cacheKey);
        if (!is_array($gradesMap) && function_exists('curl_init')) {
            $url = "https://cdn.jsdelivr.net/gh/fawazahmed0/hadith-api@1/editions/eng-{$rawBook}.min.json";
            $ch = curl_init($url);
            curl_setopt_array($ch, [
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_TIMEOUT        => 12,
                CURLOPT_CONNECTTIMEOUT => 5,
                CURLOPT_FOLLOWLOCATION => true,
                CURLOPT_SSL_VERIFYPEER => false,
                CURLOPT_USERAGENT      => 'Mozilla/5.0 NurLabApp/1.0',
            ]);
            $resp = curl_exec($ch);
            $code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            curl_close($ch);
            if ($resp && $code === 200) {
                $json = json_decode($resp, true);
                $gradesMap = [];
                foreach ($json['hadiths'] ?? [] as $h) {
                    $num = (int)($h['hadithnumber'] ?? 0);
                    if ($num <= 0 || empty($h['grades'][0]['grade'])) continue;
                    $rawG = strtolower(trim((string)$h['grades'][0]['grade']));
                    if (strpos($rawG, 'mawdu') !== false || strpos($rawG, 'fabricated') !== false) $bnG = 'জাল';
                    elseif (strpos($rawG, 'daif') !== false || strpos($rawG, 'weak') !== false) $bnG = 'যঈফ';
                    elseif (strpos($rawG, 'hasan') !== false && strpos($rawG, 'sahih') !== false) $bnG = 'হাসান সহীহ';
                    elseif (strpos($rawG, 'hasan') !== false) $bnG = 'হাসান';
                    elseif (strpos($rawG, 'sahih') !== false) $bnG = 'সহীহ';
                    else $bnG = trim((string)$h['grades'][0]['grade']);
                    $gradesMap[$num] = $bnG;
                }
                if (!empty($gradesMap)) {
                    \App\Helpers\Cache::set($cacheKey, $gradesMap, 86400 * 30);
                }
            }
        }
        return is_array($gradesMap) ? ($gradesMap[(int)$hadithNum] ?? '') : '';
    }

    // ============================================================
    // PUBLIC REST API v1 (Quran & Hadith from Local MySQL DB)
    // ============================================================
    public function api_v1_quran_surahs() {
        header('Content-Type: application/json; charset=utf-8');
        header('Access-Control-Allow-Origin: *');
        $surahs = [
            ['number'=>1,'name_bn'=>'আল-ফাতিহা','name_en'=>'Al-Fatihah','ayahs'=>7],['number'=>2,'name_bn'=>'আল-বাকারা','name_en'=>'Al-Baqarah','ayahs'=>286],
            ['number'=>3,'name_bn'=>'আলে-ইমরান','name_en'=>'Ali Imran','ayahs'=>200],['number'=>4,'name_bn'=>'আন-নিসা','name_en'=>'An-Nisa','ayahs'=>176],
            ['number'=>5,'name_bn'=>'আল-মায়িদাহ','name_en'=>'Al-Maidah','ayahs'=>120],['number'=>6,'name_bn'=>'আল-আনআম','name_en'=>'Al-Anam','ayahs'=>165],
            ['number'=>7,'name_bn'=>'আল-আরাফ','name_en'=>'Al-Araf','ayahs'=>206],['number'=>8,'name_bn'=>'আল-আনফাল','name_en'=>'Al-Anfal','ayahs'=>75],
            ['number'=>9,'name_bn'=>'আত-তাওবাহ','name_en'=>'At-Tawbah','ayahs'=>129],['number'=>10,'name_bn'=>'ইউনুস','name_en'=>'Yunus','ayahs'=>109],
        ];
        // Note: full 114 surah metadata can be queried via /api/v1/quran/surah/{1..114}
        echo json_encode(['success' => true, 'total_surahs' => 114, 'endpoint_pattern' => URLROOT . '/api/v1/quran/surah/{1..114}', 'sample' => $surahs], JSON_UNESCAPED_UNICODE);
        exit;
    }

    public function api_v1_quran_surah($surahNum = 1) {
        $_GET['num'] = (int)$surahNum;
        $this->api_quran_surah();
    }

    public function api_v1_quran_ayah($surahNum = 1, $ayahNum = 1) {
        header('Content-Type: application/json; charset=utf-8');
        header('Access-Control-Allow-Origin: *');
        $surahNum = max(1, min(114, (int)$surahNum));
        $ayahNum  = max(1, (int)$ayahNum);
        require_once APPPATH . 'Helpers/ScriptureOverrideHelper.php';
        $ov = \App\Helpers\ScriptureOverrideHelper::getAyahOverride($surahNum, $ayahNum);
        if (!$ov) {
            echo json_encode(['success' => false, 'error' => 'not_found'], JSON_UNESCAPED_UNICODE);
            exit;
        }
        $sPad = str_pad($surahNum, 3, '0', STR_PAD_LEFT);
        $aPad = str_pad($ayahNum, 3, '0', STR_PAD_LEFT);
        echo json_encode([
            'success' => true,
            'surah' => $surahNum,
            'ayah' => $ayahNum,
            'arabic' => $ov['arabic'] ?? '',
            'bangla' => $ov['bangla'] ?? '',
            'transliteration' => $ov['transliteration'] ?? '',
            'tafsir' => $ov['tafsir'] ?? null,
            'audio' => !empty($ov['audio_url']) ? $ov['audio_url'] : "https://everyayah.com/data/Alafasy_128kbps/{$sPad}{$aPad}.mp3",
            'share_url' => URLROOT . "/quran/{$surahNum}/{$ayahNum}",
        ], JSON_UNESCAPED_UNICODE);
        exit;
    }

    public function api_v1_hadith_single($book = 'bukhari', $num = 1) {
        header('Content-Type: application/json; charset=utf-8');
        header('Access-Control-Allow-Origin: *');
        $_GET['book'] = $book;
        $_GET['num'] = (int)$num;
        $this->api_hadith_list();
    }

    public function api_v1_hadith_book($book = 'bukhari') {
        header('Content-Type: application/json; charset=utf-8');
        header('Access-Control-Allow-Origin: *');
        $page = max(1, (int)($_GET['page'] ?? 1));
        $limit = max(1, min(100, (int)($_GET['limit'] ?? 20)));
        $start = ($page - 1) * $limit + 1;
        $end = $start + $limit - 1;
        $_GET['book'] = $book;
        $_GET['start'] = $start;
        $_GET['end'] = $end;
        $this->api_hadith_batch();
    }

    public function api_docs() {
        $adminModel = $this->model('AdminModel');
        $this->view('home/api_docs', [
            'title' => 'পাবলিক কুরআন ও হাদিস API ডকুমেন্টেশন',
            'current_page' => 'api_docs',
            'settings' => $adminModel->getSettings(),
            'menus' => $adminModel->getMenus(),
            'sub_menus' => $adminModel->getSubMenus(),
            'breaking_news' => $adminModel->getBreakingNews(),
            'prayer_times' => $adminModel->getPrayerTimes(),
        ]);
    }

    public function api_hadith_sync() {
        header('Content-Type: application/json; charset=utf-8');
        $raw = file_get_contents('php://input');
        $payload = json_decode($raw ?: '', true);
        if (!is_array($payload)) {
            echo json_encode(['success' => false, 'saved' => 0]);
            exit;
        }
        $bookKey = trim((string)($payload['book'] ?? ''));
        $items = $payload['items'] ?? [];
        if ($bookKey === '' || !is_array($items) || empty($items)) {
            echo json_encode(['success' => false, 'saved' => 0]);
            exit;
        }
        require_once APPPATH . 'Helpers/ScriptureOverrideHelper.php';
        $saved = \App\Helpers\ScriptureOverrideHelper::saveHadithBatchToCustomDb($bookKey, $items);
        echo json_encode(['success' => true, 'saved' => $saved]);
        exit;
    }

    public function prayer_times() {

        $adminModel = $this->model('AdminModel');
        $data = [
            'title' => 'নামাজের সময়সূচী',
            'settings' => $adminModel->getSettings(),
            'menus' => $adminModel->getMenus(),
            'sub_menus' => $adminModel->getSubMenus()
        ];
        $this->view('home/prayer_times', $data);
    }

    public function islamic_calendar() {
        $adminModel = $this->model('AdminModel');
        $data = [
            'title' => 'ইসলামিক হিজরী ক্যালেন্ডার',
            'settings' => $adminModel->getSettings(),
            'menus' => $adminModel->getMenus(),
            'sub_menus' => $adminModel->getSubMenus()
        ];
        $this->view('home/islamic_calendar', $data);
    }

    public function zakat_calculator() {
        $adminModel = $this->model('AdminModel');
        $data = [
            'title' => 'যাকাত ক্যালকুলেটর',
            'settings' => $adminModel->getSettings(),
            'menus' => $adminModel->getMenus(),
            'sub_menus' => $adminModel->getSubMenus()
        ];
        $this->view('home/zakat_calculator', $data);
    }

    public function daily_dua() {
        $adminModel = $this->model('AdminModel');
        $data = [
            'title' => 'মাসনুন দো\'আ',
            'settings' => $adminModel->getSettings(),
            'menus' => $adminModel->getMenus(),
            'sub_menus' => $adminModel->getSubMenus()
        ];
        $this->view('home/daily_dua', $data);
    }

    public function tasbih() {
        $adminModel = $this->model('AdminModel');
        $data = [
            'title' => 'ডিজিটাল তাসবীহ',
            'settings' => $adminModel->getSettings(),
            'menus' => $adminModel->getMenus(),
            'sub_menus' => $adminModel->getSubMenus()
        ];
        $this->view('home/tasbih', $data);
    }

    public function asmaul_husna() {
        $adminModel = $this->model('AdminModel');
        $data = [
            'title' => 'আল্লাহ্‌র ৯৯টি নাম',
            'settings' => $adminModel->getSettings(),
            'menus' => $adminModel->getMenus(),
            'sub_menus' => $adminModel->getSubMenus()
        ];
        $this->view('home/asmaul_husna', $data);
    }


    public function _remap($method, ...$params) {
        if (method_exists($this, $method)) {
            return $this->$method(...$params);
        }

        // Handle dynamic slug (post slug or category slug)
        $slug = $method;
        if (!empty($params)) {
            $slug = implode('/', array_merge([$method], $params));
        }
        $slug = rawurldecode($slug);

        $db = \Config\Database::pdoConnect();

        // 1. Check if slug matches a post (supports both published and unlisted/draft posts via direct link)
        $stmt = $db->prepare("SELECT * FROM posts WHERE slug = :slug LIMIT 1");
        $stmt->execute(['slug' => $slug]);
        $post = $stmt->fetch();

        if ($post) {
            $postModel = $this->model('PostModel');
            $adminModel = $this->model('AdminModel');

            // Increment views safely with bot detection & session/cookie deduplication
            $postModel->incrementViews($post['id']);
            $post['views'] = $postModel->getPostViews($post['id']);

            // Get post category name
            $stmt_cat = $db->prepare("SELECT c.name FROM categories c JOIN post_categories pc ON c.id = pc.category_id WHERE pc.post_id = :post_id LIMIT 1");
            $stmt_cat->execute(['post_id' => $post['id']]);
            $cat_name = $stmt_cat->fetchColumn() ?: 'ইসলামিক';

            $data = [
                'title' => $post['title'],
                'post' => $post,
                'category_name' => $cat_name,
                'post_categories' => $postModel->getPostCategories($post['id']),
                'post_authors' => $postModel->getPostAuthors($post['id']),
                'popular_posts' => $postModel->getPopularPosts(5),
                'related_posts' => $postModel->getRelatedPosts($post['category_id'], $post['id'], 3),
                'comments' => $adminModel->getCommentsByPostId($post['id']),
                'breaking_news' => $adminModel->getBreakingNews(),
                'settings' => $adminModel->getSettings(),
                'menus' => $adminModel->getMenus(),
                'sub_menus' => $adminModel->getSubMenus(),
                'prayer_times' => $adminModel->getPrayerTimes(),
                'sidebar_slides' => $adminModel->getSidebarSlides(),
                'recent_questions' => $adminModel->getUserQuestions(5, 'answered'),
                'recent_posts' => $postModel->getAllPosts(5)
            ];

            // Per-user bookmark / highlight state for the direct-slug route
            $data['post_is_bookmarked'] = false;
            $data['post_user_highlights'] = [];
            try { session(); } catch (\Throwable $e) {}
            $uid = (int)($_SESSION['user_id'] ?? $_SESSION['site_user_id'] ?? 0);
            if ($uid > 0) {
                try {
                    require_once APPPATH . 'Helpers/UserSyncHelper.php';
                    $bmIds = \App\Helpers\UserSyncHelper::getPostBookmarkIds($uid);
                    $data['post_is_bookmarked'] = isset($bmIds[(int)$post['id']]);
                    $data['post_user_highlights'] = \App\Helpers\UserSyncHelper::getPostHighlights($uid, (int)$post['id']);
                } catch (\Throwable $e) {
                    error_log('Home::_remap user bookmark state error: ' . $e->getMessage());
                }
            }

            return $this->view('home/post', $data);
        }

        // 2. Check if slug matches a category
        $stmt_c = $db->prepare("SELECT * FROM categories WHERE slug = :slug LIMIT 1");
        $stmt_c->execute(['slug' => $slug]);
        $cat = $stmt_c->fetch();

        if ($cat) {
            return $this->blog($slug);
        }

        // 3. Check if slug matches a static page (e.g. /page/{slug} or /{slug})
        $page_slug = preg_replace('/^page\//', '', $slug);
        $stmt_p = $db->prepare("SELECT * FROM pages WHERE slug = :slug LIMIT 1");
        $stmt_p->execute(['slug' => $page_slug]);
        $static_page = $stmt_p->fetch();

        if ($static_page) {
            $adminModel = $this->model('AdminModel');
            $data = [
                'title' => $static_page['title'],
                'page' => $static_page,
                'settings' => $adminModel->getSettings(),
                'menus' => $adminModel->getMenus(),
                'sub_menus' => $adminModel->getSubMenus(),
                'breaking_news' => $adminModel->getBreakingNews(),
                'prayer_times' => $adminModel->getPrayerTimes()
            ];
            return $this->view('home/page', $data);
        }

        // 4. Fallback to 404
        throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound("Page or Post not found: " . $slug);
    }

    public function comment($post_id = null) {
        $post_id = (int)$post_id;
        if (!$post_id) {
            header('Location: ' . URLROOT);
            exit;
        }

        $postModel = $this->model('PostModel');
        $post = $postModel->getPostById($post_id);
        if (!$post) {
            header('Location: ' . URLROOT);
            exit;
        }

        $redirectUrl = URLROOT . '/' . ($post['slug'] ?? ('p/' . $post_id));

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // Honeypot check for bots
            if (!empty($_POST['website_hp'])) {
                header('Location: ' . $redirectUrl);
                exit;
            }

            $name = trim(strip_tags($_POST['name'] ?? ''));
            $email = trim(strip_tags($_POST['email'] ?? ''));
            $comment = trim(strip_tags($_POST['comment'] ?? ''));
            if ($name !== '' || $email !== '') {
                require_once APPPATH . 'Helpers/VisitorTracker.php';
                \App\Helpers\VisitorTracker::identifyVisitor($name, $email);
            }

            if (empty($name) || empty($comment)) {
                $_SESSION['comment_error'] = 'দয়া করে আপনার নাম এবং মন্তব্য লিখুন।';
                header('Location: ' . $redirectUrl);
                exit;
            }

            if (mb_strlen($name, 'UTF-8') > 100) {
                $_SESSION['comment_error'] = 'নাম খুব বেশি বড় (সর্বোচ্চ ১০০ অক্ষর)।';
                header('Location: ' . $redirectUrl);
                exit;
            }

            if (mb_strlen($comment, 'UTF-8') > 3000) {
                $_SESSION['comment_error'] = 'মন্তব্য খুব বেশি বড় (সর্বোচ্চ ৩০০০ অক্ষর)।';
                header('Location: ' . $redirectUrl);
                exit;
            }

            if (!empty($email) && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $_SESSION['comment_error'] = 'সঠিক ইমেইল ঠিকানা প্রদান করুন।';
                header('Location: ' . $redirectUrl);
                exit;
            }

            $adminModel = $this->model('AdminModel');
            $success = $adminModel->addComment([
                'post_id' => $post_id,
                'name' => $name,
                'email' => !empty($email) ? $email : null,
                'comment' => $comment
            ]);

            if ($success) {
                $_SESSION['comment_success'] = 'আপনার মন্তব্যটি সফলভাবে জমা হয়েছে। অ্যাডমিন পর্যালোচনার পর এটি প্রকাশ করা হবে।';
            } else {
                $_SESSION['comment_error'] = 'মন্তব্য জমা দিতে ব্যর্থ হয়েছে। অনুগ্রহ করে আবার চেষ্টা করুন।';
            }
        }

        header('Location: ' . $redirectUrl);
        exit;
    }

    public function sirat() {
        $adminModel = $this->model('AdminModel');
        $postModel = $this->model('PostModel');
        
        $db = \Config\Database::pdoConnect();
        $stmt = $db->query("
            SELECT p.id, p.title, p.slug, p.excerpt, p.views, p.fake_views, p.created_at,
                   COALESCE(c.name, 'সীরাত ও নবীর চরিত্র') as main_category
            FROM posts p
            LEFT JOIN categories c ON p.category_id = c.id
            WHERE p.status = 'published' AND (p.title LIKE '%রাসূল%' OR p.title LIKE '%নবী%' OR p.title LIKE '%সীরাত%' OR p.category_id = 163)
            ORDER BY p.id DESC
        ");
        $posts = $stmt->fetchAll(\PDO::FETCH_ASSOC);

        $books = $adminModel->getSeerahBooks(true);

        $data = [
            'title' => 'সীরাতুন নবী ﷺ (Prophetic Biography & Library)',
            'settings' => $adminModel->getSettings(),
            'menus' => $adminModel->getMenus(),
            'sub_menus' => $adminModel->getSubMenus(),
            'prayer_times' => $adminModel->getPrayerTimes(),
            'books' => $books,
            'posts' => $posts
        ];
        $this->view('home/sirat', $data);
    }

    /**
     * Fallback proxy / redirect for media files migrated to Google Drive
     * Ensures all existing links in posts, pages, and themes remain 100% functional.
     */
    public function mediaFallback(...$params) {
        header('Access-Control-Allow-Origin: *');
        header('Access-Control-Allow-Methods: GET, OPTIONS');
        if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
            exit(0);
        }

        $path = implode('/', $params);
        $path = ltrim(str_replace('\\', '/', $path), '/');
        
        // Strip duplicate 'public/' prefix if present
        if (strpos($path, 'public/') === 0) {
            $path = substr($path, 7);
        }

        // 1. If physical file exists locally on server, serve it directly
        $localCandidates = [
            \PUBROOT . '/' . $path,
            FCPATH . $path,
            FCPATH . 'public/' . $path
        ];
        foreach ($localCandidates as $lp) {
            if (is_file($lp)) {
                $mime = mime_content_type($lp) ?: 'application/octet-stream';
                header('Content-Type: ' . $mime);
                header('Content-Length: ' . filesize($lp));
                header('Cache-Control: public, max-age=31536000, immutable');
                readfile($lp);
                exit;
            }
        }

        // 2. Check GoogleDriveMapping for mapped Google Drive URL
        require_once APPPATH . 'Helpers/GoogleDriveMapping.php';
        $mapping = \App\Helpers\GoogleDriveMapping::get($path);
        
        if (!empty($mapping['url'])) {
            header('Location: ' . $mapping['url'], true, 302);
            header('Cache-Control: public, max-age=86400');
            exit;
        }

        // 3. Fallback: Search on configured Google Drives by filename if not mapped yet
        $filename = basename($path);
        if (!empty($filename)) {
            try {
                $adminModel = $this->model('AdminModel');
                $settings = $adminModel->getSettings();
                $drivesJson = $settings['google_drives'] ?? '[]';
                $drives = json_decode($drivesJson, true) ?: [];
                if (!empty($drives)) {
                    require_once APPPATH . 'Helpers/GoogleDrive.php';
                    foreach ($drives as $drive) {
                        if (($drive['status'] ?? 'active') === 'active') {
                            $searchRes = \App\Helpers\GoogleDrive::listFiles($drive, 5, null, $filename);
                            foreach ($searchRes['files'] ?? [] as $f) {
                                if (strcasecmp($f['name'], $filename) === 0) {
                                    \App\Helpers\GoogleDriveMapping::set($path, [
                                        'file_id'   => $f['id'],
                                        'url'       => $f['url'],
                                        'file_name' => $f['name']
                                    ]);
                                    header('Location: ' . $f['url'], true, 302);
                                    header('Cache-Control: public, max-age=86400');
                                    exit;
                                }
                            }
                        }
                    }
                }
            } catch (\Exception $e) {
                error_log("mediaFallback Google Drive lookup error: " . $e->getMessage());
            }
        }

        // 4. If neither local nor Google Drive has the file, return 404
        header("HTTP/1.0 404 Not Found");
        echo "404 File Not Found";
        exit;
    }

    /**
     * Generates or serves the 1200x630 full-screen branded OG banner with site logo
     * Ensures any link without a featured image renders as a large hero banner on WhatsApp & Facebook
     */
    public function ogBanner() {
        $cacheFile = \PUBROOT . '/img/og_banner_default.jpg';
        if (file_exists($cacheFile) && (time() - filemtime($cacheFile) < 86400 * 7)) {
            header('Content-Type: image/jpeg');
            header('Cache-Control: public, max-age=604800, immutable');
            readfile($cacheFile);
            exit;
        }

        $width = 1200;
        $height = 630;
        $img = imagecreatetruecolor($width, $height);

        // Elegant dark slate / navy gradient
        $topR = 10; $topG = 18; $topB = 30;
        $botR = 15; $botG = 23; $botB = 42;
        for ($y = 0; $y < $height; $y++) {
            $r = (int)($topR + ($botR - $topR) * ($y / $height));
            $g = (int)($topG + ($botG - $topG) * ($y / $height));
            $b = (int)($topB + ($botB - $topB) * ($y / $height));
            $col = imagecolorallocate($img, $r, $g, $b);
            imageline($img, 0, $y, $width, $y, $col);
        }

        // Center emerald glow
        $glow = imagecolorallocatealpha($img, 5, 150, 105, 115);
        imagefilledellipse($img, $width / 2, $height / 2, 650, 360, $glow);

        // Try loading site logo
        try {
            $adminModel = $this->model('AdminModel');
            $settings = $adminModel->getSettings();
            $logoPath = $settings['site_logo'] ?? '';
            $candidatePaths = [
                \PUBROOT . '/' . ltrim(str_replace('public/', '', $logoPath), '/'),
                FCPATH . $logoPath,
                \PUBROOT . '/img/icon-512.png',
                \PUBROOT . '/img/icon-192.png'
            ];
            foreach ($candidatePaths as $cp) {
                if (file_exists($cp)) {
                    $ext = strtolower(pathinfo($cp, PATHINFO_EXTENSION));
                    $logo = null;
                    if ($ext === 'png') $logo = @imagecreatefrompng($cp);
                    elseif ($ext === 'jpg' || $ext === 'jpeg') $logo = @imagecreatefromjpeg($cp);
                    elseif ($ext === 'webp') $logo = @imagecreatefromwebp($cp);

                    if ($logo) {
                        $logoW = imagesx($logo);
                        $logoH = imagesy($logo);
                        $targetH = 220;
                        $targetW = (int)($logoW * ($targetH / $logoH));
                        if ($targetW > 700) {
                            $targetW = 700;
                            $targetH = (int)($logoH * ($targetW / $logoW));
                        }
                        $destX = (int)(($width - $targetW) / 2);
                        $destY = (int)(($height - $targetH) / 2) - 20;

                        imagealphablending($img, true);
                        imagesavealpha($img, true);
                        imagecopyresampled($img, $logo, $destX, $destY, 0, 0, $targetW, $targetH, $logoW, $logoH);
                        imagedestroy($logo);
                        break;
                    }
                }
            }
        } catch (\Throwable $e) {}

        @imagejpeg($img, $cacheFile, 92);
        header('Content-Type: image/jpeg');
        header('Cache-Control: public, max-age=604800, immutable');
        imagejpeg($img, null, 92);
        imagedestroy($img);
        exit;
    }

    public function references() {
        require_once APPPATH . 'Helpers/ScriptureIndex.php';
        $adminModel = $this->model('AdminModel');
        $forceRefresh = isset($_GET['refresh']) && $_GET['refresh'] === '1';
        $indexData = \App\Helpers\ScriptureIndex::getIndex($forceRefresh);

        $data = [
            'title' => 'কুরআন ও হাদিস রেফারেন্স ইনডেক্স | Scripture Index',
            'index_data' => $indexData,
            'settings' => $adminModel->getSettings(),
            'menus' => $adminModel->getMenus(),
            'sub_menus' => $adminModel->getSubMenus(),
            'breaking_news' => $adminModel->getBreakingNews(),
            'prayer_times' => $adminModel->getPrayerTimes()
        ];
        $this->view('home/references', $data);
    }
}
