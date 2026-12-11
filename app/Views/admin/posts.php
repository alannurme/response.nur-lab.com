<?php require APPROOT . '/Views/admin/header.php'; ?>

<style>
    @import url('https://fonts.googleapis.com/css2?family=Noto+Serif+Bengali:wght@400;700;800&display=swap');

    /* Front-end Match Styles for Post Detail View */
    .post-content-title {
        display: block !important;
        width: 100% !important;
        clear: both !important;
        font-size: 2.5rem;
        font-weight: 800;
        line-height: 1.25;
        margin-top: 10px;
        margin-bottom: 25px;
        color: #000000;
        text-align: left !important;
        font-family: 'Noto Serif Bengali', serif !important;
    }

    .post-featured-img {
        display: block;
        width: 100%;
        max-width: 1280px;
        height: auto;
        aspect-ratio: 16 / 9;
        object-fit: cover;
        margin: 0 auto 30px auto;
        border-radius: 15px;
        box-shadow: 0 15px 35px rgba(0,0,0,0.1);
    }

    .post-body {
        font-size: 18px;
        line-height: 1.75;
        color: #000000;
        text-align: justify;
        text-justify: inter-word;
        word-wrap: break-word;
        word-break: break-word;
        overflow-wrap: break-word;
        max-width: 100%;
    }

    .post-body, .post-body *:not(.fa):not(.fas):not(.far):not(.fab) {
        font-family: 'Noto Serif Bengali', serif !important;
    }

    .post-body p { 
        margin-bottom: 20px; 
        text-align: justify;
        word-wrap: break-word;
        word-break: break-word;
        overflow-wrap: break-word;
    }

    .post-body h2 {
        position: relative;
        padding-bottom: 12px;
        margin-top: 45px;
        margin-bottom: 25px;
        color: #1e293b;
        font-size: 1.8em;
        font-weight: 800;
    }
    .post-body h2::after {
        content: '';
        position: absolute;
        left: 0;
        bottom: 0;
        width: 100%;
        height: 3px;
        background: #e2e8f0;
        border-radius: 2px;
    }
    .post-body h2::before {
        content: '';
        position: absolute;
        left: 0;
        bottom: 0;
        width: 80px;
        height: 3px;
        background: var(--primary);
        border-radius: 2px;
        z-index: 1;
    }

    .post-body h3 {
        position: relative;
        padding-bottom: 10px;
        margin-top: 35px;
        margin-bottom: 20px;
        color: #334155;
        font-size: 1.45em;
        font-weight: 700;
    }
    .post-body h3::after {
        content: '';
        position: absolute;
        left: 0;
        bottom: 0;
        width: 120px;
        height: 2px;
        background: repeating-linear-gradient(to right, var(--primary), var(--primary) 6px, transparent 6px, transparent 12px);
    }

    .post-body h4 {
        position: relative;
        padding-left: 12px;
        margin-top: 30px;
        margin-bottom: 15px;
        color: #475569;
        font-size: 1.2em;
        font-weight: 700;
        border-left: 3px solid #cbd5e1;
    }

    .post-body blockquote {
        position: relative;
        background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
        border-left: 6px solid #2563eb;
        border-radius: 14px;
        padding: 24px 30px 24px 44px;
        margin: 30px 0;
        font-style: normal;
        line-height: 1.8;
        font-size: 1em;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        box-shadow: 0 4px 20px rgba(15, 23, 42, 0.03), 0 1px 3px rgba(0, 0, 0, 0.02);
    }

    .post-body blockquote + blockquote {
        margin-top: -24px !important;
        border-top-left-radius: 0 !important;
        border-top-right-radius: 0 !important;
        padding-top: 8px !important;
    }

    .post-body blockquote + blockquote::before {
        display: none !important;
    }

    .post-body blockquote::before {
        content: "\f10d";
        font-family: "Font Awesome 6 Free";
        font-weight: 900;
        position: absolute;
        left: 15px;
        top: 22px;
        font-size: 20px;
        color: rgba(37, 99, 235, 0.15);
        transition: color 0.3s ease;
    }

    .post-body blockquote:hover {
        border-left-color: #1d4ed8;
        transform: translateY(-2px);
        box-shadow: 0 15px 30px rgba(37, 99, 235, 0.08), 0 5px 15px rgba(0, 0, 0, 0.02);
    }

    .post-body blockquote:hover::before {
        color: rgba(37, 99, 235, 0.35);
    }

    .post-body blockquote p {
        margin-bottom: 12px;
        line-height: 1.7;
        font-size: 1em;
    }

    .post-body blockquote p:last-child {
        margin-bottom: 0;
    }

    .post-body a,
    .post-body blockquote a,
    .post-footnotes-box a,
    .post-footnotes-box a:not(.footnote-back-link) {
        color: #047857 !important;
        font-weight: 700 !important;
        text-decoration: none !important;
        transition: 0.2s all ease;
    }
    .post-body a:hover,
    .post-body blockquote a:hover,
    .post-footnotes-box a:hover,
    .post-footnotes-box a:not(.footnote-back-link):hover {
        color: #065f46 !important;
        text-decoration: underline !important;
    }

    .post-body ul, 
    .post-body ol {
        margin-bottom: 20px;
        padding-left: 25px !important;
        list-style-position: outside !important;
    }

    .post-body li {
        margin-bottom: 8px;
        word-wrap: break-word;
        word-break: break-word;
        overflow-wrap: break-word;
    }

    .post-part-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 24px;
        margin-bottom: 20px;
        box-shadow: 0 8px 24px rgba(0, 0, 0, 0.08);
    }

    /* Sidebar Tree Independent Scroll Limits (Expanded to Full Available Height) */
    #sidebar-tree-card > .folder-tree-list {
        max-height: calc(100vh - 130px);
        min-height: 240px;
        overflow-y: auto;
        padding-right: 4px;
        scrollbar-width: none !important;
        -ms-overflow-style: none !important;
    }
    #sidebar-posts-subcontent #sidebar-tree-card {
        overflow: visible !important;
        max-height: none !important;
    }
    #sidebar-tree-card > .folder-tree-list::-webkit-scrollbar {
        display: none !important;
        width: 0 !important;
        height: 0 !important;
    }

    /* Quick View TOC (সূচিপত্র) Popover Styles */
    #quickViewTocContent {
        max-height: calc(100vh - 280px);
        min-height: 80px;
        overflow-y: auto;
        font-family: 'Noto Serif Bengali', serif !important;
        font-size: 14px;
        line-height: 1.5;
        padding-right: 4px;
        scroll-behavior: smooth;
    }
    #quickViewTocContent::-webkit-scrollbar {
        width: 4px;
    }
    #quickViewTocContent::-webkit-scrollbar-thumb {
        background: #cbd5e1;
        border-radius: 4px;
    }
    #quickViewTocContent .toc-list {
        list-style: none !important;
        padding-left: 0 !important;
        margin: 0 !important;
        display: flex;
        flex-direction: column;
        gap: 4px;
    }
    #quickViewTocContent .toc-item {
        list-style: none !important;
        border-radius: 8px;
        transition: all 0.2s ease;
    }
    #quickViewTocContent .toc-item a {
        text-decoration: none;
        color: #475569;
        font-weight: 600;
        display: flex;
        align-items: flex-start;
        gap: 8px;
        padding: 6px 10px;
        border-radius: 8px;
        transition: all 0.2s cubic-bezier(0.16, 1, 0.3, 1);
        line-height: 1.45;
        border-left: 3px solid transparent;
        background: transparent;
    }
    #quickViewTocContent .toc-item a:hover {
        color: #059669;
        background: #f0fdf4;
    }
    #quickViewTocContent .toc-number {
        color: #059669;
        font-weight: 700;
        flex-shrink: 0;
        transition: color 0.2s ease;
    }
    #quickViewTocContent .toc-h3 {
        padding-left: 14px !important;
    }
    #quickViewTocContent .toc-h3 a {
        font-size: 13px;
        font-weight: 500;
    }
    #quickViewTocContent .toc-h4 {
        padding-left: 28px !important;
    }
    #quickViewTocContent .toc-h4 a {
        font-size: 12px;
        font-weight: 400;
        color: #64748b;
    }

    /* Active Selected State in Table of Contents */
    #quickViewTocContent .toc-item.active {
        background: #ecfdf5;
    }
    #quickViewTocContent .toc-item.active > a,
    #quickViewTocContent .toc-item a.active {
        color: #065f46 !important;
        background: #ecfdf5 !important;
        border-left: 3px solid #059669 !important;
        font-weight: 700 !important;
        box-shadow: 0 1px 4px rgba(5, 150, 105, 0.15) !important;
    }
    #quickViewTocContent .toc-item.active .toc-number,
    #quickViewTocContent .toc-item a.active .toc-number {
        color: #047857 !important;
        font-weight: 800 !important;
    }

    /* Heading Highlight on scroll click */
    .highlight-heading {
        animation: highlightAnimation 2s ease;
    }

    @keyframes highlightAnimation {
        0%, 100% { background: transparent; }
        30% { background: rgba(37, 99, 235, 0.1); border-radius: 4px; padding: 2px 5px; }
    }

    /* Active post highlight styles */
    .folder-tree-node.post-node.active-post {
        background: #e0f2fe !important;
        border-radius: 6px;
        font-weight: 600;
    }
    .folder-tree-node.post-node.active-post a {
        color: #0369a1 !important;
    }
    .folder-tree-node.post-node.active-post i {
        color: #0284c7 !important;
    }
    tr.active-post {
        background-color: #f0f9ff !important;
    }
    tr.active-post td {
        border-top-color: #bae6fd !important;
        border-bottom-color: #bae6fd !important;
    }

    /* Override main-content padding on this page to expand width and maintain consistent layout */
    .main-content {
        padding-left: 1.5rem !important;
        padding-right: 1.5rem !important;
        padding-top: 1.5rem !important;
    }
    body.sidebar-collapsed .main-content {
        padding-left: 1.5rem !important;
        padding-right: 1.5rem !important;
        padding-top: 1.5rem !important;
    }

    /* Category Dropdown Tooltip Styles */
    .cat-drop-wrapper {
        position: relative;
        display: inline-block;
    }
    .cat-drop-menu {
        display: none;
        position: absolute;
        bottom: 110%;
        left: 0;
        z-index: 99;
        min-width: 170px;
        background: #ffffff;
        border: 1px solid #cbd5e1;
        border-radius: 8px;
        box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1), 0 8px 10px -6px rgba(0, 0, 0, 0.1);
        padding: 8px;
        margin-bottom: 4px;
    }
    .cat-drop-wrapper:hover .cat-drop-menu {
        display: block;
    }
    .cat-drop-item {
        display: block;
        background: #f8fafc;
        color: #475569;
        padding: 4px 8px;
        border-radius: 6px;
        border: 1px solid #e2e8f0;
        font-weight: 600;
        font-size: 11px;
        margin-bottom: 4px;
        white-space: nowrap;
    }
    .cat-drop-item:last-child {
        margin-bottom: 0;
    }

    /* Premium Modern Folder Explorer UI Styles */
    .explorer-body {
        background: #f8fafc;
        font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
        color: #334155;
        padding: 24px 0px 24px 24px;
        min-height: calc(100vh - 80px);
    }

    /* Header & Action buttons */
    .explorer-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 24px;
        flex-wrap: wrap;
        gap: 16px;
    }

    .explorer-title-section {
        display: flex;
        flex-direction: column;
        gap: 4px;
    }

    .explorer-title-section h1 {
        font-size: 24px;
        font-weight: 700;
        margin: 0;
        color: #0f172a;
    }

    .explorer-actions {
        display: flex;
        gap: 12px;
    }

    .btn-explorer {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 8px 16px;
        font-size: 14px;
        font-weight: 600;
        border-radius: 8px;
        cursor: pointer;
        transition: all 0.2s ease;
        border: 1px solid transparent;
        text-decoration: none;
    }

    .btn-explorer-primary {
        background: #2563eb;
        color: #fff;
    }

    .btn-explorer-primary:hover {
        background: #1d4ed8;
    }

    .btn-explorer-secondary {
        background: #fff;
        color: #475569;
        border-color: #cbd5e1;
    }

    .btn-explorer-secondary:hover {
        background: #f8fafc;
        border-color: #94a3b8;
    }

    /* Layout: Sidebar + Main Content */
    .main-content {
        padding-top: 1.5rem !important;
    }
    body.sidebar-collapsed .main-content {
        padding-top: 1.5rem !important;
    }

    .explorer-body {
        padding-top: 0px !important;
    }

    .explorer-layout {
        display: block;
        width: 100%;
    }

    .explorer-main {
        margin-left: 0 !important;
        width: 100% !important;
    }

    body.sidebar-collapsed .explorer-main {
        margin-left: 0 !important;
        width: 100% !important;
    }

    .explorer-sidebar {
        display: none !important;
    }

    .sidebar-card {
        background: #fff;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 20px;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
        overflow-y: auto;
        max-height: 100%;
        min-height: 0;
        flex-shrink: 1;
        transition: max-height 0.2s ease;
    }

    /* Hide scrollbar for the explorer sidebar cards */
    .sidebar-card::-webkit-scrollbar {
        display: none !important;
        width: 0 !important;
        height: 0 !important;
    }
    .sidebar-card {
        scrollbar-width: none !important;
        -ms-overflow-style: none !important;
    }

    /* Footnote Tooltip styles */
    .footnote-ref-link {
        position: relative;
        cursor: pointer;
    }
    .footnote-ref-link::after {
        content: attr(data-tooltip);
        position: absolute;
        bottom: 130%;
        left: 50%;
        transform: translateX(-50%) scale(0.9);
        background: #1e293b;
        color: #ffffff;
        padding: 8px 12px;
        border-radius: 8px;
        font-size: 13px;
        font-weight: 500;
        z-index: 1000;
        box-shadow: 0 4px 16px rgba(0, 0, 0, 0.15);
        min-width: 180px;
        max-width: 320px;
        white-space: normal;
        line-height: 1.4;
        text-align: center;
        opacity: 0;
        visibility: hidden;
        transition: all 0.15s cubic-bezier(0.4, 0, 0.2, 1);
        pointer-events: none;
    }
    .footnote-ref-link:hover::after {
        opacity: 1;
        visibility: visible;
        transform: translateX(-50%) scale(1);
    }

    /* Highlight class for active item inside Sidebar Tree */
    .folder-tree-node.active-post {
        background: #e0f2fe !important;
        border-radius: 6px;
        font-weight: 600;
    }
    .folder-tree-node.active-post a {
        color: #0369a1 !important;
    }
    .folder-tree-node.active-post i {
        color: #0284c7 !important;
    }

    .sidebar-title {
        font-size: 14px;
        font-weight: 700;
        color: #0f172a;
        margin: 0 0 12px 0;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .folder-tree-list {
        list-style: none;
        padding-left: 10px;
        margin: 4px 0;
    }

    .folder-tree-list.collapsed {
        display: none !important;
    }

    #sidebar-posts-subcontent > .sidebar-card > .folder-tree-list {
        padding-left: 0 !important;
    }

    .folder-tree-item {
        margin: 4px 0;
    }

    .folder-tree-node {
        display: flex;
        align-items: center;
        padding: 6px 8px;
        border-radius: 8px;
        transition: all 0.15s ease;
        position: relative;
    }

    .folder-tree-node:hover {
        background: #f1f5f9;
    }

    .folder-tree-node.active {
        background: #eff6ff;
        font-weight: 600;
    }

    .folder-tree-node.active a {
        color: #1d4ed8;
    }

    .folder-tree-node a {
        color: #475569;
        text-decoration: none;
        font-size: 13px;
        display: block;
        width: 100%;
    }

    .folder-tree-toggle {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 18px;
        height: 18px;
        color: #94a3b8;
        cursor: pointer;
        margin-right: 4px;
        font-size: 10px;
        transition: all 0.15s ease;
        flex-shrink: 0;
    }

    .folder-tree-toggle:hover {
        color: #475569;
        background: #f1f5f9;
        border-radius: 4px;
    }

    .folder-tree-spacer {
        width: 18px;
        margin-right: 4px;
        flex-shrink: 0;
    }

    /* Tree Node Action Buttons on Hover */
    .tree-actions {
        display: none;
        margin-left: auto;
        gap: 6px;
        align-items: center;
    }

    .folder-tree-node:hover .tree-actions {
        display: flex;
    }

    .btn-tree-action {
        color: #94a3b8;
        cursor: pointer;
        font-size: 11px;
        transition: color 0.15s;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 2px;
    }

    .btn-tree-action:hover {
        color: #475569;
    }

    .btn-tree-action.delete:hover {
        color: #ef4444;
    }

    .explorer-main {
        min-width: 0; /* Prevents grid layout blowout */
    }

    /* Breadcrumbs Navigation */
    .explorer-breadcrumbs {
        display: flex;
        align-items: center;
        gap: 8px;
        list-style: none;
        padding: 12px 16px;
        margin: 0 0 24px 0;
        background: #fff;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        font-size: 14px;
    }

    .explorer-breadcrumbs li {
        display: flex;
        align-items: center;
        gap: 8px;
        color: #64748b;
    }

    .explorer-breadcrumbs li a {
        color: #2563eb;
        text-decoration: none;
        font-weight: 500;
        display: flex;
        align-items: center;
        gap: 6px;
    }

    .explorer-breadcrumbs li a:hover {
        color: #1d4ed8;
        text-decoration: underline;
    }

    .explorer-breadcrumbs li .separator {
        color: #cbd5e1;
    }

    /* Folders Section Grid */
    .explorer-section-title {
        font-size: 16px;
        font-weight: 600;
        color: #475569;
        margin: 0 0 16px 0;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    /* Subfolders Header & Toolbar */
    .subfolders-section {
        margin-bottom: 24px;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 14px 16px;
        transition: all 0.2s ease;
    }

    .subfolders-section.collapsed {
        padding: 10px 16px;
        background: #ffffff;
    }

    .subfolders-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        margin-bottom: 0;
        flex-wrap: wrap;
        cursor: pointer;
        user-select: none;
    }

    .subfolders-section:not(.collapsed) .subfolders-header {
        margin-bottom: 14px;
        padding-bottom: 10px;
        border-bottom: 1px dashed #e2e8f0;
    }

    .subfolders-title-group {
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .subfolders-title-group h2 {
        font-size: 14.5px;
        font-weight: 700;
        color: #1e293b;
        margin: 0;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .subfolder-count-badge {
        font-size: 11.5px;
        font-weight: 600;
        color: #64748b;
        background: #e2e8f0;
        padding: 2px 8px;
        border-radius: 10px;
    }

    .btn-toggle-subfolders {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 4px 10px;
        font-size: 12px;
        font-weight: 600;
        color: #0284c7;
        background: #e0f2fe;
        border: 1px solid #bae6fd;
        border-radius: 6px;
        cursor: pointer;
        transition: all 0.15s ease;
    }

    .btn-toggle-subfolders:hover {
        background: #0284c7;
        color: #ffffff;
    }

    .btn-toggle-subfolders i {
        transition: transform 0.2s ease;
        font-size: 11px;
    }

    .subfolders-body {
        transition: all 0.25s ease;
    }

    .subfolders-section.collapsed .subfolders-body {
        display: none !important;
    }

    .subfolder-toolbar {
        display: flex;
        align-items: center;
        gap: 10px;
        flex-wrap: wrap;
    }

    .subfolder-filter-box {
        position: relative;
        display: flex;
        align-items: center;
    }

    .subfolder-filter-box .filter-icon {
        position: absolute;
        left: 10px;
        font-size: 12px;
        color: #94a3b8;
        pointer-events: none;
    }

    .subfolder-filter-box input {
        height: 32px;
        padding: 0 26px 0 28px;
        border: 1px solid #cbd5e1;
        border-radius: 7px;
        font-size: 12.5px;
        background: #ffffff;
        color: #1e293b;
        outline: none;
        width: 150px;
        transition: all 0.2s ease;
    }

    .subfolder-filter-box input:focus {
        width: 190px;
        border-color: #f59e0b;
        box-shadow: 0 0 0 3px rgba(245, 158, 11, 0.12);
    }

    .clear-filter-btn {
        position: absolute;
        right: 8px;
        background: none;
        border: none;
        color: #94a3b8;
        cursor: pointer;
        font-size: 11px;
        padding: 2px 4px;
        line-height: 1;
    }

    .clear-filter-btn:hover {
        color: #ef4444;
    }

    .view-mode-button-group {
        display: inline-flex;
        background: #ffffff;
        padding: 3px;
        border-radius: 8px;
        border: 1px solid #cbd5e1;
        gap: 2px;
    }

    .btn-view-mode {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        border: none;
        background: transparent;
        color: #64748b;
        padding: 5px 9px;
        font-size: 12px;
        font-weight: 500;
        border-radius: 5px;
        cursor: pointer;
        transition: all 0.15s ease;
    }

    .btn-view-mode:hover {
        color: #1e293b;
        background: #f1f5f9;
    }

    .btn-view-mode.active {
        background: #f59e0b;
        color: #ffffff;
        font-weight: 600;
        box-shadow: 0 1px 3px rgba(245, 158, 11, 0.3);
    }

    /* Common Card Styles */
    .folder-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        cursor: pointer;
        text-decoration: none;
        color: inherit;
        position: relative;
        user-select: none;
    }

    .folder-meta {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 6px;
    }

    .folder-meta-badge {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        font-size: 11px;
        font-weight: 500;
        color: #475569;
        background: #f1f5f9;
        padding: 2px 7px;
        border-radius: 5px;
        white-space: nowrap;
    }

    .folder-meta-badge.sub {
        background: #fef3c7;
        color: #92400e;
    }

    .folder-card-main {
        display: flex;
        align-items: center;
        gap: 12px;
        flex-grow: 1;
        min-width: 0;
    }

    .folder-action-open {
        display: none;
    }

    /* Mode 1: Grid View */
    .folder-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(215px, 1fr));
        gap: 12px;
    }

    .folder-grid.view-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(215px, 1fr));
        gap: 12px;
    }

    .folder-grid.view-grid .folder-card {
        border-radius: 10px;
        padding: 13px 15px;
        display: flex;
        flex-direction: column;
        align-items: flex-start;
        justify-content: space-between;
        gap: 10px;
        transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
    }

    .folder-grid.view-grid .folder-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 16px -2px rgba(0, 0, 0, 0.08);
        border-color: #f59e0b;
    }

    .folder-grid.view-grid .folder-card-main {
        display: flex;
        align-items: flex-start;
        gap: 11px;
        width: 100%;
    }

    .folder-grid.view-grid .folder-icon {
        font-size: 26px;
        color: #f59e0b;
        flex-shrink: 0;
        margin-top: 1px;
    }

    .folder-grid.view-grid .folder-info {
        flex-grow: 1;
        min-width: 0;
    }

    .folder-grid.view-grid .folder-name {
        font-weight: 600;
        font-size: 13.5px;
        color: #1e293b;
        margin: 0 0 6px 0;
        line-height: 1.4;
        word-break: break-word;
    }

    /* Mode 2: List View */
    .folder-grid.view-list {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }

    .folder-grid.view-list .folder-card {
        border-radius: 8px;
        padding: 10px 16px;
        display: flex;
        flex-direction: row;
        align-items: center;
        justify-content: space-between;
        transition: all 0.15s ease;
    }

    .folder-grid.view-list .folder-card:hover {
        background: #f8fafc;
        border-color: #cbd5e1;
        transform: translateX(3px);
    }

    .folder-grid.view-list .folder-card-main {
        display: flex;
        align-items: center;
        gap: 14px;
        flex-grow: 1;
    }

    .folder-grid.view-list .folder-icon {
        font-size: 20px;
        color: #f59e0b;
        flex-shrink: 0;
    }

    .folder-grid.view-list .folder-info {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-grow: 1;
        gap: 16px;
    }

    .folder-grid.view-list .folder-name {
        font-size: 13.5px;
        font-weight: 600;
        color: #1e293b;
        margin: 0;
    }

    .folder-grid.view-list .folder-meta {
        margin: 0;
        flex-shrink: 0;
    }

    .folder-grid.view-list .folder-action-open {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 28px;
        height: 28px;
        border-radius: 50%;
        background: #f1f5f9;
        color: #64748b;
        margin-left: 12px;
        font-size: 11px;
        transition: all 0.15s ease;
        flex-shrink: 0;
    }

    .folder-grid.view-list .folder-card:hover .folder-action-open {
        background: #f59e0b;
        color: #ffffff;
    }

    /* Mode 3: Compact Chips View */
    .folder-grid.view-compact {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
    }

    .folder-grid.view-compact .folder-card {
        border-radius: 20px;
        padding: 6px 14px;
        display: inline-flex;
        flex-direction: row;
        align-items: center;
        gap: 8px;
        width: auto;
        transition: all 0.15s ease;
    }

    .folder-grid.view-compact .folder-card:hover {
        border-color: #f59e0b;
        background: #fffbeb;
        transform: translateY(-1px);
        box-shadow: 0 2px 6px rgba(245, 158, 11, 0.2);
    }

    .folder-grid.view-compact .folder-card-main {
        gap: 8px;
    }

    .folder-grid.view-compact .folder-icon {
        font-size: 14px;
        color: #f59e0b;
    }

    .folder-grid.view-compact .folder-info {
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }

    .folder-grid.view-compact .folder-name {
        font-size: 13px;
        font-weight: 500;
        color: #1e293b;
        margin: 0;
        white-space: nowrap;
    }

    .folder-grid.view-compact .folder-meta {
        margin: 0;
    }

    .folder-grid.view-compact .folder-meta-badge {
        font-size: 11px;
        padding: 1px 7px;
        border-radius: 10px;
        background: #e2e8f0;
        color: #475569;
        font-weight: 600;
    }

    .folder-grid.view-compact .folder-meta-badge.sub {
        display: none;
    }

    .folder-card-actions {
        display: flex;
        align-items: center;
        gap: 4px;
        opacity: 0;
        transition: opacity 0.2s ease;
        flex-shrink: 0;
    }

    .folder-card:hover .folder-card-actions {
        opacity: 1;
    }

    .btn-folder-card-action {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 28px;
        height: 28px;
        border-radius: 6px;
        border: none;
        background: #f1f5f9;
        color: #64748b;
        cursor: pointer;
        font-size: 12px;
        text-decoration: none;
        transition: all 0.15s ease;
    }

    .btn-folder-card-action:hover {
        background: #e2e8f0;
        color: #334155;
    }

    .btn-folder-card-action.delete:hover {
        background: #fee2e2;
        color: #dc2626;
    }

    .folder-actions-trigger {
        background: none;
        border: none;
        color: #94a3b8;
        cursor: pointer;
        padding: 4px;
        border-radius: 4px;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: all 0.15s ease;
    }

    .folder-actions-trigger:hover {
        color: #475569;
        background: #f1f5f9;
    }

    .folder-menu-container {
        position: absolute;
        right: 12px;
        top: 16px;
    }

    .folder-dropdown-menu {
        display: none;
        position: absolute;
        right: 0;
        top: 100%;
        background: #fff;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
        z-index: 50;
        min-width: 120px;
        padding: 4px;
    }

    .folder-dropdown-menu.show {
        display: block;
    }

    .folder-dropdown-item {
        display: flex;
        align-items: center;
        gap: 8px;
        width: 100%;
        padding: 8px 12px;
        font-size: 13px;
        color: #475569;
        border: none;
        background: none;
        text-align: left;
        cursor: pointer;
        border-radius: 6px;
        text-decoration: none;
    }

    .folder-dropdown-item:hover {
        background: #f1f5f9;
        color: #1e293b;
    }

    .folder-dropdown-item.delete {
        color: #ef4444;
    }

    .folder-dropdown-item.delete:hover {
        background: #fee2e2;
        color: #b91c1c;
    }

    /* Empty state styling */
    .empty-state {
        background: #fff;
        border: 2px dashed #cbd5e1;
        border-radius: 12px;
        padding: 40px;
        text-align: center;
        color: #64748b;
    }

    .empty-state-icon {
        font-size: 48px;
        margin-bottom: 12px;
        color: #cbd5e1;
    }

    /* Table/Files Section */
    .files-section {
        background: #fff;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
        overflow: hidden;
    }

    .files-header {
        padding: 16px 20px;
        border-bottom: 1px solid #e2e8f0;
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 12px;
    }

    .files-header-title {
        font-size: 16px;
        font-weight: 600;
        color: #1e293b;
        margin: 0;
    }

    .bulk-action-bar {
        display: flex;
        gap: 8px;
        align-items: center;
    }

    .files-header-controls {
        display: flex;
        align-items: center;
        gap: 12px;
        flex-wrap: wrap;
        justify-content: flex-end;
    }

    .article-filter-bar {
        display: flex;
        align-items: center;
        gap: 8px;
        flex-wrap: wrap;
    }

    .article-filter-select {
        padding: 6px 10px;
        font-size: 13px;
        border: 1px solid #cbd5e1;
        border-radius: 6px;
        background: #f8fafc;
        color: #334155;
        outline: none;
        cursor: pointer;
        transition: border-color 0.15s ease, background 0.15s ease;
    }

    .article-filter-select:hover,
    .article-filter-select:focus {
        border-color: #2563eb;
        background: #ffffff;
    }

    .article-filter-select.is-active {
        border-color: #2563eb;
        background: #eff6ff;
        color: #1d4ed8;
        font-weight: 600;
    }

    .btn-filter-reset {
        padding: 6px 10px;
        font-size: 12px;
        font-weight: 600;
        border: 1px solid #fecaca;
        background: #fef2f2;
        color: #dc2626;
        border-radius: 6px;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 4px;
        transition: background 0.15s ease;
    }

    .btn-filter-reset:hover {
        background: #fee2e2;
    }

    .explorer-select {
        padding: 6px 12px;
        font-size: 13px;
        border: 1px solid #cbd5e1;
        border-radius: 6px;
        background: #fff;
        color: #334155;
        outline: none;
    }

    .explorer-select:focus {
        border-color: #2563eb;
    }

    /* Modern clean table */
    .explorer-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 14px;
        text-align: left;
    }

    .explorer-table th,
    .explorer-table td {
        padding: 12px 20px;
        border-bottom: 1px solid #f1f5f9;
        vertical-align: middle;
    }

    .explorer-table th {
        background: #f8fafc;
        font-weight: 600;
        color: #475569;
        border-bottom: 1px solid #e2e8f0;
    }

    .explorer-table tbody tr:hover {
        background: #f8fafc;
    }

    .post-title-link {
        font-weight: 600;
        color: #1e293b;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }

    .post-title-link:hover {
        color: #2563eb;
    }

    .post-badge {
        font-size: 11px;
        font-weight: 600;
        padding: 2px 8px;
        border-radius: 9999px;
    }

    .post-badge-published {
        background: #ecfdf5;
        color: #059669;
    }

    .post-badge-draft {
        background: #f1f5f9;
        color: #64748b;
    }

    /* Status Toggle inside Action Buttons */
    .btn-row-action-status {
        width: 38px;
        height: 24px;
        padding: 0;
        border-radius: 9999px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        border: none;
        background: transparent;
        outline: none;
        transition: transform 0.2s ease, opacity 0.2s ease;
        flex-shrink: 0;
    }

    .btn-row-action-status:focus-visible {
        box-shadow: 0 0 0 2px rgba(37, 99, 235, 0.4);
    }

    .btn-row-action-status .status-toggle-track {
        width: 32px;
        height: 18px;
        border-radius: 9999px;
        display: inline-flex;
        align-items: center;
        padding: 2px;
        transition: background-color 0.25s ease, box-shadow 0.2s ease;
        position: relative;
        box-sizing: border-box;
    }

    .btn-row-action-status.is-published .status-toggle-track {
        background-color: #10b981;
    }

    .btn-row-action-status.is-draft .status-toggle-track {
        background-color: #cbd5e1;
    }

    .btn-row-action-status:hover .status-toggle-track {
        filter: brightness(0.95);
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.15);
    }

    .btn-row-action-status .status-toggle-thumb {
        width: 14px;
        height: 14px;
        background-color: #ffffff;
        border-radius: 50%;
        transition: transform 0.25s cubic-bezier(0.4, 0, 0.2, 1);
        box-shadow: 0 1px 2px rgba(0, 0, 0, 0.25);
        display: block;
    }

    .btn-row-action-status.is-published .status-toggle-thumb {
        transform: translateX(14px);
    }

    .btn-row-action-status.is-draft .status-toggle-thumb {
        transform: translateX(0);
    }

    .btn-row-action-status.loading {
        opacity: 0.5;
        pointer-events: none;
    }

    .btn-row-action-status.loading .status-toggle-thumb {
        animation: pulseThumb 0.6s infinite alternate;
    }

    @keyframes pulseThumb {
        0% { transform: scale(0.9); }
        100% { transform: scale(1.1); }
    }

    /* Toast Notification */
    .admin-toast {
        position: fixed;
        bottom: 24px;
        right: 24px;
        padding: 12px 20px;
        border-radius: 10px;
        background: #0f172a;
        color: #ffffff;
        font-size: 13px;
        font-weight: 500;
        box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.25), 0 8px 10px -6px rgba(0, 0, 0, 0.15);
        display: flex;
        align-items: center;
        gap: 10px;
        z-index: 99999;
        opacity: 0;
        transform: translateY(20px);
        transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1);
        pointer-events: none;
    }

    .admin-toast.show {
        opacity: 1;
        transform: translateY(0);
    }

    /* Actions inside row */
    .row-actions-group {
        display: flex;
        gap: 8px;
    }

    .btn-row-action {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 28px;
        height: 28px;
        border-radius: 6px;
        color: #64748b;
        background: none;
        border: none;
        cursor: pointer;
        transition: all 0.15s ease;
        text-decoration: none;
    }

    .btn-row-action:hover {
        background: #f1f5f9;
        color: #1e293b;
    }

    .btn-row-action-delete:hover {
        background: #fee2e2;
        color: #ef4444;
    }

    /* Pagination container */
    .explorer-pagination {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 16px 20px;
        background: #f8fafc;
        border-top: 1px solid #e2e8f0;
        font-size: 13px;
        color: #64748b;
    }

    .pagination-buttons {
        display: flex;
        gap: 4px;
    }

    .pagination-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 28px;
        height: 28px;
        padding: 0 8px;
        border: 1px solid #cbd5e1;
        background: #fff;
        color: #475569;
        text-decoration: none;
        border-radius: 6px;
        font-weight: 500;
        font-size: 13px;
    }

    .pagination-btn:hover {
        background: #f1f5f9;
        border-color: #94a3b8;
    }

    .pagination-btn.active {
        background: #2563eb;
        color: #fff;
        border-color: #2563eb;
    }

    .pagination-btn.disabled {
        opacity: 0.5;
        pointer-events: none;
    }

    /* Modal Styling */
    .modal-overlay {
        display: none;
        position: fixed;
        inset: 0;
        background: rgba(15, 23, 42, 0.4);
        backdrop-filter: blur(4px);
        z-index: 1000;
        align-items: center;
        justify-content: center;
    }

    .modal-overlay.show {
        display: flex !important;
    }

    .modal-content {
        background: #fff;
        border-radius: 16px;
        width: 100%;
        max-width: 440px;
        box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1);
        overflow: hidden;
        animation: modalScale 0.2s cubic-bezier(0.16, 1, 0.3, 1);
    }

    @keyframes modalScale {
        from { transform: scale(0.95); opacity: 0; }
        to { transform: scale(1); opacity: 1; }
    }

    .modal-header {
        padding: 20px 24px;
        border-bottom: 1px solid #f1f5f9;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .modal-title {
        font-size: 18px;
        font-weight: 700;
        color: #0f172a;
        margin: 0;
    }

    .modal-close {
        background: none;
        border: none;
        color: #94a3b8;
        cursor: pointer;
        font-size: 20px;
        padding: 4px;
        border-radius: 6px;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .modal-close:hover {
        color: #475569;
        background: #f1f5f9;
    }

    .modal-body {
        padding: 20px 24px;
    }

    .modal-form-group {
        display: flex;
        flex-direction: column;
        gap: 6px;
        margin-bottom: 16px;
    }

    .modal-form-group label {
        font-size: 14px;
        font-weight: 600;
        color: #475569;
    }

    .modal-input {
        padding: 10px 14px;
        font-size: 14px;
        border: 1px solid #cbd5e1;
        border-radius: 8px;
        width: 100%;
        box-sizing: border-box;
        outline: none;
    }

    .modal-input:focus {
        border-color: #2563eb;
        box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.15);
    }

    .modal-footer {
        padding: 16px 24px;
        background: #f8fafc;
        border-top: 1px solid #f1f5f9;
        display: flex;
        justify-content: flex-end;
        gap: 12px;
    }

    /* Mobile Responsive Optimizations for Posts Explorer */
    @media (max-width: 1200px) {
        .main-content {
            margin-left: 0 !important;
            padding-left: 0px !important;
            padding-right: 0px !important;
            width: 100% !important;
        }
        body.sidebar-collapsed .main-content {
            margin-left: 0 !important;
            padding-left: 0px !important;
            padding-right: 0px !important;
            width: 100% !important;
        }
        .explorer-body {
            padding: 8px 0px !important;
        }
        .explorer-header {
            flex-direction: column !important;
            align-items: stretch !important;
            gap: 16px !important;
            margin-bottom: 20px !important;
            padding-top: 0 !important;
        }
        .explorer-title-section h1 {
            font-size: 1.5rem !important;
            justify-content: flex-start !important;
        }
        .explorer-actions {
            display: grid !important;
            grid-template-columns: repeat(auto-fit, minmax(120px, 1fr)) !important;
            gap: 8px !important;
            width: 100% !important;
        }
        .explorer-actions a, .explorer-actions button {
            text-align: center !important;
            justify-content: center !important;
            padding: 8px 12px !important;
            font-size: 13px !important;
            margin: 0 !important;
            width: 100% !important;
            box-sizing: border-box !important;
        }
        .explorer-layout {
            grid-template-columns: 1fr !important;
            gap: 20px !important;
        }
        .explorer-sidebar {
            position: relative !important;
            top: 0 !important;
            left: 0 !important;
            width: 100% !important;
            max-height: none !important;
            overflow-y: visible !important;
            box-sizing: border-box !important;
        }
        .explorer-main {
            width: 100% !important;
            padding: 0 !important;
            margin: 0 !important;
        }
        .folder-grid {
            grid-template-columns: repeat(auto-fill, minmax(140px, 1fr)) !important;
            gap: 12px !important;
        }
        .folder-card {
            padding: 12px !important;
        }
        .files-header {
            flex-direction: column !important;
            align-items: stretch !important;
            gap: 12px !important;
        }
        .files-header-controls {
            width: 100% !important;
            flex-direction: column !important;
            align-items: stretch !important;
        }
        .article-filter-bar {
            width: 100% !important;
            display: grid !important;
            grid-template-columns: 1fr 1fr !important;
            gap: 8px !important;
        }
        .bulk-action-bar {
            width: 100% !important;
            display: flex !important;
            gap: 8px !important;
        }
        .bulk-action-bar select {
            flex: 1 !important;
        }
        .explorer-table th:nth-child(3), 
        .explorer-table td:nth-child(3),
        .explorer-table th:nth-child(4), 
        .explorer-table td:nth-child(4) {
            display: none !important; /* Hide Author and Date on small mobile screens to prevent compression */
        }
        .row-actions-group {
            gap: 4px !important;
        }
        .btn-row-action {
            width: 32px !important;
            height: 32px !important;
        }
        #explorerPostDetailView {
            padding: 8px 0px !important;
            margin: 0 !important;
            border: none !important;
            box-shadow: none !important;
            background: transparent !important;
        }
        .post-content-title {
            font-size: 1.8rem !important;
        }
        .font-controls {
            margin-top: 10px !important;
        }
        /* Borderless container elements for maximum screen width */
        .admin-card {
            border: none !important;
            box-shadow: none !important;
            padding: 0px !important;
            background: transparent !important;
            margin: 0 !important;
        }
        .explorer-sidebar {
            border: none !important;
            box-shadow: none !important;
            padding: 0 !important;
            background: transparent !important;
            margin-bottom: 20px !important;
        }
        .explorer-breadcrumbs {
            border: none !important;
            padding: 8px 0 !important;
            margin-bottom: 12px !important;
            background: transparent !important;
        }
        .files-section {
            border: none !important;
            padding: 10px 0 !important;
            margin: 0 !important;
        }
        .data-table-container, .explorer-table {
            border: none !important;
            padding: 0 !important;
            margin: 0 !important;
        }
        .explorer-table td, .explorer-table th {
            padding: 8px 0px !important;
        }
        /* Mobile inline actions logic */
        .mobile-row-actions {
            display: flex !important;
        }
        .desktop-actions-cell, .explorer-table th:last-child {
            display: none !important;
        }
        /* Mobile font size enlargement */
        .folder-tree-node a, .folder-tree-node.post-node a, .post-title-link span {
            font-size: 15px !important;
        }
        .sidebar-title {
            font-size: 15px !important;
        }
        .files-header-title {
            font-size: 18px !important;
        }
    }

    /* Drag-and-drop sortable styles */
    .sortable-ghost {
        opacity: 0.35;
        background: #dbeafe !important;
        border-radius: 8px;
    }
    .sortable-chosen {
        background: #eff6ff !important;
        border-radius: 8px;
        box-shadow: 0 2px 8px rgba(37,99,235,0.15);
    }
    .folder-drag-handle {
        display: none !important;
    }
    .drag-active .folder-drag-handle {
        display: inline-block !important;
    }
    .folder-drag-handle:hover {
        color: #94a3b8 !important;
    }
    .folder-drag-handle:active {
        cursor: grabbing !important;
    }
    
    /* Toggle post visibility in sidebar tree */
    .hide-posts-in-tree .post-tree-item,
    #sidebar-tree-card.hide-posts-in-tree .post-tree-item,
    #sidebar-posts-subcontent.hide-posts-in-tree .post-tree-item,
    .sidebar.hide-posts-in-tree .post-tree-item {
        display: none !important;
    }
    .hide-posts-in-tree .folder-tree-item:not(:has(.folder-tree-list .folder-tree-item)) > .folder-tree-node > .folder-tree-toggle,
    #sidebar-tree-card.hide-posts-in-tree .folder-tree-item:not(:has(.folder-tree-list .folder-tree-item)) > .folder-tree-node > .folder-tree-toggle,
    #sidebar-posts-subcontent.hide-posts-in-tree .folder-tree-item:not(:has(.folder-tree-list .folder-tree-item)) > .folder-tree-node > .folder-tree-toggle,
    .sidebar.hide-posts-in-tree .folder-tree-item:not(:has(.folder-tree-list .folder-tree-item)) > .folder-tree-node > .folder-tree-toggle {
        visibility: hidden !important;
        pointer-events: none !important;
    }
