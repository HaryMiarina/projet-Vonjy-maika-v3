<?php

namespace app\controllers;

use flight\Engine;
use app\models\BesoinModel;
use app\models\VilleModel;
use app\models\DonModel;

class BesoinController {
    protected $app;

    public function __construct(Engine $app) {
        $this->app = $app;
    }

    public function index() {
        $besoinModel = new BesoinModel($this->app);
        $villeModel = new VilleModel($this->app);

        $besoins = $besoinModel->getAllAvecDistribution();
        $villes = $villeModel->getAll();

        $ville_selectionnee = 0;
        if (isset($_GET['ville_id'])) {
            $ville_selectionnee = intval($_GET['ville_id']);
        }

        $this->app->render('layout', [
            'page' => 'besoins',
            'besoins' => $besoins,
            'villes' => $villes,
            'ville_selectionnee' => $ville_selectionnee
        ]);
    }

    public function ajouterPage() {
        if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] != 'admin') {
            $this->app->redirect(url('/besoins'));
            return;
        }

        $villeModel = new VilleModel($this->app);
        $villes = $villeModel->getAll();

        $erreur = '';
        if (isset($_SESSION['erreur_besoin'])) {
            $erreur = $_SESSION['erreur_besoin'];
            unset($_SESSION['erreur_besoin']);
        }

        $this->app->render('layout', [
            'page' => 'ajouter_besoin',
            'villes' => $villes,
            'erreur' => $erreur
        ]);
    }

    public function ajouter() {
        if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] != 'admin') {
            $this->app->redirect(url('/besoins'));
            return;
        }

        $ville_id = intval($_POST['ville_id']);
        $type = trim($_POST['type']);
        $nom = trim($_POST['nom']);
        $quantite = floatval($_POST['quantite']);
        $unite = trim($_POST['unite']);
        $date_besoin = '';
        if (isset($_POST['date_besoin'])) {
            $date_besoin = trim($_POST['date_besoin']);
        }
        $ordre = null;
        if (isset($_POST['ordre']) && $_POST['ordre'] !== '') {
            $ordre = intval($_POST['ordre']);
            if ($ordre < 0) {
                $_SESSION['erreur_besoin'] = 'L\'ordre doit etre un nombre positif.';
                $this->app->redirect(url('/besoins/ajouter'));
                return;
            }
        }
        $prix_unitaire = 0;
        if (isset($_POST['prix_unitaire'])) {
            $prix_unitaire = floatval($_POST['prix_unitaire']);
        }

        if ($ville_id == 0 || $type == '' || $nom == '' || $quantite <= 0 || $unite == '') {
            $_SESSION['erreur_besoin'] = 'Veuillez remplir tous les champs correctement.';
            $this->app->redirect(url('/besoins/ajouter'));
            return;
        }

        if ($date_besoin != '' && !preg_match('/^\d{4}-\d{2}-\d{2}$/', $date_besoin)) {
            $_SESSION['erreur_besoin'] = 'La date du besoin est invalide.';
            $this->app->redirect(url('/besoins/ajouter'));
            return;
        }

        if (in_array($type, ['nature', 'materiaux'])) {
            if ($prix_unitaire <= 0) {
                $_SESSION['erreur_besoin'] = 'Le prix unitaire est obligatoire pour les besoins en nature ou materiaux.';
                $this->app->redirect(url('/besoins/ajouter'));
                return;
            }
        } else if ($type == 'argent') {
            $prix_unitaire = 0;
        }

        $model = new BesoinModel($this->app);
        $model->ajouter($ville_id, $type, $nom, $quantite, $unite, $prix_unitaire, $ordre, $date_besoin);

        $_SESSION['success'] = 'Besoin ajoute avec succes.';
        $this->app->redirect(url('/besoins'));
    }

    public function supprimer($id) {
        if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] != 'admin') {
            $this->app->redirect(url('/besoins'));
            return;
        }

        $model = new BesoinModel($this->app);
        $model->supprimer($id);

        $_SESSION['success'] = 'Besoin supprime.';
        $this->app->redirect(url('/besoins'));
    }

    public function reinitialiser() {
        if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] != 'admin') {
            $this->app->redirect(url('/besoins'));
            return;
        }

        $donModel = new DonModel($this->app);
        $donModel->reinitialiser();

        $_SESSION['success'] = 'Les besoins et dons ont ete reinitialises aux valeurs par defaut.';
        $this->app->redirect(url('/besoins'));
    }
}
