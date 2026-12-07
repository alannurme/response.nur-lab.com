<?php require_once APPROOT . '/Views/admin/header.php'; ?>
<?php
$books = $data['books'] ?? [];
$bookKey = $data['book_key'] ?? 'ben-bukhari';
$hadithNum = (int)($data['hadith_num'] ?? 1);
$cur = $data['current_hadith'] ?? [];
$editedList = $data['edited_list'] ?? [];
$dbCfg = $data['db_config'] ?? [];
?>

<div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:12px; margin-bottom:20px;">
    <div>
        <h2 style="margin:0; font-size:1.55rem; font-weight:800; color:#0f172a;">
            <i class="fas fa-book-open" style="color:#059669;"></i> আল-হাদিস কন্ট্রোল ও নিজস্ব MySQL ডাটাবেজ
        </h2>
        <p style="margin:4px 0 0 0; color:#64748b; font-size:13.5px;">হাদিসের জন্য আলাদা MySQL ডাটাবেজ সংযুক্ত করুন এবং যেকোনো কিতাব ও হাদিস নম্বরের বাংলা অনুবাদ, আরবি ও নোট এডিট করুন।</p>
    </div>
    <a href="<?= URLROOT ?>/hadith" target="_blank" style="padding:9px 16px; border-radius:10px; background:#ecfdf5; color:#047857; border:1px solid #a7f3d0; font-weight:700; text-decoration:none; font-size:13px;">
        <i class="fas fa-external-link-alt"></i> ফ্রন্টএন্ড হাদিস দেখুন
    </a>
</div>

<?php if (isset($_GET['msg'])): ?>
    <div style="background:#ecfdf5; border:1px solid #a7f3d0; color:#047857; padding:11px 16px; border-radius:10px; margin-bottom:16px; font-weight:600; font-size:13.5px;">
        <i class="fas fa-check-circle"></i>
        <?php
            if ($_GET['msg'] === 'db_saved') echo 'হাদিসের আলাদা MySQL ডাটাবেজ কনফিগারেশন সেভ করা হয়েছে!';
            elseif ($_GET['msg'] === 'saved') echo 'হাদিসটির অনুবাদ ও তথ্য সফলভাবে সংরক্ষণ করা হয়েছে!';
            elseif ($_GET['msg'] === 'reset') echo 'হাদিসটি মূল API অবস্থায় রিসেট করা হয়েছে!';
        ?>
    </div>
<?php endif; ?>

<!-- Separate MySQL Database Connection Card -->
<div style="background:#fff; border:1px solid #e2e8f0; border-radius:16px; padding:20px; margin-bottom:22px; box-shadow:0 2px 6px rgba(0,0,0,0.03);">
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
                আলাদা MySQL ডাটাবেজ চালু করুন (ফ্রন্টএন্ড এই ডাটাবেজ থেকে আগে লোড করবে)
            </label>
            <div style="display:flex; gap:8px; flex-wrap:wrap;">
                <button type="button" onclick="testScriptureDb('hadithDbForm', 'hadithDbStatus')" style="padding:8px 14px; border-radius:8px; border:1px solid #cbd5e1; background:#f8fafc; color:#0f172a; font-weight:700; cursor:pointer;">
                    <i class="fas fa-plug"></i> টেস্ট কানেকশন
                </button>
                <button type="button" onclick="createScriptureTable('hadith', 'hadithDbStatus')" style="padding:8px 14px; border-radius:8px; border:1px solid #bfdbfe; background:#eff6ff; color:#1d4ed8; font-weight:700; cursor:pointer;">
                    <i class="fas fa-table"></i> টেবিল তৈরি করুন
                </button>
                <button type="submit" style="padding:8px 18px; border-radius:8px; border:none; background:#2563eb; color:#fff; font-weight:700; cursor:pointer;">
                    <i class="fas fa-save"></i> সেভ করুন
                </button>
            </div>
        </div>
    </form>
    <div id="hadithDbStatus" style="margin-top:10px; font-size:13px; font-weight:600;"></div>
