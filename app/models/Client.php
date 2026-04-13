<?php
// ================================================
// app/models/Client.php
// ================================================

class Client
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    public function findAll(): array
    {
        return $this->db->query(
            "SELECT c.*,
                    COUNT(v.id_vente)       AS nb_achats,
                    COALESCE(SUM(v.montant_total),0) AS total_depense
             FROM clients c
             LEFT JOIN ventes v ON c.id_client = v.id_client AND v.statut='validee'
             GROUP BY c.id_client
             ORDER BY c.nom, c.prenom"
        )->fetchAll();
    }

    public function findById(int $id): array|false
    {
        $stmt = $this->db->prepare("SELECT * FROM clients WHERE id_client=?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function create(array $data): bool
    {
        $stmt = $this->db->prepare(
            "INSERT INTO clients (nom, prenom, telephone, email, adresse)
             VALUES (?, ?, ?, ?, ?)"
        );
        return $stmt->execute([
            $data['nom'],
            $data['prenom'],
            $data['telephone'] ?? null,
            $data['email']     ?? null,
            $data['adresse']   ?? null,
        ]);
    }

    public function update(int $id, array $data): bool
    {
        $stmt = $this->db->prepare(
            "UPDATE clients SET nom=?, prenom=?, telephone=?, email=?, adresse=?
             WHERE id_client=?"
        );
        return $stmt->execute([
            $data['nom'],
            $data['prenom'],
            $data['telephone'] ?? null,
            $data['email']     ?? null,
            $data['adresse']   ?? null,
            $id,
        ]);
    }

    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare("DELETE FROM clients WHERE id_client=?");
        return $stmt->execute([$id]);
    }

    // Historique des achats d'un client
    public function findAchats(int $id): array
    {
        $stmt = $this->db->prepare(
            "SELECT v.id_vente, v.date_vente, v.montant_total, v.statut,
                    u.prenom AS caissier_prenom, u.nom AS caissier_nom
             FROM ventes v
             JOIN utilisateurs u ON v.id_user = u.id_user
             WHERE v.id_client = ?
             ORDER BY v.date_vente DESC"
        );
        $stmt->execute([$id]);
        return $stmt->fetchAll();
    }
}
