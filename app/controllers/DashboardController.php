<?php

namespace app\controllers;

use flight\Engine;
use app\models\VilleModel;
use app\models\BesoinModel;
use app\models\DonModel;

class DashboardController {
    protected $app;

    public function __construct(Engine $app) {
        $this->app = $app;
    }

    public function index() {
        $villeModel = new VilleModel($this->app);
        $besoinModel = new BesoinModel($this->app);
        $donModel = new DonModel($this->app);
        $db = $this->app->db();

        $villes = $villeModel->getAll();
        $dons = $donModel->getAllAvecRestant();

        $donnees_villes = [];
        foreach ($villes as $ville) {
            $besoins = $besoinModel->getByVilleAvecDistribution($ville['id']);
            $total_besoin = 0;
            $total_distribue = 0;

            foreach ($besoins as $besoin) {
                $total_besoin = $total_besoin + $besoin['quantite'];
                $total_distribue = $total_distribue + $besoin['total_distribue'];
            }

            $pourcentage = 0;
            if ($total_besoin > 0) {
                $pourcentage = round(($total_distribue / $total_besoin) * 100, 1);
            }

            $stmt_achats = $db->prepare("SELECT COALESCE(SUM(a.montant_total), 0) AS total FROM achats a JOIN besoins b ON a.besoin_id = b.id WHERE b.ville_id = ?");
            $stmt_achats->execute([$ville['id']]);
            $row_achats = $stmt_achats->fetch();
            $total_achats_ville = $row_achats['total'];

            $donnees_villes[] = [
                'ville' => $ville,
                'besoins' => $besoins,
                'total_besoin' => $total_besoin,
                'total_distribue' => $total_distribue,
                'pourcentage' => $pourcentage,
                'total_achats' => $total_achats_ville
            ];
        }

        $this->app->render('layout', [
            'page' => 'dashboard',
            'donnees_villes' => $donnees_villes,
            'dons' => $dons
        ]);
    }
}
