<div class="container mt-4">
    <div class="page-header">
        <h2><i class="bi bi-cart-plus me-2"></i>Nouvel achat</h2>
        <p class="text-muted">Acheter un besoin en nature ou materiaux avec les dons en argent</p>
    </div>

    <?php if ($erreur != '') { ?>
    <div class="alert alert-danger">
        <i class="bi bi-exclamation-triangle me-2"></i><?= htmlspecialchars($erreur) ?>
    </div>
    <?php } ?>

    <div class="card card-custom">
        <div class="card-body">
            <form method="POST" action="<?= url('/achats/ajouter') ?>">
                <div class="mb-3">
                    <label class="form-label fw-bold">Besoin a acheter :</label>
                    <select class="form-select" name="besoin_id" id="besoin_id" required onchange="afficherPrix()">
                        <option value="">-- Choisir un besoin --</option>
                        <?php foreach ($besoins as $besoin) { ?>
                        <?php
                            $reste = $besoin['quantite'] - $besoin['total_distribue'] - $besoin['total_achete'];
                            if ($reste <= 0) continue;
                        ?>
                        <option value="<?= $besoin['id'] ?>"
                                data-prix="<?= $besoin['prix_unitaire'] ?>"
                                data-unite="<?= htmlspecialchars($besoin['unite']) ?>"
                                data-reste="<?= $reste ?>">
                            <?= htmlspecialchars($besoin['ville_nom']) ?> - <?= htmlspecialchars($besoin['nom']) ?> (<?= $besoin['type'] ?>) - Date: <?= !empty($besoin['date_besoin']) ? date('d/m/Y', strtotime($besoin['date_besoin'])) : '-' ?> - Reste: <?= number_format($reste, 0, ',', ' ') ?> <?= htmlspecialchars($besoin['unite']) ?> - PU: <?= number_format($besoin['prix_unitaire'], 0, ',', ' ') ?> Ar
                        </option>
                        <?php } ?>
                    </select>
                </div>

                <div id="info-prix" style="display:none;" class="alert alert-info mb-3">
                    <i class="bi bi-info-circle me-2"></i>
                    Prix unitaire : <strong id="txt-prix">0</strong> Ar / <span id="txt-unite"></span>
                    | Reste a satisfaire : <strong id="txt-reste">0</strong> <span id="txt-unite2"></span>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold">Quantite a acheter :</label>
                    <input type="number" class="form-control" name="quantite" id="quantite" min="1" step="1" required onchange="calculerMontant()" onkeyup="calculerMontant()">
                </div>

                <div id="info-montant" style="display:none;" class="alert alert-success mb-3">
                    <i class="bi bi-calculator me-2"></i>
                    Montant total : <strong id="txt-montant">0</strong> Ar
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary-custom">
                        <i class="bi bi-check-circle me-2"></i>Enregistrer l'achat
                    </button>
                    <a href="<?= url('/achats') ?>" class="btn btn-secondary">
                        <i class="bi bi-arrow-left me-2"></i>Retour
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function afficherPrix() {
    var select = document.getElementById('besoin_id');
    var option = select.options[select.selectedIndex];
    var infoDiv = document.getElementById('info-prix');

    if (option.value == '') {
        infoDiv.style.display = 'none';
        return;
    }

    var prix = option.getAttribute('data-prix');
    var unite = option.getAttribute('data-unite');
    var reste = option.getAttribute('data-reste');

    document.getElementById('txt-prix').textContent = parseInt(prix).toLocaleString('fr-FR');
    document.getElementById('txt-unite').textContent = unite;
    document.getElementById('txt-reste').textContent = parseInt(reste).toLocaleString('fr-FR');
    document.getElementById('txt-unite2').textContent = unite;
    infoDiv.style.display = 'block';

    calculerMontant();
}

function calculerMontant() {
    var select = document.getElementById('besoin_id');
    var option = select.options[select.selectedIndex];
    var quantite = document.getElementById('quantite').value;
    var montantDiv = document.getElementById('info-montant');

    if (option.value == '' || quantite == '' || quantite <= 0) {
        montantDiv.style.display = 'none';
        return;
    }

    var prix = parseFloat(option.getAttribute('data-prix'));
    var montant = quantite * prix;

    document.getElementById('txt-montant').textContent = montant.toLocaleString('fr-FR');
    montantDiv.style.display = 'block';
}
</script>
