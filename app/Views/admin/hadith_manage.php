<?php require_once APPROOT . '/Views/admin/header.php'; ?>
<?php
$books = $data['books'] ?? [];
$bookKey = $data['book_key'] ?? '';
$page = (int)($data['page'] ?? 1);
$perPage = (int)($data['per_page'] ?? 15);
$jumpNum = (int)($data['jump_num'] ?? 0);
$hadithItems = $data['hadith_items'] ?? [];
$editedList = $data['edited_list'] ?? [];
$dbCfg = $data['db_config'] ?? [];
$dbStats = $data['db_stats'] ?? [];
$perBookStats = $dbStats['per_book'] ?? [];
$totalInBook = $bookKey !== '' ? (int)($books[$bookKey]['total'] ?? 100) : 0;
$totalPages = $totalInBook > 0 ? (int)ceil($totalInBook / $perPage) : 1;
?>

<div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:12px; margin-bottom:20px;">
    <div>
        <h2 style="margin:0; font-size:1.55rem; font-weight:800; color:#0f172a;">
            <i class="fas fa-book-open" style="color:#059669;"></i> আল-হাদিস কন্ট্রোল ও নিজস্ব MySQL ডাটাবেজ
        </h2>
        <p style="margin:4px 0 0 0; color:#64748b; font-size:13.5px;">সকল হাদিস গ্রন্থ আলাদাভাবে ব্রাউজ করুন, অটোমেটিক MySQL ডাটাবেজে সিঙ্ক করুন এবং বাংলা অনুবাদ, ব্যাখ্যা ও অডিও এডিট করুন।</p>
    </div>
    <div style="display:flex; gap:8px; flex-wrap:wrap;">
        <button type="button" onclick="var el=document.getElementById('hadithDbCard'); el.style.display=(el.style.display==='none'?'block':'none');" style="padding:9px 14px; border-radius:10px; background:#eff6ff; color:#1d4ed8; border:1px solid #bfdbfe; font-weight:700; cursor:pointer; font-size:13px;">
            <i class="fas fa-database"></i> MySQL ডাটাবেজ সেটিংস (<?= !empty($dbCfg['enabled']) ? 'চালু' : 'বন্ধ' ?>)
        </button>
        <a href="<?= URLROOT ?>/hadith" target="_blank" style="padding:9px 16px; border-radius:10px; background:#ecfdf5; color:#047857; border:1px solid #a7f3d0; font-weight:700; text-decoration:none; font-size:13px;">
            <i class="fas fa-external-link-alt"></i> ফ্রন্টএন্ড হাদিস দেখুন
        </a>
    </div>
</div>

<?php if (isset($_GET['msg'])): ?>
    <div style="background:#ecfdf5; border:1px solid #a7f3d0; color:#047857; padding:11px 16px; border-radius:10px; margin-bottom:16px; font-weight:600; font-size:13.5px;">
        <i class="fas fa-check-circle"></i>
        <?php
            if ($_GET['msg'] === 'db_saved') echo 'হাদিসের আলাদা MySQL ডাটাবেজ কনফিগারেশন সেভ করা হয়েছে!';
            elseif ($_GET['msg'] === 'saved') echo 'হাদিসটির অনুবাদ, নোট ও অডিও সফলভাবে সংরক্ষণ করা হয়েছে!';
            elseif ($_GET['msg'] === 'reset') echo 'হাদিসটি মূল API অবস্থায় রিসেট করা হয়েছে!';
        ?>
    </div>
<?php endif; ?>

