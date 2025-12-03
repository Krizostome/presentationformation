<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Avis;
use Illuminate\Http\Request;

class AvisController extends Controller
{
    public function index()
    {
        $avis = Avis::latest()->paginate(10);
        return view('admin.avis.index', compact('avis'));
    }

    public function create()
    {
        return view('admin.avis.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nom' => 'required|string|max:255',
            'formation' => 'required|string|max:255',
            'commentaire' => 'required|string',
            'note' => 'required|integer|between:1,5',
            'active' => 'boolean'
        ]);

        Avis::create($validated);

        return redirect()->route('admin.avis.index')
            ->with('success', 'Avis créé avec succès.');
    }

    public function show(Avis $avi)
    {
        return view('admin.avis.show', compact('avi'));
    }

    public function edit(Avis $avi)
    {
        return view('admin.avis.edit', compact('avi'));
    }

    public function update(Request $request, Avis $avi)
    {
        $validated = $request->validate([
            'nom' => 'required|string|max:255',
            'formation' => 'required|string|max:255',
            'commentaire' => 'required|string',
            'note' => 'required|integer|between:1,5',
            'active' => 'boolean'
        ]);

        $avi->update($validated);

        return redirect()->route('admin.avis.index')
            ->with('success', 'Avis mis à jour avec succès.');
    }

    public function destroy(Avis $avi)
    {
        $avi->delete();

        return redirect()->route('admin.avis.index')
            ->with('success', 'Avis supprimé avec succès.');
    }
}