</style>

<?php
// PHP Recursive function to render directory tree (folders only, no posts — for performance)
if (!function_exists('renderCategoryTree')) {
    function renderCategoryTree($categories, $allPosts, $parentId = null, $currentCategoryId = null, $ancestorIds = [], $catsWithPosts = []) {
        $branch = [];
        foreach ($categories as $cat) {
            $catParent = $cat['parent_id'] ? (int)$cat['parent_id'] : null;
            $filterParent = $parentId ? (int)$parentId : null;
            if ($catParent === $filterParent) {
                $branch[] = $cat;
            }
        }
        
        if (empty($branch)) return '';
        
        $html = '';
        foreach ($branch as $cat) {
            $isActive = ($currentCategoryId !== null && (int)$cat['id'] === (int)$currentCategoryId) ? 'active' : '';
            
            // Check if this category has child folders
            $hasChildFolders = false;
            foreach ($categories as $child) {
                if ($child['parent_id'] && (int)$child['parent_id'] === (int)$cat['id']) {
                    $hasChildFolders = true;
                    break;
                }
            }
            
            $isExpanded = in_array((int)$cat['id'], $ancestorIds) || ($currentCategoryId !== null && (int)$cat['id'] === (int)$currentCategoryId);
            
            $catPosts = [];
            if ($isExpanded && $currentCategoryId !== null && (int)$cat['id'] === (int)$currentCategoryId && !empty($allPosts)) {
                foreach ($allPosts as $post) {
                    $postCatId = $post['category_id'] ? (int)$post['category_id'] : null;
                    if ($postCatId === (int)$cat['id']) {
                        $catPosts[] = $post;
                    }
                }
            }
            
            $hasPosts = !empty($catsWithPosts) && in_array((int)$cat['id'], $catsWithPosts);
            $hasChildrenInTree = ($hasChildFolders || $hasPosts);
            
            $html .= '<li class="folder-tree-item" data-cat-id="' . (int)$cat['id'] . '">';
            $html .= '<div class="folder-tree-node ' . $isActive . '">';
            $html .= '<span class="folder-drag-handle" title="Drag to reorder" style="cursor: grab; color: #cbd5e1; padding: 0 4px; flex-shrink: 0; font-size: 12px;">&#9776;</span>';
            
            if ($hasChildrenInTree) {
                $chevronClass = $isExpanded ? 'fa-chevron-down' : 'fa-chevron-right';
                $html .= '<span class="folder-tree-toggle" onclick="toggleTreeBranch(event, this)">';
                $html .= '<i class="fas ' . $chevronClass . '"></i>';
                $html .= '</span>';
            } else {
                $html .= '<span class="folder-tree-spacer"></span>';
            }
            
            $html .= '<a href="' . URLROOT . '/admin/posts?category_id=' . $cat['id'] . '" title="' . htmlspecialchars($cat['name']) . '" style="display: flex; align-items: center; gap: 8px; width: 100%; text-decoration: none; color: inherit;">';
            $html .= '<i class="fas fa-folder" style="color: #f59e0b; flex-shrink: 0; margin-right: 0;"></i>';
            $html .= '<span>' . htmlspecialchars($cat['name']) . '</span>';
            $html .= '</a>';
            
            $html .= '</div>';
            
            if ($hasChildrenInTree) {
                $subCollapsed = !$isExpanded;
                $subClassSuffix = $subCollapsed ? ' collapsed' : '';
                $dataLoadedAttr = $isExpanded ? ' data-loaded="true"' : '';
                $html .= '<ul class="folder-tree-list' . $subClassSuffix . '"' . $dataLoadedAttr . ' data-parent-id="' . $cat['id'] . '">';
                if ($hasChildFolders) {
                    $html .= renderCategoryTree($categories, $allPosts, $cat['id'], $currentCategoryId, $ancestorIds, $catsWithPosts);
                }
                foreach ($catPosts as $post) {
                    $html .= '<li class="post-tree-item" style="margin: 2px 0; list-style: none;">';
                    $html .= '<div class="folder-tree-node post-node" data-post-id="' . $post['id'] . '" style="padding: 4px 8px 4px 20px;">';
                    $html .= '<span class="folder-tree-spacer"></span>';
                    $html .= '<a href="#" onclick="openQuickView(event, ' . $post['id'] . ')" style="display: flex; align-items: center; gap: 8px; width: 100%; text-decoration: none; color: #4b5563; font-size: 13px;">';
                    $html .= '<i class="far fa-file-alt" style="color: #64748b; flex-shrink: 0; font-size: 12px;"></i>';
                    $html .= '<span style="white-space: nowrap; overflow: hidden; text-overflow: ellipsis;" title="' . htmlspecialchars($post['title']) . '">' . htmlspecialchars($post['title']) . '</span>';
                    if ($post['status'] === 'draft') {
                        $html .= '<span class="post-badge post-badge-draft" style="font-size: 9px; padding: 1px 4px; margin-left: 4px; background: #fee2e2; color: #991b1b; border: 1px solid #fca5a5; border-radius: 4px;">Draft</span>';
                    }
                    $html .= '</a>';
                    $html .= '</div>';
                    $html .= '</li>';
                }
                $html .= '</ul>';
            }
            
            $html .= '</li>';
        }
        return $html;
    }
}

// Convert breadcrumbs to ancestor IDs
$ancestorIds = [];
if (!empty($data['breadcrumbs'])) {
    $ancestorIds = array_map(function($b) {
        return (int)$b['id'];
    }, $data['breadcrumbs']);
}
?>