<!-- Saved Hadith Database Stats Overview -->
<div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(180px, 1fr)); gap:14px; margin-bottom:20px;">
    <div style="background:#fff; border:1px solid #e2e8f0; border-radius:14px; padding:16px 18px; box-shadow:0 1px 3px rgba(0,0,0,0.03);">
        <div style="font-size:12px; font-weight:700; color:#64748b; margin-bottom:5px;"><i class="fas fa-books" style="color:#059669;"></i> ডাটাবেজে সেভকৃত কিতাব</div>
        <div style="font-size:24px; font-weight:800; color:#0f172a;"><?= number_format((int)($dbStats['total_books'] ?? 0)) ?> <span style="font-size:13px; color:#64748b; font-weight:600;">/ <?= count($books) ?> টি</span></div>
    </div>
    <div style="background:#fff; border:1px solid #e2e8f0; border-radius:14px; padding:16px 18px; box-shadow:0 1px 3px rgba(0,0,0,0.03);">
        <div style="font-size:12px; font-weight:700; color:#64748b; margin-bottom:5px;"><i class="fas fa-book-open" style="color:#2563eb;"></i> ডাটাবেজে সেভকৃত হাদিস</div>
        <div style="font-size:24px; font-weight:800; color:#0f172a;"><?= number_format((int)($dbStats['total_hadiths'] ?? 0)) ?> <span style="font-size:13px; color:#64748b; font-weight:600;">টি</span></div>
    </div>
    <div style="background:#fff; border:1px solid #e2e8f0; border-radius:14px; padding:16px 18px; box-shadow:0 1px 3px rgba(0,0,0,0.03);">
        <div style="font-size:12px; font-weight:700; color:#64748b; margin-bottom:5px;"><i class="fas fa-language" style="color:#d97706;"></i> বাংলা অনুবাদ সেভ</div>
        <div style="font-size:24px; font-weight:800; color:#0f172a;"><?= number_format((int)($dbStats['total_bangla'] ?? 0)) ?> <span style="font-size:13px; color:#64748b; font-weight:600;">টি</span></div>
    </div>
    <div style="background:#fff; border:1px solid #e2e8f0; border-radius:14px; padding:16px 18px; box-shadow:0 1px 3px rgba(0,0,0,0.03);">
        <div style="font-size:12px; font-weight:700; color:#64748b; margin-bottom:5px;"><i class="fas fa-volume-up" style="color:#7c3aed;"></i> অডিও / টীকা সেভ</div>
        <div style="font-size:24px; font-weight:800; color:#0f172a;"><?= number_format((int)($dbStats['total_audios'] ?? 0)) ?> <span style="font-size:13px; color:#64748b; font-weight:600;">অডিও · <?= number_format((int)($dbStats['total_notes'] ?? 0)) ?> টীকা</span></div>
    </div>
</div>

