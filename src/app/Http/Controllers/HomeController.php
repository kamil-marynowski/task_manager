<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use Inertia\Inertia;
use Inertia\Response;

class HomeController
{
    public function home(): Response
    {
        return Inertia::render('Home', [
            'message' => 'Witaj w Task Manager',
        ]);
    }
}
