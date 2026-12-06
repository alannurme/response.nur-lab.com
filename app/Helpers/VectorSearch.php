<?php
namespace App\Helpers;

class VectorSearch {
    /**
     * Domain-specific semantic concept clusters (Bengali + English + Banglish)
     * Maps related terms/synonyms to shared semantic concept dimensions.
     */
    private static $conceptClusters = [
        '__c_salat' => ['নামাজ', 'নামায', 'সালাত', 'সলাত', 'ওয়াক্ত', 'ওযু', 'অজু', 'জামাত', 'ইমাম', 'রাকাত', 'সিজদা', 'রুকু', 'আজান', 'ইকামত', 'তাহাজ্জুদ', 'জুমা', 'জুমআ', 'namaz', 'salat', 'salah', 'prayer', 'wudu', 'imam', 'sajdah', 'azaan'],
        '__c_sawm' => ['রোজা', 'রোযা', 'সাওম', 'সিয়াম', 'রমজান', 'রমযান', 'ইফতার', 'সাহরি', 'সেহরি', 'তারাবীহ', 'তারাবি', 'লাইলাতুল', 'কদর', 'ইতিকাফ', 'roja', 'roza', 'sawm', 'siyam', 'ramadan', 'ramzan', 'fasting', 'iftar', 'sehri'],
        '__c_zakat' => ['যাকাত', 'জাকাত', 'সদকা', 'দান', 'খয়রাত', 'ফিতরা', 'নিসাব', 'বায়তুলমাল', 'দারিদ্র্য', 'zakat', 'zakaat', 'sadaqah', 'charity', 'nisab', 'fitrah'],
        '__c_hajj' => ['হজ', 'হজ্জ', 'ওমরাহ', 'উমরাহ', 'কাবা', 'মক্কা', 'মদিনা', 'তাওয়াফ', 'সাঈ', 'আরাফাত', 'ইহরাম', 'কুরবানি', 'কোরবানি', 'hajj', 'umrah', 'kaaba', 'makkah', 'madinah', 'qurbani'],
        '__c_women' => ['নারী', 'মহিলা', 'স্ত্রী', 'মেয়ে', 'কন্যা', 'মা', 'বোন', 'বিধবা', 'নারীঅধিকার', 'বৈষম্য', 'সমঅধিকার', 'nari', 'mohila', 'women', 'woman', 'female', 'wife', 'mother', 'daughter', 'feminism'],
        '__c_inheritance' => ['উত্তরাধিকার', 'সম্পত্তি', 'ফারায়েজ', 'মিরাস', 'ওয়ারিশ', 'ভাগ', 'বণ্টন', 'বন্টন', 'অংশ', 'আউল', 'রাদ্দ', 'জমি', 'inheritance', 'property', 'faraid', 'miras', 'heir', 'share', 'distribution'],
        '__c_marriage' => ['বিয়ে', 'বিবাহ', 'নিকাহ', 'তালাক', 'বিচ্ছেদ', 'মোহরানা', 'দেনমোহর', 'বহুবিবাহ', 'ইদ্দত', 'স্বামী', 'দাম্পত্য', 'বাল্যবিবাহ', 'marriage', 'nikah', 'divorce', 'talaq', 'mahr', 'polygamy', 'iddah', 'husband'],
        '__c_hijab' => ['পর্দা', 'হিজাব', 'নিকাব', 'বোরকা', 'শালীনতা', 'সতর', 'আওরাত', 'দৃষ্টি', 'বেপর্দা', 'porda', 'hijab', 'niqab', 'burqa', 'modesty', 'veil'],
        '__c_quran' => ['কুরআন', 'কোরআন', 'আয়াত', 'সূরা', 'সুরা', 'তাফসীর', 'তাফসির', 'তিলাওয়াত', 'ওহী', 'অহি', 'সংরক্ষণ', 'quran', 'koran', 'ayah', 'ayat', 'surah', 'tafsir', 'revelation'],
        '__c_hadith' => ['হাদিস', 'হাদীস', 'সুন্নাহ', 'সুন্নত', 'বুখারি', 'মুসলিম', 'তিরমিজি', 'সহীহ', 'সহিহ', 'জয়ীফ', 'সনদ', 'রাবী', 'মুহাদ্দিস', 'hadith', 'hadees', 'sunnah', 'bukhari', 'sahih', 'isnad'],
        '__c_prophet' => ['নবী', 'রাসূল', 'রাসুল', 'মুহাম্মদ', 'মুহাম্মাদ', 'সীরাত', 'সিরাত', 'সাহাবা', 'সাহাবী', 'মিরাজ', 'হিজরত', 'বদর', 'উহুদ', 'prophet', 'rasul', 'muhammad', 'seerah', 'sirat', 'sahaba', 'hijrah'],
        '__c_science' => ['বিজ্ঞান', 'সায়েন্স', 'মহাবিশ্ব', 'বিবর্তন', 'সৃষ্টি', 'ভ্রূণ', 'জ্যোতির্বিজ্ঞান', 'বিগব্যাং', 'গবেষণা', 'প্রকৃতি', 'পৃথিবী', 'সূর্য', 'চাঁদ', 'science', 'scientific', 'universe', 'evolution', 'bigbang', 'embryology', 'astronomy', 'earth'],
        '__c_atheism' => ['নাস্তিক', 'নাস্তিকতা', 'সংশয়', 'যুক্তি', 'দর্শন', 'স্রষ্টা', 'অস্তিত্ব', 'প্রমাণ', 'মুক্তমনা', 'অজ্ঞেয়বাদ', 'বস্তুবাদ', 'atheism', 'atheist', 'agnostic', 'philosophy', 'logic', 'creator', 'existence', 'proof', 'doubt'],
        '__c_riba' => ['সুদ', 'রিবা', 'ব্যাংক', 'ব্যাংকিং', 'অর্থনীতি', 'ব্যবসা', 'হালাল', 'হারাম', 'ঋণ', 'মুনাফা', 'শেয়ার', 'ক্রিপ্টো', 'sud', 'riba', 'interest', 'usury', 'bank', 'economy', 'halal', 'haram', 'loan'],
        '__c_jihad' => ['জিহাদ', 'কিতাল', 'যুদ্ধ', 'সন্ত্রাস', 'জঙ্গিবাদ', 'শান্তি', 'অমুসলিম', 'জিজিয়া', 'চুক্তি', 'সন্ধি', 'আত্মরক্ষা', 'jihad', 'qital', 'war', 'peace', 'terrorism', 'jizya', 'non-muslim'],
        '__c_slavery' => ['দাস', 'দাসী', 'গোলাম', 'বান্দী', 'দাসপ্রথা', 'মুক্তি', 'বন্দী', 'যুদ্ধবন্দী', 'slavery', 'slave', 'captive', 'concubine', 'emancipation'],
        '__c_tawhid' => ['তাওহীদ', 'তাওহিদ', 'আকীদা', 'আকিদা', 'শিরক', 'কুফর', 'ঈমান', 'ইমান', 'আল্লাহ', 'সিফাত', 'তাকদীর', 'ভাগ্য', 'tawhid', 'aqeedah', 'shirk', 'kufr', 'iman', 'faith', 'allah', 'predestination'],
        '__c_akhirah' => ['আখিরাত', 'পরকাল', 'জান্নাত', 'জাহান্নাম', 'কিয়ামত', 'কেয়ামত', 'কবর', 'মৃত্যু', 'হাশর', 'মিজান', 'শাস্তি', 'akhirah', 'hereafter', 'jannah', 'paradise', 'jahannam', 'hell', 'judgment', 'grave', 'death'],
        '__c_justice' => ['ইনসাফ', 'ন্যায়বিচার', 'বিচার', 'শরীয়ত', 'শরিয়ত', 'আইন', 'মানবাধিকার', 'অধিকার', 'স্বাধীনতা', 'দণ্ডবিধি', 'হুদূদ', 'justice', 'shariah', 'law', 'human', 'rights', 'freedom', 'hudud'],
        '__c_refutation' => ['অভিযোগ', 'খণ্ডন', 'জবাব', 'সমাধান', 'ব্যাখ্যা', 'ভ্রান্ত', 'আপত্তি', 'বিশ্লেষণ', 'প্রামাণ্য', 'সত্যতা', 'refutation', 'reply', 'answer', 'allegation', 'misconception', 'criticism', 'rebuttal'],
        '__c_fiqh' => ['ফিকহ', 'মাজহাব', 'হালাল', 'হারাম', 'ফরজ', 'ওয়াজিব', 'সুন্নত', 'মাকরুহ', 'বিদআত', 'ফতোয়া', 'ইজতিহাদ', 'fiqh', 'madhab', 'fatwa', 'bidah', 'fard', 'wajib'],
        '__c_history' => ['ইতিহাস', 'খেলাফত', 'খিলাফত', 'উসমানী', 'আব্বাসীয়', 'উমাইয়া', 'আন্দালুস', 'ক্রুসেড', 'মোঙ্গল', 'history', 'caliphate', 'khilafah', 'ottoman', 'andalus', 'crusade'],
    ];