<!-- Separate MySQL Database Connection Card -->
<div id="hadithDbCard" style="display:<?= ($bookKey === '' && empty($dbCfg['enabled'])) ? 'block' : 'none' ?>; background:#fff; border:1px solid #e2e8f0; border-radius:16px; padding:20px; margin-bottom:22px; box-shadow:0 2px 6px rgba(0,0,0,0.03);">
    <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:10px; margin-bottom:14px;">
        <h3 style="margin:0; font-size:16px; font-weight:800; color:#0f172a;">
            <i class="fas fa-database" style="color:#2563eb;"></i> হাদিসের জন্য আলাদা MySQL ডাটাবেজ কানেকশন
        </h3>
        <span style="padding:4px 10px; border-radius:999px; font-size:12px; font-weight:700; <?= !empty($dbCfg['enabled']) ? 'background:#ecfdf5; color:#047857; border:1px solid #a7f3d0;' : 'background:#f1f5f9; color:#475569;' ?>">
            <?= !empty($dbCfg['enabled']) ? 'সক্রিয় (Custom DB Active)' : 'ডিফল্ট API মোড' ?>
        </span>
    </div>

    <form method="POST" action="<?= URLROOT ?>/admin/scripture_db_save" id="hadithDbForm" style="display:grid; grid-template-columns:repeat(auto-fit, minmax(170px, 1fr)); gap:12px; align-items:end;">
        <?= csrf_field() ?>
        <input type="hidden" name="db_type" value="hadith">
        <div>
            <label style="display:block; font-size:12px; font-weight:700; color:#475569; margin-bottom:4px;">MySQL Host</label>
            <input type="text" name="host" value="<?= htmlspecialchars($dbCfg['host'] ?? '127.0.0.1') ?>" style="width:100%; padding:8px 10px; border-radius:8px; border:1px solid #cbd5e1; box-sizing:border-box;">
        </div>
        <div>
            <label style="display:block; font-size:12px; font-weight:700; color:#475569; margin-bottom:4px;">Port</label>
            <input type="text" name="port" value="<?= htmlspecialchars($dbCfg['port'] ?? '3306') ?>" style="width:100%; padding:8px 10px; border-radius:8px; border:1px solid #cbd5e1; box-sizing:border-box;">
        </div>
        <div>
            <label style="display:block; font-size:12px; font-weight:700; color:#475569; margin-bottom:4px;">Database Name</label>
            <input type="text" name="database" value="<?= htmlspecialchars($dbCfg['database'] ?? '') ?>" placeholder="যেমন: nur_hadith" style="width:100%; padding:8px 10px; border-radius:8px; border:1px solid #cbd5e1; box-sizing:border-box;">
        </div>
        <div>
            <label style="display:block; font-size:12px; font-weight:700; color:#475569; margin-bottom:4px;">Username</label>
            <input type="text" name="username" value="<?= htmlspecialchars($dbCfg['username'] ?? '') ?>" placeholder="DB Username" style="width:100%; padding:8px 10px; border-radius:8px; border:1px solid #cbd5e1; box-sizing:border-box;">
        </div>
        <div>
            <label style="display:block; font-size:12px; font-weight:700; color:#475569; margin-bottom:4px;">Password</label>
            <input type="password" name="password" value="" placeholder="<?= !empty($dbCfg['password']) ? '•••••••• (সংরক্ষিত)' : 'DB Password' ?>" style="width:100%; padding:8px 10px; border-radius:8px; border:1px solid #cbd5e1; box-sizing:border-box;">
        </div>
        <div>
            <label style="display:block; font-size:12px; font-weight:700; color:#475569; margin-bottom:4px;">Table Name</label>
            <input type="text" name="table" value="<?= htmlspecialchars($dbCfg['table'] ?? 'hadiths') ?>" style="width:100%; padding:8px 10px; border-radius:8px; border:1px solid #cbd5e1; box-sizing:border-box;">
        </div>
        <div style="grid-column:1/-1; display:flex; flex-wrap:wrap; gap:10px; align-items:center; justify-content:space-between; margin-top:4px;">
            <label style="display:inline-flex; align-items:center; gap:7px; font-size:13.5px; font-weight:700; cursor:pointer; color:#0f172a;">
                <input type="checkbox" name="enabled" value="1" <?= !empty($dbCfg['enabled']) ? 'checked' : '' ?>>
                আলাদা MySQL ডাটাবেজ চালু করুন (অটোমেটিক হাদিস সেভ হবে)
            </label>
            <div style="display:flex; gap:8px; flex-wrap:wrap;">
                <button type="button" onclick="testScriptureDb('hadithDbForm', 'hadithDbStatus')" style="padding:8px 14px; border-radius:8px; border:1px solid #cbd5e1; background:#f8fafc; color:#0f172a; font-weight:700; cursor:pointer;">
                    <i class="fas fa-plug"></i> টেস্ট কানেকশন
                </button>
                <button type="button" onclick="createScriptureTable('hadith', 'hadithDbStatus')" style="padding:8px 14px; border-radius:8px; border:1px solid #bfdbfe; background:#eff6ff; color:#1d4ed8; font-weight:700; cursor:pointer;">
                    <i class="fas fa-table"></i> টেবিল তৈরি করুন
                </button>
                <button type="button" onclick="syncAllHadithBooks('hadithDbStatus')" style="padding:8px 14px; border-radius:8px; border:1px solid #a7f3d0; background:#ecfdf5; color:#047857; font-weight:700; cursor:pointer;">
                    <i class="fas fa-sync"></i> সব কিতাব ডাটাবেজে সিঙ্ক করুন
                </button>
                <button type="submit" style="padding:8px 18px; border-radius:8px; border:none; background:#2563eb; color:#fff; font-weight:700; cursor:pointer;">
                    <i class="fas fa-save"></i> সেভ করুন
                </button>
            </div>
        </div>
    </form>
    <div id="hadithDbStatus" style="margin-top:10px; font-size:13px; font-weight:600;"></div>
</div>

