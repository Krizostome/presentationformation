<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Formation;
use App\Models\Inscription;
use App\Models\Avis;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'formations' => Formation::count(),
            'inscriptions' => Inscription::count(),
            'inscriptions_mois' => Inscription::whereMonth('created_at', now()->month)->count(),
            'revenus' => Inscription::sum('montant_paye')
        ];

        $inscriptions_recentes = Inscription::with('formation')
            ->latest()
            ->take(5)
            ->get();

        return view('admin.dashboard', compact('stats', 'inscriptions_recentes'));
    }
}
