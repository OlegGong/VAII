<?php

/** @var \Framework\Support\LinkGenerator $link */
/** @var \Framework\Auth\AppUser $user */
/** @var \App\Models\Player[] $players */
/** @var \App\Models\Team[] $teams */
$identity = $user->getIdentity();
$isAdmin = $identity instanceof \App\Auth\UserIdentity && $identity->getRole() === 'admin';
$columnCount = $isAdmin ? 6 : 5;
$teamsById = [];
foreach ($teams as $team) {
    $teamsById[$team->id] = $team;
}
?>

<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1>Hráči</h1>
        <?php if ($isAdmin) { ?>
            <a class="btn btn-success" href="<?= $link->url('player.form') ?>">+ Pridať hráča</a>
        <?php } ?>
    </div>

    <?php if (count($players) === 0) { ?>
        <div class="alert alert-info">Databáza zatiaľ neobsahuje žiadnych hráčov.</div>
    <?php } else { ?>
        <div class="row g-2 mb-3" data-player-controls>
            <div class="col-md-4">
                <label class="form-label" for="player-search">Vyhľadať hráča</label>
                <input class="form-control" id="player-search" type="search"
                       placeholder="Meno alebo priezvisko" data-player-search>
            </div>
            <div class="col-md-3">
                <label class="form-label" for="player-position-filter">Pozícia</label>
                <select class="form-select" id="player-position-filter" data-player-position>
                    <option value="">Všetky pozície</option>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label" for="player-team-filter">Tím</label>
                <select class="form-select" id="player-team-filter" data-player-team>
                    <option value="">Všetky tímy</option>
                </select>
            </div>
            <div class="col-md-2 d-flex align-items-end">
                <button class="btn btn-outline-secondary w-100" type="button" data-player-reset>
                    Vymazať filtre
                </button>
            </div>
        </div>
        <p class="text-muted" data-player-count aria-live="polite"></p>
        <table class="table table-striped align-middle" data-player-table>
            <thead>
            <tr>
                <th scope="col" data-sort-column="name">
                    <button class="btn btn-link p-0 text-reset text-decoration-none" type="button"
                            data-player-sort="name">Meno <span aria-hidden="true">↕</span></button>
                </th>
                <th scope="col" data-sort-column="surname">
                    <button class="btn btn-link p-0 text-reset text-decoration-none" type="button"
                            data-player-sort="surname">Priezvisko <span aria-hidden="true">↕</span></button>
                </th>
                <th scope="col" data-sort-column="position">
                    <button class="btn btn-link p-0 text-reset text-decoration-none" type="button"
                            data-player-sort="position">Pozícia <span aria-hidden="true">↕</span></button>
                </th>
                <th scope="col" data-sort-column="shirt-number">
                    <button class="btn btn-link p-0 text-reset text-decoration-none" type="button"
                            data-player-sort="shirt-number">Číslo dresu <span aria-hidden="true">↕</span></button>
                </th>
                <th scope="col" data-sort-column="team">
                    <button class="btn btn-link p-0 text-reset text-decoration-none" type="button"
                            data-player-sort="team">Tím <span aria-hidden="true">↕</span></button>
                </th>
                <?php if ($isAdmin) { ?><th>Akcie</th><?php } ?>
            </tr>
            </thead>
            <tbody>
            <?php foreach ($players as $player) { ?>
                <tr>
                    <td><?= e($player->name) ?></td>
                    <td><?= e($player->surname) ?></td>
                    <td><?= e($player->position) ?></td>
                    <td><?= e($player->shirtNumber) ?></td>
                    <td><?= e(isset($teamsById[$player->teamId]) ? $teamsById[$player->teamId]->name : 'Bez tímu') ?></td>
                    <?php if ($isAdmin) { ?>
                        <td class="d-flex gap-2">
                            <a class="btn btn-sm btn-warning"
                               href="<?= $link->url('player.form', ['id' => $player->id]) ?>">Upraviť</a>
                            <form method="post" action="<?= $link->url('player.delete') ?>"
                                  onsubmit="return confirm('Naozaj chcete vymazať tohto hráča?');">
                                <input type="hidden" name="id" value="<?= e($player->id) ?>">
                                <button class="btn btn-sm btn-danger" type="submit">Vymazať</button>
                            </form>
                        </td>
                    <?php } ?>
                </tr>
            <?php } ?>
            <tr data-player-empty hidden>
                <td colspan="<?= $columnCount ?>" class="text-center text-muted">Zadaným filtrom nevyhovuje žiadny hráč.</td>
            </tr>
            </tbody>
        </table>
    <?php } ?>
</div>
