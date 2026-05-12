<div class="row g-4">

    <!-- Cover -->
    <div class="col-md-3">
        <div class="card p-3 text-center">
            <div style="height:220px;background:#EEF2FF;border-radius:12px;
                        display:flex;align-items:center;justify-content:center">
                <i class="fa-solid fa-book" style="font-size:4rem;color:#4F46E5;opacity:.4"></i>
            </div>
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
        </div>
    </div>

    <!-- Infos -->
    <div class="col-md-9">
        <div class="card p-4">

            <h2 class="fw-bold mb-1"><?= htmlspecialchars($book["title"]) ?></h2>
            <p class="text-muted mb-3">
                <i class="fa-solid fa-pen-nib me-1"></i>
                <?= htmlspecialchars($book["author"]) ?>
            </p>

            <?php if ($book["isbn"]): ?>
            <p class="mb-2" style="font-size:.875rem">
                <span class="text-muted">ISBN :</span>
                <strong><?= htmlspecialchars($book["isbn"]) ?></strong>
            </p>
            <?php endif; ?>

            <?php if ($book["description"]): ?>
            <p class="text-muted mt-3" style="line-height:1.7">
                <?= htmlspecialchars($book["description"]) ?>
            </p>
            <?php endif; ?>

            <!-- Actions -->
            <div class="d-flex gap-2 mt-4 flex-wrap">

                <?php if (\Core\Session::get('user_id') && $book["stock"] > 0): ?>
                <form action="<?= BASE_URL ?>borrow/create/<?= $book["book_id"] ?>" method="POST">
                    <button type="submit" class="btn btn-primary">
                        <i class="fa-solid fa-hand-holding-heart me-2"></i>Emprunter
                    </button>
                </form>
                <?php elseif (!\Core\Session::get('user_id')): ?>
                <a href="<?= BASE_URL ?>auth/login" class="btn btn-primary">
                    <i class="fa-solid fa-right-to-bracket me-2"></i>
                    Connectez-vous pour emprunter
                </a>
                <?php endif; ?>

                <?php if (\Core\Session::get('user_role') === 'admin'): ?>
                <a href="<?= BASE_URL ?>book/edit/<?= $book["book_id"] ?>"
                   class="btn btn-outline-secondary">
                    <i class="fa-solid fa-pen me-2"></i>Modifier
                </a>
                <form action="<?= BASE_URL ?>book/delete/<?= $book["book_id"] ?>" method="POST"
                      onsubmit="return confirm('Supprimer ce livre ?')">
                    <button type="submit" class="btn btn-outline-danger">
                        <i class="fa-solid fa-trash me-2"></i>Supprimer
                    </button>
                </form>
                <?php endif; ?>

                <a href="<?= BASE_URL ?>book" class="btn btn-outline-secondary">
                    <i class="fa-solid fa-arrow-left me-2"></i>Retour
                </a>
            </div>
        </div>
    </div>
</div>