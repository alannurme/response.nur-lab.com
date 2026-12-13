<?php require_once APPROOT . '/Views/admin/header.php'; ?>
<?php
$authorRequests = $data['requests'] ?? [];
$reqCounts      = $data['counts'] ?? ['pending' => 0, 'approved' => 0, 'rejected' => 0, 'total' => 0];

$reqStatusMap = [
    'pending'  => ['label' => 'অপেক্ষমাণ', 'bg' => '#fef3c7', 'color' => '#b45309', 'border' => '#fcd34d'],
    'approved' => ['label' => 'অনুমোদিত', 'bg' => '#dcfce7', 'color' => '#15803d', 'border' => '#bbf7d0'],
    'rejected' => ['label' => 'বাতিল',    'bg' => '#fee2e2', 'color' => '#b91c1c', 'border' => '#fecaca'],
];

// Resolves an uploaded relative path or an absolute URL into something the browser can load.
$reqFileUrl = function ($path) {
    $path = trim((string)$path);
    if ($path === '') { return ''; }
    if (preg_match('#^https?://#i', $path)) { return $path; }
    return URLROOT . '/' . ltrim($path, '/');
};
$reqIsPdf = function ($path) {
    return (bool)preg_match('#\.pdf$#i', trim((string)$path));
};
$reqRow = function ($label, $value, $icon = 'fas fa-circle-info') {
    $value = trim((string)$value);
    if ($value === '') { return; }
    ?>
    <div style="display:flex; gap:10px; align-items:flex-start; padding:8px 0; border-bottom:1px dashed #eef2f7;">
        <div style="width:26px; height:26px; border-radius:8px; background:#f1f5f9; color:#64748b; display:flex; align-items:center; justify-content:center; font-size:11px; flex-shrink:0; margin-top:1px;">
            <i class="<?= $icon ?>"></i>
        </div>
        <div style="min-width:0;">
            <div style="font-size:11px; color:#94a3b8; font-weight:700;"><?= htmlspecialchars($label) ?></div>
            <div style="font-size:13px; color:#0f172a; font-weight:600; word-break:break-word; white-space:pre-wrap;"><?= htmlspecialchars($value) ?></div>
        </div>
    </div>
    <?php
};
?>

