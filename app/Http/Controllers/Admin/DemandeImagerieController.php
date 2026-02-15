<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DemandeImagerie;
use App\Models\Imagerie;
use App\Models\Hospitalisation;

use Illuminate\Http\Request;

class DemandeImagerieController extends Controller
{
    // Display a listing of the demande imageries
    public function index()
    {
        $demandes = DemandeImagerie::with(['hospitalisation', 'doctor', 'imagerie'])->get();
        return view('admin.demandesimageries.index', compact('demandes'));
    }

    // Show the form for creating a new demande imagerie
    public function create()
    {
        $imageries = Imagerie::all(); // Fetch imageries for dropdown
        return view('admin.demandesimageries.create', compact('imageries'));
    }


    // Store a newly created demande imagerie in storage
    public function store(Request $request)
    {
        $request->validate([
            'hospitalisation_id' => 'required|integer|exists:hospitalisations,id',
            'doctor_id' => 'required|integer|exists:users,id',
            'imagerie_id' => 'required|integer|exists:imageries,id',
            'reason' => 'required|string|max:255',
        ]);

        DemandeImagerie::create($request->all());
        return redirect()->route('admin.demandes.index')->with('success', 'Demande created successfully.');
    }

    public function storeImageries(Request $request, $hospitalisation_id)
    {
        $request->validate([
            'imageries' => 'required|array',
            'imageries.*' => 'exists:imageries,id', // Ensure each selected imagerie exists
        ]);

        foreach ($request->imageries as $imagerieId) {
            DemandeImagerie::create([
                'hospitalisation_id' => $hospitalisation_id,
                'doctor_id' => auth()->id(), // Link to the currently authenticated doctor
                'imagerie_id' => $imagerieId,
                'reason' => null, // or $request->reason if you add a reason field
            ]);
        }

        return redirect()->route('admin.hospitalisations.index')->with('success', 'Demande d\'imageries envoyée avec succès.');
    }

    public function demandeImagerie($hospitalisation_id)
    {
        $imageries = Imagerie::all(); // Table containing the types of imageries available
        $hospitalisation = Hospitalisation::findOrFail($hospitalisation_id);

        return view('admin.demandesimageries.demande_imagerie', compact('imageries', 'hospitalisation'));
    }






    // Display the specified demande imagerie
    public function show($id)
    {
        $demande = DemandeImagerie::with(['hospitalisation', 'doctor', 'imagerie'])->findOrFail($id);
        return view('admin.demandes.show', compact('demande'));
    }

    // Show the form for editing the specified demande imagerie
    public function edit($id)
    {
        $demande = DemandeImagerie::findOrFail($id);
        $imageries = Imagerie::all(); // Fetch imageries for dropdown
        return view('admin.demandes.edit', compact('demande', 'imageries'));
    }

    // Update the specified demande imagerie in storage
    public function update(Request $request, $id)
    {
        $request->validate([
            'hospitalisation_id' => 'required|integer|exists:hospitalisations,id',
            'doctor_id' => 'required|integer|exists:users,id',
            'imagerie_id' => 'required|integer|exists:imageries,id',
            'reason' => 'required|string|max:255',
        ]);

        $demande = DemandeImagerie::findOrFail($id);
        $demande->update($request->all());
        return redirect()->route('admin.demandes.index')->with('success', 'Demande updated successfully.');
    }

    // Remove the specified demande imagerie from storage
    public function destroy($id)
    {
        $demande = DemandeImagerie::findOrFail($id);
        $demande->delete();
        return redirect()->route('admin.demandes.index')->with('success', 'Demande deleted successfully.');
    }
}
