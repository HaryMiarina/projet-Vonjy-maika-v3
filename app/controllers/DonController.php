<?php

namespace app\controllers;

use flight\Engine;
use app\models\DonModel;
use app\models\VenteModel;
use app\models\VilleModel;

class DonController {
    protected $app;

    public function __construct(Engine $app) {
        $this->app = $app;
    }

    public function index() {
        $model = new DonModel($this->app);
        $dons = $model->getAllAvecRestant();

        $this->app->render('layout', [
            'page' => 'dons',
            'dons' => $dons
        ]);
    }

    public function ajouterPage() {
        if (!isset($_SESSION['user_id'])) {
            $_SESSION['redirect_after_login'] = url('/dons/ajouter');
            $this->app->redirect(url('/login'));
            return;
        }

        $villeModel = new VilleModel($this->app);
        $villes = $villeModel->getAll();

        $erreur = '';
        if (isset($_SESSION['erreur_don'])) {
            $erreur = $_SESSION['erreur_don'];
            unset($_SESSION['erreur_don']);
        }

        $this->app->render('layout', [
            'page' => 'ajouter_don',
            'villes' => $villes,
            'erreur' => $erreur
        ]);
    }

    public function ajouter() {
        if (!isset($_SESSION['user_id'])) {
            $_SESSION['redirect_after_login'] = url('/dons/ajouter');
            $this->app->redirect(url('/login'));
            return;
        }

        $type = trim($_POST['type']);
        $nom = trim($_POST['nom']);
        $quantite = floatval($_POST['quantite']);
        $unite = trim($_POST['unite']);
        $user_id = $_SESSION['user_id'];
        $ville_id = 0;
        if (isset($_POST['ville_id']) && $_POST['ville_id'] != '') {
            $ville_id = intval($_POST['ville_id']);
        }

        if ($type == '' || $nom == '' || $quantite <= 0 || $unite == '') {
            $_SESSION['erreur_don'] = 'Veuillez remplir tous les champs correctement.';
            $this->app->redirect(url('/dons/ajouter'));
            return;
        }

        $model = new DonModel($this->app);
        $model->ajouter($user_id, $type, $nom, $quantite, $unite, $ville_id);

        $_SESSION['success'] = 'Don enregistre avec succes. Merci pour votre generosite !';
        $this->app->redirect(url('/dons'));
    }

    public function supprimer($id) {
        if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] != 'admin') {
            $this->app->redirect(url('/dons'));
            return;
        }

        $model = new DonModel($this->app);
        $model->supprimer($id);

        $_SESSION['success'] = 'Don supprime.';
        $this->app->redirect(url('/dons'));
    }

    public function vendre($id) {
        if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] != 'admin') {
            $this->app->redirect(url('/dons'));
            return;
        }

        $donModel = new DonModel($this->app);
        $don = $donModel->getById($id);

        if (!$don) {
            $_SESSION['erreur_don'] = 'Don introuvable.';
            $this->app->redirect(url('/dons'));
            return;
        }

        $restant = $donModel->getQuantiteRestante($id);
        if ($restant <= 0) {
            $_SESSION['erreur_don'] = 'Ce don n\'a plus de quantite disponible.';
            $this->app->redirect(url('/dons'));
            return;
        }

        $villesQuiOntBesoin = $donModel->getVillesQuiOntBesoin($don['type'], $don['nom']);

        if (count($villesQuiOntBesoin) > 0) {
            $listeVilles = '';
            foreach ($villesQuiOntBesoin as $v) {
                if ($listeVilles != '') {
                    $listeVilles = $listeVilles . ', ';
                }
                $listeVilles = $listeVilles . $v['ville_nom'] . ' (' . $v['region'] . ')';
            }
            $_SESSION['erreur_don'] = 'Impossible de vendre ce don. Les villes suivantes ont encore besoin de "' . $don['nom'] . '" (' . $don['type'] . ') : ' . $listeVilles;
            $this->app->redirect(url('/dons'));
            return;
        }

        $venteModel = new VenteModel($this->app);
        $reduction = $venteModel->getReductionPourcent();
        $prix_unitaire = $donModel->getPrixUnitaireDon($don['type'], $don['nom']);

        if ($prix_unitaire <= 0) {
            $_SESSION['erreur_don'] = 'Impossible de vendre ce don : aucun prix unitaire defini.';
            $this->app->redirect(url('/dons'));
            return;
        }

        $venteModel->vendre($id, $restant, $prix_unitaire, $reduction);

        $prix_reduit = $prix_unitaire * (1 - $reduction / 100);
        $montant = $restant * $prix_reduit;

        $_SESSION['success'] = 'Don vendu avec succes ! Quantite: ' . number_format($restant, 0, ',', ' ') . ' ' . $don['unite'] . ' - Montant: ' . number_format($montant, 0, ',', ' ') . ' Ar (reduction ' . $reduction . '%)';
        $this->app->redirect(url('/dons'));
    }

    public function reinitialiser() {
        if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] != 'admin') {
            $this->app->redirect(url('/dons'));
            return;
        }

        $model = new DonModel($this->app);
        $model->reinitialiser();

        $_SESSION['success'] = 'Les dons et besoins ont ete reinitialises aux valeurs par defaut (10 dons et 10 besoins).';
        $this->app->redirect(url('/dons'));
    }
}
