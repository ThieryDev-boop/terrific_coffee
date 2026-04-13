<?php
// ================================================
// app/models/Vente.php
// ================================================

class Vente
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    public function findAll(string $date = ''): array
    {
        $sql = "SELECT v.*, 
                       CONCAT(c.nom,' ',c.prenom)  AS client_nom,
                       CONCAT(u.prenom,' ',u.nom)  AS caissier_nom,
                       COUNT(lv.id_ligne)           AS nb_articles
                FROM ventes v
                LEFT JOIN clients      c  ON v.id_client = c.id_client
                JOIN      utilisateurs u  ON v.id_user   = u.id_user
                LEFT JOIN lignes_vente lv ON v.id_vente  = lv.id_vente";
        $params = [];
        if ($date) {
            $sql .= " WHERE DATE(v.date_vente) = ?";
            $params[] = $date;
        }
        $sql .= " GROUP BY v.id_vente ORDER BY v.date_vente DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function findById(int $id): array|false
    {
        $stmt = $this->db->prepare(
            "SELECT v.*,
                    CONCAT(c.nom,' ',c.prenom) AS client_nom,
                    CONCAT(u.prenom,' ',u.nom) AS caissier_nom
             FROM ventes v
             LEFT JOIN clients      c ON v.id_client = c.id_client
             JOIN      utilisateurs u ON v.id_user   = u.id_user
             WHERE v.id_vente = ?"
        );
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    // Lignes d'une vente (les produits achetés)
    public function findLignes(int $id_vente): array
    {
        $stmt = $this->db->prepare(
            "SELECT lv.*, p.nom_produit
             FROM lignes_vente lv
             JOIN produits p ON lv.id_produit = p.id_produit
             WHERE lv.id_vente = ?"
        );
        $stmt->execute([$id_vente]);
        return $stmt->fetchAll();
    }

    // Créer une vente + ses lignes + décrémenter le stock (transaction)
    public function creer(array $vente, array $lignes): int|false
    {
        try {
            $this->db->beginTransaction();

            // 1. Insérer l'en-tête de la vente
            $stmt = $this->db->prepare(
                "INSERT INTO ventes (id_client, id_user, statut)
                 VALUES (?, ?, 'validee')"
            );
            $stmt->execute([
                $vente['id_client'] ?: null,
                $vente['id_user'],
            ]);
            $id_vente = (int)$this->db->lastInsertId();

            $montant_total = 0;
            $produitModel  = new Produit();

            // 2. Insérer chaque ligne
            foreach ($lignes as $ligne) {
                $sous_total = $ligne['quantite'] * $ligne['prix_unitaire'];
                $montant_total += $sous_total;

                $stmtL = $this->db->prepare(
                    "INSERT INTO lignes_vente
                     (id_vente, id_produit, quantite, prix_unitaire, sous_total)
                     VALUES (?, ?, ?, ?, ?)"
                );
                $stmtL->execute([
                    $id_vente,
                    $ligne['id_produit'],
                    $ligne['quantite'],
                    $ligne['prix_unitaire'],
                    $sous_total,
                ]);

                // 3. Décrémenter le stock
                $produitModel->decrementerStock(
                    $ligne['id_produit'],
                    $ligne['quantite']
                );
            }

            // 4. Mettre à jour le montant total
            $stmtM = $this->db->prepare(
                "UPDATE ventes SET montant_total=? WHERE id_vente=?"
            );
            $stmtM->execute([$montant_total, $id_vente]);

            $this->db->commit();
            return $id_vente;

        } catch (Exception $e) {
            $this->db->rollBack();
            return false;
        }
    }

    // Annuler une vente et remettre le stock
    public function annuler(int $id): bool
    {
        try {
            $this->db->beginTransaction();

            // Récupérer les lignes pour remettre le stock
            $lignes        = $this->findLignes($id);
            $produitModel  = new Produit();

            foreach ($lignes as $ligne) {
                $produitModel->incrementerStock(
                    $ligne['id_produit'],
                    $ligne['quantite']
                );
            }

            $stmt = $this->db->prepare(
                "UPDATE ventes SET statut='annulee' WHERE id_vente=?"
            );
            $stmt->execute([$id]);

            $this->db->commit();
            return true;

        } catch (Exception $e) {
            $this->db->rollBack();
            return false;
        }
    }

    // Stats pour le dashboard
    public function statsJour(): array
    {
        return $this->db->query(
            "SELECT COUNT(*) AS nb_ventes,
                    COALESCE(SUM(montant_total),0) AS ca_jour
             FROM ventes
             WHERE DATE(date_vente) = CURDATE()
               AND statut = 'validee'"
        )->fetch();
    }

    public function statsMois(): array
    {
        return $this->db->query(
            "SELECT COUNT(*) AS nb_ventes,
                    COALESCE(SUM(montant_total),0) AS ca_mois
             FROM ventes
             WHERE MONTH(date_vente) = MONTH(CURDATE())
               AND YEAR(date_vente)  = YEAR(CURDATE())
               AND statut = 'validee'"
        )->fetch();
    }

    // CA des 7 derniers jours
    public function caSemaine(): array
    {
        return $this->db->query(
            "SELECT DATE(date_vente) AS jour,
                    COALESCE(SUM(montant_total),0) AS ca
             FROM ventes
             WHERE date_vente >= DATE_SUB(CURDATE(), INTERVAL 6 DAY)
               AND statut = 'validee'
             GROUP BY DATE(date_vente)
             ORDER BY jour ASC"
        )->fetchAll();
    }

    // -----------------------------------------------
    // ARCHIVAGE
    // -----------------------------------------------

    // Recherche avancée avec filtres (pour l'historique/archive)
    public function rechercher(array $filtres = []): array
    {
        $sql    = "SELECT v.*,
                          CONCAT(c.nom,' ',c.prenom)  AS client_nom,
                          CONCAT(u.prenom,' ',u.nom)  AS caissier_nom,
                          COUNT(lv.id_ligne)           AS nb_articles
                   FROM ventes v
                   LEFT JOIN clients      c  ON v.id_client = c.id_client
                   JOIN      utilisateurs u  ON v.id_user   = u.id_user
                   LEFT JOIN lignes_vente lv ON v.id_vente  = lv.id_vente
                   WHERE 1=1";
        $params = [];

        // Filtre par date début
        if (!empty($filtres['date_debut'])) {
            $sql .= " AND DATE(v.date_vente) >= ?";
            $params[] = $filtres['date_debut'];
        }
        // Filtre par date fin
        if (!empty($filtres['date_fin'])) {
            $sql .= " AND DATE(v.date_vente) <= ?";
            $params[] = $filtres['date_fin'];
        }
        // Filtre par statut
        if (!empty($filtres['statut'])) {
            $sql .= " AND v.statut = ?";
            $params[] = $filtres['statut'];
        }
        // Filtre par caissier
        if (!empty($filtres['id_user'])) {
            $sql .= " AND v.id_user = ?";
            $params[] = $filtres['id_user'];
        }
        // Filtre par mot-clé (nom client ou numéro vente)
        if (!empty($filtres['q'])) {
            $sql .= " AND (CONCAT(c.nom,' ',c.prenom) LIKE ?
                           OR v.id_vente LIKE ?)";
            $params[] = '%' . $filtres['q'] . '%';
            $params[] = '%' . $filtres['q'] . '%';
        }

        $sql .= " GROUP BY v.id_vente ORDER BY v.date_vente DESC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    // Archiver une vente (nouveau statut 'archivee')
    public function archiver(int $id): bool
    {
        $stmt = $this->db->prepare(
            "UPDATE ventes SET statut='archivee' WHERE id_vente=?"
        );
        return $stmt->execute([$id]);
    }

    // Archiver toutes les ventes d'une période
    public function archiverPeriode(string $date_debut, string $date_fin): int
    {
        $stmt = $this->db->prepare(
            "UPDATE ventes
             SET statut = 'archivee'
             WHERE DATE(date_vente) BETWEEN ? AND ?
               AND statut = 'validee'"
        );
        $stmt->execute([$date_debut, $date_fin]);
        return $stmt->rowCount(); // nombre de ventes archivées
    }

    // Stats d'une période (pour le rapport d'archive)
    public function statsPeriode(string $date_debut, string $date_fin): array
    {
        $stmt = $this->db->prepare(
            "SELECT COUNT(*)                         AS nb_ventes,
                    COALESCE(SUM(montant_total), 0)  AS ca_total,
                    COALESCE(AVG(montant_total), 0)  AS panier_moyen,
                    MIN(montant_total)               AS vente_min,
                    MAX(montant_total)               AS vente_max
             FROM ventes
             WHERE DATE(date_vente) BETWEEN ? AND ?
               AND statut IN ('validee','archivee')"
        );
        $stmt->execute([$date_debut, $date_fin]);
        return $stmt->fetch();
    }
}
