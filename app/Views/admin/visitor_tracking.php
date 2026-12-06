<?php require_once APPROOT . '/Views/admin/header.php'; ?>
<?php
$tab = $data['active_tab'] ?? 'overview';
$sum = $data['summary'] ?? [];
?>
<style>
    .vt-header { display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 14px; margin-bottom: 22px; }
    .vt-tabs { display: flex; gap: 8px; flex-wrap: wrap; margin-bottom: 22px; border-bottom: 1px solid #e2e8f0; padding-bottom: 12px; }
    .vt-tab {
        display: inline-flex; align-items: center; gap: 7px; padding: 9px 16px; border-radius: 10px;
        font-size: 13.5px; font-weight: 600; text-decoration: none; color: #475569; background: #ffffff;
        border: 1px solid #e2e8f0; transition: all 0.2s;
    }
    .vt-tab:hover { background: #f8fafc; color: #1e293b; border-color: #cbd5e1; }
    .vt-tab.active { background: #2563eb; color: #ffffff; border-color: #2563eb; box-shadow: 0 4px 12px rgba(37,99,235,0.22); }
    .vt-stats-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(175px, 1fr)); gap: 14px; margin-bottom: 22px; }
    .vt-stat-card { background: #ffffff; border: 1px solid #e2e8f0; border-radius: 14px; padding: 16px 18px; box-shadow: 0 1px 3px rgba(0,0,0,0.03); }
    .vt-stat-label { font-size: 12px; font-weight: 600; color: #64748b; margin-bottom: 6px; display: flex; align-items: center; gap: 6px; }
    .vt-stat-val { font-size: 24px; font-weight: 800; color: #0f172a; line-height: 1.2; }
    .vt-card { background: #ffffff; border: 1px solid #e2e8f0; border-radius: 16px; padding: 20px; box-shadow: 0 1px 4px rgba(0,0,0,0.03); margin-bottom: 22px; }
    .vt-card-title { font-size: 16px; font-weight: 700; color: #0f172a; margin: 0 0 14px 0; display: flex; align-items: center; justify-content: space-between; gap: 10px; flex-wrap: wrap; }
    .vt-grid-2 { display: grid; grid-template-columns: repeat(auto-fit, minmax(340px, 1fr)); gap: 20px; margin-bottom: 22px; }
    .vt-table-wrap { overflow-x: auto; }
    .vt-table { width: 100%; border-collapse: collapse; font-size: 13.5px; }
    .vt-table th { text-align: left; padding: 10px 12px; background: #f8fafc; color: #475569; font-weight: 700; border-bottom: 1px solid #e2e8f0; white-space: nowrap; }
    .vt-table td { padding: 10px 12px; border-bottom: 1px solid #f1f5f9; color: #1e293b; vertical-align: middle; }
    .vt-table tr:hover td { background: #f8fafc; }
    .vt-badge { display: inline-flex; align-items: center; gap: 4px; padding: 3px 9px; border-radius: 999px; font-size: 11.5px; font-weight: 700; }
    .vt-badge-green { background: #ecfdf5; color: #047857; border: 1px solid #a7f3d0; }
    .vt-badge-red { background: #fef2f2; color: #dc2626; border: 1px solid #fecaca; }
    .vt-badge-blue { background: #eff6ff; color: #1d4ed8; border: 1px solid #bfdbfe; }
    .vt-badge-gray { background: #f1f5f9; color: #475569; border: 1px solid #e2e8f0; }
</style>

<div class="vt-header">
    <div>
        <h2 style="margin: 0; font-size: 1.55rem; font-weight: 800; color: #0f172a; display: flex; align-items: center; gap: 10px;">
            <i class="fas fa-chart-line" style="color: #059669;"></i> Visitor Tracking (ভিজিটর ট্র্যাকিং)
        </h2>
        <p style="margin: 4px 0 0 0; font-size: 13.5px; color: #64748b;">
            ফ্রন্টএন্ড ভিজিটররা কী সার্চ করছে, কোন IP ও দেশ থেকে আসছে এবং কোন পেজগুলো বেশি দেখছে তার বিস্তারিত বিশ্লেষণ।
        </p>
    </div>
    <div style="display: flex; gap: 8px; flex-wrap: wrap;">
        <form action="<?= URLROOT ?>/admin/clear_visitor_logs" method="POST" onsubmit="return confirm('আপনি কি ভিজিটর বা সার্চ লগ মুছে ফেলতে চান?');">
            <?= csrf_field() ?>
            <input type="hidden" name="type" value="<?= $tab === 'searches' ? 'searches' : 'visits' ?>">
            <button type="submit" class="btn btn-secondary" style="border-radius: 10px; font-size: 13px; padding: 8px 14px; border: 1px solid #fecaca; background: #fef2f2; color: #dc2626; font-weight: 600; cursor: pointer;">
                <i class="fas fa-trash-alt"></i> <?= $tab === 'searches' ? 'Clear Search Logs' : 'Clear Visit Logs' ?>
            </button>
        </form>
    </div>
</div>

<?php if (isset($_GET['msg']) && $_GET['msg'] === 'cleared'): ?>
    <div style="background: #ecfdf5; border: 1px solid #a7f3d0; color: #047857; padding: 12px 16px; border-radius: 10px; margin-bottom: 18px; font-weight: 600; font-size: 13.5px;">
        <i class="fas fa-check-circle"></i> লগ সফলভাবে ক্লিয়ার করা হয়েছে!
    </div>
<?php endif; ?>

<div class="vt-tabs">
    <a href="<?= URLROOT ?>/admin/visitor_overview" class="vt-tab <?= $tab === 'overview' ? 'active' : '' ?>"><i class="fas fa-tachometer-alt"></i> Overview & Trends</a>
    <a href="<?= URLROOT ?>/admin/visitor_searches" class="vt-tab <?= $tab === 'searches' ? 'active' : '' ?>"><i class="fas fa-search"></i> Search Tracking (সার্চ লগ)</a>
    <a href="<?= URLROOT ?>/admin/visitor_locations" class="vt-tab <?= $tab === 'locations' ? 'active' : '' ?>"><i class="fas fa-map-marker-alt"></i> IP & Countries (আইপি ও দেশ)</a>
    <a href="<?= URLROOT ?>/admin/visitor_visits" class="vt-tab <?= $tab === 'visits' ? 'active' : '' ?>"><i class="fas fa-shoe-prints"></i> Live Visits & Sources</a>
</div>

<div class="vt-stats-grid">
    <div class="vt-stat-card">
        <div class="vt-stat-label"><i class="fas fa-eye" style="color: #2563eb;"></i> মোট ভিজিট (Tracked)</div>
        <div class="vt-stat-val"><?= number_format($sum['total_visits'] ?? 0) ?></div>
    </div>
    <div class="vt-stat-card">
        <div class="vt-stat-label"><i class="fas fa-calendar-day" style="color: #059669;"></i> আজকের ভিজিট</div>
        <div class="vt-stat-val"><?= number_format($sum['today_visits'] ?? 0) ?></div>
    </div>
    <div class="vt-stat-card">
        <div class="vt-stat-label"><i class="fas fa-network-wired" style="color: #7c3aed;"></i> ইউনিক IP</div>
        <div class="vt-stat-val"><?= number_format($sum['unique_ips'] ?? 0) ?></div>
    </div>
    <div class="vt-stat-card">
        <div class="vt-stat-label"><i class="fas fa-globe-asia" style="color: #0891b2;"></i> মোট দেশ</div>
        <div class="vt-stat-val"><?= number_format($sum['unique_countries'] ?? 0) ?></div>
    </div>
    <div class="vt-stat-card">
        <div class="vt-stat-label"><i class="fas fa-search" style="color: #d97706;"></i> মোট সার্চ হিট</div>
        <div class="vt-stat-val"><?= number_format($sum['total_searches'] ?? 0) ?></div>
    </div>
    <div class="vt-stat-card">
        <div class="vt-stat-label"><i class="fas fa-exclamation-triangle" style="color: #dc2626;"></i> কন্টেন্ট নেই (০ রেজাল্ট)</div>
        <div class="vt-stat-val" style="color: #dc2626;"><?= number_format($sum['zero_result_searches'] ?? 0) ?></div>
    </div>
</div>

<?php if ($tab === 'overview'): ?>
    <div class="vt-card">
        <h3 class="vt-card-title"><span><i class="fas fa-chart-area" style="color: #2563eb;"></i> গত ৭ দিনের ভিজিট ও সার্চ ট্রেন্ড</span></h3>
        <div style="height: 260px;"><canvas id="vtTrendChart"></canvas></div>
    </div>

    <div class="vt-grid-2">
        <div class="vt-card">
            <h3 class="vt-card-title">
                <span><i class="fas fa-search" style="color: #d97706;"></i> ভিজিটররা যা খুঁজছে (Top Searches)</span>
                <a href="<?= URLROOT ?>/admin/visitor_searches" style="font-size: 12.5px; color: #2563eb; text-decoration: none;">সব দেখুন &rarr;</a>
            </h3>
            <div class="vt-table-wrap">
                <table class="vt-table">
                    <thead><tr><th>সার্চ টপিক</th><th>হিট</th><th>ফলাফল</th></tr></thead>
                    <tbody>
                        <?php if (empty($data['top_searches'])): ?>
                            <tr><td colspan="3" style="text-align:center; color:#94a3b8; padding:24px;">এখনো কোনো সার্চ রেকর্ড নেই।</td></tr>
                        <?php else: foreach (array_slice($data['top_searches'], 0, 10) as $sq): ?>
                            <tr>
                                <td style="font-weight: 600;"><?= htmlspecialchars($sq['query']) ?></td>
                                <td><span class="vt-badge vt-badge-blue"><?= (int)$sq['hits'] ?></span></td>
                                <td>
                                    <?php if ((int)$sq['results_count'] === 0): ?>
                                        <span class="vt-badge vt-badge-red">০ রেজাল্ট</span>
                                    <?php else: ?>
                                        <span class="vt-badge vt-badge-green"><?= (int)$sq['results_count'] ?>টি</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="vt-card">
            <h3 class="vt-card-title">
                <span><i class="fas fa-globe" style="color: #059669;"></i> দেশ অনুযায়ী ভিজিটর (Top Countries)</span>
                <a href="<?= URLROOT ?>/admin/visitor_locations" style="font-size: 12.5px; color: #2563eb; text-decoration: none;">সব দেখুন &rarr;</a>
            </h3>
            <div class="vt-table-wrap">
                <table class="vt-table">
                    <thead><tr><th>দেশ</th><th>ভিজিট</th><th>ইউনিক IP</th></tr></thead>
                    <tbody>
                        <?php if (empty($data['country_stats'])): ?>
                            <tr><td colspan="3" style="text-align:center; color:#94a3b8; padding:24px;">এখনো কোনো ভিজিট রেকর্ড নেই।</td></tr>
                        <?php else: foreach (array_slice($data['country_stats'], 0, 10) as $cs): ?>
                            <tr>
                                <td style="font-weight: 600;"><?= htmlspecialchars($cs['country']) ?> <?= !empty($cs['country_code']) ? '<span style="color:#94a3b8;font-size:11px;">(' . htmlspecialchars($cs['country_code']) . ')</span>' : '' ?></td>
                                <td><span class="vt-badge vt-badge-green"><?= (int)$cs['visits'] ?></span></td>
                                <td><?= (int)$cs['unique_ips'] ?></td>
                            </tr>
                        <?php endforeach; endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
<?php endif; ?>

<?php if ($tab === 'searches'): ?>
    <div class="vt-card">
        <form method="GET" action="<?= URLROOT ?>/admin/visitor_searches" style="display: flex; gap: 10px; flex-wrap: wrap; align-items: center; margin-bottom: 16px;">
            <input type="text" name="q" value="<?= htmlspecialchars($data['search_filter'] ?? '') ?>" placeholder="সার্চ কোয়েরি খুঁজুন..." style="padding: 8px 12px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13.5px; min-width: 240px;">
            <label style="display: inline-flex; align-items: center; gap: 6px; font-size: 13px; font-weight: 600; color: #dc2626; cursor: pointer;">
                <input type="checkbox" name="zero" value="1" <?= !empty($data['zero_only']) ? 'checked' : '' ?>> শুধু যেগুলোর কন্টেন্ট নেই (০ রেজাল্ট)
            </label>
            <button type="submit" style="padding: 8px 16px; border-radius: 8px; border: none; background: #2563eb; color: #fff; font-weight: 600; cursor: pointer;">ফিল্টার</button>
            <?php if (!empty($data['search_filter']) || !empty($data['zero_only'])): ?>
                <a href="<?= URLROOT ?>/admin/visitor_searches" style="font-size: 13px; color: #64748b; text-decoration: none;">রিসেট</a>
            <?php endif; ?>
        </form>

        <h3 class="vt-card-title"><span><i class="fas fa-fire" style="color: #d97706;"></i> ভিজিটররা সাইটে যা যা সার্চ করছে (Aggregated Queries)</span></h3>
        <div class="vt-table-wrap">
            <table class="vt-table">
                <thead>
                    <tr>
                        <th>সার্চ করা শব্দ / বিষয়</th>
                        <th>মোট খোঁজা হয়েছে</th>
                        <th>সাইটে ফলাফল</th>
                        <th>সর্বশেষ সার্চ</th>
                        <th>অ্যাকশন</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($data['top_searches'])): ?>
                        <tr><td colspan="5" style="text-align:center; color:#94a3b8; padding:28px;">কোনো সার্চ ডাটা পাওয়া যায়নি।</td></tr>
                    <?php else: foreach ($data['top_searches'] as $sq): ?>
                        <tr>
                            <td style="font-weight: 700; color: #0f172a;"><?= htmlspecialchars($sq['query']) ?></td>
                            <td><span class="vt-badge vt-badge-blue"><?= (int)$sq['hits'] ?> বার</span></td>
                            <td>
                                <?php if ((int)$sq['results_count'] === 0): ?>
                                    <span class="vt-badge vt-badge-red">০টি (কন্টেন্ট নেই)</span>
                                <?php else: ?>
                                    <span class="vt-badge vt-badge-green"><?= (int)$sq['results_count'] ?>টি পাওয়া গেছে</span>
                                <?php endif; ?>
                            </td>
                            <td style="color: #64748b; font-size: 12.5px;"><?= date('d M Y, h:i A', strtotime($sq['last_searched_at'])) ?></td>
                            <td>
                                <a href="<?= URLROOT ?>/admin/add_post?title=<?= urlencode($sq['query']) ?>" class="vt-badge vt-badge-green" style="text-decoration: none;">
                                    <i class="fas fa-plus"></i> পোস্ট লিখুন
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <div class="vt-card">
        <h3 class="vt-card-title"><span><i class="fas fa-history" style="color: #2563eb;"></i> সাম্প্রতিক প্রতিটি সার্চ টাইমলাইন (IP ও সময়সহ)</span></h3>
        <div class="vt-table-wrap">
            <table class="vt-table">
                <thead><tr><th>সময়</th><th>সার্চ টপিক</th><th>ফলাফল</th><th>IP ঠিকানা</th><th>দেশ</th><th>সোর্স</th></tr></thead>
                <tbody>
                    <?php if (empty($data['recent_searches'])): ?>
                        <tr><td colspan="6" style="text-align:center; color:#94a3b8; padding:24px;">এখনো কোনো সার্চ ইভেন্ট রেকর্ড হয়নি।</td></tr>
                    <?php else: foreach ($data['recent_searches'] as $ev): ?>
                        <tr>
                            <td style="font-size: 12px; color: #64748b; white-space: nowrap;"><?= date('d M, h:i A', strtotime($ev['searched_at'])) ?></td>
                            <td style="font-weight: 600;"><?= htmlspecialchars($ev['query']) ?></td>
                            <td><span class="vt-badge <?= (int)$ev['results_count'] === 0 ? 'vt-badge-red' : 'vt-badge-green' ?>"><?= (int)$ev['results_count'] ?></span></td>
                            <td style="font-family: monospace; font-size: 12.5px;"><?= htmlspecialchars($ev['ip_address']) ?></td>
                            <td><?= htmlspecialchars($ev['country'] ?: 'Unknown') ?></td>
                            <td><span class="vt-badge vt-badge-gray"><?= htmlspecialchars($ev['source']) ?></span></td>
                        </tr>
                    <?php endforeach; endif; ?>
                </tbody>
            </table>
        </div>
    </div>
<?php endif; ?>

<?php if ($tab === 'locations'): ?>
    <div class="vt-card">
        <h3 class="vt-card-title"><span><i class="fas fa-globe-asia" style="color: #059669;"></i> দেশ অনুযায়ী ভিজিটর পরিসংখ্যান</span></h3>
        <div class="vt-table-wrap">
            <table class="vt-table">
                <thead><tr><th>দেশ</th><th>কোড</th><th>মোট ভিজিট</th><th>ইউনিক IP</th></tr></thead>
                <tbody>
                    <?php if (empty($data['country_stats'])): ?>
                        <tr><td colspan="4" style="text-align:center; color:#94a3b8; padding:24px;">এখনো কোনো লোকেশন ডাটা নেই।</td></tr>
                    <?php else: foreach ($data['country_stats'] as $cs): ?>
                        <tr>
                            <td style="font-weight: 700;"><?= htmlspecialchars($cs['country']) ?></td>
                            <td><span class="vt-badge vt-badge-gray"><?= htmlspecialchars($cs['country_code'] ?: '-') ?></span></td>
                            <td><span class="vt-badge vt-badge-green"><?= (int)$cs['visits'] ?></span></td>
                            <td><?= (int)$cs['unique_ips'] ?></td>
                        </tr>
                    <?php endforeach; endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <div class="vt-card">
        <h3 class="vt-card-title"><span><i class="fas fa-network-wired" style="color: #7c3aed;"></i> ভিজিটরদের IP ঠিকানা, শহর ও ISP তালিকা</span></h3>
        <div class="vt-table-wrap">
            <table class="vt-table">
                <thead><tr><th>IP ঠিকানা</th><th>দেশ ও শহর</th><th>ISP / নেটওয়ার্ক</th><th>ডিভাইস ও ব্রাউজার</th><th>ভিজিট</th><th>সর্বশেষ পেজ</th><th>সর্বশেষ দেখা গেছে</th></tr></thead>
                <tbody>
                    <?php if (empty($data['ip_logs'])): ?>
                        <tr><td colspan="7" style="text-align:center; color:#94a3b8; padding:24px;">এখনো কোনো IP লগ নেই।</td></tr>
                    <?php else: foreach ($data['ip_logs'] as $ip): ?>
                        <tr>
                            <td style="font-family: monospace; font-weight: 700; color: #1d4ed8;"><?= htmlspecialchars($ip['ip_address']) ?></td>
                            <td><?= htmlspecialchars($ip['country'] ?: 'Unknown') ?><?= !empty($ip['city']) ? ', ' . htmlspecialchars($ip['city']) : '' ?></td>
                            <td style="font-size: 12.5px; color: #475569;"><?= htmlspecialchars($ip['isp'] ?: '-') ?></td>
                            <td><span class="vt-badge vt-badge-gray"><?= htmlspecialchars($ip['device_type']) ?> · <?= htmlspecialchars($ip['browser']) ?></span></td>
                            <td><span class="vt-badge vt-badge-blue"><?= (int)$ip['visit_count'] ?></span></td>
                            <td style="max-width: 220px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;" title="<?= htmlspecialchars($ip['last_page']) ?>"><?= htmlspecialchars($ip['last_page']) ?></td>
                            <td style="font-size: 12px; color: #64748b; white-space: nowrap;"><?= date('d M, h:i A', strtotime($ip['last_seen'])) ?></td>
                        </tr>
                    <?php endforeach; endif; ?>
                </tbody>
            </table>
        </div>
    </div>
<?php endif; ?>

<?php if ($tab === 'visits'): ?>
    <div class="vt-grid-2">
        <div class="vt-card">
            <h3 class="vt-card-title"><span><i class="fas fa-file-alt" style="color: #2563eb;"></i> জনপ্রিয় পেজসমূহ (Top Pages)</span></h3>
            <div class="vt-table-wrap">
                <table class="vt-table">
                    <thead><tr><th>পেজ URL</th><th>ভিজিট</th><th>ইউনিক IP</th></tr></thead>
                    <tbody>
                        <?php if (empty($data['top_pages'])): ?>
                            <tr><td colspan="3" style="text-align:center; color:#94a3b8; padding:24px;">ডাটা নেই।</td></tr>
                        <?php else: foreach ($data['top_pages'] as $pg): ?>
                            <tr>
                                <td style="max-width: 260px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;" title="<?= htmlspecialchars($pg['page_url']) ?>"><?= htmlspecialchars($pg['page_url']) ?></td>
                                <td><span class="vt-badge vt-badge-blue"><?= (int)$pg['hits'] ?></span></td>
                                <td><?= (int)$pg['unique_visitors'] ?></td>
                            </tr>
                        <?php endforeach; endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="vt-card">
            <h3 class="vt-card-title"><span><i class="fas fa-share-alt" style="color: #059669;"></i> ট্রাফিক সোর্স ও ডিভাইস (Referrers & Devices)</span></h3>
            <div class="vt-table-wrap" style="margin-bottom: 16px;">
                <table class="vt-table">
                    <thead><tr><th>রেফারার / সোর্স</th><th>ভিজিট</th></tr></thead>
                    <tbody>
                        <?php if (empty($data['top_referrers'])): ?>
                            <tr><td colspan="2" style="text-align:center; color:#94a3b8; padding:16px;">ডাটা নেই।</td></tr>
                        <?php else: foreach ($data['top_referrers'] as $rf): ?>
                            <tr>
                                <td style="max-width: 260px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;"><?= htmlspecialchars($rf['ref_source']) ?></td>
                                <td><span class="vt-badge vt-badge-green"><?= (int)$rf['hits'] ?></span></td>
                            </tr>
                        <?php endforeach; endif; ?>
                    </tbody>
                </table>
            </div>
            <div class="vt-table-wrap">
                <table class="vt-table">
                    <thead><tr><th>ডিভাইস</th><th>ব্রাউজার</th><th>OS</th><th>ভিজিট</th></tr></thead>
                    <tbody>
                        <?php foreach ($data['device_breakdown'] ?? [] as $dv): ?>
                            <tr>
                                <td><?= htmlspecialchars($dv['device_type']) ?></td>
                                <td><?= htmlspecialchars($dv['browser']) ?></td>
                                <td><?= htmlspecialchars($dv['os']) ?></td>
                                <td><span class="vt-badge vt-badge-gray"><?= (int)$dv['hits'] ?></span></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="vt-card">
        <h3 class="vt-card-title"><span><i class="fas fa-shoe-prints" style="color: #7c3aed;"></i> লাইভ ভিজিট অ্যাক্টিভিটি (সর্বশেষ ১০০ ভিজিট)</span></h3>
        <div class="vt-table-wrap">
            <table class="vt-table">
                <thead><tr><th>সময়</th><th>IP ঠিকানা</th><th>দেশ</th><th>পেজ URL</th><th>রেফারার</th><th>ডিভাইস / ব্রাউজার</th></tr></thead>
                <tbody>
                    <?php if (empty($data['recent_visits'])): ?>
                        <tr><td colspan="6" style="text-align:center; color:#94a3b8; padding:24px;">এখনো কোনো ভিজিট রেকর্ড হয়নি।</td></tr>
                    <?php else: foreach ($data['recent_visits'] as $v): ?>
                        <tr>
                            <td style="font-size: 12px; color: #64748b; white-space: nowrap;"><?= date('d M, h:i A', strtotime($v['visited_at'])) ?></td>
                            <td style="font-family: monospace; font-size: 12.5px;"><?= htmlspecialchars($v['ip_address']) ?></td>
                            <td><?= htmlspecialchars($v['country'] ?: 'Unknown') ?></td>
                            <td style="max-width: 240px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;" title="<?= htmlspecialchars($v['page_url']) ?>"><?= htmlspecialchars($v['page_url']) ?></td>
                            <td style="max-width: 180px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; color: #64748b; font-size: 12px;"><?= htmlspecialchars($v['referrer'] ?: 'Direct') ?></td>
                            <td><span class="vt-badge vt-badge-gray"><?= htmlspecialchars($v['device_type']) ?> · <?= htmlspecialchars($v['browser']) ?> (<?= htmlspecialchars($v['os']) ?>)</span></td>
                        </tr>
                    <?php endforeach; endif; ?>
                </tbody>
            </table>
        </div>
    </div>
<?php endif; ?>

<?php if ($tab === 'overview'): ?>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const el = document.getElementById('vtTrendChart');
    if (el && typeof Chart !== 'undefined') {
        const rows = <?= json_encode($data['daily_chart'] ?? []) ?>;
        new Chart(el, {
            type: 'line',
            data: {
                labels: rows.map(r => r.label),
                datasets: [
                    {
                        label: 'Page Visits',
                        data: rows.map(r => r.visits),
                        borderColor: '#2563eb',
                        backgroundColor: 'rgba(37,99,235,0.08)',
                        tension: 0.35,
                        fill: true
                    },
                    {
                        label: 'Searches',
                        data: rows.map(r => r.searches),
                        borderColor: '#059669',
                        backgroundColor: 'rgba(5,150,105,0.08)',
                        tension: 0.35,
                        fill: true
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: { y: { beginAtZero: true } }
            }
        });
    }
});
</script>
<?php endif; ?>

<?php require_once APPROOT . '/Views/admin/footer.php'; ?>
