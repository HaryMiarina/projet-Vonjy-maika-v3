<?php

namespace app\models;

use flight\Engine;

class DonModel {
    protected $app;

    public function __construct(Engine $app) {
        $this->app = $app;
    }

    public function getAll() {
        return $this->app->db()->fetchAll(
            'SELECT d.*, u.nom as donateur_nom, v.nom as ville_nom, v.region as ville_region
             FROM dons d
             LEFT JOIN users u ON d.user_id = u.id
             LEFT JOIN villes v ON d.ville_id = v.id
             ORDER BY d.date_don DESC'
        );
    }

    public function getById($id) {
        return $this->app->db()->fetchRow(
            'SELECT d.*, u.nom as donateur_nom, v.nom as ville_nom, v.region as ville_region
             FROM dons d
             LEFT JOIN users u ON d.user_id = u.id
             LEFT JOIN villes v ON d.ville_id = v.id
             WHERE d.id = ?',
            [$id]
        );
    }

    public function ajouter($user_id, $type, $nom, $quantite, $unite, $ville_id, $est_defaut = 0) {
        if ($ville_id > 0) {
            $this->app->db()->runQuery(
                'INSERT INTO dons (user_id, ville_id, type, nom, quantite, unite, est_defaut) VALUES (?, ?, ?, ?, ?, ?, ?)',
                [$user_id, $ville_id, $type, $nom, $quantite, $unite, $est_defaut]
            );
        } else {
            $this->app->db()->runQuery(
                'INSERT INTO dons (user_id, ville_id, type, nom, quantite, unite, est_defaut) VALUES (?, NULL, ?, ?, ?, ?, ?)',
                [$user_id, $type, $nom, $quantite, $unite, $est_defaut]
            );
        }
    }

    public function supprimer($id) {
        $this->app->db()->runQuery('DELETE FROM dons WHERE id = ?', [$id]);
    }

    public function getQuantiteRestante($don_id) {
        $don = $this->getById($don_id);
        if (!$don) {
            return 0;
        }
        $result = $this->app->db()->fetchRow(
            'SELECT COALESCE(SUM(quantite), 0) as total FROM distributions WHERE don_id = ?',
            [$don_id]
        );
        $total_distribue = 0;
        if ($result) {
            $total_distribue = $result['total'];
        }
        $total_vendu = $this->getQuantiteVendue($don_id);
        return $don['quantite'] - $total_distribue - $total_vendu;
    }

    public function getQuantiteVendue($don_id) {
        $result = $this->app->db()->fetchRow(
            'SELECT COALESCE(SUM(quantite), 0) as total FROM ventes WHERE don_id = ?',
            [$don_id]
        );
        if ($result) {
            return $result['total'];
        }
        return 0;
    }

    public function getAllAvecRestant() {
        return $this->app->db()->fetchAll(
            'SELECT d.*, u.nom as donateur_nom, v.nom as ville_nom, v.region as ville_region,
                    (d.quantite
                     - COALESCE((SELECT SUM(di.quantite) FROM distributions di WHERE di.don_id = d.id), 0)
                     - COALESCE((SELECT SUM(ve.quantite) FROM ventes ve WHERE ve.don_id = d.id), 0)
                    ) as quantite_restante
             FROM dons d
             LEFT JOIN users u ON d.user_id = u.id
             LEFT JOIN villes v ON d.ville_id = v.id
             ORDER BY d.date_don DESC'
        );
    }

    public function getDonsDisponiblesParType($type, $nom) {
        return $this->app->db()->fetchAll(
            'SELECT d.*, u.nom as donateur_nom,
                    (d.quantite
                     - COALESCE((SELECT SUM(di.quantite) FROM distributions di WHERE di.don_id = d.id), 0)
                     - COALESCE((SELECT SUM(ve.quantite) FROM ventes ve WHERE ve.don_id = d.id), 0)
                    ) as quantite_restante
             FROM dons d
             LEFT JOIN users u ON d.user_id = u.id
             WHERE d.type = ? AND d.nom = ?
             HAVING quantite_restante > 0
             ORDER BY d.date_don',
            [$type, $nom]
        );
    }

    public function getVillesQuiOntBesoin($type, $nom) {
        return $this->app->db()->fetchAll(
            'SELECT b.id, b.quantite, b.unite, v.nom as ville_nom, v.region,
                    COALESCE((SELECT SUM(d.quantite) FROM distributions d WHERE d.besoin_id = b.id), 0) as total_distribue
             FROM besoins b
             JOIN villes v ON b.ville_id = v.id
             WHERE b.type = ? AND b.nom = ?
             HAVING (b.quantite - total_distribue) > 0
             ORDER BY v.nom',
            [$type, $nom]
        );
    }

    public function getPrixUnitaireDon($type, $nom) {
        if ($type == 'argent') {
            return 1;
        }
        $result = $this->app->db()->fetchRow(
            'SELECT MAX(prix_unitaire) as prix FROM besoins WHERE type = ? AND nom = ?',
            [$type, $nom]
        );
        if ($result && $result['prix'] > 0) {
            return $result['prix'];
        }
        return 0;
    }

    public function reinitialiser() {
        $db = $this->app->db();
        $db->runQuery('DELETE FROM distributions');
        $db->runQuery('DELETE FROM ventes');
        $db->runQuery('DELETE FROM dons');
        $db->runQuery('DELETE FROM besoins');

        $db->runQuery(
              'INSERT INTO besoins (ville_id, ordre, type, nom, quantite, unite, prix_unitaire, date_besoin, est_defaut)
               SELECT ville_id, ordre, type, nom, quantite, unite, prix_unitaire, date_besoin, 1
             FROM besoins_defauts'
        );
        $db->runQuery(
            'INSERT INTO dons (user_id, ville_id, type, nom, quantite, unite, est_defaut, reduction_pourcent, date_don)
             SELECT user_id, ville_id, type, nom, quantite, unite, 1, reduction_pourcent, date_don
             FROM dons_defauts'
        );
    }

    public function setReduction($don_id, $reduction) {
        $this->app->db()->runQuery(
            'UPDATE dons SET reduction_pourcent = ? WHERE id = ?',
            [$reduction, $don_id]
        );
    }

    public function getReduction($don_id) {
        $result = $this->app->db()->fetchRow(
            'SELECT reduction_pourcent FROM dons WHERE id = ?',
            [$don_id]
        );
        if ($result) {
            return $result['reduction_pourcent'];
        }
        return 0;
    }

}
