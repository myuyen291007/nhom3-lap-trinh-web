<?php
class Post {
    private PDO $pdo;

    public function __construct(PDO $pdo) {
        $this->pdo = $pdo;
    }

    
    public function getByAuthor(int $authorId): array {
        $sql = "SELECT a.*, c.name AS category_name
                FROM articles a
                LEFT JOIN categories c ON a.category_id = c.id
                WHERE a.author_id = ?
                ORDER BY a.created_at DESC";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$authorId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    
    public function findById(int $id): ?array {
        $sql = "SELECT * FROM articles WHERE id = ?";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row ?: null;
    }

    public function getCategories(): array {
        return $this->pdo->query("SELECT id, name FROM categories ORDER BY name ASC")->fetchAll(PDO::FETCH_ASSOC);
    }

    public function create(array $data): bool {
        $sql = "INSERT INTO articles (title, slug, summary, content, thumbnail, category_id, author_id, status)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([
            $data['title'],
            $data['slug'],
            $data['summary'],
            $data['content'],
            $data['thumbnail'],
            $data['category_id'],
            $data['author_id'],
            $data['status']
        ]);
    }


    public function update(int $id, array $data): bool {
        $sql = "UPDATE articles
                SET title = ?, slug = ?, summary = ?, content = ?, thumbnail = ?, category_id = ?, status = ?
                WHERE id = ?";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([
            $data['title'],
            $data['slug'],
            $data['summary'],
            $data['content'],
            $data['thumbnail'],
            $data['category_id'],
            $data['status'],
            $id
        ]);
    }
    
    public function delete(int $id): bool {
        $stmt = $this->pdo->prepare("DELETE FROM articles WHERE id = ?");
        return $stmt->execute([$id]);
    }
}