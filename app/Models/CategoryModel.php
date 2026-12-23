<?php
class CategoryModel {
    private PDO $pdo;

    public function __construct(PDO $pdo) {
        $this->pdo = $pdo;
    }

    public function getAll(): array {
        $stmt = $this->pdo->query("SELECT * FROM categories ORDER BY id DESC");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function findById(int $id): ?array {
        $stmt = $this->pdo->prepare("SELECT * FROM categories WHERE id = ?");
        $stmt->execute([$id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row ?: null;
    }

    public function slugExists(string $slug, ?int $excludeId = null): bool {
        if ($excludeId !== null) {
            $stmt = $this->pdo->prepare("SELECT id FROM categories WHERE slug = ? AND id != ?");
            $stmt->execute([$slug, $excludeId]);
        } else {
            $stmt = $this->pdo->prepare("SELECT id FROM categories WHERE slug = ?");
            $stmt->execute([$slug]);
        }
        return (bool) $stmt->fetch();
    }

    public function create(string $name, string $slug, string $description = ''): bool {
        $stmt = $this->pdo->prepare(
            "INSERT INTO categories (name, slug, description) VALUES (?, ?, ?)"
        );
        return $stmt->execute([$name, $slug, $description]);
    }

    public function update(int $id, string $name, string $slug, string $description = ''): bool {
        $stmt = $this->pdo->prepare(
            "UPDATE categories SET name = ?, slug = ?, description = ? WHERE id = ?"
        );
        return $stmt->execute([$name, $slug, $description, $id]);
    }

    public function delete(int $id): bool {
        $stmt = $this->pdo->prepare("DELETE FROM categories WHERE id = ?");
        return $stmt->execute([$id]);
    }
}