<div class="explorer-body">
    <!-- Explorer Layout: Sidebar + Content -->
    <div class="explorer-layout">
        <!-- Sidebar Tree View -->
        <div class="explorer-sidebar">
            <div class="sidebar-card" id="sidebar-tree-card">
                <h3 class="sidebar-title" style="display: flex; flex-direction: column; align-items: flex-start; gap: 8px; border-bottom: 1px solid #e2e8f0; padding-bottom: 10px; margin-bottom: 12px;">
                    <div style="display: flex; gap: 4px; align-items: center; justify-content: flex-start; width: 100%;">
                        <?php if ($data['categoryId'] !== null): ?>
                            <?php 
                                $showMode = $data['showMode'] ?? 'all'; 
                                $nextMode = ($showMode === 'primary') ? 'all' : 'primary';
                                $buttonText = ($showMode === 'primary') ? 'Primary' : 'All';
                                $buttonIcon = ($showMode === 'primary') ? 'fa-filter' : 'fa-list-ul';
                            ?>
                            <a href="?category_id=<?= $data['categoryId'] ?>&show_mode=<?= $nextMode ?>" class="btn-explorer btn-explorer-secondary btn-show-mode-toggle" style="padding: 2px 6px; font-size: 11px; height: auto; font-weight: 500; border-radius: 6px; text-decoration: none; display: inline-flex; align-items: center; justify-content: center; gap: 4px; width: 72px; box-sizing: border-box;" title="Switch post filter mode" data-next-mode="<?= $nextMode ?>">
                                <i class="fas <?= $buttonIcon ?>"></i> <?= $buttonText ?>
                            </a>
                        <?php endif; ?>
                        <button type="button" id="btn-toggle-posts" class="btn-explorer btn-explorer-secondary" style="padding: 2px 8px; font-size: 11px; height: auto; font-weight: 500; border-radius: 6px;" title="Show/Hide Posts">
                            <i class="fas fa-eye"></i> Posts
                        </button>
                        <button type="button" id="btn-adjust-folders" class="btn-explorer btn-explorer-secondary" style="padding: 2px 8px; font-size: 11px; height: auto; font-weight: 500; border-radius: 6px;">
                            <i class="fas fa-arrows-alt"></i> Adjust
                        </button>
                    </div>
                    <span style="display: flex; align-items: center; gap: 8px; font-size: 12px; font-weight: 800; text-transform: uppercase; color: #475569; letter-spacing: 0.05em;">
                        <i class="fas fa-sitemap"></i> Folder Hierarchy
                    </span>
                </h3>
                
                <ul class="folder-tree-list">
                    <li class="folder-tree-item">
                        <div class="folder-tree-node <?= $data['categoryId'] === null ? 'active' : '' ?>">
                            <span class="folder-tree-spacer"></span>
                            <a href="<?= URLROOT ?>/admin/posts" style="display: flex; align-items: center; gap: 8px; width: 100%; text-decoration: none; color: inherit;">
                                <i class="fas fa-home" style="color: #64748b; flex-shrink: 0; margin-right: 0;"></i>
                                <span>Root Folder</span>
                            </a>
                        </div>
                        <ul class="folder-tree-list" id="sortable-root-tree"
                            data-parent-id="">  
                            <?= renderCategoryTree($data['allCategories'], $data['allPosts'] ?? [], null, $data['categoryId'], $ancestorIds, $data['catsWithPosts'] ?? []) ?>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>

        <!-- Main Explorer view -->
        <div class="explorer-main">
            <!-- Header -->
            <div class="explorer-header">
                <div class="explorer-title-section">
                    <h1 style="display: flex; align-items: center; gap: 12px; flex-wrap: wrap;">
                        <span><?= $data['currentCategory'] ? htmlspecialchars($data['currentCategory']['name']) : 'Posts Manager' ?></span>
                        <?php if ($data['categoryId'] !== null): ?>
                            <button class="btn-explorer btn-explorer-secondary" style="padding: 4px 10px; font-size: 12px;" onclick="openRenameModal(event, <?= $data['categoryId'] ?>, '<?= htmlspecialchars($data['currentCategory']['name'], ENT_QUOTES) ?>')">
                                <i class="fas fa-edit"></i> Rename
                            </button>
                            <button type="button" class="btn-explorer btn-explorer-secondary" style="padding: 4px 10px; font-size: 12px;" onclick="openMoveModal(event, <?= $data['categoryId'] ?>, '<?= htmlspecialchars($data['currentCategory']['name'], ENT_QUOTES) ?>')">
                                <i class="fas fa-arrows-alt"></i> Move
                            </button>
                            <button type="button" class="btn-explorer btn-explorer-secondary" style="padding: 4px 10px; font-size: 12px; border-color: #fca5a5; color: #dc2626; text-decoration: none; cursor: pointer; background: transparent;" onclick="deleteFolder(<?= $data['categoryId'] ?>, '<?= $data['currentCategory']['parent_id'] ?? '' ?>')">
                                <i class="fas fa-trash-alt"></i> Delete
                            </button>
                            <button type="button" class="btn-explorer btn-explorer-secondary" style="padding: 4px 10px; font-size: 12px;" onclick="openSelectPostsModal(<?= $data['categoryId'] ?>)">
                                <i class="fas fa-tasks"></i> Select Posts
                            </button>
                        <?php endif; ?>
                    </h1>
                </div>
                <div class="explorer-actions" style="display: flex; align-items: center; gap: 12px; flex-wrap: wrap;">
                    <!-- Compact Search Bar with Hybrid Vector + RRF Search -->
                    <div style="display: flex; align-items: center; gap: 6px; flex-wrap: wrap;">
                        <div style="position: relative; width: 270px; margin-bottom: 0;" id="admin-search-wrapper">
                            <i class="fas fa-search" id="postSearchIcon" style="position: absolute; left: 12px; top: 50%; transform: translateY(-50%); color: #94a3b8; font-size: 13px; pointer-events: none; transition: 0.2s;"></i>
                            <input type="text" id="postSearchInput" placeholder="টপিক বা প্রশ্ন লিখে খুঁজুন (হাইব্রিড ভেক্টর)..." oninput="filterPostsTable(this.value)" autocomplete="off"
                                style="width: 100%; padding: 6px 30px 6px 32px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13px; color: #0f172a; background: #fff; outline: none; box-sizing: border-box; transition: all 0.2s; height: 34px;"
                                onfocus="this.style.borderColor='#2563eb'; this.style.boxShadow='0 0 0 3px rgba(37,99,235,0.12)'"
                                onblur="this.style.borderColor='#cbd5e1'; this.style.boxShadow='none'">
                            <button type="button" id="postSearchClearBtn" onclick="clearAdminPostSearch()" style="display: none; position: absolute; right: 8px; top: 50%; transform: translateY(-50%); background: none; border: none; color: #94a3b8; font-size: 16px; cursor: pointer; padding: 2px 6px; line-height: 1; border-radius: 50%;" title="Clear search">&times;</button>
                        </div>
                        <button type="button" id="hybridSearchToggle" onclick="toggleHybridVectorMode()"
                            title="হাইব্রিড + ভেক্টর সিম্যান্টিক সার্চ চালু/বন্ধ করুন"
                            style="height: 34px; padding: 0 10px; border-radius: 8px; border: 1.5px solid #059669; background: #ecfdf5; color: #047857; font-size: 12px; font-weight: 700; cursor: pointer; display: inline-flex; align-items: center; gap: 5px; transition: all 0.2s;">
                            <i class="fas fa-brain"></i> <span>হাইব্রিড ভেক্টর</span>
                        </button>
                        <button type="button" id="rebuildVectorBtn" onclick="rebuildVectorIndex()"
                            title="সব আর্টিকেলের ভেক্টর ইনডেক্স রিফ্রেশ করুন"
                            style="height: 34px; padding: 0 9px; border-radius: 8px; border: 1px solid #cbd5e1; background: #ffffff; color: #475569; font-size: 12px; font-weight: 600; cursor: pointer; display: inline-flex; align-items: center; gap: 4px; transition: all 0.2s;">
                            <i class="fas fa-bolt" style="color: #f59e0b;"></i>
                        </button>
                    </div>

                    <button class="btn-explorer btn-explorer-secondary" style="height: 34px; padding: 6px 12px; font-size: 13px;" onclick="openImportDocModal()">
                        <i class="fas fa-file-import"></i> Import DOC
                    </button>
                    <button class="btn-explorer btn-explorer-secondary" style="height: 34px; padding: 6px 12px; font-size: 13px;" onclick="openNewFolderModal()">
                        <i class="fas fa-folder-plus"></i> New Folder
                    </button>
                    <button type="button" class="btn-explorer btn-explorer-secondary" style="height: 34px; padding: 6px 12px; font-size: 13px; display: inline-flex; align-items: center; gap: 6px;" onclick="openFolderOrganizeModal()" title="ড্র্যাগ অ্যান্ড ড্রপ করে ফোল্ডার ও সাব-ফোল্ডার সাজান">
                        <i class="fas fa-sitemap" style="color: #6366f1;"></i> <span>Organize Folders</span>
                    </button>
                    <a href="<?= URLROOT ?>/admin/add_post?category_id=<?= $data['categoryId'] ?>" class="btn-explorer btn-explorer-primary" style="height: 34px; padding: 6px 12px; font-size: 13px; display: inline-flex; align-items: center;">
                        <i class="fas fa-plus"></i> Add Post
                    </a>
                </div>
            </div>

            <div id="explorerListView">
                <!-- Breadcrumbs -->
                <ul class="explorer-breadcrumbs">
                <li>
                    <a href="<?= URLROOT ?>/admin/posts">
                        <i class="fas fa-home"></i> Root
                    </a>
                </li>
                <?php foreach ($data['breadcrumbs'] as $index => $crumb): ?>
                    <li>
                        <span class="separator"><i class="fas fa-chevron-right" style="font-size: 10px;"></i></span>
                        <a href="<?= URLROOT ?>/admin/posts?category_id=<?= $crumb['id'] ?>">
                            <i class="fas fa-folder-open" style="color: #f59e0b;"></i> <?= htmlspecialchars($crumb['name']) ?>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>


            <?php if (!empty($data['subFolders'])): ?>
                <!-- Subfolders Multi-View Section (Collapsible) -->
                <div class="subfolders-section collapsed" id="subfoldersSection">
                    <div class="subfolders-header" onclick="toggleSubfolders()">
                        <div class="subfolders-title-group">
                            <h2>
                                <i class="fas fa-folder-open" style="color: #f59e0b;"></i> সাব-ফোল্ডারসমূহ
                            </h2>
                            <span class="subfolder-count-badge" id="subfolderCountBadge"><?= count($data['subFolders']) ?>টি ফোল্ডার</span>
                        </div>
                        <button type="button" class="btn-toggle-subfolders" id="btnToggleSubfolders" title="ফোল্ডার তালিকা প্রদর্শন বা গোপন করুন">
                            <i class="fas fa-chevron-down" id="subfolderToggleIcon"></i>
                            <span id="subfolderToggleText">ফোল্ডারগুলো দেখুন</span>
                        </button>
                    </div>

                    <div class="subfolders-body" id="subfoldersBody">
                        <div class="subfolder-toolbar" style="margin-bottom: 14px; margin-top: 4px;">
                            <!-- Instant Filter Input -->
                            <div class="subfolder-filter-box">
                                <i class="fas fa-search filter-icon"></i>
                                <input type="text" id="subfolderSearchInput" placeholder="ফোল্ডার খুঁজুন..." oninput="filterSubfolders(this.value)" onclick="event.stopPropagation()">
                                <button type="button" class="clear-filter-btn" id="clearSubfolderFilter" onclick="event.stopPropagation(); clearSubfolderSearch()" style="display: none;" title="মুছে ফেলুন">
                                    <i class="fas fa-times"></i>
                                </button>
                            </div>
                            <!-- View Mode Toggle Buttons -->
                            <div class="view-mode-button-group" onclick="event.stopPropagation()">
                                <button type="button" class="btn-view-mode active" data-mode="grid" onclick="setSubfolderViewMode('grid')" title="গ্রিড ভিউ (Grid View)">
                                    <i class="fas fa-th-large"></i> <span>গ্রিড</span>
                                </button>
                                <button type="button" class="btn-view-mode" data-mode="list" onclick="setSubfolderViewMode('list')" title="তালিকা ভিউ (List View)">
                                    <i class="fas fa-list-ul"></i> <span>লিস্ট</span>
                                </button>
                                <button type="button" class="btn-view-mode" data-mode="compact" onclick="setSubfolderViewMode('compact')" title="কমপ্যাক্ট বাটন/ট্যাগ ভিউ (Compact Chips)">
                                    <i class="fas fa-tags"></i> <span>কমপ্যাক্ট</span>
                                </button>
                            </div>
                        </div>

                        <div class="folder-grid view-grid" id="subfoldersContainer">
                            <?php foreach ($data['subFolders'] as $folder): ?>
                                <div class="folder-card" data-href="<?= URLROOT ?>/admin/posts?category_id=<?= $folder['id'] ?>" data-folder-name="<?= htmlspecialchars(mb_strtolower($folder['name'], 'UTF-8')) ?>">
                                    <div class="folder-card-main">
                                        <i class="fas fa-folder folder-icon"></i>
                                        <div class="folder-info">
                                            <h3 class="folder-name" title="<?= htmlspecialchars($folder['name']) ?>"><?= htmlspecialchars($folder['name']) ?></h3>
                                            <div class="folder-meta">
                                                <span class="folder-meta-badge" title="এই ফোল্ডারে মোট নিবন্ধ সংখ্যা">
                                                    <i class="fas fa-file-alt"></i> <?= (int)($folder['post_count'] ?? 0) ?>টি নিবন্ধ
                                                </span>
                                                <?php if (!empty($folder['sub_count'])): ?>
                                                    <span class="folder-meta-badge sub" title="এই ফোল্ডারের অন্তর্গত সাব-ফোল্ডার">
                                                        <i class="fas fa-folder-tree"></i> <?= (int)$folder['sub_count'] ?>টি সাব-ফোল্ডার
                                                    </span>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="folder-action-open" title="প্রবেশ করুন">
                                        <i class="fas fa-arrow-right"></i>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                        <div id="noSubfoldersMatch" style="display: none; padding: 24px; text-align: center; color: #64748b; font-size: 13px;">
                            <i class="fas fa-folder-open" style="font-size: 24px; color: #cbd5e1; margin-bottom: 6px; display: block;"></i>
                            কোনো মিল পাওয়া যায়নি।
                        </div>
                    </div>
                </div>
            <?php endif; ?>

            <!-- Posts/Files Section -->
            <?php
                $curFilters = $data['filters'] ?? ['status' => 'all', 'image' => 'all', 'seo' => 'all', 'sort' => 'newest'];
                $fStatus = $curFilters['status'] ?? 'all';
                $fImage  = $curFilters['image'] ?? 'all';
                $fSeo    = $curFilters['seo'] ?? 'all';
                $fSort   = $curFilters['sort'] ?? 'newest';
                $hasActiveFilters = ($fStatus !== 'all' || $fImage !== 'all' || $fSeo !== 'all' || $fSort !== 'newest');
            ?>
            <div class="files-section">
                <div class="files-header">
                    <h2 class="files-header-title">
                        Articles inside this Folder
                        <span style="font-size: 12px; font-weight: 600; color: #475569; background: #f1f5f9; padding: 2px 8px; border-radius: 999px; margin-left: 6px;"><?= (int)($data['totalCount'] ?? count($data['posts'])) ?></span>
                    </h2>
                    <div class="files-header-controls">
                        <div class="article-filter-bar">
                            <select class="article-filter-select <?= $fStatus !== 'all' ? 'is-active' : '' ?>" id="filterStatus" onchange="applyArticleFilters()" title="স্ট্যাটাস অনুযায়ী ফিল্টার করুন">
                                <option value="all" <?= $fStatus === 'all' ? 'selected' : '' ?>>সব স্ট্যাটাস (All)</option>
                                <option value="published" <?= $fStatus === 'published' ? 'selected' : '' ?>>Published (পাবলিশড)</option>
                                <option value="draft" <?= $fStatus === 'draft' ? 'selected' : '' ?>>Unpublished / Draft (আনপাবলিশড)</option>
                            </select>

                            <select class="article-filter-select <?= $fImage !== 'all' ? 'is-active' : '' ?>" id="filterImage" onchange="applyArticleFilters()" title="ফিচার্ড ছবি অনুযায়ী ফিল্টার করুন">
                                <option value="all" <?= $fImage === 'all' ? 'selected' : '' ?>>সব ছবি (Images)</option>
                                <option value="with_image" <?= $fImage === 'with_image' ? 'selected' : '' ?>>ছবি আছে (Has Image)</option>
                                <option value="no_image" <?= $fImage === 'no_image' ? 'selected' : '' ?>>ছবি নেই (No Image)</option>
                            </select>

                            <select class="article-filter-select <?= $fSeo !== 'all' ? 'is-active' : '' ?>" id="filterSeo" onchange="applyArticleFilters()" title="SEO ও Schema অনুযায়ী ফিল্টার করুন">
                                <option value="all" <?= $fSeo === 'all' ? 'selected' : '' ?>>সব SEO / Schema</option>
                                <option value="missing_seo" <?= $fSeo === 'missing_seo' ? 'selected' : '' ?>>SEO অসম্পূর্ণ (Missing SEO)</option>
                                <option value="has_schema" <?= $fSeo === 'has_schema' ? 'selected' : '' ?>>Schema আছে (Has Schema)</option>
                                <option value="no_schema" <?= $fSeo === 'no_schema' ? 'selected' : '' ?>>Schema নেই (No Schema)</option>
                            </select>

                            <select class="article-filter-select <?= $fSort !== 'newest' ? 'is-active' : '' ?>" id="filterSort" onchange="applyArticleFilters()" title="সাজানোর ধরন নির্বাচন করুন">
                                <option value="newest" <?= $fSort === 'newest' ? 'selected' : '' ?>>নতুন আগে (Newest)</option>
                                <option value="oldest" <?= $fSort === 'oldest' ? 'selected' : '' ?>>পুরোনো আগে (Oldest)</option>
                                <option value="most_viewed" <?= $fSort === 'most_viewed' ? 'selected' : '' ?>>সর্বোচ্চ ভিউ (Most Viewed)</option>
                                <option value="least_viewed" <?= $fSort === 'least_viewed' ? 'selected' : '' ?>>সর্বনিম্ন ভিউ (Least Viewed)</option>
                                <option value="title_asc" <?= $fSort === 'title_asc' ? 'selected' : '' ?>>শিরোনাম (A–Z / ক–হ)</option>
                            </select>

                            <?php if ($hasActiveFilters): ?>
                                <button type="button" class="btn-filter-reset" onclick="resetArticleFilters()" title="সব ফিল্টার রিসেট করুন">
                                    <i class="fas fa-times"></i> রিসেট
                                </button>
                            <?php endif; ?>
                        </div>

                        <div class="bulk-action-bar">
                            <select class="explorer-select" id="bulkActionSelect">
                                <option value="-1">Bulk Actions</option>
                                <option value="publish">Mark as Published (পাবলিশ)</option>
                                <option value="unpublish">Mark as Unpublished (আনপাবলিশ - লিঙ্ক অনলি)</option>
                                <option value="delete">Move to Trash</option>
                            </select>
                            <button class="btn-explorer btn-explorer-secondary" onclick="applyBulkAction()" style="padding: 6px 12px;">Apply</button>
                        </div>
                    </div>
                </div>

                <?php if (empty($data['posts'])): ?>
                    <div class="empty-state" style="border: none; border-radius: 0;">
                        <i class="fas fa-file-alt empty-state-icon"></i>
                        <p style="margin: 0;">No articles in this folder. Click "Add Post" to create one.</p>
                    </div>
                <?php else: ?>
                    <table class="explorer-table">
                        <thead>
                            <tr>
                                <th style="width: 40px; text-align: center;"><input type="checkbox" onclick="toggleSelectAll(this)"></th>
                                <th>Title</th>
                                <th style="width: 100px; text-align: center;">Category</th>
                                <th>Date</th>
                                <th style="width: 175px; text-align: right;">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($data['posts'] as $post): 
                                $isDraft = (isset($post['status']) && strtolower($post['status']) === 'draft');
                            ?>
                                <tr data-post-id="<?= $post['id'] ?>">
                                    <td style="text-align: center;">
                                        <input type="checkbox" value="<?= $post['id'] ?>" class="post-checkbox">
                                    </td>
                                    <td>
                                        <a href="#" onclick="openQuickView(event, <?= $post['id'] ?>)" class="post-title-link">
                                            <i class="far fa-file-alt" style="color: #64748b;"></i>
                                            <span><?= htmlspecialchars($post['title']) ?></span>
                                        </a>
                                        <?php if ($isDraft): ?>
                                            <span class="post-badge post-badge-draft" id="post-badge-<?= $post['id'] ?>">Draft</span>
                                        <?php else: ?>
                                            <span class="post-badge post-badge-published" id="post-badge-<?= $post['id'] ?>">Published</span>
                                        <?php endif; ?>
                                        <?php $hasFeaturedImg = !empty($post['featured_image']) && trim($post['featured_image']) !== ''; ?>
                                        <?php if ($hasFeaturedImg): ?>
                                            <span class="post-badge" style="background: #ecfdf5; color: #047857; border: 1px solid #a7f3d0; margin-left: 6px; font-size: 11px; padding: 2px 7px; border-radius: 4px; display: inline-flex; align-items: center; gap: 4px; font-weight: 600;" title="ফিচার্ড ছবি সংযুক্ত রয়েছে">
                                                <i class="fas fa-image" style="color: #10b981;"></i> ছবি আছে
                                            </span>
                                        <?php else: ?>
                                            <span class="post-badge" style="background: #fff1f2; color: #e11d48; border: 1px solid #fecdd3; margin-left: 6px; font-size: 11px; padding: 2px 7px; border-radius: 4px; display: inline-flex; align-items: center; gap: 4px; font-weight: 600;" title="এই পোস্টে কোনো ফিচার্ড ছবি নেই">
                                                <i class="fas fa-image" style="opacity: 0.4;"></i> ছবি নেই
                                            </span>
                                        <?php endif; ?>
                                        <!-- Mobile Inline Actions under Title -->
                                        <div class="mobile-row-actions" style="display: none; margin-top: 8px; gap: 12px; align-items: center;">
                                             <button type="button" 
                                                     class="btn-row-action btn-row-action-status <?= $isDraft ? 'is-draft' : 'is-published' ?>" 
                                                     id="mobile-status-toggle-<?= $post['id'] ?>"
                                                     onclick="togglePostStatus(<?= $post['id'] ?>, event)"
                                                     title="<?= $isDraft ? 'বর্তমানে আনপাবলিশড। ক্লিক করে পাবলিশ করুন।' : 'বর্তমানে পাবলিশড। ক্লিক করে আনপাবলিশ করুন।' ?>">
                                                 <span class="status-toggle-track">
                                                     <span class="status-toggle-thumb"></span>
                                                 </span>
                                             </button>
                                             <button type="button" onclick="copyPostLink('<?= URLROOT ?>/p/<?= $post['id'] ?>', this)" style="color: #6366f1; font-size: 13px; text-decoration: none; display: flex; align-items: center; gap: 4px; background: none; border: none; padding: 0; cursor: pointer;">
                                                 <i class="far fa-copy"></i> Copy Link
                                             </button>
                                             <button type="button" onclick="openQuickView(event, <?= $post['id'] ?>)" style="color: #2563eb; font-size: 13px; text-decoration: none; display: flex; align-items: center; gap: 4px; background: none; border: none; padding: 0; cursor: pointer;">
                                                 <i class="far fa-eye"></i> View
                                             </button>
                                             <a href="<?= URLROOT ?>/admin/edit_post/<?= $post['id'] ?>?page=<?= $data['currentPageNum'] ?? 1 ?>&category_id=<?= $data['categoryId'] ?? '' ?>" style="color: #059669; font-size: 13px; text-decoration: none; display: flex; align-items: center; gap: 4px;">
                                                 <i class="far fa-edit"></i> Edit
                                             </a>
                                             <button type="button" onclick="deletePost(<?= $post['id'] ?>)" style="color: #dc2626; font-size: 13px; text-decoration: none; display: flex; align-items: center; gap: 4px; background: none; border: none; padding: 0; cursor: pointer;">
                                                 <i class="far fa-trash-alt"></i> Delete
                                             </button>
                                        </div>
                                    </td>
                                    <td style="text-align: center; vertical-align: middle; position: relative;" id="post-cat-cell-<?= $post['id'] ?>" data-post-id="<?= $post['id'] ?>">
                                        <?php 
                                        $otherCats = [];
                                        if (!empty($post['secondary_categories'])) {
                                             $subCats = explode(', ', $post['secondary_categories']);
                                             foreach ($subCats as $subCat) {
                                                 if ($subCat !== $post['main_category']) {
                                                     $otherCats[] = $subCat;
                                                 }
                                             }
                                        }
                                        $hasCategory = !empty($post['main_category']) || !empty($otherCats);
                                        ?>
                                        
                                        <div class="cat-drop-wrapper">
                                            <button type="button" class="cat-trigger-icon <?= $hasCategory ? '' : 'is-empty' ?>" 
                                                    title="ক্লিক করে ক্যাটাগরি যোগ/মুছুন (Manage Categories)"
                                                    onclick="openManagePostCategoriesModal(<?= $post['id'] ?>, <?= htmlspecialchars(json_encode($post['title']), ENT_QUOTES, 'UTF-8') ?>)"
                                                    style="display: inline-flex; align-items: center; justify-content: center; width: 34px; height: 34px; border-radius: 8px; background: <?= $hasCategory ? '#eff6ff' : '#f8fafc' ?>; color: <?= $hasCategory ? '#2563eb' : '#94a3b8' ?>; cursor: pointer; transition: all 0.2s; border: 1px <?= $hasCategory ? 'solid #dbeafe' : 'dashed #cbd5e1' ?>;"
                                                    onmouseover="this.style.background='#2563eb'; this.style.color='#ffffff'; this.style.borderColor='#2563eb';" 
                                                    onmouseout="this.style.background='<?= $hasCategory ? '#eff6ff' : '#f8fafc' ?>'; this.style.color='<?= $hasCategory ? '#2563eb' : '#94a3b8' ?>'; this.style.borderColor='<?= $hasCategory ? '#dbeafe' : '#cbd5e1' ?>';">
                                                <i class="fas <?= $hasCategory ? 'fa-tags' : 'fa-plus' ?>" style="font-size: 13px;"></i>
                                            </button>
                                            <div class="cat-drop-menu" style="min-width: 200px; text-align: left; left: 50%; transform: translateX(-50%);">
                                                <div class="cat-drop-list">
                                                    <?php if (!empty($post['main_category'])): ?>
                                                        <div style="font-weight: 700; color: #1e293b; display: flex; align-items: center; gap: 6px; margin-bottom: 8px; border-bottom: 1px solid #f1f5f9; padding-bottom: 6px; font-size: 12px; white-space: nowrap;">
                                                            <i class="fas fa-folder" style="color: #ea580c; font-size: 11px;"></i> 
                                                            <span class="main-cat-text"><?= htmlspecialchars($post['main_category']) ?></span>
                                                            <span style="font-size: 9px; font-weight: 800; background: #fff7ed; color: #c2410c; padding: 1px 4px; border-radius: 4px; border: 1px solid #ffedd5; margin-left: auto;">MAIN</span>
                                                        </div>
                                                    <?php endif; ?>
                                                    
                                                    <?php if (!empty($otherCats)): ?>
                                                        <div class="other-cats-list">
                                                            <?php foreach ($otherCats as $subCat): ?>
                                                                <div class="cat-drop-item" style="font-size: 11px; margin-bottom: 4px; padding: 4px 8px; background: #f8fafc; border-radius: 6px; border: 1px solid #e2e8f0; color: #475569; font-weight: 600; white-space: nowrap;">
                                                                    <i class="far fa-folder" style="color: #94a3b8; margin-right: 4px;"></i>
                                                                    <?= htmlspecialchars($subCat) ?>
                                                                </div>
                                                            <?php endforeach; ?>
                                                        </div>
                                                    <?php endif; ?>

                                                    <?php if (!$hasCategory): ?>
                                                        <div style="color: #94a3b8; font-size: 12px; padding: 4px 0; font-style: italic;">কোনো ক্যাটাগরি যুক্ত নেই</div>
                                                    <?php endif; ?>
                                                </div>
                                                <div style="margin-top: 8px; padding-top: 6px; border-top: 1px solid #f1f5f9; text-align: center;">
                                                    <button type="button" onclick="openManagePostCategoriesModal(<?= $post['id'] ?>, <?= htmlspecialchars(json_encode($post['title']), ENT_QUOTES, 'UTF-8') ?>)" style="background: #2563eb; color: #ffffff; border: none; border-radius: 6px; padding: 5px 10px; font-size: 11px; font-weight: 600; cursor: pointer; display: inline-flex; align-items: center; gap: 5px; width: 100%; justify-content: center;">
                                                        <i class="fas fa-edit"></i> ক্যাটাগরি পরিবর্তন করুন
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                    <td style="color: #64748b; font-size: 13px;">
                                        <?= date('Y/m/d', strtotime($post['created_at'])) ?>
                                    </td>
                                    <td class="desktop-actions-cell">
                                        <div class="row-actions-group" style="justify-content: flex-end; align-items: center; gap: 6px;">
                                             <button type="button" 
                                                     class="btn-row-action btn-row-action-status <?= $isDraft ? 'is-draft' : 'is-published' ?>" 
                                                     id="status-toggle-<?= $post['id'] ?>"
                                                     onclick="togglePostStatus(<?= $post['id'] ?>, event)"
                                                     title="<?= $isDraft ? 'বর্তমানে আনপাবলিশড (শুধুমাত্র লিঙ্ক দিয়ে দেখা যাবে)। ক্লিক করে সবার জন্য পাবলিশ করুন।' : 'বর্তমানে পাবলিশড। ক্লিক করে আনপাবলিশ করুন (শুধুমাত্র লিঙ্ক দিয়ে দেখা যাবে)।' ?>">
                                                 <span class="status-toggle-track">
                                                     <span class="status-toggle-thumb"></span>
                                                 </span>
                                             </button>
                                             <button type="button" class="btn-row-action" title="Copy Direct Link (সরাসরি লিঙ্ক কপি করুন)" onclick="copyPostLink('<?= URLROOT ?>/p/<?= $post['id'] ?>', this)">
                                                 <i class="far fa-copy"></i>
                                             </button>
                                             <button type="button" class="btn-row-action" title="Quick View (ইন-প্যানেল ভিউ দেখুন)" onclick="openQuickView(event, <?= $post['id'] ?>)">
                                                 <i class="far fa-eye"></i>
                                             </button>
                                             <a href="<?= URLROOT ?>/admin/edit_post/<?= $post['id'] ?>?page=<?= $data['currentPageNum'] ?? 1 ?>&category_id=<?= $data['categoryId'] ?? '' ?>" class="btn-row-action" title="Edit Article">
                                                 <i class="far fa-edit"></i>
                                             </a>
                                             <button type="button" class="btn-row-action btn-row-action-delete" title="Move to Trash" onclick="deletePost(<?= $post['id'] ?>)">
                                                 <i class="far fa-trash-alt"></i>
                                             </button>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>

                    <!-- Pagination -->
                    <?php if (isset($data['totalPages']) && $data['totalPages'] > 1): 
                        $modeParam = isset($data['showMode']) ? '&show_mode=' . $data['showMode'] : '';
                        $filterParams = '';
                        if ($fStatus !== 'all') $filterParams .= '&status=' . urlencode($fStatus);
                        if ($fImage !== 'all')  $filterParams .= '&image=' . urlencode($fImage);
                        if ($fSeo !== 'all')    $filterParams .= '&seo=' . urlencode($fSeo);
                        if ($fSort !== 'newest') $filterParams .= '&sort=' . urlencode($fSort);
                    ?>
                        <div class="explorer-pagination">
                            <div>
                                Showing Page <?= $data['currentPageNum'] ?> of <?= $data['totalPages'] ?> (<?= $data['totalCount'] ?> items total)
                            </div>
                            <div class="pagination-buttons">
                                <a href="?category_id=<?= $data['categoryId'] ?><?= $modeParam ?><?= $filterParams ?>&page=1" class="pagination-btn <?= $data['currentPageNum'] <= 1 ? 'disabled' : '' ?>">&laquo;</a>
                                <a href="?category_id=<?= $data['categoryId'] ?><?= $modeParam ?><?= $filterParams ?>&page=<?= max(1, $data['currentPageNum'] - 1) ?>" class="pagination-btn <?= $data['currentPageNum'] <= 1 ? 'disabled' : '' ?>">&lsaquo;</a>
                                
                                <?php for ($i = 1; $i <= $data['totalPages']; $i++): ?>
                                    <a href="?category_id=<?= $data['categoryId'] ?><?= $modeParam ?><?= $filterParams ?>&page=<?= $i ?>" class="pagination-btn <?= $data['currentPageNum'] == $i ? 'active' : '' ?>"><?= $i ?></a>
                                <?php endfor; ?>
                                
                                <a href="?category_id=<?= $data['categoryId'] ?><?= $modeParam ?><?= $filterParams ?>&page=<?= min($data['totalPages'], $data['currentPageNum'] + 1) ?>" class="pagination-btn <?= $data['currentPageNum'] >= $data['totalPages'] ? 'disabled' : '' ?>">&rsaquo;</a>
                                <a href="?category_id=<?= $data['categoryId'] ?><?= $modeParam ?><?= $filterParams ?>&page=<?= $data['totalPages'] ?>" class="pagination-btn <?= $data['currentPageNum'] >= $data['totalPages'] ? 'disabled' : '' ?>">&raquo;</a>
                            </div>
                        </div>
                    <?php endif; ?>
                <?php endif; ?>
            </div>
        </div>

            <!-- Main Content Area Post Detail View -->
            <div id="explorerPostDetailView" style="display: none; background: #fff; border-radius: 12px; border: 1px solid #e2e8f0; padding: 32px; box-shadow: 0 1px 3px rgba(0,0,0,0.05); animation: modalScale 0.2s cubic-bezier(0.16, 1, 0.3, 1);">
                <!-- Action Buttons Toolbar (Back to Folder, Share, Font) -->
                <div class="post-detail-header-actions" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px; gap: 16px; flex-wrap: wrap; width: 100%;">
                    <div style="display: flex; gap: 8px; align-items: center; flex-wrap: wrap;">
                        <button type="button" onclick="closePostDetailView()" class="btn-explorer btn-explorer-secondary" style="display: inline-flex; align-items: center; gap: 8px; font-weight: 500; font-size: 13px; text-decoration: none; padding: 8px 16px;">
                            <i class="fas fa-arrow-left"></i> Back to Folder
                        </button>
                        
                        <!-- Top Edit Post Button -->
                        <a id="detailViewTopEditBtn" href="#" class="btn-explorer btn-explorer-primary" style="display: inline-flex; align-items: center; gap: 7px; font-weight: 600; font-size: 13px; text-decoration: none; padding: 8px 16px; background: #2563eb; color: #fff; border-radius: 8px; box-shadow: 0 1px 3px rgba(37,99,235,0.25);" title="এই নিবন্ধটি সরাসরি এডিট করুন">
                            <i class="far fa-edit"></i> Edit Post
                        </a>
                        
                        <!-- Share Options Action Group -->
                        <div id="detailShareGroup" style="display: none; align-items: center; gap: 6px; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; padding: 4px 8px;">
                            <span style="font-size: 12px; font-weight: 600; color: #64748b; margin-right: 4px;">Share:</span>
                            <button type="button" id="btnCopyLink" onclick="copyPostPublicLink()" title="Copy Short Link (/p/{id})" class="btn-explorer btn-explorer-secondary" style="padding: 4px 8px; font-size: 12px; height: auto; gap: 4px;">
                                <i class="fas fa-link"></i> <span id="copyLinkText">Copy Short Link</span>
                            </button>
                            <a id="shareFB" href="#" target="_blank" title="Share on Facebook" class="btn-explorer" style="padding: 4px 8px; font-size: 12px; background: #1877f2; color: white; border: none; height: auto;">
                                <i class="fab fa-facebook-f"></i>
                            </a>
                            <a id="shareWA" href="#" target="_blank" title="Share on WhatsApp" class="btn-explorer" style="padding: 4px 8px; font-size: 12px; background: #25d366; color: white; border: none; height: auto;">
                                <i class="fab fa-whatsapp"></i>
                            </a>
                            <a id="shareTwitter" href="#" target="_blank" title="Share on Twitter" class="btn-explorer" style="padding: 4px 8px; font-size: 12px; background: #1da1f2; color: white; border: none; height: auto;">
                                <i class="fab fa-twitter"></i>
                            </a>
                        </div>

                        <!-- Copy Post (Facebook Ready: Smart Summary + Full Text + Comment Link) -->
                        <div style="display: inline-flex; align-items: center; border-radius: 8px; border: 1px solid #86efac; background: #f0fdf4; box-shadow: 0 1px 2px rgba(0,0,0,0.05); overflow: hidden;">
                            <button type="button" id="btnCopyFullPost" onclick="copyFullPostForFacebook(this, 'smart')" title="ফেসবুকের জন্য স্মার্ট পোস্ট কপি করুন (টাইটেল + আকর্ষণীয় অংশ)" style="display: inline-flex; align-items: center; gap: 6px; font-weight: 600; font-size: 12px; padding: 6px 11px; background: transparent; border: none; color: #166534; cursor: pointer; transition: all 0.2s;" onmouseover="this.style.background='#dcfce7';" onmouseout="this.style.background='transparent';">
                                <i class="fas fa-clipboard-list" style="color: #16a34a; font-size: 13px;"></i> <span id="copyFullPostText">ফেসবুক পোস্ট কপি</span>
                            </button>
                            <button type="button" onclick="copyFullPostForFacebook(this, 'full')" title="সম্পূর্ণ পোস্ট (ফুল টেক্সট) কপি করুন" style="display: inline-flex; align-items: center; padding: 6px 8px; background: transparent; border: none; border-left: 1px solid #86efac; color: #166534; cursor: pointer; font-size: 11px; font-weight: 600; transition: all 0.2s;" onmouseover="this.style.background='#dcfce7';" onmouseout="this.style.background='transparent';">
                                <span>ফুল</span>
                            </button>
                            <button type="button" onclick="copyCommentForFacebook(this)" title="ফেসবুক কমেন্টের জন্য লিংক ও টেক্সট কপি করুন" style="display: inline-flex; align-items: center; gap: 4px; padding: 6px 9px; background: transparent; border: none; border-left: 1px solid #86efac; color: #166534; cursor: pointer; font-size: 11px; font-weight: 600; transition: all 0.2s;" onmouseover="this.style.background='#dcfce7';" onmouseout="this.style.background='transparent';">
                                <i class="far fa-comment-dots" style="color: #16a34a; font-size: 12px;"></i> <span>কমেন্ট</span>
                            </button>
                        </div>

                        <!-- Copy Feature Image -->
                        <button type="button" id="btnCopyFeatureImage" onclick="copyPostFeatureImage(this)" title="ফিচার ইমেজ ক্লিপবোর্ডে কপি করুন (সরাসরি ফেসবুকে পেস্ট করা যাবে)" class="btn-explorer" style="display: none; align-items: center; gap: 6px; font-weight: 600; font-size: 12px; padding: 6px 12px; border-radius: 8px; background: #eff6ff; border: 1px solid #93c5fd; color: #1e40af; cursor: pointer; transition: all 0.2s;" onmouseover="this.style.background='#dbeafe'; this.style.borderColor='#60a5fa';" onmouseout="this.style.background='#eff6ff'; this.style.borderColor='#93c5fd';">
                            <i class="fas fa-image" style="color: #2563eb; font-size: 13px;"></i> <span id="copyFeatureImageText">ছবি কপি</span>
                        </button>
                    </div>
                    
                    <div style="display: flex; gap: 12px; align-items: center; flex-wrap: wrap;">
                        <!-- Font Controls -->
                        <div class="font-controls" style="display: flex; gap: 6px; align-items: center;">
                            <span style="font-size: 12px; font-weight: 500; color: #64748b; margin-right: 4px;">Font:</span>
                            <button type="button" onclick="changeFontSize(-1)" title="Decrease font size" style="background: #f1f5f9; border: 1px solid #cbd5e1; border-radius: 6px; padding: 4px 8px; cursor: pointer; color: #334155; font-size: 12px; display: flex; align-items: center; justify-content: center; height: 26px; width: 30px;"><i class="fas fa-minus"></i></button>
                            <span id="fontSizeDisplay" style="font-size: 13px; font-weight: 600; color: #334155; min-width: 38px; text-align: center;">18px</span>
                            <button type="button" onclick="changeFontSize(1)" title="Increase font size" style="background: #f1f5f9; border: 1px solid #cbd5e1; border-radius: 6px; padding: 4px 8px; cursor: pointer; color: #334155; font-size: 12px; display: flex; align-items: center; justify-content: center; height: 26px; width: 30px;"><i class="fas fa-plus"></i></button>
                        </div>

                        <!-- Small Feature Image Thumbnail on the right -->
                        <div id="detailHeaderThumbContainer" style="display: none; align-items: center; gap: 6px;" title="ফিচার ইমেজ প্রিভিউ (ক্লিক করে বড় দেখুন)">
                            <a id="detailHeaderThumbLink" href="#" target="_blank" rel="noopener" style="display: inline-flex; align-items: center; text-decoration: none;">
                                <img id="detailHeaderThumbImg" src="" alt="Feature Image" style="width: 48px; height: 32px; object-fit: cover; border-radius: 6px; border: 1.5px solid #94a3b8; box-shadow: 0 1px 3px rgba(0,0,0,0.12); transition: transform 0.2s, border-color 0.2s; vertical-align: middle;" onmouseover="this.style.transform='scale(1.2)'; this.style.borderColor='#2563eb';" onmouseout="this.style.transform='scale(1)'; this.style.borderColor='#94a3b8';" onerror="const c = document.getElementById('detailHeaderThumbContainer'); if (c) c.style.display='none';">
                            </a>
                        </div>
                    </div>
                </div>
                
                <!-- Title is strictly on its own row below all buttons -->
                <div style="width: 100%; display: block; clear: both; margin-bottom: 20px;">
                    <h1 id="detailViewTitle" class="post-content-title" style="display: block; width: 100%; clear: both; margin: 0 0 16px 0;">Loading...</h1>
                </div>
                
                <div id="detailViewMetadata" style="font-size: 13px; color: #64748b; margin-bottom: 20px; display: flex; gap: 16px; align-items: center; border-bottom: 1px solid #e2e8f0; padding-bottom: 16px;">
                    <span><i class="far fa-calendar"></i> <span id="detailViewDate"></span></span>
                    <span id="detailViewStatus" class=""></span>
                </div>
                
                <!-- Hidden featured image elements to maintain JS selector safety without displaying huge image -->
                <div id="detailViewImageContainer" style="display: none !important;">
                    <img id="detailViewImage" src="" alt="" style="display: none !important;">
                </div>
                
                <div id="detailViewContent" class="post-body">
                    <!-- Content will load dynamically -->
                </div>
                <!-- Floating Master Action Button & Speed Dial Menu (Docked on Right Edge with 1:3 ratio) -->
                <div id="quickViewMasterContainer" style="display: none; position: fixed; bottom: 40px; right: 0; z-index: 99999; flex-direction: row; align-items: flex-end; gap: 12px;">
                    <!-- TOC Popup Card -->
                    <div id="quickViewTocMenu" style="display: none; width: 320px; max-width: calc(100vw - 60px); max-height: calc(100vh - 80px); overflow-y: auto; background: #ffffff; border-radius: 16px; border: 1px solid #cbd5e1; box-shadow: 0 16px 45px rgba(15, 23, 42, 0.22), 0 2px 10px rgba(0,0,0,0.06); padding: 16px; animation: qvMenuSlideLeft 0.22s cubic-bezier(0.16, 1, 0.3, 1);">
                        <!-- Header with Close & Title -->
                        <div style="display: flex; align-items: center; justify-content: space-between; border-bottom: 1px solid #f1f5f9; padding-bottom: 10px; margin-bottom: 12px;">
                            <div style="font-weight: 700; font-size: 13.5px; color: #0f172a; display: flex; align-items: center; gap: 8px;">
                                <span style="display: inline-flex; width: 26px; height: 26px; border-radius: 6px; background: #ecfdf5; color: #059669; align-items: center; justify-content: center; font-size: 13px;">
                                    <i class="fas fa-list-ol"></i>
                                </span>
                                <span>সূচিপত্র (Table of Contents)</span>
                            </div>
                            <button type="button" onclick="toggleQuickViewTocMenu()" style="background: none; border: none; color: #94a3b8; font-size: 15px; cursor: pointer; padding: 2px 6px; border-radius: 4px; line-height: 1;" onmouseover="this.style.color='#ef4444';" onmouseout="this.style.color='#94a3b8';">
                                <i class="fas fa-times"></i>
                            </button>
                        </div>

                        <!-- TOC Dynamic Content -->
                        <div id="quickViewTocContent">
                            <!-- TOC links will load dynamically -->
                        </div>
                    </div>

                    <!-- Expanded Master Menu Card -->
                    <div id="quickViewMasterMenu" style="display: none; width: 320px; max-width: calc(100vw - 60px); max-height: calc(100vh - 80px); overflow-y: auto; background: #ffffff; border-radius: 16px; border: 1px solid #cbd5e1; box-shadow: 0 16px 45px rgba(15, 23, 42, 0.2), 0 2px 10px rgba(0,0,0,0.06); padding: 16px; animation: qvMenuSlideLeft 0.22s cubic-bezier(0.16, 1, 0.3, 1);">
                        
                        <!-- Header with Close & Title -->
                        <div style="display: flex; align-items: center; justify-content: space-between; border-bottom: 1px solid #f1f5f9; padding-bottom: 10px; margin-bottom: 12px;">
                            <div style="font-weight: 700; font-size: 13px; color: #0f172a; display: flex; align-items: center; gap: 7px;">
                                <span style="display: inline-flex; width: 24px; height: 24px; border-radius: 6px; background: #eff6ff; color: #2563eb; align-items: center; justify-content: center; font-size: 11px;">
                                    <i class="fas fa-sliders-h"></i>
                                </span>
                                <span>রিডিং ও পোস্ট কন্ট্রোল</span>
                            </div>
                            <button type="button" onclick="toggleQuickViewMasterMenu()" style="background: none; border: none; color: #94a3b8; font-size: 15px; cursor: pointer; padding: 2px 6px; border-radius: 4px; line-height: 1;" onmouseover="this.style.color='#ef4444';" onmouseout="this.style.color='#94a3b8';">
                                <i class="fas fa-times"></i>
                            </button>
                        </div>

                        <!-- 1. Primary Action: Edit Article -->
                        <div style="margin-bottom: 14px;">
                            <a id="fabActionEditPost" href="#" target="_blank" style="display: flex; align-items: center; justify-content: center; gap: 8px; width: 100%; padding: 9px 14px; background: #2563eb; color: #ffffff; font-weight: 600; font-size: 13px; border-radius: 10px; text-decoration: none; box-shadow: 0 2px 8px rgba(37,99,235,0.25); transition: all 0.2s;" onmouseover="this.style.background='#1d4ed8';" onmouseout="this.style.background='#2563eb';">
                                <i class="far fa-edit"></i> <span>পোস্ট এডিট করুন (Edit Post)</span>
                            </a>
                        </div>

                        <!-- 2. Font Size Controls (12px up to 70px) -->
                        <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 12px; padding: 12px; margin-bottom: 12px;">
                            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 8px;">
                                <span style="font-size: 12px; font-weight: 700; color: #334155;">
                                    <i class="fas fa-text-height" style="color: #6366f1; margin-right: 5px;"></i> ফন্ট সাইজ (Font Size)
                                </span>
                                <span id="fabFontSizeDisplay" style="font-size: 13px; font-weight: 800; color: #2563eb; background: #dbeafe; padding: 2px 8px; border-radius: 6px;">18px</span>
                            </div>
                            
                            <!-- Step Buttons -->
                            <div style="display: flex; gap: 8px; align-items: center; margin-bottom: 8px;">
                                <button type="button" onclick="changeFontSize(-2)" title="ফন্ট ছোট করুন (-2px)" style="flex: 1; height: 34px; background: #ffffff; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 12px; font-weight: 700; color: #334155; cursor: pointer; display: flex; align-items: center; justify-content: center; gap: 4px; transition: 0.15s;" onmouseover="this.style.background='#f1f5f9';" onmouseout="this.style.background='#ffffff';">
                                    <i class="fas fa-minus" style="font-size: 10px;"></i> A-
                                </button>
                                <button type="button" onclick="setExactFontSize(18)" title="ডিফল্ট সাইজ (18px)" style="height: 34px; padding: 0 10px; background: #ffffff; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 11px; font-weight: 600; color: #64748b; cursor: pointer;" onmouseover="this.style.background='#f1f5f9';" onmouseout="this.style.background='#ffffff';">
                                    Reset
                                </button>
                                <button type="button" onclick="changeFontSize(2)" title="ফন্ট বড় করুন (+2px up to 70px)" style="flex: 1; height: 34px; background: #ffffff; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 12px; font-weight: 700; color: #334155; cursor: pointer; display: flex; align-items: center; justify-content: center; gap: 4px; transition: 0.15s;" onmouseover="this.style.background='#f1f5f9';" onmouseout="this.style.background='#ffffff';">
                                    <i class="fas fa-plus" style="font-size: 10px;"></i> A+
                                </button>
                            </div>

                            <!-- Quick Preset Pills (up to 70px as requested!) -->
                            <div style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 5px;">
                                <button type="button" onclick="setExactFontSize(18)" style="font-size: 11px; font-weight: 600; padding: 5px 0; border: 1px solid #cbd5e1; background: #fff; border-radius: 6px; color: #475569; cursor: pointer;">18px</button>
                                <button type="button" onclick="setExactFontSize(28)" style="font-size: 11px; font-weight: 600; padding: 5px 0; border: 1px solid #cbd5e1; background: #fff; border-radius: 6px; color: #475569; cursor: pointer;">28px</button>
                                <button type="button" onclick="setExactFontSize(45)" style="font-size: 11px; font-weight: 600; padding: 5px 0; border: 1px solid #cbd5e1; background: #fff; border-radius: 6px; color: #475569; cursor: pointer;">45px</button>
                                <button type="button" onclick="setExactFontSize(70)" style="font-size: 11px; font-weight: 700; padding: 5px 0; border: 1px solid #3b82f6; background: #eff6ff; border-radius: 6px; color: #1d4ed8; cursor: pointer;" title="সর্বোচ্চ সাইজ (70px)">70px</button>
                            </div>
                        </div>

                        <!-- 3. Auto-Scroll Controller in Master Menu -->
                        <div style="background: #faf5ff; border: 1px solid #e9d5ff; border-radius: 12px; padding: 12px; margin-bottom: 12px;">
                            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 8px;">
                                <span style="font-size: 12px; font-weight: 700; color: #581c87;">
                                    <i class="fas fa-scroll" style="color: #9333ea; margin-right: 5px;"></i> অটো স্ক্রোল (Auto Scroll)
                                </span>
                                <span id="masterMenuSpeedDisplay" style="font-size: 12px; font-weight: 800; color: #7e22ce; background: #f3e8ff; padding: 2px 8px; border-radius: 6px;">1.0x</span>
                            </div>
                            
                            <div style="display: flex; gap: 8px; align-items: center; margin-bottom: 8px;">
                                <button type="button" id="masterMenuAutoScrollBtn" onclick="toggleAutoScroll()" style="flex: 1; height: 34px; background: #9333ea; color: #fff; border: none; border-radius: 8px; font-size: 12px; font-weight: 700; cursor: pointer; display: flex; align-items: center; justify-content: center; gap: 6px; box-shadow: 0 2px 6px rgba(147, 51, 234, 0.3); transition: 0.15s;">
                                    <i class="fas fa-play" id="masterMenuAutoScrollIcon"></i>
                                    <span id="masterMenuAutoScrollLabel">অটো স্ক্রোল চালু করুন</span>
                                </button>
                                <div style="display: inline-flex; align-items: center; gap: 2px; background: #ffffff; border: 1px solid #d8b4fe; border-radius: 8px; padding: 2px 4px; height: 34px;">
                                    <button type="button" onclick="changeScrollSpeed(-0.1)" title="স্পিড কমান (-0.1x)" style="background: transparent; border: none; color: #7e22ce; font-size: 11px; cursor: pointer; width: 24px; height: 100%; display: flex; align-items: center; justify-content: center; border-radius: 4px;" onmouseover="this.style.background='#f3e8ff';" onmouseout="this.style.background='transparent';">
                                        <i class="fas fa-minus"></i>
                                    </button>
                                    <button type="button" onclick="changeScrollSpeed(0.1)" title="স্পিড বাড়ান (+0.1x)" style="background: transparent; border: none; color: #7e22ce; font-size: 11px; cursor: pointer; width: 24px; height: 100%; display: flex; align-items: center; justify-content: center; border-radius: 4px;" onmouseover="this.style.background='#f3e8ff';" onmouseout="this.style.background='transparent';">
                                        <i class="fas fa-plus"></i>
                                    </button>
                                </div>
                            </div>

                            <!-- Speed Presets -->
                            <div style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 5px;">
                                <button type="button" onclick="setExactScrollSpeed(0.2)" style="font-size: 11px; font-weight: 600; padding: 5px 0; border: 1px solid #d8b4fe; background: #fff; border-radius: 6px; color: #6b21a8; cursor: pointer;">0.2x</button>
                                <button type="button" onclick="setExactScrollSpeed(0.5)" style="font-size: 11px; font-weight: 600; padding: 5px 0; border: 1px solid #d8b4fe; background: #fff; border-radius: 6px; color: #6b21a8; cursor: pointer;">0.5x</button>
                                <button type="button" onclick="setExactScrollSpeed(1.0)" style="font-size: 11px; font-weight: 600; padding: 5px 0; border: 1px solid #d8b4fe; background: #fff; border-radius: 6px; color: #6b21a8; cursor: pointer;">1.0x</button>
                                <button type="button" onclick="setExactScrollSpeed(1.5)" style="font-size: 11px; font-weight: 600; padding: 5px 0; border: 1px solid #d8b4fe; background: #fff; border-radius: 6px; color: #6b21a8; cursor: pointer;">1.5x</button>
                            </div>
                        </div>

                        <!-- 3.5 Gemini Text-to-Speech (TTS) Audio Reader -->
                        <div style="background: #ecfdf5; border: 1px solid #a7f3d0; border-radius: 12px; padding: 12px; margin-bottom: 12px;">
                            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 8px;">
                                <span style="font-size: 12px; font-weight: 700; color: #065f46;">
                                    <i class="fas fa-volume-up" style="color: #059669; margin-right: 5px;"></i> Gemini অডিও রিডার (TTS)
                                </span>
                                <select id="qvTtsVoiceSelect" style="font-size: 11px; font-weight: 700; padding: 2px 6px; border-radius: 6px; border: 1px solid #6ee7b7; background: #fff; color: #065f46;">
                                    <option value="Kore">Kore</option>
                                    <option value="Aoede">Aoede</option>
                                    <option value="Puck">Puck</option>
                                    <option value="Charon">Charon</option>
                                    <option value="Zephyr">Zephyr</option>
                                </select>
                            </div>
                            <div style="display: flex; gap: 6px;">
                                <button type="button" onclick="qvTtsReadSelection()" style="flex: 1; height: 32px; background: #059669; color: #fff; border: none; border-radius: 8px; font-size: 11.5px; font-weight: 700; cursor: pointer; display: flex; align-items: center; justify-content: center; gap: 5px;" title="মাউস দিয়ে মার্ক করা অংশ শুনুন">
                                    <i class="fas fa-highlighter"></i> সিলেক্ট অংশ
                                </button>
                                <button type="button" onclick="qvTtsReadFullPost()" style="flex: 1; height: 32px; background: #fff; color: #065f46; border: 1px solid #6ee7b7; border-radius: 8px; font-size: 11.5px; font-weight: 700; cursor: pointer; display: flex; align-items: center; justify-content: center; gap: 5px;" title="পুরো পোস্টের শুরু থেকে শুনুন">
                                    <i class="fas fa-play"></i> পুরো পোস্ট
                                </button>
                            </div>
                        </div>

                        <!-- 4. Quick Action Utilities List -->
                        <div style="display: flex; flex-direction: column; gap: 5px; border-top: 1px solid #f1f5f9; padding-top: 10px;">
                            <button type="button" onclick="scrollQuickViewToTop()" style="display: flex; align-items: center; gap: 8px; padding: 7px 10px; border-radius: 8px; font-size: 12px; font-weight: 600; color: #334155; text-decoration: none; background: #f8fafc; border: none; cursor: pointer; text-align: left; transition: 0.15s;" onmouseover="this.style.background='#f1f5f9'; this.style.color='#0f172a';" onmouseout="this.style.background='#f8fafc'; this.style.color='#334155';">
                                <i class="fas fa-arrow-up" style="color: #64748b; width: 16px;"></i>
                                <span>একদম উপরে স্ক্রোল করুন</span>
                            </button>
                        </div>
                    </div>

                    <!-- Right Dock Button Group (Width 1 : Height 3 Ratio) -->
                    <div id="quickViewDockButtons" style="display: flex; flex-direction: column; gap: 8px; align-items: flex-end;">
                        <!-- Button 1: সূচিপত্র (TOC) - Width 36px, Height 108px (1:3 ratio) -->
                        <button id="quickViewTocBtn" type="button" class="qv-dock-btn qv-dock-btn-toc" onclick="toggleQuickViewTocMenu()" title="সূচিপত্র দেখুন (Table of Contents)">
                            <i class="fas fa-list-ol" id="quickViewTocBtnIcon" style="font-size: 16px;"></i>
                            <span id="quickViewTocBtnLabel" style="writing-mode: vertical-rl; text-orientation: mixed; font-size: 10px; font-weight: 800; letter-spacing: 1.5px;">সূচিপত্র</span>
                        </button>

                        <!-- Button 2: Master Tools & Font Controller (Width: 36px, Height: 108px -> 1:3 ratio) -->
                        <button id="quickViewMasterBtn" type="button" class="qv-dock-btn qv-dock-btn-primary" onclick="toggleQuickViewMasterMenu()" title="কুইক কন্ট্রোল ও ফন্ট সাইজ (Tools Menu)">
                            <i class="fas fa-sliders-h" id="quickViewMasterIcon" style="font-size: 16px;"></i>
                            <span id="quickViewMasterBtnLabel" style="writing-mode: vertical-rl; text-orientation: mixed; font-size: 10px; font-weight: 800; letter-spacing: 1.5px;">TOOLS</span>
                        </button>
                    </div>
                </div>

                <!-- Floating Mini Auto-Scroll Bar (visible when scrolling is active) -->
                <div id="floatingAutoScrollWidget" style="display: none; position: fixed; bottom: 24px; left: 50%; transform: translateX(-50%); z-index: 999999; background: rgba(15, 23, 42, 0.94); backdrop-filter: blur(10px); border: 1px solid rgba(255, 255, 255, 0.2); border-radius: 40px; padding: 6px 16px; box-shadow: 0 12px 36px rgba(0,0,0,0.4); align-items: center; gap: 12px; color: #fff; font-family: inherit;">
                    <div style="display: flex; align-items: center; gap: 6px; font-size: 12px; font-weight: 600; color: #e2e8f0;">
                        <span style="display: inline-block; width: 8px; height: 8px; border-radius: 50%; background: #22c55e; box-shadow: 0 0 8px #22c55e; animation: floatPulse 1.2s infinite alternate;"></span>
                        <span>অটো স্ক্রোল</span>
                    </div>
                    <div style="width: 1px; height: 18px; background: rgba(255,255,255,0.2);"></div>
                    <button type="button" onclick="toggleAutoScroll()" id="floatBtnPlayPause" style="background: #ea580c; color: #fff; border: none; border-radius: 20px; padding: 5px 12px; font-size: 12px; font-weight: 700; cursor: pointer; display: flex; align-items: center; gap: 5px; transition: 0.15s; box-shadow: 0 2px 8px rgba(234, 88, 12, 0.4);">
                        <i class="fas fa-pause" id="floatAutoScrollIcon"></i>
                        <span id="floatAutoScrollLabel">পজ</span>
                    </button>
                    <div style="display: inline-flex; align-items: center; gap: 4px; background: rgba(255,255,255,0.1); border-radius: 20px; padding: 2px 6px;">
                        <button type="button" onclick="changeScrollSpeed(-0.1)" title="স্পিড কমান (-0.1x)" style="background: transparent; border: none; color: #fff; font-size: 11px; cursor: pointer; width: 22px; height: 22px; display: flex; align-items: center; justify-content: center; border-radius: 50%;" onmouseover="this.style.background='rgba(255,255,255,0.2)';" onmouseout="this.style.background='transparent';">
                            <i class="fas fa-minus"></i>
                        </button>
                        <span id="floatScrollSpeedDisplay" style="font-size: 11px; font-weight: 800; min-width: 30px; text-align: center; color: #facc15;">1.0x</span>
                        <button type="button" onclick="changeScrollSpeed(0.1)" title="স্পিড বাড়ান (+0.1x)" style="background: transparent; border: none; color: #fff; font-size: 11px; cursor: pointer; width: 22px; height: 22px; display: flex; align-items: center; justify-content: center; border-radius: 50%;" onmouseover="this.style.background='rgba(255,255,255,0.2)';" onmouseout="this.style.background='transparent';">
                            <i class="fas fa-plus"></i>
                        </button>
                    </div>
                    <button type="button" onclick="stopAutoScroll()" title="স্ক্রোল বন্ধ করুন" style="background: transparent; border: 1px solid rgba(255,255,255,0.25); color: #cbd5e1; border-radius: 20px; padding: 4px 10px; font-size: 11px; font-weight: 600; cursor: pointer;" onmouseover="this.style.color='#ef4444'; this.style.borderColor='#ef4444';" onmouseout="this.style.color='#cbd5e1'; this.style.borderColor='rgba(255,255,255,0.25)';">
                        <i class="fas fa-stop" style="font-size: 10px; margin-right: 3px;"></i> বন্ধ
                    </button>
                </div>

                <!-- Floating Selection TTS Popup Button -->
                <button type="button" id="qvTtsSelectionPop" onclick="qvTtsReadSelection()" style="display: none; position: fixed; z-index: 1000002; background: linear-gradient(135deg, #059669, #047857); color: #ffffff; border: 1px solid #6ee7b7; border-radius: 24px; padding: 7px 14px; font-size: 12px; font-weight: 700; cursor: pointer; box-shadow: 0 8px 24px rgba(0,0,0,0.28); align-items: center; gap: 6px;">
                    <i class="fas fa-volume-up"></i> <span>সিলেক্ট করা অংশ শুনুন</span>
                </button>

                <!-- Floating Mini Gemini TTS Player -->
                <div id="qvTtsFloatingPlayer" style="display: none; position: fixed; bottom: 24px; left: 50%; transform: translateX(-50%); z-index: 1000001; background: rgba(6, 78, 59, 0.96); backdrop-filter: blur(10px); border: 1px solid rgba(52, 211, 153, 0.55); border-radius: 40px; padding: 8px 18px; box-shadow: 0 12px 32px rgba(0,0,0,0.38); align-items: center; gap: 10px; color: #fff; max-width: calc(100vw - 32px); flex-wrap: wrap;">
                    <i class="fas fa-headphones" style="color: #6ee7b7;"></i>
                    <span id="qvTtsStatusText" style="font-size: 12px; font-weight: 700; color: #ecfdf5;">প্রস্তুত</span>
                    <button type="button" id="qvTtsPlayPauseBtn" onclick="qvTtsTogglePlayPause()" style="background: #10b981; color: #fff; border: none; border-radius: 18px; padding: 4px 12px; font-size: 11.5px; font-weight: 700; cursor: pointer;">
                        <i class="fas fa-pause"></i> পজ
                    </button>
                    <select id="qvTtsSpeedSelect" onchange="qvTtsUpdateSpeed()" style="background: rgba(255,255,255,0.12); border: 1px solid rgba(255,255,255,0.25); color: #fef08a; border-radius: 14px; padding: 3px 8px; font-size: 11px; font-weight: 700;">
                        <option value="0.85" style="color:#0f172a;">0.85x</option>
                        <option value="1" selected style="color:#0f172a;">1.0x</option>
                        <option value="1.25" style="color:#0f172a;">1.25x</option>
                        <option value="1.5" style="color:#0f172a;">1.5x</option>
                    </select>
                    <button type="button" onclick="qvTtsStop()" style="background: rgba(239,68,68,0.25); border: 1px solid #ef4444; color: #fecaca; border-radius: 16px; padding: 4px 10px; font-size: 11px; font-weight: 700; cursor: pointer;">
                        <i class="fas fa-stop"></i> বন্ধ
                    </button>
                </div>

                <script>
                (function() {
                    let qvTtsAudio = new Audio();
                    qvTtsAudio.preload = 'auto';
                    let qvLastSelectedText = '';
                    let qvTtsRunId = 0;

                    // Ensure floating elements live directly under body so sidebar never overlaps them
                    document.addEventListener('DOMContentLoaded', function() {
                        const pop = document.getElementById('qvTtsSelectionPop');
                        const bar = document.getElementById('qvTtsFloatingPlayer');
                        if (pop && pop.parentElement !== document.body) document.body.appendChild(pop);
                        if (bar && bar.parentElement !== document.body) document.body.appendChild(bar);
                    });

                    function getSelectedTextInDetail() {
                        const container = document.getElementById('detailViewContent');
                        const sel = window.getSelection();
                        if (!container || !sel || sel.rangeCount === 0) return '';
                        const txt = sel.toString().trim();
                        if (!txt) return '';
                        const anchorNode = sel.anchorNode;
                        const focusNode = sel.focusNode;
                        if (container.contains(anchorNode) || container.contains(focusNode)) {
                            return txt;
                        }
                        return '';
                    }

                    function updateSelectionPopup() {
                        const pop = document.getElementById('qvTtsSelectionPop');
                        if (!pop) return;
                        const txt = getSelectedTextInDetail();
                        if (txt.length >= 2) {
                            qvLastSelectedText = txt;
                            const sel = window.getSelection();
                            const range = sel.getRangeAt(0);
                            const rect = range.getBoundingClientRect();
                            pop.style.display = 'inline-flex';
                            pop.style.top = Math.max(10, rect.top - 42) + 'px';
                            pop.style.left = Math.min(window.innerWidth - 200, Math.max(12, rect.left + (rect.width / 2) - 85)) + 'px';
                        } else {
                            pop.style.display = 'none';
                        }
                    }

                    document.addEventListener('mouseup', () => setTimeout(updateSelectionPopup, 20));
                    document.addEventListener('keyup', () => setTimeout(updateSelectionPopup, 20));

                    function splitTextChunks(text, maxLen) {
                        const chunks = [];
                        let remaining = text.trim();
                        while (remaining.length > maxLen) {
                            let cut = remaining.lastIndexOf('।', maxLen);
                            if (cut < maxLen * 0.4) cut = remaining.lastIndexOf('.', maxLen);
                            if (cut < maxLen * 0.4) cut = remaining.lastIndexOf(' ', maxLen);
                            if (cut < 100) cut = maxLen;
                            chunks.push(remaining.slice(0, cut + 1).trim());
                            remaining = remaining.slice(cut + 1).trim();
                        }
                        if (remaining.length > 0) chunks.push(remaining);
                        return chunks;
                    }

                    window.qvTtsStop = function() {
                        qvTtsRunId++;
                        qvTtsAudio.pause();
                        qvTtsAudio.removeAttribute('src');
                        qvTtsAudio.load();
                        const bar = document.getElementById('qvTtsFloatingPlayer');
                        if (bar) bar.style.display = 'none';
                    };

                    window.qvTtsTogglePlayPause = function() {
                        if (!qvTtsAudio.src) return;
                        const btn = document.getElementById('qvTtsPlayPauseBtn');
                        const status = document.getElementById('qvTtsStatusText');
                        if (qvTtsAudio.paused) {
                            qvTtsAudio.play().catch(() => {});
                            if (btn) btn.innerHTML = '<i class="fas fa-pause"></i> পজ';
                            if (status) status.textContent = 'পড়া হচ্ছে...';
                        } else {
                            qvTtsAudio.pause();
                            if (btn) btn.innerHTML = '<i class="fas fa-play"></i> চালু';
                            if (status) status.textContent = 'বিরতি';
                        }
                    };

                    window.qvTtsUpdateSpeed = function() {
                        const spd = parseFloat(document.getElementById('qvTtsSpeedSelect')?.value || '1');
                        qvTtsAudio.playbackRate = spd;
                    };

                    async function fetchTtsChunk(chunkText, voice) {
                        const res = await fetch('<?= URLROOT ?>/admin/gemini_tts', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-Requested-With': 'XMLHttpRequest'
                            },
                            body: JSON.stringify({ text: chunkText, voice: voice })
                        });
                        const raw = await res.text();
                        try {
                            return JSON.parse(raw);
                        } catch (e) {
                            return { success: false, error: 'সার্ভার থেকে অডিও রেসপন্স আসেনি (HTTP ' + res.status + ')' };
                        }
                    }

                    async function speakTextWithGemini(textToSpeak) {
                        const cleanText = (textToSpeak || '').replace(/\s+/g, ' ').trim();
                        if (!cleanText) {
                            alert('প্রথমে পোস্টের যেকোনো অংশ মাউস দিয়ে মার্ক/সিলেক্ট করুন।');
                            return;
                        }
                        qvTtsStop();
                        const myRun = qvTtsRunId;

                        // Unlock audio context synchronously on user gesture
                        try { qvTtsAudio.muted = false; qvTtsAudio.volume = 1.0; } catch (e) {}

                        const bar = document.getElementById('qvTtsFloatingPlayer');
                        const status = document.getElementById('qvTtsStatusText');
                        const btn = document.getElementById('qvTtsPlayPauseBtn');
                        const pop = document.getElementById('qvTtsSelectionPop');
                        if (pop) pop.style.display = 'none';
                        if (bar) bar.style.display = 'inline-flex';
                        if (status) status.textContent = 'Gemini অডিও তৈরি হচ্ছে...';
                        if (btn) btn.style.display = 'none';

                        const voice = document.getElementById('qvTtsVoiceSelect')?.value || 'Kore';
                        const chunks = splitTextChunks(cleanText, 700);

                        for (let i = 0; i < chunks.length; i++) {
                            if (qvTtsRunId !== myRun) return;
                            if (status) status.textContent = chunks.length > 1 ? `অংশ ${i + 1}/${chunks.length} তৈরি হচ্ছে...` : 'Gemini অডিও তৈরি হচ্ছে...';
                            try {
                                const data = await fetchTtsChunk(chunks[i], voice);
                                if (qvTtsRunId !== myRun) return;
                                if (!data || !data.success || !data.audioBase64) {
                                    alert(data?.error || 'অডিও তৈরি করা যায়নি।');
                                    qvTtsStop();
                                    return;
                                }
                                const mime = data.mimeType || 'audio/wav';
                                qvTtsAudio.src = `data:${mime};base64,${data.audioBase64}`;
                                qvTtsAudio.playbackRate = parseFloat(document.getElementById('qvTtsSpeedSelect')?.value || '1');
                                qvTtsAudio.volume = 1.0;
                                qvTtsAudio.muted = false;

                                if (btn) {
                                    btn.style.display = 'inline-block';
                                    btn.innerHTML = '<i class="fas fa-pause"></i> পজ';
                                }
                                if (status) status.textContent = chunks.length > 1 ? `পড়া হচ্ছে (${i + 1}/${chunks.length})...` : 'পড়া হচ্ছে...';

                                await new Promise((resolve) => {
                                    qvTtsAudio.onended = resolve;
                                    qvTtsAudio.onerror = resolve;
                                    const p = qvTtsAudio.play();
                                    if (p && typeof p.catch === 'function') {
                                        p.catch((err) => {
                                            console.error('Audio play blocked:', err);
                                            if (status) status.textContent = 'প্লে বাটনে চাপ দিন';
                                            if (btn) btn.innerHTML = '<i class="fas fa-play"></i> চালু';
                                        });
                                    }
                                });
                            } catch (err) {
                                if (qvTtsRunId !== myRun) return;
                                alert('Gemini TTS সার্ভার ত্রুটি: ' + err.message);
                                qvTtsStop();
                                return;
                            }
                        }
                        if (qvTtsRunId === myRun) qvTtsStop();
                    }

                    window.qvTtsReadSelection = function() {
                        const liveSel = getSelectedTextInDetail();
                        speakTextWithGemini(liveSel || qvLastSelectedText);
                    };

                    window.qvTtsReadFullPost = function() {
                        const container = document.getElementById('detailViewContent');
                        const fullText = container ? (container.innerText || container.textContent || '') : '';
                        speakTextWithGemini(fullText);
                    };
                })();
                </script>
            </div>
        </div>
    </div>
