<?php
// ================================================
// app/controllers/UtilisateurController.php
// Gestion des utilisateurs — Admin seulement
// ================================================

class UtilisateurController
{
    private Utilisateur $model;

    public function __construct()
    {
        $this->model = new Utilisateur();
        $this->adminSeulement();
    }

    // ---- Liste des utilisateurs ----
    public function index(): void
    {
        $utilisateurs = $this->model->findAll();
        $titre        = "Gestion des utilisateurs";
        require 'app/views/layout/header.php';
        require 'app/views/utilisateurs/liste.php';
        require 'app/views/layout/footer.php';
    }

    // ---- Formulaire création ----
    public function create(): void
    {
        $utilisateur = [];
        $titre       = "Nouvel utilisateur";
        require 'app/views/layout/header.php';
        require 'app/views/utilisateurs/form.php';
        require 'app/views/layout/footer.php';
    }

    // ---- Enregistrer création (POST) ----
    public function store(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?page=utilisateurs');
            exit;
        }

        $data = $this->extraireData();

        // Validations
        if (empty($data['nom']) || empty($data['prenom']) || empty($data['login'])) {
            $_SESSION['erreur'] = "Nom, prénom et login sont obligatoires.";
            header('Location: index.php?page=utilisateurs&action=create');
            exit;
        }

        if (empty($data['mot_de_passe'])) {
            $_SESSION['erreur'] = "Le mot de passe est obligatoire pour un nouvel utilisateur.";
            header('Location: index.php?page=utilisateurs&action=create');
            exit;
        }

        if (strlen($data['mot_de_passe']) < 6) {
            $_SESSION['erreur'] = "Le mot de passe doit contenir au moins 6 caractères.";
            header('Location: index.php?page=utilisateurs&action=create');
            exit;
        }

        // Vérifier login unique
        if ($this->model->findByLogin($data['login'])) {
            $_SESSION['erreur'] = "Ce login est déjà utilisé.";
            header('Location: index.php?page=utilisateurs&action=create');
            exit;
        }

