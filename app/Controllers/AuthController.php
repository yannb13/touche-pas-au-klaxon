<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Csrf;
use App\Core\Flash;
use App\Core\Response;
use App\Models\User;

final class AuthController extends Controller
{
    public function showLogin(): void
    {
        $this->render('auth/login');
    }

    public function login(): void
    {
        Csrf::check($_POST['_csrf'] ?? null);

        $email = trim((string)($_POST['email'] ?? ''));
        $password = (string)($_POST['password'] ?? '');

        $user = User::findByEmail($email);
        if (!$user || !password_verify($password, (string)$user['password_hash'])) {
            Flash::set('danger', 'Identifiants invalides.');
            Response::redirect('/login');
        }

        Auth::login([
            'id' => (int)$user['id'],
            'first_name' => (string)$user['first_name'],
            'last_name' => (string)$user['last_name'],
            'email' => (string)$user['email'],
            'phone' => (string)$user['phone'],
            'is_admin' => ((int)$user['is_admin'] === 1),
        ]);

        Flash::set('success', 'Connexion réussie.');
        Response::redirect('/touche-pas-au-klaxon/public/');
    }

    public function logout(): void
    {
        Csrf::check($_POST['_csrf'] ?? null);

        Auth::logout();
        Flash::set('success', 'Déconnexion réussie.');
        Response::redirect('/touche-pas-au-klaxon/public/');
    }
}