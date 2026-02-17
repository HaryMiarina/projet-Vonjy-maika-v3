<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>VONJY MAIKA - Suivi des dons pour sinistres</title>
    <link rel="stylesheet" href="<?= asset('css/bootstrap.min.css') ?>">
    <link rel="stylesheet" href="<?= asset('css/bootstrap-icons/font/bootstrap-icons.css') ?>">
    <link rel="stylesheet" href="<?= asset('css/style.css') ?>">
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-custom">
    <div class="container">
        <a class="navbar-brand" href="<?= url('/') ?>">
            <i class="bi bi-heart-pulse-fill me-2"></i>VONJY MAIKA
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav me-auto">
                <li class="nav-item">
                    <a class="nav-link" href="<?= url('/') ?>"><i class="bi bi-house-door me-1"></i>Accueil</a>
                </li>
                <?php if (isset($_SESSION['user_role']) && $_SESSION['user_role'] == 'admin') { ?>
                <li class="nav-item">
                    <a class="nav-link" href="<?= url('/besoins') ?>"><i class="bi bi-list-check me-1"></i>Besoins</a>
                </li>
                <?php } ?>
                <li class="nav-item">
                    <a class="nav-link" href="<?= url('/dons') ?>"><i class="bi bi-gift me-1"></i>Dons</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="<?= url('/dashboard') ?>"><i class="bi bi-speedometer2 me-1"></i>Tableau de bord</a>
                </li>
                <?php if (isset($_SESSION['user_role']) && $_SESSION['user_role'] == 'admin') { ?>
                <li class="nav-item">
                    <a class="nav-link" href="<?= url('/distribution') ?>"><i class="bi bi-arrow-left-right me-1"></i>Distribution</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="<?= url('/achats') ?>"><i class="bi bi-cart-check me-1"></i>Achats</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="<?= url('/ventes') ?>"><i class="bi bi-cash-coin me-1"></i>Ventes</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="<?= url('/utilisateurs') ?>"><i class="bi bi-people me-1"></i>Utilisateurs</a>
                </li>
                <?php } ?>
                <li class="nav-item">
                    <a class="nav-link" href="<?= url('/recapitulation') ?>"><i class="bi bi-clipboard-data me-1"></i>Recap</a>
                </li>
            </ul>
            <ul class="navbar-nav">
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="bi bi-person-circle me-1"></i><?= htmlspecialchars($_SESSION['user_nom']) ?>
                        <?php if ($_SESSION['user_role'] == 'admin') { ?>
                            <span class="badge bg-warning text-dark ms-1">Admin</span>
                        <?php } ?>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <?php if (isset($_SESSION['user_id']) && $_SESSION['user_id'] > 0) { ?>
                        <li><a class="dropdown-item" href="<?= url('/logout') ?>"><i class="bi bi-box-arrow-right me-2"></i>Revenir en Admin</a></li>
                        <?php } else { ?>
                        <li><a class="dropdown-item" href="<?= url('/login') ?>"><i class="bi bi-box-arrow-in-right me-2"></i>Se connecter (utilisateur)</a></li>
                        <?php } ?>
                    </ul>
                </li>
            </ul>
        </div>
    </div>
</nav>

<div class="container mt-3">
    <?php if (isset($_SESSION['success'])) { ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle me-2"></i><?= htmlspecialchars($_SESSION['success']) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        <?php unset($_SESSION['success']); ?>
    <?php } ?>
</div>

<?php include $page . '.php'; ?>

<footer class="footer-custom mt-5">
    <div class="container text-center">
        <div class="row">
            <div class="col-md-4 mb-3">
                <h5><i class="bi bi-heart-pulse-fill me-2"></i>VONJY MAIKA</h5>
                <p class="small">Application de suivi des collectes et distributions de dons pour les sinistres.</p>
            </div>
            <div class="col-md-4 mb-3">
                <h5>Liens utiles</h5>
                <ul class="list-unstyled">
                    <li><a href="<?= url('/') ?>">Accueil</a></li>
                    <li><a href="<?= url('/dons') ?>">Dons</a></li>
                    <li><a href="<?= url('/dashboard') ?>">Tableau de bord</a></li>
                </ul>
            </div>
            <div class="col-md-4 mb-3">
                <h5>Contact</h5>
                <p class="small"><i class="bi bi-envelope me-2"></i>4352-4140-4236@vonjymaika.mg</p>
                <p class="small"><i class="bi bi-telephone me-2"></i>+261 34 07 989 06</p>
            </div>
        </div>
        <hr>
        <p class="small mb-0">&copy; 2026 VONJY MAIKA - BNGRC. 4352 - 4140 - 4236.</p>
    </div>
</footer>
<script src="<?= asset('js/popper.min.js') ?>"></script>
<script src="<?= asset('js/bootstrap.min.js') ?>"></script>
</body>
</html>
