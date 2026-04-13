<?php
// ================================================
// app/models/Categorie.php
// ================================================

class Categorie
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    public function findAll(): array
    {
        return $this->db->query(
            "SELECT * FROM categories ORDER BY nom_categorie"
        )->fetchAll();
    }

    public function findById(int $id): array|false
    {
        $stmt = $this->db->prepare("SELECT * FROM categories WHERE id_categorie = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function create(array $data): bool
    {
        $stmt = $this->db->prepare(
            "INSERT INTO categories (nom_categorie, description) VALUES (?, ?)"
        );
        return $stmt->execute([$data['nom_categorie'], $data['description'] ?? '']);
    }

    public function update(int $id, array $data): bool
    {
        $stmt = $this->db->prepare(
            "UPDATE categories SET nom_categorie=?, description=? WHERE id_categorie=?"
        );
        return $stmt->execute([$data['nom_categorie'], $data['description'] ?? '', $id]);
    }

    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare("DELETE FROM categories WHERE id_categorie=?");
        return $stmt->execute([$id]);
    }
}
