<?php

namespace app\controllers;

use flight\Engine;
use app\models\AchatModel;
use app\models\VilleModel;

class AchatController {
    protected $app;

    public function __construct(Engine $app) {
        $this->app = $app;
    }

    public function index() {
        if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] != 'admin') {
            $this->app->redirect(url('/'));
            return;
        }

        $achatModel = new AchatModel($this->app);
        $villeModel = new VilleModel($this->app);

        $achats = $achatModel->getAll();
        $villes = $villeModel->getAll();

        $this->app->render('layout', [
            'page' => 'achats',
            'achats' => $achats,
            'villes' => $villes
        ]);
    }

    public function ajouterPage() {
        if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] != 'admin') {
            $this->app->redirect(url('/'));
            return;
        }

        $achatModel = new AchatModel($this->app);
        $besoins = $achatModel->getBesoinsAchetables();

        $erreur = '';
        if (isset($_SESSION['erreur_achat'])) {
            $erreur = $_SESSION['erreur_achat'];
            unset($_SESSION['erreur_achat']);
        }

        $this->app->render('layout', [
            'page' => 'ajouter_achat',
            'besoins' => $besoins,
            'erreur' => $erreur
        ]);
    }

    public function ajouter() {
        if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] != 'admin') {
            $this->app->redirect(url('/'));
            return;
        }

        $besoin_id = intval($_POST['besoin_id']);
        $quantite = floatval($_POST['quantite']);

        if ($besoin_id == 0 || $quantite <= 0) {
            $_SESSION['erreur_achat'] = 'Veuillez remplir tous les champs correctement.';
            $this->app->redirect(url('/achats/ajouter'));
            return;
        }

        $achatModel = new AchatModel($this->app);
        $besoin_info = $achatModel->getBesoinAchatInfo($besoin_id);

        if (!$besoin_info || !in_array($besoin_info['type'], ['nature', 'materiaux'])) {
            $_SESSION['erreur_achat'] = 'Ce besoin ne peut pas etre achete.';
            $this->app->redirect(url('/achats/ajouter'));
            return;
        }

        $prix_unitaire = floatval($besoin_info['prix_unitaire']);
        if ($prix_unitaire <= 0) {
            $_SESSION['erreur_achat'] = 'Prix unitaire invalide pour ce besoin.';
            $this->app->redirect(url('/achats/ajouter'));
            return;
        }

        $reste = $besoin_info['quantite'] - $besoin_info['total_distribue'] - $besoin_info['total_achete'];
        if ($quantite > $reste) {
            $_SESSION['erreur_achat'] = 'La quantite depasse le besoin restant (' . $reste . ').';
            $this->app->redirect(url('/achats/ajouter'));
            return;
        }

        $montant = $quantite * $prix_unitaire;
        $solde = $achatModel->getSoldeArgentDisponible();
        if ($montant > $solde) {
            $_SESSION['erreur_achat'] = 'Solde insuffisant. Disponible: ' . number_format($solde, 0, ',', ' ') . ' Ar.';
            $this->app->redirect(url('/achats/ajouter'));
            return;
        }

        $achatModel->ajouter($besoin_id, $quantite, $prix_unitaire);

        $_SESSION['success'] = 'Achat enregistre avec succes.';
        $this->app->redirect(url('/achats'));
    }

    public function supprimer($id) {
        if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] != 'admin') {
            $this->app->redirect(url('/'));
            return;
        }

        $achatModel = new AchatModel($this->app);
        $achatModel->supprimer($id);

        $_SESSION['success'] = 'Achat supprime.';
        $this->app->redirect(url('/achats'));
    }
}
