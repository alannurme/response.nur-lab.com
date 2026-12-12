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

$panelTitleMap = [
    'overview'         => 'ড্যাশবোর্ড',
    'quran-bookmarks'  => 'কুরআন বুকমার্ক',
    'quran-notes'      => 'আয়াত নোট',
    'quran-hifz'       => 'হিফয অগ্রগতি',
    'hadith-bookmarks' => 'হাদিস বুকমার্ক',
    'saved-posts'      => 'আর্টিকেল বুকমার্ক',
    'highlights'       => 'মার্ক করা অংশ',
    'notifications'    => 'নোটিফিকেশন',
    'qa'               => 'প্রশ্নোত্তর',
    'profile'          => 'প্রোফাইল',
    'author'           => 'লেখক প্যানেল',
    'my_posts'         => 'আমার লেখা',
    'public_profile'   => 'পাবলিক প্রোফাইল',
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
    'qa'               => 'fa-circle-question',
    'profile'          => 'fa-user-edit',
    'author'           => 'fa-pen-nib',
    'my_posts'         => 'fa-file-lines',
    'public_profile'   => 'fa-id-card-clip',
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
                <a href="<?= URLROOT ?>/quran" class="up-nav-btn"><span><i class="fas fa-quran" style="width: 18px; color: #059669;"></i> কুরআন পড়ুন</span></a>
                <a href="<?= URLROOT ?>/hadith/ben-bukhari/1" class="up-nav-btn"><span><i class="fas fa-book" style="width: 18px; color: #1d4ed8;"></i> হাদিস পড়ুন</span></a>
                <a href="<?= URLROOT ?>/user/notifications" class="up-nav-btn <?= $activeTab === 'notifications' ? 'active' : '' ?>">
                    <span><i class="fas fa-bell" style="width: 18px; color: #b45309;"></i> নোটিফিকেশন</span>
                    <?php if ($notifUnread > 0): ?><span class="up-badge" style="background: #ef4444; color: #fff;"><?= $notifUnread > 99 ? '99+' : $notifUnread ?></span><?php endif; ?>
                </a>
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
                    <span><i class="fas fa-bookmark" style="width: 18px; color: #1d4ed8;"></i> হাদিস বুকমার্ক</span>
                    <span class="up-badge"><?= count($hBookmarks) ?></span>
                </a>
                <div class="up-nav-label">আর্টিকেল</div>
                <a href="<?= URLROOT ?>/user/saved_posts" class="up-nav-btn <?= $activeTab === 'saved-posts' ? 'active' : '' ?>">
                    <span><i class="fas fa-bookmark" style="width: 18px; color: #b45309;"></i> আর্টিকেল বুকমার্ক</span>
                    <span class="up-badge"><?= (int)$postBookmarkCount ?></span>
                </a>
                <a href="<?= URLROOT ?>/user/highlights" class="up-nav-btn <?= $activeTab === 'highlights' ? 'active' : '' ?>">
                    <span><i class="fas fa-highlighter" style="width: 18px; color: #7c3aed;"></i> মার্ক করা অংশ</span>
                    <span class="up-badge"><?= (int)$postHighlightCount ?></span>
                </a>
                <div class="up-nav-label">প্রশ্নোত্তর</div>
                <a href="<?= URLROOT ?>/user/questions" class="up-nav-btn <?= $activeTab === 'qa' ? 'active' : '' ?>">
                    <span><i class="fas fa-question-circle" style="width: 18px; color: #be185d;"></i> প্রশ্নোত্তর (Q&amp;A)</span>
                    <span class="up-badge"><?= count($myQuestions) ?></span>
                </a>
                <?php if (!$isPreview && !empty($u['id'])): ?>
                <div class="up-nav-label">অ্যাকাউন্ট</div>
                <a href="<?= URLROOT ?>/user/profile" class="up-nav-btn <?= $activeTab === 'profile' ? 'active' : '' ?>">
                    <span><i class="fas fa-user-edit" style="width: 18px; color: #475569;"></i> প্রোফাইল</span>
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
                            <button type="button" class="up-notif-btn<?= $notifUnread > 0 ? ' has-unread' : '' ?>" id="up-notif-btn" aria-expanded="false" aria-label="নোটিফিকেশন">
                                <i class="fas fa-bell"></i>
                                <span class="up-notif-badge" id="up-notif-badge" style="<?= $notifUnread > 0 ? '' : 'display:none;' ?>"><?= $notifUnread > 99 ? '99+' : $notifUnread ?></span>
                            </button>
                            <div class="up-notif-panel" id="up-notif-panel">
                                <div class="up-notif-head">
                                    <strong><i class="fas fa-bell"></i> নোটিফিকেশন</strong>
                                    <a href="<?= URLROOT ?>/user/notifications" class="up-notif-all">সব দেখুন</a>
                                </div>
                                <div class="up-notif-list" id="up-notif-list">
                                    <?php if (empty($notifications)): ?>
                                        <div class="up-notif-empty">এখনও কোনো নোটিফিকেশন নেই।</div>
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

                <!-- 1. Overview Section -->
                <div id="up-sec-overview" class="up-section <?= $activeTab === 'overview' ? 'active' : '' ?>">
                    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(175px, 1fr)); gap: 14px; margin-bottom: 20px;">
