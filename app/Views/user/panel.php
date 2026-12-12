<?php
$u = $data['user'] ?? [];
$isPreview = !empty($data['is_admin_preview']);
$qState = $data['quran_state'] ?? ['bookmarks' => [], 'notes' => [], 'hifz' => [], 'last_read' => null];
$qBookmarks = $qState['bookmarks'] ?? [];
$qNotes = $qState['notes'] ?? [];
$qHifz = $qState['hifz'] ?? [];
$qLastRead = $qState['last_read'] ?? null;
$hBookmarks = $data['hadith_bookmarks'] ?? [];
$qaCount = (int)($data['qa_bookmark_count'] ?? 0);
$myQuestions = $data['my_questions'] ?? [];
$bookmarkedQuestions = $data['bookmarked_questions'] ?? [];
$questionCategories = $data['question_categories'] ?? [];
$activeTab = $data['active_tab'] ?? 'overview';
$authorRequest = $data['author_request'] ?? null;
$isAuthor = !empty($data['is_author']);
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
    'qa'               => 'প্রশ্নোত্তর',
    'profile'          => 'প্রোফাইল',
    'author'           => 'লেখক প্যানেল',
    'my_posts'         => 'আমার লেখা',
];
$panelTitle = $panelTitleMap[$activeTab] ?? 'ইউজার প্যানেল';
require_once APPROOT . '/Views/user/inc/layout_head.php';
?>

