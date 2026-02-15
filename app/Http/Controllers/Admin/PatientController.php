<?php



namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Patient;
use App\Models\Hospitalisation;
use App\Models\EvaluationInitiale;
use App\Models\EvaluationRespiratoire;
use App\Models\BurnClassification;
use App\Models\Brulure;
use Illuminate\Http\Request;
class PatientController extends Controller
{
    // Display a listing of the patients
    public function index()
    {
        $patients = Patient::all(); // Fetch all patients
        return view('admin.patients.index', compact('patients')); // Pass patients data to the view
    }

    // Show the form for creating a new patient
    public function create()
    {
        return view('admin.patients.create'); // Adjust as needed
    }

    // Store a newly created patient in storage
    public function store(Request $request)
    {
        $request->validate([
            'nom' => 'required|string|max:255',
            'weight' => 'nullable|numeric|min:0|max:500', // Weight attribute
            'diuresis_rate' => 'nullable|numeric|min:0', // Diuresis rate attribute
            'prenom' => 'required|string|max:255',
            'date_de_naissance' => 'required|date',
            'sexe' => 'required|string|max:10',
            'numero_dossier_medical' => 'required|string|max:255',
            'adresse' => 'nullable|string|max:255',
            'telephone' => 'nullable|string|max:15',
            'nom_contact_urgence' => 'nullable|string|max:255',
            'telephone_contact_urgence' => 'nullable|string|max:15',
            'allergies' => 'nullable|string',
            'antecedents_medicaux' => 'nullable|string',
            'antecedents_chirurgicaux' => 'nullable|string',
        ]);

        // Calculate expected diuresis
        $weight = $request->input('weight');
        $diuresisRate = $request->input('diuresis_rate') ?? 1.5; // Default rate if not provided

        // Calculate expected diuresis in mL/day
        $expectedDiuresis = $weight * $diuresisRate * 24;

        // Create the patient and store expected diuresis
        Patient::create(array_merge($request->all(), ['expected_diuresis' => $expectedDiuresis]));

        return redirect()->route('admin.patients.index')->with('success', 'Patient created successfully.');
    }

    // Show the form for editing the specified patient
    public function edit($id)
    {
        $patient = Patient::findOrFail($id);
        return view('admin.patients.edit', compact('patient')); // Adjust as needed
    }
    public function show($id)
    {
        // Retrieve the patient by ID or fail
        $patient = Patient::findOrFail($id);

        // Return the view with the patient data
        return view('admin.patients.show', compact('patient'));
    }
    // Update the specified patient in storage
    public function update(Request $request, $id)
    {
        $request->validate([
            'nom' => 'required|string|max:255',
            'weight' => 'nullable|numeric|min:0|max:500',
            'diuresis_rate' => 'nullable|numeric|min:0',
            'prenom' => 'required|string|max:255',
            'date_de_naissance' => 'required|date',
            'sexe' => 'required|string|max:10',
            'numero_dossier_medical' => 'required|string|max:255',
            'adresse' => 'nullable|string|max:255',
            'telephone' => 'nullable|string|max:15',
            'nom_contact_urgence' => 'nullable|string|max:255',
            'telephone_contact_urgence' => 'nullable|string|max:15',
            'allergies' => 'nullable|string',
            'antecedents_medicaux' => 'nullable|string',
            'antecedents_chirurgicaux' => 'nullable|string',
        ]);

        $patient = Patient::findOrFail($id);

        // Calculate expected diuresis
        $weight = $request->input('weight');
        $diuresisRate = $request->input('diuresis_rate') ?? 1.5; // Default if not provided

        // Calculate expected diuresis in mL/day
        $expectedDiuresis = $weight * $diuresisRate * 24;

        // Update patient with expected diuresis
        $patient->update(array_merge($request->all(), ['expected_diuresis' => $expectedDiuresis]));

        return redirect()->route('admin.patients.index')->with('success', 'Patient updated successfully.');
    }

    // Remove the specified patient from storage
    public function destroy($id)
    {
        $patient = Patient::findOrFail($id);
        $patient->delete();
        return redirect()->route('admin.patients.index')->with('success', 'Patient deleted successfully.');
    }



}