<style>
    .req-item {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.03);
        overflow: hidden;
        transition: box-shadow .18s ease, border-color .18s ease;
    }
    .req-item:hover { border-color: #cbd5e1; box-shadow: 0 4px 14px rgba(0, 0, 0, 0.06); }
    .req-item[open] { box-shadow: 0 6px 20px rgba(0, 0, 0, 0.07); }

    .req-summary {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 14px;
        flex-wrap: wrap;
        padding: 11px 16px;
        background: #f8fafc;
        cursor: pointer;
        list-style: none;
        user-select: none;
    }
    .req-summary::-webkit-details-marker { display: none; }
    .req-summary::marker { content: ''; }
    .req-item[open] > .req-summary { border-bottom: 1px solid #e2e8f0; background: #f1f5f9; }

    .req-sum-left { display: flex; align-items: center; gap: 12px; min-width: 0; flex: 1 1 260px; }
    .req-sum-right { display: flex; align-items: center; gap: 10px; flex-shrink: 0; }

    .req-avatar {
        width: 38px; height: 38px; border-radius: 50%; object-fit: cover;
        border: 2px solid #e2e8f0; background: #ffffff; flex-shrink: 0;
    }
    .req-avatar-ph {
        width: 38px; height: 38px; border-radius: 50%; background: #e2e8f0; color: #64748b;
        display: flex; align-items: center; justify-content: center; font-size: 0.95rem; flex-shrink: 0;
    }
    .req-name { font-weight: 800; color: #0f172a; font-size: 0.94rem; line-height: 1.25; }
    .req-name small { color: #94a3b8; font-weight: 600; font-size: 0.78rem; }
    .req-meta { color: #64748b; font-size: 11.5px; margin-top: 2px; word-break: break-all; }

    .req-chev {
        width: 26px; height: 26px; border-radius: 50%;
        display: inline-flex; align-items: center; justify-content: center;
        background: #ffffff; border: 1px solid #e2e8f0; color: #64748b;
        font-size: 10px; transition: transform .2s ease, background .2s ease;
    }
    .req-item[open] .req-chev { transform: rotate(180deg); background: #e2e8f0; }

    .req-body { padding: 16px 18px; }

    @media (max-width: 640px) {
        .req-summary { padding: 10px 12px; }
        .req-body { padding: 14px 12px; }
        .req-avatar, .req-avatar-ph { width: 34px; height: 34px; }
    }
</style>

<div class="author-requests-wrap">
    <!-- Page Header -->
    <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:15px; margin-bottom:22px;">
        <div>
            <h1 style="margin:0; font-size:1.6rem; font-weight:800; color:#0f172a; display:flex; align-items:center; gap:10px;">
                <i class="fas fa-user-plus" style="color:#f59e0b;"></i> লেখক হওয়ার রিকোয়েস্ট
            </h1>
            <p style="margin:5px 0 0 0; color:#64748b; font-size:0.95rem;">
                আবেদনকারীর সব ভেরিফিকেশন তথ্য, এনআইডি নথি ও ছবি এখানে যাচাই করে অনুমোদন বা বাতিল করুন। অনুমোদনের পর প্রতিটি লেখক একটি নিজস্ব পাবলিক লিংক পাবেন — যার শেষ অংশ (ইউজারনেম) আপনি এখান থেকেই পরিবর্তন করতে পারবেন।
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
            <div style="width:40px; height:40px; border-radius:11px; background:#eff6ff; color:#2563eb; display:flex; align-items:center; justify-content:center; font-size:1.05rem;"><i class="fas fa-inbox"></i></div>
            <div>
                <div style="font-size:0.8rem; color:#64748b; font-weight:600;">মোট</div>
                <div style="font-size:1.3rem; font-weight:800; color:#0f172a; line-height:1.1;"><?= (int)($reqCounts['total'] ?? 0) ?></div>
            </div>
        </div>
        <div style="background:#ffffff; border:1px solid #e2e8f0; border-radius:14px; padding:16px 18px; display:flex; align-items:center; gap:12px; box-shadow:0 2px 8px rgba(0,0,0,0.03);">
            <div style="width:40px; height:40px; border-radius:11px; background:#fef3c7; color:#b45309; display:flex; align-items:center; justify-content:center; font-size:1.05rem;"><i class="fas fa-hourglass-half"></i></div>
            <div>
                <div style="font-size:0.8rem; color:#64748b; font-weight:600;">অপেক্ষমাণ</div>
                <div style="font-size:1.3rem; font-weight:800; color:#b45309; line-height:1.1;"><?= (int)($reqCounts['pending'] ?? 0) ?></div>
            </div>
        </div>
        <div style="background:#ffffff; border:1px solid #e2e8f0; border-radius:14px; padding:16px 18px; display:flex; align-items:center; gap:12px; box-shadow:0 2px 8px rgba(0,0,0,0.03);">
            <div style="width:40px; height:40px; border-radius:11px; background:#dcfce7; color:#15803d; display:flex; align-items:center; justify-content:center; font-size:1.05rem;"><i class="fas fa-check-circle"></i></div>
            <div>
                <div style="font-size:0.8rem; color:#64748b; font-weight:600;">অনুমোদিত</div>
                <div style="font-size:1.3rem; font-weight:800; color:#15803d; line-height:1.1;"><?= (int)($reqCounts['approved'] ?? 0) ?></div>
            </div>
        </div>
        <div style="background:#ffffff; border:1px solid #e2e8f0; border-radius:14px; padding:16px 18px; display:flex; align-items:center; gap:12px; box-shadow:0 2px 8px rgba(0,0,0,0.03);">
            <div style="width:40px; height:40px; border-radius:11px; background:#fee2e2; color:#b91c1c; display:flex; align-items:center; justify-content:center; font-size:1.05rem;"><i class="fas fa-times-circle"></i></div>
            <div>
                <div style="font-size:0.8rem; color:#64748b; font-weight:600;">বাতিল</div>
                <div style="font-size:1.3rem; font-weight:800; color:#b91c1c; line-height:1.1;"><?= (int)($reqCounts['rejected'] ?? 0) ?></div>
            </div>
        </div>
    </div>

    <!-- Requests -->
    <?php if (empty($authorRequests)): ?>
        <div style="background:#ffffff; border:1px solid #e2e8f0; border-radius:16px; padding:55px 20px; text-align:center; color:#94a3b8; font-size:0.95rem;">
            <i class="fas fa-inbox" style="font-size:2rem; color:#cbd5e1; display:block; margin-bottom:12px;"></i>
            এখনো কোনো লেখক হওয়ার রিকোয়েস্ট আসেনি।
        </div>
    <?php else: ?>
        <div style="display:flex; flex-direction:column; gap:10px;">
        <?php foreach ($authorRequests as $requestRow):
            $requestId    = (int)($requestRow['id'] ?? 0);
            $reqUserId    = (int)($requestRow['user_id'] ?? 0);
            $reqStatus    = (string)($requestRow['status'] ?? 'pending');
            $reqBadge     = $reqStatusMap[$reqStatus] ?? ['label' => $reqStatus !== '' ? $reqStatus : '—', 'bg' => '#f1f5f9', 'color' => '#475569', 'border' => '#e2e8f0'];

            $reqMessage   = trim((string)($requestRow['message'] ?? ''));
            $reqNote      = trim((string)($requestRow['admin_note'] ?? ''));

            $reqUserName  = trim((string)($requestRow['user_name'] ?? ''));
            if ($reqUserName === '') { $reqUserName = 'ব্যবহারকারী #' . $reqUserId; }
            $reqUserEmail = trim((string)($requestRow['user_email'] ?? ''));
            $reqUserPhone = trim((string)($requestRow['user_phone'] ?? ''));
            $reqSlug      = trim((string)($requestRow['author_slug'] ?? ''));

            $reqFullName  = trim((string)($requestRow['full_name'] ?? ''));
            $reqFather    = trim((string)($requestRow['father_name'] ?? ''));
            $reqMother    = trim((string)($requestRow['mother_name'] ?? ''));
            $reqDob       = trim((string)($requestRow['date_of_birth'] ?? ''));
            $reqGender    = trim((string)($requestRow['gender'] ?? ''));
            $reqNid       = trim((string)($requestRow['nid_number'] ?? ''));
            $reqNidDoc    = trim((string)($requestRow['nid_document_url'] ?? ''));
            $reqPhoto     = trim((string)($requestRow['photo_url'] ?? ''));
            $reqPresent   = trim((string)($requestRow['present_address'] ?? ''));
            $reqPermanent = trim((string)($requestRow['permanent_address'] ?? ''));
            $reqEducation = trim((string)($requestRow['education'] ?? ''));
            $reqInstitute = trim((string)($requestRow['institution'] ?? ''));
            $reqProfession= trim((string)($requestRow['profession'] ?? ''));
            $reqWorkplace = trim((string)($requestRow['workplace'] ?? ''));
            $reqWriting   = trim((string)($requestRow['writing_experience'] ?? ''));
            $reqSamples   = trim((string)($requestRow['sample_links'] ?? ''));
            $reqVerifyNote= trim((string)($requestRow['verification_note'] ?? ''));

            $reqCreatedRaw = (string)($requestRow['created_at'] ?? '');
            $reqCreatedTs  = $reqCreatedRaw !== '' ? strtotime($reqCreatedRaw) : false;
            $reqCreatedTxt = $reqCreatedTs ? date('d/m/Y, h:i A', $reqCreatedTs) : '—';
            $reqReviewedRaw = (string)($requestRow['reviewed_at'] ?? '');
            $reqReviewedTs  = $reqReviewedRaw !== '' ? strtotime($reqReviewedRaw) : false;
            $reqReviewedTxt = $reqReviewedTs ? date('d/m/Y', $reqReviewedTs) : '';

            $nidUrl   = $reqFileUrl($reqNidDoc);
            $photoUrl = $reqFileUrl($reqPhoto);
            $publicUrl = $reqSlug !== '' ? URLROOT . '/author/' . rawurlencode($reqSlug) : '';
        ?>
            <details class="req-item">
                <summary class="req-summary">
                    <div class="req-sum-left">
                        <?php if ($photoUrl !== ''): ?>
                            <img src="<?= htmlspecialchars($photoUrl) ?>" alt="" class="req-avatar" onerror="this.style.display='none';">
                        <?php else: ?>
                            <div class="req-avatar-ph"><i class="fas fa-user"></i></div>
                        <?php endif; ?>
                        <div style="min-width:0;">
                            <div class="req-name">
                                <?= htmlspecialchars($reqFullName !== '' ? $reqFullName : $reqUserName) ?>
                                <small>(অ্যাকাউন্ট: <?= htmlspecialchars($reqUserName) ?>)</small>
                            </div>
                            <div class="req-meta">
                                <?php if ($reqUserPhone !== ''): ?><i class="fas fa-phone" style="font-size:9px;"></i> <?= htmlspecialchars($reqUserPhone) ?><?php endif; ?>
                                <?php if ($reqUserEmail !== ''): ?> &nbsp;·&nbsp; <i class="fas fa-envelope" style="font-size:9px;"></i> <?= htmlspecialchars($reqUserEmail) ?><?php endif; ?>
                                &nbsp;·&nbsp; <i class="far fa-clock" style="font-size:9px;"></i> <?= htmlspecialchars($reqCreatedTxt) ?>
                            </div>
                        </div>
                    </div>
                    <div class="req-sum-right">
                        <span style="background:<?= $reqBadge['bg'] ?>; color:<?= $reqBadge['color'] ?>; border:1px solid <?= $reqBadge['border'] ?>; padding:3px 11px; border-radius:20px; font-size:11.5px; font-weight:800; white-space:nowrap;">
                            <?= htmlspecialchars($reqBadge['label']) ?>
                        </span>
                        <span class="req-chev"><i class="fas fa-chevron-down"></i></span>
                    </div>
                </summary>

                <!-- Details -->
                <div class="req-body">
                    <div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(260px, 1fr)); gap:6px 26px;">
                        <?php
                        $reqRow('পূর্ণ নাম (এনআইডি অনুযায়ী)', $reqFullName, 'fas fa-id-badge');
                        $reqRow('পিতার নাম', $reqFather, 'fas fa-user-tie');
                        $reqRow('মাতার নাম', $reqMother, 'fas fa-user');
                        $reqRow('জন্মতারিখ', $reqDob, 'fas fa-cake-candles');
                        $reqRow('লিঙ্গ', $reqGender, 'fas fa-venus-mars');
                        $reqRow('এনআইডি নম্বর', $reqNid, 'fas fa-hashtag');
                        $reqRow('শিক্ষাগত যোগ্যতা', $reqEducation, 'fas fa-graduation-cap');
                        $reqRow('শিক্ষা প্রতিষ্ঠান', $reqInstitute, 'fas fa-school');
                        $reqRow('পেশা', $reqProfession, 'fas fa-briefcase');
                        $reqRow('কর্মস্থল', $reqWorkplace, 'fas fa-building');
                        $reqRow('বর্তমান ঠিকানা', $reqPresent, 'fas fa-location-dot');
                        $reqRow('স্থায়ী ঠিকানা', $reqPermanent, 'fas fa-map-location-dot');
                        $reqRow('লেখালেখির অভিজ্ঞতা', $reqWriting, 'fas fa-feather-pointed');
                        $reqRow('নমুনা লিংক', $reqSamples, 'fas fa-link');
                        $reqRow('আবেদনের বার্তা', $reqMessage, 'fas fa-comment-dots');
                        $reqRow('ভেরিফিকেশন নোট', $reqVerifyNote, 'fas fa-clipboard-check');
                        ?>
                    </div>

                    <!-- Documents -->
                    <div style="display:flex; gap:14px; flex-wrap:wrap; margin-top:16px; padding-top:14px; border-top:1px solid #f1f5f9;">
                        <div>
                            <div style="font-size:11px; color:#94a3b8; font-weight:700; margin-bottom:6px;">এনআইডি নথি</div>
                            <?php if ($nidUrl === ''): ?>
                                <span style="font-size:12.5px; color:#cbd5e1;">আপলোড করা হয়নি</span>
                            <?php elseif ($reqIsPdf($nidUrl)): ?>
                                <a href="<?= htmlspecialchars($nidUrl) ?>" target="_blank" rel="noopener" style="display:inline-flex; align-items:center; gap:8px; padding:9px 14px; border-radius:9px; background:#fef2f2; color:#b91c1c; font-weight:700; font-size:12.5px; text-decoration:none; border:1px solid #fecaca;">
                                    <i class="fas fa-file-pdf"></i> পিডিএফ খুলুন
                                </a>
                            <?php else: ?>
                                <a href="<?= htmlspecialchars($nidUrl) ?>" target="_blank" rel="noopener" title="বড় করে দেখুন">
                                    <img src="<?= htmlspecialchars($nidUrl) ?>" alt="এনআইডি" style="width:170px; height:110px; object-fit:cover; border-radius:10px; border:1px solid #e2e8f0; background:#f8fafc;">
                                </a>
                            <?php endif; ?>
                        </div>
                        <div>
                            <div style="font-size:11px; color:#94a3b8; font-weight:700; margin-bottom:6px;">আবেদনকারীর ছবি</div>
                            <?php if ($photoUrl === ''): ?>
                                <span style="font-size:12.5px; color:#cbd5e1;">আপলোড করা হয়নি</span>
                            <?php elseif ($reqIsPdf($photoUrl)): ?>
                                <a href="<?= htmlspecialchars($photoUrl) ?>" target="_blank" rel="noopener" style="display:inline-flex; align-items:center; gap:8px; padding:9px 14px; border-radius:9px; background:#f1f5f9; color:#334155; font-weight:700; font-size:12.5px; text-decoration:none; border:1px solid #e2e8f0;">
                                    <i class="fas fa-file-pdf"></i> ফাইল খুলুন
                                </a>
                            <?php else: ?>
                                <a href="<?= htmlspecialchars($photoUrl) ?>" target="_blank" rel="noopener" title="বড় করে দেখুন">
                                    <img src="<?= htmlspecialchars($photoUrl) ?>" alt="আবেদনকারীর ছবি" style="width:90px; height:110px; object-fit:cover; border-radius:10px; border:1px solid #e2e8f0; background:#f8fafc;">
                                </a>
                            <?php endif; ?>
                        </div>
                    </div>

                    <!-- Public link / username -->
                    <?php if ($reqStatus === 'approved' && $reqUserId > 0): ?>
                    <div style="margin-top:16px; padding:14px 16px; background:#f0fdf4; border:1px solid #bbf7d0; border-radius:12px;">
                        <div style="font-size:12px; color:#166534; font-weight:800; margin-bottom:8px;"><i class="fas fa-link"></i> পাবলিক লেখক লিংক</div>
                        <?php if ($publicUrl !== ''): ?>
                            <div style="display:flex; gap:8px; flex-wrap:wrap; align-items:center; margin-bottom:10px;">
                                <input type="text" readonly value="<?= htmlspecialchars($publicUrl) ?>" onclick="this.select();" style="flex:1; min-width:220px; padding:8px 11px; border:1px solid #bbf7d0; border-radius:8px; background:#ffffff; color:#0f172a; font-size:12.5px;">
                                <a href="<?= htmlspecialchars($publicUrl) ?>" target="_blank" rel="noopener" style="padding:8px 13px; border-radius:8px; background:#dcfce7; color:#15803d; font-weight:700; font-size:12.5px; text-decoration:none; white-space:nowrap;"><i class="fas fa-arrow-up-right-from-square"></i> দেখুন</a>
                            </div>
                        <?php endif; ?>
                        <form method="POST" action="<?= URLROOT ?>/admin/set_author_slug/<?= $reqUserId ?>" style="display:flex; gap:8px; flex-wrap:wrap; align-items:center; margin:0;">
                            <?= csrf_field() ?>
                            <span style="font-size:12px; color:#166534; font-weight:700;">ইউজারনেম:</span>
                            <span style="font-size:12px; color:#64748b;"><?= htmlspecialchars(URLROOT) ?>/author/</span>
                            <input type="text" name="author_slug" value="<?= htmlspecialchars($reqSlug) ?>" maxlength="40" placeholder="যেমন: alannur-khan"
                                   oninput="this.value = this.value.toLowerCase().replace(/[^a-z0-9\-_]+/g, '-');"
                                   style="flex:1; min-width:150px; padding:7px 10px; border:1px solid #bbf7d0; border-radius:8px; font-size:12.5px;">
                            <button type="submit" style="padding:7px 14px; border:none; border-radius:8px; background:#15803d; color:#ffffff; font-weight:700; font-size:12.5px; cursor:pointer;"><i class="fas fa-floppy-disk"></i> সেভ</button>
                        </form>
                    </div>
                    <?php endif; ?>

                    <!-- Actions -->
                    <div style="margin-top:16px; padding-top:14px; border-top:1px solid #f1f5f9; display:flex; gap:10px; flex-wrap:wrap; align-items:center; justify-content:flex-end;">
                        <?php if ($reqStatus === 'pending'): ?>
                            <form method="POST" action="<?= URLROOT ?>/admin/approve_author_request/<?= $requestId ?>" style="display:flex; align-items:center; gap:8px; margin:0;" onsubmit="return confirm('আপনি কি নিশ্চিতভাবে এই লেখক হওয়ার রিকোয়েস্টটি অনুমোদন করতে চান? অনুমোদনের পর ব্যবহারকারী লেখা জমা দিতে পারবেন এবং একটি পাবলিক লেখক লিংক পাবেন।');">
                                <?= csrf_field() ?>
                                <input type="text" name="admin_note" placeholder="নোট (ঐচ্ছিক)" style="width:170px; padding:7px 10px; border:1px solid #e2e8f0; border-radius:8px; font-size:12.5px;">
                                <button type="submit" style="padding:8px 16px; border:none; border-radius:8px; background:#dcfce7; color:#15803d; font-weight:800; font-size:12.5px; cursor:pointer;">
                                    <i class="fas fa-check"></i> অনুমোদন
                                </button>
                            </form>
                            <form method="POST" action="<?= URLROOT ?>/admin/reject_author_request/<?= $requestId ?>" style="display:flex; align-items:center; gap:8px; margin:0;" onsubmit="return confirm('আপনি কি নিশ্চিতভাবে এই লেখক হওয়ার রিকোয়েস্টটি বাতিল করতে চান?');">
                                <?= csrf_field() ?>
                                <input type="text" name="admin_note" placeholder="নোট (ঐচ্ছিক)" style="width:170px; padding:7px 10px; border:1px solid #e2e8f0; border-radius:8px; font-size:12.5px;">
                                <button type="submit" style="padding:8px 16px; border:none; border-radius:8px; background:#fee2e2; color:#b91c1c; font-weight:800; font-size:12.5px; cursor:pointer;">
                                    <i class="fas fa-times"></i> বাতিল
                                </button>
                            </form>
                        <?php elseif ($reqStatus === 'approved'): ?>
                            <span style="color:#15803d; font-weight:700; font-size:12.5px;">
                                <i class="fas fa-check-double"></i> অনুমোদিত<?= $reqReviewedTxt !== '' ? ' — ' . htmlspecialchars($reqReviewedTxt) : '' ?>
                            </span>
                            <?php if ($reqNote !== ''): ?>
                                <span style="color:#64748b; font-size:12px;">নোট: <?= htmlspecialchars($reqNote) ?></span>
                            <?php endif; ?>
                        <?php else: ?>
                            <span style="color:#b91c1c; font-weight:700; font-size:12.5px;">
                                <i class="fas fa-ban"></i> বাতিল<?= $reqReviewedTxt !== '' ? ' — ' . htmlspecialchars($reqReviewedTxt) : '' ?>
                            </span>
                            <?php if ($reqNote !== ''): ?>
                                <span style="color:#64748b; font-size:12px;">নোট: <?= htmlspecialchars($reqNote) ?></span>
                            <?php endif; ?>
                        <?php endif; ?>
                    </div>
                </div>
            </details>
        <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<?php require_once APPROOT . '/Views/admin/footer.php'; ?>
