<div class="container mt-4">
    <div class="page-header">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
            <div>
                <h2><i class="bi bi-people me-2"></i>Liste des utilisateurs</h2>
                <p class="text-muted">Tous les utilisateurs enregistres dans la table users</p>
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
                            <th>Nom</th>
                            <th>Email</th>
                            <th>Mot de passe</th>
                            <th>Role</th>
                            <th>Inscription</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $i = 1; ?>
                        <?php foreach ($users as $user) { ?>
                        <tr>
                            <td><?= $i ?></td>
                            <td><?= htmlspecialchars($user['nom']) ?></td>
                            <td><?= htmlspecialchars($user['email']) ?></td>
                            <td><?= htmlspecialchars($user['mot_de_passe']) ?></td>
                            <td>
                                <?php if ($user['role'] == 'admin') { ?>
                                    <span class="badge bg-warning text-dark">Admin</span>
                                <?php } else { ?>
                                    <span class="badge bg-secondary">Utilisateur</span>
                                <?php } ?>
                            </td>
                            <td>
                                <?php if (isset($user['created_at']) && $user['created_at'] != '') { ?>
                                    <?= date('d/m/Y', strtotime($user['created_at'])) ?>
                                <?php } else { ?>
                                    <em class="text-muted">Non renseigne</em>
                                <?php } ?>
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
