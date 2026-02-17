<?php if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] != 'admin') { ?>
<div class="container mt-4">
    <div class="alert alert-danger">
        <i class="bi bi-shield-lock me-2"></i>Acces refuse. Cette page est reservee aux administrateurs.
    </div>
    <a href="<?= url('/') ?>" class="btn btn-primary-custom"><i class="bi bi-house-door me-2"></i>Retour a l'accueil</a>
</div>
<?php } else { ?>
<div class="container mt-4">
    <div class="page-header">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h2>Gestion des Ventes</h2>

                <?php if (isset($_SESSION['success'])): ?>
                    <div class="alert alert-success"><?= $_SESSION['success']; unset($_SESSION['success']); ?></div>
                <?php endif; ?>
                <?php if (isset($_SESSION['erreur_vente'])): ?>
                    <div class="alert alert-danger"><?= $_SESSION['erreur_vente']; unset($_SESSION['erreur_vente']); ?></div>
                <?php endif; ?>

                <h3>Reductions par don</h3>
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Donateur</th>
                            <th>Type</th>
                            <th>Nom</th>
                            <th>Quantite restante</th>
                            <th>Reduction (%)</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($dons as $don): ?>
                        <?php $donateur_nom = $don['donateur_nom'] ?? 'Anonyme'; ?>
                        <tr>
                            <td><?= $don['id'] ?></td>
                            <td><?= htmlspecialchars($donateur_nom) ?></td>
                            <td><?= $don['type'] ?></td>
                            <td><?= htmlspecialchars($don['nom']) ?></td>
                            <td><?= $don['quantite_restante'] ?> <?= $don['unite'] ?></td>
                            <td>
                                <form method="POST" action="<?= url('/ventes/modifier-reduction') ?>" style="display:inline">
                                    <input type="hidden" name="don_id" value="<?= $don['id'] ?>">
                                    <input type="number" name="reduction" value="<?= $don['reduction_pourcent'] ?>" min="0" max="100" step="0.01" style="width:80px">
                            </td>
                            <td>
                                    <button type="submit" class="btn btn-sm btn-primary">Appliquer</button>
                                </form>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>

                <h3>Historique des ventes</h3>
                <p><strong>Total des ventes :</strong> <?= number_format($totalVentes, 0, ',', ' ') ?> Ar</p>
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Don</th>
                            <th>Quantite</th>
                            <th>Prix unitaire</th>
                            <th>Reduction</th>
                            <th>Prix reduit</th>
                            <th>Montant total</th>
                            <th>Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($ventes as $vente): ?>
                        <tr>
                            <td><?= $vente['id'] ?></td>
                            <td><?= htmlspecialchars($vente['don_nom']) ?> (<?= $vente['don_type'] ?>)</td>
                            <td><?= $vente['quantite'] ?></td>
                            <td><?= number_format($vente['prix_unitaire'], 0, ',', ' ') ?> Ar</td>
                            <td><?= $vente['reduction_pourcent'] ?>%</td>
                            <td><?= number_format($vente['prix_reduit'], 0, ',', ' ') ?> Ar</td>
                            <td><?= number_format($vente['montant_total'], 0, ',', ' ') ?> Ar</td>
                            <td><?= $vente['date_vente'] ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>

            </div>
        </div>
    </div>
</div>
<?php } ?>
