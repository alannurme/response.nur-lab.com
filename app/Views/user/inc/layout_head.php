<?php
/**
 * Standalone head/layout for the user panel (no public site navbar/footer).
 * Variables expected from the including view: $data, $panelTitle (optional).
 */
$__upSiteTitle   = (string)($data['settings']['site_title'] ?? 'RESPONSE WITH NUR-LAB');
$__upPageTitle   = isset($panelTitle) && $panelTitle !== '' ? (string)$panelTitle : 'ইউজার প্যানেল';
$__upFaviconRaw  = trim((string)($data['settings']['site_favicon'] ?? ''));
$__upFaviconUrl  = '';
if ($__upFaviconRaw !== '') {
    $__upFaviconUrl = preg_match('~^https?://~i', $__upFaviconRaw)
        ? $__upFaviconRaw
        : URLROOT . '/' . ltrim($__upFaviconRaw, '/');
}
$__upUser        = $data['user'] ?? [];
$__upUserName    = trim((string)($__upUser['name'] ?? ($_SESSION['user_name'] ?? '')));
if ($__upUserName === '') { $__upUserName = 'ব্যবহারকারী'; }
$__upAvatarRaw   = trim((string)($__upUser['avatar'] ?? ($_SESSION['user_avatar'] ?? '')));
$__upAvatarUrl   = $__upAvatarRaw !== ''
    ? $__upAvatarRaw
    : 'https://ui-avatars.com/api/?name=' . urlencode($__upUserName) . '&background=10b981&color=ffffff';
