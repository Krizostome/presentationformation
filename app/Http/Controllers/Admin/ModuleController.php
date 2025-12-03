<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Module;
use App\Models\Formation;
use Illuminate\Http\Request;

class ModuleController extends Controller
{
    public function index()
    {
        $modules = Module::with('formation')->paginate(10);
        return view('admin.modules.index', compact('modules'));
    }

    public function create()
    {
        $formations = Formation::where('active', true)->get();
        return view('admin.modules.create', compact('formations'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'formation_id' => 'required|exists:formations,id',
            'nom' => 'required|string|max:255',
            'description' => 'required|string',
            'duree_heures' => 'required|integer|min:1'
        ]);

        Module::create($validated);

        return redirect()->route('admin.modules.index')
            ->with('success', 'Module créé avec succès.');
    }

    public function show(Module $module)
    {
        $module->load('formation');
        return view('admin.modules.show', compact('module'));
    }

    public function edit(Module $module)
    {
        $formations = Formation::where('active', true)->get();
        return view('admin.modules.edit', compact('module', 'formations'));
    }

    public function update(Request $request, Module $module)
    {
        $validated = $request->validate([
            'formation_id' => 'required|exists:formations,id',
            'nom' => 'required|string|max:255',
            'description' => 'required|string',
            'duree_heures' => 'required|integer|min:1'
        ]);

        $module->update($validated);

        return redirect()->route('admin.modules.index')
            ->with('success', 'Module mis à jour avec succès.');
    }

    public function destroy(Module $module)
    {
        $module->delete();

        return redirect()->route('admin.modules.index')
            ->with('success', 'Module supprimé avec succès.');
    }
}
