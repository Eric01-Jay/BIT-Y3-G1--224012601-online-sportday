<?php
declare(strict_types=1);
namespace App\Controllers;

use App\Models\Event;
use App\Models\Registration;
use App\Support\View;

final class HomeController
{
    public function index(): void
    {
        View::render('dashboard/index', [
            'title'    => 'Dashboard',
            'stats'    => Registration::stats(),
            'upcoming' => Event::upcoming(5),
        ]);
    }
}
