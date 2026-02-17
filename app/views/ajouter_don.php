<div class="container mt-4">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card card-custom">
                <div class="card-header card-header-custom">
                    <h4 class="mb-0"><i class="bi bi-gift me-2"></i>Faire un don</h4>
                </div>
                <div class="card-body">
                    <div class="alert alert-info">
                        <i class="bi bi-info-circle me-2"></i>
                        Merci pour votre generosite <strong><?= htmlspecialchars($_SESSION['user_nom']) ?>!</strong>
                    </div>

                    <?php if ($erreur != '') { ?>
                    <div class="alert alert-danger">
                        <i class="bi bi-exclamation-triangle me-2"></i><?= htmlspecialchars($erreur) ?>
                    </div>
                    <?php } ?>

                    <form method="POST" action="<?= url('/dons/ajouter') ?>">
                        <div class="mb-3">
                            <label for="type" class="form-label">Type de don</label>
                            <select class="form-select" id="type" name="type" required onchange="mettreAJourUniteDon()">
                                <option value="">-- Choisir le type --</option>
                                <option value="nature">En nature</option>
                                <option value="materiaux">En materiaux</option>
                                <option value="argent">En argent</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="nom" class="form-label">Nom du don</label>
                            <input type="text" class="form-control" id="nom" name="nom" placeholder="Ex: Riz, Tole, Argent..." required>
                        </div>
                        <div class="mb-3">
                            <label for="quantite" class="form-label">Quantite</label>
                            <input type="number" class="form-control" id="quantite" name="quantite" step="0.01" min="0.01" placeholder="Ex: 50" required>
                        </div>
                        <div class="mb-3">
                            <label for="unite" class="form-label">Unite</label>
                            <input type="text" class="form-control" id="unite" name="unite" placeholder="Ex: kg, litre, piece, Ar" required>
                        </div>
                        <div class="mb-3">
                            <label for="ville_id" class="form-label">Ville - Region <small class="text-muted">(facultatif)</small></label>
                            <select class="form-select" id="ville_id" name="ville_id">
                                <option value="">-- Aucune ville (facultatif) --</option>
                                <?php foreach ($villes as $ville) { ?>
                                <option value="<?= $ville['id'] ?>"><?= htmlspecialchars($ville['nom']) ?> (<?= htmlspecialchars($ville['region']) ?>)</option>
                                <?php } ?>
                            </select>
                        </div>
                        <div class="d-flex justify-content-between">
                            <a href="<?= url('/dons') ?>" class="btn btn-secondary"><i class="bi bi-arrow-left me-2"></i>Retour</a>
                            <button type="submit" class="btn btn-primary-custom"><i class="bi bi-check-circle me-2"></i>Enregistrer le don</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function mettreAJourUniteDon() {
    var type = document.getElementById('type').value;
    var unite = document.getElementById('unite');
    if (type == 'argent') {
        unite.value = 'Ar';
    } else {
        unite.value = '';
    }
}
</script>
