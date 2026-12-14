<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->setDefaultNamespace('App\Controllers');
$routes->setDefaultController('Home');
$routes->setDefaultMethod('index');
$routes->setTranslateURIDashes(false);
$routes->set404Override();
$routes->setAutoRoute(true);

// Main Routes
$routes->get('/', 'Home::index');
$routes->get('sitemap.xml', 'Home::sitemap');
$routes->get('q&a', 'Home::qa');
$routes->get('q%26a', 'Home::qa');
$routes->get('qa', 'Home::qa');
$routes->get('p/(:num)', 'Home::redirectPostById/$1');
$routes->get('api/og_banner', 'Home::ogBanner');
$routes->get('og-image.jpg', 'Home::ogBanner');
$routes->post('comment/(:num)', 'Home::comment/$1');
$routes->get('posts', 'Home::redirectBlog');
$routes->get('posts/(:any)', 'Home::redirectBlog/$1');

// Public author profile page (username based)
$routes->get('author/(:segment)', 'Home::author/$1');

$routes->get('home/module/(:any)', 'Home::module/$1');
$routes->get('module/(:any)', 'Home::module/$1');
$routes->get('sirat', 'Home::sirat');
$routes->get('seerah', 'Home::sirat');
$routes->get('prophets-tree', 'ProphetsTree::index');
$routes->get('profet-tree', 'ProphetsTree::index');
$routes->get('records', 'Home::records');
$routes->get('api/records_expand_folder', 'Home::api_records_expand_folder');
$routes->get('references', 'Home::references');
$routes->get('scripture-index', 'Home::references');
$routes->get('open_database', 'Home::open_database');
$routes->get('open-database', 'Home::open_database');

// Islamic Data DB API Routes
$routes->get('api/quran/surah', 'Home::api_quran_surah');
$routes->get('api/quran/tafsir', 'Home::api_quran_tafsir');
$routes->get('api/quran/wbw', 'Home::api_quran_wbw');
$routes->get('api/quran/translations', 'Home::api_quran_translations');

