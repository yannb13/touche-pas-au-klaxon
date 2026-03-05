<?php use App\Core\Csrf; ?>
<h1 class="h3 mb-3">Modifier l'agence</h1>

<form method="post" action="admin/agencies/<?= (int)$agency['id'] ?>" class="card p-3" style="max-width:520px;">
    <input type="hidden" name="_csrf" value="<?= htmlspecialchars(Csrf::token()) ?>">
    <div class="mb-3">
        <label class="form-label">Nom</label>
        <input class="form-control" name="name" value="<?= htmlspecialchars($agency['name']) ?>" required>
    </div>
    <button class="btn btn-dark">Enregistrer</button>
    <a class="btn btn-link" href="admin/agencies">Annuler</a>
</form>