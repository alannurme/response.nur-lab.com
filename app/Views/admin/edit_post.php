<?php require_once APPROOT . '/Views/admin/header.php'; ?>
<form action="<?= URLROOT ?>/admin/edit_post/<?= $data['post']['id'] ?>?page=<?= isset($_GET['page']) ? intval($_GET['page']) : 1 ?><?= (isset($_GET['category_id']) && $_GET['category_id'] !== '') ? '&category_id=' . intval($_GET['category_id']) : '' ?>" method="POST" onsubmit="return validateForm()">
                        <?= csrf_field() ?>

<style>
    :root {
        --primary: #2563eb;
        --primary-hover: #1d4ed8;
        --primary-glow: rgba(37, 99, 235, 0.08);
        --border: #e2e8f0;
        --text-main: #0f172a;
        --text-muted: #64748b;
    }

    /* Core Card Overrides */
    .admin-card {
        background: #ffffff !important;
        border: 1px solid var(--border) !important;
        border-radius: 12px !important;
        padding: 24px !important;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05) !important;
        margin-bottom: 24px;
        transition: none !important;
    }
    
    .admin-card:hover {
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05) !important;
        border-color: var(--border) !important;
    }

    /* Header Styling */
    h3.m-0 {
        font-weight: 700 !important;
        color: var(--text-main) !important;
        font-size: 1.6rem !important;
    }

    /* Input Fields */
    .form-control {
        border: 1px solid #cbd5e1 !important;
        border-radius: 8px !important;
        padding: 10px 14px !important;
        font-size: 14px !important;
        color: var(--text-main) !important;
        background-color: #ffffff !important;
        transition: border-color 0.15s ease-in-out, box-shadow 0.15s ease-in-out !important;
        outline: none !important;
        box-shadow: none !important;
    }

    .form-control:focus {
        border-color: var(--primary) !important;
        background-color: #ffffff !important;
        box-shadow: 0 0 0 3px var(--primary-glow) !important;
    }

    /* Select element improvements */
    select.form-control {
        cursor: pointer !important;
        padding-right: 30px !important;
        background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 20 20'%3e%3cpath stroke='%2364748b' stroke-linecap='round' stroke-linejoin='round' stroke-width='1.5' d='M6 8l4 4 4-4'/%3e%3c/svg%3e") !important;
        background-position: right 12px center !important;
        background-repeat: no-repeat !important;
        background-size: 18px !important;
        appearance: none !important;
    }

    /* Categories checklist box */
    .categories-checklist {
        border: 1px solid var(--border) !important;
        border-radius: 8px !important;
        background: #ffffff !important;
        padding: 12px !important;
    }

    .category-tree-item-wrapper {
        border-radius: 6px !important;
        padding: 4px 8px !important;
        transition: background-color 0.15s ease !important;
    }

    .category-tree-item-wrapper:hover {
        background-color: #f1f5f9 !important;
    }
    
    .category-tree-item-wrapper label {
        font-weight: 500 !important;
        color: var(--text-main) !important;
    }

    /* Premium buttons */
    .btn-primary {
        background: var(--primary) !important;
        border-color: var(--primary) !important;
        color: #ffffff !important;
    }
    .btn-primary:hover {
        background: var(--primary-hover) !important;
        border-color: var(--primary-hover) !important;
    }

    .btn-visit-site, .btn-primary, .btn-success, .btn-secondary {
        border-radius: 8px !important;
        font-weight: 600 !important;
        font-size: 14px !important;
        padding: 10px 18px !important;
        display: inline-flex !important;
        align-items: center !important;
        justify-content: center !important;
        gap: 6px !important;
        cursor: pointer !important;
        transition: all 0.15s ease-in-out !important;
        transform: none !important;
        box-shadow: none !important;
    }

    .btn-visit-site:hover, .btn-primary:hover, .btn-success:hover, .btn-secondary:hover {
        transform: none !important;
        box-shadow: none !important;
    }

    /* Part card items styles */
    .part-item-card {
        border: 1px solid var(--border) !important;
        border-radius: 12px !important;
        background: #ffffff !important;
        padding: 20px !important;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.03) !important;
        transition: none !important;
    }
    .part-item-card:hover {
        border-color: #cbd5e1 !important;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.03) !important;
        transform: none !important;
    }
    
    /* Input titles for Parts */
    .part-title-input {
        font-weight: 600 !important;
        font-size: 1.05rem !important;
    }

    /* Responsive Styles for Top Header and Publish Options Bar */
    @media (max-width: 1200px) {
        .header-container {
            flex-direction: column !important;
            align-items: stretch !important;
            gap: 15px !important;
        }
        .header-actions {
            flex-direction: column !important;
            align-items: stretch !important;
            width: 100% !important;
            gap: 10px !important;
        }
        #post-form-grid {
            grid-template-columns: 1fr !important;
            gap: 20px !important;
        }
        #toggle-sidebar-btn {
            display: none !important;
        }
        #back-to-list-top {
            width: 100% !important;
            justify-content: center !important;
            text-align: center !important;
        }
    }
    .categories-checklist ul {
        list-style: none !important;
        padding-left: 16px !important;
        margin: 4px 0 !important;
        border-left: 1px dashed #cbd5e1;
    }
    .categories-checklist > ul {
        padding-left: 0 !important;
        border-left: none !important;
    }
    .category-tree-item-wrapper label {
        font-size: 13px !important;
        font-weight: 500 !important;
        color: #475569 !important;
        cursor: pointer !important;
        user-select: none;
        margin-bottom: 0 !important;
        line-height: 1.3;
    }
    .category-tree-item-wrapper input[type="checkbox"] {
        width: 16px !important;
        height: 16px !important;
        min-width: 16px !important;
        min-height: 16px !important;
        margin: 0 !important;
        cursor: pointer;
        flex-shrink: 0 !important;
    }
    /* Modern Author Select Field Style */
    #author_select {
        background-color: #ffffff;
        border: 1px solid #cbd5e1;
        border-radius: 8px;
        padding: 10px 14px;
        font-size: 14px;
        color: #334155;
        font-weight: 500;
        outline: none;
        cursor: pointer;
        transition: all 0.2s ease;
        appearance: none;
        background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 20 20'%3e%3cpath stroke='%2364748b' stroke-linecap='round' stroke-linejoin='round' stroke-width='1.5' d='M6 8l4 4 4-4'/%3e%3c/svg%3e");
        background-position: right 12px center;
        background-repeat: no-repeat;
        background-size: 18px;
        padding-right: 36px;
    }
    #author_select:focus {
        border-color: var(--primary);
        background-color: #fff;
        box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.08);
    }
</style>
<div class="justify-content-between d-flex align-items-center mb-5 header-container" style="border-bottom: 1px solid var(--border); padding-bottom: 20px;">
    <h3 class="m-0"><i class="fas fa-edit" style="color: var(--primary); margin-right: 8px;"></i>Edit Post</h3>
    <div class="header-actions" style="display: flex; gap: 10px; align-items: center; flex-wrap: wrap;">
        <!-- Download as Markdown (.md) Button -->
        <button type="button" class="btn btn-secondary" onclick="downloadPostAsMarkdown()" title="বর্তমান পোস্টটি .md ফাইল হিসেবে ডাউনলোড করুন" style="border-radius: 8px; font-weight: 600; padding: 10px 16px; background: #ffffff; border: 1.5px solid #cbd5e1; color: #1e293b; display: inline-flex; align-items: center; gap: 8px; cursor: pointer; transition: all 0.2s ease;">
            <i class="fab fa-markdown" style="color: #2563eb; font-size: 17px;"></i> Download .md
        </button>
        <!-- Toggle Smart Import / Upload Dropzone Button -->
        <button type="button" class="btn btn-secondary" onclick="toggleSmartPastePanel()" title=".md বা .docx ফাইল আপলোড / ড্রপ করে পোস্ট সিঙ্ক করুন" style="border-radius: 8px; font-weight: 600; padding: 10px 16px; background: #eff6ff; border: 1.5px solid #bfdbfe; color: #1e3a8a; display: inline-flex; align-items: center; gap: 8px; cursor: pointer; transition: all 0.2s ease;">
            <i class="fas fa-file-import" style="color: #2563eb; font-size: 15px;"></i> Upload / Sync .md
        </button>
        <button type="submit" class="btn btn-primary" style="padding: 10px 22px; font-weight: 700; border-radius: 30px; background: #2563eb; color: #ffffff; border: none; display: inline-flex; align-items: center; gap: 8px; box-shadow: 0 4px 12px rgba(37, 99, 235, 0.3); font-size: 15px; cursor: pointer;">
            🚀 Update Article
        </button>
        <button type="button" id="toggle-sidebar-btn" class="btn btn-secondary" onclick="toggleRightSidebar()">
            <i class="fas fa-indent"></i> Hide Sidebar
        </button>
        <?php 
        $backUrl = URLROOT . '/admin/posts?page=' . (isset($_GET['page']) ? intval($_GET['page']) : 1);
        if (isset($_GET['category_id']) && $_GET['category_id'] !== '') {
            $backUrl .= '&category_id=' . intval($_GET['category_id']);
        }
        ?>
        <a href="<?= $backUrl ?>" id="back-to-list-top" class="btn btn-secondary">Back to List</a>
    </div>
