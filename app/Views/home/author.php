<?php require APPROOT . '/Views/inc/header.php'; ?>
<?php
$author      = $data['author'] ?? null;
$req         = $data['author_request'] ?? null;
$authorPosts = $data['author_posts'] ?? [];

if (!$author) {
    ?>
    <section style="padding: 70px 0; background: #f8fafc; min-height: 70vh;">
        <div class="container" style="max-width: 820px; margin: 0 auto; padding: 0 20px;">
            <div style="background:#ffffff; border:1px solid #e2e8f0; border-radius: 22px; padding: 48px 30px; text-align:center; box-shadow: 0 15px 35px rgba(0,0,0,0.04);">
                <div style="width:74px;height:74px;border-radius:50%;background:#fef2f2;color:#dc2626;display:flex;align-items:center;justify-content:center;font-size:1.9rem;margin:0 auto 18px;">
                    <i class="fas fa-user-slash"></i>
                </div>
                <h1 style="font-size:1.7rem;font-weight:800;color:#0f172a;margin:0 0 10px;font-family:'Hind Siliguri',sans-serif;">লেখক খুঁজে পাওয়া যায়নি</h1>
                <p style="color:#64748b;font-size:1rem;margin:0 0 22px;line-height:1.8;font-family:'Hind Siliguri',sans-serif;">এই ইউজারনেমে কোনো অনুমোদিত লেখক নেই। লিংকটি আবার যাচাই করে দেখুন।</p>
                <a href="<?= URLROOT ?>" style="display:inline-flex;align-items:center;gap:8px;padding:11px 22px;border-radius:10px;background:#10b981;color:#ffffff;text-decoration:none;font-weight:800;font-family:'Hind Siliguri',sans-serif;">
                    <i class="fas fa-house"></i> হোমপেজে ফিরুন
                </a>
            </div>
        </div>
    </section>
    <?php require APPROOT . '/Views/inc/footer.php'; ?>
    <?php return; } ?>

<?php
$authorName = trim((string)($author['name'] ?? 'লেখক'));
$slug       = trim((string)($author['author_slug'] ?? ''));
$bio        = trim((string)($author['bio'] ?? ''));
$occupation = trim((string)($author['occupation'] ?? ''));
$address    = trim((string)($author['address'] ?? ''));
$education  = trim((string)($author['education'] ?? ''));
$institution= trim((string)($author['institution'] ?? ''));
$skillsRaw  = trim((string)($author['skills'] ?? ''));

$photo = trim((string)($req['photo_url'] ?? ''));
if ($photo === '') { $photo = trim((string)($author['avatar'] ?? '')); }
if ($photo !== '' && strpos($photo, 'http') !== 0) { $photo = URLROOT . '/' . ltrim($photo, '/'); }
$avatarFallback = 'https://ui-avatars.com/api/?name=' . urlencode($authorName) . '&background=10b981&color=ffffff&size=220';

if ($bio === '' && !empty($req['writing_experience'])) { $bio = trim((string)$req['writing_experience']); }
if ($occupation === '' && !empty($req['profession'])) { $occupation = trim((string)$req['profession']); }
if ($address === '' && !empty($req['present_address'])) { $address = trim((string)$req['present_address']); }
if ($education === '' && !empty($req['education'])) { $education = trim((string)$req['education']); }
if ($institution === '' && !empty($req['institution'])) { $institution = trim((string)$req['institution']); }

$skillList = [];
if ($skillsRaw !== '') {
    foreach (preg_split('/[,،\/]+/u', $skillsRaw) as $sk) {
        $sk = trim($sk);
        if ($sk !== '') { $skillList[] = $sk; }
    }
}

