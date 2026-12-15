<?php require APPROOT . '/Views/inc/header.php'; ?>

<div style="min-height: 75vh; display: flex; align-items: center; justify-content: center; padding: 40px 16px; background: radial-gradient(circle at 50% 20%, #064e3b 0%, #022c22 100%); font-family: 'Hind Siliguri', sans-serif;">
    <div style="width: 100%; max-width: 460px; background: rgba(4, 47, 36, 0.92); border: 1px solid rgba(16, 185, 129, 0.35); border-radius: 18px; padding: 30px; box-shadow: 0 20px 45px rgba(0,0,0,0.45); color: #e2e8f0;">
        <div style="text-align: center; margin-bottom: 22px;">
            <div style="width: 56px; height: 56px; margin: 0 auto 12px; border-radius: 14px; background: rgba(16, 185, 129, 0.2); border: 1.5px solid #10b981; color: #34d399; display: flex; align-items: center; justify-content: center; font-size: 1.5rem;">
                <i class="fas fa-user-plus"></i>
            </div>
            <h2 style="margin: 0; font-size: 1.5rem; font-weight: 800; color: #ffffff;">নতুন অ্যাকাউন্ট তৈরি করুন</h2>
            <p style="margin: 6px 0 0; font-size: 0.9rem; color: #a7f3d0;">বুকমার্ক, নোট এবং হিফয অগ্রগতি সব ডিভাইসে সংরক্ষণ করুন</p>
        </div>

        <?php if (!empty($data['error'])): ?>
            <div style="background: rgba(239,68,68,0.2); border: 1px solid #ef4444; color: #fecaca; padding: 10px 14px; border-radius: 10px; margin-bottom: 16px; font-size: 0.9rem; font-weight: 600;">
                <i class="fas fa-exclamation-circle"></i> <?= htmlspecialchars($data['error']) ?>
            </div>
        <?php endif; ?>

        <form action="<?= URLROOT ?>/user/register" method="POST">
            <?= csrf_field() ?>
            <input type="hidden" name="redirect" value="<?= htmlspecialchars($data['redirect'] ?? '') ?>">
            <div style="margin-bottom: 13px;">
                <label style="display: block; font-size: 0.88rem; font-weight: 700; color: #a7f3d0; margin-bottom: 5px;">আপনার নাম *</label>
                <input type="text" name="name" required placeholder="পূর্ণ নাম" value="<?= htmlspecialchars($_POST['name'] ?? '') ?>" style="width: 100%; padding: 10px 14px; border-radius: 10px; border: 1px solid rgba(16,185,129,0.4); background: rgba(2,44,34,0.9); color: #ffffff; outline: none; box-sizing: border-box;">
            </div>
            <div style="margin-bottom: 13px;">
                <label style="display: block; font-size: 0.88rem; font-weight: 700; color: #a7f3d0; margin-bottom: 5px;">ইউজারনেম (Username) *</label>
                <input type="text" name="username" required minlength="3" maxlength="40" pattern="[a-zA-Z0-9_-]+" placeholder="যেমন: abdullah_99 (ইংরেজি অক্ষর ও সংখ্যা)" value="<?= htmlspecialchars($_POST['username'] ?? '') ?>" oninput="this.value = this.value.toLowerCase().replace(/[^a-z0-9_-]+/g, '');" style="width: 100%; padding: 10px 14px; border-radius: 10px; border: 1px solid rgba(16,185,129,0.4); background: rgba(2,44,34,0.9); color: #ffffff; outline: none; box-sizing: border-box;">
            </div>
            <div style="margin-bottom: 13px;">
                <label style="display: block; font-size: 0.88rem; font-weight: 700; color: #a7f3d0; margin-bottom: 5px;">ইমেইল ঠিকানা *</label>
                <input type="email" name="email" required placeholder="email@example.com" autocomplete="email" value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" style="width: 100%; padding: 10px 14px; border-radius: 10px; border: 1px solid rgba(16,185,129,0.4); background: rgba(2,44,34,0.9); color: #ffffff; outline: none; box-sizing: border-box;">
                <?php if (!empty($data['verify_on'])): ?>
                    <div style="font-size: 0.8rem; color: #6ee7b7; margin-top: 5px;"><i class="fas fa-envelope-circle-check"></i> এই ইমেইলে একটি ৬ সংখ্যার ভেরিফিকেশন কোড পাঠানো হবে। কোড ছাড়া রেজিস্ট্রেশন সম্পন্ন হবে না।</div>
                <?php endif; ?>
            </div>
            <div style="margin-bottom: 20px;">
                <label style="display: block; font-size: 0.88rem; font-weight: 700; color: #a7f3d0; margin-bottom: 5px;">পাসওয়ার্ড (কমপক্ষে ৪ অক্ষর) *</label>
                <input type="password" name="password" required minlength="4" placeholder="পাসওয়ার্ড দিন" autocomplete="new-password" style="width: 100%; padding: 10px 14px; border-radius: 10px; border: 1px solid rgba(16,185,129,0.4); background: rgba(2,44,34,0.9); color: #ffffff; outline: none; box-sizing: border-box;">
            </div>
            <button type="submit" style="width: 100%; padding: 12px; border-radius: 10px; border: none; background: linear-gradient(135deg, #10b981, #059669); color: #ffffff; font-weight: 800; font-size: 1rem; cursor: pointer;">
                <i class="fas fa-user-check"></i> রেজিস্টার করুন
            </button>
        </form>

        <div style="text-align: center; margin-top: 18px; font-size: 0.9rem; color: #cbd5e1;">
            আগে থেকেই অ্যাকাউন্ট আছে? <a href="<?= URLROOT ?>/user/login<?= !empty($data['redirect']) ? ('?redirect=' . urlencode($data['redirect'])) : '' ?>" style="color: #fef08a; font-weight: 700; text-decoration: underline;">লগইন করুন</a>
        </div>
    </div>
</div>

<?php require APPROOT . '/Views/inc/footer.php'; ?>
