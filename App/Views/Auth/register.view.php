<?php

/** @var string|null $message */
/** @var \Framework\Support\LinkGenerator $link */
/** @var \Framework\Support\View $view */

$view->setLayout('auth');
?>

<div class="container">
    <div class="row">
        <div class="col-sm-9 col-md-7 col-lg-5 mx-auto">
            <div class="card my-5">
                <div class="card-body">
                    <h5 class="card-title text-center">Registrácia</h5>
                    <div class="text-center text-danger mb-3"><?= e($message ?? null) ?></div>
                    <form method="post" action="<?= $link->url('auth.register') ?>">
                        <div class="mb-3">
                            <label for="username" class="form-label">Používateľské meno</label>
                            <input name="username" type="text" id="username" class="form-control"
                                   minlength="3" maxlength="30" pattern="[A-Za-z0-9_.-]+"
                                   autocomplete="username" required autofocus>
                        </div>
                        <div class="mb-3">
                            <label for="password" class="form-label">Heslo (aspoň 10 znakov)</label>
                            <input name="password" type="password" id="password" class="form-control"
                                   minlength="10" autocomplete="new-password" required>
                        </div>
                        <div class="mb-3">
                            <label for="password_confirmation" class="form-label">Zopakujte heslo</label>
                            <input name="password_confirmation" type="password" id="password_confirmation"
                                   class="form-control" minlength="10" autocomplete="new-password" required>
                        </div>
                        <div class="text-center">
                            <button class="btn btn-primary" type="submit">Vytvoriť účet</button>
                        </div>
                    </form>
                    <p class="text-center mt-3 mb-0">
                        Už máte účet? <a href="<?= $link->url('auth.login') ?>">Prihláste sa</a>.
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>
