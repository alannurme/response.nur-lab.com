<?php require APPROOT . '/Views/admin/header.php'; ?>

<?php $b = $book ?? $data['book'] ?? []; ?>

<div class="admin-header" style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 15px; margin-bottom: 24px;">
    <div>
        <h1 style="margin: 0; font-size: 1.55rem; font-weight: 800; color: #0f172a; display: flex; align-items: center; gap: 10px;">
            <i class="fas fa-edit" style="color: #2563eb;"></i> Edit Book
        </h1>
        <p style="margin: 4px 0 0 0; color: #64748b; font-size: 0.92rem;">
            Update book details or replace the PDF / DOC / DOCX file
        </p>
    </div>
    <div>
        <a href="<?= URLROOT ?>/admin/book_writing" class="btn btn-secondary" style="background: #f1f5f9; color: #475569; border: 1px solid #cbd5e1; border-radius: 10px; padding: 9px 18px; font-weight: 700; text-decoration: none; display: inline-flex; align-items: center; gap: 8px;">
            <i class="fas fa-arrow-left"></i> All Books
        </a>
    </div>
</div>

<?php if (isset($_SESSION['book_error'])): ?>
    <div style="background: #fef2f2; border: 1px solid #fecaca; color: #dc2626; padding: 12px 18px; border-radius: 12px; margin-bottom: 20px; font-weight: 600; display: flex; align-items: center; gap: 10px;">
        <i class="fas fa-exclamation-circle"></i>
        <span><?= htmlspecialchars($_SESSION['book_error']) ?></span>
        <?php unset($_SESSION['book_error']); ?>
    </div>
<?php endif; ?>

<div class="admin-card" style="background: #fff; border-radius: 16px; border: 1px solid #e2e8f0; padding: 28px; max-width: 860px;">
    <form action="<?= URLROOT ?>/admin/edit_book/<?= (int)($b['id'] ?? 0) ?>" method="POST" enctype="multipart/form-data">
        <?= csrf_field() ?>

        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(260px, 1fr)); gap: 18px; margin-bottom: 20px;">
            <div class="form-group" style="grid-column: 1 / -1;">
                <label style="font-weight: 700; color: #0f172a; margin-bottom: 6px; display: block;">
                    Book Title <span style="color: #dc2626;">*</span>
                </label>
                <input type="text" name="title" required value="<?= htmlspecialchars($b['title'] ?? '') ?>" style="width: 100%; padding: 11px 14px; border: 1.5px solid #cbd5e1; border-radius: 10px; font-size: 0.95rem; box-sizing: border-box;">
            </div>

            <div class="form-group">
                <label style="font-weight: 700; color: #0f172a; margin-bottom: 6px; display: block;">Author Name</label>
                <input type="text" name="author" value="<?= htmlspecialchars($b['author'] ?? '') ?>" style="width: 100%; padding: 11px 14px; border: 1.5px solid #cbd5e1; border-radius: 10px; font-size: 0.95rem; box-sizing: border-box;">
            </div>

            <div class="form-group">
                <label style="font-weight: 700; color: #0f172a; margin-bottom: 6px; display: block;">Category</label>
                <input type="text" name="category" value="<?= htmlspecialchars($b['category'] ?? '') ?>" style="width: 100%; padding: 11px 14px; border: 1.5px solid #cbd5e1; border-radius: 10px; font-size: 0.95rem; box-sizing: border-box;">
            </div>

            <div class="form-group" style="grid-column: 1 / -1; background: #f8fafc; border: 1.5px dashed #cbd5e1; border-radius: 12px; padding: 18px;">
                <div style="font-weight: 700; color: #0f172a; margin-bottom: 6px;">Current File</div>
                <div style="font-size: 0.88rem; color: #334155; margin-bottom: 12px;">
                    <i class="fas fa-file"></i>
                    <strong><?= htmlspecialchars($b['original_name'] ?? basename($b['file_path'] ?? '')) ?></strong>
                    (<?= strtoupper(htmlspecialchars($b['file_type'] ?? '')) ?>)
                    — <a href="<?= URLROOT ?>/admin/download_book/<?= (int)($b['id'] ?? 0) ?>" style="color: #2563eb; font-weight: 600;">Download</a>
                </div>
                <label style="font-weight: 700; color: #0f172a; margin-bottom: 6px; display: block; font-size: 0.88rem;">
                    Replace File (optional — PDF, DOC, DOCX)
                </label>
                <input type="file" name="book_file" accept=".pdf,.doc,.docx,application/pdf,application/msword,application/vnd.openxmlformats-officedocument.wordprocessingml.document" style="font-size: 0.9rem;">
            </div>

            <div class="form-group" style="grid-column: 1 / -1;">
                <label style="font-weight: 700; color: #0f172a; margin-bottom: 6px; display: block;">Description</label>
                <textarea name="description" rows="4" style="width: 100%; padding: 11px 14px; border: 1.5px solid #cbd5e1; border-radius: 10px; font-size: 0.95rem; box-sizing: border-box; font-family: inherit;"><?= htmlspecialchars($b['description'] ?? '') ?></textarea>
            </div>

            <div class="form-group">
                <label style="font-weight: 700; color: #0f172a; margin-bottom: 6px; display: block;">Status</label>
                <select name="status" style="width: 100%; padding: 11px 14px; border: 1.5px solid #cbd5e1; border-radius: 10px; font-size: 0.95rem; box-sizing: border-box;">
                    <option value="published" <?= ($b['status'] ?? 'published') === 'published' ? 'selected' : '' ?>>Published</option>
                    <option value="draft" <?= ($b['status'] ?? '') === 'draft' ? 'selected' : '' ?>>Draft</option>
                </select>
            </div>
        </div>

        <div style="border-top: 1px solid #f1f5f9; padding-top: 18px; display: flex; justify-content: flex-end; gap: 12px;">
            <a href="<?= URLROOT ?>/admin/book_writing" style="background: #f1f5f9; color: #475569; border-radius: 10px; padding: 10px 20px; font-weight: 700; text-decoration: none;">Cancel</a>
            <button type="submit" style="background: #2563eb; border: none; border-radius: 10px; padding: 10px 24px; font-weight: 700; font-size: 0.96rem; color: #fff; cursor: pointer;">
                <i class="fas fa-save"></i> Update Book
            </button>
        </div>
    </form>
</div>

<?php require APPROOT . '/Views/admin/footer.php'; ?>
