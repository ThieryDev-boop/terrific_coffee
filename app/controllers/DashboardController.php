<?php
// ================================================
// app/controllers/DashboardController.php
// ================================================

class DashboardController
{
    public function index(): void
    {
        $venteModel   = new Vente();
        $produitModel = new Produit();
        $clientModel  = new Client();

        $stats_jour   = $venteModel->statsJour();
        $stats_mois   = $venteModel->statsMois();
        $ca_semaine   = $venteModel->caSemaine();
        $top_produits = $produitModel->findTopVendus(5);
        $alertes      = $produitModel->findStockFaible();
        $nb_clients   = count($clientModel->findAll());
        $dernieres    = $venteModel->findAll();
        $dernieres    = array_slice($dernieres, 0, 5);

        $titre = "Tableau de bord";
        require 'app/views/layout/header.php';
        require 'app/views/dashboard/index.php';
        require 'app/views/layout/footer.php';
    }
}
