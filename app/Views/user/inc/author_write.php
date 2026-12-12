<?php
/**
 * Author writing form (rendered INSIDE the user panel "লেখক প্যানেল" tab).
 * Expected parent scope: $authorEdit (post row or null), $authorCategories (array), URLROOT.
 */
$awEdit       = isset($authorEdit) ? $authorEdit : null;
$awCategories = isset($authorCategories) && is_array($authorCategories) ? $authorCategories : [];
$awIsEdit     = !empty($awEdit);
$awContent    = $awIsEdit ? (string)($awEdit['content'] ?? '') : '';
$awJsonOpts   = JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT;
?>

<div class="up-aw-block" style="width: 100%;">
    <div class="up-aw-head">
        <h2 class="up-aw-title">
            <i class="fas fa-pen-nib" style="color: #6ee7b7;"></i>
            <?= $awIsEdit ? 'লেখা সম্পাদনা করুন' : 'নতুন লেখা জমা দিন' ?>
        </h2>
        <?php if ($awIsEdit): ?>
            <a class="up-aw-cancel" href="<?= URLROOT ?>/user/panel"><i class="fas fa-plus"></i> নতুন লেখা</a>
        <?php endif; ?>
    </div>

    <div class="up-aw-notice">
        <i class="fas fa-shield-halved"></i>
        জমা দেওয়া প্রতিটি লেখা <strong>“অপেক্ষমাণ”</strong> হিসেবে সংরক্ষিত হয়। অ্যাডমিন অনুমোদনের পরেই লেখাটি ওয়েবসাইটে প্রকাশিত হবে।
    </div>

    <form id="author-write-form" method="POST" action="<?= URLROOT ?>/user/author_post_save" onsubmit="return prepareUserAuthorSubmit();">
        <?= csrf_field() ?>
        <?php if ($awIsEdit): ?>
            <input type="hidden" name="post_id" value="<?= (int)($awEdit['id'] ?? 0) ?>">
        <?php endif; ?>

        <div class="up-aw-grid">
            <!-- Left: main content -->
            <div>
                <div class="up-aw-panel" style="margin-bottom: 16px;">
                    <div class="up-aw-group">
                        <label class="up-aw-label" for="aup-title"><i class="fas fa-heading"></i> লেখার শিরোনাম <span class="req">*</span></label>
                        <input type="text" id="aup-title" name="title" class="up-aw-input" required maxlength="255"
                               value="<?= htmlspecialchars((string)($awEdit['title'] ?? '')) ?>"
                               placeholder="লেখার আকর্ষণীয় শিরোনাম বাংলায় লিখুন...">
                    </div>

                    <div class="up-aw-group">
                        <label class="up-aw-label" for="aup-slug"><i class="fas fa-link"></i> স্লাগ (ঐচ্ছিক)</label>
                        <input type="text" id="aup-slug" name="slug" class="up-aw-input"
                               value="<?= htmlspecialchars((string)($awEdit['slug'] ?? '')) ?>"
                               placeholder="যেমন: islam-o-biggan">
                        <small class="up-aw-help"><i class="fas fa-info-circle"></i> খালি রাখলে শিরোনাম থেকে স্বয়ংক্রিয়ভাবে তৈরি হবে।</small>
                    </div>

                    <div class="up-aw-group">
                        <label class="up-aw-label"><i class="fas fa-file-lines"></i> মূল লেখা <span class="req">*</span></label>
                        <div id="quill-editor-content"></div>
                        <textarea name="content" style="display: none;"><?= htmlspecialchars($awContent) ?></textarea>
                        <small class="up-aw-help"><i class="fas fa-info-circle"></i> শিরোনাম, তালিকা, উদ্ধৃতি, লিঙ্ক ও ছবি যোগ করতে টুলবার ব্যবহার করুন।</small>
                    </div>
                </div>

                <div class="up-aw-panel">
                    <h3 class="up-aw-title" style="font-size: 0.98rem; margin-bottom: 12px;"><i class="fas fa-search" style="color: #6ee7b7;"></i> এসইও</h3>

                    <div class="up-aw-group">
                        <label class="up-aw-label" for="aup-seo-title"><i class="fas fa-font"></i> এসইও শিরোনাম</label>
                        <input type="text" id="aup-seo-title" name="seo_title" class="up-aw-input" maxlength="70"
                               value="<?= htmlspecialchars((string)($awEdit['seo_title'] ?? '')) ?>"
                               placeholder="সার্চ ইঞ্জিনে দেখানোর শিরোনাম...">
                    </div>

                    <div class="up-aw-group">
                        <label class="up-aw-label" for="aup-seo-desc"><i class="fas fa-align-left"></i> এসইও বর্ণনা</label>
                        <textarea id="aup-seo-desc" name="seo_description" class="up-aw-textarea" rows="3"
                                  placeholder="সার্চ ইঞ্জিনের জন্য সংক্ষিপ্ত বর্ণনা..."><?= htmlspecialchars((string)($awEdit['seo_description'] ?? '')) ?></textarea>
                    </div>

                    <div class="up-aw-group">
                        <label class="up-aw-label" for="aup-seo-keywords"><i class="fas fa-tags"></i> এসইও কীওয়ার্ড</label>
                        <input type="text" id="aup-seo-keywords" name="seo_keywords" class="up-aw-input"
                               value="<?= htmlspecialchars((string)($awEdit['seo_keywords'] ?? '')) ?>"
                               placeholder="যেমন: ইসলাম, বিজ্ঞান, কুরআন">
                        <small class="up-aw-help">কমা দিয়ে আলাদা করুন।</small>
                    </div>
                </div>
            </div>

            <!-- Right: publish settings -->
            <div>
                <div class="up-aw-panel" style="margin-bottom: 16px;">
                    <div class="up-aw-group">
                        <label class="up-aw-label" for="aup-category"><i class="fas fa-sitemap"></i> ক্যাটাগরি</label>
                        <select id="aup-category" name="category_id" class="up-aw-select">
                            <option value="">— ক্যাটাগরি নির্বাচন করুন —</option>
                            <?php foreach ($awCategories as $awCat): ?>
                                <option value="<?= (int)($awCat['id'] ?? 0) ?>"<?= ($awIsEdit && (int)($awEdit['category_id'] ?? 0) === (int)($awCat['id'] ?? 0)) ? ' selected' : '' ?>><?= htmlspecialchars((string)($awCat['name'] ?? '')) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="up-aw-group">
                        <label class="up-aw-label" for="aup-image"><i class="fas fa-image"></i> ফিচার্ড ইমেজ (URL)</label>
                        <input type="text" id="aup-image" name="featured_image" class="up-aw-input"
                               value="<?= htmlspecialchars((string)($awEdit['featured_image'] ?? '')) ?>"
                               placeholder="https://example.com/image.jpg">
                        <small class="up-aw-help">ছবির সম্পূর্ণ লিঙ্ক (URL) দিন।</small>
                    </div>
                </div>

                <div class="up-aw-panel">
                    <div class="up-aw-group">
                        <label class="up-aw-label" for="aup-excerpt"><i class="fas fa-quote-left"></i> সংক্ষিপ্তসার</label>
                        <textarea id="aup-excerpt" name="excerpt" class="up-aw-textarea" rows="4" maxlength="500"
                                  placeholder="লেখার সংক্ষিপ্ত সারাংশ (লিস্টিং পেজে দেখানো হবে)..."><?= htmlspecialchars((string)($awEdit['excerpt'] ?? '')) ?></textarea>
                    </div>

                    <div class="up-aw-actions">
                        <button type="submit" class="up-btn-primary">
                            <i class="fas fa-paper-plane"></i> <?= $awIsEdit ? 'পরিবর্তন সংরক্ষণ করুন' : 'লেখা জমা দিন' ?>
                        </button>
                        <?php if ($awIsEdit): ?>
                            <a class="up-aw-cancel" href="<?= URLROOT ?>/user/panel"><i class="fas fa-xmark"></i> বাতিল করুন</a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>