<?php if ($bookKey === ''): ?>
    <!-- All Hadith Books Grid -->
    <div style="background:#fff; border:1px solid #e2e8f0; border-radius:16px; padding:20px; margin-bottom:22px; box-shadow:0 2px 6px rgba(0,0,0,0.03);">
        <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:10px; margin-bottom:14px;">
            <h3 style="margin:0; font-size:17px; font-weight:800; color:#0f172a;">
                <i class="fas fa-books" style="color:#059669;"></i> সকল হাদিস গ্রন্থসমূহ (বইয়ের উপর ক্লিক করুন বা সিঙ্ক করুন)
            </h3>
            <button type="button" onclick="syncAllHadithBooks('hadithGridSyncStatus')" style="padding:8px 14px; border-radius:8px; border:1px solid #a7f3d0; background:#ecfdf5; color:#047857; font-weight:700; cursor:pointer; font-size:13px;">
                <i class="fas fa-sync"></i> সবগুলো কিতাব একসাথে সিঙ্ক করুন
            </button>
        </div>
        <div id="hadithGridSyncStatus" style="margin-bottom:12px; font-size:13px; font-weight:600;"></div>
        <div style="display:grid; grid-template-columns:repeat(auto-fill, minmax(240px, 1fr)); gap:14px;">
            <?php foreach ($books as $bk => $bInfo):
                $bkStat = $perBookStats[$bk] ?? null;
                $savedCnt = (int)($bkStat['count'] ?? 0);
                $displayTotal = max((int)$bInfo['total'], $savedCnt);
            ?>
                <div style="background:<?= $savedCnt > 0 ? '#f0fdf4' : '#f8fafc' ?>; border:1.5px solid <?= $savedCnt > 0 ? '#86efac' : '#e2e8f0' ?>; border-radius:14px; padding:16px; display:flex; flex-direction:column; gap:10px; transition:all 0.2s;" onmouseover="this.style.borderColor='#059669'; this.style.background='#ecfdf5';" onmouseout="this.style.borderColor='<?= $savedCnt > 0 ? '#86efac' : '#e2e8f0' ?>'; this.style.background='<?= $savedCnt > 0 ? '#f0fdf4' : '#f8fafc' ?>';">
                    <a href="<?= URLROOT ?>/admin/hadith_manage?book=<?= urlencode($bk) ?>&page=1" style="text-decoration:none; display:flex; flex-direction:column; gap:8px;">
                        <div style="display:flex; justify-content:space-between; align-items:center;">
                            <span style="width:36px; height:36px; border-radius:10px; background:#059669; color:#fff; display:flex; align-items:center; justify-content:center; font-size:15px;"><i class="fas fa-book-open"></i></span>
                            <span style="background:#eff6ff; color:#1d4ed8; padding:3px 10px; border-radius:999px; font-size:11.5px; font-weight:700;"><?= number_format($displayTotal) ?> হাদিস</span>
                        </div>
                        <div style="font-weight:800; font-size:15.5px; color:#0f172a;"><?= htmlspecialchars($bInfo['name']) ?></div>
                        <div style="font-size:12.5px; color:#64748b;"><?= htmlspecialchars($bInfo['en']) ?></div>
                        <div style="font-size:11.5px; font-weight:700; <?= $savedCnt > 0 ? 'color:#166534;' : 'color:#94a3b8;' ?>">
                            <?= $savedCnt > 0 ? ('ডাটাবেজে সেভ আছে: ' . number_format($savedCnt) . ' / ' . number_format($displayTotal) . ' টি') : 'ডাটাবেজে এখনো সেভ হয়নি' ?>
                        </div>
                    </a>
                    <div style="display:flex; gap:6px; padding-top:6px; border-top:1px solid #e2e8f0;">
                        <a href="<?= URLROOT ?>/admin/hadith_manage?book=<?= urlencode($bk) ?>&page=1" style="flex:1; text-align:center; padding:6px 8px; border-radius:8px; background:#eff6ff; color:#1d4ed8; text-decoration:none; font-size:12px; font-weight:700;">দেখুন ও এডিট</a>
                        <button type="button" onclick="syncCurrentHadithBook('hadithGridSyncStatus', <?= htmlspecialchars(json_encode($bk)) ?>)" style="padding:6px 10px; border-radius:8px; border:1px solid #a7f3d0; background:#ecfdf5; color:#047857; font-size:12px; font-weight:700; cursor:pointer;">
                            <i class="fas fa-sync"></i> সিঙ্ক
                        </button>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>

    <!-- Edited Hadiths Summary -->
    <div style="background:#fff; border:1px solid #e2e8f0; border-radius:16px; padding:20px; box-shadow:0 2px 6px rgba(0,0,0,0.03);">
        <h3 style="margin:0 0 14px 0; font-size:16px; font-weight:800; color:#0f172a;">
            <i class="fas fa-list-check" style="color:#2563eb;"></i> সংশোধিত হাদিস তালিকা (<?= count($editedList) ?> টি)
        </h3>
        <?php if (empty($editedList)): ?>
            <p style="color:#64748b; font-size:13.5px; margin:0;">এখনো কোনো হাদিস ম্যানুয়ালি এডিট করা হয়নি। উপরের যেকোনো বইয়ে ক্লিক করে হাদিস দেখুন ও এডিট করুন।</p>
        <?php else: ?>
            <div style="display:grid; grid-template-columns:repeat(auto-fill, minmax(280px, 1fr)); gap:10px;">
                <?php foreach ($editedList as $item): ?>
                    <div style="border:1px solid #e2e8f0; border-radius:10px; padding:10px 12px; background:#f8fafc; display:flex; justify-content:space-between; align-items:center; gap:10px;">
                        <div style="min-width:0;">
                            <div style="font-weight:700; font-size:13.5px; color:#0f172a;">
                                <?= htmlspecialchars($books[$item['book_key']]['name'] ?? $item['book_key']) ?> #<?= (int)$item['hadith_num'] ?>
                            </div>
                            <div style="font-size:12px; color:#475569; white-space:nowrap; overflow:hidden; text-overflow:ellipsis;">
                                <?= htmlspecialchars(mb_substr($item['text_bn'] ?: ($item['text_en'] ?: ''), 0, 75, 'UTF-8')) ?>
                            </div>
                        </div>
                        <a href="<?= URLROOT ?>/admin/hadith_manage?book=<?= urlencode($item['book_key']) ?>&num=<?= (int)$item['hadith_num'] ?>" style="padding:5px 10px; border-radius:6px; background:#eff6ff; color:#2563eb; text-decoration:none; font-size:12px; font-weight:700; flex-shrink:0;">এডিট</a>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
