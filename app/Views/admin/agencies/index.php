<?php 
use App\Core\Csrf; 
use App\Core\Config;
?>
<h1 class="h3 mb-3">Agences</h1>

<form method="post" action="<?= htmlspecialchars(Config::url('/admin/agencies')) ?>" class="d-flex gap-2 mb-3" style="max-width:520px;">
    <input type="hidden" name="_csrf" value="<?= htmlspecialchars(Csrf::token()) ?>">
    <input class="form-control" name="name" placeholder="Nouvelle agence..." required>
    <button class="btn btn-dark">Créer</button>
</form>

<div class="table-responsive">
    <table class="table table-striped align-middle" style="max-width:720px;">
        <thead class="table-dark">
            <tr><th>Nom</th><th class="text-end">Actions</th></tr>
        </thead>
        <tbody>
            <?php foreach ($agencies as $a): ?>
            <tr>
                <td><?= htmlspecialchars($a['name']) ?></td>
                <td class="text-end">
                    <a class="btn btn-link p-0 me-2" href="<?= htmlspecialchars(Config::url('/admin/agencies/' . (int)$a['id'] . '/edit')) ?>" title="Modifier">
                        <i class="bi bi-pencil"></i>
                    </a>
                    <form method="post" action="<?= htmlspecialchars(Config::url('/admin/agencies/' . (int)$a['id'] . '/delete')) ?>"
                        class="d-inline" onsubmit="return confirm('Supprimer cette agence ?');"
                    >
                        <input type="hidden" name="_csrf" value="<?= htmlspecialchars(Csrf::token()) ?>">
                        <button class="btn btn-link p-0" title="Supprimer"><i class="bi bi-trash"></i></button>
                    </form>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>