<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Hospitalisation;
use App\Models\EvaluationInitiale;
use App\Models\EvaluationRespiratoire;
use App\Models\BurnClassification;
use App\Models\Brulure;
use App\Models\Patient;
use App\Models\ScoreDeGlascow;
use App\Models\Salle;
use App\Models\Lit;

class HospitalisationController extends Controller
{
    // Display a listing of the hospitalisations
    public function index()
    {
        $hospitalisations = Hospitalisation::with('patient')->get(); // Fetch all hospitalisations with patient data
        return view('admin.hospitalisations.index', compact('hospitalisations')); // Pass data to the view
    }


















    // Show the form for creating a new hospitalisation
    public function create()
    {
        $patients = Patient::all();
        $salles = Salle::all(); // Fetch all rooms
        $lits = Lit::all();     // Fetch all beds

        return view('admin.hospitalisations.create', compact('patients', 'salles', 'lits'));
    }
    public function getLitsBySalle($id)
    {
        $lits = Lit::where('salle_id', $id)
                    ->where('disponible', 1)
                    ->get(['id', 'numero']);

        return response()->json($lits);
    }

    public function showLitsBySalle($salle_id)
    {
        $lits = Lit::where('salle_id', $salle_id)
            ->with(['hospitalisation' => function ($query) {
                $query->where('sortie', false)->with('patient');
            }])
            ->get();
            $numeroSalle = Salle::find($salle_id)->nom; // Assure-toi que la salle possède un attribut 'numero'

        return view('admin.lits.par_salle', compact('lits', 'numeroSalle'));
    }


    // Store a newly created hospitalisation in storage
    public function store(Request $request)
    {
        $request->validate([
            'patient_id' => 'required|exists:patients,patient_id', // Ensure the correct column name
            'date_admission' => 'required|date',
            'date_sortie' => 'nullable|date',
            'motif_hospitalisation' => 'required|string|max:255',
            'service_hospitalisation' => 'required|string|max:255',
            'id_salle' => 'required|exists:salles,id',
            'id_lit' => 'required|exists:lits,id',
            'medecin_traitant' => 'nullable|string|max:255',
            'notes' => 'nullable|string',
            'sortie' => 'boolean', // Add validation for the sortie attribute
        ]);

        // Create the hospitalisation with service_id set to 1 and include sortie
        Hospitalisation::create(array_merge($request->all(), [
            'service_id' => 1,
            'sortie' => $request->input('sortie', false) // Default to false if not provided
        ]));
        Lit::where('id', $request->id_lit)->update(['disponible' => 0]);

        return redirect()->route('admin.hospitalisations.index')->with('success', 'Hospitalisation created successfully.');
    }

    // Show the form for editing the specified hospitalisation
    public function edit($id)
    {
        $hospitalisation = Hospitalisation::findOrFail($id);
        $patients = Patient::all(); // Fetch all patients for the dropdown
        return view('admin.hospitalisations.edit', compact('hospitalisation', 'patients')); // Adjust as needed
    }

    // Update the specified hospitalisation in storage
    public function update(Request $request, $id)
    {
        $request->validate([
            'patient_id' => 'required|exists:patients,patient_id', // Ensure the correct column name
            'date_admission' => 'required|date',
            'date_sortie' => 'nullable|date',
            'motif_hospitalisation' => 'required|string|max:255',
            'service_hospitalisation' => 'required|string|max:255',
            'chambre' => 'nullable|string|max:255',
            'lit' => 'nullable|string|max:255',
            'medecin_traitant' => 'nullable|string|max:255',
            'notes' => 'nullable|string',
        ]);

        $hospitalisation = Hospitalisation::findOrFail($id);

        // Set service_id to 1
        $hospitalisation->service_id = 1;

        // Update the rest of the fields
        $hospitalisation->update($request->all());

        return redirect()->route('admin.hospitalisations.index')->with('success', 'Hospitalisation updated successfully.');
    }

    // Remove the specified hospitalisation from storage
    public function destroy($id)
    {
        $hospitalisation = Hospitalisation::findOrFail($id);
        $hospitalisation->delete();
        return redirect()->route('admin.hospitalisations.index')->with('success', 'Hospitalisation deleted successfully.');
    }
    public function show($id)
    {
        // Retrieve the hospitalisation by its ID
        $hospitalisation = Hospitalisation::with('patient')->findOrFail($id);
        // Return the show view with the hospitalisation data
        return view('admin.hospitalisations.show', compact('hospitalisation'));
    }


    public function report($hospitalisationId)
    {

        $hospitalisation = Hospitalisation::with('patient')->findOrFail($hospitalisationId);
        $patient = $hospitalisation->patient; // Get the patient directly from the
        $brulure = Brulure::with('hospitalisation')->where('hospitalisation_id', $hospitalisation->hospitalisation_id)->firstOrFail();
        $evaluationi = EvaluationInitiale::with('hospitalisation')->where('hospitalisation_id', $hospitalisation->hospitalisation_id)->firstOrFail();
        $evaluationr = EvaluationRespiratoire::with('hospitalisation')->where('hospitalisation_id', $hospitalisation->hospitalisation_id)->firstOrFail();
        $classification = BurnClassification::with('hospitalisation')->where('hospitalisation_id', $hospitalisation->hospitalisation_id)->firstOrFail();
        $evaluation = ScoreDeGlascow::with('hospitalisation')->where('hospitalisation_id', $hospitalisation->hospitalisation_id)->firstOrFail();

        // Return the view with all the retrieved data
        return view('admin.hospitalisations.report', compact('patient', 'hospitalisation', 'brulure', 'evaluationi', 'evaluationr', 'classification','evaluation'));
    }

    public function getPatientAge($id)
    {
        $hospitalisation = Hospitalisation::with('patient')->find($id);

        if ($hospitalisation && $hospitalisation->patient) {
            $dateOfBirth = new \Carbon\Carbon($hospitalisation->patient->date_de_naissance);
            $age = $dateOfBirth->age;

            // Retrieve antecedents médicaux directly from the patient
            $antecedentsMedicaux = $hospitalisation->patient->antecedents_medicaux; // Assuming it's a direct column

            return response()->json([
                'age' => $age,
                'antecedents_medicaux' => $antecedentsMedicaux
            ]);
        }

        return response()->json(['error' => 'Hospitalisation not found'], 404);
    }



}
