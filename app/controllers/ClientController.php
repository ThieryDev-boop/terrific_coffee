<?php
// ================================================
// app/controllers/ClientController.php
// ================================================

class ClientController
{
    private Client $model;

    public function __construct()
    {
        $this->model = new Client();
    }

    public function index(): void
    {
        $clients = $this->model->findAll();
        $titre   = "Gestion des clients";
        require 'app/views/layout/header.php';
        require 'app/views/clients/liste.php';
        require 'app/views/layout/footer.php';
    }

    public function fiche(): void
    {
        $id     = (int)($_GET['id'] ?? 0);
        $client = $this->model->findById($id);
        $achats = $this->model->findAchats($id);
        $titre  = "Fiche client";
        require 'app/views/layout/header.php';
        require 'app/views/clients/fiche.php';
        require 'app/views/layout/footer.php';
    }

    public function create(): void
    {
        $client = [];
        $titre  = "Nouveau client";
        require 'app/views/layout/header.php';
        require 'app/views/clients/form.php';
        require 'app/views/layout/footer.php';
    }

    public function store(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?page=clients');
            exit;
        }
        $data = [
            'nom'       => trim($_POST['nom']       ?? ''),
            'prenom'    => trim($_POST['prenom']    ?? ''),
            'telephone' => trim($_POST['telephone'] ?? ''),
            'email'     => trim($_POST['email']     ?? '') ?: null,
            'adresse'   => trim($_POST['adresse']   ?? ''),
        ];
        if (empty($data['nom']) || empty($data['prenom'])) {
            $_SESSION['erreur'] = "Nom et prénom sont obligatoires.";
            header('Location: index.php?page=clients&action=create');
            exit;
        }
        $this->model->create($data);
        $_SESSION['succes'] = "Client ajouté avec succès !";
        header('Location: index.php?page=clients');
        exit;
    }

    public function edit(): void
    {
        $id     = (int)($_GET['id'] ?? 0);
        $client = $this->model->findById($id);
        $titre  = "Modifier le client";
        require 'app/views/layout/header.php';
        require 'app/views/clients/form.php';
        require 'app/views/layout/footer.php';
    }

    public function update(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?page=clients');
            exit;
        }
        $id   = (int)($_POST['id'] ?? 0);
        $data = [
            'nom'       => trim($_POST['nom']       ?? ''),
            'prenom'    => trim($_POST['prenom']    ?? ''),
            'telephone' => trim($_POST['telephone'] ?? ''),
            'email'     => trim($_POST['email']     ?? '') ?: null,
            'adresse'   => trim($_POST['adresse']   ?? ''),
        ];
        $this->model->update($id, $data);
        $_SESSION['succes'] = "Client modifié avec succès !";
        header('Location: index.php?page=clients');
        exit;
    }

    public function delete(): void
    {
        $id = (int)($_GET['id'] ?? 0);
        $this->model->delete($id);
        $_SESSION['succes'] = "Client supprimé.";
        header('Location: index.php?page=clients');
        exit;
    }
}
