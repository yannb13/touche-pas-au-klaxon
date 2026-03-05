<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Csrf;
use App\Core\Flash;
use App\Core\Response;
use App\Models\Agency;
use App\Models\Trip;

final class TripController extends Controller
{
    public function create(): void
    {
        $agencies = Agency::all();
        $this->render('trips/create', compact('agencies'));
    }

    public function store(): void
    {
        Csrf::check($_POST['_csrf'] ?? null);

        $user = Auth::user();
        if (!$user) Response::redirect('/login');

        [$data, $errors] = $this->validateTripForm($_POST);
        if ($errors) {
            Flash::set('danger', implode(' ', $errors));
            Response::redirect('/trips/create');
        }

        $data['user_id'] = (int)$user['id'];
        Trip::create($data);

        Flash::set('success', 'Le trajet a été créé.');
        Response::redirect('/');
    }

    public function edit(int $id): void
    {
        $trip = Trip::find($id);
        if (!$trip) $this->render('errors/404', [], 404);

        $user = Auth::user();
        if (!$user || (int)$trip['user_id'] !== (int)$user['id']) {
            Flash::set('danger', 'Vous ne pouvez modifier que vos trajets.');
            Response::redirect('/');
        }

        $agencies = Agency::all();
        $this->render('trips/edit', compact('trip', 'agencies'));
    }

    public function update(int $id): void
    {
        Csrf::check($_POST['_csrf'] ?? null);

        $trip = Trip::find($id);
        if (!$trip) $this->render('errors/404', [], 404);

        $user = Auth::user();
        if (!$user || (int)$trip['user_id'] !== (int)$user['id']) {
            Flash::set('danger', 'Vous ne pouvez modifier que vos trajets.');
            Response::redirect('/');
        }

        [$data, $errors] = $this->validateTripForm($_POST);
        if ($errors) {
            Flash::set('danger', implode(' ', $errors));
            Response::redirect("/trips/$id/edit");
        }

        Trip::update($id, $data);

        Flash::set('success', 'Le trajet a été modifié.');
        Response::redirect('/');
    }

    public function delete(int $id): void
    {
        Csrf::check($_POST['_csrf'] ?? null);

        $trip = Trip::find($id);
        if (!$trip) $this->render('errors/404', [], 404);

        $user = Auth::user();
        if (!$user || (int)$trip['user_id'] !== (int)$user['id']) {
            Flash::set('danger', 'Vous ne pouvez supprimer que vos trajets.');
            Response::redirect('/');
        }

        Trip::delete($id);

        Flash::set('success', 'Le trajet a été supprimé.');
        Response::redirect('/');
    }

    public function details(int $id): void
    {
        $trip = Trip::find($id);
        if (!$trip) Response::json(['error' => 'Not found'], 404);

        Response::json([
            'author' => trim((string)$trip['author_first_name'] . ' ' . (string)$trip['author_last_name']),
            'phone' => (string)$trip['author_phone'],
            'email' => (string)$trip['author_email'],
            'total_seats' => (int)$trip['total_seats'],
        ]);
    }

    /**
     * Contrôles :
     * - départ != arrivée
     * - arrivée > départ
     * - places cohérentes
     *
     * @return array{0:array<string,mixed>,1:array<int,string>}
     */
    private function validateTripForm(array $input): array
    {
        $errors = [];

        $departureAgencyId = (int)($input['departure_agency_id'] ?? 0);
        $arrivalAgencyId = (int)($input['arrival_agency_id'] ?? 0);

        $departureAt = trim((string)($input['departure_at'] ?? ''));
        $arrivalAt = trim((string)($input['arrival_at'] ?? ''));

        $totalSeats = (int)($input['total_seats'] ?? 0);
        $availableSeats = (int)($input['available_seats'] ?? 0);

        if ($departureAgencyId <= 0 || $arrivalAgencyId <= 0) {
            $errors[] = "Veuillez choisir les agences.";
        }
        if ($departureAgencyId === $arrivalAgencyId && $departureAgencyId > 0) {
            $errors[] = "L'agence de départ et d'arrivée doivent être différentes.";
        }

       $departureAt = str_replace('T', ' ', $departureAt);
        $arrivalAt   = str_replace('T', ' ', $arrivalAt);

        // Parse sûr (datetime-local = Y-m-d H:i)
        $depDt = \DateTimeImmutable::createFromFormat('Y-m-d H:i', $departureAt)
            ?: \DateTimeImmutable::createFromFormat('Y-m-d H:i:s', $departureAt);

        $arrDt = \DateTimeImmutable::createFromFormat('Y-m-d H:i', $arrivalAt)
            ?: \DateTimeImmutable::createFromFormat('Y-m-d H:i:s', $arrivalAt);

        if (!$depDt || !$arrDt) {
            $errors[] = "Dates invalides.";
        } elseif ($arrDt <= $depDt) {
            $errors[] = "On ne peut pas arriver avant de partir.";
        }

        if ($totalSeats <= 0) $errors[] = "Le nombre total de places doit être > 0.";
        if ($availableSeats < 0 || $availableSeats > $totalSeats) {
            $errors[] = "Le nombre de places disponibles doit être entre 0 et le total.";
        }

        $data = [
            'departure_agency_id' => $departureAgencyId,
            'arrival_agency_id' => $arrivalAgencyId,
            'departure_at' => $depDt ? $depDt->format('Y-m-d H:i:s') : '1970-01-01 00:00:00',
            'arrival_at'   => $arrDt ? $arrDt->format('Y-m-d H:i:s') : '1970-01-01 00:00:00',
            'total_seats' => $totalSeats,
            'available_seats' => $availableSeats,
        ];

        return [$data, $errors];
    }
}