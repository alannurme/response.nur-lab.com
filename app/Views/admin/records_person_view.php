<?php require APPROOT . '/Views/admin/header.php'; ?>

<?php $p = $data['person']; ?>
<?php $records = $data['records'] ?? []; ?>

<div class="admin-header" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem; flex-wrap: wrap; gap: 15px;">
    <div>
        <a href="<?= URLROOT ?>/admin/records" style="color: #64748b; text-decoration: none; font-weight: 600; font-size: 0.9rem; display: inline-flex; align-items: center; gap: 6px; margin-bottom: 8px;">
            <i class="fa-solid fa-arrow-left"></i> রেকর্ড তালিকায় ফিরে যান
        </a>
        <h1 class="text-premium-glow" style="margin: 0; font-size: 1.8rem; font-weight: 800; color: #0f172a; font-family: 'Tiro Bangla', sans-serif;">
            <?= htmlspecialchars($p['name']) ?> &mdash; প্রোফাইল ও রেকর্ড বিবরণ
        </h1>
    </div>
    <div style="display: flex; gap: 10px; flex-wrap: wrap;">
        <button type="button" onclick="openEditPersonModal()" class="btn" style="display: inline-flex; align-items: center; gap: 8px; padding: 10px 18px; border-radius: 12px; font-weight: 700; background: #f8fafc; color: #0f172a; border: 1.5px solid #cbd5e1; cursor: pointer;">
            <i class="fa-solid fa-user-pen" style="color: #2563eb;"></i> ব্যক্তির তথ্য এডিট করুন
        </button>
        <a href="<?= URLROOT ?>/admin/records_add?person_id=<?= $p['id'] ?>" class="btn btn-primary" style="display: inline-flex; align-items: center; gap: 8px; text-decoration: none; padding: 10px 20px; border-radius: 12px; font-weight: 700; background: #2563eb; color: #fff;">
            <i class="fa-solid fa-plus-circle"></i> এঁর অধীনে নতুন রেকর্ড যোগ করুন
        </a>
    </div>
</div>

<!-- Person Profile Card -->
<div class="admin-card" style="background: white; border-radius: 20px; border: 1px solid #e2e8f0; padding: 24px; margin-bottom: 25px; box-shadow: 0 10px 30px rgba(0,0,0,0.03);">
    <div style="display: flex; gap: 24px; align-items: center; flex-wrap: wrap;">
        <div style="position: relative; width: 90px; height: 90px; flex-shrink: 0;">
            <?php $avatarUrl = \App\Helpers\RecordMediaHelper::getImageDisplayUrl($p['photo'] ?? ''); ?>
            <?php if (!empty($avatarUrl)): ?>
                <img src="<?= htmlspecialchars($avatarUrl) ?>" alt="<?= htmlspecialchars($p['name']) ?>" style="width: 90px; height: 90px; border-radius: 18px; object-fit: cover; border: 2.5px solid #e2e8f0; box-shadow: 0 4px 12px rgba(0,0,0,0.08);">
            <?php else: ?>
                <div style="width: 90px; height: 90px; border-radius: 18px; background: #f1f5f9; color: #94a3b8; display: flex; align-items: center; justify-content: center; font-size: 34px;">
                    <i class="fa-solid fa-user"></i>
                </div>
            <?php endif; ?>
        </div>

        <div style="flex-grow: 1;">
            <div style="display: flex; align-items: center; gap: 12px; margin-bottom: 6px;">
                <h2 style="margin: 0; font-size: 1.45rem; font-weight: 800; color: #0f172a;"><?= htmlspecialchars($p['name']) ?></h2>
                <?php if (!empty($p['is_most_wanted'])): ?>
                    <span style="background: #fef3c7; color: #b45309; font-size: 0.78rem; padding: 3px 10px; border-radius: 8px; font-weight: 700; border: 1px solid #fde68a;">
                        ★ বিশেষ এন্ট্রি
                    </span>
                <?php endif; ?>
            </div>

            <div style="display: flex; flex-wrap: wrap; gap: 18px; color: #64748b; font-size: 0.88rem; margin-top: 8px;">
                <?php if (!empty($p['alias'])): ?>
                    <div><strong style="color: #334155;">উপনাম:</strong> <?= htmlspecialchars($p['alias']) ?></div>
                <?php endif; ?>
                <?php if (!empty($p['nid_passport'])): ?>
                    <div><strong style="color: #334155;">NID/পাসপোর্ট:</strong> <?= htmlspecialchars($p['nid_passport']) ?></div>
                <?php endif; ?>
                <?php if (!empty($p['phone'])): ?>
                    <div><strong style="color: #334155;">ফোন:</strong> <?= htmlspecialchars($p['phone']) ?></div>
                <?php endif; ?>
                <?php if (!empty($p['gender'])): ?>
                    <div><strong style="color: #334155;">লিঙ্গ:</strong> <?= htmlspecialchars($p['gender']) ?></div>
                <?php endif; ?>
                <?php if (!empty($p['age'])): ?>
                    <div><strong style="color: #334155;">বয়স:</strong> <?= intval($p['age']) ?> বছর</div>
                <?php endif; ?>
                <?php if (!empty($p['address'])): ?>
                    <div style="width: 100%;"><strong style="color: #334155;">ঠিকানা:</strong> <?= htmlspecialchars($p['address']) ?></div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- Linked Records List -->
