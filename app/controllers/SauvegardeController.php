<?php
// ================================================
// app/controllers/SauvegardeController.php
// Sauvegarde et restauration de la base de données
// Admin seulement
// ================================================

class SauvegardeController
{
    // Dossier où sont stockées les sauvegardes
    private string $dossier;

    public function __construct()
    {
        $this->dossier = __DIR__ . '/../../sauvegardes/';
        $this->adminSeulement();

        // Créer le dossier si inexistant
        if (!is_dir($this->dossier)) {
            mkdir($this->dossier, 0755, true);
            // Protéger le dossier depuis le navigateur
            file_put_contents($this->dossier . '.htaccess', "Deny from all\n");
        }
    }

    // ---- Page principale ----
    public function index(): void
    {
        $sauvegardes = $this->listerSauvegardes();
        $titre       = "Sauvegardes de la base de données";
        require 'app/views/layout/header.php';
        require 'app/views/sauvegardes/index.php';
        require 'app/views/layout/footer.php';
    }

    // ---- Créer une sauvegarde ----
    public function creer(): void
    {
        $db     = Database::getInstance();
        $tables = $db->query("SHOW TABLES")->fetchAll(PDO::FETCH_COLUMN);

        $sql  = "-- ================================================\n";
        $sql .= "-- Sauvegarde Terrific Coffee\n";
        $sql .= "-- Date : " . date('d/m/Y à H:i:s') . "\n";
        $sql .= "-- Tables : " . count($tables) . "\n";
        $sql .= "-- ================================================\n\n";
        $sql .= "SET FOREIGN_KEY_CHECKS = 0;\n\n";

        foreach ($tables as $table) {
            // Structure de la table
            $create = $db->query("SHOW CREATE TABLE `$table`")->fetch();
            $sql .= "-- -----------------------------------------------\n";
            $sql .= "-- Table : $table\n";
            $sql .= "-- -----------------------------------------------\n";
            $sql .= "DROP TABLE IF EXISTS `$table`;\n";
            $sql .= $create['Create Table'] . ";\n\n";

            // Données de la table
            $lignes = $db->query("SELECT * FROM `$table`")->fetchAll();

            if (!empty($lignes)) {
                $colonnes = array_keys($lignes[0]);
                $cols     = implode('`, `', $colonnes);
                $sql     .= "INSERT INTO `$table` (`$cols`) VALUES\n";

                $valeurs = [];
                foreach ($lignes as $ligne) {
                    $vals = array_map(function ($v) use ($db) {
                        if ($v === null) return 'NULL';
                        return $db->quote($v);
                    }, array_values($ligne));
                    $valeurs[] = '(' . implode(', ', $vals) . ')';
                }
                $sql .= implode(",\n", $valeurs) . ";\n\n";
            }
        }

        $sql .= "SET FOREIGN_KEY_CHECKS = 1;\n";

        // Nom du fichier horodaté
        $nomFichier = 'backup_' . date('Y-m-d_H-i-s') . '.sql';
        $chemin     = $this->dossier . $nomFichier;

        file_put_contents($chemin, $sql);

        $_SESSION['succes'] = "Sauvegarde créée : $nomFichier (" . $this->tailleFormatee($chemin) . ")";
        header('Location: index.php?page=sauvegardes');
        exit;
    }

    // ---- Télécharger une sauvegarde ----
    public function telecharger(): void
    {
        $fichier = basename($_GET['fichier'] ?? '');
        $chemin  = $this->dossier . $fichier;

        // Sécurité : vérifier que le fichier existe et est bien un .sql
        if (!$fichier || !file_exists($chemin) || pathinfo($fichier, PATHINFO_EXTENSION) !== 'sql') {
            $_SESSION['erreur'] = "Fichier introuvable.";
            header('Location: index.php?page=sauvegardes');
            exit;
        }

        // Envoi du fichier en téléchargement
        header('Content-Type: application/octet-stream');
        header('Content-Disposition: attachment; filename="' . $fichier . '"');
        header('Content-Length: ' . filesize($chemin));
        header('Pragma: no-cache');
        readfile($chemin);
        exit;
    }

