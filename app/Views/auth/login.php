<?php use App\Core\Csrf; ?>
<h1 class="h3 mb-3">Connexion</h1>

<form method="post" class="card p-3" style="max-width:480px;">
    <input type="hidden" name="_csrf" value="<?= htmlspecialchars(Csrf::token()) ?>">

    <div class="mb-3">
        <label class="form-label">Adresse email</label>
        <input class="form-control" type="email" name="email" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Mot de passe</label>
        <input class="form-control" type="password" name="password" required>
    </div>

    <button class="btn btn-dark">Se connecter</button>
</form>