<?php require APPROOT . '/Views/admin/header.php'; ?>

<?php
$rows        = $d_rows ?? [];
$total       = (int)($d_total ?? 0);
$active      = (int)($d_active ?? 0);
$usage       = $d_usage ?? [];
$flashOk     = (string)($flash_success ?? '');
$flashErr    = (string)($flash_error ?? '');
?>

<style>
.dm-stats { display: grid; grid-template-columns: repeat(auto-fit, minmax(190px, 1fr)); gap: 14px; margin-bottom: 20px; }
.dm-stat { background: #fff; border: 1px solid #e2e8f0; border-radius: 14px; padding: 16px 18px; display: flex; align-items: center; gap: 14px; }
.dm-stat-ico { width: 44px; height: 44px; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 1.15rem; flex-shrink: 0; }
.dm-stat h4 { margin: 0; font-size: 1.45rem; font-weight: 800; color: #1e293b; line-height: 1.1; }
.dm-stat p { margin: 2px 0 0; font-size: 0.78rem; color: #64748b; font-weight: 600; }
.dm-card { background: #fff; border: 1px solid #e2e8f0; border-radius: 14px; padding: 20px; margin-bottom: 20px; }
.dm-card h3 { margin: 0 0 16px; font-size: 1rem; font-weight: 800; color: #1e293b; display: flex; align-items: center; gap: 8px; }
.dm-grid2 { display: grid; grid-template-columns: repeat(auto-fit, minmax(260px, 1fr)); gap: 16px; }
.dm-field { margin-bottom: 14px; }
.dm-field label { display: block; font-size: 0.8rem; font-weight: 700; color: #475569; margin-bottom: 6px; }
.dm-field input[type=text], .dm-field input[type=number], .dm-field textarea {
    width: 100%; border: 1px solid #cbd5e1; border-radius: 9px; padding: 9px 11px; font-size: 0.86rem;
    font-family: inherit; color: #0f172a; background: #fff; box-sizing: border-box;
}
.dm-field textarea { resize: vertical; min-height: 90px; }
.dm-field .ar { font-family: 'Amiri', 'Scheherazade New', serif; font-size: 1.15rem; direction: rtl; text-align: right; line-height: 2; }
.dm-field textarea.ar { direction: rtl; text-align: right; }
.dm-check { display: flex; align-items: center; gap: 9px; padding: 9px 12px; border: 1px solid #e2e8f0; border-radius: 10px; background: #f8fafc; }
.dm-check input { width: 17px; height: 17px; accent-color: #059669; }
.dm-check span { font-size: 0.84rem; font-weight: 700; color: #334155; }
.dm-btn { border: none; border-radius: 9px; padding: 9px 16px; font-size: 0.84rem; font-weight: 700; cursor: pointer; display: inline-flex; align-items: center; gap: 7px; font-family: inherit; }
.dm-btn-primary { background: #059669; color: #fff; }
.dm-btn-danger { background: #dc2626; color: #fff; }
.dm-btn-ghost { background: #f1f5f9; color: #334155; border: 1px solid #e2e8f0; }
.dm-btn-warn { background: #b45309; color: #fff; }
.dm-btn-sm { padding: 6px 11px; font-size: 0.76rem; }
.dm-table { width: 100%; border-collapse: collapse; font-size: 0.84rem; }
.dm-table th { text-align: left; padding: 10px; background: #f8fafc; color: #475569; font-size: 0.74rem; text-transform: uppercase; letter-spacing: .04em; border-bottom: 1px solid #e2e8f0; }
.dm-table td { padding: 10px; border-bottom: 1px solid #f1f5f9; color: #334155; vertical-align: top; }
.dm-table tr:hover td { background: #fafbfc; }
.dm-title { font-weight: 800; color: #0f172a; }
.dm-ar-prev { font-family: 'Amiri', 'Scheherazade New', serif; font-size: 1.05rem; direction: rtl; text-align: right; color: #047857; line-height: 1.9; unicode-bidi: isolate; }
.dm-bn-prev { color: #475569; font-size: 0.82rem; max-width: 380px; }
.dm-ref { color: #94a3b8; font-size: 0.76rem; }
.dm-badge { display: inline-block; border-radius: 999px; padding: 2px 9px; font-size: 0.7rem; font-weight: 700; }
.dm-badge-green { background: #dcfce7; color: #15803d; }
.dm-badge-gray { background: #f1f5f9; color: #64748b; }
.dm-alert { border-radius: 10px; padding: 11px 14px; font-size: 0.85rem; font-weight: 600; margin-bottom: 16px; }
.dm-alert-ok { background: #dcfce7; border: 1px solid #bbf7d0; color: #15803d; }
.dm-alert-err { background: #fee2e2; border: 1px solid #fecaca; color: #b91c1c; }
.dm-actions { display: flex; gap: 6px; flex-wrap: wrap; }
.dm-modal { display: none; position: fixed; inset: 0; background: rgba(15,23,42,.55); z-index: 9999; align-items: center; justify-content: center; padding: 20px; }
.dm-modal.open { display: flex; }
.dm-modal-box { background: #fff; border-radius: 16px; width: 100%; max-width: 640px; max-height: 90vh; overflow-y: auto; padding: 22px; box-shadow: 0 24px 60px rgba(15,23,42,.28); }
.dm-modal-box h3 { margin: 0 0 16px; font-size: 1.02rem; font-weight: 800; color: #0f172a; display: flex; justify-content: space-between; align-items: center; }
.dm-x { background: #f1f5f9; border: none; width: 30px; height: 30px; border-radius: 50%; cursor: pointer; color: #475569; font-weight: 800; }
.dm-empty { text-align: center; color: #94a3b8; padding: 26px; font-size: 0.9rem; }
@media (max-width: 720px) {
    .dm-table thead { display: none; }
    .dm-table tr { display: block; border: 1px solid #e2e8f0; border-radius: 12px; margin-bottom: 12px; padding: 6px; }
    .dm-table td { display: block; border: none; padding: 7px 8px; }
}
</style>

<div class="page-header" style="display:flex;flex-wrap:wrap;gap:12px;align-items:center;justify-content:space-between;margin-bottom:18px;">
    <div>
        <h2 style="margin:0;font-size:1.35rem;font-weight:800;color:#0f172a;"><i class="fas fa-hands-praying" style="color:#059669;"></i> Dua Management</h2>
        <p style="margin:4px 0 0;font-size:0.84rem;color:#64748b;font-weight:600;">Control the preset duas shown on the “Dua Collection” page in the user panel.</p>
    </div>
    <a href="<?= URLROOT ?>/user/duas" target="_blank" class="dm-btn dm-btn-ghost"><i class="fas fa-eye"></i> View in User Panel</a>
</div>

<?php if ($flashOk !== ''): ?><div class="dm-alert dm-alert-ok"><i class="fas fa-check-circle"></i> <?= htmlspecialchars($flashOk) ?></div><?php endif; ?>
<?php if ($flashErr !== ''): ?><div class="dm-alert dm-alert-err"><i class="fas fa-triangle-exclamation"></i> <?= htmlspecialchars($flashErr) ?></div><?php endif; ?>

<div class="dm-stats">
    <div class="dm-stat">
        <div class="dm-stat-ico" style="background:#ecfdf5;color:#059669;"><i class="fas fa-book-open"></i></div>
        <div><h4><?= $total ?></h4><p>Total Duas</p></div>
    </div>
    <div class="dm-stat">
        <div class="dm-stat-ico" style="background:#eff6ff;color:#2563eb;"><i class="fas fa-circle-check"></i></div>
        <div><h4><?= $active ?></h4><p>Active (visible in panel)</p></div>
    </div>
    <div class="dm-stat">
        <div class="dm-stat-ico" style="background:#fef3c7;color:#b45309;"><i class="fas fa-eye-slash"></i></div>
        <div><h4><?= max(0, $total - $active) ?></h4><p>Inactive</p></div>
    </div>
</div>

<div class="dm-card">
    <h3><i class="fas fa-plus-circle" style="color:#059669;"></i> Add New Dua</h3>
    <form method="post" action="<?= URLROOT ?>/admin/duas">
        <?= csrf_field() ?>
        <input type="hidden" name="action" value="save">
        <div class="dm-grid2">
            <div>
                <div class="dm-field">
                    <label>Title <span style="color:#dc2626;">*</span></label>
                    <input type="text" name="title" required maxlength="180" placeholder="e.g. Before sleeping">
                </div>
                <div class="dm-field">
                    <label>Arabic Text</label>
                    <textarea name="arabic" class="ar" dir="rtl" lang="ar" placeholder="بِسْمِ اللَّهِ"></textarea>
                </div>
                <div class="dm-field">
                    <label>Reference</label>
                    <input type="text" name="reference" maxlength="180" placeholder="Sahih al-Bukhari 6324">
                </div>
            </div>
            <div>
                <div class="dm-field">
                    <label>Bangla Meaning</label>
                    <textarea name="bangla" placeholder="O Allah! ..."></textarea>
                </div>
                <div class="dm-field">
                    <label>Note (optional)</label>
                    <textarea name="note" placeholder="Additional info"></textarea>
                </div>
                <div class="dm-field">
                    <label>Sort Order</label>
                    <input type="number" name="sort_order" value="<?= $total ?>" min="0" max="9999">
                </div>
            </div>
        </div>
        <div class="dm-check" style="margin-bottom:14px;">
            <input type="checkbox" name="is_active" id="dmNewActive" value="1" checked>
            <label for="dmNewActive" style="margin:0;"><span>Show in user panel (active)</span></label>
        </div>
        <button type="submit" class="dm-btn dm-btn-primary"><i class="fas fa-floppy-disk"></i> Add Dua</button>
    </form>
</div>

<div class="dm-card">
    <h3><i class="fas fa-list-ul" style="color:#059669;"></i> Dua List</h3>
    <?php if (empty($rows)): ?>
        <div class="dm-empty">No duas have been added yet.</div>
    <?php else: ?>
    <div style="overflow-x:auto;">
        <table class="dm-table">
            <thead>
                <tr>
                    <th style="width:56px;">Order</th>
                    <th>Dua</th>
                    <th style="width:150px;">Bangla Meaning</th>
                    <th style="width:130px;">Reference</th>
                    <th style="width:90px;">Used By</th>
                    <th style="width:90px;">Status</th>
                    <th style="width:170px;">Actions</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($rows as $r):
                $rid   = (int)$r['id'];
                $act   = (int)$r['is_active'] === 1;
                $used  = (int)($usage[(string)$r['title']] ?? 0);
            ?>
                <tr>
                    <td><?= (int)$r['sort_order'] ?></td>
                    <td>
                        <div class="dm-title"><?= htmlspecialchars((string)$r['title']) ?></div>
                        <div class="dm-ar-prev" dir="rtl" lang="ar"><?= htmlspecialchars((string)$r['arabic']) ?></div>
                    </td>
                    <td><div class="dm-bn-prev"><?= htmlspecialchars(mb_substr((string)$r['bangla'], 0, 90)) ?><?= mb_strlen((string)$r['bangla']) > 90 ? '…' : '' ?></div></td>
                    <td><span class="dm-ref"><?= htmlspecialchars((string)$r['reference']) ?></span></td>
                    <td><?= $used ?> users</td>
                    <td>
                        <?php if ($act): ?>
                            <span class="dm-badge dm-badge-green">Active</span>
                        <?php else: ?>
                            <span class="dm-badge dm-badge-gray">Inactive</span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <div class="dm-actions">
                            <button type="button" class="dm-btn dm-btn-ghost dm-btn-sm"
                                data-dua='<?= htmlspecialchars(json_encode([
                                    'id' => $rid,
                                    'title' => (string)$r['title'],
                                    'arabic' => (string)$r['arabic'],
                                    'bangla' => (string)$r['bangla'],
                                    'reference' => (string)$r['reference'],
                                    'note' => (string)($r['note'] ?? ''),
                                    'sort_order' => (int)$r['sort_order'],
                                    'is_active' => $act ? 1 : 0,
                                ], JSON_UNESCAPED_UNICODE), ENT_QUOTES) ?>">
                                <i class="fas fa-pen"></i> Edit
                            </button>
                            <form method="post" action="<?= URLROOT ?>/admin/duas" style="display:inline;">
                                <?= csrf_field() ?>
                                <input type="hidden" name="action" value="toggle">
                                <input type="hidden" name="id" value="<?= $rid ?>">
                                <button type="submit" class="dm-btn <?= $act ? 'dm-btn-warn' : 'dm-btn-primary' ?> dm-btn-sm">
                                    <i class="fas <?= $act ? 'fa-eye-slash' : 'fa-eye' ?>"></i> <?= $act ? 'Hide' : 'Show' ?>
                                </button>
                            </form>
                            <form method="post" action="<?= URLROOT ?>/admin/duas" style="display:inline;" onsubmit="return confirm('Permanently delete this dua?');">
                                <?= csrf_field() ?>
                                <input type="hidden" name="action" value="delete">
                                <input type="hidden" name="id" value="<?= $rid ?>">
                                <button type="submit" class="dm-btn dm-btn-danger dm-btn-sm"><i class="fas fa-trash"></i></button>
                            </form>
                        </div>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <?php endif; ?>
</div>

<div class="dm-modal" id="dmEditModal">
    <div class="dm-modal-box">
        <h3>
            <span><i class="fas fa-pen-to-square" style="color:#059669;"></i> Edit Dua</span>
            <button type="button" class="dm-x" onclick="document.getElementById('dmEditModal').classList.remove('open')">&times;</button>
        </h3>
        <form method="post" action="<?= URLROOT ?>/admin/duas" id="dmEditForm">
            <?= csrf_field() ?>
            <input type="hidden" name="action" value="save">
            <input type="hidden" name="id" id="dmId" value="0">
            <div class="dm-grid2">
                <div>
                    <div class="dm-field">
                        <label>Title <span style="color:#dc2626;">*</span></label>
                        <input type="text" name="title" id="dmTitle" required maxlength="180">
                    </div>
                    <div class="dm-field">
                        <label>Arabic Text</label>
                        <textarea name="arabic" id="dmArabic" class="ar" dir="rtl" lang="ar"></textarea>
                    </div>
                    <div class="dm-field">
                        <label>Reference</label>
                        <input type="text" name="reference" id="dmReference" maxlength="180">
                    </div>
                </div>
                <div>
                    <div class="dm-field">
                        <label>Bangla Meaning</label>
                        <textarea name="bangla" id="dmBangla"></textarea>
                    </div>
                    <div class="dm-field">
                        <label>Note (optional)</label>
                        <textarea name="note" id="dmNote"></textarea>
                    </div>
                    <div class="dm-field">
                        <label>Sort Order</label>
                        <input type="number" name="sort_order" id="dmOrder" min="0" max="9999">
                    </div>
                </div>
            </div>
            <div class="dm-check" style="margin-bottom:14px;">
                <input type="checkbox" name="is_active" id="dmActive" value="1">
                <label for="dmActive" style="margin:0;"><span>Show in user panel (active)</span></label>
            </div>
            <div style="display:flex;gap:10px;">
                <button type="submit" class="dm-btn dm-btn-primary"><i class="fas fa-floppy-disk"></i> Save Changes</button>
                <button type="button" class="dm-btn dm-btn-ghost" onclick="document.getElementById('dmEditModal').classList.remove('open')">Cancel</button>
            </div>
        </form>
    </div>
</div>

<script>
(function () {
    var modal = document.getElementById('dmEditModal');
    document.querySelectorAll('[data-dua]').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var d = {};
            try { d = JSON.parse(btn.getAttribute('data-dua')) || {}; } catch (e) { return; }
            document.getElementById('dmId').value        = d.id || 0;
            document.getElementById('dmTitle').value     = d.title || '';
            document.getElementById('dmArabic').value    = d.arabic || '';
            document.getElementById('dmBangla').value    = d.bangla || '';
            document.getElementById('dmReference').value = d.reference || '';
            document.getElementById('dmNote').value      = d.note || '';
            document.getElementById('dmOrder').value     = (d.sort_order || 0);
            document.getElementById('dmActive').checked  = !!d.is_active;
            modal.classList.add('open');
        });
    });
    if (modal) {
        modal.addEventListener('click', function (e) {
            if (e.target === modal) { modal.classList.remove('open'); }
        });
    }
})();
</script>

<?php require APPROOT . '/Views/admin/footer.php'; ?>
