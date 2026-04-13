<?php
// ================================================
// app/models/Utilisateur.php
// ================================================

class Utilisateur
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    public function findAll(): array
    {
        return $this->db->query(
            "SELECT id_user, nom, prenom, login, role, actif, created_at
             FROM utilisateurs ORDER BY role, nom"
        )->fetchAll();
    }

    public function findById(int $id): array|false
    {
        $stmt = $this->db->prepare(
            "SELECT id_user, nom, prenom, login, role, actif
             FROM utilisateurs WHERE id_user=?"
        );
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function findByLogin(string $login): array|false
    {
        $stmt = $this->db->prepare(
            "SELECT * FROM utilisateurs WHERE login=? AND actif=1"
        );
        $stmt->execute([$login]);
        return $stmt->fetch();
    }

    public function create(array $data): bool
    {
        $stmt = $this->db->prepare(
            "INSERT INTO utilisateurs (nom, prenom, login, mot_de_passe, role)
             VALUES (?, ?, ?, ?, ?)"
        );
        return $stmt->execute([
            $data['nom'],
            $data['prenom'],
            $data['login'],
            password_hash($data['mot_de_passe'], PASSWORD_DEFAULT),
            $data['role'],
        ]);
    }

    public function update(int $id, array $data): bool
    {
        $stmt = $this->db->prepare(
            "UPDATE utilisateurs SET nom=?, prenom=?, login=?, role=? WHERE id_user=?"
        );
        return $stmt->execute([
            $data['nom'],
            $data['prenom'],
            $data['login'],
            $data['role'],
            $id,
        ]);
    }

    public function changerMotDePasse(int $id, string $nouveauMdp): bool
    {
        $stmt = $this->db->prepare(
            "UPDATE utilisateurs SET mot_de_passe=? WHERE id_user=?"
        );
        return $stmt->execute([password_hash($nouveauMdp, PASSWORD_DEFAULT), $id]);
    }

    public function toggleActif(int $id): bool
    {
        $stmt = $this->db->prepare(
            "UPDATE utilisateurs SET actif = IF(actif=1,0,1) WHERE id_user=?"
        );
        return $stmt->execute([$id]);
    }
}
