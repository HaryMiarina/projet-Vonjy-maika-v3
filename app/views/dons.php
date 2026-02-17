<div class="container mt-4">
    <div class="page-header">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
            <div>
                <h2><i class="bi bi-gift me-2"></i>Liste des dons</h2>
                <p class="text-muted">Tous les dons enregistres</p>
            </div>
            <div class="d-flex gap-2 flex-wrap">
                <?php if (isset($_SESSION['user_role']) && $_SESSION['user_role'] == 'admin') { ?>
                <a href="<?= url('/dons/reinitialiser') ?>" class="btn btn-warning" onclick="return confirm('Etes-vous sur ? Cela va reinitialiser tous les dons et besoins aux 10 valeurs par defaut.')">
                    <i class="bi bi-arrow-counterclockwise me-2"></i>Reinitialiser
                </a>
                <?php } ?>
                <a href="<?= url('/dons/ajouter') ?>" class="btn btn-primary-custom">
                    <i class="bi bi-plus-circle me-2"></i>Faire un don
                </a>
            </div>
        </div>
    </div>

    <?php if (isset($_SESSION['erreur_don']) && $_SESSION['erreur_don'] != '') { ?>
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <i class="bi bi-exclamation-triangle me-2"></i><?= htmlspecialchars($_SESSION['erreur_don']) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    <?php unset($_SESSION['erreur_don']); ?>
    <?php } ?>

    <div class="card card-custom">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-custom">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Donateur</th>
                            <th>Type</th>
                            <th>Nom</th>
                            <th>Ville - Region</th>
                            <th>Quantite totale</th>
                            <th>Quantite restante</th>
                            <th>Date</th>
                            <?php if (isset($_SESSION['user_role']) && $_SESSION['user_role'] == 'admin') { ?>
                            <th>Actions</th>
                            <?php } ?>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $i = 1; ?>
                        <?php foreach ($dons as $don) { ?>
                        <?php
                            $type_badge = 'badge-nature';
                            $type_label = 'Nature';
                            if ($don['type'] == 'materiaux') {
                                $type_badge = 'badge-materiaux';
                                $type_label = 'Materiaux';
                            } else if ($don['type'] == 'argent') {
                                $type_badge = 'badge-argent';
                                $type_label = 'Argent';
                            }
                        ?>
                        <tr>
                            <td><?= $i ?></td>
                            <td>
                                <i class="bi bi-person me-1"></i>
                                <?php if (isset($don['donateur_nom']) && $don['donateur_nom'] != '') { ?>
                                    <?= htmlspecialchars($don['donateur_nom']) ?>
                                <?php } else { ?>
                                    <em>Anonyme</em>
                                <?php } ?>
                            </td>
                            <td><span class="badge <?= $type_badge ?>"><?= $type_label ?></span></td>
                            <td><?= htmlspecialchars($don['nom']) ?></td>
                            <td>
                                <?php if (isset($don['ville_nom']) && $don['ville_nom'] != '') { ?>
                                    <i class="bi bi-geo-alt me-1"></i><?= htmlspecialchars($don['ville_nom']) ?> - <?= htmlspecialchars($don['ville_region']) ?>
                                <?php } else { ?>
                                    <em class="text-muted">Non specifie</em>
                                <?php } ?>
                            </td>
                            <td><?= number_format($don['quantite'], 0, ',', ' ') ?> <?= htmlspecialchars($don['unite']) ?></td>
                            <td>
                                <?php
                                    $restant = $don['quantite_restante'];
                                    if ($restant > 0) {
                                        echo '<span class="text-success fw-bold">' . number_format($restant, 0, ',', ' ') . ' ' . htmlspecialchars($don['unite']) . '</span>';
                                    } else {
                                        echo '<span class="text-muted">Entierement utilise</span>';
                                    }
                                ?>
                            </td>
                            <td><?= date('d/m/Y', strtotime($don['date_don'])) ?></td>
                            <?php if (isset($_SESSION['user_role']) && $_SESSION['user_role'] == 'admin') { ?>
                            <td>
                                <div class="d-flex gap-1">
                                    <?php if ($restant > 0) { ?>
                                    <a href="<?= url('/dons/vendre/' . $don['id']) ?>" class="btn btn-sm btn-success" title="Vendre" onclick="return confirm('Voulez-vous vendre ce don (quantite restante: <?= number_format($restant, 0, ',', ' ') ?> <?= htmlspecialchars($don['unite']) ?>) ?')">
                                        <i class="bi bi-cash-coin"></i>
                                    </a>
                                    <?php } ?>
                                    <a href="<?= url('/dons/supprimer/' . $don['id']) ?>" class="btn btn-sm btn-danger" title="Supprimer" onclick="return confirm('Etes-vous sur ?')">
                                        <i class="bi bi-trash-fill"></i>
                                    </a>
                                </div>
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
