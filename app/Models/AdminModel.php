<?php
namespace App\Models;
use App\Core\Model;

class AdminModel extends Model {
    public function __construct() {
        parent::__construct();
        $this->initPagesTable();
        $this->cleanupDeprecatedIslamicTables();
        $this->migratePostsLastViewedColumn();
        $this->initAuthorsTable();
        $this->initPostAuthorsTable();
    }

    public function cleanupDeprecatedIslamicTables() {
        $flagFile = WRITEPATH . 'cache/islamic_tables_dropped.flag';
        if (!file_exists($flagFile)) {
            try {
                $this->db->exec("DROP TABLE IF EXISTS `quran_cache`");
                $this->db->exec("DROP TABLE IF EXISTS `hadith_cache`");
                @file_put_contents($flagFile, date('Y-m-d H:i:s'));
            } catch (\Exception $e) {}
        }
    }

    public function initPagesTable() {
        try {
            $this->db->exec("
                CREATE TABLE IF NOT EXISTS `pages` (
                    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
                    `title` VARCHAR(255) NOT NULL,
                    `slug` VARCHAR(255) NOT NULL UNIQUE,
                    `content` LONGTEXT NULL,
                    `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
                    `updated_at` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
            ");
        } catch (\PDOException $e) {}
    }

    public function getPages() {
        $stmt = $this->db->query("SELECT * FROM pages ORDER BY created_at DESC");
        return $stmt->fetchAll();
    }

    public function getPageById($id) {
        $stmt = $this->db->prepare("SELECT * FROM pages WHERE id = ?");
        $stmt->execute([(int)$id]);
        return $stmt->fetch();
    }

    public function getPageBySlug($slug) {
        $stmt = $this->db->prepare("SELECT * FROM pages WHERE slug = ?");
        $stmt->execute([$slug]);
        return $stmt->fetch();
    }

    public function addPage($data) {
        $slug = trim(preg_replace('~[^\p{L}\p{N}\p{M}]+~u', '-', mb_strtolower($data['title'], 'UTF-8')), '-');
        if (empty($slug)) $slug = 'page-' . time();
        
        // Ensure unique slug
        $stmtCheck = $this->db->prepare("SELECT id FROM pages WHERE slug = ?");
        $stmtCheck->execute([$slug]);
        if ($stmtCheck->fetch()) {
            $slug .= '-' . time();
        }

        $stmt = $this->db->prepare("INSERT INTO pages (title, slug, content) VALUES (:title, :slug, :content)");
        return $stmt->execute([
            'title' => $data['title'],
            'slug' => $slug,
            'content' => $data['content']
        ]);
    }

    public function updatePage($id, $data) {
        $stmt = $this->db->prepare("UPDATE pages SET title = :title, content = :content WHERE id = :id");
        return $stmt->execute([
            'title' => $data['title'],
            'content' => $data['content'],
            'id' => (int)$id
        ]);
    }

    public function deletePage($id) {
        $stmt = $this->db->prepare("DELETE FROM pages WHERE id = ?");
        return $stmt->execute([(int)$id]);
    }

    private function migrateUsersTableColumns() {
        // Ensure email column exists
        try {
            $this->db->query("SELECT email FROM users LIMIT 1");
        } catch (\PDOException $e) {
            try {
                $this->db->query("ALTER TABLE users ADD COLUMN email VARCHAR(255) NULL DEFAULT NULL");
            } catch (\PDOException $ex) {}
        }

        // Ensure role column exists
        try {
            $this->db->query("SELECT role FROM users LIMIT 1");
        } catch (\PDOException $e) {
            try {
                $this->db->query("ALTER TABLE users ADD COLUMN role ENUM('admin', 'editor') NULL DEFAULT 'admin'");
            } catch (\PDOException $ex) {}
        }

        // Ensure permissions column exists
        try {
            $this->db->query("SELECT permissions FROM users LIMIT 1");
        } catch (\PDOException $e) {
            try {
                $this->db->query("ALTER TABLE users ADD COLUMN permissions TEXT NULL DEFAULT NULL");
            } catch (\PDOException $ex) {}
        }

        // Ensure created_at column exists
        try {
            $this->db->query("SELECT created_at FROM users LIMIT 1");
        } catch (\PDOException $e) {
            try {
                $this->db->query("ALTER TABLE users ADD COLUMN created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP");
            } catch (\PDOException $ex) {}
        }
    }

    private function migratePostsSeoColumns() {
        try {
            $this->db->query("SELECT seo_title FROM posts LIMIT 1");
        } catch (\PDOException $e) {
            try {
                $this->db->query("ALTER TABLE posts ADD COLUMN seo_title VARCHAR(255) NULL DEFAULT NULL");
                $this->db->query("ALTER TABLE posts ADD COLUMN seo_description TEXT NULL DEFAULT NULL");
                $this->db->query("ALTER TABLE posts ADD COLUMN seo_keywords TEXT NULL DEFAULT NULL");
            } catch (\PDOException $ex) {
                // ignore
            }
        }
    }

    public function initAuthorsTable() {
        try {
            $this->db->query("CREATE TABLE IF NOT EXISTS authors (
                id INT AUTO_INCREMENT PRIMARY KEY,
                name VARCHAR(100) NOT NULL,
                email VARCHAR(100) NULL,
                image VARCHAR(255) NULL,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

            // Seed with default admin if empty
            $count = $this->db->query("SELECT COUNT(*) FROM authors")->fetchColumn();
            if ($count == 0) {
                $stmt = $this->db->prepare("INSERT INTO authors (name, email) VALUES (:name, :email)");
                $stmt->execute(['name' => 'Admin', 'email' => 'info@nur-lab.com']);
            }
        } catch (\Throwable $e) {}
    }

    public function initPostAuthorsTable() {
        try {
            $this->db->query("CREATE TABLE IF NOT EXISTS post_authors (
                post_id INT NOT NULL,
                author_id INT NOT NULL,
                PRIMARY KEY (post_id, author_id),
                FOREIGN KEY (post_id) REFERENCES posts(id) ON DELETE CASCADE,
                FOREIGN KEY (author_id) REFERENCES authors(id) ON DELETE CASCADE
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

            // Seed with existing authors from posts table
            $count = $this->db->query("SELECT COUNT(*) FROM post_authors")->fetchColumn();
            if ($count == 0) {
                $admin_id = $this->db->query("SELECT id FROM authors WHERE name = 'Admin' LIMIT 1")->fetchColumn();
                if ($admin_id) {
                    $posts = $this->db->query("SELECT id, author FROM posts")->fetchAll();
                    foreach ($posts as $post) {
                        $author_name = !empty($post['author']) ? $post['author'] : 'Admin';
                        $stmt = $this->db->prepare("SELECT id FROM authors WHERE name = :name LIMIT 1");
                        $stmt->execute(['name' => $author_name]);
                        $auth_id = $stmt->fetchColumn();
                        if (!$auth_id) {
                            $stmt_ins = $this->db->prepare("INSERT INTO authors (name) VALUES (:name)");
                            $stmt_ins->execute(['name' => $author_name]);
                            $auth_id = $this->db->lastInsertId();
                        }
                        $stmt_pa = $this->db->prepare("INSERT IGNORE INTO post_authors (post_id, author_id) VALUES (:post_id, :author_id)");
                        $stmt_pa->execute(['post_id' => $post['id'], 'author_id' => $auth_id]);
                    }
                }
            }
        } catch (\Throwable $e) {}
    }

    private function initPostCategoriesTable() {
        $this->db->query("CREATE TABLE IF NOT EXISTS post_categories (
            post_id INT NOT NULL,
            category_id INT NOT NULL,
            PRIMARY KEY (post_id, category_id),
            FOREIGN KEY (post_id) REFERENCES posts(id) ON DELETE CASCADE,
            FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE CASCADE
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

        // Seed/populate existing post categories if post_categories is empty
        $count = $this->db->query("SELECT COUNT(*) FROM post_categories")->fetchColumn();
        if ($count == 0) {
            $this->db->query("INSERT INTO post_categories (post_id, category_id) 
                              SELECT id, category_id FROM posts WHERE category_id IS NOT NULL");
        }
    }

    private function migrateCategoriesTable() {
        try {
            $this->db->query("SELECT parent_id FROM categories LIMIT 1");
        } catch (\PDOException $e) {
            $this->db->query("ALTER TABLE categories ADD COLUMN parent_id INT NULL DEFAULT NULL");
        }
        try {
            $this->db->query("SELECT order_index FROM categories LIMIT 1");
        } catch (\PDOException $e) {
            $this->db->query("ALTER TABLE categories ADD COLUMN order_index INT DEFAULT 0");
        }
    }

    private function migrateMenusTable() {
        // Check if parent_id exists in menus table
        try {
            $this->db->query("SELECT parent_id FROM menus LIMIT 1");
        } catch (\PDOException $e) {
            // Add columns
            $this->db->query("ALTER TABLE menus ADD COLUMN parent_id INT NULL DEFAULT NULL");
            $this->db->query("ALTER TABLE menus ADD COLUMN icon VARCHAR(100) NULL DEFAULT NULL");
        }

        // Check if menu_type exists in menus table
        try {
            $this->db->query("SELECT menu_type FROM menus LIMIT 1");
        } catch (\PDOException $e) {
            $this->db->query("ALTER TABLE menus ADD COLUMN menu_type VARCHAR(50) DEFAULT 'custom'");
            $this->db->query("ALTER TABLE menus ADD COLUMN category_source TEXT NULL");
        }
    }

    private function initSocialLinksTable() {
        // Create table if not exists
        $this->db->query("CREATE TABLE IF NOT EXISTS social_links (
            id INT AUTO_INCREMENT PRIMARY KEY,
            name VARCHAR(100) NOT NULL,
            icon VARCHAR(100) NOT NULL,
            url VARCHAR(255) NOT NULL,
            order_index INT DEFAULT 0
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

        // Seed with existing values from settings if empty
        $count = $this->db->query("SELECT COUNT(*) FROM social_links")->fetchColumn();
        if ($count == 0) {
            $settings = $this->getSettings();
            $socials = [
                ['name' => 'Facebook', 'icon' => 'fab fa-facebook-f', 'key' => 'social_facebook', 'order' => 1],
                ['name' => 'Twitter', 'icon' => 'fab fa-twitter', 'key' => 'social_twitter', 'order' => 2],
                ['name' => 'YouTube', 'icon' => 'fab fa-youtube', 'key' => 'social_youtube', 'order' => 3],
                ['name' => 'Instagram', 'icon' => 'fab fa-instagram', 'key' => 'social_instagram', 'order' => 4],
            ];
            foreach ($socials as $s) {
                if (!empty($settings[$s['key']])) {
                    $stmt = $this->db->prepare("INSERT INTO social_links (name, icon, url, order_index) VALUES (:name, :icon, :url, :order_index)");
                    $stmt->execute([
                        'name' => $s['name'],
                        'icon' => $s['icon'],
                        'url' => $settings[$s['key']],
                        'order_index' => $s['order']
                    ]);
                }
            }
        }
    }

    public function getSocialLinks() {
        $stmt = $this->db->query("SELECT * FROM social_links ORDER BY order_index ASC, id ASC");
        return $stmt->fetchAll();
    }

    public function getSocialLinkById($id) {
        $stmt = $this->db->prepare("SELECT * FROM social_links WHERE id = :id");
        $stmt->execute(['id' => $id]);
        return $stmt->fetch();
    }

    public function addSocialLink($data) {
        $stmt = $this->db->prepare("INSERT INTO social_links (name, icon, url, order_index) VALUES (:name, :icon, :url, :order_index)");
        return $stmt->execute($data);
    }

    public function updateSocialLink($id, $data) {
        $data['id'] = $id;
        $stmt = $this->db->prepare("UPDATE social_links SET name = :name, icon = :icon, url = :url, order_index = :order_index WHERE id = :id");
        return $stmt->execute($data);
    }

    public function deleteSocialLink($id) {
        $stmt = $this->db->prepare("DELETE FROM social_links WHERE id = :id");
        return $stmt->execute(['id' => $id]);
    }
    public function login($username, $password) {
        $stmt = $this->db->prepare("SELECT * FROM users WHERE username = :user OR email = :user LIMIT 1");
        $stmt->execute(['user' => $username]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            return $user;
        }
        return false;
    }

    public function saveRememberToken($user_id, $token) {
        // Ensure column exists (SchemaSync will handle it, but safeguard here too)
        try {
            $hashed = hash('sha256', $token);
            $stmt = $this->db->prepare("UPDATE users SET remember_token = :token WHERE id = :id");
            $stmt->execute(['token' => $hashed, 'id' => $user_id]);
        } catch (\Exception $e) {
            // Column may not exist yet — silently ignore
        }
    }

    public function getUserByRememberToken($token) {
        try {
            $hashed = hash('sha256', $token);
            $stmt = $this->db->prepare("SELECT * FROM users WHERE remember_token = :token LIMIT 1");
            $stmt->execute(['token' => $hashed]);
            return $stmt->fetch() ?: false;
        } catch (\Exception $e) {
            return false;
        }
    }

    public function clearRememberToken($token) {
        try {
            $hashed = hash('sha256', $token);
            $stmt = $this->db->prepare("UPDATE users SET remember_token = NULL WHERE remember_token = :token");
            $stmt->execute(['token' => $hashed]);
        } catch (\Exception $e) {
            // Silently ignore
        }
    }

    public function ensureUniqueSlug($slug, $exclude_id = null) {
        $slug = trim($slug);
        if (empty($slug)) {
            $slug = 'post-' . time();
        }
        $base_slug = $slug;
        $counter = 1;
        while (true) {
            if ($exclude_id) {
                $stmt = $this->db->prepare("SELECT COUNT(*) FROM posts WHERE slug = :slug AND id != :id");
                $stmt->execute(['slug' => $slug, 'id' => $exclude_id]);
            } else {
                $stmt = $this->db->prepare("SELECT COUNT(*) FROM posts WHERE slug = :slug");
                $stmt->execute(['slug' => $slug]);
            }
            $count = (int)$stmt->fetchColumn();
            if ($count === 0) {
                return $slug;
            }
            $slug = $base_slug . '-' . $counter;
            $counter++;
        }
    }

    public function createPost($data) {
        $category_ids = $data['category_ids'] ?? [];
        if (empty($data['category_id'])) {
            $data['category_id'] = !empty($category_ids) ? $category_ids[0] : null;
        }
        if (empty($data['category_id'])) {
            $first_cat = $this->db->query("SELECT id FROM categories ORDER BY id ASC LIMIT 1")->fetchColumn();
            if ($first_cat) {
                $data['category_id'] = $first_cat;
                $category_ids = [$first_cat];
            }
        }
        unset($data['category_ids']);

        $data['slug'] = $this->ensureUniqueSlug($data['slug'] ?? $data['title']);

        $author_ids = $data['author_ids'] ?? [];
        unset($data['author_ids']);

        // Find primary author name
        $primary_author = 'Admin';
        if (!empty($author_ids)) {
            $stmt_auth = $this->db->prepare("SELECT name FROM authors WHERE id = :id");
            $stmt_auth->execute(['id' => $author_ids[0]]);
            $primary_author = $stmt_auth->fetchColumn() ?: 'Admin';
        }
        $data['author'] = $primary_author;
        $data['status'] = !empty($data['status']) ? $data['status'] : 'published';
        
        // Ensure strictly unique sequential timestamp (1 minute increment if batch upload)
        $latestTime = $this->db->query("SELECT MAX(created_at) FROM posts")->fetchColumn();
        $targetTime = !empty($data['created_at']) ? strtotime($data['created_at']) : time();
        if ($latestTime) {
            $latestTs = strtotime($latestTime);
            if ($targetTime <= $latestTs) {
                $targetTime = $latestTs + 60;
            }
        }
        $data['created_at'] = date('Y-m-d H:i:s', $targetTime);
        $data['views'] = isset($data['views']) ? intval($data['views']) : 0;
        
        // Auto-generate excerpt if empty
        if (empty($data['excerpt'])) {
            $data['excerpt'] = mb_substr(strip_tags($data['content']), 0, 180, 'UTF-8') . '...';
        }

        // Auto-generate SEO fields if empty
        if (empty($data['seo_title'])) {
            $data['seo_title'] = mb_substr(strip_tags($data['title']), 0, 60, 'UTF-8');
        }
        if (empty($data['seo_description'])) {
            $descSource = !empty($data['excerpt']) ? $data['excerpt'] : $data['content'];
            $data['seo_description'] = mb_substr(strip_tags($descSource), 0, 155, 'UTF-8');
        }
        if (empty($data['seo_keywords'])) {
            $data['seo_keywords'] = $this->generateSeoKeywords($data['title'], $data['content']);
        }
        $data['schema_data'] = isset($data['schema_data']) ? $data['schema_data'] : null;

        $stmt = $this->db->prepare("INSERT INTO posts (category_id, title, slug, content, excerpt, featured_image, post_type, author, fake_views, status, created_at, views, seo_title, seo_description, seo_keywords, schema_data) 
                                    VALUES (:category_id, :title, :slug, :content, :excerpt, :featured_image, :post_type, :author, :fake_views, :status, :created_at, :views, :seo_title, :seo_description, :seo_keywords, :schema_data)");
        if ($stmt->execute($data)) {
            $post_id = $this->db->lastInsertId();
            
            // Insert categories
            if (!empty($category_ids)) {
                $stmt_cat = $this->db->prepare("INSERT INTO post_categories (post_id, category_id) VALUES (:post_id, :category_id)");
                foreach ($category_ids as $cat_id) {
                    $stmt_cat->execute(['post_id' => $post_id, 'category_id' => $cat_id]);
                }
            }

            // Insert authors
            if (!empty($author_ids)) {
                $stmt_pa = $this->db->prepare("INSERT INTO post_authors (post_id, author_id) VALUES (:post_id, :author_id)");
                foreach ($author_ids as $auth_id) {
                    $stmt_pa->execute(['post_id' => $post_id, 'author_id' => $auth_id]);
                }
            } else {
                // Default to admin author if none selected
                $admin_id = $this->db->query("SELECT id FROM authors WHERE name = 'Admin' LIMIT 1")->fetchColumn();
                if ($admin_id) {
                    $stmt_pa = $this->db->prepare("INSERT INTO post_authors (post_id, author_id) VALUES (:post_id, :author_id)");
                    $stmt_pa->execute(['post_id' => $post_id, 'author_id' => $admin_id]);
                }
            }
            \App\Helpers\Cache::clear();
            $this->regenerateSitemapFile();
            require_once APPPATH . 'Helpers/VectorSearch.php';
            \App\Helpers\VectorSearch::indexPost($post_id);
            return $post_id;
        }
        return false;
    }

    public function deletePost($id) {
        $stmt = $this->db->prepare("DELETE FROM posts WHERE id = :id");
        $res = $stmt->execute(['id' => $id]);
        if ($res) {
            \App\Helpers\Cache::clear();
            $this->regenerateSitemapFile();
        }
        return $res;
    }

    public function updatePost($data) {
        $category_ids = $data['category_ids'] ?? [];
        $data['category_id'] = !empty($category_ids) ? $category_ids[0] : null;
        if (empty($data['category_id'])) {
            $first_cat = $this->db->query("SELECT id FROM categories ORDER BY id ASC LIMIT 1")->fetchColumn();
            if ($first_cat) {
                $data['category_id'] = $first_cat;
                $category_ids = [$first_cat];
            }
        }
        unset($data['category_ids']);

        if (!empty($data['id'])) {
            $data['slug'] = $this->ensureUniqueSlug($data['slug'] ?? $data['title'], $data['id']);
        }

        $author_ids = $data['author_ids'] ?? [];
        unset($data['author_ids']);

        // Find primary author name
        $primary_author = 'Admin';
        if (!empty($author_ids)) {
            $stmt_auth = $this->db->prepare("SELECT name FROM authors WHERE id = :id");
            $stmt_auth->execute(['id' => $author_ids[0]]);
            $primary_author = $stmt_auth->fetchColumn() ?: 'Admin';
        }
        $data['author'] = $primary_author;
        $data['status'] = !empty($data['status']) ? $data['status'] : 'published';
        
        // Ensure strictly unique sequential timestamp (1 minute increment if batch upload)
        $latestTime = $this->db->query("SELECT MAX(created_at) FROM posts")->fetchColumn();
        $targetTime = !empty($data['created_at']) ? strtotime($data['created_at']) : time();
        if ($latestTime) {
            $latestTs = strtotime($latestTime);
            if ($targetTime <= $latestTs) {
                $targetTime = $latestTs + 60;
            }
        }
        $data['created_at'] = date('Y-m-d H:i:s', $targetTime);
        $data['views'] = isset($data['views']) ? intval($data['views']) : 0;

        // Auto-generate excerpt if empty
        if (empty($data['excerpt'])) {
            $data['excerpt'] = mb_substr(strip_tags($data['content']), 0, 180, 'UTF-8') . '...';
        }

        // Auto-generate SEO fields if empty
        if (empty($data['seo_title'])) {
            $data['seo_title'] = mb_substr(strip_tags($data['title']), 0, 60, 'UTF-8');
        }
        if (empty($data['seo_description'])) {
            $descSource = !empty($data['excerpt']) ? $data['excerpt'] : $data['content'];
            $data['seo_description'] = mb_substr(strip_tags($descSource), 0, 155, 'UTF-8');
        }
        if (empty($data['seo_keywords'])) {
            $data['seo_keywords'] = $this->generateSeoKeywords($data['title'], $data['content']);
        }
        $data['schema_data'] = isset($data['schema_data']) ? $data['schema_data'] : null;

        $stmt = $this->db->prepare("UPDATE posts SET category_id = :category_id, title = :title, slug = :slug, content = :content, excerpt = :excerpt, featured_image = :featured_image, author = :author, fake_views = :fake_views, status = :status, created_at = :created_at, views = :views, seo_title = :seo_title, seo_description = :seo_description, seo_keywords = :seo_keywords, schema_data = :schema_data WHERE id = :id");
        if ($stmt->execute($data)) {
            // Remove existing categories
            $stmt_delete = $this->db->prepare("DELETE FROM post_categories WHERE post_id = :post_id");
            $stmt_delete->execute(['post_id' => $data['id']]);

            // Add new ones
            if (!empty($category_ids)) {
                $stmt_cat = $this->db->prepare("INSERT INTO post_categories (post_id, category_id) VALUES (:post_id, :category_id)");
                foreach ($category_ids as $cat_id) {
                    $stmt_cat->execute(['post_id' => $data['id'], 'category_id' => $cat_id]);
                }
            }

            // Remove existing authors
            $stmt_delete_auth = $this->db->prepare("DELETE FROM post_authors WHERE post_id = :post_id");
            $stmt_delete_auth->execute(['post_id' => $data['id']]);

            // Add new ones
            if (!empty($author_ids)) {
                $stmt_pa = $this->db->prepare("INSERT INTO post_authors (post_id, author_id) VALUES (:post_id, :author_id)");
                foreach ($author_ids as $auth_id) {
                    $stmt_pa->execute(['post_id' => $data['id'], 'author_id' => $auth_id]);
                }
            } else {
                $admin_id = $this->db->query("SELECT id FROM authors WHERE name = 'Admin' LIMIT 1")->fetchColumn();
                if ($admin_id) {
                    $stmt_pa = $this->db->prepare("INSERT INTO post_authors (post_id, author_id) VALUES (:post_id, :author_id)");
                    $stmt_pa->execute(['post_id' => $data['id'], 'author_id' => $admin_id]);
                }
            }
            \App\Helpers\Cache::clear();
            $this->regenerateSitemapFile();
            require_once APPPATH . 'Helpers/VectorSearch.php';
            \App\Helpers\VectorSearch::indexPost($data['id']);
            return true;
        }
        return false;
    }

    public function bulkDeletePosts($ids) {
        if (empty($ids) || !is_array($ids)) return false;
        $clean_ids = array_map('intval', $ids);
        $in = implode(',', $clean_ids);
        if (empty($in)) return false;
        $res = $this->db->query("DELETE FROM posts WHERE id IN ($in)");
        if ($res) {
            \App\Helpers\Cache::clear();
            $this->regenerateSitemapFile();
        }
        return $res;
    }

    public function updatePostStatus($id, $status) {
        $validStatuses = ['published', 'draft'];
        if (!in_array($status, $validStatuses)) {
            return false;
        }
        $stmt = $this->db->prepare("UPDATE posts SET status = :status WHERE id = :id");
        $success = $stmt->execute([
            'status' => $status,
            'id' => (int)$id
        ]);
        if ($success) {
            \App\Helpers\Cache::clear();
            $this->regenerateSitemapFile();
        }
        return $success;
    }

    public function bulkUpdatePostStatus($ids, $status) {
        $validStatuses = ['published', 'draft'];
        if (!in_array($status, $validStatuses) || empty($ids) || !is_array($ids)) {
            return false;
        }
        $clean_ids = array_map('intval', $ids);
        $in = implode(',', $clean_ids);
        if (empty($in)) return false;
        $stmt = $this->db->prepare("UPDATE posts SET status = :status WHERE id IN ($in)");
        $success = $stmt->execute(['status' => $status]);
        if ($success) {
            \App\Helpers\Cache::clear();
            $this->regenerateSitemapFile();
        }
        return $success;
    }

    public function getPostCategoryIds($post_id) {
        try {
            $stmt = $this->db->prepare("SELECT category_id FROM post_categories WHERE post_id = :post_id");
            $stmt->execute(['post_id' => $post_id]);
            return $stmt->fetchAll(\PDO::FETCH_COLUMN) ?: [];
        } catch (\Throwable $e) {
            return [];
        }
    }

    public function getPostAuthorIds($post_id) {
        try {
            $stmt = $this->db->prepare("SELECT author_id FROM post_authors WHERE post_id = :post_id");
            $stmt->execute(['post_id' => $post_id]);
            return $stmt->fetchAll(\PDO::FETCH_COLUMN) ?: [];
        } catch (\Throwable $e) {
            $this->initAuthorsTable();
            $this->initPostAuthorsTable();
            return [];
        }
    }

    // Authors CRUD
    public function getAuthors() {
        try {
            $stmt = $this->db->query("SELECT * FROM authors ORDER BY name ASC");
            return $stmt->fetchAll() ?: [];
        } catch (\Throwable $e) {
            $this->initAuthorsTable();
            $this->initPostAuthorsTable();
            try {
                $stmt = $this->db->query("SELECT * FROM authors ORDER BY name ASC");
                return $stmt->fetchAll() ?: [];
            } catch (\Throwable $e2) {
                return [];
            }
        }
    }

    public function getAuthorById($id) {
        $stmt = $this->db->prepare("SELECT * FROM authors WHERE id = :id");
        $stmt->execute(['id' => $id]);
        return $stmt->fetch();
    }

    public function addAuthor($data) {
        $stmt = $this->db->prepare("INSERT INTO authors (name, email, image) VALUES (:name, :email, :image)");
        $res = $stmt->execute($data);
        if ($res) {
            \App\Helpers\Cache::clear();
        }
        return $res;
    }

    public function updateAuthor($id, $data) {
        $data['id'] = $id;
        $stmt = $this->db->prepare("UPDATE authors SET name = :name, email = :email, image = :image WHERE id = :id");
        $res = $stmt->execute($data);
        if ($res) {
            \App\Helpers\Cache::clear();
        }
        return $res;
    }

    public function deleteAuthor($id) {
        $id = (int)$id;
        
        // Find default/fallback author (Admin or ID 1)
        $adminAuthor = $this->db->query("SELECT id FROM authors WHERE name = 'Admin' AND id != {$id} LIMIT 1")->fetchColumn();
        if (!$adminAuthor) {
            $adminAuthor = $this->db->query("SELECT id FROM authors WHERE id != {$id} ORDER BY id ASC LIMIT 1")->fetchColumn();
        }
        
        if ($adminAuthor) {
            // Reassign posts in post_authors
            $stmt_pa = $this->db->prepare("UPDATE IGNORE post_authors SET author_id = :admin_id WHERE author_id = :id");
            $stmt_pa->execute(['admin_id' => $adminAuthor, 'id' => $id]);
            
            // Delete leftover post_authors records for this author
            $stmt_del_pa = $this->db->prepare("DELETE FROM post_authors WHERE author_id = :id");
            $stmt_del_pa->execute(['id' => $id]);
            
            // Reassign string author name in posts if matching
            $deletedAuthor = $this->getAuthorById($id);
            if ($deletedAuthor) {
                $adminName = $this->db->query("SELECT name FROM authors WHERE id = {$adminAuthor}")->fetchColumn() ?: 'Admin';
                $stmt_p = $this->db->prepare("UPDATE posts SET author = :admin_name WHERE author = :author_name");
                $stmt_p->execute(['admin_name' => $adminName, 'author_name' => $deletedAuthor['name']]);
            }
        }
        
        $stmt = $this->db->prepare("DELETE FROM authors WHERE id = :id");
        $res = $stmt->execute(['id' => $id]);
        if ($res) {
            \App\Helpers\Cache::clear();
        }
        return $res;
    }

    public function getSettings() {
        $stmt = $this->db->query("SELECT * FROM settings");
        $results = $stmt->fetchAll();
        $settings = [];
        foreach ($results as $row) {
            $val = $row['setting_value'];
            if (!empty($val)) {
                // If it contains the old domain path, clean it up
                if (strpos($val, '/islamic.nur-lab.com/') !== false) {
                    $val = str_replace('/islamic.nur-lab.com/', '/', $val);
                }
                
                // If it starts with /insightzone/ but we are on another domain
                if (strpos($val, '/insightzone/') === 0 && URLROOT !== '/insightzone') {
                    $val = str_replace('/insightzone/', URLROOT . '/', $val);
                }
                
                // If it is a relative path starting with /public/ or public/
                if (strpos($val, '/public/') === 0) {
                    $val = URLROOT . $val;
                } elseif (strpos($val, 'public/') === 0) {
                    $val = URLROOT . '/' . $val;
                }
            }
            $settings[$row['setting_key']] = $val;
        }
        return $settings;
    }

    public function updateSettings($data) {
        foreach ($data as $key => $value) {
            $stmt = $this->db->prepare("INSERT INTO settings (setting_key, setting_value) 
                                        VALUES (:key, :value) 
                                        ON DUPLICATE KEY UPDATE setting_value = :value");
            $stmt->execute(['key' => $key, 'value' => $value]);
        }
        \App\Helpers\Cache::clear();
        return true;
    }
    
    public function updateSetting($key, $value) {
        return $this->updateSettings([$key => $value]);
    }

    // Slide Management
    public function getSlides() {
        $stmt = $this->db->query("SELECT * FROM slides ORDER BY order_index ASC");
        $slides = $stmt->fetchAll();
        foreach ($slides as &$slide) {
            if (!empty($slide['image']) && strpos($slide['image'], '/insightzone/') === 0 && URLROOT !== '/insightzone') {
                $slide['image'] = str_replace('/insightzone/', URLROOT . '/', $slide['image']);
            }
        }
        return $slides;
    }

    public function getSlideById($id) {
        $stmt = $this->db->prepare("SELECT * FROM slides WHERE id = :id");
        $stmt->execute(['id' => $id]);
        $slide = $stmt->fetch();
        if ($slide) {
            if (!empty($slide['image']) && strpos($slide['image'], '/insightzone/') === 0 && URLROOT !== '/insightzone') {
                $slide['image'] = str_replace('/insightzone/', URLROOT . '/', $slide['image']);
            }
        }
        return $slide;
    }

    public function addSlide($data) {
        $stmt = $this->db->prepare("INSERT INTO slides (title, subtitle, image, link, btn_text, order_index) 
                                    VALUES (:title, :subtitle, :image, :link, :btn_text, :order_index)");
        $res = $stmt->execute([
            'title' => $data['title'] ?? '',
            'subtitle' => $data['subtitle'] ?? '',
            'image' => $data['image'] ?? '',
            'link' => $data['link'] ?? '',
            'btn_text' => $data['btn_text'] ?? null,
            'order_index' => $data['order_index'] ?? 0
        ]);
        if ($res) {
            \App\Helpers\Cache::clear();
        }
        return $res;
    }

    public function updateSlide($id, $data) {
        $stmt = $this->db->prepare("UPDATE slides SET title = :title, subtitle = :subtitle, image = :image, link = :link, btn_text = :btn_text, order_index = :order_index WHERE id = :id");
        $res = $stmt->execute([
            'id' => $id,
            'title' => $data['title'] ?? '',
            'subtitle' => $data['subtitle'] ?? '',
            'image' => $data['image'] ?? '',
            'link' => $data['link'] ?? '',
            'btn_text' => $data['btn_text'] ?? null,
            'order_index' => $data['order_index'] ?? 0
        ]);
        if ($res) {
            \App\Helpers\Cache::clear();
        }
        return $res;
    }

    public function deleteSlide($id) {
        $stmt = $this->db->prepare("DELETE FROM slides WHERE id = :id");
        $res = $stmt->execute(['id' => $id]);
        if ($res) {
            \App\Helpers\Cache::clear();
        }
        return $res;
    }

    public function getStats() {
        $stats = [];
        $stats['total_posts'] = $this->db->query("SELECT COUNT(*) FROM posts")->fetchColumn();
        $stats['total_categories'] = $this->db->query("SELECT COUNT(*) FROM categories")->fetchColumn();
        $stats['total_slides'] = $this->db->query("SELECT COUNT(*) FROM slides")->fetchColumn();
        $stats['total_views'] = $this->db->query("SELECT SUM(views) FROM posts")->fetchColumn() ?: 0;
        return $stats;
    }

    public function getChartData() {
        $data = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = date('Y-m-d', strtotime("-$i days"));
            $dayName = date('D', strtotime($date));
            $data[$date] = [
                'label' => $dayName,
                'count' => 0
            ];
        }

        $stmt = $this->db->query("SELECT DATE(created_at) as post_date, COUNT(*) as count 
                                  FROM posts 
                                  WHERE created_at >= DATE_SUB(CURDATE(), INTERVAL 6 DAY) 
                                  GROUP BY DATE(created_at)");
        $results = $stmt->fetchAll();
        foreach ($results as $row) {
            if (isset($data[$row['post_date']])) {
                $data[$row['post_date']]['count'] = (int)$row['count'];
            }
        }

        return [
            'labels' => array_column($data, 'label'),
            'data' => array_column($data, 'count')
        ];
    }

    public function getTopPosts($limit = 5) {
        $stmt = $this->db->prepare("
            SELECT p.id, p.title, p.slug, p.views, p.created_at,
                   GROUP_CONCAT(c.name ORDER BY c.name SEPARATOR ', ') AS category_names
            FROM posts p
            LEFT JOIN post_categories pc ON p.id = pc.post_id
            LEFT JOIN categories c ON pc.category_id = c.id
            WHERE p.status = 'published'
            GROUP BY p.id
            ORDER BY p.views DESC
            LIMIT :limit
        ");
        $stmt->bindValue(':limit', (int)$limit, \PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function migratePostsLastViewedColumn() {
        try {
            $this->db->query("SELECT last_viewed_at FROM posts LIMIT 1");
        } catch (\PDOException $e) {
            try {
                $this->db->query("ALTER TABLE posts ADD COLUMN last_viewed_at TIMESTAMP NULL DEFAULT NULL AFTER views, ADD INDEX idx_posts_last_viewed (status, last_viewed_at)");
                $this->db->query("UPDATE posts SET last_viewed_at = COALESCE(updated_at, created_at) WHERE last_viewed_at IS NULL AND status = 'published'");
            } catch (\PDOException $ex) {}
        }
    }

    public function getLatestViewedPosts($limit = 5) {
        $stmt = $this->db->prepare("
            SELECT p.id, p.title, p.slug, p.views, p.created_at, p.last_viewed_at,
                   GROUP_CONCAT(c.name ORDER BY c.name SEPARATOR ', ') AS category_names
            FROM posts p
            LEFT JOIN post_categories pc ON p.id = pc.post_id
            LEFT JOIN categories c ON pc.category_id = c.id
            WHERE p.status = 'published' AND p.last_viewed_at IS NOT NULL
            GROUP BY p.id
            ORDER BY p.last_viewed_at DESC
            LIMIT :limit
        ");
        $stmt->bindValue(':limit', (int)$limit, \PDO::PARAM_INT);
        $stmt->execute();
        $results = $stmt->fetchAll();

        if (empty($results)) {
            $stmt = $this->db->prepare("
                SELECT p.id, p.title, p.slug, p.views, p.created_at, p.created_at AS last_viewed_at,
                       GROUP_CONCAT(c.name ORDER BY c.name SEPARATOR ', ') AS category_names
                FROM posts p
                LEFT JOIN post_categories pc ON p.id = pc.post_id
                LEFT JOIN categories c ON pc.category_id = c.id
                WHERE p.status = 'published'
                GROUP BY p.id
                ORDER BY p.id DESC
                LIMIT :limit
            ");
            $stmt->bindValue(':limit', (int)$limit, \PDO::PARAM_INT);
            $stmt->execute();
            return $stmt->fetchAll();
        }
        return $results;
    }

    public function getLeastViewedPosts($limit = 5) {
        $stmt = $this->db->prepare("
            SELECT p.id, p.title, p.slug, p.views, p.created_at,
                   GROUP_CONCAT(c.name ORDER BY c.name SEPARATOR ', ') AS category_names
            FROM posts p
            LEFT JOIN post_categories pc ON p.id = pc.post_id
            LEFT JOIN categories c ON pc.category_id = c.id
            WHERE p.status = 'published'
            GROUP BY p.id
            ORDER BY p.views ASC
            LIMIT :limit
        ");
        $stmt->bindValue(':limit', (int)$limit, \PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function getDraftPostsCount() {
        return (int)$this->db->query("SELECT COUNT(*) FROM posts WHERE status = 'draft'")->fetchColumn();
    }

    public function getViewsChartData() {
        $data = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = date('Y-m-d', strtotime("-$i days"));
            $dayName = date('D d', strtotime($date));
            $data[$date] = [
                'label' => $dayName,
                'views' => 0,
                'posts' => 0
            ];
        }

        // Get daily views (sum of all published posts created in last 7 days weighted)
        $stmt = $this->db->query("
            SELECT DATE(created_at) AS post_date, COUNT(*) AS cnt
            FROM posts
            WHERE created_at >= DATE_SUB(CURDATE(), INTERVAL 6 DAY)
            GROUP BY DATE(created_at)
        ");
        foreach ($stmt->fetchAll() as $row) {
            if (isset($data[$row['post_date']])) {
                $data[$row['post_date']]['posts'] = (int)$row['cnt'];
            }
        }

        return [
            'labels' => array_column($data, 'label'),
            'posts'  => array_column($data, 'posts')
        ];
    }

    public function getCategoryDistribution() {
        $stmt = $this->db->query("
            SELECT c.name, COUNT(pc.post_id) AS post_count
            FROM categories c
            LEFT JOIN post_categories pc ON c.id = pc.category_id
            LEFT JOIN posts p ON pc.post_id = p.id AND p.status = 'published'
            WHERE c.parent_id IS NULL
            GROUP BY c.id, c.name
            ORDER BY post_count DESC
            LIMIT 8
        ");
        return $stmt->fetchAll();
    }

    public function getDailyViewsChart($days = 7) {
        $data = [];
        for ($i = $days - 1; $i >= 0; $i--) {
            $date = date('Y-m-d', strtotime("-$i days"));
            $dayName = date('D', strtotime($date));
            $data[$date] = [
                'label' => $dayName,
                'views' => 0
            ];
        }

        try {
            $stmt = $this->db->query("
                SELECT view_date, views_count 
                FROM daily_views_log 
                WHERE view_date >= DATE_SUB(CURDATE(), INTERVAL " . ($days - 1) . " DAY)
            ");
            foreach ($stmt->fetchAll() as $row) {
                if (isset($data[$row['view_date']])) {
                    $data[$row['view_date']]['views'] = (int)$row['views_count'];
                }
            }
        } catch (\Exception $e) {}

        $todayDate = date('Y-m-d');
        $todayViews = $data[$todayDate]['views'] ?? 0;

        return [
            'labels' => array_column($data, 'label'),
            'views' => array_column($data, 'views'),
            'today_views' => $todayViews
        ];
    }

    public function getSearchAnalytics($limit = 6) {
        $topQueries = [];
        $zeroQueries = [];
        try {
            $stmt1 = $this->db->prepare("
                SELECT query, results_count, hits, last_searched_at 
                FROM search_logs 
                WHERE results_count > 0 
                ORDER BY hits DESC 
                LIMIT :lim
            ");
            $stmt1->bindValue(':lim', (int)$limit, \PDO::PARAM_INT);
            $stmt1->execute();
            $topQueries = $stmt1->fetchAll();

            $stmt2 = $this->db->prepare("
                SELECT query, hits, last_searched_at 
                FROM search_logs 
                WHERE results_count = 0 
                ORDER BY hits DESC 
                LIMIT :lim
            ");
            $stmt2->bindValue(':lim', (int)$limit, \PDO::PARAM_INT);
            $stmt2->execute();
            $zeroQueries = $stmt2->fetchAll();
        } catch (\Exception $e) {}

        return [
            'top_searches' => $topQueries,
            'zero_searches' => $zeroQueries
        ];
    }

    public function getCategoryViewsLeaderboard($limit = 6) {
        $stmt = $this->db->prepare("
            SELECT c.id, c.name, COUNT(DISTINCT p.id) as post_count, COALESCE(SUM(p.views), 0) as total_views
            FROM categories c
            JOIN post_categories pc ON c.id = pc.category_id
            JOIN posts p ON pc.post_id = p.id
            WHERE p.status = 'published'
            GROUP BY c.id, c.name
            ORDER BY total_views DESC
            LIMIT :lim
        ");
        $stmt->bindValue(':lim', (int)$limit, \PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function getDatabaseHealth() {
        $dbConfig = require APPROOT . '/Config/db.config.php';
        $dbName = $dbConfig['db'];
        $stats = [
            'total_tables' => 0,
            'size_mb' => 0,
            'latest_backup_file' => 'None',
            'latest_backup_size' => '0 MB',
            'latest_backup_time' => 'Never'
        ];
        try {
            $stmt = $this->db->query("
                SELECT 
                    COUNT(table_name) as total_tables,
                    ROUND(SUM(data_length + index_length) / 1024 / 1024, 2) AS size_mb
                FROM information_schema.TABLES
                WHERE table_schema = '$dbName'
            ");
            $res = $stmt->fetch();
            if ($res) {
                $stats['total_tables'] = (int)$res['total_tables'];
                $stats['size_mb'] = (float)$res['size_mb'];
            }
        } catch (\Exception $e) {}

        $root = dirname(APPROOT);
        $backupFiles = glob($root . '/*backup*.{zip,sql}', GLOB_BRACE);
        if (!empty($backupFiles)) {
            usort($backupFiles, function($a, $b) {
                return filemtime($b) - filemtime($a);
            });
            $latest = $backupFiles[0];
            $stats['latest_backup_file'] = basename($latest);
            $stats['latest_backup_size'] = round(filesize($latest) / (1024 * 1024), 1) . ' MB';
            $stats['latest_backup_time'] = date('d M Y, h:i A', filemtime($latest));
        }

        return $stats;
    }

    public function getMostDiscussedArticles($limit = 5) {
        $stmt = $this->db->prepare("
            SELECT p.id, p.title, p.slug, p.views, COUNT(c.id) as comment_count,
                   GROUP_CONCAT(DISTINCT cat.name SEPARATOR ', ') as category_name
            FROM posts p
            JOIN comments c ON p.id = c.post_id
            LEFT JOIN post_categories pc ON p.id = pc.post_id
            LEFT JOIN categories cat ON pc.category_id = cat.id
            WHERE p.status = 'published'
            GROUP BY p.id, p.title, p.slug, p.views
            ORDER BY comment_count DESC
            LIMIT :lim
        ");
        $stmt->bindValue(':lim', (int)$limit, \PDO::PARAM_INT);
        $stmt->execute();
        $res = $stmt->fetchAll();

        if (empty($res)) {
            $stmt2 = $this->db->prepare("
                SELECT p.id, p.title, p.slug, p.views, 0 as comment_count,
                       GROUP_CONCAT(DISTINCT cat.name SEPARATOR ', ') as category_name
                FROM posts p
                LEFT JOIN post_categories pc ON p.id = pc.post_id
                LEFT JOIN categories cat ON pc.category_id = cat.id
                WHERE p.status = 'published'
                GROUP BY p.id, p.title, p.slug, p.views
                ORDER BY p.views DESC
                LIMIT :lim
            ");
            $stmt2->bindValue(':lim', (int)$limit, \PDO::PARAM_INT);
            $stmt2->execute();
            return $stmt2->fetchAll();
        }
        return $res;
    }

    public function getMonthlyPostsChart() {
        $data = [];
        for ($i = 11; $i >= 0; $i--) {
            $month = date('Y-m', strtotime("-$i months"));
            $label = date('M y', strtotime("-$i months"));
            $data[$month] = ['label' => $label, 'count' => 0];
        }
        $stmt = $this->db->query("
            SELECT DATE_FORMAT(created_at, '%Y-%m') AS month, COUNT(*) AS count
            FROM posts
            WHERE created_at >= DATE_SUB(CURDATE(), INTERVAL 11 MONTH)
            GROUP BY month
        ");
        foreach ($stmt->fetchAll() as $row) {
            if (isset($data[$row['month']])) {
                $data[$row['month']]['count'] = (int)$row['count'];
            }
        }
        return [
            'labels' => array_column($data, 'label'),
            'data'   => array_column($data, 'count')
        ];
    }

    public function getContentHealth() {
        $noImage = $this->db->query("
            SELECT COUNT(*) FROM posts 
            WHERE (featured_image IS NULL OR featured_image = '') AND status = 'published'
        ")->fetchColumn();

        $zeroViews = $this->db->query("
            SELECT COUNT(*) FROM posts 
            WHERE views = 0 AND status = 'published'
        ")->fetchColumn();

        $noSeo = 0;
        $brokenPostsList = [];
        try {
            $stmt = $this->db->query("SELECT id, title, seo_title, seo_keywords FROM posts WHERE status = 'published'");
            $posts = $stmt->fetchAll();
            $brokenList = ['ইসল', 'রআন', 'ঘটন', 'একট', 'হওয', 'ইবন', 'সময'];
            foreach ($posts as $post) {
                $isBroken = false;
                $reason = '';
                $trimmedTitle = trim($post['seo_title'] ?? '');
                if (empty($trimmedTitle)) {
                    $isBroken = true;
                    $reason = 'Missing Title';
                } else if (!empty($post['seo_keywords'])) {
                    $keywordsArray = array_map('trim', explode(',', $post['seo_keywords']));
                    foreach ($brokenList as $broken) {
                        if (in_array($broken, $keywordsArray, true)) {
                            $isBroken = true;
                            $reason = "Broken Keyword: '$broken'";
                            break;
                        }
                    }
                }
                
                if ($isBroken) {
                    $noSeo++;
                    $brokenPostsList[] = [
                        'id' => $post['id'],
                        'title' => $post['title'],
                        'reason' => $reason
                    ];
                }
            }
        } catch (\Exception $e) { $noSeo = 0; }

        $totalPublished = $this->db->query("
            SELECT COUNT(*) FROM posts WHERE status = 'published'
        ")->fetchColumn() ?: 1;

        return [
            'no_image'     => (int)$noImage,
            'zero_views'   => (int)$zeroViews,
            'no_seo'       => (int)$noSeo,
            'total'        => (int)$totalPublished,
            'broken_posts' => $brokenPostsList,
        ];
    }

    public function getRecentSubscribers($limit = 5) {
        $stmt = $this->db->prepare("SELECT * FROM subscribers ORDER BY created_at DESC LIMIT :limit");
        $stmt->bindValue(':limit', (int)$limit, \PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function getMediaStats() {
        $mediaPath = APPROOT . '/../public/uploads';
        $count = 0;
        $size = 0;
        if (is_dir($mediaPath)) {
            $files = new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator($mediaPath, \FilesystemIterator::SKIP_DOTS));
            foreach ($files as $file) {
                if ($file->isFile()) {
                    $count++;
                    $size += $file->getSize();
                }
            }
        }
        return [
            'count' => $count,
            'size_mb' => round($size / 1048576, 2)
        ];
    }

    // Category Management
    public function getCategories() {
        // Heal orphaned subcategories by setting parent_id to NULL if parent category doesn't exist
        $this->db->query("UPDATE categories c LEFT JOIN categories p ON c.parent_id = p.id SET c.parent_id = NULL WHERE c.parent_id IS NOT NULL AND p.id IS NULL");
        
        $stmt = $this->db->query("SELECT * FROM categories ORDER BY order_index ASC, name ASC");
        return $stmt->fetchAll();
    }

    public function getActivePostCategories() {
        $stmt = $this->db->query("SELECT DISTINCT c.* FROM categories c 
                                  JOIN post_categories pc ON c.id = pc.category_id 
                                  ORDER BY c.order_index ASC, c.name ASC");
        return $stmt->fetchAll();
    }

    public function addCategory($name, $parent_id = null, $slug = null) {
        if (empty($slug)) {
            $slug = trim(preg_replace('~[^\p{L}\p{N}\p{M}]+~u', '-', mb_strtolower($name, 'UTF-8')), '-');
        } else {
            $slug = trim(preg_replace('~[^\p{L}\p{N}\p{M}]+~u', '-', mb_strtolower($slug, 'UTF-8')), '-');
        }
        
        // Ensure unique slug
        $original_slug = $slug;
        $count = 1;
        while (true) {
            $stmt_check = $this->db->prepare("SELECT id FROM categories WHERE slug = :slug LIMIT 1");
            $stmt_check->execute(['slug' => $slug]);
            if ($stmt_check->fetch()) {
                $count++;
                $slug = $original_slug . '-' . $count;
            } else {
                break;
            }
        }

        $stmt = $this->db->prepare("INSERT INTO categories (name, slug, parent_id) VALUES (:name, :slug, :parent_id)");
        $res = $stmt->execute([
            'name' => $name, 
            'slug' => $slug,
            'parent_id' => !empty($parent_id) ? $parent_id : null
        ]);
        if ($res) {
            \App\Helpers\Cache::clear();
            return (int)$this->db->lastInsertId();
        }
        return false;
    }

    public function getCategoryById($id) {
        $stmt = $this->db->prepare("SELECT * FROM categories WHERE id = :id");
        $stmt->execute(['id' => $id]);
        return $stmt->fetch();
    }

    public function updateCategory($id, $name, $parent_id = null, $slug = null) {
        if (empty($slug)) {
            $slug = trim(preg_replace('~[^\p{L}\p{N}\p{M}]+~u', '-', mb_strtolower($name, 'UTF-8')), '-');
        } else {
            $slug = trim(preg_replace('~[^\p{L}\p{N}\p{M}]+~u', '-', mb_strtolower($slug, 'UTF-8')), '-');
        }

        // Ensure unique slug
        $original_slug = $slug;
        $count = 1;
        while (true) {
            $stmt_check = $this->db->prepare("SELECT id FROM categories WHERE slug = :slug AND id != :id LIMIT 1");
            $stmt_check->execute(['slug' => $slug, 'id' => $id]);
            if ($stmt_check->fetch()) {
                $count++;
                $slug = $original_slug . '-' . $count;
            } else {
                break;
            }
        }

        $stmt = $this->db->prepare("UPDATE categories SET name = :name, slug = :slug, parent_id = :parent_id WHERE id = :id");
        $res = $stmt->execute([
            'id' => $id,
            'name' => $name,
            'slug' => $slug,
            'parent_id' => !empty($parent_id) ? $parent_id : null
        ]);
        if ($res) {
            \App\Helpers\Cache::clear();
        }
        return $res;
    }

    public function deleteCategory($id) {
        try {
            // Set children's parent_id to NULL so they become top-level categories instead of being hidden/orphaned
            $stmt_sub = $this->db->prepare("UPDATE categories SET parent_id = NULL WHERE parent_id = :id");
            $stmt_sub->execute(['id' => $id]);

            $stmt = $this->db->prepare("DELETE FROM categories WHERE id = :id");
            $res = $stmt->execute(['id' => $id]);
            if ($res) {
                \App\Helpers\Cache::clear();
            }
            return $res;
        } catch (\Throwable $e) {
            log_message('error', 'Error in deleteCategory: ' . $e->getMessage());
            return false;
        }
    }

    public function updateCategoriesOrder($ids) {
        $stmt = $this->db->prepare("UPDATE categories SET order_index = :order_index WHERE id = :id");
        foreach ($ids as $index => $id) {
            $stmt->execute([
                'order_index' => $index,
                'id' => (int)$id
            ]);
        }
        \App\Helpers\Cache::clear();
        return true;
    }

    public function syncPostCategoriesHierarchy() {
        $cats = $this->db->query("SELECT id, parent_id FROM categories")->fetchAll(\PDO::FETCH_KEY_PAIR);
        $posts = $this->db->query("SELECT id, category_id FROM posts WHERE category_id IS NOT NULL AND category_id > 0")->fetchAll(\PDO::FETCH_ASSOC);

        $this->db->beginTransaction();
        try {
            $stmtDel = $this->db->prepare("DELETE FROM post_categories WHERE post_id = :post_id");
            $stmtIns = $this->db->prepare("INSERT INTO post_categories (post_id, category_id) VALUES (:post_id, :category_id)");

            $count = 0;
            foreach ($posts as $p) {
                $postId = (int)$p['id'];
                $catId = (int)$p['category_id'];

                $chain = [$catId];
                $curr = $catId;
                while (!empty($cats[$curr])) {
                    $parent = (int)$cats[$curr];
                    if (!in_array($parent, $chain)) {
                        $chain[] = $parent;
                        $curr = $parent;
                    } else {
                        break;
                    }
                }

                $stmtDel->execute(['post_id' => $postId]);
                foreach ($chain as $cid) {
                    if ($cid > 0) {
                        $stmtIns->execute(['post_id' => $postId, 'category_id' => $cid]);
                    }
                }
                $count++;
            }
            $this->db->commit();
        } catch (\Exception $e) {
            $this->db->rollBack();
            error_log("syncPostCategoriesHierarchy error: " . $e->getMessage());
        }

        \App\Helpers\Cache::clear();
        return $count;
    }

    public function updateCategoryParent($id, $parent_id = null) {
        $stmt = $this->db->prepare("UPDATE categories SET parent_id = :parent_id WHERE id = :id");
        $res = $stmt->execute([
            'id' => $id,
            'parent_id' => !empty($parent_id) ? $parent_id : null
        ]);
        if ($res) {
            $this->syncPostCategoriesHierarchy();
            \App\Helpers\Cache::clear();
        }
        return $res;
    }

    public function updateMenusOrder($ids) {
        $stmt = $this->db->prepare("UPDATE menus SET order_index = :order_index WHERE id = :id");
        foreach ($ids as $index => $id) {
            $stmt->execute([
                'order_index' => $index,
                'id' => (int)$id
            ]);
        }
        \App\Helpers\Cache::clear();
        return true;
    }

    // User/Admin Management
    public function getAllUsers() {
        $stmt = $this->db->query("SELECT * FROM users");
        return $stmt->fetchAll();
    }

    public function getUsers() {
        return $this->getAllUsers();
    }

    public function getUserById($id) {
        $stmt = $this->db->prepare("SELECT * FROM users WHERE id = :id");
        $stmt->execute(['id' => $id]);
        return $stmt->fetch();
    }

    public function updateUser($data) {
        $fields = "username = :username";
        $params = [
            'id' => $data['id'],
            'username' => $data['username']
        ];

        if (isset($data['password']) && $data['password'] !== null) {
            $fields .= ", password = :password";
            $params['password'] = $data['password'];
        }

        if (isset($data['email'])) {
            $fields .= ", email = :email";
            $params['email'] = $data['email'];
        }

        if (isset($data['role'])) {
            $fields .= ", role = :role";
            $params['role'] = $data['role'];
        }

        if (isset($data['permissions'])) {
            $fields .= ", permissions = :permissions";
            $params['permissions'] = json_encode($data['permissions']);
        }

        $stmt = $this->db->prepare("UPDATE users SET $fields WHERE id = :id");
        return $stmt->execute($params);
    }

    public function addUser($data) {
        $stmt = $this->db->prepare("INSERT INTO users (username, email, password, role) VALUES (:username, :email, :password, :role)");
        return $stmt->execute($data);
    }

    // Customer/Shop Users Management
    public function getCustomers() {
        // Auto-create customer_users table if not exists
        $this->db->query("CREATE TABLE IF NOT EXISTS customer_users (
            id INT AUTO_INCREMENT PRIMARY KEY,
            name VARCHAR(100) NOT NULL,
            phone VARCHAR(20) NOT NULL UNIQUE,
            password VARCHAR(255) NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

        // Migration to add email column
        try {
            $this->db->query("SELECT email FROM customer_users LIMIT 1");
        } catch (\PDOException $e) {
            $this->db->query("ALTER TABLE customer_users ADD COLUMN email VARCHAR(150) NULL UNIQUE");
        }

        // Migration to add is_banned column
        try {
            $this->db->query("SELECT is_banned FROM customer_users LIMIT 1");
        } catch (\PDOException $e) {
            $this->db->query("ALTER TABLE customer_users ADD COLUMN is_banned TINYINT(1) DEFAULT 0");
        }

        // Migration to add ip_address column
        try {
            $this->db->query("SELECT ip_address FROM customer_users LIMIT 1");
        } catch (\PDOException $e) {
            $this->db->query("ALTER TABLE customer_users ADD COLUMN ip_address VARCHAR(45) NULL");
        }

        $stmt = $this->db->query("SELECT * FROM customer_users ORDER BY created_at DESC");
        return $stmt->fetchAll();
    }

    public function getCustomerById($id) {
        $stmt = $this->db->prepare("SELECT * FROM customer_users WHERE id = :id");
        $stmt->execute(['id' => $id]);
        return $stmt->fetch();
    }

    public function updateCustomer($data) {
        $fields = "name = :name";
        $params = [
            'id' => $data['id'],
            'name' => $data['name']
        ];
        
        if (isset($data['phone'])) {
            $fields .= ", phone = :phone";
            $params['phone'] = $data['phone'];
        }

        if (isset($data['email'])) {
            $fields .= ", email = :email";
            $params['email'] = $data['email'];
        }

        if (isset($data['password']) && $data['password'] !== null) {
            $fields .= ", password = :password";
            $params['password'] = $data['password'];
        }

        if (isset($data['is_banned'])) {
            $fields .= ", is_banned = :is_banned";
            $params['is_banned'] = $data['is_banned'];
        }
        
        $stmt = $this->db->prepare("UPDATE customer_users SET $fields WHERE id = :id");
        return $stmt->execute($params);
    }

    public function deleteCustomer($id) {
        $stmt = $this->db->prepare("DELETE FROM customer_users WHERE id = :id");
        return $stmt->execute(['id' => $id]);
    }

    public function banCustomer($id) {
        $stmt = $this->db->prepare("UPDATE customer_users SET is_banned = 1 WHERE id = :id");
        return $stmt->execute(['id' => $id]);
    }

    public function unbanCustomer($id) {
        $stmt = $this->db->prepare("UPDATE customer_users SET is_banned = 0 WHERE id = :id");
        return $stmt->execute(['id' => $id]);
    }

    // Comment Management
    public function getComments() {
        $stmt = $this->db->query("SELECT c.*, p.title as post_title, p.slug as post_slug FROM comments c LEFT JOIN posts p ON c.post_id = p.id ORDER BY c.created_at DESC");
        return $stmt->fetchAll();
    }

    public function getCommentsByPostId($post_id) {
        $stmt = $this->db->prepare("SELECT * FROM comments WHERE post_id = :post_id AND status = 'approved' ORDER BY created_at ASC");
        $stmt->execute(['post_id' => $post_id]);
        return $stmt->fetchAll();
    }

    public function approveComment($id) {
        $stmt = $this->db->prepare("UPDATE comments SET status = 'approved' WHERE id = :id");
        return $stmt->execute(['id' => $id]);
    }

    public function deleteComment($id) {
        $stmt = $this->db->prepare("DELETE FROM comments WHERE id = :id");
        return $stmt->execute(['id' => $id]);
    }

    public function bulkDeleteComments($ids) {
        if (empty($ids)) return false;
        $placeholders = implode(',', array_fill(0, count($ids), '?'));
        $stmt = $this->db->prepare("DELETE FROM comments WHERE id IN ($placeholders)");
        return $stmt->execute($ids);
    }

    public function bulkApproveComments($ids) {
        if (empty($ids)) return false;
        $placeholders = implode(',', array_fill(0, count($ids), '?'));
        $stmt = $this->db->prepare("UPDATE comments SET status = 'approved' WHERE id IN ($placeholders)");
        return $stmt->execute($ids);
    }

    // Prayer Times
    public function getPrayerTimes() {
        $stmt = $this->db->query("SELECT * FROM prayer_times WHERE id = 1");
        return $stmt->fetch();
    }

    public function updatePrayerTimes($data) {
        $stmt = $this->db->prepare("UPDATE prayer_times SET fajr = :fajr, sunrise = :sunrise, dhuhr = :dhuhr, asr = :asr, maghrib = :maghrib, isha = :isha WHERE id = 1");
        return $stmt->execute($data);
    }

    // Newsletter & Messages
    public function getSubscribers() {
        $stmt = $this->db->query("SELECT * FROM subscribers ORDER BY created_at DESC");
        return $stmt->fetchAll();
    }

    public function deleteSubscriber($id) {
        $stmt = $this->db->prepare("DELETE FROM subscribers WHERE id = ?");
        return $stmt->execute([$id]);
    }

    public function bulkDeleteSubscribers($ids) {
        if (empty($ids)) return false;
        $placeholders = implode(',', array_fill(0, count($ids), '?'));
        $stmt = $this->db->prepare("DELETE FROM subscribers WHERE id IN ($placeholders)");
        return $stmt->execute($ids);
    }

    public function addMessage($data) {
        $stmt = $this->db->prepare("INSERT INTO messages (name, email, subject, message, status) VALUES (:name, :email, :subject, :message, 'unread')");
        return $stmt->execute($data);
    }

    public function getMessages() {
        $stmt = $this->db->query("SELECT * FROM messages ORDER BY created_at DESC");
        return $stmt->fetchAll();
    }

    public function markMessageRead($id) {
        $stmt = $this->db->prepare("UPDATE messages SET status = 'read' WHERE id = :id");
        return $stmt->execute(['id' => $id]);
    }

    public function deleteMessage($id) {
        $stmt = $this->db->prepare("DELETE FROM messages WHERE id = :id");
        return $stmt->execute(['id' => $id]);
    }

    public function bulkDeleteMessages($ids) {
        if (empty($ids)) return false;
        $placeholders = implode(',', array_fill(0, count($ids), '?'));
        $stmt = $this->db->prepare("DELETE FROM messages WHERE id IN ($placeholders)");
        return $stmt->execute($ids);
    }

    public function bulkMarkMessagesRead($ids) {
        if (empty($ids)) return false;
        $placeholders = implode(',', array_fill(0, count($ids), '?'));
        $stmt = $this->db->prepare("UPDATE messages SET status = 'read' WHERE id IN ($placeholders)");
        return $stmt->execute($ids);
    }

    // Breaking News Management
    public function getBreakingNews() {
        $stmt = $this->db->query("SELECT * FROM breaking_news ORDER BY created_at DESC");
        return $stmt->fetchAll();
    }

    public function addBreakingNews($title, $link) {
        $stmt = $this->db->prepare("INSERT INTO breaking_news (title, link) VALUES (:title, :link)");
        return $stmt->execute(['title' => $title, 'link' => $link]);
    }

    public function deleteBreakingNews($id) {
        $stmt = $this->db->prepare("DELETE FROM breaking_news WHERE id = :id");
        return $stmt->execute(['id' => $id]);
    }

    // Team Management
    private function initTeamMembersTable() {
        try {
            $this->db->query("CREATE TABLE IF NOT EXISTS team_members (
                id INT AUTO_INCREMENT PRIMARY KEY,
                name VARCHAR(255) NOT NULL,
                designation VARCHAR(255) NOT NULL,
                image VARCHAR(550) NOT NULL,
                facebook_link VARCHAR(550) NULL,
                twitter_link VARCHAR(550) NULL,
                linkedin_link VARCHAR(550) NULL,
                order_index INT DEFAULT 0,
                created_at DATETIME DEFAULT CURRENT_TIMESTAMP
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

            $this->db->query("SELECT linkedin_link FROM team_members LIMIT 1");
        } catch (\PDOException $e) {
            try {
                $this->db->query("ALTER TABLE team_members ADD COLUMN linkedin_link VARCHAR(550) NULL");
            } catch (\PDOException $e2) {}
        }
    }

    public function getTeamMembers() {
        $this->initTeamMembersTable();
        $stmt = $this->db->query("SELECT * FROM team_members ORDER BY order_index ASC, id ASC");
        $members = $stmt->fetchAll();
        if ($members) {
            foreach ($members as &$member) {
                if (!empty($member['image']) && strpos($member['image'], '/insightzone/') === 0 && URLROOT !== '/insightzone') {
                    $member['image'] = str_replace('/insightzone/', URLROOT . '/', $member['image']);
                }
            }
        }
        return $members ?: [];
    }

    public function getTeamMemberById($id) {
        $this->initTeamMembersTable();
        $stmt = $this->db->prepare("SELECT * FROM team_members WHERE id = :id");
        $stmt->execute(['id' => $id]);
        $member = $stmt->fetch();
        if ($member) {
            if (!empty($member['image']) && strpos($member['image'], '/insightzone/') === 0 && URLROOT !== '/insightzone') {
                $member['image'] = str_replace('/insightzone/', URLROOT . '/', $member['image']);
            }
        }
        return $member;
    }

    public function addTeamMember($data) {
        $this->initTeamMembersTable();
        $stmt = $this->db->prepare("INSERT INTO team_members (name, designation, image, facebook_link, twitter_link, linkedin_link, order_index) 
                                    VALUES (:name, :designation, :image, :facebook_link, :twitter_link, :linkedin_link, :order_index)");
        return $stmt->execute([
            'name' => $data['name'],
            'designation' => $data['designation'],
            'image' => $data['image'],
            'facebook_link' => $data['facebook_link'] ?? null,
            'twitter_link' => $data['twitter_link'] ?? null,
            'linkedin_link' => $data['linkedin_link'] ?? null,
            'order_index' => $data['order_index'] ?? 0
        ]);
    }

    public function updateTeamMember($id, $data) {
        $this->initTeamMembersTable();
        $stmt = $this->db->prepare("UPDATE team_members SET name = :name, designation = :designation, image = :image, 
                                    facebook_link = :facebook_link, twitter_link = :twitter_link, linkedin_link = :linkedin_link, order_index = :order_index 
                                    WHERE id = :id");
        return $stmt->execute([
            'id' => $id,
            'name' => $data['name'],
            'designation' => $data['designation'],
            'image' => $data['image'],
            'facebook_link' => $data['facebook_link'] ?? null,
            'twitter_link' => $data['twitter_link'] ?? null,
            'linkedin_link' => $data['linkedin_link'] ?? null,
            'order_index' => $data['order_index'] ?? 0
        ]);
    }

    public function deleteTeamMember($id) {
        $this->initTeamMembersTable();
        $stmt = $this->db->prepare("DELETE FROM team_members WHERE id = :id");
        return $stmt->execute(['id' => $id]);
    }

    // Menu Management: Manage 'সবগুলো নিবন্ধ' & 'Open Database'
    public function getMenus() {
        try {
            // Delete old template dummy services if any
            $this->db->exec("DELETE FROM menus WHERE TRIM(title) IN ('SOFTWARE SOLUTIONS (SAAS)', 'ISP MANAGMENT SYSTEM', 'EduNur School, College & Madrasha Management Software', 'POS SOFTWARE', 'ADVOCATE GO - Complete Legal Case Management Solution', 'Our Physical Product', 'SECURE CHAT', 'Use Your Android Phone as SMS/MMS Gateway', 'WEB DEVELOPMENT', 'INTERNET SERVICE', 'CYBER SECURITY SERVICES', 'GRAPHICS & BRANDING', 'Services')");

            // Ensure 'সবগুলো নিবন্ধ' exists, has menu_type = 'post_mega' and default icon
            $stmtMega = $this->db->query("SELECT id, menu_type, icon, category_source FROM menus WHERE TRIM(title) = 'সবগুলো নিবন্ধ' OR menu_type = 'post_mega' LIMIT 1");
            $megaMenu = $stmtMega ? $stmtMega->fetch() : null;
            if ($megaMenu) {
                $icon = !empty($megaMenu['icon']) ? $megaMenu['icon'] : 'fa-solid fa-layer-group';
                if ($megaMenu['menu_type'] !== 'post_mega' || empty($megaMenu['icon'])) {
                    $this->db->prepare("UPDATE menus SET menu_type = 'post_mega', icon = :icon WHERE id = :id")->execute(['icon' => $icon, 'id' => $megaMenu['id']]);
                }
            } else {
                $catStmt = $this->db->query("SELECT id FROM categories WHERE parent_id IS NULL OR parent_id = 0 ORDER BY order_index ASC, id ASC");
                $catIds = $catStmt ? $catStmt->fetchAll(\PDO::FETCH_COLUMN) : [];
                $sourceJson = json_encode(array_values(array_map('intval', $catIds)));
                $stmtInsert = $this->db->prepare("INSERT INTO menus (title, url, order_index, parent_id, icon, menu_type, category_source) VALUES ('সবগুলো নিবন্ধ', '/blog', 1, NULL, 'fa-solid fa-layer-group', 'post_mega', :source)");
                $stmtInsert->execute(['source' => $sourceJson]);
            }
        } catch (\Exception $e) {}

        $stmt = $this->db->query("SELECT * FROM menus ORDER BY order_index ASC, id ASC");
        return $stmt->fetchAll();
    }

    public function getMenuById($id) {
        $stmt = $this->db->prepare("SELECT * FROM menus WHERE id = :id");
        $stmt->execute(['id' => $id]);
        return $stmt->fetch();
    }

    public function addMenu($data) {
        $stmt = $this->db->prepare("INSERT INTO menus (title, url, order_index, parent_id, icon, menu_type, category_source) VALUES (:title, :url, :order_index, :parent_id, :icon, :menu_type, :category_source)");
        return $stmt->execute([
            'title' => $data['title'],
            'url' => $data['url'],
            'order_index' => $data['order_index'],
            'parent_id' => !empty($data['parent_id']) ? $data['parent_id'] : null,
            'icon' => !empty($data['icon']) ? $data['icon'] : null,
            'menu_type' => !empty($data['menu_type']) ? $data['menu_type'] : 'custom',
            'category_source' => !empty($data['category_source']) ? $data['category_source'] : null
        ]);
    }

    public function updateMenu($id, $data) {
        $data['id'] = $id;
        $stmt = $this->db->prepare("UPDATE menus SET title = :title, url = :url, order_index = :order_index, parent_id = :parent_id, icon = :icon, menu_type = :menu_type, category_source = :category_source WHERE id = :id");
        return $stmt->execute([
            'id' => $id,
            'title' => $data['title'],
            'url' => $data['url'],
            'order_index' => $data['order_index'],
            'parent_id' => !empty($data['parent_id']) ? $data['parent_id'] : null,
            'icon' => !empty($data['icon']) ? $data['icon'] : null,
            'menu_type' => !empty($data['menu_type']) ? $data['menu_type'] : 'custom',
            'category_source' => !empty($data['category_source']) ? $data['category_source'] : null
        ]);
    }

    public function deleteMenu($id) {
        $menu = $this->getMenuById($id);
        if ($menu && (trim($menu['title']) === 'সবগুলো নিবন্ধ' || ($menu['menu_type'] ?? '') === 'post_mega')) {
            // Protect 'সবগুলো নিবন্ধ' from deletion
            return false;
        }

        // Delete child menu items if parent is deleted to prevent orphan menu items
        $stmt_child = $this->db->prepare("DELETE FROM menus WHERE parent_id = :id");
        $stmt_child->execute(['id' => $id]);

        $stmt = $this->db->prepare("DELETE FROM menus WHERE id = :id");
        return $stmt->execute(['id' => $id]);
    }

    // Sub Menu Management
    private function initSubMenusTable() {
        try {
            $this->db->query("CREATE TABLE IF NOT EXISTS sub_menus (
                id INT AUTO_INCREMENT PRIMARY KEY,
                title VARCHAR(255) NOT NULL,
                url VARCHAR(255) NOT NULL,
                order_index INT DEFAULT 0,
                created_at DATETIME DEFAULT CURRENT_TIMESTAMP
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
        } catch (\PDOException $e) {
            // Table creation log/silence if exists
        }
    }

    public function getSubMenus() {
        $this->initSubMenusTable();
        $stmt = $this->db->query("SELECT * FROM sub_menus ORDER BY order_index ASC");
        return $stmt->fetchAll();
    }

    public function getSubMenuById($id) {
        $this->initSubMenusTable();
        $stmt = $this->db->prepare("SELECT * FROM sub_menus WHERE id = :id");
        $stmt->execute(['id' => $id]);
        return $stmt->fetch();
    }

    public function addSubMenu($data) {
        $this->initSubMenusTable();
        $stmt = $this->db->prepare("INSERT INTO sub_menus (title, url, order_index) VALUES (:title, :url, :order_index)");
        return $stmt->execute($data);
    }

    public function updateSubMenu($id, $data) {
        $this->initSubMenusTable();
        $data['id'] = $id;
        $stmt = $this->db->prepare("UPDATE sub_menus SET title = :title, url = :url, order_index = :order_index WHERE id = :id");
        return $stmt->execute($data);
    }

    public function deleteSubMenu($id) {
        $this->initSubMenusTable();
        $stmt = $this->db->prepare("DELETE FROM sub_menus WHERE id = :id");
        return $stmt->execute(['id' => $id]);
    }

    // YouTube Video Management
    public function getYTSubCategories() {
        $stmt = $this->db->query("SELECT c.*, COUNT(v.id) as video_count 
                                  FROM yt_categories c 
                                  LEFT JOIN yt_videos v ON c.id = v.category_id 
                                  GROUP BY c.id 
                                  ORDER BY c.name ASC");
        return $stmt->fetchAll();
    }

    public function getYTCategoryById($id) {
        $stmt = $this->db->prepare("SELECT * FROM yt_categories WHERE id = :id");
        $stmt->execute(['id' => $id]);
        return $stmt->fetch();
    }

    public function addYTCategory($data) {
        if (empty($data['slug'])) {
            $data['slug'] = trim(preg_replace('~[^\p{L}\p{N}\p{M}]+~u', '-', mb_strtolower($data['name'], 'UTF-8')), '-');
        } else {
            $data['slug'] = trim(preg_replace('~[^\p{L}\p{N}\p{M}]+~u', '-', mb_strtolower($data['slug'], 'UTF-8')), '-');
        }
        $stmt = $this->db->prepare("INSERT INTO yt_categories (name, slug) VALUES (:name, :slug)");
        return $stmt->execute([
            'name' => $data['name'],
            'slug' => $data['slug']
        ]);
    }

    public function updateYTCategory($id, $name, $slug = null) {
        if (empty($slug)) {
            $slug = trim(preg_replace('~[^\p{L}\p{N}\p{M}]+~u', '-', mb_strtolower($name, 'UTF-8')), '-');
        } else {
            $slug = trim(preg_replace('~[^\p{L}\p{N}\p{M}]+~u', '-', mb_strtolower($slug, 'UTF-8')), '-');
        }
        $stmt = $this->db->prepare("UPDATE yt_categories SET name = :name, slug = :slug WHERE id = :id");
        return $stmt->execute(['id' => $id, 'name' => $name, 'slug' => $slug]);
    }

    public function deleteYTCategory($id) {
        $stmt = $this->db->prepare("DELETE FROM yt_categories WHERE id = :id");
        return $stmt->execute(['id' => $id]);
    }

    public function getYTVideos() {
        $stmt = $this->db->query("SELECT v.*, c.name as category_name FROM yt_videos v LEFT JOIN yt_categories c ON v.category_id = c.id ORDER BY v.created_at DESC");
        return $stmt->fetchAll();
    }

    public function addYTVideo($data) {
        // Extract Video ID
        preg_match('%(?:youtube(?:-nocookie)?\.com/(?:[^/]+/.+/|(?:v|e(?:mbed)?)/|.*[?&]v=)|youtu\.be/)([^"&?/ ]{11})%i', $data['video_url'], $match);
        $data['video_id'] = $match[1] ?? '';
        
        $stmt = $this->db->prepare("INSERT INTO yt_videos (category_id, title, video_url, video_id, description) 
                                    VALUES (:category_id, :title, :video_url, :video_id, :description)");
        return $stmt->execute($data);
    }

    public function getYTVideoById($id) {
        $stmt = $this->db->prepare("SELECT * FROM yt_videos WHERE id = :id");
        $stmt->execute(['id' => $id]);
        return $stmt->fetch();
    }

    public function updateYTVideo($id, $data) {
        preg_match('%(?:youtube(?:-nocookie)?\.com/(?:[^/]+/.+/|(?:v|e(?:mbed)?)/|.*[?&]v=)|youtu\.be/)([^"&?/ ]{11})%i', $data['video_url'], $match);
        $videoId = $match[1] ?? ($data['video_id'] ?? '');

        $stmt = $this->db->prepare("UPDATE yt_videos SET category_id = :category_id, title = :title, video_url = :video_url, video_id = :video_id, description = :description WHERE id = :id");
        return $stmt->execute([
            'id'          => $id,
            'category_id' => !empty($data['category_id']) ? $data['category_id'] : null,
            'title'       => $data['title'],
            'video_url'   => $data['video_url'],
            'video_id'    => $videoId,
            'description' => $data['description'] ?? null
        ]);
    }

    public function deleteYTVideo($id) {
        $stmt = $this->db->prepare("DELETE FROM yt_videos WHERE id = :id");
        return $stmt->execute(['id' => $id]);
    }

    private function initDonationsTable() {
        $this->db->query("CREATE TABLE IF NOT EXISTS donations (
            id INT AUTO_INCREMENT PRIMARY KEY,
            donor_name VARCHAR(150) NOT NULL,
            donor_email VARCHAR(150) NULL,
            donor_phone VARCHAR(20) NOT NULL,
            amount DECIMAL(10,2) NOT NULL,
            purpose VARCHAR(255) NULL,
            payment_method VARCHAR(50) NOT NULL,
            payment_id VARCHAR(100) NULL,
            status ENUM('pending', 'completed', 'failed') DEFAULT 'pending',
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

        try {
            $this->db->query("ALTER TABLE donations MODIFY COLUMN donor_email VARCHAR(150) NULL");
        } catch (\PDOException $e) {
            // Already modified or error
        }
    }

    public function getDonations() {
        $stmt = $this->db->query("SELECT * FROM donations ORDER BY created_at DESC");
        return $stmt->fetchAll();
    }

    public function getDonationById($id) {
        $stmt = $this->db->prepare("SELECT * FROM donations WHERE id = :id");
        $stmt->execute(['id' => $id]);
        return $stmt->fetch();
    }

    public function getDonationByPaymentId($payment_id) {
        $stmt = $this->db->prepare("SELECT * FROM donations WHERE payment_id = :payment_id");
        $stmt->execute(['payment_id' => $payment_id]);
        return $stmt->fetch();
    }

    public function updateDonationStatus($id, $status) {
        $stmt = $this->db->prepare("UPDATE donations SET status = :status WHERE id = :id");
        return $stmt->execute(['id' => $id, 'status' => $status]);
    }

    public function deleteDonation($id) {
        $stmt = $this->db->prepare("DELETE FROM donations WHERE id = :id");
        return $stmt->execute(['id' => $id]);
    }

    public function bulkDeleteDonations($ids) {
        if (empty($ids)) return false;
        $placeholders = implode(',', array_fill(0, count($ids), '?'));
        $stmt = $this->db->prepare("DELETE FROM donations WHERE id IN ($placeholders)");
        return $stmt->execute($ids);
    }

    public function bulkUpdateDonationsStatus($ids, $status) {
        if (empty($ids)) return false;
        $placeholders = implode(',', array_fill(0, count($ids), '?'));
        $stmt = $this->db->prepare("UPDATE donations SET status = ? WHERE id IN ($placeholders)");
        return $stmt->execute(array_merge([$status], $ids));
    }

    public function updateDonationPaymentId($id, $payment_id) {
        $stmt = $this->db->prepare("UPDATE donations SET payment_id = :payment_id WHERE id = :id");
        return $stmt->execute(['id' => $id, 'payment_id' => $payment_id]);
    }

    public function addDonation($data) {
        $stmt = $this->db->prepare("INSERT INTO donations (donor_name, donor_email, donor_phone, amount, purpose, payment_method, payment_id, status) 
                                    VALUES (:donor_name, :donor_email, :donor_phone, :amount, :purpose, :payment_method, :payment_id, :status)");
        if ($stmt->execute($data)) {
            return $this->db->lastInsertId();
        }
        return false;
    }

    private function initScopesTable() {
        $this->db->query("CREATE TABLE IF NOT EXISTS scopes (
            id INT AUTO_INCREMENT PRIMARY KEY,
            title VARCHAR(255) NOT NULL,
            icon VARCHAR(100) NOT NULL,
            description TEXT NOT NULL,
            order_index INT DEFAULT 0,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

        // Seed default scopes if empty
        $count = $this->db->query("SELECT COUNT(*) FROM scopes")->fetchColumn();
        if ($count == 0) {
            $default_scopes = [
                [
                    'title' => 'ইসলাম',
                    'icon' => 'fas fa-mosque',
                    'description' => 'আমরা ইসলাম সম্পর্কে প্রচলিত ভ্রান্ত ধারণা ও মিথ্যা দাবিগুলো খণ্ডন করতে বদ্ধপরিকর। গভীর বিশ্লেষণ ও যৌক্তিক আলোচনার মাধ্যমে আমরা সত্যকে পরিষ্কারভাবে উপস্থাপন করতে চাই। লাইভ পডকাস্ট ও আলোচনার আয়োজনের মাধ্যমে আমরা মানুষের সংশয় দূর করা, সত্য প্রকাশ করা এবং ইসলামবিরোধী প্রচারণার জবাবে প্রমাণভিত্তিক যুক্তি প্রদান করার লক্ষ্য রাখি।',
                    'order_index' => 1
                ],
                [
                    'title' => 'তুলনামূলক ধর্মতত্ত্ব',
                    'icon' => 'fas fa-book-open',
                    'description' => 'আমরা তুলনামূলক ধর্মতত্ত্বের অধ্যয়নে নিয়োজিত, যাতে বিশ্বপ্রধান ধর্মগুলোর মৌলিক বিশ্বাস, দর্শন ও ঐতিহাসিক বিকাশকে অনুসন্ধান করা যায়। এর মাধ্যমে বিশেষভাবে ইসলামের অনন্য দৃষ্টিভঙ্গি সুস্পষ্টভাবে তুলে ধরা আমাদের মূল উদ্দেশ্য।',
                    'order_index' => 2
                ],
                [
                    'title' => 'দর্শন ও নীতিবিদ্যা',
                    'icon' => 'fas fa-graduation-cap',
                    'description' => 'আমরা দর্শনের বিভিন্ন শাখা যেমন মেটাফিজিক্স, এপিস্টেমোলজি, নীতি-দর্শন ও যুক্তিবিদ্যা, ইসলামী দৃষ্টিকোণ থেকে বিশ্লেষণ করি। আমাদের লক্ষ্য হলো পাঠকদের সামনে ইসলামী দর্শনের গভীরতা ও তার যৌক্তিক কাঠামোকে সুস্পষ্টভাবে উপস্থাপন করা।',
                    'order_index' => 3
                ]
            ];
            $stmt = $this->db->prepare("INSERT INTO scopes (title, icon, description, order_index) VALUES (:title, :icon, :description, :order_index)");
            foreach ($default_scopes as $scope) {
                $stmt->execute($scope);
            }
        }
    }

    public function getScopes() {
        $this->initScopesTable();
        $stmt = $this->db->query("SELECT * FROM scopes ORDER BY order_index ASC, id ASC");
        return $stmt->fetchAll() ?: [];
    }

    public function getScopeById($id) {
        $this->initScopesTable();
        $stmt = $this->db->prepare("SELECT * FROM scopes WHERE id = :id");
        $stmt->execute(['id' => $id]);
        return $stmt->fetch();
    }

    public function addScope($data) {
        $this->initScopesTable();
        $stmt = $this->db->prepare("INSERT INTO scopes (title, icon, description, order_index) VALUES (:title, :icon, :description, :order_index)");
        return $stmt->execute([
            'title' => $data['title'],
            'icon' => $data['icon'],
            'description' => $data['description'],
            'order_index' => $data['order_index'] ?? 0
        ]);
    }

    public function updateScope($id, $data) {
        $this->initScopesTable();
        $data['id'] = $id;
        $stmt = $this->db->prepare("UPDATE scopes SET title = :title, icon = :icon, description = :description, order_index = :order_index WHERE id = :id");
        return $stmt->execute([
            'id' => $id,
            'title' => $data['title'],
            'icon' => $data['icon'],
            'description' => $data['description'],
            'order_index' => $data['order_index'] ?? 0
        ]);
    }

    public function deleteScope($id) {
        $this->initScopesTable();
        $stmt = $this->db->prepare("DELETE FROM scopes WHERE id = :id");
        return $stmt->execute(['id' => $id]);
    }

    private function initAboutSectionsTable() {
        $this->db->query("CREATE TABLE IF NOT EXISTS about_sections (
            id INT AUTO_INCREMENT PRIMARY KEY,
            image VARCHAR(255) NOT NULL,
            subtitle VARCHAR(255) NOT NULL,
            title VARCHAR(255) NOT NULL,
            highlight_title VARCHAR(255) NOT NULL,
            description TEXT NOT NULL,
            order_index INT DEFAULT 0,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

        // Seed default about section if empty
        $count = $this->db->query("SELECT COUNT(*) FROM about_sections")->fetchColumn();
        if ($count == 0) {
            $default_about = [
                'image' => 'https://images.unsplash.com/photo-1590273466070-40c466b4432c?q=80&w=600',
                'subtitle' => 'আমাদের সম্পর্কে',
                'title' => 'আমাদের প্রত্যয়',
                'highlight_title' => 'আমাদের উদ্দেশ্য',
                'description' => 'response with nur-lab একটি অলাভজনক অনলাইন প্ল্যাটফর্ম, যেখানে বিশ্বের বিভিন্ন প্রান্তের মুসলিম লেখকরা ইসলাম, দর্শন, বিজ্ঞান ও সমসাময়িক বিষয় নিয়ে আলোচনা ও গবেষণায় যুক্ত হন। এই প্ল্যাটফর্মটি বিশেষভাবে ইসলাম নিয়ে প্রচলিত ভ্রান্ত ধারণা ও মিথ্যা অভিযোগ, বিশেষত অমুসলিমদের উত্থাপিত অভিযোগগুলোর যুক্তিসঙ্গত জবাব দেওয়ার জন্য কাজ করে। গবেষণালব্ধ লেখা, বুদ্ধিবৃত্তিক, সংলাপভিত্তিক আলোচনা এবং লাইভ পডকাস্টের মাধ্যমে response with nur-lab সত্যকে স্পষ্টভাবে উপস্থাপন করতে এবং সমালোচনামূলক ও জ্ঞানভিত্তিক চিন্তার সংস্কৃতি গড়ে তুলতে চায়। এছাড়াও, প্ল্যাটফর্মটি গুরুত্বপূর্ণ সামাজিক ও রাজনৈতিক বিষয় নিয়ে জনসচেতনতা সৃষ্টি করে এবং বৈশ্বিক মুসলিম সম্প্রদায়ের অধিকার ও স্বার্থ রক্ষায় কাজ করে।',
                'order_index' => 1
            ];
            $stmt = $this->db->prepare("INSERT INTO about_sections (image, subtitle, title, highlight_title, description, order_index) VALUES (:image, :subtitle, :title, :highlight_title, :description, :order_index)");
            $stmt->execute($default_about);
        }
    }

    public function getAboutSections() {
        $this->initAboutSectionsTable();
        $stmt = $this->db->query("SELECT * FROM about_sections ORDER BY order_index ASC, id ASC");
        $sections = $stmt->fetchAll();
        if ($sections) {
            foreach ($sections as &$section) {
                if (!empty($section['image']) && strpos($section['image'], '/insightzone/') === 0 && URLROOT !== '/insightzone') {
                    $section['image'] = str_replace('/insightzone/', URLROOT . '/', $section['image']);
                }
            }
        }
        return $sections ?: [];
    }

    public function getAboutSectionById($id) {
        $this->initAboutSectionsTable();
        $stmt = $this->db->prepare("SELECT * FROM about_sections WHERE id = :id");
        $stmt->execute(['id' => $id]);
        $section = $stmt->fetch();
        if ($section) {
            if (!empty($section['image']) && strpos($section['image'], '/insightzone/') === 0 && URLROOT !== '/insightzone') {
                $section['image'] = str_replace('/insightzone/', URLROOT . '/', $section['image']);
            }
        }
        return $section;
    }

    public function addAboutSection($data) {
        $this->initAboutSectionsTable();
        $stmt = $this->db->prepare("INSERT INTO about_sections (image, subtitle, title, highlight_title, description, order_index) VALUES (:image, :subtitle, :title, :highlight_title, :description, :order_index)");
        return $stmt->execute([
            'image' => $data['image'],
            'subtitle' => $data['subtitle'],
            'title' => $data['title'],
            'highlight_title' => $data['highlight_title'],
            'description' => $data['description'],
            'order_index' => $data['order_index'] ?? 0
        ]);
    }

    public function updateAboutSection($id, $data) {
        $this->initAboutSectionsTable();
        $stmt = $this->db->prepare("UPDATE about_sections SET image = :image, subtitle = :subtitle, title = :title, highlight_title = :highlight_title, description = :description, order_index = :order_index WHERE id = :id");
        return $stmt->execute([
            'id' => $id,
            'image' => $data['image'],
            'subtitle' => $data['subtitle'],
            'title' => $data['title'],
            'highlight_title' => $data['highlight_title'],
            'description' => $data['description'],
            'order_index' => $data['order_index'] ?? 0
        ]);
    }

    public function deleteAboutSection($id) {
        $this->initAboutSectionsTable();
        $stmt = $this->db->prepare("DELETE FROM about_sections WHERE id = :id");
        return $stmt->execute(['id' => $id]);
    }

    private function initReviewsTable() {
        $this->db->query("CREATE TABLE IF NOT EXISTS reviews (
            id INT AUTO_INCREMENT PRIMARY KEY,
            name VARCHAR(255) NOT NULL,
            designation VARCHAR(255) NULL,
            image VARCHAR(255) NULL,
            rating INT DEFAULT 5,
            review_text TEXT NOT NULL,
            status VARCHAR(20) DEFAULT 'active',
            order_index INT DEFAULT 0,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

        try {
            $this->db->query("SELECT status FROM reviews LIMIT 1");
        } catch (\PDOException $e) {
            try {
                $this->db->query("ALTER TABLE reviews ADD COLUMN status VARCHAR(20) DEFAULT 'active'");
            } catch (\PDOException $e2) {}
        }

        // Seed with 6 reviews if empty
        $count = $this->db->query("SELECT COUNT(*) FROM reviews")->fetchColumn();
        if ($count == 0) {
            $default_reviews = [
                [
                    'name' => 'আব্দুর রহমান',
                    'designation' => 'নিয়মিত পাঠক',
                    'image' => 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?q=80&w=150&h=150&fit=crop',
                    'rating' => 5,
                    'review_text' => 'এই পোর্টালের কন্টেন্টগুলো অত্যন্ত তথ্যবহুল এবং গবেষণালব্ধ। বিশেষ করে সমসাময়িক বিষয়ের যৌক্তিক ব্যাখ্যাগুলো দারুণ।',
                    'status' => 'active',
                    'order_index' => 1
                ],
                [
                    'name' => 'ফাতেমা আক্তার',
                    'designation' => 'শিক্ষিকা',
                    'image' => 'https://images.unsplash.com/photo-1494790108377-be9c29b29330?q=80&w=150&h=150&fit=crop',
                    'rating' => 5,
                    'review_text' => 'তুলনামূলক ধর্মতত্ত্বের ওপর অসাধারণ কিছু আর্টিকেল পেয়েছি এখানে। সহজ ভাষায় কঠিন বিষয়গুলো বোঝানো হয়েছে।',
                    'status' => 'active',
                    'order_index' => 2
                ],
                [
                    'name' => 'মোহাম্মদ আলী',
                    'designation' => 'বিশ্ববিদ্যালয় শিক্ষার্থী',
                    'image' => 'https://images.unsplash.com/photo-1500648767791-00dcc994a43e?q=80&w=150&h=150&fit=crop',
                    'rating' => 5,
                    'review_text' => 'ইসলামী দর্শন এবং যুক্তিবিদ্যার ওপর লেখাগুলো তরুণ প্রজন্মের সংশয় দূর করতে অত্যন্ত কার্যকরী ভূমিকা রাখছে।',
                    'status' => 'active',
                    'order_index' => 3
                ],
                [
                    'name' => 'আয়েশা সিদ্দিকা',
                    'designation' => 'গৃহিণী',
                    'image' => 'https://images.unsplash.com/photo-1534528741775-53994a69daeb?q=80&w=150&h=150&fit=crop',
                    'rating' => 4,
                    'review_text' => 'পোর্টালে নিয়মিত লেখা পড়ি। ভাষা খুব সাবলীল এবং ইসলামের সঠিক দিকনির্দেশনা ফুটে ওঠে প্রতিটি আর্টিকেলে।',
                    'status' => 'active',
                    'order_index' => 4
                ],
                [
                    'name' => 'হাসান মাহমুদ',
                    'designation' => 'সফটওয়্যার ইঞ্জিনিয়ার',
                    'image' => 'https://images.unsplash.com/photo-1506794778202-cad84cf45f1d?q=80&w=150&h=150&fit=crop',
                    'rating' => 5,
                    'review_text' => 'ডিজাইন ও প্রযুক্তিগত দিক থেকে সাইটটি চমৎকার এবং কন্টেন্ট কোয়ালিটি অত্যন্ত মানসম্মত। শুভকামনা পোর্টালের জন্য।',
                    'status' => 'active',
                    'order_index' => 5
                ],
                [
                    'name' => 'সাজিদ হাসান',
                    'designation' => 'গবেষক',
                    'image' => 'https://images.unsplash.com/photo-1519085360753-af0119f7cbe7?q=80&w=150&h=150&fit=crop',
                    'rating' => 5,
                    'review_text' => 'ইসলামবিরোধী অপপ্রচারের দাঁতভাঙা ও তথ্যভিত্তিক যৌক্তিক জবাব দেওয়ার জন্য এই প্ল্যাটফর্মটি সত্যিই প্রশংসনীয়।',
                    'status' => 'active',
                    'order_index' => 6
                ]
            ];
            $stmt = $this->db->prepare("INSERT INTO reviews (name, designation, image, rating, review_text, status, order_index) VALUES (:name, :designation, :image, :rating, :review_text, :status, :order_index)");
            foreach ($default_reviews as $rev) {
                $stmt->execute($rev);
            }
        }
    }

    public function getReviews($only_active = false) {
        $this->initReviewsTable();
        $sql = "SELECT * FROM reviews";
        if ($only_active) {
            $sql .= " WHERE status = 'active'";
        }
        $sql .= " ORDER BY order_index ASC, id ASC";
        $stmt = $this->db->query($sql);
        $reviews = $stmt->fetchAll();
        if ($reviews) {
            foreach ($reviews as &$review) {
                if (!empty($review['image']) && strpos($review['image'], '/insightzone/') === 0 && URLROOT !== '/insightzone') {
                    $review['image'] = str_replace('/insightzone/', URLROOT . '/', $review['image']);
                }
            }
        }
        return $reviews ?: [];
    }

    public function getReviewById($id) {
        $this->initReviewsTable();
        $stmt = $this->db->prepare("SELECT * FROM reviews WHERE id = :id");
        $stmt->execute(['id' => $id]);
        $review = $stmt->fetch();
        if ($review) {
            if (!empty($review['image']) && strpos($review['image'], '/insightzone/') === 0 && URLROOT !== '/insightzone') {
                $review['image'] = str_replace('/insightzone/', URLROOT . '/', $review['image']);
            }
        }
        return $review;
    }

    public function addReview($data) {
        $this->initReviewsTable();
        $rating = (int)($data['rating'] ?? 5);
        if ($rating < 1) $rating = 1;
        if ($rating > 5) $rating = 5;

        $stmt = $this->db->prepare("INSERT INTO reviews (name, designation, image, rating, review_text, status, order_index) VALUES (:name, :designation, :image, :rating, :review_text, :status, :order_index)");
        return $stmt->execute([
            'name' => $data['name'],
            'designation' => $data['designation'] ?? null,
            'image' => $data['image'] ?? null,
            'rating' => $rating,
            'review_text' => $data['review_text'],
            'status' => $data['status'] ?? 'active',
            'order_index' => $data['order_index'] ?? 0
        ]);
    }

    public function updateReview($id, $data) {
        $this->initReviewsTable();
        $rating = (int)($data['rating'] ?? 5);
        if ($rating < 1) $rating = 1;
        if ($rating > 5) $rating = 5;

        $stmt = $this->db->prepare("UPDATE reviews SET name = :name, designation = :designation, image = :image, rating = :rating, review_text = :review_text, status = :status, order_index = :order_index WHERE id = :id");
        return $stmt->execute([
            'id' => $id,
            'name' => $data['name'],
            'designation' => $data['designation'] ?? null,
            'image' => $data['image'] ?? null,
            'rating' => $rating,
            'review_text' => $data['review_text'],
            'status' => $data['status'] ?? 'active',
            'order_index' => $data['order_index'] ?? 0
        ]);
    }

    public function deleteReview($id) {
        $this->initReviewsTable();
        $stmt = $this->db->prepare("DELETE FROM reviews WHERE id = :id");
        return $stmt->execute(['id' => $id]);
    }

    private function initFaqsTable() {
        $this->db->query("CREATE TABLE IF NOT EXISTS faqs (
            id INT AUTO_INCREMENT PRIMARY KEY,
            question VARCHAR(500) NOT NULL,
            answer TEXT NOT NULL,
            status VARCHAR(50) DEFAULT 'active',
            order_index INT DEFAULT 0,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

        $count = $this->db->query("SELECT COUNT(*) FROM faqs")->fetchColumn();
        if ($count == 0) {
            $default_faqs = [
                [
                    'question' => 'আপনাদের সম্পর্কে জানতে চাই।',
                    'answer' => 'response with nur-lab একটি অলাভজনক অনলাইন প্ল্যাটফর্ম, যেখানে বিশ্বের বিভিন্ন প্রান্তের মুসলিম লেখকরা ইসলাম, দর্শন, বিজ্ঞান ও সমসাময়িক বিষয় নিয়ে আলোচনা ও গবেষণায় যুক্ত হন। এই প্ল্যাটফর্মটি বিশেষভাবে ইসলাম নিয়ে প্রচলিত ভ্রান্ত ধারণা ও মিথ্যা অভিযোগ, বিশেষত অমুসলিমদের উত্থাপিত অভিযোগগুলোর যুক্তিসঙ্গত জবাব দেওয়ার জন্য কাজ করে। গবেষণালব্ধ লেখা, বুদ্ধিবৃত্তিক, সংলাপভিত্তিক আলোচনা এবং লাইভ পডকাস্টের মাধ্যমে response with nur-lab সত্যকে স্পষ্টভাবে উপস্থাপন করতে এবং সমালোচনামূলক ও জ্ঞানভিত্তিক চিন্তার সংস্কৃতি গড়ে তুলতে চায়। এছাড়াও, প্ল্যাটফর্মটি গুরুত্বপূর্ণ সামাজিক ও রাজনৈতিক বিষয় নিয়ে জনসচেতনতা সৃষ্টি করে এবং বৈশ্বিক মুসলিম সম্প্রদায়ের অধিকার ও স্বার্থ রক্ষায় কাজ করে।',
                    'status' => 'active',
                    'order_index' => 1
                ],
                [
                    'question' => 'আপনাদের বইগুলো কোথায় পাওয়া যাবে?',
                    'answer' => 'আমাদের বইগুলো একমাত্র অনলাইনে পাওয়া যায়। সরাসরি আমাদের থেকে কিনতে পারেন। <a href="#" style="color: #2563eb; font-weight: 700;">অর্ডার লিংক</a> এছাড়াও রকমারি, ওয়াফিলাইফ সহ বেশ কিছু প্ল্যাটফর্ম আমাদের বই বিক্রি করে থাকেন।',
                    'status' => 'active',
                    'order_index' => 2
                ],
                [
                    'question' => 'আপনাদের লাইভে কিভাবে যুক্ত হবো?',
                    'answer' => 'লাইভ শুরু হলে ডেসক্রিপশনে এবং পিন কমেন্টে লিংক দেওয়া থাকে। সেই লিংক থেকে যুক্ত হতে পারবেন।',
                    'status' => 'active',
                    'order_index' => 3
                ]
            ];
            $stmt = $this->db->prepare("INSERT INTO faqs (question, answer, status, order_index) VALUES (:question, :answer, :status, :order_index)");
            foreach ($default_faqs as $faq) {
                $stmt->execute($faq);
            }
        }
    }

    public function getFaqs($only_active = false) {
        $this->initFaqsTable();
        $sql = "SELECT * FROM faqs";
        if ($only_active) {
            $sql .= " WHERE status = 'active'";
        }
        $sql .= " ORDER BY order_index ASC, id ASC";
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll() ?: [];
    }

    public function getFaqById($id) {
        $this->initFaqsTable();
        $stmt = $this->db->prepare("SELECT * FROM faqs WHERE id = :id");
        $stmt->execute(['id' => $id]);
        return $stmt->fetch();
    }

    public function addFaq($data) {
        $this->initFaqsTable();
        $stmt = $this->db->prepare("INSERT INTO faqs (question, answer, status, order_index) VALUES (:question, :answer, :status, :order_index)");
        return $stmt->execute([
            'question' => $data['question'],
            'answer' => $data['answer'],
            'status' => $data['status'] ?? 'active',
            'order_index' => $data['order_index'] ?? 0
        ]);
    }

    public function updateFaq($id, $data) {
        $this->initFaqsTable();
        $stmt = $this->db->prepare("UPDATE faqs SET question = :question, answer = :answer, status = :status, order_index = :order_index WHERE id = :id");
        return $stmt->execute([
            'id' => $id,
            'question' => $data['question'],
            'answer' => $data['answer'],
            'status' => $data['status'] ?? 'active',
            'order_index' => $data['order_index'] ?? 0
        ]);
    }

    public function deleteFaq($id) {
        $this->initFaqsTable();
        $stmt = $this->db->prepare("DELETE FROM faqs WHERE id = :id");
        return $stmt->execute(['id' => $id]);
    }

    private function initJoinCardsTable() {
        $this->db->query("CREATE TABLE IF NOT EXISTS join_cards (
            id INT AUTO_INCREMENT PRIMARY KEY,
            title VARCHAR(255) NOT NULL,
            icon VARCHAR(100) NOT NULL,
            description TEXT NOT NULL,
            button_text VARCHAR(100) NULL,
            button_url VARCHAR(550) NULL,
            order_index INT DEFAULT 0,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

        try {
            $this->db->query("SELECT button_text FROM join_cards LIMIT 1");
        } catch (\PDOException $e) {
            try {
                $this->db->query("ALTER TABLE join_cards ADD COLUMN button_text VARCHAR(100) NULL, ADD COLUMN button_url VARCHAR(550) NULL");
            } catch (\PDOException $e2) {}
        }

        // Seed default cards if empty
        $count = $this->db->query("SELECT COUNT(*) FROM join_cards")->fetchColumn();
        if ($count == 0) {
            $default_cards = [
                [
                    'title' => 'লেখালেখি & আলোচনা',
                    'icon' => 'fas fa-pen-nib',
                    'description' => 'আপনি যদি লেখালেখি কিংবা লাইভে আলোচনা করতে আগ্রহী হন, তাহলে আপনার লেখা এবং আলোচনার ১-২টি স্যাম্পল, আমাদের পাঠাতে হবে কোন বিষয়ে লিখতে বা আলোচনা করতে স্বাচ্ছন্দ্যবোধ করেন (ইসলাম, দর্শন, সমসাময়িক ইস্যু ইত্যাদি) তা উল্লেখ করবেন।',
                    'button_text' => 'যুক্ত হন',
                    'button_url' => '/contact',
                    'order_index' => 1
                ],
                [
                    'title' => 'টেকনিক্যাল সাপোর্ট (Technical Support)',
                    'icon' => 'fas fa-desktop',
                    'description' => 'আপনি যদি টেকনিক্যালভাবে সাহায্য করতে চান, তাহলে আপনি কোন কোন ক্ষেত্রে কাজ করতে পারবেন (যেমন: ওয়েবসাইট ম্যানেজমেন্ট, WordPress, ডিজাইন, SEO, ভিডিও এডিটিং, ইত্যাদি) পূর্বের কাজের অভিজ্ঞতা থাকলে সেটার উদাহরণ দিন।',
                    'button_text' => 'যোগাযোগ করুন',
                    'button_url' => '/contact',
                    'order_index' => 2
                ],
                [
                    'title' => 'মিডিয়া ও কনটেন্ট ক্রিয়েশন',
                    'icon' => 'fas fa-photo-film',
                    'description' => 'ভিডিও এডিটিং, গ্রাফিক্স ডিজাইন, থাম্বনেইল তৈরি ইত্যাদি করতে পারলে আপনার কাজের স্যাম্পল বা পোর্টফোলিও শেয়ার করুন।',
                    'button_text' => 'পোর্টফোলিও পাঠান',
                    'button_url' => '/contact',
                    'order_index' => 3
                ]
            ];
            $stmt = $this->db->prepare("INSERT INTO join_cards (title, icon, description, button_text, button_url, order_index) VALUES (:title, :icon, :description, :button_text, :button_url, :order_index)");
            foreach ($default_cards as $card) {
                $stmt->execute($card);
            }
        }
    }

    public function getJoinCards() {
        $this->initJoinCardsTable();
        $stmt = $this->db->query("SELECT * FROM join_cards ORDER BY order_index ASC, id ASC");
        return $stmt->fetchAll() ?: [];
    }

    public function getJoinCardById($id) {
        $this->initJoinCardsTable();
        $stmt = $this->db->prepare("SELECT * FROM join_cards WHERE id = :id");
        $stmt->execute(['id' => $id]);
        return $stmt->fetch();
    }

    public function addJoinCard($data) {
        $this->initJoinCardsTable();
        $stmt = $this->db->prepare("INSERT INTO join_cards (title, icon, description, button_text, button_url, order_index) VALUES (:title, :icon, :description, :button_text, :button_url, :order_index)");
        return $stmt->execute([
            'title' => $data['title'],
            'icon' => $data['icon'],
            'description' => $data['description'],
            'button_text' => $data['button_text'] ?? null,
            'button_url' => $data['button_url'] ?? null,
            'order_index' => $data['order_index'] ?? 0
        ]);
    }

    public function updateJoinCard($id, $data) {
        $this->initJoinCardsTable();
        $stmt = $this->db->prepare("UPDATE join_cards SET title = :title, icon = :icon, description = :description, button_text = :button_text, button_url = :button_url, order_index = :order_index WHERE id = :id");
        return $stmt->execute([
            'id' => $id,
            'title' => $data['title'],
            'icon' => $data['icon'],
            'description' => $data['description'],
            'button_text' => $data['button_text'] ?? null,
            'button_url' => $data['button_url'] ?? null,
            'order_index' => $data['order_index'] ?? 0
        ]);
    }

    public function deleteJoinCard($id) {
        $this->initJoinCardsTable();
        $stmt = $this->db->prepare("DELETE FROM join_cards WHERE id = :id");
        return $stmt->execute(['id' => $id]);
    }

    private function initDeliveryChargesTable() {
        $this->db->query("CREATE TABLE IF NOT EXISTS delivery_charges (
            id INT AUTO_INCREMENT PRIMARY KEY,
            location VARCHAR(255) NOT NULL,
            team VARCHAR(255) NOT NULL,
            charge DECIMAL(10,2) NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

        // Seed some default data if empty (only once, tracked via settings)
        $seeded = $this->db->query("SELECT COUNT(*) FROM settings WHERE setting_key = 'delivery_charges_seeded'")->fetchColumn();
        if ($seeded == 0) {
            $default_rules = [
                ['location' => 'ঢাকা সিটি (Inside Dhaka)', 'team' => 'RedX Delivery', 'charge' => 60.00],
                ['location' => 'ঢাকা সিটি (Inside Dhaka)', 'team' => 'Pathao Courier', 'charge' => 70.00],
                ['location' => 'ঢাকার বাইরে (Outside Dhaka)', 'team' => 'SA Paribahan', 'charge' => 130.00],
                ['location' => 'ঢাকার বাইরে (Outside Dhaka)', 'team' => 'Steadfast Courier', 'charge' => 120.00],
                ['location' => 'চট্টগ্রাম (Chittagong)', 'team' => 'RedX Delivery', 'charge' => 100.00]
            ];
            foreach ($default_rules as $rule) {
                $stmt = $this->db->prepare("INSERT INTO delivery_charges (location, team, charge) VALUES (:location, :team, :charge)");
                $stmt->execute($rule);
            }
            
            // Mark as seeded
            $this->db->query("INSERT INTO settings (setting_key, setting_value) VALUES ('delivery_charges_seeded', '1')");
        }
    }

    public function getDeliveryCharges() {
        $stmt = $this->db->query("SELECT * FROM delivery_charges ORDER BY location ASC, team ASC");
        return $stmt->fetchAll();
    }

    public function getDeliveryChargeById($id) {
        $stmt = $this->db->prepare("SELECT * FROM delivery_charges WHERE id = :id");
        $stmt->execute(['id' => $id]);
        return $stmt->fetch();
    }

    public function getDeliveryChargeRule($location, $team) {
        $stmt = $this->db->prepare("SELECT * FROM delivery_charges WHERE location = :location AND team = :team LIMIT 1");
        $stmt->execute(['location' => $location, 'team' => $team]);
        return $stmt->fetch();
    }

    public function addDeliveryCharge($location, $team, $charge) {
        $stmt = $this->db->prepare("INSERT INTO delivery_charges (location, team, charge) VALUES (:location, :team, :charge)");
        return $stmt->execute([
            'location' => $location,
            'team' => $team,
            'charge' => $charge
        ]);
    }

    public function updateDeliveryCharge($id, $location, $team, $charge) {
        $stmt = $this->db->prepare("UPDATE delivery_charges SET location = :location, team = :team, charge = :charge WHERE id = :id");
        return $stmt->execute([
            'id' => $id,
            'location' => $location,
            'team' => $team,
            'charge' => $charge
        ]);
    }

    public function deleteDeliveryCharge($id) {
        $stmt = $this->db->prepare("DELETE FROM delivery_charges WHERE id = :id");
        return $stmt->execute(['id' => $id]);
    }

    // User Questions Management (Updated)
    public function getUserQuestions($limit = 100, $status = null) {
        $sql = "SELECT q.*, c.name as category_name, c.slug as category_slug 
                FROM user_questions q
                LEFT JOIN question_categories c ON q.category_id = c.id";
        $params = [];
        if ($status !== null) {
            $sql .= " WHERE q.status = :status";
            $params['status'] = $status;
        }
        $sql .= " ORDER BY q.created_at DESC";
        if ($limit !== null) {
            $sql .= " LIMIT :limit";
        }
        $stmt = $this->db->prepare($sql);
        foreach ($params as $key => $val) {
            $stmt->bindValue(':' . $key, $val);
        }
        if ($limit !== null) {
            $stmt->bindValue(':limit', (int)$limit, \PDO::PARAM_INT);
        }
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function getFilteredUserQuestionsCount($status = 'answered', $category_slug = null, $search = null, $user_id = null, $only_bookmarks = false) {
        $sql = "SELECT COUNT(*) FROM user_questions q LEFT JOIN question_categories c ON q.category_id = c.id";
        $where = [];
        $params = [];

        if ($only_bookmarks && $user_id) {
            $sql .= " INNER JOIN customer_bookmarked_questions b ON q.id = b.question_id AND b.user_id = :b_user_id";
            $params['b_user_id'] = $user_id;
        }

        if ($status !== null) {
            $where[] = "q.status = :status";
            $params['status'] = $status;
        }
        if ($category_slug) {
            $where[] = "c.slug = :category_slug";
            $params['category_slug'] = $category_slug;
        }
        if ($search) {
            $where[] = "(q.question LIKE :search OR q.answer LIKE :search)";
            $params['search'] = '%' . $search . '%';
        }

        if (!empty($where)) {
            $sql .= " WHERE " . implode(" AND ", $where);
        }

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return (int)$stmt->fetchColumn();
    }

    public function getFilteredUserQuestions($limit = 10, $offset = 0, $status = 'answered', $category_slug = null, $search = null, $user_id = null, $only_bookmarks = false) {
        $sql = "SELECT q.*, c.name as category_name, c.slug as category_slug FROM user_questions q LEFT JOIN question_categories c ON q.category_id = c.id";
        $where = [];
        $params = [];

        if ($only_bookmarks && $user_id) {
            $sql .= " INNER JOIN customer_bookmarked_questions b ON q.id = b.question_id AND b.user_id = :b_user_id";
            $params['b_user_id'] = $user_id;
        }

        if ($status !== null) {
            $where[] = "q.status = :status";
            $params['status'] = $status;
        }
        if ($category_slug) {
            $where[] = "c.slug = :category_slug";
            $params['category_slug'] = $category_slug;
        }
        if ($search) {
            $where[] = "(q.question LIKE :search OR q.answer LIKE :search)";
            $params['search'] = '%' . $search . '%';
        }

        if (!empty($where)) {
            $sql .= " WHERE " . implode(" AND ", $where);
        }

        $sql .= " ORDER BY q.created_at DESC LIMIT :limit OFFSET :offset";

        $stmt = $this->db->prepare($sql);
        foreach ($params as $k => $v) {
            $stmt->bindValue(':' . $k, $v);
        }
        $stmt->bindValue(':limit', (int)$limit, \PDO::PARAM_INT);
        $stmt->bindValue(':offset', (int)$offset, \PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function getUserQuestionById($id) {
        $stmt = $this->db->prepare("SELECT q.*, c.name as category_name, c.slug as category_slug 
                                    FROM user_questions q 
                                    LEFT JOIN question_categories c ON q.category_id = c.id 
                                    WHERE q.id = :id");
        $stmt->execute(['id' => $id]);
        return $stmt->fetch();
    }

    public function addUserQuestion($data) {
        try {
            $this->db->query("SELECT user_id FROM user_questions LIMIT 1");
        } catch (\Throwable $e) {
            try { $this->db->exec("ALTER TABLE user_questions ADD COLUMN user_id INT NULL DEFAULT NULL AFTER id"); } catch (\Throwable $ignore) {}
        }
        $payload = [
            'user_id' => !empty($data['user_id']) ? (int)$data['user_id'] : null,
            'name' => $data['name'] ?? '',
            'email' => $data['email'] ?? '',
            'question' => $data['question'] ?? '',
            'category_id' => $data['category_id'] ?? null,
        ];
        $stmt = $this->db->prepare("INSERT INTO user_questions (user_id, name, email, question, category_id, status) VALUES (:user_id, :name, :email, :question, :category_id, 'pending')");
        if ($stmt->execute($payload)) {
            return $this->db->lastInsertId();
        }
        return false;
    }

    public function answerUserQuestion($id, $answer) {
        $stmt = $this->db->prepare("UPDATE user_questions SET answer = :answer, status = 'answered', answered_at = NOW() WHERE id = :id");
        return $stmt->execute(['id' => $id, 'answer' => $answer]);
    }

    public function deleteUserQuestion($id) {
        $stmt = $this->db->prepare("DELETE FROM user_questions WHERE id = :id");
        return $stmt->execute(['id' => $id]);
    }

    public function bulkDeleteUserQuestions($ids) {
        if (empty($ids)) return false;
        $placeholders = implode(',', array_fill(0, count($ids), '?'));
        $stmt = $this->db->prepare("DELETE FROM user_questions WHERE id IN ($placeholders)");
        return $stmt->execute($ids);
    }

    public function bulkApproveUserQuestions($ids) {
        if (empty($ids)) return false;
        $placeholders = implode(',', array_fill(0, count($ids), '?'));
        $stmt = $this->db->prepare("UPDATE user_questions SET answer = '', status = 'answered', answered_at = NOW() WHERE id IN ($placeholders)");
        return $stmt->execute($ids);
    }

    // Question Categories CRUD
    public function getQuestionCategories() {
        $stmt = $this->db->query("SELECT c.*, COUNT(q.id) as question_count 
                                  FROM question_categories c 
                                  LEFT JOIN user_questions q ON c.id = q.category_id 
                                  GROUP BY c.id 
                                  ORDER BY c.name ASC");
        return $stmt->fetchAll();
    }

    public function getQuestionCategoryById($id) {
        $stmt = $this->db->prepare("SELECT * FROM question_categories WHERE id = :id");
        $stmt->execute(['id' => $id]);
        return $stmt->fetch();
    }

    public function addQuestionCategory($name, $slug) {
        $stmt = $this->db->prepare("INSERT INTO question_categories (name, slug) VALUES (:name, :slug)");
        return $stmt->execute(['name' => $name, 'slug' => $slug]);
    }

    public function updateQuestionCategory($id, $name, $slug) {
        $stmt = $this->db->prepare("UPDATE question_categories SET name = :name, slug = :slug WHERE id = :id");
        return $stmt->execute(['id' => $id, 'name' => $name, 'slug' => $slug]);
    }

    public function deleteQuestionCategory($id) {
        $stmt = $this->db->prepare("DELETE FROM question_categories WHERE id = :id");
        return $stmt->execute(['id' => $id]);
    }

    // Guest Answers Management
    public function getQuestionAnswers($question_id, $status = null) {
        $sql = "SELECT * FROM question_answers WHERE question_id = :question_id";
        $params = ['question_id' => $question_id];
        if ($status !== null) {
            $sql .= " AND status = :status";
            $params['status'] = $status;
        }
        $sql .= " ORDER BY created_at ASC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function getAllAnswers($status = null) {
        $sql = "SELECT a.*, q.question FROM question_answers a JOIN user_questions q ON a.question_id = q.id";
        $params = [];
        if ($status !== null) {
            $sql .= " WHERE a.status = :status";
            $params['status'] = $status;
        }
        $sql .= " ORDER BY a.created_at DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function getQuestionAnswerById($id) {
        $stmt = $this->db->prepare("SELECT a.*, q.question FROM question_answers a JOIN user_questions q ON a.question_id = q.id WHERE a.id = :id");
        $stmt->execute(['id' => $id]);
        return $stmt->fetch();
    }

    public function addQuestionAnswer($data) {
        $stmt = $this->db->prepare("INSERT INTO question_answers (question_id, name, email, answer, status) VALUES (:question_id, :name, :email, :answer, 'pending')");
        return $stmt->execute($data);
    }

    public function approveQuestionAnswer($id) {
        $stmt = $this->db->prepare("UPDATE question_answers SET status = 'approved', approved_at = NOW() WHERE id = :id");
        return $stmt->execute(['id' => $id]);
    }

    public function updateQuestionAnswer($id, $answer) {
        $stmt = $this->db->prepare("UPDATE question_answers SET answer = :answer WHERE id = :id");
        return $stmt->execute(['id' => $id, 'answer' => $answer]);
    }

    public function deleteQuestionAnswer($id) {
        $stmt = $this->db->prepare("DELETE FROM question_answers WHERE id = :id");
        return $stmt->execute(['id' => $id]);
    }

    public function addComment($data) {
        $stmt = $this->db->prepare("INSERT INTO comments (post_id, name, email, comment, status) VALUES (:post_id, :name, :email, :comment, 'pending')");
        return $stmt->execute($data);
    }

    // Sidebar Slides methods
    public function getSidebarSlides() {
        $stmt = $this->db->query("SELECT * FROM sidebar_slides ORDER BY order_index ASC");
        $slides = $stmt->fetchAll();
        foreach ($slides as &$slide) {
            if (!empty($slide['image']) && strpos($slide['image'], '/insightzone/') === 0 && URLROOT !== '/insightzone') {
                $slide['image'] = str_replace('/insightzone/', URLROOT . '/', $slide['image']);
            }
        }
        return $slides;
    }

    public function getSidebarSlideById($id) {
        $stmt = $this->db->prepare("SELECT * FROM sidebar_slides WHERE id = :id");
        $stmt->execute(['id' => $id]);
        $slide = $stmt->fetch();
        if ($slide) {
            if (!empty($slide['image']) && strpos($slide['image'], '/insightzone/') === 0 && URLROOT !== '/insightzone') {
                $slide['image'] = str_replace('/insightzone/', URLROOT . '/', $slide['image']);
            }
        }
        return $slide;
    }

    public function addSidebarSlide($data) {
        $stmt = $this->db->prepare("INSERT INTO sidebar_slides (image, link, order_index) VALUES (:image, :link, :order_index)");
        return $stmt->execute([
            'image' => $data['image'] ?? '',
            'link' => $data['link'] ?? '',
            'order_index' => $data['order_index'] ?? 0
        ]);
    }

    public function updateSidebarSlide($id, $data) {
        $stmt = $this->db->prepare("UPDATE sidebar_slides SET image = :image, link = :link, order_index = :order_index WHERE id = :id");
        return $stmt->execute([
            'id' => $id,
            'image' => $data['image'] ?? '',
            'link' => $data['link'] ?? '',
            'order_index' => $data['order_index'] ?? 0
        ]);
    }

    public function deleteSidebarSlide($id) {
        $stmt = $this->db->prepare("DELETE FROM sidebar_slides WHERE id = :id");
        return $stmt->execute(['id' => $id]);
    }

    public function initBookmarksTable() {
        $this->db->query("CREATE TABLE IF NOT EXISTS customer_bookmarked_questions (
            id INT AUTO_INCREMENT PRIMARY KEY,
            user_id INT NOT NULL,
            question_id INT NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            UNIQUE KEY user_question (user_id, question_id)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
    }

    public function toggleBookmark($user_id, $question_id) {
        $this->initBookmarksTable();
        $stmt = $this->db->prepare("SELECT id FROM customer_bookmarked_questions WHERE user_id = :user_id AND question_id = :question_id");
        $stmt->execute(['user_id' => $user_id, 'question_id' => $question_id]);
        $bookmark = $stmt->fetch();

        if ($bookmark) {
            $stmt = $this->db->prepare("DELETE FROM customer_bookmarked_questions WHERE user_id = :user_id AND question_id = :question_id");
            $stmt->execute(['user_id' => $user_id, 'question_id' => $question_id]);
            return 'removed';
        } else {
            $stmt = $this->db->prepare("INSERT INTO customer_bookmarked_questions (user_id, question_id) VALUES (:user_id, :question_id)");
            $stmt->execute(['user_id' => $user_id, 'question_id' => $question_id]);
            return 'added';
        }
    }

    public function getBookmarkedQuestionIds($user_id) {
        $this->initBookmarksTable();
        $stmt = $this->db->prepare("SELECT question_id FROM customer_bookmarked_questions WHERE user_id = :user_id");
        $stmt->execute(['user_id' => $user_id]);
        return $stmt->fetchAll(\PDO::FETCH_COLUMN);
    }

    public function getBookmarkedQuestions($user_id) {
        $this->initBookmarksTable();
        $stmt = $this->db->prepare("SELECT q.*, c.name as category_name, c.slug as category_slug 
                                    FROM user_questions q
                                    LEFT JOIN question_categories c ON q.category_id = c.id
                                    JOIN customer_bookmarked_questions b ON q.id = b.question_id
                                    WHERE b.user_id = :user_id AND q.status = 'answered'
                                    ORDER BY b.created_at DESC");
        $stmt->execute(['user_id' => $user_id]);
        return $stmt->fetchAll();
    }

    public function generateSeoKeywords($title, $content) {
        $text = $title . ' ' . strip_tags($content);
        $text = html_entity_decode($text, ENT_QUOTES, 'UTF-8');
        $text = preg_replace('/[^\p{L}\p{N}\p{M}\s]+/u', ' ', $text);
        $words = explode(' ', mb_strtolower($text, 'UTF-8'));
        
        $stopwords = [
            'এবং', 'ও', 'আর', 'না', 'হবে', 'করতে', 'করে', 'হলে', 'সেই', 'এই', 'যে', 'কে', 'একটি', 'হলো', 'করা', 'ছিল', 'থেকে', 'জন্য', 'পর', 'পারে',
            'the', 'and', 'a', 'of', 'to', 'is', 'in', 'that', 'it', 'on', 'for', 'with', 'as', 'was', 'at', 'by'
        ];
        
        $filteredWords = [];
        foreach ($words as $word) {
            $word = trim($word);
            if (mb_strlen($word, 'UTF-8') >= 3 && !in_array($word, $stopwords) && !is_numeric($word)) {
                $filteredWords[] = $word;
            }
        }
        
        $wordCounts = array_count_values($filteredWords);
        arsort($wordCounts);
        
        $keywords = array_keys(array_slice($wordCounts, 0, 8));
        return implode(', ', $keywords);
    }

    public function bulkGenerateMissingSeo() {
        try {
            $stmt = $this->db->query("SELECT id, title, content, excerpt, seo_title, seo_keywords FROM posts");
            $allPosts = $stmt->fetchAll();
            
            $brokenList = ['ইসল', 'রআন', 'ঘটন', 'একট', 'হওয', 'ইবন', 'সময'];
            $postsToUpdate = [];
            
            foreach ($allPosts as $post) {
                $needUpdate = false;
                $trimmedTitle = trim($post['seo_title'] ?? '');
                if (empty($trimmedTitle)) {
                    $needUpdate = true;
                } else if (!empty($post['seo_keywords'])) {
                    $keywordsArray = array_map('trim', explode(',', $post['seo_keywords']));
                    foreach ($brokenList as $broken) {
                        if (in_array($broken, $keywordsArray, true)) {
                            $needUpdate = true;
                            break;
                        }
                    }
                }
                
                if ($needUpdate) {
                    $postsToUpdate[] = $post;
                }
            }
            
            $updateStmt = $this->db->prepare("UPDATE posts SET seo_title = :seo_title, seo_description = :seo_description, seo_keywords = :seo_keywords WHERE id = :id");
            
            foreach ($postsToUpdate as $post) {
                $rawTitle = trim(strip_tags($post['title']));
                $seoTitle = !empty($rawTitle) ? mb_substr($rawTitle, 0, 60, 'UTF-8') : "Response Article #" . $post['id'];
                
                $descSource = !empty($post['excerpt']) ? $post['excerpt'] : $post['content'];
                $rawDesc = trim(strip_tags($descSource));
                $seoDesc = !empty($rawDesc) ? mb_substr($rawDesc, 0, 155, 'UTF-8') : "Read response article about " . $seoTitle;
                
                $seoKeywords = $this->generateSeoKeywords($post['title'], $post['content']);
                if (empty($seoKeywords)) {
                    $seoKeywords = "article, response, islamic, post";
                }
                
                $updateStmt->execute([
                    'seo_title' => $seoTitle,
                    'seo_description' => $seoDesc,
                    'seo_keywords' => $seoKeywords,
                    'id' => $post['id']
                ]);
            }
            
            \App\Helpers\Cache::clear();
            if (file_exists(APPROOT . '/cache/seo_error.log')) {
                @unlink(APPROOT . '/cache/seo_error.log');
            }
            return count($postsToUpdate);
        } catch (\Exception $e) {
            @file_put_contents(APPROOT . '/cache/seo_error.log', $e->getMessage() . "\n" . $e->getTraceAsString());
            return false;
        }
    }

    public function initModulesTable() {
        $this->db->query("CREATE TABLE IF NOT EXISTS modules (
            id INT AUTO_INCREMENT PRIMARY KEY,
            title VARCHAR(255) NOT NULL,
            slug VARCHAR(255) NULL,
            icon VARCHAR(100) DEFAULT 'fa-solid fa-cube',
            url VARCHAR(255) DEFAULT '#',
            content LONGTEXT NULL,
            order_index INT DEFAULT 0,
            status VARCHAR(50) DEFAULT 'active',
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

        try {
            $this->db->query("SELECT slug FROM modules LIMIT 1");
        } catch (\PDOException $e) {
            try {
                $this->db->query("ALTER TABLE modules ADD COLUMN slug VARCHAR(255) NULL DEFAULT NULL");
            } catch (\PDOException $ex) {}
        }
    }

    public function getModules() {
        $moduleModel = new \App\Models\ModuleModel();
        return $moduleModel->getAllModules();
    }

    public function getModuleById($id) {
        $moduleModel = new \App\Models\ModuleModel();
        return $moduleModel->getModuleById($id);
    }

    public function addModule($data) {
        $moduleModel = new \App\Models\ModuleModel();
        return $moduleModel->addModule($data);
    }

    public function updateModule($id, $data) {
        $moduleModel = new \App\Models\ModuleModel();
        return $moduleModel->updateModule($id, $data);
    }

    public function deleteModule($id) {
        $moduleModel = new \App\Models\ModuleModel();
        return $moduleModel->deleteModule($id);
    }

    public function regenerateSitemapFile() {
        try {
            $urlroot = defined('URLROOT') ? URLROOT : 'https://response.nur-lab.com';
            if (strpos($urlroot, 'localhost') !== false) {
                $urlroot = 'https://response.nur-lab.com';
            }
            
            $posts = $this->db->query("SELECT slug, created_at FROM posts WHERE status = 'published' ORDER BY created_at DESC")->fetchAll();
            $categories = $this->db->query("SELECT slug FROM categories ORDER BY name ASC")->fetchAll();
            $questions = $this->db->query("SELECT id, question, created_at FROM user_questions WHERE status = 'answered' ORDER BY created_at DESC")->fetchAll();

            $staticUrls = [
                '',
                'about',
                'contact',
                'donate',
                'join',
                'ask',
                'qa',
                'quran',
                'hadith',
                'prophets-tree',
                'videos',
                'blog'
            ];

            $xml = '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
            $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";

            foreach ($staticUrls as $u) {
                $loc = $urlroot . ($u !== '' ? '/' . $u : '');
                $xml .= "  <url>\n";
                $xml .= "    <loc>{$loc}</loc>\n";
                $xml .= "    <changefreq>daily</changefreq>\n";
                $xml .= "    <priority>1.00</priority>\n";
                $xml .= "  </url>\n";
            }

            foreach ($posts as $p) {
                $loc = $urlroot . '/' . htmlspecialchars($p['slug']);
                $lastmod = date('Y-m-d', strtotime($p['created_at']));
                $xml .= "  <url>\n";
                $xml .= "    <loc>{$loc}</loc>\n";
                $xml .= "    <lastmod>{$lastmod}</lastmod>\n";
                $xml .= "    <changefreq>weekly</changefreq>\n";
                $xml .= "    <priority>0.80</priority>\n";
                $xml .= "  </url>\n";
            }

            foreach ($categories as $c) {
                $loc = $urlroot . '/' . htmlspecialchars($c['slug']);
                $xml .= "  <url>\n";
                $xml .= "    <loc>{$loc}</loc>\n";
                $xml .= "    <changefreq>weekly</changefreq>\n";
                $xml .= "    <priority>0.70</priority>\n";
                $xml .= "  </url>\n";
            }

            foreach ($questions as $q) {
                $trimmed = mb_strimwidth($q['question'], 0, 100);
                $slug = trim(preg_replace('~[^\p{L}\p{N}\p{M}]+~u', '-', mb_strtolower($trimmed, 'UTF-8')), '-');
                $loc = $urlroot . '/question/' . $q['id'] . '/' . urlencode($slug);
                $lastmod = date('Y-m-d', strtotime($q['created_at']));
                $xml .= "  <url>\n";
                $xml .= "    <loc>{$loc}</loc>\n";
                $xml .= "    <lastmod>{$lastmod}</lastmod>\n";
                $xml .= "    <changefreq>weekly</changefreq>\n";
                $xml .= "    <priority>0.64</priority>\n";
                $xml .= "  </url>\n";
            }

            $xml .= '</urlset>';
            
            $targetPath = defined('ROOTPATH') ? ROOTPATH . 'sitemap.xml' : dirname(dirname(__DIR__)) . '/sitemap.xml';
            @file_put_contents($targetPath, $xml);
            return true;
        } catch (\Throwable $e) {
            return false;
        }
    }

    // ==========================================
    // Seerah Books Management (সীরাত গ্রন্থসমূহ)
    // ==========================================
    public function initSeerahBooksTable() {
        try {
            $this->db->query("
                CREATE TABLE IF NOT EXISTS `seerah_books` (
                    `id` INT AUTO_INCREMENT PRIMARY KEY,
                    `title` VARCHAR(255) NOT NULL,
                    `author` VARCHAR(255) DEFAULT NULL,
                    `description` TEXT DEFAULT NULL,
                    `drive_link` TEXT DEFAULT NULL,
                    `cover_image` VARCHAR(500) DEFAULT NULL,
                    `color` VARCHAR(50) DEFAULT '#10b981',
                    `sort_order` INT DEFAULT 0,
                    `status` ENUM('active', 'inactive') DEFAULT 'active',
                    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
            ");

            // Seed default classical books if empty
            $count = (int)$this->db->query("SELECT COUNT(*) FROM `seerah_books`")->fetchColumn();
            if ($count === 0) {
                $initialBooks = [
                    [
                        'title' => 'আর-রাহীকুল মাখতূম (The Sealed Nectar)',
                        'author' => 'আল্লামা সফিউর রহমান মুবারকপুরী (রহ.)',
                        'description' => 'রাবেতা আল-আলম আল-ইসলামী আয়োজিত সীরাতুন্নবী ﷺ প্রতিযোগিতায় প্রথম স্থান অধিকারী বিশ্বখ্যাত ও সর্বাধিক প্রামাণ্য সীরাত গ্রন্থ।',
                        'drive_link' => '',
                        'color' => '#10b981',
                        'sort_order' => 1
                    ],
                    [
                        'title' => 'সীরাতে ইবনে হিশাম (Sirat Ibn Hisham)',
                        'author' => 'ইমাম আবু মুহাম্মদ আব্দুল মালিক ইবনে হিশাম (রহ.)',
                        'description' => 'ইসলামের ইতিহাসের সর্বপ্রাচীন ও সর্বাধিক প্রামাণ্য সীরাত গ্রন্থ। ইবনে ইসহাকের সীরাতের পূর্ণাঙ্গ পরিমার্জিত সংকলন।',
                        'drive_link' => '',
                        'color' => '#3b82f6',
                        'sort_order' => 2
                    ],
                    [
                        'title' => 'আল-বিদায়া ওয়ান নিহায়া (সীরাতুন্নবী খণ্ড)',
                        'author' => 'ইমাম হাফিজ ইবনে কাসীর (রহ.)',
                        'description' => 'ইতিহাসবিদ ইবনে কাসীর রচিত সুপ্রসিদ্ধ বিশ্বকোষীয় ইতিহাস গ্রন্থের রাসূলুল্লাহ ﷺ-এর জীবনচরিত সম্বলিত ঐতিহাসিক খণ্ড।',
                        'drive_link' => '',
                        'color' => '#f59e0b',
                        'sort_order' => 3
                    ],
                    [
                        'title' => 'শামায়েলে তিরমিযী (Ash-Shama\'il)',
                        'author' => 'ইমাম আবু ঈসা আত-তিরমিজী (রহ.)',
                        'description' => 'রাসূলুল্লাহ ﷺ-এর অনুপম শারীরিক রূপ-লাবণ্য, পবিত্র স্বভাব, পোশাক-পরিচ্ছদ, আহার ও দৈনন্দিন সুন্নাহর প্রামাণ্য হাদীস সংকলন।',
                        'drive_link' => '',
                        'color' => '#8b5cf6',
                        'sort_order' => 4
                    ],
                    [
                        'title' => 'যাদুল মা\'আদ (Zad al-Ma\'ad)',
                        'author' => 'আল্লামা ইবনুল কাইয়্যিম আল-জাওযিয়্যাহ (রহ.)',
                        'description' => 'রাসূলুল্লাহ ﷺ-এর সার্বিক জীবনাদর্শ, ইবাদত, মুআমালাত, বিচার ও যুদ্ধনীতির প্রামাণ্য ফিক্বহী ও আত্মশুদ্ধিমূলক বিশ্লেষণ।',
                        'drive_link' => '',
                        'color' => '#ec4899',
                        'sort_order' => 5
                    ]
                ];

                $stmt = $this->db->prepare("INSERT INTO `seerah_books` (`title`, `author`, `description`, `drive_link`, `color`, `sort_order`, `status`) VALUES (?, ?, ?, ?, ?, ?, 'active')");
                foreach ($initialBooks as $b) {
                    $stmt->execute([$b['title'], $b['author'], $b['description'], $b['drive_link'], $b['color'], $b['sort_order']]);
                }
            }
        } catch (\Throwable $e) {}
    }

    public function getSeerahBooks($activeOnly = false) {
        $this->initSeerahBooksTable();
        try {
            $sql = "SELECT * FROM seerah_books";
            if ($activeOnly) {
                $sql .= " WHERE status = 'active'";
            }
            $sql .= " ORDER BY sort_order ASC, id ASC";
            $stmt = $this->db->query($sql);
            return $stmt->fetchAll();
        } catch (\Throwable $e) {
            return [];
        }
    }

    public function getSeerahBookById($id) {
        $this->initSeerahBooksTable();
        try {
            $stmt = $this->db->prepare("SELECT * FROM seerah_books WHERE id = :id");
            $stmt->execute(['id' => (int)$id]);
            return $stmt->fetch();
        } catch (\Throwable $e) {
            return null;
        }
    }

    public function addSeerahBook($data) {
        $this->initSeerahBooksTable();
        try {
            $stmt = $this->db->prepare("INSERT INTO seerah_books (title, author, description, drive_link, cover_image, color, sort_order, status) VALUES (:title, :author, :description, :drive_link, :cover_image, :color, :sort_order, :status)");
            $res = $stmt->execute([
                'title' => $data['title'],
                'author' => !empty($data['author']) ? $data['author'] : null,
                'description' => !empty($data['description']) ? $data['description'] : null,
                'drive_link' => !empty($data['drive_link']) ? trim($data['drive_link']) : null,
                'cover_image' => !empty($data['cover_image']) ? $data['cover_image'] : null,
                'color' => !empty($data['color']) ? $data['color'] : '#10b981',
                'sort_order' => isset($data['sort_order']) ? (int)$data['sort_order'] : 0,
                'status' => !empty($data['status']) ? $data['status'] : 'active'
            ]);
            if ($res) {
                \App\Helpers\Cache::clear();
            }
            return $res;
        } catch (\Throwable $e) {
            return false;
        }
    }

    public function updateSeerahBook($id, $data) {
        $this->initSeerahBooksTable();
        try {
            $stmt = $this->db->prepare("UPDATE seerah_books SET title = :title, author = :author, description = :description, drive_link = :drive_link, cover_image = :cover_image, color = :color, sort_order = :sort_order, status = :status WHERE id = :id");
            $res = $stmt->execute([
                'id' => (int)$id,
                'title' => $data['title'],
                'author' => !empty($data['author']) ? $data['author'] : null,
                'description' => !empty($data['description']) ? $data['description'] : null,
                'drive_link' => !empty($data['drive_link']) ? trim($data['drive_link']) : null,
                'cover_image' => !empty($data['cover_image']) ? $data['cover_image'] : null,
                'color' => !empty($data['color']) ? $data['color'] : '#10b981',
                'sort_order' => isset($data['sort_order']) ? (int)$data['sort_order'] : 0,
                'status' => !empty($data['status']) ? $data['status'] : 'active'
            ]);
            if ($res) {
                \App\Helpers\Cache::clear();
            }
            return $res;
        } catch (\Throwable $e) {
            return false;
        }
    }

    public function deleteSeerahBook($id) {
        $this->initSeerahBooksTable();
        try {
            $stmt = $this->db->prepare("DELETE FROM seerah_books WHERE id = :id");
            $res = $stmt->execute(['id' => (int)$id]);
            if ($res) {
                \App\Helpers\Cache::clear();
            }
            return $res;
        } catch (\Throwable $e) {
            return false;
        }
    }

    // ==========================================
    // Book Writing Management
    // ==========================================
    public function initBooksTable() {
        try {
            $this->db->query("
                CREATE TABLE IF NOT EXISTS `books` (
                    `id` INT AUTO_INCREMENT PRIMARY KEY,
                    `title` VARCHAR(255) NOT NULL,
                    `author` VARCHAR(255) DEFAULT NULL,
                    `category` VARCHAR(150) DEFAULT NULL,
                    `description` TEXT DEFAULT NULL,
                    `file_path` VARCHAR(500) NOT NULL,
                    `original_name` VARCHAR(255) DEFAULT NULL,
                    `file_type` VARCHAR(20) DEFAULT NULL,
                    `file_size` BIGINT DEFAULT 0,
                    `cover_image` VARCHAR(500) DEFAULT NULL,
                    `status` ENUM('published', 'draft') DEFAULT 'published',
                    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
            ");
        } catch (\Throwable $e) {}
    }

    public function getBooks() {
        $this->initBooksTable();
        try {
            $stmt = $this->db->query("SELECT * FROM books ORDER BY id DESC");
            return $stmt->fetchAll();
        } catch (\Throwable $e) {
            return [];
        }
    }

    public function getBookById($id) {
        $this->initBooksTable();
        try {
            $stmt = $this->db->prepare("SELECT * FROM books WHERE id = :id");
            $stmt->execute(['id' => (int)$id]);
            return $stmt->fetch();
        } catch (\Throwable $e) {
            return null;
        }
    }

    public function addBook($data) {
        $this->initBooksTable();
        try {
            $stmt = $this->db->prepare("INSERT INTO books (title, author, category, description, file_path, original_name, file_type, file_size, cover_image, status) VALUES (:title, :author, :category, :description, :file_path, :original_name, :file_type, :file_size, :cover_image, :status)");
            $res = $stmt->execute([
                'title' => $data['title'],
                'author' => !empty($data['author']) ? $data['author'] : null,
                'category' => !empty($data['category']) ? $data['category'] : null,
                'description' => !empty($data['description']) ? $data['description'] : null,
                'file_path' => $data['file_path'],
                'original_name' => $data['original_name'] ?? null,
                'file_type' => $data['file_type'] ?? null,
                'file_size' => isset($data['file_size']) ? (int)$data['file_size'] : 0,
                'cover_image' => !empty($data['cover_image']) ? $data['cover_image'] : null,
                'status' => in_array($data['status'] ?? '', ['published', 'draft']) ? $data['status'] : 'published',
            ]);
            if ($res) {
                \App\Helpers\Cache::clear();
            }
            return $res;
        } catch (\Throwable $e) {
            return false;
        }
    }

    public function updateBook($id, $data) {
        $this->initBooksTable();
        try {
            $stmt = $this->db->prepare("UPDATE books SET title = :title, author = :author, category = :category, description = :description, file_path = :file_path, original_name = :original_name, file_type = :file_type, file_size = :file_size, cover_image = :cover_image, status = :status WHERE id = :id");
            $res = $stmt->execute([
                'id' => (int)$id,
                'title' => $data['title'],
                'author' => !empty($data['author']) ? $data['author'] : null,
                'category' => !empty($data['category']) ? $data['category'] : null,
                'description' => !empty($data['description']) ? $data['description'] : null,
                'file_path' => $data['file_path'],
                'original_name' => $data['original_name'] ?? null,
                'file_type' => $data['file_type'] ?? null,
                'file_size' => isset($data['file_size']) ? (int)$data['file_size'] : 0,
                'cover_image' => !empty($data['cover_image']) ? $data['cover_image'] : null,
                'status' => in_array($data['status'] ?? '', ['published', 'draft']) ? $data['status'] : 'published',
            ]);
            if ($res) {
                \App\Helpers\Cache::clear();
            }
            return $res;
        } catch (\Throwable $e) {
            return false;
        }
    }

    public function deleteBook($id) {
        $this->initBooksTable();
        try {
            $stmt = $this->db->prepare("DELETE FROM books WHERE id = :id");
            $res = $stmt->execute(['id' => (int)$id]);
            if ($res) {
                \App\Helpers\Cache::clear();
            }
            return $res;
        } catch (\Throwable $e) {
            return false;
        }
    }
}

