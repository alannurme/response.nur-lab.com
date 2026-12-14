<?php require APPROOT . '/Views/admin/header.php'; ?>

<div class="admin-header" style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 15px; margin-bottom: 24px;">
    <div>
        <h1 style="margin: 0; font-size: 1.55rem; font-weight: 800; color: #0f172a; display: flex; align-items: center; gap: 10px;">
            <i class="fas fa-users" style="color: #2563eb;"></i> Users &amp; Staff
        </h1>
        <p style="margin: 4px 0 0 0; color: #64748b; font-size: 0.92rem;">
            Manage admin panel staff accounts and roles
        </p>
    </div>
    <div>
        <a href="<?= URLROOT ?>/admin/add_user" class="btn btn-primary" style="background: #2563eb; border: none; border-radius: 10px; padding: 10px 20px; font-weight: 700; color: #fff; text-decoration: none; display: inline-flex; align-items: center; gap: 8px;">
            <i class="fas fa-user-plus"></i> Add Staff User
        </a>
    </div>
</div>

<div class="admin-card" style="background: #fff; border-radius: 16px; border: 1px solid #e2e8f0; padding: 22px;">
    <div class="data-table-container">
        <table class="data-table" style="width: 100%;">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Username</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th style="text-align: right;">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php $allUsers = $users ?? $data['users'] ?? []; ?>
                <?php if (!empty($allUsers)): ?>
                    <?php foreach ($allUsers as $u): ?>
                        <tr>
                            <td style="color: #64748b; font-weight: 600;">#<?= (int)$u['id'] ?></td>
                            <td style="font-weight: 700; color: #0f172a;"><?= htmlspecialchars($u['username'] ?? '') ?></td>
                            <td style="color: #475569;"><?= !empty($u['email']) ? htmlspecialchars($u['email']) : '<span style="color:#94a3b8;">—</span>' ?></td>
                            <td>
                                <span style="display: inline-block; padding: 3px 10px; border-radius: 999px; font-size: 0.76rem; font-weight: 700; background: #eff6ff; color: #1d4ed8;">
                                    <?= htmlspecialchars(ucfirst($u['role'] ?? 'staff')) ?>
                                </span>
                            </td>
                            <td style="text-align: right; white-space: nowrap;">
                                <a href="<?= URLROOT ?>/admin/permissions/<?= (int)$u['id'] ?>" title="Permissions" style="display: inline-flex; align-items: center; gap: 5px; padding: 6px 12px; border-radius: 8px; background: #f8fafc; border: 1px solid #cbd5e1; color: #334155; text-decoration: none; font-size: 0.82rem; font-weight: 600; margin-right: 4px;">
                                    <i class="fas fa-user-lock"></i> Permissions
                                </a>
                                <a href="<?= URLROOT ?>/admin/edit_user/<?= (int)$u['id'] ?>" title="Edit" style="display: inline-flex; align-items: center; gap: 5px; padding: 6px 12px; border-radius: 8px; background: #eff6ff; border: 1px solid #bfdbfe; color: #2563eb; text-decoration: none; font-size: 0.82rem; font-weight: 600;">
                                    <i class="fas fa-edit"></i> Edit
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="5" style="text-align: center; padding: 32px; color: #64748b;">No staff users found.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require APPROOT . '/Views/admin/footer.php'; ?>
