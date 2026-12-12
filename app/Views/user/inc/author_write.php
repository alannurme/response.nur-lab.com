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
    <?php if ($awIsEdit): ?>
    <div class="up-aw-head">
        <h2 class="up-aw-title">
            <i class="fas fa-pen-nib" style="color: #0f766e;"></i>
            লেখা সম্পাদনা করুন
        </h2>
        <a class="up-aw-cancel" href="<?= URLROOT ?>/user/author"><i class="fas fa-plus"></i> নতুন লেখা</a>
    </div>
    <?php endif; ?>

    <form id="author-write-form" method="POST" action="<?= URLROOT ?>/user/author_post_save" onsubmit="return prepareUserAuthorSubmit(event);">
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
                        <label class="up-aw-label"><i class="fas fa-file-lines"></i> মূল লেখা — অংশ/পর্ব অনুযায়ী <span class="req">*</span></label>

                        <div class="aup-builder">
                            <div class="aup-builder-head">
                                <strong><i class="fas fa-cubes"></i> পোস্ট অনুচ্ছেদ / পর্বসমূহ</strong>
                                <button type="button" class="up-btn-primary aup-add-btn" onclick="addAuthorPart()">
                                    <i class="fas fa-plus"></i> নতুন অংশ যোগ করুন
                                </button>
                            </div>
                            <div id="aup-parts-list" class="aup-parts-list"></div>
                        </div>

                        <textarea name="content" style="display: none;"><?= htmlspecialchars($awContent) ?></textarea>
                        <small class="up-aw-help"><i class="fas fa-info-circle"></i> প্রতিটি অংশে আলাদা শিরোনাম ও লেখা দিন। অংশগুলোর ক্রম উপরে-নিচে সরানো যায়; সংরক্ষণের সময় শিরোনামগুলো স্বয়ংক্রিয়ভাবে H2 হিসেবে যোগ হবে।</small>
                    </div>
                </div>

                <div class="up-aw-panel">
                    <h3 class="up-aw-title" style="font-size: 0.98rem; margin-bottom: 12px;"><i class="fas fa-search" style="color: #0f766e;"></i> এসইও</h3>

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

                    <div class="up-aw-actions" style="display:flex; flex-wrap:wrap; gap:10px; align-items:center;">
                        <button type="submit" name="save_action" value="draft" class="up-aw-draft-btn" formnovalidate>
                            <i class="fas fa-floppy-disk"></i> খসড়া হিসেবে সেভ করুন
                        </button>
                        <button type="submit" name="save_action" value="submit" class="up-btn-primary">
                            <i class="fas fa-paper-plane"></i> <?= $awIsEdit ? 'পরিবর্তন জমা দিন' : 'লেখা জমা দিন' ?>
                        </button>
                        <?php if ($awIsEdit): ?>
                            <a class="up-aw-cancel" href="<?= URLROOT ?>/user/author"><i class="fas fa-xmark"></i> বাতিল করুন</a>
                        <?php endif; ?>
                    </div>
                    <small class="up-aw-help" style="display:block; margin-top:8px;">
                        <i class="fas fa-circle-info"></i> <strong>খসড়া</strong> হিসেবে সেভ করলে লেখাটি শুধু আপনি দেখতে পাবেন — যত দিন খুশি ফিরে এসে সম্পূর্ণ করতে পারবেন। একাধিক খসড়া রাখা যাবে; “নতুন লেখা” চেপে প্রতিটি লেখার জন্য আলাদা খসড়া শুরু করুন। সম্পূর্ণ হলে <strong>লেখা জমা দিন</strong> চাপলে অ্যাডমিনের পর্যালোচনায় যাবে।
                    </small>
                </div>
            </div>
        </div>
    </form>
</div>

