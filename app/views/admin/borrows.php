<div class="d-flex align-items-center justify-content-between mb-4">
    <div>
        <h2 class="fw-bold mb-1">Tous les emprunts</h2>
        <p class="text-muted mb-0"><?= count($borrows) ?> emprunt(s) au total</p>
    </div>
    <a href="<?= BASE_URL ?>admin" class="btn btn-outline-secondary btn-sm">
        <i class="fa-solid fa-arrow-left me-2"></i>Dashboard
    </a>
</div>

<div class="card">
    <?php if (empty($borrows)): ?>
        <div class="text-center py-5">
            <i class="fa-solid fa-clock-rotate-left text-muted" style="font-size:2.5rem"></i>
            <p class="text-muted mt-3">Aucun emprunt enregistré.</p>
        </div>
    <?php else: ?>
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead style="background:#F8FAFC">
                    <tr>
                        <th style="font-size:.8rem;font-weight:600;color:#64748B">LIVRE</th>
                        <th style="font-size:.8rem;font-weight:600;color:#64748B">CATÉGORIE</th>
                        <th style="font-size:.8rem;font-weight:600;color:#64748B">UTILISATEUR</th>
                        <th style="font-size:.8rem;font-weight:600;color:#64748B">EMPRUNTÉ LE</th>
                        <th style="font-size:.8rem;font-weight:600;color:#64748B">À RENDRE</th>
                        <th style="font-size:.8rem;font-weight:600;color:#64748B">STATUT</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($borrows as $borrow): ?>
                    <?php
                        $s = strtolower($borrow['status']);
                        $badges = [
                            'en cours'  => 'bg-warning text-dark',
                            'terminé'   => 'bg-success',
                            'en retard' => 'bg-danger',
                        ];
                        $class = $badges[$s] ?? 'bg-secondary';
                    ?>
                    <tr>
                        <td>
                            <span class="fw-semibold" style="font-size:.875rem">
                                <?= htmlspecialchars($borrow['title']) ?>
                            </span>
                        </td>
                        <td style="font-size:.875rem"><?= htmlspecialchars($borrow['category_name']) ?></td>
                        <td style="font-size:.875rem"><?= htmlspecialchars($borrow['user_name']) ?></td>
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
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>