$socials = [
    ['key' => 'facebook_url',  'icon' => 'fab fa-facebook-f', 'label' => 'ফেসবুক'],
    ['key' => 'twitter_url',   'icon' => 'fab fa-x-twitter',  'label' => 'X (টুইটার)'],
    ['key' => 'youtube_url',   'icon' => 'fab fa-youtube',    'label' => 'ইউটিউব'],
    ['key' => 'linkedin_url',  'icon' => 'fab fa-linkedin-in','label' => 'লিংকডইন'],
    ['key' => 'instagram_url', 'icon' => 'fab fa-instagram',  'label' => 'ইন্সটাগ্রাম'],
    ['key' => 'telegram_url',  'icon' => 'fab fa-telegram-plane','label' => 'টেলিগ্রাম'],
    ['key' => 'website_url',   'icon' => 'fas fa-globe',      'label' => 'ওয়েবসাইট'],
];
$activeSocials = [];
foreach ($socials as $s) {
    $url = trim((string)($author[$s['key']] ?? ''));
    if ($url !== '') { $s['url'] = $url; $activeSocials[] = $s; }
}

$postCount = count($authorPosts);
$totalViews = 0;
foreach ($authorPosts as $ap) { $totalViews += (int)($ap['views'] ?? 0); }

$metaRows = [];
if ($occupation !== '')  { $metaRows[] = ['icon' => 'fas fa-briefcase',       'label' => 'পেশা',            'value' => $occupation]; }
if ($education !== '')   { $metaRows[] = ['icon' => 'fas fa-graduation-cap',  'label' => 'শিক্ষাগত যোগ্যতা', 'value' => $education]; }
if ($institution !== '') { $metaRows[] = ['icon' => 'fas fa-school',          'label' => 'প্রতিষ্ঠান',       'value' => $institution]; }
if ($address !== '')     { $metaRows[] = ['icon' => 'fas fa-location-dot',    'label' => 'ঠিকানা',           'value' => $address]; }
?>

