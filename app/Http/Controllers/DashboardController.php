<?php

namespace App\Http\Controllers;

use App\Models\Formation;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Display the dashboard with formations.
     */
    public function index(Request $request): View
    {
        $formations = Formation::where('statut', 'active')
            ->orderBy('created_at', 'desc')
            ->get();

        $userInscriptions = $request->user()->inscriptions()
            ->with(['formation'])
            ->orderBy('created_at', 'desc')
            ->get();

        return view('dashboard', compact('formations', 'userInscriptions'));
    }
}