</div>
        <div class="modal-footer" style="background: #f8fafc; border-top: 1px solid #e2e8f0; justify-content: flex-end;">
            <button type="button" class="btn-explorer btn-explorer-secondary" onclick="closePostApiModal()">Close</button>
        </div>
    </div>
</div>

<!-- Modal: Import DOC -->
<div class="modal-overlay" id="importDocModal">
    <div class="modal-content">
        <form action="<?= URLROOT ?>/admin/import_doc" method="POST" enctype="multipart/form-data">
                        <?= csrf_field() ?>
            <input type="hidden" name="category_id" value="<?= $data['categoryId'] ?>">
            <div class="modal-header">
                <h3 class="modal-title"><i class="fas fa-file-word" style="color: #2b6cb0;"></i> Import Post from DOC File</h3>
                <button type="button" class="modal-close" onclick="closeImportDocModal()">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div class="modal-body">
                <div class="modal-form-group mb-3">
                    <label>Choose Word (.doc / .docx) file</label>
                    <input type="file" name="doc_file" class="modal-input" accept=".doc,.docx" required>
                </div>
                <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; padding: 12px; font-size: 12px; color: #475569; line-height: 1.5;">
                    <strong>Instructions:</strong><br>
                    - The file must be a valid Microsoft Word (.doc / .docx) document.<br>
                    - The document title will automatically become the Post Title.<br>
                    - The text and layout inside the document will be converted into the post content.<br>
                    - The imported post will be saved inside the current folder as a **Draft**.
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-explorer btn-explorer-secondary" onclick="closeImportDocModal()">Cancel</button>
                <button type="submit" class="btn-explorer btn-explorer-primary" style="background: #2b6cb0; border-color: #2b6cb0;">Import</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal: Create Folder -->
<div class="modal-overlay" id="newFolderModal">
    <div class="modal-content">
        <form action="<?= URLROOT ?>/admin/add_folder" method="POST">
                        <?= csrf_field() ?>
            <input type="hidden" name="parent_id" value="<?= $data['categoryId'] ?>">
            <div class="modal-header">
                <h3 class="modal-title">Create New Folder</h3>
                <button type="button" class="modal-close" onclick="closeNewFolderModal()">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div class="modal-body">
                <div class="modal-form-group">
                    <label for="new_folder_name">Folder Name (Category Name)</label>
                    <input type="text" id="new_folder_name" name="name" class="modal-input" placeholder="e.g. Fiqh, Science, History..." required>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-explorer btn-explorer-secondary" onclick="closeNewFolderModal()">Cancel</button>
                <button type="submit" class="btn-explorer btn-explorer-primary">Create Folder</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal: Rename Folder -->
<div class="modal-overlay" id="renameFolderModal">
    <div class="modal-content">
        <form action="<?= URLROOT ?>/admin/rename_folder" method="POST">
                        <?= csrf_field() ?>
            <input type="hidden" name="parent_id" value="<?= $data['currentCategory']['parent_id'] ?? '' ?>" id="rename_parent_id">
            <input type="hidden" name="id" id="rename_folder_id">
            <div class="modal-header">
                <h3 class="modal-title">Rename Folder</h3>
                <button type="button" class="modal-close" onclick="closeRenameModal()">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div class="modal-body">
                <div class="modal-form-group">
                    <label for="rename_folder_name">Folder Name</label>
                    <input type="text" id="rename_folder_name" name="name" class="modal-input" required>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-explorer btn-explorer-secondary" onclick="closeRenameModal()">Cancel</button>
                <button type="submit" class="btn-explorer btn-explorer-primary">Rename</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal: Move Folder -->
<?php
if (!function_exists('renderCategoryDropdownOptions')) {
    function renderCategoryDropdownOptions($categories, $parentId = null, $indent = '', $excludeId = null, $selectedId = null) {
        $forbiddenIds = [];
        if ($excludeId !== null) {
            $forbiddenIds[] = (int)$excludeId;
            $toCheck = [(int)$excludeId];
            while (!empty($toCheck)) {
                $next = array_pop($toCheck);
                foreach ($categories as $cat) {
                    if ($cat['parent_id'] && (int)$cat['parent_id'] === $next) {
                        $forbiddenIds[] = (int)$cat['id'];
                        $toCheck[] = (int)$cat['id'];
                    }
                }
            }
        }

        $html = '';
        foreach ($categories as $cat) {
            $catParent = $cat['parent_id'] ? (int)$cat['parent_id'] : null;
            $filterParent = $parentId ? (int)$parentId : null;
            if ($catParent === $filterParent) {
                if (in_array((int)$cat['id'], $forbiddenIds)) {
                    continue;
                }
                $isSelected = ($selectedId !== null && (int)$cat['id'] === (int)$selectedId) ? 'selected' : '';
                $html .= '<option value="' . (int)$cat['id'] . '" ' . $isSelected . '>' . $indent . htmlspecialchars($cat['name']) . '</option>';
                $html .= renderCategoryDropdownOptions($categories, $cat['id'], $indent . '— ', $excludeId, $selectedId);
            }
        }
        return $html;
    }
}
?>
<div class="modal-overlay" id="moveFolderModal">
    <div class="modal-content">
        <form action="<?= URLROOT ?>/admin/move_folder" method="POST">
                        <?= csrf_field() ?>
            <input type="hidden" name="id" id="move_folder_id" value="<?= $data['categoryId'] ?? '' ?>">
            <div class="modal-header">
                <h3 class="modal-title">Move Folder</h3>
                <button type="button" class="modal-close" onclick="closeMoveModal()">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div class="modal-body">
                <div class="modal-form-group">
                    <label for="move_folder_name_display">Folder to Move</label>
                    <input type="text" id="move_folder_name_display" class="modal-input" readonly style="background: #f1f5f9; cursor: not-allowed;">
                </div>
                <div class="modal-form-group" style="margin-top: 15px;">
                    <label for="new_parent_id">Destination Parent Folder</label>
                    <select id="new_parent_id" name="new_parent_id" class="modal-input" style="height: auto; padding: 8px 12px;">
                        <option value="">Root Folder (Make Main Folder)</option>
                        <?php if ($data['categoryId'] !== null): ?>
                            <?= renderCategoryDropdownOptions($data['allCategories'], null, '', $data['categoryId'], $data['currentCategory']['parent_id']) ?>
                        <?php endif; ?>
                    </select>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-explorer btn-explorer-secondary" onclick="closeMoveModal()">Cancel</button>
                <button type="submit" class="btn-explorer btn-explorer-primary">Move Folder</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal: Select Posts to Add to Folder -->
<div class="modal-overlay" id="selectPostsModal">
    <div class="modal-content" style="max-width: 600px; width: 90%;">
        <form action="<?= URLROOT ?>/admin/add_posts_to_folder" method="POST">
                        <?= csrf_field() ?>
            <input type="hidden" name="folder_id" id="select_posts_folder_id">
            <div class="modal-header">
                <h3 class="modal-title">Select Posts to Add to Folder</h3>
                <button type="button" class="modal-close" onclick="closeSelectPostsModal()">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div class="modal-body">
                <div class="modal-form-group" style="margin-bottom: 15px;">
                    <label for="modalPostSearch">Search Posts</label>
                    <div style="position: relative;">
                        <i class="fas fa-search" style="position: absolute; left: 12px; top: 50%; transform: translateY(-50%); color: #94a3b8; font-size: 14px; pointer-events: none;"></i>
                        <input type="text" id="modalPostSearch" placeholder="Type to search..." class="modal-input" oninput="filterModalPosts()" style="padding-left: 36px;">
                    </div>
                </div>
                
                <div class="modal-form-group">
                    <label>Available Articles</label>
                    <div id="modalPostsList" style="max-height: 300px; overflow-y: auto; border: 1px solid #cbd5e1; border-radius: 8px; padding: 10px; background: #fff; display: flex; flex-direction: column; gap: 8px;">
                        <div style="text-align: center; color: #64748b; padding: 20px;">Loading posts...</div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-explorer btn-explorer-secondary" onclick="closeSelectPostsModal()">Cancel</button>
                <button type="submit" class="btn-explorer btn-explorer-primary">Add Selected Posts</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal: Manage Post Categories (Click to Add / Remove Categories) -->
<?php
if (!function_exists('renderManageCategoryTree')) {
    function renderManageCategoryTree($categories, $parentId = null, $level = 0) {
        $html = '';
        foreach ($categories as $cat) {
            $catParent = $cat['parent_id'] ? (int)$cat['parent_id'] : null;
            $filterParent = $parentId ? (int)$parentId : null;
            if ($catParent === $filterParent) {
                $paddingLeft = $level * 20;
                $html .= '<div class="mpc-cat-item" data-cat-id="' . (int)$cat['id'] . '" data-name="' . htmlspecialchars(mb_strtolower($cat['name'], 'UTF-8')) . '" style="padding: 7px 10px 7px ' . ($paddingLeft + 10) . 'px; display: flex; align-items: center; justify-content: space-between; border-bottom: 1px solid #f1f5f9; transition: background 0.15s; border-radius: 6px;">';
                
                // Left side: Checkbox and Label
                $html .= '<label style="display: flex; align-items: center; gap: 8px; cursor: pointer; margin: 0; flex: 1; user-select: none;">';
                $html .= '<input type="checkbox" class="mpc-checkbox" value="' . (int)$cat['id'] . '" data-name="' . htmlspecialchars($cat['name']) . '" onchange="handleMpcCheckboxChange(this)" style="cursor: pointer; width: 16px; height: 16px; accent-color: #2563eb;">';
                $html .= '<i class="fas fa-folder' . ($level > 0 ? '-open' : '') . '" style="color: ' . ($level === 0 ? '#3b82f6' : '#ea580c') . '; font-size: 13px;"></i>';
                $html .= '<span class="mpc-cat-name" style="font-size: 13px; font-weight: 500; color: #1e293b;">' . htmlspecialchars($cat['name']) . '</span>';
                $html .= '</label>';
                
                // Right side: Main Category Radio / Badge
                $html .= '<div class="mpc-main-badge-wrap" style="display: none; align-items: center; gap: 4px;">';
                $html .= '<label class="mpc-main-radio-label" title="প্রধান ফোল্ডার হিসেবে সেট করুন (Set as Main)" style="margin: 0; cursor: pointer; display: inline-flex; align-items: center; gap: 4px; font-size: 11px; font-weight: 600; padding: 2px 8px; border-radius: 6px; border: 1px solid #cbd5e1; background: #ffffff; color: #64748b; transition: all 0.2s;">';
                $html .= '<input type="radio" name="mpc_main_cat" value="' . (int)$cat['id'] . '" class="mpc-main-radio" onchange="handleMpcMainRadioChange(this)" style="margin: 0; width: 12px; height: 12px; accent-color: #ea580c;">';
                $html .= '<span class="mpc-main-label-text">Main</span>';
                $html .= '</label>';
                $html .= '</div>';

                $html .= '</div>';
                
                $html .= renderManageCategoryTree($categories, $cat['id'], $level + 1);
            }
        }
        return $html;
    }
}
?>
<div class="modal-overlay" id="managePostCategoriesModal">
    <div class="modal-content" style="max-width: 520px; width: 92%;">
        <div class="modal-header">
            <h3 class="modal-title" style="display: flex; align-items: center; gap: 8px;">
                <i class="fas fa-tags" style="color: #2563eb;"></i> 
                <span>ক্যাটাগরি ম্যানেজ করুন (Categories)</span>
            </h3>
            <button type="button" class="modal-close" onclick="closeManagePostCategoriesModal()">
                <i class="fas fa-times"></i>
            </button>
        </div>
        <div class="modal-body" style="padding: 20px;">
            <input type="hidden" id="mpc_post_id" value="">
            
            <!-- Article Title Preview -->
            <div style="margin-bottom: 16px; padding: 10px 14px; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px;">
                <div style="font-size: 11px; font-weight: 700; color: #64748b; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 4px;">
                    <i class="far fa-file-alt"></i> আর্টিকেল শিরোনাম
                </div>
                <div id="mpc_post_title" style="font-size: 14px; font-weight: 700; color: #0f172a; line-height: 1.4;">
                    Loading title...
                </div>
            </div>

            <!-- Search Filter Input -->
            <div style="position: relative; margin-bottom: 12px;">
                <i class="fas fa-search" style="position: absolute; left: 12px; top: 50%; transform: translateY(-50%); color: #94a3b8; font-size: 13px; pointer-events: none;"></i>
                <input type="text" id="mpc_search" placeholder="ক্যাটাগরি খুঁজুন (Search category)..." class="modal-input" oninput="filterMpcCategories()" style="padding-left: 36px; height: 38px; font-size: 13px; width: 100%;">
            </div>

            <div style="display: flex; justify-content: space-between; align-items: center; font-size: 11px; color: #64748b; margin-bottom: 8px; padding: 0 4px;">
                <span><i class="fas fa-check-circle" style="color: #2563eb;"></i> একটি ক্যাটাগরি নির্বাচন করুন (Single Selection)</span>
                <span><i class="fas fa-sitemap" style="color: #ea580c;"></i> সাব-ক্যাটাগরির প্যারেন্ট স্বয়ংক্রিয় যুক্ত হবে</span>
            </div>

            <!-- Categories Tree Container -->
            <div id="mpc_tree_container" style="max-height: 280px; overflow-y: auto; border: 1px solid #cbd5e1; border-radius: 8px; padding: 6px; background: #ffffff; display: flex; flex-direction: column;">
                <div id="mpc_loading" style="text-align: center; color: #64748b; padding: 30px;">
                    <i class="fas fa-spinner fa-spin" style="font-size: 18px; color: #2563eb;"></i>
                    <div style="margin-top: 8px; font-size: 13px;">ক্যাটাগরি তালিকা লোড হচ্ছে...</div>
                </div>
                <div id="mpc_tree_list" style="display: none;">
                    <?= renderManageCategoryTree($data['allCategories'] ?? []) ?>
                </div>
            </div>
        </div>
        <div class="modal-footer" style="background: #f8fafc; border-top: 1px solid #e2e8f0; display: flex; justify-content: space-between; align-items: center; padding: 14px 20px;">
            <button type="button" class="btn-explorer btn-explorer-secondary" onclick="closeManagePostCategoriesModal()">বাতিল (Cancel)</button>
            <button type="button" id="mpc_save_btn" class="btn-explorer btn-explorer-primary" onclick="savePostCategories()" style="background: #2563eb; border-color: #2563eb; display: inline-flex; align-items: center; gap: 6px;">
                <i class="fas fa-save"></i> <span>সেভ করুন (Save Changes)</span>
            </button>
        </div>
    </div>
</div>

<!-- SortableJS library for Drag & Drop in Organizer Modal and Sidebar -->
<script src="<?= URLROOT ?>/public/js/Sortable.min.js"></script>
<script>window.Sortable || document.write('<script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.2/Sortable.min.js"><\/script>')</script>

<!-- Modal: Organize Folder Hierarchy (Drag & Drop) -->
<?php
if (!function_exists('renderOrganizeCategoryTree')) {
    function renderOrganizeCategoryTree($categories, $postCountMap = [], $parentId = null, $level = 0) {
        $branch = [];
        foreach ($categories as $cat) {
            $catParent = $cat['parent_id'] ? (int)$cat['parent_id'] : null;
            $filterParent = $parentId ? (int)$parentId : null;
            if ($catParent === $filterParent) {
                $branch[] = $cat;
            }
        }
        
        $html = '';
        foreach ($branch as $cat) {
            $catId = (int)$cat['id'];
            $postCount = (int)($postCountMap[$catId] ?? 0);
            
            // Check if this category has subcategories
            $hasChildren = false;
            foreach ($categories as $sub) {
                if ($sub['parent_id'] && (int)$sub['parent_id'] === $catId) {
                    $hasChildren = true;
                    break;
                }
            }
            
            $isRoot = empty($cat['parent_id']);
            
            $html .= '<li class="organize-item" data-cat-id="' . $catId . '" data-name="' . htmlspecialchars(mb_strtolower($cat['name'], 'UTF-8')) . '">';
            $html .= '<div class="organize-item-card">';
            
            // Drag handle
            $html .= '<span class="organize-drag-handle" title="টেনে অন্য ফোল্ডারে বা মূল স্তরে রাখুন"><i class="fas fa-grip-vertical"></i></span>';
            
            // Toggle chevron (if has subfolders)
            if ($hasChildren) {
                $html .= '<button type="button" class="organize-toggle-btn" onclick="toggleOrganizeBranch(this)" title="সাব-ফোল্ডার তালিকা"><i class="fas fa-chevron-down"></i></button>';
            } else {
                $html .= '<span class="organize-toggle-spacer"></span>';
            }
            
            // Folder Icon + Name
            $html .= '<div class="organize-cat-info">';
            $html .= '<i class="fas fa-folder' . ($hasChildren ? '-open' : '') . ' organize-cat-icon ' . ($isRoot ? 'root-cat' : 'sub-cat') . '"></i>';
            $html .= '<span class="organize-cat-title" title="' . htmlspecialchars($cat['name']) . '">' . htmlspecialchars($cat['name']) . '</span>';
            $html .= '</div>';
            
            // Badge & Actions
            $html .= '<div class="organize-item-meta">';
            $html .= '<span class="organize-post-badge" title="মোট পোস্ট"><i class="far fa-file-alt"></i> ' . $postCount . '</span>';

            // Directional Action Buttons: Up, Down, Sub-folder (Indent Right), Outdent (Left / Make Root)
            $html .= '<div class="organize-btn-group">';
            $html .= '<button type="button" class="organize-nav-btn" onclick="moveOrganizeItem(this, \'up\')" title="উপরে নিন"><i class="fas fa-arrow-up"></i></button>';
            $html .= '<button type="button" class="organize-nav-btn" onclick="moveOrganizeItem(this, \'down\')" title="নিচে নিন"><i class="fas fa-arrow-down"></i></button>';
            $html .= '<button type="button" class="organize-nav-btn" onclick="moveOrganizeItem(this, \'in\')" title="উপরের ফোল্ডারের ভেতর (ডানে) সাব-ফোল্ডার করুন"><i class="fas fa-arrow-right"></i></button>';
            $html .= '<button type="button" class="organize-nav-btn" onclick="moveOrganizeItem(this, \'out\')" title="এক স্তর বাহিরে (বামে) আনুন" ' . ($isRoot ? 'disabled' : '') . '><i class="fas fa-arrow-left"></i></button>';
            $html .= '</div>';
            
            // If subfolder, show "Make Main Folder" quick button
            if (!$isRoot) {
                $html .= '<button type="button" class="organize-btn-make-root" onclick="makeFolderRoot(' . $catId . ', \'' . htmlspecialchars(addslashes($cat['name'])) . '\')" title="সরাসরি মূল স্তরে নিয়ে মেইন ফোল্ডার করুন">';
                $html .= '<i class="fas fa-level-up-alt"></i> <span>মূল স্তর</span>';
                $html .= '</button>';
            }
            $html .= '</div>'; // organize-item-meta
            
            $html .= '</div>'; // organize-item-card
            
            // Sub-list container
            $html .= '<ul class="organize-tree-list sub-list" data-parent-id="' . $catId . '">';
            if ($hasChildren) {
                $html .= renderOrganizeCategoryTree($categories, $postCountMap, $catId, $level + 1);
            }
            $html .= '</ul>';
            
            $html .= '</li>';
        }
        return $html;
    }
}
?>

<div class="modal-overlay" id="folderOrganizeModal">
    <div class="modal-content folder-organize-modal-content">
        <div class="modal-header" style="padding: 16px 20px; border-bottom: 1px solid #e2e8f0; display: flex; align-items: center; justify-content: space-between;">
            <div style="display: flex; align-items: center; gap: 12px;">
                <div style="width: 38px; height: 38px; border-radius: 10px; background: #e0e7ff; color: #4338ca; display: flex; align-items: center; justify-content: center; font-size: 18px;">
                    <i class="fas fa-sitemap"></i>
                </div>
                <div>
                    <h3 class="modal-title" style="margin: 0; font-size: 16px; font-weight: 700; color: #0f172a;">
                        ফোল্ডার ও সাব-ফোল্ডার অর্গানাইজার (বাটন ও ড্র্যাগ কন্ট্রোল)
                    </h3>
                    <p style="margin: 2px 0 0 0; font-size: 12px; color: #64748b;">
                        বাটন (<i class="fas fa-arrow-up"></i> উপরে, <i class="fas fa-arrow-down"></i> নিচে, <i class="fas fa-arrow-right"></i> সাব-ফোল্ডার, <i class="fas fa-arrow-left"></i> বাহিরে) ক্লিক করে সহজে ফোল্ডার সাজান অথবা ড্র্যাগ করুন।
                    </p>
                </div>
            </div>
            <button type="button" class="modal-close" onclick="closeFolderOrganizeModal()">
                <i class="fas fa-times"></i>
            </button>
        </div>
        
        <div class="modal-body" style="padding: 16px 20px; overflow-y: auto; max-height: 72vh;">
            <!-- Control bar: Search + Expand/Collapse + Status -->
            <div class="organize-control-bar">
                <div class="organize-search-wrap">
                    <i class="fas fa-search organize-search-icon"></i>
                    <input type="text" id="organizeFolderSearch" placeholder="ফোল্ডার খুঁজুন (Search folder)..." class="organize-search-input" oninput="filterOrganizeFolders(this.value)">
                </div>
                <div class="organize-actions-wrap">
                    <button type="button" class="btn-organize-tool" onclick="expandAllOrganizeFolders()" title="সব ফোল্ডার প্রসারিত করুন">
                        <i class="fas fa-folder-open"></i> Expand All
                    </button>
                    <button type="button" class="btn-organize-tool" onclick="collapseAllOrganizeFolders()" title="সব ফোল্ডার গুটিয়ে নিন">
                        <i class="fas fa-folder"></i> Collapse All
                    </button>
                    <span id="organizeSaveStatus" class="organize-status-pill" style="display: none;">
                        <i class="fas fa-check-circle"></i> সংরক্ষিত
                    </span>
                </div>
            </div>

            <!-- Root Dropzone Notice & Canvas -->
            <div class="organize-canvas-box">
                <div class="organize-root-banner">
                    <div style="display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 8px;">
                        <div style="display: flex; align-items: center; gap: 8px;">
                            <i class="fas fa-home" style="color: #2563eb; font-size: 15px;"></i>
                            <span style="font-weight: 700; font-size: 13px; color: #1e293b;">মূল স্তর (Root / Main Folders)</span>
                        </div>
                        <span class="organize-tip-tag"><i class="fas fa-arrow-down"></i> নিচে ড্রপ করলে ফোল্ডারটি সরাসরি মেইন ফোল্ডার হবে</span>
                    </div>
                </div>

                <!-- Tree Root List -->
                <ul class="organize-tree-list root-list" id="organize-root-list" data-parent-id="">
                    <?= renderOrganizeCategoryTree($data['allCategories'] ?? [], $data['postCountMap'] ?? [], null, 0) ?>
                </ul>
            </div>
        </div>
        
        <div class="modal-footer" style="background: #f8fafc; border-top: 1px solid #e2e8f0; display: flex; justify-content: space-between; align-items: center; padding: 12px 20px;">
            <div style="font-size: 12px; color: #64748b; display: flex; align-items: center; gap: 6px;">
                <i class="fas fa-link" style="color: #10b981;"></i>
                <span>সাব-ফোল্ডারের সমস্ত পোস্ট স্বয়ংক্রিয়ভাবে মেইন ফোল্ডারের সাথে লিংক হবে।</span>
            </div>
            <button type="button" class="btn-explorer btn-explorer-primary" onclick="closeFolderOrganizeModal()" style="padding: 7px 20px; font-size: 13px; background: #2563eb; border-color: #2563eb;">
                <i class="fas fa-check"></i> <span>সম্পন্ন (Done)</span>
            </button>
        </div>
    </div>
</div>

