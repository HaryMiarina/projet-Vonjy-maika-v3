<div class="container mt-4">
    <div class="page-header">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
            <div>
                <h2><i class="bi bi-list-check me-2"></i>Besoins des sinistres</h2>
                <p class="text-muted">Liste de tous les besoins enregistres par ville</p>
            </div>
            <div class="d-flex gap-2 flex-wrap">
                <?php if (isset($_SESSION['user_role']) && $_SESSION['user_role'] == 'admin') { ?>
                <a href="<?= url('/besoins/reinitialiser') ?>" class="btn btn-warning" onclick="return confirm('Etes-vous sur ? Cela va reinitialiser tous les besoins et dons aux valeurs par defaut.')">
                    <i class="bi bi-arrow-counterclockwise me-2"></i>Reinitialiser
                </a>
                <a href="<?= url('/besoins/ajouter') ?>" class="btn btn-primary-custom">
                    <i class="bi bi-plus-circle me-2"></i>Ajouter un besoin
                </a>
                <?php } ?>
            </div>
        </div>
    </div>

    <div class="card card-custom mb-4">
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <label class="form-label fw-bold">Filtrer par ville :</label>
                    <select class="form-select" id="filtre-ville" onchange="filtrerBesoins()">
                        <option value="toutes">Toutes les villes</option>
                        <?php foreach ($villes as $ville) { ?>
                        <option value="<?= htmlspecialchars($ville['nom']) ?>"
                            <?php if (isset($ville_selectionnee) && $ville_selectionnee == $ville['id']) echo 'selected'; ?>
                        ><?= htmlspecialchars($ville['nom']) ?> (<?= htmlspecialchars($ville['region']) ?>)</option>
                        <?php } ?>
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-bold">Filtrer par type :</label>
                    <select class="form-select" id="filtre-type" onchange="filtrerBesoins()">
                        <option value="tous">Tous les types</option>
                        <option value="nature">En nature</option>
                        <option value="materiaux">En materiaux</option>
                        <option value="argent">En argent</option>
                    </select>
                </div>
            </div>
        </div>
    </div>

    <div class="card card-custom">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-custom" id="table-besoins">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Ordre</th>
                            <th>Date</th>
                            <th>Ville</th>
                            <th>Type</th>
                            <th>Besoin</th>
                            <th>Prix unitaire</th>
                            <th>Quantite necessaire</th>
                            <th>Deja distribue</th>
                            <th>Reste</th>
                            <th>Progression</th>
                            <?php if (isset($_SESSION['user_role']) && $_SESSION['user_role'] == 'admin') { ?>
                            <th>Actions</th>
                            <?php } ?>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $i = 1; ?>
                        <?php foreach ($besoins as $besoin) { ?>
                        <?php
                            $reste = $besoin['quantite'] - $besoin['total_distribue'];
                            $pourcentage = 0;
                            if ($besoin['quantite'] > 0) {
                                $pourcentage = round(($besoin['total_distribue'] / $besoin['quantite']) * 100, 1);
                            }
                            $pourcentage_affiche = min(100, $pourcentage);

                            $type_badge = 'badge-nature';
                            $type_label = 'Nature';
                            if ($besoin['type'] == 'materiaux') {
                                $type_badge = 'badge-materiaux';
                                $type_label = 'Materiaux';
                            } else if ($besoin['type'] == 'argent') {
                                $type_badge = 'badge-argent';
                                $type_label = 'Argent';
                            }

                            $prix_affiche = '';
                            if ($besoin['type'] != 'argent' && isset($besoin['prix_unitaire']) && $besoin['prix_unitaire'] > 0) {
                                $prix_affiche = number_format($besoin['prix_unitaire'], 0, ',', ' ') . ' Ar/' . htmlspecialchars($besoin['unite']);
                            } else if ($besoin['type'] == 'argent') {
                                $prix_affiche = '-';
                            } else {
                                $prix_affiche = 'Non defini';
                            }
                        ?>
                        <tr class="besoin-row" data-ville="<?= htmlspecialchars($besoin['ville_nom']) ?>" data-type="<?= htmlspecialchars($besoin['type']) ?>">
                            <td><?= $i ?></td>
                            <td><?= intval($besoin['ordre']) ?></td>
                            <td>
                                <?php if (!empty($besoin['date_besoin'])) { ?>
                                    <?= date('d/m/Y', strtotime($besoin['date_besoin'])) ?>
                                <?php } else { ?>
                                    -
                                <?php } ?>
                            </td>
                            <td><strong><?= htmlspecialchars($besoin['ville_nom']) ?></strong></td>
                            <td><span class="badge <?= $type_badge ?>"><?= $type_label ?></span></td>
                            <td><?= htmlspecialchars($besoin['nom']) ?></td>
                            <td><?= $prix_affiche ?></td>
                            <td><?= number_format($besoin['quantite'], 0, ',', ' ') ?> <?= htmlspecialchars($besoin['unite']) ?></td>
                            <td><?= number_format($besoin['total_distribue'], 0, ',', ' ') ?> <?= htmlspecialchars($besoin['unite']) ?></td>
                            <td><?= number_format($reste, 0, ',', ' ') ?> <?= htmlspecialchars($besoin['unite']) ?></td>
                            <td>
                                <div class="progress progress-custom">
                                    <div class="progress-bar progress-bar-custom" role="progressbar" style="width: <?= $pourcentage_affiche ?>%"><?= $pourcentage_affiche ?>%</div>
                                </div>
                            </td>
                            <?php if (isset($_SESSION['user_role']) && $_SESSION['user_role'] == 'admin') { ?>
                            <td>
                                <a href="<?= url('/besoins/supprimer/' . $besoin['id']) ?>" class="btn btn-sm btn-danger" title="Supprimer" onclick="return confirm('Etes-vous sur de vouloir supprimer ce besoin ?')">
                                    <i class="bi bi-trash-fill"></i>
                                </a>
                            </td>
                            <?php } ?>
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
document.addEventListener('DOMContentLoaded', function() {
    var filtre = document.getElementById('filtre-ville');
    if (filtre.value != 'toutes') {
        filtrerBesoins();
    }
});

function filtrerBesoins() {
    var ville = document.getElementById('filtre-ville').value;
    var type = document.getElementById('filtre-type').value;
    var rows = document.getElementsByClassName('besoin-row');

    for (var i = 0; i < rows.length; i++) {
        var row = rows[i];
        var rowVille = row.getAttribute('data-ville');
        var rowType = row.getAttribute('data-type');

        var afficher = true;

        if (ville != 'toutes' && rowVille != ville) {
            afficher = false;
        }
        if (type != 'tous' && rowType != type) {
            afficher = false;
        }

        if (afficher) {
            row.style.display = '';
        } else {
            row.style.display = 'none';
        }
    }
}
</script>
