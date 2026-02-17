<?php

namespace app\models;

use flight\Engine;

class VilleModel {
    protected $app;

    public function __construct(Engine $app) {
        $this->app = $app;
    }

    public function getAll() {
        return $this->app->db()->fetchAll('SELECT * FROM villes ORDER BY nom');
    }

    public function getById($id) {
        return $this->app->db()->fetchRow('SELECT * FROM villes WHERE id = ?', [$id]);
    }
}