    private static $termToConceptMap = null;

    private static function getTermToConceptMap() {
        if (self::$termToConceptMap !== null) {
            return self::$termToConceptMap;
        }
        $map = [];
        foreach (self::$conceptClusters as $concept => $terms) {
            foreach ($terms as $t) {
                $norm = self::normalizeText($t);
                $map[$norm] = $concept;
                $stem = self::stemBengali($norm);
                if ($stem !== '') {
                    $map[$stem] = $concept;
                }
            }
        }
        self::$termToConceptMap = $map;
        return $map;
    }

    public static function ensureTable() {
        $db = \Config\Database::pdoConnect();
        $db->exec("
            CREATE TABLE IF NOT EXISTS `post_vectors` (
                `post_id` INT NOT NULL PRIMARY KEY,
                `vector_json` MEDIUMTEXT NOT NULL,
                `norm` DOUBLE NOT NULL DEFAULT 0,
                `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
        ");
    }

    public static function normalizeText($text) {
        if (empty($text)) return '';
        $text = html_entity_decode(strip_tags((string)$text), ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $text = mb_strtolower($text, 'UTF-8');
        // Normalize Bengali composite characters
        $text = str_replace(['য়', 'ড়', 'ঢ়', '০', '১', '২', '৩', '৪', '৫', '৬', '৭', '৮', '৯'], ['য়', 'ড়', 'ঢ়', '0', '1', '2', '3', '4', '5', '6', '7', '8', '9'], $text);
        // Replace punctuation with spaces while keeping Bengali, Latin, digits
        $text = preg_replace('/[^\p{Bengali}\p{L}\p{N}\s]+/u', ' ', $text);
        $text = preg_replace('/\s+/u', ' ', trim($text));
        return $text;
    }

    public static function stemBengali($w) {
        $w = trim($w);
        if (mb_strlen($w, 'UTF-8') <= 3) return $w;
        $suffixes = ['গুলোর', 'গুলো', 'গুলির', 'গুলি', 'সমূহের', 'সমূহ', 'ভাবে', 'কারীর', 'কারী', 'দের', 'য়ের', 'ের', 'কে', 'তে', 'রা', 'র', 'ে', 'য়'];
        foreach ($suffixes as $suf) {
            $sufLen = mb_strlen($suf, 'UTF-8');
            $wLen = mb_strlen($w, 'UTF-8');
            if ($wLen > ($sufLen + 2) && mb_substr($w, -$sufLen, null, 'UTF-8') === $suf) {
                return mb_substr($w, 0, $wLen - $sufLen, 'UTF-8');
            }
        }
        return $w;
    }

    private static function buildVector($title, $keywords, $category, $excerpt, $content) {
        $conceptMap = self::getTermToConceptMap();
        $vec = [];

        $addField = function($text, $weight, $addNgrams = false) use (&$vec, $conceptMap) {
            $norm = self::normalizeText($text);
            if ($norm === '') return;

            $words = preg_split('/\s+/u', $norm, -1, PREG_SPLIT_NO_EMPTY);
            // Limit body tokens to first 800 words for speed & focus
            if (!$addNgrams && count($words) > 800) {
                $words = array_slice($words, 0, 800);
            }

            $stopWords = ['এবং', 'ও', 'বা', 'কিন্তু', 'তবে', 'যে', 'যা', 'এই', 'সেই', 'একটি', 'একটা', 'তার', 'তাদের', 'আমার', 'আমাদের', 'আপনার', 'করে', 'করা', 'হয়', 'হয়ে', 'হয়েছে', 'হবে', 'ছিল', 'থেকে', 'জন্য', 'সাথে', 'নিয়ে', 'দিয়ে', 'মধ্যে', 'উপর', 'পরে', 'আগে', 'কি', 'কী', 'কেন', 'কিভাবে', 'কোথায়', 'নয়', 'না', 'the', 'and', 'or', 'is', 'in', 'of', 'to', 'a', 'an', 'for', 'with', 'on', 'by'];
            $stopSet = array_flip($stopWords);

            $prevStem = '';
            foreach ($words as $w) {
                if (mb_strlen($w, 'UTF-8') < 2 || isset($stopSet[$w])) {
                    $prevStem = '';
                    continue;
                }
                $stem = self::stemBengali($w);
                if (mb_strlen($stem, 'UTF-8') < 2 || isset($stopSet[$stem])) {
                    $prevStem = '';
                    continue;
                }

                // 1. Word & Stem dimension
                $vec[$stem] = ($vec[$stem] ?? 0.0) + $weight;
                if ($w !== $stem) {
                    $vec[$w] = ($vec[$w] ?? 0.0) + ($weight * 0.5);
                }

                // 2. Semantic Concept Cluster dimension
                if (isset($conceptMap[$w])) {
                    $cKey = $conceptMap[$w];
                    $vec[$cKey] = ($vec[$cKey] ?? 0.0) + ($weight * 1.4);
                } elseif (isset($conceptMap[$stem])) {
                    $cKey = $conceptMap[$stem];
                    $vec[$cKey] = ($vec[$cKey] ?? 0.0) + ($weight * 1.4);
                }

                // 3. Bigram phrase dimension
                if ($prevStem !== '') {
                    $bigram = $prevStem . '_' . $stem;
                    $vec[$bigram] = ($vec[$bigram] ?? 0.0) + ($weight * 0.8);
                }
                $prevStem = $stem;

                // 4. Character 3-grams for title/keywords/query (handles typos & Banglish stems)
                if ($addNgrams) {
                    $len = mb_strlen($stem, 'UTF-8');
                    if ($len >= 3 && $len <= 20) {
                        for ($i = 0; $i <= $len - 3; $i++) {
                            $tri = '__g_' . mb_substr($stem, $i, 3, 'UTF-8');
                            $vec[$tri] = ($vec[$tri] ?? 0.0) + ($weight * 0.25);
                        }
                    }
                }
            }
        };

        $addField($title, 3.5, true);
        $addField($keywords, 2.8, true);
        $addField($category, 2.2, true);
        $addField($excerpt, 1.5, false);
        $addField($content, 0.8, false);

        // Sublinear TF scaling (1 + log(tf)) and cap top 220 dimensions for fast storage & dot product
        foreach ($vec as $k => $v) {
            if ($v > 1.0) {
                $vec[$k] = 1.0 + log($v);
            }
        }
        arsort($vec, SORT_NUMERIC);
        if (count($vec) > 220) {
            $vec = array_slice($vec, 0, 220, true);
        }

        $sumSq = 0.0;
        foreach ($vec as $v) {
            $sumSq += ($v * $v);
        }
        $norm = sqrt($sumSq);

        return ['vector' => $vec, 'norm' => $norm];
    }

    public static function buildQueryVector($query) {
        $expandedQuery = $query;
        // Expand Banglish / Bengali phonetic variants using PostModel helper if available
        $words = preg_split('/\s+/u', trim($query), -1, PREG_SPLIT_NO_EMPTY);
        $postModel = new \App\Models\PostModel();
        if (is_callable([$postModel, 'getBengaliSearchVariants'])) {
            $extra = [];
            foreach ($words as $w) {
                $vars = $postModel->getBengaliSearchVariants($w);
                foreach ($vars as $v) {
                    if ($v !== $w) $extra[] = $v;
                }
            }
            if (!empty($extra)) {
                $expandedQuery .= ' ' . implode(' ', $extra);
            }
        }
        return self::buildVector($query, $expandedQuery, '', '', '');
    }

    public static function indexPost($postId) {
        try {
            self::ensureTable();
            $db = \Config\Database::pdoConnect();
            $stmt = $db->prepare("
                SELECT p.id, p.title, p.seo_keywords, p.excerpt, p.content,
                       COALESCE(GROUP_CONCAT(DISTINCT c.name SEPARATOR ' '), c2.name, '') as category_names
                FROM posts p
                LEFT JOIN post_categories pc ON p.id = pc.post_id
                LEFT JOIN categories c ON pc.category_id = c.id
                LEFT JOIN categories c2 ON p.category_id = c2.id
                WHERE p.id = :id
                GROUP BY p.id
            ");
            $stmt->execute(['id' => (int)$postId]);
            $row = $stmt->fetch(\PDO::FETCH_ASSOC);
            if (!$row) return false;

            $res = self::buildVector(
                $row['title'] ?? '',
                $row['seo_keywords'] ?? '',
                $row['category_names'] ?? '',
                $row['excerpt'] ?? '',
                $row['content'] ?? ''
            );

            $up = $db->prepare("
                INSERT INTO post_vectors (post_id, vector_json, norm)
                VALUES (:post_id, :vector_json, :norm)
                ON DUPLICATE KEY UPDATE vector_json = VALUES(vector_json), norm = VALUES(norm), updated_at = CURRENT_TIMESTAMP
            ");
            $ok = $up->execute([
                'post_id' => (int)$postId,
                'vector_json' => json_encode($res['vector'], JSON_UNESCAPED_UNICODE),
                'norm' => $res['norm']
            ]);
            self::invalidateFastCache();
            return $ok;
        } catch (\Throwable $e) {
            return false;
        }
    }

    private static function getFastCachePath() {
        $dir = defined('WRITEPATH') ? (rtrim(WRITEPATH, '/\\') . '/cache') : (dirname(__DIR__, 2) . '/writable/cache');
        if (!is_dir($dir)) {
            @mkdir($dir, 0775, true);
        }
        return $dir . '/post_vectors_fast.ser';
    }

    public static function invalidateFastCache() {
        $path = self::getFastCachePath();
        if (is_file($path)) {
            @unlink($path);
        }
    }

    private static function getCachedVectorIndex() {
        $path = self::getFastCachePath();
        if (is_file($path)) {
            $raw = @file_get_contents($path);
            if ($raw !== false) {
                $decoded = @unserialize($raw);
                if (is_array($decoded) && !empty($decoded)) {
                    return $decoded;
                }
            }
        }

        self::ensureTable();
        $db = \Config\Database::pdoConnect();
        $vecCount = (int)$db->query("SELECT COUNT(*) FROM post_vectors")->fetchColumn();
        if ($vecCount === 0) {
            self::rebuildAll();
        } else {
            $missingStmt = $db->query("SELECT p.id FROM posts p LEFT JOIN post_vectors pv ON p.id = pv.post_id WHERE pv.post_id IS NULL LIMIT 25");
            $missingIds = $missingStmt->fetchAll(\PDO::FETCH_COLUMN);
            foreach ($missingIds as $mid) {
                self::indexPost($mid);
            }
        }

        $sql = "SELECT pv.post_id, pv.vector_json, pv.norm, p.status, p.category_id,
                       GROUP_CONCAT(DISTINCT pc.category_id) as extra_cats
                FROM post_vectors pv
                JOIN posts p ON pv.post_id = p.id
                LEFT JOIN post_categories pc ON p.id = pc.post_id
                GROUP BY pv.post_id, pv.vector_json, pv.norm, p.status, p.category_id";
        $stmt = $db->query($sql);

        $index = [];
        while ($row = $stmt->fetch(\PDO::FETCH_ASSOC)) {
            $pVec = json_decode($row['vector_json'], true);
            if (!is_array($pVec)) continue;
            $cats = [];
            if (!empty($row['category_id'])) $cats[(int)$row['category_id']] = true;
            if (!empty($row['extra_cats'])) {
                foreach (explode(',', $row['extra_cats']) as $ec) {
                    if ($ec !== '') $cats[(int)$ec] = true;
                }
            }
            $index[(int)$row['post_id']] = [
                'v' => $pVec,
                'n' => (float)$row['norm'],
                's' => $row['status'] ?? 'published',
                'c' => $cats,
            ];
        }

        @file_put_contents($path, serialize($index), LOCK_EX);
        return $index;
    }

    public static function rebuildAll() {
        $start = microtime(true);
        self::ensureTable();
        $db = \Config\Database::pdoConnect();
        $stmt = $db->query("
            SELECT p.id, p.title, p.seo_keywords, p.excerpt, p.content,
                   COALESCE(GROUP_CONCAT(DISTINCT c.name SEPARATOR ' '), c2.name, '') as category_names
            FROM posts p
            LEFT JOIN post_categories pc ON p.id = pc.post_id
            LEFT JOIN categories c ON pc.category_id = c.id
            LEFT JOIN categories c2 ON p.category_id = c2.id
            GROUP BY p.id
            ORDER BY p.id DESC
        ");
        $posts = $stmt->fetchAll(\PDO::FETCH_ASSOC);

        $up = $db->prepare("
            INSERT INTO post_vectors (post_id, vector_json, norm)
            VALUES (:post_id, :vector_json, :norm)
            ON DUPLICATE KEY UPDATE vector_json = VALUES(vector_json), norm = VALUES(norm), updated_at = CURRENT_TIMESTAMP
        ");

        $count = 0;
        foreach ($posts as $row) {
            $res = self::buildVector(
                $row['title'] ?? '',
                $row['seo_keywords'] ?? '',
                $row['category_names'] ?? '',
                $row['excerpt'] ?? '',
                $row['content'] ?? ''
            );
            $up->execute([
                'post_id' => (int)$row['id'],
                'vector_json' => json_encode($res['vector'], JSON_UNESCAPED_UNICODE),
                'norm' => $res['norm']
            ]);
            $count++;
        }

        self::invalidateFastCache();
        return [
            'indexed' => $count,
            'elapsed_ms' => round((microtime(true) - $start) * 1000, 1)
        ];
    }

    public static function getStats() {
        try {
            self::ensureTable();
            $db = \Config\Database::pdoConnect();
            $totalPosts = (int)$db->query("SELECT COUNT(*) FROM posts")->fetchColumn();
            $indexedPosts = (int)$db->query("SELECT COUNT(*) FROM post_vectors")->fetchColumn();
            return [
                'total_posts' => $totalPosts,
                'indexed_posts' => $indexedPosts
            ];
        } catch (\Throwable $e) {
            return ['total_posts' => 0, 'indexed_posts' => 0];
        }
    }

    /**
     * Hybrid Search + Semantic Vector Cosine Similarity + RRF (Reciprocal Rank Fusion) Re-ranking
     */
    public static function hybridSearch($query, $limit = 40, $includeDrafts = true, $categoryId = null) {
        $q = trim((string)$query);
        if ($q === '') return [];

        $cacheKey = 'hybrid_vec_v2_' . md5($q . '_' . $limit . '_' . ($includeDrafts ? '1' : '0') . '_' . ($categoryId ?? 'all'));
        $cached = Cache::get($cacheKey);
        if ($cached !== null && is_array($cached)) {
            return $cached;
        }

        $db = \Config\Database::pdoConnect();
        $index = self::getCachedVectorIndex();

        // 1. Signal A: Semantic Vector Cosine Similarity (in-memory over cached vectors)
        $qVecData = self::buildQueryVector($q);
        $qVec = $qVecData['vector'];
        $qNorm = $qVecData['norm'];

        $vectorScores = [];
        if ($qNorm > 0) {
            $catInt = $categoryId !== null ? (int)$categoryId : null;
            foreach ($index as $pid => $entry) {
                if (!$includeDrafts && $entry['s'] !== 'published') continue;
                if ($catInt !== null && !isset($entry['c'][$catInt])) continue;

                $pNorm = $entry['n'];
                if ($pNorm <= 0) continue;

                $dot = 0.0;
                $pVec = $entry['v'];
                foreach ($qVec as $term => $qWeight) {
                    if (isset($pVec[$term])) {
                        $dot += ($qWeight * $pVec[$term]);
                    }
                }
                if ($dot > 0) {
                    $cosine = $dot / ($qNorm * $pNorm);
                    if ($cosine >= 0.03) {
                        $vectorScores[$pid] = $cosine;
                    }
                }
            }
        }
        arsort($vectorScores, SORT_NUMERIC);

        // 2. Signal B: Lexical + Phrase + Banglish Search via PostModel::searchPostsFast
        $postModel = new \App\Models\PostModel();
        $lexicalPosts = $postModel->searchPostsFast($q, 45, $includeDrafts, $categoryId);
        $lexicalRanks = [];
        $lexicalMap = [];
        $rank = 1;
        foreach ($lexicalPosts as $lp) {
            $pid = (int)$lp['id'];
            $lexicalRanks[$pid] = $rank++;
            $lexicalMap[$pid] = $lp;
        }

        // 3. Signal C: Reciprocal Rank Fusion (RRF) Re-ranking
        $vectorRanks = [];
        $vRank = 1;
        foreach ($vectorScores as $pid => $cos) {
            $vectorRanks[$pid] = $vRank++;
            if ($vRank > 120) break;
        }

        $candidateIds = array_unique(array_merge(array_keys($vectorRanks), array_keys($lexicalRanks)));
        if (empty($candidateIds)) return [];

        $rrfK = 35;
        $fused = [];
        foreach ($candidateIds as $pid) {
            $vScore = isset($vectorRanks[$pid]) ? (1.0 / ($rrfK + $vectorRanks[$pid])) : 0.0;
            $lScore = isset($lexicalRanks[$pid]) ? (1.0 / ($rrfK + $lexicalRanks[$pid])) : 0.0;
            $cos = $vectorScores[$pid] ?? 0.0;

            // Weighted RRF + cosine bonus
            $finalScore = ($vScore * 1.15) + ($lScore * 1.0) + ($cos * 0.03);

            // Determine human-friendly match type
            if (isset($vectorRanks[$pid]) && isset($lexicalRanks[$pid])) {
                $matchType = 'হাইব্রিড (ভেক্টর + কীওয়ার্ড)';
            } elseif (isset($vectorRanks[$pid])) {
                $matchType = 'ভাবার্থ মিল (ভেক্টর)';
            } else {
                $matchType = 'কীওয়ার্ড মিল';
            }

            $fused[$pid] = [
                'score' => $finalScore,
                'cosine' => $cos,
                'match_type' => $matchType
            ];
        }

        uasort($fused, function($a, $b) {
            return $b['score'] <=> $a['score'];
        });

        $topIds = array_slice(array_keys($fused), 0, (int)$limit);
        if (empty($topIds)) return [];

        // Fetch compact metadata (SUBSTRING instead of full LONGTEXT) for topIds in one query
        $placeholders = implode(',', array_map('intval', $topIds));
        $metaStmt = $db->query("
            SELECT p.id, p.category_id, p.title, p.slug, p.excerpt, SUBSTRING(p.content, 1, 1800) as content, p.featured_image,
                   p.post_type, p.views, p.fake_views, p.status, p.created_at, p.seo_keywords,
                   c2.name as main_category,
                   GROUP_CONCAT(DISTINCT c.name ORDER BY c.name SEPARATOR ', ') as secondary_categories,
                   COALESCE(GROUP_CONCAT(DISTINCT a.name SEPARATOR ', '), p.author, 'Admin') as author_name
            FROM posts p
            LEFT JOIN post_categories pc ON p.id = pc.post_id
            LEFT JOIN categories c ON pc.category_id = c.id
            LEFT JOIN categories c2 ON p.category_id = c2.id
            LEFT JOIN post_authors pa ON p.id = pa.post_id
            LEFT JOIN authors a ON pa.author_id = a.id
            WHERE p.id IN ($placeholders)
            GROUP BY p.id
        ");
        $rowsById = [];
        foreach ($metaStmt->fetchAll(\PDO::FETCH_ASSOC) as $r) {
            $rowsById[(int)$r['id']] = $r;
        }

        $maxScore = reset($fused)['score'] ?: 0.0001;
        $results = [];
        $qWords = preg_split('/\s+/u', self::normalizeText($q), -1, PREG_SPLIT_NO_EMPTY);

        foreach ($topIds as $pid) {
            if (!isset($rowsById[$pid])) continue;
            $post = $rowsById[$pid];
            $meta = $fused[$pid];

            // Compute calibrated match percentage (55% - 99%)
            $relRatio = $meta['score'] / $maxScore;
            $matchPct = (int)min(99, max(52, round(52 + ($relRatio * 46))));

            // Extract relevant snippet from content/excerpt
            $plainBody = trim(preg_replace('/\s+/u', ' ', html_entity_decode(strip_tags($post['content'] ?? ''), ENT_QUOTES | ENT_HTML5, 'UTF-8')));
            $snippet = '';
            foreach ($qWords as $qw) {
                $stem = self::stemBengali($qw);
                $pos = mb_stripos($plainBody, $stem, 0, 'UTF-8');
                if ($pos !== false) {
                    $startPos = max(0, $pos - 45);
                    $snippet = ($startPos > 0 ? '...' : '') . mb_substr($plainBody, $startPos, 150, 'UTF-8') . '...';
                    break;
                }
            }
            if ($snippet === '' && !empty($plainBody)) {
                $snippet = mb_substr($plainBody, 0, 140, 'UTF-8') . (mb_strlen($plainBody, 'UTF-8') > 140 ? '...' : '');
            }

            unset($post['content']);
            $post['match_percent'] = $matchPct;
            $post['match_type'] = $meta['match_type'];
            $post['snippet'] = $snippet;
            $results[] = $post;
        }

        Cache::set($cacheKey, $results, 300);
        return $results;
    }

    /**
     * Zero-API Semantic + Category Related Posts using cached post vectors
     */
    public static function getRelatedByPostId($postId, $limit = 5) {
        $postId = (int)$postId;
        if ($postId <= 0) return [];

        $cacheKey = 'vec_related_v1_' . $postId . '_' . (int)$limit;
        $cached = Cache::get($cacheKey);
        if ($cached !== null && is_array($cached)) {
            return $cached;
        }

        try {
            $index = self::getCachedVectorIndex();
            if (!isset($index[$postId]) || $index[$postId]['n'] <= 0) {
                return [];
            }

            $src = $index[$postId];
            $srcVec = $src['v'];
            $srcNorm = $src['n'];
            $srcCats = $src['c'];

            $scores = [];
            foreach ($index as $pid => $entry) {
                if ($pid === $postId || $entry['s'] !== 'published' || $entry['n'] <= 0) continue;

                $dot = 0.0;
                $pVec = $entry['v'];
                foreach ($srcVec as $term => $w) {
                    if (isset($pVec[$term])) {
                        $dot += ($w * $pVec[$term]);
                    }
                }
                if ($dot <= 0) continue;

                $cos = $dot / ($srcNorm * $entry['n']);
                // Subtle bonus if sharing a category
                $sameCatBonus = 0.0;
                foreach ($srcCats as $cid => $_) {
                    if (isset($entry['c'][$cid])) {
                        $sameCatBonus = 0.04;
                        break;
                    }
                }
                $scores[$pid] = $cos + $sameCatBonus;
            }

            if (empty($scores)) return [];
            arsort($scores, SORT_NUMERIC);
            $topIds = array_slice(array_keys($scores), 0, (int)$limit);

            $db = \Config\Database::pdoConnect();
            $in = implode(',', array_map('intval', $topIds));
            $stmt = $db->query("
                SELECT id, category_id, title, slug, excerpt, SUBSTRING(content, 1, 300) AS content,
                       featured_image, post_type, views, fake_views, status, created_at
                FROM posts
                WHERE id IN ($in) AND status = 'published'
            ");
            $byId = [];
            foreach ($stmt->fetchAll(\PDO::FETCH_ASSOC) as $r) {
                $byId[(int)$r['id']] = $r;
            }

            $ordered = [];
            foreach ($topIds as $tid) {
                if (isset($byId[$tid])) {
                    $ordered[] = $byId[$tid];
                }
            }

            Cache::set($cacheKey, $ordered, 3600);
            return $ordered;
        } catch (\Throwable $e) {
            return [];
        }
    }
}