<style>
/* Right Edge Dock Buttons (1:3 Aspect Ratio) */
.qv-dock-btn {
    width: 36px;
    height: 108px;
    border-radius: 12px 0 0 12px;
    border: none;
    border-right: none;
    cursor: pointer;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    gap: 8px;
    transition: all 0.22s cubic-bezier(0.16, 1, 0.3, 1);
    outline: none;
    user-select: none;
    padding: 0;
    box-shadow: -4px 4px 16px rgba(0, 0, 0, 0.2);
}
.qv-dock-btn:hover {
    width: 44px;
    box-shadow: -6px 6px 22px rgba(0, 0, 0, 0.3);
}
.qv-dock-btn-primary {
    background: linear-gradient(180deg, #2563eb, #1d4ed8);
    color: #ffffff;
    box-shadow: -4px 4px 18px rgba(37, 99, 235, 0.42);
}
.qv-dock-btn-primary:hover {
    box-shadow: -6px 6px 24px rgba(37, 99, 235, 0.6);
}
.qv-dock-btn-toc {
    background: linear-gradient(180deg, #059669, #047857);
    color: #ffffff;
    box-shadow: -4px 4px 18px rgba(5, 150, 105, 0.42);
}
.qv-dock-btn-toc:hover {
    box-shadow: -6px 6px 24px rgba(5, 150, 105, 0.6);
}
.qv-dock-btn-scroll {
    background: linear-gradient(180deg, #9333ea, #7e22ce);
    color: #ffffff;
    box-shadow: -4px 4px 18px rgba(147, 51, 234, 0.42);
}
.qv-dock-btn-scroll:hover {
    box-shadow: -6px 6px 24px rgba(147, 51, 234, 0.6);
}
.qv-dock-btn-scroll.is-scrolling {
    background: linear-gradient(180deg, #ea580c, #c2410c);
    box-shadow: -4px 4px 20px rgba(234, 88, 12, 0.55);
}
@keyframes floatPulse {
    from { opacity: 0.6; transform: scale(0.9); }
    to { opacity: 1; transform: scale(1.15); }
}
#quickViewTocContent {
    background: #f8fafc;
    border: 1px solid #e2e8f0;
    border-radius: 10px;
    padding: 12px 14px;
    max-height: 380px;
    overflow-y: auto;
    font-family: 'Hind Siliguri', 'Noto Serif Bengali', sans-serif !important;
    font-size: 13px;
    line-height: 1.6;
}
#quickViewTocContent::-webkit-scrollbar {
    width: 5px;
}
#quickViewTocContent::-webkit-scrollbar-thumb {
    background: #cbd5e1;
    border-radius: 4px;
}
#quickViewTocContent .toc-list {
    list-style: none !important;
    padding-left: 0 !important;
    margin: 0 !important;
    display: flex;
    flex-direction: column;
    gap: 4px;
}
#quickViewTocContent .toc-item {
    list-style: none !important;
}
#quickViewTocContent .toc-item a {
    text-decoration: none;
    color: #334155;
    font-weight: 600;
    display: flex;
    align-items: flex-start;
    gap: 7px;
    transition: all 0.15s ease;
    padding: 5px 8px;
    border-radius: 6px;
    width: 100%;
}
#quickViewTocContent .toc-item a:hover {
    color: #059669;
    background: #ecfdf5;
}
#quickViewTocContent .toc-number {
    color: #059669;
    font-weight: 700;
    flex-shrink: 0;
}
#quickViewTocContent .toc-h3 {
    padding-left: 14px !important;
}
#quickViewTocContent .toc-h3 a {
    font-size: 12.5px;
    font-weight: 500;
}
#quickViewTocContent .toc-h4 {
    padding-left: 26px !important;
}
#quickViewTocContent .toc-h4 a {
    font-size: 11.5px;
    font-weight: 400;
    color: #64748b;
}
@keyframes qvMenuSlideUp {
    from {
        opacity: 0;
        transform: translateY(14px) scale(0.96);
    }
    to {
        opacity: 1;
        transform: translateY(0) scale(1);
    }
}
@keyframes qvMenuSlideLeft {
    from {
        opacity: 0;
        transform: translateX(20px) scale(0.96);
    }
    to {
        opacity: 1;
        transform: translateX(0) scale(1);
    }
}
/* Organize Folders Modal Styles */
.folder-organize-modal-content {
    max-width: 840px !important;
    width: 95% !important;
    border-radius: 14px !important;
    box-shadow: 0 25px 50px -12px rgba(15, 23, 42, 0.25) !important;
    overflow: hidden;
}
.organize-control-bar {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    margin-bottom: 12px;
    flex-wrap: wrap;
}
.organize-search-wrap {
    position: relative;
    flex: 1;
    min-width: 220px;
}
.organize-search-icon {
    position: absolute;
    left: 12px;
    top: 50%;
    transform: translateY(-50%);
    color: #94a3b8;
    font-size: 13px;
    pointer-events: none;
}
.organize-search-input {
    width: 100%;
    padding: 7px 12px 7px 34px;
    border: 1px solid #cbd5e1;
    border-radius: 8px;
    font-size: 13px;
    outline: none;
    background: #ffffff;
    box-sizing: border-box;
    transition: all 0.2s;
}
.organize-search-input:focus {
    border-color: #2563eb;
    box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.12);
}
.organize-actions-wrap {
    display: flex;
    align-items: center;
    gap: 8px;
}
.btn-organize-tool {
    padding: 6px 12px;
    font-size: 12px;
    font-weight: 500;
    border: 1px solid #cbd5e1;
    background: #ffffff;
    color: #475569;
    border-radius: 6px;
    cursor: pointer;
    transition: all 0.2s;
    display: inline-flex;
    align-items: center;
    gap: 6px;
}
.btn-organize-tool:hover {
    background: #f1f5f9;
    border-color: #94a3b8;
    color: #0f172a;
}
.organize-status-pill {
    padding: 4px 10px;
    font-size: 11px;
    font-weight: 600;
    border-radius: 999px;
    display: inline-flex;
    align-items: center;
    gap: 5px;
    transition: all 0.2s;
}
.organize-canvas-box {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 10px;
    padding: 12px;
    min-height: 280px;
    box-sizing: border-box;
}
.organize-root-banner {
    background: #f8fafc;
    border: 1px solid #e2e8f0;
    border-radius: 8px;
    padding: 9px 12px;
    margin-bottom: 10px;
}
.organize-tip-tag {
    font-size: 11px;
    color: #2563eb;
    background: #eff6ff;
    padding: 2px 8px;
    border-radius: 6px;
    font-weight: 500;
    display: inline-flex;
    align-items: center;
    gap: 4px;
}
.organize-tree-list {
    list-style: none;
    margin: 0;
    padding: 0;
    min-height: 12px;
}
.organize-tree-list.sub-list {
    margin-left: 24px;
    padding-left: 8px;
    border-left: 2px dashed #e2e8f0;
    transition: all 0.2s;
}
.organize-item {
    list-style: none;
    margin: 5px 0;
    position: relative;
}
.organize-item-card {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 7px 12px;
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 8px;
    transition: all 0.15s ease;
}
.organize-item-card:hover {
    border-color: #cbd5e1;
    background: #f8fafc;
}
.organize-drag-handle {
    cursor: grab;
    color: #94a3b8;
    padding: 3px 5px;
    border-radius: 4px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    transition: all 0.15s;
    font-size: 13px;
    user-select: none;
}
.organize-drag-handle:hover {
    color: #2563eb;
    background: #eff6ff;
}
.organize-toggle-btn {
    width: 22px;
    height: 22px;
    border: none;
    background: #f1f5f9;
    color: #64748b;
    border-radius: 4px;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 10px;
    transition: all 0.2s;
    padding: 0;
}
.organize-toggle-btn:hover {
    background: #e2e8f0;
    color: #0f172a;
}
.organize-toggle-btn.collapsed i {
    transform: rotate(-90deg);
}
.organize-toggle-spacer {
    width: 22px;
    height: 22px;
    display: inline-block;
}
.organize-cat-info {
    display: flex;
    align-items: center;
    gap: 8px;
    flex: 1;
    min-width: 0;
}
.organize-cat-icon {
    font-size: 14px;
    flex-shrink: 0;
}
.organize-cat-icon.root-cat {
    color: #2563eb;
}
.organize-cat-icon.sub-cat {
    color: #f59e0b;
}
.organize-cat-title {
    font-size: 13px;
    font-weight: 600;
    color: #1e293b;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}
.organize-item-meta {
    display: flex;
    align-items: center;
    gap: 8px;
    flex-shrink: 0;
}
.organize-btn-group {
    display: inline-flex;
    align-items: center;
    background: #f8fafc;
    border: 1px solid #cbd5e1;
    border-radius: 6px;
    padding: 2px;
    gap: 2px;
}
.organize-nav-btn {
    width: 26px;
    height: 24px;
    border: none;
    background: transparent;
    color: #475569;
    border-radius: 4px;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 11px;
    transition: all 0.15s ease;
    padding: 0;
}
.organize-nav-btn:hover:not(:disabled) {
    background: #2563eb;
    color: #ffffff;
}
.organize-nav-btn:disabled {
    opacity: 0.3;
    cursor: not-allowed;
}
.organize-post-badge {
    font-size: 11px;
    color: #64748b;
    background: #f1f5f9;
    padding: 2px 7px;
    border-radius: 6px;
    display: inline-flex;
    align-items: center;
    gap: 4px;
    font-weight: 500;
}
.organize-btn-make-root {
    padding: 3px 8px;
    font-size: 11px;
    font-weight: 600;
    border: 1px solid #cbd5e1;
    background: #ffffff;
    color: #4338ca;
    border-radius: 6px;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    gap: 4px;
    transition: all 0.15s;
}
.organize-btn-make-root:hover {
    background: #e0e7ff;
    border-color: #a5b4fc;
    color: #3730a3;
}
.organize-ghost {
    opacity: 0.45;
    background: #e0e7ff !important;
    border: 2px dashed #6366f1 !important;
    border-radius: 8px;
}
.organize-chosen {
    background: #f0fdf4 !important;
    border-color: #22c55e !important;
}
.organize-dragging {
    opacity: 0.95;
    transform: scale(1.01);
    box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
}

/* While dragging anywhere in the organizer */
body.organize-drag-active .organize-tree-list.sub-list {
    min-height: 24px;
}
body.organize-drag-active .organize-tree-list.sub-list:empty {
    min-height: 42px;
    border: 2px dashed #93c5fd;
    border-radius: 8px;
    margin: 6px 0 8px 24px;
    background: #eff6ff;
    display: flex;
    align-items: center;
    justify-content: center;
}
body.organize-drag-active .organize-tree-list.sub-list:empty::after {
    content: "📁 এখানে ছেড়ে এই ফোল্ডারের সাব-ফোল্ডার বানান";
    font-size: 11px;
    font-weight: 600;
    color: #2563eb;
    pointer-events: none;
}
body.organize-drag-active #organize-root-list {
    background: #f0fdf4;
    border: 2px dashed #86efac;
    border-radius: 8px;
    padding: 8px;
    min-height: 60px;
}
</style>