<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px;">
    <h3 style="font-size: 1.25rem; font-weight: 800; color: #0f172a; margin: 0;">
        <i class="fa-solid fa-folder-tree" style="color: #2563eb; margin-right: 6px;"></i> এঁর সাথে যুক্ত সকল রেকর্ড (<?= count($records) ?> টি)
    </h3>
</div>

<?php if (empty($records)): ?>
    <div class="admin-card" style="background: white; border-radius: 16px; border: 1px solid #e2e8f0; padding: 40px; text-align: center; color: #64748b;">
        <p style="margin: 0 0 15px 0;">এই ব্যক্তির অধীনে কোনো রেকর্ড পাওয়া যায়নি।</p>
        <a href="<?= URLROOT ?>/admin/records_add?person_id=<?= $p['id'] ?>" class="btn btn-primary" style="display: inline-flex; align-items: center; gap: 8px; text-decoration: none; padding: 10px 20px; border-radius: 10px; font-weight: 700; background: #2563eb; color: #fff;">
            <i class="fa-solid fa-plus"></i> রেকর্ড যোগ করুন
        </a>
    </div>
<?php else: ?>
    <div style="display: flex; flex-direction: column; gap: 16px;">
        <?php foreach ($records as $r): 
            $gallery = !empty($r['gallery']) ? json_decode($r['gallery'], true) : [];
            $videos  = !empty($r['videos']) ? json_decode($r['videos'], true) : [];
            $docs    = !empty($r['documents']) ? json_decode($r['documents'], true) : [];
        ?>
            <div class="admin-card" style="background: white; border-radius: 16px; border: 1px solid #e2e8f0; padding: 22px; box-shadow: 0 4px 15px rgba(0,0,0,0.02);">
                <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 12px; flex-wrap: wrap; gap: 10px;">
                    <div>
                        <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 6px;">
                            <span style="background: #eff6ff; color: #1d4ed8; font-weight: 700; padding: 4px 12px; border-radius: 8px; font-size: 0.82rem; border: 1px solid #dbeafe;">
                                <?= htmlspecialchars($r['crime_type'] ?: 'জেনারেল') ?>
                            </span>
                            <span style="color: #64748b; font-size: 0.82rem;">
                                তারিখ: <?= !empty($r['created_at']) ? date('d M, Y', strtotime($r['created_at'])) : '-' ?>
                            </span>
                        </div>
                    </div>
                    <div style="display: flex; gap: 8px; align-items: center;">
                        <a href="<?= URLROOT ?>/admin/records_edit/<?= $r['id'] ?>" style="color: #2563eb; background: #eff6ff; border-radius: 8px; width: 32px; height: 32px; display: inline-flex; align-items: center; justify-content: center; text-decoration: none;" title="এডিট করুন">
                            <i class="fa-solid fa-pen-to-square"></i>
                        </a>
                        <a href="<?= URLROOT ?>/admin/records_delete/<?= $r['id'] ?>" onclick="return confirm('এই রেকর্ডটি কি মুছে ফেলতে চান?')" style="color: #ef4444; background: #fee2e2; border-radius: 8px; width: 32px; height: 32px; display: inline-flex; align-items: center; justify-content: center; text-decoration: none;" title="মুছে ফেলুন">
                            <i class="fa-solid fa-trash"></i>
                        </a>
                    </div>
                </div>

                <div style="color: #334155; font-size: 0.95rem; line-height: 1.6; margin-bottom: 14px; white-space: pre-wrap;">
                    <?= nl2br(htmlspecialchars($r['description'] ?? '')) ?>
                </div>

                <!-- Media Attachments (Expanded + Inline Viewable) -->
                <?php
                    $galleryUrls = array_map(function($g) { return is_array($g) ? ($g['url'] ?? '') : $g; }, is_array($gallery) ? $gallery : []);
                    $videoUrls = array_map(function($v) { return is_array($v) ? ($v['url'] ?? '') : $v; }, is_array($videos) ? $videos : []);
                    if (!empty($r['video_url'])) $videoUrls[] = $r['video_url'];
                    $docUrls = array_map(function($d) { return is_array($d) ? ($d['url'] ?? '') : $d; }, is_array($docs) ? $docs : []);

                    $expandedGallery = \App\Helpers\RecordMediaHelper::expandLinks(array_filter($galleryUrls), 'image', $data['settings'] ?? []);
                    $expandedVideos  = \App\Helpers\RecordMediaHelper::expandLinks(array_filter($videoUrls), 'video', $data['settings'] ?? []);
                    $expandedDocs    = \App\Helpers\RecordMediaHelper::expandLinks(array_filter($docUrls), 'doc', $data['settings'] ?? []);
                ?>
                <?php if (!empty($expandedGallery) || !empty($expandedVideos) || !empty($expandedDocs)): ?>
                    <div style="display: flex; flex-direction: column; gap: 12px; padding-top: 12px; border-top: 1px solid #f1f5f9; font-size: 0.85rem;">
                        <?php if (!empty($expandedVideos)): ?>
                            <div style="display: flex; flex-wrap: wrap; gap: 8px; align-items: center;">
                                <span style="color: #dc2626; font-weight: 700;"><i class="fa-solid fa-video"></i> ভিডিও (<?= count($expandedVideos) ?>):</span>
                                <?php foreach ($expandedVideos as $vi): ?>
                                    <button type="button" onclick='openInlineMediaViewer(<?= json_encode($vi["url"]) ?>, <?= json_encode($vi["name"] ?? "ভিডিও প্রিভিউ") ?>)' style="background: #fef2f2; color: #b91c1c; border: 1px solid #fecaca; border-radius: 8px; padding: 5px 10px; font-size: 0.8rem; font-weight: 700; cursor: pointer; display: inline-flex; align-items: center; gap: 5px;">
                                        <i class="fa-solid fa-play-circle"></i> <?= htmlspecialchars($vi['name'] ?? 'ভিডিও দেখুন') ?>
                                    </button>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>

                        <?php if (!empty($expandedDocs)): ?>
                            <div style="display: flex; flex-wrap: wrap; gap: 8px; align-items: center;">
                                <span style="color: #4f46e5; font-weight: 700;"><i class="fa-solid fa-file-shield"></i> ডকুমেন্টস (<?= count($expandedDocs) ?>):</span>
                                <?php foreach ($expandedDocs as $di): ?>
                                    <button type="button" onclick='openInlineMediaViewer(<?= json_encode($di["url"]) ?>, <?= json_encode($di["name"] ?? "ডকুমেন্ট প্রিভিউ") ?>)' style="background: #eef2ff; color: #3730a3; border: 1px solid #c7d2fe; border-radius: 8px; padding: 5px 10px; font-size: 0.8rem; font-weight: 700; cursor: pointer; display: inline-flex; align-items: center; gap: 5px;">
                                        <i class="fa-solid fa-eye"></i> <?= htmlspecialchars($di['name'] ?? 'ডকুমেন্ট দেখুন') ?>
                                    </button>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>

                        <?php if (!empty($expandedGallery)): ?>
                            <div>
                                <div style="color: #0284c7; font-weight: 700; margin-bottom: 8px;"><i class="fa-solid fa-images"></i> গ্যালারি ছবি (<?= count($expandedGallery) ?> টি):</div>
                                <div style="display: flex; flex-wrap: wrap; gap: 8px;">
                                    <?php foreach ($expandedGallery as $gi): ?>
                                        <img src="<?= htmlspecialchars($gi['thumb_url'] ?: $gi['url']) ?>" onclick='openInlineMediaViewer(<?= json_encode($gi["url"]) ?>, <?= json_encode($gi["name"] ?? "ছবি প্রিভিউ") ?>)' style="width: 78px; height: 78px; object-fit: cover; border-radius: 10px; border: 1px solid #cbd5e1; cursor: pointer;" alt="<?= htmlspecialchars($gi['name'] ?? 'Photo') ?>">
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

