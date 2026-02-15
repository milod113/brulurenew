<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Medicament;
use App\Models\FamilleDeMedicament;

use Illuminate\Http\Request;

class MedicamentController extends Controller
{
    public function index(Request $request)
    {
        $familles = FamilleDeMedicament::all();
        $query = Medicament::with('famille'); // Assuming 'famille' is the relationship name

        if ($request->has('famille_id') && $request->famille_id != '') {
            $query->where('id_famille', $request->famille_id); // Use id_famille for filtering
        }

        $medicaments = $query->get();

        return view('admin.medicaments.index', compact('medicaments', 'familles'));
    }

    public function create()
    {
        // Retrieve all familles for the dropdown

        $familles = FamilleDeMedicament::all();
        return view('admin.medicaments.create', compact('familles'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'id_famille' => 'required|exists:familles_de_medicaments,id', // Validate the id_famille
        ]);

        Medicament::create($request->all());

        return redirect()->route('admin.medicaments.index')->with('success', 'Medicament created successfully.');
    }

    public function edit(Medicament $medicament)
    {
        // Retrieve all familles for the dropdown
        $familles = FamilleDeMedicament::all();
        return view('admin.medicaments.edit', compact('medicament', 'familles'));
    }

    public function update(Request $request, Medicament $medicament)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'id_famille' => 'required|exists:familles_de_medicaments,id', // Validate id_famille
        ]);

        $medicament->update($request->all());

        return redirect()->route('admin.medicaments.index')->with('success', 'Medicament updated successfully.');
    }

    public function destroy($id)
    {
        // Find the medicament by ID or fail
        $medicament = Medicament::findOrFail($id);

        // Delete the medicament
        $medicament->delete();

        // Redirect with success message
        return redirect()->route('admin.medicaments.index')->with('success', 'Medicament deleted successfully.');
    }
}