<a href="<?= URLROOT ?>/user/bookmarks" style="text-decoration:none; display:block; background: #ffffff; border: 1px solid #e2e8f0; border-radius: 14px; padding: 16px; transition: box-shadow .2s, transform .2s;" onmouseover="this.style.boxShadow='0 8px 20px rgba(15,23,42,0.08)';this.style.transform='translateY(-2px)'" onmouseout="this.style.boxShadow='none';this.style.transform='none'">
                            <div style="font-size: 0.82rem; color: #475569; font-weight: 700;">কুরআন বুকমার্ক</div>
                            <div style="font-size: 1.7rem; font-weight: 800; color: #2563eb; margin-top: 4px;"><?= count($qBookmarks) ?>টি</div>
                        </a>
                        <a href="<?= URLROOT ?>/user/notes" style="text-decoration:none; display:block; background: #ffffff; border: 1px solid #e2e8f0; border-radius: 14px; padding: 16px; transition: box-shadow .2s, transform .2s;" onmouseover="this.style.boxShadow='0 8px 20px rgba(15,23,42,0.08)';this.style.transform='translateY(-2px)'" onmouseout="this.style.boxShadow='none';this.style.transform='none'">
                            <div style="font-size: 0.82rem; color: #475569; font-weight: 700;">ব্যক্তিগত নোট</div>
                            <div style="font-size: 1.7rem; font-weight: 800; color: #0f766e; margin-top: 4px;"><?= count($qNotes) ?>টি</div>
                        </a>
                        <a href="<?= URLROOT ?>/user/hifz" style="text-decoration:none; display:block; background: #ffffff; border: 1px solid #e2e8f0; border-radius: 14px; padding: 16px; transition: box-shadow .2s, transform .2s;" onmouseover="this.style.boxShadow='0 8px 20px rgba(15,23,42,0.08)';this.style.transform='translateY(-2px)'" onmouseout="this.style.boxShadow='none';this.style.transform='none'">
                            <div style="font-size: 0.82rem; color: #475569; font-weight: 700;">হিফয (মুখস্থ)</div>
                            <div style="font-size: 1.7rem; font-weight: 800; color: #10b981; margin-top: 4px;"><?= count($qHifz) ?>টি</div>
                        </a>
                        <a href="<?= URLROOT ?>/user/hadith_bookmarks" style="text-decoration:none; display:block; background: #ffffff; border: 1px solid #e2e8f0; border-radius: 14px; padding: 16px; transition: box-shadow .2s, transform .2s;" onmouseover="this.style.boxShadow='0 8px 20px rgba(15,23,42,0.08)';this.style.transform='translateY(-2px)'" onmouseout="this.style.boxShadow='none';this.style.transform='none'">
                            <div style="font-size: 0.82rem; color: #475569; font-weight: 700;">হাদিস বুকমার্ক</div>
                            <div style="font-size: 1.7rem; font-weight: 800; color: #3b82f6; margin-top: 4px;"><?= count($hBookmarks) ?>টি</div>
                        </a>
                        <a href="<?= URLROOT ?>/user/questions" style="text-decoration:none; display:block; background: #ffffff; border: 1px solid #e2e8f0; border-radius: 14px; padding: 16px; transition: box-shadow .2s, transform .2s;" onmouseover="this.style.boxShadow='0 8px 20px rgba(15,23,42,0.08)';this.style.transform='translateY(-2px)'" onmouseout="this.style.boxShadow='none';this.style.transform='none'">
                            <div style="font-size: 0.82rem; color: #475569; font-weight: 700;">আমার প্রশ্ন (Q&amp;A)</div>
                            <div style="font-size: 1.7rem; font-weight: 800; color: #db2777; margin-top: 4px;"><?= count($myQuestions) ?>টি</div>
                        </a>
                    </div>

                    <?php if ($qLastRead): ?>
                    <div style="background: #fffbeb; border: 1px solid #fcd34d; border-radius: 14px; padding: 14px 20px; margin-bottom: 20px; display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 10px;">
                        <div style="font-weight: 700; color: #b45309;"><i class="fas fa-history"></i> সর্বশেষ পঠিত: <?= htmlspecialchars($qLastRead['surahName'] ?: ('সূরা ' . $qLastRead['surah'])) ?> — আয়াত <?= (int)$qLastRead['ayah'] ?></div>
                        <a href="<?= URLROOT ?>/quran/<?= (int)$qLastRead['surah'] ?>/<?= (int)$qLastRead['ayah'] ?>" style="background: #f59e0b; color: #0f172a; padding: 7px 16px; border-radius: 20px; font-weight: 800; text-decoration: none; font-size: 0.86rem;">পড়া চালিয়ে যান</a>
                    </div>
                    <?php endif; ?>

                    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 18px; margin-bottom: 20px;">
                        <div style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 16px; padding: 18px;">
                            <h3 style="margin: 0 0 12px; font-size: 1.05rem; font-weight: 800; color: #b45309;"><i class="fas fa-star"></i> সাম্প্রতিক কুরআন বুকমার্ক</h3>
                            <?php if (empty($qBookmarks)): ?>
                                <p style="color: #64748b; font-size: 0.88rem;">এখনো কোনো কুরআন আয়াত বুকমার্ক করা হয়নি।</p>
                            <?php else: foreach (array_slice($qBookmarks, 0, 5, true) as $k => $bm): list($s, $a) = array_map('intval', explode(':', $k)); ?>
                                <div style="padding: 9px 12px; background: #f8fafc; border-radius: 9px; margin-bottom: 8px; display: flex; justify-content: space-between; align-items: center;">
                                    <a href="<?= URLROOT ?>/quran/<?= $s ?>/<?= $a ?>" style="color: #0f766e; font-weight: 700; text-decoration: none;"><?= htmlspecialchars($bm['surahName'] ?: ('সূরা ' . $s)) ?> (<?= $s ?>:<?= $a ?>)</a>
                                    <i class="fas fa-arrow-right" style="color: #059669; font-size: 0.8rem;"></i>
                                </div>
                            <?php endforeach; endif; ?>
                        </div>
                        <div style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 16px; padding: 18px;">
                            <h3 style="margin: 0 0 12px; font-size: 1.05rem; font-weight: 800; color: #1d4ed8;"><i class="fas fa-bookmark"></i> সাম্প্রতিক হাদিস বুকমার্ক</h3>
                            <?php if (empty($hBookmarks)): ?>
                                <p style="color: #64748b; font-size: 0.88rem;">এখনো কোনো হাদিস বুকমার্ক করা হয়নি।</p>
                            <?php else: foreach (array_slice($hBookmarks, 0, 5) as $hb): ?>
                                <div style="padding: 9px 12px; background: #f8fafc; border-radius: 9px; margin-bottom: 8px; display: flex; justify-content: space-between; align-items: center;">
                                    <a href="<?= URLROOT ?>/hadith/<?= urlencode($hb['book_key']) ?>/1" style="color: #1d4ed8; font-weight: 700; text-decoration: none;"><?= htmlspecialchars($hb['book_name'] ?: $hb['book_key']) ?> — #<?= htmlspecialchars($hb['hadith_num']) ?></a>
                                    <i class="fas fa-arrow-right" style="color: #2563eb; font-size: 0.8rem;"></i>
                                </div>
                            <?php endforeach; endif; ?>
                        </div>
                    </div>

                    <?php if (!$isPreview && !empty($u['id'])): ?>
                    <div style="background: #ffffff; border: 1px solid #fbcfe8; border-radius: 16px; padding: 20px; margin-bottom: 20px;">
                        <h3 style="margin: 0 0 12px; font-size: 1.12rem; font-weight: 800; color: #be185d;"><i class="fas fa-pen-to-square"></i> সরাসরি প্রশ্ন করুন (Q&amp;A)</h3>
                        <form method="POST">
                            <?= csrf_field() ?>
                            <input type="hidden" name="action" value="ask_question">
                            <div style="display: flex; gap: 12px; flex-wrap: wrap; margin-bottom: 10px;">
                                <select name="category_id" style="width: 100%; max-width: 300px; padding: 9px 12px; border-radius: 8px; border: 1px solid #cbd5e1; background: #ffffff; color: #0f172a; font-family: 'Hind Siliguri', sans-serif;">
                                    <option value="">সাধারণ বিষয়</option>
                                    <?php foreach ($questionCategories as $cat): ?>
                                        <option value="<?= (int)$cat['id'] ?>"><?= htmlspecialchars($cat['name']) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <textarea name="question" rows="3" required minlength="10" placeholder="আপনার দ্বীনি বা বিষয়ভিত্তিক প্রশ্নটি এখানে লিখুন (কমপক্ষে ১০ অক্ষর)..." style="width: 100%; padding: 10px 12px; border-radius: 8px; border: 1px solid #cbd5e1; background: #ffffff; color: #0f172a; box-sizing: border-box; font-family: 'Hind Siliguri', sans-serif; margin-bottom: 10px;"></textarea>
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
                                        <?= $isAns ? 'উত্তর পাওয়া গেছে' : 'অপেক্ষমান' ?>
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
                            <p style="color: #64748b;">এখনো কোনো হাদিস বুকমার্ক করা হয়নি।</p>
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
                            <p style="color: #64748b; margin: 0;">এখনো কোনো আর্টিকেল বুকমার্ক করা হয়নি। আর্টিকেল পড়ার সময় উপরের <strong>বুকমার্ক</strong> বাটনে চাপ দিলে সেটি এখানে জমা হবে।</p>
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
                        <h2 class="up-art-title" style="color: #7c3aed;"><i class="fas fa-highlighter"></i> মার্ক করা অংশ (<?= count($postHighlights) ?>টি)</h2>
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
                            <h2 style="margin: 0; font-size: 1.15rem; font-weight: 800; color: #b45309;"><i class="fas fa-bell"></i> আপনার নোটিফিকেশন</h2>
                            <p style="margin: 4px 0 0; font-size: 0.86rem; color: #64748b;">
                                <?= $notifUnread > 0 ? ($notifUnread . 'টি অপঠিত নোটিফিকেশন আছে') : 'সব নোটিফিকেশন পঠিত' ?>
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
                            <p style="margin: 12px 0 0; font-weight: 700;">এখনও কোনো নোটিফিকেশন নেই।</p>
                            <p style="margin: 4px 0 0; font-size: 0.88rem;">প্রশ্নের উত্তর এলে এখানে নোটিফিকেশন দেখতে পাবেন।</p>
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
                                    <form action="<?= URLROOT ?>/user/notifications" method="POST" style="margin: 0;" onsubmit="return confirm('এই নোটিফিকেশনটি মুছে ফেলতে চান?');">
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

            </main>
        </div>
    </div>
</div>


<script>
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
    window.addEventListener('load', syncHeadHeight);
    window.addEventListener('resize', syncHeadHeight);
})();
</script>

<script>
(function () {
    var root = document.documentElement;
    var btn = document.getElementById('up-theme-toggle');
    if (!btn) { return; }
    var label = btn.querySelector('.up-mode-text');
    var icon = btn.querySelector('i');

    function paint(isDark) {
        if (isDark) { root.classList.add('up-dark'); } else { root.classList.remove('up-dark'); }
        btn.setAttribute('aria-pressed', isDark ? 'true' : 'false');
        if (label) { label.textContent = isDark ? 'ডার্ক মোড' : 'লাইট মোড'; }
        if (icon) { icon.className = isDark ? 'fas fa-moon' : 'fas fa-sun'; }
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

<script>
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

    document.addEventListener('click', function (e) {
        if (!wrap.contains(e.target)) { close(); }
    });
    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') { close(); }
    });
})();
</script>

<?php require_once APPROOT . '/Views/user/inc/layout_foot.php'; ?>