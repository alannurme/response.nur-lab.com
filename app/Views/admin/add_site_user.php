<?php require_once APPROOT . '/Views/admin/header.php'; ?>

<div style="max-width:560px; margin:0 auto; background:#fff; border:1px solid #e2e8f0; border-radius:14px; padding:24px;">
    <h3 style="margin:0 0 16px; color:#0f172a; font-weight:800;"><i class="fas fa-user-plus" style="color:#059669;"></i> নতুন ইউজার যোগ করুন</h3>
    <?php if (!empty($_SESSION['admin_user_error'])): ?>
        <div style="background:#fee2e2; color:#b91c1c; padding:10px 14px; border-radius:8px; margin-bottom:14px; font-weight:600;"><?= htmlspecialchars($_SESSION['admin_user_error']); unset($_SESSION['admin_user_error']); ?></div>
    <?php endif; ?>
    <form method="POST">
        <?= csrf_field() ?>
        <div style="margin-bottom:12px;">
            <label style="display:block; font-weight:700; margin-bottom:4px;">নাম *</label>
            <input type="text" name="name" required style="width:100%; padding:9px 12px; border:1px solid #cbd5e1; border-radius:8px; box-sizing:border-box;">
        </div>
        <div style="margin-bottom:12px;">
            <label style="display:block; font-weight:700; margin-bottom:4px;">মোবাইল নম্বর *</label>
            <input type="text" name="phone" required style="width:100%; padding:9px 12px; border:1px solid #cbd5e1; border-radius:8px; box-sizing:border-box;">
        </div>
        <div style="margin-bottom:12px;">
            <label style="display:block; font-weight:700; margin-bottom:4px;">ইমেইল</label>
            <input type="email" name="email" style="width:100%; padding:9px 12px; border:1px solid #cbd5e1; border-radius:8px; box-sizing:border-box;">
        </div>
        <div style="margin-bottom:16px;">
            <label style="display:block; font-weight:700; margin-bottom:4px;">পাসওয়ার্ড *</label>
            <input type="password" name="password" required style="width:100%; padding:9px 12px; border:1px solid #cbd5e1; border-radius:8px; box-sizing:border-box;">
        </div>
        <div style="display:flex; gap:10px;">
            <button type="submit" style="padding:10px 20px; border-radius:8px; background:#059669; color:#fff; border:none; font-weight:700; cursor:pointer;">সেভ করুন</button>
            <a href="<?= URLROOT ?>/admin/site_users" style="padding:10px 20px; border-radius:8px; background:#f1f5f9; color:#334155; text-decoration:none; font-weight:700;">ফিরে যান</a>
        </div>
    </form>
</div>

<?php require_once APPROOT . '/Views/admin/footer.php'; ?>
