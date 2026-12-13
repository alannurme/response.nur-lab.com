<?php require_once APPROOT . '/Views/admin/header.php'; ?>
<?php $customers = $data['customers'] ?? []; ?>

<div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:12px; margin-bottom:20px;">
    <div>
        <h2 style="margin:0; font-size:1.5rem; font-weight:800; color:#0f172a;">
            <i class="fas fa-users" style="color:#059669;"></i> User Management (Registered Users)
        </h2>
        <p style="margin:4px 0 0; color:#64748b; font-size:13.5px;">View all registered users, edit / ban / delete them, and open the live user panel preview.</p>
    </div>
    <div style="display:flex; gap:10px; flex-wrap:wrap;">
        <a href="<?= URLROOT ?>/user/panel" target="_blank" style="padding:9px 16px; border-radius:10px; background:#fef3c7; color:#b45309; border:1px solid #fcd34d; font-weight:700; text-decoration:none; font-size:13px;">
            <i class="fas fa-eye"></i> View User Panel Preview
        </a>
        <a href="<?= URLROOT ?>/admin/add_site_user" style="padding:9px 16px; border-radius:10px; background:#059669; color:#ffffff; font-weight:700; text-decoration:none; font-size:13px;">
            <i class="fas fa-user-plus"></i> Add New User
        </a>
    </div>
</div>

<div style="background:#fff; border:1px solid #e2e8f0; border-radius:14px; overflow:hidden; box-shadow:0 2px 8px rgba(0,0,0,0.03);">
    <div style="overflow-x:auto;">
        <table style="width:100%; border-collapse:collapse; font-size:13.5px;">
            <thead>
                <tr style="background:#f8fafc; border-bottom:1px solid #e2e8f0; text-align:left;">
                    <th style="padding:12px 16px; color:#475569;">ID</th>
                    <th style="padding:12px 16px; color:#475569;">Name</th>
                    <th style="padding:12px 16px; color:#475569;">Mobile</th>
                    <th style="padding:12px 16px; color:#475569;">Email</th>
                    <th style="padding:12px 16px; color:#475569;">Status</th>
                    <th style="padding:12px 16px; color:#475569;">Date</th>
                    <th style="padding:12px 16px; color:#475569; text-align:right;">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($customers)): ?>
                    <tr><td colspan="7" style="padding:30px; text-align:center; color:#64748b;">No users registered yet.</td></tr>
                <?php else: foreach ($customers as $c): ?>
                    <tr style="border-bottom:1px solid #f1f5f9;">
                        <td style="padding:12px 16px; font-weight:700; color:#334155;">#<?= (int)$c['id'] ?></td>
                        <td style="padding:12px 16px; font-weight:700; color:#0f172a;"><?= htmlspecialchars($c['name']) ?></td>
                        <td style="padding:12px 16px; color:#334155;"><?= htmlspecialchars($c['phone']) ?></td>
                        <td style="padding:12px 16px; color:#64748b;"><?= htmlspecialchars($c['email'] ?? '-') ?></td>
                        <td style="padding:12px 16px;">
                            <?php if (!empty($c['is_banned'])): ?>
                                <span style="background:#fee2e2; color:#b91c1c; padding:3px 10px; border-radius:20px; font-size:12px; font-weight:700;">Banned</span>
                            <?php else: ?>
                                <span style="background:#dcfce7; color:#15803d; padding:3px 10px; border-radius:20px; font-size:12px; font-weight:700;">Active</span>
                            <?php endif; ?>
                        </td>
                        <td style="padding:12px 16px; color:#64748b; font-size:12.5px;"><?= htmlspecialchars($c['created_at'] ?? '') ?></td>
                        <td style="padding:12px 16px; text-align:right; white-space:nowrap;">
                            <a href="<?= URLROOT ?>/user/panel?preview_user=<?= (int)$c['id'] ?>" target="_blank" style="padding:5px 10px; border-radius:7px; background:#fef3c7; color:#b45309; text-decoration:none; font-weight:700; font-size:12px; margin-right:4px;" title="View this user panel">
                                <i class="fas fa-eye"></i> View Panel
                            </a>
                            <a href="<?= URLROOT ?>/admin/edit_site_user/<?= (int)$c['id'] ?>" style="padding:5px 10px; border-radius:7px; background:#eff6ff; color:#1d4ed8; text-decoration:none; font-weight:700; font-size:12px; margin-right:4px;">Edit</a>
                            <?php if (!empty($c['is_banned'])): ?>
                                <a href="<?= URLROOT ?>/admin/unban_site_user/<?= (int)$c['id'] ?>" style="padding:5px 10px; border-radius:7px; background:#dcfce7; color:#15803d; text-decoration:none; font-weight:700; font-size:12px; margin-right:4px;">Unban</a>
                            <?php else: ?>
                                <a href="<?= URLROOT ?>/admin/ban_site_user/<?= (int)$c['id'] ?>" onclick="return confirm('Ban this user?')" style="padding:5px 10px; border-radius:7px; background:#fff7ed; color:#c2410c; text-decoration:none; font-weight:700; font-size:12px; margin-right:4px;">Ban</a>
                            <?php endif; ?>
                            <a href="<?= URLROOT ?>/admin/delete_site_user/<?= (int)$c['id'] ?>" onclick="return confirm('Are you sure you want to delete?')" style="padding:5px 10px; border-radius:7px; background:#fee2e2; color:#b91c1c; text-decoration:none; font-weight:700; font-size:12px;">Delete</a>
                        </td>
                    </tr>
                <?php endforeach; endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once APPROOT . '/Views/admin/footer.php'; ?>
