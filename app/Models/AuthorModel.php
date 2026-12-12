<?php
namespace App\Models;
use App\Core\Model;

class AuthorModel extends Model {

    public function getAuthorById($id) {
        try {
            $stmt = $this->db->prepare("SELECT id, name AS username, email, is_author, created_at FROM customer_users WHERE id = ? LIMIT 1");
            $stmt->execute([(int)$id]);
            $row = $stmt->fetch(\PDO::FETCH_ASSOC);
            return $row ?: null;
        } catch (\Throwable $e) {
            return null;
        }
    }

    public function getAuthorName($id) {
        try {
            $stmt = $this->db->prepare("SELECT name FROM customer_users WHERE id = ? LIMIT 1");
            $stmt->execute([(int)$id]);
            $row = $stmt->fetch(\PDO::FETCH_ASSOC);
            return $row ? (string)$row['name'] : '';
        } catch (\Throwable $e) {
            return '';
        }
    }

    public function getStats($userId) {
        $stats = ['total' => 0, 'pending' => 0, 'published' => 0, 'rejected' => 0];
        try {
            $stmt = $this->db->prepare("SELECT status, COUNT(*) AS cnt FROM posts WHERE author_user_id = ? GROUP BY status");
            $stmt->execute([(int)$userId]);
            foreach ($stmt->fetchAll(\PDO::FETCH_ASSOC) as $r) {
                $status = (string)($r['status'] ?? '');
                $cnt = (int)($r['cnt'] ?? 0);
                $stats['total'] += $cnt;
                if (array_key_exists($status, $stats) && $status !== 'total') {
                    $stats[$status] = $cnt;
                }
            }
        } catch (\Throwable $e) {}
        return $stats;
    }

    public function getPostsByAuthor($userId, $limit = null) {
        try {
            $sql = "SELECT id, title, status, created_at, updated_at, views, excerpt, featured_image
                    FROM posts WHERE author_user_id = ? ORDER BY updated_at DESC, created_at DESC";
            if ($limit !== null) {
                $sql .= " LIMIT " . (int)$limit;
            }
            $stmt = $this->db->prepare($sql);
            $stmt->execute([(int)$userId]);
            return $stmt->fetchAll(\PDO::FETCH_ASSOC);
        } catch (\Throwable $e) {
            return [];
        }
    }

    public function getPostByIdForAuthor($id, $userId) {
        try {
            $stmt = $this->db->prepare("SELECT * FROM posts WHERE id = ? AND author_user_id = ? LIMIT 1");
            $stmt->execute([(int)$id, (int)$userId]);
            $row = $stmt->fetch(\PDO::FETCH_ASSOC);
            return $row ?: null;
        } catch (\Throwable $e) {
            return null;
        }
    }