<?php else: ?>
    <!-- Selected Book Hadiths List (Polished Emerald Header & Clean Cards) -->
    <div style="background:linear-gradient(135deg, #064e3b 0%, #059669 100%); border-radius:18px; padding:22px 26px; margin-bottom:20px; color:#fff; box-shadow:0 10px 25px rgba(5,150,105,0.18); display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:16px;">
        <div style="display:flex; align-items:center; gap:14px; flex-wrap:wrap;">
            <a href="<?= URLROOT ?>/admin/hadith_manage" style="padding:9px 15px; border-radius:10px; background:rgba(255,255,255,0.16); color:#fff; text-decoration:none; font-weight:700; font-size:13px; border:1px solid rgba(255,255,255,0.25); display:inline-flex; align-items:center; gap:6px;">
                <i class="fas fa-arrow-left"></i> সকল কিতাব
            </a>
            <div>
                <div style="font-size:12px; text-transform:uppercase; letter-spacing:0.6px; color:#a7f3d0; font-weight:700;"><?= htmlspecialchars($books[$bookKey]['en'] ?? '') ?> · মোট <?= number_format($totalInBook) ?> হাদিস</div>
                <h3 style="margin:2px 0 0 0; font-size:1.35rem; font-weight:800; color:#ffffff;"><?= htmlspecialchars($books[$bookKey]['name'] ?? $bookKey) ?></h3>
            </div>
        </div>
        <div style="display:flex; gap:8px; align-items:center; flex-wrap:wrap;">
            <form method="GET" action="<?= URLROOT ?>/admin/hadith_manage" style="display:flex; background:#ffffff; border:1px solid rgba(255,255,255,0.4); border-radius:10px; overflow:hidden;">
                <input type="hidden" name="book" value="<?= htmlspecialchars($bookKey) ?>">
                <input type="number" name="num" min="1" max="<?= $totalInBook ?>" value="<?= $jumpNum ?: '' ?>" placeholder="হাদিস নং..." style="width:110px; padding:8px 12px; border:none; background:transparent; color:#0f172a; font-weight:700; outline:none;">
                <button type="submit" style="padding:8px 14px; border:none; background:#10b981; color:#fff; font-weight:700; cursor:pointer;">খুঁজুন</button>
            </form>
            <button type="button" onclick="syncCurrentHadithBook('bookSyncStatus', <?= json_encode($bookKey) ?>)" style="padding:9px 15px; border-radius:10px; border:1px solid rgba(255,255,255,0.3); background:#ffffff; color:#065f46; font-weight:800; cursor:pointer; font-size:13px;">
                <i class="fas fa-sync"></i> সম্পূর্ণ কিতাব সিঙ্ক
            </button>
        </div>
    </div>
    <div id="bookSyncStatus" style="margin-bottom:14px; font-size:13px; font-weight:600;"></div>

    <div style="display:flex; flex-direction:column; gap:16px;">
        <?php foreach ($hadithItems as $h): ?>
            <div id="hadith-<?= (int)$h['num'] ?>" style="background:#ffffff; border:1.5px solid <?= !empty($h['is_edited']) ? '#10b981' : '#e2e8f0' ?>; border-radius:16px; padding:20px 24px; box-shadow:0 3px 12px rgba(15,23,42,0.04);">
                <div style="display:flex; justify-content:space-between; align-items:center; gap:10px; margin-bottom:14px; padding-bottom:12px; border-bottom:1px solid #f1f5f9; flex-wrap:wrap;">
                    <div style="display:flex; align-items:center; gap:8px; flex-wrap:wrap;">
                        <span style="background:#059669; color:#fff; padding:4px 12px; border-radius:999px; font-size:12.5px; font-weight:800;">হাদিস #<?= (int)$h['num'] ?></span>
                        <span style="background:#eff6ff; color:#1d4ed8; padding:3px 10px; border-radius:999px; font-size:11.5px; font-weight:700; border:1px solid #bfdbfe;">আন্তর্জাতিক নং: #<?= (int)$h['num'] ?></span>
                        <?php if (!empty($h['grade_note'])): ?>
                            <span style="background:#fef3c7; color:#92400e; padding:3px 10px; border-radius:999px; font-size:11.5px; font-weight:700; border:1px solid #fde68a;"><?= htmlspecialchars($h['grade_note']) ?></span>
                        <?php endif; ?>
                        <?php if (!empty($h['is_edited'])): ?>
                            <span style="background:#dcfce7; color:#166534; padding:3px 10px; border-radius:999px; font-size:11.5px; font-weight:700; border:1px solid #86efac;"><i class="fas fa-check"></i> সংশোধিত</span>
                        <?php endif; ?>
                    </div>
                    <div style="display:flex; gap:8px;">
                        <button type="button" data-item="<?= htmlspecialchars(json_encode($h, JSON_UNESCAPED_UNICODE), ENT_QUOTES, 'UTF-8') ?>" onclick="openHadithEditModal(this)" style="background:#2563eb; color:#fff; border:none; border-radius:9px; padding:7px 14px; font-size:12.5px; font-weight:700; cursor:pointer; display:inline-flex; align-items:center; gap:6px;">
                            <i class="fas fa-pen"></i> এডিট করুন
                        </button>
                        <?php if (!empty($h['is_edited'])): ?>
                            <form method="POST" action="<?= URLROOT ?>/admin/hadith_delete_override" style="display:inline;" onsubmit="return confirm('সংশোধন মুছে মূল অবস্থায় ফিরতে চান?');">
                                <?= csrf_field() ?>
                                <input type="hidden" name="book_key" value="<?= htmlspecialchars($bookKey) ?>">
                                <input type="hidden" name="hadith_num" value="<?= (int)$h['num'] ?>">
                                <button type="submit" style="background:#fee2e2; color:#dc2626; border:1px solid #fecaca; border-radius:9px; padding:7px 12px; font-size:12.5px; font-weight:700; cursor:pointer;">রিসেট</button>
                            </form>
                        <?php endif; ?>
                    </div>
                </div>

                <?php if (!empty($h['text_ar'])): ?>
                    <div style="direction:rtl; text-align:right; font-size:1.35rem; line-height:2.15; color:#064e3b; background:#f8fafc; border:1px solid #e2e8f0; border-radius:12px; padding:16px 20px; margin-bottom:14px; font-family:'Amiri', 'Traditional Arabic', serif;">
                        <?= htmlspecialchars($h['text_ar']) ?>
                    </div>
                <?php endif; ?>

                <div style="font-size:15px; color:#1e293b; line-height:1.8; font-weight:500;">
                    <span style="font-size:11.5px; font-weight:800; color:#059669; text-transform:uppercase; display:block; margin-bottom:3px;">বাংলা অনুবাদ</span>
                    <?= htmlspecialchars($h['text_bn'] ?: 'বাংলা অনুবাদ পাওয়া যায়নি।') ?>
                </div>

                <?php if (!empty($h['text_en'])): ?>
                    <div style="margin-top:12px; padding-top:10px; border-top:1px dashed #e2e8f0; font-size:13.5px; color:#64748b; line-height:1.6;">
                        <?= htmlspecialchars($h['text_en']) ?>
                    </div>
                <?php endif; ?>

                <?php if (!empty($h['audio_url'])): ?>
                    <div style="margin-top:12px; padding-top:10px; border-top:1px solid #f1f5f9;">
                        <audio controls preload="none" src="<?= htmlspecialchars($h['audio_url']) ?>" style="height:34px; max-width:340px;"></audio>
                    </div>
                <?php endif; ?>
            </div>
        <?php endforeach; ?>
    </div>

    <?php if ($jumpNum === 0 && $totalPages > 1): ?>
        <div style="background:#fff; border:1px solid #e2e8f0; border-radius:14px; padding:14px 18px; display:flex; justify-content:space-between; align-items:center; margin-top:20px; flex-wrap:wrap; gap:10px;">
            <span style="font-size:13.5px; font-weight:700; color:#475569;">পৃষ্ঠা <?= $page ?> / <?= $totalPages ?></span>
            <div style="display:flex; gap:8px;">
                <?php if ($page > 1): ?>
                    <a href="<?= URLROOT ?>/admin/hadith_manage?book=<?= urlencode($bookKey) ?>&page=<?= $page - 1 ?>" style="padding:8px 16px; border-radius:9px; background:#f1f5f9; color:#0f172a; text-decoration:none; font-weight:700; font-size:13px;">&laquo; পূর্ববর্তী</a>
                <?php endif; ?>
                <?php if ($page < $totalPages): ?>
                    <a href="<?= URLROOT ?>/admin/hadith_manage?book=<?= urlencode($bookKey) ?>&page=<?= $page + 1 ?>" style="padding:8px 16px; border-radius:9px; background:#059669; color:#fff; text-decoration:none; font-weight:700; font-size:13px;">পরবর্তী &raquo;</a>
                <?php endif; ?>
            </div>
        </div>
    <?php endif; ?>
