<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Bilan;
use App\Models\Hospitalisation;
use App\Models\BilanList;
use Illuminate\Http\Request;

class BilanController extends Controller
{
    public function demandeBilan($hospitalisation_id)
    {
        $bilans = BilanList::all(); // Table contenant les types de bilans possibles (ex : hématologie, biochimie, etc.)
        $hospitalisation = Hospitalisation::findOrFail($hospitalisation_id);

        return view('admin.hospitalisations_historiy.demande_bilan', compact('bilans', 'hospitalisation'));
    }




    // Display a listing of the bilans
    public function index()
    {
        $bilans = Bilan::with(['hospitalisation', 'doctor', 'bilanList'])->get();
        return view('bilans.index', compact('bilans'));
    }

    // Show the form for creating a new bilan
    public function create()
    {
        $hospitalisations = Hospitalisation::all();
        $bilanLists = BilanList::all();
        return view('bilans.create', compact('hospitalisations', 'bilanLists'));
    }

    // Store a newly created bilan in storage
    public function store(Request $request)
    {
        $request->validate([
            'hospitalisation_id' => 'required|exists:hospitalisations,id',
            'doctor_id' => 'required|exists:users,id',
            'bilans_list_id' => 'required|exists:bilans_list,id',
            'reason' => 'nullable|string|max:255',
        ]);

        Bilan::create($request->all());
        return redirect()->route('admin.bilans.index')->with('success', 'Bilan created successfully.');
    }

    public function storeBilans(Request $request, $hospitalisation_id)
    {
        $request->validate([
            'bilans' => 'required|array',
            'bilans.*' => 'exists:bilans_list,id', // correction ici
        ]);

        foreach ($request->bilans as $bilanListId) {
            Bilan::create([
                'hospitalisation_id' => $hospitalisation_id,
                'doctor_id' => auth()->id(), // Si tu veux lier au médecin connecté
                'bilans_list_id' => $bilanListId,
                'reason' => null, // ou $request->reason si tu ajoutes un champ
            ]);
        }

        return redirect()->route('admin.hospitalisations.index')->with('success', 'Demande de bilans envoyée avec succès.');
    }































    // Display the specified bilan
    public function show(Bilan $bilan)
    {
        return view('bilans.show', compact('bilan'));
    }

    // Show the form for editing the specified bilan
    public function edit(Bilan $bilan)
    {
        $hospitalisations = Hospitalisation::all();
        $bilanLists = BilanList::all();
        return view('bilans.edit', compact('bilan', 'hospitalisations', 'bilanLists'));
    }

    // Update the specified bilan in storage
    public function update(Request $request, Bilan $bilan)
    {
        $request->validate([
            'hospitalisation_id' => 'required|exists:hospitalisations,id',
            'doctor_id' => 'required|exists:users,id',
            'bilans_list_id' => 'required|exists:bilans_list,id',
            'reason' => 'nullable|string|max:255',
        ]);

        $bilan->update($request->all());
        return redirect()->route('admin.bilans.index')->with('success', 'Bilan updated successfully.');
    }

    // Remove the specified bilan from storage
    public function destroy(Bilan $bilan)
    {
        $bilan->delete();
        return redirect()->route('admin.bilans.index')->with('success', 'Bilan deleted successfully.');
    }
}
