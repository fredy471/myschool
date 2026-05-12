<div class="d-flex align-items-center justify-content-between mb-4">
    <div>
        <h2 class="fw-bold mb-1">Mes emprunts</h2>
        <p class="text-muted mb-0"><?= count($borrows) ?> emprunt(s)</p>
    </div>
    <a href="<?= BASE_URL ?>book" class="btn btn-outline-primary btn-sm">
        <i class="fa-solid fa-book me-2"></i>Catalogue
    </a>
</div>

<?php if (empty($borrows)): ?>
    <div class="card text-center py-5">
        <i class="fa-solid fa-book-open text-muted" style="font-size:3rem"></i>
        <p class="text-muted mt-3">Vous n'avez aucun emprunt pour l'instant.</p>
        <a href="<?= BASE_URL ?>book" class="btn btn-primary btn-sm mx-auto" style="width:fit-content">
            Parcourir le catalogue
        </a>
    </div>
<?php else: ?>
    <div class="card">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead style="background:#F8FAFC">
                    <tr>
                        <th style="font-size:.8rem;font-weight:600;color:#64748B">LIVRE</th>
                        <th style="font-size:.8rem;font-weight:600;color:#64748B">EMPRUNTÉ LE</th>
                        <th style="font-size:.8rem;font-weight:600;color:#64748B">À RENDRE</th>
                        <th style="font-size:.8rem;font-weight:600;color:#64748B">STATUT</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($borrows as $borrow): ?>
                    <?php
                        $s = strtolower($borrow['status']);
                        $badges = [
                            'en cours'  => 'bg-warning text-dark',
                            'retourné'  => 'bg-success',
                            'en retard' => 'bg-danger',
                        ];
                        $class = $badges[$s] ?? 'bg-secondary';
                    ?>
                    <tr>
                        <td>
                            <p class="fw-semibold mb-0" style="font-size:.9rem">
                                <?= htmlspecialchars($borrow['title']) ?>
                            </p>
                            <small class="text-muted"><?= htmlspecialchars($borrow['author']) ?></small>
                        </td>
                        <td style="font-size:.875rem">
                            <?= date('d/m/Y', strtotime($borrow['borrowed_at'])) ?>
                        </td>
                        <td style="font-size:.875rem">
                            <?= $borrow['due_date'] ? date('d/m/Y', strtotime($borrow['due_date'])) : '—' ?>
                        </td>
                        <td>
                            <span class="badge <?= $class ?>" style="font-size:.75rem">
                                <?= ucfirst($borrow['status']) ?>
                            </span>
                        </td>
                        <td>
                            <?php if ($s === 'en cours' || $s === 'en retard'): ?>
                            <form action="<?= BASE_URL ?>borrow/return/<?= $borrow['borrow_id'] ?>"
                                  method="POST">
                                <button type="submit"
                                        class="btn btn-outline-success btn-sm"
                                        onclick="return confirm('Confirmer le retour ?')">
                                    <i class="fa-solid fa-rotate-left me-1"></i>Retourner
                                </button>
                            </form>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
<?php endif; ?>
