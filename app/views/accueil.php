<div class="hero-section">
    <div class="container text-center">
        <h1 class="hero-title"><i class="bi bi-heart-pulse-fill me-3"></i>VONJY MAIKA</h1>
        <p class="hero-subtitle">Ensemble, aidons les sinistres de Madagascar</p>
        <p class="hero-description">Application de suivi des collectes et distributions de dons pour les sinistres repartis par ville.</p>
        <div class="mt-4">
            <a href="<?= url('/dons/ajouter') ?>" class="btn btn-hero me-3"><i class="bi bi-gift me-2"></i>Faire un don</a>
            <a href="<?= url('/dashboard') ?>" class="btn btn-hero-outline"><i class="bi bi-speedometer2 me-2"></i>Voir le tableau de bord</a>
        </div>
    </div>
</div>

<div class="container my-5">
    <div class="row text-center">
        <div class="col-md-4 mb-4">
            <div class="stat-card">
                <div class="stat-icon"><i class="bi bi-geo-alt-fill"></i></div>
                <div class="stat-number"><?= $total_villes ?></div>
                <div class="stat-label">Villes concernees</div>
            </div>
        </div>
        <div class="col-md-4 mb-4">
            <div class="stat-card">
                <div class="stat-icon"><i class="bi bi-list-check"></i></div>
                <div class="stat-number"><?= $total_besoins ?></div>
                <div class="stat-label">Besoins enregistres</div>
            </div>
        </div>
        <div class="col-md-4 mb-4">
            <div class="stat-card">
                <div class="stat-icon"><i class="bi bi-people-fill"></i></div>
                <div class="stat-number">BNGRC</div>
                <div class="stat-label">Organisme gestionnaire</div>
            </div>
        </div>
    </div>
</div>

<div class="container mb-5">
    <h2 class="section-title text-center mb-4">Categories de besoins</h2>
    <div class="row">
        <div class="col-md-4 mb-4">
            <div class="category-card category-nature">
                <div class="category-icon"><i class="bi bi-basket-fill"></i></div>
                <h4>En nature</h4>
                <p>Riz, huile, eau, vetements, medicaments et autres produits de premiere necessite.</p>
            </div>
        </div>
        <div class="col-md-4 mb-4">
            <div class="category-card category-materiaux">
                <div class="category-icon"><i class="bi bi-tools"></i></div>
                <h4>En materiaux</h4>
                <p>Tole, clou, bois, ciment et autres materiaux de construction pour la reconstruction.</p>
            </div>
        </div>
        <div class="col-md-4 mb-4">
            <div class="category-card category-argent">
                <div class="category-icon"><i class="bi bi-cash-stack"></i></div>
                <h4>En argent</h4>
                <p>Contributions financieres en Ariary pour aider les sinistres.</p>
            </div>
        </div>
    </div>
</div>

<div class="container mb-5">
    <h2 class="section-title text-center mb-4">Villes concernees</h2>
    <div class="row">
        <?php foreach ($villes as $ville) { ?>
        <div class="col-md-4 col-lg-3 mb-3">
            <div class="ville-card">
                <h5><i class="bi bi-geo-alt me-2"></i><?= htmlspecialchars($ville['nom']) ?></h5>
                <p class="small text-muted mb-2"><?= htmlspecialchars($ville['region']) ?></p>
                <a href="<?= url('/besoins?ville_id=' . $ville['id']) ?>" class="btn btn-voir-besoins">
                    <i class="bi bi-eye me-1"></i>Voir les besoins
                </a>
            </div>
        </div>
        <?php } ?>
    </div>
</div>