<!-- Quill.js Editor Dependencies -->
<link href="https://cdn.jsdelivr.net/npm/quill@2.0.2/dist/quill.snow.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/quill@2.0.2/dist/quill.js"></script>

<script>
    (function () {
        const userQuillInstances = {};

        window.initUserQuillEditor = function (id, initialContent) {
            if (typeof Quill === 'undefined') {
                setTimeout(() => window.initUserQuillEditor(id, initialContent), 50);
                return;
            }

            const editorContainer = document.getElementById(`quill-editor-${id}`);
            if (!editorContainer) return;

            const quill = new Quill(`#quill-editor-${id}`, {
                theme: 'snow',
                modules: {
                    toolbar: [
                        [{ 'header': [2, 3, 4, false] }],
                        ['bold', 'italic', 'underline', 'strike'],
                        [{ 'color': [] }, { 'background': [] }],
                        [{ 'list': 'ordered'}, { 'list': 'bullet' }],
                        [{ 'align': [] }],
                        ['blockquote', 'code-block'],
                        ['link', 'image'],
                        ['clean']
                    ]
                }
            });

            if (initialContent) {
                // Normalize any blockquotes containing <br> into consecutive <blockquote> tags so Quill 2 renders them properly
                let preparedContent = initialContent.replace(/<blockquote([^>]*)>([\s\S]*?)<\/blockquote>/gi, function (match, attrs, inner) {
                    const lines = inner.split(/<br\s*[\/]?>/gi);
                    return lines.map(l => l.trim()).filter(l => l.length > 0).map(l => `<blockquote${attrs}>${l}</blockquote>`).join('');
                });
                quill.clipboard.dangerouslyPasteHTML(preparedContent);
            }

            userQuillInstances[id] = quill;
        };

        window.getUserPanelEditorContent = function (id) {
            if (userQuillInstances[id]) {
                return userQuillInstances[id].root.innerHTML;
            }
            return '';
        };

        window.compileUserPanelContent = function () {
            const textarea = document.querySelector('#author-write-form textarea[name="content"]');
            if (textarea) {
                textarea.value = window.getUserPanelEditorContent('content');
            }
        };

        window.prepareUserAuthorSubmit = function () {
            window.compileUserPanelContent();
            const textarea = document.querySelector('#author-write-form textarea[name="content"]');
            const html = textarea ? textarea.value.trim() : '';
            if (html === '' || html === '<p><br></p>' || html === '<p></p>') {
                alert('অনুগ্রহ করে লেখার মূল অংশ লিখুন।');
                return false;
            }
            return true;
        };

        document.addEventListener('DOMContentLoaded', function () {
            window.initUserQuillEditor('content', <?= json_encode($awContent, $awJsonOpts) ?>);
            const form = document.getElementById('author-write-form');
            if (form) {
                form.addEventListener('submit', function () {
                    window.compileUserPanelContent();
                });
            }
        });
    })();
</script>
