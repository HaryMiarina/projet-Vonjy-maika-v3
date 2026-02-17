<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-5">
            <div class="auth-card">
                <div class="text-center mb-4">
                    <div class="auth-icon"><i class="bi bi-person-plus-fill"></i></div>
                    <h2 class="auth-title">Inscription</h2>
                    <p class="text-muted">Creez votre compte pour faire un don</p>
                </div>

                <?php if ($erreur != '') { ?>
                <div class="alert alert-danger">
                    <i class="bi bi-exclamation-triangle me-2"></i><?= htmlspecialchars($erreur) ?>
                </div>
                <?php } ?>

                <form method="POST" action="<?= url('/inscription') ?>">
                    <div class="mb-3">
                        <label for="nom" class="form-label">Nom complet</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-person"></i></span>
                            <input type="text" class="form-control" id="nom" name="nom" placeholder="Votre nom" required>
                        </div>
                    </div>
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
                            <input type="password" class="form-control" id="mot_de_passe" name="mot_de_passe" placeholder="Choisir un mot de passe" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="confirmation" class="form-label">Confirmer le mot de passe</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-lock-fill"></i></span>
                            <input type="password" class="form-control" id="confirmation" name="confirmation" placeholder="Confirmer le mot de passe" required>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary-custom w-100 mt-3">
                        <i class="bi bi-person-plus me-2"></i>S'inscrire
                    </button>
                </form>

                <div class="text-center mt-4">
                    <p>Deja un compte ? <a href="<?= url('/login') ?>" class="link-custom">Connectez-vous</a></p>
                </div>
            </div>
        </div>
    </div>
</div>
