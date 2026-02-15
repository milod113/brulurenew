<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

use App\Models\Salle;
use Illuminate\Http\Request;

class SalleController extends Controller
{
    public function index()
    {
        $salles = Salle::all();
        return view('admin.salles.index', compact('salles'));
    }




    public function indexx()
    {
        $salles = Salle::with('lits')->get();
        $salles->each(function ($salle) {
            $salle->available_count = $salle->availableLitsCount();
        });

        return view('admin.salles.indexx', compact('salles'));
    }





    public function create()
    {
        return view('admin.salles.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nom' => 'required|string|max:255',
            'capacite' => 'required|integer',
        ]);
        Salle::create($validated);
        return redirect()->route('salles.index');
    }

    public function show($id)
    {
        $salle = Salle::findOrFail($id);
        return view('salles.show', compact('salle'));
    }

    public function edit($id)
    {
        $salle = Salle::findOrFail($id);
        return view('admin.salles.edit', compact('salle'));
    }

    public function update(Request $request, $id)
    {
        $salle = Salle::findOrFail($id);
        $validated = $request->validate([
            'nom' => 'sometimes|required|string|max:255',
            'capacite' => 'sometimes|required|integer',
        ]);
        $salle->update($validated);
        return redirect()->route('salles.index');
    }

    public function destroy($id)
    {
        $salle = Salle::findOrFail($id);
        $salle->delete();
        return redirect()->route('salles.index');
    }
}
