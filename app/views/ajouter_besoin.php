<div class="container mt-4">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card card-custom">
                <div class="card-header card-header-custom">
                    <h4 class="mb-0"><i class="bi bi-plus-circle me-2"></i>Ajouter un besoin</h4>
                </div>
                <div class="card-body">
                    <?php if ($erreur != '') { ?>
                    <div class="alert alert-danger">
                        <i class="bi bi-exclamation-triangle me-2"></i><?= htmlspecialchars($erreur) ?>
                    </div>
                    <?php } ?>

                    <form method="POST" action="<?= url('/besoins/ajouter') ?>">
                        <div class="mb-3">
                            <label for="ville_id" class="form-label">Ville</label>
                            <select class="form-select" id="ville_id" name="ville_id" required>
                                <option value="">-- Choisir une ville --</option>
                                <?php foreach ($villes as $ville) { ?>
                                <option value="<?= $ville['id'] ?>"><?= htmlspecialchars($ville['nom']) ?> (<?= htmlspecialchars($ville['region']) ?>)</option>
                                <?php } ?>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="type" class="form-label">Type de besoin</label>
                            <select class="form-select" id="type" name="type" required onchange="mettreAJourUnite()">
                                <option value="">-- Choisir le type --</option>
                                <option value="nature">En nature</option>
                                <option value="materiaux">En materiaux</option>
                                <option value="argent">En argent</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="nom" class="form-label">Nom du besoin</label>
                            <input type="text" class="form-control" id="nom" name="nom" placeholder="Ex: Riz, Tole, Argent..." required>
                        </div>
                        <div class="mb-3">
                            <label for="ordre" class="form-label">Ordre (optionnel)</label>
                            <input type="number" class="form-control" id="ordre" name="ordre" min="0" step="1" placeholder="Ex: 5">
                        </div>
                        <div class="mb-3">
                            <label for="date_besoin" class="form-label">Date du besoin</label>
                            <input type="date" class="form-control" id="date_besoin" name="date_besoin" value="<?= date('Y-m-d') ?>" required>
                        </div>
                        <div class="mb-3">
                            <label for="quantite" class="form-label">Quantite</label>
                            <input type="number" class="form-control" id="quantite" name="quantite" step="0.01" min="0.01" placeholder="Ex: 100" required>
                        </div>
                        <div class="mb-3">
                            <label for="unite" class="form-label">Unite</label>
                            <input type="text" class="form-control" id="unite" name="unite" placeholder="Ex: kg, litre, piece, Ar" required>
                        </div>
                        <div class="mb-3" id="prix-unitaire-bloc" style="display:none;">
                            <label for="prix_unitaire" class="form-label">Prix unitaire (Ar)</label>
                            <input type="number" class="form-control" id="prix_unitaire" name="prix_unitaire" step="0.01" min="0.01" placeholder="Ex: 2500">
                        </div>
                        <div class="d-flex justify-content-between">
                            <a href="<?= url('/besoins') ?>" class="btn btn-secondary"><i class="bi bi-arrow-left me-2"></i>Retour</a>
                            <button type="submit" class="btn btn-primary-custom"><i class="bi bi-check-circle me-2"></i>Enregistrer</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function mettreAJourUnite() {
    var type = document.getElementById('type').value;
    var unite = document.getElementById('unite');
    var prixBloc = document.getElementById('prix-unitaire-bloc');
    var prixInput = document.getElementById('prix_unitaire');

    if (type == 'argent') {
        unite.value = 'Ar';
        prixBloc.style.display = 'none';
        prixInput.required = false;
        prixInput.value = '';
    } else if (type == 'nature' || type == 'materiaux') {
        unite.value = '';
        prixBloc.style.display = 'block';
        prixInput.required = true;
    } else {
        unite.value = '';
        prixBloc.style.display = 'none';
        prixInput.required = false;
        prixInput.value = '';
    }
}
</script>
