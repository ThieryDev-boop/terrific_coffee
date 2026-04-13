<?php
// ================================================
// app/controllers/VenteController.php
// ================================================

class VenteController
{
    private Vente   $model;
    private Produit $produitModel;
    private Client  $clientModel;

    public function __construct()
    {
        $this->model        = new Vente();
        $this->produitModel = new Produit();
        $this->clientModel  = new Client();
    }

    // ---- Liste / historique des ventes ----
    public function index(): void
    {
        $filtres = [
            'date_debut' => $_GET['date_debut'] ?? '',
            'date_fin'   => $_GET['date_fin']   ?? '',
            'statut'     => $_GET['statut']     ?? '',
            'id_user'    => $_GET['id_user']    ?? '',
            'q'          => $_GET['q']          ?? '',
        ];

        $utilisateurModel = new Utilisateur();
        $caissiers        = $utilisateurModel->findAll();
        $ventes           = $this->model->rechercher($filtres);
        $titre            = "Historique des ventes";

        require 'app/views/layout/header.php';
        require 'app/views/ventes/liste.php';
        require 'app/views/layout/footer.php';
    }

    // ---- Interface caisse (nouvelle vente) ----
    public function nouvelle(): void
    {
        $produits = $this->produitModel->findDisponibles();
        $clients  = $this->clientModel->findAll();
        $titre    = "Nouvelle vente";
        require 'app/views/layout/header.php';
        require 'app/views/ventes/nouvelle.php';
        require 'app/views/layout/footer.php';
    }

    // ---- Enregistrer la vente (POST) ----
    public function enregistrer(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?page=ventes&action=nouvelle');
            exit;
        }

        $panier = json_decode($_POST['panier'] ?? '[]', true);

        if (empty($panier)) {
            $_SESSION['erreur'] = "Le panier est vide.";
            header('Location: index.php?page=ventes&action=nouvelle');
            exit;
        }

        $vente = [
            'id_client' => (int)($_POST['id_client'] ?? 0) ?: null,
            'id_user'   => $_SESSION['user']['id'],
        ];

        $lignes = [];
        foreach ($panier as $item) {
            $produit = $this->produitModel->findById((int)$item['id_produit']);
            if (!$produit) continue;
            $lignes[] = [
                'id_produit'    => (int)$item['id_produit'],
                'quantite'      => (int)$item['quantite'],
                'prix_unitaire' => (float)$produit['prix_unitaire'],
            ];
        }

        $id_vente = $this->model->creer($vente, $lignes);

        if ($id_vente) {
            $_SESSION['succes'] = "Vente #$id_vente enregistrée avec succès !";
            // Rediriger vers la facture directement
            header('Location: index.php?page=ventes&action=facture&id=' . $id_vente);
        } else {
            $_SESSION['erreur'] = "Erreur lors de l'enregistrement.";
            header('Location: index.php?page=ventes&action=nouvelle');
        }
        exit;
    }

    // ---- Détail d'une vente ----
    public function detail(): void
    {
        $id    = (int)($_GET['id'] ?? 0);
        $vente = $this->model->findById($id);

        // Vente introuvable → message d'erreur + retour liste
        if (!$vente) {
            $_SESSION['erreur'] = "Vente #$id introuvable.";
            header('Location: index.php?page=ventes');
            exit;
        }

        $lignes = $this->model->findLignes($id);
        $titre  = "Détail vente #$id";
        require 'app/views/layout/header.php';
        require 'app/views/ventes/detail.php';
        require 'app/views/layout/footer.php';
    }

    // ---- Facture imprimable ----
    public function facture(): void
    {
        $id     = (int)($_GET['id'] ?? 0);
        $vente  = $this->model->findById($id);
        $lignes = $this->model->findLignes($id);

        if (!$vente) {
            header('Location: index.php?page=ventes');
            exit;
        }
        // Vue dédiée sans header/footer (page autonome pour impression)
        require 'app/views/ventes/facture.php';
    }

    // ---- Annuler une vente ----
    public function annuler(): void
    {
        $id = (int)($_GET['id'] ?? 0);
        if ($this->model->annuler($id)) {
            $_SESSION['succes'] = "Vente #$id annulée, stock remis à jour.";
        } else {
            $_SESSION['erreur'] = "Impossible d'annuler cette vente.";
        }
        header('Location: index.php?page=ventes');
        exit;
    }

    // ---- Archiver une vente ----
    public function archiver(): void
    {
        $this->adminSeulement();
        $id = (int)($_GET['id'] ?? 0);
        $this->model->archiver($id);
        $_SESSION['succes'] = "Vente #$id archivée.";
        header('Location: index.php?page=ventes');
        exit;
    }

    // ---- Archiver une période entière (POST) ----
    public function archiverPeriode(): void
    {
        $this->adminSeulement();
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?page=ventes');
            exit;
        }

        $date_debut = $_POST['date_debut'] ?? '';
        $date_fin   = $_POST['date_fin']   ?? '';

        if (!$date_debut || !$date_fin) {
            $_SESSION['erreur'] = "Veuillez choisir une période.";
            header('Location: index.php?page=ventes');
            exit;
        }

        $nb = $this->model->archiverPeriode($date_debut, $date_fin);
        $_SESSION['succes'] = "$nb vente(s) archivée(s) entre $date_debut et $date_fin.";
        header('Location: index.php?page=ventes');
        exit;
    }

    // ---- Archives (vue dédiée) ----
    public function archives(): void
    {
        $this->adminSeulement();

        $filtres = [
            'date_debut' => $_GET['date_debut'] ?? date('Y-m-01'),
            'date_fin'   => $_GET['date_fin']   ?? date('Y-m-d'),
            'statut'     => 'archivee',
        ];

        $ventes = $this->model->rechercher($filtres);
        $stats  = $this->model->statsPeriode($filtres['date_debut'], $filtres['date_fin']);
        $titre  = "Archives des ventes";

        require 'app/views/layout/header.php';
        require 'app/views/ventes/archives.php';
        require 'app/views/layout/footer.php';
    }

    // ---- Helper : admin seulement ----
    private function adminSeulement(): void
    {
        if (($_SESSION['user']['role'] ?? '') !== 'admin') {
            header('Location: index.php?page=dashboard');
            exit;
        }
    }
}
