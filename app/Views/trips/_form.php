<?php
use App\Core\Auth;
use App\Core\Csrf;

$user = Auth::user();
$trip = $trip ?? null;

function v(?array $trip, string $key, string $default=''): string {
  if (!$trip) return $default;
  $val = $trip[$key] ?? $default;
  return is_scalar($val) ? (string)$val : $default;
}
?>
<form method="post" action="<?= htmlspecialchars($action) ?>" class="card p-3" style="max-width:720px;">
    <input type="hidden" name="_csrf" value="<?= htmlspecialchars(Csrf::token()) ?>">

    <div class="row g-3">
        <div class="col-md-6">
            <label class="form-label">Nom</label>
            <input class="form-control" value="<?= htmlspecialchars($user['last_name'] ?? '') ?>" disabled>
        </div>
        <div class="col-md-6">
            <label class="form-label">Prénom</label>
            <input class="form-control" value="<?= htmlspecialchars($user['first_name'] ?? '') ?>" disabled>
        </div>
        <div class="col-md-6">
            <label class="form-label">Email</label>
            <input class="form-control" value="<?= htmlspecialchars($user['email'] ?? '') ?>" disabled>
        </div>
        <div class="col-md-6">
            <label class="form-label">Téléphone</label>
            <input class="form-control" value="<?= htmlspecialchars($user['phone'] ?? '') ?>" disabled>
        </div>

        <hr class="my-2">

        <div class="col-md-6">
            <label class="form-label">Agence de départ</label>
            <select class="form-select" name="departure_agency_id" required>
                <option value="">—</option>
                <?php foreach ($agencies as $a): ?>
                <?php $selected = ((int)v($trip,'departure_agency_id','0') === (int)$a['id']) ? 'selected' : ''; ?>
                <option value="<?= (int)$a['id'] ?>" <?= $selected ?>><?= htmlspecialchars($a['name']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="col-md-6">
            <label class="form-label">Agence d'arrivée</label>
            <select class="form-select" name="arrival_agency_id" required>
                <option value="">—</option>
                <?php foreach ($agencies as $a): ?>
                <?php $selected = ((int)v($trip,'arrival_agency_id','0') === (int)$a['id']) ? 'selected' : ''; ?>
                <option value="<?= (int)$a['id'] ?>" <?= $selected ?>><?= htmlspecialchars($a['name']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="col-md-6">
            <label class="form-label">Départ (date/heure)</label>
            <input class="form-control" type="datetime-local" name="departure_at" required
                value="<?= $trip ? date('Y-m-d\TH:i', strtotime((string)$trip['departure_at'])) : '' ?>"
            >
        </div>

        <div class="col-md-6">
            <label class="form-label">Arrivée (date/heure)</label>
            <input class="form-control" type="datetime-local" name="arrival_at" required
            value="<?= $trip ? date('Y-m-d\TH:i', strtotime((string)$trip['arrival_at'])) : '' ?>"
        >
        </div>

        <div class="col-md-6">
            <label class="form-label">Nombre total de places</label>
            <input class="form-control" type="number" min="1" name="total_seats" required
            value="<?= htmlspecialchars(v($trip,'total_seats','1')) ?>"
        >
        </div>

        <div class="col-md-6">
            <label class="form-label">Nombre de places disponibles</label>
            <input class="form-control" type="number" min="0" name="available_seats" required
            value="<?= htmlspecialchars(v($trip,'available_seats','1')) ?>"
        >
        </div>
    </div>

    <div class="mt-3">
        <button class="btn btn-dark"><?= htmlspecialchars($submitLabel) ?></button>
        <a class="btn btn-link" href="<?= htmlspecialchars(\App\Core\Config::url('/')) ?>">Annuler</a>
    </div>
</form>