</div>

<!-- Edit Person Modal -->
<div id="editPersonModal" style="display:none; position:fixed; inset:0; background:rgba(15,23,42,0.75); z-index:99998; align-items:center; justify-content:center; padding:20px;" onclick="if(event.target===this){this.style.display='none';}">
    <div style="background:#fff; border-radius:20px; max-width:720px; width:100%; max-height:90vh; overflow-y:auto; box-shadow:0 25px 50px -12px rgba(0,0,0,0.25);">
        <div style="padding:18px 24px; border-bottom:1px solid #e2e8f0; display:flex; justify-content:space-between; align-items:center; background:#f8fafc;">
            <h3 style="margin:0; font-size:1.15rem; font-weight:800; color:#0f172a;"><i class="fa-solid fa-user-pen" style="color:#2563eb;"></i> সংরক্ষিত ব্যক্তির তথ্য এডিট করুন</h3>
            <button type="button" onclick="document.getElementById('editPersonModal').style.display='none'" style="border:none; background:#e2e8f0; width:32px; height:32px; border-radius:50%; font-size:18px; cursor:pointer;">&times;</button>
        </div>
        <form action="<?= URLROOT ?>/admin/records_person_edit/<?= $p['id'] ?>" method="POST" style="padding:22px 24px; display:grid; grid-template-columns:repeat(2, minmax(0,1fr)); gap:14px;">
            <div>
                <label style="display:block; font-weight:700; font-size:0.85rem; margin-bottom:5px;">পূর্ণ নাম *</label>
                <input type="text" name="name" value="<?= htmlspecialchars($p['name'] ?? '') ?>" required style="width:100%; padding:9px 12px; border-radius:10px; border:1.5px solid #cbd5e1; box-sizing:border-box;">
            </div>
            <div>
                <label style="display:block; font-weight:700; font-size:0.85rem; margin-bottom:5px;">উপনাম (Alias)</label>
                <input type="text" name="alias" value="<?= htmlspecialchars($p['alias'] ?? '') ?>" style="width:100%; padding:9px 12px; border-radius:10px; border:1.5px solid #cbd5e1; box-sizing:border-box;">
            </div>
            <div>
                <label style="display:block; font-weight:700; font-size:0.85rem; margin-bottom:5px;">এনআইডি / পাসপোর্ট</label>
                <input type="text" name="nid_passport" value="<?= htmlspecialchars($p['nid_passport'] ?? '') ?>" style="width:100%; padding:9px 12px; border-radius:10px; border:1.5px solid #cbd5e1; box-sizing:border-box;">
            </div>
            <div>
                <label style="display:block; font-weight:700; font-size:0.85rem; margin-bottom:5px;">লিঙ্গ</label>
                <select name="gender" style="width:100%; padding:9px 12px; border-radius:10px; border:1.5px solid #cbd5e1; box-sizing:border-box;">
                    <option value="Male" <?= (($p['gender'] ?? '') === 'Male') ? 'selected' : '' ?>>পুরুষ</option>
                    <option value="Female" <?= (($p['gender'] ?? '') === 'Female') ? 'selected' : '' ?>>নারী</option>
                    <option value="Other" <?= (($p['gender'] ?? '') === 'Other') ? 'selected' : '' ?>>অন্যান্য</option>
                </select>
            </div>
            <div>
                <label style="display:block; font-weight:700; font-size:0.85rem; margin-bottom:5px;">বয়স</label>
                <input type="number" name="age" value="<?= htmlspecialchars($p['age'] ?? '') ?>" style="width:100%; padding:9px 12px; border-radius:10px; border:1.5px solid #cbd5e1; box-sizing:border-box;">
            </div>
            <div>
                <label style="display:block; font-weight:700; font-size:0.85rem; margin-bottom:5px;">উচ্চতা (সেমি)</label>
                <input type="number" name="height_cm" value="<?= htmlspecialchars($p['height_cm'] ?? '') ?>" style="width:100%; padding:9px 12px; border-radius:10px; border:1.5px solid #cbd5e1; box-sizing:border-box;">
            </div>
            <div>
                <label style="display:block; font-weight:700; font-size:0.85rem; margin-bottom:5px;">ফোন নম্বর</label>
                <input type="text" name="phone" value="<?= htmlspecialchars($p['phone'] ?? '') ?>" style="width:100%; padding:9px 12px; border-radius:10px; border:1.5px solid #cbd5e1; box-sizing:border-box;">
            </div>
            <div>
                <label style="display:block; font-weight:700; font-size:0.85rem; margin-bottom:5px;">সোশ্যাল মিডিয়া লিংক</label>
                <input type="url" name="social_media" value="<?= htmlspecialchars($p['social_media'] ?? '') ?>" style="width:100%; padding:9px 12px; border-radius:10px; border:1.5px solid #cbd5e1; box-sizing:border-box;">
            </div>
            <div style="grid-column:1/-1;">
                <label style="display:block; font-weight:700; font-size:0.85rem; margin-bottom:5px;">প্রোফাইল ছবির লিংক (URL)</label>
                <input type="url" name="photo_url" value="<?= htmlspecialchars($p['photo'] ?? '') ?>" style="width:100%; padding:9px 12px; border-radius:10px; border:1.5px solid #cbd5e1; box-sizing:border-box;">
            </div>
            <div style="grid-column:1/-1;">
                <label style="display:block; font-weight:700; font-size:0.85rem; margin-bottom:5px;">সম্পূর্ণ ঠিকানা</label>
                <input type="text" name="address" value="<?= htmlspecialchars($p['address'] ?? '') ?>" style="width:100%; padding:9px 12px; border-radius:10px; border:1.5px solid #cbd5e1; box-sizing:border-box;">
            </div>
            <div style="grid-column:1/-1; display:flex; gap:20px; align-items:center;">
                <label style="display:inline-flex; align-items:center; gap:6px; font-weight:700; cursor:pointer;">
                    <input type="checkbox" name="is_most_wanted" value="1" <?= !empty($p['is_most_wanted']) ? 'checked' : '' ?>> ★ বিশেষ এন্ট্রি
                </label>
                <label style="display:inline-flex; align-items:center; gap:6px; font-weight:700; cursor:pointer;">
                    <input type="checkbox" name="is_public" value="1" <?= (!isset($p['is_public']) || (int)$p['is_public'] === 1) ? 'checked' : '' ?>> পাবলিকলি দেখাবে
                </label>
            </div>
            <div style="grid-column:1/-1; text-align:right; margin-top:6px;">
                <button type="submit" style="background:#2563eb; color:#fff; border:none; border-radius:10px; padding:10px 22px; font-weight:700; cursor:pointer;">
                    <i class="fa-solid fa-floppy-disk"></i> আপডেট সংরক্ষণ করুন
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Inline Media Viewer Modal -->
<div id="recordMediaViewerModal" style="display:none; position:fixed; inset:0; background:rgba(15,23,42,0.75); z-index:99999; align-items:center; justify-content:center; padding:20px;" onclick="if(event.target===this){this.style.display='none';document.getElementById('recordMediaViewerBody').innerHTML='';}">
    <div style="background:#fff; border-radius:16px; max-width:920px; width:100%; max-height:88vh; overflow:hidden; display:flex; flex-direction:column;">
        <div style="padding:14px 20px; border-bottom:1px solid #e2e8f0; display:flex; justify-content:space-between; align-items:center;">
            <strong id="recordMediaViewerTitle" style="color:#0f172a;">মিডিয়া প্রিভিউ</strong>
            <button type="button" onclick="document.getElementById('recordMediaViewerModal').style.display='none';document.getElementById('recordMediaViewerBody').innerHTML='';" style="border:none; background:#f1f5f9; width:32px; height:32px; border-radius:50%; font-size:18px; cursor:pointer;">&times;</button>
        </div>
        <div id="recordMediaViewerBody" style="padding:16px; overflow:auto; height:72vh;"></div>
    </div>
