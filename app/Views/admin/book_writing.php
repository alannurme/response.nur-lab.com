<?php require APPROOT . '/Views/admin/header.php'; ?>

<div class="admin-header" style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 15px; margin-bottom: 24px;">
    <div>
        <h1 style="margin: 0; font-size: 1.55rem; font-weight: 800; color: #0f172a; display: flex; align-items: center; gap: 10px;">
            <i class="fas fa-book" style="color: #2563eb;"></i> Book Writing
        </h1>
        <p style="margin: 4px 0 0 0; color: #64748b; font-size: 0.92rem;">
            Upload and manage books in PDF, DOC, or DOCX format
        </p>
    </div>
    <div>
        <a href="<?= URLROOT ?>/admin/add_book" class="btn btn-primary" style="background: #2563eb; border: none; border-radius: 10px; padding: 10px 20px; font-weight: 700; color: #fff; text-decoration: none; display: inline-flex; align-items: center; gap: 8px; box-shadow: 0 4px 12px rgba(37, 99, 235, 0.25);">
            <i class="fas fa-upload"></i> Upload Book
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

<?php if (isset($_SESSION['book_success'])): ?>
    <div style="background: #eff6ff; border: 1px solid #bfdbfe; color: #1d4ed8; padding: 12px 18px; border-radius: 12px; margin-bottom: 20px; font-weight: 600; display: flex; align-items: center; gap: 10px;">
        <i class="fas fa-check-circle"></i>
        <span><?= htmlspecialchars($_SESSION['book_success']) ?></span>
        <?php unset($_SESSION['book_success']); ?>
    </div>
<?php endif; ?>

<?php
    $allBooks = $books ?? $data['books'] ?? [];
    $totalBooks = count($allBooks);
    $pdfCount = count(array_filter($allBooks, function($b) { return strtolower($b['file_type'] ?? '') === 'pdf'; }));
    $docCount = count(array_filter($allBooks, function($b) { return in_array(strtolower($b['file_type'] ?? ''), ['doc', 'docx'], true); }));
    $pubCount = count(array_filter($allBooks, function($b) { return ($b['status'] ?? 'published') === 'published'; }));

    $formatSize = function($bytes) {
        $bytes = (int)$bytes;
        if ($bytes >= 1048576) return number_format($bytes / 1048576, 2) . ' MB';
        if ($bytes >= 1024) return number_format($bytes / 1024, 1) . ' KB';
        return $bytes . ' B';
    };
?>

<!-- Stats -->
<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 16px; margin-bottom: 24px;">
    <div style="background: #fff; border-radius: 14px; border: 1px solid #e2e8f0; padding: 18px 20px; display: flex; align-items: center; gap: 14px;">
        <div style="width: 44px; height: 44px; border-radius: 12px; background: #f1f5f9; color: #334155; display: flex; align-items: center; justify-content: center; font-size: 1.2rem;">
            <i class="fas fa-books"></i><i class="fas fa-book"></i>
        </div>
        <div>
            <div style="font-size: 0.82rem; color: #64748b; font-weight: 600;">Total Books</div>
            <div style="font-size: 1.35rem; font-weight: 800; color: #0f172a;"><?= $totalBooks ?></div>
        </div>
    </div>

    <div style="background: #fff; border-radius: 14px; border: 1px solid #e2e8f0; padding: 18px 20px; display: flex; align-items: center; gap: 14px;">
        <div style="width: 44px; height: 44px; border-radius: 12px; background: #fef2f2; color: #dc2626; display: flex; align-items: center; justify-content: center; font-size: 1.2rem;">
            <i class="fas fa-file-pdf"></i>
        </div>
        <div>
            <div style="font-size: 0.82rem; color: #64748b; font-weight: 600;">PDF Files</div>
            <div style="font-size: 1.35rem; font-weight: 800; color: #0f172a;"><?= $pdfCount ?></div>
        </div>
    </div>

    <div style="background: #fff; border-radius: 14px; border: 1px solid #e2e8f0; padding: 18px 20px; display: flex; align-items: center; gap: 14px;">
        <div style="width: 44px; height: 44px; border-radius: 12px; background: #eff6ff; color: #2563eb; display: flex; align-items: center; justify-content: center; font-size: 1.2rem;">
            <i class="fas fa-file-word"></i>
        </div>
        <div>
            <div style="font-size: 0.82rem; color: #64748b; font-weight: 600;">DOC / DOCX Files</div>
            <div style="font-size: 1.35rem; font-weight: 800; color: #0f172a;"><?= $docCount ?></div>
        </div>
    </div>

    <div style="background: #fff; border-radius: 14px; border: 1px solid #e2e8f0; padding: 18px 20px; display: flex; align-items: center; gap: 14px;">
        <div style="width: 44px; height: 44px; border-radius: 12px; background: #f8fafc; color: #475569; display: flex; align-items: center; justify-content: center; font-size: 1.2rem;">
            <i class="fas fa-check-circle"></i>
        </div>
        <div>
            <div style="font-size: 0.82rem; color: #64748b; font-weight: 600;">Published</div>
            <div style="font-size: 1.35rem; font-weight: 800; color: #0f172a;"><?= $pubCount ?></div>
        </div>
    </div>
</div>

