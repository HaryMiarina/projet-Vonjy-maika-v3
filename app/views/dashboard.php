<div class="container mt-4">
    <div class="page-header">
        <h2><i class="bi bi-speedometer2 me-2"></i>Tableau de bord</h2>
        <p class="text-muted">Vue d'ensemble des besoins et des dons par ville</p>
    </div>

    <div class="row mb-4">
        <div class="col-12">
            <div class="card card-custom">
                <div class="card-header card-header-custom">
                    <h5 class="mb-0"><i class="bi bi-bar-chart me-2"></i>Progression globale</h5>
                </div>
                <div class="card-body">
                    <?php
                        $grand_total_besoin = 0;
                        $grand_total_distribue = 0;
                        $grand_total_achats = 0;
                        foreach ($donnees_villes as $dv) {
                            $grand_total_besoin = $grand_total_besoin + $dv['total_besoin'];
                            $grand_total_distribue = $grand_total_distribue + $dv['total_distribue'];
                            $grand_total_achats = $grand_total_achats + $dv['total_achats'];
                        }
                        $grand_pourcentage = 0;
                        if ($grand_total_besoin > 0) {
                            $grand_pourcentage = round(($grand_total_distribue / $grand_total_besoin) * 100, 1);
                        }
                        $grand_pourcentage_affiche = min(100, $grand_pourcentage);
                    ?>
                    <div class="text-center mb-3">
                        <h3 class="fw-bold" style="color: #E59D2C;"><?= $grand_pourcentage_affiche ?>% des besoins couverts</h3>
                    </div>
                    <div class="progress progress-custom-large mb-3">
                        <div class="progress-bar progress-bar-custom-large" role="progressbar" style="width: <?= $grand_pourcentage_affiche ?>%">
                            <?= $grand_pourcentage_affiche ?>%
                        </div>
                    </div>
                    <div class="row text-center">
                        <div class="col-md-3">
                            <div class="dashboard-stat">
                                <span class="dashboard-stat-number"><?= count($donnees_villes) ?></span>
                                <span class="dashboard-stat-label">Villes</span>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="dashboard-stat">
                                <span class="dashboard-stat-number"><?= number_format($grand_total_besoin, 0, ',', ' ') ?></span>
                                <span class="dashboard-stat-label">Total besoins (unite mixte)</span>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="dashboard-stat">
                                <span class="dashboard-stat-number"><?= number_format($grand_total_distribue, 0, ',', ' ') ?></span>
                                <span class="dashboard-stat-label">Total distribue</span>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="dashboard-stat">
                                <span class="dashboard-stat-number"><?= number_format($grand_total_achats, 0, ',', ' ') ?> Ar</span>
                                <span class="dashboard-stat-label">Total achats</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php foreach ($donnees_villes as $dv) { ?>
    <div class="card card-custom mb-4">
        <div class="card-header card-header-custom d-flex justify-content-between align-items-center">
            <h5 class="mb-0">
                <i class="bi bi-geo-alt-fill me-2"></i><?= htmlspecialchars($dv['ville']['nom']) ?>
                <small class="text-light ms-2">(<?= htmlspecialchars($dv['ville']['region']) ?>)</small>
            </h5>
            <?php $ville_pourcentage_affiche = min(100, $dv['pourcentage']); ?>
            <span class="badge bg-light text-dark"><?= $ville_pourcentage_affiche ?>% couvert</span>
        </div>
        <div class="card-body">
            <div class="mb-3">
                <div class="d-flex justify-content-between mb-1">
                    <small class="fw-bold">Progression de la ville</small>
                    <small><?= $ville_pourcentage_affiche ?>%</small>
                </div>
                <div class="progress progress-custom">
                    <div class="progress-bar progress-bar-custom" role="progressbar" style="width: <?= $ville_pourcentage_affiche ?>%">
                        <?= $ville_pourcentage_affiche ?>%
                    </div>
                </div>
            </div>

            <div class="row mb-3">
                <div class="col-md-4">
                    <div class="card bg-light">
                        <div class="card-body text-center py-2">
                            <small class="text-muted d-block">Total besoins</small>
                            <strong><?= number_format($dv['total_besoin'], 0, ',', ' ') ?></strong>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card bg-light">
                        <div class="card-body text-center py-2">
                            <small class="text-muted d-block">Total distribue</small>
                            <strong><?= number_format($dv['total_distribue'], 0, ',', ' ') ?></strong>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card bg-light">
                        <div class="card-body text-center py-2">
                            <small class="text-muted d-block"><i class="bi bi-cart-check me-1"></i>Montant achats</small>
                            <strong class="text-primary"><?= number_format($dv['total_achats'], 0, ',', ' ') ?> Ar</strong>
                        </div>
                    </div>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-custom table-sm">
                    <thead>
                        <tr>
                            <th>Type</th>
                            <th>Besoin</th>
                            <th>Date</th>
                            <th>Quantite</th>
                            <th>Distribue</th>
                            <th>Reste</th>
                            <th>Progression</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($dv['besoins'] as $besoin) { ?>
                        <?php
                            $reste = $besoin['quantite'] - $besoin['total_distribue'];
                            $pct = 0;
                            if ($besoin['quantite'] > 0) {
                                $pct = round(($besoin['total_distribue'] / $besoin['quantite']) * 100, 1);
                            }
                            $pct_affiche = min(100, $pct);

                            $type_badge = 'badge-nature';
                            $type_label = 'Nature';
                            if ($besoin['type'] == 'materiaux') {
                                $type_badge = 'badge-materiaux';
                                $type_label = 'Materiaux';
                            } else if ($besoin['type'] == 'argent') {
                                $type_badge = 'badge-argent';
                                $type_label = 'Argent';
                            }
                        ?>
                        <tr>
                            <td><span class="badge <?= $type_badge ?>"><?= $type_label ?></span></td>
                            <td><?= htmlspecialchars($besoin['nom']) ?></td>
                            <td>
                                <?php if (!empty($besoin['date_besoin'])) { ?>
                                    <?= date('d/m/Y', strtotime($besoin['date_besoin'])) ?>
                                <?php } else { ?>
                                    -
                                <?php } ?>
                            </td>
                            <td><?= number_format($besoin['quantite'], 0, ',', ' ') ?> <?= htmlspecialchars($besoin['unite']) ?></td>
                            <td><?= number_format($besoin['total_distribue'], 0, ',', ' ') ?> <?= htmlspecialchars($besoin['unite']) ?></td>
                            <td>
                                <?php if ($reste > 0) { ?>
                                    <span class="text-danger"><?= number_format($reste, 0, ',', ' ') ?> <?= htmlspecialchars($besoin['unite']) ?></span>
                                <?php } else { ?>
                                    <span class="text-success"><i class="bi bi-check-circle"></i> Complet</span>
                                <?php } ?>
                            </td>
                            <td style="width: 200px;">
                                <div class="progress progress-custom">
                                    <div class="progress-bar progress-bar-custom" role="progressbar" style="width: <?= $pct_affiche ?>%"><?= $pct_affiche ?>%</div>
                                </div>
                            </td>
                        </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <?php } ?>
</div>
