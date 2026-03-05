<?php
use App\Core\Auth;
use App\Core\Csrf;
?>
<h1 class="h3 mb-3">Trajets proposés</h1>

<?php if (!Auth::check()): ?>
  <div class="text-muted mb-3">Pour obtenir plus d'informations sur un trajet, veuillez vous connecter</div>
<?php endif; ?>

<div class="table-responsive">
    <table class="table table-striped align-middle">
        <thead class="table-dark">
            <tr>
                <th>Départ</th>
                <th>Date</th>
                <th>Heure</th>
                <th>Destination</th>
                <th>Date</th>
                <th>Heure</th>
                <th>Places</th>
                <th class="text-end"></th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($trips as $t): ?>
            <tr>
                <td><?= htmlspecialchars($t['departure_agency']) ?></td>
                <td><?= date('d/m/Y', strtotime($t['departure_at'])) ?></td>
                <td><?= date('H:i', strtotime($t['departure_at'])) ?></td>
                <td><?= htmlspecialchars($t['arrival_agency']) ?></td>
                <td><?= date('d/m/Y', strtotime($t['arrival_at'])) ?></td>
                <td><?= date('H:i', strtotime($t['arrival_at'])) ?></td>
                <td><?= (int)$t['available_seats'] ?></td>

                <td class="text-end">
                    <?php if (Auth::check()): ?>
                    <button class="btn btn-link p-0 me-2 js-trip-details"
                      data-trip-id="<?= (int)$t['id'] ?>"
                      title="Voir détails"><i class="bi bi-eye"></i>
                    </button>

                    <?php if ((int)$t['user_id'] === (int)$authUser['id']): ?>
                    <a class="btn btn-link p-0 me-2"
                        href="/trips/<?= (int)$t['id'] ?>/edit"
                        title="Modifier"><i class="bi bi-pencil"></i>
                    </a>

                    <form method="post"
                        action="<?= htmlspecialchars(\App\Core\Config::url('/trips/' . (int)$t['id'] . '/delete')) ?>"
                        class="d-inline"
                        onsubmit="return confirm('Supprimer ce trajet ?');">

                        <input type="hidden" name="_csrf" value="<?= htmlspecialchars(Csrf::token()) ?>">

                        <button class="btn btn-link p-0" title="Supprimer" type="submit">
                            <i class="bi bi-trash"></i>
                        </button>
                    </form>
                    <?php endif; ?>
                    <?php else: ?>
                    <span class="text-muted">—</span>
                    <?php endif; ?>
                </td>
            </tr>
            <?php endforeach; ?>

            <?php if (count($trips) === 0): ?>
            <tr>
                <td colspan="8" class="text-center text-muted py-4">Aucun trajet disponible.</td>
            </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<div class="modal fade" id="tripDetailsModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Détails</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
            </div>
            <div class="modal-body">
                <div><strong>Auteur :</strong> <span id="m-author"></span></div>
                <div><strong>Téléphone :</strong> <span id="m-phone"></span></div>
                <div><strong>Email :</strong> <span id="m-email"></span></div>
                <div class="mt-2"><strong>Nombre total de places :</strong> <span id="m-total"></span></div>
            </div>
            <div class="modal-footer">
                <button class="btn btn-secondary" data-bs-dismiss="modal">Fermer</button>
            </div>
        </div>
    </div>
</div>
