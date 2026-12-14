<?php require APPROOT . '/Views/admin/header.php'; ?>

<div class="admin-header" style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 15px; margin-bottom: 24px;">
    <div>
        <h1 style="margin: 0; font-size: 1.55rem; font-weight: 800; color: #0f172a; display: flex; align-items: center; gap: 10px;">
            <i class="fas fa-user-plus" style="color: #2563eb;"></i> Add Staff User
        </h1>
    </div>
    <div>
        <a href="<?= URLROOT ?>/admin/users" style="background: #f1f5f9; color: #475569; border: 1px solid #cbd5e1; border-radius: 10px; padding: 9px 18px; font-weight: 700; text-decoration: none;">
            <i class="fas fa-arrow-left"></i> Back to Users
        </a>
    </div>
</div>

<div class="admin-card" style="background: #fff; border-radius: 16px; border: 1px solid #e2e8f0; padding: 28px; max-width: 640px;">
    <form action="<?= URLROOT ?>/admin/add_user" method="POST">
        <?= csrf_field() ?>
        <div style="display: grid; gap: 16px;">
            <div>
                <label style="font-weight: 700; color: #0f172a; margin-bottom: 6px; display: block;">Username *</label>
                <input type="text" name="username" required style="width: 100%; padding: 10px 14px; border: 1.5px solid #cbd5e1; border-radius: 10px; box-sizing: border-box;">
            </div>
            <div>
                <label style="font-weight: 700; color: #0f172a; margin-bottom: 6px; display: block;">Email</label>
                <input type="email" name="email" style="width: 100%; padding: 10px 14px; border: 1.5px solid #cbd5e1; border-radius: 10px; box-sizing: border-box;">
            </div>
            <div>
                <label style="font-weight: 700; color: #0f172a; margin-bottom: 6px; display: block;">Password *</label>
                <input type="password" name="password" required style="width: 100%; padding: 10px 14px; border: 1.5px solid #cbd5e1; border-radius: 10px; box-sizing: border-box;">
            </div>
            <div>
                <label style="font-weight: 700; color: #0f172a; margin-bottom: 6px; display: block;">Role</label>
                <select name="role" style="width: 100%; padding: 10px 14px; border: 1.5px solid #cbd5e1; border-radius: 10px; box-sizing: border-box;">
                    <option value="admin">Admin</option>
                    <option value="editor" selected>Editor</option>
                    <option value="staff">Staff</option>
                </select>
            </div>
            <div style="display: flex; justify-content: flex-end; gap: 10px; padding-top: 10px;">
                <a href="<?= URLROOT ?>/admin/users" style="background: #f1f5f9; color: #475569; border-radius: 10px; padding: 10px 18px; font-weight: 700; text-decoration: none;">Cancel</a>
                <button type="submit" style="background: #2563eb; color: #fff; border: none; border-radius: 10px; padding: 10px 22px; font-weight: 700; cursor: pointer;">Create User</button>
            </div>
        </div>
    </form>
</div>

<?php require APPROOT . '/Views/admin/footer.php'; ?>
