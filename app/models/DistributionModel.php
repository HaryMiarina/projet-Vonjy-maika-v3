<?php

namespace app\models;

use flight\Engine;

class DistributionModel {
    protected $app;

    public function __construct(Engine $app) {
        $this->app = $app;
    }

    public function getAll() {
        return $this->app->db()->fetchAll(
            'SELECT di.*, 
                    b.nom as besoin_nom, b.unite, b.type as besoin_type,
                    v.nom as ville_nom,
                    d.nom as don_nom, u.nom as donateur_nom
             FROM distributions di
             JOIN besoins b ON di.besoin_id = b.id
             JOIN villes v ON b.ville_id = v.id
             JOIN dons d ON di.don_id = d.id
             LEFT JOIN users u ON d.user_id = u.id
             ORDER BY di.date_distribution DESC'
        );
    }

    public function attribuer($besoin_id, $don_id, $quantite) {
        $this->app->db()->runQuery(
            'INSERT INTO distributions (besoin_id, don_id, quantite) VALUES (?, ?, ?)',
            [$besoin_id, $don_id, $quantite]
        );
    }
}
