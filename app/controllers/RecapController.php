<?php

namespace app\controllers;

use flight\Engine;
use app\models\BesoinModel;
use app\models\AchatModel;
use app\models\VenteModel;

class RecapController {
    protected $app;

    public function __construct(Engine $app) {
        $this->app = $app;
    }

    public function index() {
        $this->app->render('layout', [
            'page' => 'recapitulation'
        ]);
    }

    public function donneesAjax() {
        $besoinModel = new BesoinModel($this->app);
        $achatModel = new AchatModel($this->app);
        $venteModel = new VenteModel($this->app);

        $db = $this->app->db();

        $stmt = $db->prepare("
            SELECT
                COALESCE(SUM(CASE WHEN type IN ('nature','materiaux') THEN quantite * prix_unitaire ELSE 0 END), 0) AS besoins_nature_mat_montant,
                COALESCE(SUM(CASE WHEN type = 'argent' THEN quantite ELSE 0 END), 0) AS besoins_argent_montant
            FROM besoins
        ");
        $stmt->execute();
        $rowBesoins = $stmt->fetch();

        $besoins_total_montant = $rowBesoins['besoins_nature_mat_montant'] + $rowBesoins['besoins_argent_montant'];

        $stmt2 = $db->prepare("
            SELECT
                COALESCE(SUM(CASE WHEN b.type IN ('nature','materiaux') THEN d.quantite * b.prix_unitaire ELSE 0 END), 0) AS satisfaits_nature_mat,
                COALESCE(SUM(CASE WHEN b.type = 'argent' THEN d.quantite ELSE 0 END), 0) AS satisfaits_argent
            FROM distributions d
            JOIN besoins b ON d.besoin_id = b.id
        ");
        $stmt2->execute();
        $rowSatisfaits = $stmt2->fetch();

        $besoins_satisfaits_montant = $rowSatisfaits['satisfaits_nature_mat'] + $rowSatisfaits['satisfaits_argent'];

        $total_achats = $achatModel->getTotalAchats();
        $total_ventes = $venteModel->getTotalVentes();

        $stmt3 = $db->prepare("
            SELECT COALESCE(SUM(CASE WHEN type = 'argent' THEN quantite ELSE 0 END), 0) AS dons_argent
            FROM dons
        ");
        $stmt3->execute();
        $rowDons = $stmt3->fetch();

        $dons_argent_recus = $rowDons['dons_argent'];

        $stmt3b = $db->prepare("
            SELECT COALESCE(SUM(d.quantite * p.prix_unitaire), 0) AS dons_nature_materiaux_montant
            FROM dons d
            LEFT JOIN (
                SELECT type, nom, MAX(prix_unitaire) AS prix_unitaire
                FROM besoins
                WHERE type IN ('nature','materiaux')
                GROUP BY type, nom
            ) p ON p.type = d.type AND p.nom = d.nom
            WHERE d.type IN ('nature','materiaux')
        ");
        $stmt3b->execute();
        $rowDonsNM = $stmt3b->fetch();

        $dons_recus_montant = $dons_argent_recus + $rowDonsNM['dons_nature_materiaux_montant'];

        $stmt4 = $db->prepare("
            SELECT
                COALESCE(SUM(CASE WHEN b.type IN ('nature','materiaux') THEN d.quantite * b.prix_unitaire ELSE 0 END), 0) AS dispatche_nature_mat,
                COALESCE(SUM(CASE WHEN b.type = 'argent' THEN d.quantite ELSE 0 END), 0) AS dispatche_argent
            FROM distributions d
            JOIN besoins b ON d.besoin_id = b.id
        ");
        $stmt4->execute();
        $rowDispatche = $stmt4->fetch();

        $dons_dispatches_montant = $rowDispatche['dispatche_nature_mat'] + $rowDispatche['dispatche_argent'];
        $dons_depenses_montant = $dons_dispatches_montant + $total_achats;

        $dons_solde_argent = $dons_argent_recus - $rowDispatche['dispatche_argent'] - $total_achats;
        if ($dons_solde_argent < 0) {
            $dons_solde_argent = 0;
        }

        header('Content-Type: application/json');
        echo json_encode([
            'besoins_total_montant' => $besoins_total_montant,
            'besoins_satisfaits_montant' => $besoins_satisfaits_montant + $total_achats,
            'dons_recus_montant' => $dons_recus_montant,
            'dons_dispatches_montant' => $dons_depenses_montant,
            'dons_solde_montant' => $dons_solde_argent,
            'dons_argent_recus' => $dons_argent_recus,
            'total_achats' => $total_achats,
            'total_ventes' => $total_ventes
        ]);
    }
}
