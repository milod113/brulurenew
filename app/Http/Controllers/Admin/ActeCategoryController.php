<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActeCategory;
use Illuminate\Http\Request;

class ActeCategoryController extends Controller
{
    // Affiche la liste des catégories
    public function index()
    {
        $categoryactes = ActeCategory::paginate(10);
        return view('admin.acte_categories.index', compact('categoryactes'));
    }

    // Formulaire de création
    public function create()
    {
        return view('admin.acte_categories.create');
    }


    // Enregistre une nouvelle catégorie
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'abbreviation' => 'nullable|string|max:50',
        ]);

        ActeCategory::create($request->all());

        return redirect()->route('admin.acte-categories.index')->with('success', 'Catégorie créée avec succès.');
    }

    // Formulaire de modification
    public function edit(ActeCategory $acteCategory)
    {
        return view('admin.acte_categories.edit', compact('acteCategory'));
    }

    // Met à jour une catégorie existante
    public function update(Request $request, ActeCategory $acteCategory)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'abbreviation' => 'nullable|string|max:50',
        ]);

        $acteCategory->update($request->all());

        return redirect()->route('acte-categories.index')->with('success', 'Catégorie mise à jour avec succès.');
    }

    // Supprime une catégorie
    public function destroy(ActeCategory $acteCategory)
    {
        $acteCategory->delete();

        return redirect()->route('acte-categories.index')->with('success', 'Catégorie supprimée avec succès.');
    }
}

