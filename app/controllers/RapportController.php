<?php
// ================================================
// app/controllers/RapportController.php
// ================================================

class RapportController
{
    private Vente   $venteModel;
    private Produit $produitModel;

    public function __construct()
    {
        $this->venteModel   = new Vente();
        $this->produitModel = new Produit();
        if (($_SESSION['user']['role'] ?? '') !== 'admin') {
            header('Location: index.php?page=dashboard');
            exit;
        }
    }

    public function index(): void
    {
        $mois        = $_GET['mois'] ?? date('Y-m');
        $stats_mois  = $this->venteModel->statsMois();
        $top_produits= $this->produitModel->findTopVendus(10);
        $ca_semaine  = $this->venteModel->caSemaine();
        $titre       = "Rapports & Statistiques";
        require 'app/views/layout/header.php';
        require 'app/views/rapports/index.php';
        require 'app/views/layout/footer.php';
    }
}