    // ---- Supprimer une sauvegarde ----
    public function supprimer(): void
    {
        $fichier = basename($_GET['fichier'] ?? '');
        $chemin  = $this->dossier . $fichier;

        if ($fichier && file_exists($chemin)) {
            unlink($chemin);
            $_SESSION['succes'] = "Sauvegarde $fichier supprimée.";
        } else {
            $_SESSION['erreur'] = "Fichier introuvable.";
        }

        header('Location: index.php?page=sauvegardes');
        exit;
    }

    // ---- Restaurer une sauvegarde (upload) ----
    public function restaurer(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?page=sauvegardes');
            exit;
        }

        // Vérification du fichier uploadé
        if (empty($_FILES['fichier_sql']) || $_FILES['fichier_sql']['error'] !== UPLOAD_ERR_OK) {
            $_SESSION['erreur'] = "Erreur lors de l'upload du fichier.";
            header('Location: index.php?page=sauvegardes');
            exit;
        }

        $fichier = $_FILES['fichier_sql'];

        // Vérifier l'extension
        if (pathinfo($fichier['name'], PATHINFO_EXTENSION) !== 'sql') {
            $_SESSION['erreur'] = "Seuls les fichiers .sql sont acceptés.";
            header('Location: index.php?page=sauvegardes');
            exit;
        }

        $contenu = file_get_contents($fichier['tmp_name']);

        if (empty($contenu)) {
            $_SESSION['erreur'] = "Le fichier SQL est vide.";
            header('Location: index.php?page=sauvegardes');
            exit;
        }

        try {
            $db = Database::getInstance();
            $db->exec("SET FOREIGN_KEY_CHECKS = 0");

            // Exécuter les requêtes SQL une par une
            $requetes = array_filter(
                array_map('trim', explode(";\n", $contenu)),
                fn($r) => !empty($r) && !str_starts_with($r, '--')
            );

            foreach ($requetes as $requete) {
                if (!empty(trim($requete))) {
                    $db->exec($requete);
                }
            }

            $db->exec("SET FOREIGN_KEY_CHECKS = 1");

            // Sauvegarder une copie du fichier restauré
            $nomFichier = 'restaure_' . date('Y-m-d_H-i-s') . '_' . basename($fichier['name']);
            file_put_contents($this->dossier . $nomFichier, $contenu);

            $_SESSION['succes'] = "Base de données restaurée avec succès depuis " . htmlspecialchars($fichier['name']);

        } catch (PDOException $e) {
            $_SESSION['erreur'] = "Erreur lors de la restauration : " . $e->getMessage();
        }

        header('Location: index.php?page=sauvegardes');
        exit;
    }

    // ---- Helpers privés ----
    private function listerSauvegardes(): array
    {
        if (!is_dir($this->dossier)) return [];

        $fichiers = glob($this->dossier . '*.sql');
        if (!$fichiers) return [];

        $liste = [];
        foreach ($fichiers as $f) {
            $liste[] = [
                'nom'     => basename($f),
                'taille'  => $this->tailleFormatee($f),
                'date'    => date('d/m/Y H:i:s', filemtime($f)),
                'ts'      => filemtime($f),
            ];
        }

        // Trier par date décroissante
        usort($liste, fn($a, $b) => $b['ts'] - $a['ts']);
        return $liste;
    }

    private function tailleFormatee(string $chemin): string
    {
        $octets = filesize($chemin);
        if ($octets < 1024)       return $octets . ' o';
        if ($octets < 1048576)    return round($octets / 1024, 1) . ' Ko';
        return round($octets / 1048576, 2) . ' Mo';
    }

    private function adminSeulement(): void
    {
        if (($_SESSION['user']['role'] ?? '') !== 'admin') {
            header('Location: index.php?page=dashboard');
            exit;
        }
    }
}
