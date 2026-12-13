<?php require APPROOT . '/Views/admin/header.php'; ?>

<?php
$cSettings    = $c_settings ?? ['enabled' => true, 'read_enabled' => true, 'banned_words' => [], 'block_mode' => 'block', 'retention_days' => 30];
$rows         = $c_rows ?? [];
$reports      = $c_reports ?? [];
$allReports   = $c_all_reports ?? [];
$pending      = (int)($c_pending ?? 0);
$total        = (int)($c_total ?? 0);
$msgCount     = (int)($c_count ?? 0);
$hiddenCount  = (int)($c_hidden ?? 0);
$page         = (int)($c_page ?? 1);
$perPage      = (int)($c_per_page ?? 30);
$search       = (string)($c_search ?? '');
$totalPages   = max(1, (int)ceil($total / max(1, $perPage)));
$flashSuccess = (string)($flash_success ?? '');
$flashError   = (string)($flash_error ?? '');
$purged       = (int)($c_purged ?? 0);
$bannedWords  = implode("\n", (array)($cSettings['banned_words'] ?? []));

?>

<style>
.ac-stats { display: grid; grid-template-columns: repeat(auto-fit, minmax(190px, 1fr)); gap: 14px; margin-bottom: 20px; }
.ac-stat { background: #fff; border: 1px solid #e2e8f0; border-radius: 14px; padding: 16px 18px; display: flex; align-items: center; gap: 14px; }
.ac-stat-ico { width: 44px; height: 44px; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 1.15rem; flex-shrink: 0; }
.ac-stat h4 { margin: 0; font-size: 1.45rem; font-weight: 800; color: #1e293b; line-height: 1.1; }
.ac-stat p { margin: 2px 0 0; font-size: 0.78rem; color: #64748b; font-weight: 600; }
.ac-card { background: #fff; border: 1px solid #e2e8f0; border-radius: 14px; padding: 20px; margin-bottom: 20px; }
.ac-card h3 { margin: 0 0 16px; font-size: 1rem; font-weight: 800; color: #1e293b; display: flex; align-items: center; gap: 8px; }
.ac-grid2 { display: grid; grid-template-columns: repeat(auto-fit, minmax(260px, 1fr)); gap: 16px; }
.ac-field { margin-bottom: 14px; }
.ac-field label { display: block; font-size: 0.8rem; font-weight: 700; color: #475569; margin-bottom: 6px; }
.ac-field input[type=text], .ac-field input[type=number], .ac-field select, .ac-field textarea {
    width: 100%; border: 1px solid #cbd5e1; border-radius: 9px; padding: 9px 11px; font-size: 0.86rem; font-family: inherit; color: #0f172a; background: #fff;
}
.ac-field textarea { resize: vertical; min-height: 120px; font-family: ui-monospace, monospace; }
.ac-toggle { display: flex; align-items: center; gap: 10px; padding: 11px 13px; border: 1px solid #e2e8f0; border-radius: 10px; background: #f8fafc; margin-bottom: 10px; }
.ac-toggle input { width: 18px; height: 18px; accent-color: #0891b2; }
.ac-toggle span { font-size: 0.85rem; font-weight: 700; color: #334155; }
.ac-btn { border: none; border-radius: 9px; padding: 9px 16px; font-size: 0.84rem; font-weight: 700; cursor: pointer; display: inline-flex; align-items: center; gap: 7px; font-family: inherit; }
.ac-btn-primary { background: #0891b2; color: #fff; }
.ac-btn-danger { background: #dc2626; color: #fff; }
.ac-btn-ghost { background: #f1f5f9; color: #334155; border: 1px solid #e2e8f0; }
.ac-btn-warn { background: #b45309; color: #fff; }
.ac-btn-sm { padding: 6px 11px; font-size: 0.76rem; }
.ac-table { width: 100%; border-collapse: collapse; font-size: 0.84rem; }
.ac-table th { text-align: left; padding: 10px; background: #f8fafc; color: #475569; font-size: 0.74rem; text-transform: uppercase; letter-spacing: .04em; border-bottom: 1px solid #e2e8f0; }
.ac-table td { padding: 10px; border-bottom: 1px solid #f1f5f9; color: #334155; vertical-align: top; }
.ac-table tr:hover td { background: #fafbfc; }
.ac-msg { max-width: 420px; word-break: break-word; }
.ac-badge { display: inline-block; border-radius: 999px; padding: 2px 9px; font-size: 0.7rem; font-weight: 700; }
.ac-badge-red { background: #fee2e2; color: #b91c1c; }
.ac-badge-green { background: #dcfce7; color: #15803d; }
.ac-badge-gray { background: #f1f5f9; color: #64748b; }
.ac-badge-amber { background: #fef3c7; color: #b45309; }
.ac-alert { border-radius: 10px; padding: 11px 14px; font-size: 0.85rem; font-weight: 600; margin-bottom: 16px; }
.ac-alert-ok { background: #dcfce7; border: 1px solid #bbf7d0; color: #15803d; }
.ac-alert-err { background: #fee2e2; border: 1px solid #fecaca; color: #b91c1c; }
.ac-toolbar { display: flex; gap: 10px; flex-wrap: wrap; align-items: center; justify-content: space-between; margin-bottom: 14px; }
.ac-toolbar form { display: flex; gap: 8px; align-items: center; }
.ac-pager { display: flex; gap: 6px; margin-top: 14px; flex-wrap: wrap; }
.ac-pager a { border: 1px solid #e2e8f0; background: #fff; color: #475569; border-radius: 8px; padding: 6px 11px; font-size: 0.8rem; font-weight: 700; text-decoration: none; }
.ac-pager a.active { background: #0891b2; border-color: #0891b2; color: #fff; }
.ac-empty { text-align: center; color: #94a3b8; font-size: 0.85rem; padding: 26px 10px; }
.ac-rep-msg { background: #f8fafc; border: 1px solid #eef2f7; border-radius: 8px; padding: 8px 10px; font-size: 0.8rem; color: #475569; max-width: 380px; word-break: break-word; }
.ac-actions { display: flex; gap: 6px; flex-wrap: wrap; }
</style>

<div style="padding: 0 0 10px;">
    <h1 style="margin: 0 0 6px; font-size: 1.5rem; font-weight: 800; color: #1e293b;">
        <i class="fas fa-comments" style="color: #0891b2;"></i> Community Messages
    </h1>
    <p style="margin: 0; font-size: 0.86rem; color: #64748b;">ইউজারদের গ্রুপ মেসেজিং সম্পূর্ণ নিয়ন্ত্রণ করুন — চালু/বন্ধ, নিষিদ্ধ শব্দ, রিপোর্ট ও ব্যান।</p>
</div>

<?php if ($flashSuccess !== ''): ?>
    <div class="ac-alert ac-alert-ok"><i class="fas fa-check-circle"></i> <?= htmlspecialchars($flashSuccess) ?></div>
<?php endif; ?>
<?php if ($flashError !== ''): ?>
    <div class="ac-alert ac-alert-err"><i class="fas fa-triangle-exclamation"></i> <?= htmlspecialchars($flashError) ?></div>
<?php endif; ?>
<?php if ($purged > 0): ?>
    <div class="ac-alert ac-alert-ok"><i class="fas fa-broom"></i> <?= (int)$purged ?> টি পুরোনো মেসেজ স্বয়ংক্রিয়ভাবে মুছে ফেলা হয়েছে।</div>
<?php endif; ?>

<div class="ac-stats">
    <div class="ac-stat">
        <div class="ac-stat-ico" style="background:#e0f2fe;color:#0369a1;"><i class="fas fa-comment-dots"></i></div>
        <div><h4><?= number_format($msgCount) ?></h4><p>দৃশ্যমান মেসেজ</p></div>
    </div>
    <div class="ac-stat">
        <div class="ac-stat-ico" style="background:#fef3c7;color:#b45309;"><i class="fas fa-eye-slash"></i></div>
        <div><h4><?= number_format($hiddenCount) ?></h4><p>মডারেশনে আটকানো</p></div>
    </div>
    <div class="ac-stat">
        <div class="ac-stat-ico" style="background:#fee2e2;color:#b91c1c;"><i class="fas fa-flag"></i></div>
        <div><h4><?= number_format($pending) ?></h4><p>অপেক্ষমাণ রিপোর্ট</p></div>
    </div>
    <div class="ac-stat">
        <div class="ac-stat-ico" style="background:#dcfce7;color:#15803d;"><i class="fas fa-toggle-on"></i></div>
        <div><h4 style="font-size:1.1rem;"><?= $cSettings['enabled'] ? 'চালু' : 'বন্ধ' ?></h4><p>মেসেজ পাঠানো</p></div>
    </div>
</div>

<!-- Settings -->
<div class="ac-card">
    <h3><i class="fas fa-sliders"></i> কন্ট্রোল সেটিংস</h3>
    <form method="POST" action="<?= URLROOT ?>/admin/community">
        <?= csrf_field() ?>
        <input type="hidden" name="action" value="save_settings">
        <div class="ac-grid2">
            <div>
                <label class="ac-toggle">
                    <input type="checkbox" name="community_enabled" value="1" <?= $cSettings['enabled'] ? 'checked' : '' ?>>
                    <span>ইউজাররা নতুন মেসেজ পাঠাতে পারবে</span>
                </label>
                <label class="ac-toggle">
                    <input type="checkbox" name="community_read_enabled" value="1" <?= $cSettings['read_enabled'] ? 'checked' : '' ?>>
                    <span>ইউজাররা কমিউনিটি দেখতে/পড়তে পারবে</span>
                </label>
                <div class="ac-field">
                    <label>নিষিদ্ধ শব্দ পেলে কী হবে</label>
                    <select name="community_block_mode">
                        <option value="block" <?= $cSettings['block_mode'] === 'block' ? 'selected' : '' ?>>মেসেজ পাঠানো হবে না (ব্লক)</option>
                        <option value="auto_delete" <?= $cSettings['block_mode'] === 'auto_delete' ? 'selected' : '' ?>>সংরক্ষণ হবে কিন্তু সাথে সাথে ডিলিট</option>
                    </select>
                </div>
                <div class="ac-field">
                    <label>কত দিন পর পুরোনো মেসেজ ডেটাবেস থেকে মুছে যাবে</label>
                    <input type="number" name="community_retention_days" min="1" max="3650" value="<?= (int)$cSettings['retention_days'] ?>">
                    <small style="color:#94a3b8;font-size:0.75rem;">ডিফল্ট ৩০ দিন — পেজ খোলা হলে স্বয়ংক্রিয়ভাবে পরিষ্কার হয়।</small>
                </div>
            </div>
            <div>
                <div class="ac-field">
                    <label>নিষিদ্ধ শব্দ / বাক্যাংশ (প্রতি লাইনে একটি)</label>
                    <textarea name="community_banned_words" placeholder="খারাপ শব্দ&#10;আরেকটি শব্দ"><?= htmlspecialchars($bannedWords) ?></textarea>
                    <small style="color:#94a3b8;font-size:0.75rem;">কমা বা নতুন লাইন দিয়ে আলাদা করুন। মেসেজে এই শব্দ পেলে উপরের নিয়ম প্রয়োগ হবে।</small>
                </div>
            </div>
        </div>
        <button type="submit" class="ac-btn ac-btn-primary"><i class="fas fa-save"></i> সেটিংস সংরক্ষণ করুন</button>
    </form>
</div>

<!-- Reports -->
<div class="ac-card">
    <h3><i class="fas fa-flag"></i> ইউজার রিপোর্ট <span class="ac-badge <?= $pending > 0 ? 'ac-badge-red' : 'ac-badge-gray' ?>"><?= (int)$pending ?> অপেক্ষমাণ</span></h3>
    <?php if (empty($reports)): ?>
        <div class="ac-empty"><i class="fas fa-check-circle" style="display:block;font-size:1.4rem;margin-bottom:8px;opacity:.5;"></i>কোনো অপেক্ষমাণ রিপোর্ট নেই।</div>
    <?php else: ?>
        <div style="overflow-x:auto;">
        <table class="ac-table">
            <thead>
                <tr>
                    <th>রিপোর্টকারী</th>
                    <th>মেসেজ ও লেখক</th>
                    <th>কারণ</th>
                    <th>সময়</th>
                    <th>অ্যাকশন</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($reports as $r): ?>
                <tr>
                    <td><?= htmlspecialchars($r['reporter_name'] ?: ('#' . $r['reporter_id'])) ?></td>
                    <td>
                        <div class="ac-rep-msg"><?= htmlspecialchars(mb_substr((string)($r['message'] ?? '— (মুছে ফেলা হয়েছে)'), 0, 200)) ?></div>
                        <div style="margin-top:5px;font-size:0.76rem;color:#64748b;">
                            লেখক: <strong><?= htmlspecialchars($r['author_name'] ?? 'অজানা') ?></strong>
                            <?php if (!empty($r['author_id'])): ?>
                                <form method="POST" action="<?= URLROOT ?>/admin/community" style="display:inline;margin-left:6px;">
                                    <?= csrf_field() ?>
                                    <input type="hidden" name="action" value="ban_user">
                                    <input type="hidden" name="user_id" value="<?= (int)$r['author_id'] ?>">
                                    <button type="submit" class="ac-btn ac-btn-danger ac-btn-sm" onclick="return confirm('এই ব্যবহারকারীকে ব্যান করবেন? সে আর লগইন করতে পারবে না।');"><i class="fas fa-ban"></i> ব্যান</button>
                                </form>
                            <?php endif; ?>
                        </div>
                    </td>
                    <td><?= htmlspecialchars($r['reason'] ?: '—') ?></td>
                    <td style="white-space:nowrap;"><?= htmlspecialchars(date('d M Y, h:i A', strtotime((string)$r['created_at']))) ?></td>
                    <td>
                        <div class="ac-actions">
                            <?php if (!empty($r['message_id'])): ?>
                            <form method="POST" action="<?= URLROOT ?>/admin/community" style="margin:0;">
                                <?= csrf_field() ?>
                                <input type="hidden" name="action" value="delete_message">
                                <input type="hidden" name="id" value="<?= (int)$r['message_id'] ?>">
                                <button type="submit" class="ac-btn ac-btn-danger ac-btn-sm" onclick="return confirm('মেসেজটি মুছে ফেলবেন?');"><i class="fas fa-trash"></i> মেসেজ মুছুন</button>
                            </form>
                            <?php endif; ?>
                            <form method="POST" action="<?= URLROOT ?>/admin/community" style="margin:0;">
                                <?= csrf_field() ?>
                                <input type="hidden" name="action" value="resolve_report">
                                <input type="hidden" name="id" value="<?= (int)$r['id'] ?>">
                                <input type="hidden" name="status" value="resolved">
                                <button type="submit" class="ac-btn ac-btn-ghost ac-btn-sm"><i class="fas fa-check"></i> নিষ্পত্তি</button>
                            </form>
                            <form method="POST" action="<?= URLROOT ?>/admin/community" style="margin:0;">
                                <?= csrf_field() ?>
                                <input type="hidden" name="action" value="resolve_report">
                                <input type="hidden" name="id" value="<?= (int)$r['id'] ?>">
                                <input type="hidden" name="status" value="dismissed">
                                <button type="submit" class="ac-btn ac-btn-ghost ac-btn-sm"><i class="fas fa-xmark"></i> বাতিল</button>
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

<!-- Messages -->
<div class="ac-card">
    <h3><i class="fas fa-comments"></i> সব মেসেজ</h3>
    <div class="ac-toolbar">
        <form method="GET" action="<?= URLROOT ?>/admin/community">
            <input type="text" name="q" value="<?= htmlspecialchars($search) ?>" placeholder="মেসেজ বা নাম খুঁজুন..." style="border:1px solid #cbd5e1;border-radius:9px;padding:8px 11px;font-size:0.84rem;min-width:220px;">
            <button type="submit" class="ac-btn ac-btn-ghost"><i class="fas fa-search"></i> খুঁজুন</button>
            <?php if ($search !== ''): ?><a href="<?= URLROOT ?>/admin/community" class="ac-btn ac-btn-ghost"><i class="fas fa-xmark"></i> রিসেট</a><?php endif; ?>
        </form>
        <div class="ac-actions">
            <form method="POST" action="<?= URLROOT ?>/admin/community" style="margin:0;">
                <?= csrf_field() ?>
                <input type="hidden" name="action" value="run_purge">
                <button type="submit" class="ac-btn ac-btn-warn ac-btn-sm"><i class="fas fa-broom"></i> পুরোনো মেসেজ পরিষ্কার</button>
            </form>
            <form method="POST" action="<?= URLROOT ?>/admin/community" style="margin:0;">
                <?= csrf_field() ?>
                <input type="hidden" name="action" value="clear_all">
                <button type="submit" class="ac-btn ac-btn-danger ac-btn-sm" onclick="return confirm('সব কমিউনিটি মেসেজ স্থায়ীভাবে মুছে যাবে। নিশ্চিত?');"><i class="fas fa-trash-can"></i> সব মুছুন</button>
            </form>
        </div>
    </div>

    <?php if (empty($rows)): ?>
        <div class="ac-empty">কোনো মেসেজ পাওয়া যায়নি।</div>
    <?php else: ?>
        <form method="POST" action="<?= URLROOT ?>/admin/community" id="ac-bulk-form">
            <?= csrf_field() ?>
            <input type="hidden" name="action" value="bulk_delete">
            <div style="overflow-x:auto;">
            <table class="ac-table">
                <thead>
                    <tr>
                        <th style="width:34px;"><input type="checkbox" id="ac-check-all"></th>
                        <th>লেখক</th>
                        <th>মেসেজ</th>
                        <th>সময়</th>
                        <th>অবস্থা</th>
                        <th>অ্যাকশন</th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach ($rows as $m): ?>
                    <tr>
                        <td><input type="checkbox" name="ids[]" value="<?= (int)$m['id'] ?>" class="ac-row-check"></td>
                        <td style="white-space:nowrap;">
                            <?= htmlspecialchars($m['name'] ?: 'ব্যবহারকারী') ?>
                            <div style="font-size:0.72rem;color:#94a3b8;">#<?= (int)$m['user_id'] ?></div>
                        </td>
                        <td class="ac-msg"><?= nl2br(htmlspecialchars((string)$m['message'])) ?></td>
                        <td style="white-space:nowrap;font-size:0.78rem;"><?= htmlspecialchars(date('d M Y, h:i A', strtotime((string)$m['created_at']))) ?></td>
                        <td>
                            <?php if ((int)$m['is_deleted'] === 1): ?>
                                <span class="ac-badge ac-badge-red">মুছে ফেলা</span>
                                <?php if (!empty($m['deleted_by'])): ?><div style="font-size:0.7rem;color:#94a3b8;"><?= htmlspecialchars($m['deleted_by']) ?></div><?php endif; ?>
                            <?php else: ?>
                                <span class="ac-badge ac-badge-green">দৃশ্যমান</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php if ((int)$m['is_deleted'] === 0): ?>
                            <form method="POST" action="<?= URLROOT ?>/admin/community" style="margin:0;">
                                <?= csrf_field() ?>
                                <input type="hidden" name="action" value="delete_message">
                                <input type="hidden" name="id" value="<?= (int)$m['id'] ?>">
                                <button type="submit" class="ac-btn ac-btn-danger ac-btn-sm" onclick="return confirm('মেসেজটি মুছে ফেলবেন?');"><i class="fas fa-trash"></i></button>
                            </form>
                            <?php else: ?>
                                <span style="color:#cbd5e1;font-size:0.78rem;">—</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
            </div>
            <div style="margin-top:12px;">
                <button type="submit" class="ac-btn ac-btn-danger ac-btn-sm" onclick="return confirm('নির্বাচিত মেসেজগুলো মুছে ফেলবেন?');"><i class="fas fa-trash-can"></i> নির্বাচিত মুছুন</button>
            </div>
        </form>

        <?php if ($totalPages > 1): ?>
        <div class="ac-pager">
            <?php for ($p = 1; $p <= $totalPages; $p++): ?>
                <a href="<?= URLROOT ?>/admin/community?page=<?= $p ?><?= $search !== '' ? '&q=' . urlencode($search) : '' ?>" class="<?= $p === $page ? 'active' : '' ?>"><?= $p ?></a>
            <?php endfor; ?>
        </div>
        <?php endif; ?>
    <?php endif; ?>
</div>

<!-- Resolved reports -->
<?php if (!empty($allReports)): ?>
<div class="ac-card">
    <h3><i class="fas fa-clock-rotate-left"></i> রিপোর্টের ইতিহাস</h3>
    <div style="overflow-x:auto;">
    <table class="ac-table">
        <thead><tr><th>রিপোর্টকারী</th><th>মেসেজ</th><th>কারণ</th><th>অবস্থা</th><th>সময়</th></tr></thead>
        <tbody>
        <?php foreach ($allReports as $r): ?>
            <tr>
                <td><?= htmlspecialchars($r['reporter_name'] ?: ('#' . $r['reporter_id'])) ?></td>
                <td class="ac-msg"><?= htmlspecialchars(mb_substr((string)($r['message'] ?? '—'), 0, 140)) ?></td>
                <td><?= htmlspecialchars($r['reason'] ?: '—') ?></td>
                <td>
                    <?php if ($r['status'] === 'pending'): ?><span class="ac-badge ac-badge-amber">অপেক্ষমাণ</span>
                    <?php elseif ($r['status'] === 'resolved'): ?><span class="ac-badge ac-badge-green">নিষ্পত্তি</span>
                    <?php else: ?><span class="ac-badge ac-badge-gray">বাতিল</span><?php endif; ?>
                </td>
                <td style="white-space:nowrap;font-size:0.78rem;"><?= htmlspecialchars(date('d M Y, h:i A', strtotime((string)$r['created_at']))) ?></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
    </div>
</div>
<?php endif; ?>

<script>
(function () {
    var all = document.getElementById('ac-check-all');
    if (all) {
        all.addEventListener('change', function () {
            Array.prototype.forEach.call(document.querySelectorAll('.ac-row-check'), function (c) { c.checked = all.checked; });
        });
    }
})();
</script>

<?php require APPROOT . '/Views/admin/footer.php'; ?>
