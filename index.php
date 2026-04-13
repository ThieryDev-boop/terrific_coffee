<?php
// ================================================
// index.php — Point d'entrée unique (Routeur)
// Toutes les URLs passent par ce fichier
// ================================================

session_start();

// --- Chargement automatique des classes ---
spl_autoload_register(function ($class) {
    $chemins = [
        __DIR__ . '/app/controllers/' . $class . '.php',
        __DIR__ . '/app/models/'      . $class . '.php',
    ];
    foreach ($chemins as $chemin) {
        if (file_exists($chemin)) {
            require_once $chemin;
            return;
        }
    }
});

// --- Chargement de la configuration BDD ---
require_once __DIR__ . '/config/database.php';

// --- Récupération de la page et de l'action ---
$page   = $_GET['page']   ?? 'dashboard';
$action = $_GET['action'] ?? 'index';

// --- Sécurisation : seulement des caractères autorisés ---
$page   = preg_replace('/[^a-z_]/', '', strtolower($page));
$action = preg_replace('/[^a-z_]/', '', strtolower($action));

// --- Protection : non connecté → login ---
if (!isset($_SESSION['user']) && $page !== 'auth') {
    header('Location: index.php?page=auth&action=login');
    exit;
}

// --- Routage ---
$controlleurs = [
    'auth'          => 'AuthController',
    'dashboard'     => 'DashboardController',
    'ventes'        => 'VenteController',
    'produits'      => 'ProduitController',
    'clients'       => 'ClientController',
    'categories'    => 'CategorieController',
    'rapports'      => 'RapportController',
    'utilisateurs'  => 'UtilisateurController',
    'sauvegardes'   => 'SauvegardeController',
];

$classeCtrl = $controlleurs[$page] ?? 'DashboardController';

if (!class_exists($classeCtrl)) {
    die("Contrôleur introuvable : $classeCtrl");
}

$ctrl = new $classeCtrl();

// --- Appel de la méthode ---
if (method_exists($ctrl, $action)) {
    $ctrl->$action();
} else {
    $ctrl->index();
}
