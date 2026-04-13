<?php
// ================================================
// app/models/Produit.php
// Toutes les requêtes SQL liées aux produits
// ================================================

class Produit
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    // Lister tous les produits avec leur catégorie
    public function findAll(): array
    {
        return $this->db->query(
            "SELECT p.*, c.nom_categorie
             FROM produits p
             JOIN categories c ON p.id_categorie = c.id_categorie
             ORDER BY c.nom_categorie, p.nom_produit"
        )->fetchAll();
    }

    // Produits actifs pour la caisse (stock > 0)
    public function findDisponibles(): array
    {
        return $this->db->query(
            "SELECT p.*, c.nom_categorie
             FROM produits p
             JOIN categories c ON p.id_categorie = c.id_categorie
             WHERE p.quantite_stock > 0
             ORDER BY c.nom_categorie, p.nom_produit"
        )->fetchAll();
    }

    public function findById(int $id): array|false
    {
        $stmt = $this->db->prepare(
            "SELECT p.*, c.nom_categorie
             FROM produits p
             JOIN categories c ON p.id_categorie = c.id_categorie
             WHERE p.id_produit = ?"
        );
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function create(array $data): bool
    {
        $stmt = $this->db->prepare(
            "INSERT INTO produits
             (nom_produit, description, prix_unitaire, quantite_stock, seuil_alerte, id_categorie)
             VALUES (?, ?, ?, ?, ?, ?)"
        );
        return $stmt->execute([
            $data['nom_produit'],
            $data['description']    ?? '',
            $data['prix_unitaire'],
            $data['quantite_stock'],
            $data['seuil_alerte'],
            $data['id_categorie'],
        ]);
    }

    public function update(int $id, array $data): bool
    {
        $stmt = $this->db->prepare(
            "UPDATE produits
             SET nom_produit=?, description=?, prix_unitaire=?,
                 quantite_stock=?, seuil_alerte=?, id_categorie=?
             WHERE id_produit=?"
        );
        return $stmt->execute([
            $data['nom_produit'],
            $data['description']    ?? '',
            $data['prix_unitaire'],
            $data['quantite_stock'],
            $data['seuil_alerte'],
            $data['id_categorie'],
            $id,
        ]);
    }

    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare("DELETE FROM produits WHERE id_produit=?");
        return $stmt->execute([$id]);
    }

    // Produits dont le stock est en dessous du seuil d'alerte
    public function findStockFaible(): array
    {
        return $this->db->query(
            "SELECT p.*, c.nom_categorie
             FROM produits p
             JOIN categories c ON p.id_categorie = c.id_categorie
             WHERE p.quantite_stock <= p.seuil_alerte
             ORDER BY p.quantite_stock ASC"
        )->fetchAll();
    }

    // Décrémenter le stock après enregistrement d'une vente
    public function decrementerStock(int $id, int $qte): bool
    {
        $stmt = $this->db->prepare(
            "UPDATE produits
             SET quantite_stock = quantite_stock - ?
             WHERE id_produit = ? AND quantite_stock >= ?"
        );
        return $stmt->execute([$qte, $id, $qte]);
    }

    // Remettre le stock en cas d'annulation
    public function incrementerStock(int $id, int $qte): bool
    {
        $stmt = $this->db->prepare(
            "UPDATE produits SET quantite_stock = quantite_stock + ? WHERE id_produit = ?"
        );
        return $stmt->execute([$qte, $id]);
    }

    // Top produits vendus (pour le dashboard)
    public function findTopVendus(int $limite = 5): array
    {
        $stmt = $this->db->prepare(
            "SELECT p.nom_produit, SUM(lv.quantite) AS total_vendu
             FROM lignes_vente lv
             JOIN produits p ON lv.id_produit = p.id_produit
             JOIN ventes v ON lv.id_vente = v.id_vente
             WHERE v.statut = 'validee'
             GROUP BY p.id_produit
             ORDER BY total_vendu DESC
             LIMIT ?"
        );
        $stmt->execute([$limite]);
        return $stmt->fetchAll();
    }
}