<script>
    let availablePosts = [];
    
    // Toast Notification Utility
    function showAdminToast(message, type = 'success') {
        let toast = document.getElementById('admin-floating-toast');
        if (!toast) {
            toast = document.createElement('div');
            toast.id = 'admin-floating-toast';
            document.body.appendChild(toast);
        }
        toast.style.cssText = `
            position: fixed;
            bottom: 25px;
            right: 25px;
            padding: 12px 20px;
            background: ${type === 'success' ? '#10b981' : '#ef4444'};
            color: white;
            border-radius: 10px;
            font-weight: 600;
            font-size: 14px;
            box-shadow: 0 10px 25px -5px rgba(0,0,0,0.2);
            z-index: 100000;
            display: flex;
            align-items: center;
            gap: 8px;
            transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1);
            transform: translateY(20px);
            opacity: 0;
        `;
        toast.innerHTML = `<i class="fas fa-${type === 'success' ? 'check-circle' : 'exclamation-triangle'}"></i> <span>${message}</span>`;
        requestAnimationFrame(() => {
            toast.style.transform = 'translateY(0)';
            toast.style.opacity = '1';
        });
        setTimeout(() => {
            toast.style.transform = 'translateY(20px)';
            toast.style.opacity = '0';
        }, 3200);
    }

    function escapeHtml(text) {
        if (!text) return '';
        const div = document.createElement('div');
        div.textContent = text;
        return div.innerHTML;
    }

    // ==========================================
    // Modal: Organize Folder Hierarchy Functions
    // ==========================================
    let organizeSortableInstances = [];
    window.organizeHierarchyChanged = false;

    function openFolderOrganizeModal() {
        const modal = document.getElementById('folderOrganizeModal');
        if (!modal) return;
        modal.classList.add('show');
        window.organizeHierarchyChanged = false;
        const searchInput = document.getElementById('organizeFolderSearch');
        if (searchInput) searchInput.value = '';
        filterOrganizeFolders('');
        setTimeout(() => {
            initOrganizeSortables();
        }, 80);
    }

    function closeFolderOrganizeModal() {
        const modal = document.getElementById('folderOrganizeModal');
        if (modal) {
            modal.classList.remove('show');
        }
        if (window.organizeHierarchyChanged) {
            window.location.reload();
        }
    }

    function initOrganizeSortables() {
        organizeSortableInstances.forEach(inst => {
            try { inst.destroy(); } catch (e) {}
        });
        organizeSortableInstances = [];

        if (typeof Sortable === 'undefined') {
            console.warn('SortableJS is not loaded.');
            return;
        }

        const lists = document.querySelectorAll('#organize-root-list, .organize-tree-list.sub-list');
        lists.forEach(ul => {
            const inst = Sortable.create(ul, {
                group: {
                    name: 'organize-tree-group',
                    pull: true,
                    put: function(to, from, dragEl) {
                        const dragId = parseInt(dragEl.dataset.catId);
                        const toParentId = to.el.dataset.parentId ? parseInt(to.el.dataset.parentId) : null;
                        if (!toParentId) return true; // Dropping to root is always allowed!
                        if (toParentId === dragId) return false;
                        if (isCategoryDescendant(toParentId, dragId)) return false;
                        return true;
                    }
                },
                animation: 160,
                handle: '.organize-drag-handle',
                draggable: '.organize-item',
                ghostClass: 'organize-ghost',
                chosenClass: 'organize-chosen',
                dragClass: 'organize-dragging',
                fallbackOnBody: true,
                swapThreshold: 0.65,
                emptyInsertThreshold: 25,
                invertSwap: true,
                onStart: function() {
                    document.body.classList.add('organize-drag-active');
                },
                onEnd: function(evt) {
                    document.body.classList.remove('organize-drag-active');
                    handleOrganizeDrop(evt);
                }
            });
            organizeSortableInstances.push(inst);
        });
    }

    function isCategoryDescendant(targetParentId, draggedId) {
        if (!targetParentId || !draggedId) return false;
        if (targetParentId === draggedId) return true;
        const draggedItem = document.querySelector(`.organize-item[data-cat-id="${draggedId}"]`);
        if (!draggedItem) return false;
        const targetInside = draggedItem.querySelector(`.organize-tree-list[data-parent-id="${targetParentId}"], .organize-item[data-cat-id="${targetParentId}"]`);
        return !!targetInside;
    }

    function handleOrganizeDrop(evt) {
        const itemEl = evt.item;
        const toList = evt.to;
        const fromList = evt.from;
        
        const catId = parseInt(itemEl.dataset.catId);
        const newParentId = toList.dataset.parentId ? parseInt(toList.dataset.parentId) : null;
        const oldParentId = fromList.dataset.parentId ? parseInt(fromList.dataset.parentId) : null;
        
        const siblingItems = toList.querySelectorAll(':scope > .organize-item[data-cat-id]');
        const siblingIds = Array.from(siblingItems).map(el => parseInt(el.dataset.catId)).filter(Boolean);
        
        if (newParentId === oldParentId && evt.oldIndex === evt.newIndex) {
            return;
        }
        
        executeCategoryMove(catId, newParentId, siblingIds, itemEl);
    }

    function executeCategoryMove(catId, newParentId, siblingIds, itemEl) {
        const statusPill = document.getElementById('organizeSaveStatus');
        if (statusPill) {
            statusPill.style.display = 'inline-flex';
            statusPill.style.background = '#fef3c7';
            statusPill.style.color = '#92400e';
            statusPill.style.borderColor = '#fde68a';
            statusPill.innerHTML = '<i class="fas fa-spinner fa-spin"></i> সেভ ও সিঙ্ক হচ্ছে...';
        }

        fetch('<?= URLROOT ?>/admin/move_and_reorder_category', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            },
            body: JSON.stringify({
                id: catId,
                parent_id: newParentId,
                sibling_ids: siblingIds
            })
        })
        .then(r => r.json())
        .then(data => {
            if (data.status === 'success' || data.success) {
                window.organizeHierarchyChanged = true;
                if (statusPill) {
                    statusPill.style.background = '#dcfce7';
                    statusPill.style.color = '#15803d';
                    statusPill.style.borderColor = '#bbf7d0';
                    statusPill.innerHTML = '<i class="fas fa-check-circle"></i> সফলভাবে সংরক্ষিত ও সিঙ্ক হয়েছে';
                    setTimeout(() => {
                        statusPill.style.display = 'none';
                    }, 3500);
                }
                showAdminToast(data.message || 'ফোল্ডার সাজানো এবং পোস্টগুলো সফলভাবে সিঙ্ক হয়েছে!', 'success');
                
                // Update UI of the moved item
                if (itemEl) {
                    const meta = itemEl.querySelector('.organize-item-meta');
                    let makeRootBtn = meta ? meta.querySelector('.organize-btn-make-root') : null;
                    const catName = itemEl.querySelector('.organize-cat-title')?.textContent || '';
                    const outBtn = meta ? meta.querySelector('.organize-nav-btn[onclick*="\'out\'"]') : null;
                    
                    if (newParentId === null || newParentId === '') {
                        if (makeRootBtn) makeRootBtn.remove();
                        if (outBtn) outBtn.disabled = true;
                        const icon = itemEl.querySelector('.organize-cat-icon');
                        if (icon) {
                            icon.classList.remove('sub-cat');
                            icon.classList.add('root-cat');
                        }
                    } else {
                        if (outBtn) outBtn.disabled = false;
                        if (!makeRootBtn && meta) {
                            const newBtn = document.createElement('button');
                            newBtn.type = 'button';
                            newBtn.className = 'organize-btn-make-root';
                            newBtn.title = 'সরাসরি মূল স্তরে নিয়ে মেইন ফোল্ডার করুন';
                            newBtn.onclick = function() { makeFolderRoot(catId, catName); };
                            newBtn.innerHTML = '<i class="fas fa-level-up-alt"></i> <span>মূল স্তর</span>';
                            meta.appendChild(newBtn);
                        }
                        const icon = itemEl.querySelector('.organize-cat-icon');
                        if (icon) {
                            icon.classList.remove('root-cat');
                            icon.classList.add('sub-cat');
                        }
                    }
                }
                
                setTimeout(initOrganizeSortables, 100);
            } else {
                alert(data.message || 'ফোল্ডার স্থানান্তরে সমস্যা হয়েছে');
                if (statusPill) statusPill.style.display = 'none';
                window.location.reload();
            }
        })
        .catch(err => {
            console.error('Move error:', err);
            alert('কানেকশন সমস্যা হয়েছে। আবার চেষ্টা করুন।');
            if (statusPill) statusPill.style.display = 'none';
        });
    }

    function moveOrganizeItem(btn, direction) {
        const itemEl = btn.closest('.organize-item');
        if (!itemEl) return;
        const currentList = itemEl.parentElement; // UL
        if (!currentList) return;
        
        const catId = parseInt(itemEl.dataset.catId);
        let targetList = currentList;
        let newParentId = currentList.dataset.parentId ? parseInt(currentList.dataset.parentId) : null;
        
        if (direction === 'up') {
            const prevSibling = itemEl.previousElementSibling;
            if (prevSibling && prevSibling.classList.contains('organize-item')) {
                currentList.insertBefore(itemEl, prevSibling);
            } else {
                return; // Already at top of list
            }
        } else if (direction === 'down') {
            const nextSibling = itemEl.nextElementSibling;
            if (nextSibling && nextSibling.classList.contains('organize-item')) {
                currentList.insertBefore(itemEl, nextSibling.nextElementSibling);
            } else {
                return; // Already at bottom of list
            }
        } else if (direction === 'in') {
            // Indent into the previous sibling folder as its sub-folder
            const prevSibling = itemEl.previousElementSibling;
            if (!prevSibling || !prevSibling.classList.contains('organize-item')) {
                showAdminToast('সাব-ফোল্ডার বানানোর জন্য উপরে কোনো ফোল্ডার পাওয়া যায়নি। প্রথমে ফোল্ডারটিকে কোনো ফোল্ডারের নিচে আনুন।', 'error');
                return;
            }
            
            let subList = prevSibling.querySelector(':scope > .organize-tree-list.sub-list');
            if (!subList) {
                subList = document.createElement('ul');
                subList.className = 'organize-tree-list sub-list';
                subList.dataset.parentId = prevSibling.dataset.catId;
                prevSibling.appendChild(subList);
            }
            
            // Expand the folder if collapsed
            const toggleBtn = prevSibling.querySelector(':scope > .organize-item-card .organize-toggle-btn');
            if (toggleBtn) {
                toggleBtn.classList.remove('collapsed');
            } else {
                // If it previously had a spacer, turn spacer into toggle button
                const spacer = prevSibling.querySelector(':scope > .organize-item-card .organize-toggle-spacer');
                if (spacer) {
                    const newToggle = document.createElement('button');
                    newToggle.type = 'button';
                    newToggle.className = 'organize-toggle-btn';
                    newToggle.onclick = function() { toggleOrganizeBranch(this); };
                    newToggle.title = 'সাব-ফোল্ডার তালিকা';
                    newToggle.innerHTML = '<i class="fas fa-chevron-down"></i>';
                    spacer.replaceWith(newToggle);
                }
            }
            subList.style.display = '';
            
            targetList = subList;
            newParentId = parseInt(prevSibling.dataset.catId);
            targetList.appendChild(itemEl);
        } else if (direction === 'out') {
            // Outdent: move out to parent list (left)
            const parentItem = currentList.closest('.organize-item');
            if (!parentItem) {
                // Already at root
                return;
            }
            const grandParentList = parentItem.parentElement; // UL of the parent
            if (!grandParentList) return;
            
            targetList = grandParentList;
            newParentId = grandParentList.dataset.parentId ? parseInt(grandParentList.dataset.parentId) : null;
            // Place right after the parent item
            grandParentList.insertBefore(itemEl, parentItem.nextElementSibling);
        }
        
        const siblingItems = targetList.querySelectorAll(':scope > .organize-item[data-cat-id]');
        const siblingIds = Array.from(siblingItems).map(el => parseInt(el.dataset.catId)).filter(Boolean);
        
        executeCategoryMove(catId, newParentId, siblingIds, itemEl);
    }

    function makeFolderRoot(catId, catName) {
        if (!confirm(`আপনি কি "${catName}" ফোল্ডারটিকে মূল স্তর (Main Folder) বানাতে চান?\n\nএর ফলে এর পোস্টসমূহ পূর্বের প্যারেন্ট ফোল্ডার থেকে পৃথক হয়ে এই ফোল্ডারের অধীনে থাকবে।`)) {
            return;
        }
        
        const itemEl = document.querySelector(`.organize-item[data-cat-id="${catId}"]`);
        const rootList = document.getElementById('organize-root-list');
        if (itemEl && rootList) {
            rootList.appendChild(itemEl);
        }
        
        const siblingItems = rootList.querySelectorAll(':scope > .organize-item[data-cat-id]');
        const siblingIds = Array.from(siblingItems).map(el => parseInt(el.dataset.catId)).filter(Boolean);
        
        executeCategoryMove(catId, null, siblingIds, itemEl);
    }

    function toggleOrganizeBranch(btn) {
        const item = btn.closest('.organize-item');
        if (!item) return;
        const subList = item.querySelector(':scope > .organize-tree-list.sub-list');
        if (!subList) return;
        
        const isCollapsed = btn.classList.toggle('collapsed');
        subList.style.display = isCollapsed ? 'none' : '';
    }

    function expandAllOrganizeFolders() {
        document.querySelectorAll('.organize-toggle-btn').forEach(btn => {
            btn.classList.remove('collapsed');
        });
        document.querySelectorAll('.organize-tree-list.sub-list').forEach(list => {
            list.style.display = '';
        });
    }

    function collapseAllOrganizeFolders() {
        document.querySelectorAll('.organize-toggle-btn').forEach(btn => {
            btn.classList.add('collapsed');
        });
        document.querySelectorAll('.organize-tree-list.sub-list').forEach(list => {
            list.style.display = 'none';
        });
    }

    function filterOrganizeFolders(keyword) {
        keyword = (keyword || '').toLowerCase().trim();
        const items = document.querySelectorAll('.organize-item');
        if (!keyword) {
            items.forEach(it => it.style.display = '');
            return;
        }
        items.forEach(it => {
            const name = it.dataset.name || '';
            if (name.includes(keyword)) {
                it.style.display = '';
                let parent = it.parentElement.closest('.organize-item');
                while (parent) {
                    parent.style.display = '';
                    const toggle = parent.querySelector(':scope > .organize-item-card .organize-toggle-btn');
                    if (toggle) toggle.classList.remove('collapsed');
                    const subList = parent.querySelector(':scope > .organize-tree-list.sub-list');
                    if (subList) subList.style.display = '';
                    parent = parent.parentElement.closest('.organize-item');
                }
            } else {
                const hasMatchingChild = it.querySelector(`.organize-item[data-name*="${keyword}"]`);
                if (hasMatchingChild) {
                    it.style.display = '';
                } else {
                    it.style.display = 'none';
                }
            }
        });
    }

    function syncAllPostCategories(btn) {
        if (!confirm('আপনি কি পূর্ববর্তী সকল পোস্টের ক্যাটাগরি স্বয়ংক্রিয়ভাবে ক্লিন ও সিঙ্ক করতে চান?')) {
            return;
        }

        const originalHtml = btn.innerHTML;
        btn.disabled = true;
        btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> <span>সিঙ্ক হচ্ছে...</span>';

        fetch('<?= URLROOT ?>/admin/sync_all_post_categories', {
            headers: {
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
        .then(res => res.json())
        .then(data => {
            btn.disabled = false;
            btn.innerHTML = originalHtml;
            if (data.success) {
                showAdminToast(data.message, 'success');
                setTimeout(() => {
                    window.location.reload();
                }, 1500);
            } else {
                alert(data.error || 'সিঙ্ক করতে সমস্যা হয়েছে');
            }
        })
        .catch(err => {
            btn.disabled = false;
            btn.innerHTML = originalHtml;
            console.error('Sync AJAX error, redirecting directly:', err);
            window.location.href = '<?= URLROOT ?>/admin/sync_all_post_categories';
        });
    }

    // Modal: Manage Post Categories Functions
    function openManagePostCategoriesModal(postId, postTitle) {
        const modal = document.getElementById('managePostCategoriesModal');
        if (!modal) return;

        document.getElementById('mpc_post_id').value = postId;
        document.getElementById('mpc_post_title').textContent = postTitle || ('Post #' + postId);
        document.getElementById('mpc_search').value = '';
        
        document.querySelectorAll('.mpc-cat-item').forEach(el => el.style.display = 'flex');

        document.getElementById('mpc_loading').style.display = 'block';
        document.getElementById('mpc_tree_list').style.display = 'none';

        document.querySelectorAll('.mpc-checkbox').forEach(cb => cb.checked = false);
        document.querySelectorAll('.mpc-main-badge-wrap').forEach(w => w.style.display = 'none');
        document.querySelectorAll('.mpc-main-radio').forEach(r => r.checked = false);
        document.querySelectorAll('.mpc-main-radio-label').forEach(lbl => {
            lbl.style.background = '#ffffff';
            lbl.style.borderColor = '#cbd5e1';
            lbl.style.color = '#64748b';
            lbl.style.fontWeight = '600';
        });

        modal.classList.add('show');

        fetch('<?= URLROOT ?>/admin/get_post_categories_ajax/' + postId)
            .then(res => res.json())
            .then(data => {
                document.getElementById('mpc_loading').style.display = 'none';
                document.getElementById('mpc_tree_list').style.display = 'block';

                if (data.success) {
                    const assignedIds = data.category_ids || [];
                    const mainId = data.main_category_id;

                    // Strictly select only the post's target main/leaf category
                    const targetId = mainId || (assignedIds.length > 0 ? assignedIds[0] : null);

                    if (targetId) {
                        const cb = document.querySelector(`.mpc-checkbox[value="${targetId}"]`);
                        if (cb) {
                            cb.checked = true;
                            const item = cb.closest('.mpc-cat-item');
                            if (item) {
                                const badgeWrap = item.querySelector('.mpc-main-badge-wrap');
                                if (badgeWrap) badgeWrap.style.display = 'inline-flex';
                                const radio = item.querySelector('.mpc-main-radio');
                                if (radio) {
                                    radio.checked = true;
                                    updateMpcMainLabelStyle(radio);
                                }
                            }
                        }
                    }
                } else {
                    alert(data.error || 'Failed to load post categories');
                }
            })
            .catch(err => {
                console.error('Error fetching categories:', err);
                document.getElementById('mpc_loading').innerHTML = '<div style="color: #ef4444; padding: 20px;">ক্যাটাগরি তথ্য লোড করতে সমস্যা হয়েছে!</div>';
            });
    }

    function closeManagePostCategoriesModal() {
        const modal = document.getElementById('managePostCategoriesModal');
        if (modal) modal.classList.remove('show');
    }

    function handleMpcCheckboxChange(checkbox) {
        const item = checkbox.closest('.mpc-cat-item');
        if (!item) return;
        const badgeWrap = item.querySelector('.mpc-main-badge-wrap');
        const radio = item.querySelector('.mpc-main-radio');

        if (checkbox.checked) {
            // Strictly enforce single category: uncheck all other checkboxes immediately
            document.querySelectorAll('.mpc-checkbox').forEach(cb => {
                if (cb !== checkbox) {
                    cb.checked = false;
                    const otherItem = cb.closest('.mpc-cat-item');
                    if (otherItem) {
                        const otherBadge = otherItem.querySelector('.mpc-main-badge-wrap');
                        if (otherBadge) otherBadge.style.display = 'none';
                        const otherRadio = otherItem.querySelector('.mpc-main-radio');
                        if (otherRadio) otherRadio.checked = false;
                    }
                }
            });

            if (badgeWrap) badgeWrap.style.display = 'inline-flex';
            if (radio) {
                radio.checked = true;
                updateMpcMainLabelStyle(radio);
            }
        } else {
            if (badgeWrap) badgeWrap.style.display = 'none';
            if (radio) radio.checked = false;
            updateMpcMainLabelStyle(null);
        }
    }

    function handleMpcMainRadioChange(radio) {
        updateMpcMainLabelStyle(radio);
    }

    function updateMpcMainLabelStyle(activeRadio) {
        document.querySelectorAll('.mpc-main-radio-label').forEach(lbl => {
            lbl.style.background = '#ffffff';
            lbl.style.borderColor = '#cbd5e1';
            lbl.style.color = '#64748b';
            lbl.style.fontWeight = '600';
        });

        if (activeRadio && activeRadio.checked) {
            const activeLabel = activeRadio.closest('.mpc-main-radio-label');
            if (activeLabel) {
                activeLabel.style.background = '#fff7ed';
                activeLabel.style.borderColor = '#ea580c';
                activeLabel.style.color = '#c2410c';
                activeLabel.style.fontWeight = '800';
            }
        }
    }

    function filterMpcCategories() {
        const q = (document.getElementById('mpc_search').value || '').trim().toLowerCase();
        document.querySelectorAll('.mpc-cat-item').forEach(item => {
            const name = item.getAttribute('data-name') || '';
            if (q === '' || name.includes(q)) {
                item.style.display = 'flex';
            } else {
                item.style.display = 'none';
            }
        });
    }

    function savePostCategories() {
        const postId = document.getElementById('mpc_post_id').value;
        if (!postId) return;

        const checkedBox = document.querySelector('.mpc-checkbox:checked');
        const selectedCategoryId = checkedBox ? parseInt(checkedBox.value) : null;

        const saveBtn = document.getElementById('mpc_save_btn');
        const originalText = saveBtn.innerHTML;
        saveBtn.disabled = true;
        saveBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> সেভ হচ্ছে...';

        fetch('<?= URLROOT ?>/admin/update_post_categories_ajax', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({
                post_id: postId,
                category_ids: selectedCategoryId ? [selectedCategoryId] : [],
                main_category_id: selectedCategoryId
            })
        })
        .then(res => res.json())
        .then(data => {
            saveBtn.disabled = false;
            saveBtn.innerHTML = originalText;

            if (data.success) {
                showAdminToast('ক্যাটাগরি সফলভাবে আপডেট করা হয়েছে!', 'success');
                closeManagePostCategoriesModal();
                updatePostTableCellCategories(postId, data.main_category, data.other_categories, data.category_ids);
            } else {
                alert(data.error || 'Failed to update categories');
            }
        })
        .catch(err => {
            saveBtn.disabled = false;
            saveBtn.innerHTML = originalText;
            console.error('Error saving categories:', err);
            alert('সার্ভারে সেভ করতে সমস্যা হয়েছে।');
        });
    }

    function updatePostTableCellCategories(postId, mainCat, otherCats, categoryIds) {
        const cell = document.getElementById('post-cat-cell-' + postId);
        if (!cell) return;

        const hasCat = categoryIds && categoryIds.length > 0;
        const triggerBtn = cell.querySelector('.cat-trigger-icon');
        const dropList = cell.querySelector('.cat-drop-list');

        if (triggerBtn) {
            if (hasCat) {
                triggerBtn.style.background = '#eff6ff';
                triggerBtn.style.color = '#2563eb';
                triggerBtn.style.border = '1px solid #dbeafe';
                triggerBtn.innerHTML = '<i class="fas fa-tags" style="font-size: 13px;"></i>';
                triggerBtn.classList.remove('is-empty');
                triggerBtn.onmouseout = () => {
                    triggerBtn.style.background = '#eff6ff';
                    triggerBtn.style.color = '#2563eb';
                    triggerBtn.style.borderColor = '#dbeafe';
                };
            } else {
                triggerBtn.style.background = '#f8fafc';
                triggerBtn.style.color = '#94a3b8';
                triggerBtn.style.border = '1px dashed #cbd5e1';
                triggerBtn.innerHTML = '<i class="fas fa-plus" style="font-size: 12px;"></i>';
                triggerBtn.classList.add('is-empty');
                triggerBtn.onmouseout = () => {
                    triggerBtn.style.background = '#f8fafc';
                    triggerBtn.style.color = '#94a3b8';
                    triggerBtn.style.borderColor = '#cbd5e1';
                };
            }
        }

        if (dropList) {
            let html = '';
            if (mainCat) {
                html += `<div style="font-weight: 700; color: #1e293b; display: flex; align-items: center; gap: 6px; margin-bottom: 8px; border-bottom: 1px solid #f1f5f9; padding-bottom: 6px; font-size: 12px; white-space: nowrap;">
                    <i class="fas fa-folder" style="color: #ea580c; font-size: 11px;"></i> 
                    <span class="main-cat-text">${escapeHtml(mainCat)}</span>
                    <span style="font-size: 9px; font-weight: 800; background: #fff7ed; color: #c2410c; padding: 1px 4px; border-radius: 4px; border: 1px solid #ffedd5; margin-left: auto;">MAIN</span>
                </div>`;
            }
            if (otherCats && otherCats.length > 0) {
                html += '<div class="other-cats-list">';
                otherCats.forEach(cat => {
                    html += `<div class="cat-drop-item" style="font-size: 11px; margin-bottom: 4px; padding: 4px 8px; background: #f8fafc; border-radius: 6px; border: 1px solid #e2e8f0; color: #475569; font-weight: 600; white-space: nowrap;">
                        <i class="far fa-folder" style="color: #94a3b8; margin-right: 4px;"></i>
                        ${escapeHtml(cat)}
                    </div>`;
                });
                html += '</div>';
            }
            if (!mainCat && (!otherCats || otherCats.length === 0)) {
                html = '<div style="color: #94a3b8; font-size: 12px; padding: 4px 0; font-style: italic;">কোনো ক্যাটাগরি যুক্ত নেই</div>';
            }
            dropList.innerHTML = html;
        }
    }
    
    function openSelectPostsModal(folderId) {
        document.getElementById('select_posts_folder_id').value = folderId;
        document.getElementById('selectPostsModal').classList.add('show');
        document.getElementById('modalPostSearch').value = '';
        
        const listContainer = document.getElementById('modalPostsList');
        listContainer.innerHTML = '<div style="text-align: center; color: #64748b; padding: 20px;"><i class="fas fa-spinner fa-spin"></i> Loading posts...</div>';
        
        fetch('<?= URLROOT ?>/admin/get_available_posts_ajax?category_id=' + folderId)
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    availablePosts = data.posts;
                    renderModalPosts();
                } else {
                    listContainer.innerHTML = '<div style="text-align: center; color: #ef4444; padding: 20px;">Failed to load posts</div>';
                }
            })
            .catch(err => {
                console.error(err);
                listContainer.innerHTML = '<div style="text-align: center; color: #ef4444; padding: 20px;">Error loading posts</div>';
            });
    }
    
    function closeSelectPostsModal() {
        document.getElementById('selectPostsModal').classList.remove('show');
    }
    
    function renderModalPosts(filterText = '') {
        const listContainer = document.getElementById('modalPostsList');
        listContainer.innerHTML = '';
        
        const q = filterText.trim().toLowerCase();
        const filtered = availablePosts.filter(post => post.title.toLowerCase().includes(q));
        
        if (filtered.length === 0) {
            listContainer.innerHTML = '<div style="text-align: center; color: #64748b; padding: 20px;">No posts found</div>';
            return;
        }
        
        const currentFolderId = document.getElementById('select_posts_folder_id').value;
        
        filtered.forEach(post => {
            const label = document.createElement('label');
            label.className = 'modal-post-item';
            label.style.display = 'flex';
            label.style.alignItems = 'center';
            label.style.gap = '10px';
            label.style.padding = '8px';
            label.style.border = '1px solid #f1f5f9';
            label.style.borderRadius = '6px';
            label.style.cursor = 'pointer';
            label.style.transition = 'background 0.2s';
            label.onmouseover = () => label.style.background = '#f8fafc';
            label.onmouseout = () => label.style.background = 'transparent';
            
            const isChecked = (post.category_id == currentFolderId) ? 'checked' : '';
            const categoryBadge = post.category_name 
                ? `<span style="font-size: 11px; background: #e2e8f0; color: #475569; padding: 2px 6px; border-radius: 4px; margin-left: auto;">${post.category_name}</span>`
                : `<span style="font-size: 11px; background: #fee2e2; color: #991b1b; padding: 2px 6px; border-radius: 4px; margin-left: auto;">No Folder</span>`;
                
            label.innerHTML = `
                <input type="checkbox" name="post_ids[]" value="${post.id}" ${isChecked} style="width: 16px; height: 16px; cursor: pointer;">
                <span style="font-size: 14px; font-weight: 500; color: #334155;">${post.title}</span>
                ${categoryBadge}
            `;
            listContainer.appendChild(label);
        });
    }
    
    function filterModalPosts() {
        const query = document.getElementById('modalPostSearch').value;
        renderModalPosts(query);
    }

    // Navigation & Dropdown logics
    function navigateToFolder(e, url) {
        if (e.target.closest('.folder-menu-container') || e.target.closest('button') || e.target.closest('.folder-tree-toggle') || e.target.closest('.tree-actions')) {
            return;
        }
        window.location.href = url;
    }

    // -------------------------------------------------------------
    // Ultra-Fast Live Search for Admin Posts (Instant 0ms Client + Deep Server Merge)
    // -------------------------------------------------------------
    window.allAdminPosts = <?= json_encode($allPostsSearchIndex ?? [], JSON_UNESCAPED_UNICODE) ?>;
    if (!window.allAdminPosts || window.allAdminPosts.length === 0) {
        fetch('<?= URLROOT ?>/admin/ajax_all_posts_index')
            .then(res => res.json())
            .then(d => { if (d && d.success && Array.isArray(d.posts)) window.allAdminPosts = d.posts; })
            .catch(() => {});
    }

    let adminSearchTimer = null;
    let adminSearchAbortController = null;
    const adminSearchCache = {};
    let initialTbodyHTML = null;
    let initialTheadHTML = null;
    let initialSubFoldersDisplay = null;

    const BENGALI_SUFFIXES = ['গুলোর', 'গুলো', 'গুলির', 'গুলি', 'সমূহের', 'সমূহ', 'দের', 'য়ের', 'এর', 'ের', 'কে', 'তে', 'র', 'ে', 'য়'];

    function getBengaliStemJS(w) {
        if (!w) return '';
        w = w.trim();
        for (let i = 0; i < BENGALI_SUFFIXES.length; i++) {
            const suf = BENGALI_SUFFIXES[i];
            if (w.length > suf.length + 2 && w.endsWith(suf)) {
                return w.slice(0, -suf.length);
            }
        }
        return w;
    }

    const PHONETIC_SWAP_PAIRS = [
        ['দ', 'ধ'],
        ['ু', 'ূ'],
        ['স', 'শ'],
        ['শ', 'ষ'],
        ['স', 'ষ'],
        ['জ', 'য'],
        ['ি', 'ী'],
        ['ত', 'থ'],
        ['ব', 'ভ'],
        ['ন', 'ণ'],
        ['ড়', 'ঢ়'],
        ['র', 'ড়']
    ];

    function getBengaliSearchVariantsJS(w) {
        const variants = new Set();
        variants.add(w);
        const stem = getBengaliStemJS(w);
        if (stem && stem !== w) variants.add(stem);

        const items = [w, stem].filter(Boolean);
        for (let i = 0; i < items.length; i++) {
            const item = items[i];
            for (let j = 0; j < PHONETIC_SWAP_PAIRS.length; j++) {
                const [from, to] = PHONETIC_SWAP_PAIRS[j];
                if (item.includes(from)) variants.add(item.replaceAll(from, to));
                if (item.includes(to)) variants.add(item.replaceAll(to, from));
            }
        }
        return Array.from(variants);
    }

    function captureInitialExplorerState() {
        if (initialTbodyHTML === null) {
            const tbody = document.querySelector('.explorer-table tbody');
            if (tbody) initialTbodyHTML = tbody.innerHTML;
            
            const thead = document.querySelector('.explorer-table thead');
            if (thead) initialTheadHTML = thead.innerHTML;

            const subFolders = document.querySelector('.folder-grid');
            if (subFolders && subFolders.parentElement) {
                initialSubFoldersDisplay = subFolders.parentElement.style.display || '';
            }
        }
    }

    function escapeHtmlAttr(text) {
        if (!text) return '';
        return String(text).replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;').replace(/'/g, '&#039;');
    }

    function highlightSearchTerms(text, terms) {
        if (!text) return '';
        let escaped = escapeHtmlAttr(text);
        if (!terms || terms.length === 0) return escaped;
        const validTerms = Array.from(new Set(terms)).filter(t => t && t.length >= 2)
            .sort((a, b) => b.length - a.length);
        for (let i = 0; i < validTerms.length; i++) {
            const term = validTerms[i];
            const regex = new RegExp('(' + term.replace(/[.*+?^${}()|[\]\\]/g, '\\$&') + ')', 'giu');
            escaped = escaped.replace(regex, '<mark style="background:#fef08a; color:#854d0e; padding:1px 4px; border-radius:3px; font-weight:700;">$1</mark>');
        }
        return escaped;
    }

    function searchAdminPostsLocally(query) {
        const q = query.trim().toLowerCase();
        if (!q || !window.allAdminPosts || window.allAdminPosts.length === 0) return [];

        const words = q.split(/\s+/).filter(Boolean);
        const wordVariants = words.map(w => getBengaliSearchVariantsJS(w).map(v => v.toLowerCase()));
        const allHighlightTerms = [];
        wordVariants.forEach(vars => vars.forEach(v => allHighlightTerms.push(v)));
        allHighlightTerms.push(q);

        const scored = [];

        for (let i = 0; i < window.allAdminPosts.length; i++) {
            const p = window.allAdminPosts[i];
            const title = (p.title || '').toLowerCase();
            const keywords = (p.seo_keywords || '').toLowerCase();
            const excerpt = (p.excerpt || '').toLowerCase();
            const cat = (p.main_category || '').toLowerCase();

            let score = 0;
            let isExactMatch = false;
            let isTitleMatch = false;
            let matchedWordCount = 0;

            // Exact full phrase matching
            if (title === q) {
                score += 1500;
                isExactMatch = true;
                isTitleMatch = true;
            } else if (title.startsWith(q)) {
                score += 1000;
                isTitleMatch = true;
            } else if (title.includes(q)) {
                score += 800;
                isTitleMatch = true;
            } else if (keywords.includes(q)) {
                score += 650;
            } else if (excerpt.includes(q)) {
                score += 550;
            }

            // Word-by-word matches (stemmed & phonetic variants)
            for (let wIdx = 0; wIdx < wordVariants.length; wIdx++) {
                const variants = wordVariants[wIdx];
                let matchedInTitle = false;
                let matchedInKeywords = false;
                let matchedInExcerpt = false;
                let matchedInCat = false;

                for (let vIdx = 0; vIdx < variants.length; vIdx++) {
                    const v = variants[vIdx];
                    if (title.includes(v)) {
                        matchedInTitle = true;
                        isTitleMatch = true;
                        break;
                    } else if (keywords.includes(v)) {
                        matchedInKeywords = true;
                        break;
                    } else if (excerpt.includes(v)) {
                        matchedInExcerpt = true;
                        break;
                    } else if (cat.includes(v)) {
                        matchedInCat = true;
                        break;
                    }
                }

                if (matchedInTitle) {
                    score += 300;
                    matchedWordCount++;
                } else if (matchedInKeywords) {
                    score += 180;
                    matchedWordCount++;
                } else if (matchedInExcerpt) {
                    score += 150;
                    matchedWordCount++;
                } else if (matchedInCat) {
                    score += 80;
                    matchedWordCount++;
                }
            }

            // High bonus when ALL words match
            if (words.length > 1 && matchedWordCount === words.length) {
                score += 600;
            }

            if (score > 0) {
                let badge = 'Match';
                if (isTitleMatch) badge = 'Title Match';
                else if (keywords.includes(q) || excerpt.includes(q)) badge = 'Keyword Match';
                else badge = 'Partial Match';

                const rawSnippet = p.excerpt || (p.title ? p.title : '');
                scored.push({
                    ...p,
                    relevance_score: score,
                    match_badge: badge,
                    highlighted_title: highlightSearchTerms(p.title, allHighlightTerms),
                    highlighted_snippet: highlightSearchTerms(rawSnippet, allHighlightTerms),
                    snippet: rawSnippet
                });
            }
        }

        // Sort by relevance_score DESC, views DESC
        scored.sort((a, b) => b.relevance_score - a.relevance_score || (parseInt(b.views) || 0) - (parseInt(a.views) || 0));
        return scored;
    }

    function renderAdminTable(posts) {
        const thead = document.querySelector('.explorer-table thead');
        const tbody = document.querySelector('.explorer-table tbody');
        if (!tbody) return;

        // Restore standard table headers
        if (thead && initialTheadHTML) {
            thead.innerHTML = initialTheadHTML;
        }

        if (!posts || posts.length === 0) {
            tbody.innerHTML = `
                <tr>
                    <td colspan="5" style="text-align:center; padding: 45px 20px; color: #94a3b8;">
                        <i class="fas fa-search" style="font-size: 32px; display: block; margin-bottom: 10px; opacity: 0.4;"></i>
                        <p style="margin: 0; font-size: 14px; font-weight: 600; color: #475569;">কোনো নিবন্ধ পাওয়া যায়নি</p>
                        <p style="margin: 4px 0 0 0; font-size: 12px; color: #94a3b8;">অন্য কোনো শব্দ বা বানান দিয়ে চেষ্টা করুন</p>
                    </td>
                </tr>`;
            return;
        }

        let rowsHtml = '';
        posts.forEach(post => {
            const isDraft = (post.status && post.status.toLowerCase() === 'draft');
            const mainCat = post.main_category || '';
            const otherCats = post.secondary_categories ? post.secondary_categories.split(', ').filter(c => c !== mainCat) : [];
            const hasCategory = mainCat !== '' || otherCats.length > 0;
            const dateStr = post.created_at ? post.created_at.substring(0, 10).replace(/-/g, '/') : '';

            let matchBadgeHtml = '';
            if (post.match_percent) {
                const mType = escapeHtmlAttr(post.match_type || 'হাইব্রিড');
                matchBadgeHtml = `<span style="font-size: 10px; font-weight: 700; background: #ecfdf5; color: #047857; border: 1px solid #a7f3d0; padding: 1px 7px; border-radius: 4px; margin-left: 6px; vertical-align: middle;"><i class="fas fa-brain" style="font-size: 9px; margin-right: 3px;"></i>${post.match_percent}% মিল · ${mType}</span>`;
            } else if (post.match_badge === 'Title Match') {
                matchBadgeHtml = `<span style="font-size: 10px; font-weight: 700; background: #ecfdf5; color: #047857; border: 1px solid #a7f3d0; padding: 1px 6px; border-radius: 4px; margin-left: 6px; vertical-align: middle;"><i class="fas fa-star" style="font-size: 8px;"></i> Title Match</span>`;
            } else if (post.match_badge === 'Keyword Match') {
                matchBadgeHtml = `<span style="font-size: 10px; font-weight: 700; background: #eff6ff; color: #1d4ed8; border: 1px solid #bfdbfe; padding: 1px 6px; border-radius: 4px; margin-left: 6px; vertical-align: middle;"><i class="fas fa-tag" style="font-size: 8px;"></i> Keyword Match</span>`;
            } else if (post.match_badge === 'Content Match') {
                matchBadgeHtml = `<span style="font-size: 10px; font-weight: 700; background: #fef3c7; color: #92400e; border: 1px solid #fde68a; padding: 1px 6px; border-radius: 4px; margin-left: 6px; vertical-align: middle;"><i class="fas fa-file-alt" style="font-size: 8px;"></i> Content Match</span>`;
            } else {
                matchBadgeHtml = `<span style="font-size: 10px; font-weight: 600; background: #f8fafc; color: #64748b; border: 1px solid #e2e8f0; padding: 1px 6px; border-radius: 4px; margin-left: 6px; vertical-align: middle;">Match</span>`;
            }

            const titleDisplay = post.highlighted_title || escapeHtmlAttr(post.title);
            const snippetDisplay = post.highlighted_snippet || (post.snippet ? escapeHtmlAttr(post.snippet) : '');

            rowsHtml += `
                <tr data-post-id="${post.id}">
                    <td style="text-align: center;">
                        <input type="checkbox" value="${post.id}" class="post-checkbox">
                    </td>
                    <td>
                        <a href="#" onclick="openQuickView(event, ${post.id})" class="post-title-link">
                            <i class="far fa-file-alt" style="color: #64748b;"></i>
                            <span>${titleDisplay}</span>
                        </a>
                        <span class="post-badge post-badge-${isDraft ? 'draft' : 'published'}" id="post-badge-${post.id}">
                            ${isDraft ? 'Draft' : 'Published'}
                        </span>
                        ${matchBadgeHtml}
                        ${snippetDisplay ? `<div style="font-size: 12px; color: #64748b; margin-top: 4px; line-height: 1.45;">${snippetDisplay}</div>` : ''}
                    </td>
                    <td style="text-align: center; vertical-align: middle; position: relative;">
                        <button type="button" class="cat-trigger-icon ${hasCategory ? '' : 'is-empty'}" 
                                title="ক্লিক করে ক্যাটাগরি যোগ/মুছুন"
                                onclick="openManagePostCategoriesModal(${post.id}, ${JSON.stringify(post.title)})"
                                style="display: inline-flex; align-items: center; justify-content: center; width: 34px; height: 34px; border-radius: 8px; background: ${hasCategory ? '#eff6ff' : '#f8fafc'}; color: ${hasCategory ? '#2563eb' : '#94a3b8'}; cursor: pointer; border: 1px ${hasCategory ? 'solid #dbeafe' : 'dashed #cbd5e1'};">
                            <i class="fas ${hasCategory ? 'fa-tags' : 'fa-plus'}" style="font-size: 13px;"></i>
                        </button>
                    </td>
                    <td style="color: #64748b; font-size: 13px;">${dateStr}</td>
                    <td class="desktop-actions-cell">
                        <div class="row-actions-group" style="justify-content: flex-end; align-items: center; gap: 6px;">
                             <button type="button" 
                                     class="btn-row-action btn-row-action-status ${isDraft ? 'is-draft' : 'is-published'}" 
                                     id="status-toggle-${post.id}"
                                     onclick="togglePostStatus(${post.id}, event)"
                                     title="${isDraft ? 'বর্তমানে আনপাবলিশড। ক্লিক করে পাবলিশ করুন।' : 'বর্তমানে পাবলিশড। ক্লিক করে আনপাবলিশ করুন।'}">
                                 <span class="status-toggle-track">
                                     <span class="status-toggle-thumb"></span>
                                 </span>
                             </button>
                             <button type="button" class="btn-row-action" title="Copy Direct Link" onclick="copyPostLink('<?= URLROOT ?>/p/${post.id}', this)">
                                 <i class="far fa-copy"></i>
                             </button>
                             <a href="<?= URLROOT ?>/${escapeHtmlAttr(post.slug)}" target="_blank" class="btn-row-action" title="View on Live Site">
                                 <i class="far fa-eye"></i>
                             </a>
                             <a href="<?= URLROOT ?>/admin/edit_post/${post.id}" class="btn-row-action" title="Edit Article">
                                 <i class="far fa-edit"></i>
                             </a>
                             <button type="button" class="btn-row-action btn-row-action-delete" title="Move to Trash" onclick="deletePost(${post.id})">
                                 <i class="far fa-trash-alt"></i>
                             </button>
                        </div>
                    </td>
                </tr>`;
        });
        tbody.innerHTML = rowsHtml;
    }

    function filterPostsTable(query) {
        captureInitialExplorerState();

        const q = (query || '').trim();
        const clearBtn = document.getElementById('postSearchClearBtn');
        const icon = document.getElementById('postSearchIcon');
        if (clearBtn) clearBtn.style.display = q.length > 0 ? 'block' : 'none';

        clearTimeout(adminSearchTimer);
        if (adminSearchAbortController) {
            adminSearchAbortController.abort();
            adminSearchAbortController = null;
        }

        if (q.length === 0) {
            if (icon) icon.className = 'fas fa-search';
            
            // Restore initial table rows & headers
            const tbody = document.querySelector('.explorer-table tbody');
            const thead = document.querySelector('.explorer-table thead');
            if (tbody && initialTbodyHTML !== null) {
                tbody.innerHTML = initialTbodyHTML;
            }
            if (thead && initialTheadHTML !== null) {
                thead.innerHTML = initialTheadHTML;
            }

            // Restore subfolders section
            const subFolders = document.querySelector('.folder-grid');
            if (subFolders && subFolders.parentElement) {
                subFolders.parentElement.style.display = initialSubFoldersDisplay;
            }

            // Hide banner
            const banner = document.getElementById('admin-search-status-banner');
            if (banner) banner.style.display = 'none';

            // Show pagination if hidden
            const paginations = document.querySelectorAll('.pagination, .explorer-pagination');
            paginations.forEach(p => p.style.display = '');

            return;
        }

        // 1. INSTANT LOCAL SEARCH (0ms latency!)
        const localMatches = searchAdminPostsLocally(q);
        applyAdminSearchResults({ success: true, posts: localMatches }, q, false);

        // 2. SILENT BACKGROUND ENHANCEMENT FOR HYBRID VECTOR + RRF OR DEEP CONTENT BODY (no loading spinner!)
        if (icon) icon.className = 'fas fa-search';

        adminSearchTimer = setTimeout(() => {
            adminSearchAbortController = new AbortController();
            const signal = adminSearchAbortController.signal;
            const useHybrid = window.isHybridVectorSearch !== false;
            const url = useHybrid
                ? ('<?= URLROOT ?>/admin/ajax_hybrid_search?q=' + encodeURIComponent(q))
                : ('<?= URLROOT ?>/admin/ajax_search_posts?q=' + encodeURIComponent(q));

            fetch(url, { signal })
                .then(res => res.json())
                .then(data => {
                    if (data && data.success && Array.isArray(data.posts)) {
                        if (useHybrid) {
                            applyAdminSearchResults(data, q, true);
                        } else {
                            mergeServerResultsWithLocal(data.posts, q);
                        }
                    }
                })
                .catch(err => {
                    if (err.name === 'AbortError') return;
                });
        }, 200);
    }

    function mergeServerResultsWithLocal(serverPosts, q) {
        if (!serverPosts || serverPosts.length === 0) return;
        
        const currentLocal = searchAdminPostsLocally(q);
        const existingIds = new Set(currentLocal.map(p => parseInt(p.id)));

        let hasNewContentMatches = false;
        const merged = [...currentLocal];

        serverPosts.forEach(sp => {
            const sid = parseInt(sp.id);
            if (!existingIds.has(sid)) {
                merged.push(sp);
                hasNewContentMatches = true;
            }
        });

        if (hasNewContentMatches || currentLocal.length === 0) {
            applyAdminSearchResults({ success: true, posts: merged }, q, false);
        }
    }

    function applyAdminSearchResults(data, q, isFinal = true) {
        const icon = document.getElementById('postSearchIcon');
        if (isFinal && icon) icon.className = 'fas fa-search';

        const subFolders = document.querySelector('.folder-grid');
        if (subFolders && subFolders.parentElement) {
            subFolders.parentElement.style.display = 'none';
        }

        // Hide pagination during search
        const paginations = document.querySelectorAll('.pagination, .explorer-pagination');
        paginations.forEach(p => p.style.display = 'none');

        // Setup banner
        let banner = document.getElementById('admin-search-status-banner');
        if (!banner) {
            banner = document.createElement('div');
            banner.id = 'admin-search-status-banner';
            banner.style.cssText = 'margin-bottom: 16px; padding: 10px 16px; background: #eff6ff; border: 1px solid #bfdbfe; border-radius: 8px; font-size: 13px; color: #1e40af; display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 8px; font-family: inherit;';
            const filesSection = document.querySelector('.files-section');
            if (filesSection) filesSection.parentElement.insertBefore(banner, filesSection);
        }

        const posts = data.posts || [];

        if (!data.success || posts.length === 0) {
            banner.style.display = 'flex';
            banner.innerHTML = `
                <div>
                    <i class="fas fa-info-circle" style="color: #3b82f6; margin-right: 6px;"></i>
                    "<strong>${escapeHtmlAttr(q)}</strong>" দিয়ে কোনো পোস্ট পাওয়া যায়নি। (বাংলা বা ইংরেজিতে চেষ্টা করুন)
                </div>
                <button type="button" class="btn-explorer btn-explorer-secondary" style="padding: 3px 10px; font-size: 11px;" onclick="clearAdminPostSearch()">Reset</button>`;
            
            renderAdminTable([]);
            return;
        }

        banner.style.display = 'flex';
        const isHybridResult = data.engine === 'hybrid_vector_rrf';
        const engineBadge = isHybridResult
            ? `<span style="background: #ecfdf5; color: #047857; border: 1px solid #a7f3d0; font-size: 11px; font-weight: 700; padding: 2px 8px; border-radius: 999px;"><i class="fas fa-brain"></i> হাইব্রিড ভেক্টর + RRF (${data.elapsed_ms || 0} ms)</span>`
            : '';
        banner.innerHTML = `
            <div style="display: flex; align-items: center; gap: 10px; flex-wrap: wrap;">
                <span style="font-weight: 600;">
                    <i class="fas fa-check-circle" style="color: #059669; margin-right: 5px;"></i>
                    ফলাফল: মোট ${posts.length}টি পোস্ট পাওয়া গেছে
                </span>
                ${engineBadge}
            </div>
            <button type="button" class="btn-explorer btn-explorer-secondary" style="padding: 3px 10px; font-size: 11px;" onclick="clearAdminPostSearch()">
                <i class="fas fa-times"></i> Clear Search
            </button>`;

        renderAdminTable(posts);
    }

    function clearAdminPostSearch() {
        if (adminSearchAbortController) {
            adminSearchAbortController.abort();
            adminSearchAbortController = null;
        }
        const input = document.getElementById('postSearchInput');
        if (input) input.value = '';
        const clearBtn = document.getElementById('postSearchClearBtn');
        if (clearBtn) clearBtn.style.display = 'none';
        const icon = document.getElementById('postSearchIcon');
        if (icon) icon.className = 'fas fa-search';
        filterPostsTable('');
    }

    function toggleFolderMenu(e, menuId) {
        e.stopPropagation();
        e.preventDefault();
        
        document.querySelectorAll('.folder-dropdown-menu').forEach(menu => {
            if (menu.id !== menuId) {
                menu.classList.remove('show');
            }
        });
        
        const menu = document.getElementById(menuId);
        menu.classList.toggle('show');
    }

    document.addEventListener('click', function(e) {
        if (!e.target.closest('.folder-menu-container')) {
            document.querySelectorAll('.folder-dropdown-menu').forEach(menu => {
                menu.classList.remove('show');
            });
        }
    });

    function confirmDeleteFolder(e) {
        e.stopPropagation();
        return confirm("Are you sure you want to delete this folder? This will move its subfolders to the parent level!");
    }

    function deletePost(id) {
        if (confirm('Are you sure you want to delete this article?')) {
            const form = document.createElement('form');
            form.method = 'POST';
            form.action = '<?= URLROOT ?>/admin/delete_post/' + id;
            
            const csrfInput = document.createElement('input');
            csrfInput.type = 'hidden';
            csrfInput.name = '<?= csrf_token() ?>';
            csrfInput.value = '<?= csrf_hash() ?>';
            form.appendChild(csrfInput);

            const redirectInput = document.createElement('input');
            redirectInput.type = 'hidden';
            redirectInput.name = 'redirect_url';
            redirectInput.value = window.location.href;
            form.appendChild(redirectInput);
            
            document.body.appendChild(form);
            form.submit();
        }
    }

    // Subfolder Multi-View & Collapse/Expand System
    function toggleSubfolders() {
        const section = document.getElementById('subfoldersSection');
        if (!section) return;

        const isCurrentlyCollapsed = section.classList.contains('collapsed');
        const nextState = !isCurrentlyCollapsed; // true = collapse, false = expand

        setSubfolderCollapseState(nextState);

        try {
            localStorage.setItem('admin_subfolder_collapsed', nextState ? '1' : '0');
        } catch(e) {}
    }

    function setSubfolderCollapseState(isCollapsed) {
        const section = document.getElementById('subfoldersSection');
        const icon = document.getElementById('subfolderToggleIcon');
        const text = document.getElementById('subfolderToggleText');

        if (!section) return;

        if (isCollapsed) {
            section.classList.add('collapsed');
            if (icon) {
                icon.className = 'fas fa-chevron-down';
            }
            if (text) {
                text.textContent = 'ফোল্ডারগুলো দেখুন';
            }
        } else {
            section.classList.remove('collapsed');
            if (icon) {
                icon.className = 'fas fa-chevron-up';
            }
            if (text) {
                text.textContent = 'লুকান';
            }
        }
    }

    function applySubfolderCollapsePreference() {
        // Default to collapsed ('1')
        let collapsed = '1';
        try {
            const saved = localStorage.getItem('admin_subfolder_collapsed');
            if (saved !== null) {
                collapsed = saved;
            }
        } catch(e) {}
        setSubfolderCollapseState(collapsed === '1');
    }

    function setSubfolderViewMode(mode) {
        const container = document.getElementById('subfoldersContainer') || document.querySelector('.folder-grid');
        if (!container) return;

        container.classList.remove('view-grid', 'view-list', 'view-compact');
        container.classList.add('view-' + mode);

        document.querySelectorAll('.btn-view-mode').forEach(btn => {
            btn.classList.toggle('active', btn.getAttribute('data-mode') === mode);
        });

        try {
            localStorage.setItem('admin_subfolder_view_mode', mode);
        } catch(e) {}
    }

    function applySubfolderViewPreference() {
        let mode = 'grid';
        try {
            mode = localStorage.getItem('admin_subfolder_view_mode') || 'grid';
        } catch(e) {}
        setSubfolderViewMode(mode);
        applySubfolderCollapsePreference();
    }

    function filterSubfolders(query) {
        const q = (query || '').trim().toLowerCase();
        const cards = document.querySelectorAll('#subfoldersContainer .folder-card, .folder-grid .folder-card');
        const clearBtn = document.getElementById('clearSubfolderFilter');
        const countBadge = document.getElementById('subfolderCountBadge');
        const noResultsEl = document.getElementById('noSubfoldersMatch');

        if (clearBtn) {
            clearBtn.style.display = q.length > 0 ? 'block' : 'none';
        }

        let visibleCount = 0;
        cards.forEach(card => {
            const name = (card.getAttribute('data-folder-name') || card.textContent || '').toLowerCase();
            if (!q || name.includes(q)) {
                card.style.display = '';
                visibleCount++;
            } else {
                card.style.display = 'none';
            }
        });

        if (countBadge) {
            countBadge.textContent = q.length > 0 ? visibleCount + 'টি পাওয়া গেছে' : cards.length + 'টি ফোল্ডার';
        }

        if (noResultsEl) {
            noResultsEl.style.display = (visibleCount === 0 && cards.length > 0) ? 'block' : 'none';
        }
    }

    function clearSubfolderSearch() {
        const input = document.getElementById('subfolderSearchInput');
        if (input) {
            input.value = '';
            filterSubfolders('');
            input.focus();
        }
    }

    function deleteFolder(id, parentId) {
        if (confirm("Are you sure you want to delete this folder? This will move its subfolders to the parent level!")) {
            const form = document.createElement('form');
            form.method = 'POST';
            form.action = '<?= URLROOT ?>/admin/delete_folder/' + id + (parentId ? '?parent_id=' + parentId : '');
            
            const csrfInput = document.createElement('input');
            csrfInput.type = 'hidden';
            csrfInput.name = '<?= csrf_token() ?>';
            csrfInput.value = '<?= csrf_hash() ?>';
            form.appendChild(csrfInput);

            document.body.appendChild(form);
            form.submit();
        }
    }

    // Toggle tree branch collapse/expand
    function toggleTreeBranch(e, element) {
        e.stopPropagation();
        e.preventDefault();
        
        const nodeDiv = element.closest('.folder-tree-node');
        if (!nodeDiv) return;
        
        const subList = nodeDiv.nextElementSibling;
        const icon = element.querySelector('i');
        
        if (subList && subList.classList.contains('folder-tree-list')) {
            const currentDisplay = window.getComputedStyle(subList).display;
            if (currentDisplay === 'none') {
                subList.style.display = 'block';
                if (icon) {
                    icon.classList.remove('fa-chevron-right');
                    icon.classList.add('fa-chevron-down');
                }
            } else {
                subList.style.display = 'none';
                if (icon) {
                    icon.classList.remove('fa-chevron-down');
                    icon.classList.add('fa-chevron-right');
                }
            }
        }
    }

    // Modals Control
    function openNewFolderModal() {
        document.getElementById('newFolderModal').classList.add('show');
        document.getElementById('new_folder_name').focus();
    }

    function closeNewFolderModal() {
        document.getElementById('newFolderModal').classList.remove('show');
    }

    function openImportDocModal() {
        document.getElementById('importDocModal').classList.add('show');
    }

    function closeImportDocModal() {
        document.getElementById('importDocModal').classList.remove('show');
    }


    // Open Rename Modal
    function openRenameModal(e, folderId, folderName) {
        e.stopPropagation();
        e.preventDefault();
        
        document.getElementById('rename_folder_id').value = folderId;
        document.getElementById('rename_folder_name').value = folderName;
        
        document.getElementById('renameFolderModal').classList.add('show');
        document.getElementById('rename_folder_name').focus();
        
        document.querySelectorAll('.folder-dropdown-menu').forEach(menu => {
            menu.classList.remove('show');
        });
    }

    function closeRenameModal() {
        document.getElementById('renameFolderModal').classList.remove('show');
    }

    // Open Move Modal
    function openMoveModal(e, folderId, folderName) {
        e.stopPropagation();
        e.preventDefault();
        
        document.getElementById('move_folder_id').value = folderId;
        document.getElementById('move_folder_name_display').value = folderName;
        
        document.getElementById('moveFolderModal').classList.add('show');
        
        document.querySelectorAll('.folder-dropdown-menu').forEach(menu => {
            menu.classList.remove('show');
        });
    }

    function closeMoveModal() {
        document.getElementById('moveFolderModal').classList.remove('show');
    }

    // Checkboxes & Bulk actions logic
    function toggleSelectAll(master) {
        const checkboxes = document.querySelectorAll('.post-checkbox');
        checkboxes.forEach(cb => {
            cb.checked = master.checked;
        });
    }

    function applyBulkAction() {
        const action = document.getElementById('bulkActionSelect').value;
        const selectedCheckbox = document.querySelectorAll('.post-checkbox:checked');
        if (selectedCheckbox.length === 0) {
            alert('No posts selected.');
            return;
        }

        const ids = Array.from(selectedCheckbox).map(cb => cb.value);

        if (action === 'delete') {
            if (confirm(`Are you sure you want to move ${selectedCheckbox.length} selected post(s) to trash?`)) {
                const form = document.createElement('form');
                form.method = 'POST';
                form.action = '<?= URLROOT ?>/admin/delete_post/' + ids.join(',');
                
                const csrfInput = document.createElement('input');
                csrfInput.type = 'hidden';
                csrfInput.name = '<?= csrf_token() ?>';
                csrfInput.value = '<?= csrf_hash() ?>';
                form.appendChild(csrfInput);

                const redirectInput = document.createElement('input');
                redirectInput.type = 'hidden';
                redirectInput.name = 'redirect_url';
                redirectInput.value = window.location.href;
                form.appendChild(redirectInput);
                
                document.body.appendChild(form);
                form.submit();
            }
        } else if (action === 'publish' || action === 'unpublish') {
            const targetStatus = (action === 'publish') ? 'published' : 'draft';
            const statusLabel = (action === 'publish') ? 'পাবলিশ (Published - সবার জন্য দৃশ্যমান)' : 'আনপাবলিশ (Unpublished - লিঙ্ক অনলি)';
            if (confirm(`নির্বাচিত ${selectedCheckbox.length}টি আর্টিকেল ${statusLabel} করতে চান?`)) {
                const form = document.createElement('form');
                form.method = 'POST';
                form.action = '<?= URLROOT ?>/admin/bulk_post_status';

                const csrfInput = document.createElement('input');
                csrfInput.type = 'hidden';
                csrfInput.name = '<?= csrf_token() ?>';
                csrfInput.value = '<?= csrf_hash() ?>';
                form.appendChild(csrfInput);

                const statusInput = document.createElement('input');
                statusInput.type = 'hidden';
                statusInput.name = 'status';
                statusInput.value = targetStatus;
                form.appendChild(statusInput);

                const idsInput = document.createElement('input');
                idsInput.type = 'hidden';
                idsInput.name = 'ids';
                idsInput.value = ids.join(',');
                form.appendChild(idsInput);

                const redirectInput = document.createElement('input');
                redirectInput.type = 'hidden';
                redirectInput.name = 'redirect_url';
                redirectInput.value = window.location.href;
                form.appendChild(redirectInput);

                document.body.appendChild(form);
                form.submit();
            }
        }
    }

    function togglePostStatus(postId, event) {
        if (event) {
            event.stopPropagation();
            event.preventDefault();
        }

        const btn = document.getElementById('status-toggle-' + postId);
        if (!btn || btn.classList.contains('loading')) return;

        btn.classList.add('loading');

        fetch('<?= URLROOT ?>/admin/toggle_post_status', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({ id: postId })
        })
        .then(res => res.json())
        .then(data => {
            btn.classList.remove('loading');
            if (data.success) {
                const isPub = data.is_published;
                const newClass = 'btn-row-action btn-row-action-status ' + (isPub ? 'is-published' : 'is-draft');
                const newTitle = isPub ? 'বর্তমানে পাবলিশড। ক্লিক করে আনপাবলিশ করুন (শুধুমাত্র লিঙ্ক দিয়ে দেখা যাবে)।' : 'বর্তমানে আনপাবলিশড (শুধুমাত্র লিঙ্ক দিয়ে দেখা যাবে)। ক্লিক করে সবার জন্য পাবলিশ করুন।';

                btn.className = newClass;
                btn.title = newTitle;

                const mobileBtn = document.getElementById('mobile-status-toggle-' + postId);
                if (mobileBtn) {
                    mobileBtn.className = newClass;
                    mobileBtn.title = newTitle;
                }

                const badge = document.getElementById('post-badge-' + postId);
                if (badge) {
                    badge.className = isPub ? 'post-badge post-badge-published' : 'post-badge post-badge-draft';
                    badge.textContent = isPub ? 'Published' : 'Draft';
                }

                showToast(data.message || (isPub ? 'আর্টিকেলটি পাবলিক করা হয়েছে' : 'আর্টিকেলটি আনপাবলিশ করা হয়েছে'));

                if (window.postCache && window.postCache[postId]) {
                    window.postCache[postId].status = data.status;
                }
            } else {
                alert(data.message || 'স্ট্যাটাস আপডেট করা সম্ভব হয়নি।');
            }
        })
        .catch(err => {
            btn.classList.remove('loading');
            console.error('Toggle status error:', err);
            alert('সার্ভার এরর! দয়া করে আবার চেষ্টা করুন।');
        });
    }

    function showToast(msg) {
        let toast = document.getElementById('admin-toast');
        if (!toast) {
            toast = document.createElement('div');
            toast.id = 'admin-toast';
            toast.className = 'admin-toast';
            document.body.appendChild(toast);
        }
        toast.innerHTML = `<i class="fas fa-info-circle" style="color: #38bdf8;"></i> <span>${msg}</span>`;
        toast.classList.add('show');
        clearTimeout(window.toastTimer);
        window.toastTimer = setTimeout(() => {
            toast.classList.remove('show');
        }, 3200);
    }

    function copyPostLink(url, btn) {
        let cleanUrl = url;
        try {
            cleanUrl = encodeURI(url);
        } catch (e) {}
        navigator.clipboard.writeText(cleanUrl).then(() => {
            showToast('📋 পোস্টের লিঙ্ক কপি করা হয়েছে!');
            if (btn) {
                const icon = btn.querySelector('i');
                if (icon) {
                    const originalClass = icon.className;
                    icon.className = 'fas fa-check';
                    icon.style.color = '#10b981';
                    setTimeout(() => {
                        icon.className = originalClass;
                        icon.style.color = '';
                    }, 2000);
                }
            }
        }).catch(err => {
            console.error('Copy link error:', err);
            prompt('পোস্টের সরাসরি লিঙ্ক কপি করুন:', url);
        });
    }

    function toggleTreeBranch(e, element) {
        e.stopPropagation();
        e.preventDefault();
        
        const node = element.closest('.folder-tree-item');
        if (!node) return;
        
        const subList = node.querySelector('.folder-tree-list');
        const icon = element.querySelector('i');
        const catId = node.dataset.catId;
        
        if (subList) {
            subList.classList.toggle('collapsed');
            const isCollapsed = subList.classList.contains('collapsed');
            
            if (icon) {
                if (isCollapsed) {
                    icon.classList.remove('fa-chevron-down');
                    icon.classList.add('fa-chevron-right');
                } else {
                    icon.classList.remove('fa-chevron-right');
                    icon.classList.add('fa-chevron-down');
                }
            }
            
            // Lazy load posts if this branch is expanded and hasn't been loaded yet
            if (!isCollapsed && subList.getAttribute('data-loaded') !== 'true') {
                subList.setAttribute('data-loaded', 'true');
                
                const loadingItem = document.createElement('li');
                loadingItem.className = 'tree-loading-item';
                loadingItem.style.paddingLeft = '20px';
                loadingItem.style.color = '#94a3b8';
                loadingItem.style.fontSize = '12px';
                loadingItem.style.listStyle = 'none';
                loadingItem.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Loading...';
                subList.appendChild(loadingItem);
                
                fetch('<?= URLROOT ?>/admin/get_folder_posts_ajax/' + catId)
                    .then(res => res.json())
                    .then(data => {
                        loadingItem.remove();
                        if (data.success && data.posts) {
                            data.posts.forEach(post => {
                                if (subList.querySelector(`[data-post-id="${post.id}"]`)) return;
                                
                                const li = document.createElement('li');
                                li.className = 'post-tree-item';
                                li.style.margin = '2px 0';
                                li.style.listStyle = 'none';
                                
                                const nodeDiv = document.createElement('div');
                                nodeDiv.className = 'folder-tree-node post-node';
                                nodeDiv.setAttribute('data-post-id', post.id);
                                nodeDiv.style.padding = '4px 8px 4px 20px';
                                
                                const spacer = document.createElement('span');
                                spacer.className = 'folder-tree-spacer';
                                nodeDiv.appendChild(spacer);
                                
                                const link = document.createElement('a');
                                link.href = '#';
                                link.style.display = 'flex';
                                link.style.alignItems = 'center';
                                link.style.gap = '8px';
                                link.style.width = '100%';
                                link.style.textDecoration = 'none';
                                link.style.color = '#4b5563';
                                link.style.fontSize = '13px';
                                link.onclick = function(clickEvent) {
                                    openQuickView(clickEvent, post.id);
                                };
                                
                                const fileIcon = document.createElement('i');
                                fileIcon.className = 'far fa-file-alt';
                                fileIcon.style.color = '#64748b';
                                fileIcon.style.flexShrink = '0';
                                fileIcon.style.fontSize = '12px';
                                link.appendChild(fileIcon);
                                
                                const titleSpan = document.createElement('span');
                                titleSpan.style.whiteSpace = 'nowrap';
                                titleSpan.style.overflow = 'hidden';
                                titleSpan.style.textOverflow = 'ellipsis';
                                titleSpan.title = post.title;
                                titleSpan.textContent = post.title;
                                link.appendChild(titleSpan);
                                
                                if (post.status === 'draft') {
                                    const draftBadge = document.createElement('span');
                                    draftBadge.className = 'post-badge post-badge-draft';
                                    draftBadge.style.fontSize = '9px';
                                    draftBadge.style.padding = '1px 4px';
                                    draftBadge.style.marginLeft = '4px';
                                    draftBadge.style.background = '#fee2e2';
                                    draftBadge.style.color = '#991b1b';
                                    draftBadge.style.border = '1px solid #fca5a5';
                                    draftBadge.style.borderRadius = '4px';
                                    draftBadge.textContent = 'Draft';
                                    link.appendChild(draftBadge);
                                }
                                
                                nodeDiv.appendChild(link);
                                li.appendChild(nodeDiv);
                                subList.appendChild(li);
                            });
                        }
                    })
                    .catch(err => {
                        console.error('Failed to load tree posts:', err);
                        loadingItem.innerHTML = '<span style="color: #ef4444;">Failed to load</span>';
                        subList.removeAttribute('data-loaded');
                    });
            }
        }
    }

    let currentQuickViewFontSize = 18;
    const postCache = {};

    function prefetchAllPosts() {
        document.querySelectorAll('[data-post-id]').forEach(el => {
            const id = el.getAttribute('data-post-id');
            if (id && !postCache[id]) {
                // Initialize cache slot with loading state or null to prevent duplicate requests
                postCache[id] = 'fetching';
                fetch('<?= URLROOT ?>/admin/get_post_ajax/' + id)
                    .then(res => res.json())
                    .then(data => {
                        if (data && data.success) {
                            postCache[id] = data;
                        } else {
                            delete postCache[id];
                        }
                    })
                    .catch(err => {
                        console.error('Prefetch error for post ' + id, err);
                        delete postCache[id];
                    });
            }
        });
    }

    function renderPostDetail(data) {
        const titleEl = document.getElementById('detailViewTitle');
        const bodyEl = document.getElementById('detailViewContent');
        const imgContainer = document.getElementById('detailViewImageContainer');
        const imgEl = document.getElementById('detailViewImage');
        const dateEl = document.getElementById('detailViewDate');
        const statusEl = document.getElementById('detailViewStatus');
        const fontDisplayEl = document.getElementById('fontSizeDisplay');

        if (titleEl) titleEl.textContent = data.title || '';
        
        // Parse and format double brackets into footnotes
        let contentHtml = data.content || '';
        // Merge consecutive blockquotes split by editors into a single unified blockout box
        contentHtml = contentHtml.replace(/<\/blockquote>\s*<blockquote[^>]*>/gi, '<br>');
        const regex = /\(\(\s*([^)]+?)\s*\)\)/g;
        let match;
        const footnotes = [];
        let index = 1;
        
        while ((match = regex.exec(contentHtml)) !== null) {
            const rawRef = match[1];
            let displayText = rawRef;
            let linkText = '';
            
            if (rawRef.includes('|')) {
                const parts = rawRef.split('|');
                displayText = parts[0].trim();
                linkText = parts[1].trim();
            }
            
            footnotes.push({
                index: index,
                displayText: displayText,
                linkText: linkText
            });
            
            const escapedText = displayText.replace(/"/g, '&quot;');
            let inlineHtml = displayText;
            if (linkText) {
                inlineHtml = `<a href="${linkText}" target="_blank" style="color: #047857; font-weight: 700; text-decoration: none;">${displayText}</a>`;
            }
            const replacement = `${inlineHtml} <sup><a href="#admin-ref-note-${index}" id="admin-ref-link-${index}" class="footnote-ref-link" title="${escapedText}" data-tooltip="${escapedText}" style="color: #047857; font-weight: 700; text-decoration: none; padding: 0 2px;">[${index}]</a></sup>`;
            contentHtml = contentHtml.replace(match[0], replacement);
            regex.lastIndex -= match[0].length - replacement.length;
            index++;
        }
        
        const wrapPartsIntoCards = (containerEl) => {
            if (!containerEl) return;
            const children = Array.from(containerEl.childNodes);
            containerEl.innerHTML = '';
            
            let currentCard = null;
            
            children.forEach(child => {
                if (child.nodeType === 1 && child.tagName.toLowerCase() === 'h2') {
                    currentCard = document.createElement('div');
                    currentCard.className = 'post-part-card';
                    containerEl.appendChild(currentCard);
                }
                
                if (!currentCard) {
                    if (child.nodeType === 3 && child.textContent.trim() === '') {
                        return;
                    }
                    currentCard = document.createElement('div');
                    currentCard.className = 'post-part-card';
                    containerEl.appendChild(currentCard);
                }
                
                currentCard.appendChild(child);
            });
        };

        if (bodyEl) {
            bodyEl.innerHTML = contentHtml;
            wrapPartsIntoCards(bodyEl);
        }

        if (dateEl) dateEl.textContent = data.created_at || '';
        if (statusEl) {
            const st = (data.status || 'published').toLowerCase();
            statusEl.textContent = st.toUpperCase();
            statusEl.className = st === 'published' ? 'post-badge post-badge-published' : 'post-badge post-badge-draft';
        }
        
        if (footnotes.length > 0 && bodyEl) {
            const footnoteContainer = document.createElement('div');
            footnoteContainer.className = 'post-footnotes-box';
            footnoteContainer.style.marginTop = '40px';
            footnoteContainer.style.padding = '24px';
            footnoteContainer.style.background = '#f8fafc';
            footnoteContainer.style.border = '1px solid #e2e8f0';
            footnoteContainer.style.borderRadius = '16px';
            
            let footnoteHtml = `<h4 style="margin: 0 0 16px 0; font-size: 1.15em; font-weight: 800; color: #1e293b; border-bottom: 2px solid #cbd5e1; padding-bottom: 8px;"><i class="fas fa-bookmark" style="color: #2563eb; margin-right: 8px;"></i>তথ্যসূত্র ও নোট (References)</h4>`;
            footnoteHtml += `<ol style="margin: 0; padding-left: 20px; font-size: 0.95em; line-height: 1.8; color: #475569;">`;
            
            footnotes.forEach(fn => {
                let text = fn.displayText;
                if (fn.linkText) {
                    text = `<a href="${fn.linkText}" target="_blank" style="color: #047857; font-weight: 700; text-decoration: none;">${fn.displayText}</a>`;
                }
                footnoteHtml += `<li id="admin-ref-note-${fn.index}" style="margin-bottom: 8px; padding-left: 4px;">
                    ${text} 
                    <a href="#admin-ref-link-${fn.index}" style="color: #047857; text-decoration: none; margin-left: 6px; font-weight: bold;" title="Back to text">↵</a>
                </li>`;
            });
            
            footnoteHtml += `</ol>`;
            footnoteContainer.innerHTML = footnoteHtml;
            bodyEl.appendChild(footnoteContainer);
        }
        
        // Clean and resolve image URL (fixes any accidental double URL or relative paths)
        let cleanImgUrl = (data.image || '').trim();
        if (cleanImgUrl) {
            const lastHttpIdx = cleanImgUrl.lastIndexOf('http://');
            const lastHttpsIdx = cleanImgUrl.lastIndexOf('https://');
            const maxIdx = Math.max(lastHttpIdx, lastHttpsIdx);
            if (maxIdx > 0) {
                cleanImgUrl = cleanImgUrl.substring(maxIdx);
            } else if (!cleanImgUrl.startsWith('http://') && !cleanImgUrl.startsWith('https://')) {
                cleanImgUrl = '<?= URLROOT ?>/' + cleanImgUrl.replace(/^\/+/, '');
            }
        }
        data.image = cleanImgUrl;

        if (imgContainer) {
            imgContainer.style.display = 'none';
        }

        // Generate canonical public frontend link and short link (always live domain for public sharing)
        const isLocalHost = window.location.hostname === 'localhost' || window.location.hostname === '127.0.0.1';
        const publicBase = isLocalHost ? 'https://response.nur-lab.com' : '<?= URLROOT ?>';
        const canonicalSlug = encodeURI(data.slug || '');
        const publicLink = publicBase + '/' + canonicalSlug;
        const shortLink = publicBase + '/p/' + data.id;
        window.currentPostPublicLink = publicLink;
        window.currentPostShortLink = shortLink;
        
        // Set social media links safely (using short link for clean, compact sharing)
        const shareFB = document.getElementById('shareFB');
        if (shareFB) shareFB.href = 'https://www.facebook.com/sharer/sharer.php?u=' + encodeURIComponent(shortLink);
        const shareWA = document.getElementById('shareWA');
        if (shareWA) shareWA.href = 'https://api.whatsapp.com/send?text=' + encodeURIComponent(data.title + '\n' + shortLink);
        const shareTwitter = document.getElementById('shareTwitter');
        if (shareTwitter) shareTwitter.href = 'https://twitter.com/intent/tweet?url=' + encodeURIComponent(shortLink) + '&text=' + encodeURIComponent(data.title);
        
        const detailShareGroup = document.getElementById('detailShareGroup');
        if (detailShareGroup) detailShareGroup.style.display = 'flex';
        
        window.currentPostDetailData = data;

        // Set Top & Floating Edit Post link and Live preview link
        const topEditBtn = document.getElementById('detailViewTopEditBtn');
        if (topEditBtn) topEditBtn.href = '<?= URLROOT ?>/admin/edit_post/' + data.id;
        const fabEditBtn = document.getElementById('fabActionEditPost');
        if (fabEditBtn) fabEditBtn.href = '<?= URLROOT ?>/admin/edit_post/' + data.id;
        const fabLiveBtn = document.getElementById('fabActionViewLive');
        if (fabLiveBtn) fabLiveBtn.href = publicLink;

        // Update small feature image thumbnail on the right and copy image button
        const headerThumbContainer = document.getElementById('detailHeaderThumbContainer');
        const headerThumbImg = document.getElementById('detailHeaderThumbImg');
        const headerThumbLink = document.getElementById('detailHeaderThumbLink');
        const btnCopyFeatureImg = document.getElementById('btnCopyFeatureImage');

        if (cleanImgUrl) {
            if (headerThumbImg) headerThumbImg.src = cleanImgUrl;
            if (headerThumbLink) headerThumbLink.href = cleanImgUrl;
            if (headerThumbContainer) headerThumbContainer.style.display = 'inline-flex';
            if (btnCopyFeatureImg) btnCopyFeatureImg.style.display = 'inline-flex';
        } else {
            if (headerThumbContainer) headerThumbContainer.style.display = 'none';
            if (btnCopyFeatureImg) btnCopyFeatureImg.style.display = 'none';
        }

        // Generate TOC for the right-side TOC button & popup
        const tocContent = document.getElementById('quickViewTocContent');
        const tocBtn = document.getElementById('quickViewTocBtn');
        if (tocContent) {
            tocContent.innerHTML = '';
            const headings = bodyEl ? bodyEl.querySelectorAll('h2, h3, h4') : [];
            if (headings.length >= 1) {
                const tocList = document.createElement('ol');
                tocList.className = 'toc-list';
                
                const toBangla = (num) => {
                    const banglaDigits = {'0':'০','1':'১','2':'২','3':'৩','4':'৪','5':'৫','6':'৬','7':'৭','8':'৮','9':'৯'};
                    return num.toString().split('').map(digit => banglaDigits[digit] || digit).join('');
                };

                let h2Count = 0;
                let h3Count = 0;
                let h4Count = 0;

                headings.forEach((heading, idx) => {
                    const headingId = 'admin-heading-sec-' + idx;
                    heading.id = headingId;
                    heading.style.scrollMarginTop = '80px';

                    const level = heading.tagName.toLowerCase();
                    let numberPrefix = '';

                    if (level === 'h2') {
                        h2Count++;
                        h3Count = 0;
                        h4Count = 0;
                        numberPrefix = toBangla(h2Count) + '. ';
                    } else if (level === 'h3') {
                        h3Count++;
                        h4Count = 0;
                        numberPrefix = toBangla(h2Count) + '.' + toBangla(h3Count) + '. ';
                    } else if (level === 'h4') {
                        h4Count++;
                        numberPrefix = toBangla(h2Count) + '.' + toBangla(h3Count) + '.' + toBangla(h4Count) + '. ';
                    }

                    const listItem = document.createElement('li');
                    listItem.className = 'toc-item toc-' + level;
                    
                    const link = document.createElement('a');
                    link.href = '#' + headingId;
                    link.innerHTML = '<span class="toc-number">' + numberPrefix + '</span>' + heading.textContent;
                    
                    // Prepend the prefix to the actual heading on the page if not already present
                    if (!heading.innerHTML.includes('toc-heading-prefix')) {
                        heading.innerHTML = '<span class="toc-heading-prefix">' + numberPrefix + '</span>' + heading.innerHTML;
                    }

                    link.addEventListener('click', function(clickEvent) {
                        clickEvent.preventDefault();

                        // Immediately mark as active in TOC
                        tocContent.querySelectorAll('.toc-item').forEach(el => {
                            el.classList.remove('active');
                            const a = el.querySelector('a');
                            if (a) a.classList.remove('active');
                        });
                        listItem.classList.add('active');
                        link.classList.add('active');

                        heading.scrollIntoView({ behavior: 'smooth', block: 'start' });
                        heading.classList.add('highlight-heading');
                        setTimeout(() => heading.classList.remove('highlight-heading'), 2000);

                        // Only auto-close on very small mobile screens (< 768px)
                        if (window.innerWidth < 768) {
                            toggleQuickViewTocMenu(false);
                        }
                    });

                    listItem.appendChild(link);
                    tocList.appendChild(listItem);
                });

                tocContent.appendChild(tocList);
                setTimeout(updateQuickViewTocActiveItem, 150);
                if (tocBtn) {
                    tocBtn.style.opacity = '1';
                    tocBtn.style.pointerEvents = 'auto';
                    tocBtn.title = 'সূচিপত্র দেখুন (' + headings.length + 'টি হেডিং)';
                }
            } else {
                tocContent.innerHTML = '<div style="text-align: center; color: #94a3b8; font-size: 13px; padding: 24px 12px;"><i class="fas fa-info-circle" style="font-size: 18px; margin-bottom: 6px; display: block; color: #cbd5e1;"></i>এই নিবন্ধে কোনো সূচিপত্র (হেডিং) নেই।</div>';
                if (tocBtn) {
                    tocBtn.style.opacity = '0.75';
                    tocBtn.title = 'এই নিবন্ধে কোনো সূচিপত্র নেই';
                }
            }
        }
    }

    function openQuickView(e, id) {
        e.preventDefault();
        e.stopPropagation();
        
        try {
            // Highlight current post in tree and table
            document.querySelectorAll('.post-node, tr[data-post-id]').forEach(el => {
                el.classList.remove('active-post');
            });
            document.querySelectorAll('[data-post-id="' + id + '"]').forEach(el => {
                el.classList.add('active-post');
            });
            
            // Auto-expand folder parent tree list if collapsed to make selected post visible in sidebar
            const activeNode = document.querySelector('.post-node.active-post');
            if (activeNode) {
                let parentList = activeNode.closest('.folder-tree-list');
                while (parentList) {
                    parentList.classList.remove('collapsed');
                    parentList.style.display = 'block';
                    
                    // Also turn the chevron icon down
                    const parentNode = parentList.previousElementSibling;
                    if (parentNode) {
                        const chevron = parentNode.querySelector('.folder-tree-toggle i');
                        if (chevron) {
                            chevron.className = 'fas fa-chevron-down';
                        }
                    }
                    parentList = parentList.parentElement.closest('.folder-tree-list');
                }
            }

            const listPanel = document.getElementById('explorerListView');
            const detailPanel = document.getElementById('explorerPostDetailView');
            if (!listPanel || !detailPanel) return;
            
            const titleEl = document.getElementById('detailViewTitle');
            const bodyEl = document.getElementById('detailViewContent');
            const imgContainer = document.getElementById('detailViewImageContainer');
            const dateEl = document.getElementById('detailViewDate');
            const statusEl = document.getElementById('detailViewStatus');
            const fontDisplayEl = document.getElementById('fontSizeDisplay');
            
            currentQuickViewFontSize = 18;
            if (bodyEl) bodyEl.style.fontSize = '18px';
            if (fontDisplayEl) {
                fontDisplayEl.textContent = '18px';
            }
            const fabFontDisplayEl = document.getElementById('fabFontSizeDisplay');
            if (fabFontDisplayEl) {
                fabFontDisplayEl.textContent = '18px';
            }
            
            // Show Master Floating Action Button
            const masterContainer = document.getElementById('quickViewMasterContainer');
            if (masterContainer) masterContainer.style.display = 'flex';
            
            // Toggle view panels
            listPanel.style.display = 'none';
            detailPanel.style.display = 'block';

            // Check postCache first
            if (postCache[id] && postCache[id] !== 'fetching') {
                renderPostDetail(postCache[id]);
            } else {
                if (titleEl) titleEl.textContent = "Loading...";
                if (bodyEl) bodyEl.innerHTML = '<div style="text-align: center; padding: 40px;"><i class="fas fa-spinner fa-spin" style="font-size: 24px; color: #2563eb;"></i></div>';
                if (imgContainer) imgContainer.style.display = 'none';
                if (dateEl) dateEl.textContent = '';
                if (statusEl) {
                    statusEl.textContent = '';
                    statusEl.className = '';
                }

                const fetchUrl = '<?= URLROOT ?>/admin/get_post_ajax/' + id;
                fetch(fetchUrl)
                    .then(res => {
                        if (!res.ok) {
                            throw new Error('HTTP Status ' + res.status);
                        }
                        return res.json();
                    })
                    .then(data => {
                        if (data && data.success) {
                            postCache[id] = data;
                            renderPostDetail(data);
                        } else {
                            if (titleEl) titleEl.textContent = "Error";
                            if (bodyEl) bodyEl.innerHTML = '<p style="color: #ef4444;">' + ((data && data.error) || 'Failed to load post content.') + '</p>';
                            const shareGroup = document.getElementById('detailShareGroup');
                            if (shareGroup) shareGroup.style.display = 'none';
                        }
                    })
                    .catch(err => {
                        if (titleEl) titleEl.textContent = "Error";
                        if (bodyEl) bodyEl.innerHTML = '<p style="color: #ef4444;">An error occurred while fetching the post: ' + err.message + '</p>';
                        const shareGroup = document.getElementById('detailShareGroup');
                        if (shareGroup) shareGroup.style.display = 'none';
                    });
            }
        } catch (err) {
            console.error('Reader Panel Error: ' + err.message);
        }
    }

    function closePostDetailView() {
        stopAutoScroll();
        // Hide Master Floating button & menu
        const masterContainer = document.getElementById('quickViewMasterContainer');
        if (masterContainer) masterContainer.style.display = 'none';
        const masterMenu = document.getElementById('quickViewMasterMenu');
        if (masterMenu) masterMenu.style.display = 'none';
        const masterIcon = document.getElementById('quickViewMasterIcon');
        if (masterIcon) masterIcon.className = 'fas fa-sliders-h';
        const masterLabel = document.getElementById('quickViewMasterBtnLabel');
        if (masterLabel) masterLabel.textContent = 'TOOLS';
        const masterBtn = document.getElementById('quickViewMasterBtn');
        if (masterBtn) masterBtn.style.background = 'linear-gradient(180deg, #2563eb, #1d4ed8)';

        // Hide TOC menu & reset TOC button state
        const tocMenu = document.getElementById('quickViewTocMenu');
        if (tocMenu) tocMenu.style.display = 'none';
        const tocIcon = document.getElementById('quickViewTocBtnIcon');
        if (tocIcon) tocIcon.className = 'fas fa-list-ol';
        const tocLabel = document.getElementById('quickViewTocBtnLabel');
        if (tocLabel) tocLabel.textContent = 'সূচিপত্র';
        const tocBtn = document.getElementById('quickViewTocBtn');
        if (tocBtn) tocBtn.style.background = 'linear-gradient(180deg, #059669, #047857)';

        const listPanel = document.getElementById('explorerListView');
        const detailPanel = document.getElementById('explorerPostDetailView');
        if (listPanel && detailPanel) {
            detailPanel.style.display = 'none';
            listPanel.style.display = 'block';
            
            // Clear highlights when returning to folder view
            document.querySelectorAll('.post-node, tr[data-post-id]').forEach(el => {
                el.classList.remove('active-post');
            });

            // Reset header thumbnail and copy image button
            window.currentPostDetailData = null;
            const headerThumbContainer = document.getElementById('detailHeaderThumbContainer');
            if (headerThumbContainer) headerThumbContainer.style.display = 'none';
            const btnCopyFeatureImg = document.getElementById('btnCopyFeatureImage');
            if (btnCopyFeatureImg) btnCopyFeatureImg.style.display = 'none';
        }
    }

    function changeFontSize(delta) {
        currentQuickViewFontSize += delta;
        if (currentQuickViewFontSize < 12) currentQuickViewFontSize = 12;
        if (currentQuickViewFontSize > 70) currentQuickViewFontSize = 70;
        
        const contentEl = document.getElementById('detailViewContent');
        if (contentEl) {
            contentEl.style.fontSize = currentQuickViewFontSize + 'px';
        }
        
        const fontDisplayEl = document.getElementById('fontSizeDisplay');
        if (fontDisplayEl) {
            fontDisplayEl.textContent = currentQuickViewFontSize + 'px';
        }
        const fabFontDisplayEl = document.getElementById('fabFontSizeDisplay');
        if (fabFontDisplayEl) {
            fabFontDisplayEl.textContent = currentQuickViewFontSize + 'px';
        }
    }

    function setExactFontSize(size) {
        currentQuickViewFontSize = parseInt(size, 10) || 18;
        if (currentQuickViewFontSize < 12) currentQuickViewFontSize = 12;
        if (currentQuickViewFontSize > 70) currentQuickViewFontSize = 70;

        const contentEl = document.getElementById('detailViewContent');
        if (contentEl) {
            contentEl.style.fontSize = currentQuickViewFontSize + 'px';
        }
        const fontDisplayEl = document.getElementById('fontSizeDisplay');
        if (fontDisplayEl) {
            fontDisplayEl.textContent = currentQuickViewFontSize + 'px';
        }
        const fabFontDisplayEl = document.getElementById('fabFontSizeDisplay');
        if (fabFontDisplayEl) {
            fabFontDisplayEl.textContent = currentQuickViewFontSize + 'px';
        }
    }

    function copyPostPublicLink() {
        const linkToCopy = window.currentPostShortLink || window.currentPostPublicLink;
        if (!linkToCopy) return;
        
        navigator.clipboard.writeText(linkToCopy)
            .then(() => {
                showToast('📋 শর্ট লিঙ্ক কপি হয়েছে: ' + linkToCopy);
                const copyBtnSpan = document.getElementById('copyLinkText');
                if (copyBtnSpan) {
                    copyBtnSpan.textContent = 'Copied!';
                    setTimeout(() => {
                        copyBtnSpan.textContent = 'Copy Short Link';
                    }, 2000);
                }
                const fabCopySpan = document.getElementById('fabCopyLinkText');
                if (fabCopySpan) {
                    fabCopySpan.textContent = 'শর্ট লিংক কপি হয়েছে!';
                    setTimeout(() => {
                        fabCopySpan.textContent = 'শর্ট লিংক কপি করুন (Short Link)';
                    }, 2000);
                }
            })
            .catch(err => {
                console.error('Failed to copy text: ', err);
            });
    }

    // Copy formatted post for Facebook (Smart Summary or Full Text)
    function copyFullPostForFacebook(btn, mode = 'smart') {
        if (!window.currentPostDetailData) {
            alert('পোস্ট লোড হচ্ছে, দয়া করে একটু অপেক্ষা করুন...');
            return;
        }
        const data = window.currentPostDetailData;
        const title = (data.title || '').trim();
        
        let formattedText = '';
        if (title) {
            formattedText += '📌 ' + title + '\n\n';
        }
        
        const tempDiv = document.createElement('div');
        let rawContent = data.content || '';
        
        // Merge split blockquotes into unified content
        rawContent = rawContent.replace(/<\/blockquote>\s*<blockquote[^>]*>/gi, '<br>');
        
        // Process double bracket footnotes (( ref | link )) or (( ref ))
        const footnotes = [];
        const fnRegex = /\(\(\s*([^)]+?)\s*\)\)/g;
        let match;
        let fnIdx = 1;
        while ((match = fnRegex.exec(rawContent)) !== null) {
            const rawRef = match[1];
            let refText = rawRef;
            let linkText = '';
            if (rawRef.includes('|')) {
                const parts = rawRef.split('|');
                refText = parts[0].trim();
                linkText = parts[1].trim();
            }
            footnotes.push({
                index: fnIdx,
                displayText: refText,
                linkText: linkText
            });
            const rep = ` [${fnIdx}]`;
            rawContent = rawContent.replace(match[0], rep);
            fnRegex.lastIndex -= (match[0].length - rep.length);
            fnIdx++;
        }
        
        tempDiv.innerHTML = rawContent;
        
        function parseNodeToFacebookText(node) {
            if (node.nodeType === Node.TEXT_NODE) {
                return node.textContent;
            }
            if (node.nodeType !== Node.ELEMENT_NODE) {
                return '';
            }
            const tag = node.tagName.toLowerCase();
            
            // Skip media and scripts
            if (tag === 'img' || tag === 'audio' || tag === 'video' || tag === 'style' || tag === 'script') {
                return '';
            }
            if (tag === 'br') {
                return '\n';
            }
            if (tag === 'hr') {
                return '\n──────────────────\n';
            }
            if (tag === 'blockquote') {
                const inner = Array.from(node.childNodes).map(parseNodeToFacebookText).join('').trim();
                if (!inner) return '';
                return '\n❝ ' + inner.replace(/\n+/g, '\n  ') + ' ❞\n\n';
            }
            if (/^h[1-6]$/.test(tag)) {
                const inner = Array.from(node.childNodes).map(parseNodeToFacebookText).join('').trim();
                if (!inner) return '';
                return '\n\n❖ ' + inner + '\n';
            }
            if (tag === 'li') {
                const inner = Array.from(node.childNodes).map(parseNodeToFacebookText).join('').trim();
                return '• ' + inner + '\n';
            }
            if (tag === 'ul' || tag === 'ol') {
                const inner = Array.from(node.childNodes).map(parseNodeToFacebookText).join('');
                return '\n' + inner + '\n';
            }
            if (tag === 'p' || tag === 'div') {
                const inner = Array.from(node.childNodes).map(parseNodeToFacebookText).join('').trim();
                if (!inner) return '';
                return inner + '\n\n';
            }
            return Array.from(node.childNodes).map(parseNodeToFacebookText).join('');
        }
        
        let bodyText = Array.from(tempDiv.childNodes).map(parseNodeToFacebookText).join('');
        bodyText = bodyText.replace(/\r\n/g, '\n').replace(/\n{3,}/g, '\n\n').trim();
        
        const isLocalHost = window.location.hostname === 'localhost' || window.location.hostname === '127.0.0.1';
        const publicBase = isLocalHost ? 'https://response.nur-lab.com' : '<?= URLROOT ?>';
        const postLink = data.id ? (publicBase + '/p/' + data.id) : (data.slug ? (publicBase + '/' + encodeURI(data.slug)) : '');
        const isSmart = (mode === 'smart');
        const MAX_SMART_CHARS = 1350; // Facebook optimal character threshold

        let isTruncated = false;

        if (isSmart && bodyText.length > MAX_SMART_CHARS) {
            // Smart paragraph extraction up to target limit
            const paragraphs = bodyText.split(/\n\n+/);
            let summaryParts = [];
            let currentLen = 0;

            for (let p of paragraphs) {
                p = p.trim();
                if (!p) continue;
                if (currentLen + p.length <= MAX_SMART_CHARS || currentLen < 500) {
                    summaryParts.push(p);
                    currentLen += p.length;
                } else {
                    isTruncated = true;
                    break;
                }
            }

            // Fallback if first paragraph was excessively long
            if (summaryParts.length === 1 && summaryParts[0].length > MAX_SMART_CHARS) {
                let firstP = summaryParts[0];
                const sentenceEnders = ['।', '?', '!', '\n', '.'];
                let cutIdx = -1;
                for (let ender of sentenceEnders) {
                    const idx = firstP.lastIndexOf(ender, MAX_SMART_CHARS);
                    if (idx > cutIdx) cutIdx = idx;
                }
                if (cutIdx > 350) {
                    summaryParts[0] = firstP.substring(0, cutIdx + 1).trim();
                } else {
                    summaryParts[0] = firstP.substring(0, MAX_SMART_CHARS).trim() + '...';
                }
                isTruncated = true;
            }

            formattedText += summaryParts.join('\n\n');
        } else {
            formattedText += bodyText;
        }

        // Append footnotes if full mode or if post was short and not truncated
        if ((!isTruncated || !isSmart) && footnotes.length > 0) {
            formattedText += '\n\n──────────────────\n📌 তথ্যসূত্র ও নোট:\n';
            footnotes.forEach(fn => {
                formattedText += `[${fn.index}] ${fn.displayText}` + (fn.linkText ? ` (${fn.linkText})` : '') + '\n';
            });
        }

        // Append attractive Read More CTA & Link
        if (postLink) {
            if (isTruncated) {
                formattedText += '\n\n...\n──────────────────\n📖 সম্পূর্ণ আলোচনাটি বিস্তারিত ও তথ্যসূত্রসহ পড়তে প্রথম কমেন্ট দেখুন।';
            } else {
                formattedText += '\n\n📖 সম্পূর্ণ আলোচনাটি বিস্তারিত ও তথ্যসূত্রসহ পড়তে প্রথম কমেন্ট দেখুন।';
            }
        }

        formattedText = formattedText.trim();
        
        const origHtml = btn.innerHTML;
        const successMsg = isSmart ? (isTruncated ? 'স্মার্ট পোস্ট কপি হয়েছে!' : 'পোস্ট কপি হয়েছে!') : 'ফুল টেক্সট কপি হয়েছে!';
        
        function onCopySuccess() {
            btn.innerHTML = '<i class="fas fa-check" style="color: #16a34a;"></i> <span>কপি হয়েছে!</span>';
            showToast(isTruncated ? '📋 ফেসবুকে পোস্ট করার জন্য স্মার্ট সামারি কপি হয়েছে (লিংক সহ)!' : '📋 পোস্ট সফলভাবে কপি হয়েছে!');
            setTimeout(() => {
                btn.innerHTML = origHtml;
            }, 2500);
        }

        navigator.clipboard.writeText(formattedText)
            .then(() => {
                onCopySuccess();
            })
            .catch(err => {
                console.error('Clipboard write error:', err);
                const ta = document.createElement('textarea');
                ta.value = formattedText;
                ta.style.position = 'fixed';
                ta.style.left = '-9999px';
                document.body.appendChild(ta);
                ta.select();
                document.execCommand('copy');
                document.body.removeChild(ta);
                onCopySuccess();
            });
    }

    // Copy Facebook comment text with read more link
    function copyCommentForFacebook(btn) {
        if (!window.currentPostDetailData) {
            alert('পোস্ট লোড হচ্ছে, দয়া করে একটু অপেক্ষা করুন...');
            return;
        }
        const data = window.currentPostDetailData;
        const isLocalHost = window.location.hostname === 'localhost' || window.location.hostname === '127.0.0.1';
        const publicBase = isLocalHost ? 'https://response.nur-lab.com' : '<?= URLROOT ?>';
        const postLink = data.id ? (publicBase + '/p/' + data.id) : (data.slug ? (publicBase + '/' + encodeURI(data.slug)) : '');

        if (!postLink) {
            alert('পোস্টের লিংক পাওয়া যায়নি!');
            return;
        }

        const commentText = '📖 সম্পূর্ণ আলোচনাটি বিস্তারিত ও তথ্যসূত্রসহ পড়তে ভিজিট করুন:\n🔗 ' + postLink;
        const origHtml = btn.innerHTML;

        function onCopySuccess() {
            btn.innerHTML = '<i class="fas fa-check" style="color: #16a34a;"></i> <span>কপি হয়েছে!</span>';
            showToast('💬 কমেন্টের টেক্সট ও লিংক সফলভাবে কপি হয়েছে!');
            setTimeout(() => {
                btn.innerHTML = origHtml;
            }, 2500);
        }

        navigator.clipboard.writeText(commentText)
            .then(() => {
                onCopySuccess();
            })
            .catch(err => {
                console.error('Clipboard write error:', err);
                const ta = document.createElement('textarea');
                ta.value = commentText;
                ta.style.position = 'fixed';
                ta.style.left = '-9999px';
                document.body.appendChild(ta);
                ta.select();
                document.execCommand('copy');
                document.body.removeChild(ta);
                onCopySuccess();
            });
    }

    // Copy feature image directly into clipboard as image blob (or image url fallback)
    async function copyPostFeatureImage(btn) {
        if (!window.currentPostDetailData || !window.currentPostDetailData.image) {
            alert('এই পোস্টে কোনো ফিচার ইমেজ পাওয়া যায়নি!');
            return;
        }
        const imgUrl = window.currentPostDetailData.image;
        const origHtml = btn.innerHTML;
        btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> <span>ছবি প্রস্তুত হচ্ছে...</span>';
        btn.disabled = true;

        const fallbackCopyUrl = (msg = 'ইমেজ লিংক কপি হয়েছে!') => {
            navigator.clipboard.writeText(imgUrl).then(() => {
                btn.innerHTML = '<i class="fas fa-link" style="color: #eab308;"></i> <span>' + msg + '</span>';
            }).catch(() => {
                btn.innerHTML = '<i class="fas fa-check"></i> <span>কপি সম্পন্ন</span>';
            }).finally(() => {
                setTimeout(() => {
                    btn.innerHTML = origHtml;
                    btn.disabled = false;
                }, 2500);
            });
        };

        const onCopySuccess = () => {
            btn.innerHTML = '<i class="fas fa-check" style="color: #16a34a;"></i> <span>ছবি কপি হয়েছে!</span>';
            setTimeout(() => {
                btn.innerHTML = origHtml;
                btn.disabled = false;
            }, 3000);
        };

        try {
            // Check if ClipboardItem API is supported
            if (typeof ClipboardItem === 'undefined' || !navigator.clipboard || !navigator.clipboard.write) {
                console.warn('ClipboardItem API not supported, falling back to URL copy');
                fallbackCopyUrl('ব্রাউজারে ইমেজ কপি সমর্থিত নয়');
                return;
            }

            // Dedicated proxy URL that converts any image format (WebP/JPEG/Drive) into pure PNG with CORS headers
            const proxyUrl = '<?= URLROOT ?>/admin/copy_image_proxy?url=' + encodeURIComponent(imgUrl);

            // In Chromium 86+, Safari 13.1+, Edge: passing a Promise to ClipboardItem preserves the user activation gesture synchronously!
            try {
                const item = new ClipboardItem({
                    'image/png': fetch(proxyUrl)
                        .then(res => {
                            if (!res.ok) throw new Error('Proxy HTTP ' + res.status);
                            return res.blob();
                        })
                });
                await navigator.clipboard.write([item]);
                onCopySuccess();
                return;
            } catch (promiseErr) {
                console.warn('Promise ClipboardItem failed, trying direct blob fetch write:', promiseErr);
                const res = await fetch(proxyUrl);
                if (!res.ok) throw new Error('Proxy HTTP ' + res.status);
                const pngBlob = await res.blob();
                await navigator.clipboard.write([
                    new ClipboardItem({ 'image/png': pngBlob })
                ]);
                onCopySuccess();
                return;
            }

        } catch (err) {
            console.warn('Image blob clipboard copy failed, falling back to URL copy:', err);
            fallbackCopyUrl('লিংক কপি হয়েছে');
        }
    }

    // Quick View Master Menu & Speed Dial Controls
    function toggleQuickViewMasterMenu() {
        const menu = document.getElementById('quickViewMasterMenu');
        const icon = document.getElementById('quickViewMasterIcon');
        const btn = document.getElementById('quickViewMasterBtn');
        const label = document.getElementById('quickViewMasterBtnLabel');
        if (!menu) return;

        // If TOC menu is open, close it first
        const tocMenu = document.getElementById('quickViewTocMenu');
        if (tocMenu && tocMenu.style.display === 'block') {
            toggleQuickViewTocMenu(false);
        }

        if (menu.style.display === 'none' || menu.style.display === '') {
            menu.style.display = 'block';
            if (icon) icon.className = 'fas fa-times';
            if (label) label.textContent = 'CLOSE';
            if (btn) btn.style.background = 'linear-gradient(180deg, #ef4444, #dc2626)';
        } else {
            menu.style.display = 'none';
            if (icon) icon.className = 'fas fa-sliders-h';
            if (label) label.textContent = 'TOOLS';
            if (btn) btn.style.background = 'linear-gradient(180deg, #2563eb, #1d4ed8)';
        }
    }

    // Quick View TOC (সূচিপত্র) Drawer / Menu Controls
    function toggleQuickViewTocMenu(forceState = null) {
        const menu = document.getElementById('quickViewTocMenu');
        const icon = document.getElementById('quickViewTocBtnIcon');
        const btn = document.getElementById('quickViewTocBtn');
        const label = document.getElementById('quickViewTocBtnLabel');
        if (!menu) return;

        // If Tools menu is open, close it first
        const masterMenu = document.getElementById('quickViewMasterMenu');
        if (masterMenu && masterMenu.style.display === 'block') {
            toggleQuickViewMasterMenu();
        }

        const willOpen = (forceState !== null) ? forceState : (menu.style.display === 'none' || menu.style.display === '');
        if (willOpen) {
            menu.style.display = 'block';
            if (icon) icon.className = 'fas fa-times';
            if (label) label.textContent = 'CLOSE';
            if (btn) btn.style.background = 'linear-gradient(180deg, #ef4444, #dc2626)';
            setTimeout(updateQuickViewTocActiveItem, 30);
        } else {
            menu.style.display = 'none';
            if (icon) icon.className = 'fas fa-list-ol';
            if (label) label.textContent = 'সূচিপত্র';
            if (btn) btn.style.background = 'linear-gradient(180deg, #059669, #047857)';
        }
    }

    // Dismiss popups when clicked outside
    document.addEventListener('click', function(e) {
        const container = document.getElementById('quickViewMasterContainer');
        if (!container) return;
        if (!container.contains(e.target)) {
            const masterMenu = document.getElementById('quickViewMasterMenu');
            if (masterMenu && masterMenu.style.display === 'block') {
                toggleQuickViewMasterMenu();
            }
            const tocMenu = document.getElementById('quickViewTocMenu');
            if (tocMenu && tocMenu.style.display === 'block') {
                toggleQuickViewTocMenu(false);
            }
        }
    });

    // Auto Scrollspy: Highlight currently visible section in Table of Contents (সূচিপত্র)
    function updateQuickViewTocActiveItem() {
        const detailPanel = document.getElementById('explorerPostDetailView');
        if (!detailPanel || detailPanel.style.display === 'none') return;

        const tocContent = document.getElementById('quickViewTocContent');
        if (!tocContent) return;

        const bodyEl = document.getElementById('detailViewContent');
        if (!bodyEl) return;

        const headings = bodyEl.querySelectorAll('h2, h3, h4');
        if (!headings || headings.length === 0) return;

        // Viewport trigger threshold: heading is considered active if top <= 160px
        const triggerOffset = 160;
        let currentActiveId = null;

        const isNearBottom = (window.innerHeight + window.scrollY) >= (document.documentElement.scrollHeight - 70);
        if (isNearBottom) {
            currentActiveId = headings[headings.length - 1].id;
        } else {
            for (let i = 0; i < headings.length; i++) {
                const rect = headings[i].getBoundingClientRect();
                if (rect.top <= triggerOffset) {
                    currentActiveId = headings[i].id;
                } else {
                    break;
                }
            }
            if (!currentActiveId && headings.length > 0) {
                const firstRect = headings[0].getBoundingClientRect();
                if (firstRect.top <= window.innerHeight * 0.75) {
                    currentActiveId = headings[0].id;
                }
            }
        }

        if (!currentActiveId) return;

        const tocItems = tocContent.querySelectorAll('.toc-item');
        let activeItem = null;

        tocItems.forEach(item => {
            const link = item.querySelector('a');
            if (link && link.getAttribute('href') === '#' + currentActiveId) {
                if (!item.classList.contains('active')) {
                    item.classList.add('active');
                    link.classList.add('active');
                }
                activeItem = item;
            } else {
                item.classList.remove('active');
                if (link) link.classList.remove('active');
            }
        });

        // Ensure active item is smoothly scrolled into view inside the TOC container
        if (activeItem) {
            const tocMenu = document.getElementById('quickViewTocMenu');
            if (tocMenu && tocMenu.style.display !== 'none') {
                activeItem.scrollIntoView({ block: 'nearest', behavior: 'smooth' });
            }
        }
    }

    // Scroll listener with requestAnimationFrame throttling for smooth performance
    let isTocScrollTicking = false;
    window.addEventListener('scroll', function() {
        if (!isTocScrollTicking) {
            window.requestAnimationFrame(function() {
                updateQuickViewTocActiveItem();
                isTocScrollTicking = false;
            });
            isTocScrollTicking = true;
        }
    }, { passive: true });

    // Smooth scroll to top of Quick View post
    function scrollQuickViewToTop() {
        const detailView = document.getElementById('explorerPostDetailView');
        if (detailView) {
            detailView.scrollIntoView({ behavior: 'smooth', block: 'start' });
        }
        window.scrollTo({ top: 0, behavior: 'smooth' });
        setTimeout(updateQuickViewTocActiveItem, 350);
    }

    // Print / Save as PDF
    function printQuickViewPost() {
        window.print();
    }

    // ==========================================
    // AUTO-SCROLL ENGINE WITH SPEED CONTROLLER
    // ==========================================
    let isAutoScrolling = false;
    let autoScrollSpeed = 1.0; // 0.5x, 1.0x, 1.5x, 2.0x, 2.5x, 3.0x, 4.0x, 5.0x
    let autoScrollRafId = null;
    let autoScrollRemainder = 0;

    function toggleAutoScroll() {
        if (isAutoScrolling) {
            stopAutoScroll();
        } else {
            startAutoScroll();
        }
    }

    function startAutoScroll() {
        if (isAutoScrolling) return;
        isAutoScrolling = true;
        autoScrollRemainder = 0;
        updateAutoScrollUI();

        // Auto-close Master Menu if open so full article reading view is unobstructed
        const masterMenu = document.getElementById('quickViewMasterMenu');
        if (masterMenu && masterMenu.style.display === 'block') {
            toggleQuickViewMasterMenu();
        }

        let lastTimestamp = performance.now();

        function step(timestamp) {
            if (!isAutoScrolling) return;

            const delta = Math.min(timestamp - lastTimestamp, 50); // cap to prevent jumps on tab unfocus
            lastTimestamp = timestamp;

            // Base speed: 25px/sec at 1.0x (comfortable, readable pacing)
            const pixelsToScroll = (25 * autoScrollSpeed * delta) / 1000;
            autoScrollRemainder += pixelsToScroll;

            if (autoScrollRemainder >= 1) {
                const movePx = Math.floor(autoScrollRemainder);
                window.scrollBy({ top: movePx, behavior: 'auto' });
                autoScrollRemainder -= movePx;
            }

            // Check if reached bottom of the document
            const scrollBottom = window.innerHeight + window.pageYOffset;
            const maxScroll = Math.max(
                document.body.scrollHeight, 
                document.documentElement.scrollHeight,
                document.body.offsetHeight, 
                document.documentElement.offsetHeight
            );

            if (scrollBottom >= maxScroll - 6) {
                stopAutoScroll();
                return;
            }

            autoScrollRafId = requestAnimationFrame(step);
        }

        autoScrollRafId = requestAnimationFrame(step);
    }

    function stopAutoScroll() {
        isAutoScrolling = false;
        if (autoScrollRafId) {
            cancelAnimationFrame(autoScrollRafId);
            autoScrollRafId = null;
        }
        updateAutoScrollUI();
    }

    function changeScrollSpeed(delta) {
        autoScrollSpeed = Math.round((autoScrollSpeed + delta) * 10) / 10;
        if (autoScrollSpeed < 0.1) autoScrollSpeed = 0.1;
        if (autoScrollSpeed > 5.0) autoScrollSpeed = 5.0;
        updateAutoScrollUI();
    }

    function setExactScrollSpeed(speed) {
        autoScrollSpeed = parseFloat(speed) || 1.0;
        if (autoScrollSpeed < 0.1) autoScrollSpeed = 0.1;
        if (autoScrollSpeed > 5.0) autoScrollSpeed = 5.0;
        updateAutoScrollUI();
    }

    function updateAutoScrollUI() {
        const speedFormatted = autoScrollSpeed.toFixed(1) + 'x';

        // 1. Top action toolbar
        const topBtn = document.getElementById('btnAutoScroll');
        const topIcon = document.getElementById('autoScrollIcon');
        const topLabel = document.getElementById('autoScrollLabel');
        const topSpeed = document.getElementById('scrollSpeedDisplay');

        if (topSpeed) topSpeed.textContent = speedFormatted;
        if (topBtn && topIcon && topLabel) {
            if (isAutoScrolling) {
                topIcon.className = 'fas fa-pause';
                topLabel.textContent = 'পজ';
                topBtn.style.background = '#ea580c';
                topBtn.style.boxShadow = '0 1px 3px rgba(234, 88, 12, 0.4)';
                topBtn.title = 'স্ক্রোল সাময়িক বন্ধ করুন (Pause)';
            } else {
                topIcon.className = 'fas fa-play';
                topLabel.textContent = 'প্লে';
                topBtn.style.background = '#9333ea';
                topBtn.style.boxShadow = '0 1px 3px rgba(147, 51, 234, 0.3)';
                topBtn.title = 'অটো স্ক্রোল চালু করুন (Play)';
            }
        }

        // 2. Right dock button
        const dockBtn = document.getElementById('quickViewScrollDockBtn');
        const dockIcon = document.getElementById('quickViewScrollDockIcon');
        const dockLabel = document.getElementById('quickViewScrollDockLabel');
        if (dockBtn && dockIcon && dockLabel) {
            if (isAutoScrolling) {
                dockBtn.classList.add('is-scrolling');
                dockIcon.className = 'fas fa-pause';
                dockLabel.textContent = 'পজ';
            } else {
                dockBtn.classList.remove('is-scrolling');
                dockIcon.className = 'fas fa-play';
                dockLabel.textContent = 'স্ক্রোল';
            }
        }

        // 3. Master Tools menu
        const masterBtn = document.getElementById('masterMenuAutoScrollBtn');
        const masterIcon = document.getElementById('masterMenuAutoScrollIcon');
        const masterLabel = document.getElementById('masterMenuAutoScrollLabel');
        const masterSpeed = document.getElementById('masterMenuSpeedDisplay');
        if (masterSpeed) masterSpeed.textContent = speedFormatted;
        if (masterBtn && masterIcon && masterLabel) {
            if (isAutoScrolling) {
                masterIcon.className = 'fas fa-pause';
                masterLabel.textContent = 'অটো স্ক্রোল পজ করুন';
                masterBtn.style.background = '#ea580c';
            } else {
                masterIcon.className = 'fas fa-play';
                masterLabel.textContent = 'অটো স্ক্রোল চালু করুন';
                masterBtn.style.background = '#9333ea';
            }
        }

        // 4. Floating mini controller bar
        const floatBar = document.getElementById('floatingAutoScrollWidget');
        const floatIcon = document.getElementById('floatAutoScrollIcon');
        const floatLabel = document.getElementById('floatAutoScrollLabel');
        const floatBtn = document.getElementById('floatBtnPlayPause');
        const floatSpeed = document.getElementById('floatScrollSpeedDisplay');

        if (floatSpeed) floatSpeed.textContent = speedFormatted;
        if (floatBar) {
            floatBar.style.display = isAutoScrolling ? 'flex' : 'none';
        }
        if (floatBtn && floatIcon && floatLabel) {
            if (isAutoScrolling) {
                floatIcon.className = 'fas fa-pause';
                floatLabel.textContent = 'পজ';
                floatBtn.style.background = '#ea580c';
            } else {
                floatIcon.className = 'fas fa-play';
                floatLabel.textContent = 'প্লে';
                floatBtn.style.background = '#9333ea';
            }
        }
    }
