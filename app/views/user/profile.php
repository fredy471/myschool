<div class="row g-4">

    <!-- Infos user -->
    <div class="col-md-4">
        <div class="card p-4 text-center">
            <div style="width:72px;height:72px;border-radius:50%;background:#EEF2FF;
                        display:flex;align-items:center;justify-content:center;margin:0 auto 1rem">
                <i class="fa-solid fa-user" style="font-size:1.75rem;color:#4F46E5"></i>
            </div>
            <h5 class="fw-bold mb-1"><?= htmlspecialchars($user["name"]) ?></h5>
            <p class="text-muted mb-3" style="font-size:.875rem"><?= htmlspecialchars($user["email"]) ?></p>
            <span class="badge <?= $user["role"] === 'admin' ? 'bg-danger' : 'bg-primary' ?> mb-3">
                <?= $user["role"] === 'admin' ? 'Administrateur' : 'Membre' ?>
            </span>
            <a href="<?= BASE_URL ?>user/edit" class="btn btn-outline-primary btn-sm">
                <i class="fa-solid fa-pen me-2"></i>Modifier le profil
            </a>
        </div>
    </div>

    <!-- Emprunts -->
    <div class="col-md-8">
        <div class="card">
            <div class="card-header p-3">
                <h5 class="fw-bold mb-0">
                    <i class="fa-solid fa-clock-rotate-left me-2 text-primary"></i>
                    Mes emprunts (<?= count($borrows) ?>)
                </h5>
            </div>
            <div class="card-body p-0">
                <?php if (empty($borrows)): ?>
                    <div class="text-center py-5">
                        <i class="fa-solid fa-book-open text-muted" style="font-size:2.5rem"></i>
                        <p class="text-muted mt-2">Aucun emprunt en cours.</p>
                        <a href="<?= BASE_URL ?>book" class="btn btn-primary btn-sm">
                            Parcourir le catalogue
                        </a>
                    </div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead style="background:#F8FAFC">
                                <tr>
                                    <th style="font-size:.8rem;font-weight:600;color:#64748B">LIVRE</th>
                                    <th style="font-size:.8rem;font-weight:600;color:#64748B">RETOUR AVANT</th>
                                    <th style="font-size:.8rem;font-weight:600;color:#64748B">STATUT</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($borrows as $borrow): ?>
                                <tr>
                                    <td>
                                        <p class="fw-semibold mb-0" style="font-size:.9rem">
                                            <?= htmlspecialchars($borrow["title"]) ?>
                                        </p>
                                        <small class="text-muted">
                                            <?= htmlspecialchars($borrow["author"]) ?>
                                        </small>
                                    </td>
                                    <td style="font-size:.875rem">
                                        <?= date('d/m/Y', strtotime($borrow["due_date"])) ?>
                                    </td>
                                    <td>
                                        <?php
                                        $badges = [
                                            'en cours'  => 'bg-warning text-dark',
                                            'retourné'  => 'bg-success',
                                            'en retard' => 'bg-danger',
                                        ];
                                        $class = $badges[$borrow["status"]] ?? 'bg-secondary';
                                        ?>
                                        <span class="badge <?= $class ?>" style="font-size:.75rem">
                                            <?= ucfirst($borrow["status"]) ?>
                                        </span>
                                    </td>
                                    <td>
                                        <?php if ($borrow["status"] === 'en cours'): ?>
                                        <form action="<?= BASE_URL ?>borrow/return/<?= $borrow["borrow_id"] ?>"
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
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>