<?php
use App\Core\Auth;
use App\Core\Csrf;
use App\Core\Config;
?>
<header class="py-3">
    <div class="container">
        <div class="klaxon-bar d-flex align-items-center justify-content-between px-3">
            <div class="fw-semibold">
                <a href="<?= Config::url('/') ?>" class="text-decoration-none text-reset">
                    Touche pas au klaxon
                </a>
            </div>

            <div class="d-flex align-items-center gap-2">
                <?php if (!Auth::check()): ?>
                    <a class="btn btn-dark btn-sm" href="<?= Config::url('/login') ?>">Connexion</a>

                <?php elseif (Auth::isAdmin()): ?>
                    <a class="btn btn-secondary btn-sm" href="<?= Config::url('/admin/users') ?>">Utilisateurs</a>
                    <a class="btn btn-secondary btn-sm" href="<?= Config::url('/admin/agencies') ?>">Agences</a>
                    <a class="btn btn-secondary btn-sm" href="<?= Config::url('/admin/trips') ?>">Trajets</a>

                    <div class="ms-2">
                        Bonjour <?= htmlspecialchars($authUser['first_name'].' '.$authUser['last_name']) ?>
                    </div>

                    <form method="post" action="<?= Config::url('/logout') ?>" class="d-inline">
                        <input type="hidden" name="_csrf" value="<?= htmlspecialchars(Csrf::token()) ?>">
                        <button class="btn btn-dark btn-sm">Déconnexion</button>
                    </form>

                <?php else: ?>
                    <a class="btn btn-dark btn-sm" href="<?= Config::url('/trips/create') ?>">Créer un trajet</a>

                    <div class="ms-2">
                        Bonjour <?= htmlspecialchars($authUser['first_name'].' '.$authUser['last_name']) ?>
                    </div>

                    <form method="post" action="<?= Config::url('/logout') ?>" class="d-inline">
                        <input type="hidden" name="_csrf" value="<?= htmlspecialchars(Csrf::token()) ?>">
                        <button class="btn btn-dark btn-sm">Déconnexion</button>
                    </form>
                <?php endif; ?>
            </div>
        </div>
    </div>
</header>