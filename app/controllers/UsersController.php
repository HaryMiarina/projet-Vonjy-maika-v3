<?php

namespace app\controllers;

use flight\Engine;
use app\models\UserModel;

class UsersController {
    protected $app;

    public function __construct(Engine $app) {
        $this->app = $app;
    }

    public function index() {
        if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] != 'admin') {
            $this->app->redirect(url('/'));
            return;
        }

        $userModel = new UserModel($this->app);
        $users = $userModel->getAll();

        $this->app->render('layout', [
            'page' => 'utilisateurs',
            'users' => $users
        ]);
    }
}
