<?php
namespace App\Helpers;

class ScriptureIndex {
    public static function getIndex($forceRefresh = false) {
        $cacheKey = 'scripture_ref_index_v3';
        if (!$forceRefresh) {
            $cached = Cache::get($cacheKey);
            if ($cached !== null && is_array($cached)) {
                return $cached;
            }
        }

        $db = \Config\Database::pdoConnect();
        $stmt = $db->query("
            SELECT id, title, slug, content, views
            FROM posts
            WHERE status = 'published'
            ORDER BY views DESC, id DESC
        ");

        $quranMap = [];
        $hadithMap = [];
        $hadithBookCounts = [];

        $hadithPatterns = [
            'সহীহ বুখারী'       => '/(?:সহীহ|সহিহ)?\s*(?:আল-?)?(?:বুখারী|বুখারি|বুখারী\s*শরীফ)[^()।\n]{0,45}?(?:হাদীস|হাদিস)\s*(?:নং|নম্বর|[:ঃ])?\s*[:ঃ]?\s*([০-৯0-9]{1,5}(?:\s*[-–,\/]\s*[০-৯0-9]{1,5})?)/iu',
            'সহীহ মুসলিম'       => '/(?:সহীহ|সহিহ)?\s*(?:আল-?)?(?:মুসলিম|মুসলিম\s*শরীফ)[^()।\n]{0,45}?(?:হাদীস|হাদিস)\s*(?:নং|নম্বর|[:ঃ])?\s*[:ঃ]?\s*([০-৯0-9]{1,5}(?:\s*[-–,\/]\s*[০-৯0-9]{1,5})?)/iu',
            'সুনান আবু দাউদ'    => '/(?:সুনান|সুনানে)?\s*(?:আবু|আবূ)\s*(?:দাউদ|দাঊদ)[^()।\n]{0,45}?(?:হাদীস|হাদিস)\s*(?:নং|নম্বর|[:ঃ])?\s*[:ঃ]?\s*([০-৯0-9]{1,5}(?:\s*[-–,\/]\s*[০-৯0-9]{1,5})?)/iu',
            'জামে তিরমিযী'      => '/(?:জামে|জামি‘|জামি\'|সুনান)?\s*(?:আত-?)?(?:তিরমিযী|তিরমিজি)[^()।\n]{0,45}?(?:হাদীস|হাদিস)\s*(?:নং|নম্বর|[:ঃ])?\s*[:ঃ]?\s*([০-৯0-9]{1,5}(?:\s*[-–,\/]\s*[০-৯0-9]{1,5})?)/iu',
            'সুনান নাসাঈ'       => '/(?:সুনান|সুনানে)?\s*(?:আন-?)?(?:নাসাঈ|নাসায়ী|নাসাই)(?:\s*আল-?কুবরা)?[^()।\n]{0,45}?(?:হাদীস|হাদিস)\s*(?:নং|নম্বর|[:ঃ])?\s*[:ঃ]?\s*([০-৯0-9]{1,5}(?:\s*[-–,\/]\s*[০-৯0-9]{1,5})?)/iu',
            'সুনান ইবনে মাজাহ'  => '/(?:সুনান|সুনানে)?\s*(?:ইবনে|ইবন|ইবনু)\s*মাজাহ[^()।\n]{0,45}?(?:হাদীস|হাদিস)\s*(?:নং|নম্বর|[:ঃ])?\s*[:ঃ]?\s*([০-৯0-9]{1,5}(?:\s*[-–,\/]\s*[০-৯0-9]{1,5})?)/iu',
            'মুসনাদে আহমাদ'    => '/মুসনাদ(?:ে)?\s*(?:আহমাদ|আহমদ)[^()।\n]{0,45}?(?:হাদীস|হাদিস)\s*(?:নং|নম্বর|[:ঃ])?\s*[:ঃ]?\s*([০-৯0-9]{1,5}(?:\s*[-–,\/]\s*[০-৯0-9]{1,5})?)/iu',
            'মুয়াত্তা মালিক'    => '/(?:মুয়াত্তা|মুওয়াত্তা)\s*(?:মালিক|ইমাম\s*মালিক)?[^()।\n]{0,45}?(?:হাদীস|হাদিস)\s*(?:নং|নম্বর|[:ঃ])?\s*[:ঃ]?\s*([০-৯0-9]{1,5}(?:\s*[-–,\/]\s*[০-৯0-9]{1,5})?)/iu',
            'মিশকাতুল মাসাবীহ'  => '/মিশকাত(?:ুল\s*মাসাবীহ)?[^()।\n]{0,45}?(?:হাদীস|হাদিস)\s*(?:নং|নম্বর|[:ঃ])?\s*[:ঃ]?\s*([০-৯0-9]{1,5}(?:\s*[-–,\/]\s*[০-৯0-9]{1,5})?)/iu',
        ];

        while ($post = $stmt->fetch(\PDO::FETCH_ASSOC)) {
            $plain = html_entity_decode(strip_tags((string)($post['content'] ?? '')), ENT_QUOTES | ENT_HTML5, 'UTF-8');
            if ($plain === '') continue;

            $postEntry = [
                'id'    => (int)$post['id'],
                'title' => $post['title'],
                'slug'  => $post['slug'],
                'views' => (int)$post['views'],
            ];

            // 1. Extract Quran references like "সূরা আল-বাকারা ২:৩০"
            if (preg_match_all('/(?:সূরা|সুরা)\s+([\p{Bengali}\-‘\'’ ]{2,40}?)\s*[,:\-–]?\s*([০-৯0-9]{1,3}\s*[:ঃ]\s*[০-৯0-9]{1,3}(?:\s*[-–]\s*[০-৯0-9]{1,3})?)/u', $plain, $qMatches, PREG_SET_ORDER)) {
                $seenInPost = [];
                foreach ($qMatches as $m) {
                    $surahName = trim(preg_replace('/\s+/u', ' ', $m[1]));
                    $ayahPart  = str_replace([' ', 'ঃ'], ['', ':'], trim($m[2]));
                    if (mb_strlen($surahName, 'UTF-8') < 2) continue;

                    $key = 'সূরা ' . $surahName . ' ' . $ayahPart;
                    if (isset($seenInPost[$key])) continue;
                    $seenInPost[$key] = true;

                    if (!isset($quranMap[$key])) {
                        $quranMap[$key] = [
                            'ref'   => $key,
                            'surah' => 'সূরা ' . $surahName,
                            'ayah'  => $ayahPart,
                            'posts' => []
                        ];
                    }
                    $quranMap[$key]['posts'][] = $postEntry;
                }
            }

            // 2. Extract numbered Hadith citations (e.g., "সহীহ বুখারী, হাদিস: ৫০৯০")
            $seenHadithInPost = [];
            foreach ($hadithPatterns as $bookName => $pattern) {
                if (preg_match_all($pattern, $plain, $hMatches, PREG_SET_ORDER)) {
                    foreach ($hMatches as $hm) {
                        $num = trim(preg_replace('/\s+/u', '', $hm[1]));
                        if ($num === '') continue;

                        $hKey = $bookName . ' #' . $num;
                        if (isset($seenHadithInPost[$hKey])) continue;
                        $seenHadithInPost[$hKey] = true;

                        $hadithBookCounts[$bookName] = ($hadithBookCounts[$bookName] ?? 0) + 1;

                        if (!isset($hadithMap[$hKey])) {
                            $hadithMap[$hKey] = [
                                'ref'    => $bookName . ', হাদিস: ' . $num,
                                'book'   => $bookName,
                                'number' => $num,
                                'posts'  => []
                            ];
                        }
                        $hadithMap[$hKey]['posts'][] = $postEntry;
                    }
                }
            }
        }

        uasort($quranMap, function($a, $b) {
            $cmp = count($b['posts']) <=> count($a['posts']);
            return $cmp !== 0 ? $cmp : strcmp($a['ref'], $b['ref']);
        });

        uasort($hadithMap, function($a, $b) {
            $cmp = count($b['posts']) <=> count($a['posts']);
            return $cmp !== 0 ? $cmp : strcmp($a['ref'], $b['ref']);
        });

        arsort($hadithBookCounts);

        $result = [
            'quran' => array_values($quranMap),
            'hadith' => array_values($hadithMap),
            'hadith_books' => $hadithBookCounts,
            'stats' => [
                'quran_refs' => count($quranMap),
                'hadith_refs' => count($hadithMap),
                'hadith_collections' => count($hadithBookCounts),
            ],
            'generated_at' => date('Y-m-d H:i:s')
        ];

        Cache::set($cacheKey, $result, 3600);
        return $result;
    }
}
