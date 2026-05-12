<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" href="<?= ASSETS_PATH ?>images/logo2.png">
    <title><?= htmlspecialchars($title ?? 'MySchool Library') ?></title>
    <link rel="stylesheet" href="<?= ASSETS_PATH ?>css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="<?= ASSETS_PATH ?>css/style.css">
    <link rel="stylesheet"  href="<?= ASSETS_PATH ?>js/ui.js" defer>
</head>
<body>

<nav class="navbar navbar-expand-lg sticky-top shadow-sm">
    <div class="container">
        <a class="navbar-brand" href="<?= BASE_URL ?>book">
            <img src="<?= ASSETS_PATH ?>images/logo2.png" alt="MySchool Library" style="height:32px">
        </a>
        <button class="navbar-toggler" type="button"
            data-bs-toggle="collapse" data-bs-target="#mainNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse justify-content-end" id="mainNav">
            <ul class="navbar-nav gap-lg-1 align-items-lg-center">
                <li class="nav-item">
                    <a class="nav-link" href="<?= BASE_URL ?>book">
                        <i class="fa-solid fa-books me-1"></i>Catalogue
                    </a>
                </li>

                <?php if (\Core\Session::get('user_id')): ?>

                    <li class="nav-item">
                        <a class="nav-link" href="<?= BASE_URL ?>borrow/index">
                            <i class="fa-solid fa-clock-rotate-left me-1"></i>Mes emprunts
                        </a>
                    </li>

                    <?php if (\Core\Session::get('user_role') === 'admin'): ?>
                    <li class="nav-item">
                        <a class="nav-link" href="<?= BASE_URL ?>admin">
                            <i class="fa-solid fa-gauge me-1"></i>Admin
                        </a>
                    </li>
                    <?php endif; ?>

                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">
                            <i class="fa-solid fa-user-circle me-1"></i>
                            <?= htmlspecialchars(\Core\Session::get('user_name')) ?>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li>
                                <a class="dropdown-item" href="<?= BASE_URL ?>user/profile">
                                    <i class="fa-solid fa-user me-2"></i>Mon profil
                                </a>
                            </li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <a class="dropdown-item text-danger" href="<?= BASE_URL ?>auth/logout">
                                    <i class="fa-solid fa-right-from-bracket me-2"></i>Déconnexion
                                </a>
                            </li>
                        </ul>
                    </li>

                <?php else: ?>

                    <li class="nav-item">
                        <a class="nav-link" href="<?= BASE_URL ?>auth/login">Connexion</a>
                    </li>
                    <li class="nav-item">
                        <a class="btn btn-primary btn-sm ms-2 px-3"
                           href="<?= BASE_URL ?>auth/register">
                            S'inscrire
                        </a>
                    </li>

                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>

<main class="py-4">
    <div class="container">

        <!-- Flash messages -->
        <?php if ($msg = \Core\Session::getFlash('success')): ?>
            <div class="alert alert-success d-flex align-items-center gap-2 mb-4">
                <i class="fa-solid fa-circle-check"></i>
                <?= htmlspecialchars($msg) ?>
            </div>
        <?php endif; ?>

        <?php if ($msg = \Core\Session::getFlash('error')): ?>
            <div class="alert alert-danger d-flex align-items-center gap-2 mb-4">
                <i class="fa-solid fa-circle-exclamation"></i>
                <?= htmlspecialchars($msg) ?>
            </div>
        <?php endif; ?>