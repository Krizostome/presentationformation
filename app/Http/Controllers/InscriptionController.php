<?php

namespace App\Http\Controllers;

use App\Models\Formation;
use App\Models\Inscription;
use Illuminate\Http\Request;

class InscriptionController extends Controller
{
    public function create(Formation $formation)
    {
        return view('inscriptions.create', compact('formation'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nom' => 'required|string|max:255',
            'prenom' => 'required|string|max:255',
            'email' => 'required|email|unique:inscriptions',
            'telephone' => 'required|string|max:20',
            'date_naissance' => 'required|date',
            'niveau_etude' => 'required|string',
            'formation_id' => 'required|exists:formations,id'
        ]);

        $inscription = Inscription::create($validated);

        return redirect()->route('inscriptions.paiement', $inscription)
            ->with('success', 'Inscription enregistrée avec succès!');
    }

    public function paiement(Inscription $inscription)
    {
        return view('inscriptions.paiement', compact('inscription'));
    }

    public function processPayment(Request $request, Inscription $inscription)
    {
        // Debug - vérifier les données reçues
        \Log::info('Données reçues:', $request->all());
        \Log::info('Inscription:', $inscription->toArray());
        \Log::info('Formation prix:', ['prix' => $inscription->formation->prix]);

        $montantRestant = $inscription->formation->prix - ($inscription->montant_paye ?? 0);
        
        $request->validate([
            'montant' => 'required|numeric|min:1000|max:' . $montantRestant,
            'methode_paiement' => 'required|in:mtn_money,moov_money,celtis,carte_bancaire,virement'
        ]);

        $montantPaye = $inscription->montant_paye ?? 0;
        $nouveauMontant = $montantPaye + $request->montant;
        
        // Mettre à jour l'inscription
        $inscription->update([
            'montant_paye' => $nouveauMontant,
            'paiement_complet' => $nouveauMontant >= $inscription->formation->prix,
            'statut' => $nouveauMontant >= $inscription->formation->prix ? 'confirmee' : 'en_attente'
        ]);

        $methodeName = match($request->methode_paiement) {
            'mtn_money' => 'MTN Money',
            'moov_money' => 'MOOV Money', 
            'celtis' => 'Celtis',
            'carte_bancaire' => 'Carte bancaire',
            'virement' => 'Virement bancaire',
            default => 'Paiement mobile'
        };
        
        return redirect()->route('profile.inscriptions')
            ->with('success', 'Paiement de ' . number_format($request->montant, 0, ',', ' ') . ' FCFA effectué avec succès via ' . $methodeName . ' !');
    }
}




