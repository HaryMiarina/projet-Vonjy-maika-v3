<?php

namespace app\models;

use flight\Engine;

class UserModel {
    protected $app;

    public function __construct(Engine $app) {
        $this->app = $app;
    }

    public function getByEmail($email) {
        $stmt = $this->app->db()->fetchRow('SELECT * FROM users WHERE email = ?', [$email]);
        return $stmt;
    }

    public function getById($id) {
        $stmt = $this->app->db()->fetchRow('SELECT * FROM users WHERE id = ?', [$id]);
        return $stmt;
    }

    public function creer($nom, $email, $mot_de_passe, $role = 'utilisateur') {
        $this->app->db()->runQuery(
            'INSERT INTO users (nom, email, mot_de_passe, role) VALUES (?, ?, ?, ?)',
            [$nom, $email, $mot_de_passe, $role]
        );
    }

    public function verifierMotDePasse($mot_de_passe, $mot_de_passe_db) {
        return $mot_de_passe === $mot_de_passe_db;
    }

    public function getAll() {
        return $this->app->db()->fetchAll('SELECT * FROM users ORDER BY nom');
    }
}
