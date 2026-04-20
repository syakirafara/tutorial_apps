<?php

namespace App\Http\Controllers;

use App\Models\Tutorial;
use App\Models\TutorialDetail;

class DashboardController extends Controller
{
    public function index()
    {
        $totalTutorial = Tutorial::count();
        $totalDetail   = TutorialDetail::count();
        $recentTutorials = Tutorial::latest()->take(5)->get();

        return view('dashboard', compact(
            'totalTutorial',
            'totalDetail',
            'recentTutorials'
        ));
    }
}