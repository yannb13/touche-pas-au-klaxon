<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Csrf;
use App\Core\Flash;
use App\Core\Response;
use App\Models\Agency;
use App\Models\Trip;
use App\Models\User;

final class AdminController extends Controller
{
    public function dashboard(): void
    {
        $this->render('admin/dashboard');
    }

    public function users(): void
    {
        $users = User::all();
        $this->render('admin/users', compact('users'));
    }

    public function agencies(): void
    {
        $agencies = Agency::all();
        $this->render('admin/agencies/index', compact('agencies'));
    }

    public function agencyStore(): void
    {
        Csrf::check($_POST['_csrf'] ?? null);

        $name = trim((string)($_POST['name'] ?? ''));
        if ($name === '') {
            Flash::set('danger', 'Nom requis.');
            Response::redirect('/admin/agencies');
        }

        Agency::create($name);
        Flash::set('success', 'Agence créée.');
        Response::redirect('/admin/agencies');
    }

    public function agencyEdit(int $id): void
    {
        $agency = Agency::find($id);
        if (!$agency) $this->render('errors/404', [], 404);

        $this->render('admin/agencies/edit', compact('agency'));
    }

    public function agencyUpdate(int $id): void
    {
        Csrf::check($_POST['_csrf'] ?? null);

        $name = trim((string)($_POST['name'] ?? ''));
        if ($name === '') {
            Flash::set('danger', 'Nom requis.');
            Response::redirect("/admin/agencies/$id/edit");
        }

        Agency::update($id, $name);
        Flash::set('success', 'Agence modifiée.');
        Response::redirect('/admin/agencies');
    }

    public function agencyDelete(int $id): void
    {
        Csrf::check($_POST['_csrf'] ?? null);

        Agency::delete($id);
        Flash::set('success', 'Agence supprimée.');
        Response::redirect('/admin/agencies');
    }

    public function trips(): void
    {
        $trips = Trip::all();
        $this->render('admin/trips', compact('trips'));
    }

    public function tripDelete(int $id): void
    {
        Csrf::check($_POST['_csrf'] ?? null);

        Trip::delete($id);
        Flash::set('success', 'Trajet supprimé.');
        Response::redirect('/admin/trips');
    }
}