<?php
/**
 * কুরআন ও হাদিস পেজের জন্য শেয়ার্ড লাইট মোড টগল।
 * পেজের শুরুতে (header require-এর ঠিক পরে) ইনক্লুড করতে হবে।
 *
 * ডিফল্ট থিম: ডার্ক (বর্তমান ডিজাইন অপরিবর্তিত থাকে)।
 * লাইট মোডে DOM-ভিত্তিক থিম ট্রান্সফর্মার প্রতিটি এলিমেন্টের
 * ইনলাইন ব্যাকগ্রাউন্ড/টেক্সট/বর্ডার রঙ হিসাব করে সম্পূর্ণ পেজ লাইট করে।
 */
?>
<style id="qLightStyles">
/* ---------- Toggle button (top banner, compact) ---------- */
#qLightToggle {
    display: inline-flex; align-items: center; gap: 6px; flex-shrink: 0;
    background: rgba(16, 185, 129, 0.2); color: #a7f3d0;
    border: 1px solid rgba(52, 211, 153, 0.45);
    border-radius: 8px; padding: 5px 10px; cursor: pointer;
    font-family: 'Hind Siliguri', sans-serif; font-size: .76rem; font-weight: 700;
    line-height: 1.35; white-space: nowrap; transition: background .2s, color .2s;
}
#qLightToggle:hover { background: rgba(16, 185, 129, 0.34); color: #d1fae5; }
/* JS উপরের বারে না নেওয়া পর্যন্ত লেআউটে জায়গা না নিক */
#qLightToggle:not([data-moved]) { position: absolute; left: -9999px; top: 0; }
#qLightToggle i { font-size: .74rem; }
html.q-light #qLightToggle {
    background: #eef2f6; color: #0f172a; border-color: #cfe0d8;
}
html.q-light #qLightToggle:hover { background: #e2e8f0; }
@media (max-width: 600px) {
    #qLightToggle { padding: 4px 8px; font-size: .72rem; gap: 5px; }
    #qLightToggle span { display: none; }
    #qLightToggle i { font-size: .85rem; }
}

