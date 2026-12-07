<?php require_once APPROOT . '/Views/admin/header.php'; ?>
<?php
$surahList = $data['surah_list'] ?? [];
$surahNum = (int)($data['surah_num'] ?? 0);
$surahName = $data['surah_name'] ?? '';
$ayahs = $data['ayahs'] ?? [];
$dbCfg = $data['db_config'] ?? [];
?>

<div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:12px; margin-bottom:20px;">
    <div>
        <h2 style="margin:0; font-size:1.55rem; font-weight:800; color:#0f172a;">
            <i class="fas fa-book-quran" style="color:#059669;"></i> আল-কুরআন কন্ট্রোল ও নিজস্ব MySQL ডাটাবেজ
        </h2>
        <p style="margin:4px 0 0 0; color:#64748b; font-size:13.5px;">সকল ১১৪টি সূরা, আয়াত, বাংলা অনুবাদ, তাফসীর ও অডিও লিংক অটোমেটিক সিঙ্ক এবং এডিট করুন।</p>
    </div>
    <div style="display:flex; gap:8px; flex-wrap:wrap;">
        <button type="button" onclick="var el=document.getElementById('quranDbCard'); el.style.display=(el.style.display==='none'?'block':'none');" style="padding:9px 14px; border-radius:10px; background:#eff6ff; color:#1d4ed8; border:1px solid #bfdbfe; font-weight:700; cursor:pointer; font-size:13px;">
            <i class="fas fa-database"></i> MySQL ডাটাবেজ সেটিংস (<?= !empty($dbCfg['enabled']) ? 'চালু' : 'বন্ধ' ?>)
        </button>
        <a href="<?= URLROOT ?>/quran" target="_blank" style="padding:9px 16px; border-radius:10px; background:#ecfdf5; color:#047857; border:1px solid #a7f3d0; font-weight:700; text-decoration:none; font-size:13px;">
            <i class="fas fa-external-link-alt"></i> ফ্রন্টএন্ড কুরআন দেখুন
        </a>
    </div>
</div>

<?php if (isset($_GET['msg'])): ?>
    <div style="background:#ecfdf5; border:1px solid #a7f3d0; color:#047857; padding:11px 16px; border-radius:10px; margin-bottom:16px; font-weight:600; font-size:13.5px;">
        <i class="fas fa-check-circle"></i>
        <?php
            if ($_GET['msg'] === 'db_saved') echo 'কুরআনের আলাদা MySQL ডাটাবেজ কনফিগারেশন সেভ করা হয়েছে!';
            elseif ($_GET['msg'] === 'saved') echo 'আয়াতের অনুবাদ, তাফসীর ও অডিও সফলভাবে সংরক্ষণ করা হয়েছে!';
            elseif ($_GET['msg'] === 'reset') echo 'আয়াতটি মূল API অবস্থায় রিসেট করা হয়েছে!';
        ?>
    </div>
<?php endif; ?>

