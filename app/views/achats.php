<div class="container mt-4">
    <div class="page-header">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h2><i class="bi bi-cart-check me-2"></i>Achats</h2>
                <p class="text-muted">Liste des achats effectues avec les dons en argent</p>
            </div>
            <a href="<?= url('/achats/ajouter') ?>" class="btn btn-primary-custom">
                <i class="bi bi-plus-circle me-2"></i>Nouvel achat
            </a>
        </div>
    </div>

    <div class="card card-custom mb-4">
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <label class="form-label fw-bold">Filtrer par ville :</label>
                    <select class="form-select" id="filtre-ville-achat" onchange="filtrerAchats()">
                        <option value="toutes">Toutes les villes</option>
                        <?php foreach ($villes as $ville) { ?>
                        <option value="<?= htmlspecialchars($ville['nom']) ?>"><?= htmlspecialchars($ville['nom']) ?> (<?= htmlspecialchars($ville['region']) ?>)</option>
                        <?php } ?>
                    </select>
                </div>
            </div>
        </div>
    </div>

    <div class="card card-custom">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-custom">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Ville</th>
                            <th>Type</th>
                            <th>Besoin</th>
                            <th>Quantite</th>
                            <th>Prix unitaire</th>
                            <th>Montant total</th>
                            <th>Date</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $i = 1; ?>
                        <?php foreach ($achats as $achat) { ?>
                        <?php
                            $type_badge = 'badge-nature';
                            $type_label = 'Nature';
                            if ($achat['besoin_type'] == 'materiaux') {
                                $type_badge = 'badge-materiaux';
                                $type_label = 'Materiaux';
                            }
                        ?>
                        <tr class="achat-row" data-ville="<?= htmlspecialchars($achat['ville_nom']) ?>">
                            <td><?= $i ?></td>
                            <td><strong><?= htmlspecialchars($achat['ville_nom']) ?></strong></td>
                            <td><span class="badge <?= $type_badge ?>"><?= $type_label ?></span></td>
                            <td><?= htmlspecialchars($achat['besoin_nom']) ?></td>
                            <td><?= number_format($achat['quantite'], 0, ',', ' ') ?> <?= htmlspecialchars($achat['unite']) ?></td>
                            <td><?= number_format($achat['prix_unitaire'], 0, ',', ' ') ?> Ar</td>
                            <td><strong><?= number_format($achat['montant_total'], 0, ',', ' ') ?> Ar</strong></td>
                            <td><?= date('d/m/Y H:i', strtotime($achat['date_achat'])) ?></td>
                            <td>
                                <a href="<?= url('/achats/supprimer/' . $achat['id']) ?>" class="btn btn-sm btn-danger" title="Supprimer" onclick="return confirm('Etes-vous sur de vouloir supprimer cet achat ?')">
                                    <i class="bi bi-trash-fill"></i>
                                </a>
                            </td>
                        </tr>
                        <?php $i++; ?>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script>
function filtrerAchats() {
    var ville = document.getElementById('filtre-ville-achat').value;
    var rows = document.getElementsByClassName('achat-row');

    for (var i = 0; i < rows.length; i++) {
        var row = rows[i];
        var rowVille = row.getAttribute('data-ville');

        if (ville == 'toutes' || rowVille == ville) {
            row.style.display = '';
        } else {
            row.style.display = 'none';
        }
    }
}
</script>
