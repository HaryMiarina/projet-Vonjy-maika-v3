<?php

namespace app\controllers;

use flight\Engine;
use app\models\VilleModel;
use app\models\BesoinModel;

class WelcomeController {
    protected $app;

    public function __construct(Engine $app) {
        $this->app = $app;
    }

    public function index() {
        $villeModel = new VilleModel($this->app);
        $besoinModel = new BesoinModel($this->app);

        $villes = $villeModel->getAll();
        $besoins = $besoinModel->getAllAvecDistribution();

        $total_villes = count($villes);
        $total_besoins = count($besoins);

        $this->app->render('layout', [
            'page' => 'accueil',
            'villes' => $villes,
            'total_villes' => $total_villes,
            'total_besoins' => $total_besoins
        ]);
    }
}
