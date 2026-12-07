<?php require_once APPROOT . '/Views/admin/header.php'; ?>
<?php $c = $data['customer'] ?? []; ?>

<div style="max-width:560px; margin:0 auto; background:#fff; border:1px solid #e2e8f0; border-radius:14px; padding:24px;">
    <h3 style="margin:0 0 16px; color:#0f172a; font-weight:800;"><i class="fas fa-user-edit" style="color:#2563eb;"></i> ইউজার এডিট করুন</h3>
    <form method="POST">
        <?= csrf_field() ?>
        <div style="margin-bottom:12px;">
            <label style="display:block; font-weight:700; margin-bottom:4px;">নাম *</label>
            <input type="text" name="name" value="<?= htmlspecialchars($c['name'] ?? '') ?>" required style="width:100%; padding:9px 12px; border:1px solid #cbd5e1; border-radius:8px; box-sizing:border-box;">
        </div>
        <div style="margin-bottom:12px;">
            <label style="display:block; font-weight:700; margin-bottom:4px;">মোবাইল নম্বর *</label>
            <input type="text" name="phone" value="<?= htmlspecialchars($c['phone'] ?? '') ?>" required style="width:100%; padding:9px 12px; border:1px solid #cbd5e1; border-radius:8px; box-sizing:border-box;">
        </div>
        <div style="margin-bottom:12px;">
            <label style="display:block; font-weight:700; margin-bottom:4px;">ইমেইল</label>
            <input type="email" name="email" value="<?= htmlspecialchars($c['email'] ?? '') ?>" style="width:100%; padding:9px 12px; border:1px solid #cbd5e1; border-radius:8px; box-sizing:border-box;">
        </div>
        <div style="margin-bottom:12px;">
            <label style="display:block; font-weight:700; margin-bottom:4px;">নতুন পাসওয়ার্ড (পরিবর্তন না চাইলে খালি রাখুন)</label>
            <input type="password" name="password" style="width:100%; padding:9px 12px; border:1px solid #cbd5e1; border-radius:8px; box-sizing:border-box;">
        </div>
        <div style="margin-bottom:16px;">
            <label style="display:flex; align-items:center; gap:8px; font-weight:700; cursor:pointer;">
                <input type="checkbox" name="is_banned" value="1" <?= !empty($c['is_banned']) ? 'checked' : '' ?>>
                এই ইউজারকে ব্যান করুন
            </label>
        </div>
        <div style="display:flex; gap:10px;">
            <button type="submit" style="padding:10px 20px; border-radius:8px; background:#2563eb; color:#fff; border:none; font-weight:700; cursor:pointer;">আপডেট করুন</button>
            <a href="<?= URLROOT ?>/admin/site_users" style="padding:10px 20px; border-radius:8px; background:#f1f5f9; color:#334155; text-decoration:none; font-weight:700;">ফিরে যান</a>
        </div>
    </form>
</div>

<?php require_once APPROOT . '/Views/admin/footer.php'; ?>
