<?php use 
App\Core\Csrf; 
use App\Core\Config;
?>
<h1 class="h3 mb-3">Trajets</h1>

<div class="table-responsive">
    <table class="table table-striped align-middle">
        <thead class="table-dark">
            <tr>
                <th>Départ</th>
                <th>Départ</th>
                <th>Destination</th>
                <th>Arrivée</th>
                <th>Auteur</th>
                <th>Total</th>
                <th>Dispo</th>
                <th class="text-end">Action</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($trips as $t): ?>
            <tr>
                <td><?= htmlspecialchars($t['departure_agency']) ?></td>
                <td><?= date('d/m/Y H:i', strtotime($t['departure_at'])) ?></td>
                <td><?= htmlspecialchars($t['arrival_agency']) ?></td>
                <td><?= date('d/m/Y H:i', strtotime($t['arrival_at'])) ?></td>
                <td><?= htmlspecialchars($t['author_first_name'].' '.$t['author_last_name']) ?></td>
                <td><?= (int)$t['total_seats'] ?></td>
                <td><?= (int)$t['available_seats'] ?></td>
                <td class="text-end">
                    <form method="post" action="<?= htmlspecialchars(Config::url('/admin/trips/' . (int)$t['id'] . '/delete')) ?>"
                        class="d-inline" onsubmit="return confirm('Supprimer ce trajet ?');"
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