</div>

<!-- Lookup & Edit Hadith -->
<div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(340px, 1fr)); gap:20px;">
    <div style="background:#fff; border:1px solid #e2e8f0; border-radius:16px; padding:20px; box-shadow:0 2px 6px rgba(0,0,0,0.03);">
        <form method="GET" action="<?= URLROOT ?>/admin/hadith_manage" style="display:flex; gap:10px; flex-wrap:wrap; align-items:end; margin-bottom:18px; padding-bottom:14px; border-bottom:1px solid #f1f5f9;">
            <div style="flex:1; min-width:160px;">
                <label style="display:block; font-size:12px; font-weight:700; color:#475569; margin-bottom:4px;">হাদিস গ্রন্থ</label>
                <select name="book" style="width:100%; padding:8px 10px; border-radius:8px; border:1px solid #cbd5e1;">
                    <?php foreach ($books as $bk => $bn): ?>
                        <option value="<?= htmlspecialchars($bk) ?>" <?= $bookKey === $bk ? 'selected' : '' ?>><?= htmlspecialchars($bn) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div style="width:110px;">
                <label style="display:block; font-size:12px; font-weight:700; color:#475569; margin-bottom:4px;">হাদিস নম্বর</label>
                <input type="number" name="num" min="1" value="<?= $hadithNum ?>" style="width:100%; padding:8px 10px; border-radius:8px; border:1px solid #cbd5e1; box-sizing:border-box;">
            </div>
            <button type="submit" style="padding:9px 16px; border-radius:8px; border:none; background:#059669; color:#fff; font-weight:700; cursor:pointer;">খুঁজুন ও এডিট</button>
        </form>

        <form method="POST" action="<?= URLROOT ?>/admin/hadith_save_override" style="display:flex; flex-direction:column; gap:12px;">
            <?= csrf_field() ?>
            <input type="hidden" name="book_key" value="<?= htmlspecialchars($bookKey) ?>">
            <input type="hidden" name="hadith_num" value="<?= $hadithNum ?>">

            <div style="display:flex; justify-content:space-between; align-items:center;">
                <strong style="font-size:15px; color:#0f172a;"><?= htmlspecialchars($books[$bookKey] ?? $bookKey) ?> — হাদিস #<?= $hadithNum ?></strong>
                <?php if (!empty($cur['is_edited'])): ?>
                    <span style="background:#dcfce7; color:#166534; padding:2px 8px; border-radius:999px; font-size:11px; font-weight:700;">সংশোধিত</span>
                <?php endif; ?>
            </div>

            <div>
                <label style="display:block; font-weight:700; font-size:13px; margin-bottom:4px;">আরবি পাঠ (Arabic)</label>
                <textarea name="text_ar" rows="3" style="width:100%; padding:10px; border-radius:8px; border:1px solid #cbd5e1; direction:rtl; font-size:1.05rem; box-sizing:border-box;"><?= htmlspecialchars($cur['text_ar'] ?? '') ?></textarea>
            </div>
            <div>
                <label style="display:block; font-weight:700; font-size:13px; margin-bottom:4px;">বাংলা অনুবাদ (Bangla Translation)</label>
                <textarea name="text_bn" rows="5" style="width:100%; padding:10px; border-radius:8px; border:1px solid #cbd5e1; font-size:14px; box-sizing:border-box;"><?= htmlspecialchars($cur['text_bn'] ?? '') ?></textarea>
            </div>
            <div>
                <label style="display:block; font-weight:700; font-size:13px; margin-bottom:4px;">ইংরেজি অনুবাদ (English - ঐচ্ছিক)</label>
                <textarea name="text_en" rows="3" style="width:100%; padding:10px; border-radius:8px; border:1px solid #cbd5e1; font-size:13.5px; box-sizing:border-box;"><?= htmlspecialchars($cur['text_en'] ?? '') ?></textarea>
            </div>
            <div>
                <label style="display:block; font-weight:700; font-size:13px; margin-bottom:4px;">হাদিসের মান / নোট (যেমন: সহীহ / হাসান)</label>
                <input type="text" name="grade_note" value="<?= htmlspecialchars($cur['grade_note'] ?? '') ?>" placeholder="যেমন: সহীহ (আলবানী)" style="width:100%; padding:8px 10px; border-radius:8px; border:1px solid #cbd5e1; box-sizing:border-box;">
            </div>
            <div style="display:flex; justify-content:space-between; align-items:center; gap:10px;">
                <button type="submit" style="background:#059669; color:#fff; border:none; border-radius:10px; padding:10px 20px; font-weight:700; cursor:pointer;">
                    <i class="fas fa-save"></i> সংরক্ষণ করুন
                </button>
            </div>
        </form>
        <?php if (!empty($cur['is_edited'])): ?>
            <form method="POST" action="<?= URLROOT ?>/admin/hadith_delete_override" style="margin-top:10px;" onsubmit="return confirm('সংশোধন মুছে মূল API টেক্সটে ফিরতে চান?');">
                <?= csrf_field() ?>
                <input type="hidden" name="book_key" value="<?= htmlspecialchars($bookKey) ?>">
                <input type="hidden" name="hadith_num" value="<?= $hadithNum ?>">
                <button type="submit" style="background:#fee2e2; color:#dc2626; border:none; border-radius:8px; padding:7px 14px; font-size:12.5px; font-weight:700; cursor:pointer;">মূল অবস্থায় রিসেট করুন</button>
            </form>
        <?php endif; ?>
    </div>

    <!-- Edited Hadiths List -->
    <div style="background:#fff; border:1px solid #e2e8f0; border-radius:16px; padding:20px; box-shadow:0 2px 6px rgba(0,0,0,0.03);">
        <h3 style="margin:0 0 14px 0; font-size:16px; font-weight:800; color:#0f172a;">
            <i class="fas fa-list-check" style="color:#2563eb;"></i> সংশোধিত হাদিস তালিকা (<?= count($editedList) ?> টি)
        </h3>
        <?php if (empty($editedList)): ?>
            <p style="color:#64748b; font-size:13.5px;">এখনো কোনো হাদিস এডিট করা হয়নি। বাম পাশ থেকে যেকোনো গ্রন্থ ও নম্বর দিয়ে এডিট করুন।</p>
        <?php else: ?>
            <div style="display:flex; flex-direction:column; gap:10px; max-height:520px; overflow-y:auto;">
                <?php foreach ($editedList as $item): ?>
                    <div style="border:1px solid #e2e8f0; border-radius:10px; padding:10px 12px; background:#f8fafc; display:flex; justify-content:space-between; align-items:center; gap:10px;">
                        <div style="min-width:0;">
                            <div style="font-weight:700; font-size:13.5px; color:#0f172a;">
                                <?= htmlspecialchars($books[$item['book_key']] ?? $item['book_key']) ?> #<?= (int)$item['hadith_num'] ?>
                            </div>
                            <div style="font-size:12px; color:#475569; white-space:nowrap; overflow:hidden; text-overflow:ellipsis;">
                                <?= htmlspecialchars(mb_substr($item['text_bn'] ?: ($item['text_en'] ?: ''), 0, 90, 'UTF-8')) ?>
                            </div>
                        </div>
                        <a href="<?= URLROOT ?>/admin/hadith_manage?book=<?= urlencode($item['book_key']) ?>&num=<?= (int)$item['hadith_num'] ?>" style="padding:5px 10px; border-radius:6px; background:#eff6ff; color:#2563eb; text-decoration:none; font-size:12px; font-weight:700; flex-shrink:0;">এডিট</a>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</div>

<script>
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
</script>

<?php require_once APPROOT . '/Views/admin/footer.php'; ?>
