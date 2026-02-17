<?php

namespace app\models;

use flight\Engine;

class AchatModel {
    protected $app;

    public function __construct(Engine $app) {
        $this->app = $app;
    }

    public function getAll() {
        $db = $this->app->db();
        $stmt = $db->prepare("
            SELECT a.*, b.nom AS besoin_nom, b.type AS besoin_type, b.unite, v.nom AS ville_nom, v.region
            FROM achats a
            JOIN besoins b ON a.besoin_id = b.id
            JOIN villes v ON b.ville_id = v.id
            ORDER BY a.date_achat DESC
        ");
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function getParVille($ville_id) {
        $db = $this->app->db();
        $stmt = $db->prepare("
            SELECT a.*, b.nom AS besoin_nom, b.type AS besoin_type, b.unite, v.nom AS ville_nom
            FROM achats a
            JOIN besoins b ON a.besoin_id = b.id
            JOIN villes v ON b.ville_id = v.id
            WHERE b.ville_id = ?
            ORDER BY a.date_achat DESC
        ");
        $stmt->execute([$ville_id]);
        return $stmt->fetchAll();
    }

    public function ajouter($besoin_id, $quantite, $prix_unitaire) {
        $db = $this->app->db();
        $montant_total = $quantite * $prix_unitaire;
        $stmt = $db->prepare("INSERT INTO achats (besoin_id, quantite, prix_unitaire, montant_total) VALUES (?, ?, ?, ?)");
        $stmt->execute([$besoin_id, $quantite, $prix_unitaire, $montant_total]);
    }

    public function supprimer($id) {
        $db = $this->app->db();
        $stmt = $db->prepare("DELETE FROM achats WHERE id = ?");
        $stmt->execute([$id]);
    }

    public function getMontantsParVille() {
        $db = $this->app->db();
        $stmt = $db->prepare("
            SELECT v.nom AS ville_nom, v.region, SUM(a.montant_total) AS total_achats
            FROM achats a
            JOIN besoins b ON a.besoin_id = b.id
            JOIN villes v ON b.ville_id = v.id
            GROUP BY v.id, v.nom, v.region
            ORDER BY total_achats DESC
        ");
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function getTotalAchats() {
        $db = $this->app->db();
        $stmt = $db->prepare("SELECT COALESCE(SUM(montant_total), 0) AS total FROM achats");
        $stmt->execute();
        $row = $stmt->fetch();
        return $row['total'];
    }

    public function getSoldeArgentDisponible() {
        $db = $this->app->db();
        $stmt = $db->prepare("
            SELECT
                COALESCE((SELECT SUM(quantite) FROM dons WHERE type = 'argent'), 0) AS dons_argent,
                COALESCE((
                    SELECT SUM(di.quantite)
                    FROM distributions di
                    JOIN dons d ON di.don_id = d.id
                    WHERE d.type = 'argent'
                ), 0) AS distribue_argent,
                COALESCE((SELECT SUM(montant_total) FROM achats), 0) AS achats_total
        ");
        $stmt->execute();
        $row = $stmt->fetch();

        return $row['dons_argent'] - $row['distribue_argent'] - $row['achats_total'];
    }

    public function getBesoinAchatInfo($besoin_id) {
        $db = $this->app->db();
        $stmt = $db->prepare("
            SELECT b.id, b.type, b.prix_unitaire, b.quantite,
                   COALESCE((SELECT SUM(d.quantite) FROM distributions d WHERE d.besoin_id = b.id), 0) AS total_distribue,
                   COALESCE((SELECT SUM(ac.quantite) FROM achats ac WHERE ac.besoin_id = b.id), 0) AS total_achete
            FROM besoins b
            WHERE b.id = ?
        ");
        $stmt->execute([$besoin_id]);
        return $stmt->fetch();
    }

    public function getBesoinsAchetables() {
        $db = $this->app->db();
        $stmt = $db->prepare("
            SELECT b.*, v.nom AS ville_nom, v.region,
                   COALESCE((SELECT SUM(d.quantite) FROM distributions d WHERE d.besoin_id = b.id), 0) AS total_distribue,
                   COALESCE((SELECT SUM(ac.quantite) FROM achats ac WHERE ac.besoin_id = b.id), 0) AS total_achete
            FROM besoins b
            JOIN villes v ON b.ville_id = v.id
            WHERE b.type IN ('nature', 'materiaux') AND b.prix_unitaire > 0
            ORDER BY v.nom, b.type, b.nom
        ");
        $stmt->execute();
        return $stmt->fetchAll();
    }
}
