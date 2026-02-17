<div class="container mt-4">
    <div class="page-header">
        <h2><i class="bi bi-arrow-left-right me-2"></i>Distribution des dons</h2>
        <p class="text-muted">Attribuer les dons aux besoins des sinistres</p>
    </div>

    <div class="card card-custom mb-4">
        <div class="card-header card-header-custom">
            <h5 class="mb-0"><i class="bi bi-plus-circle me-2"></i>Nouvelle distribution</h5>
        </div>
        <div class="card-body">
            <?php if ($erreur != '') { ?>
            <div class="alert alert-danger">
                <i class="bi bi-exclamation-triangle me-2"></i><?= htmlspecialchars($erreur) ?>
            </div>
            <?php } ?>

            <form method="POST" action="<?= url('/distribution/attribuer') ?>">
                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label for="besoin_id" class="form-label">Besoin a satisfaire</label>
                        <select class="form-select" id="besoin_id" name="besoin_id" required>
                            <option value="">-- Choisir un besoin --</option>
                            <?php foreach ($besoins as $besoin) { ?>
                            <?php
                                $reste = $besoin['quantite'] - $besoin['total_distribue'];
                                if ($reste > 0) {
                            ?>
                            <option value="<?= $besoin['id'] ?>">
                                <?= htmlspecialchars($besoin['ville_nom']) ?> - <?= htmlspecialchars($besoin['nom']) ?> (Date: <?= !empty($besoin['date_besoin']) ? date('d/m/Y', strtotime($besoin['date_besoin'])) : '-' ?>, Reste: <?= number_format($reste, 0, ',', ' ') ?> <?= htmlspecialchars($besoin['unite']) ?>)
                            </option>
                            <?php } ?>
                            <?php } ?>
                        </select>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label for="don_id" class="form-label">Don a distribuer</label>
                        <select class="form-select" id="don_id" name="don_id" required>
                            <option value="">-- Choisir un don --</option>
                            <?php foreach ($dons as $don) { ?>
                            <?php
                                $restant = $don['quantite_restante'];
                                if ($restant > 0) {
                                    $donateur_nom = $don['donateur_nom'] ?? 'Anonyme';
                            ?>
                            <option value="<?= $don['id'] ?>">
                                <?= htmlspecialchars($don['nom']) ?> - <?= htmlspecialchars($donateur_nom) ?> (Dispo: <?= number_format($restant, 0, ',', ' ') ?> <?= htmlspecialchars($don['unite']) ?>)
                            </option>
                            <?php } ?>
                            <?php } ?>
                        </select>
                    </div>
                    <div class="col-md-2 mb-3">
                        <label for="quantite" class="form-label">Quantite</label>
                        <input type="number" class="form-control" id="quantite" name="quantite" step="0.01" min="0.01" required>
                    </div>
                    <div class="col-md-2 mb-3 d-flex align-items-end">
                        <button type="submit" class="btn btn-primary-custom w-100">
                            <i class="bi bi-check me-1"></i>Attribuer
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <div class="card card-custom">
        <div class="card-header card-header-custom">
            <h5 class="mb-0"><i class="bi bi-clock-history me-2"></i>Historique des distributions</h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-custom">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Ville</th>
                            <th>Besoin</th>
                            <th>Don de</th>
                            <th>Donateur</th>
                            <th>Quantite</th>
                            <th>Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $i = 1; ?>
                        <?php foreach ($distributions as $dist) { ?>
                        <?php $donateur_nom = $dist['donateur_nom'] ?? 'Anonyme'; ?>
                        <tr>
                            <td><?= $i ?></td>
                            <td><?= htmlspecialchars($dist['ville_nom']) ?></td>
                            <td><?= htmlspecialchars($dist['besoin_nom']) ?></td>
                            <td><?= htmlspecialchars($dist['don_nom']) ?></td>
                            <td><?= htmlspecialchars($donateur_nom) ?></td>
                            <td><?= number_format($dist['quantite'], 0, ',', ' ') ?> <?= htmlspecialchars($dist['unite']) ?></td>
                            <td><?= date('d/m/Y H:i', strtotime($dist['date_distribution'])) ?></td>
                        </tr>
                        <?php $i++; ?>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