    public function createPost(array $data) {
        try {
            $now = date('Y-m-d H:i:s');
            $title     = (string)($data['title'] ?? '');
            $content   = (string)($data['content'] ?? '');
            $excerpt   = (string)($data['excerpt'] ?? '');
            $seoTitle  = trim((string)($data['seo_title'] ?? ''));
            $seoDesc   = trim((string)($data['seo_description'] ?? ''));
            $seoKeys   = trim((string)($data['seo_keywords'] ?? ''));
            $image     = (string)($data['featured_image'] ?? '');
            $authorName = (string)($data['author'] ?? '');
            $authorUserId = (int)($data['author_user_id'] ?? 0);
            $categoryId = !empty($data['category_id']) ? (int)$data['category_id'] : null;

            if ($excerpt === '') {
                $excerpt = mb_substr(strip_tags($content), 0, 180, 'UTF-8');
            }
            if ($seoTitle === '') {
                $seoTitle = mb_substr(strip_tags($title), 0, 60, 'UTF-8');
            }
            if ($seoDesc === '') {
                $descSource = $excerpt !== '' ? $excerpt : $content;
                $seoDesc = mb_substr(strip_tags($descSource), 0, 155, 'UTF-8');
            }

            $slug = $this->uniqueSlug((string)($data['slug'] ?? ''));

            $status = (string)($data['status'] ?? 'pending');
            if (!in_array($status, ['draft', 'pending'], true)) { $status = 'pending'; }

            $stmt = $this->db->prepare("INSERT INTO posts
                (category_id, title, slug, content, excerpt, featured_image, author, post_type, status, views, fake_views, created_at, updated_at, author_user_id, seo_title, seo_description, seo_keywords)
                VALUES (?, ?, ?, ?, ?, ?, ?, 'blog', ?, 0, 0, ?, ?, ?, ?, ?, ?)");
            $ok = $stmt->execute([
                $categoryId,
                $title,
                $slug,
                $content,
                $excerpt,
                $image,
                $authorName,
                $status,
                $now,
                $now,
                $authorUserId > 0 ? $authorUserId : null,
                $seoTitle !== '' ? $seoTitle : null,
                $seoDesc !== '' ? $seoDesc : null,
                $seoKeys !== '' ? $seoKeys : null,
            ]);
            if (!$ok) { return 0; }
            return (int)$this->db->lastInsertId();
        } catch (\Throwable $e) {
            error_log('AuthorModel::createPost error: ' . $e->getMessage());
            return 0;
        }
    }

    public function updatePost($id, $userId, array $data) {
        try {
            $existing = $this->getPostByIdForAuthor($id, $userId);
            if (!$existing) return false;

            $now = date('Y-m-d H:i:s');
            $title    = (string)($data['title'] ?? '');
            $content  = (string)($data['content'] ?? '');
            $excerpt  = (string)($data['excerpt'] ?? '');
            $seoTitle = trim((string)($data['seo_title'] ?? ''));
            $seoDesc  = trim((string)($data['seo_description'] ?? ''));
            $seoKeys  = trim((string)($data['seo_keywords'] ?? ''));
            $image    = (string)($data['featured_image'] ?? '');
            $categoryId = !empty($data['category_id']) ? (int)$data['category_id'] : null;

            if ($excerpt === '') {
                $excerpt = mb_substr(strip_tags($content), 0, 180, 'UTF-8');
            }
            if ($seoTitle === '') {
                $seoTitle = mb_substr(strip_tags($title), 0, 60, 'UTF-8');
            }
            if ($seoDesc === '') {
                $descSource = $excerpt !== '' ? $excerpt : $content;
                $seoDesc = mb_substr(strip_tags($descSource), 0, 155, 'UTF-8');
            }

            $slugSource = (string)($data['slug'] ?? '');
            if ($slugSource === '') $slugSource = $title;
            if ($slugSource === '') $slugSource = (string)($existing['slug'] ?? '');
            $slug = $this->uniqueSlug($slugSource, (int)$id);

            // A published post always goes back to review after any edit.
            $existingStatus = (string)($existing['status'] ?? '');
            if ($existingStatus === 'published') {
                $status = 'pending';
            } else {
                $status = (string)($data['status'] ?? 'pending');
                if (!in_array($status, ['draft', 'pending'], true)) { $status = 'pending'; }
            }

            $stmt = $this->db->prepare("UPDATE posts SET
                    title = ?, slug = ?, category_id = ?, content = ?, excerpt = ?, featured_image = ?,
                    seo_title = ?, seo_description = ?, seo_keywords = ?, status = ?, updated_at = ?
                WHERE id = ? AND author_user_id = ?");
            return (bool)$stmt->execute([
                $title,
                $slug,
                $categoryId,
                $content,
                $excerpt,
                $image,
                $seoTitle !== '' ? $seoTitle : null,
                $seoDesc !== '' ? $seoDesc : null,
                $seoKeys !== '' ? $seoKeys : null,
                $status,
                $now,
                (int)$id,
                (int)$userId,
            ]);
        } catch (\Throwable $e) {
            error_log('AuthorModel::updatePost error: ' . $e->getMessage());
            return false;
        }
    }

    public function deletePost($id, $userId) {
        try {
            $stmt = $this->db->prepare("DELETE FROM posts WHERE id = ? AND author_user_id = ?");
            return (bool)$stmt->execute([(int)$id, (int)$userId]);
        } catch (\Throwable $e) {
            return false;
        }
    }

    public function getCategories() {
        try {
            $stmt = $this->db->query("SELECT id, name FROM categories ORDER BY name ASC");
            return $stmt->fetchAll(\PDO::FETCH_ASSOC);
        } catch (\Throwable $e) {
            return [];
        }
    }

    private function uniqueSlug($slug, $excludeId = null) {
        $slug = trim((string)$slug);
        if ($slug === '') {
            $slug = 'post-' . time();
        }
        $base = $slug;
        $i = 1;
        while (true) {
            if ($excludeId !== null) {
                $stmt = $this->db->prepare("SELECT id FROM posts WHERE slug = ? AND id <> ? LIMIT 1");
                $stmt->execute([$slug, (int)$excludeId]);
            } else {
                $stmt = $this->db->prepare("SELECT id FROM posts WHERE slug = ? LIMIT 1");
                $stmt->execute([$slug]);
            }
            if (!$stmt->fetch(\PDO::FETCH_ASSOC)) {
                return $slug;
            }
            $i++;
            $slug = $base . '-' . $i;
        }
    }
}