/* ---------- First-paint fallback (JS পরে বিস্তারিত ঠিক করে) ---------- */
html.q-light { background: #eef6f1; }
html.q-light body { background: #eef6f1 !important; }
html.q-light #quranPageWrap,
html.q-light #hadithPageWrap {
    background: linear-gradient(180deg, #f8fbfa 0%, #eef6f1 50%, #e6f1ea 100%) !important;
    color: #0f172a !important;
}
html.q-light .quran-top-sub-banner,
html.q-light .hadith-top-sub-banner {
    background: rgba(255, 255, 255, .97) !important;
    border-bottom: 1px solid #d9e6df !important;
    box-shadow: 0 6px 18px rgba(15, 23, 42, .07) !important;
}
html.q-light .quran-sidebar-box,
html.q-light .hadith-sidebar-box {
    background: #ffffff !important;
    border: 1px solid #dbe7e1 !important;
    box-shadow: 0 10px 30px rgba(15, 23, 42, .08) !important;
}

/* ---------- সাইট ফুটারও লাইট মোডে সাদা ---------- */
html.q-light footer {
    background: #f7faf8 !important;
    color: #0f172a !important;
    border-top: 1px solid #dbe7e1 !important;
}
html.q-light footer a,
html.q-light footer h3,
html.q-light footer h4,
html.q-light footer strong,
html.q-light footer span,
html.q-light footer p,
html.q-light footer li,
html.q-light footer div {
    color: #0f172a !important;
}
html.q-light footer a:hover { color: #047857 !important; }
html.q-light footer [style*="rgba(255,255,255"],
html.q-light footer [style*="rgba(255, 255, 255"] {
    background: #eef2f6 !important;
    border-color: #dbe7e1 !important;
}
</style>

<button type="button" id="qLightToggle" aria-pressed="false" title="লাইট / ডার্ক মোড পরিবর্তন করুন">
    <i class="fas fa-sun"></i><span>লাইট মোড</span>
</button>

<script>
(function () {
    var KEY = 'quran_page_theme';

    /* ------------------------------------------------------------------
     | থিম স্টেট
     * ------------------------------------------------------------------ */
    function paint(theme) {
        var light = theme === 'light';
        document.documentElement.classList.toggle('q-light', light);
        var btn = document.getElementById('qLightToggle');
        if (btn) {
            btn.setAttribute('aria-pressed', light ? 'true' : 'false');
            var ico = btn.querySelector('i');
            var lbl = btn.querySelector('span');
            if (ico) { ico.className = light ? 'fas fa-moon' : 'fas fa-sun'; }
            if (lbl) { lbl.textContent = light ? 'ডার্ক মোড' : 'লাইট মোড'; }
        }
        if (light) {
            applyLight();
        } else {
            applyDark();
        }
    }

    window.__qLightSetTheme = paint;

    /* ------------------------------------------------------------------
     | রঙ বিশ্লেষণ হেল্পার
     * ------------------------------------------------------------------ */
    function parseRGB(str) {
        if (!str) { return null; }
        var m = String(str).match(/rgba?\(([^)]+)\)/);
        if (!m) { return null; }
        var p = m[1].split(',').map(function (v) { return parseFloat(v); });
        if (p.length < 3 || isNaN(p[0])) { return null; }
        return { r: p[0], g: p[1], b: p[2], a: p.length > 3 ? p[3] : 1 };
    }
    function lum(c) {
        return (0.2126 * c.r + 0.7152 * c.g + 0.0722 * c.b) / 255;
    }
    function sat(c) {
        var mx = Math.max(c.r, c.g, c.b), mn = Math.min(c.r, c.g, c.b);
        return mx === 0 ? 0 : (mx - mn) / mx;
    }

    /** সবচেয়ে কাছের অস্বচ্ছ পূর্বপুরুষের ব্যাকগ্রাউন্ড উজ্জ্বলতা */
    function effectiveBgLum(el) {
        var n = el;
        var guard = 0;
        while (n && n.nodeType === 1 && guard++ < 60) {
            var c = parseRGB(getComputedStyle(n).backgroundColor);
            if (c && c.a > 0.5) { return lum(c); }
            n = n.parentElement;
        }
        return 1;
    }

    /** লাইট ব্যাকগ্রাউন্ডের জন্য উপযুক্ত টেক্সট রঙ */
    function lightTextColor(c) {
        var mx = Math.max(c.r, c.g, c.b);
        var s = sat(c);
        if (c.g >= c.r && c.g >= c.b && s > 0.12) { return '#047857'; }
        if (c.r >= c.g && c.g >= c.b && mx > 170) { return '#b45309'; }
        if (c.r > c.g && c.r > c.b && c.g < 170) { return '#b91c1c'; }
        if (c.b > c.r && c.b >= c.g) { return '#1d4ed8'; }
        if (c.r > 120 && c.b > 120 && c.g < c.r && c.g < c.b) { return '#6d28d9'; }
        return '#0f172a';
    }

    /* ------------------------------------------------------------------
     | DOM থিম ট্রান্সফর্মার
     * ------------------------------------------------------------------ */
    var touched = [];
    var SKIP = { SCRIPT: 1, STYLE: 1, NOSCRIPT: 1, LINK: 1, META: 1, CANVAS: 1, SVG: 1, PATH: 1, BR: 1, HR: 1, IMG: 1 };

    function roots() {
        var out = [];
        ['quranPageWrap', 'hadithPageWrap', 'quranImageCardModal'].forEach(function (id) {
            var el = document.getElementById(id);
            if (el) { out.push(el); }
        });
        // সাইট ফুটারও লাইট হবে
        var f = document.querySelector('footer');
        if (f) { out.push(f); }
        return out;
    }

    function remember(el) {
        if (el.__qlDone) { return; }
        el.__qlOrig = el.getAttribute('style');
        el.__qlDone = 1;
        touched.push(el);
    }

    function lighten(el, isRoot) {
        if (SKIP[el.tagName]) { return; }
        if (el.id === 'qLightToggle') { return; }

        var cs = getComputedStyle(el);

        /* ---- ব্যাকগ্রাউন্ড (রুট পেজের গ্রেডিয়েন্ট CSS সামলায়) ---- */
        var bg = parseRGB(cs.backgroundColor);
        if (!isRoot && bg && bg.a > 0.1 && lum(bg) < 0.30) {
            remember(el);
            var target = bg.a >= 0.88
                ? '#ffffff'
                : 'rgba(255,255,255,' + Math.min(1, bg.a + 0.6).toFixed(2) + ')';
            el.style.setProperty('background-color', target, 'important');
        }

        /* ---- গ্রেডিয়েন্ট ---- */
        var bi = cs.backgroundImage;
        if (!isRoot && bi && bi !== 'none' && bi.indexOf('gradient') !== -1) {
            var stops = bi.match(/rgba?\([^)]+\)/g) || [];
            var tot = 0, n = 0;
            stops.forEach(function (s) {
                var c = parseRGB(s);
                if (c) { tot += lum(c); n++; }
            });
            if (n > 0 && (tot / n) < 0.38) {
                remember(el);
                el.style.setProperty('background-image', 'none', 'important');
                if (!bg || bg.a < 0.88) {
                    el.style.setProperty('background-color', '#f4f9f6', 'important');
                }
            }
        }

        /* ---- টেক্সট ---- */
        var fg = parseRGB(cs.color);
        if (fg && lum(fg) > 0.55) {
            if (effectiveBgLum(el) > 0.62) {
                remember(el);
                el.style.setProperty('color', lightTextColor(fg), 'important');
            }
        }

        /* ---- বর্ডার ---- */
        if (cs.borderTopWidth !== '0px' && cs.borderTopStyle !== 'none') {
            var bc = parseRGB(cs.borderTopColor);
            if (bc && bc.a > 0.15 && (lum(bc) < 0.32 || lum(bc) > 0.86)) {
                remember(el);
                el.style.setProperty('border-color', '#dbe7e1', 'important');
            }
        }

        /* ---- ভারী কালো ছায়া নরম করা ---- */
        var sh = cs.boxShadow;
        if (sh && sh !== 'none' && /rgba?\(\s*0\s*,\s*0\s*,\s*0/.test(sh)) {
            remember(el);
            el.style.setProperty('box-shadow', '0 4px 14px rgba(15,23,42,.07)', 'important');
        }
    }

    function applyLight() {
        var rs = roots();
        if (!rs.length) { return; }
        rs.forEach(function (root) {
            lighten(root, true);
            var all = root.querySelectorAll('*');
            for (var i = 0; i < all.length; i++) {
                lighten(all[i], false);
            }
        });
    }

    function applyDark() {
        for (var i = 0; i < touched.length; i++) {
            var el = touched[i];
            if (el.__qlOrig === null || el.__qlOrig === undefined) {
                el.removeAttribute('style');
            } else {
                el.setAttribute('style', el.__qlOrig);
            }
            el.__qlDone = 0;
        }
        touched = [];
    }

    /* ------------------------------------------------------------------
     | নতুন কনটেন্ট (AJAX সূরা/হাদিস লোড) এলে আবার প্রয়োগ
     * ------------------------------------------------------------------ */
    var timer = null;
    function scheduleReapply() {
        if (!document.documentElement.classList.contains('q-light')) { return; }
        if (timer) { clearTimeout(timer); }
        timer = setTimeout(function () {
            timer = null;
            applyLight();
        }, 250);
    }

    function watch() {
        if (!window.MutationObserver) { return; }
        roots().forEach(function (root) {
            try {
                new MutationObserver(function (muts) {
                    for (var i = 0; i < muts.length; i++) {
                        if (muts[i].addedNodes && muts[i].addedNodes.length) {
                            scheduleReapply();
                            return;
                        }
                    }
                }).observe(root, { childList: true, subtree: true });
            } catch (e) {}
        });
    }

    /* ------------------------------------------------------------------
     | বাটন উপরের কন্ট্রোল বারে ছোট করে বসানো
     * ------------------------------------------------------------------ */
    function relocate() {
        var btn = document.getElementById('qLightToggle');
        if (!btn || btn.dataset.moved === '1') { return; }
        var target = document.querySelector('.quran-controls-wrapper')
                  || document.querySelector('.hadith-search-box-row');
        if (!target) { return; }
        target.appendChild(btn);
        btn.dataset.moved = '1';
        btn.style.marginLeft = 'auto';
    }

    /* ------------------------------------------------------------------
     | ইনিশিয়ালাইজ
     * ------------------------------------------------------------------ */
    var saved = 'dark';
    try { saved = localStorage.getItem(KEY) || 'dark'; } catch (e) {}
    paint(saved);
    relocate();

    document.addEventListener('DOMContentLoaded', function () {
        relocate();
        if (document.documentElement.classList.contains('q-light')) {
            applyLight();
            setTimeout(applyLight, 600);
            setTimeout(applyLight, 1800);
        }
        watch();
    });
    window.addEventListener('load', function () {
        if (document.documentElement.classList.contains('q-light')) { applyLight(); }
    });

    var btn = document.getElementById('qLightToggle');
    if (btn) {
        btn.addEventListener('click', function () {
            var next = document.documentElement.classList.contains('q-light') ? 'dark' : 'light';
            try { localStorage.setItem(KEY, next); } catch (e) {}
            paint(next);
        });
    }
})();
</script>