<!-- Part builder styles -->
<style>
    .up-aw-draft-btn {
        background: #ffffff;
        border: 1px solid #cbd5e1;
        color: #334155;
        padding: 10px 20px;
        border-radius: 9px;
        font-weight: 800;
        font-size: 0.9rem;
        cursor: pointer;
        font-family: 'Hind Siliguri', sans-serif;
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }
    .up-aw-draft-btn:hover { background: #f1f5f9; border-color: #94a3b8; color: #0f172a; }
    html.up-dark .up-aw-draft-btn { background: #1a2740 !important; border-color: #2b3d57 !important; color: #c6d3e4 !important; }
    html.up-dark .up-aw-draft-btn:hover { background: #24344d !important; color: #e8f0fa !important; }
    .aup-builder {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 14px;
        margin-top: 6px;
    }
    .aup-builder-head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        flex-wrap: wrap;
        margin-bottom: 12px;
    }
    .aup-builder-head strong { color: #334155; font-size: 0.9rem; }
    .aup-add-btn { padding: 7px 14px !important; font-size: 0.82rem !important; }
    .aup-parts-list { display: flex; flex-direction: column; gap: 14px; }
    .aup-part-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 14px;
        box-shadow: 0 1px 3px rgba(15, 23, 42, 0.05);
    }
    .aup-part-head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        margin-bottom: 10px;
    }
    .aup-part-index {
        color: #b45309;
        font-size: 0.82rem;
        letter-spacing: 0.02em;
    }
    .aup-part-tools { display: flex; gap: 6px; }
    .aup-part-tools button {
        background: #f1f5f9;
        border: 1px solid #cbd5e1;
        color: #334155;
        border-radius: 7px;
        width: 30px;
        height: 28px;
        cursor: pointer;
        font-size: 0.75rem;
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }
    .aup-part-tools button:hover { background: #e2e8f0; color: #0f172a; }
    .aup-part-tools button.del { border-color: #fecaca; color: #b91c1c; background: #fef2f2; }
    .aup-part-tools button.del:hover { background: #fee2e2; }
    .aup-part-editor { background: #ffffff; border-radius: 0 0 8px 8px; color: #0f172a; }
    .aup-part-editor .ql-editor { min-height: 180px; font-size: 1rem; line-height: 1.8; color: #0f172a; }
    .aup-part-editor .ql-editor.ql-blank::before { color: #94a3b8; font-style: normal; }
    .aup-part-editor .ql-toolbar.ql-snow { border-radius: 8px 8px 0 0; background: #f8fafc; border-color: #e2e8f0; }
    .aup-part-editor .ql-container.ql-snow { border-color: #e2e8f0; }
    .aup-part-editor .ql-snow .ql-stroke { stroke: #475569; }
    .aup-part-editor .ql-snow .ql-fill { fill: #475569; }
    .aup-part-editor .ql-snow .ql-picker { color: #475569; }
    .aup-part-editor .ql-snow .ql-picker-options { background: #ffffff; border-color: #e2e8f0; }
</style>

<!-- Quill.js Editor Dependencies -->
<link href="https://cdn.jsdelivr.net/npm/quill@2.0.2/dist/quill.snow.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/quill@2.0.2/dist/quill.js"></script>

<script>
    (function () {
        const authorPartEditors = {};
        let authorPartSeq = 0;

        const PART_TOOLBAR = [
            [{ 'header': [2, 3, 4, false] }],
            ['bold', 'italic', 'underline', 'strike'],
            [{ 'color': [] }, { 'background': [] }],
            [{ 'list': 'ordered'}, { 'list': 'bullet' }],
            [{ 'align': [] }],
            ['blockquote', 'code-block'],
            ['link', 'image'],
            ['clean']
        ];

        function normalizeForQuill(html) {
            return String(html || '').replace(/<blockquote([^>]*)>([\s\S]*?)<\/blockquote>/gi, function (match, attrs, inner) {
                const lines = inner.split(/<br\s*[\/]?>/gi);
                return lines.map(l => l.trim()).filter(l => l.length > 0).map(l => `<blockquote${attrs}>${l}</blockquote>`).join('');
            });
        }

        function escapeAttr(value) {
            return String(value == null ? '' : value)
                .replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;').replace(/'/g, '&#39;');
        }

        window.initAuthorPartEditor = function (id, initialContent) {
            if (typeof Quill === 'undefined') {
                setTimeout(() => window.initAuthorPartEditor(id, initialContent), 80);
                return;
            }
            const container = document.getElementById('aup-part-editor-' + id);
            if (!container) return;

            const quill = new Quill('#aup-part-editor-' + id, {
                theme: 'snow',
                placeholder: 'এই অংশের লেখা এখানে লিখুন...',
                modules: { toolbar: PART_TOOLBAR }
            });

            if (initialContent) {
                quill.clipboard.dangerouslyPasteHTML(normalizeForQuill(initialContent));
            }

            authorPartEditors[id] = quill;
        };

        function partCardHTML(id, title, content) {
            return '' +
                '<div class="aup-part-card" id="aup-part-card-' + id + '">' +
                    '<div class="aup-part-head">' +
                        '<strong class="aup-part-index">অংশ</strong>' +
                        '<div class="aup-part-tools">' +
                            '<button type="button" onclick="moveAuthorPart(' + id + ',-1)" title="উপরে সরান"><i class="fas fa-arrow-up"></i></button>' +
                            '<button type="button" onclick="moveAuthorPart(' + id + ',1)" title="নিচে সরান"><i class="fas fa-arrow-down"></i></button>' +
                            '<button type="button" class="del" onclick="removeAuthorPart(' + id + ')" title="অংশ মুছুন"><i class="fas fa-trash"></i></button>' +
                        '</div>' +
                    '</div>' +
                    '<label class="up-aw-label" style="font-size:0.8rem;">অংশের শিরোনাম</label>' +
                    '<input type="text" class="up-aw-input aup-part-title" value="' + escapeAttr(title) + '" placeholder="যেমন: মুজিযা বলতে কী বোঝায়?">' +
                    '<label class="up-aw-label" style="font-size:0.8rem; margin-top:10px;">অংশের লেখা</label>' +
                    '<div id="aup-part-editor-' + id + '" class="aup-part-editor"></div>' +
                '</div>';
        }

        window.addAuthorPart = function (title, content) {
            authorPartSeq++;
            const id = authorPartSeq;
            const list = document.getElementById('aup-parts-list');
            if (!list) return;
            const wrapper = document.createElement('div');
            wrapper.innerHTML = partCardHTML(id, title || '', content || '');
            const card = wrapper.firstElementChild;
            list.appendChild(card);
            window.initAuthorPartEditor(id, content || '');
            updateAuthorPartIndexes();
            return card;
        };

        window.removeAuthorPart = function (id) {
            const card = document.getElementById('aup-part-card-' + id);
            if (!card) return;
            if (!confirm('এই অংশটি মুছে ফেলতে চান? এর ভেতরের লেখাও মুছে যাবে।')) return;
            delete authorPartEditors[id];
            card.remove();
            updateAuthorPartIndexes();
        };

        window.moveAuthorPart = function (id, direction) {
            const card = document.getElementById('aup-part-card-' + id);
            if (!card) return;
            if (direction < 0 && card.previousElementSibling) {
                card.parentNode.insertBefore(card, card.previousElementSibling);
            } else if (direction > 0 && card.nextElementSibling) {
                card.parentNode.insertBefore(card.nextElementSibling, card);
            }
            updateAuthorPartIndexes();
        };

        function updateAuthorPartIndexes() {
            const cards = document.querySelectorAll('#aup-parts-list .aup-part-card');
            cards.forEach((card, i) => {
                const label = card.querySelector('.aup-part-index');
                if (label) label.textContent = 'অংশ ' + (i + 1);
            });
        }

        function compileAuthorParts() {
            let finalHtml = '';
            document.querySelectorAll('#aup-parts-list .aup-part-card').forEach(card => {
                const editorEl = card.querySelector('.aup-part-editor');
                const id = editorEl ? editorEl.id.replace('aup-part-editor-', '') : '';
                const titleInput = card.querySelector('.aup-part-title');
                const titleText = titleInput ? titleInput.value.trim() : '';
                let html = authorPartEditors[id] ? authorPartEditors[id].root.innerHTML : '';
                html = html.replace(/<\/blockquote>\s*<blockquote[^>]*>/gi, '<br>');
                if (html === '<p><br></p>') html = '';
                if (titleText !== '') finalHtml += '<h2>' + titleText + '</h2>\n';
                if (html.trim() !== '') finalHtml += html + '\n';
            });
            const textarea = document.querySelector('#author-write-form textarea[name="content"]');
            if (textarea) textarea.value = finalHtml.trim();
            return finalHtml.trim();
        }

        function parseExistingIntoParts(html) {
            const source = String(html || '').trim();
            if (source === '') return [];
            const parts = [];
            const re = /<h2[^>]*>([\s\S]*?)<\/h2>/gi;
            let match, lastIndex = 0, lastTitle = null;

            while ((match = re.exec(source)) !== null) {
                const before = source.substring(lastIndex, match.index).trim();
                if (lastTitle !== null || before !== '') {
                    parts.push({ title: lastTitle === null ? '' : lastTitle, content: before });
                }
                lastTitle = match[1].replace(/<[^>]*>/g, '').trim();
                lastIndex = re.lastIndex;
            }
            const tail = source.substring(lastIndex).trim();
            if (lastTitle !== null) {
                parts.push({ title: lastTitle, content: tail });
            } else if (tail !== '') {
                parts.push({ title: '', content: tail });
            }
            return parts.filter(p => (p.title || '').trim() !== '' || p.content.replace(/<[^>]*>/g, '').trim() !== '');
        }

        window.prepareUserAuthorSubmit = function (ev) {
            const html = compileAuthorParts();
            const submitter = ev && ev.submitter ? ev.submitter : null;
            const action = submitter && submitter.value ? submitter.value : 'submit';
            if (action === 'draft') {
                return true;
            }
            const title = document.getElementById('aup-title');
            if (title && title.value.trim() === '') {
                alert('অনুগ্রহ করে লেখার শিরোনাম লিখুন।');
                title.focus();
                return false;
            }
            if (html === '' || html.replace(/<[^>]*>/g, '').trim() === '') {
                alert('অনুগ্রহ করে অন্তত একটি অংশে লেখা যুক্ত করুন।');
                return false;
            }
            return true;
        };

        document.addEventListener('DOMContentLoaded', function () {
            const existing = <?= json_encode($awContent, $awJsonOpts) ?>;
            const parsed = parseExistingIntoParts(existing);
            if (parsed.length === 0) {
                window.addAuthorPart('', '');
            } else {
                parsed.forEach(p => window.addAuthorPart(p.title, p.content));
            }

            const form = document.getElementById('author-write-form');
            if (form) {
                form.addEventListener('submit', function () {
                    compileAuthorParts();
                });
            }
        });
    })();
</script>
