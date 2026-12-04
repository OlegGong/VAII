<?php

/** @var string $contentHTML */
/** @var \Framework\Auth\AppUser $user */
/** @var \Framework\Support\LinkGenerator $link */
$identity = $user->getIdentity();
?>
<!DOCTYPE html>
<html lang="sk">
<head>
    <title>Futbalový prehľad</title>
    <!-- Favicons -->
    <link rel="apple-touch-icon" sizes="180x180" href="<?= $link->asset('favicons/apple-touch-icon.png') ?>">
    <link rel="icon" type="image/png" sizes="32x32" href="<?= $link->asset('favicons/favicon-32x32.png') ?>">
    <link rel="icon" type="image/png" sizes="16x16" href="<?= $link->asset('favicons/favicon-16x16.png') ?>">
    <link rel="manifest" href="<?= $link->asset('favicons/site.webmanifest') ?>">
    <link rel="shortcut icon" href="<?= $link->asset('favicons/favicon.ico') ?>">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet"
          integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"
            integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL"
            crossorigin="anonymous"></script>
    <link rel="stylesheet" href="<?= $link->asset('css/styl.css') ?>">
    <script src="<?= $link->asset('js/script.js') ?>" defer></script>
</head>
<body>
<nav class="navbar navbar-expand-sm bg-light">
    <div class="container-fluid">
        <a class="navbar-brand fw-bold" href="<?= $link->url('home.index') ?>">
            ⚽ Futbalový prehľad
        </a>
        <ul class="navbar-nav me-auto">
            <li class="nav-item">
                <a class="nav-link" href="<?= $link->url('home.index') ?>">Domov</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="<?= $link->url('team.index') ?>">Tímy</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="<?= $link->url('player.index') ?>">Hráči</a>
            </li>
        </ul>
        <?php if ($user->isLoggedIn()) { ?>
            <span class="navbar-text me-3">Prihlásený: <b><?= e($user->getName()) ?></b></span>
            <?php if ($identity instanceof \App\Auth\UserIdentity && $identity->getRole() === 'admin') { ?>
                <a class="nav-link me-2" href="<?= $link->url('admin.index') ?>">Administrácia</a>
            <?php } ?>
            <form method="post" action="<?= $link->url('auth.logout') ?>">
                <button class="btn btn-outline-secondary btn-sm" type="submit">Odhlásiť sa</button>
            </form>
        <?php } else { ?>
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link" href="<?= $link->url('auth.login') ?>">Prihlásiť sa</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="<?= $link->url('auth.register') ?>">Registrácia</a>
                </li>
            </ul>
        <?php } ?>
    </div>
</nav>
<div class="container-fluid mt-3">
    <div class="web-content">
        <?= $contentHTML ?>
    </div>
</div>
</body>
</html>
