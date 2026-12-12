<?php require APPROOT . '/Views/inc/header.php'; ?>

<div style="min-height: 75vh; display: flex; align-items: center; justify-content: center; padding: 40px 16px; background: radial-gradient(circle at 50% 20%, #064e3b 0%, #022c22 100%); font-family: 'Hind Siliguri', sans-serif;">
    <div style="width: 100%; max-width: 460px; background: rgba(4, 47, 36, 0.92); border: 1px solid rgba(16, 185, 129, 0.35); border-radius: 18px; padding: 30px; box-shadow: 0 20px 45px rgba(0,0,0,0.45); color: #e2e8f0;">
        <div style="text-align: center; margin-bottom: 22px;">
            <div style="width: 56px; height: 56px; margin: 0 auto 12px; border-radius: 14px; background: rgba(16, 185, 129, 0.2); border: 1.5px solid #10b981; color: #34d399; display: flex; align-items: center; justify-content: center; font-size: 1.5rem;">
                <i class="fas fa-envelope-circle-check"></i>
            </div>
            <h2 style="margin: 0; font-size: 1.4rem; font-weight: 800; color: #ffffff;">ইমেইল ভেরিফিকেশন</h2>
            <p style="margin: 8px 0 0; font-size: 0.9rem; color: #a7f3d0; line-height: 1.6;">
                <?= htmlspecialchars($data['email']) ?> ঠিকানায় পাঠানো ৬ সংখ্যার কোডটি নিচে লিখুন।
            </p>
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

        <form action="<?= URLROOT ?>/user/verify" method="POST">
            <?= csrf_field() ?>
            <div style="margin-bottom: 18px;">
                <label style="display: block; font-size: 0.88rem; font-weight: 700; color: #a7f3d0; margin-bottom: 6px;">ভেরিফিকেশন কোড *</label>
                <input type="text" name="code" required inputmode="numeric" autocomplete="one-time-code" maxlength="6" pattern="[0-9]{6}"
                       placeholder="123456"
                       style="width: 100%; padding: 14px; border-radius: 12px; border: 1px solid rgba(16,185,129,0.45); background: rgba(2,44,34,0.9); color: #ffffff; outline: none; box-sizing: border-box; text-align: center; font-size: 1.6rem; letter-spacing: 10px; font-weight: 800;">
                <div style="font-size: 0.8rem; color: #94a3b8; margin-top: 6px;">কোডের মেয়াদ ১৫ মিনিট।</div>
            </div>
            <button type="submit" style="width: 100%; padding: 12px; border-radius: 10px; border: none; background: linear-gradient(135deg, #10b981, #059669); color: #ffffff; font-weight: 800; font-size: 1rem; cursor: pointer;">
                <i class="fas fa-check"></i> ভেরিফাই করে অ্যাকাউন্ট খুলুন
            </button>
        </form>

        <form action="<?= URLROOT ?>/user/resend_code" method="POST" style="margin-top: 12px;">
            <?= csrf_field() ?>
            <button type="submit" style="width: 100%; padding: 10px; border-radius: 10px; border: 1px solid rgba(16,185,129,0.5); background: transparent; color: #a7f3d0; font-weight: 700; font-size: 0.9rem; cursor: pointer;">
                <i class="fas fa-rotate-right"></i> আবার কোড পাঠান
            </button>
        </form>

        <div style="text-align: center; margin-top: 18px; font-size: 0.9rem; color: #cbd5e1;">
            <a href="<?= URLROOT ?>/user/register" style="color: #fef08a; font-weight: 700; text-decoration: underline;">ভিন্ন তথ্য দিয়ে আবার রেজিস্টার করুন</a>
        </div>
    </div>
</div>

<?php require APPROOT . '/Views/inc/footer.php'; ?>
