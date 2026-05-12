<!-- Header page -->
<div class="d-flex align-items-center justify-content-between mb-4 flex-wrap gap-3">
    <div>
        <h2 class="fw-bold mb-1">Catalogue</h2>
        <p class="text-muted mb-0">
            <?= count($books) ?> livre(s)
            <?= !empty($query) ? 'pour "' . htmlspecialchars($query) . '"' : 'disponibles' ?>
        </p>
    </div>

    <?php if (\Core\Session::get('user_role') === 'admin'): ?>
        <a href="<?= BASE_URL ?>book/create" class="btn btn-primary">
            <i class="fa-solid fa-plus me-2"></i>Ajouter un livre
        </a>
    <?php endif; ?>
</div>

<!-- Recherche + filtre catégorie -->
<div class="card mb-4 p-3">
    <form action="<?= BASE_URL ?>book/search" method="GET"
        class="d-flex gap-2 flex-wrap align-items-center">
        <input type="text" name="q" class="form-control"
            style="max-width:300px"
            placeholder="Rechercher un titre, auteur..."
            value="<?= htmlspecialchars($query ?? '') ?>">

        <select name="category" class="form-select" style="max-width:200px">
            <option value="">Toutes les catégories</option>
            <?php foreach ($categories as $cat): ?>
                <option value="<?= $cat["category_id"] ?>"
                    <?= ($activeCategoryId ?? 0) == $cat["category_id"] ? 'selected' : '' ?>>
                    <?= htmlspecialchars($cat["name"]) . " (" . htmlspecialchars($cat["book_count"]) . ")"?>
                </option>
            <?php endforeach; ?>
        </select>

        <button type="submit" class="btn btn-outline-primary">
            <i class="fa-solid fa-search"></i>
        </button>

        <?php if (!empty($query) || !empty($activeCategoryId)): ?>
            <a href="<?= BASE_URL ?>book" class="btn btn-outline-secondary">
                <i class="fa-solid fa-xmark"></i> Réinitialiser
            </a>
        <?php endif; ?>
    </form>
</div>

<!-- Grille livres -->
<?php if (empty($books)): ?>
    <div class="text-center py-5">
        <i class="fa-solid fa-book-open text-muted" style="font-size:3rem"></i>
        <p class="text-muted mt-3">Aucun livre trouvé.</p>
        <a href="<?= BASE_URL ?>book" class="btn btn-outline-primary btn-sm">
            Voir tout le catalogue
        </a>
    </div>
<?php else: ?>
    <div class="row g-4">
        <?php foreach ($books as $book): ?>
            <div class="col-sm-6 col-md-4 col-lg-3">
                <div class="card h-100">
                    <!-- Cover -->
                    <div style="height:180px;background:#EEF2FF;display:flex;
                            align-items:center;justify-content:center;
                            border-radius:16px 16px 0 0">
                        <?php if ($book["cover"]): ?>
                            <img src="<?= htmlspecialchars($book["cover"]) ?>"
                                alt="<?= htmlspecialchars($book["title"]) ?>"
                                style="width:100%;height:100%;object-fit:cover;border-radius:16px 16px 0 0">
                        <?php else: ?>
                            <i class="fa-solid fa-book" style="font-size:3rem;color:#4F46E5;opacity:.4"></i>
                        <?php endif; ?>
                    </div>

                    <div class="card-body d-flex flex-column">
                        <h6 class="fw-bold mb-1 lh-sm">
                            <?= htmlspecialchars($book["title"]) ?>
                        </h6>
                        <p class="text-muted mb-2" style="font-size:.8rem">
                            <?= htmlspecialchars($book["author"]) ?>
                        </p>

                        <div class="mt-auto">
                            <div class="mt-3">
                                <?php if ($book["stock"] > 0): ?>
                                    <span class="badge-available">
                                        <i class="fa-solid fa-check me-1"></i>Disponible — <?= $book["stock"] ?> ex.
                                    </span>
                                <?php else: ?>
                                    <span class="badge-unavailable">
                                        <i class="fa-solid fa-xmark me-1"></i>Indisponible
                                    </span>
                                <?php endif; ?>
                            </div>

                            <a href="<?= BASE_URL ?>book/show/<?= $book["book_id"] ?>"
                                class="btn btn-outline-primary btn-sm w-100 mt-4">
                                Voir le détail
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>