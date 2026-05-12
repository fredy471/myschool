<div class="row justify-content-center">
    <div class="col-lg-7">
        <div class="card p-4">
            <h4 class="fw-bold mb-4">
                <i class="fa-solid fa-plus me-2 text-primary"></i>Ajouter un livre
            </h4>

            <form action="<?= BASE_URL ?>book/store" method="POST">

                <div class="row g-3">

                    <div class="col-12">
                        <label class="form-label fw-semibold" style="font-size:.85rem">Titre *</label>
                        <input type="text" name="title" class="form-control"
                               placeholder="Titre du livre" required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold" style="font-size:.85rem">Auteur *</label>
                        <input type="text" name="author" class="form-control"
                               placeholder="Nom de l'auteur" required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold" style="font-size:.85rem">ISBN</label>
                        <input type="text" name="isbn" class="form-control"
                               placeholder="978-XXXXXXXXXX">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold" style="font-size:.85rem">Catégorie</label>
                        <select name="category_id" class="form-select">
                            <option value="">Sans catégorie</option>
                            <?php foreach ($categories as $cat): ?>
                                <option value="<?= $cat->id ?>">
                                    <?= htmlspecialchars($cat->name) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold" style="font-size:.85rem">Stock *</label>
                        <input type="number" name="stock" class="form-control"
                               value="1" min="0" required>
                    </div>

                    <div class="col-12">
                        <label class="form-label fw-semibold" style="font-size:.85rem">Description</label>
                        <textarea name="description" class="form-control" rows="4"
                                  placeholder="Description du livre..."></textarea>
                    </div>

                    <div class="col-12 d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="fa-solid fa-save me-2"></i>Enregistrer
                        </button>
                        <a href="<?= BASE_URL ?>book" class="btn btn-outline-secondary">
                            Annuler
                        </a>
                    </div>

                </div>
            </form>
        </div>
    </div>
</div>