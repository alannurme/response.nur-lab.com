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
?>

<div style="min-height: 85vh; background: radial-gradient(circle at 50% 15%, #064e3b 0%, #022c22 100%); padding: 30px 18px 60px; color: #e2e8f0; font-family: 'Hind Siliguri', sans-serif;">
    <div style="max-width: 1180px; margin: 0 auto;">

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

        <!-- Top Profile Header -->
        <div style="background: rgba(4, 47, 36, 0.9); border: 1px solid rgba(16, 185, 129, 0.35); border-radius: 16px; padding: 22px 24px; margin-bottom: 22px; display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 16px;">
            <div style="display: flex; align-items: center; gap: 16px;">
                <div style="width: 58px; height: 58px; border-radius: 14px; background: rgba(16, 185, 129, 0.22); border: 1.5px solid #10b981; color: #34d399; display: flex; align-items: center; justify-content: center; font-size: 1.6rem;">
                    <i class="fas fa-user"></i>
                </div>
                <div>
                    <h1 style="margin: 0; font-size: 1.45rem; font-weight: 800; color: #ffffff;"><?= htmlspecialchars($u['name'] ?? 'ব্যবহারকারী') ?></h1>
                    <div style="font-size: 0.88rem; color: #a7f3d0; margin-top: 3px;">
                        <i class="fas fa-phone-alt"></i> <?= htmlspecialchars($u['phone'] ?? '-') ?>
                        <?php if (!empty($u['email'])): ?> &nbsp;•&nbsp; <i class="fas fa-envelope"></i> <?= htmlspecialchars($u['email']) ?><?php endif; ?>
                    </div>
                </div>
            </div>
            <div style="display: flex; gap: 10px; flex-wrap: wrap;">
                <a href="<?= URLROOT ?>/quran" style="background: #10b981; color: #fff; padding: 8px 16px; border-radius: 10px; font-weight: 700; text-decoration: none; font-size: 0.88rem;"><i class="fas fa-quran"></i> কুরআন পড়ুন</a>
                <a href="<?= URLROOT ?>/hadith/ben-bukhari/1" style="background: rgba(59,130,246,0.22); border: 1px solid #60a5fa; color: #bfdbfe; padding: 8px 16px; border-radius: 10px; font-weight: 700; text-decoration: none; font-size: 0.88rem;"><i class="fas fa-book"></i> হাদিস পড়ুন</a>
                <?php if (!$isPreview): ?>
                <a href="<?= URLROOT ?>/user/logout" style="background: rgba(239,68,68,0.2); border: 1px solid #ef4444; color: #fecaca; padding: 8px 16px; border-radius: 10px; font-weight: 700; text-decoration: none; font-size: 0.88rem;"><i class="fas fa-sign-out-alt"></i> লগআউট</a>
                <?php endif; ?>
            </div>
        </div>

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

        <!-- Stats Cards -->
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(190px, 1fr)); gap: 14px; margin-bottom: 24px;">
            <div style="background: rgba(4,47,36,0.85); border: 1px solid rgba(16,185,129,0.3); border-radius: 14px; padding: 16px;">
                <div style="font-size: 0.82rem; color: #a7f3d0; font-weight: 700;">কুরআন বুকমার্ক</div>
                <div style="font-size: 1.7rem; font-weight: 800; color: #fef08a; margin-top: 4px;"><?= count($qBookmarks) ?>টি</div>
            </div>
            <div style="background: rgba(4,47,36,0.85); border: 1px solid rgba(16,185,129,0.3); border-radius: 14px; padding: 16px;">
                <div style="font-size: 0.82rem; color: #a7f3d0; font-weight: 700;">ব্যক্তিগত আয়াত নোট</div>
                <div style="font-size: 1.7rem; font-weight: 800; color: #6ee7b7; margin-top: 4px;"><?= count($qNotes) ?>টি</div>
            </div>
            <div style="background: rgba(4,47,36,0.85); border: 1px solid rgba(16,185,129,0.3); border-radius: 14px; padding: 16px;">
                <div style="font-size: 0.82rem; color: #a7f3d0; font-weight: 700;">হিফয (মুখস্থ আয়াত)</div>
                <div style="font-size: 1.7rem; font-weight: 800; color: #34d399; margin-top: 4px;"><?= count($qHifz) ?>টি</div>
            </div>
            <div style="background: rgba(4,47,36,0.85); border: 1px solid rgba(16,185,129,0.3); border-radius: 14px; padding: 16px;">
                <div style="font-size: 0.82rem; color: #a7f3d0; font-weight: 700;">হাদিস বুকমার্ক</div>
                <div style="font-size: 1.7rem; font-weight: 800; color: #93c5fd; margin-top: 4px;"><?= count($hBookmarks) ?>টি</div>
            </div>
            <div style="background: rgba(4,47,36,0.85); border: 1px solid rgba(16,185,129,0.3); border-radius: 14px; padding: 16px;">
                <div style="font-size: 0.82rem; color: #a7f3d0; font-weight: 700;">প্রশ্নোত্তর বুকমার্ক</div>
                <div style="font-size: 1.7rem; font-weight: 800; color: #f9a8d4; margin-top: 4px;"><?= $qaCount ?>টি</div>
            </div>
        </div>

        <?php if ($qLastRead): ?>
        <div style="background: rgba(245,158,11,0.14); border: 1px solid rgba(245,158,11,0.4); border-radius: 14px; padding: 14px 20px; margin-bottom: 22px; display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 10px;">
            <div style="font-weight: 700; color: #fef08a;"><i class="fas fa-history"></i> সর্বশেষ পঠিত: <?= htmlspecialchars($qLastRead['surahName'] ?: ('সূরা ' . $qLastRead['surah'])) ?> — আয়াত <?= (int)$qLastRead['ayah'] ?></div>
            <a href="<?= URLROOT ?>/quran/<?= (int)$qLastRead['surah'] ?>/<?= (int)$qLastRead['ayah'] ?>" style="background: #f59e0b; color: #022c22; padding: 7px 16px; border-radius: 20px; font-weight: 800; text-decoration: none; font-size: 0.86rem;">পড়া চালিয়ে যান</a>
        </div>
        <?php endif; ?>

        <!-- Sections Grid -->
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(340px, 1fr)); gap: 20px;">

            <!-- Quran Bookmarks & Notes -->
            <div style="background: rgba(4,47,36,0.88); border: 1px solid rgba(16,185,129,0.3); border-radius: 16px; padding: 20px;">
                <h3 style="margin: 0 0 14px; font-size: 1.12rem; font-weight: 800; color: #fef08a;"><i class="fas fa-star"></i> কুরআন বুকমার্ক ও নোট</h3>
                <?php if (empty($qBookmarks) && empty($qNotes)): ?>
                    <p style="color: #94a3b8; font-size: 0.9rem;">এখনো কোনো কুরআন আয়াত বুকমার্ক বা নোট করা হয়নি।</p>
                <?php else: ?>
                    <?php
                    $allKeys = array_unique(array_merge(array_keys($qBookmarks), array_keys($qNotes)));
                    foreach ($allKeys as $k):
                        list($s, $a) = array_map('intval', explode(':', $k));
                        $bm = $qBookmarks[$k] ?? null;
                        $nt = $qNotes[$k] ?? '';
                    ?>
                    <div style="background: rgba(2,44,34,0.85); border: 1px solid rgba(16,185,129,0.25); border-radius: 10px; padding: 12px; margin-bottom: 10px;">
                        <div style="display: flex; justify-content: space-between; align-items: center; gap: 8px;">
                            <a href="<?= URLROOT ?>/quran/<?= $s ?>/<?= $a ?>" style="color: #6ee7b7; font-weight: 800; text-decoration: none;">
                                <?= htmlspecialchars($bm['surahName'] ?? ('সূরা ' . $s)) ?> (<?= $s ?>:<?= $a ?>)
                            </a>
                            <?php if (!$isPreview && $bm): ?>
                            <form method="POST" style="margin:0;">
                                <?= csrf_field() ?>
                                <input type="hidden" name="action" value="delete_quran_bm">
                                <input type="hidden" name="surah_num" value="<?= $s ?>">
                                <input type="hidden" name="ayah_num" value="<?= $a ?>">
                                <button type="submit" style="background: rgba(239,68,68,0.2); border: 1px solid #ef4444; color: #fca5a5; border-radius: 6px; padding: 3px 8px; cursor: pointer; font-size: 0.75rem;">মুছুন</button>
                            </form>
                            <?php endif; ?>
                        </div>
                        <?php if ($nt !== ''): ?>
                        <div style="margin-top: 6px; font-size: 0.85rem; color: #e2e8f0; background: rgba(16,185,129,0.1); padding: 7px 10px; border-radius: 8px;">
                            <strong>নোট:</strong> <?= htmlspecialchars($nt) ?>
                        </div>
                        <?php endif; ?>
                    </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>

            <!-- Hadith Bookmarks -->
            <div style="background: rgba(4,47,36,0.88); border: 1px solid rgba(16,185,129,0.3); border-radius: 16px; padding: 20px;">
                <h3 style="margin: 0 0 14px; font-size: 1.12rem; font-weight: 800; color: #93c5fd;"><i class="fas fa-bookmark"></i> সেভকৃত হাদিস</h3>
                <?php if (empty($hBookmarks)): ?>
                    <p style="color: #94a3b8; font-size: 0.9rem;">এখনো কোনো হাদিস বুকমার্ক করা হয়নি।</p>
                <?php else: ?>
                    <?php foreach ($hBookmarks as $hb): ?>
                    <div style="background: rgba(2,44,34,0.85); border: 1px solid rgba(59,130,246,0.28); border-radius: 10px; padding: 12px; margin-bottom: 10px;">
                        <div style="display: flex; justify-content: space-between; align-items: center; gap: 8px;">
                            <a href="<?= URLROOT ?>/hadith/<?= urlencode($hb['book_key']) ?>/1" style="color: #93c5fd; font-weight: 800; text-decoration: none;">
                                <?= htmlspecialchars($hb['book_name'] ?: $hb['book_key']) ?> — হাদিস #<?= htmlspecialchars($hb['hadith_num']) ?>
                            </a>
                            <?php if (!$isPreview): ?>
                            <form method="POST" style="margin:0;">
                                <?= csrf_field() ?>
                                <input type="hidden" name="action" value="delete_hadith_bm">
                                <input type="hidden" name="id" value="<?= (int)$hb['id'] ?>">
                                <button type="submit" style="background: rgba(239,68,68,0.2); border: 1px solid #ef4444; color: #fca5a5; border-radius: 6px; padding: 3px 8px; cursor: pointer; font-size: 0.75rem;">মুছুন</button>
                            </form>
                            <?php endif; ?>
                        </div>
                        <?php if (!empty($hb['hadith_text'])): ?>
                        <div style="margin-top: 6px; font-size: 0.84rem; color: #cbd5e1; line-height: 1.5;"><?= htmlspecialchars(mb_substr($hb['hadith_text'], 0, 180)) ?>...</div>
                        <?php endif; ?>
                    </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>

            <!-- Hifz Progress & Profile -->
            <div style="background: rgba(4,47,36,0.88); border: 1px solid rgba(16,185,129,0.3); border-radius: 16px; padding: 20px;">
                <h3 style="margin: 0 0 14px; font-size: 1.12rem; font-weight: 800; color: #6ee7b7;"><i class="fas fa-brain"></i> হিফয (মুখস্থ) তালিকা</h3>
                <?php if (empty($qHifz)): ?>
                    <p style="color: #94a3b8; font-size: 0.9rem;">এখনো কোনো আয়াত মুখস্থ হিসেবে চিহ্নিত করা হয়নি।</p>
                <?php else: ?>
                    <div style="display: flex; flex-wrap: wrap; gap: 8px; margin-bottom: 18px;">
                        <?php foreach (array_keys($qHifz) as $hk): list($s, $a) = array_map('intval', explode(':', $hk)); ?>
                            <a href="<?= URLROOT ?>/quran/<?= $s ?>/<?= $a ?>" style="background: rgba(16,185,129,0.22); border: 1px solid #10b981; color: #a7f3d0; padding: 5px 11px; border-radius: 16px; font-size: 0.82rem; font-weight: 700; text-decoration: none;">
                                সূরা <?= $s ?>:<?= $a ?>
                            </a>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>

                <?php if (!$isPreview && !empty($u['id'])): ?>
                <hr style="border-color: rgba(16,185,129,0.2); margin: 18px 0;">
                <h4 style="margin: 0 0 12px; font-size: 1rem; font-weight: 800; color: #ffffff;"><i class="fas fa-user-edit"></i> প্রোফাইল আপডেট</h4>
                <form method="POST">
                    <?= csrf_field() ?>
                    <input type="hidden" name="action" value="update_profile">
                    <div style="margin-bottom: 10px;">
                        <label style="font-size: 0.82rem; color: #a7f3d0; display: block; margin-bottom: 4px;">নাম</label>
                        <input type="text" name="name" value="<?= htmlspecialchars($u['name'] ?? '') ?>" required style="width: 100%; padding: 8px 12px; border-radius: 8px; border: 1px solid rgba(16,185,129,0.4); background: #022c22; color: #fff; box-sizing: border-box;">
                    </div>
                    <div style="margin-bottom: 10px;">
                        <label style="font-size: 0.82rem; color: #a7f3d0; display: block; margin-bottom: 4px;">ইমেইল</label>
                        <input type="email" name="email" value="<?= htmlspecialchars($u['email'] ?? '') ?>" style="width: 100%; padding: 8px 12px; border-radius: 8px; border: 1px solid rgba(16,185,129,0.4); background: #022c22; color: #fff; box-sizing: border-box;">
                    </div>
                    <div style="margin-bottom: 12px;">
                        <label style="font-size: 0.82rem; color: #a7f3d0; display: block; margin-bottom: 4px;">নতুন পাসওয়ার্ড (পরিবর্তন না চাইলে খালি রাখুন)</label>
                        <input type="password" name="password" placeholder="••••••" style="width: 100%; padding: 8px 12px; border-radius: 8px; border: 1px solid rgba(16,185,129,0.4); background: #022c22; color: #fff; box-sizing: border-box;">
                    </div>
                    <button type="submit" style="background: #10b981; color: #fff; border: none; padding: 9px 18px; border-radius: 8px; font-weight: 700; cursor: pointer;">তথ্য সেভ করুন</button>
                </form>
                <?php endif; ?>
            </div>

        </div>
    </div>
</div>

<?php require APPROOT . '/Views/inc/footer.php'; ?>
