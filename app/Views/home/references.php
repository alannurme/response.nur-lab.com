<?php require_once APPROOT . '/Views/inc/header.php'; ?>
<?php
$idx = $data['index_data'] ?? ['quran' => [], 'hadith' => [], 'hadith_books' => [], 'stats' => ['quran_refs' => 0, 'hadith_refs' => 0, 'hadith_collections' => 0]];
$quranRefs = $idx['quran'] ?? [];
$hadithRefs = $idx['hadith'] ?? [];
$hadithBooks = $idx['hadith_books'] ?? [];
$stats = $idx['stats'] ?? ['quran_refs' => 0, 'hadith_refs' => 0, 'hadith_collections' => 0];
?>
<style>
    .scr-hero {
        background: linear-gradient(135deg, #064e3b 0%, #047857 100%);
        color: #ffffff;
        padding: 42px 20px;
        text-align: center;
    }
    .scr-hero h1 { font-size: 2rem; font-weight: 800; margin: 0 0 10px 0; color: #fff; }
    .scr-hero p { font-size: 1rem; color: #d1fae5; max-width: 720px; margin: 0 auto 20px auto; line-height: 1.65; }
    .scr-stats { display: inline-flex; gap: 14px; flex-wrap: wrap; justify-content: center; }
    .scr-stat-pill { background: rgba(255,255,255,0.14); border: 1px solid rgba(255,255,255,0.25); padding: 6px 16px; border-radius: 999px; font-size: 0.9rem; font-weight: 700; color: #fff; }
    .scr-wrap { max-width: 1200px; margin: 30px auto 60px auto; padding: 0 16px; }
    .scr-controls { display: flex; justify-content: space-between; align-items: center; gap: 12px; flex-wrap: wrap; margin-bottom: 24px; }
    .scr-tabs { display: flex; gap: 8px; flex-wrap: wrap; }
    .scr-tab-btn {
        padding: 9px 18px; border-radius: 10px; border: 1.5px solid #cbd5e1; background: #ffffff;
        color: #334155; font-weight: 700; font-size: 14px; cursor: pointer; transition: all 0.2s;
    }
    .scr-tab-btn.active { background: #047857; color: #ffffff; border-color: #047857; box-shadow: 0 4px 12px rgba(4,120,87,0.2); }
    .scr-search {
        padding: 9px 14px; border: 1.5px solid #cbd5e1; border-radius: 10px; font-size: 14px;
        min-width: 260px; outline: none; transition: border-color 0.2s;
    }
    .scr-search:focus { border-color: #047857; }
    .scr-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(340px, 1fr)); gap: 18px; }
    .scr-card {
        background: #ffffff; border: 1px solid #e2e8f0; border-radius: 14px; padding: 18px 20px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.03); transition: transform 0.2s, box-shadow 0.2s;
    }
    .scr-card:hover { transform: translateY(-2px); box-shadow: 0 8px 20px rgba(0,0,0,0.06); }
    .scr-card-head { display: flex; justify-content: space-between; align-items: center; gap: 10px; border-bottom: 1px solid #f1f5f9; padding-bottom: 10px; margin-bottom: 12px; }
    .scr-ref-title { font-size: 1.08rem; font-weight: 800; color: #047857; margin: 0; }
    .scr-count-badge { background: #ecfdf5; color: #047857; border: 1px solid #a7f3d0; font-size: 12px; font-weight: 700; padding: 3px 10px; border-radius: 999px; white-space: nowrap; }
    .scr-post-list { list-style: none; padding: 0; margin: 0; display: flex; flex-direction: column; gap: 8px; }
    .scr-post-list li a {
        display: flex; align-items: flex-start; gap: 8px; text-decoration: none; color: #1e293b;
        font-size: 14px; font-weight: 600; line-height: 1.45; transition: color 0.15s;
    }
    .scr-post-list li a:hover { color: #047857; }
    .scr-post-list li a i { color: #047857; margin-top: 3px; font-size: 12px; flex-shrink: 0; }
</style>

<div class="scr-hero">
    <h1><i class="fas fa-book-open"></i> কুরআন ও হাদিস রেফারেন্স ইনডেক্স</h1>
    <p>সাইটের সকল প্রবন্ধে ব্যবহৃত কুরআনের আয়াত ও হাদিস গ্রন্থের সূত্রগুলো এখানে একসাথে সাজানো রয়েছে। যেকোনো আয়াত বা হাদিস সূত্রে ক্লিক করে সংশ্লিষ্ট প্রবন্ধগুলো পড়ুন।</p>
    <div class="scr-stats">
        <span class="scr-stat-pill"><i class="fas fa-quran"></i> <?= (int)($stats['quran_refs'] ?? 0) ?>টি কুরআনের আয়াত</span>
        <span class="scr-stat-pill"><i class="fas fa-scroll"></i> <?= (int)($stats['hadith_refs'] ?? count($hadithRefs)) ?>টি নম্বরযুক্ত হাদিস (<?= (int)($stats['hadith_collections'] ?? count($hadithBooks)) ?>টি গ্রন্থ)</span>
    </div>
</div>

<div class="scr-wrap">
    <div class="scr-controls">
        <div class="scr-tabs">
            <button type="button" class="scr-tab-btn active" onclick="switchScrTab('quran', this)"><i class="fas fa-book-quran"></i> কুরআনের আয়াত (<?= count($quranRefs) ?>)</button>
            <button type="button" class="scr-tab-btn" onclick="switchScrTab('hadith', this)"><i class="fas fa-book"></i> হাদিসসমূহ ও নম্বর (<?= count($hadithRefs) ?>)</button>
        </div>
        <div style="display: flex; gap: 8px; flex-wrap: wrap; align-items: center;">
            <select id="hadithBookFilter" class="scr-search" style="min-width: 180px; display: none;" onchange="filterScrCards(document.getElementById('scrFilterInput').value)">
                <option value="">সব হাদিস গ্রন্থ</option>
                <?php foreach ($hadithBooks as $bName => $bCnt): ?>
                    <option value="<?= htmlspecialchars(mb_strtolower($bName, 'UTF-8')) ?>"><?= htmlspecialchars($bName) ?> (<?= (int)$bCnt ?>)</option>
                <?php endforeach; ?>
            </select>
            <input type="text" id="scrFilterInput" class="scr-search" placeholder="সূরা, আয়াত বা হাদিস নম্বর খুঁজুন..." oninput="filterScrCards(this.value)">
        </div>
    </div>

    <div id="scr-panel-quran" class="scr-grid">
        <?php if (empty($quranRefs)): ?>
            <p style="color:#64748b;">কোনো আয়াত সূত্র পাওয়া যায়নি।</p>
        <?php else: foreach ($quranRefs as $item): ?>
            <div class="scr-card scr-item" data-search="<?= htmlspecialchars(mb_strtolower($item['ref'], 'UTF-8')) ?>">
                <div class="scr-card-head">
                    <h3 class="scr-ref-title"><i class="fas fa-bookmark" style="font-size: 13px; margin-right: 5px;"></i><?= htmlspecialchars($item['ref']) ?></h3>
                    <span class="scr-count-badge"><?= count($item['posts']) ?>টি প্রবন্ধ</span>
                </div>
                <ul class="scr-post-list">
                    <?php foreach (array_slice($item['posts'], 0, 6) as $p): ?>
                        <li>
                            <a href="<?= URLROOT ?>/<?= htmlspecialchars($p['slug']) ?>">
                                <i class="fas fa-arrow-right"></i>
                                <span><?= htmlspecialchars($p['title']) ?></span>
                            </a>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endforeach; endif; ?>
    </div>

    <div id="scr-panel-hadith" class="scr-grid" style="display: none;">
        <?php if (empty($hadithRefs)): ?>
            <p style="color:#64748b;">কোনো হাদিস সূত্র পাওয়া যায়নি।</p>
        <?php else: foreach ($hadithRefs as $item): ?>
            <div class="scr-card scr-item" data-book="<?= htmlspecialchars(mb_strtolower($item['book'] ?? '', 'UTF-8')) ?>" data-search="<?= htmlspecialchars(mb_strtolower($item['ref'], 'UTF-8')) ?>">
                <div class="scr-card-head">
                    <h3 class="scr-ref-title"><i class="fas fa-scroll" style="font-size: 13px; margin-right: 5px;"></i><?= htmlspecialchars($item['ref']) ?></h3>
                    <span class="scr-count-badge"><?= count($item['posts']) ?>টি প্রবন্ধ</span>
                </div>
                <ul class="scr-post-list">
                    <?php foreach (array_slice($item['posts'], 0, 8) as $p): ?>
                        <li>
                            <a href="<?= URLROOT ?>/<?= htmlspecialchars($p['slug']) ?>">
                                <i class="fas fa-arrow-right"></i>
                                <span><?= htmlspecialchars($p['title']) ?></span>
                            </a>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endforeach; endif; ?>
    </div>
</div>

<script>
function switchScrTab(tab, btn) {
    document.querySelectorAll('.scr-tab-btn').forEach(b => b.classList.remove('active'));
    if (btn) btn.classList.add('active');
    document.getElementById('scr-panel-quran').style.display = (tab === 'quran') ? 'grid' : 'none';
    document.getElementById('scr-panel-hadith').style.display = (tab === 'hadith') ? 'grid' : 'none';
    const bf = document.getElementById('hadithBookFilter');
    if (bf) bf.style.display = (tab === 'hadith') ? 'inline-block' : 'none';
    filterScrCards(document.getElementById('scrFilterInput').value);
}

function filterScrCards(q) {
    q = (q || '').trim().toLowerCase();
    const bookFilter = (document.getElementById('hadithBookFilter')?.value || '').trim().toLowerCase();
    document.querySelectorAll('.scr-item').forEach(card => {
        const text = (card.getAttribute('data-search') || '') + ' ' + card.textContent.toLowerCase();
        const book = (card.getAttribute('data-book') || '').toLowerCase();
        const matchQ = (!q || text.includes(q));
        const matchB = (!bookFilter || !card.closest('#scr-panel-hadith') || book === bookFilter);
        card.style.display = (matchQ && matchB) ? '' : 'none';
    });
}
</script>

<?php require_once APPROOT . '/Views/inc/footer.php'; ?>