// User Panel & Sync Routes
$routes->get('user', 'User::panel');
$routes->get('user/panel', 'User::panel');
$routes->post('user/panel', 'User::panel');
$routes->get('user/login', 'User::login');
$routes->post('user/login', 'User::login');
$routes->get('user/register', 'User::register');
$routes->post('user/register', 'User::register');
$routes->get('user/verify', 'User::verify');
$routes->post('user/verify', 'User::verify');
$routes->post('user/resend_code', 'User::resend_code');
$routes->get('user/logout', 'User::logout');
$routes->get('user/bookmarks', 'User::panel');
$routes->post('user/bookmarks', 'User::panel');
$routes->get('user/notes', 'User::panel');
$routes->post('user/notes', 'User::panel');
$routes->get('user/hifz', 'User::panel');
$routes->post('user/hifz', 'User::panel');
$routes->get('user/hadith_bookmarks', 'User::panel');
$routes->post('user/hadith_bookmarks', 'User::panel');
$routes->get('user/saved_posts', 'User::panel');
$routes->post('user/saved_posts', 'User::panel');
$routes->get('user/highlights', 'User::panel');
$routes->post('user/highlights', 'User::panel');
$routes->get('user/questions', 'User::panel');
$routes->post('user/questions', 'User::panel');
$routes->get('user/notifications', 'User::panel');
$routes->post('user/notifications', 'User::panel');
$routes->get('user/community', 'User::panel');
$routes->post('user/community', 'User::panel');
$routes->get('user/ibadat', 'User::panel');
$routes->post('user/ibadat', 'User::panel');
$routes->get('user/quran_plan', 'User::panel');
$routes->post('user/quran_plan', 'User::panel');
$routes->get('user/duas', 'User::panel');
$routes->post('user/duas', 'User::panel');
$routes->get('user/settings', 'User::panel');
$routes->post('user/settings', 'User::panel');
$routes->get('user/comments', 'User::panel');
$routes->post('user/comments', 'User::panel');
$routes->get('user/profile', 'User::panel');
$routes->post('user/profile', 'User::panel');
$routes->get('user/author', 'User::panel');
$routes->post('user/author', 'User::panel');
$routes->get('user/my_posts', 'User::panel');
$routes->post('user/my_posts', 'User::panel');
$routes->get('user/public_profile', 'User::panel');
$routes->post('user/public_profile', 'User::panel');
$routes->get('user/quran', 'User::panel');
$routes->get('user/hadith', 'User::panel');
$routes->match(['GET', 'POST'], 'user/author_request', 'User::author_request');
$routes->post('user/author_post_save', 'User::author_post_save');
$routes->get('user/author_post_delete/(:num)', 'User::author_post_delete/$1');
$routes->post('user/author_post_delete/(:num)', 'User::author_post_delete/$1');
$routes->get('admin/author_requests', 'Admin::author_requests');
$routes->post('admin/approve_author_request/(:num)', 'Admin::approve_author_request/$1');
$routes->post('admin/reject_author_request/(:num)', 'Admin::reject_author_request/$1');
$routes->post('admin/set_author_slug/(:num)', 'Admin::set_author_slug/$1');
$routes->get('api/user/quran/state', 'User::api_quran_state');
$routes->post('api/user/quran/sync', 'User::api_quran_sync');
$routes->get('api/user/hadith/bookmarks', 'User::api_hadith_bookmarks');
$routes->post('api/user/hadith/bookmark', 'User::api_hadith_bookmark');
$routes->post('api/user/post/bookmark', 'User::api_post_bookmark');
$routes->get('api/user/post/highlights', 'User::api_post_highlights');
$routes->post('api/user/post/highlight', 'User::api_post_highlight');
$routes->post('api/user/notifications/read', 'User::api_notifications_read');
$routes->get('api/prayer_times', 'User::api_prayer_times');
$routes->get('api/user/community/messages', 'User::api_community_messages');
$routes->post('api/user/ibadat/dhikr', 'User::api_ibadat_dhikr');
$routes->post('api/user/ibadat/prayer', 'User::api_ibadat_prayer');
$routes->post('api/user/ibadat/fast', 'User::api_ibadat_fast');
$routes->get('quran/(:num)/(:num)', 'Home::quran');
$routes->get('hadith/(:segment)/(:num)', 'Home::hadith');
$routes->get('api/hadith/books', 'Home::api_hadith_books');
$routes->get('api/hadith/chapters', 'Home::api_hadith_chapters');
$routes->get('api/hadith/list', 'Home::api_hadith_list');
$routes->get('api/hadith/overrides', 'Home::api_hadith_overrides');
$routes->get('api/hadith/batch', 'Home::api_hadith_batch');
$routes->post('api/hadith/sync', 'Home::api_hadith_sync');
// Public Quran & Hadith REST API v1
$routes->get('api/v1/quran/surahs', 'Home::api_v1_quran_surahs');
$routes->get('api/v1/quran/surah/(:num)', 'Home::api_v1_quran_surah/$1');
$routes->get('api/v1/quran/ayah/(:num)/(:num)', 'Home::api_v1_quran_ayah/$1/$2');
$routes->get('api/v1/hadith/books', 'Home::api_hadith_books');
$routes->get('api/v1/hadith/(:segment)/(:num)', 'Home::api_v1_hadith_single/$1/$2');
$routes->get('api/v1/hadith/(:segment)', 'Home::api_v1_hadith_book/$1');
$routes->get('api-docs', 'Home::api_docs');
$routes->get('admin/quran_manage', 'Admin::quran_manage');
$routes->post('admin/quran_save_override', 'Admin::quran_save_override');
$routes->post('admin/quran_save_features', 'Admin::quran_save_features');
$routes->match(['GET', 'POST'], 'admin/duas', 'Admin::duas');
$routes->get('admin/site_users', 'Admin::site_users');
$routes->get('admin/add_site_user', 'Admin::add_site_user');
$routes->post('admin/add_site_user', 'Admin::add_site_user');
$routes->get('admin/edit_site_user/(:num)', 'Admin::edit_site_user/$1');
$routes->post('admin/edit_site_user/(:num)', 'Admin::edit_site_user/$1');
$routes->get('admin/delete_site_user/(:num)', 'Admin::delete_site_user/$1');
$routes->get('admin/ban_site_user/(:num)', 'Admin::ban_site_user/$1');
$routes->get('admin/unban_site_user/(:num)', 'Admin::unban_site_user/$1');
$routes->post('admin/quran_delete_override', 'Admin::quran_delete_override');
$routes->post('admin/quran_sync_surah', 'Admin::quran_sync_surah');
$routes->get('admin/hadith_manage', 'Admin::hadith_manage');
$routes->post('admin/hadith_save_override', 'Admin::hadith_save_override');
$routes->post('admin/hadith_delete_override', 'Admin::hadith_delete_override');
$routes->post('admin/hadith_sync_book', 'Admin::hadith_sync_book');
$routes->post('admin/scripture_db_save', 'Admin::scripture_db_save');
$routes->post('admin/scripture_db_test', 'Admin::scripture_db_test');
$routes->post('admin/scripture_db_create_table', 'Admin::scripture_db_create_table');
$routes->get('home/check_yt_live_ajax', 'Home::check_yt_live_ajax');
$routes->get('api/check_yt_live', 'Home::check_yt_live_ajax');

