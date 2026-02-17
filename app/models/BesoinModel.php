<?php

namespace app\models;

use flight\Engine;

class BesoinModel {
    protected $app;

    public function __construct(Engine $app) {
        $this->app = $app;
    }

    public function getAll() {
        return $this->app->db()->fetchAll(
            'SELECT b.*, v.nom as ville_nom, v.region
             FROM besoins b
             JOIN villes v ON b.ville_id = v.id
             ORDER BY v.nom, b.ordre, b.type, b.nom'
        );
    }

    public function getById($id) {
        return $this->app->db()->fetchRow(
            'SELECT b.*, v.nom as ville_nom
             FROM besoins b
             JOIN villes v ON b.ville_id = v.id
             WHERE b.id = ?',
            [$id]
        );
    }

    public function getByVille($ville_id) {
        return $this->app->db()->fetchAll(
            'SELECT * FROM besoins WHERE ville_id = ? ORDER BY ordre, type, nom',
            [$ville_id]
        );
    }

    protected function getNextOrdreForVille($ville_id) {
        $result = $this->app->db()->fetchRow(
            'SELECT COALESCE(MAX(ordre), 0) + 1 as next_ordre FROM besoins WHERE ville_id = ?',
            [$ville_id]
        );
        if ($result) {
            return intval($result['next_ordre']);
        }
        return 1;
    }

    public function ajouter($ville_id, $type, $nom, $quantite, $unite, $prix_unitaire, $ordre = null, $date_besoin = null) {
        $ordre_value = $ordre;
        if ($ordre_value === null || $ordre_value <= 0) {
            $ordre_value = $this->getNextOrdreForVille($ville_id);
        }
        $date_value = $date_besoin;
        if ($date_value === null || $date_value === '') {
            $date_value = date('Y-m-d');
        }
        $this->app->db()->runQuery(
            'INSERT INTO besoins (ville_id, ordre, type, nom, quantite, unite, prix_unitaire, date_besoin) VALUES (?, ?, ?, ?, ?, ?, ?, ?)',
            [$ville_id, $ordre_value, $type, $nom, $quantite, $unite, $prix_unitaire, $date_value]
        );
    }

    public function supprimer($id) {
        $this->app->db()->runQuery('DELETE FROM besoins WHERE id = ?', [$id]);
    }

    public function getTotalDistribue($besoin_id) {
        $result = $this->app->db()->fetchRow(
            'SELECT COALESCE(SUM(quantite), 0) as total FROM distributions WHERE besoin_id = ?',
            [$besoin_id]
        );
        if ($result) {
            return $result['total'];
        }
        return 0;
    }

    public function getAllAvecDistribution() {
        return $this->app->db()->fetchAll(
            'SELECT b.*, v.nom as ville_nom, v.region,
                    COALESCE((SELECT SUM(d.quantite) FROM distributions d WHERE d.besoin_id = b.id), 0) as total_distribue
             FROM besoins b
             JOIN villes v ON b.ville_id = v.id
             ORDER BY v.nom, b.ordre, b.type, b.nom'
        );
    }

    public function getByVilleAvecDistribution($ville_id) {
        return $this->app->db()->fetchAll(
            'SELECT b.*,
                    COALESCE((SELECT SUM(d.quantite) FROM distributions d WHERE d.besoin_id = b.id), 0) as total_distribue
             FROM besoins b
             WHERE b.ville_id = ?
             ORDER BY b.ordre, b.type, b.nom',
            [$ville_id]
        );
    }
}
