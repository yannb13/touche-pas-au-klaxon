<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Models\Trip;

final class HomeController extends Controller
{
    public function index(): void
    {
        $trips = Trip::upcomingWithSeats();
        $this->render('home/index', compact('trips'));
    }
}