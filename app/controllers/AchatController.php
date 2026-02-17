<?php

namespace app\controllers;

use flight\Engine;
use app\models\UserModel;

class AuthController {
    protected $app;

    public function __construct(Engine $app) {
        $this->app = $app;
    }

    public function loginPage() {
        $erreur = '';
        if (isset($_SESSION['erreur_login'])) {
            $erreur = $_SESSION['erreur_login'];
            unset($_SESSION['erreur_login']);
        }
        $this->app->render('layout', [
            'page' => 'login',
            'erreur' => $erreur
        ]);
    }

    public function login() {
        $email = trim($_POST['email']);
        $mot_de_passe = $_POST['mot_de_passe'];

        if ($email == '' || $mot_de_passe == '') {
            $_SESSION['erreur_login'] = 'Veuillez remplir tous les champs.';
            $this->app->redirect(url('/login'));
            return;
        }

        $model = new UserModel($this->app);
        $user = $model->getByEmail($email);

        if (!$user) {
            $_SESSION['erreur_login'] = 'Email ou mot de passe incorrect.';
            $this->app->redirect(url('/login'));
            return;
        }

        if (!$model->verifierMotDePasse($mot_de_passe, $user['mot_de_passe'])) {
            $_SESSION['erreur_login'] = 'Email ou mot de passe incorrect.';
            $this->app->redirect(url('/login'));
            return;
        }

        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_nom'] = $user['nom'];
        $_SESSION['user_email'] = $user['email'];
        $_SESSION['user_role'] = $user['role'];

        if (isset($_SESSION['redirect_after_login'])) {
            $redirect = $_SESSION['redirect_after_login'];
            unset($_SESSION['redirect_after_login']);
            $this->app->redirect($redirect);
        } else {
            $this->app->redirect(url('/'));
        }
    }

    public function inscriptionPage() {
        $erreur = '';
        if (isset($_SESSION['erreur_inscription'])) {
            $erreur = $_SESSION['erreur_inscription'];
            unset($_SESSION['erreur_inscription']);
        }
        $this->app->render('layout', [
            'page' => 'inscription',
            'erreur' => $erreur
        ]);
    }

    public function inscription() {
        $nom = trim($_POST['nom']);
        $email = trim($_POST['email']);
        $mot_de_passe = $_POST['mot_de_passe'];
        $confirmation = $_POST['confirmation'];

        if ($nom == '' || $email == '' || $mot_de_passe == '') {
            $_SESSION['erreur_inscription'] = 'Veuillez remplir tous les champs.';
            $this->app->redirect(url('/inscription'));
            return;
        }

        if ($mot_de_passe != $confirmation) {
            $_SESSION['erreur_inscription'] = 'Les mots de passe ne correspondent pas.';
            $this->app->redirect(url('/inscription'));
            return;
        }

        $model = new UserModel($this->app);
        $existe = $model->getByEmail($email);

        if ($existe && is_array($existe)) {
            $_SESSION['erreur_inscription'] = 'Cet email est deja utilise.';
            $this->app->redirect(url('/inscription'));
            return;
        }

        $model->creer($nom, $email, $mot_de_passe);

        $user = $model->getByEmail($email);
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_nom'] = $user['nom'];
        $_SESSION['user_email'] = $user['email'];
        $_SESSION['user_role'] = $user['role'];

        $this->app->redirect(url('/'));
    }
    public function logout() {
        session_destroy();
        session_start();
        $_SESSION['user_id'] = 0;
        $_SESSION['user_nom'] = 'Administrateur';
        $_SESSION['user_email'] = 'admin@vonjymaika.mg';
        $_SESSION['user_role'] = 'admin';
        $this->app->redirect(url('/'));
    }
}
