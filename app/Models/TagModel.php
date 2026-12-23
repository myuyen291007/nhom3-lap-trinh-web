<?php
// Thành viên 2: Model quản lý bảng tags
class TagModel {
    private PDO $pdo;

    public function __construct(PDO $pdo) {
        $this->pdo = $pdo;
    }

    public function getAll(): array {
        $stmt = $this->pdo->query("SELECT * FROM tags ORDER BY id DESC");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function findById(int $id): ?array {
        $stmt = $this->pdo->prepare("SELECT * FROM tags WHERE id = ?");
        $stmt->execute([$id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row ?: null;
    }

    public function slugExists(string $slug, ?int $excludeId = null): bool {
        if ($excludeId !== null) {
            $stmt = $this->pdo->prepare("SELECT id FROM tags WHERE slug = ? AND id != ?");
            $stmt->execute([$slug, $excludeId]);
        } else {
            $stmt = $this->pdo->prepare("SELECT id FROM tags WHERE slug = ?");
            $stmt->execute([$slug]);
        }
        return (bool) $stmt->fetch();
    }

    public function create(string $name, string $slug): bool {
        $stmt = $this->pdo->prepare("INSERT INTO tags (name, slug) VALUES (?, ?)");
        return $stmt->execute([$name, $slug]);
    }

    public function update(int $id, string $name, string $slug): bool {
        $stmt = $this->pdo->prepare("UPDATE tags SET name = ?, slug = ? WHERE id = ?");
        return $stmt->execute([$name, $slug, $id]);
    }

    public function delete(int $id): bool {
        $stmt = $this->pdo->prepare("DELETE FROM tags WHERE id = ?");
        return $stmt->execute([$id]);
    }
}