<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="<?= ASSETS_PATH ?>css/bootstrap.min.css">
    <link rel="stylesheet" href="<?= ASSETS_PATH ?>css/connect.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <title>Registration - myschool Librairies</title>
</head>

<body>
    <div class="container-fluid">
        <div class="row ">
            <div class="col-md-6 col-sm-12 col-lg-6 col-xl-6 content-wrapper">
                <div class="">
                    <div class="">
                        <div class="text-center mb-4">
                            <div>
                                <img src="<?= ASSETS_PATH ?>images/logo.png" alt="" class="img-fluid justify-content-center align-items-center" style="width:300px;">
                            </div>
                            <div class="text-center">
                                <h2 class="fw-bold">Bienvenue sur votre bibliothèque academique</h2>
                                <p class="text-muted">
                                    Accédez à vos livres préférés et explorez notre collection
                                </p>
                            </div>
                        </div>


                        <form action="<?= BASE_URL ?>auth/store" method="POST" class="d-flex flex-column align-items-center gap-3">

                            <div class="">
                                <?php

                                $errorMessage = Core\Session::getFlash('error');
                                if (!empty($errorMessage)):
                                ?>

                                    <div class="alert bg-danger text-white  justify-content-between align-items-center">
                                        <i class="fa-solid fa-xmark close-alert" style="cursor: pointer; font-size: 1.5rem;"></i>
                                        <h4 class="mb-0"><?= $errorMessage ?></h4>

                                    </div>

                                <?php
                                endif;
                                // endif;
                                ?>
                            </div>

                            <div class="mb-3 col-12 col-lg-8 col-md-8 col-xl-8 col-sm-12">
                                <label class="form-label fw-semibold" style="font-size:.85rem">
                                    Nom complet
                                </label>
                                <input type="text" name="name" class="form-control" placeholder="Jean Dupont" required="" autofocus="">
                            </div>

                            <div class="mb-3 col-12 col-lg-8 col-md-8 col-xl-8 col-sm-12">
                                <label class="form-label fw-semibold" style="font-size:.85rem">
                                    Email
                                </label>
                                <input type="email" name="email" class="form-control" placeholder="vous@example.com" required="">
                            </div>

                            <div class="mb-3 col-12 col-lg-8 col-md-8 col-xl-8 col-sm-12">
                                <label class="form-label fw-semibold" style="font-size:.85rem">
                                    Mot de passe
                                </label>
                                <input type="password" name="password" class="form-control" placeholder="8 caractères minimum" required="">
                            </div>

                            <div class="mb-4 col-12 col-lg-8 col-md-8 col-xl-8 col-sm-12">
                                <label class="form-label fw-semibold" style="font-size:.85rem">
                                    Confirmer le mot de passe
                                </label>
                                <input type="password" name="confirm" class="form-control" placeholder="••••••••" required="">
                            </div>

                            <button type="submit" class="btn btn-primary py-2 fw-semibold col-12 col-lg-8 col-md-8 col-xl-8 col-sm-12 justify-content-center align-items-center">
                                <i class="fa-solid fa-user-plus me-2"></i>Créer mon compte
                            </button>

                        </form>

                        <p class="text-center text-muted mt-3 mb-0" style="font-size:.875rem">
                            Déjà un compte ?
                            <a href="<?= BASE_URL ?>auth/login" class="text-decoration-none fw-semibold">
                                Se connecter
                            </a>
                        </p>

                    </div>
                </div>
            </div>
            <div class="col-md-6 col-sm-12 col-lg-6 col-xl-6 d-none d-md-block img-content">
                <img src="<?= ASSETS_PATH ?>images/1M0jx.jpg" alt="illustration" class="">

            </div>
        </div>
    </div>
    <script src="<?= ASSETS_PATH ?>js/ui.js" defer></script>
</body>

</html>