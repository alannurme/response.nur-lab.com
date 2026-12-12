<?php require APPROOT . '/Views/inc/header.php'; ?>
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
if ($authorPostMsg !== '') { unset($_SESSION['author_post_msg']); $activeTab = 'author'; }
$authorEdit = $data['author_edit_post'] ?? null;
if (!empty($authorEdit)) { $activeTab = 'author'; }
$authorCategories = $data['author_categories'] ?? [];
$authorMyPosts = $data['author_my_posts'] ?? [];
?>

<style>
    .user-panel-layout { display: flex; gap: 22px; align-items: flex-start; }
    .user-panel-sidebar { width: 275px; flex-shrink: 0; background: rgba(4, 47, 36, 0.92); border: 1px solid rgba(16, 185, 129, 0.35); border-radius: 16px; padding: 18px; position: sticky; top: 90px; box-shadow: 0 12px 30px rgba(0,0,0,0.35); }
    .user-panel-main { flex: 1; min-width: 0; }
    .up-nav-btn { width: 100%; display: flex; align-items: center; justify-content: space-between; gap: 10px; padding: 10px 12px; margin-bottom: 6px; border-radius: 10px; border: 1px solid transparent; background: transparent; color: #d1fae5; font-family: 'Hind Siliguri', sans-serif; font-size: 0.92rem; font-weight: 700; cursor: pointer; text-align: left; text-decoration: none; box-sizing: border-box; transition: all 0.2s; }
    .up-nav-btn:hover { background: rgba(16, 185, 129, 0.16); color: #ffffff; }
    .up-nav-btn.active { background: rgba(16, 185, 129, 0.28); border-color: #10b981; color: #ffffff; }
    .up-badge { background: rgba(245, 158, 11, 0.22); border: 1px solid rgba(245, 158, 11, 0.45); color: #fef08a; padding: 1px 8px; border-radius: 12px; font-size: 0.76rem; font-weight: 800; }
    .up-section { display: none; }
    .up-section.active { display: block; }
    .up-card { background: rgba(4, 47, 36, 0.88); border: 1px solid rgba(16, 185, 129, 0.3); border-radius: 16px; padding: 22px; max-width: none; }
    .up-card-ok { background: rgba(16, 185, 129, 0.16); border: 1px solid #10b981; }
    .up-card-pending { background: rgba(245, 158, 11, 0.16); border: 1px solid #f59e0b; }
    .up-card-rejected { background: rgba(239, 68, 68, 0.16); border: 1px solid #ef4444; }
    .up-alert { padding: 11px 16px; border-radius: 10px; margin-bottom: 16px; font-weight: 600; }
    .up-alert-ok { background: rgba(16, 185, 129, 0.22); border: 1px solid #10b981; color: #a7f3d0; }
    .up-alert-warn { background: rgba(245, 158, 11, 0.22); border: 1px solid #f59e0b; color: #fef08a; }
    .up-btn-primary { display: inline-block; background: #10b981; color: #ffffff; border: none; padding: 11px 22px; border-radius: 9px; font-weight: 800; font-size: 0.92rem; cursor: pointer; text-decoration: none; font-family: 'Hind Siliguri', sans-serif; }
    .up-btn-primary:hover { background: #059669; color: #ffffff; }
    .up-btn-ghost { display: inline-block; background: rgba(16, 185, 129, 0.16); border: 1px solid #10b981; color: #a7f3d0; padding: 10px 18px; border-radius: 9px; font-weight: 700; font-size: 0.9rem; text-decoration: none; }
    .up-field-label { font-size: 0.85rem; color: #a7f3d0; display: block; margin-bottom: 5px; font-weight: 700; }
    .up-textarea { width: 100%; padding: 10px 12px; border-radius: 9px; border: 1px solid rgba(16, 185, 129, 0.4); background: #022c22; color: #ffffff; font-family: 'Hind Siliguri', sans-serif; font-size: 0.92rem; box-sizing: border-box; resize: vertical; }
    /* ---------- Author writing experience (inside user panel) ---------- */
    #up-sec-author .up-card.up-card-ok { max-width: none; }
    .up-author-write-wrap { display: block; margin-top: 6px; }
    .up-aw-head { display: flex; align-items: center; justify-content: space-between; gap: 12px; flex-wrap: wrap; margin-bottom: 6px; }
    .up-aw-title { margin: 0; font-size: 1.15rem; font-weight: 800; color: #ffffff; display: flex; align-items: center; gap: 8px; }
    .up-aw-notice { background: rgba(16, 185, 129, 0.16); border: 1px solid rgba(16, 185, 129, 0.5); color: #a7f3d0; border-radius: 10px; padding: 10px 14px; font-size: 0.86rem; font-weight: 600; line-height: 1.7; margin: 0 0 16px; }
    .up-aw-grid { display: grid; grid-template-columns: minmax(0, 2fr) minmax(0, 1fr); gap: 16px; }
    .up-aw-panel { background: rgba(4, 47, 36, 0.72); border: 1px solid rgba(16, 185, 129, 0.35); border-radius: 12px; padding: 16px; }
    .up-aw-group { margin-bottom: 14px; }
    .up-aw-group:last-child { margin-bottom: 0; }
    .up-aw-label { display: block; font-size: 0.85rem; color: #a7f3d0; font-weight: 700; margin-bottom: 6px; }
    .up-aw-label .req { color: #f87171; }
    .up-aw-input, .up-aw-select, .up-aw-textarea { width: 100%; padding: 10px 12px; border-radius: 9px; border: 1px solid rgba(16, 185, 129, 0.4); background: #022c22; color: #ffffff; font-family: 'Hind Siliguri', sans-serif; font-size: 0.92rem; box-sizing: border-box; }
    .up-aw-input:focus, .up-aw-select:focus, .up-aw-textarea:focus { outline: none; border-color: #10b981; box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.16); }
    .up-aw-textarea { resize: vertical; }
    .up-aw-help { display: block; margin-top: 5px; font-size: 0.78rem; color: #6ee7b7; }
    .up-aw-actions { display: flex; align-items: center; gap: 12px; flex-wrap: wrap; margin-top: 16px; }
    .up-aw-cancel { color: #a7f3d0; font-size: 0.86rem; font-weight: 700; text-decoration: none; }
    .up-aw-cancel:hover { color: #ffffff; text-decoration: underline; }
    .up-author-write-wrap .ql-toolbar.ql-snow,
    .up-author-write-wrap .ql-container.ql-snow { border-color: rgba(16, 185, 129, 0.4); }
    .up-author-write-wrap .ql-toolbar.ql-snow { background: rgba(16, 185, 129, 0.16); border-radius: 9px 9px 0 0; }
    .up-author-write-wrap .ql-container.ql-snow { background: #022c22; border-radius: 0 0 9px 9px; }
    .up-author-write-wrap .ql-editor { min-height: 260px; color: #e2e8f0; font-family: 'Hind Siliguri', sans-serif; font-size: 0.95rem; line-height: 1.85; }
    .up-author-write-wrap .ql-editor.ql-blank::before { color: #6ee7b7; font-style: normal; }
    .up-author-write-wrap .ql-snow .ql-stroke { stroke: #a7f3d0; }
    .up-author-write-wrap .ql-snow .ql-fill { fill: #a7f3d0; }
    .up-author-write-wrap .ql-snow .ql-picker { color: #a7f3d0; }
    .up-author-write-wrap .ql-snow .ql-picker-options { background: #022c22; border-color: rgba(16, 185, 129, 0.4); }
    .up-ap-card { background: rgba(4, 47, 36, 0.88); border: 1px solid rgba(16, 185, 129, 0.3); border-radius: 14px; padding: 18px; margin-top: 18px; }
    .up-ap-head { display: flex; align-items: center; justify-content: space-between; gap: 10px; flex-wrap: wrap; margin-bottom: 14px; }
    .up-ap-strip { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 10px; margin-bottom: 16px; }
    .up-ap-stat { background: rgba(16, 185, 129, 0.16); border: 1px solid rgba(16, 185, 129, 0.4); border-radius: 11px; padding: 10px 12px; text-align: center; }
    .up-ap-stat-num { display: block; font-size: 1.2rem; font-weight: 800; color: #ffffff; line-height: 1.3; }
    .up-ap-stat-label { display: block; font-size: 0.76rem; font-weight: 700; color: #a7f3d0; }
    .up-ap-table-wrap { overflow-x: auto; }
    .up-ap-table { width: 100%; border-collapse: collapse; font-size: 0.88rem; }
    .up-ap-table th { text-align: left; padding: 9px 10px; color: #6ee7b7; font-size: 0.78rem; font-weight: 800; border-bottom: 1px solid rgba(16, 185, 129, 0.35); white-space: nowrap; }
    .up-ap-table td { padding: 10px; border-bottom: 1px solid rgba(16, 185, 129, 0.16); color: #d1fae5; vertical-align: middle; }
    .up-ap-table tr:last-child td { border-bottom: none; }
    .up-ap-post-title { color: #ffffff; font-weight: 700; text-decoration: none; display: block; max-width: 420px; }
    .up-ap-post-title:hover { color: #6ee7b7; }
    .up-ap-status { display: inline-block; padding: 2px 10px; border-radius: 999px; font-size: 0.74rem; font-weight: 800; white-space: nowrap; }
    .up-ap-status-pending { background: rgba(245, 158, 11, 0.22); border: 1px solid rgba(245, 158, 11, 0.55); color: #fef08a; }
    .up-ap-status-published { background: rgba(16, 185, 129, 0.22); border: 1px solid rgba(16, 185, 129, 0.6); color: #a7f3d0; }
    .up-ap-status-rejected { background: rgba(239, 68, 68, 0.2); border: 1px solid rgba(239, 68, 68, 0.55); color: #fecaca; }
    .up-ap-actions { display: flex; align-items: center; gap: 8px; flex-wrap: wrap; }
    .up-ap-link { font-size: 0.82rem; font-weight: 700; color: #a7f3d0; text-decoration: none; background: rgba(16, 185, 129, 0.16); border: 1px solid rgba(16, 185, 129, 0.45); border-radius: 8px; padding: 5px 10px; }
    .up-ap-link:hover { background: rgba(16, 185, 129, 0.3); color: #ffffff; }
    .up-ap-del { font-family: 'Hind Siliguri', sans-serif; font-size: 0.82rem; font-weight: 700; color: #fecaca; background: rgba(239, 68, 68, 0.18); border: 1px solid rgba(239, 68, 68, 0.45); border-radius: 8px; padding: 5px 10px; cursor: pointer; }
    .up-ap-del:hover { background: rgba(239, 68, 68, 0.32); color: #ffffff; }
    .up-ap-empty { text-align: center; color: #a7f3d0; font-size: 0.9rem; padding: 26px 14px; background: rgba(16, 185, 129, 0.11); border: 1px dashed rgba(16, 185, 129, 0.45); border-radius: 12px; }
    @media (max-width: 860px) {
        .up-aw-grid { grid-template-columns: minmax(0, 1fr); }
        .up-ap-strip { grid-template-columns: repeat(2, minmax(0, 1fr)); }
    }
    @media (max-width: 860px) {
        .user-panel-layout { flex-direction: column; }
        .user-panel-sidebar { width: 100%; position: static; box-sizing: border-box; }
    }
</style>

<div style="min-height: 85vh; background: radial-gradient(circle at 50% 15%, #064e3b 0%, #022c22 100%); padding: 28px 18px 60px; color: #e2e8f0; font-family: 'Hind Siliguri', sans-serif;">
    <div style="width: 100%; margin: 0;">

        <?php if ($isPreview): ?>
        <div style="background: rgba(245, 158, 11, 0.2); border: 1px solid #f59e0b; color: #fef08a; padding: 12px 18px; border-radius: 12px; margin-bottom: 18px; display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 10px;">
            <div>
                <i class="fas fa-eye"></i> <strong>অ্যাডমিন প্রিভিউ মোড:</strong> আপনি ইউজার প্যানেলের ভিউ দেখছেন (ইউজার: <u><?= htmlspecialchars($u['name'] ?? 'ডেমো') ?></u>)
            </div>
            <div style="display: flex; align-items: center; gap: 10px; flex-wrap: wrap;">
                <?php if (!empty($data['all_customers'])): ?>
                <select onchange="if(this.value) window.location.href='<?= URLROOT ?>/user/panel?preview_user='+this.value;" style="padding: 6px 10px; border-radius: 8px; border: 1px solid #f59e0b; background: #022c22; color: #fff; font-family: 'Hind Siliguri', sans-serif;">
                    <?php foreach ($data['all_customers'] as $cust): ?>
                        <option value="<?= (int)$cust['id'] ?>" <?= ((int)($u['id'] ?? 0) === (int)$cust['id']) ? 'selected' : '' ?>>
                            <?= htmlspecialchars($cust['name']) ?> (<?= htmlspecialchars($cust['phone']) ?>)
                        </option>
                    <?php endforeach; ?>
                </select>
                <?php endif; ?>
                <a href="<?= URLROOT ?>/admin/site_users" style="background: #f59e0b; color: #022c22; padding: 6px 14px; border-radius: 8px; font-weight: 800; text-decoration: none; font-size: 0.86rem;">অ্যাডমিন প্যানেলে ফিরুন</a>
            </div>
        </div>
        <?php endif; ?>

        <?php if (!empty($data['flash_success'])): ?>
            <div style="background: rgba(16,185,129,0.22); border: 1px solid #10b981; color: #a7f3d0; padding: 11px 16px; border-radius: 10px; margin-bottom: 16px; font-weight: 600;">
                <i class="fas fa-check-circle"></i> <?= htmlspecialchars($data['flash_success']) ?>
            </div>
        <?php endif; ?>
        <?php if (!empty($data['flash_error'])): ?>
            <div style="background: rgba(239,68,68,0.22); border: 1px solid #ef4444; color: #fecaca; padding: 11px 16px; border-radius: 10px; margin-bottom: 16px; font-weight: 600;">
                <i class="fas fa-exclamation-circle"></i> <?= htmlspecialchars($data['flash_error']) ?>
            </div>
        <?php endif; ?>

        <div class="user-panel-layout">
            <!-- Left Sidebar -->
            <aside class="user-panel-sidebar">
                <div style="display: flex; align-items: center; gap: 12px; padding-bottom: 16px; margin-bottom: 14px; border-bottom: 1px solid rgba(16,185,129,0.25);">
                    <div style="width: 46px; height: 46px; border-radius: 12px; background: rgba(16, 185, 129, 0.22); border: 1.5px solid #10b981; color: #34d399; display: flex; align-items: center; justify-content: center; font-size: 1.3rem; flex-shrink: 0;">
                        <i class="fas fa-user"></i>
                    </div>
                    <div style="min-width: 0;">
                        <div style="font-size: 1.02rem; font-weight: 800; color: #ffffff; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;"><?= htmlspecialchars($u['name'] ?? 'ব্যবহারকারী') ?></div>
                        <div style="font-size: 0.78rem; color: #a7f3d0;"><?= htmlspecialchars($u['phone'] ?? '-') ?></div>
                    </div>
                </div>

                <button type="button" class="up-nav-btn active" data-up-tab="overview" onclick="switchUserPanelTab('overview')">
                    <span><i class="fas fa-th-large" style="width: 18px; color: #34d399;"></i> ড্যাশবোর্ড</span>
                </button>
                <button type="button" class="up-nav-btn" data-up-tab="quran-bookmarks" onclick="switchUserPanelTab('quran-bookmarks')">
                    <span><i class="fas fa-star" style="width: 18px; color: #fef08a;"></i> কুরআন বুকমার্ক</span>
                    <span class="up-badge"><?= count($qBookmarks) ?></span>
                </button>
                <button type="button" class="up-nav-btn" data-up-tab="quran-notes" onclick="switchUserPanelTab('quran-notes')">
                    <span><i class="fas fa-sticky-note" style="width: 18px; color: #6ee7b7;"></i> আয়াত নোট</span>
                    <span class="up-badge"><?= count($qNotes) ?></span>
                </button>
                <button type="button" class="up-nav-btn" data-up-tab="quran-hifz" onclick="switchUserPanelTab('quran-hifz')">
                    <span><i class="fas fa-brain" style="width: 18px; color: #34d399;"></i> হিফয অগ্রগতি</span>
                    <span class="up-badge"><?= count($qHifz) ?></span>
                </button>
                <button type="button" class="up-nav-btn" data-up-tab="hadith-bookmarks" onclick="switchUserPanelTab('hadith-bookmarks')">
                    <span><i class="fas fa-bookmark" style="width: 18px; color: #93c5fd;"></i> হাদিস বুকমার্ক</span>
                    <span class="up-badge"><?= count($hBookmarks) ?></span>
                </button>
                <button type="button" class="up-nav-btn" data-up-tab="qa" onclick="switchUserPanelTab('qa')">
                    <span><i class="fas fa-question-circle" style="width: 18px; color: #f9a8d4;"></i> প্রশ্নোত্তর (Q&amp;A)</span>
                    <span class="up-badge"><?= count($myQuestions) ?></span>
                </button>
                <?php if (!$isPreview && !empty($u['id'])): ?>
                <button type="button" class="up-nav-btn" data-up-tab="profile" onclick="switchUserPanelTab('profile')">
                    <span><i class="fas fa-user-edit" style="width: 18px; color: #cbd5e1;"></i> প্রোফাইল</span>
                </button>
                <?php endif; ?>
                <?php if (!$isPreview && !empty($u['id'])): ?>
                <button type="button" class="up-nav-btn" data-up-tab="author" onclick="switchUserPanelTab('author')">
                    <span><i class="fas fa-pen-nib" style="width: 18px; color: #6ee7b7;"></i> লেখক প্যানেল</span>
                    <?php if ($isAuthor): ?>
                    <span class="up-badge">লেখক</span>
                    <?php elseif (!empty($authorRequest) && ($authorRequest['status'] ?? '') === 'pending'): ?>
                    <span class="up-badge">অপেক্ষমাণ</span>
                    <?php endif; ?>
                </button>
                <?php endif; ?>

                <div style="border-top: 1px solid rgba(16,185,129,0.25); margin-top: 14px; padding-top: 14px; display: flex; flex-direction: column; gap: 8px;">
                    <?php if (!$isPreview && !empty($u['id'])): ?>
                    <button type="button" onclick="switchUserPanelTab('qa')" style="background: linear-gradient(135deg, #ec4899, #db2777); color: #fff; border: none; padding: 9px 12px; border-radius: 9px; font-weight: 800; font-size: 0.86rem; cursor: pointer; font-family: 'Hind Siliguri', sans-serif;"><i class="fas fa-pen-to-square"></i> নতুন প্রশ্ন করুন</button>
                    <?php endif; ?>
                    <a href="<?= URLROOT ?>/quran" style="background: #10b981; color: #fff; padding: 8px 12px; border-radius: 9px; font-weight: 700; text-decoration: none; font-size: 0.86rem; text-align: center;"><i class="fas fa-quran"></i> কুরআন পড়ুন</a>
                    <a href="<?= URLROOT ?>/hadith/ben-bukhari/1" style="background: rgba(59,130,246,0.22); border: 1px solid #60a5fa; color: #bfdbfe; padding: 8px 12px; border-radius: 9px; font-weight: 700; text-decoration: none; font-size: 0.86rem; text-align: center;"><i class="fas fa-book"></i> হাদিস পড়ুন</a>
                    <?php if (!$isPreview): ?>
                    <a href="<?= URLROOT ?>/user/logout" style="background: rgba(239,68,68,0.2); border: 1px solid #ef4444; color: #fecaca; padding: 8px 12px; border-radius: 9px; font-weight: 700; text-decoration: none; font-size: 0.86rem; text-align: center;"><i class="fas fa-sign-out-alt"></i> লগআউট</a>
                    <?php endif; ?>
                </div>
            </aside>

            <!-- Main Content Area -->
            <main class="user-panel-main">

                <!-- 1. Overview Section -->
                <div id="up-sec-overview" class="up-section active">
                    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(175px, 1fr)); gap: 14px; margin-bottom: 20px;">
                        <div onclick="switchUserPanelTab('quran-bookmarks')" style="cursor:pointer; background: rgba(4,47,36,0.88); border: 1px solid rgba(16,185,129,0.3); border-radius: 14px; padding: 16px;">
                            <div style="font-size: 0.82rem; color: #a7f3d0; font-weight: 700;">কুরআন বুকমার্ক</div>
                            <div style="font-size: 1.7rem; font-weight: 800; color: #fef08a; margin-top: 4px;"><?= count($qBookmarks) ?>টি</div>
                        </div>
                        <div onclick="switchUserPanelTab('quran-notes')" style="cursor:pointer; background: rgba(4,47,36,0.88); border: 1px solid rgba(16,185,129,0.3); border-radius: 14px; padding: 16px;">
                            <div style="font-size: 0.82rem; color: #a7f3d0; font-weight: 700;">ব্যক্তিগত নোট</div>
                            <div style="font-size: 1.7rem; font-weight: 800; color: #6ee7b7; margin-top: 4px;"><?= count($qNotes) ?>টি</div>
                        </div>
                        <div onclick="switchUserPanelTab('quran-hifz')" style="cursor:pointer; background: rgba(4,47,36,0.88); border: 1px solid rgba(16,185,129,0.3); border-radius: 14px; padding: 16px;">
                            <div style="font-size: 0.82rem; color: #a7f3d0; font-weight: 700;">হিফয (মুখস্থ)</div>
                            <div style="font-size: 1.7rem; font-weight: 800; color: #34d399; margin-top: 4px;"><?= count($qHifz) ?>টি</div>
                        </div>
                        <div onclick="switchUserPanelTab('hadith-bookmarks')" style="cursor:pointer; background: rgba(4,47,36,0.88); border: 1px solid rgba(16,185,129,0.3); border-radius: 14px; padding: 16px;">
                            <div style="font-size: 0.82rem; color: #a7f3d0; font-weight: 700;">হাদিস বুকমার্ক</div>
                            <div style="font-size: 1.7rem; font-weight: 800; color: #93c5fd; margin-top: 4px;"><?= count($hBookmarks) ?>টি</div>
                        </div>
                        <div onclick="switchUserPanelTab('qa')" style="cursor:pointer; background: rgba(4,47,36,0.88); border: 1px solid rgba(16,185,129,0.3); border-radius: 14px; padding: 16px;">
                            <div style="font-size: 0.82rem; color: #a7f3d0; font-weight: 700;">আমার প্রশ্ন (Q&amp;A)</div>
                            <div style="font-size: 1.7rem; font-weight: 800; color: #f9a8d4; margin-top: 4px;"><?= count($myQuestions) ?>টি</div>
                        </div>
                    </div>

                    <?php if ($qLastRead): ?>
                    <div style="background: rgba(245,158,11,0.14); border: 1px solid rgba(245,158,11,0.4); border-radius: 14px; padding: 14px 20px; margin-bottom: 20px; display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 10px;">
                        <div style="font-weight: 700; color: #fef08a;"><i class="fas fa-history"></i> সর্বশেষ পঠিত: <?= htmlspecialchars($qLastRead['surahName'] ?: ('সূরা ' . $qLastRead['surah'])) ?> — আয়াত <?= (int)$qLastRead['ayah'] ?></div>
                        <a href="<?= URLROOT ?>/quran/<?= (int)$qLastRead['surah'] ?>/<?= (int)$qLastRead['ayah'] ?>" style="background: #f59e0b; color: #022c22; padding: 7px 16px; border-radius: 20px; font-weight: 800; text-decoration: none; font-size: 0.86rem;">পড়া চালিয়ে যান</a>
                    </div>
                    <?php endif; ?>

                    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 18px; margin-bottom: 20px;">
                        <div style="background: rgba(4,47,36,0.88); border: 1px solid rgba(16,185,129,0.3); border-radius: 16px; padding: 18px;">
                            <h3 style="margin: 0 0 12px; font-size: 1.05rem; font-weight: 800; color: #fef08a;"><i class="fas fa-star"></i> সাম্প্রতিক কুরআন বুকমার্ক</h3>
                            <?php if (empty($qBookmarks)): ?>
                                <p style="color: #94a3b8; font-size: 0.88rem;">এখনো কোনো কুরআন আয়াত বুকমার্ক করা হয়নি।</p>
                            <?php else: foreach (array_slice($qBookmarks, 0, 5, true) as $k => $bm): list($s, $a) = array_map('intval', explode(':', $k)); ?>
                                <div style="padding: 9px 12px; background: rgba(2,44,34,0.8); border-radius: 9px; margin-bottom: 8px; display: flex; justify-content: space-between; align-items: center;">
                                    <a href="<?= URLROOT ?>/quran/<?= $s ?>/<?= $a ?>" style="color: #6ee7b7; font-weight: 700; text-decoration: none;"><?= htmlspecialchars($bm['surahName'] ?: ('সূরা ' . $s)) ?> (<?= $s ?>:<?= $a ?>)</a>
                                    <i class="fas fa-arrow-right" style="color: #34d399; font-size: 0.8rem;"></i>
                                </div>
                            <?php endforeach; endif; ?>
                        </div>
                        <div style="background: rgba(4,47,36,0.88); border: 1px solid rgba(16,185,129,0.3); border-radius: 16px; padding: 18px;">
                            <h3 style="margin: 0 0 12px; font-size: 1.05rem; font-weight: 800; color: #93c5fd;"><i class="fas fa-bookmark"></i> সাম্প্রতিক হাদিস বুকমার্ক</h3>
                            <?php if (empty($hBookmarks)): ?>
                                <p style="color: #94a3b8; font-size: 0.88rem;">এখনো কোনো হাদিস বুকমার্ক করা হয়নি।</p>
                            <?php else: foreach (array_slice($hBookmarks, 0, 5) as $hb): ?>
                                <div style="padding: 9px 12px; background: rgba(2,44,34,0.8); border-radius: 9px; margin-bottom: 8px; display: flex; justify-content: space-between; align-items: center;">
                                    <a href="<?= URLROOT ?>/hadith/<?= urlencode($hb['book_key']) ?>/1" style="color: #93c5fd; font-weight: 700; text-decoration: none;"><?= htmlspecialchars($hb['book_name'] ?: $hb['book_key']) ?> — #<?= htmlspecialchars($hb['hadith_num']) ?></a>
                                    <i class="fas fa-arrow-right" style="color: #60a5fa; font-size: 0.8rem;"></i>
                                </div>
                            <?php endforeach; endif; ?>
                        </div>
                    </div>

                    <?php if (!$isPreview && !empty($u['id'])): ?>
                    <div style="background: rgba(4,47,36,0.88); border: 1px solid rgba(244,114,182,0.4); border-radius: 16px; padding: 20px; margin-bottom: 20px;">
                        <h3 style="margin: 0 0 12px; font-size: 1.12rem; font-weight: 800; color: #f9a8d4;"><i class="fas fa-pen-to-square"></i> সরাসরি প্রশ্ন করুন (Q&amp;A)</h3>
                        <form method="POST">
                            <?= csrf_field() ?>
                            <input type="hidden" name="action" value="ask_question">
                            <div style="display: flex; gap: 12px; flex-wrap: wrap; margin-bottom: 10px;">
                                <select name="category_id" style="width: 100%; max-width: 300px; padding: 9px 12px; border-radius: 8px; border: 1px solid rgba(16,185,129,0.4); background: #022c22; color: #fff; font-family: 'Hind Siliguri', sans-serif;">
                                    <option value="">সাধারণ বিষয়</option>
                                    <?php foreach ($questionCategories as $cat): ?>
                                        <option value="<?= (int)$cat['id'] ?>"><?= htmlspecialchars($cat['name']) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <textarea name="question" rows="3" required minlength="10" placeholder="আপনার দ্বীনি বা বিষয়ভিত্তিক প্রশ্নটি এখানে লিখুন (কমপক্ষে ১০ অক্ষর)..." style="width: 100%; padding: 10px 12px; border-radius: 8px; border: 1px solid rgba(16,185,129,0.4); background: #022c22; color: #fff; box-sizing: border-box; font-family: 'Hind Siliguri', sans-serif; margin-bottom: 10px;"></textarea>
                            <button type="submit" style="background: linear-gradient(135deg, #10b981, #059669); color: #fff; border: none; padding: 9px 20px; border-radius: 8px; font-weight: 800; cursor: pointer;"><i class="fas fa-paper-plane"></i> প্রশ্ন জমা দিন</button>
                        </form>
                    </div>
                    <?php endif; ?>

                    <div style="background: rgba(4,47,36,0.88); border: 1px solid rgba(16,185,129,0.3); border-radius: 16px; padding: 20px;">
                        <h3 style="margin: 0 0 12px; font-size: 1.12rem; font-weight: 800; color: #fef08a;"><i class="fas fa-comments"></i> আমার প্রশ্ন ও প্রাপ্ত উত্তরসমূহ (<?= count($myQuestions) ?>টি)</h3>
                        <?php if (empty($myQuestions)): ?>
                            <p style="color: #94a3b8; font-size: 0.9rem;">আপনি এখনো কোনো প্রশ্ন করেননি।</p>
                        <?php else: foreach ($myQuestions as $mq): $isAns = (($mq['status'] ?? '') === 'answered' && !empty($mq['answer'])); ?>
                            <div style="background: rgba(2,44,34,0.85); border: 1px solid <?= $isAns ? 'rgba(16,185,129,0.4)' : 'rgba(245,158,11,0.35)' ?>; border-radius: 10px; padding: 12px 14px; margin-bottom: 10px;">
                                <div style="display: flex; justify-content: space-between; align-items: center; gap: 8px; margin-bottom: 6px;">
                                    <span style="font-size: 0.78rem; color: #a7f3d0; font-weight: 700;"><?= htmlspecialchars($mq['category_name'] ?: 'সাধারণ') ?> • <?= htmlspecialchars($mq['created_at'] ?? '') ?></span>
                                    <span style="background: <?= $isAns ? 'rgba(16,185,129,0.25)' : 'rgba(245,158,11,0.25)' ?>; color: <?= $isAns ? '#6ee7b7' : '#fef08a' ?>; padding: 2px 10px; border-radius: 12px; font-size: 0.75rem; font-weight: 800;">
                                        <?= $isAns ? 'উত্তর পাওয়া গেছে' : 'অপেক্ষমান' ?>
                                    </span>
                                </div>
                                <div style="font-size: 0.95rem; font-weight: 700; color: #ffffff; margin-bottom: 6px;">প্রশ্ন: <?= htmlspecialchars($mq['question']) ?></div>
                                <?php if ($isAns): ?>
                                    <div style="background: rgba(16,185,129,0.12); border-left: 3px solid #10b981; padding: 9px 12px; border-radius: 8px; font-size: 0.9rem; color: #d1fae5; line-height: 1.65;">
                                        <strong style="color: #6ee7b7;">উত্তর:</strong> <?= strip_tags($mq['answer'], '<p><br><b><strong><i><ul><ol><li>') ?>
                                    </div>
                                <?php endif; ?>
                            </div>
                        <?php endforeach; endif; ?>
                    </div>
                </div>

                <!-- 2. Quran Bookmarks Section -->
                <div id="up-sec-quran-bookmarks" class="up-section">
                    <div style="background: rgba(4,47,36,0.88); border: 1px solid rgba(16,185,129,0.3); border-radius: 16px; padding: 22px;">
                        <h2 style="margin: 0 0 16px; font-size: 1.2rem; font-weight: 800; color: #fef08a;"><i class="fas fa-star"></i> কুরআন বুকমার্ক তালিকা (<?= count($qBookmarks) ?>টি)</h2>
                        <?php if (empty($qBookmarks)): ?>
                            <p style="color: #94a3b8;">কোনো কুরআন বুকমার্ক পাওয়া যায়নি। <a href="<?= URLROOT ?>/quran" style="color: #6ee7b7;">কুরআন পেজ থেকে বুকমার্ক করুন</a>।</p>
                        <?php else: foreach ($qBookmarks as $k => $bm): list($s, $a) = array_map('intval', explode(':', $k)); ?>
                            <div style="background: rgba(2,44,34,0.85); border: 1px solid rgba(16,185,129,0.25); border-radius: 10px; padding: 12px 14px; margin-bottom: 10px; display: flex; justify-content: space-between; align-items: center; gap: 10px;">
                                <a href="<?= URLROOT ?>/quran/<?= $s ?>/<?= $a ?>" style="color: #6ee7b7; font-weight: 800; text-decoration: none;">
                                    <?= htmlspecialchars($bm['surahName'] ?: ('সূরা ' . $s)) ?> — আয়াত <?= $a ?>
                                </a>
                                <?php if (!$isPreview): ?>
                                <form method="POST" style="margin:0;">
                                    <?= csrf_field() ?>
                                    <input type="hidden" name="action" value="delete_quran_bm">
                                    <input type="hidden" name="surah_num" value="<?= $s ?>">
                                    <input type="hidden" name="ayah_num" value="<?= $a ?>">
                                    <button type="submit" style="background: rgba(239,68,68,0.2); border: 1px solid #ef4444; color: #fca5a5; border-radius: 6px; padding: 4px 10px; cursor: pointer; font-size: 0.78rem;">মুছুন</button>
                                </form>
                                <?php endif; ?>
                            </div>
                        <?php endforeach; endif; ?>
                    </div>
                </div>

                <!-- 3. Quran Notes Section -->
                <div id="up-sec-quran-notes" class="up-section">
                    <div style="background: rgba(4,47,36,0.88); border: 1px solid rgba(16,185,129,0.3); border-radius: 16px; padding: 22px;">
                        <h2 style="margin: 0 0 16px; font-size: 1.2rem; font-weight: 800; color: #6ee7b7;"><i class="fas fa-sticky-note"></i> ব্যক্তিগত আয়াত নোট (<?= count($qNotes) ?>টি)</h2>
                        <?php if (empty($qNotes)): ?>
                            <p style="color: #94a3b8;">কোনো ব্যক্তিগত নোট সংরক্ষিত নেই।</p>
                        <?php else: foreach ($qNotes as $k => $nt): list($s, $a) = array_map('intval', explode(':', $k)); ?>
                            <div style="background: rgba(2,44,34,0.85); border: 1px solid rgba(16,185,129,0.25); border-radius: 10px; padding: 12px 14px; margin-bottom: 10px;">
                                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 6px;">
                                    <a href="<?= URLROOT ?>/quran/<?= $s ?>/<?= $a ?>" style="color: #fef08a; font-weight: 800; text-decoration: none;">সূরা <?= $s ?> : আয়াত <?= $a ?></a>
                                    <?php if (!$isPreview): ?>
                                    <form method="POST" style="margin:0;">
                                        <?= csrf_field() ?>
                                        <input type="hidden" name="action" value="delete_quran_note">
                                        <input type="hidden" name="surah_num" value="<?= $s ?>">
                                        <input type="hidden" name="ayah_num" value="<?= $a ?>">
                                        <button type="submit" style="background: rgba(239,68,68,0.2); border: 1px solid #ef4444; color: #fca5a5; border-radius: 6px; padding: 3px 9px; cursor: pointer; font-size: 0.76rem;">মুছুন</button>
                                    </form>
                                    <?php endif; ?>
                                </div>
                                <div style="color: #e2e8f0; font-size: 0.92rem; line-height: 1.6;"><?= htmlspecialchars($nt) ?></div>
                            </div>
                        <?php endforeach; endif; ?>
                    </div>
                </div>

                <!-- 4. Hifz Section -->
                <div id="up-sec-quran-hifz" class="up-section">
                    <div style="background: rgba(4,47,36,0.88); border: 1px solid rgba(16,185,129,0.3); border-radius: 16px; padding: 22px;">
                        <h2 style="margin: 0 0 16px; font-size: 1.2rem; font-weight: 800; color: #34d399;"><i class="fas fa-brain"></i> হিফয (মুখস্থ) অগ্রগতি (<?= count($qHifz) ?>টি আয়াত)</h2>
                        <?php if (empty($qHifz)): ?>
                            <p style="color: #94a3b8;">এখনো কোনো আয়াত মুখস্থ হিসেবে চিহ্নিত করা হয়নি।</p>
                        <?php else: ?>
                            <div style="display: flex; flex-wrap: wrap; gap: 10px;">
                                <?php foreach (array_keys($qHifz) as $hk): list($s, $a) = array_map('intval', explode(':', $hk)); ?>
                                    <a href="<?= URLROOT ?>/quran/<?= $s ?>/<?= $a ?>" style="background: rgba(16,185,129,0.22); border: 1px solid #10b981; color: #a7f3d0; padding: 7px 14px; border-radius: 18px; font-size: 0.86rem; font-weight: 700; text-decoration: none;">
                                        সূরা <?= $s ?> : আয়াত <?= $a ?>
                                    </a>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- 5. Hadith Bookmarks Section -->
                <div id="up-sec-hadith-bookmarks" class="up-section">
                    <div style="background: rgba(4,47,36,0.88); border: 1px solid rgba(16,185,129,0.3); border-radius: 16px; padding: 22px;">
                        <h2 style="margin: 0 0 16px; font-size: 1.2rem; font-weight: 800; color: #93c5fd;"><i class="fas fa-bookmark"></i> সেভকৃত হাদিস (<?= count($hBookmarks) ?>টি)</h2>
                        <?php if (empty($hBookmarks)): ?>
                            <p style="color: #94a3b8;">এখনো কোনো হাদিস বুকমার্ক করা হয়নি।</p>
                        <?php else: foreach ($hBookmarks as $hb): ?>
                            <div style="background: rgba(2,44,34,0.85); border: 1px solid rgba(59,130,246,0.28); border-radius: 10px; padding: 14px; margin-bottom: 10px;">
                                <div style="display: flex; justify-content: space-between; align-items: center; gap: 8px;">
                                    <a href="<?= URLROOT ?>/hadith/<?= urlencode($hb['book_key']) ?>/1" style="color: #93c5fd; font-weight: 800; text-decoration: none;">
                                        <?= htmlspecialchars($hb['book_name'] ?: $hb['book_key']) ?> — হাদিস #<?= htmlspecialchars($hb['hadith_num']) ?>
                                    </a>
                                    <?php if (!$isPreview): ?>
                                    <form method="POST" style="margin:0;">
                                        <?= csrf_field() ?>
                                        <input type="hidden" name="action" value="delete_hadith_bm">
                                        <input type="hidden" name="id" value="<?= (int)$hb['id'] ?>">
                                        <button type="submit" style="background: rgba(239,68,68,0.2); border: 1px solid #ef4444; color: #fca5a5; border-radius: 6px; padding: 4px 10px; cursor: pointer; font-size: 0.78rem;">মুছুন</button>
                                    </form>
                                    <?php endif; ?>
                                </div>
                                <?php if (!empty($hb['hadith_text'])): ?>
                                <div style="margin-top: 6px; font-size: 0.86rem; color: #cbd5e1; line-height: 1.6;"><?= htmlspecialchars(mb_substr($hb['hadith_text'], 0, 220)) ?>...</div>
                                <?php endif; ?>
                            </div>
                        <?php endforeach; endif; ?>
                    </div>
                </div>

                <!-- 6. Q&A Section (Ask Question, My Questions & Answers, Bookmarked Q&A) -->
                <div id="up-sec-qa" class="up-section">
                    <?php if (!$isPreview && !empty($u['id'])): ?>
                    <div style="background: rgba(4,47,36,0.88); border: 1px solid rgba(16,185,129,0.3); border-radius: 16px; padding: 22px; margin-bottom: 20px;">
                        <h2 style="margin: 0 0 14px; font-size: 1.2rem; font-weight: 800; color: #f9a8d4;"><i class="fas fa-pen-to-square"></i> নতুন প্রশ্ন করুন</h2>
                        <form method="POST" onsubmit="setTimeout(function(){}, 10);">
                            <?= csrf_field() ?>
                            <input type="hidden" name="action" value="ask_question">
                            <div style="margin-bottom: 12px;">
                                <label style="font-size: 0.85rem; color: #a7f3d0; display: block; margin-bottom: 5px;">প্রশ্নের বিষয় / ক্যাটাগরি</label>
                                <select name="category_id" style="width: 100%; max-width: 340px; padding: 9px 12px; border-radius: 8px; border: 1px solid rgba(16,185,129,0.4); background: #022c22; color: #fff; font-family: 'Hind Siliguri', sans-serif;">
                                    <option value="">সাধারণ বিষয়</option>
                                    <?php foreach ($questionCategories as $cat): ?>
                                        <option value="<?= (int)$cat['id'] ?>"><?= htmlspecialchars($cat['name']) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div style="margin-bottom: 14px;">
                                <label style="font-size: 0.85rem; color: #a7f3d0; display: block; margin-bottom: 5px;">আপনার প্রশ্ন লিখুন (কমপক্ষে ১০ অক্ষর) *</label>
                                <textarea name="question" rows="4" required minlength="10" placeholder="আপনার দ্বীনি বা বিষয়ভিত্তিক প্রশ্নটি বিস্তারিত লিখুন..." style="width: 100%; padding: 10px 12px; border-radius: 8px; border: 1px solid rgba(16,185,129,0.4); background: #022c22; color: #fff; box-sizing: border-box; font-family: 'Hind Siliguri', sans-serif;"></textarea>
                            </div>
                            <button type="submit" style="background: linear-gradient(135deg, #10b981, #059669); color: #fff; border: none; padding: 10px 22px; border-radius: 9px; font-weight: 800; cursor: pointer;"><i class="fas fa-paper-plane"></i> প্রশ্ন জমা দিন</button>
                        </form>
                    </div>
                    <?php endif; ?>

                    <div style="background: rgba(4,47,36,0.88); border: 1px solid rgba(16,185,129,0.3); border-radius: 16px; padding: 22px; margin-bottom: 20px;">
                        <h3 style="margin: 0 0 14px; font-size: 1.15rem; font-weight: 800; color: #fef08a;"><i class="fas fa-comments"></i> আমার প্রশ্ন ও উত্তরসমূহ (<?= count($myQuestions) ?>টি)</h3>
                        <?php if (empty($myQuestions)): ?>
                            <p style="color: #94a3b8;">আপনি এখনো কোনো প্রশ্ন করেননি।</p>
                        <?php else: foreach ($myQuestions as $mq): $isAns = (($mq['status'] ?? '') === 'answered' && !empty($mq['answer'])); ?>
                            <div style="background: rgba(2,44,34,0.85); border: 1px solid <?= $isAns ? 'rgba(16,185,129,0.4)' : 'rgba(245,158,11,0.35)' ?>; border-radius: 12px; padding: 14px; margin-bottom: 12px;">
                                <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 8px; margin-bottom: 8px;">
                                    <span style="font-size: 0.78rem; color: #a7f3d0; font-weight: 700;">
                                        <?= htmlspecialchars($mq['category_name'] ?: 'সাধারণ') ?> • <?= htmlspecialchars($mq['created_at'] ?? '') ?>
                                    </span>
                                    <span style="background: <?= $isAns ? 'rgba(16,185,129,0.25)' : 'rgba(245,158,11,0.25)' ?>; color: <?= $isAns ? '#6ee7b7' : '#fef08a' ?>; padding: 3px 10px; border-radius: 14px; font-size: 0.76rem; font-weight: 800;">
                                        <?= $isAns ? 'উত্তর পাওয়া গেছে' : 'অপেক্ষমান' ?>
                                    </span>
                                </div>
                                <div style="font-size: 0.98rem; font-weight: 700; color: #ffffff; line-height: 1.6; margin-bottom: 8px;">
                                    প্রশ্ন: <?= htmlspecialchars($mq['question']) ?>
                                </div>
                                <?php if ($isAns): ?>
                                    <div style="background: rgba(16,185,129,0.12); border-left: 3px solid #10b981; padding: 10px 14px; border-radius: 8px; font-size: 0.92rem; color: #d1fae5; line-height: 1.7;">
                                        <strong style="color: #6ee7b7;">উত্তর:</strong> <?= strip_tags($mq['answer'], '<p><br><b><strong><i><ul><ol><li>') ?>
                                        <div style="margin-top: 6px;">
                                            <a href="<?= URLROOT ?>/question/<?= (int)$mq['id'] ?>" target="_blank" style="color: #fef08a; font-size: 0.8rem; font-weight: 700; text-decoration: underline;">বিস্তারিত দেখুন &rarr;</a>
                                        </div>
                                    </div>
                                <?php endif; ?>
                            </div>
                        <?php endforeach; endif; ?>
                    </div>

                    <div style="background: rgba(4,47,36,0.88); border: 1px solid rgba(16,185,129,0.3); border-radius: 16px; padding: 22px;">
                        <h3 style="margin: 0 0 14px; font-size: 1.15rem; font-weight: 800; color: #93c5fd;"><i class="fas fa-bookmark"></i> বুকমার্ককৃত প্রশ্নোত্তর (<?= count($bookmarkedQuestions) ?>টি)</h3>
                        <?php if (empty($bookmarkedQuestions)): ?>
                            <p style="color: #94a3b8;">কোনো প্রশ্নোত্তর বুকমার্ক করা হয়নি।</p>
                        <?php else: foreach ($bookmarkedQuestions as $bq): ?>
                            <div style="background: rgba(2,44,34,0.85); border: 1px solid rgba(59,130,246,0.3); border-radius: 10px; padding: 12px 14px; margin-bottom: 10px; display: flex; justify-content: space-between; align-items: center; gap: 10px;">
                                <a href="<?= URLROOT ?>/question/<?= (int)$bq['id'] ?>" target="_blank" style="color: #bfdbfe; font-weight: 700; text-decoration: none;"><?= htmlspecialchars(mb_substr($bq['question'], 0, 140)) ?></a>
                                <i class="fas fa-external-link-alt" style="color: #60a5fa; font-size: 0.8rem;"></i>
                            </div>
                        <?php endforeach; endif; ?>
                    </div>
                </div>

                <!-- 7. Profile Section -->
                <?php if (!$isPreview && !empty($u['id'])): ?>
                <div id="up-sec-profile" class="up-section">
                    <div style="background: rgba(4,47,36,0.88); border: 1px solid rgba(16,185,129,0.3); border-radius: 16px; padding: 22px; width: 100%; box-sizing: border-box;">
                        <h2 style="margin: 0 0 16px; font-size: 1.2rem; font-weight: 800; color: #ffffff;"><i class="fas fa-user-edit"></i> প্রোফাইল ও পাসওয়ার্ড আপডেট</h2>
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
                                     style="width: 64px; height: 64px; border-radius: 50%; object-fit: cover; border: 2px solid rgba(16,185,129,0.55); background: #022c22; flex-shrink: 0;"
                                     onerror="this.src='https://ui-avatars.com/api/?name=<?= urlencode($u['name'] ?? 'User') ?>&background=10b981&color=ffffff'">
                                <div style="font-size: 0.8rem; color: #a7f3d0; line-height: 1.6;">
                                    প্রোফাইল ছবি<br>
                                    <span style="color: #6ee7b7;">নিচে ছবির লিঙ্ক (URL) দিন</span>
                                </div>
                            </div>
                            <div style="margin-bottom: 12px;">
                                <label style="font-size: 0.85rem; color: #a7f3d0; display: block; margin-bottom: 5px;">প্রোফাইল ছবির লিঙ্ক (URL)</label>
                                <input type="text" name="avatar" id="up-avatar-input"
                                       value="<?= htmlspecialchars($upAvatar) ?>"
                                       placeholder="https://example.com/my-photo.jpg"
                                       style="width: 100%; padding: 9px 12px; border-radius: 8px; border: 1px solid rgba(16,185,129,0.4); background: #022c22; color: #fff; box-sizing: border-box;"
                                       oninput="var i=document.getElementById('up-avatar-preview'); if(this.value.trim()!==''){i.src=this.value.trim();}">
                                <small style="font-size: 0.78rem; color: #6ee7b7; display: block; margin-top: 5px;"><i class="fas fa-info-circle"></i> ছবির সম্পূর্ণ ওয়েব লিঙ্ক দিন। খালি রাখলে নামের অক্ষর দিয়ে তৈরি ছবি দেখাবে।</small>
                            </div>
                            <div style="margin-bottom: 12px;">
                                <label style="font-size: 0.85rem; color: #a7f3d0; display: block; margin-bottom: 5px;">নাম</label>
                                <input type="text" name="name" value="<?= htmlspecialchars($u['name'] ?? '') ?>" required style="width: 100%; padding: 9px 12px; border-radius: 8px; border: 1px solid rgba(16,185,129,0.4); background: #022c22; color: #fff; box-sizing: border-box;">
                            </div>
                            <div style="margin-bottom: 12px;">
                                <label style="font-size: 0.85rem; color: #a7f3d0; display: block; margin-bottom: 5px;">ইমেইল</label>
                                <input type="email" name="email" value="<?= htmlspecialchars($u['email'] ?? '') ?>" style="width: 100%; padding: 9px 12px; border-radius: 8px; border: 1px solid rgba(16,185,129,0.4); background: #022c22; color: #fff; box-sizing: border-box;">
                            </div>
                            <div style="margin-bottom: 16px;">
                                <label style="font-size: 0.85rem; color: #a7f3d0; display: block; margin-bottom: 5px;">নতুন পাসওয়ার্ড (পরিবর্তন না চাইলে খালি রাখুন)</label>
                                <input type="password" name="password" placeholder="••••••" style="width: 100%; padding: 9px 12px; border-radius: 8px; border: 1px solid rgba(16,185,129,0.4); background: #022c22; color: #fff; box-sizing: border-box;">
                            </div>
                            <button type="submit" style="background: #10b981; color: #fff; border: none; padding: 10px 20px; border-radius: 8px; font-weight: 700; cursor: pointer;">তথ্য সেভ করুন</button>
                        </form>
                    </div>
                </div>
                <?php endif; ?>

                <!-- 8. Author Section -->
                <?php if (!$isPreview && !empty($u['id'])): ?>
                <div id="up-sec-author" class="up-section">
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
                            <h2 style="margin: 0 0 10px; font-size: 1.2rem; font-weight: 800; color: #ffffff;">
                                <i class="fas fa-circle-check" style="color: #34d399;"></i> আপনি অনুমোদিত লেখক
                            </h2>
                            <p style="margin: 0 0 6px; color: #d1fae5;">
                                অভিনন্দন, <strong style="color: #ffffff;"><?= htmlspecialchars($u['name'] ?? 'লেখক') ?></strong>! আপনার লেখক অ্যাকাউন্টটি অনুমোদিত হয়েছে।
                            </p>
                            <p style="margin: 0 0 18px; color: #a7f3d0; font-size: 0.9rem;">
                                এখন আপনি লেখা জমা দিতে পারবেন। জমা দেওয়া প্রতিটি লেখা অ্যাডমিন পর্যালোচনা করার পর প্রকাশিত হবে।
                            </p>
                            <div class="up-author-write-wrap">
                                <?php require_once APPROOT . '/Views/user/inc/author_write.php'; ?>
                                <?php require_once APPROOT . '/Views/user/inc/author_posts.php'; ?>
                            </div>
                        </div>
                    <?php elseif (!empty($authorRequest) && ($authorRequest['status'] ?? '') === 'pending'): ?>
                        <div class="up-card up-card-pending">
                            <h2 style="margin: 0 0 12px; font-size: 1.2rem; font-weight: 800; color: #ffffff;">
                                <i class="fas fa-hourglass-half" style="color: #fbbf24;"></i> আপনার লেখক হওয়ার রিকোয়েস্ট অপেক্ষমাণ আছে
                            </h2>
                            <?php if (!empty($authorRequest['message'])): ?>
                            <div style="background: rgba(2, 44, 34, 0.6); border: 1px solid rgba(245, 158, 11, 0.35); border-radius: 10px; padding: 12px 14px; margin-bottom: 12px; color: #fef3c7; font-size: 0.9rem; white-space: pre-wrap;"><?= htmlspecialchars($authorRequest['message']) ?></div>
                            <?php endif; ?>
                            <p style="margin: 0; color: #fde68a; font-size: 0.88rem;">
                                জমা দেওয়ার তারিখ:
                                <?= !empty($authorRequest['created_at']) ? htmlspecialchars(date('d M Y, h:i A', strtotime($authorRequest['created_at']))) : '-' ?>
                            </p>
                            <p style="margin: 10px 0 0; color: #fde68a; font-size: 0.88rem;">
                                <i class="fas fa-info-circle"></i> অ্যাডমিন আপনার রিকোয়েস্ট অনুমোদন করলে আপনি লেখা জমা দিতে পারবেন। অনুগ্রহ করে অপেক্ষা করুন।
                            </p>
                        </div>
                    <?php else: ?>
                        <?php if (!empty($authorRequest) && ($authorRequest['status'] ?? '') === 'rejected'): ?>
                        <div class="up-card up-card-rejected" style="margin-bottom: 16px;">
                            <h2 style="margin: 0 0 10px; font-size: 1.15rem; font-weight: 800; color: #ffffff;">
                                <i class="fas fa-circle-xmark" style="color: #f87171;"></i> আপনার রিকোয়েস্ট বাতিল হয়েছে
                            </h2>
                            <?php if (!empty($authorRequest['admin_note'])): ?>
                            <p style="margin: 0 0 8px; color: #fecaca; font-size: 0.9rem;"><strong>অ্যাডমিন নোট:</strong> <?= htmlspecialchars($authorRequest['admin_note']) ?></p>
                            <?php endif; ?>
                            <p style="margin: 0; color: #fecaca; font-size: 0.88rem;">আপনি নিচের ফর্ম থেকে আবার রিকোয়েস্ট পাঠাতে পারেন।</p>
                        </div>
                        <?php endif; ?>

                        <div class="up-card">
                            <h2 style="margin: 0 0 12px; font-size: 1.2rem; font-weight: 800; color: #ffffff;">
                                <i class="fas fa-pen-nib" style="color: #34d399;"></i> লেখক হয়ে উঠুন
                            </h2>
                            <p style="margin: 0 0 10px; color: #d1fae5; font-size: 0.92rem; line-height: 1.65;">
                                অনুমোদিত লেখকগণ এখান থেকে প্রবন্ধ, নিবন্ধ ও ইসলামী বিষয়ক লেখা জমা দিতে পারেন।
                                আপনার জমা দেওয়া প্রতিটি লেখা প্রকাশের আগে অ্যাডমিন কর্তৃক পর্যালোচনা করা হয়।
                            </p>
                            <p style="margin: 0 0 18px; color: #a7f3d0; font-size: 0.88rem;">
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

            </main>
        </div>
    </div>
</div>

<script>
function switchUserPanelTab(tabId) {
    document.querySelectorAll('.up-section').forEach(el => el.classList.remove('active'));
    document.querySelectorAll('.up-nav-btn[data-up-tab]').forEach(btn => btn.classList.remove('active'));
    const sec = document.getElementById('up-sec-' + tabId);
    const btn = document.querySelector('.up-nav-btn[data-up-tab="' + tabId + '"]');
    if (sec) sec.classList.add('active');
    if (btn) btn.classList.add('active');
}
document.addEventListener('DOMContentLoaded', function() {
    const initialTab = <?= json_encode($activeTab) ?>;
    if (initialTab && initialTab !== 'overview') {
        switchUserPanelTab(initialTab);
    }
});
</script>

<?php require APPROOT . '/Views/inc/footer.php'; ?>
