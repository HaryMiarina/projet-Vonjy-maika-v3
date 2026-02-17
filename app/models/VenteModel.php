<?php

namespace app\models;

use flight\Engine;

class VenteModel {
    protected $app;

    public function __construct(Engine $app) {
        $this->app = $app;
    }

    public function getAll() {
        return $this->app->db()->fetchAll(
            'SELECT ve.*, d.type as don_type, d.nom as don_nom, d.unite as don_unite, u.nom as donateur_nom
             FROM ventes ve
             JOIN dons d ON ve.don_id = d.id
             LEFT JOIN users u ON d.user_id = u.id
             ORDER BY ve.date_vente DESC'
        );
    }

    public function getReductionPourcent() {
        $result = $this->app->db()->fetchRow(
            "SELECT valeur FROM config WHERE cle = 'reduction_vente'"
        );
        if ($result) {
            return floatval($result['valeur']);
        }
        return 10;
    }

    public function setReductionPourcent($valeur) {
        $this->app->db()->runQuery(
            "UPDATE config SET valeur = ? WHERE cle = 'reduction_vente'",
            [$valeur]
        );
    }

    public function vendre($don_id, $quantite, $prix_unitaire) {
        $don = $this->app->db()->fetchRow('SELECT reduction_pourcent FROM dons WHERE id = ?', [$don_id]);
        $reduction = 0;
        if ($don) {
            $reduction = $don['reduction_pourcent'];
        }
        $prix_reduit = $prix_unitaire - ($prix_unitaire * $reduction / 100);
        $montant_total = $prix_reduit * $quantite;

        $this->app->db()->runQuery(
            'INSERT INTO ventes (don_id, quantite, prix_unitaire, reduction_pourcent, prix_reduit, montant_total) VALUES (?, ?, ?, ?, ?, ?)',
            [$don_id, $quantite, $prix_unitaire, $reduction, $prix_reduit, $montant_total]
        );
    }


    public function getTotalVentes() {
        $result = $this->app->db()->fetchRow(
            'SELECT COALESCE(SUM(montant_total), 0) as total FROM ventes'
        );
        if ($result) {
            return $result['total'];
        }
        return 0;
    }
}
