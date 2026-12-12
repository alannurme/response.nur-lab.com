<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign in | <?= $data['settings']['site_title'] ?? 'RESPONSE WITH NUR-LAB' ?></title>
    <!-- Fonts & Icons -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Outfit:wght@500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css" integrity="sha512-Kc323vGBEqzTmouAECnVceyQqyqdsSiqLQISBL29aUW4U/M7pSPA/gEUZQqv1cwx4OnYxTxve5UMg5GT6L4JJg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free@6.6.0/css/all.min.css">
    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v6.6.0/css/all.css">
    <style>
        :root {
            --primary: #10b981;
            --primary-glow: rgba(16, 185, 129, 0.4);
            --bg-dark: #050b14;
            --card-bg: rgba(10, 18, 34, 0.72);
            --card-border: rgba(255, 255, 255, 0.12);
            --input-bg: rgba(255, 255, 255, 0.05);
            --input-border: rgba(255, 255, 255, 0.12);
            --text-main: #f8fafc;
            --text-muted: #94a3b8;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body { 
            display: flex; 
            align-items: center; 
            justify-content: center; 
            min-height: 100vh; 
            background-color: var(--bg-dark);
            font-family: 'Plus Jakarta Sans', sans-serif;
            color: var(--text-main);
            position: relative;
            overflow: hidden;
        }

        /* Canvas Animation Background */
        #islamicCanvas {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            z-index: 1;
            pointer-events: none;
        }

        /* Floating Glowing Crescent & Stars Animation */
        .crescent-orb {
            position: absolute;
            top: 8%;
            right: 12%;
            width: 140px;
            height: 140px;
            border-radius: 50%;
            box-shadow: -18px 18px 0 0 rgba(16, 185, 129, 0.25);
            filter: blur(2px);
            z-index: 2;
            animation: floatCrescent 8s ease-in-out infinite alternate;
            pointer-events: none;
        }

        .crescent-orb-glow {
            position: absolute;
            top: 5%;
            right: 10%;
            width: 250px;
            height: 250px;
            background: radial-gradient(circle, rgba(16, 185, 129, 0.15) 0%, transparent 70%);
            border-radius: 50%;
            filter: blur(40px);
            z-index: 1;
            pointer-events: none;
            animation: pulseGlow 6s ease-in-out infinite alternate;
        }

        @keyframes floatCrescent {
            0% { transform: translateY(0) rotate(0deg); }
            100% { transform: translateY(-20px) rotate(-10deg); }
        }

        @keyframes pulseGlow {
            0% { opacity: 0.5; transform: scale(0.9); }
            100% { opacity: 1; transform: scale(1.15); }
        }

        /* Dynamic Rotating Arabesque Ring */
        .sky-aura {
            position: absolute;
            width: 760px;
            height: 760px;
            border-radius: 50%;
            border: 1px solid rgba(16, 185, 129, 0.12);
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            pointer-events: none;
            box-shadow: 0 0 120px rgba(16, 185, 129, 0.08);
            z-index: 2;
            animation: rotateAura 60s linear infinite;
        }

        .sky-aura::after {
            content: '';
            position: absolute;
            inset: -40px;
            border-radius: 50%;
            border: 1px dashed rgba(255, 255, 255, 0.08);
        }

        @keyframes rotateAura {
            0% { transform: translate(-50%, -50%) rotate(0deg); }
            100% { transform: translate(-50%, -50%) rotate(360deg); }
        }

        /* Top Left Brand Logo */
        .top-brand {
            position: absolute;
            top: 2rem;
            left: 2.5rem;
            display: flex;
            align-items: center;
            gap: 10px;
            font-family: 'Outfit', sans-serif;
            font-size: 1.25rem;
            font-weight: 800;
            color: #ffffff;
            z-index: 20;
            text-decoration: none;
        }

        .top-brand-icon {
            width: 34px;
            height: 34px;
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.2);
            color: #ffffff;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.95rem;
            backdrop-filter: blur(10px);
        }

        .login-wrapper {
            width: 100%;
            max-width: 440px;
            padding: 1.5rem;
            position: relative;
            z-index: 10;
            animation: slideUp 0.7s cubic-bezier(0.16, 1, 0.3, 1);
        }

        .login-card {
            background: var(--card-bg);
            border: 1.5px solid var(--card-border);
            border-radius: 36px;
            padding: 3rem 2.5rem;
            box-shadow: 0 30px 70px -15px rgba(0, 0, 0, 0.6),
                        0 0 0 1px rgba(255, 255, 255, 0.05),
                        inset 0 1px 1px rgba(255, 255, 255, 0.15);
            backdrop-filter: blur(28px);
            -webkit-backdrop-filter: blur(28px);
            text-align: center;
        }

        /* Top Icon Container */
        .icon-box {
            min-height: 64px;
            padding: 10px 24px;
            background: rgba(255, 255, 255, 0.95);
            border-radius: 20px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 1.5rem;
            box-shadow: 0 12px 35px rgba(0, 0, 0, 0.3), 0 0 0 1px rgba(255, 255, 255, 0.2);
            color: #0f172a;
            font-size: 1.25rem;
            transition: transform 0.3s cubic-bezier(0.34, 1.56, 0.64, 1);
            max-width: 90%;
        }

        .icon-box:hover {
            transform: translateY(-2px) scale(1.02);
        }

        .icon-box img {
            max-height: 46px;
            max-width: 240px;
            width: auto;
            object-fit: contain;
            display: block;
        }

        .login-card h2 {
            font-family: 'Outfit', sans-serif;
            font-size: 1.65rem;
            font-weight: 700;
            color: #ffffff;
            margin-bottom: 0.4rem;
            letter-spacing: -0.3px;
        }

        .login-card p.subtitle {
            font-size: 0.875rem;
            color: var(--text-muted);
            line-height: 1.5;
            margin-bottom: 2rem;
            font-weight: 400;
        }

        .error-container {
            background: rgba(239, 68, 68, 0.15);
            border: 1px solid rgba(239, 68, 68, 0.3);
            color: #fca5a5;
            padding: 0.85rem 1.1rem;
            border-radius: 14px;
            margin-bottom: 1.5rem;
            font-size: 0.85rem;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 10px;
            text-align: left;
        }

        .form-field {
            margin-bottom: 1.1rem;
            text-align: left;
        }

        .input-group {
            position: relative;
            display: flex;
            align-items: center;
        }

        .input-group i.field-icon {
            position: absolute;
            left: 1.2rem;
            color: #64748b;
            font-size: 0.95rem;
            pointer-events: none;
            z-index: 2;
        }

        .input-group input {
            width: 100%;
            background: var(--input-bg) !important;
            border: 1.5px solid var(--input-border) !important;
            color: #ffffff !important;
            padding: 0.95rem 2.8rem 0.95rem 3rem !important;
            border-radius: 16px !important;
            font-size: 0.925rem !important;
            font-family: inherit;
            transition: all 0.25s ease !important;
        }

        .input-group input::placeholder {
            color: #64748b;
            font-weight: 400;
        }

        .input-group input:focus {
            border-color: rgba(255, 255, 255, 0.3) !important;
            box-shadow: 0 0 0 4px rgba(255, 255, 255, 0.08) !important;
            background: rgba(255, 255, 255, 0.08) !important;
            outline: none;
        }

        .toggle-pwd {
            position: absolute;
            right: 1.1rem;
            background: none;
            border: none;
            color: #64748b;
            cursor: pointer;
            padding: 4px;
            font-size: 0.95rem;
            transition: color 0.2s ease;
            z-index: 2;
        }

        .toggle-pwd:hover {
            color: #ffffff;
        }

        .forgot-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-top: 0.5rem;
            margin-bottom: 1.5rem;
            user-select: none;
        }

        .remember-label {
            display: inline-flex;
            align-items: center;
            gap: 0.55rem;
            cursor: pointer;
            color: var(--text-muted);
            font-size: 0.85rem;
            font-weight: 500;
            transition: color 0.2s ease;
        }

        .remember-label:hover {
            color: #ffffff;
        }

        .remember-checkbox {
            appearance: none;
            -webkit-appearance: none;
            width: 17px;
            height: 17px;
            border: 1.5px solid var(--input-border);
            border-radius: 5px;
            background: var(--input-bg);
            cursor: pointer;
            outline: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            position: relative;
            transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
            flex-shrink: 0;
            margin: 0;
        }

        .remember-checkbox:hover {
            border-color: rgba(255, 255, 255, 0.35);
            background: rgba(255, 255, 255, 0.08);
        }

        .remember-checkbox:checked {
            background: var(--primary);
            border-color: var(--primary);
            box-shadow: 0 0 10px var(--primary-glow);
        }

        .remember-checkbox:checked::after {
            content: '';
            width: 4px;
            height: 8px;
            border: solid #ffffff;
            border-width: 0 2px 2px 0;
            transform: rotate(45deg);
            margin-top: -2px;
        }

        .remember-checkbox:focus-visible {
            box-shadow: 0 0 0 3px var(--primary-glow);
        }

        .forgot-pass {
            font-size: 0.85rem;
            color: var(--text-muted);
            text-decoration: none;
            font-weight: 500;
            transition: color 0.2s ease;
        }

        .forgot-pass:hover {
            color: #ffffff;
        }

        .btn-submit {
            width: 100%;
            background: #ffffff;
            color: #0f172a;
            border: none;
            padding: 1rem;
            font-size: 0.975rem;
            font-weight: 800;
            border-radius: 16px;
            cursor: pointer;
            transition: all 0.25s ease;
            box-shadow: 0 10px 30px rgba(255, 255, 255, 0.15);
            font-family: 'Outfit', sans-serif;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }

        .btn-submit:hover {
            background: #f8fafc;
            transform: translateY(-2px);
            box-shadow: 0 14px 35px rgba(255, 255, 255, 0.25);
        }

        .btn-submit:active {
            transform: translateY(0);
        }

        .divider {
            display: flex;
            align-items: center;
            gap: 12px;
            margin: 1.75rem 0 1.5rem;
        }

        .divider::before, .divider::after {
            content: '';
            flex: 1;
            height: 1px;
            background: rgba(255, 255, 255, 0.12);
        }

        .divider span {
            font-size: 0.775rem;
            color: var(--text-muted);
            font-weight: 500;
        }

        .quick-actions {
            display: flex;
            justify-content: center;
            gap: 14px;
        }

        .action-btn {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            background: rgba(255, 255, 255, 0.05);
            border: 1.5px solid rgba(255, 255, 255, 0.1);
            padding: 0.75rem;
            border-radius: 16px;
            color: #ffffff;
            text-decoration: none;
            font-size: 1.1rem;
            transition: all 0.25s ease;
        }

        .action-btn:hover {
            background: rgba(255, 255, 255, 0.12);
            border-color: rgba(255, 255, 255, 0.25);
            transform: translateY(-2px);
        }

        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(24px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* ---------- Mobile / Tablet Responsive ---------- */
        @media (max-width: 768px) {
            .top-brand {
                top: 1.25rem;
                left: 1.25rem;
                font-size: 1.05rem;
            }
            .login-wrapper {
                max-width: 100%;
                padding: 1rem;
            }
            .login-card {
                padding: 2.25rem 1.5rem;
                border-radius: 26px;
            }
            .sky-aura {
                width: 460px;
                height: 460px;
            }
            .crescent-orb {
                width: 96px;
                height: 96px;
                right: 6%;
            }
            .crescent-orb-glow {
                width: 170px;
                height: 170px;
                right: 4%;
            }
        }

        @media (max-width: 480px) {
            .top-brand {
                top: .9rem;
                left: .9rem;
                font-size: .95rem;
                gap: 8px;
            }
            .top-brand-icon {
                width: 30px;
                height: 30px;
            }
            .login-wrapper { padding: .75rem; }
            .login-card {
                padding: 1.75rem 1.15rem;
                border-radius: 22px;
            }
            .icon-box {
                min-height: 54px;
                padding: 8px 16px;
                margin-bottom: 1.1rem;
            }
            .icon-box img { max-height: 38px; max-width: 190px; }
            .sky-aura { display: none; }
            .crescent-orb, .crescent-orb-glow { display: none; }
            .quick-actions { gap: 10px; }
            .action-btn { padding: .65rem; font-size: 1rem; }
        }
    </style>
</head>
<body>

    <!-- Canvas Animated Islamic Pattern Background -->
    <canvas id="islamicCanvas"></canvas>
    <div class="crescent-orb-glow"></div>
    <div class="crescent-orb"></div>

    <!-- Top Left Brand Badge -->
    <a href="<?= URLROOT ?>" class="top-brand">
        <div class="top-brand-icon">
            <i class="fas fa-kaaba"></i>
        </div>
        <span><?= $data['settings']['site_title'] ?? 'Response' ?></span>
    </a>

    <div class="sky-aura"></div>

    <div class="login-wrapper">
        <div class="login-card">
            <div class="icon-box">
                <?php if (!empty($data['settings']['site_logo'])): ?>
                    <img src="<?= resolve_setting_image($data['settings']['site_logo']) ?>" alt="Logo">
                <?php else: ?>
                    <i class="fas fa-arrow-right-to-bracket"></i>
                <?php endif; ?>
            </div>

            <h2>অ্যাডমিন লগইন</h2>
            <p class="subtitle">সম্পাদক ও অ্যাডমিন প্যানেলে প্রবেশ করতে আপনার ইউজারনেম ও পাসওয়ার্ড দিয়ে লগইন করুন।</p>

            <?php 
                $err = $error ?? ($data['error'] ?? null);
                if($err): 
            ?>
                <div class="error-container">
                    <i class="fas fa-circle-exclamation"></i>
                    <span><?= $err ?></span>
                </div>
            <?php endif; ?>

            <form action="<?= base_url('admin/login') ?>" method="POST">
                        <?= csrf_field() ?>
                <div class="form-field">
                    <div class="input-group">
                        <i class="fas fa-envelope field-icon"></i>
                        <input type="text" name="username" id="username" required placeholder="Email or Username" autocomplete="username">
                    </div>
                </div>

                <div class="form-field">
                    <div class="input-group">
                        <i class="fas fa-lock field-icon"></i>
                        <input type="password" name="password" id="password" required placeholder="Password" autocomplete="current-password">
                        <button type="button" class="toggle-pwd" onclick="togglePassword()">
                            <i class="fas fa-eye-slash" id="eyeIcon"></i>
                        </button>
                    </div>
                </div>

                <div class="forgot-row">
                    <label class="remember-label" for="remember">
                        <input type="checkbox" name="remember" id="remember" value="1" class="remember-checkbox" checked>
                        <span>Remember me</span>
                    </label>
                    <a href="javascript:void(0)" onclick="showForgotModal()" class="forgot-pass">Forgot password?</a>
                </div>

                <button type="submit" class="btn-submit">
                    Get Started
                </button>
            </form>
        </div>
    </div>

    <!-- Forgot Password Modal -->
    <div id="forgotModal" style="display: none; position: fixed; inset: 0; background: rgba(4, 8, 20, 0.85); z-index: 1000; align-items: center; justify-content: center; backdrop-filter: blur(16px);">
        <div style="background: rgba(13, 22, 42, 0.95); border: 1.5px solid rgba(255,255,255,0.15); padding: 2.5rem 2.25rem; border-radius: 32px; max-width: 400px; width: 90%; text-align: center; color: #ffffff; box-shadow: 0 30px 60px rgba(0,0,0,0.7);">
            <div style="width: 60px; height: 60px; background: rgba(255, 255, 255, 0.08); border-radius: 20px; display: flex; align-items: center; justify-content: center; margin: 0 auto 1.25rem; color: #ffffff; font-size: 1.25rem; border: 1px solid rgba(255,255,255,0.15);">
                <i class="fas fa-shield-halved"></i>
            </div>
            <h3 style="margin: 0 0 8px 0; font-family: 'Outfit', sans-serif; font-size: 1.35rem; font-weight: 700; color: #ffffff;">Password Recovery</h3>
            <p style="color: #94a3b8; font-size: 0.9rem; line-height: 1.5; margin-bottom: 1.5rem;">
                নিরাপত্তাজনিত কারণে অ্যাডমিন পাসওয়ার্ড রিসেট করতে অনুগ্রহ করে প্রধান সিস্টেমে যোগাযোগ করুন।
            </p>
            <div style="display: flex; flex-direction: column; gap: 10px;">
                <a href="https://wa.me/<?= preg_replace('/[^0-9]/', '', $data['settings']['contact_phone'] ?? '') ?>?text=<?= urlencode('আসসালামু আলাইকুম, আমি অ্যাডমিন প্যানেলের পাসওয়ার্ড ভুলে গেছি। দয়া করে রিসেট করতে সাহায্য করুন।') ?>" target="_blank" style="background: #ffffff; color: #0f172a; padding: 13px; border-radius: 16px; text-decoration: none; font-weight: 700; display: flex; align-items: center; justify-content: center; gap: 10px; font-size: 0.925rem; box-shadow: 0 6px 20px rgba(255, 255, 255, 0.15);">
                    <i class="fab fa-whatsapp" style="color: #22c55e; font-size: 1.1rem;"></i> হোয়াটসঅ্যাপে যোগাযোগ
                </a>
                <button onclick="closeForgotModal()" style="background: rgba(255, 255, 255, 0.05); border: 1px solid rgba(255, 255, 255, 0.15); color: #ffffff; padding: 12px; border-radius: 16px; cursor: pointer; font-weight: 600; font-size: 0.9rem; transition: all 0.2s;">বন্ধ করুন</button>
            </div>
        </div>
    </div>

    <script>
    function togglePassword() {
        const passwordInput = document.getElementById('password');
        const eyeIcon = document.getElementById('eyeIcon');
        if (passwordInput.type === 'password') {
            passwordInput.type = 'text';
            eyeIcon.classList.remove('fa-eye-slash');
            eyeIcon.classList.add('fa-eye');
        } else {
            passwordInput.type = 'password';
            eyeIcon.classList.remove('fa-eye');
            eyeIcon.classList.add('fa-eye-slash');
        }
    }

    function showForgotModal() {
        document.getElementById('forgotModal').style.display = 'flex';
    }
    
    function closeForgotModal() {
        document.getElementById('forgotModal').style.display = 'none';
    }

    /* ----------------------------------------------------
       Islamic Geometric Pattern Canvas Animation
       ---------------------------------------------------- */
    const canvas = document.getElementById('islamicCanvas');
    const ctx = canvas.getContext('2d');
    let width, height;
    let rotationAngle = 0;
    let particles = [];

    function resizeCanvas() {
        width = canvas.width = window.innerWidth;
        height = canvas.height = window.innerHeight;
    }

    window.addEventListener('resize', resizeCanvas);
    resizeCanvas();

    // Create glowing star particles
    for (let i = 0; i < 45; i++) {
        particles.push({
            x: Math.random() * width,
            y: Math.random() * height,
            radius: Math.random() * 1.5 + 0.5,
            alpha: Math.random() * 0.5 + 0.2,
            speed: Math.random() * 0.3 + 0.1
        });
    }

    function drawEightPointStar(cx, cy, spikes, outerRadius, innerRadius) {
        let rot = Math.PI / 2 * 3;
        let x = cx;
        let y = cy;
        let step = Math.PI / spikes;

        ctx.beginPath();
        ctx.moveTo(cx, cy - outerRadius);
        for (let i = 0; i < spikes; i++) {
            x = cx + Math.cos(rot) * outerRadius;
            y = cy + Math.sin(rot) * outerRadius;
            ctx.lineTo(x, y);
            rot += step;

            x = cx + Math.cos(rot) * innerRadius;
            y = cy + Math.sin(rot) * innerRadius;
            ctx.lineTo(x, y);
            rot += step;
        }
        ctx.lineTo(cx, cy - outerRadius);
        ctx.closePath();
    }

    function animate() {
        ctx.clearRect(0, 0, width, height);

        // Render Floating Particles
        particles.forEach(p => {
            p.y -= p.speed;
            if (p.y < 0) p.y = height;
            ctx.beginPath();
            ctx.arc(p.x, p.y, p.radius, 0, Math.PI * 2);
            ctx.fillStyle = `rgba(16, 185, 129, ${p.alpha})`;
            ctx.fill();
        });

        // Render Islamic Geometric Grid Patterns
        rotationAngle += 0.0008;
        const spacing = 180;
        const cols = Math.ceil(width / spacing) + 2;
        const rows = Math.ceil(height / spacing) + 2;

        for (let r = -1; r < rows; r++) {
            for (let c = -1; c < cols; c++) {
                const cx = c * spacing + (r % 2 === 0 ? 0 : spacing / 2);
                const cy = r * spacing * 0.866;

                ctx.save();
                ctx.translate(cx, cy);
                ctx.rotate((r + c) % 2 === 0 ? rotationAngle : -rotationAngle);

                // Outer Emerald Star Lattice Line
                ctx.strokeStyle = 'rgba(16, 185, 129, 0.07)';
                ctx.lineWidth = 1;
                drawEightPointStar(0, 0, 8, 48, 24);
                ctx.stroke();

                // Inner Delicate Geometric Star
                ctx.strokeStyle = 'rgba(255, 255, 255, 0.04)';
                drawEightPointStar(0, 0, 8, 28, 14);
                ctx.stroke();

                ctx.restore();
            }
        }

        requestAnimationFrame(animate);
    }

    animate();
    </script>
</body>
</html>
