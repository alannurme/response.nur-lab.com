<?php require APPROOT . '/Views/inc/header.php'; ?>

<div style="min-height: 75vh; display: flex; align-items: center; justify-content: center; padding: 40px 16px; background: radial-gradient(circle at 50% 20%, #064e3b 0%, #022c22 100%); font-family: 'Hind Siliguri', sans-serif;">
    <div style="width: 100%; max-width: 440px; background: rgba(4, 47, 36, 0.92); border: 1px solid rgba(16, 185, 129, 0.35); border-radius: 18px; padding: 30px; box-shadow: 0 20px 45px rgba(0,0,0,0.45); color: #e2e8f0;">
        <div style="text-align: center; margin-bottom: 22px;">
            <div style="width: 56px; height: 56px; margin: 0 auto 12px; border-radius: 14px; background: rgba(16, 185, 129, 0.2); border: 1.5px solid #10b981; color: #34d399; display: flex; align-items: center; justify-content: center; font-size: 1.5rem;">
                <i class="fas fa-user-circle"></i>
            </div>
            <h2 style="margin: 0; font-size: 1.5rem; font-weight: 800; color: #ffffff;">ইউজার লগইন</h2>
            <p style="margin: 6px 0 0; font-size: 0.9rem; color: #a7f3d0;">আপনার ইমেইল অথবা ইউজারনেম ও পাসওয়ার্ড দিয়ে লগইন করুন</p>
        </div>

        <?php if (!empty($data['error'])): ?>
            <div style="background: rgba(239,68,68,0.2); border: 1px solid #ef4444; color: #fecaca; padding: 10px 14px; border-radius: 10px; margin-bottom: 16px; font-size: 0.9rem; font-weight: 600;">
                <i class="fas fa-exclamation-circle"></i> <?= htmlspecialchars($data['error']) ?>
            </div>
        <?php endif; ?>

        <?php if (!empty($data['success'])): ?>
            <div style="background: rgba(16,185,129,0.2); border: 1px solid #10b981; color: #a7f3d0; padding: 10px 14px; border-radius: 10px; margin-bottom: 16px; font-size: 0.9rem; font-weight: 600;">
                <i class="fas fa-check-circle"></i> <?= htmlspecialchars($data['success']) ?>
            </div>
        <?php endif; ?>

        <form action="<?= URLROOT ?>/user/login" method="POST">
            <?= csrf_field() ?>
            <input type="hidden" name="redirect" value="<?= htmlspecialchars($data['redirect'] ?? '') ?>">
            <div style="margin-bottom: 14px;">
                <label style="display: block; font-size: 0.88rem; font-weight: 700; color: #a7f3d0; margin-bottom: 6px;">ইমেইল অথবা ইউজারনেম *</label>
                <input type="text" name="identifier" required placeholder="email@example.com অথবা username" autocomplete="username" style="width: 100%; padding: 11px 14px; border-radius: 10px; border: 1px solid rgba(16,185,129,0.4); background: rgba(2,44,34,0.9); color: #ffffff; outline: none; box-sizing: border-box; font-family: 'Hind Siliguri', sans-serif;">
            </div>
            <div style="margin-bottom: 20px;">
                <label style="display: block; font-size: 0.88rem; font-weight: 700; color: #a7f3d0; margin-bottom: 6px;">পাসওয়ার্ড *</label>
                <input type="password" name="password" required placeholder="আপনার পাসওয়ার্ড" autocomplete="current-password" style="width: 100%; padding: 11px 14px; border-radius: 10px; border: 1px solid rgba(16,185,129,0.4); background: rgba(2,44,34,0.9); color: #ffffff; outline: none; box-sizing: border-box; font-family: 'Hind Siliguri', sans-serif;">
            </div>
            <button type="submit" style="width: 100%; padding: 12px; border-radius: 10px; border: none; background: linear-gradient(135deg, #10b981, #059669); color: #ffffff; font-weight: 800; font-size: 1rem; cursor: pointer; font-family: 'Hind Siliguri', sans-serif;">
                <i class="fas fa-sign-in-alt"></i> লগইন করুন
            </button>
        </form>

        <div style="text-align: center; margin-top: 18px; font-size: 0.9rem; color: #cbd5e1;">
            নতুন ব্যবহারকারী? <a href="<?= URLROOT ?>/user/register<?= !empty($data['redirect']) ? ('?redirect=' . urlencode($data['redirect'])) : '' ?>" style="color: #fef08a; font-weight: 700; text-decoration: underline;">অ্যাকাউন্ট তৈরি করুন</a>
        </div>
    </div>
</div>

<?php require APPROOT . '/Views/inc/footer.php'; ?>
