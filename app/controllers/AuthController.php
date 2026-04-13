<?php
// ================================================
// app/controllers/AuthController.php
// Gestion de la connexion / déconnexion
// ================================================

class AuthController
{
    private Utilisateur $model;

    public function __construct()
    {
        $this->model = new Utilisateur();
    }

    // Afficher le formulaire de connexion
    public function login(): void
    {
        if (isset($_SESSION['user'])) {
            header('Location: index.php?page=dashboard');
            exit;
        }
        require 'app/views/auth/login.php';
    }

    // Traitement du formulaire de connexion (POST)
    public function connexion(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?page=auth&action=login');
            exit;
        }

        $login = trim($_POST['login']      ?? '');
        $mdp   = trim($_POST['mot_de_passe'] ?? '');

        if (empty($login) || empty($mdp)) {
            $_SESSION['erreur'] = "Veuillez remplir tous les champs.";
            header('Location: index.php?page=auth&action=login');
            exit;
        }

        $user = $this->model->findByLogin($login);

        if (!$user || !password_verify($mdp, $user['mot_de_passe'])) {
            $_SESSION['erreur'] = "Login ou mot de passe incorrect.";
            header('Location: index.php?page=auth&action=login');
            exit;
        }

        // Stocker l'utilisateur en session
        $_SESSION['user'] = [
            'id'     => $user['id_user'],
            'nom'    => $user['nom'],
            'prenom' => $user['prenom'],
            'login'  => $user['login'],
            'role'   => $user['role'],
        ];

        $_SESSION['succes'] = "Bienvenue, " . $user['prenom'] . " !";
        header('Location: index.php?page=dashboard');
        exit;
    }

    // Déconnexion
    public function logout(): void
    {
        session_destroy();
        header('Location: index.php?page=auth&action=login');
        exit;
    }
}