</script>

<!-- SortableJS for folder drag-and-drop -->
<script src="<?= URLROOT ?>/public/js/Sortable.min.js"></script>
<script>window.Sortable || document.write('<script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.2/Sortable.min.js"><\/script>')</script>
<script>
(function() {
    let sortableInstances = [];
    let dragModeActive = false;

    function saveFolderOrder(sortableList) {
        const items = sortableList.querySelectorAll(':scope > li.folder-tree-item[data-cat-id]');
        const ids = Array.from(items).map(el => parseInt(el.dataset.catId)).filter(Boolean);
        if (ids.length === 0) return;
        fetch('<?= URLROOT ?>/admin/reorder_categories', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ ids: ids })
        })
        .then(r => r.json())
        .then(data => {
            if (data.status === 'success') {
                sortableList.style.transition = 'opacity 0.2s';
                sortableList.style.opacity = '0.5';
                setTimeout(() => { sortableList.style.opacity = '1'; }, 200);
            }
        })
        .catch(e => console.error('Reorder failed', e));
    }

    function initSortable(ulEl) {
        if (!ulEl) return;
        if (typeof Sortable === 'undefined') {
            console.warn('SortableJS is not loaded. Drag-and-drop ordering disabled.');
            return;
        }
        const instance = Sortable.create(ulEl, {
            animation: 150,
            handle: '.folder-drag-handle',
            draggable: '.folder-tree-item',
            ghostClass: 'sortable-ghost',
            chosenClass: 'sortable-chosen',
            filter: '.non-draggable',
            disabled: !dragModeActive,
            group: 'nested-folders',
            fallbackOnBody: true,
            swapThreshold: 0.65,
            onEnd: function(evt) {
                const itemEl = evt.item;
                const toList = evt.to;
                const fromList = evt.from;
                
                const catId = itemEl.dataset.catId;
                const newParentId = toList.dataset.parentId || null;
                
                const siblingItems = toList.querySelectorAll(':scope > li.folder-tree-item[data-cat-id]');
                const siblingIds = Array.from(siblingItems).map(el => parseInt(el.dataset.catId)).filter(Boolean);
                
                fetch('<?= URLROOT ?>/admin/move_and_reorder_category', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({
                        id: catId,
                        parent_id: newParentId,
                        sibling_ids: siblingIds
                    })
                })
                .then(r => r.json())
                .then(data => {
                    if (data.status === 'success') {
                        toList.style.transition = 'opacity 0.2s';
                        toList.style.opacity = '0.5';
                        setTimeout(() => { toList.style.opacity = '1'; }, 200);
                        if (fromList !== toList) {
                            fromList.style.transition = 'opacity 0.2s';
                            fromList.style.opacity = '0.5';
                            setTimeout(() => { fromList.style.opacity = '1'; }, 200);
                        }
                    } else if (data.message) {
                        alert(data.message);
                        window.location.reload();
                    }
                })
                .catch(e => {
                    console.error('Drag movement failed', e);
                    window.location.reload();
                });
            }
        });
        sortableInstances.push(instance);
    }

    function initAllSortables() {
        // Destroy existing instances first to avoid duplicate bindings
        sortableInstances.forEach(inst => inst.destroy());
        sortableInstances = [];

        document.querySelectorAll('.folder-tree-list').forEach(ul => {
            initSortable(ul);
        });
    }

    function adjustSidebarFixedPosition() {
        const sidebar = document.querySelector('.explorer-sidebar');
        if (sidebar) {
            if (window.innerWidth <= 1200) {
                sidebar.style.top = '';
                sidebar.style.maxHeight = '';
                sidebar.style.height = '';
                return;
            }
            const currentHeightCalc = 'calc(100vh - 24px)';
            sidebar.style.top = '12px';
            sidebar.style.maxHeight = currentHeightCalc;
            
            // Force resolved height when TOC is shown so flex 50/50 split works
            if (sidebar.classList.contains('has-toc')) {
                sidebar.style.height = currentHeightCalc;
            } else {
                sidebar.style.height = 'auto';
            }
        }
    }

    // Export to window so AJAX loader and global handlers can call them without error
    window.initAllSortables = initAllSortables;
    window.adjustSidebarFixedPosition = adjustSidebarFixedPosition;

    function applySidebarPreferences() {
        const sidebar = document.querySelector('.explorer-sidebar');
        const treeCard = document.getElementById('sidebar-tree-card');
        const postsSubcontent = document.getElementById('sidebar-posts-subcontent');
        const mainSidebar = document.querySelector('.sidebar');
        const btnTogglePosts = document.getElementById('btn-toggle-posts');
        const btnAdjust = document.getElementById('btn-adjust-folders');

        const targets = [sidebar, treeCard, postsSubcontent, mainSidebar].filter(Boolean);

        // 1. Posts preference
        const hidePostsPref = localStorage.getItem('hidePostsInTree') === 'true';
        if (hidePostsPref) {
            targets.forEach(el => el.classList.add('hide-posts-in-tree'));
            if (btnTogglePosts) {
                btnTogglePosts.innerHTML = '<i class="fas fa-eye-slash"></i> Posts';
                btnTogglePosts.classList.remove('btn-explorer-secondary');
                btnTogglePosts.classList.add('btn-explorer-primary');
                btnTogglePosts.style.backgroundColor = '#64748b';
                btnTogglePosts.style.borderColor = '#64748b';
            }
        } else {
            targets.forEach(el => el.classList.remove('hide-posts-in-tree'));
            if (btnTogglePosts) {
                btnTogglePosts.innerHTML = '<i class="fas fa-eye"></i> Posts';
                btnTogglePosts.classList.remove('btn-explorer-primary');
                btnTogglePosts.classList.add('btn-explorer-secondary');
                btnTogglePosts.style.backgroundColor = '';
                btnTogglePosts.style.borderColor = '';
            }
        }

        // 2. Adjust/Drag Mode preference
        if (dragModeActive) {
            targets.forEach(el => el.classList.add('drag-active'));
            if (btnAdjust) {
                btnAdjust.innerHTML = '<i class="fas fa-check"></i> Done';
                btnAdjust.classList.remove('btn-explorer-secondary');
                btnAdjust.classList.add('btn-explorer-primary');
            }
        } else {
            targets.forEach(el => el.classList.remove('drag-active'));
            if (btnAdjust) {
                btnAdjust.innerHTML = '<i class="fas fa-arrows-alt"></i> Adjust';
                btnAdjust.classList.remove('btn-explorer-primary');
                btnAdjust.classList.add('btn-explorer-secondary');
            }
        }
    }

    // Delegated click listeners for sidebar buttons
    document.addEventListener('click', function(e) {
        const btnTogglePosts = e.target.closest('#btn-toggle-posts');
        if (btnTogglePosts) {
            const currentHidePref = localStorage.getItem('hidePostsInTree') === 'true';
            const newHidePref = !currentHidePref;
            localStorage.setItem('hidePostsInTree', newHidePref ? 'true' : 'false');
            applySidebarPreferences();
            return;
        }

        const btnAdjust = e.target.closest('#btn-adjust-folders');
        if (btnAdjust) {
            dragModeActive = !dragModeActive;
            applySidebarPreferences();
            sortableInstances.forEach(inst => {
                inst.option('disabled', !dragModeActive);
            });
            return;
        }

        const toggleBtn = e.target.closest('.btn-show-mode-toggle');
        if (toggleBtn) {
            const nextMode = toggleBtn.getAttribute('data-next-mode');
            document.cookie = "show_mode=" + nextMode + "; path=/; max-age=" + (86400 * 30);
            return;
        }
    });

    document.addEventListener('DOMContentLoaded', function() {
        initAllSortables();
        applySidebarPreferences();
        adjustSidebarFixedPosition();
        // prefetchAllPosts(); // Disabled to optimize CPU & RAM usage
        window.addEventListener('resize', adjustSidebarFixedPosition);
    });

    // Re-init when tree branches are expanded
    document.addEventListener('click', function(e) {
        if (e.target.closest('.folder-tree-toggle')) {
            setTimeout(initAllSortables, 100);
        }
    });

    // --- AJAX Explorer Loader Logic ---
    let lastUrlWithoutHash = window.location.pathname + window.location.search;

    function loadCategoryPage(url, shouldPushState = true) {
        // Hide the sidebar TOC container
        const tocContainer = document.getElementById('quickViewTocContainer');
        if (tocContainer) {
            tocContainer.style.display = 'none';
        }
        const sidebarEl = document.querySelector('.explorer-sidebar');
        if (sidebarEl) {
            sidebarEl.classList.remove('has-toc');
        }

        const layout = document.querySelector('.explorer-layout');
        const header = document.querySelector('.explorer-header');
        if (layout) layout.style.opacity = '0.5';
        if (header) header.style.opacity = '0.5';

        fetch(url)
            .then(response => {
                if (!response.ok) throw new Error('Network response was not ok');
                return response.text();
            })
            .then(html => {
                const parser = new DOMParser();
                const doc = parser.parseFromString(html, 'text/html');

                // 1. Update header
                const newHeader = doc.querySelector('.explorer-header');
                if (newHeader && header) {
                    header.innerHTML = newHeader.innerHTML;
                }

                // 2. Update explorer main content (breadcrumbs, subfolders, articles, pagination)
                const newMain = doc.querySelector('.explorer-main');
                const currentMain = document.querySelector('.explorer-main');
                if (newMain && currentMain) {
                    currentMain.innerHTML = newMain.innerHTML;
                }

                // 3. Update sidebar folder tree card (keeps active states, expansions, and header button synced)
                const newSidebarCard = doc.getElementById('sidebar-tree-card');
                const currentSidebarCard = document.getElementById('sidebar-tree-card');
                if (newSidebarCard && currentSidebarCard) {
                    currentSidebarCard.innerHTML = newSidebarCard.innerHTML;
                }

                // 4. Update the sidebar Root Folder node active state
                const newRootNode = doc.querySelector('.folder-tree-node');
                const currentRootNode = document.querySelector('.folder-tree-node');
                if (newRootNode && currentRootNode) {
                    currentRootNode.className = newRootNode.className;
                }

                // 5. Update modals hidden inputs (sync parent category and category IDs after AJAX navigation)
                const newNewFolderParent = doc.querySelector('#newFolderModal input[name="parent_id"]');
                const currentNewFolderParent = document.querySelector('#newFolderModal input[name="parent_id"]');
                if (newNewFolderParent && currentNewFolderParent) {
                    currentNewFolderParent.value = newNewFolderParent.value;
                }

                const newImportDocCategory = doc.querySelector('#importDocModal input[name="category_id"]');
                const currentImportDocCategory = document.querySelector('#importDocModal input[name="category_id"]');
                if (newImportDocCategory && currentImportDocCategory) {
                    currentImportDocCategory.value = newImportDocCategory.value;
                }

                const newRenameParent = doc.querySelector('#rename_parent_id');
                const currentRenameParent = document.getElementById('rename_parent_id');
                if (newRenameParent && currentRenameParent) {
                    currentRenameParent.value = newRenameParent.value;
                }

                const newMoveFolderModal = doc.getElementById('moveFolderModal');
                const currentMoveFolderModal = document.getElementById('moveFolderModal');
                if (newMoveFolderModal && currentMoveFolderModal) {
                    currentMoveFolderModal.innerHTML = newMoveFolderModal.innerHTML;
                }

                // 6. Update URL in address bar
                if (shouldPushState) {
                    history.pushState(null, '', url);
                    try {
                        const parsedUrl = new URL(url, window.location.origin);
                        lastUrlWithoutHash = parsedUrl.pathname + parsedUrl.search;
                    } catch (e) {
                        lastUrlWithoutHash = url;
                    }
                }

                // Re-initialize sortables on the newly loaded lists
                initAllSortables();
                applySidebarPreferences();
                applySubfolderViewPreference();
                // prefetchAllPosts(); // Disabled to optimize CPU & RAM usage
                // Recalculate fixed sidebar scroll offsets
                adjustSidebarFixedPosition();
            })
            .catch(error => {
                console.error('AJAX Load failed, falling back to full navigation:', error);
                window.location.href = url;
            })
            .finally(() => {
                if (layout) layout.style.opacity = '1';
                if (header) header.style.opacity = '1';
                adjustSidebarFixedPosition();
            });
    }

    // Intercept clicks on links that change categories / load pages
    document.addEventListener('click', function(e) {
        const link = e.target.closest('a');
        if (link) {
            const href = link.getAttribute('href');
            if (href) {
                const isTarget = href.includes('/admin/posts') || 
                                 href.startsWith('?category_id=') || 
                                 (href.includes('category_id=') && href.includes('page='));
                
                if (isTarget) {
                    // Filter out non-navigation actions
                    if (!href.includes('/admin/edit_post') && 
                        !href.includes('/admin/delete_post') && 
                        !href.includes('/admin/delete_folder') &&
                        !href.includes('/admin/add_post')) {
                        
                        if (!e.ctrlKey && !e.metaKey && !e.shiftKey && !e.button) {
                            e.preventDefault();
                            loadCategoryPage(href);
                        }
                    }
                }
            }
        }

        // Intercept folder-card clicks
        const folderCard = e.target.closest('.folder-card');
        if (folderCard) {
            const href = folderCard.getAttribute('data-href');
            if (href) {
                e.preventDefault();
                loadCategoryPage(href);
            }
        }
    });

    // Handle browser back/forward buttons
    window.addEventListener('popstate', function() {
        const currentUrlWithoutHash = window.location.pathname + window.location.search;
        if (currentUrlWithoutHash === lastUrlWithoutHash) {
            return;
        }
        loadCategoryPage(window.location.href, false);
    });

    // Cleanly populate left main menu sub-container
    document.addEventListener('DOMContentLoaded', function() {
        const targetContainer = document.getElementById('sidebar-posts-subcontent');
        const sidebarTreeCard = document.getElementById('sidebar-tree-card');
        
        if (targetContainer && sidebarTreeCard) {
            sidebarTreeCard.style.border = 'none';
            sidebarTreeCard.style.padding = '5px 0';
            sidebarTreeCard.style.background = 'transparent';
            sidebarTreeCard.style.boxShadow = 'none';
            targetContainer.appendChild(sidebarTreeCard);

            // Auto scroll sidebar navigation to top so All Posts is visible at top
            setTimeout(function() {
                const sidebarNav = document.querySelector('.sidebar-nav') || document.querySelector('.sidebar');
                if (sidebarNav) {
                    sidebarNav.scrollTop = 0;
                }
                const allPostsNav = document.querySelector('.nav-item-sub-wrapper') || document.querySelector('a[href*="/admin/posts"]');
                if (allPostsNav) {
                    allPostsNav.scrollIntoView({ block: 'start', behavior: 'instant' });
                }
            }, 50);
        }
        applySubfolderViewPreference();
    });
})();