        $this->model->create($data);
        $_SESSION['succes'] = "Utilisateur {$data['prenom']} {$data['nom']} créé avec succès !";
        header('Location: index.php?page=utilisateurs');
        exit;
    }

    // ---- Formulaire modification ----
    public function edit(): void
    {
        $id          = (int)($_GET['id'] ?? 0);
        $utilisateur = $this->model->findById($id);

        if (!$utilisateur) {
            $_SESSION['erreur'] = "Utilisateur introuvable.";
            header('Location: index.php?page=utilisateurs');
            exit;
        }

        $titre = "Modifier l'utilisateur";
        require 'app/views/layout/header.php';
        require 'app/views/utilisateurs/form.php';
        require 'app/views/layout/footer.php';
    }

    // ---- Enregistrer modification (POST) ----
    public function update(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?page=utilisateurs');
            exit;
        }

        $id   = (int)($_POST['id'] ?? 0);
        $data = $this->extraireData();

        // Empêcher de modifier son propre rôle
        if ($id === (int)$_SESSION['user']['id'] && $data['role'] !== $_SESSION['user']['role']) {
            $_SESSION['erreur'] = "Vous ne pouvez pas modifier votre propre rôle.";
            header('Location: index.php?page=utilisateurs&action=edit&id=' . $id);
            exit;
        }

        $this->model->update($id, $data);

        // Changer le mot de passe si renseigné
        if (!empty($data['mot_de_passe'])) {
            if (strlen($data['mot_de_passe']) < 6) {
                $_SESSION['erreur'] = "Le mot de passe doit contenir au moins 6 caractères.";
                header('Location: index.php?page=utilisateurs&action=edit&id=' . $id);
                exit;
            }
            $this->model->changerMotDePasse($id, $data['mot_de_passe']);
        }

        $_SESSION['succes'] = "Utilisateur modifié avec succès !";
        header('Location: index.php?page=utilisateurs');
        exit;
    }

    // ---- Activer / Désactiver un utilisateur ----
    public function toggleActif(): void
    {
        $id = (int)($_GET['id'] ?? 0);

        // Empêcher de se désactiver soi-même
        if ($id === (int)$_SESSION['user']['id']) {
            $_SESSION['erreur'] = "Vous ne pouvez pas désactiver votre propre compte.";
            header('Location: index.php?page=utilisateurs');
            exit;
        }

        $user = $this->model->findById($id);
        $this->model->toggleActif($id);

        $etat = $user['actif'] ? 'désactivé' : 'activé';
        $_SESSION['succes'] = "Compte de {$user['prenom']} {$user['nom']} $etat.";
        header('Location: index.php?page=utilisateurs');
        exit;
    }

    // ---- Supprimer un utilisateur ----
    public function delete(): void
    {
        $id = (int)($_GET['id'] ?? 0);

        // Empêcher de se supprimer soi-même
        if ($id === (int)$_SESSION['user']['id']) {
            $_SESSION['erreur'] = "Vous ne pouvez pas supprimer votre propre compte.";
            header('Location: index.php?page=utilisateurs');
            exit;
        }

        $user = $this->model->findById($id);

        try {
            $stmt = Database::getInstance()->prepare(
                "DELETE FROM utilisateurs WHERE id_user = ?"
            );
            $stmt->execute([$id]);
            $_SESSION['succes'] = "Utilisateur {$user['prenom']} {$user['nom']} supprimé.";
        } catch (Exception $e) {
            $_SESSION['erreur'] = "Impossible de supprimer : cet utilisateur a des ventes enregistrées.";
        }

        header('Location: index.php?page=utilisateurs');
        exit;
    }

    // ---- Mon profil (accessible à tous) ----
    public function profil(): void
    {
        // Accessible même aux caissiers — pas de restriction admin
        $id          = (int)$_SESSION['user']['id'];
        $utilisateur = $this->model->findById($id);
        $titre       = "Mon profil";
        require 'app/views/layout/header.php';
        require 'app/views/utilisateurs/profil.php';
        require 'app/views/layout/footer.php';
    }

    // ---- Changer son propre mot de passe (POST) ----
    public function changerMdp(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?page=utilisateurs&action=profil');
            exit;
        }

        $id          = (int)$_SESSION['user']['id'];
        $ancien      = $_POST['ancien_mdp']    ?? '';
        $nouveau     = $_POST['nouveau_mdp']   ?? '';
        $confirmation= $_POST['confirmation']  ?? '';

        // Vérifier l'ancien mot de passe
        $user = Database::getInstance()->prepare(
            "SELECT mot_de_passe FROM utilisateurs WHERE id_user = ?"
        );
        $user->execute([$id]);
        $row = $user->fetch();

        if (!password_verify($ancien, $row['mot_de_passe'])) {
            $_SESSION['erreur'] = "Ancien mot de passe incorrect.";
            header('Location: index.php?page=utilisateurs&action=profil');
            exit;
        }

        if (strlen($nouveau) < 6) {
            $_SESSION['erreur'] = "Le nouveau mot de passe doit contenir au moins 6 caractères.";
            header('Location: index.php?page=utilisateurs&action=profil');
            exit;
        }

        if ($nouveau !== $confirmation) {
            $_SESSION['erreur'] = "Les deux mots de passe ne correspondent pas.";
            header('Location: index.php?page=utilisateurs&action=profil');
            exit;
        }

        $this->model->changerMotDePasse($id, $nouveau);
        $_SESSION['succes'] = "Mot de passe modifié avec succès !";
        header('Location: index.php?page=utilisateurs&action=profil');
        exit;
    }

    // ---- Helpers privés ----
    private function extraireData(): array
    {
        return [
            'nom'         => trim($_POST['nom']         ?? ''),
            'prenom'      => trim($_POST['prenom']      ?? ''),
            'login'       => trim($_POST['login']       ?? ''),
            'mot_de_passe'=> trim($_POST['mot_de_passe']?? ''),
            'role'        => $_POST['role'] ?? 'caissier',
        ];
    }

    private function adminSeulement(): void
    {
        // Exception : profil et changerMdp accessibles à tous
        $action = $_GET['action'] ?? $_POST['action'] ?? 'index';
        if (in_array($action, ['profil', 'changerMdp'])) return;

        if (($_SESSION['user']['role'] ?? '') !== 'admin') {
            header('Location: index.php?page=dashboard');
            exit;
        }
    }
}
