<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="d-flex align-items-center justify-content-between mb-4">
            <h2 class="fw-bold mb-0">Modifier mon profil</h2>
            <a href="<?= BASE_URL ?>user/profile" class="btn btn-outline-secondary btn-sm">
                <i class="fa-solid fa-arrow-left me-2"></i>Retour
            </a>
        </div>

        <div class="card p-4">
            <form action="<?= BASE_URL ?>user/update" method="POST">

                <!-- Nom -->
                <div class="mb-3">
                    <label class="form-label fw-semibold" style="font-size:.875rem">Nom</label>
                    <input type="text"
                           name="name"
                           class="form-control"
                           value="<?= htmlspecialchars($user['name']) ?>"
                           required>
                </div>

                <!-- Email -->
                <div class="mb-3">
                    <label class="form-label fw-semibold" style="font-size:.875rem">Email</label>
                    <input type="email"
                           name="email"
                           class="form-control"
                           value="<?= htmlspecialchars($user['email']) ?>"
                           required>
                </div>

                <hr class="my-4">
                <p class="text-muted mb-3" style="font-size:.85rem">
                    <i class="fa-solid fa-lock me-1"></i>
                    Laissez vide pour conserver le mot de passe actuel.
                </p>

                <!-- Nouveau mot de passe -->
                <div class="mb-3">
                    <label class="form-label fw-semibold" style="font-size:.875rem">
                        Nouveau mot de passe
                    </label>
                    <input type="password"
                           name="password"
                           class="form-control"
                           placeholder="8 caractères minimum"
                           autocomplete="new-password">
                </div>

                <!-- Confirmation -->
                <div class="mb-4">
                    <label class="form-label fw-semibold" style="font-size:.875rem">
                        Confirmer le mot de passe
                    </label>
                    <input type="password"
                           name="confirm"
                           class="form-control"
                           placeholder="Répétez le mot de passe"
                           autocomplete="new-password">
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">
                        <i class="fa-solid fa-floppy-disk me-2"></i>Enregistrer
                    </button>
                    <a href="<?= BASE_URL ?>user/profile" class="btn btn-outline-secondary">
                        Annuler
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>
