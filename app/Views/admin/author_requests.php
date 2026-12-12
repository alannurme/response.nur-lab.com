<?php require_once APPROOT . '/Views/admin/header.php'; ?>
<?php
$authorRequests = $data['requests'] ?? [];
$reqCounts      = $data['counts'] ?? ['pending' => 0, 'approved' => 0, 'rejected' => 0, 'total' => 0];

$reqStatusMap = [
    'pending'  => ['label' => 'অপেক্ষমাণ', 'bg' => '#fef3c7', 'color' => '#b45309', 'border' => '#fcd34d'],
    'approved' => ['label' => 'অনুমোদিত', 'bg' => '#dcfce7', 'color' => '#15803d', 'border' => '#bbf7d0'],
    'rejected' => ['label' => 'বাতিল',    'bg' => '#fee2e2', 'color' => '#b91c1c', 'border' => '#fecaca'],
];
?>

<div class="author-requests-wrap">
    <!-- Page Header -->
    <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:15px; margin-bottom:22px;">
        <div>
            <h1 style="margin:0; font-size:1.6rem; font-weight:800; color:#0f172a; display:flex; align-items:center; gap:10px;">
                <i class="fas fa-user-plus" style="color:#f59e0b;"></i> লেখক হওয়ার রিকোয়েস্ট
            </h1>
            <p style="margin:5px 0 0 0; color:#64748b; font-size:0.95rem;">
                সাইটের ব্যবহারকারীরা লেখক হতে আবেদন করলে সেগুলো এখানে দেখা যাবে। অনুমোদন করলে ব্যবহারকারী লেখক হিসেবে লেখা জমা দিতে পারবেন — তবে প্রতিটি লেখা সাইটে প্রকাশের আগে আলাদাভাবে অনুমোদন করতে হবে।
            </p>
        </div>
        <div>
            <a href="<?= URLROOT ?>/admin/author_posts" style="display:inline-flex; align-items:center; gap:8px; padding:10px 16px; border-radius:10px; background:#eff6ff; color:#1d4ed8; text-decoration:none; font-weight:700; font-size:0.9rem;">
                <i class="fas fa-file-signature"></i> লেখকদের জমা দেওয়া লেখা দেখুন
            </a>
        </div>
    </div>

    <!-- One-shot Flash Message -->
    <?php if (!empty($_SESSION['author_request_flash'])): ?>
        <div style="background:#f0fdf4; border:1px solid #bbf7d0; color:#166534; padding:14px 18px; border-radius:12px; margin-bottom:22px; font-weight:600; display:flex; align-items:center; gap:10px;">
            <i class="fas fa-check-circle" style="font-size:1.15rem;"></i>
            <span><?= htmlspecialchars($_SESSION['author_request_flash']) ?></span>
        </div>
        <?php unset($_SESSION['author_request_flash']); ?>
    <?php endif; ?>

    <!-- Stat Chips -->
    <div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(170px, 1fr)); gap:14px; margin-bottom:22px;">
        <div style="background:#ffffff; border:1px solid #e2e8f0; border-radius:14px; padding:16px 18px; display:flex; align-items:center; gap:12px; box-shadow:0 2px 8px rgba(0,0,0,0.03);">
            <div style="width:40px; height:40px; border-radius:11px; background:#eff6ff; color:#2563eb; display:flex; align-items:center; justify-content:center; font-size:1.05rem;">
                <i class="fas fa-inbox"></i>
            </div>
            <div>
                <div style="font-size:0.8rem; color:#64748b; font-weight:600;">মোট</div>
                <div style="font-size:1.3rem; font-weight:800; color:#0f172a; line-height:1.1;"><?= (int)($reqCounts['total'] ?? 0) ?></div>
            </div>
        </div>
        <div style="background:#ffffff; border:1px solid #e2e8f0; border-radius:14px; padding:16px 18px; display:flex; align-items:center; gap:12px; box-shadow:0 2px 8px rgba(0,0,0,0.03);">
            <div style="width:40px; height:40px; border-radius:11px; background:#fef3c7; color:#b45309; display:flex; align-items:center; justify-content:center; font-size:1.05rem;">
                <i class="fas fa-hourglass-half"></i>
            </div>
            <div>
                <div style="font-size:0.8rem; color:#64748b; font-weight:600;">অপেক্ষমাণ</div>
                <div style="font-size:1.3rem; font-weight:800; color:#b45309; line-height:1.1;"><?= (int)($reqCounts['pending'] ?? 0) ?></div>
            </div>
        </div>
        <div style="background:#ffffff; border:1px solid #e2e8f0; border-radius:14px; padding:16px 18px; display:flex; align-items:center; gap:12px; box-shadow:0 2px 8px rgba(0,0,0,0.03);">
            <div style="width:40px; height:40px; border-radius:11px; background:#dcfce7; color:#15803d; display:flex; align-items:center; justify-content:center; font-size:1.05rem;">
                <i class="fas fa-check-circle"></i>
            </div>
            <div>
                <div style="font-size:0.8rem; color:#64748b; font-weight:600;">অনুমোদিত</div>
                <div style="font-size:1.3rem; font-weight:800; color:#15803d; line-height:1.1;"><?= (int)($reqCounts['approved'] ?? 0) ?></div>
            </div>
        </div>
        <div style="background:#ffffff; border:1px solid #e2e8f0; border-radius:14px; padding:16px 18px; display:flex; align-items:center; gap:12px; box-shadow:0 2px 8px rgba(0,0,0,0.03);">
            <div style="width:40px; height:40px; border-radius:11px; background:#fee2e2; color:#b91c1c; display:flex; align-items:center; justify-content:center; font-size:1.05rem;">
                <i class="fas fa-times-circle"></i>
            </div>
            <div>
                <div style="font-size:0.8rem; color:#64748b; font-weight:600;">বাতিল</div>
                <div style="font-size:1.3rem; font-weight:800; color:#b91c1c; line-height:1.1;"><?= (int)($reqCounts['rejected'] ?? 0) ?></div>
            </div>
        </div>
    </div>

    <!-- Requests Table -->
    <div style="background:#ffffff; border:1px solid #e2e8f0; border-radius:16px; overflow:hidden; box-shadow:0 4px 16px rgba(0,0,0,0.03);">
        <div style="overflow-x:auto;">
            <table style="width:100%; border-collapse:collapse; font-size:13.5px;">
                <thead>
                    <tr style="background:#f8fafc; border-bottom:1px solid #e2e8f0; text-align:left;">
                        <th style="padding:13px 16px; color:#475569; font-weight:700;">ব্যবহারকারী</th>
                        <th style="padding:13px 16px; color:#475569; font-weight:700;">বার্তা</th>
                        <th style="padding:13px 16px; color:#475569; font-weight:700;">তারিখ</th>
                        <th style="padding:13px 16px; color:#475569; font-weight:700;">স্ট্যাটাস</th>
                        <th style="padding:13px 16px; color:#475569; font-weight:700; text-align:right;">অ্যাকশন</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($authorRequests)): ?>
                        <tr>
                            <td colspan="5" style="padding:45px 20px; text-align:center; color:#94a3b8; font-size:0.95rem;">
                                <i class="fas fa-inbox" style="font-size:2rem; color:#cbd5e1; display:block; margin-bottom:12px;"></i>
                                এখনো কোনো লেখক হওয়ার রিকোয়েস্ট আসেনি।
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($authorRequests as $requestRow): ?>
                            <?php
                            $requestId    = (int)($requestRow['id'] ?? 0);
                            $reqStatus    = (string)($requestRow['status'] ?? 'pending');
                            $reqBadge     = $reqStatusMap[$reqStatus] ?? ['label' => $reqStatus !== '' ? $reqStatus : '—', 'bg' => '#f1f5f9', 'color' => '#475569', 'border' => '#e2e8f0'];
                            $reqMessage   = trim((string)($requestRow['message'] ?? ''));
                            $reqNote      = trim((string)($requestRow['admin_note'] ?? ''));

                            $reqUserName  = trim((string)($requestRow['user_name'] ?? ''));
                            if ($reqUserName === '') {
                                $reqUserName = 'ব্যবহারকারী #' . (int)($requestRow['user_id'] ?? 0);
                            }
                            $reqUserEmail = trim((string)($requestRow['user_email'] ?? ''));
                            $reqUserPhone = trim((string)($requestRow['user_phone'] ?? ''));
                            $reqContact   = $reqUserEmail !== '' ? $reqUserEmail : ($reqUserPhone !== '' ? $reqUserPhone : '');

                            $reqCreatedRaw = (string)($requestRow['created_at'] ?? '');
                            $reqCreatedTs  = $reqCreatedRaw !== '' ? strtotime($reqCreatedRaw) : false;
                            $reqCreatedTxt = $reqCreatedTs ? date('d/m/Y', $reqCreatedTs) : '—';
                            $reqReviewedRaw = (string)($requestRow['reviewed_at'] ?? '');
                            $reqReviewedTs  = $reqReviewedRaw !== '' ? strtotime($reqReviewedRaw) : false;
                            $reqReviewedTxt = $reqReviewedTs ? date('d/m/Y', $reqReviewedTs) : '';

                            $reqMessageShort = $reqMessage;
                            if (mb_strlen($reqMessageShort, 'UTF-8') > 90) {
                                $reqMessageShort = mb_substr($reqMessageShort, 0, 90, 'UTF-8') . '…';
                            }
                            ?>
                            <tr style="border-bottom:1px solid #f1f5f9;" onmouseover="this.style.background='#f8fafc';" onmouseout="this.style.background='transparent';">
                                <td style="padding:13px 16px;">
                                    <div style="font-weight:700; color:#0f172a;"><?= htmlspecialchars($reqUserName) ?></div>
                                    <?php if ($reqContact !== ''): ?>
                                        <div style="color:#94a3b8; font-size:11.5px; margin-top:3px; word-break:break-all;">
                                            <i class="fas fa-envelope" style="font-size:10px; margin-right:4px;"></i><?= htmlspecialchars($reqContact) ?>
                                        </div>
                                    <?php endif; ?>
                                </td>
                                <td style="padding:13px 16px; max-width:380px; color:#475569;">
                                    <?php if ($reqMessage === ''): ?>
                                        <span style="color:#cbd5e1;">—</span>
                                    <?php else: ?>
                                        <span title="<?= htmlspecialchars($reqMessage) ?>"><?= htmlspecialchars($reqMessageShort) ?></span>
                                    <?php endif; ?>
                                </td>
                                <td style="padding:13px 16px; color:#64748b; font-size:12.5px; white-space:nowrap;">
                                    <?= htmlspecialchars($reqCreatedTxt) ?>
                                </td>
                                <td style="padding:13px 16px;">
                                    <span style="background:<?= $reqBadge['bg'] ?>; color:<?= $reqBadge['color'] ?>; border:1px solid <?= $reqBadge['border'] ?>; padding:3px 10px; border-radius:20px; font-size:12px; font-weight:700; white-space:nowrap;">
                                        <?= htmlspecialchars($reqBadge['label']) ?>
                                    </span>
                                </td>
                                <td style="padding:13px 16px; text-align:right; white-space:nowrap;">
                                    <?php if ($reqStatus === 'pending'): ?>
                                        <form method="POST" action="<?= URLROOT ?>/admin/approve_author_request/<?= $requestId ?>" style="display:inline-flex; align-items:center; gap:6px; margin:0 6px 4px 0;" onsubmit="return confirm('আপনি কি নিশ্চিতভাবে এই লেখক হওয়ার রিকোয়েস্টটি অনুমোদন করতে চান? অনুমোদনের পর ব্যবহারকারী লেখা জমা দিতে পারবেন।');">
                                            <?= csrf_field() ?>
                                            <input type="text" name="admin_note" placeholder="নোট (ঐচ্ছিক)" style="width:120px; padding:5px 8px; border:1px solid #e2e8f0; border-radius:7px; font-size:12px;">
                                            <button type="submit" style="padding:5px 12px; border:none; border-radius:7px; background:#dcfce7; color:#15803d; font-weight:700; font-size:12px; cursor:pointer;">
                                                <i class="fas fa-check"></i> অনুমোদন
                                            </button>
                                        </form>
                                        <form method="POST" action="<?= URLROOT ?>/admin/reject_author_request/<?= $requestId ?>" style="display:inline-flex; align-items:center; gap:6px; margin:0 0 4px 0;" onsubmit="return confirm('আপনি কি নিশ্চিতভাবে এই লেখক হওয়ার রিকোয়েস্টটি বাতিল করতে চান?');">
                                            <?= csrf_field() ?>
                                            <input type="text" name="admin_note" placeholder="নোট (ঐচ্ছিক)" style="width:120px; padding:5px 8px; border:1px solid #e2e8f0; border-radius:7px; font-size:12px;">
                                            <button type="submit" style="padding:5px 12px; border:none; border-radius:7px; background:#fee2e2; color:#b91c1c; font-weight:700; font-size:12px; cursor:pointer;">
                                                <i class="fas fa-times"></i> বাতিল
                                            </button>
                                        </form>
                                    <?php elseif ($reqStatus === 'approved'): ?>
                                        <span style="color:#15803d; font-weight:700; font-size:12px; display:inline-block; margin-bottom:2px;">
                                            <i class="fas fa-check-double"></i> অনুমোদিত<?= $reqReviewedTxt !== '' ? ' — ' . htmlspecialchars($reqReviewedTxt) : '' ?>
                                        </span>
                                        <?php if ($reqNote !== ''): ?>
                                            <div style="color:#64748b; font-size:11.5px; font-weight:400; white-space:normal; max-width:240px; margin-left:auto;">নোট: <?= htmlspecialchars($reqNote) ?></div>
                                        <?php endif; ?>
                                    <?php else: ?>
                                        <span style="color:#b91c1c; font-weight:700; font-size:12px; display:inline-block; margin-bottom:2px;">
                                            <i class="fas fa-ban"></i> বাতিল<?= $reqReviewedTxt !== '' ? ' — ' . htmlspecialchars($reqReviewedTxt) : '' ?>
                                        </span>
                                        <?php if ($reqNote !== ''): ?>
                                            <div style="color:#64748b; font-size:11.5px; font-weight:400; white-space:normal; max-width:240px; margin-left:auto;">নোট: <?= htmlspecialchars($reqNote) ?></div>
                                        <?php endif; ?>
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