<style>
    .up-wrap { min-height: 85vh; background: #f8fafc; padding: 28px 18px 60px; color: #0f172a; font-family: 'Hind Siliguri', sans-serif; }
    .up-wrap-inner { width: 100%; max-width: 1600px; margin: 0 auto; }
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
    .up-textarea { width: 100%; padding: 10px 12px; border-radius: 9px; border: 1px solid #cbd5e1; background: #ffffff; color: #0f172a; font-family: 'Hind Siliguri', sans-serif; font-size: 0.92rem; box-sizing: border-box; resize: vertical; }
    .up-textarea:focus { outline: none; border-color: #10b981; box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.15); }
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
    .up-ap-strip { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 10px; margin-bottom: 16px; }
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
            position: sticky;
            top: 52px;
            z-index: 30;
            display: flex;
            flex-direction: row;
            align-items: center;
            gap: 8px;
            padding: 10px 12px;
            border-radius: 0 0 14px 14px;
            overflow-x: auto;
            overflow-y: hidden;
            white-space: nowrap;
            -webkit-overflow-scrolling: touch;
        }
        .user-panel-sidebar > div:first-child { display: none; }
        .user-panel-sidebar > div:last-child { display: flex; flex-direction: row; gap: 8px; border: 0; margin: 0; padding: 0; }
        .user-panel-sidebar > div:last-child a { white-space: nowrap; }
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
        .user-panel-sidebar { top: 48px; }
        .user-panel-sidebar > div:last-child { display: none; }
        #up-sec-overview > div:first-child { grid-template-columns: repeat(2, minmax(0, 1fr)) !important; }
        .up-ap-strip { grid-template-columns: repeat(2, minmax(0, 1fr)); }
    }
    @media (max-width: 420px) {
        #up-sec-overview > div:first-child { grid-template-columns: minmax(0, 1fr) !important; }
        .up-wrap { padding: 14px 10px 42px; }
        .up-card, .up-aw-panel, .up-ap-card { padding: 14px; }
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
                <div style="display: flex; align-items: center; gap: 12px; padding-bottom: 16px; margin-bottom: 14px; border-bottom: 1px solid #e2e8f0;">
                    <div style="width: 46px; height: 46px; border-radius: 12px; background: #ecfdf5; border: 1.5px solid #10b981; color: #059669; display: flex; align-items: center; justify-content: center; font-size: 1.3rem; flex-shrink: 0;">
                        <i class="fas fa-user"></i>
                    </div>
                    <div style="min-width: 0;">
                        <div style="font-size: 1.02rem; font-weight: 800; color: #0f172a; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;"><?= htmlspecialchars($u['name'] ?? 'ব্যবহারকারী') ?></div>
                        <div style="font-size: 0.78rem; color: #475569;"><?= htmlspecialchars($u['phone'] ?? '-') ?></div>
                    </div>
                </div>

                <a href="<?= URLROOT ?>/user/panel" class="up-nav-btn <?= $activeTab === 'overview' ? 'active' : '' ?>">
                    <span><i class="fas fa-th-large" style="width: 18px; color: #059669;"></i> ড্যাশবোর্ড</span>
                </a>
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
                <a href="<?= URLROOT ?>/user/questions" class="up-nav-btn <?= $activeTab === 'qa' ? 'active' : '' ?>">
                    <span><i class="fas fa-question-circle" style="width: 18px; color: #be185d;"></i> প্রশ্নোত্তর (Q&amp;A)</span>
                    <span class="up-badge"><?= count($myQuestions) ?></span>
                </a>
                <?php if (!$isPreview && !empty($u['id'])): ?>
                <a href="<?= URLROOT ?>/user/profile" class="up-nav-btn <?= $activeTab === 'profile' ? 'active' : '' ?>">
                    <span><i class="fas fa-user-edit" style="width: 18px; color: #475569;"></i> প্রোফাইল</span>
                </a>
                <?php endif; ?>
                <?php if (!$isPreview && !empty($u['id'])): ?>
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
                <?php endif; ?>

                <div style="border-top: 1px solid #e2e8f0; margin-top: 14px; padding-top: 14px; display: flex; flex-direction: column; gap: 8px;">
                    <?php if (!$isPreview && !empty($u['id'])): ?>
                    <a href="<?= URLROOT ?>/user/questions" style="background: #db2777; color: #fff; padding: 9px 12px; border-radius: 9px; font-weight: 800; font-size: 0.86rem; text-decoration: none; text-align: center;"><i class="fas fa-pen-to-square"></i> নতুন প্রশ্ন করুন</a>
                    <?php endif; ?>
                    <a href="<?= URLROOT ?>/quran" style="background: #10b981; color: #fff; padding: 8px 12px; border-radius: 9px; font-weight: 700; text-decoration: none; font-size: 0.86rem; text-align: center;"><i class="fas fa-quran"></i> কুরআন পড়ুন</a>
                    <a href="<?= URLROOT ?>/hadith/ben-bukhari/1" style="background: #eff6ff; border: 1px solid #93c5fd; color: #1d4ed8; padding: 8px 12px; border-radius: 9px; font-weight: 700; text-decoration: none; font-size: 0.86rem; text-align: center;"><i class="fas fa-book"></i> হাদিস পড়ুন</a>
                    <?php if (!$isPreview): ?>
                    <a href="<?= URLROOT ?>/user/logout" style="background: #fef2f2; border: 1px solid #fecaca; color: #b91c1c; padding: 8px 12px; border-radius: 9px; font-weight: 700; text-decoration: none; font-size: 0.86rem; text-align: center;"><i class="fas fa-sign-out-alt"></i> লগআউট</a>
                    <?php endif; ?>
                </div>
            </aside>

            <!-- Main Content Area -->
            <main class="user-panel-main">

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
                            <div style="margin-bottom: 16px; display: flex; align-items: center; gap: 14px;">
                                <?php
                                $upAvatar = trim((string)($u['avatar'] ?? ''));
                                if ($upAvatar === '') { $upAvatar = trim((string)($_SESSION['user_avatar'] ?? '')); }
                                ?>
                                <img id="up-avatar-preview"
                                     src="<?= $upAvatar !== '' ? htmlspecialchars($upAvatar) : 'https://ui-avatars.com/api/?name=' . urlencode($u['name'] ?? 'User') . '&background=10b981&color=ffffff' ?>"
                                     alt="প্রোফাইল ছবি"
                                     style="width: 64px; height: 64px; border-radius: 50%; object-fit: cover; border: 2px solid #a7f3d0; background: #ffffff; flex-shrink: 0;"
                                     onerror="this.src='https://ui-avatars.com/api/?name=<?= urlencode($u['name'] ?? 'User') ?>&background=10b981&color=ffffff'">
                                <div style="font-size: 0.8rem; color: #475569; line-height: 1.6;">
                                    প্রোফাইল ছবি<br>
                                    <span style="color: #0f766e;">নিচে ছবির লিঙ্ক (URL) দিন</span>
                                </div>
                            </div>
                            <div style="margin-bottom: 12px;">
                                <label style="font-size: 0.85rem; color: #475569; display: block; margin-bottom: 5px;">প্রোফাইল ছবির লিঙ্ক (URL)</label>
                                <input type="text" name="avatar" id="up-avatar-input"
                                       value="<?= htmlspecialchars($upAvatar) ?>"
                                       placeholder="https://example.com/my-photo.jpg"
                                       style="width: 100%; padding: 9px 12px; border-radius: 8px; border: 1px solid #cbd5e1; background: #ffffff; color: #0f172a; box-sizing: border-box;"
                                       oninput="var i=document.getElementById('up-avatar-preview'); if(this.value.trim()!==''){i.src=this.value.trim();}">
                                <small style="font-size: 0.78rem; color: #0f766e; display: block; margin-top: 5px;"><i class="fas fa-info-circle"></i> ছবির সম্পূর্ণ ওয়েব লিঙ্ক দিন। খালি রাখলে নামের অক্ষর দিয়ে তৈরি ছবি দেখাবে।</small>
                            </div>
                            <div style="margin-bottom: 12px;">
                                <label style="font-size: 0.85rem; color: #475569; display: block; margin-bottom: 5px;">নাম</label>
                                <input type="text" name="name" value="<?= htmlspecialchars($u['name'] ?? '') ?>" required style="width: 100%; padding: 9px 12px; border-radius: 8px; border: 1px solid #cbd5e1; background: #ffffff; color: #0f172a; box-sizing: border-box;">
                            </div>
                            <div style="margin-bottom: 12px;">
                                <label style="font-size: 0.85rem; color: #475569; display: block; margin-bottom: 5px;">ইমেইল</label>
                                <input type="email" name="email" value="<?= htmlspecialchars($u['email'] ?? '') ?>" style="width: 100%; padding: 9px 12px; border-radius: 8px; border: 1px solid #cbd5e1; background: #ffffff; color: #0f172a; box-sizing: border-box;">
                            </div>
                            <div style="margin-bottom: 16px;">
                                <label style="font-size: 0.85rem; color: #475569; display: block; margin-bottom: 5px;">নতুন পাসওয়ার্ড (পরিবর্তন না চাইলে খালি রাখুন)</label>
                                <input type="password" name="password" placeholder="••••••" style="width: 100%; padding: 9px 12px; border-radius: 8px; border: 1px solid #cbd5e1; background: #ffffff; color: #0f172a; box-sizing: border-box;">
                            </div>
                            <button type="submit" style="background: #10b981; color: #fff; border: none; padding: 10px 20px; border-radius: 8px; font-weight: 700; cursor: pointer;">তথ্য সেভ করুন</button>
                        </form>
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
                            <h2 style="margin: 0 0 10px; font-size: 1.2rem; font-weight: 800; color: #0f172a;">
                                <i class="fas fa-circle-check" style="color: #059669;"></i> আপনি অনুমোদিত লেখক
                            </h2>
                            <p style="margin: 0 0 6px; color: #475569;">
                                অভিনন্দন, <strong style="color: #0f172a;"><?= htmlspecialchars($u['name'] ?? 'লেখক') ?></strong>! আপনার লেখক অ্যাকাউন্টটি অনুমোদিত হয়েছে।
                            </p>
                            <p style="margin: 0 0 18px; color: #475569; font-size: 0.9rem;">
                                এখন আপনি লেখা জমা দিতে পারবেন। জমা দেওয়া প্রতিটি লেখা অ্যাডমিন পর্যালোচনা করার পর প্রকাশিত হবে।
                            </p>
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
                            <p style="margin: 0 0 18px; color: #475569; font-size: 0.88rem;">
                                লেখক হতে চাইলে নিচের ফর্মে রিকোয়েস্ট পাঠান। অনুমোদনের পর আপনার জন্য লেখক প্যানেল খুলে যাবে।
                            </p>
                            <form method="POST" action="<?= URLROOT ?>/user/author_request">
                                <?= csrf_field() ?>
                                <div style="margin-bottom: 16px;">
                                    <label class="up-field-label">আপনার বার্তা</label>
                                    <textarea name="message" class="up-textarea" rows="5" maxlength="1000" placeholder="কেন আপনি লিখতে চান / আপনার অভিজ্ঞতা সম্পর্কে সংক্ষেপে লিখুন (ঐচ্ছিক)"></textarea>
                                </div>
                                <button type="submit" class="up-btn-primary"><i class="fas fa-paper-plane"></i> লেখক হওয়ার রিকোয়েস্ট পাঠান</button>
                            </form>
                        </div>
                    <?php endif; ?>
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


<?php require_once APPROOT . '/Views/user/inc/layout_foot.php'; ?>
