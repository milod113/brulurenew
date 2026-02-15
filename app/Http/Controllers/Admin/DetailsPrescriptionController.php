<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\DetailsPrescription;
use App\Models\Prescription;
use App\Models\Medicament;
use App\Models\FormeMedicament;
use App\Models\DosageMedicament;

class DetailsPrescriptionController extends Controller
{
    public function index()
    {
        $detailsPrescriptions = DetailsPrescription::with(['prescription', 'medicament', 'forme', 'dosage'])->get();
        return view('admin.details_prescriptions.index', compact('detailsPrescriptions'));
    }

    public function create($id_prescription)
    {
        $prescription = Prescription::findOrFail($id_prescription);
        $medicaments = Medicament::all();
        $formes = FormeMedicament::all();
        $dosages = DosageMedicament::all();

        return view('admin.details_prescriptions.create', compact('prescription', 'medicaments', 'formes', 'dosages'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_prescription' => 'required|exists:prescriptions,id',
            'medicaments' => 'required|array',
            'medicaments.*.id_medicament' => 'required|exists:medicaments,id',
            'medicaments.*.id_forme' => 'required|exists:formes_medicaments,id',
            'medicaments.*.id_dosage' => 'required|exists:dosages_medicaments,id',
            'medicaments.*.amount' => 'required|integer|min:1',
            'medicaments.*.frequency' => 'required|string|max:255',
        ]);

        $prescription = Prescription::find($request->id_prescription);
        $prescription->etat = 1;
        $prescription->save();

        foreach ($request->medicaments as $medicament) {
            DetailsPrescription::create([
                'id_prescription' => $request->id_prescription,
                'id_medicament' => $medicament['id_medicament'],
                'id_forme' => $medicament['id_forme'],
                'id_dosage' => $medicament['id_dosage'],
                'amount' => $medicament['amount'],
                'frequency' => $medicament['frequency'],
            ]);
        }

        return redirect()->route('admin.details_prescriptions.index')->with('success', 'Détails de la prescription créés avec succès.');
    }

    public function edit($id)
    {
        $detailsPrescription = DetailsPrescription::findOrFail($id);
        $prescriptions = Prescription::all();
        $medicaments = Medicament::all();
        $formes = FormeMedicament::all();
        $dosages = DosageMedicament::all();

        return view('admin.details_prescriptions.edit', compact('detailsPrescription', 'prescriptions', 'medicaments', 'formes', 'dosages'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'id_prescription' => 'required|exists:prescriptions,id',
            'id_medicament' => 'required|exists:medicaments,id',
            'id_forme' => 'required|exists:formes_medicaments,id',
            'id_dosage' => 'required|exists:dosages_medicaments,id',
            'amount' => 'required|integer|min:1',
            'frequency' => 'required|string|max:255',
        ]);

        $detailsPrescription = DetailsPrescription::findOrFail($id);
        $detailsPrescription->update([
            'id_prescription' => $request->id_prescription,
            'id_medicament' => $request->id_medicament,
            'id_forme' => $request->id_forme,
            'id_dosage' => $request->id_dosage,
            'amount' => $request->amount,
            'frequency' => $request->frequency,
        ]);

        return redirect()->route('admin.details_prescriptions.index')->with('success', 'Détails de la prescription mis à jour avec succès.');
    }

    public function destroy($id)
    {
        $detailsPrescription = DetailsPrescription::findOrFail($id);
        $detailsPrescription->delete();

        return redirect()->route('admin.details_prescriptions.index')->with('success', 'Détails de la prescription supprimés avec succès.');
    }
}
