<?php 
$current_page = $current_page ?? ''; 

// Automatically detect current page based on the request URL if it was not explicitly passed
if (empty($current_page)) {
    $url_path = $_GET['url'] ?? '';
    $url_parts = explode('/', rtrim($url_path, '/'));
    $action = $url_parts[1] ?? '';
    
    if (empty($action) || $action === 'index') {
        $current_page = 'dashboard';
    } else {
        // Map common secondary/edit/add action URLs back to their parent sidebar items
        $mappings = [
            'edit_post'              => 'posts',
            'add_author'             => 'authors',
            'edit_author'            => 'authors',
            'edit_category'          => 'categories',
            'answer_question'        => 'questions',
            'add_question'           => 'questions',
            'add_page'               => 'pages',
            'edit_page'              => 'pages',
            'add_menu'               => 'menus',
            'edit_menu'              => 'menus',
            'add_sub_menu'           => 'sub_menus',
            'edit_sub_menu'          => 'sub_menus',
            'add_social_link'        => 'social_links',
            'edit_social_link'       => 'social_links',
            'add_product'            => 'products',
            'edit_product'           => 'products',
            'edit_customer'          => 'customers',
            'add_delivery_charge'    => 'delivery_charges',
            'edit_delivery_charge'   => 'delivery_charges',
            'order_detail'           => 'orders',
            'add_team_member'        => 'team',
            'edit_team_member'       => 'team',
            'add_scope'              => 'scopes',
            'edit_scope'             => 'scopes',
            'add_about_section'      => 'about_sections',
            'edit_about_section'     => 'about_sections',
            'add_review'             => 'reviews',
            'edit_review'            => 'reviews',
            'add_faq'                => 'faqs',
            'edit_faq'               => 'faqs',
            'add_slide'              => 'slides',
            'edit_slide'             => 'slides',
            'add_sidebar_slide'      => 'sidebar_slides',
            'edit_sidebar_slide'     => 'sidebar_slides',
            'add_yt_video'           => 'yt_videos',
            'edit_yt_video'          => 'yt_videos',
            'add_user'               => 'users',
            'edit_user'              => 'users',
            'manage_permissions'     => 'permissions'
        ];
        
        if (isset($mappings[$action])) {
            $current_page = $mappings[$action];
        } else {
            $current_page = $action;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="referrer" content="strict-origin-when-cross-origin">
    <title><?= $data['settings']['site_title'] ?? 'Admin Panel' ?> - Dashboard</title>
    
    <!-- Favicon -->
    <?php if (!empty($data['settings']['site_favicon'])): ?>
        <link rel="icon" type="image/png" href="<?= $data['settings']['site_favicon'] ?>">
    <?php endif; ?>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css" integrity="sha512-Kc323vGBEqzTmouAECnVceyQqyqdsSiqLQISBL29aUW4U/M7pSPA/gEUZQqv1cwx4OnYxTxve5UMg5GT6L4JJg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="<?= URLROOT ?>/public/css/admin.css?v=<?= @filemtime(FCPATH . 'css/admin.css') ?: '2.0' ?>">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>if(typeof Chart==='undefined'){document.write('<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/4.4.1/chart.umd.js"><\/script>');}</script>
    <script>if(typeof Chart==='undefined'){document.write('<script src="https://unpkg.com/chart.js@4.4.1/dist/chart.umd.js"><\/script>');}</script>
    <!-- jQuery & Cropper.js -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.6.1/cropper.min.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.6.1/cropper.min.js"></script>

    <!-- CSRF Meta Tags & Universal AJAX Interceptor -->
    <meta name="csrf-token-name" content="<?= csrf_token() ?>">
    <meta name="csrf-hash" content="<?= csrf_hash() ?>">
    <meta name="csrf-header" content="<?= config('Security')->headerName ?>">
    <script>
    (function() {
        const tokenName = '<?= csrf_token() ?>';
        const tokenHash = '<?= csrf_hash() ?>';
        const headerName = '<?= config('Security')->headerName ?>';
        
        window.CSRF_TOKEN_NAME = tokenName;
        window.CSRF_HASH = tokenHash;
        window.CSRF_HEADER = headerName;

        const originalFetch = window.fetch;
        window.fetch = function(url, options) {
            options = options || {};
            const method = (options.method || 'GET').toUpperCase();
            const isRelative = typeof url === 'string' && !url.match(/^(?:[a-z]+:)?\/\//i);
            const isSameOrigin = typeof url === 'string' && (isRelative || url.startsWith(window.location.origin));
            
            if (isSameOrigin) {
                if (!options.headers) {
                    options.headers = {};
                }
                
                if (options.headers instanceof Headers) {
                    if (!options.headers.has('X-Requested-With')) {
                        options.headers.set('X-Requested-With', 'XMLHttpRequest');
                    }
                    if (['POST', 'PUT', 'DELETE', 'PATCH'].includes(method) && tokenHash) {
                        if (!options.headers.has(headerName)) {
                            options.headers.set(headerName, tokenHash);
                        }
                    }
                } else if (Array.isArray(options.headers)) {
                    const hasReqWith = options.headers.some(h => h[0].toLowerCase() === 'x-requested-with');
                    if (!hasReqWith) options.headers.push(['X-Requested-With', 'XMLHttpRequest']);
                    if (['POST', 'PUT', 'DELETE', 'PATCH'].includes(method) && tokenHash) {
                        const hasCsrf = options.headers.some(h => h[0].toLowerCase() === headerName.toLowerCase());
                        if (!hasCsrf) options.headers.push([headerName, tokenHash]);
                    }
                } else {
                    if (!options.headers['X-Requested-With']) {
                        options.headers['X-Requested-With'] = 'XMLHttpRequest';
                    }
                    if (['POST', 'PUT', 'DELETE', 'PATCH'].includes(method) && tokenHash) {
                        if (!options.headers[headerName]) {
                            options.headers[headerName] = tokenHash;
                        }
                    }
                }
                
                if (['POST', 'PUT', 'DELETE', 'PATCH'].includes(method) && options.body instanceof FormData && tokenName && tokenHash) {
                    if (!options.body.has(tokenName)) {
                        options.body.append(tokenName, tokenHash);
                    }
                }
            }
            
            return originalFetch.call(this, url, options);
        };
        
        if (window.jQuery) {
            window.jQuery.ajaxSetup({
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    [headerName]: tokenHash
                }
            });
        }
    })();
    </script>
    <style>
        :root {
            --primary: #2563eb;
            --primary-light: #eff6ff;
            --primary-dark: #1d4ed8;
            --bg-light: #f8fafc;
            --text-main: #1e293b;
            --text-muted: #64748b;
            --gold: #c5a059;
        }
        body {
            background: var(--bg-light) !important;
        }
        body.sidebar-collapsed .sidebar {
            width: 80px !important;
        }
        body.sidebar-collapsed .main-content {
            margin-left: 80px !important;
            width: calc(100% - 80px) !important;
            padding: 1.5rem !important;
        }
        body.sidebar-collapsed #admin-3d-canvas {
            left: 80px !important;
            width: calc(100% - 80px) !important;
        }
        body.sidebar-collapsed .sidebar-logo span,
        body.sidebar-collapsed .sidebar-logo h2,
        body.sidebar-collapsed .nav-item span,
        body.sidebar-collapsed .nav-label,
        body.sidebar-collapsed .dropdown-arrow {
            display: none !important;
        }
        body.sidebar-collapsed .sidebar {
            overflow-y: auto !important;
            overflow-x: visible !important;
        }
        body.sidebar-collapsed .sidebar-nav {
            overflow: visible !important;
            max-height: none !important;
        }
        body.sidebar-collapsed .sidebar-logo {
            justify-content: center !important;
            padding: 15px 5px !important;
        }
        body.sidebar-collapsed .sidebar-logo a {
            justify-content: center;
        }
        body.sidebar-collapsed .nav-item {
            justify-content: center !important;
            padding: 12px !important;
            border-right: none !important;
        }
        body.sidebar-collapsed .nav-item i:first-child {
            margin-right: 0 !important;
            font-size: 1.25rem;
        }
        body.sidebar-collapsed #sidebar-collapse-btn {
            left: 67px !important;
        }
        body.sidebar-collapsed #sidebar-collapse-btn i {
            transform: rotate(180deg);
        }

        /* Floating Circular Collapse Toggle on the Right Edge (Fixed) */
        #sidebar-collapse-btn {
            position: fixed !important;
            top: 20px;
            left: 287px;
            width: 26px;
            height: 26px;
            background: #ffffff !important;
            border: 1px solid #cbd5e1 !important;
            border-radius: 50% !important;
            color: #475569 !important;
            display: flex !important;
            align-items: center !important;
            justify-content: center !important;
            cursor: pointer;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.12), 0 1px 3px rgba(0, 0, 0, 0.08);
            z-index: 1050;
            transition: left 0.25s cubic-bezier(0.16, 1, 0.3, 1), transform 0.2s ease, background 0.2s ease, border-color 0.2s ease, color 0.2s ease;
            padding: 0 !important;
        }
        #sidebar-collapse-btn:hover {
            background: #f8fafc !important;
            color: #2563eb !important;
            border-color: #94a3b8 !important;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.16);
            transform: scale(1.1);
        }
        #sidebar-collapse-btn i {
            font-size: 11px !important;
            transition: transform 0.25s ease;
        }

        @media (max-width: 992px) {
            #sidebar-collapse-btn {
                display: none !important;
            }
        }
        
        /* Collapsed Sidebar Hover Submenu CSS */
        body.sidebar-collapsed .nav-group {
            position: relative;
        }
        body.sidebar-collapsed .dropdown-wrapper {
            position: relative;
            z-index: 105;
        }
        body.sidebar-collapsed .dropdown-wrapper .dropdown-content {
            display: none;
            position: fixed !important;
            left: 65px !important;
            top: 0;
            background: #ffffff !important;
            border: 1px solid #e2e8f0 !important;
            border-radius: 12px !important;
            box-shadow: 0 10px 25px rgba(0,0,0,0.1) !important;
            padding: 8px !important;
            width: 220px !important;
            z-index: 9999 !important;
            flex-direction: column !important;
            gap: 2px !important;
        }
        body.sidebar-collapsed .dropdown-content a {
            display: flex !important;
            padding: 8px 12px !important;
            color: #64748b !important;
            text-decoration: none !important;
            font-size: 0.88rem !important;
            font-weight: 500 !important;
            border-radius: 8px !important;
            transition: all 0.2s !important;
            gap: 8px !important;
        }
        body.sidebar-collapsed .dropdown-content a:hover {
            background: #eff6ff !important;
            color: #2563eb !important;
        }
        body.sidebar-collapsed .dropdown-content a i {
            display: inline-block !important;
        }
        body {
            color: var(--text-main) !important;
            margin: 0;
            font-family: 'Inter', sans-serif;
            overflow-x: hidden;
        }
        .sidebar {
            width: 300px;
            height: 100vh;
            background: #ffffff;
            position: fixed;
            top: 0;
            left: 0;
            z-index: 100;
            border-right: 1px solid #f1f5f9;
        }
        .main-content {
            margin-left: 300px;
            padding: 2.5rem;
            min-height: 100vh;
            background: var(--bg-light);
            position: relative;
            z-index: 1;
        }
        .admin-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 3rem;
            border-bottom: 1px solid #e2e8f0;
            padding-bottom: 1.5rem;
        }
        .user-profile {
            display: flex;
            align-items: center;
            gap: 1rem;
            padding: 0.5rem 1rem;
            background: #ffffff;
            border-radius: 12px;
            border: 1px solid #e2e8f0;
        }
        .avatar {
            width: 35px;
            height: 35px;
            background: var(--primary);
            color: white;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
        }
        #admin-3d-canvas {
            position: fixed;
            top: 0;
            left: 300px;
            width: calc(100% - 300px);
            height: 100%;
            z-index: 0;
            opacity: 0.1;
            pointer-events: none;
        }
        .tox-tinymce-aux {
            z-index: 9990 !important;
        }
        .btn-visit-site {
            background: white;
            border: 1.5px solid var(--primary);
            color: var(--primary);
            padding: 10px 20px;
            border-radius: 10px;
            text-decoration: none;
            font-weight: 600;
            transition: 0.3s;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .btn-visit-site:hover { background: var(--primary); color: white; }
        
        .dashboard-two-col {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 2rem;
        }
        
        .categories-grid {
            display: grid;
            grid-template-columns: 1fr 2fr;
            gap: 2rem;
        }
        
        .grid-two-equal {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 2rem;
        }
        
        .form-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 25px;
        }

        .full-width { 
            grid-column: span 2; 
        }
        
        @media (max-width: 992px) {
            .sidebar { 
                width: 270px !important; 
                transform: translateX(-100%) !important; 
                transition: transform 0.3s !important; 
                overflow-y: auto !important;
                overflow-x: hidden !important;
            }
            .sidebar.mobile-active { transform: translateX(0) !important; }
            body.sidebar-collapsed .sidebar {
                width: 270px !important;
                transform: translateX(-100%) !important;
            }
            body.sidebar-collapsed .sidebar.mobile-active {
                transform: translateX(0) !important;
            }
            body.sidebar-collapsed .main-content {
                margin-left: 0 !important;
                width: 100% !important;
                padding: 8px !important;
            }
            body.sidebar-collapsed .sidebar-logo span,
            body.sidebar-collapsed .sidebar-logo h2,
            body.sidebar-collapsed .nav-item span,
            body.sidebar-collapsed .nav-label,
            body.sidebar-collapsed .dropdown-arrow {
                display: inline-block !important;
            }
            body.sidebar-collapsed .sidebar-logo {
                justify-content: space-between !important;
                padding: 20px 16px !important;
            }
            body.sidebar-collapsed .nav-item {
                justify-content: flex-start !important;
                padding: 10px 14px !important;
            }
            body.sidebar-collapsed .nav-item i:first-child {
                margin-right: 14px !important;
            }
            .main-content { margin-left: 0 !important; width: 100% !important; padding: 8px !important; }
            #admin-3d-canvas { left: 0 !important; width: 100% !important; }
            .mobile-nav-toggle { display: flex !important; }
            .top-navbar {
                padding: 10px 0 !important;
                margin-bottom: 20px !important;
            }
            .admin-header {
                flex-direction: column !important;
                align-items: flex-start !important;
                gap: 1.5rem !important;
                margin-bottom: 2rem !important;
            }
            .admin-header-title-section {
                flex-direction: column !important;
                align-items: flex-start !important;
                gap: 1rem !important;
            }
            .dashboard-two-col {
                grid-template-columns: 1fr !important;
                gap: 1.5rem !important;
            }
            .categories-grid {
                grid-template-columns: 1fr !important;
                gap: 1.5rem !important;
            }
            .grid-two-equal {
                grid-template-columns: 1fr !important;
                gap: 1.5rem !important;
            }
            .admin-card {
                padding: 12px !important;
                border-radius: 12px !important;
            }
            .data-table-container, .table-responsive {
                overflow-x: auto !important;
                -webkit-overflow-scrolling: touch;
                width: 100% !important;
            }
            .data-table th, .data-table td, .admin-table th, .admin-table td {
                white-space: normal !important;
                word-break: break-word !important;
            }
            .data-table th:nth-child(2), .data-table td:nth-child(2),
            .data-table th:nth-child(3), .data-table td:nth-child(3),
            .data-table th:nth-child(4), .data-table td:nth-child(4) {
                display: none !important;
            }
            .form-grid {
                grid-template-columns: 1fr !important;
                gap: 15px !important;
            }
            .full-width {
                grid-column: span 1 !important;
            }
            #yt-preview iframe {
                height: 220px !important;
            }
        }

        /* Crisp Light Modern Sidebar (Matching exact reference screenshot) */
        .sidebar {
            width: 300px;
            height: 100vh;
            background: #ffffff;
            position: fixed;
            top: 0;
            left: 0;
            z-index: 100;
            border-right: 1px solid #f1f5f9;
            display: flex;
            flex-direction: column;
            overflow-y: auto;
            overflow-x: visible !important;
            scrollbar-width: none !important;
            -ms-overflow-style: none !important;
            font-family: 'Plus Jakarta Sans', 'Inter', sans-serif;
            box-shadow: 1px 0 6px rgba(0, 0, 0, 0.02);
        }
        .sidebar::-webkit-scrollbar {
            display: none !important;
            width: 0 !important;
            height: 0 !important;
        }

        .sidebar-logo {
            padding: 12px 14px 10px 14px;
            border-bottom: 1px solid #f8fafc;
            margin-bottom: 4px;
            position: relative;
        }

        .sidebar-nav {
            padding: 0 8px 25px;
            display: flex;
            flex-direction: column;
            gap: 0px !important;
        }

        .nav-group {
            display: flex;
            flex-direction: column;
            margin-bottom: 4px !important;
            gap: 0px !important;
        }

        .nav-label {
            font-size: 0.64rem;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            color: #94a3b8;
            font-weight: 700;
            padding: 6px 10px 2px !important;
            margin: 0 !important;
            font-family: inherit;
        }

        /* Ultra-compact, clean spacing between menus */
        .nav-item {
            display: flex;
            align-items: center;
            padding: 4px 10px !important;
            color: #1e293b !important;
            text-decoration: none;
            border-radius: 6px;
            font-size: 0.87rem !important;
            font-weight: 600;
            line-height: 1.2;
            transition: all 0.12s ease;
            margin: 0 0 1px 0 !important;
            border-right: none !important;
            background: transparent;
            cursor: pointer;
            user-select: none;
            letter-spacing: -0.01em;
            min-height: 30px !important;
            height: 30px !important;
            box-sizing: border-box;
        }

        .nav-item i:first-child {
            width: 18px;
            margin-right: 8px !important;
            font-size: 0.94rem !important;
            color: #64748b;
            transition: all 0.12s ease;
            text-align: center;
            flex-shrink: 0;
        }

        .nav-item:hover {
            background: #f8fafc;
            color: #0f172a !important;
            transform: none !important;
        }

        .nav-item:hover i:first-child {
            color: #334155;
        }

        /* Active / Selected Item */
        .nav-item.active {
            background: #f0f4f9 !important;
            color: #0f172a !important;
            font-weight: 700 !important;
            box-shadow: none !important;
        }

        .nav-item.active i:first-child {
            color: #0f172a !important;
        }

        /* Dropdown Chevron arrow */
        .dropdown-arrow {
            margin-left: auto;
            font-size: 0.68rem;
            color: #64748b;
            font-weight: 600;
            transition: transform 0.2s ease, color 0.12s;
        }

        .nav-item:hover .dropdown-arrow {
            color: #334155;
        }

        .dropdown-content {
            display: none;
            padding-left: 8px;
            margin: 1px 0 2px 10px !important;
            border-left: 1.5px solid #e2e8f0;
            flex-direction: column;
            gap: 0px !important;
        }

        .dropdown-content a {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 4px 8px !important;
            color: #475569 !important;
            text-decoration: none;
            font-size: 0.83rem !important;
            font-weight: 500;
            border-radius: 5px;
            transition: all 0.12s ease;
            min-height: 26px !important;
            height: 26px !important;
            margin-bottom: 1px !important;
        }

        .dropdown-content a i {
            font-size: 0.78rem;
            color: #94a3b8;
            width: 14px;
            text-align: center;
            transition: all 0.15s ease;
        }

        .dropdown-content a:hover, 
        .dropdown-content a.active-sub {
            background: #f1f5f9;
            color: #0f172a !important;
            font-weight: 600;
        }

        .dropdown-content a:hover i, 
        .dropdown-content a.active-sub i {
            color: #0f172a;
        }

        /* Subcontent Folder Tree in Left Sidebar */
        #sidebar-posts-subcontent .folder-tree-node {
            color: #475569 !important;
            border-radius: 6px;
        }
        #sidebar-posts-subcontent .folder-tree-node a {
            color: #475569 !important;
            font-size: 13px;
        }
        #sidebar-posts-subcontent .folder-tree-node:hover {
            background: #f1f5f9 !important;
            color: #0f172a !important;
        }
        #sidebar-posts-subcontent .folder-tree-node:hover a {
            color: #0f172a !important;
        }
        #sidebar-posts-subcontent .folder-tree-node.active {
            background: #eff6ff !important;
            color: #1d4ed8 !important;
            font-weight: 600 !important;
        }
        #sidebar-posts-subcontent .folder-tree-node.active a {
            color: #1d4ed8 !important;
        }

        /* User Profile & Other elements */
        .user-profile-dropdown {
            position: relative;
        }
        
        .user-profile {
            cursor: pointer;
            padding: 8px 15px;
            border-radius: 12px;
            transition: 0.3s;
        }
        
        .user-profile:hover {
            background: rgba(0,0,0,0.03);
        }
        
        .profile-dropdown-content {
            display: none;
            position: absolute;
            top: calc(100% + 10px);
            right: 0;
            background: white;
            min-width: 180px;
            border-radius: 15px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
            border: 1px solid #f1f5f9;
            z-index: 1100;
            overflow: hidden;
            animation: slideUp 0.3s ease;
        }
        
        @keyframes slideUp {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        .profile-dropdown-content a {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 20px;
            color: #475569;
            text-decoration: none;
            font-size: 0.9rem;
            font-weight: 500;
            transition: 0.2s;
        }
        
        .profile-dropdown-content a:hover {
            background: #f8fafc;
            color: var(--primary);
        }

        /* ============================================================
           RESPONSIVE LAYER — mobile / tablet support
           ============================================================ */
        @media (max-width: 992px) {
            /* Data visible rakhbe — column lukiye na fele table scroll korbe */
            .data-table th:nth-child(2), .data-table td:nth-child(2),
            .data-table th:nth-child(3), .data-table td:nth-child(3),
            .data-table th:nth-child(4), .data-table td:nth-child(4) {
                display: table-cell !important;
            }
            .data-table-container, .table-responsive, .vt-table-wrap {
                overflow-x: auto !important;
                -webkit-overflow-scrolling: touch;
            }
            .main-content { padding: 14px !important; }
            .admin-header {
                gap: 14px !important;
                margin-bottom: 20px !important;
                padding-bottom: 14px !important;
            }
        }

        @media (max-width: 768px) {
            .main-content {
                padding: 58px 12px 24px 12px !important;
            }
            .mobile-nav-toggle {
                top: .75rem !important;
                right: .75rem !important;
                width: 42px !important;
                height: 42px !important;
            }
            .top-navbar { padding: 8px 0 !important; margin-bottom: 14px !important; }
            .admin-header {
                flex-direction: column !important;
                align-items: stretch !important;
                gap: 12px !important;
                margin-bottom: 16px !important;
                padding-bottom: 12px !important;
            }
            .admin-header-title-section { gap: .5rem !important; }
            .admin-header h1, .main-content > h1, .main-content > h2,
            .page-title, .page-header h1, .card-title {
                font-size: 1.2rem !important;
                line-height: 1.4 !important;
                word-break: break-word;
            }
            .admin-card { padding: 14px !important; border-radius: 12px !important; }
            .btn-visit-site { width: 100% !important; justify-content: center !important; }
            .user-profile { padding: .4rem .7rem !important; gap: .6rem !important; }

            /* Inline fixed multi-column grids → ek column */
            [style*="grid-template-columns: 1fr 1fr"],
            [style*="grid-template-columns:1fr 1fr"],
            [style*="grid-template-columns: 2fr 1fr"],
            [style*="grid-template-columns:2fr 1fr"],
            [style*="grid-template-columns: 1.15fr 0.85fr"],
            [style*="grid-template-columns: 1fr 340px"],
            [style*="grid-template-columns:1fr 340px"],
            [style*="grid-template-columns: 1fr 380px"],
            [style*="grid-template-columns: 380px 1fr"],
            [style*="grid-template-columns: 360px 1fr"],
            [style*="grid-template-columns: 1fr 1fr 1fr"],
            [style*="grid-template-columns: 1fr 1fr 1fr 1fr"],
            [style*="grid-template-columns: repeat(2, 1fr)"],
            [style*="grid-template-columns:repeat(2, 1fr)"],
            [style*="grid-template-columns: repeat(2,1fr)"],
            [style*="grid-template-columns:repeat(2,1fr)"],
            [style*="grid-template-columns: repeat(2, minmax(0,1fr))"],
            [style*="grid-template-columns: 1.5fr 1fr"],
            [style*="grid-template-columns:1.5fr 1fr"] {
                grid-template-columns: 1fr !important;
            }
            [style*="grid-template-columns: repeat(6, 1fr)"],
            [style*="grid-template-columns:repeat(6, 1fr)"],
            [style*="grid-template-columns: repeat(5, 1fr)"],
            [style*="grid-template-columns:repeat(5, 1fr)"] {
                grid-template-columns: repeat(3, minmax(0, 1fr)) !important;
            }
            [style*="grid-template-columns: repeat(4, 1fr)"],
            [style*="grid-template-columns:repeat(4, 1fr)"],
            [style*="grid-template-columns: repeat(4,1fr)"],
            [style*="grid-template-columns:repeat(4,1fr)"],
            [style*="grid-template-columns: repeat(3, 1fr)"],
            [style*="grid-template-columns:repeat(3, 1fr)"],
            [style*="grid-template-columns: repeat(3,1fr)"] {
                grid-template-columns: repeat(2, minmax(0, 1fr)) !important;
            }

            /* Generic safety net */
            .main-content img,
            .main-content video,
            .main-content iframe,
            .admin-card img,
            .admin-card iframe,
            .admin-card video {
                max-width: 100% !important;
            }
            .main-content pre, .admin-card pre {
                overflow-x: auto !important;
                max-width: 100%;
            }
            .main-content iframe[src*="youtube"],
            #yt-preview iframe { width: 100% !important; height: 200px !important; }

            /* Table gulo — nijer vitore horizontal scroll */
            .main-content table {
                display: block !important;
                width: 100% !important;
                max-width: 100% !important;
                overflow-x: auto !important;
                -webkit-overflow-scrolling: touch;
            }
            .main-content table th { white-space: nowrap; }

            /* Modal / popup */
            .modal, .modal-dialog, .modal-content,
            [class*="modal-content"], [class*="popup-box"] {
                width: 100% !important;
                max-width: 100% !important;
                margin: 0 !important;
                border-radius: 12px !important;
            }
            .modal-dialog { max-height: 92vh; overflow-y: auto; }

            .form-grid, .form-grid-2, .form-row, .odb-form-grid,
            .odb-form-grid-bottom, .odb-fields-column,
            .theme-settings-layout, .mini-bento-grid, .mini-cards-grid,
            .storage-option-group, .authors-grid-layout, .qc-grid, .yt-cat-layout {
                grid-template-columns: 1fr !important;
                gap: 14px !important;
            }
            .media-picker-content {
                width: 96% !important;
                max-width: 100% !important;
                max-height: 92vh !important;
                border-radius: 14px !important;
            }
            .full-width { grid-column: span 1 !important; }

            .admin-header-actions, .header-actions, .page-actions, .btn-row {
                display: flex !important;
                flex-wrap: wrap !important;
                gap: 8px !important;
                width: 100% !important;
            }
        }

        @media (max-width: 480px) {
            .main-content { padding: 54px 10px 20px 10px !important; }
            .mobile-nav-toggle {
                top: .55rem !important;
                right: .55rem !important;
                width: 40px !important;
                height: 40px !important;
                border-radius: 10px !important;
            }
            .admin-card { padding: 12px !important; border-radius: 10px !important; }
            .admin-header h1, .main-content > h1, .main-content > h2,
            .page-title, .page-header h1 { font-size: 1.1rem !important; }
            .admin-card h2, .admin-card h3 { font-size: 1.02rem !important; }
            .main-content table th,
            .main-content table td {
                font-size: .78rem !important;
                padding: 8px 7px !important;
            }
            .btn, .btn-primary, .btn-secondary, .btn-danger, .btn-success,
            .btn-visit-site, button.btn, a.btn {
                width: 100% !important;
                justify-content: center !important;
                text-align: center !important;
            }
            .user-profile .avatar { width: 30px !important; height: 30px !important; }
            .nav-item { font-size: .95rem !important; }
        }
    </style>

    <script>
        window.onerror = function(msg, url, line) {
            if (msg && (msg.indexOf('Chart is not defined') !== -1 || msg.indexOf('Script error') !== -1 || msg.indexOf('Unexpected end of input') !== -1 || msg.indexOf('SyntaxError') !== -1)) {
                console.warn("Handled Non-Fatal Admin Script Error:", msg, "at line:", line, "URL:", url);
                return true;
            }
            console.error("Global Admin Script Error:", msg, "URL:", url, "Line:", line);
            return false;
        };

        function toggleProfileDropdown(event) {
            event.stopPropagation();
            const dropdown = document.getElementById('profileDropdown');
            dropdown.style.display = dropdown.style.display === 'block' ? 'none' : 'block';
        }

        window.addEventListener('click', function() {
            const dropdown = document.getElementById('profileDropdown');
            if (dropdown) dropdown.style.display = 'none';
        });

        function toggleSidebarCollapse(event) {
            if (event) event.stopPropagation();
            document.body.classList.toggle('sidebar-collapsed');
            const isCollapsed = document.body.classList.contains('sidebar-collapsed');
            localStorage.setItem('sidebar-collapsed', isCollapsed ? 'true' : 'false');
        }

        document.addEventListener('DOMContentLoaded', function() {
            document.querySelectorAll('.sidebar .nav-item').forEach(item => {
                const span = item.querySelector('span');
                if (span) {
                    item.setAttribute('title', span.textContent.trim());
                }
            });

            // Collapsed Sidebar Fixed Submenu JS Positioning & Hover Bridge
            const wrappers = document.querySelectorAll('.dropdown-wrapper');
            wrappers.forEach(wrap => {
                const navItem = wrap.querySelector('.nav-item');
                const content = wrap.querySelector('.dropdown-content');
                let hoverTimeout;

                function showSubmenu() {
                    clearTimeout(hoverTimeout);
                    if (!document.body.classList.contains('sidebar-collapsed')) return;
                    
                    const rect = navItem.getBoundingClientRect();
                    content.style.top = rect.top + 'px';
                    content.style.display = 'flex';
                }

                function hideSubmenu() {
                    hoverTimeout = setTimeout(() => {
                        if (document.body.classList.contains('sidebar-collapsed')) {
                            content.style.display = 'none';
                        }
                    }, 350); // Increased delay to allow slower mouse transition
                }

                wrap.addEventListener('mouseenter', showSubmenu);
                wrap.addEventListener('mouseleave', hideSubmenu);
                content.addEventListener('mouseenter', showSubmenu);
                content.addEventListener('mouseleave', hideSubmenu);
            });
        });
    </script>
<body class="<?= $current_page === 'posts' ? 'sidebar-collapsed' : '' ?>">
    <script>
        // Immediately restore sidebar preference if saved in localStorage
        if (localStorage.getItem('sidebar-collapsed') !== null) {
            if (localStorage.getItem('sidebar-collapsed') === 'true') {
                document.body.classList.add('sidebar-collapsed');
            } else {
                document.body.classList.remove('sidebar-collapsed');
            }
        }
    </script>
    
    <!-- Mobile Header/Toggle -->
    <div class="mobile-nav-toggle" style="position: fixed; top: 1.25rem; right: 1.25rem; z-index: 1100; background: var(--primary); color: white; width: 45px; height: 45px; border-radius: 12px; display: none; align-items: center; justify-content: center; cursor: pointer; box-shadow: 0 4px 15px rgba(0, 107, 67, 0.35);">
        <i class="fas fa-bars" style="font-size: 1.2rem;"></i>
    </div>

    <!-- Sidebar Overlay -->
    <div id="sidebar-overlay" style="position: fixed; inset: 0; background: rgba(15,23,42,0.4); backdrop-filter: blur(4px); z-index: 95; display: none;"></div>

    <!-- Fixed Floating Collapse Toggle Button on the Right Edge -->
    <button id="sidebar-collapse-btn" type="button" onclick="toggleSidebarCollapse(event)" title="Collapse / expand sidebar">
        <i class="fas fa-angle-left"></i>
    </button>

    <div class="sidebar">
        <div class="sidebar-logo" style="display: flex; align-items: center; justify-content: space-between; gap: 8px;">
            <a href="<?= URLROOT ?>/admin" style="text-decoration: none; display: flex; align-items: center; gap: 10px; overflow: hidden; white-space: nowrap; min-width: 0;">
                <?php if (!empty($settings['site_logo'])): ?>
                    <img src="<?= resolve_setting_image($settings['site_logo']) ?>" alt="Logo" style="max-height: 40px; width: auto; object-fit: contain; flex-shrink: 0;">
                <?php else: ?>
                    <h2 style="color: #0f172a; margin: 0; font-size: 1.35rem; font-weight: 800; letter-spacing: -0.02em; flex-shrink: 0;">NUR<span style="color: #2563eb;">LAB</span></h2>
                <?php endif; ?>
            </a>
        </div>
        
        <nav class="sidebar-nav">
            <div style="margin-bottom: 4px; display: flex; flex-direction: column; gap: 1px;">
                <a href="<?= URLROOT ?>/admin" class="nav-item <?= $current_page == 'dashboard' || $current_page == '' ? 'active' : '' ?>">
                    <i class="fas fa-border-all"></i><span>Dashboard</span>
                </a>
                <a href="<?= URLROOT ?>/" target="_blank" class="nav-item">
                    <i class="fas fa-globe"></i><span>Visit Website</span>
                </a>

                <?php $visitor_tracking_active = in_array($current_page, ['visitor_overview', 'visitor_searches', 'visitor_locations', 'visitor_visits', 'visitor_reports', 'visitor_security']); ?>
                <div class="dropdown-wrapper">
                    <div class="nav-item has-dropdown <?= $visitor_tracking_active ? 'active' : '' ?>">
                        <i class="fas fa-chart-line" style="color: #059669;"></i><span>Visitor Tracking</span>
                        <i class="fas fa-chevron-down dropdown-arrow"></i>
                    </div>
                    <div class="dropdown-content" <?= $visitor_tracking_active ? 'style="display: block;"' : '' ?>>
                        <a href="<?= URLROOT ?>/admin/visitor_overview" class="<?= $current_page == 'visitor_overview' ? 'active-sub' : '' ?>">
                            <i class="fas fa-tachometer-alt"></i> Overview & Trends
                        </a>
                        <a href="<?= URLROOT ?>/admin/visitor_searches" class="<?= $current_page == 'visitor_searches' ? 'active-sub' : '' ?>">
                            <i class="fas fa-search"></i> Search Tracking
                        </a>
                        <a href="<?= URLROOT ?>/admin/visitor_locations" class="<?= $current_page == 'visitor_locations' ? 'active-sub' : '' ?>">
                            <i class="fas fa-map-marker-alt"></i> IP & Countries
                        </a>
                        <a href="<?= URLROOT ?>/admin/visitor_visits" class="<?= $current_page == 'visitor_visits' ? 'active-sub' : '' ?>">
                            <i class="fas fa-shoe-prints"></i> Live Visits & Sources
                        </a>
                        <a href="<?= URLROOT ?>/admin/visitor_reports" class="<?= $current_page == 'visitor_reports' ? 'active-sub' : '' ?>">
                            <i class="fas fa-file-csv"></i> Reports & Export
                        </a>
                        <a href="<?= URLROOT ?>/admin/visitor_security" class="<?= $current_page == 'visitor_security' ? 'active-sub' : '' ?>">
                            <i class="fas fa-shield-alt"></i> Security & IP Block
                        </a>
                    </div>
                </div>
            </div>

            <div class="nav-group">
                <div class="nav-label">Content Management</div>
                <div class="nav-item-sub-wrapper">
                    <a href="<?= URLROOT ?>/admin/posts" class="nav-item <?= $current_page == 'posts' ? 'active' : '' ?>">
                        <i class="fas fa-newspaper"></i><span>All Posts</span>
                    </a>
                    <div id="sidebar-posts-subcontent" style="padding-left: 0px; margin-top: 5px; <?= $current_page == 'posts' ? '' : 'display: none;' ?>"></div>
                </div>
                <a href="<?= URLROOT ?>/admin/add_post" class="nav-item <?= $current_page == 'add_post' ? 'active' : '' ?>">
                    <i class="fas fa-plus-circle"></i><span>Add New Post</span>
                </a>

                <a href="<?= URLROOT ?>/admin/media" class="nav-item <?= $current_page == 'media' ? 'active' : '' ?>">
                    <i class="fas fa-photo-video"></i><span>Media Library</span>
                </a>
                <a href="<?= URLROOT ?>/admin/comments" class="nav-item <?= $current_page == 'comments' ? 'active' : '' ?>">
                    <i class="fas fa-comments"></i><span>Comments</span>
                </a>

                <?php $seerah_active = in_array($current_page, ['seerah_books', 'add_seerah_book', 'edit_seerah_book']); ?>
                <div class="dropdown-wrapper">
                    <div class="nav-item has-dropdown <?= $seerah_active ? 'active' : '' ?>">
                        <i class="fas fa-book-journal-whills" style="color: #10b981;"></i><span>Seerah Books</span>
                        <i class="fas fa-chevron-down dropdown-arrow"></i>
                    </div>
                    <div class="dropdown-content" <?= $seerah_active ? 'style="display: block;"' : '' ?>>
                        <a href="<?= URLROOT ?>/admin/seerah_books" class="<?= $current_page == 'seerah_books' ? 'active-sub' : '' ?>">
                            <i class="fas fa-list"></i> All Seerah Books
                        </a>
                        <a href="<?= URLROOT ?>/admin/add_seerah_book" class="<?= $current_page == 'add_seerah_book' ? 'active-sub' : '' ?>">
                            <i class="fas fa-plus"></i> Add New Book
                        </a>
                    </div>
                </div>

                <?php $book_writing_active = in_array($current_page, ['book_writing', 'add_book', 'edit_book']); ?>
                <div class="dropdown-wrapper">
                    <div class="nav-item has-dropdown <?= $book_writing_active ? 'active' : '' ?>">
                        <i class="fas fa-book" style="color: #2563eb;"></i><span>Book Writing</span>
                        <i class="fas fa-chevron-down dropdown-arrow"></i>
                    </div>
                    <div class="dropdown-content" <?= $book_writing_active ? 'style="display: block;"' : '' ?>>
                        <a href="<?= URLROOT ?>/admin/book_writing" class="<?= $current_page == 'book_writing' ? 'active-sub' : '' ?>">
                            <i class="fas fa-list"></i> All Books
                        </a>
                        <a href="<?= URLROOT ?>/admin/add_book" class="<?= $current_page == 'add_book' ? 'active-sub' : '' ?>">
                            <i class="fas fa-upload"></i> Upload Book
                        </a>
                    </div>
                </div>

                <?php $scripture_active = in_array($current_page, ['quran_manage', 'hadith_manage']); ?>
                <div class="dropdown-wrapper">
                    <div class="nav-item has-dropdown <?= $scripture_active ? 'active' : '' ?>">
                        <i class="fas fa-book-quran" style="color: #059669;"></i><span>Quran &amp; Hadith</span>
                        <i class="fas fa-chevron-down dropdown-arrow"></i>
                    </div>
                    <div class="dropdown-content" <?= $scripture_active ? 'style="display: block;"' : '' ?>>
                        <a href="<?= URLROOT ?>/admin/quran_manage" class="<?= $current_page == 'quran_manage' ? 'active-sub' : '' ?>">
                            <i class="fas fa-quran"></i> Al-Quran &amp; DB
                        </a>
                        <a href="<?= URLROOT ?>/admin/hadith_manage" class="<?= $current_page == 'hadith_manage' ? 'active-sub' : '' ?>">
                            <i class="fas fa-book-open"></i> Al-Hadith &amp; DB
                        </a>
                    </div>
                </div>

                <?php $user_mgmt_active = in_array($current_page, ['site_users', 'add_site_user', 'edit_site_user', 'duas']); ?>
                <div class="dropdown-wrapper">
                    <div class="nav-item has-dropdown <?= $user_mgmt_active ? 'active' : '' ?>">
                        <i class="fas fa-users" style="color: #059669;"></i><span>Users &amp; Panel</span>
                        <i class="fas fa-chevron-down dropdown-arrow"></i>
                    </div>
                    <div class="dropdown-content" <?= $user_mgmt_active ? 'style="display: block;"' : '' ?>>
                        <a href="<?= URLROOT ?>/admin/site_users" class="<?= in_array($current_page, ['site_users', 'add_site_user', 'edit_site_user']) ? 'active-sub' : '' ?>">
                            <i class="fas fa-user-cog"></i> User Management
                        </a>
                        <a href="<?= URLROOT ?>/admin/duas" class="<?= $current_page == 'duas' ? 'active-sub' : '' ?>">
                            <i class="fas fa-hands-praying"></i> Dua Management
                        </a>
                        <a href="<?= URLROOT ?>/user/panel" target="_blank">
                            <i class="fas fa-eye"></i> User Panel Preview
                        </a>
                    </div>
                </div>

                <?php $author_active = in_array($current_page ?? '', ['authors', 'add_author', 'edit_author', 'author_requests', 'author_posts']); ?>
                <div class="dropdown-wrapper">
                    <div class="nav-item has-dropdown <?= $author_active ? 'active' : '' ?>">
                        <i class="fas fa-user-check" style="color:#f59e0b;"></i><span>Author Management</span>
                        <i class="fas fa-chevron-down dropdown-arrow"></i>
                    </div>
                    <div class="dropdown-content" <?= $author_active ? 'style="display: block;"' : '' ?>>
                        <a href="<?= URLROOT ?>/admin/authors" class="<?= in_array($current_page ?? '', ['authors', 'add_author', 'edit_author']) ? 'active-sub' : '' ?>">
                            <i class="fas fa-user-pen"></i> Authors
                        </a>
                        <a href="<?= URLROOT ?>/admin/author_requests" class="<?= ($current_page ?? '') == 'author_requests' ? 'active-sub' : '' ?>">
                            <i class="fas fa-user-plus"></i> Author Requests
                        </a>
                        <a href="<?= URLROOT ?>/admin/author_posts" class="<?= ($current_page ?? '') == 'author_posts' ? 'active-sub' : '' ?>">
                            <i class="fas fa-file-signature"></i> Author Posts (Pending Review)
                        </a>
                    </div>
                </div>

                <?php $records_active = in_array($current_page, ['records', 'records_add', 'records_persons', 'records_person_view', 'records_categories', 'records_verification', 'open_database', 'open_database_add', 'open_database_records', 'open_database_categories', 'open_database_verification']); ?>
                <div class="dropdown-wrapper">
                    <div class="nav-item has-dropdown <?= $records_active ? 'active' : '' ?>">
                        <i class="fas fa-database"></i><span>Records</span>
                        <i class="fas fa-chevron-down dropdown-arrow"></i>
                    </div>
                    <div class="dropdown-content" <?= $records_active ? 'style="display: block;"' : '' ?>>
                        <a href="<?= URLROOT ?>/admin/records" class="<?= in_array($current_page, ['records', 'records_add', 'open_database_records', 'open_database_add', 'open_database']) ? 'active-sub' : '' ?>">
                            <i class="fas fa-list-ul"></i> Record List
                        </a>
                        <a href="<?= URLROOT ?>/admin/records_categories" class="<?= in_array($current_page, ['records_categories', 'open_database_categories']) ? 'active-sub' : '' ?>">
                            <i class="fas fa-tags"></i> Categories
                        </a>
                        <a href="<?= URLROOT ?>/admin/records_verification" class="<?= in_array($current_page, ['records_verification', 'open_database_verification']) ? 'active-sub' : '' ?>">
                            <i class="fas fa-check-double"></i> Verification Section
                        </a>
                    </div>
                </div>
            </div>

            <div class="nav-group">
                <div class="nav-label">Communication</div>
                <a href="<?= URLROOT ?>/admin/questions" class="nav-item <?= $current_page == 'questions' ? 'active' : '' ?>">
                    <i class="fas fa-question-circle"></i><span>User Questions</span>
                </a>
                <a href="<?= URLROOT ?>/admin/question_categories" class="nav-item <?= $current_page == 'question_categories' ? 'active' : '' ?>">
                    <i class="fas fa-folder-open"></i><span>Q&A Categories</span>
                </a>
                <a href="<?= URLROOT ?>/admin/subscribers" class="nav-item <?= $current_page == 'subscribers' ? 'active' : '' ?>">
                    <i class="fas fa-envelope-open-text"></i><span>Newsletter</span>
                </a>
                <a href="<?= URLROOT ?>/admin/messages" class="nav-item <?= $current_page == 'messages' ? 'active' : '' ?>">
                    <i class="fas fa-inbox"></i><span>Inbox Messages</span>
                </a>
                <?php
                $cmPending = 0;
                try {
                    require_once APPPATH . 'Helpers/CommunityHelper.php';
                    $cmPending = \App\Helpers\CommunityHelper::pendingReportCount();
                } catch (\Throwable $e) {}
                ?>
                <a href="<?= URLROOT ?>/admin/community" class="nav-item <?= $current_page == 'community' ? 'active' : '' ?>">
                    <i class="fas fa-comments"></i><span>Community Messages</span>
                    <?php if ($cmPending > 0): ?><span style="margin-left:auto;background:#ef4444;color:#fff;border-radius:999px;padding:1px 7px;font-size:0.68rem;font-weight:800;"><?= $cmPending > 99 ? '99+' : $cmPending ?></span><?php endif; ?>
                </a>
                <a href="<?= URLROOT ?>/admin/donations" class="nav-item <?= $current_page == 'donations' ? 'active' : '' ?>">
                    <i class="fas fa-hand-holding-heart"></i><span>Donation Logs</span>
                </a>
            </div>

            <div class="nav-group">
                <div class="nav-label">System Control</div>
                <a href="<?= URLROOT ?>/admin/pages" class="nav-item <?= $current_page == 'pages' ? 'active' : '' ?>">
                    <i class="fas fa-file-alt"></i><span>Static Pages</span>
                </a>
                <?php $menu_manager_active = in_array($current_page, ['menus', 'add_menu', 'edit_menu', 'sub_menus', 'social_links', 'add_sub_menu', 'edit_sub_menu']); ?>
                <div class="dropdown-wrapper">
                    <div class="nav-item has-dropdown <?= $menu_manager_active ? 'active' : '' ?>">
                        <i class="fas fa-list"></i><span>Menu Manager</span>
                        <i class="fas fa-chevron-down dropdown-arrow"></i>
                    </div>
                    <div class="dropdown-content" <?= $menu_manager_active ? 'style="display: block;"' : '' ?>>
                        <a href="<?= URLROOT ?>/admin/menus" class="<?= in_array($current_page, ['menus', 'add_menu', 'edit_menu']) ? 'active-sub' : '' ?>">
                            <i class="fas fa-bars"></i> Main Menu
                        </a>
                        <a href="<?= URLROOT ?>/admin/sub_menus" class="<?= in_array($current_page, ['sub_menus', 'add_sub_menu', 'edit_sub_menu']) ? 'active-sub' : '' ?>">
                            <i class="fas fa-link"></i> Top Menu Bar
                        </a>
                        <a href="<?= URLROOT ?>/admin/social_links" class="<?= $current_page == 'social_links' ? 'active-sub' : '' ?>">
                            <i class="fas fa-share-nodes"></i> Social Media Links
                        </a>
                    </div>
                </div>

                <a href="<?= URLROOT ?>/admin/team" class="nav-item <?= $current_page == 'team' ? 'active' : '' ?>">
                    <i class="fas fa-users-cog"></i><span>Team Members</span>
                </a>
                <a href="<?= URLROOT ?>/admin/scopes" class="nav-item <?= $current_page == 'scopes' ? 'active' : '' ?>">
                    <i class="fas fa-briefcase"></i><span>Scopes of Work</span>
                </a>
                <a href="<?= URLROOT ?>/admin/about_sections" class="nav-item <?= $current_page == 'about_sections' ? 'active' : '' ?>">
                    <i class="fas fa-circle-info"></i><span>About Sections</span>
                </a>
                <a href="<?= URLROOT ?>/admin/reviews" class="nav-item <?= $current_page == 'reviews' ? 'active' : '' ?>">
                    <i class="fas fa-star"></i><span>Reader Reviews</span>
                </a>
                <a href="<?= URLROOT ?>/admin/faqs" class="nav-item <?= $current_page == 'faqs' ? 'active' : '' ?>">
                    <i class="fas fa-question-circle"></i><span>FAQs</span>
                </a>

                <a href="<?= URLROOT ?>/admin/hero_section" class="nav-item <?= $current_page == 'hero_section' ? 'active' : '' ?>">
                    <i class="fas fa-desktop"></i><span>Hero Section</span>
                </a>

                <a href="<?= URLROOT ?>/admin/sidebar_slides" class="nav-item <?= $current_page == 'sidebar_slides' ? 'active' : '' ?>">
                    <i class="fas fa-image"></i><span>Sidebar Slider (1:1)</span>
                </a>

                <div class="dropdown-wrapper">
                    <div class="nav-item has-dropdown <?= $current_page == 'youtube' ? 'active' : '' ?>">
                        <i class="fab fa-youtube"></i><span>YouTube Settings</span>
                        <i class="fas fa-chevron-down dropdown-arrow"></i>
                    </div>
                    <div class="dropdown-content" <?= $current_page == 'youtube' || strpos($current_page, 'yt_') === 0 ? 'style="display: block;"' : '' ?>>
                        <a href="<?= URLROOT ?>/admin/youtube" class="<?= $current_page == 'youtube' ? 'active-sub' : '' ?>">
                            <i class="fas fa-broadcast-tower"></i> YouTube Live & Notification
                        </a>
                        <a href="<?= URLROOT ?>/admin/yt_videos" class="<?= $current_page == 'yt_videos' ? 'active-sub' : '' ?>">
                            <i class="fas fa-play-circle"></i> All YouTube Video
                        </a>
                        <a href="<?= URLROOT ?>/admin/add_yt_video" class="<?= $current_page == 'add_yt_video' ? 'active-sub' : '' ?>">
                            <i class="fas fa-plus-square"></i> Add YouTube Video
                        </a>
                        <a href="<?= URLROOT ?>/admin/yt_categories" class="<?= $current_page == 'yt_categories' ? 'active-sub' : '' ?>">
                            <i class="fas fa-tags"></i> Category
                        </a>
                    </div>
                </div>
                
                <?php $settings_active = in_array($current_page, ['settings', 'mcp', 'storage_settings', 'payment_settings', 'payment_methods', 'payment_gateway', 'permissions', 'users', 'backup', 'system_update', 'facebook_pixel', 'google_analytics', 'sitemap']); ?>
                <div class="dropdown-wrapper">
                    <div class="nav-item has-dropdown <?= $settings_active ? 'active' : '' ?>">
                        <i class="fas fa-cog"></i><span>Settings</span>
                        <i class="fas fa-chevron-down dropdown-arrow"></i>
                    </div>
                    <div class="dropdown-content" <?= $settings_active ? 'style="display: block;"' : '' ?>>
                        <a href="<?= URLROOT ?>/admin/settings" class="<?= $current_page == 'settings' ? 'active-sub' : '' ?>">
                            <i class="fas fa-sliders-h"></i> Site Settings
                        </a>
                        <a href="<?= URLROOT ?>/admin/mcp" class="<?= $current_page == 'mcp' ? 'active-sub' : '' ?>">
                            <i class="fas fa-network-wired" style="color: #6366f1;"></i> MCP Server & API
                        </a>
                        <a href="<?= URLROOT ?>/admin/storage_settings" class="<?= $current_page == 'storage_settings' ? 'active-sub' : '' ?>">
                            <i class="fab fa-google-drive" style="color: #0f9d58;"></i> Google Drive / Storage
                        </a>
                        <a href="<?= URLROOT ?>/admin/payment_settings" class="<?= in_array($current_page, ['payment_settings', 'payment_methods', 'payment_gateway']) ? 'active-sub' : '' ?>">
                            <i class="fas fa-credit-card"></i> Payment Methods
                        </a>
                        <a href="<?= URLROOT ?>/admin/sitemap" class="<?= $current_page == 'sitemap' ? 'active-sub' : '' ?>">
                            <i class="fas fa-sitemap"></i> Site Map
                        </a>
                        <a href="<?= URLROOT ?>/admin/google_analytics" class="<?= $current_page == 'google_analytics' ? 'active-sub' : '' ?>">
                            <i class="fab fa-google"></i> Google Analytics
                        </a>
                        <a href="<?= URLROOT ?>/admin/facebook_pixel" class="<?= $current_page == 'facebook_pixel' ? 'active-sub' : '' ?>">
                            <i class="fab fa-facebook"></i> Facebook Pixel
                        </a>
                        <a href="<?= URLROOT ?>/admin/system_update" class="<?= $current_page == 'system_update' ? 'active-sub' : '' ?>">
                            <i class="fas fa-sync-alt"></i> System Update
                        </a>
                        <a href="<?= URLROOT ?>/admin/permissions" class="<?= $current_page == 'permissions' ? 'active-sub' : '' ?>">
                            <i class="fas fa-user-tag"></i> Roles & Permissions
                        </a>
                        <a href="<?= URLROOT ?>/admin/users" class="<?= $current_page == 'users' ? 'active-sub' : '' ?>">
                            <i class="fas fa-users"></i> Users & Staff
                        </a>
                        <a href="<?= URLROOT ?>/admin/backup" class="<?= $current_page == 'backup' ? 'active-sub' : '' ?>">
                            <i class="fas fa-database"></i> Database Backup
                        </a>
                    </div>
                </div>
            </div>

            <div style="margin-top: 3rem; padding-top: 1.5rem; border-top: 1px solid rgba(0,0,0,0.05); padding-bottom: 2rem;">
                <a href="<?= URLROOT ?>/admin/logout" class="nav-item" style="color: #ef4444;">
                    <i class="fas fa-sign-out-alt"></i><span>Logout</span>
                </a>
            </div>
        </nav>
    </div>

    <div class="main-content">
        <!-- Reusable Media Picker Component -->
        <?php require APPROOT . '/Views/admin/inc/media_picker.php'; ?>

        <header class="top-navbar" style="display: none;">
        </header>
