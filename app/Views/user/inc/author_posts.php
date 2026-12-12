<?php
/**
 * Author's own posts list (rendered INSIDE the user panel "লেখক প্যানেল" tab).
 * Expected parent scope: $authorMyPosts (array of rows), URLROOT.
 */
$apPosts = isset($authorMyPosts) && is_array($authorMyPosts) ? $authorMyPosts : [];

$apCounts = ['total' => 0, 'draft' => 0, 'pending' => 0, 'published' => 0, 'rejected' => 0];
foreach ($apPosts as $apRow) {
    $apStatus = (string)($apRow['status'] ?? '');
    $apCounts['total']++;
    if (isset($apCounts[$apStatus]) && $apStatus !== 'total') {
        $apCounts[$apStatus]++;
    }
}

$apStatusLabels = [
    'draft'     => 'খসড়া',
    'pending'   => 'অপেক্ষমাণ',
    'published' => 'প্রকাশিত',
    'rejected'  => 'বাতিল',
];
$apStatusClasses = [
    'draft'     => 'up-ap-status-draft',
    'pending'   => 'up-ap-status-pending',
    'published' => 'up-ap-status-published',
    'rejected'  => 'up-ap-status-rejected',
];
?>

<div class="up-ap-card">
    <div class="up-ap-head">
        <h2 class="up-aw-title" style="font-size: 1.1rem;">
            <i class="fas fa-list" style="color: #0f766e;"></i> লেখার তালিকা
        </h2>
        <?php if (!empty($apPosts)): ?>
            <span style="font-size: 0.82rem; color: #475569; font-weight: 700;">সর্বমোট <?= (int)$apCounts['total'] ?> টি লেখা</span>
        <?php endif; ?>
        <a class="up-btn-primary" href="<?= URLROOT ?>/user/author" style="margin-left: auto; text-decoration: none; white-space: nowrap;"><i class="fas fa-plus"></i> নতুন লেখা / খসড়া</a>
    </div>

    <div class="up-ap-strip">
        <div class="up-ap-stat">
            <span class="up-ap-stat-num"><?= (int)$apCounts['total'] ?></span>
            <span class="up-ap-stat-label">মোট</span>
        </div>
        <div class="up-ap-stat">
            <span class="up-ap-stat-num"><?= (int)$apCounts['draft'] ?></span>
            <span class="up-ap-stat-label">খসড়া</span>
        </div>
        <div class="up-ap-stat">
            <span class="up-ap-stat-num"><?= (int)$apCounts['pending'] ?></span>
            <span class="up-ap-stat-label">অপেক্ষমাণ</span>
        </div>
        <div class="up-ap-stat">
            <span class="up-ap-stat-num"><?= (int)$apCounts['published'] ?></span>
            <span class="up-ap-stat-label">প্রকাশিত</span>
        </div>
        <div class="up-ap-stat">
            <span class="up-ap-stat-num"><?= (int)$apCounts['rejected'] ?></span>
            <span class="up-ap-stat-label">বাতিল</span>
        </div>
    </div>

    <?php if (empty($apPosts)): ?>
        <div class="up-ap-empty">
            <i class="fas fa-feather"></i><br>
            এখনো কোনো লেখা জমা দেওয়া হয়নি।
        </div>
    <?php else: ?>
        <div class="up-ap-table-wrap">
            <table class="up-ap-table">
                <thead>
                    <tr>
                        <th>শিরোনাম</th>
                        <th>স্ট্যাটাস</th>
                        <th>তারিখ</th>
                        <th>পাঠক</th>
                        <th>অ্যাকশন</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($apPosts as $apPost): ?>
                        <?php
                        $apId     = (int)($apPost['id'] ?? 0);
                        $apState  = (string)($apPost['status'] ?? '');
                        $apLabel  = $apStatusLabels[$apState] ?? ($apState !== '' ? $apState : 'অজানা');
                        $apClass  = $apStatusClasses[$apState] ?? 'up-ap-status-pending';
                        $apDate   = !empty($apPost['created_at']) ? date('d M Y', strtotime((string)$apPost['created_at'])) : '-';
                        $apTitle  = trim((string)($apPost['title'] ?? '')) !== '' ? (string)$apPost['title'] : '(শিরোনামহীন খসড়া)';
                        ?>
                        <tr>
                            <td>
                                <a class="up-ap-post-title" href="<?= URLROOT ?>/user/author?edit=<?= $apId ?>"><?= htmlspecialchars($apTitle) ?></a>
                            </td>
                            <td><span class="up-ap-status <?= $apClass ?>"><?= htmlspecialchars($apLabel) ?></span></td>
                            <td style="white-space: nowrap;"><?= htmlspecialchars($apDate) ?></td>
                            <td style="white-space: nowrap;"><?= (int)($apPost['views'] ?? 0) ?></td>
                            <td>
                                <div class="up-ap-actions">
                                    <a class="up-ap-link" href="<?= URLROOT ?>/user/author?edit=<?= $apId ?>"><i class="fas fa-pen"></i> <?= $apState === 'draft' ? 'চালিয়ে যান' : 'সম্পাদনা' ?></a>
                                    <?php if ($apState === 'published'): ?>
                                        <a class="up-ap-link" href="<?= URLROOT ?>/p/<?= $apId ?>"><i class="fas fa-eye"></i> দেখুন</a>
                                    <?php endif; ?>
                                    <form method="POST" action="<?= URLROOT ?>/user/author_post_delete/<?= $apId ?>" onsubmit="return confirm('আপনি কি এই লেখাটি মুছে ফেলতে চান?');" style="margin: 0; display: inline;">
                                        <?= csrf_field() ?>
                                        <button type="submit" class="up-ap-del"><i class="fas fa-trash"></i> মুছুন</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>
