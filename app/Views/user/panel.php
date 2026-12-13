<?php
$u = $data['user'] ?? [];
$isPreview = !empty($data['is_admin_preview']);
$qState = $data['quran_state'] ?? ['bookmarks' => [], 'notes' => [], 'hifz' => [], 'last_read' => null];
$qBookmarks = $qState['bookmarks'] ?? [];
$qNotes = $qState['notes'] ?? [];
$qHifz = $qState['hifz'] ?? [];
$qLastRead = $qState['last_read'] ?? null;
$hBookmarks = $data['hadith_bookmarks'] ?? [];
$postBookmarks = $data['post_bookmarks'] ?? [];
$postHighlights = $data['post_highlights'] ?? [];
$postBookmarkCount = count($postBookmarks);
$postHighlightCount = count($postHighlights);
$notifications = $data['notifications'] ?? [];
$notifUnread = (int)($data['notification_unread'] ?? 0);
$qaCount = (int)($data['qa_bookmark_count'] ?? 0);
$myQuestions = $data['my_questions'] ?? [];
$bookmarkedQuestions = $data['bookmarked_questions'] ?? [];
$questionCategories = $data['question_categories'] ?? [];
$activeTab = $data['active_tab'] ?? 'overview';
$authorRequest = $data['author_request'] ?? null;
$isAuthor = !empty($data['is_author']);
$authorSlug = (string)($data['author_slug'] ?? '');
$authorPublicUrl = $authorSlug !== '' ? URLROOT . '/author/' . rawurlencode($authorSlug) : '';
$authorMsg = (string)($_SESSION['author_request_msg'] ?? '');
if ($authorMsg !== '') { unset($_SESSION['author_request_msg']); $activeTab = 'author'; }
$authorPostMsg = (string)($_SESSION['author_post_msg'] ?? '');
if ($authorPostMsg !== '') {
    unset($_SESSION['author_post_msg']);
    $postMsgTab = (string)($_SESSION['author_post_msg_tab'] ?? 'my_posts');
    unset($_SESSION['author_post_msg_tab']);
    $activeTab = $postMsgTab === 'author' ? 'author' : 'my_posts';
}
$authorEdit = $data['author_edit_post'] ?? null;
if (!empty($authorEdit)) { $activeTab = 'author'; }
$authorCategories = $data['author_categories'] ?? [];
$authorMyPosts = $data['author_my_posts'] ?? [];

$activityTimeline    = $data['activity_timeline'] ?? [];
$readStreak          = (int)($data['read_streak'] ?? 0);
$activeToday         = !empty($data['active_today']);
$quranHifzCount      = (int)($data['quran_hifz_count'] ?? 0);
$quranTotalAyahs     = (int)($data['quran_total_ayahs'] ?? 6236);
$quranProgressPct    = (float)($data['quran_progress_pct'] ?? 0);
$quranTouched        = (int)($data['quran_touched'] ?? 0);
$recentPosts         = $data['recent_posts'] ?? [];
$profileCompleteness = (int)($data['profile_completeness'] ?? 0);
$profileMissing      = $data['profile_missing'] ?? [];
$prayer              = $data['prayer'] ?? null;
$community           = $data['community'] ?? ['settings' => ['enabled' => true, 'read_enabled' => true], 'messages' => [], 'count' => 0, 'active_now' => 0, 'users' => 0];
$cSettings           = $community['settings'] ?? ['enabled' => true, 'read_enabled' => true];
$cMessages           = $community['messages'] ?? [];
$cCount              = (int)($community['count'] ?? 0);
$cActiveNow          = (int)($community['active_now'] ?? 0);
$cUsers              = (int)($community['users'] ?? 0);

$ibadat      = $data['ibadat'] ?? [];
$ibToday     = (string)($ibadat['today'] ?? date('Y-m-d'));
$ibTodayLbl  = (string)($ibadat['today_label'] ?? $ibToday);
$ibPrayers   = $ibadat['prayers'] ?? ['fajr'=>0,'dhuhr'=>0,'asr'=>0,'maghrib'=>0,'isha'=>0];
$ibFast      = (string)($ibadat['fast'] ?? '');
$ibDhikr     = $ibadat['dhikr'] ?? ['by_phrase'=>[], 'total'=>0];
$ibReports   = $ibadat['reports'] ?? ['weekly'=>[], 'monthly'=>[], 'yearly'=>[]];
$ibStartedOn = (string)($ibadat['started_on'] ?? '');
$ibTrackingOn = (bool)($ibadat['tracking_enabled'] ?? true);
$qPlan       = $data['quran_plan'] ?? [];
$qPlanProg   = $data['quran_plan_progress'] ?? [];
$duas        = $data['duas'] ?? [];
$duaPresets  = $data['dua_presets'] ?? [];
$panelSet    = $data['panel_settings'] ?? [];
$myComments  = $data['my_comments'] ?? [];
$surahAyahs  = $data['surah_ayahs'] ?? [];
$surahNames  = $data['surah_names'] ?? [];
$ibHijri     = $ibadat['hijri'] ?? ['label'=>'', 'month_name'=>'', 'month_ar'=>'', 'day_bn'=>'', 'year_bn'=>''];
$ibCalendar  = $ibadat['calendar'] ?? ['cells'=>[], 'month_name'=>'', 'month_ar'=>'', 'year_bn'=>'', 'prev'=>[], 'next'=>[], 'days'=>30];
$ibWeekdays  = $ibadat['weekday_labels'] ?? ['শনি','রবি','সোম','মঙ্গল','বুধ','বৃহস্পতি','শুক্র'];
$ibPrayerNames = $ibadat['names']['prayers'] ?? ['fajr'=>'ফজর','dhuhr'=>'যোহর','asr'=>'আসর','maghrib'=>'মাগরিব','isha'=>'এশা'];
$ibDhikrNames  = $ibadat['names']['dhikr'] ?? ['subhanallah'=>'সুবহানাল্লাহ'];
$ibDoneToday = 0;
foreach ($ibPrayerNames as $k => $v) { if (!empty($ibPrayers[$k])) $ibDoneToday++; }
$ibView = trim((string)($_GET['view'] ?? ''));
if (!in_array($ibView, ['namaz', 'roja', 'zikir', 'report'], true)) $ibView = 'namaz';

$panelTitleMap = [
    'overview'         => 'ড্যাশবোর্ড',
    'quran-bookmarks'  => 'কুরআন বুকমার্ক',
    'quran-notes'      => 'আয়াত নোট',
    'quran-hifz'       => 'হিফয অগ্রগতি',
    'hadith-bookmarks' => 'সংরক্ষিত হাদিস',
    'saved-posts'      => 'সংরক্ষিত নিবন্ধ',
    'highlights'       => 'চিহ্নিত অংশ',
    'notifications'    => 'বিজ্ঞপ্তি',
    'community'        => 'কমিউনিটি বার্তা',
    'ibadat'           => 'ইবাদত',
    'qa'               => 'প্রশ্নোত্তর',
    'profile'          => 'প্রোফাইল',
    'author'           => 'লেখক প্যানেল',
    'my_posts'         => 'আমার লেখা',
    'quran-plan'       => 'পড়ার পরিকল্পনা',
    'duas'             => 'দুআর সংগ্রহ',
    'settings'         => 'সেটিংস',
    'my-comments'      => 'আমার মন্তব্য',
    'public_profile'   => 'পাবলিক প্রোফাইল',
    'quran-reader'     => 'কুরআন পড়ুন',
    'hadith-reader'    => 'হাদিস পড়ুন',
];
$panelTitle = $panelTitleMap[$activeTab] ?? 'ইউজার প্যানেল';
$panelIconMap = [
    'overview'         => 'fa-gauge-high',
    'quran-bookmarks'  => 'fa-star',
    'quran-notes'      => 'fa-sticky-note',
    'quran-hifz'       => 'fa-brain',
    'hadith-bookmarks' => 'fa-bookmark',
    'saved-posts'      => 'fa-bookmark',
    'highlights'       => 'fa-highlighter',
    'notifications'    => 'fa-bell',
    'community'        => 'fa-comments',
    'ibadat'           => 'fa-hands-praying',
    'qa'               => 'fa-circle-question',
    'profile'          => 'fa-user-edit',
    'author'           => 'fa-pen-nib',
    'my_posts'         => 'fa-file-lines',
    'quran-plan'       => 'fa-bullseye',
    'duas'             => 'fa-hands-praying',
    'settings'         => 'fa-gear',
    'my-comments'      => 'fa-comment-dots',
    'public_profile'   => 'fa-id-card-clip',
    'quran-reader'     => 'fa-quran',
    'hadith-reader'    => 'fa-book',
];
$panelIcon = $panelIconMap[$activeTab] ?? 'fa-gauge-high';
$panelSub = 'স্বাগতম, ' . ($u['name'] ?? 'ব্যবহারকারী') . ' — আপনার সব কার্যক্রম এক জায়গায়।';
require_once APPROOT . '/Views/user/inc/layout_head.php';
?>

