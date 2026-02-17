<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-5">
            <div class="auth-card">
                <div class="text-center mb-4">
                    <div class="auth-icon"><i class="bi bi-person-circle"></i></div>
                    <h2 class="auth-title">Connexion</h2>
                    <p class="text-muted">Connectez-vous pour faire un don</p>
                </div>

                <?php if ($erreur != '') { ?>
                <div class="alert alert-danger">
                    <i class="bi bi-exclamation-triangle me-2"></i><?= htmlspecialchars($erreur) ?>
                </div>
                <?php } ?>

                <form method="POST" action="<?= url('/login') ?>">
                    <div class="mb-3">
                        <label for="email" class="form-label">Adresse email</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                            <input type="email" class="form-control" id="email" name="email" placeholder="votre@email.mg" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="mot_de_passe" class="form-label">Mot de passe</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-lock"></i></span>
                            <input type="password" class="form-control" id="mot_de_passe" name="mot_de_passe" placeholder="Votre mot de passe" required>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary-custom w-100 mt-3">
                        <i class="bi bi-box-arrow-in-right me-2"></i>Se connecter
                    </button>
                </form>

                <div class="text-center mt-4">
                    <p>Pas encore de compte ? <a href="<?= url('/inscription') ?>" class="link-custom">Inscrivez-vous</a></p>
                </div>
            </div>
        </div>
    </div>
</div>
