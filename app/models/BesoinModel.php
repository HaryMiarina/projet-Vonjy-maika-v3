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
             ORDER BY v.nom, b.type, b.nom'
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
            'SELECT * FROM besoins WHERE ville_id = ? ORDER BY type, nom',
            [$ville_id]
        );
    }

    public function ajouter($ville_id, $type, $nom, $quantite, $unite, $prix_unitaire) {
        $this->app->db()->runQuery(
            'INSERT INTO besoins (ville_id, type, nom, quantite, unite, prix_unitaire) VALUES (?, ?, ?, ?, ?, ?)',
            [$ville_id, $type, $nom, $quantite, $unite, $prix_unitaire]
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
             ORDER BY v.nom, b.type, b.nom'
        );
    }

    public function getByVilleAvecDistribution($ville_id) {
        return $this->app->db()->fetchAll(
            'SELECT b.*,
                    COALESCE((SELECT SUM(d.quantite) FROM distributions d WHERE d.besoin_id = b.id), 0) as total_distribue
             FROM besoins b
             WHERE b.ville_id = ?
             ORDER BY b.type, b.nom',
            [$ville_id]
        );
    }
}
