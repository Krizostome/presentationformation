<?php

namespace App\Http\Controllers;

use App\Models\Formation;
use Illuminate\Http\Request;

class FormationController extends Controller
{
    public function index()
    {
        $formations = Formation::where('active', true)
            ->with('modules')
            ->get();
            
        return view('formations.index', compact('formations'));
    }

    public function show(Formation $formation)
    {
        $formation->load('modules');
        return view('formations.show', compact('formation'));
    }
}