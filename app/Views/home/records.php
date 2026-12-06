<?php require APPROOT . '/Views/inc/header.php'; ?>
<?php
$persons = $data['persons'] ?? [];
$records = $data['records'] ?? [];
$recordsByPerson = $data['records_by_person'] ?? [];
$search = $data['search'] ?? '';
$filter = $data['filter'] ?? 'all';
?>
<style>
    .rec-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(320px, 1fr)); gap: 22px; }
    .rec-card {
        background: #ffffff; border: 1.5px solid #e2e8f0; border-radius: 20px; overflow: hidden;
        box-shadow: 0 8px 24px rgba(0,0,0,0.03); transition: transform 0.2s, box-shadow 0.2s;
        display: flex; flex-direction: column;
    }
    .rec-card:hover { transform: translateY(-3px); box-shadow: 0 14px 30px rgba(0,0,0,0.07); }
    .rec-badge { display: inline-flex; align-items: center; gap: 4px; padding: 3px 10px; border-radius: 999px; font-size: 12px; font-weight: 700; }
    .rec-badge-red { background: #fef2f2; color: #dc2626; border: 1px solid #fecaca; }
    .rec-badge-green { background: #ecfdf5; color: #047857; border: 1px solid #a7f3d0; }
    .rec-badge-blue { background: #eff6ff; color: #1d4ed8; border: 1px solid #bfdbfe; }
    .rec-modal-overlay {
        display: none; position: fixed; inset: 0; background: rgba(15,23,42,0.65); z-index: 99999;
        align-items: center; justify-content: center; padding: 20px;
    }
    .rec-modal-box {
        background: #ffffff; border-radius: 20px; max-width: 780px; width: 100%; max-height: 88vh;
        overflow-y: auto; padding: 28px; box-shadow: 0 25px 50px rgba(0,0,0,0.25); position: relative;
    }
</style>

<!-- Page Hero Header -->
<section style="padding: 55px 0 30px 0; background: linear-gradient(180deg, rgba(4, 62, 47, 0.06) 0%, rgba(255, 255, 255, 0) 100%);">
    <div class="container" style="max-width: 1200px; margin: 0 auto; padding: 0 20px; text-align: center;">
        <div style="display: inline-flex; align-items: center; gap: 8px; background: rgba(11, 124, 77, 0.1); color: var(--primary); padding: 7px 16px; border-radius: 50px; font-weight: 700; font-size: 0.9rem; margin-bottom: 14px;">
            <i class="fas fa-database"></i> উন্মুক্ত তথ্যভাণ্ডার
        </div>
        <h1 style="font-size: 2.4rem; font-weight: 900; color: #0f172a; margin-bottom: 10px; font-family: 'Hind Siliguri', sans-serif;">
            <span style="color: var(--primary);">Records</span>
        </h1>
        <p style="color: #64748b; font-size: 1.05rem; max-width: 650px; margin: 0 auto; line-height: 1.7; font-family: 'Hind Siliguri', sans-serif;">
            অ্যাডমিন প্যানেল থেকে সংরক্ষিত সকল ব্যক্তি ও রেকর্ড তথ্যভাণ্ডার।
        </p>
    </div>
</section>

<!-- Search & Filter Bar -->
<section style="padding: 15px 0 80px 0;">
    <div class="container" style="max-width: 1200px; margin: 0 auto; padding: 0 20px;">
        <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 15px; margin-bottom: 26px;">
            <form method="GET" action="<?= URLROOT ?>/records" style="display: flex; gap: 10px; flex-wrap: wrap; flex-grow: 1; max-width: 620px;">
                <input type="text" name="q" value="<?= htmlspecialchars($search) ?>" placeholder="নাম, উপনাম, ঠিকানা বা বিষয় লিখে খুঁজুন..." style="flex: 1; min-width: 220px; padding: 10px 14px; border-radius: 10px; border: 1.5px solid #cbd5e1; font-size: 14px; outline: none;">
                <select name="filter" style="padding: 10px 14px; border-radius: 10px; border: 1.5px solid #cbd5e1; font-size: 14px; background: #fff;">
                    <option value="all" <?= $filter === 'all' ? 'selected' : '' ?>>সকল রেকর্ড</option>
                    <option value="wanted" <?= $filter === 'wanted' ? 'selected' : '' ?>>বিশেষ / তালিকাভুক্ত (Priority)</option>
                </select>
                <button type="submit" class="btn-primary" style="padding: 10px 20px; border-radius: 10px; border: none; font-weight: 700; color: #fff; cursor: pointer;">খুঁজুন</button>
                <?php if ($search !== '' || $filter !== 'all'): ?>
                    <a href="<?= URLROOT ?>/records" style="padding: 10px 14px; border-radius: 10px; background: #f1f5f9; color: #475569; text-decoration: none; font-weight: 600;">রিসেট</a>
                <?php endif; ?>
            </form>

            <div style="display: flex; gap: 12px; font-size: 14px; color: #475569; font-weight: 700;">
                <span style="background: #fff; border: 1px solid #e2e8f0; padding: 8px 14px; border-radius: 10px;">মোট ব্যক্তি: <?= count($persons) ?></span>
                <span style="background: #fff; border: 1px solid #e2e8f0; padding: 8px 14px; border-radius: 10px;">মোট রেকর্ড: <?= count($records) ?></span>
            </div>
        </div>

        <?php if (empty($persons) && empty($records)): ?>
            <div style="background: white; border-radius: 24px; box-shadow: 0 15px 35px rgba(0,0,0,0.04); border: 1px solid #f1f5f9; padding: 55px 30px; text-align: center;">
                <div style="width: 76px; height: 76px; margin: 0 auto 20px auto; background: #ecfdf5; border: 1.5px solid #a7f3d0; border-radius: 20px; display: flex; align-items: center; justify-content: center; font-size: 30px; color: #10b981;">
                    <i class="fas fa-database"></i>
                </div>
                <h2 style="font-size: 1.5rem; font-weight: 800; color: #0f172a; margin-bottom: 10px;">এখনো কোনো রেকর্ড পাওয়া যায়নি</h2>
                <p style="color: #64748b; font-size: 1rem; max-width: 540px; margin: 0 auto; line-height: 1.7;">
                    অ্যাডমিন প্যানেলের <strong>Records</strong> সেকশন থেকে রেকর্ড যোগ করা হলে সেগুলো এখানে স্বয়ংক্রিয়ভাবে প্রদর্শিত হবে।
                </p>
            </div>
        <?php else: ?>
            <div class="rec-grid">
                <?php foreach ($persons as $p):
                    $pRecs = $recordsByPerson[(int)$p['id']] ?? [];
                    $pJson = htmlspecialchars(json_encode(['person' => $p, 'records' => $pRecs], JSON_UNESCAPED_UNICODE), ENT_QUOTES, 'UTF-8');
                ?>
                    <div class="rec-card">
                        <div style="padding: 20px; display: flex; gap: 16px; align-items: center; border-bottom: 1px solid #f1f5f9;">
                            <?php if (!empty($p['photo'])): ?>
                                <img src="<?= htmlspecialchars($p['photo']) ?>" alt="<?= htmlspecialchars($p['name']) ?>" style="width: 68px; height: 68px; border-radius: 14px; object-fit: cover; border: 2px solid #e2e8f0; flex-shrink: 0;">
                            <?php else: ?>
                                <div style="width: 68px; height: 68px; border-radius: 14px; background: #ecfdf5; color: #047857; display: flex; align-items: center; justify-content: center; font-size: 26px; flex-shrink: 0;">
                                    <i class="fas fa-user"></i>
                                </div>
                            <?php endif; ?>
                            <div style="min-width: 0; flex: 1;">
                                <h3 style="margin: 0 0 4px 0; font-size: 1.15rem; font-weight: 800; color: #0f172a;"><?= htmlspecialchars($p['name']) ?></h3>
                                <?php if (!empty($p['alias'])): ?>
                                    <div style="font-size: 13px; color: #64748b; margin-bottom: 4px;">উপনাম: <?= htmlspecialchars($p['alias']) ?></div>
                                <?php endif; ?>
                                <div style="display: flex; gap: 6px; flex-wrap: wrap;">
                                    <span class="rec-badge rec-badge-blue"><?= (int)$p['total_records'] ?>টি রেকর্ড</span>
                                    <?php if (!empty($p['is_most_wanted'])): ?>
                                        <span class="rec-badge rec-badge-red"><i class="fas fa-exclamation-circle"></i> তালিকাভুক্ত</span>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                        <div style="padding: 16px 20px; font-size: 13.5px; color: #475569; flex: 1; display: flex; flex-direction: column; gap: 6px;">
                            <?php if (!empty($p['all_crime_types'])): ?>
                                <div><strong>বিভাগ / ধরন:</strong> <?= htmlspecialchars($p['all_crime_types']) ?></div>
                            <?php endif; ?>
                            <?php if (!empty($p['address'])): ?>
                                <div><strong>ঠিকানা:</strong> <?= htmlspecialchars($p['address']) ?></div>
                            <?php endif; ?>
                        </div>
                        <div style="padding: 12px 20px; background: #f8fafc; border-top: 1px solid #f1f5f9; text-align: right;">
                            <button type="button" onclick="openPublicRecordModal(this)" data-payload="<?= $pJson ?>" style="background: #047857; color: #fff; border: none; padding: 8px 16px; border-radius: 8px; font-weight: 700; font-size: 13px; cursor: pointer;">
                                <i class="fas fa-eye"></i> বিস্তারিত দেখুন
                            </button>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>

<!-- Detail Modal -->
<div id="publicRecordModal" class="rec-modal-overlay" onclick="if(event.target===this)this.style.display='none'">
    <div class="rec-modal-box">
        <button type="button" onclick="document.getElementById('publicRecordModal').style.display='none'" style="position: absolute; top: 16px; right: 16px; background: #f1f5f9; border: none; width: 34px; height: 34px; border-radius: 50%; font-size: 18px; cursor: pointer;">&times;</button>
        <div id="publicRecordModalBody"></div>
    </div>
</div>

<script>
function openPublicRecordModal(btn) {
    const payload = JSON.parse(btn.getAttribute('data-payload') || '{}');
    const p = payload.person || {};
    const recs = payload.records || [];
    const esc = (s) => String(s || '').replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;');

    let html = `<div style="display:flex; gap:16px; align-items:center; margin-bottom:20px; border-bottom:1px solid #e2e8f0; padding-bottom:16px;">`;
    if (p.photo) {
        html += `<img src="${esc(p.photo)}" style="width:80px; height:80px; border-radius:16px; object-fit:cover; border:2px solid #e2e8f0;">`;
    }
    html += `<div><h2 style="margin:0 0 4px 0; font-size:1.4rem; color:#0f172a;">${esc(p.name)}</h2>`;
    if (p.alias) html += `<div style="color:#64748b; font-size:13.5px;">উপনাম: ${esc(p.alias)}</div>`;
    if (p.address) html += `<div style="color:#64748b; font-size:13.5px;">ঠিকানা: ${esc(p.address)}</div>`;
    html += `</div></div>`;

    if (recs.length === 0) {
        html += `<p style="color:#64748b;">এই ব্যক্তির কোনো রেকর্ড এন্ট্রি নেই।</p>`;
    } else {
        recs.forEach((r, idx) => {
            html += `<div style="background:#f8fafc; border:1px solid #e2e8f0; border-radius:14px; padding:16px; margin-bottom:14px;">`;
            html += `<div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:8px;">
                <strong style="color:#047857;">রেকর্ড #${idx + 1} ${r.crime_type ? '— ' + esc(r.crime_type) : ''}</strong>
                <span class="rec-badge rec-badge-blue">${esc(r.status || 'Active')}</span>
            </div>`;
            if (r.description) {
                html += `<div style="font-size:14px; color:#1e293b; line-height:1.7; margin-bottom:10px;">${r.description}</div>`;
            }
            const gallery = (() => { try { return JSON.parse(r.gallery || '[]'); } catch(e){ return []; } })();
            const videos  = (() => { try { return JSON.parse(r.videos || '[]'); } catch(e){ return []; } })();
            const docs    = (() => { try { return JSON.parse(r.documents || '[]'); } catch(e){ return []; } })();

            const videoUrls = (Array.isArray(videos) ? videos.map(v => typeof v === 'string' ? v : (v && v.url ? v.url : '')).filter(Boolean) : []);
            if (r.video_url) videoUrls.push(r.video_url);
            const docUrls = (Array.isArray(docs) ? docs.map(d => typeof d === 'string' ? d : (d && d.url ? d.url : '')).filter(Boolean) : []);
            const galleryUrls = (Array.isArray(gallery) ? gallery.map(g => typeof g === 'string' ? g : (g && g.url ? g.url : '')).filter(Boolean) : []);

            const recUid = `rec_${r.id || Math.random().toString(36).slice(2)}`;
            if (videoUrls.length > 0) {
                html += `<div id="${recUid}_videos" style="display:flex; flex-wrap:wrap; gap:8px; margin-top:8px;"></div>`;
            }
            if (docUrls.length > 0) {
                html += `<div id="${recUid}_docs" style="display:flex; flex-wrap:wrap; gap:8px; margin-top:8px;"></div>`;
            }
            if (galleryUrls.length > 0) {
                html += `<div id="${recUid}_gallery" style="display:flex; gap:8px; flex-wrap:wrap; margin-top:10px;"></div>`;
            }
            html += `</div>`;

            setTimeout(() => {
                populatePublicRecordMedia(recUid, videoUrls, docUrls, galleryUrls);
            }, 0);
        });
    }

    document.getElementById('publicRecordModalBody').innerHTML = html;
    document.getElementById('publicRecordModal').style.display = 'flex';
}

function toPublicEmbedUrl(url) {
    let m = url.match(/(?:youtube\.com\/watch\?v=|youtu\.be\/|youtube\.com\/embed\/|youtube\.com\/shorts\/)([a-zA-Z0-9_-]{6,})/i);
    if (m) return `https://www.youtube.com/embed/${m[1]}`;
    m = url.match(/drive\.google\.com\/(?:drive\/(?:u\/\d+\/)?folders\/)([a-zA-Z0-9_-]+)/i);
    if (m) return `https://drive.google.com/embeddedfolderview?id=${m[1]}#grid`;
    m = url.match(/drive\.google\.com\/(?:file\/d\/|open\?id=|uc\?id=)([a-zA-Z0-9_-]+)/i);
    if (m) return `https://drive.google.com/file/d/${m[1]}/preview`;
    return url;
}

function toPublicImageUrl(url) {
    const m = (url || '').match(/drive\.google\.com\/(?:file\/d\/|open\?id=|uc\?id=)([a-zA-Z0-9_-]+)/i);
    return m ? `https://drive.google.com/thumbnail?id=${m[1]}&sz=w600` : url;
}

function openPublicInlineViewer(url, title) {
    const modal = document.getElementById('publicMediaViewerModal');
    const body = document.getElementById('publicMediaViewerBody');
    document.getElementById('publicMediaViewerTitle').textContent = title || 'মিডিয়া প্রিভিউ';
    const embed = toPublicEmbedUrl(url);
    if (/\.(mp4|webm|ogg)(\?|$)/i.test(url)) {
        body.innerHTML = `<video src="${url}" controls autoplay style="width:100%; max-height:66vh; border-radius:10px; background:#000;"></video>`;
    } else {
        body.innerHTML = `<iframe src="${embed}" style="width:100%; height:100%; border:none; border-radius:10px;" allowfullscreen></iframe>`;
    }
    modal.style.display = 'flex';
}

async function expandPublicDriveFolder(url, type) {
    try {
        const res = await fetch('<?= URLROOT ?>/api/records_expand_folder?type=' + encodeURIComponent(type) + '&url=' + encodeURIComponent(url));
        const data = await res.json();
        if (data.success && Array.isArray(data.items) && data.items.length > 0) return data.items;
    } catch (e) {}
    return null;
}

async function populatePublicRecordMedia(recUid, videoUrls, docUrls, galleryUrls) {
    const vWrap = document.getElementById(`${recUid}_videos`);
    if (vWrap) {
        for (const u of videoUrls) {
            if (/drive\.google\.com\/drive\/(?:u\/\d+\/)?folders\//i.test(u)) {
                const items = await expandPublicDriveFolder(u, 'video');
                if (items) {
                    items.forEach(it => {
                        const b = document.createElement('button');
                        b.type = 'button';
                        b.style.cssText = 'background:#fef2f2; color:#b91c1c; border:1px solid #fecaca; border-radius:8px; padding:6px 12px; font-size:12.5px; font-weight:700; cursor:pointer; display:inline-flex; align-items:center; gap:6px;';
                        b.innerHTML = `<i class="fa-solid fa-play-circle"></i> ${(it.name || 'ভিডিও দেখুন').replace(/</g,'&lt;')}`;
                        b.onclick = () => openPublicInlineViewer(it.url, it.name || 'ভিডিও প্রিভিউ');
                        vWrap.appendChild(b);
                    });
                    continue;
                }
            }
            const b = document.createElement('button');
            b.type = 'button';
            b.style.cssText = 'background:#fef2f2; color:#b91c1c; border:1px solid #fecaca; border-radius:8px; padding:6px 12px; font-size:12.5px; font-weight:700; cursor:pointer; display:inline-flex; align-items:center; gap:6px;';
            b.innerHTML = `<i class="fa-solid fa-video"></i> ভিডিও দেখুন`;
            b.onclick = () => openPublicInlineViewer(u, 'ভিডিও প্রিভিউ');
            vWrap.appendChild(b);
        }
    }

    const dWrap = document.getElementById(`${recUid}_docs`);
    if (dWrap) {
        for (const u of docUrls) {
            if (/drive\.google\.com\/drive\/(?:u\/\d+\/)?folders\//i.test(u)) {
                const items = await expandPublicDriveFolder(u, 'doc');
                if (items) {
                    items.forEach(it => {
                        const b = document.createElement('button');
                        b.type = 'button';
                        b.style.cssText = 'background:#eef2ff; color:#3730a3; border:1px solid #c7d2fe; border-radius:8px; padding:6px 12px; font-size:12.5px; font-weight:700; cursor:pointer; display:inline-flex; align-items:center; gap:6px;';
                        b.innerHTML = `<i class="fa-solid fa-file-pdf"></i> ${(it.name || 'ডকুমেন্ট দেখুন').replace(/</g,'&lt;')}`;
                        b.onclick = () => openPublicInlineViewer(it.url, it.name || 'ডকুমেন্ট প্রিভিউ');
                        dWrap.appendChild(b);
                    });
                    continue;
                }
            }
            const b = document.createElement('button');
            b.type = 'button';
            b.style.cssText = 'background:#eef2ff; color:#3730a3; border:1px solid #c7d2fe; border-radius:8px; padding:6px 12px; font-size:12.5px; font-weight:700; cursor:pointer; display:inline-flex; align-items:center; gap:6px;';
            b.innerHTML = `<i class="fa-solid fa-file-lines"></i> ডকুমেন্ট দেখুন`;
            b.onclick = () => openPublicInlineViewer(u, 'ডকুমেন্ট প্রিভিউ');
            dWrap.appendChild(b);
        }
    }

    const gWrap = document.getElementById(`${recUid}_gallery`);
    if (gWrap) {
        for (const u of galleryUrls) {
            if (/drive\.google\.com\/drive\/(?:u\/\d+\/)?folders\//i.test(u)) {
                const items = await expandPublicDriveFolder(u, 'image');
                if (items) {
                    items.forEach(it => {
                        if (it.thumb_url) {
                            const img = document.createElement('img');
                            img.src = it.thumb_url;
                            img.style.cssText = 'width:90px; height:70px; object-fit:cover; border-radius:8px; border:1px solid #cbd5e1; cursor:pointer;';
                            img.onclick = () => openPublicInlineViewer(it.url, it.name || 'ছবি প্রিভিউ');
                            gWrap.appendChild(img);
                        }
                    });
                    continue;
                }
            }
            const img = document.createElement('img');
            img.src = toPublicImageUrl(u);
            img.style.cssText = 'width:90px; height:70px; object-fit:cover; border-radius:8px; border:1px solid #cbd5e1; cursor:pointer;';
            img.onclick = () => openPublicInlineViewer(u, 'ছবি প্রিভিউ');
            gWrap.appendChild(img);
        }
    }
}
</script>

<!-- Public Inline Media Viewer Modal -->
<div id="publicMediaViewerModal" style="display:none; position:fixed; inset:0; background:rgba(15,23,42,0.8); z-index:99999; align-items:center; justify-content:center; padding:20px;" onclick="if(event.target===this){this.style.display='none';document.getElementById('publicMediaViewerBody').innerHTML='';}">
    <div style="background:#fff; border-radius:16px; max-width:920px; width:100%; max-height:88vh; overflow:hidden; display:flex; flex-direction:column;">
        <div style="padding:14px 20px; border-bottom:1px solid #e2e8f0; display:flex; justify-content:space-between; align-items:center;">
            <strong id="publicMediaViewerTitle" style="color:#0f172a;">মিডিয়া প্রিভিউ</strong>
            <button type="button" onclick="document.getElementById('publicMediaViewerModal').style.display='none';document.getElementById('publicMediaViewerBody').innerHTML='';" style="border:none; background:#f1f5f9; width:32px; height:32px; border-radius:50%; font-size:18px; cursor:pointer;">&times;</button>
        </div>
        <div id="publicMediaViewerBody" style="padding:16px; overflow:auto; height:72vh;"></div>
    </div>
</div>

<?php require APPROOT . '/Views/inc/footer.php'; ?>
