<?php

namespace app\controllers;

use flight\Engine;
use app\models\VenteModel;
use app\models\DonModel;

class VenteController {
    protected $app;

    public function __construct(Engine $app) {
        $this->app = $app;
    }

    public function index() {
        if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] != 'admin') {
            $this->app->redirect(url('/'));
            return;
        }

        $venteModel = new VenteModel($this->app);
        $donModel = new DonModel($this->app);
        $ventes = $venteModel->getAll();
        $totalVentes = $venteModel->getTotalVentes();
        $dons = $donModel->getAllAvecRestant();

        $this->app->render('layout', [
            'page' => 'ventes',
            'ventes' => $ventes,
            'totalVentes' => $totalVentes,
            'dons' => $dons
        ]);
    }

    public function modifierReduction() {
        if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] != 'admin') {
            $this->app->redirect(url('/'));
            return;
        }

        $don_id = intval($_POST['don_id']);
        $nouvelle_reduction = floatval($_POST['reduction']);

        if ($nouvelle_reduction < 0 || $nouvelle_reduction > 100) {
            $_SESSION['erreur_vente'] = 'La reduction doit etre entre 0 et 100.';
            $this->app->redirect(url('/ventes'));
            return;
        }

        $donModel = new DonModel($this->app);
        $donModel->setReduction($don_id, $nouvelle_reduction);

        $_SESSION['success'] = 'Reduction du don #' . $don_id . ' mise a jour a ' . $nouvelle_reduction . '%.';
        $this->app->redirect(url('/ventes'));
    }
}
