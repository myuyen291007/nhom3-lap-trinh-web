<?php
class Post
{
    private PDO $pdo;
    private ?string $authorColumnCache = null;
    private ?string $imageColumnCache = null;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function getCategories(): array
    {
        try {
            $stmt = $this->pdo->query('SELECT id, name FROM categories ORDER BY name ASC');
            return $stmt ? $stmt->fetchAll(PDO::FETCH_ASSOC) : [];
        } catch (Throwable $e) {
            return [];
        }
    }

    public function getByUser(int $userId, string $role = 'author'): array
    {
        $isStaff = in_array($role, ['admin', 'moderator', 'editor'], true);
        $authorCol = $this->getAuthorColumn();

        $sql = 'SELECT a.*,
                       GROUP_CONCAT(DISTINCT t.name ORDER BY t.name SEPARATOR ", ") AS rel_tags
                FROM articles a
                LEFT JOIN article_tags at ON at.article_id = a.id
                LEFT JOIN tags t ON t.id = at.tag_id';

        if (!$isStaff) {
            $sql .= " WHERE a.{$authorCol} = ?";
        }
        $sql .= ' GROUP BY a.id ORDER BY a.id DESC';

        try {
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute($isStaff ? [] : [$userId]);
            $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
            return $this->mergeTagsColumn($rows);
        } catch (Throwable $e) {
            $fallbackSql = $isStaff
                ? 'SELECT * FROM articles ORDER BY id DESC'
                : "SELECT * FROM articles WHERE {$authorCol} = ? ORDER BY id DESC";
            $stmt = $this->pdo->prepare($fallbackSql);
            $stmt->execute($isStaff ? [] : [$userId]);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        }
    }

    public function findById(int $id): ?array
    {
        $sql = 'SELECT a.*,
                       GROUP_CONCAT(DISTINCT t.name ORDER BY t.name SEPARATOR ", ") AS rel_tags
                FROM articles a
                LEFT JOIN article_tags at ON at.article_id = a.id
                LEFT JOIN tags t ON t.id = at.tag_id
                WHERE a.id = ?
                GROUP BY a.id
                LIMIT 1';

        try {
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([$id]);
            $row = $stmt->fetch(PDO::FETCH_ASSOC);
            if (!$row) {
                return null;
            }
            return $this->mergeTagsColumn([$row])[0];
        } catch (Throwable $e) {
            $stmt = $this->pdo->prepare('SELECT * FROM articles WHERE id = ? LIMIT 1');
            $stmt->execute([$id]);
            $row = $stmt->fetch(PDO::FETCH_ASSOC);
            return $row ?: null;
        }
    }

    public function create(array $data): int
    {
        $this->pdo->beginTransaction();
        try {
            $authorCol = $this->getAuthorColumn();
            $authorId = (int)($data['author_id'] ?? $data['user_id'] ?? 0);
            $hasTagsColumn = $this->hasArticlesTagsColumn();
            $hasSlugColumn = $this->hasArticlesSlugColumn();
            $imageCol = $this->getImageColumn();
            $status = $this->normalizeAuthorStatus((string)($data['status'] ?? 'draft'));

            $columns = [$authorCol, 'category_id', 'title', 'summary', 'content'];
            $params = [
                $authorId,
                $data['category_id'],
                $data['title'],
                $data['summary'],
                $data['content'],
            ];

            if ($hasSlugColumn) {
                $columns[] = 'slug';
                $params[] = $data['slug'] ?? ($this->slugify((string)$data['title']) . '-' . time());
            }
            if ($hasTagsColumn) {
                $columns[] = 'tags';
                $params[] = $data['tags'] ?? '';
            }
            if ($imageCol !== null) {
                $columns[] = $imageCol;
                $params[] = $data['image'] ?? null;
            }
            $columns[] = 'status';
            $params[] = $status;

            $placeholders = implode(', ', array_fill(0, count($columns), '?'));
            $sql = 'INSERT INTO articles (' . implode(', ', $columns) . ") VALUES ({$placeholders})";
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute($params);

            $articleId = (int)$this->pdo->lastInsertId();
            $this->syncTags($articleId, (string)($data['tags'] ?? ''));

            $this->pdo->commit();
            return $articleId;
        } catch (Throwable $e) {
            $this->pdo->rollBack();
            throw $e;
        }
    }

    public function update(int $id, array $data): bool
    {
        $this->pdo->beginTransaction();
        try {
            $hasTagsColumn = $this->hasArticlesTagsColumn();
            $imageCol = $this->getImageColumn();
            $set = [
                'category_id = ?',
                'title = ?',
                'summary = ?',
                'content = ?',
            ];
            $params = [
                $data['category_id'],
                $data['title'],
                $data['summary'],
                $data['content'],
            ];

            if ($hasTagsColumn) {
                $set[] = 'tags = ?';
                $params[] = $data['tags'] ?? '';
            }
            if (!empty($data['status'])) {
                $set[] = 'status = ?';
                $params[] = $this->normalizeAuthorStatus((string)$data['status']);
            }
            if ($imageCol !== null) {
                $set[] = "{$imageCol} = ?";
                $params[] = $data['image'] ?? null;
            }
            $params[] = $id;

            $sql = 'UPDATE articles SET ' . implode(', ', $set) . ' WHERE id = ?';
            $stmt = $this->pdo->prepare($sql);
            $ok = $stmt->execute($params);

            $this->syncTags($id, (string)($data['tags'] ?? ''));

            $this->pdo->commit();
            return $ok;
        } catch (Throwable $e) {
            $this->pdo->rollBack();
            throw $e;
        }
    }

