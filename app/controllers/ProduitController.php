<?php
// ================================================
// app/controllers/ProduitController.php
// ================================================

class ProduitController
{
    private Produit   $model;
    private Categorie $catModel;

    public function __construct()
    {
        $this->model    = new Produit();
        $this->catModel = new Categorie();
        $this->adminSeulement();
    }

    public function index(): void
    {
        $produits   = $this->model->findAll();
        $alertes    = $this->model->findStockFaible();
        $categories = $this->catModel->findAll();
        $titre      = "Gestion des produits";
        require 'app/views/layout/header.php';
        require 'app/views/produits/liste.php';
        require 'app/views/layout/footer.php';
    }

    public function create(): void
    {
        $categories = $this->catModel->findAll();
        $produit    = [];
        $titre      = "Ajouter un produit";
        require 'app/views/layout/header.php';
        require 'app/views/produits/form.php';
        require 'app/views/layout/footer.php';
    }

    public function store(): void
    {
        $this->verifierPost();
        $data = $this->extraireData();

        if (empty($data['nom_produit']) || $data['prix_unitaire'] <= 0) {
            $_SESSION['erreur'] = "Nom et prix sont obligatoires.";
            header('Location: index.php?page=produits&action=create');
            exit;
        }

        $this->model->create($data);
        $_SESSION['succes'] = "Produit ajouté avec succès !";
        header('Location: index.php?page=produits');
        exit;
    }

    public function edit(): void
    {
        $id         = (int)($_GET['id'] ?? 0);
        $produit    = $this->model->findById($id);
        $categories = $this->catModel->findAll();
        $titre      = "Modifier le produit";
        require 'app/views/layout/header.php';
        require 'app/views/produits/form.php';
        require 'app/views/layout/footer.php';
    }

    public function update(): void
    {
        $this->verifierPost();
        $id   = (int)($_POST['id'] ?? 0);
        $data = $this->extraireData();
        $this->model->update($id, $data);
        $_SESSION['succes'] = "Produit modifié avec succès !";
        header('Location: index.php?page=produits');
        exit;
    }

    public function delete(): void
    {
        $id = (int)($_GET['id'] ?? 0);
        $this->model->delete($id);
        $_SESSION['succes'] = "Produit supprimé.";
        header('Location: index.php?page=produits');
        exit;
    }

    // ---- Helpers privés ----
    private function extraireData(): array
    {
        return [
            'nom_produit'    => trim($_POST['nom_produit']    ?? ''),
            'description'    => trim($_POST['description']    ?? ''),
            'prix_unitaire'  => (float)($_POST['prix_unitaire']  ?? 0),
            'quantite_stock' => (int)  ($_POST['quantite_stock'] ?? 0),
            'seuil_alerte'   => (int)  ($_POST['seuil_alerte']   ?? 5),
            'id_categorie'   => (int)  ($_POST['id_categorie']   ?? 0),
        ];
    }

    private function verifierPost(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?page=produits');
            exit;
        }
    }

    private function adminSeulement(): void
    {
        if (($_SESSION['user']['role'] ?? '') !== 'admin') {
            header('Location: index.php?page=dashboard');
            exit;
        }
    }
}