<!-- Separate MySQL Database Connection Card -->
<div id="quranDbCard" style="display:<?= ($surahNum === 0) ? 'block' : 'none' ?>; background:#fff; border:1px solid #e2e8f0; border-radius:16px; padding:20px; margin-bottom:22px; box-shadow:0 2px 6px rgba(0,0,0,0.03);">
    <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:10px; margin-bottom:14px;">
        <h3 style="margin:0; font-size:16px; font-weight:800; color:#0f172a;">
            <i class="fas fa-database" style="color:#2563eb;"></i> কুরআনের জন্য আলাদা MySQL ডাটাবেজ কানেকশন
        </h3>
        <span style="padding:4px 10px; border-radius:999px; font-size:12px; font-weight:700; <?= !empty($dbCfg['enabled']) ? 'background:#ecfdf5; color:#047857; border:1px solid #a7f3d0;' : 'background:#f1f5f9; color:#475569;' ?>">
            <?= !empty($dbCfg['enabled']) ? 'সক্রিয় (Custom DB Active)' : 'ডিফল্ট API মোড' ?>
        </span>
    </div>

    <form method="POST" action="<?= URLROOT ?>/admin/scripture_db_save" id="quranDbForm" style="display:grid; grid-template-columns:repeat(auto-fit, minmax(170px, 1fr)); gap:12px; align-items:end;">
        <?= csrf_field() ?>
        <input type="hidden" name="db_type" value="quran">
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
            <input type="text" name="database" value="<?= htmlspecialchars($dbCfg['database'] ?? '') ?>" placeholder="যেমন: nur_quran" style="width:100%; padding:8px 10px; border-radius:8px; border:1px solid #cbd5e1; box-sizing:border-box;">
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
            <input type="text" name="table" value="<?= htmlspecialchars($dbCfg['table'] ?? 'quran_ayahs') ?>" style="width:100%; padding:8px 10px; border-radius:8px; border:1px solid #cbd5e1; box-sizing:border-box;">
        </div>
        <div style="grid-column:1/-1; display:flex; flex-wrap:wrap; gap:10px; align-items:center; justify-content:space-between; margin-top:4px;">
            <label style="display:inline-flex; align-items:center; gap:7px; font-size:13.5px; font-weight:700; cursor:pointer; color:#0f172a;">
                <input type="checkbox" name="enabled" value="1" <?= !empty($dbCfg['enabled']) ? 'checked' : '' ?>>
                আলাদা MySQL ডাটাবেজ চালু করুন (অটোমেটিক ডাটা, তাফসীর ও অডিও সেভ হবে)
            </label>
            <div style="display:flex; gap:8px; flex-wrap:wrap;">
                <button type="button" onclick="testScriptureDb('quranDbForm', 'quranDbStatus')" style="padding:8px 14px; border-radius:8px; border:1px solid #cbd5e1; background:#f8fafc; color:#0f172a; font-weight:700; cursor:pointer;">
                    <i class="fas fa-plug"></i> টেস্ট কানেকশন
                </button>
                <button type="button" onclick="createScriptureTable('quran', 'quranDbStatus')" style="padding:8px 14px; border-radius:8px; border:1px solid #bfdbfe; background:#eff6ff; color:#1d4ed8; font-weight:700; cursor:pointer;">
                    <i class="fas fa-table"></i> টেবিল তৈরি করুন
                </button>
                <button type="button" onclick="syncAllQuranSurahs('quranDbStatus')" style="padding:8px 14px; border-radius:8px; border:1px solid #a7f3d0; background:#ecfdf5; color:#047857; font-weight:700; cursor:pointer;">
                    <i class="fas fa-sync"></i> সব ১১৪ সূরা (তাফসীর ও অডিওসহ) সিঙ্ক করুন
                </button>
                <button type="submit" style="padding:8px 18px; border-radius:8px; border:none; background:#2563eb; color:#fff; font-weight:700; cursor:pointer;">
                    <i class="fas fa-save"></i> সেভ করুন
                </button>
            </div>
        </div>
    </form>
    <div id="quranDbStatus" style="margin-top:10px; font-size:13px; font-weight:600;"></div>
</div>

<?php if ($surahNum === 0): ?>
    <!-- All 114 Surahs Grid -->
    <div style="background:#fff; border:1px solid #e2e8f0; border-radius:16px; padding:20px; box-shadow:0 2px 6px rgba(0,0,0,0.03);">
        <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:12px; margin-bottom:16px;">
            <h3 style="margin:0; font-size:17px; font-weight:800; color:#0f172a;">
                <i class="fas fa-list-ol" style="color:#059669;"></i> পবিত্র আল-কুরআনের সকল সূরা (১ - ১১৪)
            </h3>
            <input type="text" id="surahGridSearch" oninput="filterSurahCards(this.value)" placeholder="সূরার নাম বা নম্বর লিখে খুঁজুন..." style="padding:8px 14px; border-radius:10px; border:1.5px solid #cbd5e1; min-width:240px; font-size:13.5px;">
        </div>
        <div id="surahCardsGrid" style="display:grid; grid-template-columns:repeat(auto-fill, minmax(230px, 1fr)); gap:12px;">
            <?php foreach ($surahList as $s): ?>
                <a href="<?= URLROOT ?>/admin/quran_manage?surah=<?= (int)$s[0] ?>" class="surah-card-item" data-search="<?= strtolower($s[0] . ' ' . $s[1] . ' ' . $s[2] . ' ' . $s[3]) ?>" style="text-decoration:none; background:#f8fafc; border:1.5px solid #e2e8f0; border-radius:14px; padding:14px 16px; display:flex; align-items:center; justify-content:space-between; gap:10px; transition:all 0.2s;" onmouseover="this.style.borderColor='#059669'; this.style.background='#f0fdf4';" onmouseout="this.style.borderColor='#e2e8f0'; this.style.background='#f8fafc';">
                    <div style="display:flex; align-items:center; gap:12px; min-width:0;">
                        <span style="width:36px; height:36px; border-radius:10px; background:#059669; color:#fff; display:flex; align-items:center; justify-content:center; font-weight:800; font-size:13px; flex-shrink:0;"><?= (int)$s[0] ?></span>
                        <div style="min-width:0;">
                            <div style="font-weight:800; color:#0f172a; font-size:14.5px; white-space:nowrap; overflow:hidden; text-overflow:ellipsis;"><?= htmlspecialchars($s[1]) ?></div>
                            <div style="font-size:12px; color:#64748b;"><?= htmlspecialchars($s[2]) ?> · <?= (int)$s[4] ?> আয়াত</div>
                        </div>
                    </div>
                    <div style="font-family:'Amiri', serif; font-size:1.15rem; color:#047857; font-weight:700; flex-shrink:0;"><?= htmlspecialchars($s[3]) ?></div>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