$__upIsPreview   = !empty($data['is_admin_preview']);
$__upLogoRaw     = trim((string)($data['settings']['site_logo'] ?? ''));
$__upLogoUrl     = '';
if ($__upLogoRaw !== '') {
    $__upLogoUrl = function_exists('resolve_setting_image')
        ? (string)resolve_setting_image($__upLogoRaw)
        : (preg_match('~^https?://~i', $__upLogoRaw) ? $__upLogoRaw : URLROOT . '/' . ltrim($__upLogoRaw, '/'));
}
if ($__upLogoUrl === '') { $__upLogoUrl = URLROOT . '/public/img/logo.png'; }
?>
<!DOCTYPE html>
<html lang="bn">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="referrer" content="strict-origin-when-cross-origin">
    <title><?= htmlspecialchars($__upPageTitle) ?> — <?= htmlspecialchars($__upSiteTitle) ?></title>
    <?php if ($__upFaviconUrl !== ''): ?>
        <link rel="icon" type="image/png" href="<?= htmlspecialchars($__upFaviconUrl) ?>">
    <?php else: ?>
        <link rel="icon" type="image/png" href="<?= URLROOT ?>/img/icon-192.png">
    <?php endif; ?>

    <!-- Google Fonts (Hind Siliguri + Noto Serif Bengali) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Hind+Siliguri:wght@400;500;600;700&family=Noto+Serif+Bengali:wght@400;600;700&display=swap" rel="stylesheet">
    <!-- Font Awesome 6 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css" integrity="sha512-Kc323vGBEqzTmouAECnVceyQqyqdsSiqLQISBL29aUW4U/M7pSPA/gEUZQqv1cwx4OnYxTxve5UMg5GT6L4JJg==" crossorigin="anonymous" referrerpolicy="no-referrer" />

    <style>
        *, *::before, *::after { box-sizing: border-box; }
        html { -webkit-text-size-adjust: 100%; }
        body { margin: 0; background: #f8fafc; color: #0f172a; font-family: 'Hind Siliguri', 'Noto Serif Bengali', system-ui, -apple-system, 'Segoe UI', sans-serif; font-size: 1rem; line-height: 1.6; }
        img { max-width: 100%; }
        .up-topbar { position: sticky; top: 0; z-index: 60; background: #ffffff; border-bottom: 1px solid #e2e8f0; box-shadow: 0 1px 3px rgba(15, 23, 42, 0.04); }
        .up-topbar-inner { max-width: 1600px; margin: 0 auto; padding: 10px 18px; display: flex; align-items: center; justify-content: space-between; gap: 12px; }
        .up-topbar-brand { display: flex; align-items: center; gap: 8px; text-decoration: none; color: #0f172a; font-weight: 800; font-size: 0.98rem; letter-spacing: 0.01em; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; min-width: 0; }
        .up-topbar-brand i { color: #10b981; }
        .up-topbar-logo { display: block; max-height: 42px; width: auto; object-fit: contain; }
        .up-topbar-user { display: flex; align-items: center; gap: 10px; min-width: 0; }
        .up-topbar-name { font-size: 0.88rem; font-weight: 700; color: #334155; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; max-width: 180px; }
        .up-topbar-avatar { width: 32px; height: 32px; border-radius: 50%; object-fit: cover; border: 1px solid #e2e8f0; background: #f1f5f9; flex-shrink: 0; }
        .up-topbar-links { display: flex; align-items: center; gap: 6px; flex-wrap: nowrap; }
        .up-topbar-link { display: inline-flex; align-items: center; gap: 5px; font-size: 0.82rem; font-weight: 700; text-decoration: none; color: #475569; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 999px; padding: 6px 12px; white-space: nowrap; transition: background 0.2s, color 0.2s, border-color 0.2s; }
        .up-topbar-link:hover { background: #f1f5f9; color: #0f172a; }
        .up-topbar-link.is-primary { background: #ecfdf5; border-color: #10b981; color: #065f46; }
        .up-topbar-link.is-primary:hover { background: #d1fae5; color: #065f46; }
        .up-topbar-link.is-danger { background: #fef2f2; border-color: #fecaca; color: #b91c1c; }
        .up-topbar-link.is-danger:hover { background: #fee2e2; color: #991b1b; }
        @media (max-width: 640px) {
            .up-topbar-inner { padding: 8px 12px; gap: 8px; }
            .up-topbar-link span.up-topbar-link-text { display: none; }
            .up-topbar-link { padding: 7px 9px; }
            .up-topbar-brand { font-size: 0.86rem; }
            .up-topbar-logo { max-height: 32px; }
        }
        @media (max-width: 480px) {
            .up-topbar-name { display: none; }
        }
    </style>
</head>
<body>
<div class="up-topbar">
    <div class="up-topbar-inner">
        <a class="up-topbar-brand" href="<?= URLROOT ?>">
            <img class="up-topbar-logo" src="<?= htmlspecialchars($__upLogoUrl) ?>" alt="<?= htmlspecialchars($__upSiteTitle) ?>"
                 onerror="this.onerror=null;this.style.display='none';this.nextElementSibling.style.display='inline-flex';">
            <span style="display:none; align-items:center; gap:8px;"><i class="fas fa-book-open-reader"></i> <?= htmlspecialchars($__upSiteTitle) ?></span>
        </a>
        <div class="up-topbar-user">
            <?php if ($__upIsPreview): ?>
                <span class="up-topbar-link" style="background: #fffbeb; border-color: #fcd34d; color: #92400e;"><i class="fas fa-eye"></i> <span class="up-topbar-link-text">প্রিভিউ</span></span>
            <?php endif; ?>
            <span class="up-topbar-name"><?= htmlspecialchars($__upUserName) ?></span>
            <img class="up-topbar-avatar" src="<?= htmlspecialchars($__upAvatarUrl) ?>" alt="<?= htmlspecialchars($__upUserName) ?>"
                 onerror="this.src='https://ui-avatars.com/api/?name=<?= urlencode($__upUserName) ?>&background=10b981&color=ffffff'">
            <div class="up-topbar-links">
                <a class="up-topbar-link" href="<?= URLROOT ?>"><i class="fas fa-house"></i> <span class="up-topbar-link-text">সাইটে ফিরে যান</span></a>
                <a class="up-topbar-link is-primary" href="<?= URLROOT ?>/user/panel"><i class="fas fa-gauge-high"></i> <span class="up-topbar-link-text">ইউজার প্যানেল</span></a>
                <?php if (!$__upIsPreview): ?>
                    <a class="up-topbar-link is-danger" href="<?= URLROOT ?>/user/logout"><i class="fas fa-right-from-bracket"></i> <span class="up-topbar-link-text">লগআউট</span></a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