<?php endif; ?>

<!-- Hadith Edit Modal -->
<div id="hadithEditModal" style="display:none; position:fixed; inset:0; background:rgba(15,23,42,0.75); z-index:99999; align-items:center; justify-content:center; padding:20px;" onclick="if(event.target===this)this.style.display='none';">
    <div style="background:#fff; border-radius:16px; max-width:740px; width:100%; max-height:90vh; overflow-y:auto;">
        <div style="padding:16px 22px; border-bottom:1px solid #e2e8f0; display:flex; justify-content:space-between; align-items:center;">
            <strong id="hadithEditTitle" style="font-size:1.05rem; color:#0f172a;">হাদিস এডিট করুন</strong>
            <button type="button" onclick="document.getElementById('hadithEditModal').style.display='none'" style="border:none; background:#f1f5f9; width:30px; height:30px; border-radius:50%; cursor:pointer; font-size:16px;">&times;</button>
        </div>
        <form method="POST" action="<?= URLROOT ?>/admin/hadith_save_override" style="padding:20px; display:flex; flex-direction:column; gap:12px;">
            <?= csrf_field() ?>
            <input type="hidden" name="book_key" value="<?= htmlspecialchars($bookKey) ?>">
            <input type="hidden" name="return_page" value="<?= $page ?>">
            <input type="hidden" name="hadith_num" id="editHadithNum" value="">
            <div>
                <label style="display:block; font-weight:700; font-size:13px; margin-bottom:4px;">আরবি পাঠ (Arabic)</label>
                <textarea name="text_ar" id="editHadithAr" rows="3" style="width:100%; padding:10px; border-radius:8px; border:1px solid #cbd5e1; direction:rtl; font-size:1.05rem; box-sizing:border-box;"></textarea>
            </div>
            <div>
                <label style="display:block; font-weight:700; font-size:13px; margin-bottom:4px;">বাংলা অনুবাদ (Bangla Translation)</label>
                <textarea name="text_bn" id="editHadithBn" rows="5" style="width:100%; padding:10px; border-radius:8px; border:1px solid #cbd5e1; font-size:14px; box-sizing:border-box;"></textarea>
            </div>
            <div>
                <label style="display:block; font-weight:700; font-size:13px; margin-bottom:4px;">ইংরেজি অনুবাদ (English - ঐচ্ছিক)</label>
                <textarea name="text_en" id="editHadithEn" rows="2" style="width:100%; padding:10px; border-radius:8px; border:1px solid #cbd5e1; font-size:13.5px; box-sizing:border-box;"></textarea>
            </div>
            <div>
                <label style="display:block; font-weight:700; font-size:13px; margin-bottom:4px;">তাফসীর / মান / ব্যাখ্যা নোট</label>
                <input type="text" name="grade_note" id="editHadithNote" placeholder="যেমন: সহীহ (আলবানী) বা সংক্ষিপ্ত ব্যাখ্যা" style="width:100%; padding:8px 10px; border-radius:8px; border:1px solid #cbd5e1; box-sizing:border-box;">
            </div>
            <div>
                <label style="display:block; font-weight:700; font-size:13px; margin-bottom:4px;">হাদিস অডিও লিংক (MP3 URL - ঐচ্ছিক)</label>
                <input type="url" name="audio_url" id="editHadithAudio" placeholder="https://..." style="width:100%; padding:8px 10px; border-radius:8px; border:1px solid #cbd5e1; box-sizing:border-box;">
            </div>
            <div style="text-align:right;">
                <button type="submit" style="background:#059669; color:#fff; border:none; border-radius:10px; padding:10px 22px; font-weight:700; cursor:pointer;">
                    <i class="fas fa-save"></i> সংরক্ষণ করুন
                </button>
            </div>
        </form>
    </div>
