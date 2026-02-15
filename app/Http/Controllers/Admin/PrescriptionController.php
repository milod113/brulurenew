<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Prescription;
use App\Models\Hospitalisation;
use App\Models\Personne;

use App\Models\DetailsPrescription;

class PrescriptionController extends Controller
{

    public function search(Request $request)
{
    $validatedData = $request->validate([
        'start_date' => 'required|date',
        'end_date' => 'required|date|after_or_equal:start_date',
    ]);

    $prescriptions = Prescription::whereBetween('date', [$validatedData['start_date'], $validatedData['end_date']])->get();

    return view('admin.prescriptions.index', compact('prescriptions'));
}

public function index()
{
    $prescriptions = Prescription::with('hospitalisation.patient', 'personne')->get();
    return view('admin.prescriptions.index', compact('prescriptions'));
}


    public function show($id_prescription)
    {
        // Récupérer la prescription avec les détails et les relations
        $prescription = Prescription::with('hospitalisation.patient', 'personne')->findOrFail($id_prescription);

        // Récupérer les détails de la prescription avec les relations (médicament, forme, dosage)
        $details = DetailsPrescription::where('id_prescription', $id_prescription)
            ->with(['medicament', 'forme', 'dosage'])
            ->get();

        return view('admin.details_prescriptions.show', compact('prescription', 'details'));
    }











    public function print($id_prescription)
    {
        // Récupérer la prescription avec les détails et les relations
        $prescription = Prescription::with('hospitalisation.patient', 'personne')->findOrFail($id_prescription);

        // Récupérer les détails de la prescription avec les relations (médicament, forme, dosage)
        $details = DetailsPrescription::where('id_prescription', $id_prescription)
            ->with(['medicament', 'forme', 'dosage'])
            ->get();

        return view('admin.prescriptions.print', compact('prescription', 'details'));
    }

    public function create()
    {
        // Fetch all hospitalisations
        $hospitalisations = Hospitalisation::all();

        // Fetch only personnes with grade_id = 185 or 186
        $personnes = Personne::whereIn('grade_id', [185, 186])->get();

        return view('admin.prescriptions.create', compact('hospitalisations', 'personnes'));
    }


    public function store(Request $request)
    {
        // Validate incoming request data
        $request->validate([
            'date' => 'required|date',
            'id_hospitalisation' => 'required|exists:hospitalisations,hospitalisation_id', // Validate foreign key
            'id_personne' => 'required|exists:personne,id', // Validate the person ID
        ]);

        // Create the prescription with date, hospitalisation ID, and person ID
        Prescription::create([
            'date' => $request->date,
            'id_hospitalisation' => $request->id_hospitalisation,
            'id_personne' => $request->id_personne, // Include person ID
        ]);

        return redirect()->route('admin.prescriptions.index')->with('success', 'Prescription created successfully. Add details now.');
    }


    public function edit($id)
    {
        $prescription = Prescription::findOrFail($id); // Fetch the prescription by ID
        $hospitalisations = Hospitalisation::all(); // Fetch all hospitalisations

        return view('admin.prescriptions.edit', compact('prescription', 'hospitalisations'));
    }

    public function update(Request $request, $id)
    {
        // Validate incoming request data
        $request->validate([
            'date' => 'required|date',
            'id_hospitalisation' => 'required|exists:hospitalisations,hospitalisation_id', // Validate foreign key
            'id_personne' => 'required|exists:personne,id', // Validate the person ID
        ]);

        $prescription = Prescription::findOrFail($id); // Fetch the prescription by ID

        // Update the prescription with new values
        $prescription->update([
            'date' => $request->date,
            'id_hospitalisation' => $request->id_hospitalisation,
            'id_personne' => $request->id_personne, // Include person ID
        ]);

        return redirect()->route('admin.prescriptions.index')->with('success', 'Prescription updated successfully.');
    }


    public function destroy($id)
    {
        $prescription = Prescription::findOrFail($id); // Fetch the prescription by ID
        $prescription->delete(); // Delete the prescription

        return redirect()->route('admin.prescriptions.index')->with('success', 'Prescription deleted successfully.');
    }
}
