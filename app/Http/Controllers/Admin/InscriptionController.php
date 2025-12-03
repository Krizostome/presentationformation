<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Inscription;
use App\Models\Formation;
use Illuminate\Http\Request;

class InscriptionController extends Controller
{
    public function index()
    {
        $inscriptions = Inscription::with('formation')->latest()->paginate(15);
        return view('admin.inscriptions.index', compact('inscriptions'));
    }

    public function create()
    {
        $formations = Formation::where('active', true)->get();
        return view('admin.inscriptions.create', compact('formations'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'formation_id' => 'required|exists:formations,id',
            'nom' => 'required|string|max:255',
            'prenom' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'telephone' => 'required|string|max:20',
            'montant_paye' => 'required|numeric|min:0',
            'statut' => 'required|in:en_attente,confirmee,annulee'
        ]);

        Inscription::create($validated);

        return redirect()->route('admin.inscriptions.index')
            ->with('success', 'Inscription créée avec succès.');
    }

    public function show(Inscription $inscription)
    {
        $inscription->load('formation');
        return view('admin.inscriptions.show', compact('inscription'));
    }

    public function edit(Inscription $inscription)
    {
        $formations = Formation::where('active', true)->get();
        return view('admin.inscriptions.edit', compact('inscription', 'formations'));
    }

    public function update(Request $request, Inscription $inscription)
    {
        $validated = $request->validate([
            'formation_id' => 'required|exists:formations,id',
            'nom' => 'required|string|max:255',
            'prenom' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'telephone' => 'required|string|max:20',
            'montant_paye' => 'required|numeric|min:0',
            'statut' => 'required|in:en_attente,confirmee,annulee'
        ]);

        $inscription->update($validated);

        return redirect()->route('admin.inscriptions.index')
            ->with('success', 'Inscription mise à jour avec succès.');
    }

    public function destroy(Inscription $inscription)
    {
        $inscription->delete();

        return redirect()->route('admin.inscriptions.index')
            ->with('success', 'Inscription supprimée avec succès.');
    }
}
