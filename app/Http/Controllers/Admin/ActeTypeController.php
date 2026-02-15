<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActeType;
use App\Models\ActeCategory;
use Illuminate\Http\Request;

class ActeTypeController extends Controller
{
    public function index()
    {
        $actetypes = ActeType::with('category')->paginate(10);
        return view('admin.acte_types.index', compact('actetypes'));
    }


    public function create()
    {
        $categories = ActeCategory::all();
        return view('admin.acte_types.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'description' => 'required|string|max:255',
            'abbreviation' => 'nullable|string|max:50',
            'acte_category_id' => 'required|exists:acte_categories,id',
        ]);

        ActeType::create($request->all());

        return redirect()->route('admin.acte-types.index')->with('success', 'Acte créé avec succès.');
    }

    public function show(ActeType $acteType)
    {
        return view('admin.acte_types.show', compact('acteType'));
    }

    public function edit(ActeType $acteType)
    {
        $categories = ActeCategory::all();
        return view('admin.acte_types.edit', compact('acteType', 'categories'));
    }

    public function update(Request $request, ActeType $acteType)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'abbreviation' => 'nullable|string|max:50',
            'acte_category_id' => 'required|exists:acte_categories,id',
        ]);

        $acteType->update($request->all());

        return redirect()->route('admin.acte-types.index')->with('success', 'Acte mis à jour avec succès.');
    }

    public function destroy(ActeType $acteType)
    {
        $acteType->delete();

        return redirect()->route('admin.acte-types.index')->with('success', 'Acte supprimé avec succès.');
    }
}