</div>

<script>
function openEditPersonModal() {
    document.getElementById('editPersonModal').style.display = 'flex';
}
function toEmbedUrlJS(url) {
    let m = url.match(/(?:youtube\.com\/watch\?v=|youtu\.be\/|youtube\.com\/embed\/|youtube\.com\/shorts\/)([a-zA-Z0-9_-]{6,})/i);
    if (m) return `https://www.youtube.com/embed/${m[1]}`;
    m = url.match(/drive\.google\.com\/(?:drive\/(?:u\/\d+\/)?folders\/)([a-zA-Z0-9_-]+)/i);
    if (m) return `https://drive.google.com/embeddedfolderview?id=${m[1]}#grid`;
    m = url.match(/drive\.google\.com\/(?:file\/d\/|open\?id=|uc\?id=)([a-zA-Z0-9_-]+)/i);
    if (m) return `https://drive.google.com/file/d/${m[1]}/preview`;
    return url;
}
function openInlineMediaViewer(url, title) {
    const modal = document.getElementById('recordMediaViewerModal');
    const body = document.getElementById('recordMediaViewerBody');
    document.getElementById('recordMediaViewerTitle').textContent = title || 'মিডিয়া প্রিভিউ';
    const embed = toEmbedUrlJS(url);
    if (/\.(mp4|webm|ogg)(\?|$)/i.test(url)) {
        body.innerHTML = `<video src="${url}" controls autoplay style="width:100%; max-height:66vh; border-radius:10px; background:#000;"></video>`;
    } else {
        body.innerHTML = `<iframe src="${embed}" style="width:100%; height:100%; border:none; border-radius:10px;" allowfullscreen></iframe>`;
    }
    modal.style.display = 'flex';
}
<?php if (!empty($_GET['edit'])): ?>
document.addEventListener('DOMContentLoaded', openEditPersonModal);
<?php endif; ?>
</script>

<?php require APPROOT . '/Views/admin/footer.php'; ?>