<?php else: ?>
    <!-- Selected Surah Ayahs -->
    <div style="background:#fff; border:1px solid #e2e8f0; border-radius:16px; padding:20px; box-shadow:0 2px 6px rgba(0,0,0,0.03);">
        <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:12px; margin-bottom:18px; padding-bottom:14px; border-bottom:1px solid #f1f5f9;">
            <div style="display:flex; align-items:center; gap:12px; flex-wrap:wrap;">
                <a href="<?= URLROOT ?>/admin/quran_manage" style="padding:8px 14px; border-radius:10px; background:#f1f5f9; color:#0f172a; text-decoration:none; font-weight:700; font-size:13px;">
                    <i class="fas fa-arrow-left"></i> সকল সূরা (১১৪টি)
                </a>
                <h3 style="margin:0; font-size:1.2rem; font-weight:800; color:#0f172a;">
                    সূরা <?= $surahNum ?>: <?= htmlspecialchars($surahName) ?> (<?= count($ayahs) ?> আয়াত)
                </h3>
            </div>
            <div style="display:flex; gap:8px; align-items:center;">
                <input type="number" id="ayahJumpInput" min="1" max="<?= count($ayahs) ?>" placeholder="আয়াত নং..." style="width:110px; padding:7px 10px; border-radius:8px; border:1px solid #cbd5e1;">
                <button type="button" onclick="jumpToAyah()" style="padding:7px 12px; border-radius:8px; border:none; background:#059669; color:#fff; font-weight:700; cursor:pointer;">যান</button>
                <button type="button" onclick="syncSingleSurah(<?= $surahNum ?>, 'singleSurahSyncStatus')" style="padding:7px 12px; border-radius:8px; border:1px solid #a7f3d0; background:#ecfdf5; color:#047857; font-weight:700; cursor:pointer;">
                    <i class="fas fa-sync"></i> তাফসীর ও অডিও সিঙ্ক
                </button>
            </div>
        </div>
        <div id="singleSurahSyncStatus" style="margin-bottom:12px; font-size:13px; font-weight:600;"></div>

        <div style="display:flex; flex-direction:column; gap:12px;">
            <?php if (empty($ayahs)): ?>
                <div style="text-align:center; padding:30px; color:#64748b;">এই সূরার আয়াত লোড করা যায়নি।</div>
            <?php else: foreach ($ayahs as $a): ?>
                <div id="ayah-<?= (int)$a['num'] ?>" style="border:1px solid <?= !empty($a['is_edited']) ? '#10b981' : '#e2e8f0' ?>; background:<?= !empty($a['is_edited']) ? '#f0fdf4' : '#f8fafc' ?>; border-radius:12px; padding:14px 16px;">
                    <div style="display:flex; justify-content:space-between; align-items:center; gap:10px; margin-bottom:8px; flex-wrap:wrap;">
                        <div style="display:flex; align-items:center; gap:8px; flex-wrap:wrap;">
                            <span style="background:#059669; color:#fff; padding:3px 10px; border-radius:999px; font-size:12px; font-weight:800;">আয়াত <?= (int)$a['num'] ?></span>
                            <span style="background:#eff6ff; color:#1d4ed8; padding:2px 8px; border-radius:999px; font-size:11px; font-weight:700; border:1px solid #bfdbfe;">আন্তর্জাতিক: <?= $surahNum ?>:<?= (int)$a['num'] ?></span>
                            <?php if (!empty($a['is_edited'])): ?>
                                <span style="background:#dcfce7; color:#166534; padding:2px 8px; border-radius:999px; font-size:11px; font-weight:700; border:1px solid #86efac;">সংশোধিত</span>
                            <?php endif; ?>
                        </div>
                        <div style="display:flex; gap:6px; align-items:center;">
                            <button type="button" onclick='openAyahEditModal(<?= json_encode($a, JSON_UNESCAPED_UNICODE) ?>)' style="background:#2563eb; color:#fff; border:none; border-radius:8px; padding:5px 12px; font-size:12px; font-weight:700; cursor:pointer;">
                                <i class="fas fa-pen"></i> এডিট (অনুবাদ / তাফসীর / অডিও)
                            </button>
                            <?php if (!empty($a['is_edited'])): ?>
                                <form method="POST" action="<?= URLROOT ?>/admin/quran_delete_override" style="display:inline;" onsubmit="return confirm('এই আয়াতের সংশোধন মুছে মূল অবস্থায় ফিরতে চান?');">
                                    <?= csrf_field() ?>
                                    <input type="hidden" name="surah_num" value="<?= $surahNum ?>">
                                    <input type="hidden" name="ayah_num" value="<?= (int)$a['num'] ?>">
                                    <button type="submit" style="background:#fee2e2; color:#dc2626; border:none; border-radius:8px; padding:5px 10px; font-size:12px; font-weight:700; cursor:pointer;">রিসেট</button>
                                </form>
                            <?php endif; ?>
                        </div>
                    </div>
                    <div style="direction:rtl; text-align:right; font-size:1.25rem; color:#0f172a; margin-bottom:6px; font-family:'Amiri', serif;"><?= htmlspecialchars($a['arabic']) ?></div>
                    <div style="font-size:14px; color:#1e293b; line-height:1.6; margin-bottom:8px;"><?= htmlspecialchars($a['bangla']) ?></div>
                    <?php if (!empty($a['audio_url'])): ?>
                        <div style="margin-top:6px;">
                            <audio controls preload="none" src="<?= htmlspecialchars($a['audio_url']) ?>" style="height:32px; max-width:100%;"></audio>
                        </div>
                    <?php endif; ?>
                    <?php if (!empty($a['tafsir'])): ?>
                        <div style="margin-top:8px; padding:8px 12px; background:#fff; border:1px solid #e2e8f0; border-radius:8px; font-size:12.5px; color:#475569;">
                            <strong style="color:#059669;">তাফসীর:</strong> <?= strip_tags(mb_substr($a['tafsir'], 0, 260, 'UTF-8')) ?>...
                        </div>
                    <?php endif; ?>
                </div>
            <?php endforeach; endif; ?>
        </div>
    </div>