</div>

    <?php if (isset($_GET['msg']) && $_GET['msg'] === 'success'): ?>
        <div style="background: #eff6ff; border: 1px solid #bfdbfe; color: #1e3a8a; padding: 14px 20px; border-radius: 14px; margin-bottom: 20px; display: flex; align-items: center; gap: 10px; font-weight: 600;">
            <i class="fas fa-check-circle" style="color: #2563eb; font-size: 18px;"></i>
            পোস্টটি সফলভাবে আপডেট করা হয়েছে!
        </div>
    <?php endif; ?>

    <div id="post-form-grid" style="display: grid; grid-template-columns: 1fr 380px; gap: 30px; transition: all 0.3s ease;">
            <!-- Left Column: Content -->
            <div>
                <!-- Smart Auto-Paste & Document Upload Panel (.md & .docx Drag & Drop / Sync) -->
                <div class="admin-card" id="smart-paste-container" style="border: 2px dashed #3b82f6 !important; background: #eff6ff !important; margin-bottom: 24px; padding: 16px 20px !important; border-radius: 12px; transition: all 0.25s ease;">
                    <div onclick="toggleSmartPastePanel()" style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 10px; cursor: pointer; user-select: none;">
                        <div style="display: flex; align-items: center; gap: 12px;">
                            <div style="width: 42px; height: 42px; border-radius: 10px; background: #2563eb; color: #fff; display: flex; align-items: center; justify-content: center; font-size: 19px; box-shadow: 0 4px 10px rgba(37,99,235,0.25);">
                                <i class="fab fa-markdown"></i>
                            </div>
                            <div>
                                <strong style="font-size: 15px; color: #1e3a8a; display: block; font-weight: 700;">⚡ স্মার্ট অটো-ইমপোর্ট ও সিঙ্ক: সরাসরি .md বা .docx ফাইল আপলোড / ড্রপ করুন</strong>
                                <span style="font-size: 13px; color: #3b82f6;">মার্কডাউন (.md) অথবা ওয়ার্ড (.docx) ফাইল টেনে এনে ছেড়ে দিন অথবা টেক্সট পেস্ট করুন</span>
                            </div>
                        </div>
                        <button type="button" class="btn btn-primary" onclick="event.stopPropagation(); toggleSmartPastePanel()" id="btn-toggle-paste" style="border-radius: 8px; padding: 7px 16px; font-size: 13px; font-weight: 600; display: inline-flex; align-items: center; gap: 6px;">
                            <i class="fas fa-chevron-down" id="smart-paste-icon"></i> <span id="smart-paste-btn-text">প্যানেল খুলুন (Expand)</span>
                        </button>
                    </div>
                    <div id="smart-paste-panel" style="display: none; margin-top: 18px; border-top: 1px solid #bfdbfe; padding-top: 18px;">
                        
                        <!-- Drag & Drop / File Upload Zone -->
                        <div id="doc-dropzone" onclick="document.getElementById('doc-file-input').click()" 
                             style="border: 2px dashed #93c5fd; background: #ffffff; border-radius: 10px; padding: 24px 20px; text-align: center; cursor: pointer; transition: all 0.2s ease; display: flex; flex-direction: column; align-items: center; justify-content: center; gap: 8px;"
                             onmouseover="this.style.borderColor='#2563eb'; this.style.background='#f0f7ff';"
                             onmouseout="this.style.borderColor='#93c5fd'; this.style.background='#ffffff';">
                            <input type="file" id="doc-file-input" accept=".docx,.doc,.md,.txt" style="display: none;" onchange="handleDocFileUpload(this.files)">
                            <div style="width: 50px; height: 50px; border-radius: 50%; background: #dbeafe; color: #2563eb; display: flex; align-items: center; justify-content: center; font-size: 22px;">
                                <i class="fas fa-cloud-upload-alt"></i>
                            </div>
                            <div>
                                <strong style="font-size: 15px; color: #1e293b; display: block;">এখানে .md বা .docx ফাইল টেনে এনে ছেড়ে দিন (Drag & Drop)</strong>
                                <span style="font-size: 13px; color: #64748b;">অথবা ফাইল বেছে নিতে ক্লিক করুন (সাপোর্ট করে: Markdown .md, Word .docx, .doc, .txt)</span>
                            </div>
                            <div id="doc-upload-status" style="display: none; font-size: 13px; font-weight: 600; color: #2563eb; margin-top: 6px;">
                                <i class="fas fa-spinner fa-spin"></i> ডকুমেন্ট প্রসেস করা হচ্ছে...
                            </div>
                        </div>

                        <!-- Divider -->
                        <div style="display: flex; align-items: center; gap: 12px; margin: 16px 0; color: #64748b; font-size: 12px; font-weight: 700;">
                            <span style="flex: 1; height: 1px; background: #cbd5e1;"></span>
                            <span>অথবা সরাসরি মার্কডাউন / টেক্সট পেস্ট করুন</span>
                            <span style="flex: 1; height: 1px; background: #cbd5e1;"></span>
                        </div>

                        <textarea id="smart-paste-input" class="form-control" rows="6" placeholder="এখানে আপনার .md ফাইলের সম্পূর্ণ লেখাটি পেস্ট (Ctrl+V) করুন..." style="font-family: 'Hind Siliguri', 'Segoe UI', monospace; font-size: 14px; line-height: 1.6; border: 1.5px solid #93c5fd; background: #ffffff;"></textarea>
                        
                        <div style="display: flex; justify-content: space-between; align-items: center; margin-top: 12px; flex-wrap: wrap; gap: 10px;">
                            <div style="font-size: 12px; color: #64748b;">
                                <i class="fas fa-info-circle" style="color: #3b82f6;"></i> সাপোর্ট করে: Markdown (# শিরোনাম, ## পর্বসমূহ, > উদ্ধৃতি, **বোল্ড**) এবং Word ডকুমেন্ট (.docx)।
                            </div>
                            <div style="display: flex; gap: 8px;">
                                <button type="button" class="btn btn-secondary btn-sm" onclick="clearSmartPaste()" style="padding: 8px 16px;">
                                    <i class="fas fa-trash"></i> ক্লিয়ার
                                </button>
                                <button type="button" class="btn btn-primary btn-sm" onclick="processSmartPaste()" style="background: #2563eb; padding: 8px 20px; font-weight: 700; font-size: 14px; box-shadow: 0 2px 8px rgba(37,99,235,0.25);">
                                    <i class="fas fa-bolt"></i> ✨ পোস্ট ফিল্ড সিঙ্ক করুন (Sync to Post Now)
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="form-group mb-4">
                    <label class="form-label-premium"><i class="fas fa-heading"></i> Post Title</label>
                    <input type="text" name="title" value="<?= $data['post']['title'] ?>" class="form-control" required>
                </div>

                <div class="form-group mb-4">
                    <label class="form-label-premium"><i class="fas fa-link"></i> Post Slug</label>
                    <input type="text" name="slug" value="<?= $data['post']['slug'] ?>" class="form-control">
                    <small style="color: var(--text-muted); margin-top: 5px; display: block; font-size: 12px;">Leave blank to auto-generate from title.</small>
                </div>

                <div class="form-group mb-4">
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 8px;">
                        <label class="form-label-premium" style="margin-bottom: 0;"><i class="fas fa-file-alt"></i> Content</label>
                    </div>
                    <textarea name="content" class="form-control" style="display: none;"><?= htmlspecialchars($data['post']['content'] ?? '', ENT_QUOTES, 'UTF-8') ?></textarea>

                    <!-- Parts Builder Interface -->
                    <div id="parts-builder-container" style="border: 1px solid var(--border); border-radius: 16px; padding: 25px; background: #f8fafc; margin-top: 15px;">
                        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
                            <h4 style="margin: 0; font-weight: 800; color: var(--text-main); font-family: sans-serif; font-size: 1.1rem; display: flex; align-items: center; gap: 8px;">
                                <i class="fas fa-cubes" style="color: var(--primary);"></i>পোস্ট অনুচ্ছেদ/পর্বসমূহ (Article Parts)
                            </h4>
                        </div>
                        
                        <div id="parts-list" style="display: flex; flex-direction: column; gap: 20px;">
                            <!-- Dynamic parts go here -->
                        </div>

                        <div style="margin-top: 20px; text-align: right;">
                            <button type="button" class="btn btn-primary" onclick="addNewPart()" style="padding: 8px 16px; border-radius: 8px; font-weight: 600; font-size: 0.85rem;">
                                <i class="fas fa-plus"></i> Add Another Part
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Column: Sidebar -->
            <div id="post-form-sidebar" style="display: flex; flex-direction: column; gap: 1.5rem;">

                <!-- Publish Settings Card -->
                <div class="admin-card">
                    <h4 style="margin-bottom: 1.25rem; font-weight: 700; display: flex; align-items: center; gap: 8px; color: var(--text-main); font-size: 1rem !important; border-bottom: 1px solid var(--border); padding-bottom: 8px;">
                        <i class="fas fa-paper-plane" style="color: var(--primary);"></i> Publish Settings
                    </h4>
                    
                    <div class="form-group mb-3">
                        <label class="form-label-premium" style="font-size: 11px !important;"><i class="fas fa-toggle-on"></i> Status (স্ট্যাটাস)</label>
                        <select name="status" class="form-control" style="width: 100%;">
                            <option value="published" <?= $data['post']['status'] === 'published' ? 'selected' : '' ?>>Published (পাবলিক - সব জায়গায় দেখাবে)</option>
                            <option value="draft" <?= $data['post']['status'] === 'draft' ? 'selected' : '' ?>>Unpublished / Draft (আনপাবলিশড - শুধুমাত্র লিঙ্কের মাধ্যমে দেখা যাবে)</option>
                        </select>
                        <small style="display: block; margin-top: 5px; color: #64748b; font-size: 11px;">
                            <i class="fas fa-info-circle"></i> আনপাবলিশড থাকলে ওয়েবসাইট বা সার্চে আসবে না, কিন্তু সরাসরি লিঙ্ক দিয়ে ভিজিটর বা পাঠকরা পড়তে পারবেন।
                        </small>
                    </div>
                    
                    <div class="form-group mb-3">
                        <label class="form-label-premium" style="font-size: 11px !important;"><i class="fas fa-calendar-alt"></i> Publish Date & Time</label>
                        <input type="datetime-local" name="created_at" value="<?= date('Y-m-d\TH:i', strtotime($data['post']['created_at'])) ?>" class="form-control" style="width: 100%;">
                    </div>
                    
                    <div class="form-group mb-3">
                        <label class="form-label-premium" style="font-size: 11px !important;"><i class="fas fa-eye"></i> Simulated Views</label>
                        <input type="number" name="views" value="<?= $data['post']['views'] ?>" min="0" class="form-control" style="width: 100%;">
                    </div>
                </div>

                <div class="admin-card">
                    <label class="form-label-premium"><i class="fas fa-folder-open"></i> Categories</label>
                    <div class="categories-checklist" style="max-height: 250px; overflow-y: auto;">
                        <?php 
                        if (!function_exists('renderCheckboxTree')) {
                            function renderCheckboxTree($categories, $parentId = null, $selectedIds = [], $mainCatId = null, $level = 0) {
                                if (!is_array($categories)) return '';
                                $branch = [];
                                foreach ($categories as $cat) {
                                    $catParent = $cat['parent_id'] ? (int)$cat['parent_id'] : null;
                                    $filterParent = $parentId ? (int)$parentId : null;
                                    if ($catParent === $filterParent) {
                                        $branch[] = $cat;
                                    }
                                }
                                
                                if (empty($branch)) return '';
                                
                                $html = '<ul>';
                                foreach ($branch as $cat) {
                                    $isChecked = in_array((int)$cat['id'], $selectedIds) ? 'checked' : '';
                                    
                                    $html .= '<li>';
                                    $html .= '<div class="category-tree-item-wrapper" style="display: flex; align-items: center; gap: 8px; width: 100%;">';
                                    $html .= '<input type="checkbox" name="category_ids[]" value="' . $cat['id'] . '" id="cat_' . $cat['id'] . '" ' . $isChecked . ' onchange="handleCategoryCheckboxChange(this)">';
                                    $html .= '<i class="fas fa-folder" style="color: #f59e0b; font-size: 13px; flex-shrink: 0;"></i>';
                                    $html .= '<label for="cat_' . $cat['id'] . '" style="margin: 0; cursor: pointer; flex-grow: 1;">' . htmlspecialchars($cat['name']) . '</label>';
                                    
                                    $showRadio = $isChecked ? 'inline-flex' : 'none';
                                    $isRadioChecked = ($mainCatId !== null && (int)$cat['id'] === (int)$mainCatId) || ($mainCatId === null && $isChecked && $level === 0) ? 'checked' : '';
                                    $html .= '<span class="main-cat-badge-container" style="display: ' . $showRadio . '; align-items: center; gap: 4px; margin-left: auto; flex-shrink: 0; padding-left: 8px;">';
                                    $html .= '<input type="radio" name="main_category_id" value="' . $cat['id'] . '" id="main_cat_' . $cat['id'] . '" style="margin: 0 !important; width: 13px !important; height: 13px !important;" ' . $isRadioChecked . '>';
                                    $html .= '<label for="main_cat_' . $cat['id'] . '" style="font-size: 11px !important; color: #3b82f6 !important; font-weight: 600 !important; margin: 0 !important; cursor: pointer; user-select: none;">Main</label>';
                                    $html .= '</span>';
                                    
                                    $html .= '</div>';
                                    $html .= renderCheckboxTree($categories, $cat['id'], $selectedIds, $mainCatId, $level + 1);
                                    $html .= '</li>';
                                }
                                $html .= '</ul>';
                                return $html;
                            }
                        }

                        $post_cat_ids = array_map('intval', (array)($data['post_category_ids'] ?? []));
                        $mainCategoryId = isset($data['post']['category_id']) ? (int)$data['post']['category_id'] : null;
                        echo renderCheckboxTree($data['categories'] ?? [], null, $post_cat_ids, $mainCategoryId);
                        ?>
                    </div>
                    <small style="color: var(--text-muted); margin-top: 5px; display: block; font-size: 12px;"><i class="fas fa-info-circle"></i> প্রতিটি পোস্টের জন্য শুধুমাত্র একটি নির্দিষ্ট মূল ক্যাটাগরি (Single Category) নির্বাচন করুন।</small>
                </div>

                <div class="admin-card">
                    <h4 style="margin-bottom: 1rem; font-weight: 700; display: flex; justify-content: space-between; align-items: center;">
                        <span class="form-label-premium" style="margin-bottom: 0;"><i class="fas fa-users"></i> Authors</span>
                        <a href="<?= URLROOT ?>/admin/add_author" target="_blank" style="font-size: 0.8rem; text-decoration: none; color: var(--primary); font-weight: 700;"><i class="fas fa-plus"></i> Add New</a>
                    </h4>
                    
                    <div class="form-group mb-3">
                        <select id="author_select" class="form-control">
                            <option value="">Search or select an author...</option>
                            <?php 
                            $authorsList = is_array($data['authors'] ?? null) ? $data['authors'] : [];
                            foreach ($authorsList as $author): 
                            ?>
                                <option value="<?= $author['id'] ?>" data-name="<?= htmlspecialchars($author['name']) ?>" data-email="<?= htmlspecialchars($author['email'] ?? '') ?>">
                                    <?= htmlspecialchars($author['name']) ?> (<?= htmlspecialchars($author['email'] ?? 'No Email') ?>)
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div id="author_tags_container" style="display: flex; flex-direction: column; gap: 8px; margin-top: 15px;">
                        <?php 
                        $post_author_ids = is_array($data['post_author_ids'] ?? null) ? $data['post_author_ids'] : [];
                        foreach ($authorsList as $author): 
                            if (in_array($author['id'], $post_author_ids)):
                        ?>
                            <div id="author_tag_<?= $author['id'] ?>" style="display: flex; justify-content: space-between; align-items: center; padding: 8px 12px; background: #f1f5f9; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13px; font-weight: 600; color: #1e293b;">
                                 <span style="display: flex; align-items: center; gap: 6px;"><i class="fas fa-user-circle" style="color: #64748b; font-size: 14px;"></i> <?= htmlspecialchars($author['name']) ?> <?= !empty($author['email']) ? '<span style="color: #64748b; font-size: 11px; font-weight: normal;">(' . htmlspecialchars($author['email']) . ')</span>' : '' ?></span>
                                 <span class="remove-author-btn" data-id="<?= $author['id'] ?>" style="cursor: pointer; color: #94a3b8; font-weight: bold; font-size: 1.1rem; padding: 0 4px; display: inline-flex; align-items: center; justify-content: center; width: 20px; height: 20px; border-radius: 50%; transition: all 0.2s;" onmouseover="this.style.color='#ef4444'; this.style.background='#fee2e2';" onmouseout="this.style.color='#94a3b8'; this.style.background='transparent';">&times;</span>
                             </div>
                        <?php 
                            endif;
                        endforeach; 
                        ?>
                    </div>
                    
                    <div id="author_inputs_container">
                        <?php foreach ($post_author_ids as $auth_id): ?>
                            <input type="hidden" name="author_ids[]" value="<?= $auth_id ?>" id="author_input_<?= $auth_id ?>">
                        <?php endforeach; ?>
                    </div>
                </div>

                <div class="admin-card">
                    <label class="form-label-premium"><i class="fas fa-image"></i> Featured Image</label>
                    <?php
                    $__fiRaw  = (string) ($data['post']['featured_image'] ?? '');
                    $__fiUrl  = resolve_featured_image($__fiRaw);
                    $__fiShow = ($__fiUrl !== '' && featured_image_exists($__fiRaw));
                ?>
                    <input type="hidden" id="post_image_path" name="featured_image" value="<?= htmlspecialchars($__fiRaw, ENT_QUOTES) ?>">
                    
                    <div id="image_upload_dropzone" onclick="openMediaPicker('post_image_path', 'post_preview')" style="border: 2px dashed var(--border); border-radius: 12px; padding: 30px 15px; text-align: center; cursor: pointer; transition: all 0.2s ease; background: #f8fafc; display: <?= $__fiShow ? 'none' : 'flex' ?>; flex-direction: column; align-items: center; justify-content: center; gap: 10px;" onmouseover="this.style.borderColor='var(--primary)'; this.style.background='#fff';" onmouseout="this.style.borderColor='var(--border)'; this.style.background='#f8fafc';">
                        <div style="width: 48px; height: 48px; background: var(--primary-glow); border-radius: 50%; display: flex; align-items: center; justify-content: center; color: var(--primary);">
                            <i class="fas fa-cloud-upload-alt" style="font-size: 20px;"></i>
                        </div>
                        <div>
                            <span style="display: block; font-weight: 700; font-size: 13px; color: var(--text-main);">Choose from Media Library</span>
                            <span style="display: block; font-size: 11px; color: var(--text-muted); margin-top: 2px;">Click to select featured image</span>
                        </div>
                    </div>
                    
                    <div id="image_preview_container" style="display: <?= $__fiShow ? 'block' : 'none' ?>; position: relative; border-radius: 12px; overflow: hidden; border: 1.5px solid var(--border); background: #fff;">
                        <img id="post_preview" <?= $__fiUrl !== '' ? 'src="' . htmlspecialchars($__fiUrl, ENT_QUOTES) . '" ' : '' ?>alt="Featured image" style="width: 100%; display: block; object-fit: cover; max-height: 220px; min-height: 120px; background: #f1f5f9;" onerror="featuredImageBroken()">
                        <div style="display: flex; gap: 8px; padding: 10px; background: #fff; border-top: 1.5px solid var(--border);">
                            <button type="button" class="btn btn-secondary btn-sm" onclick="openMediaPicker('post_image_path', 'post_preview')" style="flex: 1; font-size: 12px; display: flex; align-items: center; justify-content: center; gap: 4px; padding: 8px; border-radius: 6px;">
                                <i class="fas fa-sync-alt"></i> Change
                            </button>
                            <button type="button" class="btn btn-danger btn-sm" id="remove_post_image_path" onclick="clearSelectedImage('post_image_path', 'post_preview', 'remove_post_image_path'); updateFeaturedImageUI();" style="flex: 1; font-size: 12px; display: flex; align-items: center; justify-content: center; gap: 4px; padding: 8px; border-radius: 6px; background: #dc2626; border-color: #dc2626; color: white;">
                                <i class="fas fa-trash"></i> Remove
                            </button>
                        </div>
                    </div>
                </div>

                <div class="admin-card">
                    <h5 style="margin-bottom: 1.5rem; font-weight: 800; border-bottom: 2px solid var(--border); padding-bottom: 10px; font-size: 14px; display: flex; align-items: center; gap: 8px; color: var(--text-main);">
                        <i class="fas fa-search" style="color: var(--primary);"></i> SEO Settings (সার্চ ইঞ্জিন অপ্টিমাইজেশন)
                    </h5>
                    <div class="form-group mb-3">
                        <label class="form-label-premium" style="font-size: 12px !important;"><i class="fas fa-font"></i> SEO Title</label>
                        <input type="text" name="seo_title" value="<?= $data['post']['seo_title'] ?? '' ?>" class="form-control" placeholder="সার্চ ইঞ্জিনে দেখানোর শিরোনাম...">
                        <small style="color: var(--text-muted); margin-top: 6px; display: block; font-size: 11px; line-height: 1.4;">বাকি রাখলে মূল টাইটেল ব্যবহার করা হবে (সর্বোচ্চ ৬০ অক্ষর)</small>
                    </div>
                    <div class="form-group mb-3">
                        <label class="form-label-premium" style="font-size: 12px !important;"><i class="fas fa-align-left"></i> SEO Description</label>
                        <textarea name="seo_description" class="form-control" rows="3" placeholder="সার্চ ইঞ্জিনের জন্য বর্ণনা..."><?= $data['post']['seo_description'] ?? '' ?></textarea>
                        <small style="color: var(--text-muted); margin-top: 6px; display: block; font-size: 11px; line-height: 1.4;">বাকি রাখলে অটো-জেনারেট করা হবে (সর্বোচ্চ ১৬০ অক্ষর)</small>
                    </div>
                    <div class="form-group">
                        <label class="form-label-premium" style="font-size: 12px !important;"><i class="fas fa-tags"></i> SEO Keywords</label>
                        <input type="text" name="seo_keywords" value="<?= $data['post']['seo_keywords'] ?? '' ?>" class="form-control" placeholder="যেমন: ইসলাম, বিজ্ঞান, কুরআন">
                        <small style="color: var(--text-muted); margin-top: 6px; display: block; font-size: 11px; line-height: 1.4;">কমা দিয়ে আলাদা করুন</small>
                    </div>
                </div>

                <?php require APPROOT . '/Views/admin/inc/schema_markup_panel.php'; ?>

                <button type="submit" class="btn btn-primary" style="width: 100%; padding: 1rem; font-size: 1.1rem; border-radius: 16px !important;">🚀 Update Article</button>
            </div>
    </div>
</form>

                <script>
                    function resolveFeaturedImageUrl(path) {
                        path = (path || '').trim();
                        if (!path) return '';
                        if (/^https?:\/\//i.test(path)) {
                            var gd = path.match(/^https?:\/\/(?:drive|docs)\.google\.com\/(?:file\/d\/|open\?id=|uc\?(?:export=[a-z]+&)?id=)([A-Za-z0-9_-]{10,})/i);
                            if (gd) return 'https://lh3.googleusercontent.com/d/' + gd[1];
                            return path;
                        }
                        var pub = path.indexOf('public/');
                        if (pub !== -1) return '<?= URLROOT ?>/' + path.substring(pub);
                        var name = path.replace(/\\/g, '/').split('/').pop();
                        return '<?= URLROOT ?>/public/img/' + name;
                    }

                    function featuredImageBroken() {
                        var container = document.getElementById('image_preview_container');
                        var dropzone = document.getElementById('image_upload_dropzone');
                        if (container) container.style.display = 'none';
                        if (dropzone) dropzone.style.display = 'flex';
                    }

                    function updateFeaturedImageUI() {
                        const pathInput = document.getElementById('post_image_path');
                        const path = pathInput ? pathInput.value : '';
                        const dropzone = document.getElementById('image_upload_dropzone');
                        const container = document.getElementById('image_preview_container');
                        const preview = document.getElementById('post_preview');
                        
                        if (path && path.trim() !== '') {
                            if (dropzone) dropzone.style.display = 'none';
                            if (container) container.style.display = 'block';
                            if (preview) {
                                preview.src = resolveFeaturedImageUrl(path);
                                preview.style.display = 'block';
                            }
                        } else {
                            if (dropzone) dropzone.style.display = 'flex';
                            if (container) container.style.display = 'none';
                            if (preview) {
                                preview.src = '';
                                preview.style.display = 'none';
                            }
                        }
                    }

                    document.addEventListener('DOMContentLoaded', function() {
                        const pathInput = document.getElementById('post_image_path');
                        if (pathInput) {
                            pathInput.addEventListener('change', updateFeaturedImageUI);
                            pathInput.addEventListener('input', updateFeaturedImageUI);
                            
                        }
                        updateFeaturedImageUI();
                    });

                    function handleCategoryCheckboxChange(checkbox) {
                        if (checkbox.checked) {
                            // Find all parent/ancestor checkboxes for this selection
                            const allowedCheckboxes = new Set();
                            allowedCheckboxes.add(checkbox);

                            let currentLi = checkbox.closest('li');
                            if (currentLi) {
                                let parentLi = currentLi.parentElement ? currentLi.parentElement.closest('li') : null;
                                while (parentLi) {
                                    const parentCb = parentLi.querySelector(':scope > .category-tree-item-wrapper input[name="category_ids[]"]');
                                    if (parentCb) {
                                        allowedCheckboxes.add(parentCb);
                                    }
                                    parentLi = parentLi.parentElement ? parentLi.parentElement.closest('li') : null;
                                }
                            }

                            // Uncheck every other category checkbox outside this parent-child hierarchy
                            document.querySelectorAll('input[name="category_ids[]"]').forEach(cb => {
                                if (!allowedCheckboxes.has(cb) && cb.checked) {
                                    cb.checked = false;
                                    const w = cb.closest('.category-tree-item-wrapper');
                                    if (w) {
                                        const b = w.querySelector('.main-cat-badge-container');
                                        if (b) b.style.display = 'none';
                                        const r = w.querySelector('input[name="main_category_id"]');
                                        if (r) r.checked = false;
                                    }
                                }
                            });

                            // Automatically check the parents/ancestors
                            allowedCheckboxes.forEach(cb => {
                                cb.checked = true;
                                const w = cb.closest('.category-tree-item-wrapper');
                                if (w) {
                                    const b = w.querySelector('.main-cat-badge-container');
                                    if (b) b.style.display = 'inline-flex';
                                }
                            });

                            // The selected subcategory itself gets the MAIN radio button!
                            const wrapper = checkbox.closest('.category-tree-item-wrapper');
                            const radio = wrapper ? wrapper.querySelector('input[name="main_category_id"]') : null;
                            if (radio) radio.checked = true;
                        } else {
                            // If unchecked, uncheck this category and its radio
                            const wrapper = checkbox.closest('.category-tree-item-wrapper');
                            const badgeContainer = wrapper ? wrapper.querySelector('.main-cat-badge-container') : null;
                            const radio = wrapper ? wrapper.querySelector('input[name="main_category_id"]') : null;
                            if (badgeContainer) badgeContainer.style.display = 'none';
                            if (radio) radio.checked = false;

                            // Also check if all children of its parents are unchecked; if so, uncheck parents
                            let currentLi = checkbox.closest('li');
                            if (currentLi) {
                                let parentLi = currentLi.parentElement ? currentLi.parentElement.closest('li') : null;
                                while (parentLi) {
                                    const hasCheckedDescendants = parentLi.querySelector('ul input[name="category_ids[]"]:checked');
                                    if (!hasCheckedDescendants) {
                                        const parentCb = parentLi.querySelector(':scope > .category-tree-item-wrapper input[name="category_ids[]"]');
                                        if (parentCb) {
                                            parentCb.checked = false;
                                            const pw = parentCb.closest('.category-tree-item-wrapper');
                                            if (pw) {
                                                const pb = pw.querySelector('.main-cat-badge-container');
                                                if (pb) pb.style.display = 'none';
                                                const pr = pw.querySelector('input[name="main_category_id"]');
                                                if (pr) pr.checked = false;
                                            }
                                        }
                                    }
                                    parentLi = parentLi.parentElement ? parentLi.parentElement.closest('li') : null;
                                }
                            }
                        }
                    }

                    function validateForm() {
                        if (typeof compileContent === 'function') {
                            compileContent();
                        }
                        if (typeof tinymce !== 'undefined') {
                            tinymce.triggerSave();
                        }
                        const content = document.querySelector('textarea[name="content"]').value;
                        if (content.trim() === '') {
                            alert('অনুগ্রহ করে আর্টিকেলের বিস্তারিত তথ্য লিখুন।');
                            return false;
                        }

                        const checkboxes = document.querySelectorAll('input[name="category_ids[]"]');
                        let checked = false;
                        checkboxes.forEach(cb => {
                            if (cb.checked) checked = true;
                        });
                        if (!checked) {
                            alert('অনুগ্রহ করে অন্তত একটি ক্যাটাগরি সিলেক্ট করুন।');
                            return false;
                        }

                        const mainRadio = document.querySelector('input[name="main_category_id"]:checked');
                        if (!mainRadio) {
                            alert('অনুগ্রহ করে একটি প্রধান ক্যাটাগরি (Main Folder) সিলেক্ট করুন।');
                            return false;
                        }

                        const authorInputs = document.querySelectorAll('input[name="author_ids[]"]');
                        if (authorInputs.length === 0) {
                            alert('অনুগ্রহ করে অন্তত একজন লেখক সিলেক্ট করুন।');
                            return false;
                        }

                        // Restructure category_ids array so the main category is first (only after all validations pass)
                        const mainVal = mainRadio.value;
                        const checkedVals = Array.from(document.querySelectorAll('input[name="category_ids[]"]:checked'))
                                                 .map(cb => cb.value)
                                                 .filter(val => val !== mainVal);
                        
                        // Remove any previously appended temp inputs if form submission was somehow halted
                        document.querySelectorAll('input.temp-category-ids').forEach(el => el.remove());

                        const originalCheckboxes = document.querySelectorAll('input[name="category_ids[]"]');
                        originalCheckboxes.forEach(cb => {
                            cb.removeAttribute('name');
                        });

                        const form = document.querySelector('form[action*="edit_post"]');
                        
                        const mainHidden = document.createElement('input');
                        mainHidden.type = 'hidden';
                        mainHidden.className = 'temp-category-ids';
                        mainHidden.name = 'category_ids[]';
                        mainHidden.value = mainVal;
                        form.appendChild(mainHidden);

                        checkedVals.forEach(val => {
                            const hidden = document.createElement('input');
                            hidden.type = 'hidden';
                            hidden.className = 'temp-category-ids';
                            hidden.name = 'category_ids[]';
                            hidden.value = val;
                            form.appendChild(hidden);
                        });

                        // Restore name attribute on next tick so subsequent validations / background saves work
                        setTimeout(() => {
                            originalCheckboxes.forEach(cb => {
                                cb.setAttribute('name', 'category_ids[]');
                            });
                            document.querySelectorAll('input.temp-category-ids').forEach(el => el.remove());
                        }, 100);

                        return true;
                    }

                    document.addEventListener('DOMContentLoaded', function() {
                        // Auto-select parent categories when subcategory is checked
                        const checklist = document.querySelector('.categories-checklist');
                        if (checklist) {
                            checklist.addEventListener('change', function(e) {
                                if (e.target && e.target.name === 'category_ids[]' && e.target.checked) {
                                    let currentLi = e.target.closest('li');
                                    if (currentLi) {
                                        // Find parents upwards in the list hierarchy
                                        let parentLi = currentLi.parentElement.closest('li');
                                        while (parentLi) {
                                            const parentCheckbox = parentLi.querySelector(':scope > .category-tree-item-wrapper input[type="checkbox"]');
                                            if (parentCheckbox && !parentCheckbox.checked) {
                                                parentCheckbox.checked = true;
                                            }
                                            parentLi = parentLi.parentElement.closest('li');
                                        }
                                    }
                                }
                            });
                        }

                        const authorSelect = document.getElementById('author_select');
                        const tagsContainer = document.getElementById('author_tags_container');
                        const inputsContainer = document.getElementById('author_inputs_container');
                        const selectedAuthors = new Set(<?= json_encode($post_author_ids) ?>);

                        selectedAuthors.forEach(id => {
                            const option = authorSelect.querySelector(`option[value="${id}"]`);
                            if (option) option.style.display = 'none';
                        });

                        document.querySelectorAll('.remove-author-btn').forEach(btn => {
                            btn.addEventListener('click', function() {
                                const id = this.getAttribute('data-id');
                                removeAuthor(id);
                            });
                        });

                        function addAuthor(id, name, email) {
                            if (selectedAuthors.has(id)) return;
                            selectedAuthors.add(id);

                            const row = document.createElement('div');
                            row.id = `author_tag_${id}`;
                            row.style.cssText = 'display: flex; justify-content: space-between; align-items: center; padding: 8px 12px; background: #f1f5f9; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13px; font-weight: 600; color: #1e293b;';
                            
                            row.innerHTML = `
                                <span style="display: flex; align-items: center; gap: 6px;"><i class="fas fa-user-circle" style="color: #64748b; font-size: 14px;"></i> ${name} ${email ? `<span style="color: #64748b; font-size: 11px; font-weight: normal;">(${email})</span>` : ''}</span>
                                <span class="remove-author-btn" data-id="${id}" style="cursor: pointer; color: #94a3b8; font-weight: bold; font-size: 1.1rem; padding: 0 4px; display: inline-flex; align-items: center; justify-content: center; width: 20px; height: 20px; border-radius: 50%; transition: all 0.2s;" onmouseover="this.style.color='#ef4444'; this.style.background='#fee2e2';" onmouseout="this.style.color='#94a3b8'; this.style.background='transparent';">&times;</span>
                            `;
                            tagsContainer.appendChild(row);

                            const input = document.createElement('input');
                            input.type = 'hidden';
                            input.name = 'author_ids[]';
                            input.value = id;
                            input.id = `author_input_${id}`;
                            inputsContainer.appendChild(input);

                            const option = authorSelect.querySelector(`option[value="${id}"]`);
                            if (option) option.style.display = 'none';

                            row.querySelector('.remove-author-btn').addEventListener('click', function() {
                                removeAuthor(id);
                            });
                        }

                        function removeAuthor(id) {
                            const numericId = parseInt(id);
                            selectedAuthors.delete(id);
                            selectedAuthors.delete(numericId);
                            
                            const row = document.getElementById(`author_tag_${id}`);
                            if (row) row.remove();
                            
                            const input = document.getElementById(`author_input_${id}`);
                            if (input) input.remove();

                            const option = authorSelect.querySelector(`option[value="${id}"]`);
                            if (option) option.style.display = 'block';
                        }

                        authorSelect.addEventListener('change', function() {
                            const id = this.value;
                            if (!id) return;
                            
                            const option = this.options[this.selectedIndex];
                            const name = option.getAttribute('data-name');
                            const email = option.getAttribute('data-email');
                            
                            addAuthor(id, name, email);
                            this.value = '';
                        });

                        // Auto Slug Generation from Title
                        const titleInput = document.querySelector('input[name="title"]');
                        const slugInput = document.querySelector('input[name="slug"]');
                        let isSlugEdited = slugInput ? slugInput.value.trim() !== '' : false;

                        if (titleInput && slugInput) {
                            slugInput.addEventListener('input', function() {
                                isSlugEdited = this.value.trim() !== '';
                            });

                            titleInput.addEventListener('input', function() {
                                if (!isSlugEdited) {
                                    slugInput.value = slugify(this.value);
                                }
                            });
                        }

                        function slugify(text) {
                            return text.toString().toLowerCase()
                                .replace(/\s+/g, '-')           
                                .replace(/[^\u0980-\u09FFa-zA-Z0-9\-]/g, '-') 
                                .replace(/\-\-+/g, '-')         
                                .replace(/^-+/, '')             
                                .replace(/-+$/, '');            
                        }
                    });
                </script>




<!-- Mammoth.js for client-side Word .docx parsing -->
<script src="<?= URLROOT ?>/public/js/mammoth.browser.min.js"></script>
<script>
if (typeof mammoth === 'undefined') {
    const ms = document.createElement('script');
    ms.src = 'https://cdnjs.cloudflare.com/ajax/libs/mammoth/1.6.0/mammoth.browser.min.js';
    document.head.appendChild(ms);
}
</script>

<!-- Quill.js Editor Dependencies -->
<link href="https://cdn.jsdelivr.net/npm/quill@2.0.2/dist/quill.snow.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/quill@2.0.2/dist/quill.js"></script>

<style>
    .ql-container {
        font-family: 'Hind Siliguri', 'Inter', sans-serif !important;
        font-size: 15px !important;
        border-bottom-left-radius: 8px;
        border-bottom-right-radius: 8px;
        background: #ffffff;
    }
    .ql-toolbar {
        border-top-left-radius: 8px;
        border-top-right-radius: 8px;
        background: #f8fafc;
        border-color: #cbd5e1 !important;
    }
    .ql-editor {
        min-height: 250px;
        line-height: 1.8;
    }
</style>

<script>
    function escapeHTML(str) {
        if (!str) return '';
        return str.replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;').replace(/'/g, '&#039;');
    }

    const quillInstances = {};

    function createPartCardHTML(id, title = '', content = '') {
        return `
        <div class="part-item-card" id="part-card-${id}" style="background: #ffffff; border: 1px solid #cbd5e1; border-radius: 12px; padding: 20px; box-shadow: 0 2px 8px rgba(0,0,0,0.02); display: flex; flex-direction: column; gap: 15px; position: relative; margin-bottom: 15px;">
            <div style="display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid #e2e8f0; padding-bottom: 10px;">
                <div style="display: flex; align-items: center; gap: 10px;">
                    <strong style="color: #1e293b;" class="part-index-label">পর্ব</strong>
                </div>
                <div style="display: flex; gap: 8px;">
                    <button type="button" class="btn btn-sm" onclick="movePartUp(${id})" style="background: #f1f5f9; color: #475569; border: none; padding: 6px 12px; border-radius: 6px; cursor: pointer; font-weight: 600;"><i class="fas fa-arrow-up"></i></button>
                    <button type="button" class="btn btn-sm" onclick="movePartDown(${id})" style="background: #f1f5f9; color: #475569; border: none; padding: 6px 12px; border-radius: 6px; cursor: pointer; font-weight: 600;"><i class="fas fa-arrow-down"></i></button>
                    <button type="button" class="btn btn-danger btn-sm" onclick="removePart(${id})" style="background: #ef4444; color: #ffffff; border: none; padding: 6px 12px; border-radius: 6px; cursor: pointer; font-weight: 600;"><i class="fas fa-trash"></i> Remove</button>
                </div>
            </div>
            <div class="form-group">
                <label style="font-size: 0.85rem; font-weight: 600; color: #475569; display: block; margin-bottom: 6px;">Part Title / Heading (H2)</label>
                <input type="text" class="form-control part-title-input" value="${escapeHTML(title)}" placeholder="অনুচ্ছেদের শিরোনাম লিখুন (যেমন: মুজিযা বলতে কী বোঝায়?)" style="width: 100%; box-sizing: border-box; padding: 8px 12px; border: 1.5px solid #cbd5e1; border-radius: 6px;">
            </div>
            <div class="form-group">
                <label style="font-size: 0.85rem; font-weight: 600; color: #475569; display: block; margin-bottom: 6px;">Content</label>
                <div id="quill-editor-${id}">${content}</div>
                <textarea id="part-content-${id}" class="part-content-textarea" style="display: none;">${escapeHTML(content)}</textarea>
            </div>
        </div>
        `;
    }

    let partCounter = 0;

    function initQuillEditor(id, initialContent = '') {
        if (typeof Quill === 'undefined') {
            setTimeout(() => initQuillEditor(id, initialContent), 50);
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
            let preparedContent = initialContent.replace(/<blockquote([^>]*)>([\s\S]*?)<\/blockquote>/gi, function(match, attrs, inner) {
                const lines = inner.split(/<br\s*[\/]?>/gi);
                return lines.map(l => l.trim()).filter(l => l.length > 0).map(l => `<blockquote${attrs}>${l}</blockquote>`).join('');
            });
            quill.clipboard.dangerouslyPasteHTML(preparedContent);
        }

        quillInstances[id] = quill;
    }

    function addNewPart(title = '', content = '') {
        partCounter++;
        const id = partCounter;
        const list = document.getElementById('parts-list');
        
        const wrapper = document.createElement('div');
        wrapper.innerHTML = createPartCardHTML(id, title, content);
        const cardNode = wrapper.firstElementChild;
        list.appendChild(cardNode);
        
        initQuillEditor(id, content);
        updatePartIndexes();
    }

    function getEditorContent(id) {
        if (quillInstances[id]) {
            return quillInstances[id].root.innerHTML;
        }
        const textarea = document.getElementById(`part-content-${id}`);
        return textarea ? textarea.value : '';
    }

    function removePart(id) {
        if (confirm('Are you sure you want to remove this part? All content inside this part will be lost.')) {
            const card = document.getElementById(`part-card-${id}`);
            if (card) {
                card.remove();
            }
            delete quillInstances[id];
            updatePartIndexes();
        }
    }

    function updatePartIndexes() {
        const banglaDigits = {'0':'০','1':'১','2':'২','3':'৩','4':'৪','5':'৫','6':'৬','7':'৭','8':'৮','9':'৯'};
        const toBangla = (num) => num.toString().split('').map(digit => banglaDigits[digit] || digit).join('');
        
        const cards = document.querySelectorAll('.part-item-card');
        cards.forEach((card, idx) => {
            const label = card.querySelector('.part-index-label');
            if (label) {
                label.textContent = toBangla(idx + 1);
            }
        });
    }

    function movePartUp(id) {
        const card = document.getElementById(`part-card-${id}`);
        const previous = card.previousElementSibling;
        if (previous) {
            const currentContent = getEditorContent(id);
            const prevId = previous.id.replace('part-card-', '');
            const prevContent = getEditorContent(prevId);
            
            card.parentNode.insertBefore(card, previous);
            
            initQuillEditor(id, currentContent);
            initQuillEditor(prevId, prevContent);
            
            updatePartIndexes();
        }
    }

    function movePartDown(id) {
        const card = document.getElementById(`part-card-${id}`);
        const next = card.nextElementSibling;
        if (next) {
            const currentContent = getEditorContent(id);
            const nextId = next.id.replace('part-card-', '');
            const nextContent = getEditorContent(nextId);
            
            card.parentNode.insertBefore(next, card);
            
            initQuillEditor(id, currentContent);
            initQuillEditor(nextId, nextContent);
            
            updatePartIndexes();
        }
    }

    function compileContent() {
        let finalHtml = '';
        const cards = document.querySelectorAll('.part-item-card');
        cards.forEach(card => {
            const titleInput = card.querySelector('.part-title-input');
            const titleText = titleInput.value.trim();
            const editorId = card.querySelector('.part-content-textarea').id.replace('part-content-', '');
            let editorContent = getEditorContent(editorId);
            
            // Merge consecutive blockquotes split by Quill into a single blockout box
            editorContent = editorContent.replace(/<\/blockquote>\s*<blockquote[^>]*>/gi, '<br>');
            
            if (titleText !== '') {
                finalHtml += '<h2>' + titleText + '</h2>\n';
            }
            finalHtml += editorContent + '\n';
        });
        
        const mainTextarea = document.querySelector('textarea[name="content"]');
        if (mainTextarea) {
            mainTextarea.value = finalHtml;
        }
    }

    let isPartsInitialized = false;
    function safeInitEditPageParts() {
        if (isPartsInitialized) return;
        const mainTextarea = document.querySelector('textarea[name="content"]');
        if (!mainTextarea) return;
        
        let initialContent = mainTextarea.value || '';
        const txt = document.createElement('textarea');
        txt.innerHTML = initialContent;
        initialContent = txt.value;

        isPartsInitialized = true;

        if (!initialContent || initialContent.trim() === '') {
            addNewPart('', '');
            return;
        }

        const container = document.createElement('div');
        container.innerHTML = initialContent;
        const headingElements = Array.from(container.querySelectorAll('h2'));
        
        if (headingElements.length === 0) {
            addNewPart('', initialContent);
        } else {
            let firstHeading = headingElements[0];
            let currNode = container.firstChild;
            let prependedHtml = '';
            while (currNode && currNode !== firstHeading) {
                if (currNode.nodeType === Node.ELEMENT_NODE) {
                    prependedHtml += currNode.outerHTML;
                } else if (currNode.nodeType === Node.TEXT_NODE) {
                    prependedHtml += currNode.textContent;
                }
                currNode = currNode.nextSibling;
            }

            if (prependedHtml.trim() !== '') {
                addNewPart('', prependedHtml);
            }

            headingElements.forEach((heading, idx) => {
                const title = heading.textContent ? heading.textContent.trim() : '';
                let contentHtml = '';
                let nextNode = heading.nextSibling;
                const nextHeading = headingElements[idx + 1];

                while (nextNode && nextNode !== nextHeading) {
                    if (nextNode.nodeType === Node.ELEMENT_NODE) {
                        contentHtml += nextNode.outerHTML;
                    } else if (nextNode.nodeType === Node.TEXT_NODE) {
                        contentHtml += nextNode.textContent;
                    }
                    nextNode = nextNode.nextSibling;
                }

                addNewPart(title, contentHtml);
            });
        }
    }

    if (document.readyState === 'complete' || document.readyState === 'interactive') {
        safeInitEditPageParts();
    } else {
        document.addEventListener('DOMContentLoaded', safeInitEditPageParts);
    }

    document.addEventListener('DOMContentLoaded', function() {
        const form = document.querySelector('form');
        if (form) {
            form.addEventListener('submit', function(e) {
                compileContent();
            });
        }
    });

    function toggleFullscreen() {
        // Fullscreen command now handled on individual editors
    }

    function toggleRightSidebar() {
        const grid = document.getElementById('post-form-grid');
        const sidebar = document.getElementById('post-form-sidebar');
        const toggleBtn = document.getElementById('toggle-sidebar-btn');
        
        if (sidebar.style.display === 'none') {
            sidebar.style.display = 'flex';
            grid.style.gridTemplateColumns = '1fr 320px';
            toggleBtn.innerHTML = '<i class="fas fa-indent"></i> Hide Sidebar';
        } else {
            sidebar.style.display = 'none';
            grid.style.gridTemplateColumns = '1fr';
            toggleBtn.innerHTML = '<i class="fas fa-outdent"></i> Show Sidebar';
        }
    }

    function saveBackground() {
        compileContent();
        
        if (typeof validateForm === 'function' && !validateForm()) {
            return;
        }
        
        const saveBtn = document.getElementById('bg-save-btn');
        const originalHTML = saveBtn.innerHTML;
        saveBtn.disabled = true;
        saveBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Saving...';
        
        const form = document.querySelector('form');
        const formData = new FormData(form);
        
        fetch(form.action, {
            method: 'POST',
            body: formData
        })
        .then(response => {
            if (response.ok) {
                showToast('Article saved successfully in background!', 'success');
            } else {
                showToast('Failed to save article.', 'error');
            }
        })
        .catch(error => {
            console.error('Error saving:', error);
            showToast('An error occurred while saving.', 'error');
        })
        .finally(() => {
            saveBtn.disabled = false;
            saveBtn.innerHTML = originalHTML;
        });
    }

    function showToast(message, type = 'success') {
        let toast = document.getElementById('bg-save-toast');
        if (!toast) {
            toast = document.createElement('div');
            toast.id = 'bg-save-toast';
            document.body.appendChild(toast);
        }
        
        toast.textContent = message;
        toast.style.cssText = `
            position: fixed;
            bottom: 20px;
            right: 20px;
            padding: 12px 24px;
            background: \${type === 'success' ? '#22c55e' : '#ef4444'};
            color: white;
            border-radius: 8px;
            font-weight: 600;
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
            z-index: 100000;
            transition: opacity 0.3s ease, transform 0.3s ease;
            transform: translateY(100px);
            opacity: 0;
        `;
        
        toast.offsetHeight; // force reflow
        
        toast.style.transform = 'translateY(0)';
        toast.style.opacity = '1';
        
        setTimeout(() => {
            toast.style.transform = 'translateY(100px)';
            toast.style.opacity = '0';
        }, 3000);
    }

    // ==========================================
    // Markdown (.md) Export / Download Feature
    // ==========================================
    function convertHtmlToMarkdown(html) {
        if (!html) return '';
        const temp = document.createElement('div');
        temp.innerHTML = html;

        function walk(node) {
            if (node.nodeType === Node.TEXT_NODE) {
                return node.textContent;
            }
            if (node.nodeType !== Node.ELEMENT_NODE) {
                return '';
            }

            const tag = node.tagName.toLowerCase();
            let inner = '';
            for (let child of node.childNodes) {
                inner += walk(child);
            }

            switch (tag) {
                case 'h1': return '\n\n# ' + inner.trim() + '\n\n';
                case 'h2': return '\n\n## ' + inner.trim() + '\n\n';
                case 'h3': return '\n\n### ' + inner.trim() + '\n\n';
                case 'h4': return '\n\n#### ' + inner.trim() + '\n\n';
                case 'h5': return '\n\n##### ' + inner.trim() + '\n\n';
                case 'p': return '\n\n' + inner.trim() + '\n\n';
                case 'strong':
                case 'b': return '**' + inner + '**';
                case 'em':
                case 'i': return '*' + inner + '*';
                case 'blockquote': {
                    const lines = inner.trim().split('\n');
                    return '\n\n' + lines.map(l => '> ' + l.trim()).filter(l => l.length > 0).join('\n') + '\n\n';
                }
                case 'ul': return '\n\n' + inner.trim() + '\n\n';
                case 'ol': return '\n\n' + inner.trim() + '\n\n';
                case 'li': {
                    const isOrdered = node.parentElement && node.parentElement.tagName.toLowerCase() === 'ol';
                    return (isOrdered ? '1. ' : '- ') + inner.trim() + '\n';
                }
                case 'a': {
                    const href = node.getAttribute('href') || '#';
                    return '[' + inner + '](' + href + ')';
                }
                case 'img': {
                    const src = node.getAttribute('src') || '';
                    const alt = node.getAttribute('alt') || '';
                    return '![' + alt + '](' + src + ')';
                }
                case 'br': return '\n';
                case 'hr': return '\n\n---\n\n';
                case 'code': return '`' + inner + '`';
                case 'pre': return '\n\n```\n' + inner.trim() + '\n```\n\n';
                default: return inner;
            }
        }

        let out = '';
        for (let child of temp.childNodes) {
            out += walk(child);
        }
        return out.replace(/\n{3,}/g, '\n\n').trim();
    }

    function downloadPostAsMarkdown() {
        if (typeof compileContent === 'function') {
            compileContent();
        }

        const title = (document.querySelector('input[name="title"]')?.value || '').trim();
        const slug = (document.querySelector('input[name="slug"]')?.value || '').trim();
        const seoTitle = (document.querySelector('input[name="seo_title"]')?.value || '').trim();
        const seoDesc = (document.querySelector('textarea[name="seo_description"]')?.value || '').trim();
        const seoKeywords = (document.querySelector('input[name="seo_keywords"]')?.value || '').trim();
        const status = (document.querySelector('select[name="status"]')?.value || 'published').trim();
        const createdAt = (document.querySelector('input[name="created_at"]')?.value || '').trim();

        // Get checked categories
        const checkedCategories = [];
        let mainCategory = '';
        document.querySelectorAll('input[name="category_ids[]"]:checked').forEach(cb => {
            const wrapper = cb.closest('.category-tree-item-wrapper');
            const label = wrapper?.querySelector('label:not([for^="main_cat_"])');
            if (label) {
                const catName = label.textContent.trim();
                checkedCategories.push(catName);
                const radio = wrapper.querySelector('input[name="main_category_id"]');
                if (radio && radio.checked) {
                    mainCategory = catName;
                }
            }
        });
        if (!mainCategory && checkedCategories.length > 0) {
            mainCategory = checkedCategories[0];
        }

        // Assemble Frontmatter
        let frontmatter = '---\n';
        frontmatter += `title: "${title.replace(/"/g, '\\"')}"\n`;
        frontmatter += `slug: "${slug.replace(/"/g, '\\"')}"\n`;
        if (mainCategory) frontmatter += `category: "${mainCategory.replace(/"/g, '\\"')}"\n`;
        if (checkedCategories.length > 1) frontmatter += `categories: "${checkedCategories.join(', ').replace(/"/g, '\\"')}"\n`;
        if (status) frontmatter += `status: "${status}"\n`;
        if (createdAt) frontmatter += `date: "${createdAt}"\n`;
        if (seoTitle) frontmatter += `seo_title: "${seoTitle.replace(/"/g, '\\"')}"\n`;
        if (seoDesc) frontmatter += `seo_description: "${seoDesc.replace(/"/g, '\\"')}"\n`;
        if (seoKeywords) frontmatter += `seo_keywords: "${seoKeywords.replace(/"/g, '\\"')}"\n`;
        frontmatter += '---\n\n';

        // Assemble Body from Parts
        let body = `# ${title}\n\n`;

        const cards = document.querySelectorAll('.part-item-card');
        if (cards.length > 0) {
            cards.forEach(card => {
                const titleInput = card.querySelector('.part-title-input');
                const partTitle = (titleInput?.value || '').trim();
                const textarea = card.querySelector('.part-content-textarea');
                const editorId = textarea?.id.replace('part-content-', '');
                const partHtml = getEditorContent(editorId);
                const partMd = convertHtmlToMarkdown(partHtml);

                if (partTitle) {
                    body += `## ${partTitle}\n\n`;
                }
                if (partMd) {
                    body += `${partMd}\n\n`;
                }
            });
        } else {
            const mainContent = document.querySelector('textarea[name="content"]')?.value || '';
            body += convertHtmlToMarkdown(mainContent) + '\n';
        }

        const fullMarkdown = frontmatter + body.trim() + '\n';

        // Trigger download
        const blob = new Blob([fullMarkdown], { type: 'text/markdown;charset=utf-8' });
        const url = URL.createObjectURL(blob);
        const a = document.createElement('a');
        a.href = url;
        const fileName = (slug || 'article-' + Date.now()) + '.md';
        a.download = fileName;
        document.body.appendChild(a);
        a.click();
        document.body.removeChild(a);
        URL.revokeObjectURL(url);

        showToast(`📥 ${fileName} সফলভাবে ডাউনলোড হয়েছে!`, 'success');
    }

    // ==========================================
    // Smart Import & Markdown Sync Feature
    // ==========================================
    function toggleSmartPastePanel(forceState) {
        const panel = document.getElementById('smart-paste-panel');
        const icon = document.getElementById('smart-paste-icon');
        const btnText = document.getElementById('smart-paste-btn-text');
        if (!panel) return;
        
        const isOpening = forceState !== undefined ? forceState : (panel.style.display === 'none' || panel.style.display === '');
        if (isOpening) {
            panel.style.display = 'block';
            if (icon) icon.className = 'fas fa-chevron-up';
            if (btnText) btnText.textContent = 'প্যানেল গুটিয়ে নিন (Collapse)';
            panel.scrollIntoView({ behavior: 'smooth', block: 'start' });
        } else {
            panel.style.display = 'none';
            if (icon) icon.className = 'fas fa-chevron-down';
            if (btnText) btnText.textContent = 'প্যানেল খুলুন (Expand)';
        }
    }

    function clearSmartPaste() {
        const input = document.getElementById('smart-paste-input');
        if (input) input.value = '';
    }

    function showUploadLoading(msg = 'ডকুমেন্ট প্রসেস করা হচ্ছে...') {
        const status = document.getElementById('doc-upload-status');
        if (status) {
            status.innerHTML = '<i class="fas fa-spinner fa-spin"></i> ' + msg;
            status.style.display = 'block';
        }
    }

    function hideUploadLoading() {
        const status = document.getElementById('doc-upload-status');
        if (status) {
            status.style.display = 'none';
        }
    }

    // Direct Document File Upload Handler (.docx / .doc / .md / .txt)
    function handleDocFileUpload(files) {
        if (!files || files.length === 0) return;
        const file = files[0];
        const fileName = file.name;
        const ext = fileName.split('.').pop().toLowerCase();

        showUploadLoading('ডকুমেন্ট পড়া হচ্ছে: ' + fileName + '...');

        if (ext === 'docx') {
            const reader = new FileReader();
            reader.onload = function(e) {
                const arrayBuffer = e.target.result;
                if (typeof mammoth !== 'undefined') {
                    showUploadLoading('ওয়ার্ড ডকুমেন্ট কনভার্ট করা হচ্ছে...');
                    Promise.all([
                        mammoth.convertToHtml({ arrayBuffer: arrayBuffer }),
                        mammoth.extractRawText({ arrayBuffer: arrayBuffer })
                    ]).then(function(results) {
                        hideUploadLoading();
                        const htmlResult = results[0];
                        const textResult = results[1];
                        const html = htmlResult ? htmlResult.value : '';
                        const text = textResult ? textResult.value : '';
                        
                        const input = document.getElementById('smart-paste-input');
                        if (input) input.value = text;
                        
                        processSmartContent(text, html, fileName);
                    }).catch(function(err) {
                        console.warn('Mammoth client parse failed, trying server-side endpoint:', err);
                        uploadDocToServer(file);
                    });
                } else {
                    uploadDocToServer(file);
                }
            };
            reader.onerror = function() {
                hideUploadLoading();
                alert('ফাইলটি পড়া যায়নি। অনুগ্রহ করে পুনরায় চেষ্টা করুন।');
            };
            reader.readAsArrayBuffer(file);
        } else if (ext === 'md' || ext === 'txt') {
            const reader = new FileReader();
            reader.onload = function(e) {
                hideUploadLoading();
                const text = e.target.result;
                const input = document.getElementById('smart-paste-input');
                if (input) input.value = text;
                processSmartContent(text, '', fileName);
            };
            reader.onerror = function() {
                hideUploadLoading();
                alert('ফাইলটি পড়া যায়নি।');
            };
            reader.readAsText(file);
        } else {
            uploadDocToServer(file);
        }
    }

    // Server-side fallback for document parsing
    function uploadDocToServer(file) {
        showUploadLoading('সার্ভারে ফাইল প্রসেস হচ্ছে: ' + file.name + '...');
        const formData = new FormData();
        formData.append('doc_file', file);

        fetch('<?= URLROOT ?>/admin/parse_doc_ajax', {
            method: 'POST',
            body: formData
        })
        .then(res => res.json())
        .then(data => {
            hideUploadLoading();
            if (data.status === 'success') {
                const input = document.getElementById('smart-paste-input');
                if (input) input.value = data.text;
                processSmartContent(data.text, data.html || '', file.name);
            } else {
                alert(data.message || 'ডকুমেন্ট পার্স করতে সমস্যা হয়েছে।');
            }
        })
        .catch(err => {
            hideUploadLoading();
            console.error('Server upload error:', err);
            alert('সার্ভারে ফাইল পাঠাতে সমস্যা হয়েছে। অনুগ্রহ করে টেক্সট কপি করে নিচে পেস্ট করুন।');
        });
    }

    function processSmartPaste() {
        const input = document.getElementById('smart-paste-input');
        if (!input) return;
        const text = input.value.trim();
        if (!text) {
            alert('অনুগ্রহ করে প্রথমে একটি ডকুমেন্ট (.docx/.md) আপলোড করুন বা টেক্সট পেস্ট করুন।');
            return;
        }
        processSmartContent(text, '');
    }

    function processSmartContent(rawText, rawHtml = '', fileName = '') {
        if (!rawText && !rawHtml) return;

        let raw = (rawText || '').trim();
        let metadata = {
            title: '',
            slug: '',
            category: '',
            categories: '',
            parent_category: '',
            parent: '',
            parent_cat: '',
            seo_title: '',
            seo_description: '',
            seo_keywords: '',
            status: ''
        };

        // 0. Extract Metadata from Word Document Table if present in rawHtml
        if (rawHtml && (rawHtml.includes('<table') || rawHtml.includes('<TABLE'))) {
            const tableWrapper = document.createElement('div');
            tableWrapper.innerHTML = rawHtml;
            const tables = tableWrapper.querySelectorAll('table');
            tables.forEach(table => {
                const rows = table.querySelectorAll('tr');
                let foundMetaCount = 0;
                rows.forEach(tr => {
                    const cells = tr.querySelectorAll('td, th');
                    if (cells.length >= 2) {
                        const rawKey = cells[0].textContent.trim().toLowerCase().replace(/[\s\-_:]+/g, '_');
                        const rawVal = cells[1].textContent.trim().replace(/^['"]|['"]$/g, '');
                        let mappedKey = rawKey;
                        if (mappedKey === 'parent_cat' || mappedKey === 'parent') mappedKey = 'parent_category';
                        if (mappedKey === 'categories') mappedKey = 'category';
                        
                        if (['title', 'slug', 'category', 'parent_category', 'seo_title', 'seo_description', 'seo_keywords', 'status'].includes(mappedKey)) {
                            foundMetaCount++;
                            if (!metadata[mappedKey] && rawVal) {
                                metadata[mappedKey] = rawVal;
                            }
                        }
                    }
                });
                if (foundMetaCount >= 2) {
                    table.remove();
                }
            });
            rawHtml = tableWrapper.innerHTML;
        }

        // 0b. Extract Metadata from sequential text lines
        const textLines = raw.split('\n').map(l => l.trim()).filter(l => l.length > 0);
        for (let i = 0; i < textLines.length - 1; i++) {
            const rawKey = textLines[i].toLowerCase().replace(/[\s\-_:]+/g, '_');
            let mappedKey = rawKey;
            if (mappedKey === 'parent_cat' || mappedKey === 'parent') mappedKey = 'parent_category';
            if (mappedKey === 'categories') mappedKey = 'category';
            if (['title', 'slug', 'category', 'parent_category', 'seo_title', 'seo_description', 'seo_keywords', 'status'].includes(mappedKey)) {
                if (!metadata[mappedKey] && textLines[i + 1]) {
                    metadata[mappedKey] = textLines[i + 1].trim().replace(/^['"]|['"]$/g, '');
                }
            }
        }

        // 1. Parse YAML Frontmatter
        let yamlMatch = raw.match(/^\s*---\s*[\r\n]+([\s\S]*?)\s*[\r\n]+---/);
        if (!yamlMatch) {
            yamlMatch = raw.match(/---\s*[\r\n]+([\s\S]*?)\s*[\r\n]+---/);
        }
        if (yamlMatch) {
            const yaml = yamlMatch[1];
            raw = raw.replace(/^\s*---\s*[\r\n]+[\s\S]*?\s*[\r\n]+---\s*[\r\n]*/, '').trim();
            yaml.split('\n').forEach(line => {
                const idx = line.indexOf(':');
                if (idx > -1) {
                    const key = line.substring(0, idx).trim().toLowerCase().replace(/[\s\-_:]+/g, '_');
                    const val = line.substring(idx + 1).trim().replace(/^['"]|['"]$/g, '');
                    let mappedKey = key;
                    if (mappedKey === 'parent_cat' || mappedKey === 'parent') mappedKey = 'parent_category';
                    if (mappedKey === 'categories') mappedKey = 'category';
                    if (mappedKey in metadata && !metadata[mappedKey]) metadata[mappedKey] = val;
                }
            });
        } else {
            // Fallback: Check if metadata lines exist directly in raw text
            raw.split('\n').forEach(line => {
                const m = line.match(/^\s*(title|slug|category|categories|parent_category|parent|parent_cat|seo_title|seo_description|seo_keywords|status)\s*:\s*(.*)$/i);
                if (m) {
                    const key = m[1].toLowerCase().replace(/[\s\-_:]+/g, '_');
                    const val = m[2].trim().replace(/^['"]|['"]$/g, '');
                    let mappedKey = key;
                    if (mappedKey === 'parent_cat' || mappedKey === 'parent') mappedKey = 'parent_category';
                    if (mappedKey === 'categories') mappedKey = 'category';
                    if (mappedKey in metadata && !metadata[mappedKey]) metadata[mappedKey] = val;
                }
            });
        }

        // 2. Extract blockquote-style SEO metadata if present
        const seoTitleMatch = raw.match(/>\s*\*\*SEO Title:\*\*\s*(.*)/i);
        if (seoTitleMatch && !metadata.seo_title) metadata.seo_title = seoTitleMatch[1].trim();
        
        const seoDescMatch = raw.match(/>\s*\*\*SEO Description:\*\*\s*(.*)/i);
        if (seoDescMatch && !metadata.seo_description) metadata.seo_description = seoDescMatch[1].trim();

        const seoKeywordsMatch = raw.match(/>\s*\*\*SEO Keywords:\*\*\s*(.*)/i);
        if (seoKeywordsMatch && !metadata.seo_keywords) metadata.seo_keywords = seoKeywordsMatch[1].trim();

        // 3. Extract Main Article Title
        if (!metadata.title) {
            if (rawHtml) {
                const tempDiv = document.createElement('div');
                tempDiv.innerHTML = rawHtml;
                const h1 = tempDiv.querySelector('h1');
                if (h1 && h1.textContent.trim()) {
                    metadata.title = h1.textContent.trim();
                }
            }
            if (!metadata.title) {
                const h1Match = raw.match(/^#\s+(.*)$/m);
                if (h1Match) {
                    metadata.title = h1Match[1].trim();
                } else {
                    const firstLine = raw.split('\n').find(l => l.trim().length > 0 && !l.trim().startsWith('>') && !l.trim().startsWith('---'));
                    if (firstLine) metadata.title = firstLine.replace(/^#+\s*/, '').trim();
                }
            }
        }

        // Clean Frontmatter and H1 from raw text and rawHtml
        raw = raw.replace(/^#\s+.*$/m, '').trim();
        raw = raw.replace(/^---\s*$/m, '').trim();
        raw = raw.replace(/^\s*(title|slug|category|categories|parent_category|parent|parent_cat|seo_title|seo_description|seo_keywords|status)\s*:\s*.*$/gim, '').trim();

        if (rawHtml) {
            rawHtml = rawHtml.replace(/<p>\s*---\s*<\/p>[\s\S]*?<p>\s*---\s*<\/p>/i, '').trim();
            rawHtml = rawHtml.replace(/<p>\s*(title|slug|category|categories|parent_category|parent|parent_cat|seo_title|seo_description|seo_keywords|status)\s*:\s*.*?<\/p>/gi, '').trim();
            rawHtml = rawHtml.replace(/<h1[^>]*>[\s\S]*?<\/h1>/i, '').trim();
        }

        // 4. Fill Main Form Fields
        const titleInput = document.querySelector('input[name="title"]');
        const slugInput = document.querySelector('input[name="slug"]');
        const seoTitleInput = document.querySelector('input[name="seo_title"]');
        const seoDescTextarea = document.querySelector('textarea[name="seo_description"]');
        const seoKeywordsInput = document.querySelector('input[name="seo_keywords"]');
        const statusSelect = document.querySelector('select[name="status"]');

        if (titleInput && metadata.title) {
            titleInput.value = metadata.title;
        }

        if (slugInput) {
            if (metadata.slug) {
                slugInput.value = metadata.slug;
            } else if (titleInput && titleInput.value) {
                const autoSlug = titleInput.value.toString().toLowerCase()
                    .replace(/\s+/g, '-')
                    .replace(/[^\u0980-\u09FFa-zA-Z0-9\-]/g, '-')
                    .replace(/\-\-+/g, '-')
                    .replace(/^-+/, '')
                    .replace(/-+$/, '');
                slugInput.value = autoSlug;
            }
        }

        if (statusSelect && metadata.status) {
            const stVal = metadata.status.toLowerCase().trim();
            if (stVal === 'draft' || stVal === 'unpublished') {
                statusSelect.value = 'draft';
            } else if (stVal === 'published') {
                statusSelect.value = 'published';
            }
        }

        if (seoTitleInput && (metadata.seo_title || metadata.title)) {
            seoTitleInput.value = metadata.seo_title || metadata.title;
        }

        if (seoDescTextarea) {
            if (metadata.seo_description) {
                seoDescTextarea.value = metadata.seo_description;
            } else {
                const firstP = raw.split('\n\n').find(p => p.trim() && !p.trim().startsWith('#') && !p.trim().startsWith('>'));
                if (firstP) {
                    const cleanP = firstP.replace(/[*_#\[\]\(\)]/g, '').trim();
                    seoDescTextarea.value = cleanP.substring(0, 160) + (cleanP.length > 160 ? '...' : '');
                }
            }
        }

        if (seoKeywordsInput && metadata.seo_keywords) {
            seoKeywordsInput.value = metadata.seo_keywords;
        }

        // 5. Split Content into Parts (H2 / ##)
        let parsedParts = [];

        const htmlToSplit = rawHtml || (raw.includes('<h2') || raw.includes('<H2') ? raw : '');
        if (htmlToSplit && (htmlToSplit.includes('<h2') || htmlToSplit.includes('<H2'))) {
            const tempDiv = document.createElement('div');
            tempDiv.innerHTML = htmlToSplit;
            const h2Elements = Array.from(tempDiv.querySelectorAll('h2'));
            if (h2Elements.length > 0) {
                h2Elements.forEach((h2, idx) => {
                    const pTitle = h2.textContent.trim();
                    let pHtml = '';
                    let next = h2.nextSibling;
                    const nextH2 = h2Elements[idx + 1];
                    while (next && next !== nextH2) {
                        if (next.nodeType === Node.ELEMENT_NODE) {
                            pHtml += next.outerHTML;
                        } else if (next.nodeType === Node.TEXT_NODE) {
                            pHtml += next.textContent;
                        }
                        next = next.nextSibling;
                    }
                    parsedParts.push({ title: pTitle, html: pHtml.trim() });
                });
            }
        }

        // If not HTML or no <h2> found, split by Markdown ##
        if (parsedParts.length === 0) {
            const lines = raw.split('\n');
            let curTitle = '';
            let curLines = [];

            lines.forEach(line => {
                const trimmed = line.trim();
                const h2Match = trimmed.match(/^##\s+(.*)$/);
                if (h2Match) {
                    if (curTitle !== '' || curLines.length > 0) {
                        if (curTitle !== '' || curLines.some(l => l.trim().length > 0)) {
                            parsedParts.push({
                                title: curTitle,
                                html: convertMarkdownToQuillHtml(curLines.join('\n'))
                            });
                        }
                    }
                    curTitle = h2Match[1].trim();
                    curLines = [];
                } else {
                    curLines.push(line);
                }
            });

            if (curTitle !== '' || curLines.length > 0) {
                parsedParts.push({
                    title: curTitle,
                    html: convertMarkdownToQuillHtml(curLines.join('\n'))
                });
            }
        }

        parsedParts = parsedParts.filter(p => p.title.trim() !== '' || p.html.replace(/<[^>]*>/g, '').trim() !== '');

        if (parsedParts.length === 0) {
            parsedParts.push({
                title: '',
                html: rawHtml || convertMarkdownToQuillHtml(raw)
            });
        }

        // 6. Clear existing parts list
        const partsList = document.getElementById('parts-list');
        if (partsList) {
            partsList.innerHTML = '';
        }
        Object.keys(quillInstances).forEach(k => delete quillInstances[k]);
        partCounter = 0;

        // 7. Add parts sequentially
        parsedParts.forEach((part) => {
            addNewPart(part.title, part.html);
        });

        // 8. Auto Category Selection
        const singleCategory = (metadata.category || metadata.categories || '').split(',')[0].trim();
        const parentCategory = (metadata.parent_category || metadata.parent || metadata.parent_cat || '').split(',')[0].trim();
        if (singleCategory) {
            handleAutoCategorySelection(singleCategory, parentCategory);
        }

        // 9. Update UI feedback
        const sourceName = fileName ? ` (${fileName})` : '';
        showToast('🎉 সফল! সম্পূর্ণ পোস্ট ' + parsedParts.length + 'টি অংশে বিভক্ত হয়ে .md ফাইল থেকে সিঙ্ক হয়েছে' + sourceName + '।', 'success');
        
        setTimeout(() => {
            const panel = document.getElementById('smart-paste-panel');
            if (panel && panel.style.display !== 'none') {
                toggleSmartPastePanel(false);
            }
        }, 1200);
        
        if (titleInput) {
            titleInput.scrollIntoView({ behavior: 'smooth', block: 'center' });
        }
    }

    function handleAutoCategorySelection(targetCategory, parentCategory) {
        if (!targetCategory || !targetCategory.trim()) return;

        const cleanTarget = targetCategory.trim().replace(/^["'“”‘’]|["'“”‘’]$/g, '').trim();
        const targetLower = cleanTarget.toLowerCase();
        const normTarget = targetLower.replace(/[\s\-_,।]/g, '');

        let matched = null;
        document.querySelectorAll('input[name="category_ids[]"]').forEach(cb => {
            const wrapper = cb.closest('.category-tree-item-wrapper');
            const label = wrapper?.querySelector('label:not([for^="main_cat_"])');
            if (label) {
                const name = label.textContent.trim().toLowerCase();
                const normName = name.replace(/[\s\-_,।]/g, '');
                if (normName === normTarget || normName.includes(normTarget) || normTarget.includes(normName)) {
                    if (!matched) {
                        matched = { checkbox: cb, wrapper: wrapper };
                    }
                }
            }
        });

        if (matched) {
            matched.checkbox.checked = true;
            if (typeof handleCategoryCheckboxChange === 'function') {
                handleCategoryCheckboxChange(matched.checkbox);
            }
            matched.wrapper.style.transition = 'all 0.4s ease';
            matched.wrapper.style.backgroundColor = '#ecfdf5';
            matched.wrapper.style.boxShadow = '0 0 0 2px #10b981';
            setTimeout(() => {
                matched.wrapper.style.boxShadow = 'none';
            }, 3000);
            matched.wrapper.scrollIntoView({ behavior: 'smooth', block: 'center' });
        }
    }

    function convertMarkdownToQuillHtml(mdText) {
        if (!mdText) return '';
        mdText = mdText.replace(/\r\n/g, '\n').replace(/\r/g, '\n');
        const lines = mdText.split('\n');
        let htmlParts = [];
        let inBq = false;
        let bqLines = [];
        let inUl = false;
        let inOl = false;

        function flushBq() {
            if (inBq && bqLines.length > 0) {
                const formattedLines = bqLines.map(l => formatInlineMarkdown(l.trim())).filter(l => l.length > 0);
                formattedLines.forEach(l => {
                    htmlParts.push('<blockquote>' + l + '</blockquote>');
                });
                bqLines = [];
                inBq = false;
            }
        }

        function flushList() {
            if (inUl) { htmlParts.push('</ul>'); inUl = false; }
            if (inOl) { htmlParts.push('</ol>'); inOl = false; }
        }

        lines.forEach(line => {
            const trimmed = line.trim();

            if (/^\s*>\s?(.*)$/.test(line)) {
                flushList();
                inBq = true;
                const m = line.match(/^\s*>\s?(.*)$/);
                bqLines.push(m ? m[1] : '');
                return;
            } else {
                flushBq();
            }

            if (trimmed === '') {
                flushList();
                return;
            }

            if (/^###\s+(.*)$/.test(trimmed)) {
                flushList();
                const m = trimmed.match(/^###\s+(.*)$/);
                htmlParts.push('<h3>' + formatInlineMarkdown(m[1]) + '</h3>');
                return;
            }
            if (/^####\s+(.*)$/.test(trimmed)) {
                flushList();
                const m = trimmed.match(/^####\s+(.*)$/);
                htmlParts.push('<h4>' + formatInlineMarkdown(m[1]) + '</h4>');
                return;
            }
            if (/^#####\s+(.*)$/.test(trimmed)) {
                flushList();
                const m = trimmed.match(/^#####\s+(.*)$/);
                htmlParts.push('<h5>' + formatInlineMarkdown(m[1]) + '</h5>');
                return;
            }

            if (/^(\-{3,}|\*{3,}|_{3,})$/.test(trimmed)) {
                flushList();
                htmlParts.push('<hr>');
                return;
            }

            if (/^[\-\*]\s+(.*)$/.test(trimmed)) {
                if (inOl) { htmlParts.push('</ol>'); inOl = false; }
                if (!inUl) { htmlParts.push('<ul>'); inUl = true; }
                const m = trimmed.match(/^[\-\*]\s+(.*)$/);
                htmlParts.push('<li>' + formatInlineMarkdown(m[1]) + '</li>');
                return;
            }

            if (/^\d+[\.\)]\s+(.*)$/.test(trimmed)) {
                if (inUl) { htmlParts.push('</ul>'); inUl = false; }
                if (!inOl) { htmlParts.push('<ol>'); inOl = true; }
                const m = trimmed.match(/^\d+[\.\)]\s+(.*)$/);
                htmlParts.push('<li>' + formatInlineMarkdown(m[1]) + '</li>');
                return;
            }

            flushList();
            htmlParts.push('<p>' + formatInlineMarkdown(trimmed) + '</p>');
        });

        flushBq();
        flushList();

        return htmlParts.join('\n');
    }

    function formatInlineMarkdown(text) {
        if (!text) return '';
        text = text.replace(/\*\*(.*?)\*\*/g, '<strong>$1</strong>');
        text = text.replace(/(?<!\*)\*(?!\*)(.*?)(?<!\*)\*(?!\*)/g, '<em>$1</em>');
        text = text.replace(/\[(.*?)\]\((.*?)\)/g, '<a href="$2" target="_blank" rel="noopener noreferrer">$1</a>');
        return text;
    }

    document.addEventListener('DOMContentLoaded', function() {
        const pasteInput = document.getElementById('smart-paste-input');
        if (pasteInput) {
            pasteInput.addEventListener('paste', function(e) {
                const pastedText = (e.clipboardData || window.clipboardData)?.getData('text');
                if (pastedText) {
                    setTimeout(() => {
                        if (!pasteInput.value || pasteInput.value.length < pastedText.length) {
                            pasteInput.value = pastedText;
                        }
                        processSmartPaste();
                    }, 50);
                } else {
                    setTimeout(processSmartPaste, 150);
                }
            });
        }

        // Setup Drag & Drop for Doc Upload (.docx / .doc / .md / .txt)
        const docDropzone = document.getElementById('doc-dropzone');
        if (docDropzone) {
            ['dragenter', 'dragover'].forEach(eventName => {
                docDropzone.addEventListener(eventName, (e) => {
                    e.preventDefault();
                    e.stopPropagation();
                    docDropzone.style.borderColor = '#2563eb';
                    docDropzone.style.background = '#eff6ff';
                }, false);
            });

            ['dragleave', 'drop'].forEach(eventName => {
                docDropzone.addEventListener(eventName, (e) => {
                    e.preventDefault();
                    e.stopPropagation();
                    docDropzone.style.borderColor = '#93c5fd';
                    docDropzone.style.background = '#ffffff';
                }, false);
            });

            docDropzone.addEventListener('drop', (e) => {
                const dt = e.dataTransfer;
                const files = dt ? dt.files : null;
                if (files && files.length > 0) {
                    handleDocFileUpload(files);
                }
            }, false);
        }
    });
</script>

<style>
    /* Prevent sidebar and other admin elements from overlapping TinyMCE when in fullscreen */
    .tox-tinymce-aux {
        z-index: 9990 !important;
    }
    .tox.tox-tinymce.tox-fullscreen {
        z-index: 9980 !important;
    }
    body.editor-fullscreen-active .sidebar {
        display: none !important;
    }
    body.editor-fullscreen-active .main-content {
        margin-left: 0 !important;
        padding: 0 !important;
    }
    
    @media (max-width: 992px) {
        #post-form-grid {
            grid-template-columns: 1fr !important;
            gap: 20px !important;
        }
        .justify-content-between.d-flex.align-items-center {
            flex-direction: column !important;
            align-items: stretch !important;
            gap: 12px !important;
        }
        .justify-content-between.d-flex.align-items-center h3 {
            font-size: 1.5rem !important;
        }
        .justify-content-between.d-flex.align-items-center div {
            display: grid !important;
            grid-template-columns: 1fr 1fr !important;
            gap: 8px !important;
        }
        .btn-visit-site {
            padding: 8px 12px !important;
            font-size: 13px !important;
            justify-content: center !important;
            margin: 0 !important;
            width: 100% !important;
        }
        .admin-card {
            border: none !important;
            box-shadow: none !important;
            padding: 12px 0px !important;
            background: transparent !important;
            margin: 0 !important;
        }
    }
    /* Unified unbroken blockquote display in Quill Editor */
    .ql-editor blockquote {
        border-left: 4px solid #2563eb !important;
        background: #f8fafc !important;
        color: #1e293b !important;
        padding: 3px 16px 3px 18px !important;
        margin-top: 0 !important;
        margin-bottom: 0 !important;
        font-style: normal !important;
    }
    .ql-editor *:not(blockquote) + blockquote,
    .ql-editor > blockquote:first-child {
        margin-top: 14px !important;
        padding-top: 10px !important;
        border-top-left-radius: 6px;
        border-top-right-radius: 6px;
    }
    .ql-editor blockquote:not(:has(+ blockquote)),
    .ql-editor blockquote:last-child {
        margin-bottom: 14px !important;
        padding-bottom: 10px !important;
        border-bottom-left-radius: 6px;
        border-bottom-right-radius: 6px;
    }
</style>

<?php require_once APPROOT . '/Views/admin/footer.php'; ?>
