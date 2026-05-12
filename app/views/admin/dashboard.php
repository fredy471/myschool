<div class="d-flex align-items-center justify-content-between mb-4">
    <h2 class="fw-bold mb-0">Dashboard Admin</h2>
</div>

<!-- Stats -->
<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="card p-4">
            <div class="d-flex align-items-center gap-3">
                <div style="width:48px;height:48px;border-radius:12px;background:#EEF2FF;
                            display:flex;align-items:center;justify-content:center">
                    <i class="fa-solid fa-book" style="color:#4F46E5"></i>
                </div>
                <div>
                    <p class="text-muted mb-0" style="font-size:.8rem">Total livres</p>
                    <h3 class="fw-bold mb-0"><?= $totalBooks ?></h3>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card p-4">
            <div class="d-flex align-items-center gap-3">
                <div style="width:48px;height:48px;border-radius:12px;background:#F0FDF4;
                            display:flex;align-items:center;justify-content:center">
                    <i class="fa-solid fa-users" style="color:#16A34A"></i>
                </div>
                <div>
                    <p class="text-muted mb-0" style="font-size:.8rem">Utilisateurs</p>
                    <h3 class="fw-bold mb-0"><?= $totalUsers ?></h3>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card p-4">
            <div class="d-flex align-items-center gap-3">
                <div style="width:48px;height:48px;border-radius:12px;background:#FFF7ED;
                            display:flex;align-items:center;justify-content:center">
                    <i class="fa-solid fa-clock-rotate-left" style="color:#EA580C"></i>
                </div>
                <div>
                    <p class="text-muted mb-0" style="font-size:.8rem">Emprunts total</p>
                    <h3 class="fw-bold mb-0"><?= $totalBorrows ?></h3>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Emprunts en retard -->
<?php if (!empty($lateBorrows)): ?>
<div class="card mb-4">
    <div class="card-header p-3">
        <h6 class="fw-bold mb-0 text-danger">
            <i class="fa-solid fa-triangle-exclamation me-2"></i>
            Emprunts en retard (<?= count($lateBorrows) ?>)
        </h6>
    </div>
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead style="background:#FFF7F7">
                <tr>
                    <th style="font-size:.8rem;color:#64748B">LIVRE</th>
                    <th style="font-size:.8rem;color:#64748B">UTILISATEUR</th>
                    <th style="font-size:.8rem;color:#64748B">DÛ LE</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($lateBorrows as $borrow): ?>
                <tr>
                    <td style="font-size:.875rem"><?= htmlspecialchars($borrow->title) ?></td>
                    <td style="font-size:.875rem"><?= htmlspecialchars($borrow->user_name) ?></td>
                    <td>
                        <span class="badge bg-danger" style="font-size:.75rem">
                            <?= date('d/m/Y', strtotime($borrow->due_date)) ?>
                        </span>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?php endif; ?>

<!-- Emprunts récents -->
<div class="card">
    <div class="card-header p-3 d-flex justify-content-between align-items-center">
        <h6 class="fw-bold mb-0">
            <i class="fa-solid fa-clock me-2 text-primary"></i>Emprunts récents
        </h6>
        <a href="<?= BASE_URL ?>admin/borrows" class="btn btn-outline-primary btn-sm">
            Voir tout
        </a>
    </div>
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead style="background:#F8FAFC">
                <tr>
                    <th style="font-size:.8rem;color:#64748B">LIVRE</th>
                    <th style="font-size:.8rem;color:#64748B">UTILISATEUR</th>
                    <th style="font-size:.8rem;color:#64748B">DATE</th>
                    <th style="font-size:.8rem;color:#64748B">STATUT</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($recentBorrows as $borrow): ?>
                <?php
                $badges = [
                    'en cours'  => 'bg-warning text-dark',
                    'retourné'  => 'bg-success',
                    'en retard' => 'bg-danger',
                ];
                $class = $badges[$borrow->status] ?? 'bg-secondary';
                ?>
                <tr>
                    <td style="font-size:.875rem"><?= htmlspecialchars($borrow->title) ?></td>
                    <td style="font-size:.875rem"><?= htmlspecialchars($borrow->user_name) ?></td>
                    <td style="font-size:.875rem">
                        <?= date('d/m/Y', strtotime($borrow->borrowed_at)) ?>
                    </td>
                    <td>
                        <span class="badge <?= $class ?>" style="font-size:.75rem">
                            <?= ucfirst($borrow->status) ?>
                        </span>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>