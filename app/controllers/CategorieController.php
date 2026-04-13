<?php
// ================================================
// app/controllers/CategorieController.php
// ================================================

class CategorieController
{
    private Categorie $model;

    public function __construct()
    {
        $this->model = new Categorie();
        if (($_SESSION['user']['role'] ?? '') !== 'admin') {
            header('Location: index.php?page=dashboard');
            exit;
        }
    }

    public function index(): void
    {
        $categories = $this->model->findAll();
        $titre      = "Gestion des catégories";
        require 'app/views/layout/header.php';
        require 'app/views/categories/liste.php';
        require 'app/views/layout/footer.php';
    }

    public function store(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?page=categories');
            exit;
        }
        $data = [
            'nom_categorie' => trim($_POST['nom_categorie'] ?? ''),
            'description'   => trim($_POST['description']  ?? ''),
        ];
        if (empty($data['nom_categorie'])) {
            $_SESSION['erreur'] = "Le nom de la catégorie est obligatoire.";
        } else {
            $this->model->create($data);
            $_SESSION['succes'] = "Catégorie ajoutée !";
        }
        header('Location: index.php?page=categories');
        exit;
    }

    public function update(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?page=categories');
            exit;
        }
        $id   = (int)($_POST['id'] ?? 0);
        $data = [
            'nom_categorie' => trim($_POST['nom_categorie'] ?? ''),
            'description'   => trim($_POST['description']  ?? ''),
        ];
        $this->model->update($id, $data);
        $_SESSION['succes'] = "Catégorie modifiée !";
        header('Location: index.php?page=categories');
        exit;
    }

    public function delete(): void
    {
        $id = (int)($_GET['id'] ?? 0);
        try {
            $this->model->delete($id);
            $_SESSION['succes'] = "Catégorie supprimée.";
        } catch (Exception $e) {
            $_SESSION['erreur'] = "Impossible de supprimer : des produits utilisent cette catégorie.";
        }
        header('Location: index.php?page=categories');
        exit;
    }
}