<!-- Books Table -->
<div class="admin-card" style="background: #fff; border-radius: 16px; border: 1px solid #e2e8f0; padding: 22px;">
    <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px; margin-bottom: 18px; border-bottom: 1px solid #f1f5f9; padding-bottom: 14px;">
        <h3 style="margin: 0; color: #0f172a; font-size: 1.1rem; font-weight: 800;">Uploaded Books</h3>
        <input type="text" id="bookSearchInput" placeholder="Search by title, author, category..." style="padding: 8px 14px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 0.88rem; min-width: 240px;">
    </div>

    <div class="data-table-container">
        <table class="data-table" style="width: 100%;" id="booksTable">
            <thead>
                <tr>
                    <th>Book Title &amp; Author</th>
                    <th>Category</th>
                    <th>Format &amp; Size</th>
                    <th style="text-align: center;">Status</th>
                    <th>Uploaded</th>
                    <th style="text-align: right;">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($allBooks)): ?>
                    <?php foreach ($allBooks as $b): ?>
                        <?php
                            $ext = strtoupper($b['file_type'] ?? 'FILE');
                            $isPdf = ($ext === 'PDF');
                            $badgeBg = $isPdf ? '#fef2f2' : '#eff6ff';
                            $badgeColor = $isPdf ? '#dc2626' : '#2563eb';
                            $badgeBorder = $isPdf ? '#fecaca' : '#bfdbfe';
                            $isPublished = ($b['status'] ?? 'published') === 'published';
                        ?>
                        <tr class="book-row">
                            <td>
                                <div style="font-weight: 700; color: #0f172a;"><?= htmlspecialchars($b['title']) ?></div>
                                <?php if (!empty($b['author'])): ?>
                                    <div style="font-size: 0.82rem; color: #64748b; margin-top: 2px;">By <?= htmlspecialchars($b['author']) ?></div>
                                <?php endif; ?>
                                <?php if (!empty($b['original_name'])): ?>
                                    <div style="font-size: 0.76rem; color: #94a3b8; margin-top: 2px;"><i class="fas fa-paperclip"></i> <?= htmlspecialchars($b['original_name']) ?></div>
                                <?php endif; ?>
                            </td>
                            <td style="color: #475569; font-size: 0.88rem;">
                                <?= !empty($b['category']) ? htmlspecialchars($b['category']) : '<span style="color:#94a3b8;">—</span>' ?>
                            </td>
                            <td>
                                <span style="display: inline-block; padding: 3px 9px; border-radius: 6px; font-size: 0.75rem; font-weight: 800; background: <?= $badgeBg ?>; color: <?= $badgeColor ?>; border: 1px solid <?= $badgeBorder ?>;">
                                    <?= htmlspecialchars($ext) ?>
                                </span>
                                <span style="font-size: 0.82rem; color: #64748b; margin-left: 6px;">
                                    <?= $formatSize($b['file_size'] ?? 0) ?>
                                </span>
                            </td>
                            <td style="text-align: center;">
                                <span style="display: inline-block; padding: 3px 10px; border-radius: 999px; font-size: 0.76rem; font-weight: 700; background: <?= $isPublished ? '#eff6ff' : '#f1f5f9' ?>; color: <?= $isPublished ? '#1d4ed8' : '#64748b' ?>;">
                                    <?= $isPublished ? 'Published' : 'Draft' ?>
                                </span>
                            </td>
                            <td style="font-size: 0.82rem; color: #64748b;">
                                <?= !empty($b['created_at']) ? date('d M, Y', strtotime($b['created_at'])) : '—' ?>
                            </td>
                            <td style="text-align: right; white-space: nowrap;">
                                <?php if ($isPdf): ?>
                                    <a href="<?= URLROOT ?>/admin/download_book/<?= (int)$b['id'] ?>?view=1" target="_blank" title="Preview PDF" style="display: inline-flex; align-items: center; justify-content: center; width: 32px; height: 32px; border-radius: 8px; background: #f8fafc; border: 1px solid #cbd5e1; color: #334155; text-decoration: none; margin-right: 4px;">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                <?php endif; ?>
                                <a href="<?= URLROOT ?>/admin/download_book/<?= (int)$b['id'] ?>" title="Download" style="display: inline-flex; align-items: center; justify-content: center; width: 32px; height: 32px; border-radius: 8px; background: #eff6ff; border: 1px solid #bfdbfe; color: #2563eb; text-decoration: none; margin-right: 4px;">
                                    <i class="fas fa-download"></i>
                                </a>
                                <a href="<?= URLROOT ?>/admin/edit_book/<?= (int)$b['id'] ?>" title="Edit" style="display: inline-flex; align-items: center; justify-content: center; width: 32px; height: 32px; border-radius: 8px; background: #f1f5f9; border: 1px solid #cbd5e1; color: #0f172a; text-decoration: none; margin-right: 4px;">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="<?= URLROOT ?>/admin/delete_book/<?= (int)$b['id'] ?>" method="POST" style="display: inline;" onsubmit="return confirm('Delete this book and its uploaded file?');">
                                    <?= csrf_field() ?>
                                    <button type="submit" title="Delete" style="display: inline-flex; align-items: center; justify-content: center; width: 32px; height: 32px; border-radius: 8px; background: #fef2f2; border: 1px solid #fecaca; color: #dc2626; cursor: pointer;">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="6" style="text-align: center; padding: 40px 20px; color: #64748b;">
                            <i class="fas fa-book-open" style="font-size: 2rem; color: #cbd5e1; display: block; margin-bottom: 10px;"></i>
                            No books uploaded yet. Click <strong>Upload Book</strong> to add a PDF, DOC, or DOCX book.
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<script>
document.getElementById('bookSearchInput')?.addEventListener('input', function() {
    const q = this.value.trim().toLowerCase();
    document.querySelectorAll('#booksTable tbody tr.book-row').forEach(function(row) {
        row.style.display = row.textContent.toLowerCase().includes(q) ? '' : 'none';
    });
});
</script>

<?php require APPROOT . '/Views/admin/footer.php'; ?>
