<?php

namespace App\Http\Controllers;

use App\Models\Formation;
use App\Models\Avis;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $formations = Formation::where('active', true)
            ->with('modules')
            ->take(6)
            ->get();
            
        $avis = Avis::where('active', true)
            ->latest()
            ->take(3)
            ->get();

        return view('home', compact('formations', 'avis'));
    }
}