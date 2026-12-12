<?php require_once APPROOT . '/Views/admin/header.php'; ?>
<?php
$authorPosts  = $data['posts'] ?? [];
$authorCounts = $data['counts'] ?? ['pending' => 0, 'published' => 0, 'rejected' => 0, 'total' => 0];

$statusMap = [
    'pending'   => ['label' => 'অপেক্ষমাণ', 'bg' => '#fef3c7', 'color' => '#b45309', 'border' => '#fcd34d'],
    'published' => ['label' => 'প্রকাশিত',  'bg' => '#dcfce7', 'color' => '#15803d', 'border' => '#bbf7d0'],
    'rejected'  => ['label' => 'বাতিল',     'bg' => '#fee2e2', 'color' => '#b91c1c', 'border' => '#fecaca'],
];
?>

<div class="author-posts-wrap">
    <!-- Page Header -->
    <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:15px; margin-bottom:22px;">
        <div>
            <h1 style="margin:0; font-size:1.6rem; font-weight:800; color:#0f172a; display:flex; align-items:center; gap:10px;">
                <i class="fas fa-user-check" style="color:#f59e0b;"></i> লেখকদের জমা দেওয়া লেখা
            </h1>
            <p style="margin:5px 0 0 0; color:#64748b; font-size:0.95rem;">
                লেখকের প্যানেল থেকে জমা পড়া সব লেখা এখানে দেখা যাবে। যাচাই করে লেখাটি অনুমোদন করলে তা সাইটে প্রকাশিত হবে, আর বাতিল করলে প্রকাশিত হবে না।
            </p>
        </div>
    </div>

    <!-- One-shot Flash Message -->
    <?php if (!empty($_SESSION['author_post_msg'])): ?>
        <div style="background:#f0fdf4; border:1px solid #bbf7d0; color:#166534; padding:14px 18px; border-radius:12px; margin-bottom:22px; font-weight:600; display:flex; align-items:center; gap:10px;">
            <i class="fas fa-check-circle" style="font-size:1.15rem;"></i>
            <span><?= htmlspecialchars($_SESSION['author_post_msg']) ?></span>
        </div>
        <?php unset($_SESSION['author_post_msg']); ?>
    <?php endif; ?>

    <!-- Stat Chips -->
    <div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(170px, 1fr)); gap:14px; margin-bottom:22px;">
        <div style="background:#ffffff; border:1px solid #e2e8f0; border-radius:14px; padding:16px 18px; display:flex; align-items:center; gap:12px; box-shadow:0 2px 8px rgba(0,0,0,0.03);">
            <div style="width:40px; height:40px; border-radius:11px; background:#eff6ff; color:#2563eb; display:flex; align-items:center; justify-content:center; font-size:1.05rem;">
                <i class="fas fa-file-alt"></i>
            </div>
            <div>
                <div style="font-size:0.8rem; color:#64748b; font-weight:600;">মোট</div>
                <div style="font-size:1.3rem; font-weight:800; color:#0f172a; line-height:1.1;"><?= (int)($authorCounts['total'] ?? 0) ?></div>
            </div>
        </div>
        <div style="background:#ffffff; border:1px solid #e2e8f0; border-radius:14px; padding:16px 18px; display:flex; align-items:center; gap:12px; box-shadow:0 2px 8px rgba(0,0,0,0.03);">
            <div style="width:40px; height:40px; border-radius:11px; background:#fef3c7; color:#b45309; display:flex; align-items:center; justify-content:center; font-size:1.05rem;">
                <i class="fas fa-hourglass-half"></i>
            </div>
            <div>
                <div style="font-size:0.8rem; color:#64748b; font-weight:600;">অপেক্ষমাণ</div>
                <div style="font-size:1.3rem; font-weight:800; color:#b45309; line-height:1.1;"><?= (int)($authorCounts['pending'] ?? 0) ?></div>
            </div>
        </div>
        <div style="background:#ffffff; border:1px solid #e2e8f0; border-radius:14px; padding:16px 18px; display:flex; align-items:center; gap:12px; box-shadow:0 2px 8px rgba(0,0,0,0.03);">
            <div style="width:40px; height:40px; border-radius:11px; background:#dcfce7; color:#15803d; display:flex; align-items:center; justify-content:center; font-size:1.05rem;">
                <i class="fas fa-check-circle"></i>
            </div>
            <div>
                <div style="font-size:0.8rem; color:#64748b; font-weight:600;">প্রকাশিত</div>
                <div style="font-size:1.3rem; font-weight:800; color:#15803d; line-height:1.1;"><?= (int)($authorCounts['published'] ?? 0) ?></div>
            </div>
        </div>
        <div style="background:#ffffff; border:1px solid #e2e8f0; border-radius:14px; padding:16px 18px; display:flex; align-items:center; gap:12px; box-shadow:0 2px 8px rgba(0,0,0,0.03);">
            <div style="width:40px; height:40px; border-radius:11px; background:#fee2e2; color:#b91c1c; display:flex; align-items:center; justify-content:center; font-size:1.05rem;">
                <i class="fas fa-times-circle"></i>
            </div>
            <div>
                <div style="font-size:0.8rem; color:#64748b; font-weight:600;">বাতিল</div>
                <div style="font-size:1.3rem; font-weight:800; color:#b91c1c; line-height:1.1;"><?= (int)($authorCounts['rejected'] ?? 0) ?></div>
            </div>
        </div>
    </div>

    <!-- Posts Table -->
    <div style="background:#ffffff; border:1px solid #e2e8f0; border-radius:16px; overflow:hidden; box-shadow:0 4px 16px rgba(0,0,0,0.03);">
        <div style="overflow-x:auto;">
            <table style="width:100%; border-collapse:collapse; font-size:13.5px;">
                <thead>
                    <tr style="background:#f8fafc; border-bottom:1px solid #e2e8f0; text-align:left;">
                        <th style="padding:13px 16px; color:#475569; font-weight:700;">শিরোনাম</th>
                        <th style="padding:13px 16px; color:#475569; font-weight:700;">লেখক</th>
                        <th style="padding:13px 16px; color:#475569; font-weight:700;">ক্যাটাগরি</th>
                        <th style="padding:13px 16px; color:#475569; font-weight:700;">তারিখ</th>
                        <th style="padding:13px 16px; color:#475569; font-weight:700;">স্ট্যাটাস</th>
                        <th style="padding:13px 16px; color:#475569; font-weight:700; text-align:right;">অ্যাকশন</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($authorPosts)): ?>
                        <tr>
                            <td colspan="6" style="padding:45px 20px; text-align:center; color:#94a3b8; font-size:0.95rem;">
                                <i class="fas fa-inbox" style="font-size:2rem; color:#cbd5e1; display:block; margin-bottom:12px;"></i>
                                কোনো লেখক এখনো লেখা জমা দেননি।
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($authorPosts as $postRow): ?>
                            <?php
                            $postId      = (int)($postRow['id'] ?? 0);
                            $postTitle   = (string)($postRow['title'] ?? '');
                            $postSlug    = (string)($postRow['slug'] ?? '');
                            $postStatus  = (string)($postRow['status'] ?? '');
                            $postUrl     = URLROOT . '/p/' . $postId;
                            $authorName  = trim((string)($postRow['author_username'] ?? ''));
                            if ($authorName === '') {
                                $authorName = 'অজানা লেখক';
                            }
                            $categoryName = trim((string)($postRow['cat_name'] ?? ''));
                            if ($categoryName === '' && !empty($postRow['category_id'])) {
                                $categoryName = 'ক্যাটাগরি #' . (int)$postRow['category_id'];
                            }
                            if ($categoryName === '') {
                                $categoryName = '—';
                            }
                            $createdRaw = (string)($postRow['created_at'] ?? '');
                            $createdTs  = $createdRaw !== '' ? strtotime($createdRaw) : false;
                            $createdText = $createdTs ? date('d/m/Y', $createdTs) : '—';
                            $badge = $statusMap[$postStatus] ?? ['label' => $postStatus !== '' ? $postStatus : '—', 'bg' => '#f1f5f9', 'color' => '#475569', 'border' => '#e2e8f0'];
                            ?>
                            <tr style="border-bottom:1px solid #f1f5f9;" onmouseover="this.style.background='#f8fafc';" onmouseout="this.style.background='transparent';">
                                <td style="padding:13px 16px; max-width:420px;">
                                    <?php if ($postStatus === 'published'): ?>
                                        <a href="<?= htmlspecialchars($postUrl) ?>" target="_blank" style="font-weight:700; color:#1d4ed8; text-decoration:none;">
                                            <?= htmlspecialchars($postTitle) ?>
                                        </a>
                                    <?php else: ?>
                                        <span style="font-weight:700; color:#0f172a;"><?= htmlspecialchars($postTitle) ?></span>
                                    <?php endif; ?>
                                    <?php if ($postSlug !== ''): ?>
                                        <div style="color:#94a3b8; font-size:11.5px; margin-top:3px; word-break:break-all;"><?= htmlspecialchars($postSlug) ?></div>
                                    <?php endif; ?>
                                </td>
                                <td style="padding:13px 16px; color:#334155;">
                                    <i class="fas fa-user-pen" style="color:#94a3b8; font-size:11px; margin-right:4px;"></i><?= htmlspecialchars($authorName) ?>
                                </td>
                                <td style="padding:13px 16px; color:#475569;"><?= htmlspecialchars($categoryName) ?></td>
                                <td style="padding:13px 16px; color:#64748b; font-size:12.5px; white-space:nowrap;"><?= htmlspecialchars($createdText) ?></td>
                                <td style="padding:13px 16px;">
                                    <span style="background:<?= $badge['bg'] ?>; color:<?= $badge['color'] ?>; border:1px solid <?= $badge['border'] ?>; padding:3px 10px; border-radius:20px; font-size:12px; font-weight:700; white-space:nowrap;">
                                        <?= htmlspecialchars($badge['label']) ?>
                                    </span>
                                </td>
                                <td style="padding:13px 16px; text-align:right; white-space:nowrap;">
                                    <a href="<?= htmlspecialchars($postUrl) ?>" target="_blank" style="padding:5px 10px; border-radius:7px; background:#eff6ff; color:#1d4ed8; text-decoration:none; font-weight:700; font-size:12px; margin-right:4px;">
                                        <i class="fas fa-eye"></i> প্রিভিউ
                                    </a>
                                    <?php if ($postStatus === 'pending'): ?>
                                        <a href="<?= URLROOT ?>/admin/approve_author_post/<?= $postId ?>" onclick="return confirm('আপনি কি নিশ্চিতভাবে এই লেখাটি অনুমোদন করতে চান? অনুমোদনের পর লেখাটি সাইটে প্রকাশিত হবে।');" style="padding:5px 10px; border-radius:7px; background:#dcfce7; color:#15803d; text-decoration:none; font-weight:700; font-size:12px; margin-right:4px;">
                                            <i class="fas fa-check"></i> অনুমোদন
                                        </a>
                                        <a href="<?= URLROOT ?>/admin/reject_author_post/<?= $postId ?>" onclick="return confirm('আপনি কি নিশ্চিতভাবে এই লেখাটি বাতিল করতে চান? বাতিল করা লেখা সাইটে প্রকাশিত হবে না।');" style="padding:5px 10px; border-radius:7px; background:#fee2e2; color:#b91c1c; text-decoration:none; font-weight:700; font-size:12px;">
                                            <i class="fas fa-times"></i> বাতিল
                                        </a>
                                    <?php elseif ($postStatus === 'published'): ?>
                                        <span style="color:#15803d; font-weight:700; font-size:12px;"><i class="fas fa-check-double"></i> প্রকাশিত</span>
                                    <?php else: ?>
                                        <span style="color:#b91c1c; font-weight:700; font-size:12px;"><i class="fas fa-ban"></i> বাতিল</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php require_once APPROOT . '/Views/admin/footer.php'; ?>
