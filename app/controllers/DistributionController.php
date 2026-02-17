<?php

namespace app\controllers;

use flight\Engine;
use app\models\DistributionModel;
use app\models\BesoinModel;
use app\models\DonModel;

class DistributionController {
    protected $app;

    public function __construct(Engine $app) {
        $this->app = $app;
    }

    public function index() {
        if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] != 'admin') {
            $this->app->redirect(url('/'));
            return;
        }

        $besoinModel = new BesoinModel($this->app);
        $donModel = new DonModel($this->app);
        $distributionModel = new DistributionModel($this->app);

        $besoins = $besoinModel->getAllAvecDistribution();
        $dons = $donModel->getAllAvecRestant();
        $distributions = $distributionModel->getAll();

        $erreur = '';
        if (isset($_SESSION['erreur_distribution'])) {
            $erreur = $_SESSION['erreur_distribution'];
            unset($_SESSION['erreur_distribution']);
        }

        $this->app->render('layout', [
            'page' => 'distribution',
            'besoins' => $besoins,
            'dons' => $dons,
            'distributions' => $distributions,
            'erreur' => $erreur
        ]);
    }

    public function attribuer() {
        if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] != 'admin') {
            $this->app->redirect(url('/'));
            return;
        }

        $besoin_id = intval($_POST['besoin_id']);
        $don_id = intval($_POST['don_id']);
        $quantite = floatval($_POST['quantite']);

        if ($besoin_id == 0 || $don_id == 0 || $quantite <= 0) {
            $_SESSION['erreur_distribution'] = 'Veuillez remplir tous les champs correctement.';
            $this->app->redirect(url('/distribution'));
            return;
        }

        $donModel = new DonModel($this->app);
        $quantite_restante = $donModel->getQuantiteRestante($don_id);

        if ($quantite > $quantite_restante) {
            $_SESSION['erreur_distribution'] = 'Erreur : La quantite donnee (' . $quantite . ') est superieure a la quantite disponible du don (' . $quantite_restante . ').';
            $this->app->redirect(url('/distribution'));
            return;
        }

        $besoinModel = new BesoinModel($this->app);
        $besoin = $besoinModel->getById($besoin_id);
        $total_distribue = $besoinModel->getTotalDistribue($besoin_id);
        $besoin_restant = $besoin['quantite'] - $total_distribue;

        if ($quantite > $besoin_restant) {
            $_SESSION['erreur_distribution'] = 'Erreur : La quantite (' . $quantite . ') depasse le besoin restant (' . $besoin_restant . ').';
            $this->app->redirect(url('/distribution'));
            return;
        }

        $distributionModel = new DistributionModel($this->app);
        $distributionModel->attribuer($besoin_id, $don_id, $quantite);

        $_SESSION['success'] = 'Distribution effectuee avec succes.';
        $this->app->redirect(url('/distribution'));
    }
}
