<?php require APPROOT . '/Views/inc/header.php'; ?>

<section style="background: linear-gradient(135deg, #064e3b 0%, #059669 100%); padding: 48px 20px; color: #fff; text-align: center;">
    <div style="max-width: 900px; margin: 0 auto;">
        <span style="display:inline-block; background:rgba(255,255,255,0.16); border:1px solid rgba(255,255,255,0.3); padding:5px 14px; border-radius:999px; font-size:13px; font-weight:700; margin-bottom:12px;">
            Public REST API v1 (CORS Enabled · JSON UTF-8)
        </span>
        <h1 style="margin:0 0 10px 0; font-size:2rem; font-weight:800;">পাবলিক কুরআন ও হাদিস API ডকুমেন্টেশন</h1>
        <p style="margin:0; font-size:15px; color:#d1fae5;">যেকোনো ওয়েবসাইট, মোবাইল অ্যাপ বা প্রজেক্টে সরাসরি ব্যবহারযোগ্য উন্মুক্ত JSON API।</p>
    </div>
</section>

<section style="max-width: 980px; margin: 32px auto 60px auto; padding: 0 20px; display: flex; flex-direction: column; gap: 18px;">
    <?php
    $endpoints = [
        ['GET', '/api/v1/quran/surahs', 'সূরার তালিকা ও তথ্য', URLROOT . '/api/v1/quran/surahs'],
        ['GET', '/api/v1/quran/surah/{surah}', 'একটি সূরার সকল আয়াত, বাংলা অনুবাদ, তাফসীর ও অডিও', URLROOT . '/api/v1/quran/surah/1'],
        ['GET', '/api/v1/quran/ayah/{surah}/{ayah}', 'নির্দিষ্ট একটি আয়াতের বিস্তারিত, তাফসীর ও শেয়ার লিংক', URLROOT . '/api/v1/quran/ayah/2/255'],
        ['GET', '/api/v1/hadith/books', 'সকল হাদিস গ্রন্থের তালিকা', URLROOT . '/api/v1/hadith/books'],
        ['GET', '/api/v1/hadith/{book}?page=1&limit=20', 'একটি কিতাবের হাদিস তালিকা (পেজিনেশনসহ, প্রতি পৃষ্ঠায় সর্বোচ্চ ১০০টি)', URLROOT . '/api/v1/hadith/bukhari?page=1&limit=10'],
        ['GET', '/api/v1/hadith/{book}/{num}', 'নির্দিষ্ট একটি হাদিস (আরবি, বাংলা, ইংরেজি ও মানসহ)', URLROOT . '/api/v1/hadith/bukhari/1'],
    ];
    foreach ($endpoints as $ep):
    ?>
        <div style="background:#fff; border:1px solid #e2e8f0; border-radius:14px; padding:18px 22px; box-shadow:0 2px 8px rgba(0,0,0,0.03); display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:12px;">
            <div>
                <div style="display:flex; align-items:center; gap:8px; margin-bottom:6px; flex-wrap:wrap;">
                    <span style="background:#dcfce7; color:#166534; font-weight:800; font-size:12px; padding:3px 9px; border-radius:6px;"><?= $ep[0] ?></span>
                    <code style="font-size:14px; font-weight:700; color:#0f172a; background:#f1f5f9; padding:3px 9px; border-radius:6px;"><?= htmlspecialchars($ep[1]) ?></code>
                </div>
                <div style="font-size:14px; color:#475569;"><?= htmlspecialchars($ep[2]) ?></div>
            </div>
            <a href="<?= htmlspecialchars($ep[3]) ?>" target="_blank" style="padding:8px 16px; border-radius:9px; background:#059669; color:#fff; text-decoration:none; font-weight:700; font-size:13px; white-space:nowrap;">
                টেস্ট করুন &rarr;
            </a>
        </div>
    <?php endforeach; ?>
</section>

<?php require APPROOT . '/Views/inc/footer.php'; ?>
