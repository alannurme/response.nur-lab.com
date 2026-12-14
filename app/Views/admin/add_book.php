<?php require APPROOT . '/Views/admin/header.php'; ?>

<div class="admin-header" style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 15px; margin-bottom: 24px;">
    <div>
        <h1 style="margin: 0; font-size: 1.55rem; font-weight: 800; color: #0f172a; display: flex; align-items: center; gap: 10px;">
            <i class="fas fa-upload" style="color: #2563eb;"></i> Upload Book
        </h1>
        <p style="margin: 4px 0 0 0; color: #64748b; font-size: 0.92rem;">
            Add a new book by uploading a PDF, DOC, or DOCX document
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
    <form action="<?= URLROOT ?>/admin/add_book" method="POST" enctype="multipart/form-data">
        <?= csrf_field() ?>

        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(260px, 1fr)); gap: 18px; margin-bottom: 20px;">
            <div class="form-group" style="grid-column: 1 / -1;">
                <label style="font-weight: 700; color: #0f172a; margin-bottom: 6px; display: block;">
                    Book Title <span style="color: #dc2626;">*</span>
                </label>
                <input type="text" name="title" required placeholder="Enter book title" style="width: 100%; padding: 11px 14px; border: 1.5px solid #cbd5e1; border-radius: 10px; font-size: 0.95rem; box-sizing: border-box;">
            </div>

            <div class="form-group">
                <label style="font-weight: 700; color: #0f172a; margin-bottom: 6px; display: block;">Author Name</label>
                <input type="text" name="author" placeholder="Author / Writer name" style="width: 100%; padding: 11px 14px; border: 1.5px solid #cbd5e1; border-radius: 10px; font-size: 0.95rem; box-sizing: border-box;">
            </div>

            <div class="form-group">
                <label style="font-weight: 700; color: #0f172a; margin-bottom: 6px; display: block;">Category</label>
                <input type="text" name="category" placeholder="e.g., Aqeedah, Fiqh, History" style="width: 100%; padding: 11px 14px; border: 1.5px solid #cbd5e1; border-radius: 10px; font-size: 0.95rem; box-sizing: border-box;">
            </div>

            <!-- File Upload Dropzone -->
            <div class="form-group" style="grid-column: 1 / -1; background: #f8fafc; border: 2px dashed #cbd5e1; border-radius: 12px; padding: 22px; text-align: center;" id="bookDropzone">
                <i class="fas fa-cloud-upload-alt" style="font-size: 2rem; color: #2563eb; margin-bottom: 8px;"></i>
                <div style="font-weight: 700; color: #0f172a; margin-bottom: 4px;">
                    Upload Book File (PDF, DOC, DOCX) <span style="color: #dc2626;">*</span>
                </div>
                <div style="font-size: 0.84rem; color: #64748b; margin-bottom: 14px;">
                    Accepted formats: .pdf, .doc, .docx (Max 50 MB)
                </div>
                <input type="file" id="book_file_input" name="book_file" accept=".pdf,.doc,.docx,application/pdf,application/msword,application/vnd.openxmlformats-officedocument.wordprocessingml.document" required style="display: none;">
                <button type="button" onclick="document.getElementById('book_file_input').click()" style="background: #2563eb; color: #fff; border: none; border-radius: 8px; padding: 9px 18px; font-weight: 700; cursor: pointer;">
                    <i class="fas fa-folder-open"></i> Choose File
                </button>
                <div id="selectedBookFile" style="margin-top: 12px; font-size: 0.88rem; font-weight: 600; color: #1d4ed8;"></div>
            </div>

            <div class="form-group" style="grid-column: 1 / -1;">
                <label style="font-weight: 700; color: #0f172a; margin-bottom: 6px; display: block;">Description</label>
                <textarea name="description" rows="4" placeholder="Short summary or notes about this book..." style="width: 100%; padding: 11px 14px; border: 1.5px solid #cbd5e1; border-radius: 10px; font-size: 0.95rem; box-sizing: border-box; font-family: inherit;"></textarea>
            </div>

            <div class="form-group">
                <label style="font-weight: 700; color: #0f172a; margin-bottom: 6px; display: block;">Status</label>
                <select name="status" style="width: 100%; padding: 11px 14px; border: 1.5px solid #cbd5e1; border-radius: 10px; font-size: 0.95rem; box-sizing: border-box;">
                    <option value="published" selected>Published</option>
                    <option value="draft">Draft</option>
                </select>
            </div>
        </div>

        <div style="border-top: 1px solid #f1f5f9; padding-top: 18px; display: flex; justify-content: flex-end; gap: 12px;">
            <a href="<?= URLROOT ?>/admin/book_writing" style="background: #f1f5f9; color: #475569; border-radius: 10px; padding: 10px 20px; font-weight: 700; text-decoration: none;">Cancel</a>
            <button type="submit" style="background: #2563eb; border: none; border-radius: 10px; padding: 10px 24px; font-weight: 700; font-size: 0.96rem; color: #fff; cursor: pointer;">
                <i class="fas fa-check"></i> Save &amp; Upload Book
            </button>
        </div>
    </form>
</div>

<script>
(function() {
    const input = document.getElementById('book_file_input');
    const label = document.getElementById('selectedBookFile');
    const dz = document.getElementById('bookDropzone');
    function showFile(file) {
        if (!file) { label.textContent = ''; return; }
        const ext = file.name.split('.').pop().toLowerCase();
        if (!['pdf', 'doc', 'docx'].includes(ext)) {
            label.style.color = '#dc2626';
            label.textContent = 'Invalid file type: .' + ext + '. Please select PDF, DOC, or DOCX.';
            input.value = '';
            return;
        }
        const mb = (file.size / 1048576).toFixed(2);
        label.style.color = '#1d4ed8';
        label.textContent = 'Selected: ' + file.name + ' (' + mb + ' MB)';
    }
    input.addEventListener('change', function() { showFile(this.files[0]); });
    dz.addEventListener('dragover', function(e) { e.preventDefault(); dz.style.borderColor = '#2563eb'; dz.style.background = '#eff6ff'; });
    dz.addEventListener('dragleave', function() { dz.style.borderColor = '#cbd5e1'; dz.style.background = '#f8fafc'; });
    dz.addEventListener('drop', function(e) {
        e.preventDefault();
        dz.style.borderColor = '#cbd5e1';
        dz.style.background = '#f8fafc';
        if (e.dataTransfer.files.length) {
            input.files = e.dataTransfer.files;
            showFile(e.dataTransfer.files[0]);
        }
    });
})();
</script>

<?php require APPROOT . '/Views/admin/footer.php'; ?>
