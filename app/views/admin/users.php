<div class="d-flex align-items-center justify-content-between mb-4">
    <div>
        <h2 class="fw-bold mb-1">Utilisateurs</h2>
        <p class="text-muted mb-0"><?= count($users) ?> membre(s) enregistré(s)</p>
    </div>
    <a href="<?= BASE_URL ?>admin" class="btn btn-outline-secondary btn-sm">
        <i class="fa-solid fa-arrow-left me-2"></i>Dashboard
    </a>
</div>

<div class="card">
    <?php if (empty($users)): ?>
        <div class="text-center py-5">
            <i class="fa-solid fa-users text-muted" style="font-size:2.5rem"></i>
            <p class="text-muted mt-3">Aucun utilisateur.</p>
        </div>
    <?php else: ?>
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead style="background:#F8FAFC">
                    <tr>
                        <th style="font-size:.8rem;font-weight:600;color:#64748B">#</th>
                        <th style="font-size:.8rem;font-weight:600;color:#64748B">NOM</th>
                        <th style="font-size:.8rem;font-weight:600;color:#64748B">EMAIL</th>
                        <th style="font-size:.8rem;font-weight:600;color:#64748B">RÔLE</th>
                        <th style="font-size:.8rem;font-weight:600;color:#64748B">INSCRIT LE</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($users as $u): ?>
                    <tr>
                        <td style="font-size:.875rem;color:#94A3B8"><?= $u['user_id'] ?></td>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <div style="width:34px;height:34px;border-radius:50%;background:#EEF2FF;
                                            display:flex;align-items:center;justify-content:center;flex-shrink:0">
                                    <i class="fa-solid fa-user" style="font-size:.75rem;color:#4F46E5"></i>
                                </div>
                                <span class="fw-semibold" style="font-size:.875rem">
                                    <?= htmlspecialchars($u['name']) ?>
                                </span>
                            </div>
                        </td>
                        <td style="font-size:.875rem"><?= htmlspecialchars($u['email']) ?></td>
                        <td>
                            <span class="badge <?= $u['role'] === 'admin' ? 'bg-danger' : 'bg-primary' ?>">
                                <?= $u['role'] === 'admin' ? 'Admin' : 'Membre' ?>
                            </span>
                        </td>
                        <td style="font-size:.875rem">
                            <?= isset($u['created_at']) ? date('d/m/Y', strtotime($u['created_at'])) : '—' ?>
                        </td>
                        <td>
                            <?php if ($u['user_id'] !== \Core\Session::get('user_id')): ?>
                            <form action="<?= BASE_URL ?>admin/deleteUser/<?= $u['user_id'] ?>"
                                  method="POST"
                                  onsubmit="return confirm('Supprimer cet utilisateur ?')">
                                <button type="submit" class="btn btn-outline-danger btn-sm">
                                    <i class="fa-solid fa-trash"></i>
                                </button>
                            </form>
                            <?php else: ?>
                                <span class="text-muted" style="font-size:.75rem">Vous</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>