// MCP Server & API Routes
$routes->match(['GET', 'POST', 'OPTIONS'], 'api/mcp', 'McpApi::index');
$routes->match(['GET', 'POST'], 'admin/mcp', 'Admin::mcp');

$routes->match(['GET', 'POST'], 'admin/resequence_posts', 'Admin::resequence_posts');

// Admin Routes
$routes->get('admin', 'Admin::index');
$routes->get('admin/quick_db_backup', 'Admin::quick_db_backup');
$routes->get('admin/visitor_overview', 'Admin::visitor_overview');
$routes->get('admin/visitor_searches', 'Admin::visitor_searches');
$routes->get('admin/visitor_locations', 'Admin::visitor_locations');
$routes->get('admin/visitor_visits', 'Admin::visitor_visits');
$routes->get('admin/visitor_reports', 'Admin::visitor_reports');
$routes->get('admin/visitor_export', 'Admin::visitor_export');
$routes->get('admin/visitor_security', 'Admin::visitor_security');
$routes->post('admin/visitor_block_ip', 'Admin::visitor_block_ip');
$routes->post('admin/visitor_unblock_ip', 'Admin::visitor_unblock_ip');
$routes->post('admin/visitor_security_save', 'Admin::visitor_security_save');
$routes->post('admin/visitor_security_clear_log', 'Admin::visitor_security_clear_log');
$routes->post('admin/clear_visitor_logs', 'Admin::clear_visitor_logs');
$routes->get('admin/login', 'Admin::login');
$routes->post('admin/login', 'Admin::login');
$routes->get('admin/logout', 'Admin::logout');
$routes->post('admin/send_test_email', 'Admin::send_test_email');
$routes->get('admin/posts', 'Admin::posts');
$routes->match(['GET', 'POST'], 'admin/questions', 'Admin::questions');
$routes->match(['GET', 'POST'], 'admin/add_question', 'Admin::add_question');
// Seerah Books Routes
$routes->match(['GET', 'POST'], 'admin/seerah_books', 'Admin::seerah_books');
$routes->match(['GET', 'POST'], 'admin/add_seerah_book', 'Admin::add_seerah_book');
$routes->match(['GET', 'POST'], 'admin/edit_seerah_book/(:num)', 'Admin::edit_seerah_book/$1');
$routes->match(['GET', 'POST'], 'admin/delete_seerah_book/(:num)', 'Admin::delete_seerah_book/$1');

// Book Writing Routes
$routes->get('admin/book_writing', 'Admin::book_writing');
$routes->match(['GET', 'POST'], 'admin/add_book', 'Admin::add_book');
$routes->match(['GET', 'POST'], 'admin/edit_book/(:num)', 'Admin::edit_book/$1');
$routes->match(['GET', 'POST'], 'admin/delete_book/(:num)', 'Admin::delete_book/$1');
$routes->get('admin/download_book/(:num)', 'Admin::download_book/$1');

// Records Routes
$routes->match(['GET', 'POST'], 'admin/records', 'Admin::records');
$routes->get('admin/records_add', 'Admin::records_add');
$routes->match(['GET', 'POST'], 'admin/records_edit/(:num)', 'Admin::records_edit/$1');
$routes->match(['GET', 'POST'], 'admin/records_delete/(:num)', 'Admin::records_delete/$1');
$routes->match(['GET', 'POST'], 'admin/records_delete', 'Admin::records_delete');
$routes->get('admin/records_persons', 'Admin::records_persons');
$routes->get('admin/records_person_view/(:num)', 'Admin::records_person_view/$1');
$routes->match(['GET', 'POST'], 'admin/records_person_edit/(:num)', 'Admin::records_person_edit/$1');
$routes->match(['GET', 'POST'], 'admin/records_person_delete/(:num)', 'Admin::records_person_delete/$1');
$routes->post('admin/records_toggle_public', 'Admin::records_toggle_public');
$routes->match(['GET', 'POST'], 'admin/records_expand_folder', 'Admin::records_expand_folder');
$routes->get('admin/records_categories', 'Admin::records_categories');
$routes->post('admin/records_categories_save', 'Admin::records_categories_save');
$routes->get('admin/records_categories_delete/(:num)', 'Admin::records_categories_delete/$1');
$routes->post('admin/records_categories_delete/(:num)', 'Admin::records_categories_delete/$1');
$routes->post('admin/records_categories_delete', 'Admin::records_categories_delete');
$routes->get('admin/records_verification', 'Admin::records_verification');

