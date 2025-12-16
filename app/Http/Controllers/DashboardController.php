<?php

namespace App\Http\Controllers;

use App\Models\Highlight;
use App\Models\Athlete;
use App\Models\Team;
use App\Models\Event;

class DashboardController extends Controller
{
    public function index()
    {
        $today = now(); // Current date/time

        return view('dashboard', [
            'totalAthletes' => Athlete::count(),
            'totalTeams' => Team::count(),
            'highlights' => Highlight::latest()->get(),
            'events' => Event::orderBy('date', 'asc')->take(5)->get(),
            'today' => $today, // Pass it to the view
        ]);
    }

}