    public function submitForReview(int $id): bool
    {
        $stmt = $this->pdo->prepare(
            "UPDATE articles SET status = 'pending' WHERE id = ? AND status IN ('draft', 'rejected')"
        );
        return $stmt->execute([$id]);
    }

    public function delete(int $id): bool
    {
        $stmt = $this->pdo->prepare('DELETE FROM articles WHERE id = ?');
        return $stmt->execute([$id]);
    }

    private function normalizeAuthorStatus(string $status): string
    {
        return in_array($status, ['draft', 'pending'], true) ? $status : 'draft';
    }

    private function getAuthorColumn(): string
    {
        if ($this->authorColumnCache !== null) {
            return $this->authorColumnCache;
        }
        try {
            $stmt = $this->pdo->query("SHOW COLUMNS FROM articles LIKE 'author_id'");
            if ($stmt && $stmt->fetch()) {
                return $this->authorColumnCache = 'author_id';
            }
        } catch (Throwable $e) {
            // Dự phòng user_id
        }
        return $this->authorColumnCache = 'user_id';
    }

    private function getImageColumn(): ?string
    {
        if ($this->imageColumnCache !== null) {
            return $this->imageColumnCache === '' ? null : $this->imageColumnCache;
        }

        $candidates = ['image', 'thumbnail', 'featured_image', 'cover_image', 'image_url'];
        try {
            $stmt = $this->pdo->prepare('SHOW COLUMNS FROM articles LIKE ?');
            foreach ($candidates as $col) {
                $stmt->execute([$col]);
                if ($stmt->fetch()) {
                    $this->imageColumnCache = $col;
                    return $col;
                }
            }
        } catch (Throwable $e) {
            // Bỏ qua nếu không đọc được schema
        }

        $this->imageColumnCache = '';
        return null;
    }

    private function mergeTagsColumn(array $rows): array
    {
        foreach ($rows as &$row) {
            if (empty($row['tags']) && !empty($row['rel_tags'])) {
                $row['tags'] = $row['rel_tags'];
            }
            unset($row['rel_tags']);
        }
        return $rows;
    }

    private function hasArticlesTagsColumn(): bool
    {
        try {
            $stmt = $this->pdo->query("SHOW COLUMNS FROM articles LIKE 'tags'");
            return (bool)($stmt && $stmt->fetch());
        } catch (Throwable $e) {
            return false;
        }
    }

    private function hasArticlesSlugColumn(): bool
    {
        try {
            $stmt = $this->pdo->query("SHOW COLUMNS FROM articles LIKE 'slug'");
            return (bool)($stmt && $stmt->fetch());
        } catch (Throwable $e) {
            return false;
        }
    }

    private function syncTags(int $articleId, string $rawTags): void
    {
        try {
            $this->pdo->prepare('DELETE FROM article_tags WHERE article_id = ?')->execute([$articleId]);

            $tags = array_values(array_unique(array_filter(array_map(
                static fn(string $t): string => trim(ltrim($t, '#')),
                explode(',', $rawTags)
            ))));
            if (empty($tags)) {
                return;
            }

            $selectTag = $this->pdo->prepare('SELECT id FROM tags WHERE name = ? LIMIT 1');
            $insertTag = $this->pdo->prepare('INSERT INTO tags (name, slug) VALUES (?, ?)');
            $linkTag = $this->pdo->prepare('INSERT IGNORE INTO article_tags (article_id, tag_id) VALUES (?, ?)');

            foreach ($tags as $name) {
                $selectTag->execute([$name]);
                $tagId = $selectTag->fetchColumn();
                if (!$tagId) {
                    $slug = $this->slugify($name);
                    try {
                        $insertTag->execute([$name, $slug]);
                        $tagId = (int)$this->pdo->lastInsertId();
                    } catch (Throwable $e) {
                        $stmtSlug = $this->pdo->prepare('SELECT id FROM tags WHERE slug = ? LIMIT 1');
                        $stmtSlug->execute([$slug]);
                        $tagId = (int)$stmtSlug->fetchColumn();
                    }
                }
                if ($tagId > 0) {
                    $linkTag->execute([$articleId, (int)$tagId]);
                }
            }
        } catch (Throwable $e) {
            // Bỏ qua nếu schema không có bảng tags / article_tags
        }
    }

    private function slugify(string $text): string
    {
        $text = mb_strtolower(trim($text), 'UTF-8');
        $map = [
            'à|á|ạ|ả|ã|â|ầ|ấ|ậ|ẩ|ẫ|ă|ằ|ắ|ặ|ẳ|ẵ' => 'a',
            'è|é|ẹ|ẻ|ẽ|ê|ề|ế|ệ|ể|ễ' => 'e',
            'ì|í|ị|ỉ|ĩ' => 'i',
            'ò|ó|ọ|ỏ|õ|ô|ồ|ố|ộ|ổ|ỗ|ơ|ờ|ớ|ợ|ở|ỡ' => 'o',
            'ù|ú|ụ|ủ|ũ|ư|ừ|ứ|ự|ử|ữ' => 'u',
            'ỳ|ý|ỵ|ỷ|ỹ' => 'y',
            'đ' => 'd',
        ];
        foreach ($map as $pattern => $replacement) {
            $text = preg_replace('/(' . $pattern . ')/u', $replacement, $text) ?? $text;
        }
        $text = preg_replace('/[^a-z0-9]+/', '-', $text) ?? $text;
        return trim($text, '-') ?: 'tag';
    }
}