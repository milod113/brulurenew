<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

use App\Models\Lit;
use App\Models\Salle;
use Illuminate\Http\Request;

class LitController extends Controller
{
    public function index()
    {
        $lits = Lit::with('salle')->get();
        return view('admin.lits.index', compact('lits'));
    }

    public function create()
    {
        $salles = Salle::all();
        return view('admin.lits.create', compact('salles'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'salle_id' => 'required|exists:salles,id',
            'numero' => 'required|string|max:255',
            'disponible' => 'required|boolean',
        ]);
        Lit::create($validated);
        return redirect()->route('lits.index');
    }

    public function show($id)
    {
        $lit = Lit::with('salle')->findOrFail($id);
        return view('admin.lits.show', compact('lit'));
    }

    public function edit($id)
    {
        $lit = Lit::findOrFail($id);
        $salles = Salle::all();
        return view('admin.lits.edit', compact('lit', 'salles'));
    }

    public function update(Request $request, $id)
    {
        $lit = Lit::findOrFail($id);
        $validated = $request->validate([
            'salle_id' => 'sometimes|exists:salles,id',
            'numero' => 'sometimes|string|max:255',
            'disponible' => 'sometimes|boolean',
        ]);
        $lit->update($validated);
        return redirect()->route('lits.index');
    }

    public function destroy($id)
    {
        $lit = Lit::findOrFail($id);
        $lit->delete();
        return redirect()->route('lits.index');
    }
}