<?php endif; ?>

<!-- Ayah Edit Modal -->
<div id="ayahEditModal" style="display:none; position:fixed; inset:0; background:rgba(15,23,42,0.75); z-index:99999; align-items:center; justify-content:center; padding:20px;" onclick="if(event.target===this)this.style.display='none';">
    <div style="background:#fff; border-radius:16px; max-width:740px; width:100%; max-height:90vh; overflow-y:auto;">
        <div style="padding:16px 22px; border-bottom:1px solid #e2e8f0; display:flex; justify-content:space-between; align-items:center;">
            <strong id="ayahEditTitle" style="font-size:1.05rem; color:#0f172a;">আয়াত এডিট করুন</strong>
            <button type="button" onclick="document.getElementById('ayahEditModal').style.display='none'" style="border:none; background:#f1f5f9; width:30px; height:30px; border-radius:50%; cursor:pointer; font-size:16px;">&times;</button>
        </div>
        <form method="POST" action="<?= URLROOT ?>/admin/quran_save_override" style="padding:20px; display:flex; flex-direction:column; gap:12px;">
            <?= csrf_field() ?>
            <input type="hidden" name="surah_num" value="<?= $surahNum ?>">
            <input type="hidden" name="ayah_num" id="editAyahNum" value="">
            <div>
                <label style="display:block; font-weight:700; font-size:13px; margin-bottom:4px;">আরবি পাঠ (Arabic)</label>
                <textarea name="arabic" id="editAyahArabic" rows="2" style="width:100%; padding:10px; border-radius:8px; border:1px solid #cbd5e1; direction:rtl; font-size:1.1rem; box-sizing:border-box;"></textarea>
            </div>
            <div>
                <label style="display:block; font-weight:700; font-size:13px; margin-bottom:4px;">বাংলা অনুবাদ (Bangla Translation)</label>
                <textarea name="bangla" id="editAyahBangla" rows="3" style="width:100%; padding:10px; border-radius:8px; border:1px solid #cbd5e1; font-size:14px; box-sizing:border-box;"></textarea>
            </div>
            <div>
                <label style="display:block; font-weight:700; font-size:13px; margin-bottom:4px;">উচ্চারণ (Transliteration)</label>
                <textarea name="transliteration" id="editAyahTranslit" rows="2" style="width:100%; padding:10px; border-radius:8px; border:1px solid #cbd5e1; font-size:13.5px; box-sizing:border-box;"></textarea>
            </div>
            <div>
                <label style="display:block; font-weight:700; font-size:13px; margin-bottom:4px;">তাফসীর (Tafsir)</label>
                <textarea name="tafsir" id="editAyahTafsir" rows="4" placeholder="অটো-সিঙ্ক করা বা কাস্টম তাফসীর..." style="width:100%; padding:10px; border-radius:8px; border:1px solid #cbd5e1; font-size:13.5px; box-sizing:border-box;"></textarea>
            </div>
            <div>
                <label style="display:block; font-weight:700; font-size:13px; margin-bottom:4px;">অডিও লিংক (অটোমেটিক সংরক্ষিত MP3 URL)</label>
                <input type="url" name="audio_url" id="editAyahAudio" style="width:100%; padding:8px 10px; border-radius:8px; border:1px solid #cbd5e1; font-size:13px; box-sizing:border-box;">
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
function filterSurahCards(q) {
    q = (q || '').toLowerCase().trim();
    document.querySelectorAll('.surah-card-item').forEach(el => {
        const s = el.getAttribute('data-search') || '';
        el.style.display = (!q || s.includes(q)) ? 'flex' : 'none';
    });
}
function jumpToAyah() {
    const n = document.getElementById('ayahJumpInput')?.value;
    const target = document.getElementById('ayah-' + n);
    if (target) target.scrollIntoView({ behavior: 'smooth', block: 'center' });
}
function openAyahEditModal(a) {
    document.getElementById('ayahEditTitle').textContent = 'সূরা <?= $surahNum ?> — আয়াত ' + a.num + ' (Intl <?= $surahNum ?>:' + a.num + ') এডিট করুন';
    document.getElementById('editAyahNum').value = a.num;
    document.getElementById('editAyahArabic').value = a.arabic || '';
    document.getElementById('editAyahBangla').value = a.bangla || '';
    document.getElementById('editAyahTranslit').value = a.transliteration || '';
    document.getElementById('editAyahTafsir').value = a.tafsir || '';
    document.getElementById('editAyahAudio').value = a.audio_url || '';
    document.getElementById('ayahEditModal').style.display = 'flex';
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
async function syncSingleSurah(s, statusId) {
    const st = document.getElementById(statusId);
    st.innerHTML = `<span style="color:#2563eb;"><i class="fas fa-spinner fa-spin"></i> সূরা ${s}-এর আয়াত, তাফসীর ও অডিও ডাটাবেজে সিঙ্ক হচ্ছে...</span>`;
    const fd = new FormData();
    fd.append('surah', s);
    const res = await fetch('<?= URLROOT ?>/admin/quran_sync_surah', { method: 'POST', body: fd });
    const d = await res.json();
    if (d.success) {
        st.innerHTML = `<span style="color:#047857;"><i class="fas fa-check-circle"></i> সূরা ${s}-এর ${d.saved}টি আয়াত (তাফসীর ও অডিওসহ) ডাটাবেজে সেভ হয়েছে!</span>`;
        setTimeout(() => location.reload(), 900);
    } else {
        st.innerHTML = `<span style="color:#dc2626;">সিঙ্ক ব্যর্থ হয়েছে। আগে ডাটাবেজ চালু ও সেভ করা আছে কি না দেখুন।</span>`;
    }
}
async function syncAllQuranSurahs(statusId) {
    const st = document.getElementById(statusId);
    let totalSaved = 0;
    for (let s = 1; s <= 114; s++) {
        st.innerHTML = `<span style="color:#2563eb;"><i class="fas fa-spinner fa-spin"></i> সূরা ${s} / ১১৪ (আয়াত, তাফসীর ও অডিও) ডাটাবেজে সিঙ্ক হচ্ছে (মোট: ${totalSaved})...</span>`;
        const fd = new FormData();
        fd.append('surah', s);
        try {
            const res = await fetch('<?= URLROOT ?>/admin/quran_sync_surah', { method: 'POST', body: fd });
            const d = await res.json();
            if (d.success) totalSaved += (d.saved || 0);
        } catch (e) {}
    }
    st.innerHTML = `<span style="color:#047857;"><i class="fas fa-check-circle"></i> সব ১১৪টি সূরা সিঙ্ক সম্পন্ন! মোট ${totalSaved}টি আয়াত (তাফসীর ও অডিওসহ) ডাটাবেজে সেভ হয়েছে।</span>`;
}
</script>

<?php require_once APPROOT . '/Views/admin/footer.php'; ?>