<style>
    .pa-wrap { background: #f6f8fb; padding: 34px 0 60px; }
    .pa-inner { max-width: 1240px; margin: 0 auto; padding: 0 20px; }
    .pa-hero { background: #ffffff; border: 1px solid #e6ebf2; border-radius: 22px; padding: 26px; box-shadow: 0 16px 40px rgba(15,23,42,0.05); display: flex; gap: 26px; align-items: flex-start; flex-wrap: wrap; }
    .pa-avatar-box { flex-shrink: 0; }
    .pa-avatar { width: 132px; height: 132px; border-radius: 50%; object-fit: cover; border: 4px solid #d1fae5; background: #f1f5f9; display: block; }
    .pa-main { flex: 1; min-width: 260px; }
    .pa-name { margin: 0 0 4px; font-size: 1.85rem; font-weight: 900; color: #0f172a; font-family: 'Hind Siliguri', sans-serif; line-height: 1.25; }
    .pa-handle { display: inline-flex; align-items: center; gap: 7px; background: #ecfdf5; color: #047857; border: 1px solid #a7f3d0; padding: 4px 12px; border-radius: 20px; font-size: 0.82rem; font-weight: 700; margin-bottom: 12px; }
    .pa-bio { margin: 0 0 16px; color: #475569; font-size: 0.98rem; line-height: 1.9; font-family: 'Hind Siliguri', sans-serif; white-space: pre-wrap; }
    .pa-stats { display: flex; gap: 10px; flex-wrap: wrap; margin-bottom: 16px; }
    .pa-stat { background: #f8fafc; border: 1px solid #e6ebf2; border-radius: 12px; padding: 9px 16px; min-width: 104px; }
    .pa-stat-num { font-size: 1.25rem; font-weight: 900; color: #0f172a; line-height: 1.1; }
    .pa-stat-lbl { font-size: 0.76rem; color: #64748b; font-weight: 700; }
    .pa-socials { display: flex; gap: 8px; flex-wrap: wrap; }
    .pa-social { width: 38px; height: 38px; border-radius: 10px; background: #f1f5f9; color: #334155; display: inline-flex; align-items: center; justify-content: center; font-size: 0.95rem; text-decoration: none; transition: 0.18s; }
    .pa-social:hover { background: #10b981; color: #ffffff; transform: translateY(-2px); }
    .pa-meta { margin-top: 22px; display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 12px; }
    .pa-meta-item { display: flex; gap: 12px; align-items: flex-start; background: #ffffff; border: 1px solid #e6ebf2; border-radius: 14px; padding: 13px 16px; }
    .pa-meta-icon { width: 34px; height: 34px; border-radius: 10px; background: #ecfdf5; color: #059669; display: flex; align-items: center; justify-content: center; flex-shrink: 0; font-size: 0.9rem; }
    .pa-meta-label { font-size: 0.75rem; color: #94a3b8; font-weight: 700; margin-bottom: 2px; }
    .pa-meta-value { font-size: 0.92rem; color: #1e293b; font-weight: 700; font-family: 'Hind Siliguri', sans-serif; word-break: break-word; }
    .pa-section-title { display: flex; align-items: center; gap: 10px; font-size: 1.25rem; font-weight: 900; color: #0f172a; margin: 34px 0 18px; font-family: 'Hind Siliguri', sans-serif; }
    .pa-section-title i { color: #10b981; }
    .pa-grid { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 18px; }
    .pa-card { background: #ffffff; border: 1px solid #e6ebf2; border-radius: 16px; overflow: hidden; text-decoration: none; display: flex; flex-direction: column; transition: 0.22s; }
    .pa-card:hover { transform: translateY(-5px); box-shadow: 0 18px 38px rgba(15,23,42,0.09); border-color: #a7f3d0; }
    .pa-card-img { width: 100%; height: 168px; object-fit: cover; background: #e2e8f0; display: block; }
    .pa-card-body { padding: 15px 16px 18px; display: flex; flex-direction: column; flex: 1; }
    .pa-card-cat { font-size: 0.72rem; font-weight: 800; color: #059669; text-transform: uppercase; letter-spacing: 0.4px; margin-bottom: 7px; }
    .pa-card-title { margin: 0 0 8px; font-size: 1rem; font-weight: 800; color: #0f172a; line-height: 1.55; font-family: 'Hind Siliguri', sans-serif; }
    .pa-card:hover .pa-card-title { color: #047857; }
    .pa-card-excerpt { margin: 0 0 12px; font-size: 0.84rem; color: #64748b; line-height: 1.75; font-family: 'Hind Siliguri', sans-serif; }
    .pa-card-date { margin-top: auto; font-size: 0.76rem; color: #94a3b8; font-weight: 700; display: flex; align-items: center; gap: 6px; }
    .pa-empty { background: #ffffff; border: 1px dashed #cbd5e1; border-radius: 16px; padding: 46px 24px; text-align: center; color: #94a3b8; font-family: 'Hind Siliguri', sans-serif; }
    .pa-empty i { font-size: 2rem; color: #cbd5e1; display: block; margin-bottom: 12px; }
    @media (max-width: 1024px) { .pa-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
    @media (max-width: 780px) {
        .pa-hero { padding: 20px; gap: 18px; }
        .pa-avatar { width: 96px; height: 96px; }
        .pa-name { font-size: 1.45rem; }
        .pa-meta { grid-template-columns: minmax(0, 1fr); }
        .pa-grid { grid-template-columns: minmax(0, 1fr); }
    }
</style>

<div class="pa-wrap">
    <div class="pa-inner">

        <div class="pa-hero">
            <div class="pa-avatar-box">
                <img class="pa-avatar" src="<?= htmlspecialchars($photo !== '' ? $photo : $avatarFallback) ?>"
                     alt="<?= htmlspecialchars($authorName) ?>"
                     onerror="this.src='<?= htmlspecialchars($avatarFallback) ?>'">
            </div>
            <div class="pa-main">
                <h1 class="pa-name"><?= htmlspecialchars($authorName) ?></h1>
                <?php if ($slug !== ''): ?>
                <div class="pa-handle"><i class="fas fa-at"></i> <?= htmlspecialchars($slug) ?></div>
                <?php endif; ?>

                <?php if ($bio !== ''): ?>
                <p class="pa-bio"><?= htmlspecialchars($bio) ?></p>
                <?php endif; ?>

                <div class="pa-stats">
                    <div class="pa-stat">
                        <div class="pa-stat-num"><?= (int)$postCount ?></div>
                        <div class="pa-stat-lbl">প্রকাশিত লেখা</div>
                    </div>
                    <div class="pa-stat">
                        <div class="pa-stat-num"><?= (int)$totalViews ?></div>
                        <div class="pa-stat-lbl">মোট পঠিত</div>
                    </div>
                </div>

                <?php if (!empty($activeSocials)): ?>
                <div class="pa-socials">
                    <?php foreach ($activeSocials as $s): ?>
                        <a class="pa-social" href="<?= htmlspecialchars($s['url']) ?>" target="_blank" rel="noopener nofollow" title="<?= htmlspecialchars($s['label']) ?>" aria-label="<?= htmlspecialchars($s['label']) ?>">
                            <i class="<?= $s['icon'] ?>"></i>
                        </a>
                    <?php endforeach; ?>
                </div>
                <?php endif; ?>

                <?php if (!empty($skillList)): ?>
                <div style="display:flex;gap:8px;flex-wrap:wrap;margin-top:14px;">
                    <?php foreach ($skillList as $sk): ?>
                        <span style="background:#eef2ff;color:#4338ca;border:1px solid #e0e7ff;padding:4px 11px;border-radius:20px;font-size:0.78rem;font-weight:700;font-family:'Hind Siliguri',sans-serif;"><?= htmlspecialchars($sk) ?></span>
                    <?php endforeach; ?>
                </div>
                <?php endif; ?>
            </div>
        </div>

        <?php if (!empty($metaRows)): ?>
        <div class="pa-meta">
            <?php foreach ($metaRows as $m): ?>
                <div class="pa-meta-item">
                    <div class="pa-meta-icon"><i class="<?= $m['icon'] ?>"></i></div>
                    <div>
                        <div class="pa-meta-label"><?= htmlspecialchars($m['label']) ?></div>
                        <div class="pa-meta-value"><?= htmlspecialchars($m['value']) ?></div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>

        <h2 class="pa-section-title"><i class="fas fa-pen-nib"></i> <?= htmlspecialchars($authorName) ?>-এর লেখা</h2>

        <?php if (empty($authorPosts)): ?>
            <div class="pa-empty">
                <i class="fas fa-file-lines"></i>
                এই লেখকের কোনো প্রকাশিত লেখা এখনো নেই।
            </div>
        <?php else: ?>
            <div class="pa-grid">
                <?php foreach ($authorPosts as $p):
                    $pTitle = trim((string)($p['title'] ?? ''));
                    $pSlug  = trim((string)($p['slug'] ?? ''));
                    $pImg   = trim((string)($p['featured_image'] ?? ''));
                    if ($pImg !== '' && strpos($pImg, 'http') !== 0) { $pImg = URLROOT . '/' . ltrim($pImg, '/'); }
                    $pExcerpt = trim((string)($p['excerpt'] ?? ''));
                    if (mb_strlen($pExcerpt) > 140) { $pExcerpt = mb_substr($pExcerpt, 0, 140) . '…'; }
                    $pDate = !empty($p['created_at']) ? date('d M Y', strtotime($p['created_at'])) : '';
                    $pLink = $pSlug !== '' ? URLROOT . '/post/' . rawurlencode($pSlug) : URLROOT;
                ?>
                <a class="pa-card" href="<?= htmlspecialchars($pLink) ?>">
                    <?php if ($pImg !== ''): ?>
                        <img class="pa-card-img" src="<?= htmlspecialchars($pImg) ?>" alt="<?= htmlspecialchars($pTitle) ?>" loading="lazy">
                    <?php else: ?>
                        <div class="pa-card-img" style="display:flex;align-items:center;justify-content:center;color:#94a3b8;font-size:1.8rem;"><i class="fas fa-image"></i></div>
                    <?php endif; ?>
                    <div class="pa-card-body">
                        <?php if (!empty($p['category_name'])): ?>
                            <div class="pa-card-cat"><?= htmlspecialchars($p['category_name']) ?></div>
                        <?php endif; ?>
                        <h3 class="pa-card-title"><?= htmlspecialchars($pTitle) ?></h3>
                        <?php if ($pExcerpt !== ''): ?>
                            <p class="pa-card-excerpt"><?= htmlspecialchars($pExcerpt) ?></p>
                        <?php endif; ?>
                        <div class="pa-card-date"><i class="far fa-calendar"></i> <?= htmlspecialchars($pDate) ?></div>
                    </div>
                </a>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

    </div>
</div>

<?php require APPROOT . '/Views/inc/footer.php'; ?>
