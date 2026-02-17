<?php

use app\controllers\WelcomeController;
use app\controllers\AuthController;
use app\controllers\BesoinController;
use app\controllers\DonController;
use app\controllers\DistributionController;
use app\controllers\DashboardController;
use app\controllers\AchatController;
use app\controllers\RecapController;
use app\controllers\VenteController;
use app\controllers\UsersController;

$router->get('/', [WelcomeController::class, 'index']);

$router->get('/login', [AuthController::class, 'loginPage']);
$router->post('/login', [AuthController::class, 'login']);
$router->get('/inscription', [AuthController::class, 'inscriptionPage']);
$router->post('/inscription', [AuthController::class, 'inscription']);
$router->get('/logout', [AuthController::class, 'logout']);

$router->get('/besoins', [BesoinController::class, 'index']);
$router->get('/besoins/ajouter', [BesoinController::class, 'ajouterPage']);
$router->post('/besoins/ajouter', [BesoinController::class, 'ajouter']);
$router->get('/besoins/supprimer/@id', [BesoinController::class, 'supprimer']);
$router->get('/besoins/reinitialiser', [BesoinController::class, 'reinitialiser']);

$router->get('/dons', [DonController::class, 'index']);
$router->get('/dons/ajouter', [DonController::class, 'ajouterPage']);
$router->post('/dons/ajouter', [DonController::class, 'ajouter']);
$router->get('/dons/supprimer/@id', [DonController::class, 'supprimer']);
$router->get('/dons/vendre/@id', [DonController::class, 'vendre']);
$router->get('/dons/reinitialiser', [DonController::class, 'reinitialiser']);

$router->get('/distribution', [DistributionController::class, 'index']);
$router->post('/distribution/attribuer', [DistributionController::class, 'attribuer']);

$router->get('/dashboard', [DashboardController::class, 'index']);

$router->get('/achats', [AchatController::class, 'index']);
$router->get('/achats/ajouter', [AchatController::class, 'ajouterPage']);
$router->post('/achats/ajouter', [AchatController::class, 'ajouter']);
$router->get('/achats/supprimer/@id', [AchatController::class, 'supprimer']);

$router->get('/recapitulation', [RecapController::class, 'index']);
$router->get('/recapitulation/donnees', [RecapController::class, 'donneesAjax']);

$router->get('/ventes', [VenteController::class, 'index']);
$router->post('/ventes/modifier-reduction', [VenteController::class, 'modifierReduction']);

$router->get('/utilisateurs', [UsersController::class, 'index']);