function autoFixPostOrder(btn) {
    if (!confirm('আপনি কি আপলোডের সিরিয়াল (ID ASC) অনুযায়ী সকল পোস্টের টাইমস্ট্যাম্প ১ মিনিট ব্যবধানে স্বয়ংক্রিয়ভাবে সাজাতে চান? এতে পোস্টগুলো লেখার প্রকৃত ধারাবাহিকতায় সুবিন্যস্ত হয়ে যাবে।')) {
        return;
    }

    const origHtml = btn ? btn.innerHTML : '';
    if (btn) {
        btn.disabled = true;
        btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> প্রসেসিং হচ্ছে...';
    }

    fetch('<?= URLROOT ?>/admin/resequence_posts', {
        method: 'POST',
        headers: {
            'X-Requested-With': 'XMLHttpRequest'
        }
    })
    .then(res => res.json())
    .then(data => {
        if (data.status === 'success') {
            alert(data.message || 'সিরিয়াল সফলভাবে সাজানো হয়েছে!');
            location.reload();
        } else {
            alert('ত্রুটি: ' + (data.message || 'সিরিয়াল ঠিক করা যায়নি।'));
            if (btn) {
                btn.disabled = false;
                btn.innerHTML = origHtml;
            }
        }
    })
    .catch(err => {
        alert('সার্ভার রিকোয়েস্টে সমস্যা: ' + err.toString());
        if (btn) {
            btn.disabled = false;
            btn.innerHTML = origHtml;
        }
    });
}

function applyArticleFilters() {
    const url = new URL(window.location.href);
    const status = document.getElementById('filterStatus')?.value || 'all';
    const image  = document.getElementById('filterImage')?.value || 'all';
    const seo    = document.getElementById('filterSeo')?.value || 'all';
    const sort   = document.getElementById('filterSort')?.value || 'newest';

    if (status !== 'all') url.searchParams.set('status', status); else url.searchParams.delete('status');
    if (image !== 'all')  url.searchParams.set('image', image);   else url.searchParams.delete('image');
    if (seo !== 'all')    url.searchParams.set('seo', seo);       else url.searchParams.delete('seo');
    if (sort !== 'newest') url.searchParams.set('sort', sort);    else url.searchParams.delete('sort');

    url.searchParams.set('page', '1');

    if (typeof loadCategoryPage === 'function') {
        loadCategoryPage(url.toString());
    } else {
        window.location.href = url.toString();
    }
}

function resetArticleFilters() {
    const url = new URL(window.location.href);
    url.searchParams.delete('status');
    url.searchParams.delete('image');
    url.searchParams.delete('seo');
    url.searchParams.delete('sort');
    url.searchParams.set('page', '1');

    if (typeof loadCategoryPage === 'function') {
        loadCategoryPage(url.toString());
    } else {
        window.location.href = url.toString();
    }
}
function toggleHybridVectorMode() {
    window.isHybridVectorSearch = (window.isHybridVectorSearch === false);
    const btn = document.getElementById('hybridSearchToggle');
    const input = document.getElementById('postSearchInput');
    if (btn) {
        if (window.isHybridVectorSearch) {
            btn.style.borderColor = '#059669';
            btn.style.background = '#ecfdf5';
            btn.style.color = '#047857';
            if (input) input.placeholder = 'টপিক বা প্রশ্ন লিখে খুঁজুন (হাইব্রিড ভেক্টর)...';
        } else {
            btn.style.borderColor = '#cbd5e1';
            btn.style.background = '#f8fafc';
            btn.style.color = '#64748b';
            if (input) input.placeholder = 'Search posts (বাংলা / Banglish)...';
        }
    }
    if (input && input.value.trim() !== '') {
        filterPostsTable(input.value);
    }
}

function rebuildVectorIndex() {
    const btn = document.getElementById('rebuildVectorBtn');
    const orig = btn ? btn.innerHTML : '';
    if (btn) {
        btn.disabled = true;
        btn.innerHTML = '<i class="fas fa-spinner fa-spin" style="color: #2563eb;"></i>';
    }
    fetch('<?= URLROOT ?>/admin/ajax_rebuild_vectors', {
        method: 'POST',
        headers: { 'X-Requested-With': 'XMLHttpRequest' }
    })
    .then(r => r.json())
    .then(data => {
        if (data && data.success) {
            alert(`✅ ${data.indexed}টি আর্টিকেলের ভেক্টর ইনডেক্স সফলভাবে আপডেট হয়েছে (${data.elapsed_ms} ms)!`);
        } else {
            alert('ভেক্টর ইনডেক্স আপডেট করা যায়নি।');
        }
    })
    .catch(err => alert('Error: ' + err.message))
    .finally(() => {
        if (btn) {
            btn.disabled = false;
            btn.innerHTML = orig;
        }
    });
}
</script>

<?php require APPROOT . '/Views/admin/footer.php'; ?>