<style>
    .up-wrap { min-height: 85vh; background: #f8fafc; padding: 28px 18px 60px; color: #0f172a; font-family: 'Hind Siliguri', sans-serif; }
    .up-wrap-inner { width: 100%; max-width: none; margin: 0 auto; }
    .user-panel-layout { display: flex; gap: 22px; align-items: flex-start; }
    .user-panel-sidebar { width: 275px; flex-shrink: 0; background: #ffffff; border: 1px solid #e2e8f0; border-radius: 16px; padding: 18px; position: sticky; top: 90px; box-shadow: 0 1px 3px rgba(15, 23, 42, 0.06); }
    .user-panel-main { flex: 1; min-width: 0; }
    .up-nav-btn { width: 100%; display: flex; align-items: center; justify-content: space-between; gap: 10px; padding: 10px 12px; margin-bottom: 6px; border-radius: 10px; border: 1px solid transparent; background: transparent; color: #334155; font-family: 'Hind Siliguri', sans-serif; font-size: 0.92rem; font-weight: 700; cursor: pointer; text-align: left; text-decoration: none; box-sizing: border-box; transition: background 0.2s, color 0.2s, border-color 0.2s; }
    .up-nav-btn:hover { background: #f1f5f9; color: #0f172a; }
    .up-nav-btn.active { background: #ecfdf5; border-color: #10b981; color: #065f46; font-weight: 800; }
    .up-badge { background: #e2e8f0; border: 1px solid #cbd5e1; color: #475569; padding: 1px 8px; border-radius: 12px; font-size: 0.76rem; font-weight: 800; white-space: nowrap; }
    .up-badge-pending { background: #fef3c7; border-color: #fcd34d; color: #92400e; }
    .up-section { display: none; }
    .up-section.active { display: block; }
    .up-card { background: #ffffff; border: 1px solid #e2e8f0; border-radius: 16px; padding: 22px; max-width: none; box-shadow: 0 1px 3px rgba(15, 23, 42, 0.06); transition: box-shadow 0.2s, transform 0.2s; overflow-wrap: anywhere; }
    .up-card:hover { box-shadow: 0 8px 20px rgba(15, 23, 42, 0.08); }
    .up-card-ok { background: #ecfdf5; border-color: #10b981; }
    .up-card-pending { background: #fffbeb; border-color: #f59e0b; }
    .up-card-rejected { background: #fef2f2; border-color: #ef4444; }
    .up-alert { padding: 11px 16px; border-radius: 10px; margin-bottom: 16px; font-weight: 600; }
    .up-alert-ok { background: #ecfdf5; border: 1px solid #10b981; color: #065f46; }
    .up-alert-warn { background: #fffbeb; border: 1px solid #f59e0b; color: #92400e; }
    .up-alert-error { background: #fef2f2; border: 1px solid #ef4444; color: #991b1b; }
    .up-btn-primary { display: inline-block; background: #10b981; color: #ffffff; border: none; padding: 11px 22px; border-radius: 9px; font-weight: 800; font-size: 0.92rem; cursor: pointer; text-decoration: none; font-family: 'Hind Siliguri', sans-serif; }
    .up-btn-primary:hover { background: #059669; color: #ffffff; }
    .up-btn-ghost { display: inline-block; background: #ecfdf5; border: 1px solid #10b981; color: #065f46; padding: 10px 18px; border-radius: 9px; font-weight: 700; font-size: 0.9rem; text-decoration: none; }
    .up-field-label { font-size: 0.85rem; color: #334155; display: block; margin-bottom: 5px; font-weight: 700; }
    /* ---------- Profile form ---------- */
    .up-prof-sec { border: 1px solid #e2e8f0; border-radius: 12px; padding: 16px; margin-bottom: 14px; background: #f8fafc; }
    .up-prof-sec-title { margin: 0 0 12px; font-size: 0.96rem; font-weight: 800; color: #0f172a; display: flex; align-items: center; gap: 8px; }
    .up-prof-sec-title i { color: #10b981; }
    .up-prof-grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 12px; align-items: start; }
    .up-prof-full { grid-column: 1 / -1; }
    .up-prof-label { display: block; font-size: 0.85rem; font-weight: 700; color: #334155; margin-bottom: 5px; }
    .up-prof-label .opt { color: #94a3b8; font-weight: 600; font-size: 0.76rem; margin-left: 4px; }
    .up-prof-label .req { color: #dc2626; }
    .up-prof-input, .up-prof-area { width: 100%; padding: 9px 12px; border-radius: 9px; border: 1px solid #cbd5e1; background: #ffffff; color: #0f172a; font-family: 'Hind Siliguri', sans-serif; font-size: 0.92rem; box-sizing: border-box; }
    .up-prof-input:focus, .up-prof-area:focus { outline: none; border-color: #10b981; box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.15); }
    .up-prof-area { resize: vertical; min-height: 96px; line-height: 1.75; }
    .up-prof-help { display: block; margin-top: 4px; font-size: 0.76rem; color: #64748b; }
    .up-file-input { padding: 7px 10px; font-size: 0.84rem; cursor: pointer; }
    .up-file-input::file-selector-button { font-family: 'Hind Siliguri', sans-serif; font-weight: 700; font-size: 0.82rem; background: #ecfdf5; color: #065f46; border: 1px solid #10b981; border-radius: 7px; padding: 5px 10px; margin-right: 10px; cursor: pointer; }
    .up-prof-icon-wrap { position: relative; }
    .up-prof-icon-wrap > i { position: absolute; left: 11px; top: 50%; transform: translateY(-50%); color: #94a3b8; font-size: 0.9rem; pointer-events: none; }
    .up-prof-icon-wrap .up-prof-input { padding-left: 34px; }
    .up-prof-count { float: right; font-size: 0.74rem; color: #94a3b8; font-weight: 600; }
    .up-prof-pass-wrap { position: relative; }
    .up-prof-pass-wrap .up-prof-input { padding-right: 42px; }
    .up-prof-pass-toggle { position: absolute; right: 6px; top: 50%; transform: translateY(-50%); border: none; background: #f1f5f9; color: #475569; width: 30px; height: 30px; border-radius: 7px; cursor: pointer; display: inline-flex; align-items: center; justify-content: center; }
    .up-prof-pass-toggle:hover { background: #e2e8f0; color: #0f172a; }
    @media (max-width: 820px) {
        .up-prof-grid { grid-template-columns: minmax(0, 1fr); }
        .up-prof-sec { padding: 14px; }
    }
    .up-textarea { width: 100%; padding: 10px 12px; border-radius: 9px; border: 1px solid #cbd5e1; background: #ffffff; color: #0f172a; font-family: 'Hind Siliguri', sans-serif; font-size: 0.92rem; box-sizing: border-box; resize: vertical; }
    .up-textarea:focus { outline: none; border-color: #10b981; box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.15); }
    /* ---------- Author public link card ---------- */
    .up-link-card { background: #ffffff; border: 1px solid #d1fae5; border-radius: 14px; padding: 18px; margin: 0 0 18px; }
    .up-link-title { margin: 0 0 6px; font-size: 1.02rem; font-weight: 800; color: #065f46; display: flex; align-items: center; gap: 8px; }
    .up-link-sub { margin: 0 0 14px; font-size: 0.86rem; color: #64748b; line-height: 1.7; }
    .up-link-row { display: flex; gap: 8px; flex-wrap: wrap; align-items: center; }
    .up-link-input { flex: 1; min-width: 220px; padding: 10px 12px; border-radius: 9px; border: 1px solid #cbd5e1; background: #f8fafc; color: #0f172a; font-size: 0.9rem; font-family: 'Hind Siliguri', sans-serif; box-sizing: border-box; }
    .up-link-btn { display: inline-flex; align-items: center; gap: 7px; padding: 10px 16px; border-radius: 9px; border: none; font-weight: 800; font-size: 0.88rem; cursor: pointer; text-decoration: none; font-family: 'Hind Siliguri', sans-serif; }
    .up-link-btn-primary { background: #10b981; color: #ffffff; }
    .up-link-btn-primary:hover { background: #059669; }
    .up-link-btn-ghost { background: #f1f5f9; color: #0f172a; border: 1px solid #e2e8f0; }
    .up-link-btn-ghost:hover { background: #e2e8f0; }
    .up-link-slug-form { margin-top: 16px; padding-top: 14px; border-top: 1px dashed #d1fae5; }
    .up-link-prefix { display: flex; align-items: center; gap: 0; flex-wrap: wrap; }
    .up-link-prefix-text { padding: 10px 12px; background: #f1f5f9; border: 1px solid #cbd5e1; border-right: none; border-radius: 9px 0 0 9px; color: #475569; font-size: 0.86rem; white-space: nowrap; }
    .up-link-prefix .up-link-input { border-radius: 0 9px 9px 0; min-width: 160px; }
    html.up-dark .up-link-card { background: #131f33 !important; border-color: #1f4d3f !important; }
    html.up-dark .up-link-title { color: #6ee7b7 !important; }
    html.up-dark .up-link-sub { color: #a7b7cb !important; }
    html.up-dark .up-link-input { background: #0f1a2b !important; border-color: #2b3d57 !important; color: #e8f0fa !important; }
    html.up-dark .up-link-prefix-text { background: #1a2740 !important; border-color: #2b3d57 !important; color: #c6d3e4 !important; }
    html.up-dark .up-link-btn-ghost { background: #1a2740 !important; color: #c6d3e4 !important; border-color: #2b3d57 !important; }
    html.up-dark .up-link-slug-form { border-top-color: #24344d !important; }
    /* ---------- Author writing experience (inside user panel) ---------- */
    #up-sec-author .up-card.up-card-ok { max-width: none; }
    .up-author-write-wrap { display: block; margin-top: 6px; }
    .up-aw-head { display: flex; align-items: center; justify-content: space-between; gap: 12px; flex-wrap: wrap; margin-bottom: 6px; }
    .up-aw-title { margin: 0; font-size: 1.15rem; font-weight: 800; color: #0f172a; display: flex; align-items: center; gap: 8px; }
    .up-aw-notice { background: #ecfdf5; border: 1px solid #a7f3d0; color: #065f46; border-radius: 10px; padding: 10px 14px; font-size: 0.86rem; font-weight: 600; line-height: 1.7; margin: 0 0 16px; }
    .up-aw-grid { display: grid; grid-template-columns: minmax(0, 2.6fr) minmax(260px, 340px); gap: 16px; align-items: start; }
    .up-aw-panel { background: #ffffff; border: 1px solid #e2e8f0; border-radius: 12px; padding: 16px; box-shadow: 0 1px 3px rgba(15, 23, 42, 0.04); }
    .up-aw-group { margin-bottom: 14px; }
    .up-aw-group:last-child { margin-bottom: 0; }
    .up-aw-label { display: block; font-size: 0.85rem; color: #334155; font-weight: 700; margin-bottom: 6px; }
    .up-aw-label .req { color: #dc2626; }
    .up-aw-input, .up-aw-select, .up-aw-textarea { width: 100%; padding: 10px 12px; border-radius: 9px; border: 1px solid #cbd5e1; background: #ffffff; color: #0f172a; font-family: 'Hind Siliguri', sans-serif; font-size: 0.92rem; box-sizing: border-box; }
    .up-aw-input:focus, .up-aw-select:focus, .up-aw-textarea:focus { outline: none; border-color: #10b981; box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.15); }
    .up-aw-textarea { resize: vertical; }
    .up-aw-help { display: block; margin-top: 5px; font-size: 0.78rem; color: #64748b; }
    .up-aw-actions { display: flex; align-items: center; gap: 12px; flex-wrap: wrap; margin-top: 16px; }
    .up-aw-cancel { color: #475569; font-size: 0.86rem; font-weight: 700; text-decoration: none; }
    .up-aw-cancel:hover { color: #0f172a; text-decoration: underline; }
    .up-author-write-wrap .ql-toolbar.ql-snow,
    .up-author-write-wrap .ql-container.ql-snow { border-color: #cbd5e1; }
    .up-author-write-wrap .ql-toolbar.ql-snow { background: #f8fafc; border-radius: 9px 9px 0 0; }
    .up-author-write-wrap .ql-container.ql-snow { background: #ffffff; border-radius: 0 0 9px 9px; }
    .up-author-write-wrap .ql-editor { min-height: 260px; color: #0f172a; font-family: 'Hind Siliguri', sans-serif; font-size: 0.95rem; line-height: 1.85; }
    .up-author-write-wrap .ql-editor.ql-blank::before { color: #94a3b8; font-style: normal; }
    .up-author-write-wrap .ql-snow .ql-stroke { stroke: #475569; }
    .up-author-write-wrap .ql-snow .ql-fill { fill: #475569; }
    .up-author-write-wrap .ql-snow .ql-picker { color: #475569; }
    .up-author-write-wrap .ql-snow .ql-picker-options { background: #ffffff; border-color: #cbd5e1; }
    .up-ap-card { background: #ffffff; border: 1px solid #e2e8f0; border-radius: 14px; padding: 18px; margin-top: 18px; box-shadow: 0 1px 3px rgba(15, 23, 42, 0.06); }
    .up-ap-head { display: flex; align-items: center; justify-content: space-between; gap: 10px; flex-wrap: wrap; margin-bottom: 14px; }
    .up-ap-strip { display: grid; grid-template-columns: repeat(5, minmax(0, 1fr)); gap: 10px; margin-bottom: 16px; }
    .up-ap-stat { background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 11px; padding: 10px 12px; text-align: center; }
    .up-ap-stat-num { display: block; font-size: 1.2rem; font-weight: 800; color: #0f172a; line-height: 1.3; }
    .up-ap-stat-label { display: block; font-size: 0.76rem; font-weight: 700; color: #64748b; }
    .up-ap-table-wrap { overflow-x: auto; }
    .up-ap-table { width: 100%; border-collapse: collapse; font-size: 0.88rem; }
    .up-ap-table th { text-align: left; padding: 9px 10px; color: #64748b; font-size: 0.78rem; font-weight: 800; border-bottom: 1px solid #e2e8f0; white-space: nowrap; }
    .up-ap-table td { padding: 10px; border-bottom: 1px solid #f1f5f9; color: #334155; vertical-align: middle; }
    .up-ap-table tr:last-child td { border-bottom: none; }
    .up-ap-post-title { color: #0f172a; font-weight: 700; text-decoration: none; display: block; max-width: 420px; overflow-wrap: anywhere; }
    .up-ap-post-title:hover { color: #0f766e; }
    .up-ap-status { display: inline-block; padding: 2px 10px; border-radius: 999px; font-size: 0.74rem; font-weight: 800; white-space: nowrap; }
    .up-ap-status-draft { background: #f1f5f9; border: 1px solid #94a3b8; color: #334155; }
    .up-ap-status-pending { background: #fffbeb; border: 1px solid #f59e0b; color: #92400e; }
    .up-ap-status-published { background: #ecfdf5; border: 1px solid #10b981; color: #065f46; }
    .up-ap-status-rejected { background: #fef2f2; border: 1px solid #ef4444; color: #991b1b; }
    .up-ap-actions { display: flex; align-items: center; gap: 8px; flex-wrap: wrap; }
    .up-ap-link { font-size: 0.82rem; font-weight: 700; color: #065f46; text-decoration: none; background: #ecfdf5; border: 1px solid #a7f3d0; border-radius: 8px; padding: 5px 10px; }
    .up-ap-link:hover { background: #d1fae5; color: #065f46; }
    .up-ap-del { font-family: 'Hind Siliguri', sans-serif; font-size: 0.82rem; font-weight: 700; color: #b91c1c; background: #fef2f2; border: 1px solid #fecaca; border-radius: 8px; padding: 5px 10px; cursor: pointer; }
    .up-ap-del:hover { background: #fee2e2; color: #991b1b; }
    .up-ap-empty { text-align: center; color: #64748b; font-size: 0.9rem; padding: 26px 14px; background: #f8fafc; border: 1px dashed #cbd5e1; border-radius: 12px; }
    /* ---------- Responsive ---------- */
    @media (max-width: 1100px) {
        .up-aw-grid { grid-template-columns: minmax(0, 1fr); }
    }
    @media (max-width: 900px) {
        .up-wrap { padding: 18px 12px 48px; }
        .user-panel-layout { flex-direction: column; gap: 14px; }
        .user-panel-sidebar {
            width: 100%;
            box-sizing: border-box;
            position: static;
            z-index: auto;
            display: flex;
            flex-direction: row;
            flex-wrap: nowrap;
            align-items: center;
            gap: 8px;
            padding: 10px 12px;
            border-radius: 12px;
            overflow-x: auto;
            overflow-y: hidden;
            white-space: nowrap;
            -webkit-overflow-scrolling: touch;
            scrollbar-width: none;
            -ms-overflow-style: none;
        }
        .user-panel-sidebar::-webkit-scrollbar { display: none; height: 0; }
        .user-panel-sidebar .up-side-user { display: none !important; }
        .user-panel-sidebar .up-side-actions { display: none !important; }
        .user-panel-sidebar .up-nav-btn { width: auto; flex: 0 0 auto; margin-bottom: 0; padding: 8px 14px; border-radius: 999px; border: 1px solid #e2e8f0; background: #ffffff; font-size: 0.88rem; }
        .user-panel-sidebar .up-nav-btn.active { border-color: #10b981; background: #ecfdf5; }
        .user-panel-main { width: 100%; }
        .up-nav-group { display: flex; align-items: center; gap: 6px; margin-bottom: 0; flex: 0 0 auto; }
        .up-nav-parent { width: auto; padding: 8px 14px; border-radius: 999px; border: 1px solid #e2e8f0; background: #fff; font-size: 0.88rem; }
        .up-nav-right .up-badge { display: none; }
        .up-nav-caret { display: none; }
        .up-nav-sub { display: flex !important; gap: 6px; padding: 0; margin: 0; border-left: none; }
        .up-nav-sub-btn { width: auto; padding: 7px 13px; margin-bottom: 0; border-radius: 999px; border: 1px solid #e2e8f0; background: #fff; font-size: 0.84rem; }
        .up-aw-grid { grid-template-columns: minmax(0, 1fr); }
        .up-ap-strip { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        .up-section table, .up-ap-table { display: block; overflow-x: auto; white-space: nowrap; }
        .up-card, .up-aw-panel { padding: 16px; }
        .up-ap-table { min-width: 560px; }
    }
    @media (max-width: 640px) {
        .up-wrap { font-size: 0.95rem; }
        #up-sec-overview > div:first-child { grid-template-columns: repeat(2, minmax(0, 1fr)) !important; }
        .up-ap-strip { grid-template-columns: repeat(2, minmax(0, 1fr)); }
    }
    @media (max-width: 420px) {
        #up-sec-overview > div:first-child { grid-template-columns: minmax(0, 1fr) !important; }
        .up-wrap { padding: 14px 10px 42px; }
        .up-card, .up-aw-panel, .up-ap-card { padding: 14px; }
    }

    /* ---------- Theme toggle bar ---------- */
    .up-mode-bar { display: flex; align-items: center; justify-content: flex-end; gap: 10px; margin-bottom: 14px; flex-wrap: wrap; }
    .up-mode-toggle {
        display: inline-flex; align-items: center; gap: 9px;
        padding: 8px 16px; border-radius: 999px;
        border: 1px solid #e2e8f0; background: #ffffff; color: #334155;
        font-family: 'Hind Siliguri', sans-serif; font-size: 0.86rem; font-weight: 800;
        cursor: pointer; transition: background 0.2s, border-color 0.2s, color 0.2s, box-shadow 0.2s;
        box-shadow: 0 1px 3px rgba(15, 23, 42, 0.06);
    }
    .up-mode-toggle:hover { border-color: #10b981; color: #065f46; box-shadow: 0 4px 12px rgba(16, 185, 129, 0.16); }
    .up-mode-toggle i { font-size: 0.95rem; color: #10b981; }
    .up-mode-track { position: relative; width: 38px; height: 20px; border-radius: 999px; background: #cbd5e1; flex-shrink: 0; transition: background 0.25s; }
    .up-mode-knob { position: absolute; top: 2px; left: 2px; width: 16px; height: 16px; border-radius: 50%; background: #ffffff; box-shadow: 0 1px 3px rgba(15, 23, 42, 0.3); transition: transform 0.25s; }
    html.up-dark .up-mode-toggle { background: #131f33; border-color: #24344d; color: #dbe6f3; }
    html.up-dark .up-mode-toggle:hover { border-color: #10b981; color: #6ee7b7; }
    html.up-dark .up-mode-track { background: #10b981; }
    html.up-dark .up-mode-knob { transform: translateX(18px); }

    /* ---------- Dark mode ---------- */
    html.up-dark, html.up-dark body { background: #0b1220 !important; background-color: #0b1220 !important; color: #dbe6f3 !important; }
    html.up-dark .up-wrap { background: #0b1220 !important; color: #dbe6f3 !important; }
    /* Surfaces declared with inline styles */
    html.up-dark [style*="background: #ffffff"],
    html.up-dark [style*="background:#ffffff"],
    html.up-dark [style*="background: white"] { background: #131f33 !important; }
    html.up-dark [style*="background: #f8fafc"],
    html.up-dark [style*="background:#f8fafc"] { background: #0f1a2b !important; }
    html.up-dark [style*="background: #f1f5f9"] { background: #1a2740 !important; }
    html.up-dark [style*="background: #ecfdf5"] { background: rgba(16, 185, 129, 0.14) !important; }
    html.up-dark [style*="background: #eff6ff"] { background: rgba(59, 130, 246, 0.16) !important; }
    html.up-dark [style*="background: #fffbeb"] { background: rgba(245, 158, 11, 0.16) !important; }
    html.up-dark [style*="background: #fef2f2"] { background: rgba(239, 68, 68, 0.16) !important; }
    html.up-dark [style*="border: 1px solid #e2e8f0"] { border-color: #24344d !important; }
    html.up-dark [style*="border: 1px solid #cbd5e1"] { border-color: #2b3d57 !important; }
    html.up-dark [style*="border: 1px solid #f1f5f9"] { border-color: #1e2b42 !important; }
    html.up-dark [style*="border-bottom: 1px solid #e2e8f0"] { border-bottom-color: #24344d !important; }
    html.up-dark [style*="border-top: 1px solid #e2e8f0"] { border-top-color: #24344d !important; }
    /* Text declared with inline styles */
    html.up-dark [style*="color: #0f172a"] { color: #e8f0fa !important; }
    html.up-dark [style*="color:#0f172a"] { color: #e8f0fa !important; }
    html.up-dark [style*="color: #334155"] { color: #c6d3e4 !important; }
    html.up-dark [style*="color: #475569"] { color: #a7b7cb !important; }
    html.up-dark [style*="color: #64748b"] { color: #93a5bb !important; }
    html.up-dark [style*="color: #94a3b8"] { color: #8496ad !important; }
    html.up-dark [style*="color: #065f46"] { color: #6ee7b7 !important; }
    html.up-dark [style*="color: #0f766e"] { color: #5eead4 !important; }
    html.up-dark [style*="color: #059669"] { color: #34d399 !important; }
    html.up-dark [style*="color: #92400e"] { color: #fcd34d !important; }
    html.up-dark [style*="color: #b45309"] { color: #fbbf24 !important; }
    html.up-dark [style*="color: #991b1b"] { color: #fca5a5 !important; }
    html.up-dark [style*="color: #1d4ed8"] { color: #93c5fd !important; }
    html.up-dark [style*="color: #be185d"] { color: #f9a8d4 !important; }
    /* Class-based components */
    html.up-dark .user-panel-sidebar { background: #131f33 !important; border-color: #24344d !important; box-shadow: none !important; }
    html.up-dark .up-nav-btn { color: #b8c7da !important; }
    html.up-dark .up-nav-btn:hover { background: #1a2740 !important; color: #e8f0fa !important; }
    html.up-dark .up-nav-btn.active { background: rgba(16, 185, 129, 0.16) !important; border-color: #10b981 !important; color: #6ee7b7 !important; }
    html.up-dark .up-badge { background: #1a2740 !important; border-color: #2b3d57 !important; color: #c6d3e4 !important; }
    html.up-dark .up-badge-pending { background: rgba(245, 158, 11, 0.18) !important; border-color: #b45309 !important; color: #fcd34d !important; }
    html.up-dark .up-card,
    html.up-dark .up-aw-panel,
    html.up-dark .up-ap-card,
    html.up-dark .up-prof-sec { background: #131f33 !important; border-color: #24344d !important; box-shadow: none !important; }
    html.up-dark .up-card:hover { box-shadow: 0 8px 20px rgba(0, 0, 0, 0.35) !important; }
    html.up-dark .up-card-ok { background: rgba(16, 185, 129, 0.12) !important; border-color: #10b981 !important; }
    html.up-dark .up-card-pending { background: rgba(245, 158, 11, 0.12) !important; border-color: #f59e0b !important; }
    html.up-dark .up-card-rejected { background: rgba(239, 68, 68, 0.12) !important; border-color: #ef4444 !important; }
    html.up-dark .up-alert-ok { background: rgba(16, 185, 129, 0.14) !important; border-color: #10b981 !important; color: #6ee7b7 !important; }
    html.up-dark .up-alert-warn { background: rgba(245, 158, 11, 0.14) !important; border-color: #f59e0b !important; color: #fcd34d !important; }
    html.up-dark .up-alert-error { background: rgba(239, 68, 68, 0.14) !important; border-color: #ef4444 !important; color: #fca5a5 !important; }
    html.up-dark .up-prof-sec-title,
    html.up-dark .up-aw-title { color: #e8f0fa !important; }
    html.up-dark .up-prof-label,
    html.up-dark .up-aw-label,
    html.up-dark .up-field-label,
    html.up-dark .up-aw-help,
    html.up-dark .up-prof-help { color: #a7b7cb !important; }
    html.up-dark .up-prof-input,
    html.up-dark .up-prof-area,
    html.up-dark .up-aw-input,
    html.up-dark .up-aw-select,
    html.up-dark .up-aw-textarea,
    html.up-dark .up-textarea { background: #0f1a2b !important; border-color: #2b3d57 !important; color: #e8f0fa !important; }
    html.up-dark .up-prof-input::placeholder,
    html.up-dark .up-aw-input::placeholder,
    html.up-dark .up-aw-textarea::placeholder,
    html.up-dark .up-prof-area::placeholder { color: #64748b !important; }
    html.up-dark select.up-prof-input,
    html.up-dark input[type="date"].up-prof-input { color-scheme: dark; }
    html.up-dark select.up-prof-input option { background: #0f1a2b; color: #e8f0fa; }
    html.up-dark .up-prof-pass-toggle { background: #1a2740 !important; color: #c6d3e4 !important; }
    html.up-dark .up-prof-pass-toggle:hover { background: #24344d !important; color: #e8f0fa !important; }
    html.up-dark .up-aw-notice { background: rgba(16, 185, 129, 0.14) !important; border-color: rgba(16, 185, 129, 0.45) !important; color: #6ee7b7 !important; }
    html.up-dark .up-ap-stat { background: #0f1a2b !important; border-color: #24344d !important; }
    html.up-dark .up-ap-stat-num { color: #e8f0fa !important; }
    html.up-dark .up-ap-stat-label { color: #93a5bb !important; }
    html.up-dark .up-ap-table th { color: #93a5bb !important; border-bottom-color: #24344d !important; }
    html.up-dark .up-ap-table td { color: #c6d3e4 !important; border-bottom-color: #1e2b42 !important; }
    html.up-dark .up-ap-post-title { color: #e8f0fa !important; }
    html.up-dark .up-ap-post-title:hover { color: #5eead4 !important; }
    html.up-dark .up-ap-empty { background: #0f1a2b !important; border-color: #2b3d57 !important; color: #93a5bb !important; }
    html.up-dark .up-ap-link { background: rgba(16, 185, 129, 0.16) !important; border-color: rgba(16, 185, 129, 0.5) !important; color: #6ee7b7 !important; }
    html.up-dark .up-ap-del { background: rgba(239, 68, 68, 0.16) !important; border-color: rgba(239, 68, 68, 0.45) !important; color: #fca5a5 !important; }
    html.up-dark .up-ap-status-draft { background: #1a2740 !important; border-color: #475569 !important; color: #cbd5e1 !important; }
    html.up-dark .up-ap-status-pending { background: rgba(245, 158, 11, 0.16) !important; border-color: #b45309 !important; color: #fcd34d !important; }
    html.up-dark .up-ap-status-published { background: rgba(16, 185, 129, 0.16) !important; border-color: #10b981 !important; color: #6ee7b7 !important; }
    html.up-dark .up-ap-status-rejected { background: rgba(239, 68, 68, 0.16) !important; border-color: #ef4444 !important; color: #fca5a5 !important; }
    html.up-dark .up-section table th { color: #93a5bb !important; }
    /* Author part editor */
    html.up-dark .aup-part-card { background: #131f33 !important; border-color: #24344d !important; }
    html.up-dark .aup-part-editor { background: #0f1a2b !important; color: #e8f0fa !important; }
    html.up-dark .aup-part-editor .ql-editor { color: #e8f0fa !important; }
    html.up-dark .aup-part-editor .ql-snow .ql-picker-options { background: #131f33 !important; border-color: #24344d !important; }
    html.up-dark .aup-part-tools button { background: #1a2740 !important; color: #c6d3e4 !important; border-color: #2b3d57 !important; }
    /* Quill editor */
    html.up-dark .up-author-write-wrap .ql-toolbar.ql-snow { background: #0f1a2b !important; border-color: #24344d !important; }
    html.up-dark .up-author-write-wrap .ql-container.ql-snow { background: #0f1a2b !important; border-color: #24344d !important; }
    html.up-dark .up-author-write-wrap .ql-editor { color: #e8f0fa !important; }
    html.up-dark .up-author-write-wrap .ql-snow .ql-stroke { stroke: #c6d3e4 !important; }
    html.up-dark .up-author-write-wrap .ql-snow .ql-fill { fill: #c6d3e4 !important; }
    html.up-dark .up-author-write-wrap .ql-snow .ql-picker { color: #c6d3e4 !important; }
    html.up-dark .up-author-write-wrap .ql-snow .ql-picker-options { background: #131f33 !important; border-color: #24344d !important; }
    /* ---------- Public footer/header accents inside panel pages ---------- */
    html.up-dark .top-menu-bar { box-shadow: 0 2px 10px rgba(0, 0, 0, 0.4); }

    /* ================= Admin-style shell ================= */
    .up-wrap { padding: 24px 18px 60px !important; background: #f8fafc; }
    .up-wrap-inner { max-width: none; }
    .user-panel-layout { display: flex; gap: 18px; align-items: flex-start; }
    .user-panel-sidebar {
        width: 262px; flex: 0 0 262px; position: sticky; top: calc(var(--up-head-h, 24px) + 14px);
        background: #ffffff; border: 1px solid #e2e8f0; border-radius: 12px;
        padding: 12px 8px 16px; margin: 0; max-height: calc(100vh - var(--up-head-h, 24px) - 28px);
        overflow-y: auto; overflow-x: hidden; box-shadow: 0 1px 3px rgba(15, 23, 42, 0.05);
        scrollbar-width: thin;
    }
    .user-panel-main { flex: 1; min-width: 0; padding: 0; }
    .up-pagehead { display: flex; align-items: flex-end; justify-content: space-between; gap: 16px; flex-wrap: wrap; border-bottom: 1px solid #e2e8f0; padding-bottom: 14px; margin-bottom: 18px; }
    .up-pagehead-title { margin: 0; font-size: 1.4rem; font-weight: 800; color: #0f172a; display: flex; align-items: center; gap: 10px; line-height: 1.35; }
    .up-pagehead-title i { color: #10b981; font-size: 1rem; }
    .up-pagehead-sub { margin: 5px 0 0; font-size: 0.84rem; color: #64748b; }
    .up-pagehead-actions { display: flex; align-items: center; gap: 10px; flex-wrap: wrap; }
    .up-pagehead-site { display: inline-flex; align-items: center; gap: 7px; padding: 9px 16px; border-radius: 10px; border: 1px solid #e2e8f0; background: #ffffff; color: #334155; font-weight: 700; font-size: 0.86rem; text-decoration: none; transition: 0.2s; }
    .up-pagehead-site:hover { border-color: #10b981; color: #065f46; background: #ecfdf5; }
    /* Compact admin-style menu */
    .up-side-user { background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 9px; padding: 8px 10px; margin: 0 4px 8px; }
    .up-nav-label { font-size: 0.64rem; text-transform: uppercase; letter-spacing: 0.08em; color: #94a3b8; font-weight: 700; padding: 8px 10px 3px; margin: 0; }
    .up-nav-btn {
        min-height: 30px; height: 30px; padding: 0 10px; margin: 0 0 1px;
        border-radius: 6px; border: 1px solid transparent; background: transparent;
        font-size: 0.87rem; font-weight: 600; letter-spacing: -0.01em; line-height: 1.2;
        color: #1e293b;
    }
    .up-nav-btn > span:first-child { display: flex; align-items: center; gap: 8px; min-width: 0; }
    .up-nav-btn > span:first-child i { width: 18px; margin-right: 0 !important; font-size: 0.94rem; text-align: center; flex-shrink: 0; }
    .up-nav-btn:hover { background: #f8fafc; color: #0f172a; }
    .up-nav-btn.active { background: #f0f4f9; border-color: transparent; color: #0f172a; font-weight: 700; box-shadow: none; }
    .up-badge { font-size: 0.7rem; padding: 0 7px; line-height: 18px; }
    .up-nav-sub-btn .up-badge { font-size: 0.68rem; padding: 0 6px; line-height: 17px; }
    .up-side-actions { margin: 10px 4px 0; padding-top: 10px; gap: 0; }
    .up-side-actions .up-nav-btn { justify-content: flex-start; }
    .up-side-actions .up-nav-btn > span { display: flex; align-items: center; gap: 8px; min-width: 0; }
    html.up-dark .up-pagehead { border-color: #24344d; }
    html.up-dark .up-pagehead-title { color: #e8f0fa; }
    html.up-dark .up-pagehead-sub { color: #93a4bb; }
    html.up-dark .up-pagehead-site { background: #131f33; border-color: #24344d; color: #c6d3e4; }
    html.up-dark .up-pagehead-site:hover { background: #1a2740; border-color: #10b981; color: #6ee7b7; }
    html.up-dark .up-nav-label { color: #64748b; }
    html.up-dark .up-side-user { background: #0f1a2b; border-color: #24344d; }
    html.up-dark .up-nav-btn { color: #c6d3e4; }
    html.up-dark .up-nav-btn:hover { background: #1a2740; color: #e8f0fa; }
    html.up-dark .up-nav-btn.active { background: #1a2740; color: #ffffff; }
    @media (max-width: 900px) {
        .user-panel-sidebar {
            width: 100%; flex: 0 0 auto; position: static; max-height: none;
            display: flex; flex-direction: row; flex-wrap: nowrap; align-items: center;
            gap: 6px; padding: 8px 10px; border-radius: 10px;
            overflow-x: auto; overflow-y: hidden; white-space: nowrap;
            -webkit-overflow-scrolling: touch; scrollbar-width: none;
        }
        .user-panel-sidebar::-webkit-scrollbar { display: none; }
        .user-panel-sidebar .up-side-user,
        .user-panel-sidebar .up-side-actions,
        .user-panel-sidebar .up-nav-label { display: none !important; }
        .user-panel-sidebar .up-nav-btn { width: auto; flex: 0 0 auto; height: auto; min-height: 32px; padding: 6px 12px; border-radius: 999px; border-color: #e2e8f0; background: #ffffff; }
        .user-panel-sidebar .up-nav-btn.active { border-color: #10b981; background: #ecfdf5; }
        .user-panel-main { width: 100%; }
        .up-nav-group { display: flex; align-items: center; gap: 6px; margin-bottom: 0; flex: 0 0 auto; }
        .up-nav-parent { width: auto; padding: 8px 14px; border-radius: 999px; border: 1px solid #e2e8f0; background: #fff; font-size: 0.88rem; }
        .up-nav-right .up-badge { display: none; }
        .up-nav-caret { display: none; }
        .up-nav-sub { display: flex !important; gap: 6px; padding: 0; margin: 0; border-left: none; }
        .up-nav-sub-btn { width: auto; padding: 7px 13px; margin-bottom: 0; border-radius: 999px; border: 1px solid #e2e8f0; background: #fff; font-size: 0.84rem; }
        .up-pagehead { margin-bottom: 16px; padding-bottom: 12px; }
        .up-pagehead-title { font-size: 1.15rem; }
    }

    /* ---------- Article bookmarks & highlights ---------- */
    .up-art-card { background: #ffffff; border: 1px solid #e2e8f0; border-radius: 16px; padding: 22px; }
    .up-art-title { margin: 0 0 16px; font-size: 1.2rem; font-weight: 800; display: flex; align-items: center; gap: 8px; }
    .up-art-row {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 12px;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        padding: 12px 14px;
        margin-bottom: 10px;
    }
    .up-art-row-main { min-width: 0; flex: 1; }
    .up-art-link { color: #0f766e; font-weight: 800; text-decoration: none; font-size: 0.96rem; display: block; overflow-wrap: anywhere; }
    .up-art-link:hover { text-decoration: underline; }
    .up-art-excerpt { margin-top: 5px; font-size: 0.86rem; color: #475569; line-height: 1.6; }
    .up-art-meta { margin-top: 6px; font-size: 0.76rem; color: #64748b; display: flex; align-items: center; gap: 5px; }
    .up-art-quote {
        margin: 8px 0 0;
        padding: 9px 12px;
        border-left: 3px solid #a78bfa;
        background: #faf5ff;
        border-radius: 8px;
        color: #334155;
        font-size: 0.9rem;
        line-height: 1.7;
        overflow-wrap: anywhere;
    }
    .up-art-del {
        background: #fef2f2;
        border: 1px solid #fecaca;
        color: #b91c1c;
        border-radius: 6px;
        padding: 4px 10px;
        cursor: pointer;
        font-size: 0.78rem;
        font-family: 'Hind Siliguri', sans-serif;
        white-space: nowrap;
    }
    html.up-dark .up-art-card { background: #16233a !important; border-color: #24344d !important; }
    html.up-dark .up-art-row { background: #1a2740 !important; border-color: #2b3d57 !important; }
    html.up-dark .up-art-link { color: #6ee7b7 !important; }
    html.up-dark .up-art-excerpt,
    html.up-dark .up-art-quote { color: #c6d3e4 !important; }
    html.up-dark .up-art-quote { background: #1f2b45 !important; border-left-color: #8b5cf6 !important; }

    @media (max-width: 560px) {
        .up-art-card { padding: 16px; border-radius: 12px; }
        .up-art-title { font-size: 1.05rem; }
        .up-art-row { flex-direction: column; align-items: stretch; gap: 8px; }
        .up-art-row form { align-self: flex-end; }
    }

    /* ── Notifications (bell + dropdown + cards) ── */
    .up-notif-wrap { position: relative; display: inline-flex; }
    .up-notif-btn {
        position: relative; display: inline-flex; align-items: center; justify-content: center;
        width: 38px; height: 38px; border-radius: 50%; border: 1px solid #e2e8f0; background: #ffffff;
        color: #334155; cursor: pointer; transition: 0.2s; font-size: 1rem;
    }
    .up-notif-btn:hover { background: #f1f5f9; border-color: #cbd5e1; }
    .up-notif-btn.has-unread { color: #b45309; border-color: #fcd34d; background: #fffbeb; }
    .up-notif-badge {
        position: absolute; top: -4px; right: -4px; min-width: 18px; height: 18px; padding: 0 4px;
        border-radius: 9px; background: #ef4444; color: #fff; font-size: 0.68rem; font-weight: 800;
        display: inline-flex; align-items: center; justify-content: center; line-height: 1; border: 2px solid #fff;
    }
    .up-notif-panel {
        display: none; position: absolute; top: 48px; right: 0; width: 340px; max-width: calc(100vw - 32px);
        background: #ffffff; border: 1px solid #e2e8f0; border-radius: 14px; box-shadow: 0 18px 45px rgba(15,23,42,0.16);
        z-index: 60; overflow: hidden;
    }
    .up-notif-panel.open { display: block; }
    .up-notif-head {
        display: flex; align-items: center; justify-content: space-between; gap: 10px;
        padding: 12px 14px; border-bottom: 1px solid #e2e8f0; background: #f8fafc; font-size: 0.9rem; color: #0f172a;
    }
    .up-notif-all { font-size: 0.8rem; font-weight: 700; color: #0f766e; text-decoration: none; }
    .up-notif-all:hover { text-decoration: underline; }
    .up-notif-list { max-height: 360px; overflow-y: auto; }
    .up-notif-item {
        display: flex; gap: 10px; padding: 11px 14px; border-bottom: 1px solid #f1f5f9;
        text-decoration: none; color: inherit; transition: background 0.15s;
    }
    .up-notif-item:last-child { border-bottom: none; }
    .up-notif-item:hover { background: #f8fafc; }
    .up-notif-item.unread { background: #fffbeb; }
    .up-notif-ic {
        flex-shrink: 0; width: 30px; height: 30px; border-radius: 50%; background: #ecfdf5;
        color: #059669; display: inline-flex; align-items: center; justify-content: center; font-size: 0.82rem;
    }
    .up-notif-body { display: flex; flex-direction: column; gap: 2px; min-width: 0; }
    .up-notif-title { font-size: 0.86rem; font-weight: 800; color: #0f172a; }
    .up-notif-msg {
        font-size: 0.8rem; color: #475569; display: -webkit-box; -webkit-line-clamp: 2;
        -webkit-box-orient: vertical; overflow: hidden;
    }
    .up-notif-time { font-size: 0.72rem; color: #94a3b8; }
    .up-notif-empty { padding: 26px 14px; text-align: center; color: #64748b; font-size: 0.88rem; }

    .up-notif-cards { display: flex; flex-direction: column; gap: 12px; }
    .up-notif-card {
        display: flex; gap: 14px; align-items: flex-start; background: #ffffff; border: 1px solid #e2e8f0;
        border-radius: 14px; padding: 16px 18px;
    }
    .up-notif-card.unread { border-left: 4px solid #f59e0b; background: #fffdf5; }
    .up-notif-card-ic {
        flex-shrink: 0; width: 38px; height: 38px; border-radius: 50%; background: #ecfdf5; color: #059669;
        display: inline-flex; align-items: center; justify-content: center; font-size: 1rem;
    }
    .up-notif-card-body { flex: 1; min-width: 0; }
    .up-notif-card-title { font-size: 0.98rem; font-weight: 800; color: #0f172a; }
    .up-notif-card-msg { font-size: 0.88rem; color: #475569; margin-top: 4px; line-height: 1.6; }
    .up-notif-card-meta {
        display: flex; align-items: center; gap: 14px; flex-wrap: wrap; margin-top: 8px;
        font-size: 0.78rem; color: #94a3b8;
    }
    .up-notif-card-link { color: #0f766e; font-weight: 800; text-decoration: none; }
    .up-notif-card-link:hover { text-decoration: underline; }
    .up-notif-card-del {
        flex-shrink: 0; background: transparent; border: none; color: #cbd5e1; cursor: pointer;
        font-size: 0.9rem; padding: 6px; border-radius: 8px; transition: 0.2s;
    }
    .up-notif-card-del:hover { color: #ef4444; background: #fef2f2; }

    html.up-dark .up-notif-btn { background: #1a2740; border-color: #2b3d57; color: #c6d3e4; }
    html.up-dark .up-notif-btn.has-unread { background: #3b2f14; border-color: #a16207; color: #fcd34d; }
    html.up-dark .up-notif-badge { border-color: #0f172a; }
    html.up-dark .up-notif-panel { background: #16233a; border-color: #24344d; }
    html.up-dark .up-notif-head { background: #1a2740; border-color: #24344d; color: #e2e8f0; }
    html.up-dark .up-notif-item { border-color: #22304a; }
    html.up-dark .up-notif-item:hover { background: #1a2740; }
    html.up-dark .up-notif-item.unread { background: #2b2410; }
    html.up-dark .up-notif-title { color: #e2e8f0; }
    html.up-dark .up-notif-msg { color: #a9b8cc; }
    html.up-dark .up-notif-card { background: #16233a; border-color: #24344d; }
    html.up-dark .up-notif-card.unread { background: #221f10; border-left-color: #f59e0b; }
    html.up-dark .up-notif-card-title { color: #e2e8f0; }
    html.up-dark .up-notif-card-msg { color: #a9b8cc; }

    @media (max-width: 560px) {
        .up-notif-panel { right: auto; left: 0; width: calc(100vw - 44px); }
        .up-notif-card { flex-wrap: wrap; }
    }

</style>
<style>
    /* ---- Dashboard overview: new widgets ---- */
    .up-ov-grid { display: grid; grid-template-columns: minmax(0, 1fr) 340px; gap: 18px; align-items: start; }
    .up-ov-main { min-width: 0; }
    .up-ov-side { position: sticky; top: 90px; display: flex; flex-direction: column; gap: 16px; }
    .up-ov-side .up-ov-card { margin-bottom: 0; }

    .up-ov-stats { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 12px; margin-bottom: 20px; }
    .up-ov-stat { display: flex; flex-direction: column; gap: 6px; background: #ffffff; border: 1px solid #e2e8f0; border-radius: 14px; padding: 14px 16px; text-decoration: none; transition: box-shadow .2s, transform .2s, border-color .2s; }
    .up-ov-stat:hover { box-shadow: 0 8px 20px rgba(15, 23, 42, 0.08); transform: translateY(-2px); border-color: #cbd5e1; }
    .up-ov-stat-label { font-size: 0.8rem; font-weight: 700; color: #475569; display: flex; align-items: center; gap: 6px; }
    .up-ov-stat-value { font-size: 1.5rem; font-weight: 800; line-height: 1.1; }

    .up-ov-strip { display: flex; flex-wrap: wrap; gap: 14px; margin-bottom: 18px; }
    .up-ov-strip-item { display: flex; align-items: center; gap: 12px; background: #ffffff; border: 1px solid #e2e8f0; border-radius: 14px; padding: 14px 16px; flex: 0 1 auto; }
    .up-ov-strip-grow { flex: 1 1 300px; }
    .up-ov-strip-ico { width: 40px; height: 40px; border-radius: 12px; display: flex; align-items: center; justify-content: center; background: #fff7ed; color: #ea580c; font-size: 1.05rem; flex-shrink: 0; }
    .up-ov-strip-title { font-size: 0.92rem; font-weight: 800; color: #0f172a; }
    .up-ov-strip-sub { font-size: 0.78rem; color: #64748b; margin-top: 2px; }
    .up-ov-bar { height: 8px; border-radius: 99px; background: #e2e8f0; overflow: hidden; margin: 8px 0 0; }
    .up-ov-bar > span { display: block; height: 100%; border-radius: 99px; background: linear-gradient(90deg, #10b981, #059669); min-width: 4px; }

    .up-ov-alert { display: flex; align-items: center; gap: 10px; background: #fef2f2; border: 1px solid #fecaca; color: #b91c1c; border-radius: 12px; padding: 12px 16px; margin-bottom: 18px; text-decoration: none; font-weight: 700; font-size: 0.9rem; }
    .up-ov-alert i:last-child { margin-left: auto; }

    .up-ov-card { background: #ffffff; border: 1px solid #e2e8f0; border-radius: 16px; padding: 18px; margin-bottom: 18px; }
    .up-ov-h { margin: 0 0 12px; font-size: 1.02rem; font-weight: 800; color: #0f172a; display: flex; align-items: center; gap: 8px; }
    .up-ov-h i { color: #059669; }
    .up-ov-empty { color: #64748b; font-size: 0.86rem; margin: 0; }
    .up-ov-sub { margin: -6px 0 10px; font-size: 0.78rem; color: #94a3b8; font-weight: 600; }
    .up-ov-more { display: inline-flex; align-items: center; gap: 6px; margin-top: 10px; font-size: 0.84rem; font-weight: 800; color: #0f766e; text-decoration: none; }

    .up-tl { list-style: none; margin: 0; padding: 0; position: relative; }
    .up-tl li { display: flex; gap: 12px; padding: 0 0 14px; position: relative; }
    .up-tl li:last-child { padding-bottom: 0; }
    .up-tl li:not(:last-child)::before { content: ''; position: absolute; left: 15px; top: 34px; bottom: 2px; width: 2px; background: #e2e8f0; }
    .up-tl-dot { width: 32px; height: 32px; border-radius: 50%; display: flex; align-items: center; justify-content: center; color: #ffffff; font-size: 0.78rem; flex-shrink: 0; box-shadow: 0 0 0 3px #ffffff; }
    .up-tl-body { display: flex; flex-direction: column; gap: 2px; text-decoration: none; min-width: 0; }
    .up-tl-text { font-size: 0.88rem; font-weight: 700; color: #0f172a; overflow-wrap: anywhere; }
    .up-tl-time { font-size: 0.74rem; color: #94a3b8; }

    .up-ov-posts { display: flex; flex-direction: column; gap: 8px; }
    .up-ov-post { display: flex; justify-content: space-between; align-items: center; gap: 10px; background: #f8fafc; border: 1px solid #eef2f7; border-radius: 10px; padding: 10px 12px; text-decoration: none; }
    .up-ov-post:hover { border-color: #cbd5e1; background: #f1f5f9; }
    .up-ov-post-t { font-size: 0.87rem; font-weight: 700; color: #0f172a; overflow-wrap: anywhere; }
    .up-ov-post-d { font-size: 0.72rem; color: #94a3b8; white-space: nowrap; }

    .up-quick { display: grid; grid-template-columns: 1fr 1fr; gap: 8px; }
    .up-quick a { display: flex; align-items: center; gap: 7px; background: #f8fafc; border: 1px solid #eef2f7; border-radius: 10px; padding: 9px 10px; font-size: 0.82rem; font-weight: 700; color: #0f172a; text-decoration: none; }
    .up-quick a:hover { background: #ecfdf5; border-color: #a7f3d0; color: #047857; }
    .up-quick i { color: #059669; }

    .up-pc-row { display: flex; align-items: center; gap: 12px; }
    .up-pc-row .up-ov-bar { flex: 1; margin: 0; }
    .up-pc-pct { font-size: 1.1rem; font-weight: 800; color: #0f766e; }

    /* Live Bangladesh clock */
    .up-clock-card { background: #ffffff; border: 1px solid #e2e8f0; border-radius: 16px; padding: 16px 18px; box-shadow: 0 1px 3px rgba(15, 23, 42, 0.06); }
    .up-clock-top { display: flex; align-items: center; justify-content: space-between; gap: 8px; font-size: 0.76rem; font-weight: 700; color: #475569; }
    .up-clock-place i { color: #059669; }
    .up-clock-tz { color: #94a3b8; font-weight: 600; }
    .up-clock-time { font-size: 2.35rem; font-weight: 800; letter-spacing: 0.02em; color: #0f172a; font-variant-numeric: tabular-nums; line-height: 1.15; margin: 6px 0 2px; }
    .up-clock-bottom { display: flex; align-items: center; justify-content: space-between; gap: 8px; font-size: 0.8rem; color: #64748b; font-weight: 600; }
    .up-clock-period { background: #ecfdf5; color: #047857; border: 1px solid #a7f3d0; border-radius: 99px; padding: 2px 9px; font-size: 0.72rem; font-weight: 800; }
    html.up-dark .up-clock-card { background: #111c2e !important; border-color: #1e2b40 !important; }
    html.up-dark .up-clock-time { color: #e2e8f0 !important; }
    html.up-dark .up-clock-top { color: #93a4bb !important; }
    html.up-dark .up-clock-tz, html.up-dark .up-clock-bottom { color: #7f92ab !important; }
    html.up-dark .up-clock-period { background: rgba(16, 185, 129, 0.14) !important; border-color: rgba(16, 185, 129, 0.4) !important; color: #6ee7b7 !important; }
    @media (max-width: 760px) { .up-clock-time { font-size: 1.9rem; } }

    /* Prayer times widget */
    .up-prayer-card { background: linear-gradient(160deg, #065f46 0%, #047857 55%, #0f766e 100%); border-radius: 18px; padding: 18px; color: #ecfdf5; box-shadow: 0 12px 28px rgba(4, 120, 87, 0.22); }
    .up-prayer-head { display: flex; align-items: flex-start; justify-content: space-between; gap: 10px; margin-bottom: 12px; }
    .up-prayer-title { font-size: 1.02rem; font-weight: 800; display: flex; align-items: center; gap: 8px; }
    .up-prayer-sub { font-size: 0.76rem; color: rgba(236, 253, 245, 0.78); margin-top: 3px; }
    .up-prayer-live { display: inline-flex; align-items: center; gap: 5px; background: rgba(255, 255, 255, 0.16); border: 1px solid rgba(255, 255, 255, 0.22); padding: 3px 9px; border-radius: 99px; font-size: 0.7rem; font-weight: 800; white-space: nowrap; }
    .up-prayer-dot { width: 6px; height: 6px; border-radius: 50%; background: #34d399; box-shadow: 0 0 0 0 rgba(52, 211, 153, 0.7); animation: upPulse 1.8s infinite; }
    @keyframes upPulse { 0% { box-shadow: 0 0 0 0 rgba(52,211,153,.7); } 70% { box-shadow: 0 0 0 7px rgba(52,211,153,0); } 100% { box-shadow: 0 0 0 0 rgba(52,211,153,0); } }
    .up-prayer-next { background: rgba(255, 255, 255, 0.14); border: 1px solid rgba(255, 255, 255, 0.18); border-radius: 12px; padding: 10px 12px; margin-bottom: 12px; display: flex; flex-wrap: wrap; align-items: center; gap: 6px 10px; }
    .up-prayer-next-label { font-size: 0.7rem; letter-spacing: 0.04em; color: rgba(236, 253, 245, 0.72); font-weight: 700; }
    .up-prayer-next-name { font-size: 0.98rem; font-weight: 800; }
    .up-prayer-next-count { margin-left: auto; font-size: 0.82rem; font-weight: 800; color: #fde68a; font-variant-numeric: tabular-nums; }
    .up-prayer-list { list-style: none; margin: 0; padding: 0; }
    .up-prayer-list li { display: flex; justify-content: space-between; align-items: center; gap: 10px; padding: 7px 4px; border-bottom: 1px solid rgba(255, 255, 255, 0.1); font-size: 0.88rem; }
    .up-prayer-list li:last-child { border-bottom: none; }
    .up-prayer-name { display: flex; align-items: center; gap: 8px; font-weight: 700; color: rgba(236, 253, 245, 0.92); }
    .up-prayer-name i { width: 14px; text-align: center; opacity: 0.85; font-size: 0.8rem; }
    .up-prayer-time { font-weight: 800; font-variant-numeric: tabular-nums; }
    .up-prayer-list li.is-next { background: rgba(253, 230, 138, 0.18); border-radius: 9px; border-bottom-color: transparent; padding-left: 8px; padding-right: 8px; }
    .up-prayer-list li.is-next .up-prayer-time { color: #fde68a; }
    .up-prayer-list li.is-past { opacity: 0.55; }
    .up-prayer-special .up-prayer-name { color: #fde68a; }
    .up-prayer-foot { display: flex; align-items: center; justify-content: space-between; gap: 10px; margin-top: 10px; padding-top: 10px; border-top: 1px solid rgba(255, 255, 255, 0.14); font-size: 0.74rem; color: rgba(236, 253, 245, 0.8); }
    .up-prayer-foot button { background: rgba(255, 255, 255, 0.16); border: 1px solid rgba(255, 255, 255, 0.22); color: #ffffff; width: 28px; height: 28px; border-radius: 8px; cursor: pointer; }
    .up-prayer-foot button:hover { background: rgba(255, 255, 255, 0.28); }
    .up-prayer-foot button.is-busy i { animation: upSpin 1s linear infinite; }
.up-prayer-aux { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 6px; margin-top: 10px; padding-top: 10px; border-top: 1px dashed rgba(255, 255, 255, 0.2); }
.up-prayer-aux-item { display: flex; flex-direction: column; align-items: center; gap: 2px; padding: 6px 3px; border-radius: 9px; background: rgba(255, 255, 255, 0.09); text-align: center; }
.up-prayer-aux-lbl { font-size: 0.62rem; font-weight: 700; color: rgba(236, 253, 245, 0.78); display: flex; align-items: center; gap: 3px; white-space: nowrap; }
.up-prayer-aux-lbl i { font-size: 0.6rem; color: #fde68a; }
.up-prayer-aux-time { font-size: 0.72rem; font-weight: 800; color: #ffffff; letter-spacing: 0.2px; }
    @keyframes upSpin { to { transform: rotate(360deg); } }

    /* Dark mode */
    html.up-dark .up-ov-stat, html.up-dark .up-ov-strip-item, html.up-dark .up-ov-card { background: #111c2e !important; border-color: #1e2b40 !important; }
    html.up-dark .up-ov-stat-label, html.up-dark .up-ov-strip-sub, html.up-dark .up-ov-empty, html.up-dark .up-tl-time { color: #93a4bb !important; }
    html.up-dark .up-ov-strip-title, html.up-dark .up-ov-h, html.up-dark .up-tl-text, html.up-dark .up-ov-post-t, html.up-dark .up-quick a { color: #e2e8f0 !important; }
    html.up-dark .up-ov-bar { background: #1e2b40 !important; }
    html.up-dark .up-ov-post, html.up-dark .up-quick a { background: #0d1726 !important; border-color: #1e2b40 !important; }
    html.up-dark .up-ov-post:hover, html.up-dark .up-quick a:hover { background: #132135 !important; border-color: #2b3c56 !important; }
    html.up-dark .up-tl li:not(:last-child)::before { background: #1e2b40; }
    html.up-dark .up-tl-dot { box-shadow: 0 0 0 3px #111c2e; }
    html.up-dark .up-ov-alert { background: rgba(239, 68, 68, 0.12) !important; border-color: rgba(239, 68, 68, 0.4) !important; color: #fca5a5 !important; }
    html.up-dark .up-pc-pct { color: #34d399; }

    @media (max-width: 1180px) {
        .up-ov-grid { grid-template-columns: minmax(0, 1fr); }
        .up-ov-side { position: static; }
    }
    @media (max-width: 760px) {
        .up-quick { grid-template-columns: 1fr; }
        .up-ov-stats { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        .up-ov-stat { padding: 12px; }
        .up-ov-stat-value { font-size: 1.3rem; }
    }


    /* ---------------- ইবাদত ---------------- */
    .up-ib-head { display: flex; align-items: flex-start; justify-content: space-between; gap: 14px; flex-wrap: wrap; background: #fff; border: 1px solid #e2e8f0; border-radius: 16px; padding: 18px 20px; margin-bottom: 14px; }
    .up-ib-title { margin: 0 0 4px; font-size: 1.18rem; font-weight: 800; color: #6d28d9; display: flex; align-items: center; gap: 8px; }
    .up-ib-sub { margin: 0; font-size: 0.82rem; color: #64748b; }
    .up-ib-summary { display: flex; gap: 8px; flex-wrap: wrap; }
    .up-ib-chip { display: inline-flex; align-items: center; gap: 6px; background: #f5f3ff; border: 1px solid #ddd6fe; color: #5b21b6; border-radius: 999px; padding: 5px 11px; font-size: 0.76rem; font-weight: 600; }
    .up-ib-chip strong { font-weight: 800; }
    .up-ib-chip.ok { background: #dcfce7; border-color: #bbf7d0; color: #15803d; }
    .up-ib-card { background: #fff; border: 1px solid #e2e8f0; border-radius: 16px; padding: 20px; margin-bottom: 14px; }
    .up-ib-card-title { margin: 0 0 14px; font-size: 1rem; font-weight: 800; color: #1e293b; display: flex; align-items: center; gap: 8px; flex-wrap: wrap; }
    .up-ib-muted { font-size: 0.76rem; font-weight: 600; color: #94a3b8; }
    .up-ib-hint { margin: 0 0 14px; font-size: 0.82rem; color: #64748b; }
    .up-ib-prayers { display: grid; grid-template-columns: repeat(auto-fit, minmax(150px, 1fr)); gap: 10px; }
    .up-ib-prayer button { width: 100%; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 12px; padding: 12px; display: flex; flex-direction: column; align-items: center; gap: 5px; cursor: pointer; font-family: inherit; transition: all .15s; }
    .up-ib-prayer button:hover { border-color: #c4b5fd; background: #faf5ff; }
    .up-ib-prayer.done button { background: #f0fdf4; border-color: #86efac; }
    .up-ib-check { font-size: 1.25rem; color: #cbd5e1; line-height: 1; }
    .up-ib-prayer.done .up-ib-check { color: #16a34a; }
    .up-ib-pname { font-size: 0.9rem; font-weight: 800; color: #1e293b; }
    .up-ib-pstate { font-size: 0.7rem; color: #94a3b8; font-weight: 600; }
    .up-ib-prayer.done .up-ib-pstate { color: #15803d; }
    .up-ib-bar-wrap { margin-top: 16px; }
    .up-ib-bar { height: 8px; background: #eef2f7; border-radius: 999px; overflow: hidden; }
    .up-ib-bar > span { display: block; height: 100%; background: linear-gradient(90deg, #8b5cf6, #6d28d9); border-radius: 999px; transition: width .4s; }
    .up-ib-bar-lbl { display: block; margin-top: 6px; font-size: 0.74rem; color: #64748b; font-weight: 600; }
    .up-ib-fasts { display: flex; gap: 10px; flex-wrap: wrap; }
    .up-ib-start-row { display: flex; gap: 10px; flex-wrap: wrap; align-items: center; margin-top: 12px; }
    .up-ib-start-form { display: flex; gap: 8px; align-items: center; flex-wrap: wrap; margin: 0; }
    .up-ib-date { padding: 9px 12px; border-radius: 10px; border: 1px solid #cbd5e1; background: #ffffff; color: #0f172a; font-family: 'Hind Siliguri', sans-serif; font-size: 0.86rem; font-weight: 600; }
    html.up-dark .up-ib-date { background: #0a1320; border-color: #1e2b40; color: #e2e8f0; }
    /* ---- পড়ার পরিকল্পনা ---- */
    .up-plan-hero { background: linear-gradient(150deg, #f5f3ff, #faf5ff); border: 1px solid #ddd6fe; border-radius: 16px; padding: 18px 20px; margin-bottom: 18px; }
    .up-plan-top { display: flex; align-items: center; justify-content: space-between; gap: 14px; flex-wrap: wrap; margin-bottom: 14px; }
    .up-plan-title { font-size: 1.1rem; font-weight: 800; color: #4c1d95; display: flex; align-items: center; gap: 8px; }
    .up-plan-pct { font-size: 1.5rem; font-weight: 800; color: #6d28d9; }
    .up-plan-today { background: #ffffff; border: 1px solid #ddd6fe; border-radius: 12px; padding: 12px 14px; margin-bottom: 12px; }
    .up-plan-today-lbl { font-size: 0.72rem; font-weight: 800; color: #7c3aed; letter-spacing: 0.3px; }
    .up-plan-today-range { font-size: 1.02rem; font-weight: 800; color: #4c1d95; margin-top: 3px; line-height: 1.5; }
    .up-plan-today-meta { font-size: 0.76rem; color: #64748b; font-weight: 600; margin-top: 4px; }
    .up-plan-bar { height: 9px; background: #ede9fe; border-radius: 999px; overflow: hidden; margin-top: 8px; }
    .up-plan-bar > span { display: block; height: 100%; background: linear-gradient(90deg, #a78bfa, #6d28d9); border-radius: 999px; }
    .up-plan-stats { display: grid; grid-template-columns: repeat(auto-fit, minmax(120px, 1fr)); gap: 10px; margin-top: 14px; }
    .up-plan-stat { background: #ffffff; border: 1px solid #e9d5ff; border-radius: 11px; padding: 10px 12px; }
    .up-plan-stat-l { font-size: 0.7rem; color: #7c3aed; font-weight: 700; }
    .up-plan-stat-v { font-size: 1.02rem; font-weight: 800; color: #4c1d95; margin-top: 2px; }
    .up-plan-week { display: grid; grid-template-columns: repeat(7, minmax(0, 1fr)); gap: 6px; margin-top: 14px; }
    .up-plan-day { text-align: center; }
    .up-plan-day-b { height: 54px; display: flex; align-items: flex-end; justify-content: center; background: #f8fafc; border-radius: 8px; overflow: hidden; }
    .up-plan-day-b > i { display: block; width: 100%; background: linear-gradient(180deg, #a78bfa, #7c3aed); border-radius: 8px 8px 0 0; }
    .up-plan-day-n { font-size: 0.62rem; color: #94a3b8; font-weight: 700; margin-top: 3px; }
    .up-plan-day-v { font-size: 0.66rem; color: #6d28d9; font-weight: 800; }
    .up-plan-form { display: grid; grid-template-columns: repeat(auto-fit, minmax(160px, 1fr)); gap: 12px; align-items: end; }
    .up-plan-field label { display: block; font-size: 0.74rem; font-weight: 800; color: #475569; margin-bottom: 5px; }
    .up-plan-field input, .up-plan-field select { width: 100%; padding: 9px 11px; border-radius: 9px; border: 1px solid #cbd5e1; background: #ffffff; color: #0f172a; font-family: 'Hind Siliguri', sans-serif; font-size: 0.88rem; font-weight: 600; box-sizing: border-box; }
    html.up-dark .up-plan-hero { background: #1e1b4b; border-color: #312e81; }
    html.up-dark .up-plan-title, html.up-dark .up-plan-today-range, html.up-dark .up-plan-stat-v { color: #c4b5fd; }
    html.up-dark .up-plan-today, html.up-dark .up-plan-stat { background: #0f1c2e; border-color: #312e81; }
    html.up-dark .up-plan-day-b { background: #0a1320; }
    html.up-dark .up-plan-field input, html.up-dark .up-plan-field select { background: #0a1320; border-color: #1e2b40; color: #e2e8f0; }
    /* ---- দুআর সংগ্রহ ---- */
    .up-dua-form { display: grid; gap: 10px; }
    .up-dua-form input, .up-dua-form textarea { width: 100%; padding: 9px 11px; border-radius: 9px; border: 1px solid #cbd5e1; background: #ffffff; color: #0f172a; font-family: 'Hind Siliguri', sans-serif; font-size: 0.88rem; box-sizing: border-box; }
    .up-dua-form textarea[dir="rtl"] { font-size: 1.05rem; line-height: 1.9; text-align: right; }
    .up-dua-presets { display: flex; gap: 7px; flex-wrap: wrap; margin-bottom: 6px; }
    .up-dua-presets button { background: #f5f3ff; border: 1px solid #ddd6fe; color: #5b21b6; border-radius: 999px; padding: 6px 13px; font-size: 0.78rem; font-weight: 700; cursor: pointer; font-family: inherit; }
    .up-dua-presets button:hover { background: #ede9fe; border-color: #c4b5fd; }
    .up-dua-item { background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 12px; padding: 13px 15px; margin-bottom: 10px; }
    .up-dua-item.fav { border-color: #fcd34d; background: #fffbeb; }
    .up-dua-head { display: flex; align-items: center; justify-content: space-between; gap: 10px; margin-bottom: 6px; }
    .up-dua-name { font-size: 0.96rem; font-weight: 800; color: #0f172a; }
    .up-dua-ar { font-size: 1.15rem; line-height: 2; color: #1e293b; text-align: right; margin: 6px 0; }
    .up-dua-bn { font-size: 0.88rem; color: #475569; line-height: 1.7; }
    .up-dua-ref { font-size: 0.72rem; color: #94a3b8; font-weight: 700; margin-top: 6px; }
    .up-dua-actions { display: flex; gap: 6px; }
    .up-dua-actions button { background: none; border: 1px solid #e2e8f0; border-radius: 8px; padding: 4px 9px; font-size: 0.72rem; color: #64748b; cursor: pointer; font-family: inherit; }
    .up-dua-actions button:hover { border-color: #c4b5fd; color: #6d28d9; }
    html.up-dark .up-dua-item { background: #0a1320; border-color: #1e2b40; }
    html.up-dark .up-dua-name, html.up-dark .up-dua-ar { color: #e2e8f0; }
    html.up-dark .up-dua-bn { color: #b8c7da; }
    html.up-dark .up-dua-form input, html.up-dark .up-dua-form textarea { background: #0a1320; border-color: #1e2b40; color: #e2e8f0; }
    /* ---- সেটিংস ---- */
    .up-set-row { display: flex; align-items: center; justify-content: space-between; gap: 14px; padding: 12px 0; border-bottom: 1px solid #eef2f7; }
    .up-set-row:last-child { border-bottom: none; }
    .up-set-lbl { font-size: 0.9rem; font-weight: 700; color: #0f172a; }
    .up-set-sub { font-size: 0.76rem; color: #94a3b8; font-weight: 600; margin-top: 2px; }
    .up-set-switch { position: relative; width: 44px; height: 24px; flex-shrink: 0; }
    .up-set-switch input { position: absolute; opacity: 0; width: 0; height: 0; }
    .up-set-switch span { position: absolute; inset: 0; background: #cbd5e1; border-radius: 999px; cursor: pointer; transition: background .18s; }
    .up-set-switch span::after { content: ''; position: absolute; top: 3px; left: 3px; width: 18px; height: 18px; background: #fff; border-radius: 50%; transition: transform .18s; }
    .up-set-switch input:checked + span { background: #10b981; }
    .up-set-switch input:checked + span::after { transform: translateX(20px); }
    .up-set-form { display: grid; gap: 11px; max-width: 420px; }
    .up-set-form input { width: 100%; padding: 10px 12px; border-radius: 9px; border: 1px solid #cbd5e1; background: #ffffff; color: #0f172a; font-family: 'Hind Siliguri', sans-serif; font-size: 0.9rem; box-sizing: border-box; }
    html.up-dark .up-set-lbl { color: #e2e8f0; }
    html.up-dark .up-set-row { border-bottom-color: #1e2b40; }
    html.up-dark .up-set-form input { background: #0a1320; border-color: #1e2b40; color: #e2e8f0; }
    /* ---- আমার মন্তব্য ---- */
    .up-cmt-item { background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 11px; padding: 12px 14px; margin-bottom: 10px; }
    .up-cmt-head { display: flex; align-items: center; justify-content: space-between; gap: 10px; margin-bottom: 6px; flex-wrap: wrap; }
    .up-cmt-post { font-size: 0.8rem; font-weight: 800; color: #0f766e; text-decoration: none; }
    .up-cmt-post:hover { text-decoration: underline; }
    .up-cmt-date { font-size: 0.72rem; color: #94a3b8; font-weight: 600; }
    .up-cmt-txt { font-size: 0.9rem; color: #334155; line-height: 1.7; }
    .up-cmt-badge { font-size: 0.7rem; font-weight: 800; border-radius: 999px; padding: 2px 10px; }
    .up-cmt-badge.approved { background: #dcfce7; color: #15803d; }
    .up-cmt-badge.pending { background: #fef3c7; color: #92400e; }
    html.up-dark .up-cmt-item { background: #0a1320; border-color: #1e2b40; }
    html.up-dark .up-cmt-txt { color: #b8c7da; }
    .up-ib-fast { background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 12px; padding: 11px 16px; font-size: 0.86rem; font-weight: 700; color: #475569; cursor: pointer; font-family: inherit; display: inline-flex; align-items: center; gap: 7px; }
    .up-ib-fast:hover { border-color: var(--fc); color: var(--fc); }
    .up-ib-fast.active { background: var(--fc); border-color: var(--fc); color: #fff; }
    .up-ib-note { margin-top: 14px; background: #f0fdf4; border: 1px solid #bbf7d0; color: #15803d; border-radius: 10px; padding: 9px 12px; font-size: 0.8rem; font-weight: 600; }
    .up-ib-phrases { display: flex; gap: 8px; flex-wrap: wrap; margin-bottom: 18px; }
    .up-ib-phrase { background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 999px; padding: 7px 15px; font-size: 0.82rem; font-weight: 700; color: #475569; cursor: pointer; font-family: inherit; }
    .up-ib-phrase.active { background: #b45309; border-color: #b45309; color: #fff; }
    .up-ib-tasbih { display: flex; align-items: center; gap: 22px; flex-wrap: wrap; }
    .up-ib-tap { width: 168px; height: 168px; border-radius: 50%; border: none; background: radial-gradient(circle at 35% 30%, #fbbf24, #b45309); color: #fff; font-family: inherit; cursor: pointer; display: flex; flex-direction: column; align-items: center; justify-content: center; box-shadow: 0 10px 26px rgba(180, 83, 9, 0.32); transition: transform .08s; user-select: none; }
    .up-ib-tap:active { transform: scale(0.96); }
    .up-ib-tap span { font-size: 2.5rem; font-weight: 800; line-height: 1; }
    .up-ib-tap small { font-size: 0.72rem; opacity: .9; margin-top: 6px; }
    .up-ib-tasbih-lbl { font-size: 0.72rem; color: #94a3b8; font-weight: 700; text-transform: uppercase; letter-spacing: .05em; }
    .up-ib-tasbih-name { font-size: 1.3rem; font-weight: 800; color: #b45309; margin: 4px 0 12px; }
    .up-ib-reset { background: #f1f5f9; border: 1px solid #e2e8f0; color: #475569; border-radius: 9px; padding: 7px 13px; font-size: 0.78rem; font-weight: 700; cursor: pointer; font-family: inherit; }
    .up-ib-phrase-counts { display: grid; grid-template-columns: repeat(auto-fit, minmax(140px, 1fr)); gap: 8px; margin-top: 20px; }
    .up-ib-pc { background: #f8fafc; border: 1px solid #eef2f7; border-radius: 10px; padding: 9px 11px; display: flex; justify-content: space-between; align-items: center; gap: 8px; }
    .up-ib-pc em { font-style: normal; font-size: 0.76rem; color: #64748b; font-weight: 600; }
    .up-ib-pc b { font-size: 0.9rem; color: #b45309; font-weight: 800; }
    .up-ib-rep-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(190px, 1fr)); gap: 12px; }
    .up-ib-rep-box { background: #f8fafc; border: 1px solid #eef2f7; border-radius: 12px; padding: 13px; }
    .up-ib-rep-lbl { font-size: 0.72rem; font-weight: 700; color: #94a3b8; text-transform: uppercase; letter-spacing: .05em; }
    .up-ib-rep-val { font-size: 1.35rem; font-weight: 800; color: #1e293b; margin: 4px 0 8px; }
    .up-ib-rep-val span { font-size: 0.8rem; font-weight: 600; color: #94a3b8; }
    .up-ib-rep-meta { margin-top: 7px; font-size: 0.74rem; color: #64748b; }
    .up-ib-details { margin-top: 14px; border-top: 1px solid #eef2f7; padding-top: 12px; }
    .up-ib-details summary { cursor: pointer; font-size: 0.82rem; font-weight: 700; color: #475569; }
    .up-ib-missed { margin-top: 10px; max-height: 260px; overflow-y: auto; display: flex; flex-direction: column; gap: 5px; }
    .up-ib-missed-row { display: flex; justify-content: space-between; gap: 10px; background: #f8fafc; border: 1px solid #eef2f7; border-radius: 8px; padding: 7px 10px; font-size: 0.78rem; flex-wrap: wrap; }
    .up-ib-missed-date { color: #334155; font-weight: 600; }
    .up-ib-missed-tags em { font-style: normal; background: #fee2e2; color: #b91c1c; border-radius: 6px; padding: 2px 7px; font-size: 0.7rem; font-weight: 700; margin-left: 4px; }
    html.up-dark .up-ib-head, html.up-dark .up-ib-card { background: #0d1726; border-color: #1e2b40; }
    html.up-dark .up-ib-title { color: #c4b5fd; }
    html.up-dark .up-ib-sub, html.up-dark .up-ib-hint, html.up-dark .up-ib-rep-meta, html.up-dark .up-ib-bar-lbl { color: #94a3b8; }
    html.up-dark .up-ib-chip { background: #1e1b4b; border-color: #312e81; color: #c7d2fe; }
    html.up-dark .up-ib-chip.ok { background: #052e16; border-color: #14532d; color: #86efac; }
    html.up-dark .up-ib-card-title { color: #e2e8f0; }
    html.up-dark .up-ib-prayer button, html.up-dark .up-ib-fast, html.up-dark .up-ib-phrase,
    html.up-dark .up-ib-rep-box, html.up-dark .up-ib-pc, html.up-dark .up-ib-missed-row { background: #0a1320; border-color: #1e2b40; color: #cbd5e1; }
    html.up-dark .up-ib-prayer.done button { background: #052e16; border-color: #166534; }
    html.up-dark .up-ib-pname, html.up-dark .up-ib-rep-val, html.up-dark .up-ib-missed-date { color: #e2e8f0; }
    html.up-dark .up-ib-bar { background: #1e2b40; }
    html.up-dark .up-ib-details { border-color: #1e2b40; }
    html.up-dark .up-ib-details summary { color: #cbd5e1; }
    html.up-dark .up-ib-reset { background: #132135; border-color: #1e2b40; color: #cbd5e1; }
    /* হিজরি ক্যালেন্ডার */
    .up-ib-cal-today { display: flex; align-items: center; gap: 11px; background: linear-gradient(135deg, #f0fdf4, #f7fee7); border: 1px solid #bbf7d0; border-radius: 12px; padding: 11px 13px; margin-bottom: 16px; flex-wrap: wrap; }
    .up-ib-cal-today-ic { width: 36px; height: 36px; border-radius: 50%; background: #15803d; color: #fff; display: flex; align-items: center; justify-content: center; flex-shrink: 0; }
    .up-ib-cal-today-lbl { font-size: 0.7rem; color: #15803d; font-weight: 700; }
    .up-ib-cal-today-val { font-size: 1rem; font-weight: 800; color: #14532d; }
    .up-ib-cal-tag { margin-left: auto; font-size: 0.72rem; font-weight: 800; border-radius: 999px; padding: 4px 11px; }
    .up-ib-cal-navgrp { display: flex; gap: 6px; align-items: center; flex-shrink: 0; }
    .up-ib-cal-sel { background: #fff; border: 1px solid #e2e8f0; border-radius: 9px; color: #334155; font-family: inherit; font-size: 0.78rem; font-weight: 700; padding: 5px 7px; cursor: pointer; max-width: 106px; }
    html.up-dark .up-ib-cal-sel { background: #0a1320; border-color: #1e2b40; color: #cbd5e1; }
    .up-ib-track { display: flex; align-items: center; gap: 12px; flex-wrap: wrap; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 12px; padding: 12px 14px; margin-bottom: 14px; }
    .up-ib-track.on { background: #ecfdf5; border-color: #a7f3d0; }
    .up-ib-track.off { background: #fef2f2; border-color: #fecaca; }
    .up-ib-track-ic { width: 38px; height: 38px; border-radius: 50%; display: flex; align-items: center; justify-content: center; flex-shrink: 0; font-size: 1rem; }
    .up-ib-track.on .up-ib-track-ic { background: #10b981; color: #fff; }
    .up-ib-track.off .up-ib-track-ic { background: #ef4444; color: #fff; }
    .up-ib-track-txt { min-width: 0; }
    .up-ib-track-txt b { display: block; font-size: 0.92rem; color: #0f172a; }
    .up-ib-track-txt span { font-size: 0.78rem; color: #64748b; }
    .up-ib-track-actions { margin-left: auto; display: flex; gap: 8px; flex-wrap: wrap; }
    html.up-dark .up-ib-track { background: #0f1c2e; border-color: #1e2b40; }
    html.up-dark .up-ib-track-txt b { color: #e2e8f0; }
    .up-ib-zikr-total { margin-left: auto; font-size: 0.78rem; font-weight: 800; color: #b45309; background: #fffbeb; border: 1px solid #fcd34d; border-radius: 999px; padding: 3px 11px; }
    html.up-dark .up-ib-zikr-total { background: #2a1e05; border-color: #78350f; color: #fbbf24; }
    .up-ib-zikr-goal { margin: 10px 0 12px; min-width: 170px; }
    .up-ib-zikr-goal-top { display: flex; justify-content: space-between; gap: 10px; font-size: 0.7rem; font-weight: 800; color: #94a3b8; text-transform: uppercase; letter-spacing: 0.04em; margin-bottom: 5px; }
    .up-ib-zikr-goal-top b { color: #b45309; }
    .up-ib-zikr-bar { height: 8px; border-radius: 999px; background: #f1f5f9; overflow: hidden; }
    .up-ib-zikr-bar > span { display: block; height: 100%; width: 0; border-radius: 999px; background: linear-gradient(90deg, #f59e0b, #f97316); transition: width 0.25s ease; }
    .up-ib-zikr-bar.done > span { background: linear-gradient(90deg, #10b981, #059669); }
    html.up-dark .up-ib-zikr-bar { background: #1e2b40; }
    .up-ib-zikr-chips { display: flex; gap: 6px; margin-top: 9px; flex-wrap: wrap; }
    .up-ib-zikr-chips button { background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 999px; padding: 4px 12px; font-size: 0.74rem; font-weight: 800; color: #475569; cursor: pointer; font-family: inherit; }
    .up-ib-zikr-chips button.active { background: #b45309; border-color: #b45309; color: #fff; }
    html.up-dark .up-ib-zikr-chips button { background: #0a1320; border-color: #1e2b40; color: #cbd5e1; }
    .up-ib-tap.pulse { animation: upTapPulse 0.22s ease; }
    @keyframes upTapPulse { 0% { transform: scale(1); } 45% { transform: scale(0.94); } 100% { transform: scale(1); } }
    .up-ib-cal-head { display: flex; align-items: center; justify-content: space-between; gap: 10px; margin-bottom: 12px; }
    .up-ib-cal-nav { width: 32px; height: 32px; border-radius: 50%; background: #f8fafc; border: 1px solid #e2e8f0; color: #475569; display: flex; align-items: center; justify-content: center; text-decoration: none; flex-shrink: 0; }
    .up-ib-cal-nav:hover { background: #f5f3ff; border-color: #c4b5fd; color: #6d28d9; }
    .up-ib-cal-title { text-align: center; }
    .up-ib-cal-title strong { display: block; font-size: 0.98rem; font-weight: 800; color: #1e293b; }
    .up-ib-cal-title small { font-size: 0.72rem; color: #94a3b8; font-weight: 600; }
    .up-ib-cal-grid { display: grid; grid-template-columns: repeat(7, minmax(0, 1fr)); gap: 5px; }
    .up-ib-cal-wd { text-align: center; font-size: 0.68rem; font-weight: 800; color: #94a3b8; padding: 4px 0; }
    .up-ib-cal-cell { position: relative; aspect-ratio: 1 / 1; display: flex; flex-direction: column; align-items: center; justify-content: center; gap: 1px; border-radius: 9px; background: #f8fafc; border: 1px solid #eef2f7; }
    .up-ib-cal-cell.empty { background: transparent; border-color: transparent; }
    .up-ib-cal-cell.past { opacity: 0.65; }
    .up-ib-cal-cell.today { background: #ecfdf5; border-color: #10b981; box-shadow: 0 0 0 2px rgba(16, 185, 129, 0.18); }
    .up-ib-cal-d { font-size: 0.84rem; font-weight: 800; color: #334155; line-height: 1; }
    .up-ib-cal-cell.today .up-ib-cal-d { color: #047857; }
    .up-ib-cal-g { font-size: 0.6rem; color: #94a3b8; line-height: 1; }
    .up-ib-cal-dot { position: absolute; bottom: 4px; width: 5px; height: 5px; border-radius: 50%; }
    .up-ib-cal-legend { display: flex; flex-wrap: wrap; gap: 12px; margin-top: 14px; padding-top: 12px; border-top: 1px solid #eef2f7; }
    .up-ib-cal-legend span { display: inline-flex; align-items: center; gap: 5px; font-size: 0.72rem; color: #64748b; font-weight: 600; }
    .up-ib-cal-legend .up-ib-cal-dot { position: static; display: inline-block; width: 7px; height: 7px; }
    html.up-dark .up-ib-cal-today { background: #052e16; border-color: #14532d; }
    html.up-dark .up-ib-cal-today-val { color: #86efac; }
    html.up-dark .up-ib-cal-nav { background: #0a1320; border-color: #1e2b40; color: #cbd5e1; }
    html.up-dark .up-ib-cal-title strong { color: #e2e8f0; }
    html.up-dark .up-ib-cal-cell { background: #0a1320; border-color: #1e2b40; }
    html.up-dark .up-ib-cal-cell.today { background: #052e16; border-color: #10b981; }
    html.up-dark .up-ib-cal-d { color: #cbd5e1; }
    html.up-dark .up-ib-cal-legend { border-color: #1e2b40; }
    @media (max-width: 480px) {
        .up-ib-cal-cell { border-radius: 7px; }
        .up-ib-cal-d { font-size: 0.76rem; }
        .up-ib-cal-g { display: none; }
    }
    @media (max-width: 760px) {
        .up-ib-head { padding: 14px; }
        .up-ib-card { padding: 15px; }
        .up-ib-tap { width: 140px; height: 140px; }
        .up-ib-tap span { font-size: 2rem; }
        .up-ib-prayers { grid-template-columns: repeat(2, minmax(0, 1fr)); }
    }

    /* ---------------- Dashboard ইবাদত widget ---------------- */
    .up-ibw-head { display: flex; align-items: center; justify-content: space-between; gap: 10px; margin-bottom: 12px; }
    .up-ibw-head .up-ov-h { margin: 0; }
    .up-ibw-more { font-size: 0.74rem; font-weight: 700; color: #6d28d9; text-decoration: none; display: inline-flex; align-items: center; gap: 4px; white-space: nowrap; }
    .up-ibw-more:hover { text-decoration: underline; }
    .up-ibw-hijri { display: flex; align-items: center; gap: 10px; background: linear-gradient(135deg, #f5f3ff, #faf5ff); border: 1px solid #ddd6fe; border-radius: 12px; padding: 10px 12px; margin-bottom: 14px; }
    .up-ibw-hijri-ic { width: 34px; height: 34px; border-radius: 50%; background: #6d28d9; color: #fff; display: flex; align-items: center; justify-content: center; flex-shrink: 0; font-size: 0.9rem; }
    .up-ibw-hijri-lbl { font-size: 0.7rem; color: #7c3aed; font-weight: 700; }
    .up-ibw-hijri-val { font-size: 0.92rem; font-weight: 800; color: #4c1d95; }
    /* ---- ড্যাশবোর্ড হিজরি ক্যালেন্ডার ---- */
    .up-hc { background: linear-gradient(160deg, #faf5ff, #f5f3ff); border: 1px solid #ddd6fe; border-radius: 14px; padding: 13px; margin-bottom: 14px; }
    .up-hc-nav { display: flex; align-items: center; justify-content: space-between; gap: 6px; margin-bottom: 9px; }
    .up-hc-nav-btn { width: 27px; height: 27px; border-radius: 8px; background: #fff; border: 1px solid #ddd6fe; color: #6d28d9; display: flex; align-items: center; justify-content: center; text-decoration: none; font-size: 0.72rem; flex-shrink: 0; transition: background .15s, border-color .15s, color .15s; }
    .up-hc-nav-btn:hover { background: #f5f3ff; border-color: #c4b5fd; color: #4c1d95; }
    html.up-dark .up-hc-nav-btn { background: #0a1320; border-color: #312e81; color: #c4b5fd; }
    html.up-dark .up-hc-nav-btn:hover { background: #1e1b4b; border-color: #4c1d95; color: #ddd6fe; }
    .up-hc-nav { justify-content: center; }
    .up-hc-sel { flex: 1 1 0; min-width: 0; max-width: 110px; background: #fff; border: 1px solid #ddd6fe; border-radius: 8px; color: #4c1d95; font-family: inherit; font-size: 0.78rem; font-weight: 800; padding: 5px 6px; cursor: pointer; }
    .up-hc-sel-year { max-width: 96px; }
    html.up-dark .up-hc-sel { background: #0a1320; border-color: #312e81; color: #c4b5fd; }
    .up-hc-top { display: flex; align-items: center; justify-content: space-between; gap: 10px; margin-bottom: 10px; }
    .up-hc-month-bn { font-size: 1.32rem; font-weight: 800; color: #4c1d95; line-height: 1.15; }
    .up-hc-month-ar { font-size: 0.86rem; font-weight: 700; color: #7c3aed; margin-top: 1px; }
    .up-hc-year { text-align: right; line-height: 1.1; }
    .up-hc-year strong { display: block; font-size: 1.02rem; font-weight: 800; color: #6d28d9; }
    .up-hc-year small { font-size: 0.64rem; color: #a78bfa; font-weight: 700; }
    .up-hc-today { display: flex; align-items: center; gap: 10px; background: #fff; border: 1px solid #ddd6fe; border-radius: 11px; padding: 9px 11px; margin-bottom: 11px; }
    .up-hc-today-d { font-size: 1.85rem; font-weight: 800; color: #6d28d9; line-height: 1; min-width: 34px; text-align: center; }
    .up-hc-today-info { display: flex; flex-direction: column; gap: 1px; min-width: 0; }
    .up-hc-today-info b { font-size: 0.82rem; font-weight: 800; color: #4c1d95; }
    .up-hc-today-info em { font-style: normal; font-size: 0.7rem; color: #64748b; font-weight: 600; }
    .up-hc-today-info i { font-style: normal; font-size: 0.64rem; color: #94a3b8; }
    .up-hc-tag { margin-left: auto; font-size: 0.66rem; font-weight: 800; border-radius: 999px; padding: 3px 9px; white-space: nowrap; }
    .up-hc-grid { display: grid; grid-template-columns: repeat(7, minmax(0, 1fr)); gap: 3px; }
    .up-hc-wd { text-align: center; font-size: 0.6rem; font-weight: 800; color: #a78bfa; padding-bottom: 3px; }
    .up-hc-cell { position: relative; display: flex; flex-direction: column; align-items: center; justify-content: center; gap: 0; padding: 4px 0 5px; border-radius: 7px; background: rgba(255,255,255,0.72); border: 1px solid transparent; }
    .up-hc-cell.empty { background: transparent; }
    .up-hc-cell.today { background: #6d28d9; border-color: #5b21b6; box-shadow: 0 3px 10px rgba(109, 40, 217, 0.3); }
    .up-hc-h { font-size: 0.9rem; font-weight: 800; color: #4c1d95; line-height: 1.1; }
    .up-hc-en { font-size: 0.54rem; color: #94a3b8; line-height: 1.1; }
    .up-hc-bn { font-size: 0.54rem; color: #b8a9d9; line-height: 1.1; }
    .up-hc-cell.today .up-hc-h, .up-hc-cell.today .up-hc-en, .up-hc-cell.today .up-hc-bn { color: #fff; }
    .up-hc-dot { position: absolute; top: 2px; right: 3px; width: 4px; height: 4px; border-radius: 50%; }
    html.up-dark .up-hc { background: #1e1b4b; border-color: #312e81; }
    html.up-dark .up-hc-month-bn, html.up-dark .up-hc-today-info b, html.up-dark .up-hc-h { color: #c4b5fd; }
    html.up-dark .up-hc-today { background: #0f1c2e; border-color: #312e81; }
    html.up-dark .up-hc-cell { background: #0a1320; }
    html.up-dark .up-hc-cell.today { background: #6d28d9; }
    html.up-dark .up-hc-cell.today .up-hc-h { color: #fff; }
    .up-ibw-sect { margin-bottom: 13px; }
    .up-ibw-lbl { display: flex; justify-content: space-between; align-items: center; font-size: 0.76rem; font-weight: 700; color: #64748b; margin-bottom: 7px; }
    .up-ibw-lbl span { color: #6d28d9; font-weight: 800; }
    .up-ibw-pills { display: grid; grid-template-columns: repeat(5, minmax(0, 1fr)); gap: 5px; }
    .up-ibw-pill { display: flex; flex-direction: column; align-items: center; gap: 3px; padding: 7px 2px; border-radius: 9px; background: #f8fafc; border: 1px solid #eef2f7; color: #94a3b8; font-size: 0.62rem; font-weight: 700; text-decoration: none; transition: all .15s; }
    .up-ibw-pill i { font-size: 0.95rem; }
    .up-ibw-pill:hover { border-color: #c4b5fd; color: #6d28d9; }
    .up-ibw-pill.done { background: #f0fdf4; border-color: #bbf7d0; color: #15803d; }
    .up-ibw-row { display: grid; grid-template-columns: 1fr 1fr; gap: 8px; margin-bottom: 13px; }
    .up-ibw-box { display: flex; flex-direction: column; gap: 4px; background: #f8fafc; border: 1px solid #eef2f7; border-radius: 10px; padding: 9px 11px; text-decoration: none; transition: border-color .15s; }
    .up-ibw-box:hover { border-color: #c4b5fd; }
    .up-ibw-box-lbl { font-size: 0.68rem; color: #64748b; font-weight: 700; display: flex; align-items: center; gap: 4px; }
    .up-ibw-box-val { font-size: 0.86rem; font-weight: 800; color: #475569; }
    .up-ibw-box-val.ok { color: #15803d; }
    .up-ibw-box-val.amber { color: #b45309; }
    .up-ibw-bar { height: 7px; background: #eef2f7; border-radius: 999px; overflow: hidden; }
    .up-ibw-bar > span { display: block; height: 100%; background: linear-gradient(90deg, #a78bfa, #6d28d9); border-radius: 999px; }
    .up-ibw-bar-lbl { margin-top: 5px; font-size: 0.7rem; color: #94a3b8; font-weight: 600; }
    html.up-dark .up-ibw-hijri { background: #1e1b4b; border-color: #312e81; }
    html.up-dark .up-ibw-hijri-val { color: #c4b5fd; }
    html.up-dark .up-ibw-pill, html.up-dark .up-ibw-box { background: #0a1320; border-color: #1e2b40; color: #94a3b8; }
    html.up-dark .up-ibw-pill.done { background: #052e16; border-color: #166534; color: #86efac; }
    html.up-dark .up-ibw-box-val { color: #cbd5e1; }
    html.up-dark .up-ibw-bar { background: #1e2b40; }
    /* ---------------- Collapsible sidebar group ---------------- */
    .up-nav-group { margin-bottom: 6px; }
    .up-nav-parent { width: 100%; margin-bottom: 0; font-size: 0.87rem; font-weight: 600; }
    .up-nav-parent.active { background: #f5f3ff; border-color: #ddd6fe; color: #6d28d9; }
    .up-nav-right { display: flex; align-items: center; gap: 6px; }
    .up-nav-caret { font-size: 0.7rem; color: #94a3b8; transition: transform 0.22s ease; }
    .up-nav-group.open .up-nav-caret { transform: rotate(180deg); }
    .up-nav-sub { display: none; padding: 2px 0 2px 4px; margin: 2px 0 0 8px; border-left: 2px solid #ede9fe; }
    .up-nav-group.open .up-nav-sub { display: block; }
    .up-nav-sub-btn { display: flex; align-items: center; justify-content: space-between; gap: 8px; min-height: 28px; padding: 4px 10px; margin-bottom: 1px; border-radius: 6px; border: 1px solid transparent; color: #475569; font-family: 'Hind Siliguri', sans-serif; font-size: 0.87rem; font-weight: 600; letter-spacing: -0.01em; line-height: 1.2; text-decoration: none; transition: background 0.15s, color 0.15s; }
    .up-nav-sub-btn > span:first-child { display: flex; align-items: center; gap: 8px; min-width: 0; }
    .up-nav-sub-btn > span:first-child i { width: 16px; margin-right: 0 !important; font-size: 0.86rem; text-align: center; flex-shrink: 0; }
    .up-nav-sub-btn.active { font-weight: 700; }
    .up-nav-sub-btn:hover { background: #f5f3ff; color: #6d28d9; }
    .up-nav-sub-btn.active { background: #f5f3ff; border-color: #ddd6fe; color: #6d28d9; }
    html.up-dark .up-nav-parent.active { background: #1e1b4b; border-color: #312e81; color: #c4b5fd; }
    html.up-dark .up-nav-sub { border-left-color: #312e81; }
    html.up-dark .up-nav-sub-btn { color: #94a3b8; }
    html.up-dark .up-nav-sub-btn:hover, html.up-dark .up-nav-sub-btn.active { background: #1e1b4b; border-color: #312e81; color: #c4b5fd; }
    /* ---------------- Embedded Quran / Hadith reader ---------------- */
    .up-rd-wrap { background: #fff; border: 1px solid #e2e8f0; border-radius: 16px; overflow: visible; }
    .up-rd-bar { display: flex; align-items: center; gap: 10px; flex-wrap: wrap; padding: 12px 16px; border-bottom: 1px solid #eef2f7; background: linear-gradient(135deg, #f8fafc, #fff); }
    .up-rd-bar-txt { min-width: 0; }
    .up-rd-bar-txt b { display: block; font-size: 0.92rem; color: #0f172a; }
    .up-rd-bar-txt span { font-size: 0.78rem; color: #64748b; }
    .up-rd-bar-actions { margin-left: auto; display: flex; gap: 8px; flex-wrap: wrap; }
    .up-rd-link { display: inline-flex; align-items: center; gap: 6px; padding: 7px 13px; border-radius: 9px; border: 1px solid #e2e8f0; background: #fff; color: #334155; font-size: 0.8rem; font-weight: 700; text-decoration: none; }
    .up-rd-link:hover { border-color: #94a3b8; color: #0f172a; background: #f1f5f9; }
    .up-rd-frame { display: block; width: 100%; height: calc(100vh - 260px); min-height: 620px; border: 0; background: #0b1220; }
    html.up-dark .up-rd-wrap { background: #0b1220; border-color: #1e2b40; }
    html.up-dark .up-rd-bar { background: #0f1c2e; border-color: #1e2b40; }
    html.up-dark .up-rd-bar-txt b { color: #e2e8f0; }
    html.up-dark .up-rd-link { background: #0a1320; border-color: #1e2b40; color: #cbd5e1; }
html.up-dark .up-rd-frame { background: #0b1220; }
/* ---------- প্যানেল রিডার: সবুজ বাদ, প্যানেল প্যালেট ---------- */
.up-rd-body { background: #f8fafc; border-radius: 0 0 16px 16px; overflow-x: hidden; }
.up-rd-body .quran-sidebar-box,
.up-rd-body .hadith-sidebar-box { height: auto !important; max-height: 70vh !important; position: static !important; top: auto !important; }
.up-rd-body .quran-workspace-container,
.up-rd-body .hadith-workspace-container { margin-top: 12px !important; padding: 0 12px !important; }
.up-rd-body .quran-top-sub-banner,
.up-rd-body .hadith-top-sub-banner { position: static !important; }
.up-rd-body #quranPageWrap,
.up-rd-body #hadithPageWrap {
    background: #f8fafc !important;
    background-image: none !important;
    color: #334155 !important;
    min-height: 0 !important;
    padding-bottom: 0 !important;
}
.up-rd-body #quranPageWrap > div:first-child,
.up-rd-body #hadithPageWrap > div:first-child { display: none !important; }
.up-rd-body * {
    background-image: none !important;
    box-shadow: none !important;
    text-shadow: none !important;
    border-color: #e2e8f0 !important;
    background-color: transparent !important;
    color: #334155 !important;
}
.up-rd-body .quran-top-sub-banner,
.up-rd-body .hadith-top-sub-banner {
    background-color: #ffffff !important;
    border-bottom: 1px solid #e2e8f0 !important;
    border-radius: 0 !important;
    border-left: 0 !important;
    border-right: 0 !important;
    border-top: 0 !important;
}
.up-rd-body .quran-sidebar-box,
.up-rd-body .hadith-sidebar-box,
.up-rd-body #pageQuranAyahBody,
.up-rd-body #pageHadithContentCard {
    background-color: #ffffff !important;
    border: 1px solid #e2e8f0 !important;
    border-radius: 16px !important;
}
.up-rd-body h1, .up-rd-body h2, .up-rd-body h3, .up-rd-body h4,
.up-rd-body b, .up-rd-body strong { color: #0f172a !important; }
.up-rd-body input, .up-rd-body select {
    background-color: #ffffff !important;
    border: 1px solid #cbd5e1 !important;
    color: #0f172a !important;
}
.up-rd-body button {
    background-color: #f1f5f9 !important;
    border: 1px solid #e2e8f0 !important;
    color: #334155 !important;
}
.up-rd-body button:hover { background-color: #e2e8f0 !important; color: #0f172a !important; }
.up-rd-body a { color: #0f766e !important; }
.up-rd-body ::-webkit-scrollbar { width: 8px; height: 8px; }
.up-rd-body ::-webkit-scrollbar-track { background: #eef2f7; }
.up-rd-body ::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 8px; }

html.up-dark .up-rd-body { background: #0b1220; }
html.up-dark .up-rd-body #quranPageWrap,
html.up-dark .up-rd-body #hadithPageWrap {
    background: #0b1220 !important;
    color: #c6d3e4 !important;
}
html.up-dark .up-rd-body * {
    border-color: #24344d !important;
    background-color: transparent !important;
    color: #c6d3e4 !important;
}
html.up-dark .up-rd-body .quran-top-sub-banner,
html.up-dark .up-rd-body .hadith-top-sub-banner {
    background-color: #131f33 !important;
    border-bottom: 1px solid #24344d !important;
}
html.up-dark .up-rd-body .quran-sidebar-box,
html.up-dark .up-rd-body .hadith-sidebar-box,
html.up-dark .up-rd-body #pageQuranAyahBody,
html.up-dark .up-rd-body #pageHadithContentCard {
    background-color: #131f33 !important;
    border: 1px solid #24344d !important;
}
html.up-dark .up-rd-body h1, html.up-dark .up-rd-body h2,
html.up-dark .up-rd-body h3, html.up-dark .up-rd-body h4,
html.up-dark .up-rd-body b, html.up-dark .up-rd-body strong { color: #e8f0fa !important; }
html.up-dark .up-rd-body input, html.up-dark .up-rd-body select {
    background-color: #0f1a2b !important;
    border: 1px solid #2b3d57 !important;
    color: #dbe6f3 !important;
}
html.up-dark .up-rd-body button {
    background-color: #1a2740 !important;
    border: 1px solid #2b3d57 !important;
    color: #cbd5e1 !important;
}
html.up-dark .up-rd-body button:hover { background-color: #24344d !important; color: #ffffff !important; }
html.up-dark .up-rd-body a { color: #6ee7b7 !important; }
html.up-dark .up-rd-body ::-webkit-scrollbar-track { background: #0f1a2b; }
html.up-dark .up-rd-body ::-webkit-scrollbar-thumb { background: #24344d; border-radius: 8px; }
/* ---------- ভেতরের সবুজ স্টেটগুলোও নিউট্রাল ---------- */
.up-rd-body .tafsir-content-text b,
.up-rd-body .tafsir-content-text strong { color: #0f172a !important; }
.up-rd-body .tafsir-content-text a { color: #0f766e !important; }
.up-rd-body .ayah-card-playing {
    border: 2px solid #cbd5e1 !important;
    background-color: #f1f5f9 !important;
}
.up-rd-body .ayah-card-playing::before { background: #94a3b8 !important; }
html.up-dark .up-rd-body .tafsir-content-text b,
html.up-dark .up-rd-body .tafsir-content-text strong { color: #e8f0fa !important; }
html.up-dark .up-rd-body .tafsir-content-text a { color: #93c5fd !important; }
html.up-dark .up-rd-body .ayah-card-playing {
    border: 2px solid #3b4d6b !important;
    background-color: #1a2740 !important;
}
html.up-dark .up-rd-body .ayah-card-playing::before { background: #3b4d6b !important; }
html.up-dark .up-rd-link:hover { border-color: #3b4d6b; color: #e8f0fa; background: #1a2740; }
    @media (max-width: 900px) {
        .up-rd-frame { height: calc(100vh - 220px); min-height: 520px; }
    }
    /* ---------------- Community chat ---------------- */
    .up-cm-wrap { background: #fff; border: 1px solid #e2e8f0; border-radius: 16px; overflow: hidden; display: flex; flex-direction: column; }
    .up-cm-head { display: flex; align-items: flex-start; justify-content: space-between; gap: 14px; flex-wrap: wrap; padding: 18px 20px; border-bottom: 1px solid #eef2f7; background: linear-gradient(135deg, #f8fafc, #fff); }
    .up-cm-title { margin: 0 0 4px; font-size: 1.15rem; font-weight: 800; color: #0e7490; display: flex; align-items: center; gap: 8px; }
    .up-cm-sub { margin: 0; font-size: 0.82rem; color: #64748b; }
    .up-cm-stats { display: flex; gap: 8px; flex-wrap: wrap; }
    .up-cm-stat { display: inline-flex; align-items: center; gap: 5px; background: #f1f5f9; border: 1px solid #e2e8f0; border-radius: 999px; padding: 5px 11px; font-size: 0.74rem; color: #475569; font-weight: 600; }
    .up-cm-stat strong { color: #0f172a; font-weight: 800; }
    .up-cm-dot { width: 7px; height: 7px; border-radius: 50%; background: #22c55e; box-shadow: 0 0 0 3px rgba(34, 197, 94, 0.18); }
    .up-cm-list { flex: 1 1 auto; max-height: 520px; min-height: 220px; overflow-y: auto; padding: 18px 20px; display: flex; flex-direction: column; gap: 14px; background: #f8fafc; }
    .up-cm-row { display: flex; gap: 10px; align-items: flex-start; }
    .up-cm-row.mine { flex-direction: row-reverse; }
    .up-cm-av { flex: 0 0 auto; width: 34px; height: 34px; border-radius: 50%; background: #0891b2; color: #fff; display: flex; align-items: center; justify-content: center; font-weight: 800; font-size: 0.9rem; }
    .up-cm-row.mine .up-cm-av { background: #16a34a; }
    .up-cm-body { max-width: 76%; }
    .up-cm-row.mine .up-cm-body { text-align: right; }
    .up-cm-name { font-size: 0.74rem; font-weight: 700; color: #475569; margin-bottom: 4px; display: flex; align-items: center; gap: 6px; }
    .up-cm-row.mine .up-cm-name { justify-content: flex-end; }
    .up-cm-you { background: #dcfce7; color: #15803d; border-radius: 999px; padding: 1px 7px; font-size: 0.66rem; font-weight: 700; }
    .up-cm-bubble { background: #fff; border: 1px solid #e2e8f0; border-radius: 14px 14px 14px 4px; padding: 10px 13px; font-size: 0.9rem; color: #1e293b; line-height: 1.6; text-align: left; }
    .up-cm-row.mine .up-cm-bubble { background: #dcfce7; border-color: #bbf7d0; border-radius: 14px 14px 4px 14px; color: #14532d; }
    .up-cm-txt { white-space: pre-wrap; word-break: break-word; }
    .up-cm-meta { margin-top: 4px; font-size: 0.68rem; color: #94a3b8; display: flex; gap: 10px; align-items: center; }
    .up-cm-row.mine .up-cm-meta { justify-content: flex-end; }
    .up-cm-report { background: none; border: none; padding: 0; color: #b91c1c; font-size: 0.68rem; font-weight: 700; cursor: pointer; display: inline-flex; align-items: center; gap: 4px; }
    .up-cm-report:hover { text-decoration: underline; }
    .up-cm-empty { text-align: center; color: #94a3b8; font-size: 0.85rem; padding: 30px 10px; }
    .up-cm-form { display: flex; gap: 10px; align-items: flex-end; padding: 14px 18px; border-top: 1px solid #eef2f7; background: #fff; }
    .up-cm-input { flex: 1 1 auto; border: 1px solid #cbd5e1; border-radius: 12px; padding: 10px 12px; font-size: 0.9rem; font-family: inherit; resize: vertical; min-height: 44px; max-height: 140px; color: #0f172a; background: #fff; }
    .up-cm-input:focus { outline: none; border-color: #0891b2; box-shadow: 0 0 0 3px rgba(8, 145, 178, 0.12); }
    .up-cm-send { flex: 0 0 auto; background: #0891b2; color: #fff; border: none; border-radius: 12px; padding: 11px 18px; font-weight: 700; font-size: 0.86rem; cursor: pointer; display: inline-flex; align-items: center; gap: 7px; }
    .up-cm-send:hover { background: #0e7490; }
    .up-cm-closed, .up-cm-note { padding: 18px 20px; background: #fef3c7; border-top: 1px solid #fde68a; color: #92400e; font-size: 0.84rem; font-weight: 600; }
    .up-cm-closed { border: 1px solid #fde68a; border-radius: 14px; }
    .up-cm-modal { position: fixed; inset: 0; background: rgba(15, 23, 42, 0.55); display: none; align-items: center; justify-content: center; padding: 18px; z-index: 9999; }
    .up-cm-modal.open { display: flex; }
    .up-cm-modal-box { background: #fff; border-radius: 16px; padding: 20px; width: 100%; max-width: 420px; box-shadow: 0 24px 60px rgba(15, 23, 42, 0.28); }
    .up-cm-modal-box h3 { margin: 0 0 8px; font-size: 1rem; font-weight: 800; color: #b91c1c; display: flex; align-items: center; gap: 8px; }
    .up-cm-modal-msg { margin: 0 0 12px; font-size: 0.82rem; color: #475569; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 10px; padding: 9px 11px; max-height: 110px; overflow: auto; }
    .up-cm-modal-box textarea { width: 100%; border: 1px solid #cbd5e1; border-radius: 10px; padding: 9px 11px; font-family: inherit; font-size: 0.86rem; resize: vertical; }
    .up-cm-modal-actions { display: flex; justify-content: flex-end; gap: 8px; margin-top: 14px; }
    .up-cm-btn-ghost { background: #f1f5f9; border: 1px solid #e2e8f0; color: #334155; border-radius: 10px; padding: 9px 16px; font-weight: 700; font-size: 0.84rem; cursor: pointer; }
    .up-cm-btn-danger { background: #dc2626; border: none; color: #fff; border-radius: 10px; padding: 9px 16px; font-weight: 700; font-size: 0.84rem; cursor: pointer; }
    html.up-dark .up-cm-wrap { background: #0d1726; border-color: #1e2b40; }
    html.up-dark .up-cm-head { background: #0f1c2e; border-color: #1e2b40; }
    html.up-dark .up-cm-title { color: #67e8f9; }
    html.up-dark .up-cm-sub { color: #94a3b8; }
    html.up-dark .up-cm-stat { background: #132135; border-color: #1e2b40; color: #94a3b8; }
    html.up-dark .up-cm-stat strong { color: #e2e8f0; }
    html.up-dark .up-cm-list { background: #0a1320; }
    html.up-dark .up-cm-bubble { background: #132135; border-color: #1e2b40; color: #e2e8f0; }
    html.up-dark .up-cm-row.mine .up-cm-bubble { background: #14532d; border-color: #166534; color: #dcfce7; }
    html.up-dark .up-cm-name { color: #94a3b8; }
    html.up-dark .up-cm-form { background: #0d1726; border-color: #1e2b40; }
    html.up-dark .up-cm-input { background: #0a1320; border-color: #1e2b40; color: #e2e8f0; }
    html.up-dark .up-cm-modal-box { background: #0d1726; }
    html.up-dark .up-cm-modal-msg { background: #0a1320; border-color: #1e2b40; color: #94a3b8; }
    html.up-dark .up-cm-modal-box textarea { background: #0a1320; border-color: #1e2b40; color: #e2e8f0; }
    @media (max-width: 760px) {
        .up-cm-head { padding: 14px; }
        .up-cm-list { max-height: 60vh; padding: 14px; }
        .up-cm-body { max-width: 84%; }
        .up-cm-form { padding: 10px 12px; }
    }
</style>

<script>
window.UP_PRAYER = <?= json_encode($prayer, JSON_UNESCAPED_UNICODE) ?>;
document.addEventListener('DOMContentLoaded', function () {
    var card = document.getElementById('up-prayer-card');
    if (!card) return;
    var api = card.getAttribute('data-api');
    var list = document.getElementById('up-prayer-list');
    var nextName = document.getElementById('up-prayer-next-name');
    var nextCount = document.getElementById('up-prayer-next-count');
    var subEl = document.getElementById('up-prayer-sub');
    var hijriEl = document.getElementById('up-prayer-hijri');
    var refreshBtn = document.getElementById('up-prayer-refresh');
    var ORDER = ['fajr', 'dhuhr', 'asr', 'maghrib', 'isha'];
    var AUX   = ['imsak', 'sunrise', 'sunset'];
    var LABELS = <?= json_encode($prayer['labels'] ?? [], JSON_UNESCAPED_UNICODE) ?>;
    var data = window.UP_PRAYER || null;

    function fmt12(hm) {
        if (!hm || !/^\d{1,2}:\d{2}$/.test(hm)) return '—';
        var p = hm.split(':'), h = parseInt(p[0], 10), m = p[1];
        var ap = h >= 12 ? 'PM' : 'AM';
        var hh = h % 12; if (hh === 0) { hh = 12; }
        return hh + ':' + m + ' ' + ap;
    }
    function rowEl(key) { return list ? list.querySelector('li[data-key="' + key + '"]') : null; }

    function tick() {
        if (!data || !data.iso) return;
        var now = Date.now(), nextKey = null, nextAt = 0;
        ORDER.forEach(function (k) {
            var iso = data.iso[k]; if (!iso) return;
            var t = Date.parse(iso);
            if (t > now && (!nextKey || t < nextAt)) { nextKey = k; nextAt = t; }
        });
        if (!nextKey) {
            var fk = data.iso.imsak ? 'imsak' : 'fajr';
            if (data.iso[fk]) { nextKey = fk; nextAt = Date.parse(data.iso[fk]) + 86400000; }
        }
        ORDER.forEach(function (k) {
            var el = rowEl(k); if (!el) return;
            var t = data.iso[k] ? Date.parse(data.iso[k]) : 0;
            el.classList.toggle('is-next', k === nextKey);
            el.classList.toggle('is-past', !!t && t < now && k !== nextKey);
        });
        if (nextKey) {
            if (nextName) nextName.textContent = (LABELS[nextKey] || nextKey);
            var diff = Math.max(0, nextAt - now);
            var h = Math.floor(diff / 3600000), m = Math.floor((diff % 3600000) / 60000), s = Math.floor((diff % 60000) / 1000);
            if (nextCount) nextCount.textContent = (h > 0 ? h + ' ঘণ্টা ' : '') + m + ' মিনিট বাকি';
        }
    }

    function paint() {
        if (!data) return;
        ORDER.forEach(function (k) {
            var el = rowEl(k); if (!el) return;
            var nameEl = el.querySelector('.up-prayer-name');
            if (nameEl && LABELS[k]) {
                var icon = nameEl.querySelector('i');
                nameEl.innerHTML = (icon ? icon.outerHTML + ' ' : '') + LABELS[k];
            }
            var t = el.querySelector('.up-prayer-time');
            if (t) { t.textContent = fmt12(data.times ? data.times[k] : ''); }
        });
        AUX.forEach(function (k) {
            var ael = document.querySelector('#up-prayer-aux [data-key="' + k + '"]');
            if (!ael) return;
            var at = ael.querySelector('.up-prayer-aux-time');
            if (at) { at.textContent = fmt12(data.times ? data.times[k] : ''); }
        });
        if (subEl) {
            subEl.textContent = (data.city || '') + (data.country ? ', ' + data.country : '') + (data.date ? ' • ' + data.date : '');
        }
        if (hijriEl) { hijriEl.textContent = data.hijri || ''; }
        tick();
    }

    function load(force) {
        if (refreshBtn) refreshBtn.classList.add('is-busy');
        fetch(api + (force ? '?refresh=1' : ''), { headers: { 'Accept': 'application/json' }, cache: 'no-store' })
            .then(function (r) { return r.json(); })
            .then(function (j) { if (j && j.success) { data = j; paint(); } })
            .catch(function () {})
            .then(function () { if (refreshBtn) refreshBtn.classList.remove('is-busy'); });
    }

    if (data) { paint(); } else { load(false); }
    setInterval(tick, 1000);
    setInterval(function () { load(false); }, 15 * 60 * 1000);
    if (refreshBtn) { refreshBtn.addEventListener('click', function () { load(true); }); }
});
</script>

<script>
/* Live Bangladesh (Asia/Dhaka) clock — independent of the visitor's device timezone */
(function () {
    function init() {
    var timeEl = document.getElementById('up-clock-time');
    if (!timeEl) return;
    var dateEl = document.getElementById('up-clock-date');
    var periodEl = document.getElementById('up-clock-period');
    var BN_MONTHS = ['জানুয়ারি','ফেব্রুয়ারি','মার্চ','এপ্রিল','মে','জুন','জুলাই','আগস্ট','সেপ্টেম্বর','অক্টোবর','নভেম্বর','ডিসেম্বর'];
    var BN_DAYS = ['রবিবার','সোমবার','মঙ্গলবার','বুধবার','বৃহস্পতিবার','শুক্রবার','শনিবার'];
    var BN_DIGITS = ['০','১','২','৩','৪','৫','৬','৭','৮','৯'];
    function bn(n) { return String(n).replace(/\d/g, function (d) { return BN_DIGITS[+d]; }); }
    function pad(n) { return n < 10 ? '0' + n : '' + n; }
    var fmt;
    try {
        fmt = new Intl.DateTimeFormat('en-GB', {
            timeZone: 'Asia/Dhaka', hour: '2-digit', minute: '2-digit', second: '2-digit',
            hour12: false, weekday: 'long', day: 'numeric', month: 'numeric', year: 'numeric'
        });
    } catch (e) { fmt = null; }
    function parts() {
        if (!fmt) {
            // Fallback: shift UTC by +6h
            var d = new Date(Date.now() + 6 * 3600000);
            return { h: d.getUTCHours(), m: d.getUTCMinutes(), s: d.getUTCSeconds(), day: d.getUTCDate(), mon: d.getUTCMonth() + 1, yr: d.getUTCFullYear(), wd: d.getUTCDay() };
        }
        var o = {}, arr = fmt.formatToParts(new Date());
        arr.forEach(function (p) { o[p.type] = p.value; });
        var wdMap = { Monday: 1, Tuesday: 2, Wednesday: 3, Thursday: 4, Friday: 5, Saturday: 6, Sunday: 0 };
        return {
            h: parseInt(o.hour, 10) % 24,
            m: parseInt(o.minute, 10),
            s: parseInt(o.second, 10),
            day: parseInt(o.day, 10),
            mon: parseInt(o.month, 10),
            yr: parseInt(o.year, 10),
            wd: wdMap[o.weekday] !== undefined ? wdMap[o.weekday] : new Date().getDay()
        };
    }
    function render() {
        var p = parts();
        timeEl.textContent = bn(pad(p.h)) + ':' + bn(pad(p.m)) + ':' + bn(pad(p.s));
        if (dateEl) dateEl.textContent = BN_DAYS[p.wd] + ', ' + bn(p.day) + ' ' + BN_MONTHS[p.mon - 1] + ' ' + bn(p.yr);
        if (periodEl) periodEl.textContent = p.h < 4 ? 'রাত' : (p.h < 6 ? 'ভোর' : (p.h < 12 ? 'সকাল' : (p.h < 16 ? 'দুপুর' : (p.h < 18 ? 'বিকাল' : (p.h < 20 ? 'সন্ধ্যা' : 'রাত')))));
    }
    render();
    setInterval(render, 1000);
    }
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', init);
    } else {
        init();
    }
})();
</script>

<div class="up-wrap">
    <div class="up-wrap-inner">

        <?php if ($isPreview): ?>
        <div style="background: #fffbeb; border: 1px solid #f59e0b; color: #92400e; padding: 12px 18px; border-radius: 12px; margin-bottom: 18px; display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 10px;">
            <div>
                <i class="fas fa-eye"></i> <strong>অ্যাডমিন প্রিভিউ মোড:</strong> আপনি ইউজার প্যানেলের ভিউ দেখছেন (ইউজার: <u><?= htmlspecialchars($u['name'] ?? 'ডেমো') ?></u>)
            </div>
            <div style="display: flex; align-items: center; gap: 10px; flex-wrap: wrap;">
                <?php if (!empty($data['all_customers'])): ?>
                <select onchange="if(this.value) window.location.href='<?= URLROOT ?>/user/panel?preview_user='+this.value;" style="padding: 6px 10px; border-radius: 8px; border: 1px solid #f59e0b; background: #ffffff; color: #0f172a; font-family: 'Hind Siliguri', sans-serif;">
                    <?php foreach ($data['all_customers'] as $cust): ?>
                        <option value="<?= (int)$cust['id'] ?>" <?= ((int)($u['id'] ?? 0) === (int)$cust['id']) ? 'selected' : '' ?>>
                            <?= htmlspecialchars($cust['name']) ?> (<?= htmlspecialchars($cust['phone']) ?>)
                        </option>
                    <?php endforeach; ?>
                </select>
                <?php endif; ?>
                <a href="<?= URLROOT ?>/admin/site_users" style="background: #f59e0b; color: #0f172a; padding: 6px 14px; border-radius: 8px; font-weight: 800; text-decoration: none; font-size: 0.86rem;">অ্যাডমিন প্যানেলে ফিরুন</a>
            </div>
        </div>
        <?php endif; ?>

        <?php if (!empty($data['flash_success'])): ?>
            <div style="background: #ecfdf5; border: 1px solid #10b981; color: #065f46; padding: 11px 16px; border-radius: 10px; margin-bottom: 16px; font-weight: 600;">
                <i class="fas fa-check-circle"></i> <?= htmlspecialchars($data['flash_success']) ?>
            </div>
        <?php endif; ?>
        <?php if (!empty($data['flash_error'])): ?>
            <div style="background: #fef2f2; border: 1px solid #ef4444; color: #991b1b; padding: 11px 16px; border-radius: 10px; margin-bottom: 16px; font-weight: 600;">
                <i class="fas fa-exclamation-circle"></i> <?= htmlspecialchars($data['flash_error']) ?>
            </div>
        <?php endif; ?>

        <div class="user-panel-layout">
            <!-- Left Sidebar -->
            <aside class="user-panel-sidebar">
                <div class="up-side-user" style="display: flex; align-items: center; gap: 12px; padding-bottom: 16px; margin-bottom: 14px; border-bottom: 1px solid #e2e8f0;">
                    <div style="width: 46px; height: 46px; border-radius: 12px; background: #ecfdf5; border: 1.5px solid #10b981; color: #059669; display: flex; align-items: center; justify-content: center; font-size: 1.3rem; flex-shrink: 0;">
                        <i class="fas fa-user"></i>
                    </div>
                    <div style="min-width: 0;">
                        <div style="font-size: 1.02rem; font-weight: 800; color: #0f172a; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;"><?= htmlspecialchars($u['name'] ?? 'ব্যবহারকারী') ?></div>
                        <div style="font-size: 0.78rem; color: #475569;"><?= htmlspecialchars($u['phone'] ?? '-') ?></div>
                    </div>
                </div>

                <div class="up-nav-label">প্রধান</div>
                <a href="<?= URLROOT ?>/user/panel" class="up-nav-btn <?= $activeTab === 'overview' ? 'active' : '' ?>">
                    <span><i class="fas fa-th-large" style="width: 18px; color: #059669;"></i> ড্যাশবোর্ড</span>
                </a>
                <a href="<?= URLROOT ?>/user/quran" class="up-nav-btn <?= $activeTab === 'quran-reader' ? 'active' : '' ?>"><span><i class="fas fa-quran" style="width: 18px; color: #059669;"></i> কুরআন পড়ুন</span></a>
                <a href="<?= URLROOT ?>/user/hadith" class="up-nav-btn <?= $activeTab === 'hadith-reader' ? 'active' : '' ?>"><span><i class="fas fa-book" style="width: 18px; color: #1d4ed8;"></i> হাদিস পড়ুন</span></a>
                <a href="<?= URLROOT ?>/user/notifications" class="up-nav-btn <?= $activeTab === 'notifications' ? 'active' : '' ?>">
                    <span><i class="fas fa-bell" style="width: 18px; color: #b45309;"></i> বিজ্ঞপ্তি</span>
                    <?php if ($notifUnread > 0): ?><span class="up-badge" style="background: #ef4444; color: #fff;"><?= $notifUnread > 99 ? '99+' : $notifUnread ?></span><?php endif; ?>
                </a>
                <a href="<?= URLROOT ?>/user/community" class="up-nav-btn <?= $activeTab === 'community' ? 'active' : '' ?>">
                    <span><i class="fas fa-comments" style="width: 18px; color: #0891b2;"></i> কমিউনিটি বার্তা</span>
                    <?php if ($cCount > 0): ?><span class="up-badge"><?= $cCount > 999 ? '999+' : $cCount ?></span><?php endif; ?>
                </a>
                <?php $ibOpen = $activeTab === 'ibadat' ? 'open' : ''; ?>
                <div class="up-nav-group <?= $ibOpen ?>" id="up-nav-ibadat">
                    <button type="button" class="up-nav-btn up-nav-parent <?= $activeTab === 'ibadat' ? 'active' : '' ?>" data-nav-toggle="up-nav-ibadat" aria-expanded="<?= $activeTab === 'ibadat' ? 'true' : 'false' ?>">
                        <span><i class="fas fa-hands-praying" style="width: 18px; color: #7c3aed;"></i> ইবাদত</span>
                        <span class="up-nav-right">
                            <i class="fas fa-chevron-down up-nav-caret"></i>
                        </span>
                    </button>
                    <div class="up-nav-sub">
                        <a href="<?= URLROOT ?>/user/ibadat?view=namaz" class="up-nav-sub-btn <?= $activeTab === 'ibadat' && $ibView === 'namaz' ? 'active' : '' ?>">
                            <span><i class="fas fa-hands-praying" style="width: 16px; color: #7c3aed;"></i> নামাজ</span>
                            <span class="up-badge" style="background: <?= $ibDoneToday === 5 ? '#dcfce7' : '#f1f5f9' ?>; color: <?= $ibDoneToday === 5 ? '#15803d' : '#475569' ?>;"><?= \App\Helpers\IbadatHelper::bnNumber($ibDoneToday) ?>/৫</span>
                        </a>
                        <a href="<?= URLROOT ?>/user/ibadat?view=roja" class="up-nav-sub-btn <?= $activeTab === 'ibadat' && $ibView === 'roja' ? 'active' : '' ?>">
                            <span><i class="fas fa-moon" style="width: 16px; color: #0f766e;"></i> রোজা</span>
                            <?php if ($ibFast === 'fasted'): ?><span class="up-badge" style="background:#dcfce7;color:#15803d;">✔</span><?php endif; ?>
                        </a>
                        <a href="<?= URLROOT ?>/user/ibadat?view=zikir" class="up-nav-sub-btn <?= $activeTab === 'ibadat' && $ibView === 'zikir' ? 'active' : '' ?>">
                            <span><i class="fas fa-circle-dot" style="width: 16px; color: #b45309;"></i> জিকির</span>
                            <?php if ((int)($ibDhikr['total'] ?? 0) > 0): ?><span class="up-badge"><?= \App\Helpers\IbadatHelper::bnNumber((int)$ibDhikr['total']) ?></span><?php endif; ?>
                        </a>
                        <a href="<?= URLROOT ?>/user/ibadat?view=report" class="up-nav-sub-btn <?= $activeTab === 'ibadat' && $ibView === 'report' ? 'active' : '' ?>">
                            <span><i class="fas fa-chart-line" style="width: 16px; color: #1d4ed8;"></i> রিপোর্ট</span>
                        </a>
                    </div>
                </div>
                <div class="up-nav-label">কুরআন ও হাদিস</div>
                <a href="<?= URLROOT ?>/user/bookmarks" class="up-nav-btn <?= $activeTab === 'quran-bookmarks' ? 'active' : '' ?>">
                    <span><i class="fas fa-star" style="width: 18px; color: #b45309;"></i> কুরআন বুকমার্ক</span>
                    <span class="up-badge"><?= count($qBookmarks) ?></span>
                </a>
                <a href="<?= URLROOT ?>/user/notes" class="up-nav-btn <?= $activeTab === 'quran-notes' ? 'active' : '' ?>">
                    <span><i class="fas fa-sticky-note" style="width: 18px; color: #0f766e;"></i> আয়াত নোট</span>
                    <span class="up-badge"><?= count($qNotes) ?></span>
                </a>
                <a href="<?= URLROOT ?>/user/hifz" class="up-nav-btn <?= $activeTab === 'quran-hifz' ? 'active' : '' ?>">
                    <span><i class="fas fa-brain" style="width: 18px; color: #059669;"></i> হিফয অগ্রগতি</span>
                    <span class="up-badge"><?= count($qHifz) ?></span>
                </a>
                <a href="<?= URLROOT ?>/user/hadith_bookmarks" class="up-nav-btn <?= $activeTab === 'hadith-bookmarks' ? 'active' : '' ?>">
                    <span><i class="fas fa-bookmark" style="width: 18px; color: #1d4ed8;"></i> সংরক্ষিত হাদিস</span>
                    <span class="up-badge"><?= count($hBookmarks) ?></span>
                </a>
                <a href="<?= URLROOT ?>/user/quran_plan" class="up-nav-btn <?= $activeTab === 'quran-plan' ? 'active' : '' ?>">
                    <span><i class="fas fa-bullseye" style="width: 18px; color: #7c3aed;"></i> পড়ার পরিকল্পনা</span>
                    <?php if (!empty($qPlanProg['active'])): ?><span class="up-badge"><?= (int)round($qPlanProg['pct']) ?>%</span><?php endif; ?>
                </a>
                <a href="<?= URLROOT ?>/user/duas" class="up-nav-btn <?= $activeTab === 'duas' ? 'active' : '' ?>">
                    <span><i class="fas fa-hands-praying" style="width: 18px; color: #0f766e;"></i> দুআর সংগ্রহ</span>
                    <?php if (count($duas) > 0): ?><span class="up-badge"><?= count($duas) ?></span><?php endif; ?>
                </a>
                <div class="up-nav-label">নিবন্ধ</div>
                <a href="<?= URLROOT ?>/user/saved_posts" class="up-nav-btn <?= $activeTab === 'saved-posts' ? 'active' : '' ?>">
                    <span><i class="fas fa-bookmark" style="width: 18px; color: #b45309;"></i> সংরক্ষিত নিবন্ধ</span>
                    <span class="up-badge"><?= (int)$postBookmarkCount ?></span>
                </a>
                <a href="<?= URLROOT ?>/user/highlights" class="up-nav-btn <?= $activeTab === 'highlights' ? 'active' : '' ?>">
                    <span><i class="fas fa-highlighter" style="width: 18px; color: #7c3aed;"></i> চিহ্নিত অংশ</span>
                    <span class="up-badge"><?= (int)$postHighlightCount ?></span>
                </a>
                <a href="<?= URLROOT ?>/user/comments" class="up-nav-btn <?= $activeTab === 'my-comments' ? 'active' : '' ?>">
                    <span><i class="fas fa-comment-dots" style="width: 18px; color: #0891b2;"></i> আমার মন্তব্য</span>
                    <?php if (count($myComments) > 0): ?><span class="up-badge"><?= count($myComments) ?></span><?php endif; ?>
                </a>
                <div class="up-nav-label">প্রশ্নোত্তর</div>
                <a href="<?= URLROOT ?>/user/questions" class="up-nav-btn <?= $activeTab === 'qa' ? 'active' : '' ?>">
                    <span><i class="fas fa-question-circle" style="width: 18px; color: #be185d;"></i> প্রশ্নোত্তর</span>
                    <span class="up-badge"><?= count($myQuestions) ?></span>
                </a>
                <?php if (!$isPreview && !empty($u['id'])): ?>
                <div class="up-nav-label">অ্যাকাউন্ট</div>
                <a href="<?= URLROOT ?>/user/profile" class="up-nav-btn <?= $activeTab === 'profile' ? 'active' : '' ?>">
                    <span><i class="fas fa-user-edit" style="width: 18px; color: #475569;"></i> প্রোফাইল</span>
                </a>
                <a href="<?= URLROOT ?>/user/settings" class="up-nav-btn <?= $activeTab === 'settings' ? 'active' : '' ?>">
                    <span><i class="fas fa-gear" style="width: 18px; color: #64748b;"></i> সেটিংস</span>
                </a>
                <div class="up-nav-label">লেখালেখি</div>
                <a href="<?= URLROOT ?>/user/author" class="up-nav-btn <?= $activeTab === 'author' ? 'active' : '' ?>">
                    <span><i class="fas fa-pen-nib" style="width: 18px; color: #0f766e;"></i> লেখক প্যানেল</span>
                    <?php if ($isAuthor): ?>
                    <span class="up-badge">লেখক</span>
                    <?php elseif (!empty($authorRequest) && ($authorRequest['status'] ?? '') === 'pending'): ?>
                    <span class="up-badge up-badge-pending">অপেক্ষমাণ</span>
                    <?php endif; ?>
                </a>
                <a href="<?= URLROOT ?>/user/my_posts" class="up-nav-btn <?= $activeTab === 'my_posts' ? 'active' : '' ?>">
                    <span><i class="fas fa-file-lines" style="width: 18px; color: #10b981;"></i> আমার লেখা</span>
                    <?php if ($isAuthor): ?><span class="up-badge"><?= count($authorMyPosts) ?></span><?php endif; ?>
                </a>
                <?php if ($isAuthor): ?>
                <a href="<?= URLROOT ?>/user/public_profile" class="up-nav-btn <?= $activeTab === 'public_profile' ? 'active' : '' ?>">
                    <span><i class="fas fa-id-card-clip" style="width: 18px; color: #2563eb;"></i> পাবলিক প্রোফাইল</span>
                </a>
                <?php endif; ?>
                <?php endif; ?>

                <div class="up-side-actions" style="border-top: 1px solid #e2e8f0; margin-top: 14px; padding-top: 10px; display: flex; flex-direction: column; gap: 0;">
                    <?php if (!$isPreview): ?>
                    <a href="<?= URLROOT ?>/user/logout" class="up-nav-btn"><span><i class="fas fa-right-from-bracket" style="width: 18px; color: #dc2626;"></i> লগআউট</span></a>
                    <?php endif; ?>
                </div>
            </aside>

            <!-- Main Content Area -->
            <main class="user-panel-main">

                <header class="up-pagehead">
                    <div>
                        <h1 class="up-pagehead-title"><i class="fas <?= $panelIcon ?>"></i> <?= htmlspecialchars($panelTitle) ?></h1>
                        <p class="up-pagehead-sub"><?= htmlspecialchars($panelSub) ?></p>
                    </div>
                    <div class="up-pagehead-actions">
                        <div class="up-notif-wrap" id="up-notif-wrap">
                            <button type="button" class="up-notif-btn<?= $notifUnread > 0 ? ' has-unread' : '' ?>" id="up-notif-btn" aria-expanded="false" aria-label="বিজ্ঞপ্তি">
                                <i class="fas fa-bell"></i>
                                <span class="up-notif-badge" id="up-notif-badge" style="<?= $notifUnread > 0 ? '' : 'display:none;' ?>"><?= $notifUnread > 99 ? '99+' : $notifUnread ?></span>
                            </button>
                            <div class="up-notif-panel" id="up-notif-panel">
                                <div class="up-notif-head">
                                    <strong><i class="fas fa-bell"></i> বিজ্ঞপ্তি</strong>
                                    <a href="<?= URLROOT ?>/user/notifications" class="up-notif-all">সব দেখুন</a>
                                </div>
                                <div class="up-notif-list" id="up-notif-list">
                                    <?php if (empty($notifications)): ?>
                                        <div class="up-notif-empty">এখনও কোনো বিজ্ঞপ্তি নেই।</div>
                                    <?php else: ?>
                                        <?php foreach (array_slice($notifications, 0, 8) as $n): ?>
                                            <a class="up-notif-item<?= empty($n['is_read']) ? ' unread' : '' ?>" href="<?= htmlspecialchars($n['link'] ?: (URLROOT . '/user/notifications')) ?>">
                                                <span class="up-notif-ic"><i class="fas <?= ($n['type'] ?? '') === 'question_answered' ? 'fa-circle-check' : 'fa-bell' ?>"></i></span>
                                                <span class="up-notif-body">
                                                    <span class="up-notif-title"><?= htmlspecialchars($n['title']) ?></span>
                                                    <?php if (!empty($n['message'])): ?><span class="up-notif-msg"><?= htmlspecialchars($n['message']) ?></span><?php endif; ?>
                                                    <span class="up-notif-time"><?= htmlspecialchars(date('d M, Y h:i A', strtotime($n['created_at']))) ?></span>
                                                </span>
                                            </a>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                        <button type="button" id="up-theme-toggle" class="up-mode-toggle" aria-pressed="false" title="ডার্ক / লাইট মোড পরিবর্তন করুন">
                            <i class="fas fa-sun"></i>
                            <span class="up-mode-track"><span class="up-mode-knob"></span></span>
                            <span class="up-mode-text">লাইট মোড</span>
                        </button>
                        <a class="up-pagehead-site" href="<?= URLROOT ?>"><i class="fas fa-arrow-up-right-from-square"></i> সাইটে যান</a>
                    </div>
                </header>

                <!-- Quran Reader (embedded public page) -->
                <div id="up-sec-quran-reader" class="up-section <?= $activeTab === 'quran-reader' ? 'active' : '' ?>">
                    <div class="up-rd-wrap">
                        <div class="up-rd-bar">
                            <div class="up-rd-bar-txt">
                                <b><i class="fas fa-quran"></i> আল-কুরআনুল কারীম</b>
                                <span>এখানেই পড়ুন — বুকমার্ক, নোট ও সর্বশেষ পঠিত অবস্থান পাবলিক পেজের সাথে স্বয়ংক্রিয়ভাবে মিলে থাকে।</span>
                            </div>
                            <div class="up-rd-bar-actions">
                                <a class="up-rd-link" href="<?= URLROOT ?>/user/bookmarks"><i class="fas fa-star"></i> আমার বুকমার্ক</a>
                                <a class="up-rd-link" href="<?= URLROOT ?>/quran" target="_blank" rel="noopener"><i class="fas fa-arrow-up-right-from-square"></i> নতুন ট্যাবে</a>
                            </div>
                        </div>
                        <div class="up-rd-body" id="up-rd-quran">
                            <?php if ($activeTab === 'quran-reader'): ?>
                                <?php require APPROOT . '/Views/inc/quran_reader.php'; ?>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <!-- Hadith Reader (embedded public page) -->
                <div id="up-sec-hadith-reader" class="up-section <?= $activeTab === 'hadith-reader' ? 'active' : '' ?>">
                    <div class="up-rd-wrap">
                        <div class="up-rd-bar">
                            <div class="up-rd-bar-txt">
                                <b><i class="fas fa-book"></i> হাদিস শরীফ</b>
                                <span>এখানেই পড়ুন — বুকমার্ক করা হাদিস পাবলিক পেজ এবং এখানে দুই জায়গাতেই দেখা যাবে।</span>
                            </div>
                            <div class="up-rd-bar-actions">
                                <a class="up-rd-link" href="<?= URLROOT ?>/user/hadith_bookmarks"><i class="fas fa-bookmark"></i> সংরক্ষিত হাদিস</a>
                                <a class="up-rd-link" href="<?= URLROOT ?>/hadith/ben-bukhari/1" target="_blank" rel="noopener"><i class="fas fa-arrow-up-right-from-square"></i> নতুন ট্যাবে</a>
                            </div>
                        </div>
                        <div class="up-rd-body" id="up-rd-hadith">
                            <?php if ($activeTab === 'hadith-reader'): ?>
                                <?php require APPROOT . '/Views/inc/hadith_reader.php'; ?>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <!-- 1. Overview Section -->
                <div id="up-sec-overview" class="up-section <?= $activeTab === 'overview' ? 'active' : '' ?>">
                    <div class="up-ov-grid">
                    <div class="up-ov-main">
                    <?php
                    $ovCards = [
                        ['href' => URLROOT . '/user/bookmarks', 'label' => 'কুরআন বুকমার্ক', 'value' => count($qBookmarks), 'color' => '#2563eb', 'icon' => 'fa-star'],
                        ['href' => URLROOT . '/user/notes', 'label' => 'ব্যক্তিগত নোট', 'value' => count($qNotes), 'color' => '#0f766e', 'icon' => 'fa-sticky-note'],
                        ['href' => URLROOT . '/user/hifz', 'label' => 'হিফয (মুখস্থ)', 'value' => count($qHifz), 'color' => '#10b981', 'icon' => 'fa-brain'],
                        ['href' => URLROOT . '/user/hadith_bookmarks', 'label' => 'সংরক্ষিত হাদিস', 'value' => count($hBookmarks), 'color' => '#3b82f6', 'icon' => 'fa-bookmark'],
                        ['href' => URLROOT . '/user/saved_posts', 'label' => 'সংরক্ষিত নিবন্ধ', 'value' => $postBookmarkCount, 'color' => '#7c3aed', 'icon' => 'fa-newspaper'],
                        ['href' => URLROOT . '/user/highlights', 'label' => 'চিহ্নিত অংশ', 'value' => $postHighlightCount, 'color' => '#ca8a04', 'icon' => 'fa-highlighter'],
                        ['href' => URLROOT . '/user/questions', 'label' => 'আমার প্রশ্ন (Q&amp;A)', 'value' => count($myQuestions), 'color' => '#db2777', 'icon' => 'fa-circle-question'],
                    ];
                    ?>
                    <div class="up-ov-stats">
                        <?php foreach ($ovCards as $c): ?>
                        <a class="up-ov-stat" href="<?= $c['href'] ?>">
                            <span class="up-ov-stat-label"><i class="fas <?= $c['icon'] ?>"></i> <?= $c['label'] ?></span>
                            <span class="up-ov-stat-value" style="color: <?= $c['color'] ?>"><?= (int)$c['value'] ?>টি</span>
                        </a>
                        <?php endforeach; ?>
                    </div>

                    <div class="up-ov-card up-hcw">
                        <div class="up-ibw-head">
                            <h3 class="up-ov-h"><i class="fas fa-moon"></i> হিজরি ক্যালেন্ডার</h3>
                            <a href="<?= URLROOT ?>/user/ibadat?view=roja" class="up-ibw-more">রোজার ক্যালেন্ডার <i class="fas fa-arrow-right"></i></a>
                        </div>
                    <div class="up-hc">
                        <div class="up-hc-nav" data-up-cal data-base="<?= URLROOT ?>/user/panel?">
                            <?php
                                $hcYear  = (int)($ibCalendar['year'] ?? 0);
                                $hcMonth = (int)($ibCalendar['month'] ?? 1);
                                if ($hcYear <= 0) { $hcYear = (int)($ibHijri['year'] ?? 1447); }
                                if ($hcMonth < 1 || $hcMonth > 12) { $hcMonth = 1; }
                                $hcMonths = \App\Helpers\IbadatHelper::HIJRI_MONTHS;
                                $hcYFrom  = max(1380, $hcYear - 10);
                                $hcYTo    = min(1520, $hcYear + 10);
                            ?>
                            <a class="up-hc-nav-btn" href="<?= URLROOT ?>/user/panel?hy=<?= (int)$ibCalendar['prev']['y'] ?>&amp;hm=<?= (int)$ibCalendar['prev']['m'] ?>" title="আগের মাস" aria-label="আগের মাস"><i class="fas fa-angle-left"></i></a>
                            <select class="up-hc-sel" data-up-hm aria-label="হিজরি মাস">
                                <?php foreach ($hcMonths as $mi => $mn): ?>
                                    <option value="<?= (int)$mi ?>" <?= (int)$mi === $hcMonth ? 'selected' : '' ?>><?= htmlspecialchars($mn) ?></option>
                                <?php endforeach; ?>
                            </select>
                            <select class="up-hc-sel up-hc-sel-year" data-up-hy aria-label="হিজরি বছর">
                                <?php for ($yy = $hcYFrom; $yy <= $hcYTo; $yy++): ?>
                                    <option value="<?= $yy ?>" <?= $yy === $hcYear ? 'selected' : '' ?>><?= \App\Helpers\IbadatHelper::bnNumber($yy) ?></option>
                                <?php endfor; ?>
                            </select>
                            <a class="up-hc-nav-btn" href="<?= URLROOT ?>/user/panel?hy=<?= (int)$ibCalendar['next']['y'] ?>&amp;hm=<?= (int)$ibCalendar['next']['m'] ?>" title="পরের মাস" aria-label="পরের মাস"><i class="fas fa-angle-right"></i></a>
                        </div><div class="up-hc-top">
                            <div class="up-hc-month">
                                <div class="up-hc-month-bn"><?= htmlspecialchars($ibCalendar['month_name'] ?: '—') ?></div>
                                <div class="up-hc-month-ar" dir="rtl"><?= htmlspecialchars($ibCalendar['month_ar'] ?: '') ?></div>
                            </div>
                            <div class="up-hc-year">
                                <strong><?= htmlspecialchars($ibCalendar['year_bn'] ?: '') ?></strong>
                                <small>হিজরি</small>
                            </div>
                        </div>
                        <div class="up-hc-today">
                            <span class="up-hc-today-d"><?= htmlspecialchars($ibHijri['day_bn'] ?? '') ?></span>
                            <span class="up-hc-today-info">
                                <b><?= htmlspecialchars($ibCalendar['month_name'] ?: '') ?> <?= htmlspecialchars($ibCalendar['year_bn'] ?: '') ?> হিজরি</b>
                                <em><?= htmlspecialchars($ibTodayLbl) ?></em>
                                <i><?= htmlspecialchars(date('l, j F Y')) ?></i>
                            </span>
                            <?php if (!empty($ibHijri['today_fast'])): ?>
                                <span class="up-hc-tag" style="background: <?= $ibHijri['today_fast']['color'] ?>1f; color: <?= $ibHijri['today_fast']['color'] ?>;"><?= htmlspecialchars($ibHijri['today_fast']['label']) ?></span>
                            <?php endif; ?>
                        </div>
                        <div class="up-hc-grid">
                            <?php foreach ($ibWeekdays as $wd): ?><div class="up-hc-wd"><?= htmlspecialchars($wd) ?></div><?php endforeach; ?>
                            <?php foreach ($ibCalendar['cells'] as $cell): ?>
                                <?php if (!empty($cell['empty'])): ?>
                                    <div class="up-hc-cell empty"></div>
                                <?php else: ?>
                                    <div class="up-hc-cell <?= !empty($cell['is_today']) ? 'today' : '' ?>" title="<?= htmlspecialchars($cell['greg']) ?><?= !empty($cell['fast']) ? ' — ' . htmlspecialchars($cell['fast']['label']) : '' ?>">
                                        <span class="up-hc-h"><?= htmlspecialchars($cell['day_bn']) ?></span>
                                        <span class="up-hc-en"><?= $cell['greg_day'] ?></span>
                                        <span class="up-hc-bn"><?= \App\Helpers\IbadatHelper::bnNumber($cell['greg_day']) ?></span>
                                        <?php if (!empty($cell['fast'])): ?><i class="up-hc-dot" style="background: <?= $cell['fast']['color'] ?>;"></i><?php endif; ?>
                                    </div>
                                <?php endif; ?>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    </div>

                    <div class="up-ov-strip">
                        <div class="up-ov-strip-item">
                            <div class="up-ov-strip-ico"><i class="fas fa-fire"></i></div>
                            <div>
                                <div class="up-ov-strip-title">টানা <?= (int)$readStreak ?> দিন সক্রিয়</div>
                                <div class="up-ov-strip-sub"><?= $activeToday ? 'আজকের কার্যক্রম সম্পন্ন হয়েছে ✅' : 'আজ এখনো কিছু করেননি — এক আয়াত পড়েই শুরু করুন' ?></div>
                            </div>
                        </div>
                        <div class="up-ov-strip-item up-ov-strip-grow">
                            <div style="width:100%;">
                                <div class="up-ov-strip-title">হিফয অগ্রগতি — <?= (int)$quranHifzCount ?> / <?= (int)$quranTotalAyahs ?> আয়াত (<?= rtrim(rtrim(number_format($quranProgressPct, 2), '0'), '.') ?>%)</div>
                                <div class="up-ov-bar"><span style="width: <?= max(0.6, min(100, $quranProgressPct)) ?>%"></span></div>
                                <div class="up-ov-strip-sub"><?= (int)$quranTouched ?>টি আয়াতে সক্রিয় (বুকমার্ক / নোট / হিফয)</div>
                            </div>
                        </div>
                    </div>

                    <?php if ($notifUnread > 0): ?>
                    <a class="up-ov-alert" href="<?= URLROOT ?>/user/notifications">
                        <i class="fas fa-bell"></i>
                        <span>আপনার <strong><?= (int)$notifUnread ?></strong>টি নতুন বিজ্ঞপ্তি অপেক্ষা করছে</span>
                        <i class="fas fa-arrow-right"></i>
                    </a>
                    <?php endif; ?>

                    <?php if ($qLastRead): ?>
                    <div style="background: #fffbeb; border: 1px solid #fcd34d; border-radius: 14px; padding: 14px 20px; margin-bottom: 20px; display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 10px;">
                        <div style="font-weight: 700; color: #b45309;"><i class="fas fa-history"></i> সর্বশেষ পঠিত: <?= htmlspecialchars($qLastRead['surahName'] ?: ('সূরা ' . $qLastRead['surah'])) ?> — আয়াত <?= (int)$qLastRead['ayah'] ?></div>
                        <a href="<?= URLROOT ?>/quran/<?= (int)$qLastRead['surah'] ?>/<?= (int)$qLastRead['ayah'] ?>" style="background: #f59e0b; color: #0f172a; padding: 7px 16px; border-radius: 20px; font-weight: 800; text-decoration: none; font-size: 0.86rem;">পড়া চালিয়ে যান</a>
                    </div>
                    <?php endif; ?>

                    <div class="up-ov-card">
                        <h3 class="up-ov-h"><i class="fas fa-clock-rotate-left"></i> সাম্প্রতিক কার্যক্রম</h3>
                        <?php if (empty($activityTimeline)): ?>
                            <p class="up-ov-empty">এখনো কোনো কার্যক্রম নেই। কুরআন পড়া বা সংরক্ষিত নিবন্ধ করে শুরু করুন।</p>
                        <?php else: ?>
                            <ul class="up-tl">
                                <?php foreach ($activityTimeline as $act): ?>
                                <li>
                                    <span class="up-tl-dot" style="background: <?= htmlspecialchars($act['color']) ?>"><i class="fas <?= htmlspecialchars($act['icon']) ?>"></i></span>
                                    <a class="up-tl-body" href="<?= htmlspecialchars($act['link']) ?>">
                                        <span class="up-tl-text"><?= htmlspecialchars($act['text']) ?></span>
                                        <span class="up-tl-time"><?= date('d M Y, h:i A', (int)$act['ts']) ?></span>
                                    </a>
                                </li>
                                <?php endforeach; ?>
                            </ul>
                        <?php endif; ?>
                    </div>

                    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 18px; margin-bottom: 20px;">
                        <div style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 16px; padding: 18px;">
                            <h3 style="margin: 0 0 12px; font-size: 1.05rem; font-weight: 800; color: #b45309;"><i class="fas fa-star"></i> সাম্প্রতিক কুরআন বুকমার্ক</h3>
                            <?php if (empty($qBookmarks)): ?>
                                <p style="color: #64748b; font-size: 0.88rem;">এখনো কোনো কুরআন আয়াত বুকমার্ক করা হয়নি।</p>
                            <?php else: foreach (array_slice($qBookmarks, 0, 5, true) as $k => $bm): list($s, $a) = array_map('intval', explode(':', $k)); ?>
                                <div style="padding: 9px 12px; background: #f8fafc; border-radius: 9px; margin-bottom: 8px; display: flex; justify-content: space-between; align-items: center;">
                                    <a href="<?= URLROOT ?>/quran/<?= $s ?>/<?= $a ?>" style="color: #0f766e; font-weight: 700; text-decoration: none;"><?= htmlspecialchars($bm['surahName'] ?: ('সূরা ' . $s)) ?> (<?= $s ?>:<?= $a ?>)</a>
                                    <i class="fas fa-arrow-right" style="color: #059669; font-size: 0.8rem;"></i>
                                </div>
                            <?php endforeach; endif; ?>
                        </div>
                        <div style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 16px; padding: 18px;">
                            <h3 style="margin: 0 0 12px; font-size: 1.05rem; font-weight: 800; color: #1d4ed8;"><i class="fas fa-bookmark"></i> সাম্প্রতিক সংরক্ষিত হাদিস</h3>
                            <?php if (empty($hBookmarks)): ?>
                                <p style="color: #64748b; font-size: 0.88rem;">এখনো কোনো সংরক্ষিত হাদিস করা হয়নি।</p>
                            <?php else: foreach (array_slice($hBookmarks, 0, 5) as $hb): ?>
                                <div style="padding: 9px 12px; background: #f8fafc; border-radius: 9px; margin-bottom: 8px; display: flex; justify-content: space-between; align-items: center;">
                                    <a href="<?= URLROOT ?>/hadith/<?= urlencode($hb['book_key']) ?>/1" style="color: #1d4ed8; font-weight: 700; text-decoration: none;"><?= htmlspecialchars($hb['book_name'] ?: $hb['book_key']) ?> — #<?= htmlspecialchars($hb['hadith_num']) ?></a>
                                    <i class="fas fa-arrow-right" style="color: #2563eb; font-size: 0.8rem;"></i>
                                </div>
                            <?php endforeach; endif; ?>
                        </div>
                    </div>

                    <?php if (!empty($postBookmarks)): ?>
                    <div class="up-ov-card">
                        <h3 class="up-ov-h"><i class="fas fa-bookmark"></i> বুকমার্ক করা আর্টিকেল</h3>
                        <div class="up-ov-posts">
                            <?php foreach (array_slice($postBookmarks, 0, 3) as $pb): ?>
                            <a class="up-ov-post" href="<?= URLROOT ?>/<?= rawurlencode((string)$pb['slug']) ?>">
                                <span class="up-ov-post-t"><?= htmlspecialchars((string)$pb['title']) ?></span>
                                <span class="up-ov-post-d"><?= htmlspecialchars(substr((string)($pb['bookmarked_at'] ?? ''), 0, 10)) ?></span>
                            </a>
                            <?php endforeach; ?>
                        </div>
                        <a class="up-ov-more" href="<?= URLROOT ?>/user/saved_posts">সব বুকমার্ক দেখুন <i class="fas fa-arrow-right"></i></a>
                    </div>
                    <?php endif; ?>

                    <?php if (!empty($recentPosts)): ?>
                        <div class="up-ov-card">
                            <h3 class="up-ov-h"><i class="fas fa-newspaper"></i> সাম্প্রতিক প্রকাশিত লেখা</h3>
                            <p class="up-ov-sub">সাইটে সর্বশেষ প্রকাশিত <?= count($recentPosts) ?>টি লেখা</p>
                            <div class="up-ov-posts">
                                <?php foreach ($recentPosts as $rp): ?>
                                <a class="up-ov-post" href="<?= URLROOT ?>/<?= rawurlencode((string)$rp['slug']) ?>">
                                    <span class="up-ov-post-t"><?= htmlspecialchars((string)$rp['title']) ?></span>
                                    <span class="up-ov-post-d"><?= htmlspecialchars(substr((string)($rp['created_at'] ?? ''), 0, 10)) ?></span>
                                </a>
                                <?php endforeach; ?>
                            </div>
                            <a class="up-ov-more" href="<?= URLROOT ?>/blog">সব লেখা দেখুন <i class="fas fa-arrow-right"></i></a>
                        </div>
                        <?php endif; ?>

                    <?php if (!$isPreview && !empty($u['id'])): ?>
                    <div style="background: #ffffff; border: 1px solid #fbcfe8; border-radius: 16px; padding: 20px; margin-bottom: 20px;">
                        <h3 style="margin: 0 0 12px; font-size: 1.12rem; font-weight: 800; color: #be185d;"><i class="fas fa-pen-to-square"></i> সরাসরি প্রশ্ন করুন (Q&amp;A)</h3>
                        <form method="POST">
                            <?= csrf_field() ?>
                            <input type="hidden" name="action" value="ask_question">
                            <div style="display: flex; gap: 12px; flex-wrap: wrap; margin-bottom: 10px;">
                                <select name="category_id" style="width: 100%; max-width: 300px; padding: 9px 12px; border-radius: 8px; border: 1px solid #cbd5e1; background: #ffffff; color: #0f172a; font-family: 'Hind Siliguri', sans-serif;">
                                    <option value="">সাধারণ বিষয়</option>
                                    <?php foreach ($questionCategories as $cat): ?>
                                        <option value="<?= (int)$cat['id'] ?>"><?= htmlspecialchars($cat['name']) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <textarea name="question" rows="3" required minlength="10" placeholder="আপনার দ্বীনি বা বিষয়ভিত্তিক প্রশ্নটি এখানে লিখুন (কমপক্ষে ১০ অক্ষর)..." style="width: 100%; padding: 10px 12px; border-radius: 8px; border: 1px solid #cbd5e1; background: #ffffff; color: #0f172a; box-sizing: border-box; font-family: 'Hind Siliguri', sans-serif; margin-bottom: 10px;"></textarea>
                            <button type="submit" style="background: linear-gradient(135deg, #10b981, #059669); color: #fff; border: none; padding: 9px 20px; border-radius: 8px; font-weight: 800; cursor: pointer;"><i class="fas fa-paper-plane"></i> প্রশ্ন জমা দিন</button>
                        </form>
                    </div>
                    <?php endif; ?>

                    <div style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 16px; padding: 20px;">
                        <h3 style="margin: 0 0 12px; font-size: 1.12rem; font-weight: 800; color: #b45309;"><i class="fas fa-comments"></i> আমার প্রশ্ন ও প্রাপ্ত উত্তরসমূহ (<?= count($myQuestions) ?>টি)</h3>
                        <?php if (empty($myQuestions)): ?>
                            <p style="color: #64748b; font-size: 0.9rem;">আপনি এখনো কোনো প্রশ্ন করেননি।</p>
                        <?php else: foreach ($myQuestions as $mq): $isAns = (($mq['status'] ?? '') === 'answered' && !empty($mq['answer'])); ?>
                            <div style="background: #f8fafc; border: 1px solid <?= $isAns ? '#cbd5e1' : '#fcd34d' ?>; border-radius: 10px; padding: 12px 14px; margin-bottom: 10px;">
                                <div style="display: flex; justify-content: space-between; align-items: center; gap: 8px; margin-bottom: 6px;">
                                    <span style="font-size: 0.78rem; color: #475569; font-weight: 700;"><?= htmlspecialchars($mq['category_name'] ?: 'সাধারণ') ?> • <?= htmlspecialchars($mq['created_at'] ?? '') ?></span>
                                    <span style="background: <?= $isAns ? '#dcfce7' : '#fef3c7' ?>; color: <?= $isAns ? '#166534' : '#92400e' ?>; padding: 2px 10px; border-radius: 12px; font-size: 0.75rem; font-weight: 800;">
                                        <?= $isAns ? 'উত্তর পাওয়া গেছে' : 'অপেক্ষমান' ?>
                                    </span>
                                </div>
                                <div style="font-size: 0.95rem; font-weight: 700; color: #0f172a; margin-bottom: 6px;">প্রশ্ন: <?= htmlspecialchars($mq['question']) ?></div>
                                <?php if ($isAns): ?>
                                    <div style="background: #f0fdf4; border-left: 3px solid #10b981; padding: 9px 12px; border-radius: 8px; font-size: 0.9rem; color: #475569; line-height: 1.65;">
                                        <strong style="color: #0f766e;">উত্তর:</strong> <?= strip_tags($mq['answer'], '<p><br><b><strong><i><ul><ol><li>') ?>
                                    </div>
                                <?php endif; ?>
                            </div>
                        <?php endforeach; endif; ?>
                    </div>
                    </div><!-- /.up-ov-main -->

                    <aside class="up-ov-side">
                    <?php
                    $pTimes  = $prayer['times'] ?? [];
                    $pLabels = $prayer['labels'] ?? [];
                    $pRows   = ['fajr', 'dhuhr', 'asr', 'maghrib', 'isha'];
                    $pAux    = ['imsak', 'sunrise', 'sunset'];
                    $pFmt = function ($hm) {
                        if (!$hm || !preg_match('/^\d{1,2}:\d{2}$/', (string)$hm)) return '—';
                        $t = strtotime('1970-01-01 ' . $hm . ':00');
                        return $t ? date('g:i A', $t) : $hm;
                    };
                    ?>
                    <div class="up-clock-card" id="up-clock-card">
                        <div class="up-clock-top">
                            <span class="up-clock-place"><i class="fas fa-location-dot"></i> বাংলাদেশ সময়</span>
                            <span class="up-clock-tz">ঢাকা • GMT+6</span>
                        </div>
                        <div class="up-clock-time" id="up-clock-time">--:--:--</div>
                        <div class="up-clock-bottom">
                            <span id="up-clock-date">—</span>
                            <span class="up-clock-period" id="up-clock-period"></span>
                        </div>
                    </div>
                    <div class="up-prayer-card" id="up-prayer-card" data-api="<?= URLROOT ?>/api/prayer_times">
                        <div class="up-prayer-head">
                            <div>
                                <div class="up-prayer-title"><i class="fas fa-mosque"></i> নামাজের সময়সূচি</div>
                                <div class="up-prayer-sub" id="up-prayer-sub">
                                    <?= htmlspecialchars((string)($prayer['city'] ?? 'ঢাকা')) ?><?= !empty($prayer['country']) ? ', ' . htmlspecialchars((string)$prayer['country']) : '' ?>
                                    <?= !empty($prayer['date']) ? ' • ' . htmlspecialchars((string)$prayer['date']) : '' ?>
                                </div>
                            </div>
                            <span class="up-prayer-live" id="up-prayer-live"><span class="up-prayer-dot"></span> লাইভ</span>
                        </div>

                        <div class="up-prayer-next">
                            <span class="up-prayer-next-label">পরবর্তী ওয়াক্ত</span>
                            <span class="up-prayer-next-name" id="up-prayer-next-name">—</span>
                            <span class="up-prayer-next-count" id="up-prayer-next-count">—</span>
                        </div>

                        <ul class="up-prayer-list" id="up-prayer-list">
                            <?php foreach ($pRows as $key): ?>
                            <li data-key="<?= $key ?>">
                                <span class="up-prayer-name">
                                    <i class="fas <?= $key === 'imsak' ? 'fa-utensils' : ($key === 'maghrib' ? 'fa-moon' : ($key === 'sunrise' ? 'fa-sun' : ($key === 'sunset' ? 'fa-cloud-sun' : 'fa-clock'))) ?>"></i>
                                    <?= htmlspecialchars($pLabels[$key] ?? $key) ?>
                                </span>
                                <span class="up-prayer-time"><?= htmlspecialchars($pFmt($pTimes[$key] ?? '')) ?></span>
                            </li>
                            <?php endforeach; ?>
                        </ul>

                        <div class="up-prayer-aux" id="up-prayer-aux">
                            <?php foreach ($pAux as $key): ?>
                            <div class="up-prayer-aux-item" data-key="<?= $key ?>">
                                <span class="up-prayer-aux-lbl"><i class="fas <?= $key === 'imsak' ? 'fa-utensils' : ($key === 'sunrise' ? 'fa-sun' : 'fa-cloud-sun') ?>"></i> <?= htmlspecialchars($pLabels[$key] ?? $key) ?></span>
                                <span class="up-prayer-aux-time"><?= htmlspecialchars($pFmt($pTimes[$key] ?? '')) ?></span>
                            </div>
                            <?php endforeach; ?>
                        </div>

                        <div class="up-prayer-foot">
                            <span id="up-prayer-hijri"><?= htmlspecialchars((string)($prayer['hijri'] ?? '')) ?></span>
                            <button type="button" id="up-prayer-refresh" title="সর্বশেষ সময়সূচি আনুন"><i class="fas fa-rotate"></i></button>
                        </div>
                    </div>

                    <?php
                    $ibWeek = $ibReports['weekly'] ?? null;
                    $ibWeekPct = (int)($ibWeek['prayer']['pct'] ?? 0);
                    $ibWeekDone = (int)($ibWeek['prayer']['done'] ?? 0);
                    $ibWeekExp = (int)($ibWeek['prayer']['expected'] ?? 0);
                    ?>
                    <div class="up-ov-card up-ibw">
                        <div class="up-ibw-head">
                            <h3 class="up-ov-h"><i class="fas fa-hands-praying"></i> ইবাদতের অগ্রগতি</h3>
                            <a href="<?= URLROOT ?>/user/ibadat?view=report" class="up-ibw-more">রিপোর্ট <i class="fas fa-arrow-right"></i></a>
                        </div>

<div class="up-ibw-sect">
                            <div class="up-ibw-lbl">আজকের নামাজ <span><?= \App\Helpers\IbadatHelper::bnNumber($ibDoneToday) ?>/৫</span></div>
                            <div class="up-ibw-pills">
                                <?php foreach ($ibPrayerNames as $pk => $plabel): $pdone = !empty($ibPrayers[$pk]); ?>
                                    <a href="<?= URLROOT ?>/user/ibadat?view=namaz" class="up-ibw-pill <?= $pdone ? 'done' : '' ?>" title="<?= htmlspecialchars($plabel) ?>">
                                        <i class="fas <?= $pdone ? 'fa-circle-check' : 'fa-circle' ?>"></i>
                                        <span><?= htmlspecialchars($plabel) ?></span>
                                    </a>
                                <?php endforeach; ?>
                            </div>
                        </div>

                        <div class="up-ibw-row">
                            <a href="<?= URLROOT ?>/user/ibadat?view=roja" class="up-ibw-box">
                                <span class="up-ibw-box-lbl"><i class="fas fa-moon"></i> আজকের রোজা</span>
                                <span class="up-ibw-box-val <?= $ibFast === 'fasted' ? 'ok' : '' ?>">
                                    <?= $ibFast === 'fasted' ? 'রেখেছি' : ($ibFast === 'missed' ? 'কাজা' : ($ibFast === 'excused' ? 'ওজর' : 'হিসাব নেই')) ?>
                                </span>
                            </a>
                            <a href="<?= URLROOT ?>/user/ibadat?view=zikir" class="up-ibw-box">
                                <span class="up-ibw-box-lbl"><i class="fas fa-circle-dot"></i> আজকের জিকির</span>
                                <span class="up-ibw-box-val amber"><?= \App\Helpers\IbadatHelper::bnNumber((int)($ibDhikr['total'] ?? 0)) ?> বার</span>
                            </a>
                        </div>

                        <div class="up-ibw-sect">
                        <div class="up-ibw-lbl">দৈনিক নামাজ <span><?= \App\Helpers\IbadatHelper::bnNumber($ibDoneToday) ?>/৫</span></div>
                        <div class="up-ibw-bar"><span style="width: <?= (int)round(($ibDoneToday / 5) * 100) ?>%"></span></div>
                        <div class="up-ibw-bar-lbl">আজ <?= \App\Helpers\IbadatHelper::bnNumber((int)round(($ibDoneToday / 5) * 100)) ?>% সম্পন্ন · সাপ্তাহিক <?= \App\Helpers\IbadatHelper::bnNumber($ibWeekPct) ?>%</div>
                        </div>
                    </div>
                    <div class="up-ov-card">
                        <h3 class="up-ov-h"><i class="fas fa-bolt"></i> দ্রুত লিংক</h3>
                        <div class="up-quick">
                            <a href="<?= URLROOT ?>/quran/1/1"><i class="fas fa-book-open"></i> কুরআন পড়ুন</a>
                            <a href="<?= URLROOT ?>/hadith"><i class="fas fa-book"></i> হাদিস পড়ুন</a>
                            <a href="<?= URLROOT ?>/ask"><i class="fas fa-circle-question"></i> প্রশ্ন করুন</a>
                            <a href="<?= URLROOT ?>/prayer_times"><i class="fas fa-mosque"></i> নামাজের সময়</a>
                            <a href="<?= URLROOT ?>/user/profile"><i class="fas fa-user-pen"></i> প্রোফাইল</a>
                            <a href="<?= URLROOT ?>/user/notifications"><i class="fas fa-bell"></i> বিজ্ঞপ্তি</a>
                        </div>
                    </div>

                    <div class="up-ov-card">
                        <h3 class="up-ov-h"><i class="fas fa-id-card"></i> প্রোফাইল সম্পূর্ণতা</h3>
                        <div class="up-pc-row">
                            <span class="up-pc-pct"><?= (int)$profileCompleteness ?>%</span>
                            <div class="up-ov-bar"><span style="width: <?= (int)$profileCompleteness ?>%"></span></div>
                        </div>
                        <?php if ($profileCompleteness < 100 && !empty($profileMissing)): ?>
                            <p class="up-ov-empty">বাকি আছে: <?= htmlspecialchars(implode(', ', $profileMissing)) ?></p>
                            <a class="up-ov-more" href="<?= URLROOT ?>/user/profile">প্রোফাইল সম্পূর্ণ করুন <i class="fas fa-arrow-right"></i></a>
                        <?php else: ?>
                            <p class="up-ov-empty">আপনার প্রোফাইল সম্পূর্ণ ✅</p>
                        <?php endif; ?>
                    </div>
                    </aside>
                    </div><!-- /.up-ov-grid -->
                </div>

                <!-- 2. Quran Bookmarks Section -->
                <div id="up-sec-quran-bookmarks" class="up-section <?= $activeTab === 'quran-bookmarks' ? 'active' : '' ?>">
                    <div style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 16px; padding: 22px;">
                        <h2 style="margin: 0 0 16px; font-size: 1.2rem; font-weight: 800; color: #b45309;"><i class="fas fa-star"></i> কুরআন বুকমার্ক তালিকা (<?= count($qBookmarks) ?>টি)</h2>
                        <?php if (empty($qBookmarks)): ?>
                            <p style="color: #64748b;">কোনো কুরআন বুকমার্ক পাওয়া যায়নি। <a href="<?= URLROOT ?>/quran" style="color: #0f766e;">কুরআন পেজ থেকে বুকমার্ক করুন</a>।</p>
                        <?php else: foreach ($qBookmarks as $k => $bm): list($s, $a) = array_map('intval', explode(':', $k)); ?>
                            <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 10px; padding: 12px 14px; margin-bottom: 10px; display: flex; justify-content: space-between; align-items: center; gap: 10px;">
                                <a href="<?= URLROOT ?>/quran/<?= $s ?>/<?= $a ?>" style="color: #0f766e; font-weight: 800; text-decoration: none;">
                                    <?= htmlspecialchars($bm['surahName'] ?: ('সূরা ' . $s)) ?> — আয়াত <?= $a ?>
                                </a>
                                <?php if (!$isPreview): ?>
                                <form method="POST" style="margin:0;">
                                    <?= csrf_field() ?>
                                    <input type="hidden" name="action" value="delete_quran_bm">
                                    <input type="hidden" name="surah_num" value="<?= $s ?>">
                                    <input type="hidden" name="ayah_num" value="<?= $a ?>">
                                    <button type="submit" style="background: #fef2f2; border: 1px solid #fecaca; color: #b91c1c; border-radius: 6px; padding: 4px 10px; cursor: pointer; font-size: 0.78rem;">মুছুন</button>
                                </form>
                                <?php endif; ?>
                            </div>
                        <?php endforeach; endif; ?>
                    </div>
                </div>

                <!-- 3. Quran Notes Section -->
                <div id="up-sec-quran-notes" class="up-section <?= $activeTab === 'quran-notes' ? 'active' : '' ?>">
                    <div style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 16px; padding: 22px;">
                        <h2 style="margin: 0 0 16px; font-size: 1.2rem; font-weight: 800; color: #0f766e;"><i class="fas fa-sticky-note"></i> ব্যক্তিগত আয়াত নোট (<?= count($qNotes) ?>টি)</h2>
                        <?php if (empty($qNotes)): ?>
                            <p style="color: #64748b;">কোনো ব্যক্তিগত নোট সংরক্ষিত নেই।</p>
                        <?php else: foreach ($qNotes as $k => $nt): list($s, $a) = array_map('intval', explode(':', $k)); ?>
                            <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 10px; padding: 12px 14px; margin-bottom: 10px;">
                                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 6px;">
                                    <a href="<?= URLROOT ?>/quran/<?= $s ?>/<?= $a ?>" style="color: #b45309; font-weight: 800; text-decoration: none;">সূরা <?= $s ?> : আয়াত <?= $a ?></a>
                                    <?php if (!$isPreview): ?>
                                    <form method="POST" style="margin:0;">
                                        <?= csrf_field() ?>
                                        <input type="hidden" name="action" value="delete_quran_note">
                                        <input type="hidden" name="surah_num" value="<?= $s ?>">
                                        <input type="hidden" name="ayah_num" value="<?= $a ?>">
                                        <button type="submit" style="background: #fef2f2; border: 1px solid #fecaca; color: #b91c1c; border-radius: 6px; padding: 3px 9px; cursor: pointer; font-size: 0.76rem;">মুছুন</button>
                                    </form>
                                    <?php endif; ?>
                                </div>
                                <div style="color: #334155; font-size: 0.92rem; line-height: 1.6;"><?= htmlspecialchars($nt) ?></div>
                            </div>
                        <?php endforeach; endif; ?>
                    </div>
                </div>

                <!-- 4. Hifz Section -->
                <div id="up-sec-quran-hifz" class="up-section <?= $activeTab === 'quran-hifz' ? 'active' : '' ?>">
                    <div style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 16px; padding: 22px;">
                        <h2 style="margin: 0 0 16px; font-size: 1.2rem; font-weight: 800; color: #059669;"><i class="fas fa-brain"></i> হিফয (মুখস্থ) অগ্রগতি (<?= count($qHifz) ?>টি আয়াত)</h2>
                        <?php if (empty($qHifz)): ?>
                            <p style="color: #64748b;">এখনো কোনো আয়াত মুখস্থ হিসেবে চিহ্নিত করা হয়নি।</p>
                        <?php else: ?>
                            <div style="display: flex; flex-wrap: wrap; gap: 10px;">
                                <?php foreach (array_keys($qHifz) as $hk): list($s, $a) = array_map('intval', explode(':', $hk)); ?>
                                    <a href="<?= URLROOT ?>/quran/<?= $s ?>/<?= $a ?>" style="background: #ecfdf5; border: 1px solid #10b981; color: #065f46; padding: 7px 14px; border-radius: 18px; font-size: 0.86rem; font-weight: 700; text-decoration: none;">
                                        সূরা <?= $s ?> : আয়াত <?= $a ?>
                                    </a>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- 5. Hadith Bookmarks Section -->
                <div id="up-sec-hadith-bookmarks" class="up-section <?= $activeTab === 'hadith-bookmarks' ? 'active' : '' ?>">
                    <div style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 16px; padding: 22px;">
                        <h2 style="margin: 0 0 16px; font-size: 1.2rem; font-weight: 800; color: #1d4ed8;"><i class="fas fa-bookmark"></i> সেভকৃত হাদিস (<?= count($hBookmarks) ?>টি)</h2>
                        <?php if (empty($hBookmarks)): ?>
                            <p style="color: #64748b;">এখনো কোনো সংরক্ষিত হাদিস করা হয়নি।</p>
                        <?php else: foreach ($hBookmarks as $hb): ?>
                            <div style="background: #f8fafc; border: 1px solid #bfdbfe; border-radius: 10px; padding: 14px; margin-bottom: 10px;">
                                <div style="display: flex; justify-content: space-between; align-items: center; gap: 8px;">
                                    <a href="<?= URLROOT ?>/hadith/<?= urlencode($hb['book_key']) ?>/1" style="color: #1d4ed8; font-weight: 800; text-decoration: none;">
                                        <?= htmlspecialchars($hb['book_name'] ?: $hb['book_key']) ?> — হাদিস #<?= htmlspecialchars($hb['hadith_num']) ?>
                                    </a>
                                    <?php if (!$isPreview): ?>
                                    <form method="POST" style="margin:0;">
                                        <?= csrf_field() ?>
                                        <input type="hidden" name="action" value="delete_hadith_bm">
                                        <input type="hidden" name="id" value="<?= (int)$hb['id'] ?>">
                                        <button type="submit" style="background: #fef2f2; border: 1px solid #fecaca; color: #b91c1c; border-radius: 6px; padding: 4px 10px; cursor: pointer; font-size: 0.78rem;">মুছুন</button>
                                    </form>
                                    <?php endif; ?>
                                </div>
                                <?php if (!empty($hb['hadith_text'])): ?>
                                <div style="margin-top: 6px; font-size: 0.86rem; color: #475569; line-height: 1.6;"><?= htmlspecialchars(mb_substr($hb['hadith_text'], 0, 220)) ?>...</div>
                                <?php endif; ?>
                            </div>
                        <?php endforeach; endif; ?>
                    </div>
                </div>

                <!-- Article bookmarks -->
                <div id="up-sec-saved-posts" class="up-section <?= $activeTab === 'saved-posts' ? 'active' : '' ?>">
                    <div class="up-art-card">
                        <h2 class="up-art-title" style="color: #b45309;"><i class="fas fa-bookmark"></i> বুকমার্ক করা আর্টিকেল (<?= count($postBookmarks) ?>টি)</h2>
                        <?php if (empty($postBookmarks)): ?>
                            <p style="color: #64748b; margin: 0;">এখনো কোনো সংরক্ষিত নিবন্ধ করা হয়নি। আর্টিকেল পড়ার সময় উপরের <strong>বুকমার্ক</strong> বাটনে চাপ দিলে সেটি এখানে জমা হবে।</p>
                        <?php else: foreach ($postBookmarks as $pb): ?>
                            <div class="up-art-row">
                                <div class="up-art-row-main">
                                    <a class="up-art-link" href="<?= URLROOT ?>/p/<?= (int)$pb['post_id'] ?>"><?= htmlspecialchars($pb['title']) ?></a>
                                    <?php if (!empty($pb['excerpt'])): ?>
                                    <div class="up-art-excerpt"><?= htmlspecialchars(mb_substr(strip_tags($pb['excerpt']), 0, 180)) ?><?= mb_strlen(strip_tags($pb['excerpt'])) > 180 ? '…' : '' ?></div>
                                    <?php endif; ?>
                                    <div class="up-art-meta"><i class="fas fa-clock"></i> <?= htmlspecialchars(date('d M, Y', strtotime($pb['bookmarked_at']))) ?> তারিখে সেভ করা</div>
                                </div>
                                <?php if (!$isPreview): ?>
                                <form method="POST" style="margin:0;">
                                    <?= csrf_field() ?>
                                    <input type="hidden" name="action" value="delete_post_bm">
                                    <input type="hidden" name="post_id" value="<?= (int)$pb['post_id'] ?>">
                                    <button type="submit" class="up-art-del">মুছুন</button>
                                </form>
                                <?php endif; ?>
                            </div>
                        <?php endforeach; endif; ?>
                    </div>
                </div>

                <!-- Saved text highlights -->
                <div id="up-sec-highlights" class="up-section <?= $activeTab === 'highlights' ? 'active' : '' ?>">
                    <div class="up-art-card">
                        <h2 class="up-art-title" style="color: #7c3aed;"><i class="fas fa-highlighter"></i> চিহ্নিত অংশ (<?= count($postHighlights) ?>টি)</h2>
                        <p style="color: #64748b; font-size: 0.88rem; margin: 0 0 14px;">আর্টিকেলের ভেতরে লেখা সিলেক্ট করে “এই অংশ মার্ক করুন” চাপলে সেই লাইনগুলো এখানে জমা থাকে। পোস্ট থেকে ওই লেখা মুছে গেলে মার্কটি স্বয়ংক্রিয়ভাবে বাদ পড়ে যায়।</p>
                        <?php if (empty($postHighlights)): ?>
                            <p style="color: #64748b; margin: 0;">এখনো কোনো অংশ মার্ক করা হয়নি।</p>
                        <?php else: foreach ($postHighlights as $hl): ?>
                            <div class="up-art-row">
                                <div class="up-art-row-main">
                                    <a class="up-art-link" href="<?= URLROOT ?>/p/<?= (int)$hl['post_id'] ?>"><?= htmlspecialchars($hl['title']) ?></a>
                                    <blockquote class="up-art-quote"><?= nl2br(htmlspecialchars($hl['quote'])) ?></blockquote>
                                    <div class="up-art-meta"><i class="fas fa-clock"></i> <?= htmlspecialchars(date('d M, Y', strtotime($hl['created_at']))) ?></div>
                                </div>
                                <?php if (!$isPreview): ?>
                                <form method="POST" style="margin:0;">
                                    <?= csrf_field() ?>
                                    <input type="hidden" name="action" value="delete_post_highlight">
                                    <input type="hidden" name="id" value="<?= (int)$hl['id'] ?>">
                                    <button type="submit" class="up-art-del">মুছুন</button>
                                </form>
                                <?php endif; ?>
                            </div>
                        <?php endforeach; endif; ?>
                    </div>
                </div>

                <!-- 5b. Notifications Section -->
                <div id="up-sec-notifications" class="up-section <?= $activeTab === 'notifications' ? 'active' : '' ?>">
                    <div style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 16px; padding: 20px 22px; margin-bottom: 20px; display: flex; align-items: center; justify-content: space-between; gap: 12px; flex-wrap: wrap;">
                        <div>
                            <h2 style="margin: 0; font-size: 1.15rem; font-weight: 800; color: #b45309;"><i class="fas fa-bell"></i> আপনার বিজ্ঞপ্তি</h2>
                            <p style="margin: 4px 0 0; font-size: 0.86rem; color: #64748b;">
                                <?= $notifUnread > 0 ? ($notifUnread . 'টি অপঠিত বিজ্ঞপ্তি আছে') : 'সব বিজ্ঞপ্তি পঠিত' ?>
                            </p>
                        </div>
                        <?php if ($notifUnread > 0): ?>
                        <form action="<?= URLROOT ?>/user/notifications" method="POST" style="margin: 0;">
                            <?= csrf_field() ?>
                            <input type="hidden" name="action" value="mark_notifications_read">
                            <button type="submit" style="background: #0f766e; color: #fff; border: none; padding: 9px 16px; border-radius: 10px; font-weight: 700; font-size: 0.86rem; cursor: pointer; font-family: 'Hind Siliguri', sans-serif;">
                                <i class="fas fa-check-double"></i> সব পঠিত করুন
                            </button>
                        </form>
                        <?php endif; ?>
                    </div>

                    <?php if (empty($notifications)): ?>
                        <div style="background: #ffffff; border: 1px dashed #cbd5e1; border-radius: 16px; padding: 40px 20px; text-align: center; color: #64748b;">
                            <i class="fas fa-bell-slash" style="font-size: 2rem; color: #cbd5e1;"></i>
                            <p style="margin: 12px 0 0; font-weight: 700;">এখনও কোনো বিজ্ঞপ্তি নেই।</p>
                            <p style="margin: 4px 0 0; font-size: 0.88rem;">প্রশ্নের উত্তর এলে এখানে বিজ্ঞপ্তি দেখতে পাবেন।</p>
                        </div>
                    <?php else: ?>
                        <div class="up-notif-cards">
                            <?php foreach ($notifications as $n): ?>
                                <div class="up-notif-card<?= empty($n['is_read']) ? ' unread' : '' ?>">
                                    <div class="up-notif-card-ic"><i class="fas <?= ($n['type'] ?? '') === 'question_answered' ? 'fa-circle-check' : 'fa-bell' ?>"></i></div>
                                    <div class="up-notif-card-body">
                                        <div class="up-notif-card-title"><?= htmlspecialchars($n['title']) ?></div>
                                        <?php if (!empty($n['message'])): ?>
                                            <div class="up-notif-card-msg"><?= htmlspecialchars($n['message']) ?></div>
                                        <?php endif; ?>
                                        <div class="up-notif-card-meta">
                                            <span><i class="far fa-clock"></i> <?= htmlspecialchars(date('d M, Y h:i A', strtotime($n['created_at']))) ?></span>
                                            <?php if (!empty($n['link'])): ?>
                                                <a href="<?= htmlspecialchars($n['link']) ?>" class="up-notif-card-link">দেখুন <i class="fas fa-arrow-right"></i></a>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                    <form action="<?= URLROOT ?>/user/notifications" method="POST" style="margin: 0;" onsubmit="return confirm('এই বিজ্ঞপ্তিটি মুছে ফেলতে চান?');">
                                        <?= csrf_field() ?>
                                        <input type="hidden" name="action" value="delete_notification">
                                        <input type="hidden" name="id" value="<?= (int)$n['id'] ?>">
                                        <button type="submit" class="up-notif-card-del" title="মুছুন"><i class="fas fa-trash"></i></button>
                                    </form>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>

                <!-- ইবাদত: নামাজ, রোজা, জিকির ও রিপোর্ট -->
                <div id="up-sec-ibadat" class="up-section <?= $activeTab === 'ibadat' ? 'active' : '' ?>">
                    <div class="up-ib-head">
                        <div>
                            <h2 class="up-ib-title"><i class="fas fa-hands-praying"></i> ইবাদত</h2>
                            <p class="up-ib-sub"><?= htmlspecialchars($ibTodayLbl) ?> — প্রতিদিনের নামাজ, রোজা ও জিকির এখানে হিসাব রাখুন।</p>
                        </div>
                        <div class="up-ib-summary">
                            <span class="up-ib-chip"><i class="fas fa-hands-praying"></i> নামাজ <strong><?= \App\Helpers\IbadatHelper::bnNumber($ibDoneToday) ?>/৫</strong></span>
                            <span class="up-ib-chip"><i class="fas fa-circle-dot"></i> জিকির <strong id="up-ib-total"><?= \App\Helpers\IbadatHelper::bnNumber((int)($ibDhikr['total'] ?? 0)) ?></strong></span>
                            <?php if ($ibFast === 'fasted'): ?><span class="up-ib-chip ok"><i class="fas fa-moon"></i> আজ রোজা</span><?php endif; ?>
                        </div>
                    </div>


                    <div class="up-ib-card up-ib-start">
                        <h3 class="up-ib-card-title"><i class="fas fa-flag-checkered"></i> ট্র্যাকিং নিয়ন্ত্রণ</h3>
                        <div class="up-ib-track <?= $ibTrackingOn ? 'on' : 'off' ?>">
                            <span class="up-ib-track-ic"><i class="fas <?= $ibTrackingOn ? 'fa-play' : 'fa-pause' ?>"></i></span>
                            <div class="up-ib-track-txt">
                                <b><?= $ibTrackingOn ? 'ট্র্যাকিং চালু আছে' : 'ট্র্যাকিং বন্ধ আছে' ?></b>
                                <span>
                                    <?php if ($ibTrackingOn): ?>
                                        <?= $ibStartedOn !== '' ? htmlspecialchars(\App\Helpers\IbadatHelper::bnDate($ibStartedOn)) . ' থেকে হিসাব রাখা হচ্ছে' : 'আজ থেকে হিসাব রাখা হচ্ছে' ?>
                                    <?php else: ?>
                                        হিসাব রাখা হচ্ছে না — চাইলে আবার চালু করুন
                                    <?php endif; ?>
                                </span>
                            </div>
                            <div class="up-ib-track-actions">
                                <?php if ($ibTrackingOn): ?>
                                    <form method="POST" action="<?= URLROOT ?>/user/ibadat" class="up-ib-start-form">
                                        <?= csrf_field() ?>
                                        <input type="hidden" name="action" value="ibadat_start">
                                        <input type="hidden" name="start_mode" value="restart">
                                        <button type="submit" class="up-ib-fast" style="--fc: #6d28d9;"><i class="fas fa-rotate"></i> আজ থেকে রিস্টার্ট</button>
                                    </form>
                                    <form method="POST" action="<?= URLROOT ?>/user/ibadat" class="up-ib-start-form">
                                        <?= csrf_field() ?>
                                        <input type="hidden" name="action" value="ibadat_start">
                                        <input type="hidden" name="start_mode" value="off">
                                        <button type="submit" class="up-ib-fast" style="--fc: #b91c1c;"><i class="fas fa-power-off"></i> বন্ধ করুন</button>
                                    </form>
                                <?php else: ?>
                                    <form method="POST" action="<?= URLROOT ?>/user/ibadat" class="up-ib-start-form">
                                        <?= csrf_field() ?>
                                        <input type="hidden" name="action" value="ibadat_start">
                                        <input type="hidden" name="start_mode" value="on">
                                        <button type="submit" class="up-ib-fast" style="--fc: #15803d;"><i class="fas fa-play"></i> চালু করুন</button>
                                    </form>
                                <?php endif; ?>
                            </div>
                        </div>
                        <p class="up-ib-hint">ট্র্যাকিং চালু থাকলে নামাজ, রোজা ও জিকিরের হিসাব রাখা হয়। বন্ধ করলে নতুন হিসাব যোগ হবে না, পুরোনো রিপোর্ট মুছে যাবে না।</p>
                        <div class="up-ib-start-row">
                            <form method="POST" action="<?= URLROOT ?>/user/ibadat" class="up-ib-start-form">
                                <?= csrf_field() ?>
                                <input type="hidden" name="action" value="ibadat_start">
                                <input type="hidden" name="start_mode" value="custom">
                                <input type="date" name="start_date" value="<?= htmlspecialchars($ibStartedOn !== '' ? $ibStartedOn : $ibToday) ?>" max="<?= htmlspecialchars($ibToday) ?>" class="up-ib-date">
                                <button type="submit" class="up-ib-fast" style="--fc: #0f766e;"><i class="fas fa-calendar-check"></i> নির্বাচিত তারিখ থেকে শুরু</button>
                            </form>
                            <?php if ($ibStartedOn !== ''): ?>
                            <form method="POST" action="<?= URLROOT ?>/user/ibadat" class="up-ib-start-form">
                                <?= csrf_field() ?>
                                <input type="hidden" name="action" value="ibadat_start">
                                <input type="hidden" name="start_mode" value="clear">
                                <button type="submit" class="up-ib-fast" style="--fc: #64748b;"><i class="fas fa-eraser"></i> শুরুর তারিখ সরান</button>
                            </form>
                            <?php endif; ?>
                        </div>
                    </div>

                    <?php if ($ibView === 'namaz'): ?>
                    <div class="up-ib-card">
                        <h3 class="up-ib-card-title">আজকের নামাজ <span class="up-ib-muted"><?= htmlspecialchars($ibTodayLbl) ?></span></h3>
                        <div class="up-ib-prayers">
                            <?php foreach ($ibPrayerNames as $key => $label): $done = !empty($ibPrayers[$key]); ?>
                            <form method="POST" action="<?= URLROOT ?>/user/ibadat" class="up-ib-prayer <?= $done ? 'done' : '' ?>">
                                <?= csrf_field() ?>
                                <input type="hidden" name="action" value="ibadat_prayer">
                                <input type="hidden" name="log_date" value="<?= htmlspecialchars($ibToday) ?>">
                                <input type="hidden" name="waqt" value="<?= htmlspecialchars($key) ?>">
                                <input type="hidden" name="done" value="<?= $done ? '0' : '1' ?>">
                                <button type="submit">
                                    <span class="up-ib-check"><i class="fas <?= $done ? 'fa-circle-check' : 'fa-circle' ?>"></i></span>
                                    <span class="up-ib-pname"><?= htmlspecialchars($label) ?></span>
                                    <span class="up-ib-pstate"><?= $done ? 'পড়া হয়েছে' : 'বাকি আছে' ?></span>
                                </button>
                            </form>
                            <?php endforeach; ?>
                        </div>
                        <div class="up-ib-bar-wrap">
                            <div class="up-ib-bar"><span style="width: <?= (int)round(($ibDoneToday / 5) * 100) ?>%"></span></div>
                            <span class="up-ib-bar-lbl"><?= \App\Helpers\IbadatHelper::bnNumber($ibDoneToday) ?> / ৫ ওয়াক্ত সম্পন্ন</span>
                        </div>
                    </div>
                    <?php endif; ?>

                    <?php if ($ibView === 'roja'): ?>
                    <div class="up-ib-card">
                        <h3 class="up-ib-card-title">আজকের রোজা <span class="up-ib-muted"><?= htmlspecialchars($ibTodayLbl) ?></span></h3>
                        <p class="up-ib-hint">রোজা রাখলে, কাজা করলে বা অসুস্থতার কারণে ছাড় দিলে নিচে নির্বাচন করুন।</p>
                        <div class="up-ib-fasts">
                            <?php
                            $fastOpts = [
                                'fasted'  => ['রোজা রেখেছি', 'fa-moon', '#15803d'],
                                'missed'  => ['রাখিনি (কাজা)', 'fa-circle-exclamation', '#b91c1c'],
                                'excused' => ['ছাড় ছিল (ওজর)', 'fa-hand-holding-heart', '#b45309'],
                            ];
                            foreach ($fastOpts as $fk => $fo):
                            ?>
                            <form method="POST" action="<?= URLROOT ?>/user/ibadat">
                                <?= csrf_field() ?>
                                <input type="hidden" name="action" value="ibadat_fast">
                                <input type="hidden" name="log_date" value="<?= htmlspecialchars($ibToday) ?>">
                                <input type="hidden" name="status" value="<?= $fk ?>">
                                <button type="submit" class="up-ib-fast <?= $ibFast === $fk ? 'active' : '' ?>" style="--fc: <?= $fo[2] ?>">
                                    <i class="fas <?= $fo[1] ?>"></i> <?= $fo[0] ?>
                                </button>
                            </form>
                            <?php endforeach; ?>
                        </div>
                        <?php if ($ibFast !== ''): ?>
                            <div class="up-ib-note"><i class="fas fa-circle-info"></i> আজকের রোজার অবস্থা সংরক্ষিত আছে।</div>
                        <?php endif; ?>
                    </div>
                    <?php endif; ?>
                    <?php if ($ibView === 'roja'): ?>                    <div class="up-ib-card">                        <h3 class="up-ib-card-title"><i class="fas fa-calendar-days"></i> রোজার হিজরি ক্যালেন্ডার                            <span class="up-ib-muted"><?= htmlspecialchars($ibCalendar['month_name']) ?> <?= htmlspecialchars($ibCalendar['year_bn']) ?> হিজরি</span>                        </h3>                        <div class="up-ib-cal-today">                            <span class="up-ib-cal-today-ic"><i class="fas fa-moon"></i></span>                            <div>                                <div class="up-ib-cal-today-lbl">আজকের আরবি তারিখ</div>                                <div class="up-ib-cal-today-val"><?= htmlspecialchars($ibHijri['label']) ?></div>                            </div>                            <?php if (!empty($ibHijri['today_fast'])): ?>                                <span class="up-ib-cal-tag" style="background: <?= $ibHijri['today_fast']['color'] ?>1a; color: <?= $ibHijri['today_fast']['color'] ?>;"><?= htmlspecialchars($ibHijri['today_fast']['label']) ?></span>                            <?php endif; ?>                        </div>                        <div class="up-ib-cal-head">
                            <?php
                                $ibcYear  = (int)($ibCalendar['year'] ?? 0);
                                $ibcMonth = (int)($ibCalendar['month'] ?? 1);
                                if ($ibcYear <= 0) { $ibcYear = (int)($ibHijri['year'] ?? 1447); }
                                if ($ibcMonth < 1 || $ibcMonth > 12) { $ibcMonth = 1; }
                                $ibcMonths = \App\Helpers\IbadatHelper::HIJRI_MONTHS;
                                $ibcYFrom  = max(1380, $ibcYear - 10);
                                $ibcYTo    = min(1520, $ibcYear + 10);
                            ?>
                            <a class="up-ib-cal-nav" href="<?= URLROOT ?>/user/ibadat?view=roja&hy=<?= (int)$ibCalendar['prev']['y'] ?>&hm=<?= (int)$ibCalendar['prev']['m'] ?>" title="আগের মাস" aria-label="আগের মাস"><i class="fas fa-chevron-left"></i></a>
                            <div class="up-ib-cal-navgrp" data-up-cal data-base="<?= URLROOT ?>/user/ibadat?view=roja&amp;">
                                <select class="up-ib-cal-sel" data-up-hm aria-label="হিজরি মাস">
                                    <?php foreach ($ibcMonths as $mi => $mn): ?>
                                        <option value="<?= (int)$mi ?>" <?= (int)$mi === $ibcMonth ? 'selected' : '' ?>><?= htmlspecialchars($mn) ?></option>
                                    <?php endforeach; ?>
                                </select>
                                <select class="up-ib-cal-sel" data-up-hy aria-label="হিজরি বছর">
                                    <?php for ($yy = $ibcYFrom; $yy <= $ibcYTo; $yy++): ?>
                                        <option value="<?= $yy ?>" <?= $yy === $ibcYear ? 'selected' : '' ?>><?= \App\Helpers\IbadatHelper::bnNumber($yy) ?></option>
                                    <?php endfor; ?>
                                </select>
                            </div>
                            <a class="up-ib-cal-nav" href="<?= URLROOT ?>/user/ibadat?view=roja&hy=<?= (int)$ibCalendar['next']['y'] ?>&hm=<?= (int)$ibCalendar['next']['m'] ?>" title="পরের মাস" aria-label="পরের মাস"><i class="fas fa-chevron-right"></i></a>
                        </div>
                        <div class="up-ib-cal-title" style="margin-bottom:12px;">
                            <strong><?= htmlspecialchars($ibCalendar['month_name']) ?> <span dir="rtl" style="font-size:0.9em;color:#94a3b8;"><?= htmlspecialchars($ibCalendar['month_ar']) ?></span></strong>
                            <small><?= htmlspecialchars($ibCalendar['year_bn']) ?> হিজরি · <?= \App\Helpers\IbadatHelper::bnNumber($ibCalendar['days']) ?> দিন</small>
                        </div><div class="up-ib-cal-grid">                            <?php foreach ($ibWeekdays as $wd): ?><div class="up-ib-cal-wd"><?= htmlspecialchars($wd) ?></div><?php endforeach; ?>                            <?php foreach ($ibCalendar['cells'] as $cell): ?>                                <?php if (!empty($cell['empty'])): ?>                                    <div class="up-ib-cal-cell empty"></div>                                <?php else: ?>                                    <div class="up-ib-cal-cell <?= !empty($cell['is_today']) ? 'today' : '' ?> <?= !empty($cell['past']) ? 'past' : '' ?>" title="<?= htmlspecialchars($cell['greg']) ?><?= !empty($cell['fast']) ? ' — ' . htmlspecialchars($cell['fast']['label']) : '' ?>">                                        <span class="up-ib-cal-d"><?= htmlspecialchars($cell['day_bn']) ?></span>                                        <span class="up-ib-cal-g"><?= \App\Helpers\IbadatHelper::bnNumber($cell['greg_day']) ?></span>                                        <?php if (!empty($cell['fast'])): ?><i class="up-ib-cal-dot" style="background: <?= $cell['fast']['color'] ?>;"></i><?php endif; ?>                                    </div>                                <?php endif; ?>                            <?php endforeach; ?>                        </div>                        <div class="up-ib-cal-legend">                            <span><i class="up-ib-cal-dot" style="background:#15803d;"></i> রমজান</span>                            <span><i class="up-ib-cal-dot" style="background:#0f766e;"></i> আইয়ামে বীজ</span>                            <span><i class="up-ib-cal-dot" style="background:#64748b;"></i> সোম/বৃহস্পতি</span>                            <span><i class="up-ib-cal-dot" style="background:#0891b2;"></i> আশুরা</span>                            <span><i class="up-ib-cal-dot" style="background:#7c3aed;"></i> আরাফাহ</span>                        </div>                    </div>                    <?php endif; ?>
                    <?php if ($ibView === 'zikir'): ?>
                    <?php $ibZikrTotal = 0; foreach ($ibDhikrNames as $pk0 => $pn0) { $ibZikrTotal += (int)($ibDhikr['by_phrase'][$pk0] ?? 0); } ?>
                    <div class="up-ib-card">
                        <h3 class="up-ib-card-title"><i class="fas fa-circle-dot"></i> জিকির ও তাসবিহ
                            <span class="up-ib-zikr-total">আজকের মোট <b id="up-ib-total"><?= \App\Helpers\IbadatHelper::bnNumber($ibZikrTotal) ?></b></span>
                        </h3>
                        <p class="up-ib-hint">জিকির বেছে নিন, তারপর বড় বাটনে চাপ দিন। প্রতিটি চাপ সাথে সাথেই সেভ হয়।</p>
                        <div class="up-ib-phrases">
                            <?php foreach ($ibDhikrNames as $pk => $pname): ?>
                                <button type="button" class="up-ib-phrase <?= $pk === 'subhanallah' ? 'active' : '' ?>" data-phrase="<?= htmlspecialchars($pk) ?>"><?= htmlspecialchars($pname) ?></button>
                            <?php endforeach; ?>
                        </div>
                        <div class="up-ib-tasbih">
                            <button type="button" id="up-ib-tap" class="up-ib-tap">
                                <span id="up-ib-count"><?= \App\Helpers\IbadatHelper::bnNumber((int)($ibDhikr['by_phrase']['subhanallah'] ?? 0)) ?></span>
                                <small>চাপ দিন</small>
                            </button>
                            <div class="up-ib-tasbih-side">
                                <div class="up-ib-tasbih-lbl">নির্বাচিত জিকির</div>
                                <div class="up-ib-tasbih-name" id="up-ib-current"><?= htmlspecialchars($ibDhikrNames['subhanallah'] ?? '') ?></div>
                                <div class="up-ib-zikr-goal">
                                    <div class="up-ib-zikr-goal-top"><span>লক্ষ্য</span><b id="up-ib-goal-lbl">৩৩</b></div>
                                    <div class="up-ib-zikr-bar" id="up-ib-goal-bar-wrap"><span id="up-ib-goal-bar"></span></div>
                                    <div class="up-ib-zikr-chips" id="up-ib-goal-chips">
                                        <button type="button" data-goal="33" class="active">৩৩</button>
                                        <button type="button" data-goal="99">৯৯</button>
                                        <button type="button" data-goal="100">১০০</button>
                                        <button type="button" data-goal="0">∞</button>
                                    </div>
                                </div>
                                <button type="button" id="up-ib-reset" class="up-ib-reset"><i class="fas fa-rotate-left"></i> রিসেট</button>
                            </div>
                        </div>
                        <div class="up-ib-phrase-counts" id="up-ib-phrase-counts">
                            <?php foreach ($ibDhikrNames as $pk => $pname): ?>
                                <span class="up-ib-pc" data-phrase="<?= htmlspecialchars($pk) ?>">
                                    <em><?= htmlspecialchars($pname) ?></em>
                                    <b><?= \App\Helpers\IbadatHelper::bnNumber((int)($ibDhikr['by_phrase'][$pk] ?? 0)) ?></b>
                                </span>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    <?php endif; ?>
<?php if ($ibView === 'report'): ?>
<?php
                    $bn = function ($n) { return \App\Helpers\IbadatHelper::bnNumber((int)$n); };
                    $periods = [
                        'weekly'  => ['সাপ্তাহিক রিপোর্ট', 'fa-calendar-week'],
                        'monthly' => ['মাসিক রিপোর্ট', 'fa-calendar-days'],
                        'yearly'  => ['বাৎসরিক রিপোর্ট', 'fa-calendar'],
                    ];
                    foreach ($periods as $pkey => $pinfo):
                        $rep = $ibReports[$pkey] ?? null;
                        if (!$rep) continue;
                        $pDone = (int)$rep['prayer']['done'];
                        $pExp  = (int)$rep['prayer']['expected'];
                        $fFasted = (int)$rep['fast']['fasted'];
                        $fExp  = (int)$rep['fast']['expected'];
                    ?>
                    <div class="up-ib-card up-ib-report">
                        <h3 class="up-ib-card-title"><i class="fas <?= $pinfo[1] ?>"></i> <?= $pinfo[0] ?>
                            <span class="up-ib-muted"><?= htmlspecialchars(\App\Helpers\IbadatHelper::bnDate($rep['start'])) ?> – <?= htmlspecialchars(\App\Helpers\IbadatHelper::bnDate($rep['end'])) ?></span>
                        </h3>
                        <div class="up-ib-rep-grid">
                            <div class="up-ib-rep-box">
                                <div class="up-ib-rep-lbl">নামাজ</div>
                                <div class="up-ib-rep-val"><?= $bn($pDone) ?> <span>/ <?= $bn($pExp) ?></span></div>
                                <div class="up-ib-bar"><span style="width: <?= (int)$rep['prayer']['pct'] ?>%"></span></div>
                                <div class="up-ib-rep-meta">সম্পন্ন <?= $bn($pDone) ?> · বাকি <?= $bn((int)$rep['prayer']['missed']) ?></div>
                            </div>
                            <div class="up-ib-rep-box">
                                <div class="up-ib-rep-lbl">রোজা</div>
                                <div class="up-ib-rep-val"><?= $bn($fFasted) ?> <span>/ <?= $bn($fExp) ?></span></div>
                                <div class="up-ib-bar"><span style="width: <?= (int)$rep['fast']['pct'] ?>%"></span></div>
                                <div class="up-ib-rep-meta">কাজা <?= $bn((int)$rep['fast']['missed']) ?> · ওজর <?= $bn((int)$rep['fast']['excused']) ?></div>
                            </div>
                            <div class="up-ib-rep-box">
                                <div class="up-ib-rep-lbl">জিকির</div>
                                <div class="up-ib-rep-val"><?= $bn((int)$rep['dhikr']['total']) ?> <span>বার</span></div>
                                <div class="up-ib-rep-meta"><?= $bn((int)$rep['dhikr']['days']) ?> দিনে জিকির করেছেন</div>
                            </div>
                        </div>

                        <?php if (!empty($rep['prayer']['missed_dates'])): ?>
                        <details class="up-ib-details">
                            <summary><i class="fas fa-list"></i> কোন কোন দিনের নামাজ বাকি (<?= $bn(count($rep['prayer']['missed_dates'])) ?> দিন)</summary>
                            <div class="up-ib-missed">
                                <?php foreach ($rep['prayer']['missed_dates'] as $md): ?>
                                    <div class="up-ib-missed-row">
                                        <span class="up-ib-missed-date"><?= htmlspecialchars($md['label']) ?></span>
                                        <span class="up-ib-missed-tags">
                                            <?php foreach ($md['missing'] as $mw): ?><em><?= htmlspecialchars($mw) ?></em><?php endforeach; ?>
                                        </span>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </details>
                        <?php endif; ?>

                        <?php if (!empty($rep['fast']['missed_dates'])): ?>
                        <details class="up-ib-details">
                            <summary><i class="fas fa-moon"></i> রোজার দিনসমূহ (<?= $bn(count($rep['fast']['missed_dates'])) ?> দিন)</summary>
                            <div class="up-ib-missed">
                                <?php foreach ($rep['fast']['missed_dates'] as $fd):
                                    $stLbl = $fd['status'] === 'missed' ? 'কাজা' : ($fd['status'] === 'excused' ? 'ওজর' : 'হিসাব নেই');
                                ?>
                                    <div class="up-ib-missed-row">
                                        <span class="up-ib-missed-date"><?= htmlspecialchars($fd['label']) ?></span>
                                        <span class="up-ib-missed-tags"><em><?= $stLbl ?></em></span>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </details>
                        <?php endif; ?>
                    </div>
                    <?php endforeach; ?>
                    <?php endif; ?>
                </div>

                <!-- Community group chat -->
                <div id="up-sec-community" class="up-section <?= $activeTab === 'community' ? 'active' : '' ?>">
                    <?php if (empty($cSettings['read_enabled'])): ?>
                        <div class="up-cm-closed"><i class="fas fa-lock"></i> কমিউনিটি বার্তা সেবা বর্তমানে বন্ধ আছে। কিছুক্ষণ পরে আবার চেষ্টা করুন।</div>
                    <?php else: ?>
                    <div class="up-cm-wrap">
                        <div class="up-cm-head">
                            <div>
                                <h2 class="up-cm-title"><i class="fas fa-comments"></i> কমিউনিটি বার্তা</h2>
                                <p class="up-cm-sub">সাইটের সব ব্যবহারকারী একসাথে এখানে কথা বলতে পারেন।</p>
                            </div>
                            <div class="up-cm-stats">
                                <span class="up-cm-stat"><span class="up-cm-dot"></span> <strong id="up-cm-active"><?= $cActiveNow ?></strong> সক্রিয়</span>
                                <span class="up-cm-stat"><i class="fas fa-users"></i> <strong><?= $cUsers ?></strong> সদস্য</span>
                                <span class="up-cm-stat"><i class="fas fa-comment-dots"></i> <strong id="up-cm-count"><?= $cCount ?></strong> মেসেজ</span>
                            </div>
                        </div>

                        <div class="up-cm-list" id="up-cm-list" data-last="<?= $cMessages ? (int)end($cMessages)['id'] : 0 ?>">
                            <?php if (empty($cMessages)): ?>
                                <div class="up-cm-empty" id="up-cm-empty"><i class="fas fa-comment-slash" style="font-size:1.6rem;display:block;margin-bottom:8px;opacity:.5;"></i>এখনো কোনো মেসেজ নেই — আপনিই প্রথম মেসেজটি দিন।</div>
                            <?php else: foreach ($cMessages as $m): ?>
                                <div class="up-cm-row <?= $m['mine'] ? 'mine' : '' ?>" data-id="<?= (int)$m['id'] ?>">
                                    <div class="up-cm-av"><?= htmlspecialchars($m['initial']) ?></div>
                                    <div class="up-cm-body">
                                        <div class="up-cm-name"><?= htmlspecialchars($m['name']) ?><?php if ($m['mine']): ?><span class="up-cm-you">আপনি</span><?php endif; ?></div>
                                        <div class="up-cm-bubble"><div class="up-cm-txt"><?= htmlspecialchars($m['message']) ?></div></div>
                                        <div class="up-cm-meta">
                                            <span><i class="far fa-clock"></i> <?= htmlspecialchars($m['time']) ?></span>
                                            <?php if (!$m['mine']): ?>
                                                <button type="button" class="up-cm-report" data-id="<?= (int)$m['id'] ?>" data-name="<?= htmlspecialchars($m['name']) ?>" data-text="<?= htmlspecialchars(mb_substr($m['message'], 0, 160)) ?>"><i class="fas fa-flag"></i> রিপোর্ট</button>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; endif; ?>
                        </div>

                        <?php if (!empty($cSettings['enabled'])): ?>
                            <form class="up-cm-form" method="POST" action="<?= URLROOT ?>/user/community">
                                <?= csrf_field() ?>
                                <input type="hidden" name="action" value="community_send">
                                <textarea class="up-cm-input" name="message" id="up-cm-input" rows="1" maxlength="2000" placeholder="আপনার মেসেজ লিখুন..." required></textarea>
                                <button type="submit" class="up-cm-send"><i class="fas fa-paper-plane"></i> পাঠান</button>
                            </form>
                        <?php else: ?>
                            <div class="up-cm-note"><i class="fas fa-lock"></i> এই মুহূর্তে নতুন মেসেজ পাঠানো বন্ধ আছে। আপনি শুধু পড়তে পারবেন।</div>
                        <?php endif; ?>
                    </div>
                    <?php endif; ?>
                </div>

                <!-- Report modal -->
                <div class="up-cm-modal" id="up-cm-modal">
                    <div class="up-cm-modal-box">
                        <h3><i class="fas fa-flag"></i> অ্যাডমিনকে রিপোর্ট করুন</h3>
                        <div class="up-cm-modal-msg" id="up-cm-modal-text"></div>
                        <form method="POST" action="<?= URLROOT ?>/user/community" id="up-cm-report-form">
                            <?= csrf_field() ?>
                            <input type="hidden" name="action" value="community_report">
                            <input type="hidden" name="message_id" id="up-cm-report-id" value="0">
                            <textarea name="reason" rows="3" maxlength="255" placeholder="কারণ লিখুন (ঐচ্ছিক)"></textarea>
                            <div class="up-cm-modal-actions">
                                <button type="button" class="up-cm-btn-ghost" id="up-cm-cancel">বাতিল</button>
                                <button type="submit" class="up-cm-btn-danger"><i class="fas fa-paper-plane"></i> রিপোর্ট পাঠান</button>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- 6. Q&A Section (Ask Question, My Questions & Answers, Bookmarked Q&A) -->
                <div id="up-sec-qa" class="up-section <?= $activeTab === 'qa' ? 'active' : '' ?>">
                    <?php if (!$isPreview && !empty($u['id'])): ?>
                    <div style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 16px; padding: 22px; margin-bottom: 20px;">
                        <h2 style="margin: 0 0 14px; font-size: 1.2rem; font-weight: 800; color: #be185d;"><i class="fas fa-pen-to-square"></i> নতুন প্রশ্ন করুন</h2>
                        <form method="POST" onsubmit="setTimeout(function(){}, 10);">
                            <?= csrf_field() ?>
                            <input type="hidden" name="action" value="ask_question">
                            <div style="margin-bottom: 12px;">
                                <label style="font-size: 0.85rem; color: #475569; display: block; margin-bottom: 5px;">প্রশ্নের বিষয় / ক্যাটাগরি</label>
                                <select name="category_id" style="width: 100%; max-width: 340px; padding: 9px 12px; border-radius: 8px; border: 1px solid #cbd5e1; background: #ffffff; color: #0f172a; font-family: 'Hind Siliguri', sans-serif;">
                                    <option value="">সাধারণ বিষয়</option>
                                    <?php foreach ($questionCategories as $cat): ?>
                                        <option value="<?= (int)$cat['id'] ?>"><?= htmlspecialchars($cat['name']) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div style="margin-bottom: 14px;">
                                <label style="font-size: 0.85rem; color: #475569; display: block; margin-bottom: 5px;">আপনার প্রশ্ন লিখুন (কমপক্ষে ১০ অক্ষর) *</label>
                                <textarea name="question" rows="4" required minlength="10" placeholder="আপনার দ্বীনি বা বিষয়ভিত্তিক প্রশ্নটি বিস্তারিত লিখুন..." style="width: 100%; padding: 10px 12px; border-radius: 8px; border: 1px solid #cbd5e1; background: #ffffff; color: #0f172a; box-sizing: border-box; font-family: 'Hind Siliguri', sans-serif;"></textarea>
                            </div>
                            <button type="submit" style="background: linear-gradient(135deg, #10b981, #059669); color: #fff; border: none; padding: 10px 22px; border-radius: 9px; font-weight: 800; cursor: pointer;"><i class="fas fa-paper-plane"></i> প্রশ্ন জমা দিন</button>
                        </form>
                    </div>
                    <?php endif; ?>

                    <div style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 16px; padding: 22px; margin-bottom: 20px;">
                        <h3 style="margin: 0 0 14px; font-size: 1.15rem; font-weight: 800; color: #b45309;"><i class="fas fa-comments"></i> আমার প্রশ্ন ও উত্তরসমূহ (<?= count($myQuestions) ?>টি)</h3>
                        <?php if (empty($myQuestions)): ?>
                            <p style="color: #64748b;">আপনি এখনো কোনো প্রশ্ন করেননি।</p>
                        <?php else: foreach ($myQuestions as $mq): $isAns = (($mq['status'] ?? '') === 'answered' && !empty($mq['answer'])); ?>
                            <div style="background: #f8fafc; border: 1px solid <?= $isAns ? '#cbd5e1' : '#fcd34d' ?>; border-radius: 12px; padding: 14px; margin-bottom: 12px;">
                                <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 8px; margin-bottom: 8px;">
                                    <span style="font-size: 0.78rem; color: #475569; font-weight: 700;">
                                        <?= htmlspecialchars($mq['category_name'] ?: 'সাধারণ') ?> • <?= htmlspecialchars($mq['created_at'] ?? '') ?>
                                    </span>
                                    <span style="background: <?= $isAns ? '#dcfce7' : '#fef3c7' ?>; color: <?= $isAns ? '#166534' : '#92400e' ?>; padding: 3px 10px; border-radius: 14px; font-size: 0.76rem; font-weight: 800;">
                                        <?= $isAns ? 'উত্তর পাওয়া গেছে' : 'অপেক্ষমান' ?>
                                    </span>
                                </div>
                                <div style="font-size: 0.98rem; font-weight: 700; color: #0f172a; line-height: 1.6; margin-bottom: 8px;">
                                    প্রশ্ন: <?= htmlspecialchars($mq['question']) ?>
                                </div>
                                <?php if ($isAns): ?>
                                    <div style="background: #f0fdf4; border-left: 3px solid #10b981; padding: 10px 14px; border-radius: 8px; font-size: 0.92rem; color: #475569; line-height: 1.7;">
                                        <strong style="color: #0f766e;">উত্তর:</strong> <?= strip_tags($mq['answer'], '<p><br><b><strong><i><ul><ol><li>') ?>
                                        <div style="margin-top: 6px;">
                                            <a href="<?= URLROOT ?>/question/<?= (int)$mq['id'] ?>" target="_blank" style="color: #b45309; font-size: 0.8rem; font-weight: 700; text-decoration: underline;">বিস্তারিত দেখুন &rarr;</a>
                                        </div>
                                    </div>
                                <?php endif; ?>
                            </div>
                        <?php endforeach; endif; ?>
                    </div>

                    <div style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 16px; padding: 22px;">
                        <h3 style="margin: 0 0 14px; font-size: 1.15rem; font-weight: 800; color: #1d4ed8;"><i class="fas fa-bookmark"></i> বুকমার্ককৃত প্রশ্নোত্তর (<?= count($bookmarkedQuestions) ?>টি)</h3>
                        <?php if (empty($bookmarkedQuestions)): ?>
                            <p style="color: #64748b;">কোনো প্রশ্নোত্তর বুকমার্ক করা হয়নি।</p>
                        <?php else: foreach ($bookmarkedQuestions as $bq): ?>
                            <div style="background: #f8fafc; border: 1px solid #bfdbfe; border-radius: 10px; padding: 12px 14px; margin-bottom: 10px; display: flex; justify-content: space-between; align-items: center; gap: 10px;">
                                <a href="<?= URLROOT ?>/question/<?= (int)$bq['id'] ?>" target="_blank" style="color: #1d4ed8; font-weight: 700; text-decoration: none;"><?= htmlspecialchars(mb_substr($bq['question'], 0, 140)) ?></a>
                                <i class="fas fa-external-link-alt" style="color: #2563eb; font-size: 0.8rem;"></i>
                            </div>
                        <?php endforeach; endif; ?>
                    </div>
                </div>

                <!-- 7. Profile Section -->
                <?php if (!$isPreview && !empty($u['id'])): ?>
                <div id="up-sec-profile" class="up-section <?= $activeTab === 'profile' ? 'active' : '' ?>">
                    <div style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 16px; padding: 22px; width: 100%; box-sizing: border-box;">
                        <h2 style="margin: 0 0 16px; font-size: 1.2rem; font-weight: 800; color: #0f172a;"><i class="fas fa-user-edit"></i> প্রোফাইল ও পাসওয়ার্ড আপডেট</h2>
                        <form method="POST">
                            <?= csrf_field() ?>
                            <input type="hidden" name="action" value="update_profile">

                            <?php $upAvatar = trim((string)($u['avatar'] ?? '')); if ($upAvatar === '') { $upAvatar = trim((string)($_SESSION['user_avatar'] ?? '')); } ?>

                            <!-- প্রোফাইল ছবি -->
                            <div class="up-prof-sec">
                                <h3 class="up-prof-sec-title"><i class="fas fa-image"></i> প্রোফাইল ছবি</h3>
                                <div style="display: flex; align-items: center; gap: 14px; flex-wrap: wrap;">
                                    <img id="up-avatar-preview"
                                         src="<?= $upAvatar !== '' ? htmlspecialchars($upAvatar) : 'https://ui-avatars.com/api/?name=' . urlencode($u['name'] ?? 'User') . '&background=10b981&color=ffffff' ?>"
                                         alt="প্রোফাইল ছবি"
                                         style="width: 72px; height: 72px; border-radius: 50%; object-fit: cover; border: 2px solid #a7f3d0; background: #ffffff; flex-shrink: 0;"
                                         onerror="this.src='https://ui-avatars.com/api/?name=<?= urlencode($u['name'] ?? 'User') ?>&background=10b981&color=ffffff'">
                                    <div style="flex: 1; min-width: 230px;">
                                        <label class="up-prof-label" for="up-avatar-input">ছবির লিঙ্ক (URL)</label>
                                        <input type="text" name="avatar" id="up-avatar-input"
                                               value="<?= htmlspecialchars($upAvatar) ?>"
                                               placeholder="https://example.com/my-photo.jpg"
                                               class="up-prof-input"
                                               oninput="var i=document.getElementById('up-avatar-preview'); if(this.value.trim()!==''){i.src=this.value.trim();}">
                                        <small class="up-prof-help"><i class="fas fa-info-circle"></i> ছবির সম্পূর্ণ ওয়েব লিঙ্ক দিন। খালি রাখলে নামের অক্ষর দিয়ে তৈরি ছবি দেখাবে।</small>
                                    </div>
                                </div>
                            </div>

                            <!-- মৌলিক তথ্য -->
                            <div class="up-prof-sec">
                                <h3 class="up-prof-sec-title"><i class="fas fa-id-card"></i> মৌলিক তথ্য</h3>
                                <div class="up-prof-grid">
                                    <div>
                                        <label class="up-prof-label" for="up-name">নাম <span class="req">*</span></label>
                                        <input type="text" name="name" id="up-name" value="<?= htmlspecialchars($u['name'] ?? '') ?>" required maxlength="100" class="up-prof-input">
                                    </div>
                                    <div>
                                        <label class="up-prof-label" for="up-phone">মোবাইল নম্বর <span class="req">*</span></label>
                                        <input type="text" name="phone" id="up-phone" value="<?= htmlspecialchars($u['phone'] ?? '') ?>" required maxlength="20" class="up-prof-input">
                                    </div>
                                    <div>
                                        <label class="up-prof-label" for="up-email">ইমেইল <span class="opt">(ঐচ্ছিক)</span></label>
                                        <input type="email" name="email" id="up-email" value="<?= htmlspecialchars($u['email'] ?? '') ?>" maxlength="150" class="up-prof-input">
                                    </div>
                                    <div>
                                        <label class="up-prof-label" for="up-occupation">পেশা <span class="opt">(ঐচ্ছিক)</span></label>
                                        <input type="text" name="occupation" id="up-occupation" value="<?= htmlspecialchars($u['occupation'] ?? '') ?>" maxlength="150" placeholder="যেমন: শিক্ষক, ছাত্র, গবেষক" class="up-prof-input">
                                    </div>
                                </div>
                            </div>

                            <!-- শিক্ষা, পরিচয় ও দক্ষতা -->
                            <div class="up-prof-sec">
                                <h3 class="up-prof-sec-title"><i class="fas fa-graduation-cap"></i> শিক্ষা, পরিচয় ও দক্ষতা</h3>
                                <div class="up-prof-grid">
                                    <div>
                                        <label class="up-prof-label" for="up-education">শিক্ষাগত যোগ্যতা <span class="opt">(ঐচ্ছিক)</span></label>
                                        <input type="text" name="education" id="up-education" value="<?= htmlspecialchars($u['education'] ?? '') ?>" maxlength="200" placeholder="যেমন: স্নাতকোত্তর (আল-হাদিস)" class="up-prof-input">
                                    </div>
                                    <div>
                                        <label class="up-prof-label" for="up-institution">শিক্ষা প্রতিষ্ঠান <span class="opt">(ঐচ্ছিক)</span></label>
                                        <input type="text" name="institution" id="up-institution" value="<?= htmlspecialchars($u['institution'] ?? '') ?>" maxlength="200" placeholder="যেমন: ঢাকা বিশ্ববিদ্যালয়" class="up-prof-input">
                                    </div>
                                    <div>
                                        <label class="up-prof-label" for="up-dob">জন্মতারিখ <span class="opt">(ঐচ্ছিক)</span></label>
                                        <input type="date" name="date_of_birth" id="up-dob" value="<?= htmlspecialchars((string)($u['date_of_birth'] ?? '')) ?>" class="up-prof-input">
                                    </div>
                                    <div>
                                        <label class="up-prof-label" for="up-gender">লিঙ্গ <span class="opt">(ঐচ্ছিক)</span></label>
                                        <select name="gender" id="up-gender" class="up-prof-input">
                                            <option value="">নির্বাচন করুন</option>
                                            <?php $upGender = (string)($u['gender'] ?? ''); ?>
                                            <option value="পুরুষ" <?= $upGender === 'পুরুষ' ? 'selected' : '' ?>>পুরুষ</option>
                                            <option value="মহিলা" <?= $upGender === 'মহিলা' ? 'selected' : '' ?>>মহিলা</option>
                                            <option value="অন্যান্য" <?= $upGender === 'অন্যান্য' ? 'selected' : '' ?>>অন্যান্য</option>
                                        </select>
                                    </div>
                                    <div class="up-prof-full">
                                        <label class="up-prof-label" for="up-nid">এনআইডি নম্বর <span class="opt">(ঐচ্ছিক)</span></label>
                                        <input type="text" name="nid_number" id="up-nid" value="<?= htmlspecialchars($u['nid_number'] ?? '') ?>" maxlength="50" placeholder="জাতীয় পরিচয়পত্রের ১০–১৭ সংখ্যার নম্বর" class="up-prof-input">
                                        <small class="up-prof-help"><i class="fas fa-lock"></i> এই নম্বর শুধু আপনার নিজের প্রোফাইলে দেখা যাবে, পাবলিক পেজে কখনো দেখানো হবে না।</small>
                                    </div>
                                    <div class="up-prof-full">
                                        <label class="up-prof-label" for="up-skills">দক্ষতা / বিষয়ভিত্তিক আগ্রহ <span class="opt">(ঐচ্ছিক)</span></label>
                                        <input type="text" name="skills" id="up-skills" value="<?= htmlspecialchars($u['skills'] ?? '') ?>" maxlength="255" placeholder="যেমন: তাফসির, ফিকহ, সীরাত, আরবি সাহিত্য" class="up-prof-input">
                                        <small class="up-prof-help">একাধিক বিষয় কমা (,) দিয়ে আলাদা করে লিখুন।</small>
                                    </div>
                                </div>
                            </div>

                            <!-- পরিচিতি ও ঠিকানা -->
                            <div class="up-prof-sec">
                                <h3 class="up-prof-sec-title"><i class="fas fa-align-left"></i> পরিচিতি ও ঠিকানা</h3>
                                <div class="up-prof-grid">
                                    <div class="up-prof-full">
                                        <label class="up-prof-label" for="up-bio">
                                            সংক্ষিপ্ত পরিচিতি / বায়ো <span class="opt">(ঐচ্ছিক)</span>
                                            <span class="up-prof-count"><span id="up-bio-count">0</span>/২০০০</span>
                                        </label>
                                        <textarea name="bio" id="up-bio" maxlength="2000" class="up-prof-area" placeholder="নিজের সম্পর্কে কিছু লিখুন — আপনার আগ্রহ, পড়াশোনা বা কাজের ক্ষেত্র।"><?= htmlspecialchars($u['bio'] ?? '') ?></textarea>
                                        <small class="up-prof-help">এই পরিচিতি আপনার প্রোফাইলে দেখা যাবে (সর্বোচ্চ ২০০০ অক্ষর)।</small>
                                    </div>
                                    <div class="up-prof-full">
                                        <label class="up-prof-label" for="up-address">ঠিকানা <span class="opt">(ঐচ্ছিক)</span></label>
                                        <input type="text" name="address" id="up-address" value="<?= htmlspecialchars($u['address'] ?? '') ?>" maxlength="255" placeholder="যেমন: গ্রাম/এলাকা, উপজেলা, জেলা" class="up-prof-input">
                                    </div>
                                </div>
                            </div>

                            <!-- সোশ্যাল মিডিয়া -->
                            <div class="up-prof-sec">
                                <h3 class="up-prof-sec-title"><i class="fas fa-share-nodes"></i> সোশ্যাল মিডিয়া ও ওয়েবসাইট</h3>
                                <small class="up-prof-help" style="margin-bottom: 10px; display: block;">সব ঘর ঐচ্ছিক — শুধু পূর্ণ লিঙ্ক দিন (যেমন https://facebook.com/yourname)।</small>
                                <div class="up-prof-grid">
                                    <div>
                                        <label class="up-prof-label" for="up-fb">ফেসবুক</label>
                                        <div class="up-prof-icon-wrap">
                                            <i class="fab fa-facebook"></i>
                                            <input type="text" name="facebook_url" id="up-fb" value="<?= htmlspecialchars($u['facebook_url'] ?? '') ?>" maxlength="255" placeholder="https://facebook.com/..." class="up-prof-input">
                                        </div>
                                    </div>
                                    <div>
                                        <label class="up-prof-label" for="up-tw">টুইটার / X</label>
                                        <div class="up-prof-icon-wrap">
                                            <i class="fab fa-x-twitter"></i>
                                            <input type="text" name="twitter_url" id="up-tw" value="<?= htmlspecialchars($u['twitter_url'] ?? '') ?>" maxlength="255" placeholder="https://x.com/..." class="up-prof-input">
                                        </div>
                                    </div>
                                    <div>
                                        <label class="up-prof-label" for="up-yt">ইউটিউব</label>
                                        <div class="up-prof-icon-wrap">
                                            <i class="fab fa-youtube"></i>
                                            <input type="text" name="youtube_url" id="up-yt" value="<?= htmlspecialchars($u['youtube_url'] ?? '') ?>" maxlength="255" placeholder="https://youtube.com/@..." class="up-prof-input">
                                        </div>
                                    </div>
                                    <div>
                                        <label class="up-prof-label" for="up-li">লিংকডইন</label>
                                        <div class="up-prof-icon-wrap">
                                            <i class="fab fa-linkedin"></i>
                                            <input type="text" name="linkedin_url" id="up-li" value="<?= htmlspecialchars($u['linkedin_url'] ?? '') ?>" maxlength="255" placeholder="https://linkedin.com/in/..." class="up-prof-input">
                                        </div>
                                    </div>
                                    <div>
                                        <label class="up-prof-label" for="up-ig">ইন্সটাগ্রাম</label>
                                        <div class="up-prof-icon-wrap">
                                            <i class="fab fa-instagram"></i>
                                            <input type="text" name="instagram_url" id="up-ig" value="<?= htmlspecialchars($u['instagram_url'] ?? '') ?>" maxlength="255" placeholder="https://instagram.com/..." class="up-prof-input">
                                        </div>
                                    </div>
                                    <div>
                                        <label class="up-prof-label" for="up-tg">টেলিগ্রাম</label>
                                        <div class="up-prof-icon-wrap">
                                            <i class="fab fa-telegram"></i>
                                            <input type="text" name="telegram_url" id="up-tg" value="<?= htmlspecialchars($u['telegram_url'] ?? '') ?>" maxlength="255" placeholder="https://t.me/..." class="up-prof-input">
                                        </div>
                                    </div>
                                    <div class="up-prof-full">
                                        <label class="up-prof-label" for="up-web">নিজের ওয়েবসাইট / ব্লগ</label>
                                        <div class="up-prof-icon-wrap">
                                            <i class="fas fa-globe"></i>
                                            <input type="text" name="website_url" id="up-web" value="<?= htmlspecialchars($u['website_url'] ?? '') ?>" maxlength="255" placeholder="https://your-website.com" class="up-prof-input">
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- পাসওয়ার্ড -->
                            <div class="up-prof-sec">
                                <h3 class="up-prof-sec-title"><i class="fas fa-lock"></i> পাসওয়ার্ড</h3>
                                <div class="up-prof-pass-wrap">
                                    <input type="password" name="password" id="up-pass" placeholder="নতুন পাসওয়ার্ড (পরিবর্তন না চাইলে খালি রাখুন)" class="up-prof-input">
                                    <button type="button" class="up-prof-pass-toggle" onclick="var f=document.getElementById('up-pass'); f.type = (f.type === 'password' ? 'text' : 'password'); this.innerHTML = (f.type === 'password' ? '<i class=&quot;fas fa-eye&quot;></i>' : '<i class=&quot;fas fa-eye-slash&quot;></i>');" aria-label="পাসওয়ার্ড দেখুন"><i class="fas fa-eye"></i></button>
                                </div>
                                <small class="up-prof-help">নিরাপত্তার জন্য কমপক্ষে ৮ অক্ষরের পাসওয়ার্ড দিন।</small>
                            </div>

                            <button type="submit" style="background: #10b981; color: #fff; border: none; padding: 11px 24px; border-radius: 9px; font-weight: 800; font-size: 0.94rem; cursor: pointer;">তথ্য সেভ করুন</button>
                        </form>
                        <script>
                        (function () {
                            var bio = document.getElementById('up-bio');
                            var count = document.getElementById('up-bio-count');
                            if (bio && count) {
                                var bn = ['০','১','২','৩','৪','৫','৬','৭','৮','৯'];
                                var toBn = function (n) { return String(n).replace(/\d/g, function (d) { return bn[+d]; }); };
                                var sync = function () { count.textContent = toBn(bio.value.length); };
                                bio.addEventListener('input', sync);
                                sync();
                            }
                        })();
                        </script>
                    </div>
                </div>
                <?php endif; ?>

                <!-- 8. Author Section -->
                <?php if (!$isPreview && !empty($u['id'])): ?>
                <div id="up-sec-author" class="up-section <?= $activeTab === 'author' ? 'active' : '' ?>">
                    <?php if ($authorMsg !== ''): ?>
                    <div class="up-alert <?= ($isAuthor || (!empty($authorRequest) && ($authorRequest['status'] ?? '') === 'pending')) ? 'up-alert-ok' : 'up-alert-warn' ?>">
                        <i class="fas fa-circle-info"></i> <?= htmlspecialchars($authorMsg) ?>
                    </div>
                    <?php endif; ?>

                    <?php if ($authorPostMsg !== ''): ?>
                    <div class="up-alert up-alert-ok">
                        <i class="fas fa-circle-info"></i> <?= htmlspecialchars($authorPostMsg) ?>
                    </div>
                    <?php endif; ?>

                    <?php if ($isAuthor): ?>
                        <div class="up-card up-card-ok">
                            <div class="up-author-write-wrap">
                                <?php require_once APPROOT . '/Views/user/inc/author_write.php'; ?>
                            </div>
                        </div>
                    <?php elseif (!empty($authorRequest) && ($authorRequest['status'] ?? '') === 'pending'): ?>                        
                        <div class="up-card up-card-pending">
                            <h2 style="margin: 0 0 12px; font-size: 1.2rem; font-weight: 800; color: #0f172a;">
                                <i class="fas fa-hourglass-half" style="color: #fbbf24;"></i> আপনার লেখক হওয়ার রিকোয়েস্ট অপেক্ষমাণ আছে
                            </h2>
                            <?php if (!empty($authorRequest['message'])): ?>
                            <div style="background: #fffbeb; border: 1px solid #fcd34d; border-radius: 10px; padding: 12px 14px; margin-bottom: 12px; color: #92400e; font-size: 0.9rem; white-space: pre-wrap;"><?= htmlspecialchars($authorRequest['message']) ?></div>
                            <?php endif; ?>
                            <p style="margin: 0; color: #92400e; font-size: 0.88rem;">
                                জমা দেওয়ার তারিখ:
                                <?= !empty($authorRequest['created_at']) ? htmlspecialchars(date('d M Y, h:i A', strtotime($authorRequest['created_at']))) : '-' ?>
                            </p>
                            <p style="margin: 10px 0 0; color: #92400e; font-size: 0.88rem;">
                                <i class="fas fa-info-circle"></i> অ্যাডমিন আপনার রিকোয়েস্ট অনুমোদন করলে আপনি লেখা জমা দিতে পারবেন। অনুগ্রহ করে অপেক্ষা করুন।
                            </p>
                        </div>
                    <?php else: ?>
                        <?php if (!empty($authorRequest) && ($authorRequest['status'] ?? '') === 'rejected'): ?>
                        <div class="up-card up-card-rejected" style="margin-bottom: 16px;">
                            <h2 style="margin: 0 0 10px; font-size: 1.15rem; font-weight: 800; color: #0f172a;">
                                <i class="fas fa-circle-xmark" style="color: #f87171;"></i> আপনার রিকোয়েস্ট বাতিল হয়েছে
                            </h2>
                            <?php if (!empty($authorRequest['admin_note'])): ?>
                            <p style="margin: 0 0 8px; color: #991b1b; font-size: 0.9rem;"><strong>অ্যাডমিন নোট:</strong> <?= htmlspecialchars($authorRequest['admin_note']) ?></p>
                            <?php endif; ?>
                            <p style="margin: 0; color: #991b1b; font-size: 0.88rem;">আপনি নিচের ফর্ম থেকে আবার রিকোয়েস্ট পাঠাতে পারেন।</p>
                        </div>
                        <?php endif; ?>

                        <div class="up-card">
                            <h2 style="margin: 0 0 12px; font-size: 1.2rem; font-weight: 800; color: #0f172a;">
                                <i class="fas fa-pen-nib" style="color: #059669;"></i> লেখক হয়ে উঠুন
                            </h2>
                            <p style="margin: 0 0 10px; color: #475569; font-size: 0.92rem; line-height: 1.65;">
                                অনুমোদিত লেখকগণ এখান থেকে প্রবন্ধ, নিবন্ধ ও ইসলামী বিষয়ক লেখা জমা দিতে পারেন।
                                আপনার জমা দেওয়া প্রতিটি লেখা প্রকাশের আগে অ্যাডমিন কর্তৃক পর্যালোচনা করা হয়।
                            </p>
                            <div class="up-aw-notice" style="margin-bottom: 18px;">
                                <strong>যাচাইকরণ প্রয়োজন:</strong> অনুমোদনের জন্য নিচের সব তথ্য সঠিকভাবে পূরণ করুন এবং এনআইডি/পরিচয়পত্রের ছবি ও নিজের ছবি আপলোড করুন। অ্যাডমিন এই নথি যাচাই করে অনুমোদন দেবেন।
                            </div>

                            <form method="POST" action="<?= URLROOT ?>/user/author_request" enctype="multipart/form-data" class="up-verify-form">
                                <?= csrf_field() ?>

                                <div class="up-prof-sec">
                                    <h3 class="up-prof-sec-title"><i class="fas fa-id-card"></i> ব্যক্তিগত তথ্য</h3>
                                    <div class="up-prof-grid">
                                        <div>
                                            <label class="up-prof-label" for="av-full_name">পূর্ণ নাম (এনআইডি অনুযায়ী) <span class="req">*</span></label>
                                            <input type="text" name="full_name" id="av-full_name" required maxlength="150" value="<?= htmlspecialchars($u['name'] ?? '') ?>" class="up-prof-input">
                                        </div>
                                        <div>
                                            <label class="up-prof-label" for="av-father_name">পিতার নাম <span class="req">*</span></label>
                                            <input type="text" name="father_name" id="av-father_name" required maxlength="150" class="up-prof-input">
                                        </div>
                                        <div>
                                            <label class="up-prof-label" for="av-mother_name">মাতার নাম <span class="opt">(ঐচ্ছিক)</span></label>
                                            <input type="text" name="mother_name" id="av-mother_name" maxlength="150" class="up-prof-input">
                                        </div>
                                        <div>
                                            <label class="up-prof-label" for="av-dob">জন্ম তারিখ <span class="req">*</span></label>
                                            <input type="date" name="date_of_birth" id="av-dob" required class="up-prof-input">
                                        </div>
                                        <div>
                                            <label class="up-prof-label" for="av-gender">লিঙ্গ <span class="req">*</span></label>
                                            <select name="gender" id="av-gender" required class="up-prof-input">
                                                <option value="">নির্বাচন করুন</option>
                                                <option value="পুরুষ">পুরুষ</option>
                                                <option value="মহিলা">মহিলা</option>
                                                <option value="অন্যান্য">অন্যান্য</option>
                                            </select>
                                        </div>
                                        <div>
                                            <label class="up-prof-label" for="av-phone">মোবাইল নম্বর</label>
                                            <input type="text" id="av-phone" value="<?= htmlspecialchars($u['phone'] ?? '') ?>" class="up-prof-input" readonly>
                                        </div>
                                    </div>
                                </div>

                                <div class="up-prof-sec">
                                    <h3 class="up-prof-sec-title"><i class="fas fa-fingerprint"></i> পরিচয় যাচাই (এনআইডি)</h3>
                                    <div class="up-prof-grid">
                                        <div>
                                            <label class="up-prof-label" for="av-nid">জাতীয় পরিচয়পত্র (এনআইডি) নম্বর <span class="req">*</span></label>
                                            <input type="text" name="nid_number" id="av-nid" required maxlength="50" inputmode="numeric" placeholder="১০-১৭ সংখ্যার এনআইডি নম্বর" class="up-prof-input">
                                        </div>
                                        <div>
                                            <label class="up-prof-label" for="av-nid_file">এনআইডি / পরিচয়পত্রের ছবি <span class="req">*</span></label>
                                            <input type="file" name="nid_file" id="av-nid_file" accept="image/*,application/pdf" class="up-prof-input up-file-input">
                                            <small class="up-prof-help">JPG, PNG, WEBP বা PDF — সর্বোচ্চ ৫ মেগাবাইট।</small>
                                        </div>
                                        <div class="up-prof-full">
                                            <label class="up-prof-label" for="av-nid_document_url">অথবা এনআইডি ছবির লিঙ্ক</label>
                                            <input type="text" name="nid_document_url" id="av-nid_document_url" maxlength="500" placeholder="https://drive.google.com/..." class="up-prof-input">
                                        </div>
                                    </div>
                                </div>

                                <div class="up-prof-sec">
                                    <h3 class="up-prof-sec-title"><i class="fas fa-camera"></i> নিজের ছবি</h3>
                                    <div class="up-prof-grid">
                                        <div>
                                            <label class="up-prof-label" for="av-photo_file">পাসপোর্ট সাইজের ছবি <span class="opt">(ঐচ্ছিক)</span></label>
                                            <input type="file" name="photo_file" id="av-photo_file" accept="image/*" class="up-prof-input up-file-input">
                                            <small class="up-prof-help">পরিষ্কার মুখমণ্ডলসহ সাম্প্রতিক ছবি।</small>
                                        </div>
                                        <div>
                                            <label class="up-prof-label" for="av-photo_url">অথবা ছবির লিঙ্ক</label>
                                            <input type="text" name="photo_url" id="av-photo_url" maxlength="500" placeholder="https://example.com/photo.jpg" class="up-prof-input">
                                        </div>
                                    </div>
                                </div>

                                <div class="up-prof-sec">
                                    <h3 class="up-prof-sec-title"><i class="fas fa-location-dot"></i> ঠিকানা</h3>
                                    <div class="up-prof-grid">
                                        <div class="up-prof-full">
                                            <label class="up-prof-label" for="av-present">বর্তমান ঠিকানা <span class="req">*</span></label>
                                            <input type="text" name="present_address" id="av-present" required maxlength="255" placeholder="গ্রাম/এলাকা, উপজেলা, জেলা" class="up-prof-input">
                                        </div>
                                        <div class="up-prof-full">
                                            <label class="up-prof-label" for="av-permanent">স্থায়ী ঠিকানা <span class="opt">(ঐচ্ছিক)</span></label>
                                            <input type="text" name="permanent_address" id="av-permanent" maxlength="255" class="up-prof-input">
                                        </div>
                                    </div>
                                </div>

                                <div class="up-prof-sec">
                                    <h3 class="up-prof-sec-title"><i class="fas fa-graduation-cap"></i> শিক্ষা ও পেশা</h3>
                                    <div class="up-prof-grid">
                                        <div>
                                            <label class="up-prof-label" for="av-education">শিক্ষাগত যোগ্যতা <span class="req">*</span></label>
                                            <input type="text" name="education" id="av-education" required maxlength="200" placeholder="যেমন: স্নাতকোত্তর (আল-কুরআন ও ইসলামিক স্টাডিজ)" class="up-prof-input">
                                        </div>
                                        <div>
                                            <label class="up-prof-label" for="av-institution">প্রতিষ্ঠানের নাম <span class="opt">(ঐচ্ছিক)</span></label>
                                            <input type="text" name="institution" id="av-institution" maxlength="200" class="up-prof-input">
                                        </div>
                                        <div>
                                            <label class="up-prof-label" for="av-profession">পেশা <span class="req">*</span></label>
                                            <input type="text" name="profession" id="av-profession" required maxlength="150" value="<?= htmlspecialchars($u['occupation'] ?? '') ?>" class="up-prof-input">
                                        </div>
                                        <div>
                                            <label class="up-prof-label" for="av-workplace">কর্মস্থল <span class="opt">(ঐচ্ছিক)</span></label>
                                            <input type="text" name="workplace" id="av-workplace" maxlength="200" class="up-prof-input">
                                        </div>
                                    </div>
                                </div>

                                <div class="up-prof-sec">
                                    <h3 class="up-prof-sec-title"><i class="fas fa-feather-pointed"></i> লেখালেখির অভিজ্ঞতা</h3>
                                    <div class="up-prof-grid">
                                        <div class="up-prof-full">
                                            <label class="up-prof-label" for="av-experience">লেখালেখির অভিজ্ঞতা <span class="req">*</span></label>
                                            <textarea name="writing_experience" id="av-experience" required maxlength="2000" class="up-prof-area" placeholder="আপনি কী বিষয়ে লিখেন, কত দিন ধরে লিখছেন, কোথায় প্রকাশিত হয়েছে — সংক্ষেপে লিখুন। নতুন হলে 'নতুন' লিখুন।"></textarea>
                                        </div>
                                        <div class="up-prof-full">
                                            <label class="up-prof-label" for="av-samples">প্রকাশিত লেখার নমুনা লিঙ্ক <span class="opt">(ঐচ্ছিক)</span></label>
                                            <textarea name="sample_links" id="av-samples" maxlength="1500" class="up-prof-area" style="min-height: 74px;" placeholder="প্রতি লাইনে একটি লিঙ্ক — ব্লগ, ফেসবুক পোস্ট বা পত্রিকার লেখা"></textarea>
                                        </div>
                                        <div class="up-prof-full">
                                            <label class="up-prof-label" for="av-message">অতিরিক্ত বার্তা <span class="opt">(ঐচ্ছিক)</span></label>
                                            <textarea name="message" id="av-message" maxlength="1000" class="up-prof-area" style="min-height: 74px;" placeholder="কেন আপনি নূর-ল্যাবের লেখক হতে চান"></textarea>
                                        </div>
                                        <div class="up-prof-full">
                                            <label class="up-prof-label" for="av-note">অ্যাডমিনের জন্য নোট <span class="opt">(ঐচ্ছিক)</span></label>
                                            <input type="text" name="verification_note" id="av-note" maxlength="2000" class="up-prof-input" placeholder="যাচাই সংক্রান্ত কোনো বিশেষ তথ্য থাকলে লিখুন">
                                        </div>
                                    </div>
                                </div>

                                <div class="up-prof-sec">
                                    <h3 class="up-prof-sec-title"><i class="fas fa-shield-halved"></i> সম্মতি</h3>
                                    <label style="display: flex; align-items: flex-start; gap: 9px; font-size: 0.88rem; color: #334155; line-height: 1.7; cursor: pointer;">
                                        <input type="checkbox" name="agree_terms" value="1" required style="margin-top: 4px; width: 16px; height: 16px; flex-shrink: 0;">
                                        <span>আমি নিশ্চিত করছি যে উপরের সব তথ্য সত্য, এবং আমি নূর-ল্যাবের লেখক নীতিমালা ও শর্তাবলী মেনে চলতে সম্মত।</span>
                                    </label>
                                </div>

                                <button type="submit" class="up-btn-primary"><i class="fas fa-paper-plane"></i> ভেরিফিকেশনসহ রিকোয়েস্ট পাঠান</button>
                            </form>
                        </div>
                    <?php endif; ?>
                </div>
                <?php endif; ?>

                <!-- Public Profile Link Section -->
                <?php if (!$isPreview && !empty($u['id']) && $isAuthor): ?>
                <div id="up-sec-public_profile" class="up-section <?= $activeTab === 'public_profile' ? 'active' : '' ?>">
                    <div class="up-link-card" style="margin-bottom: 0;">
                        <h3 class="up-link-title"><i class="fas fa-link"></i> আপনার পাবলিক প্রোফাইল লিংক</h3>
                        <p class="up-link-sub">
                            এই লিংকটি আপনার নিজস্ব — এখানে আপনার পরিচিতি ও প্রকাশিত সব লেখা দেখা যাবে। লিংকটি কপি করে যেকোনো জায়গায় শেয়ার বা মার্কেটিং করতে পারবেন।
                        </p>
                        <?php if ($authorPublicUrl !== ''): ?>
                        <div class="up-link-row">
                            <input type="text" id="up-public-link" class="up-link-input" value="<?= htmlspecialchars($authorPublicUrl) ?>" readonly onclick="this.select();">
                            <button type="button" id="up-copy-link" class="up-link-btn up-link-btn-primary"><i class="fas fa-copy"></i> <span>কপি করুন</span></button>
                            <a href="<?= htmlspecialchars($authorPublicUrl) ?>" target="_blank" rel="noopener" class="up-link-btn up-link-btn-ghost"><i class="fas fa-arrow-up-right-from-square"></i> দেখুন</a>
                        </div>
                        <?php else: ?>
                        <p class="up-link-sub" style="color:#b45309; margin-bottom: 12px;"><i class="fas fa-triangle-exclamation"></i> আপনার ইউজারনেম এখনো তৈরি হয়নি — নিচে একটি ইউজারনেম দিয়ে সেভ করুন।</p>
                        <?php endif; ?>

                        <form method="POST" action="<?= URLROOT ?>/user/public_profile" class="up-link-slug-form">
                            <?= csrf_field() ?>
                            <input type="hidden" name="action" value="update_author_slug">
                            <label class="up-prof-label" for="up-author-slug">আপনার ইউজারনেম (লিংকের শেষ অংশ)</label>
                            <div class="up-link-prefix">
                                <span class="up-link-prefix-text"><?= htmlspecialchars(URLROOT) ?>/author/</span>
                                <input type="text" name="author_slug" id="up-author-slug" class="up-link-input"
                                       value="<?= htmlspecialchars($authorSlug) ?>"
                                       placeholder="যেমন: alannur-khan" maxlength="40"
                                       oninput="this.value = this.value.toLowerCase().replace(/[^a-z0-9\-_]+/g, '-');">
                            </div>
                            <small class="up-prof-help"><i class="fas fa-info-circle"></i> শুধু ইংরেজি ছোট হাতের অক্ষর (a-z), সংখ্যা (0-9), হাইফেন (-) ও আন্ডারস্কোর (_) ব্যবহার করুন — ৩ থেকে ৪০ অক্ষর।</small>
                            <button type="submit" class="up-link-btn up-link-btn-primary" style="margin-top: 10px;"><i class="fas fa-floppy-disk"></i> ইউজারনেম সেভ করুন</button>
                        </form>
                    </div>
                    <script>
                    (function () {
                        var btn = document.getElementById('up-copy-link');
                        var field = document.getElementById('up-public-link');
                        if (!btn || !field) return;
                        btn.addEventListener('click', function () {
                            var done = function () {
                                btn.innerHTML = '<i class="fas fa-check"></i> <span>কপি হয়েছে</span>';
                                setTimeout(function () { btn.innerHTML = '<i class="fas fa-copy"></i> <span>কপি করুন</span>'; }, 1800);
                            };
                            var text = field.value;
                            if (navigator.clipboard && navigator.clipboard.writeText) {
                                navigator.clipboard.writeText(text).then(done).catch(function () {
                                    field.select(); document.execCommand('copy'); done();
                                });
                            } else {
                                field.select(); document.execCommand('copy'); done();
                            }
                        });
                    })();
                    </script>
                </div>
                <?php endif; ?>

                <!-- 9. My Posts Section -->
                <?php if (!$isPreview && !empty($u['id'])): ?>
                <div id="up-sec-my_posts" class="up-section <?= $activeTab === 'my_posts' ? 'active' : '' ?>">
                    <?php if ($authorPostMsg !== ''): ?>
                    <div class="up-alert up-alert-ok" style="margin-bottom: 16px;">
                        <i class="fas fa-circle-info"></i> <?= htmlspecialchars($authorPostMsg) ?>
                    </div>
                    <?php endif; ?>
                    <div class="up-card" style="margin-bottom: 18px;">
                        <h2 style="margin: 0 0 6px; font-size: 1.2rem; font-weight: 800; color: #0f172a;">
                            <i class="fas fa-file-lines" style="color: #0f766e;"></i> আমার লেখা
                        </h2>
                        <p style="margin: 0; color: #475569; font-size: 0.9rem;">
                            আপনার জমা দেওয়া সব লেখা, তাদের অবস্থা এবং সম্পাদনার সুযোগ এক জায়গায়।
                        </p>
                    </div>
                    <?php if ($isAuthor): ?>
                        <?php require_once APPROOT . '/Views/user/inc/author_posts.php'; ?>
                    <?php else: ?>
                        <div class="up-card up-card-pending">
                            <h3 style="margin: 0 0 8px; font-size: 1.05rem; font-weight: 800; color: #92400e;">
                                <i class="fas fa-circle-info"></i> এখনো আপনি অনুমোদিত লেখক নন
                            </h3>
                            <p style="margin: 0 0 14px; color: #78350f; font-size: 0.9rem; line-height: 1.7;">
                                লেখা জমা দিতে এবং এখানে নিজের লেখার তালিকা দেখতে প্রথমে লেখক হওয়ার অনুমোদন নিতে হবে।
                            </p>
                            <a class="up-btn-primary" href="<?= URLROOT ?>/user/author"><i class="fas fa-pen-nib"></i> লেখক প্যানেলে যান</a>
                        </div>
                    <?php endif; ?>
                </div>
                <?php endif; ?>


                <!-- পড়ার পরিকল্পনা -->
                <div id="up-sec-quran-plan" class="up-section <?= $activeTab === 'quran-plan' ? 'active' : '' ?>">
                    <div class="up-plan-hero">
                        <div class="up-plan-top">
                            <div class="up-plan-title"><i class="fas fa-bullseye"></i> কুরআন পড়ার পরিকল্পনা</div>
                            <div class="up-plan-pct"><?= \App\Helpers\UserPanelHelper::bnNumber((int)round($qPlanProg['pct'] ?? 0)) ?>%</div>
                        </div>

                        <?php if (!empty($qPlanProg['active'])): ?>
                            <div class="up-plan-today">
                                <div class="up-plan-today-lbl">আজকের অংশ</div>
                                <div class="up-plan-today-range">
                                    <?= htmlspecialchars($qPlanProg['today_from_lbl']) ?>
                                    <?php if ($qPlanProg['today_from_lbl'] !== $qPlanProg['today_to_lbl']): ?>
                                        — <?= htmlspecialchars($qPlanProg['today_to_lbl']) ?>
                                    <?php endif; ?>
                                </div>
                                <div class="up-plan-today-meta">
                                    আজ পড়েছেন <?= \App\Helpers\UserPanelHelper::bnNumber((int)$qPlanProg['today_ayahs']) ?> আয়াত · লক্ষ্য <?= \App\Helpers\UserPanelHelper::bnNumber((int)$qPlanProg['daily']) ?> আয়াত
                                </div>
                                <div class="up-plan-bar"><span style="width: <?= (int)$qPlanProg['today_pct'] ?>%"></span></div>
                            </div>
                        <?php else: ?>
                            <p class="up-ib-hint" style="margin:0 0 12px;">নিচে দৈনিক লক্ষ্য বা খতমের দিন সংখ্যা নির্ধারণ করুন — তারপর প্রতিদিনের অংশ এখানে দেখাবে।</p>
                        <?php endif; ?>

                        <div class="up-plan-stats">
                            <div class="up-plan-stat">
                                <div class="up-plan-stat-l">পড়া হয়েছে</div>
                                <div class="up-plan-stat-v"><?= \App\Helpers\UserPanelHelper::bnNumber((int)($qPlanProg['read'] ?? 0)) ?> আয়াত</div>
                            </div>
                            <div class="up-plan-stat">
                                <div class="up-plan-stat-l">বাকি আছে</div>
                                <div class="up-plan-stat-v"><?= \App\Helpers\UserPanelHelper::bnNumber((int)($qPlanProg['remaining'] ?? 0)) ?> আয়াত</div>
                            </div>
                            <div class="up-plan-stat">
                                <div class="up-plan-stat-l">এই সপ্তাহে</div>
                                <div class="up-plan-stat-v"><?= \App\Helpers\UserPanelHelper::bnNumber((int)($qPlanProg['week_ayahs'] ?? 0)) ?> আয়াত</div>
                            </div>
                            <div class="up-plan-stat">
                                <div class="up-plan-stat-l">সমাপ্তির সম্ভাব্য তারিখ</div>
                                <div class="up-plan-stat-v"><?= htmlspecialchars(\App\Helpers\UserPanelHelper::bnDate($qPlanProg['finish'] ?? '')) ?></div>
                            </div>
                        </div>

                        <?php if (!empty($qPlanProg['last7'])): ?>
                        <div class="up-plan-week">
                            <?php
                            $maxD = max(1, max($qPlanProg['last7']));
                            $wdBn = ['শনি','রবি','সোম','মঙ্গল','বুধ','বৃহস্পতি','শুক্র'];
                            foreach ($qPlanProg['last7'] as $d => $v):
                                $hPct = (int)round(($v / $maxD) * 100);
                                $dow = (int)date('w', strtotime($d));
                            ?>
                            <div class="up-plan-day">
                                <div class="up-plan-day-b"><i style="height: <?= max(3, $hPct) ?>%"></i></div>
                                <div class="up-plan-day-v"><?= \App\Helpers\UserPanelHelper::bnNumber((int)$v) ?></div>
                                <div class="up-plan-day-n"><?= $wdBn[($dow + 1) % 7] ?></div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                        <?php endif; ?>
                    </div>

                    <div class="up-card">
                        <h3 class="up-ov-h"><i class="fas fa-sliders"></i> প্ল্যান সেট করুন</h3>
                        <form method="POST" action="<?= URLROOT ?>/user/quran_plan">
                            <?= csrf_field() ?>
                            <input type="hidden" name="action" value="quran_plan_save">
                            <div class="up-plan-form">
                                <div class="up-plan-field">
                                    <label>দৈনিক লক্ষ্য (আয়াত)</label>
                                    <input type="number" name="daily_goal" min="0" max="300" value="<?= (int)($qPlan['daily_goal'] ?? 0) ?>" placeholder="যেমন ২০">
                                </div>
                                <div class="up-plan-field">
                                    <label>খতমের দিন সংখ্যা</label>
                                    <select name="khatm_days">
                                        <?php foreach ([0 => 'নির্বাচন করুন', 30 => '৩০ দিনে খতম', 60 => '৬০ দিনে খতম', 90 => '৯০ দিনে খতম', 180 => '১৮০ দিনে খতম', 365 => 'এক বছরে খতম'] as $dv => $dl): ?>
                                        <option value="<?= $dv ?>" <?= (int)($qPlan['khatm_days'] ?? 0) === $dv ? 'selected' : '' ?>><?= $dl ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <div class="up-plan-field">
                                    <label>শুরুর তারিখ</label>
                                    <input type="date" name="start_date" value="<?= htmlspecialchars(($qPlan['start_date'] ?? '') !== '' ? $qPlan['start_date'] : $ibToday) ?>">
                                </div>
                                <div class="up-plan-field">
                                    <label>শুরুর সূরা</label>
                                    <select name="start_surah">
                                        <?php foreach ($surahNames as $si => $sn): $snNum = $si + 1; ?>
                                        <option value="<?= $snNum ?>" <?= (int)($qPlan['start_surah'] ?? 1) === $snNum ? 'selected' : '' ?>><?= \App\Helpers\UserPanelHelper::bnNumber($snNum) ?>. <?= htmlspecialchars($sn) ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <div class="up-plan-field">
                                    <label>শুরুর আয়াত</label>
                                    <input type="number" name="start_ayah" min="1" value="<?= (int)($qPlan['start_ayah'] ?? 1) ?>">
                                </div>
                                <div class="up-plan-field">
                                    <label>&nbsp;</label>
                                    <button type="submit" class="up-ib-fast" style="--fc: #6d28d9; width: 100%; justify-content: center;"><i class="fas fa-check"></i> সংরক্ষণ করুন</button>
                                </div>
                            </div>
                        </form>
                        <p class="up-ib-hint" style="margin-top:12px;">
                            বর্তমান অবস্থান: <strong><?= htmlspecialchars($qPlanProg['current'] ?: '—') ?></strong>
                            <?php if (!empty($qPlanProg['start_label'])): ?>
                                · শুরু: <strong><?= htmlspecialchars($qPlanProg['start_label']) ?></strong>
                            <?php endif; ?>
                            <?php if (!empty($qPlanProg['days_left'])): ?>
                                · আনুমানিক <?= \App\Helpers\UserPanelHelper::bnNumber((int)$qPlanProg['days_left']) ?> দিন বাকি
                            <?php endif; ?>
                        </p>
                    </div>
                </div>

                <!-- দুআর সংগ্রহ -->
                <div id="up-sec-duas" class="up-section <?= $activeTab === 'duas' ? 'active' : '' ?>">
                    <div class="up-card" style="margin-bottom:18px;">
                        <h3 class="up-ov-h"><i class="fas fa-plus"></i> নিজের দুআ যোগ করুন</h3>
                        <form method="POST" action="<?= URLROOT ?>/user/duas" class="up-dua-form">
                            <?= csrf_field() ?>
                            <input type="hidden" name="action" value="dua_add">
                            <input type="text" name="title" required placeholder="শিরোনাম (যেমন: ঘুমানোর আগে)" maxlength="180">
                            <textarea name="arabic" rows="2" dir="rtl" placeholder="আরবি লেখা (ঐচ্ছিক)"></textarea>
                            <textarea name="bangla" rows="2" placeholder="বাংলা অর্থ / উচ্চারণ (ঐচ্ছিক)"></textarea>
                            <input type="text" name="reference" placeholder="রেফারেন্স (যেমন: সহিহ বুখারি ৬৩০৬)" maxlength="180">
                            <textarea name="note" rows="2" placeholder="নিজের নোট (ঐচ্ছিক)"></textarea>
                            <div><button type="submit" class="up-ib-fast" style="--fc: #0f766e;"><i class="fas fa-plus"></i> সংগ্রহে যোগ করুন</button></div>
                        </form>
                    </div>

                    <div class="up-card" style="margin-bottom:18px;">
                        <h3 class="up-ov-h"><i class="fas fa-wand-magic-sparkles"></i> প্রস্তুত দুআ — এক ক্লিকে যোগ করুন</h3>
                        <div class="up-dua-presets">
                            <?php foreach ($duaPresets as $pd): ?>
                            <form method="POST" action="<?= URLROOT ?>/user/duas" style="display:inline;">
                                <?= csrf_field() ?>
                                <input type="hidden" name="action" value="dua_preset">
                                <input type="hidden" name="preset_key" value="<?= htmlspecialchars($pd['key']) ?>">
                                <button type="submit"><i class="fas fa-plus"></i> <?= htmlspecialchars($pd['title']) ?></button>
                            </form>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <div class="up-card">
                        <h3 class="up-ov-h"><i class="fas fa-hands-praying"></i> আমার সংগৃহীত দুআ (<?= \App\Helpers\UserPanelHelper::bnNumber(count($duas)) ?>)</h3>
                        <?php if (empty($duas)): ?>
                            <p class="up-ov-empty">এখনো কোনো দুআ সংগৃহীত হয়নি। উপরের প্রস্তুত তালিকা থেকে যোগ করুন।</p>
                        <?php else: foreach ($duas as $du): ?>
                            <div class="up-dua-item <?= !empty($du['is_favorite']) ? 'fav' : '' ?>">
                                <div class="up-dua-head">
                                    <span class="up-dua-name"><?= htmlspecialchars($du['title']) ?></span>
                                    <span class="up-dua-actions">
                                        <form method="POST" action="<?= URLROOT ?>/user/duas" style="display:inline;">
                                            <?= csrf_field() ?>
                                            <input type="hidden" name="action" value="dua_favorite">
                                            <input type="hidden" name="dua_id" value="<?= (int)$du['id'] ?>">
                                            <button type="submit" title="প্রিয় তালিকায়"><i class="fas fa-star" style="<?= !empty($du['is_favorite']) ? 'color:#f59e0b;' : '' ?>"></i></button>
                                        </form>
                                        <form method="POST" action="<?= URLROOT ?>/user/duas" style="display:inline;" onsubmit="return confirm('দুআটি মুছে ফেলবেন?');">
                                            <?= csrf_field() ?>
                                            <input type="hidden" name="action" value="dua_delete">
                                            <input type="hidden" name="dua_id" value="<?= (int)$du['id'] ?>">
                                            <button type="submit" title="মুছুন"><i class="fas fa-trash"></i></button>
                                        </form>
                                    </span>
                                </div>
                                <?php if (trim((string)$du['arabic']) !== ''): ?>
                                    <div class="up-dua-ar" dir="rtl"><?= nl2br(htmlspecialchars($du['arabic'])) ?></div>
                                <?php endif; ?>
                                <?php if (trim((string)$du['bangla']) !== ''): ?>
                                    <div class="up-dua-bn"><?= nl2br(htmlspecialchars($du['bangla'])) ?></div>
                                <?php endif; ?>
                                <?php if (trim((string)$du['note']) !== ''): ?>
                                    <div class="up-dua-bn" style="font-style:italic; color:#94a3b8; margin-top:4px;"><?= nl2br(htmlspecialchars($du['note'])) ?></div>
                                <?php endif; ?>
                                <?php if (trim((string)$du['reference']) !== ''): ?>
                                    <div class="up-dua-ref"><i class="fas fa-book-open"></i> <?= htmlspecialchars($du['reference']) ?></div>
                                <?php endif; ?>
                            </div>
                        <?php endforeach; endif; ?>
                    </div>
                </div>

                <!-- সেটিংস -->
                <div id="up-sec-settings" class="up-section <?= $activeTab === 'settings' ? 'active' : '' ?>">
                    <div class="up-card" style="margin-bottom:18px;">
                        <h3 class="up-ov-h"><i class="fas fa-bell"></i> বিজ্ঞপ্তি সেটিংস</h3>
                        <form method="POST" action="<?= URLROOT ?>/user/settings">
                            <?= csrf_field() ?>
                            <input type="hidden" name="action" value="settings_save">
                            <?php
                            $setRows = [
                                'notif_community' => ['কমিউনিটি বার্তা', 'কমিউনিটিতে নতুন মেসেজ বা রিপ্লাই এলে'],
                                'notif_posts'     => ['নতুন লেখা', 'সাইটে নতুন আর্টিকেল প্রকাশ হলে'],
                                'notif_answers'   => ['প্রশ্নের উত্তর', 'আপনার প্রশ্নের উত্তর দিলে'],
                                'notif_ibadat'    => ['ইবাদত রিমাইন্ডার', 'নামাজ ও রোজার হিসাব সংক্রান্ত'],
                                'notif_quran'     => ['কুরআন ও হিফয', 'পড়ার পরিকল্পনা ও হিফযের অগ্রগতি'],
                                'digest_weekly'   => ['সাপ্তাহিক সারসংক্ষেপ', 'সপ্তাহ শেষে এক কড়িকাঠে সারসংক্ষেপ'],
                            ];
                            foreach ($setRows as $sk => $sl):
                            ?>
                            <div class="up-set-row">
                                <div>
                                    <div class="up-set-lbl"><?= $sl[0] ?></div>
                                    <div class="up-set-sub"><?= $sl[1] ?></div>
                                </div>
                                <label class="up-set-switch">
                                    <input type="checkbox" name="<?= $sk ?>" value="1" <?= !empty($panelSet[$sk]) ? 'checked' : '' ?>>
                                    <span></span>
                                </label>
                            </div>
                            <?php endforeach; ?>
                            <div style="margin-top:14px;">
                                <button type="submit" class="up-ib-fast" style="--fc: #0f766e;"><i class="fas fa-check"></i> সেটিংস সংরক্ষণ করুন</button>
                            </div>
                        </form>
                    </div>

                    <div class="up-card">
                        <h3 class="up-ov-h"><i class="fas fa-lock"></i> পাসওয়ার্ড পরিবর্তন</h3>
                        <form method="POST" action="<?= URLROOT ?>/user/settings" class="up-set-form">
                            <?= csrf_field() ?>
                            <input type="hidden" name="action" value="change_password">
                            <input type="password" name="current_password" required placeholder="বর্তমান পাসওয়ার্ড" autocomplete="current-password">
                            <input type="password" name="new_password" required minlength="6" placeholder="নতুন পাসওয়ার্ড (অন্তত ৬ অক্ষর)" autocomplete="new-password">
                            <input type="password" name="confirm_password" required minlength="6" placeholder="নতুন পাসওয়ার্ড আবার লিখুন" autocomplete="new-password">
                            <div><button type="submit" class="up-ib-fast" style="--fc: #b45309;"><i class="fas fa-key"></i> পাসওয়ার্ড পরিবর্তন করুন</button></div>
                        </form>
                        <p class="up-ib-hint" style="margin-top:12px;">পাসওয়ার্ড পরিবর্তনের পরও আপনি লগইন থাকবেন।</p>
                    </div>
                </div>

                <!-- আমার মন্তব্য -->
                <div id="up-sec-my-comments" class="up-section <?= $activeTab === 'my-comments' ? 'active' : '' ?>">
                    <div class="up-card">
                        <h3 class="up-ov-h"><i class="fas fa-comment-dots"></i> আমার মন্তব্য (<?= \App\Helpers\UserPanelHelper::bnNumber(count($myComments)) ?>)</h3>
                        <?php if (empty($myComments)): ?>
                            <p class="up-ov-empty">আপনি এখনো কোনো আর্টিকেলে মন্তব্য করেননি।</p>
                        <?php else: foreach ($myComments as $mc): ?>
                            <div class="up-cmt-item">
                                <div class="up-cmt-head">
                                    <?php if (!empty($mc['slug'])): ?>
                                        <a class="up-cmt-post" href="<?= URLROOT ?>/<?= rawurlencode((string)$mc['slug']) ?>"><i class="fas fa-newspaper"></i> <?= htmlspecialchars((string)($mc['title'] ?: 'আর্টিকেল #' . $mc['post_id'])) ?></a>
                                    <?php else: ?>
                                        <span class="up-cmt-post">আর্টিকেল #<?= (int)$mc['post_id'] ?></span>
                                    <?php endif; ?>
                                    <span>
                                        <span class="up-cmt-badge <?= ($mc['status'] ?? '') === 'approved' ? 'approved' : 'pending' ?>"><?= ($mc['status'] ?? '') === 'approved' ? 'প্রকাশিত' : 'অপেক্ষমাণ' ?></span>
                                        <span class="up-cmt-date"><?= htmlspecialchars(date('d M, Y', strtotime((string)$mc['created_at']))) ?></span>
                                    </span>
                                </div>
                                <div class="up-cmt-txt"><?= nl2br(htmlspecialchars((string)$mc['comment'])) ?></div>
                            </div>
                        <?php endforeach; endif; ?>
                    </div>
                </div>
            </main>
        </div>
    </div>
</div>


<script>
window.__upOnce = function (key, fn) {
    window.__upOnceKeys = window.__upOnceKeys || {};
    if (window.__upOnceKeys[key]) { return; }
    window.__upOnceKeys[key] = 1;
    fn();
};
</script>
<script data-up-init>
(function () {
    function syncHeadHeight() {
        var heads = document.querySelectorAll('.up-topbar');
        var h = 0;
        for (var i = 0; i < heads.length; i++) {
            var r = heads[i].getBoundingClientRect();
            if (r.bottom > h) { h = r.bottom; }
        }
        if (h < 0) { h = 0; }
        document.documentElement.style.setProperty('--up-head-h', Math.round(h) + 'px');
    }
    syncHeadHeight();
    window.__upOnce('headheight', function () {
        window.addEventListener('load', syncHeadHeight);
        window.addEventListener('resize', syncHeadHeight);
    });
})();
</script>

<script data-up-init>
(function () {
    var root = document.documentElement;
    var btn = document.getElementById('up-theme-toggle');
    if (!btn) { return; }
    var label = btn.querySelector('.up-mode-text');
    var icon = btn.querySelector('i');

    function syncFrames(isDark) {
        var frames = document.querySelectorAll('.up-rd-frame');
        for (var i = 0; i < frames.length; i++) {
            try {
                frames[i].contentWindow.postMessage({ type: 'up-theme', theme: isDark ? 'dark' : 'light' }, location.origin);
            } catch (e) {}
        }
    }

    function paint(isDark) {
        if (isDark) { root.classList.add('up-dark'); } else { root.classList.remove('up-dark'); }
        btn.setAttribute('aria-pressed', isDark ? 'true' : 'false');
        if (label) { label.textContent = isDark ? 'ডার্ক মোড' : 'লাইট মোড'; }
        if (icon) { icon.className = isDark ? 'fas fa-moon' : 'fas fa-sun'; }
        syncFrames(isDark);
    }

    var stored = 'light';
    try { stored = localStorage.getItem('up_theme') || 'light'; } catch (e) {}
    paint(stored === 'dark');

    btn.addEventListener('click', function () {
        var next = !root.classList.contains('up-dark');
        try { localStorage.setItem('up_theme', next ? 'dark' : 'light'); } catch (e) {}
        paint(next);
    });
})();
</script>

<script data-up-init>
(function () {
    var wrap = document.getElementById('up-notif-wrap');
    if (!wrap) { return; }
    var btn   = document.getElementById('up-notif-btn');
    var panel = document.getElementById('up-notif-panel');
    var badge = document.getElementById('up-notif-badge');
    var marked = false;

    function close() {
        panel.classList.remove('open');
        btn.setAttribute('aria-expanded', 'false');
    }

    btn.addEventListener('click', function (e) {
        e.stopPropagation();
        var open = panel.classList.toggle('open');
        btn.setAttribute('aria-expanded', open ? 'true' : 'false');
        if (open && !marked) {
            marked = true;
            fetch('<?= URLROOT ?>/api/user/notifications/read', { method: 'POST', headers: { 'Content-Type': 'application/json' }, body: '{}' })
                .then(function (r) { return r.json(); })
                .then(function () {
                    if (badge) { badge.style.display = 'none'; }
                    btn.classList.remove('has-unread');
                    document.querySelectorAll('.up-notif-item.unread').forEach(function (el) { el.classList.remove('unread'); });
                })
                .catch(function () {});
        }
    });

    window.__upOnce('notifGlobal', function () {
        document.addEventListener('click', function (e) {
            var w = document.getElementById('up-notif-wrap');
            if (!w) { return; }
            if (!w.contains(e.target)) {
                var dd = w.querySelector('.up-notif-dd');
                if (dd) { dd.classList.remove('open'); }
            }
        });
        document.addEventListener('keydown', function (e) {
            if (e.key !== 'Escape') { return; }
            var dd = document.querySelector('#up-notif-wrap .up-notif-dd.open');
            if (dd) { dd.classList.remove('open'); }
        });
    });
})();
</script>


<script data-up-init>
(function () {
    var list = document.getElementById('up-cm-list');
    if (!list) { return; }
    var api   = '<?= URLROOT ?>/api/user/community/messages';
    var lastId = parseInt(list.getAttribute('data-last') || '0', 10) || 0;
    var modal = document.getElementById('up-cm-modal');
    var modalText = document.getElementById('up-cm-modal-text');
    var reportId  = document.getElementById('up-cm-report-id');
    var empty = document.getElementById('up-cm-empty');

    function scrollBottom() { list.scrollTop = list.scrollHeight; }

    function bindReport(btn) {
        btn.addEventListener('click', function () {
            if (!modal) return;
            reportId.value = btn.getAttribute('data-id') || '0';
            modalText.textContent = (btn.getAttribute('data-name') || '') + ': ' + (btn.getAttribute('data-text') || '');
            modal.classList.add('open');
        });
    }
    Array.prototype.forEach.call(list.querySelectorAll('.up-cm-report'), bindReport);

    if (modal) {
        var cancel = document.getElementById('up-cm-cancel');
        if (cancel) cancel.addEventListener('click', function () { modal.classList.remove('open'); });
        modal.addEventListener('click', function (e) { if (e.target === modal) modal.classList.remove('open'); });
        window.__upOnce('cmEscape', function () {
            document.addEventListener('keydown', function (e) {
                if (e.key !== 'Escape') { return; }
                var m = document.getElementById('up-cm-modal');
                if (m) { m.classList.remove('open'); }
            });
        });
    }

    function addRow(m) {
        if (list.querySelector('.up-cm-row[data-id="' + m.id + '"]')) return;
        if (empty) { empty.style.display = 'none'; }
        var row = document.createElement('div');
        row.className = 'up-cm-row' + (m.mine ? ' mine' : '');
        row.setAttribute('data-id', m.id);
        row.innerHTML = '<div class="up-cm-av"></div>'
            + '<div class="up-cm-body">'
            + '<div class="up-cm-name"></div>'
            + '<div class="up-cm-bubble"><div class="up-cm-txt"></div></div>'
            + '<div class="up-cm-meta"><span><i class="far fa-clock"></i> ' + (m.time || '') + '</span></div>'
            + '</div>';
        row.querySelector('.up-cm-av').textContent = m.initial || '';
        var nameEl = row.querySelector('.up-cm-name');
        nameEl.textContent = m.name || '';
        if (m.mine) {
            var you = document.createElement('span');
            you.className = 'up-cm-you';
            you.textContent = 'আপনি';
            nameEl.appendChild(you);
        }
        row.querySelector('.up-cm-txt').textContent = m.message;
        if (!m.mine) {
            var meta = row.querySelector('.up-cm-meta');
            var btn = document.createElement('button');
            btn.type = 'button';
            btn.className = 'up-cm-report';
            btn.setAttribute('data-id', m.id);
            btn.setAttribute('data-name', m.name || '');
            btn.setAttribute('data-text', String(m.message || '').slice(0, 160));
            btn.innerHTML = '<i class="fas fa-flag"></i> রিপোর্ট';
            bindReport(btn);
            meta.appendChild(btn);
        }
        list.appendChild(row);
    }

    function poll() {
        fetch(api + '?after=' + lastId, { headers: { 'X-Requested-With': 'XMLHttpRequest' } })
            .then(function (r) { return r.json(); })
            .then(function (d) {
                if (!d || !d.success) return;
                if (d.messages && d.messages.length) {
                    var atBottom = (list.scrollHeight - list.scrollTop - list.clientHeight) < 80;
                    d.messages.forEach(addRow);
                    if (atBottom) scrollBottom();
                    var cnt = document.getElementById('up-cm-count');
                    if (cnt) cnt.textContent = String((parseInt(cnt.textContent, 10) || 0) + d.messages.length);
                }
                if (d.last_id) lastId = d.last_id;
            })
            .catch(function () {});
    }

    var input = document.getElementById('up-cm-input');
    if (input) {
        input.addEventListener('keydown', function (e) {
            if (e.key === 'Enter' && !e.shiftKey) {
                e.preventDefault();
                var f = input.closest('form');
                if (f && input.value.trim() !== '') f.submit();
            }
        });
    }

    scrollBottom();
    if (window.__upCmTimer) { clearInterval(window.__upCmTimer); }
    window.__upCmTimer = setInterval(poll, 8000);
})();
</script>

<script data-up-init>
(function () {
    var tap = document.getElementById('up-ib-tap');
    if (!tap) { return; }
    var api      = '<?= URLROOT ?>/api/user/ibadat/dhikr';
    var countEl  = document.getElementById('up-ib-count');
    var totalEl  = document.getElementById('up-ib-total');
    var curEl    = document.getElementById('up-ib-current');
    var resetBtn = document.getElementById('up-ib-reset');
    var phrase   = 'subhanallah';
    var counts   = {};
    var names    = {};
    var goal     = 33;
    try { goal = parseInt(localStorage.getItem('up_zikr_goal') || '33', 10); } catch (e) { goal = 33; }
    if (isNaN(goal) || goal < 0) { goal = 33; }
    var goalLbl  = document.getElementById('up-ib-goal-lbl');
    var goalBar  = document.getElementById('up-ib-goal-bar');
    var goalWrap = document.getElementById('up-ib-goal-bar-wrap');

    function paintGoal() {
        var c = counts[phrase] || 0;
        if (goalLbl) { goalLbl.textContent = goal > 0 ? bn(goal) : '\u221e'; }
        var pct = goal > 0 ? Math.min(100, Math.round((c / goal) * 100)) : (c > 0 ? 100 : 0);
        if (goalBar) { goalBar.style.width = pct + '%'; }
        if (goalWrap) { goalWrap.classList.toggle('done', goal > 0 && c >= goal); }
        Array.prototype.forEach.call(document.querySelectorAll('#up-ib-goal-chips button'), function (b) {
            b.classList.toggle('active', parseInt(b.getAttribute('data-goal'), 10) === goal);
        });
    }

    function bn(n) {
        var map = {'0':'০','1':'১','2':'২','3':'৩','4':'৪','5':'৫','6':'৬','7':'৭','8':'৮','9':'৯'};
        return String(n).replace(/[0-9]/g, function (d) { return map[d]; });
    }

    Array.prototype.forEach.call(document.querySelectorAll('.up-ib-pc'), function (el) {
        var p = el.getAttribute('data-phrase');
        counts[p] = parseInt((el.querySelector('b').textContent || '0').replace(/[^0-9]/g, ''), 10) || 0;
        names[p]  = el.querySelector('em').textContent || '';
    });

    function paintTotal(t) {
        if (totalEl) { totalEl.textContent = bn(t); }
        paintGoal();
    }

    function syncCounts(by) {
        if (!by) return;
        Object.keys(by).forEach(function (p) {
            counts[p] = by[p];
            var el = document.querySelector('.up-ib-pc[data-phrase="' + p + '"] b');
            if (el) el.textContent = bn(by[p]);
        });
        if (countEl) countEl.textContent = bn(counts[phrase] || 0);
        paintGoal();
    }

    Array.prototype.forEach.call(document.querySelectorAll('.up-ib-phrase'), function (btn) {
        btn.addEventListener('click', function () {
            Array.prototype.forEach.call(document.querySelectorAll('.up-ib-phrase'), function (b) { b.classList.remove('active'); });
            btn.classList.add('active');
            phrase = btn.getAttribute('data-phrase');
            if (curEl) curEl.textContent = names[phrase] || btn.textContent;
            if (countEl) countEl.textContent = bn(counts[phrase] || 0);
            paintGoal();
        });
    });

    var pending = 0;
    var busy = false;
    function flush() {
        if (busy || pending <= 0) return;
        var send = pending;
        pending = 0;
        busy = true;
        var body = 'phrase=' + encodeURIComponent(phrase) + '&delta=' + send;
        fetch(api, {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded', 'X-Requested-With': 'XMLHttpRequest' },
            body: body
        }).then(function (r) { return r.json(); })
          .then(function (d) {
              busy = false;
              if (d && d.success) {
                  syncCounts(d.by_phrase);
                  paintTotal(d.total);
              }
              if (pending > 0) flush();
          })
          .catch(function () { busy = false; pending += send; });
    }

    tap.addEventListener('click', function () {
        counts[phrase] = (counts[phrase] || 0) + 1;
        if (countEl) countEl.textContent = bn(counts[phrase]);
        var el = document.querySelector('.up-ib-pc[data-phrase="' + phrase + '"] b');
        if (el) el.textContent = bn(counts[phrase]);
        pending += 1;
        flush();
        paintGoal();
        tap.classList.remove('pulse');
        void tap.offsetWidth;
        tap.classList.add('pulse');
        if (navigator.vibrate && goal > 0 && counts[phrase] === goal) { try { navigator.vibrate(60); } catch (e) {} }
    });

    Array.prototype.forEach.call(document.querySelectorAll('#up-ib-goal-chips button'), function (b) {
        b.addEventListener('click', function () {
            goal = parseInt(b.getAttribute('data-goal'), 10) || 0;
            try { localStorage.setItem('up_zikr_goal', String(goal)); } catch (e) {}
            paintGoal();
        });
    });

    paintGoal();

    if (resetBtn) {
        resetBtn.addEventListener('click', function () {
            if (!confirm('আজকের এই জিকিরের গণনা রিসেট করবেন?')) return;
            fetch(api, {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded', 'X-Requested-With': 'XMLHttpRequest' },
                body: 'phrase=' + encodeURIComponent(phrase) + '&reset=1'
            }).then(function (r) { return r.json(); })
              .then(function (d) {
                  if (d && d.success) { syncCounts(d.by_phrase); paintTotal(d.total); }
              })
              .catch(function () {});
        });
    }
})();
</script>

<script data-up-init>
(function () {
    Array.prototype.forEach.call(document.querySelectorAll('[data-nav-toggle]'), function (btn) {
        btn.addEventListener('click', function () {
            var id = btn.getAttribute('data-nav-toggle');
            var group = document.getElementById(id);
            if (!group) return;
            var open = group.classList.toggle('open');
            btn.setAttribute('aria-expanded', open ? 'true' : 'false');
        });
    });
})();
</script>

<script data-up-init>
/* ইবাদত ট্র্যাকিং — AJAX (পেজ রিলোড ছাড়াই) */
(function () {
    var bnMap = {'0':'০','1':'১','2':'২','3':'৩','4':'৪','5':'৫','6':'৬','7':'৭','8':'৮','9':'৯'};
    function bn(n) { return String(n).replace(/[0-9]/g, function (d) { return bnMap[d]; }); }
    function post(url, body) {
        return fetch(url, {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded', 'X-Requested-With': 'XMLHttpRequest' },
            body: body
        }).then(function (r) { return r.json(); });
    }

    function paintPrayerUI(d) {
        // prayer cards
        Array.prototype.forEach.call(document.querySelectorAll('form.up-ib-prayer'), function (frm) {
            var waqt = frm.querySelector('input[name="waqt"]');
            var done = frm.querySelector('input[name="done"]');
            if (!waqt) return;
            var isDone = !!(d.prayers && d.prayers[waqt.value]);
            frm.classList.toggle('done', isDone);
            if (done) { done.value = isDone ? '0' : '1'; }
            var ic = frm.querySelector('.up-ib-check i');
            if (ic) { ic.className = 'fas ' + (isDone ? 'fa-circle-check' : 'fa-circle'); }
            var st = frm.querySelector('.up-ib-pstate');
            if (st) { st.textContent = isDone ? 'পড়া হয়েছে' : 'বাকি আছে'; }
        });
        // card bar
        var bar = document.querySelector('#up-sec-ibadat .up-ib-bar > span');
        if (bar) { bar.style.width = d.pct + '%'; }
        Array.prototype.forEach.call(document.querySelectorAll('#up-sec-ibadat .up-ib-bar-lbl'), function (el) {
            if (el.textContent.indexOf('ওয়াক্ত') !== -1) {
                el.textContent = bn(d.count) + ' / ৫ ওয়াক্ত সম্পন্ন';
            }
        });
        // sidebar badge
        Array.prototype.forEach.call(document.querySelectorAll('.up-nav-sub-btn .up-badge'), function (el) {
            if (/\/৫$/.test(el.textContent)) {
                el.textContent = bn(d.count) + '/৫';
                el.style.background = d.count === 5 ? '#dcfce7' : '#f1f5f9';
                el.style.color = d.count === 5 ? '#15803d' : '#475569';
            }
        });
        // dashboard pills
        Array.prototype.forEach.call(document.querySelectorAll('.up-ibw-pill'), function (a) {
            var t = a.getAttribute('title') || '';
            var map = { 'ফজর': 'fajr', 'যোহর': 'dhuhr', 'আসর': 'asr', 'মাগরিব': 'maghrib', 'এশা': 'isha' };
            var k = map[t];
            if (!k) return;
            var ok = !!(d.prayers && d.prayers[k]);
            a.classList.toggle('done', ok);
            var i = a.querySelector('i');
            if (i) { i.className = 'fas ' + (ok ? 'fa-circle-check' : 'fa-circle'); }
        });
        // dashboard widget counters
        Array.prototype.forEach.call(document.querySelectorAll('.up-ibw-lbl'), function (el) {
            if (el.textContent.indexOf('আজকের নামাজ') !== -1) {
                var s = el.querySelector('span');
                if (s) { s.textContent = bn(d.count) + '/৫'; }
            }
        });
        var wbar = document.querySelector('.up-ibw-bar > span');
        if (wbar) { wbar.style.width = d.pct + '%'; }
    }

    // prayer
    Array.prototype.forEach.call(document.querySelectorAll('form.up-ib-prayer'), function (frm) {
        frm.addEventListener('submit', function (e) {
            e.preventDefault();
            var waqt = frm.querySelector('input[name="waqt"]');
            var done = frm.querySelector('input[name="done"]');
            var date = frm.querySelector('input[name="log_date"]');
            if (!waqt || !done) { return; }
            var btn = frm.querySelector('button');
            if (btn) { btn.disabled = true; }
            post(frm.getAttribute('action') ? '<?= URLROOT ?>/api/user/ibadat/prayer' : '<?= URLROOT ?>/api/user/ibadat/prayer',
                'waqt=' + encodeURIComponent(waqt.value) +
                '&done=' + encodeURIComponent(done.value) +
                '&log_date=' + encodeURIComponent(date ? date.value : ''))
                .then(function (d) {
                    if (d && d.success) { paintPrayerUI(d); }
                })
                .catch(function () { frm.submit(); })
                .then(function () { if (btn) { btn.disabled = false; } });
        });
    });

    // fast
    Array.prototype.forEach.call(document.querySelectorAll('.up-ib-fasts form'), function (frm) {
        frm.addEventListener('submit', function (e) {
            e.preventDefault();
            var st = frm.querySelector('input[name="status"]');
            var date = frm.querySelector('input[name="log_date"]');
            if (!st) { return; }
            post('<?= URLROOT ?>/api/user/ibadat/fast',
                'status=' + encodeURIComponent(st.value) +
                '&log_date=' + encodeURIComponent(date ? date.value : ''))
                .then(function (d) {
                    if (!d || !d.success) { return; }
                    Array.prototype.forEach.call(document.querySelectorAll('.up-ib-fasts .up-ib-fast'), function (b) {
                        var f2 = b.closest('form');
                        var s2 = f2 ? f2.querySelector('input[name="status"]') : null;
                        b.classList.toggle('active', !!s2 && s2.value === d.status);
                    });
                    var box = document.querySelector('.up-ibw-box .up-ibw-box-val');
                    if (box) {
                        box.textContent = d.status === 'fasted' ? 'রেখেছি' : (d.status === 'missed' ? 'কাজা' : 'ওজর');
                        box.classList.toggle('ok', d.status === 'fasted');
                    }
                    var note = document.querySelector('#up-sec-ibadat .up-ib-note');
                    if (!note) {
                        var card = document.querySelector('#up-sec-ibadat .up-ib-fasts');
                        if (card && card.parentNode) {
                            var n = document.createElement('div');
                            n.className = 'up-ib-note';
                            n.innerHTML = '<i class="fas fa-circle-info"></i> আজকের রোজার অবস্থা সংরক্ষিত আছে।';
                            card.parentNode.appendChild(n);
                        }
                    }
                })
                .catch(function () { frm.submit(); });
        });
    });
})();
</script>
<style id="upSoftNavCss">
    html.up-loading .user-panel-main { opacity: .45; transition: opacity .12s ease; pointer-events: none; }
    .up-softflash { background: #ecfdf5; border: 1px solid #10b981; color: #065f46; padding: 11px 16px; border-radius: 10px; margin-bottom: 16px; font-weight: 600; }
    .up-softflash.err { background: #fef2f2; border-color: #ef4444; color: #991b1b; }
</style>

<script>
/* ইউজার প্যানেল — সফট নেভিগেশন (AJAX) : শক্তপোক্ত সংস্করণ */
(function () {
    if (window.__upSoftNav) { return; }
    window.__upSoftNav = true;

    var LAYOUT_SEL = '.user-panel-layout';
    var SKIP = ['/user/logout', '/user/login', '/user/register', '/user/forgot'];
    var busy = false;
    var gen = 0;
    var cache = {};          /* url -> { t: timestamp, html: string } */
    var CACHE_MS = 15000;    /* ১৫ সেকেন্ডের হালকা ক্যাশ, দ্রুত ব্যাক/ফরওয়ার্ডের জন্য */
    var pendingUrl = null;

    function layout() { return document.querySelector(LAYOUT_SEL); }

    function isPanelUrl(href) {
        try {
            var u = new URL(href, location.origin);
            if (u.origin !== location.origin) { return false; }
            if (u.pathname.indexOf('/user/') !== 0) { return false; }
            for (var i = 0; i < SKIP.length; i++) {
                if (u.pathname.indexOf(SKIP[i]) === 0) { return false; }
            }
            return true;
        } catch (e) { return false; }
    }

    function cacheGet(url) {
        var c = cache[url];
        if (!c) { return null; }
        if (Date.now() - c.t > CACHE_MS) { delete cache[url]; return null; }
        return c.html;
    }
    function cachePut(url, html) {
        cache[url] = { t: Date.now(), html: html };
        var keys = Object.keys(cache);
        if (keys.length > 12) { delete cache[keys[0]]; }
    }

    function rebind(doc) {
        var old = document.querySelectorAll('script[data-up-injected]');
        for (var i = 0; i < old.length; i++) {
            if (old[i].parentNode) { old[i].parentNode.removeChild(old[i]); }
        }
        var scripts = doc.querySelectorAll('script[data-up-init]');
        for (var j = 0; j < scripts.length; j++) {
            var src = scripts[j];
            var n = document.createElement('script');
            n.setAttribute('data-up-injected', '1');
            if (src.src) { n.src = src.src; } else { n.textContent = src.textContent; }
            document.body.appendChild(n);
        }
    }

    /* সাইডবারের খোলা সাব-মেনু ও স্ক্রল ধরে রাখা */
    function snapshotSidebar() {
        var side = document.querySelector('.user-panel-sidebar');
        var open = [];
        if (side) {
            var subs = side.querySelectorAll('.up-nav-sub');
            for (var i = 0; i < subs.length; i++) {
                if (subs[i].style.display !== 'none' && subs[i].offsetParent !== null) { open.push(i); }
            }
            return { open: open, scroll: side.scrollTop };
        }
        return { open: [], scroll: 0 };
    }
    function restoreSidebar(snap) {
        var side = document.querySelector('.user-panel-sidebar');
        if (!side) { return; }
        var subs = side.querySelectorAll('.up-nav-sub');
        for (var i = 0; i < subs.length; i++) {
            if (snap.open.indexOf(i) !== -1) { subs[i].style.display = ''; }
        }
        side.scrollTop = snap.scroll || 0;
    }

    function swap(html, url, push) {
        var doc = new DOMParser().parseFromString(html, 'text/html');
        var newSide = doc.querySelector('.user-panel-sidebar');
        var newMain = doc.querySelector('.user-panel-main');
        var curSide = document.querySelector('.user-panel-sidebar');
        var curMain = document.querySelector('.user-panel-main');
        if (!newSide || !newMain || !curSide || !curMain) { return false; }

        var snap = snapshotSidebar();
        var mainScroll = window.pageYOffset || document.documentElement.scrollTop || 0;

        curSide.innerHTML = newSide.innerHTML;
        curMain.innerHTML = newMain.innerHTML;
        if (doc.title) { document.title = doc.title; }

        restoreSidebar(snap);

        if (push) {
            try { history.pushState({ up: 1, y: mainScroll }, '', url); } catch (e) {}
        }
        rebind(doc);
        return true;
    }

    function render(html, url, push, keepScroll) {
        if (!swap(html, url, push)) { location.href = url; return; }
        if (keepScroll) {
            window.scrollTo(0, keepScroll);
        } else {
            window.scrollTo(0, 0);
        }
    }

    function go(url, push, keepScroll) {
        var st = { push: push !== false, y: keepScroll || 0 };
        if (busy) { pendingUrl = st; return; }
        busy = true;
        var myGen = ++gen;
        document.documentElement.classList.add('up-loading');

        var cached = cacheGet(url);
        if (cached) {
            render(cached, url, st.push, st.y);
            busy = false;
            document.documentElement.classList.remove('up-loading');
            return;
        }

        fetch(url, { headers: { 'X-Requested-With': 'XMLHttpRequest' }, credentials: 'same-origin', cache: 'no-store' })
            .then(function (r) {
                if (!r.ok) { throw new Error('HTTP ' + r.status); }
                return r.text();
            })
            .then(function (t) {
                if (myGen !== gen) { return; }   /* পুরোনো রেসপন্স উপেক্ষা */
                if (t.indexOf('user-panel-main') === -1) { location.href = url; return; }
                cachePut(url, t);
                render(t, url, st.push, st.y);
            })
            .catch(function () { location.href = url; })
            .then(function () {
                if (myGen !== gen) { return; }
                busy = false;
                document.documentElement.classList.remove('up-loading');
                if (pendingUrl) {
                    var p = pendingUrl; pendingUrl = null;
                    go(url, p.push, p.y);
                }
            });
    }
    window.__upGo = go;

    /* ---- লিংক ক্লিক ---- */
    document.addEventListener('click', function (e) {
        if (e.defaultPrevented || e.button !== 0 || e.metaKey || e.ctrlKey || e.shiftKey || e.altKey) { return; }
        var a = e.target && e.target.closest ? e.target.closest('a[href]') : null;
        if (!a) { return; }
        if (a.target && a.target !== '_self') { return; }
        if (a.hasAttribute('download')) { return; }
        var l = layout();
        if (!l || !l.contains(a)) { return; }
        var href = a.getAttribute('href') || '';
        if (!href || href.charAt(0) === '#') { return; }
        if (!isPanelUrl(a.href)) { return; }
        /* একই পেজে আছি — শুধু উপরে স্ক্রল */
        if (a.href === location.href) { e.preventDefault(); window.scrollTo({ top: 0, behavior: 'smooth' }); return; }
        e.preventDefault();
        go(a.href);
    });

    /* ---- ফর্ম সাবমিট ---- */
    document.addEventListener('submit', function (e) {
        var f = e.target;
        if (!f || f.tagName !== 'FORM') { return; }
        if (e.defaultPrevented) { return; }
        var l = layout();
        if (!l || !l.contains(f)) { return; }
        if (f.hasAttribute('data-no-soft')) { return; }
        if (f.target && f.target !== '_self') { return; }
        if ((f.getAttribute('method') || 'get').toLowerCase() !== 'post') { return; }
        e.preventDefault();

        var fd = new FormData(f);
        var act = f.getAttribute('action') || location.href;
        document.documentElement.classList.add('up-loading');
        cache = {};
        fetch(act, {
            method: 'POST',
            body: fd,
            credentials: 'same-origin',
            headers: { 'X-Requested-With': 'XMLHttpRequest' }
        })
            .then(function (r) {
                var ct = r.headers.get('content-type') || '';
                return r.text().then(function (t) { return { r: r, t: t, ct: ct }; });
            })
            .then(function (o) {
                var url = o.r.url || location.href;
                if (o.ct.indexOf('text/html') === -1) { location.href = url; return; }
                if (!swap(o.t, url, true)) { location.href = url; }
            })
            .catch(function () { f.submit(); })
            .then(function () { document.documentElement.classList.remove('up-loading'); });
    }, false);

    /* ---- ক্যালেন্ডার মাস / সাল সিলেক্ট ---- */
    document.addEventListener('change', function (e) {
        var sel = e.target;
        if (!sel || !sel.hasAttribute) { return; }
        if (!sel.hasAttribute('data-up-hm') && !sel.hasAttribute('data-up-hy')) { return; }
        var row = sel.closest('[data-up-cal]');
        if (!row) { return; }
        var hmEl = row.querySelector('[data-up-hm]');
        var hyEl = row.querySelector('[data-up-hy]');
        var base = row.getAttribute('data-base') || (location.pathname + '?');
        var url = base + 'hy=' + encodeURIComponent(hyEl ? hyEl.value : '') + '&hm=' + encodeURIComponent(hmEl ? hmEl.value : '');
        cache = {};
        if (window.__upGo) { window.__upGo(url); } else { location.href = url; }
    }, false);

    /* ---- ব্রাউজার back / forward ---- */
    window.addEventListener('popstate', function (ev) {
        if (!layout()) { return; }
        var y = (ev.state && typeof ev.state.y === 'number') ? ev.state.y : 0;
        go(location.href, false, y);
    });
})();
</script>
<?php require_once APPROOT . '/Views/user/inc/layout_foot.php'; ?>