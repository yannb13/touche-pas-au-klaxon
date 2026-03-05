<?php
declare(strict_types=1);

use App\Core\App;

require __DIR__ . '/../vendor/autoload.php';

App::boot(__DIR__ . '/..');

$router = App::router();

/**
 * Routes publiques
 */
$router->get('/', function () {
    (new \App\Controllers\HomeController())->index();
});

$router->get('/login', function () {
    (new \App\Controllers\AuthController())->showLogin();
});
$router->post('/login', function () {
    (new \App\Controllers\AuthController())->login();
});
$router->post('/logout', function () {
    (new \App\Controllers\AuthController())->logout();
});

/**
 * Trajets (auth requise)
 */
$router->get('/trips/create', function () {
    \App\Core\Auth::requireLogin();
    (new \App\Controllers\TripController())->create();
});
$router->post('/trips', function () {
    \App\Core\Auth::requireLogin();
    (new \App\Controllers\TripController())->store();
});
$router->get('/trips/:id/edit', function ($id) {
    \App\Core\Auth::requireLogin();
    (new \App\Controllers\TripController())->edit((int)$id);
});
$router->post('/trips/:id', function ($id) {
    \App\Core\Auth::requireLogin();
    (new \App\Controllers\TripController())->update((int)$id);
});
$router->post('/trips/:id/delete', function ($id) {
    \App\Core\Auth::requireLogin();
    (new \App\Controllers\TripController())->delete((int)$id);
});

/**
 * Modal détails (AJAX) — auth requise
 */
$router->get('/trips/:id/details', function ($id) {
    \App\Core\Auth::requireLogin();
    (new \App\Controllers\TripController())->details((int)$id);
});

/**
 * Admin
 */
$router->get('/admin', function () {
    \App\Core\Auth::requireAdmin();
    (new \App\Controllers\AdminController())->dashboard();
});
$router->get('/admin/users', function () {
    \App\Core\Auth::requireAdmin();
    (new \App\Controllers\AdminController())->users();
});
$router->get('/admin/agencies', function () {
    \App\Core\Auth::requireAdmin();
    (new \App\Controllers\AdminController())->agencies();
});
$router->post('/admin/agencies', function () {
    \App\Core\Auth::requireAdmin();
    (new \App\Controllers\AdminController())->agencyStore();
});
$router->get('/admin/agencies/:id/edit', function ($id) {
    \App\Core\Auth::requireAdmin();
    (new \App\Controllers\AdminController())->agencyEdit((int)$id);
});
$router->post('/admin/agencies/:id', function ($id) {
    \App\Core\Auth::requireAdmin();
    (new \App\Controllers\AdminController())->agencyUpdate((int)$id);
});
$router->post('/admin/agencies/:id/delete', function ($id) {
    \App\Core\Auth::requireAdmin();
    (new \App\Controllers\AdminController())->agencyDelete((int)$id);
});

$router->get('/admin/trips', function () {
    \App\Core\Auth::requireAdmin();
    (new \App\Controllers\AdminController())->trips();
});
$router->post('/admin/trips/:id/delete', function ($id) {
    \App\Core\Auth::requireAdmin();
    (new \App\Controllers\AdminController())->tripDelete((int)$id);
});

/**
 * 404
 */
$router->error(function () {
    http_response_code(404);
    require __DIR__ . '/../app/Views/errors/404.php';
});

$router->run();