</div>

<script>
function openHadithEditModal(btn) {
    const h = JSON.parse(btn.getAttribute('data-item'));
    document.getElementById('hadithEditTitle').textContent = 'হাদিস #' + h.num + ' (আন্তর্জাতিক নং: #' + h.num + ') এডিট করুন';
    document.getElementById('editHadithNum').value = h.num;
    document.getElementById('editHadithAr').value = h.text_ar || '';
    document.getElementById('editHadithBn').value = h.text_bn || '';
    document.getElementById('editHadithEn').value = h.text_en || '';
    document.getElementById('editHadithNote').value = h.grade_note || '';
    document.getElementById('editHadithAudio').value = h.audio_url || '';
    document.getElementById('hadithEditModal').style.display = 'flex';
}
async function testScriptureDb(formId, statusId) {
    const st = document.getElementById(statusId);
    st.innerHTML = '<span style="color:#2563eb;">কানেকশন পরীক্ষা করা হচ্ছে...</span>';
    const fd = new FormData(document.getElementById(formId));
    const res = await fetch('<?= URLROOT ?>/admin/scripture_db_test', { method: 'POST', body: fd });
    const d = await res.json();
    if (d.success) {
        st.innerHTML = '<span style="color:#047857;"><i class="fas fa-check-circle"></i> কানেকশন সফল! ' + (d.table_exists ? ('টেবিল পাওয়া গেছে (মোট সারি: ' + d.row_count + ')') : 'টেবিল এখনো তৈরি হয়নি — "টেবিল তৈরি করুন" বাটনে ক্লিক করুন।') + '</span>';
    } else {
        st.innerHTML = '<span style="color:#dc2626;"><i class="fas fa-times-circle"></i> ব্যর্থ: ' + (d.error || 'Unknown error') + '</span>';
    }
}
async function createScriptureTable(dbType, statusId) {
    const st = document.getElementById(statusId);
    st.innerHTML = '<span style="color:#2563eb;">টেবিল তৈরি করা হচ্ছে...</span>';
    const fd = new FormData();
    fd.append('db_type', dbType);
    const res = await fetch('<?= URLROOT ?>/admin/scripture_db_create_table', { method: 'POST', body: fd });
    const d = await res.json();
    if (d.success) {
        st.innerHTML = '<span style="color:#047857;"><i class="fas fa-check-circle"></i> টেবিল "' + d.table + '" সফলভাবে তৈরি হয়েছে!</span>';
    } else {
        st.innerHTML = '<span style="color:#dc2626;"><i class="fas fa-times-circle"></i> ব্যর্থ: ' + (d.error || 'Unknown error') + '</span>';
    }
}
async function syncCurrentHadithBook(statusId, book) {
    const st = document.getElementById(statusId);
    st.innerHTML = `<span style="color:#2563eb;"><i class="fas fa-spinner fa-spin"></i> "${book}" কিতাবের সব হাদিস ডাটাবেজে সিঙ্ক হচ্ছে (কিছুক্ষণ অপেক্ষা করুন)...</span>`;
    const fd = new FormData();
    fd.append('book', book);
    try {
        const res = await fetch('<?= URLROOT ?>/admin/hadith_sync_book', { method: 'POST', body: fd });
        const d = await res.json();
        if (d.success) {
            st.innerHTML = `<span style="color:#047857;"><i class="fas fa-check-circle"></i> সফল! মোট ${d.saved}টি হাদিস আপনার নিজস্ব MySQL ডাটাবেজে সেভ হয়েছে।</span>`;
        } else {
            st.innerHTML = `<span style="color:#dc2626;"><i class="fas fa-times-circle"></i> সিঙ্ক ব্যর্থ হয়েছে। আগে ডাটাবেজ চালু ও সেভ করা আছে কি না দেখুন।</span>`;
        }
    } catch (e) {
        st.innerHTML = `<span style="color:#dc2626;">সিঙ্ক এরর হয়েছে।</span>`;
    }
}
async function syncAllHadithBooks(statusId) {
    const st = document.getElementById(statusId);
    const allBooks = <?= json_encode(array_keys($books)) ?>;
    let totalSaved = 0;
    for (let i = 0; i < allBooks.length; i++) {
        const bk = allBooks[i];
        st.innerHTML = `<span style="color:#2563eb;"><i class="fas fa-spinner fa-spin"></i> (${i + 1}/${allBooks.length}) "${bk}" ডাটাবেজে সিঙ্ক হচ্ছে (মোট সংরক্ষিত: ${totalSaved})...</span>`;
        const fd = new FormData();
        fd.append('book', bk);
        try {
            const res = await fetch('<?= URLROOT ?>/admin/hadith_sync_book', { method: 'POST', body: fd });
            const d = await res.json();
            if (d.success) totalSaved += (d.saved || 0);
        } catch (e) {}
    }
    st.innerHTML = `<span style="color:#047857;"><i class="fas fa-check-circle"></i> সব কিতাব সিঙ্ক সম্পন্ন! মোট ${totalSaved}টি হাদিস আপনার নিজস্ব MySQL ডাটাবেজে সেভ হয়েছে।</span>`;
}
</script>

<?php require_once APPROOT . '/Views/admin/footer.php'; ?>