// Legacy Open Database Routes (Redirect / Aliases)
$routes->get('admin/open_database', 'Admin::open_database');
$routes->get('admin/open_database_add', 'Admin::open_database_add');
$routes->get('admin/open_database_records', 'Admin::open_database_records');
$routes->get('admin/open_database_categories', 'Admin::open_database_categories');
$routes->post('admin/open_database_categories_save', 'Admin::open_database_categories_save');
$routes->get('admin/open_database_categories_delete/(:num)', 'Admin::open_database_categories_delete/$1');
$routes->post('admin/open_database_categories_delete/(:num)', 'Admin::open_database_categories_delete/$1');
$routes->post('admin/open_database_categories_delete', 'Admin::open_database_categories_delete');
$routes->get('admin/open_database_verification', 'Admin::open_database_verification');
$routes->get('admin/storage_settings', 'Admin::storage_settings');
$routes->post('admin/storage_settings', 'Admin::storage_settings');
$routes->get('admin/gdrive_oauth_init', 'Admin::gdrive_oauth_init');
$routes->get('admin/gdrive_oauth_callback', 'Admin::gdrive_oauth_callback');
$routes->post('admin/test_gdrive_connection', 'Admin::test_gdrive_connection');
$routes->match(['GET', 'POST'], 'admin/delete_gdrive', 'Admin::delete_gdrive');
// AJAX Live Search Routes
$routes->get('ajax_search', 'Home::ajax_search');
$routes->post('ajax_search', 'Home::ajax_search');
$routes->post('api/visitor_ping', 'Home::api_visitor_ping');
$routes->get('admin/ajax_search_posts', 'Admin::ajax_search_posts');
$routes->post('admin/ajax_search_posts', 'Admin::ajax_search_posts');
$routes->match(['GET', 'POST'], 'admin/ajax_hybrid_search', 'Admin::ajax_hybrid_search');
$routes->post('admin/ajax_rebuild_vectors', 'Admin::ajax_rebuild_vectors');
$routes->get('admin/ajax_all_posts_index', 'Admin::ajax_all_posts_index');
$routes->match(['GET', 'POST'], 'admin/create_category_ajax', 'Admin::create_category_ajax');
$routes->match(['GET', 'POST'], 'admin/parse_doc_ajax', 'Admin::parse_doc_ajax');

// Media Fallback & Proxy for Google Drive (preserves legacy links in posts)
$routes->get('img/(:any)', 'Home::mediaFallback/img/$1');
$routes->get('public/img/(:any)', 'Home::mediaFallback/public/img/$1');
$routes->get('uploads/(:any)', 'Home::mediaFallback/uploads/$1');
$routes->get('public/uploads/(:any)', 'Home::mediaFallback/public/uploads/$1');

// Admin Media Migration Routes
$routes->match(['GET', 'POST'], 'admin/api_migrate_to_gdrive', 'Admin::api_migrate_to_gdrive');
$routes->match(['GET', 'POST'], 'admin/api_migrate_from_gdrive', 'Admin::api_migrate_from_gdrive');
$routes->match(['GET', 'POST', 'OPTIONS'], 'admin/copy_image_proxy', 'Admin::copy_image_proxy');

// Admin author-post verification Routes
$routes->get('admin/author_posts', 'Admin::author_posts');
$routes->get('admin/approve_author_post/(:num)', 'Admin::approve_author_post/$1');
$routes->get('admin/reject_author_post/(:num)', 'Admin::reject_author_post/$1');

$routes->add('admin/(:segment)/(:segment)/(:any)', 'Admin::$1/$2/$3');
$routes->add('admin/(:segment)/(:any)', 'Admin::$1/$2');
$routes->add('admin/(:any)', 'Admin::$1');
$routes->add('(:any)', 'Home::$1');

