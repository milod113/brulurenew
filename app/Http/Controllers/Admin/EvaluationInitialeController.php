<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\EvaluationInitiale;
use App\Models\Hospitalisation; // Import Hospitalisation model
use Illuminate\Http\Request;

class EvaluationInitialeController extends Controller
{
    // Display a listing of the evaluations
    public function index()
    {
        $evaluations = EvaluationInitiale::with('hospitalisation.patient')->get();
        return view('admin.evaluation_initiale.index', compact('evaluations'));
    }




    // Show the form for creating a new evaluation
    public function create()
    {
        $hospitalisations = Hospitalisation::all(); // Fetch hospitalisations for the dropdown
        return view('admin.evaluation_initiale.create', compact('hospitalisations'));
    }

    // Store a newly created evaluation in storage
    public function store(Request $request)
    {
        $request->validate([
            'hospitalisation_id' => 'required|exists:hospitalisations,hospitalisation_id',
            'date_evaluation' => 'required|date',
            'etat_general' => 'required|string',
            'tension_arterielle' => 'required|string',
            'frequence_cardiaque' => 'required|integer',
            'frequence_respiratoire' => 'required|integer',
            'temperature_corporelle' => 'required|numeric',
            'saturation_o2' => 'required|numeric',
            'douleur_eva' => 'required|integer',
            'etat_psychologique' => 'required|string',
        ]);

        EvaluationInitiale::create($request->all());
        return redirect()->route('admin.evaluation_initiale.index')->with('success', 'Evaluation created successfully.');
    }

    // Show the form for editing the specified evaluation
    public function edit($id)
    {
        $evaluation = EvaluationInitiale::findOrFail($id);
        $hospitalisations = Hospitalisation::all();
        return view('admin.evaluation_initiale.edit', compact('evaluation', 'hospitalisations'));
    }

    // Update the specified evaluation in storage
    public function update(Request $request, $id)
    {
        $request->validate([
            'hospitalisation_id' => 'required|exists:hospitalisations,hospitalisation_id',
            'date_evaluation' => 'required|date',
            'etat_general' => 'required|string',
            'tension_arterielle' => 'required|string',
            'frequence_cardiaque' => 'required|integer',
            'frequence_respiratoire' => 'required|integer',
            'temperature_corporelle' => 'required|numeric',
            'saturation_o2' => 'required|numeric',
            'douleur_eva' => 'required|integer',
            'etat_psychologique' => 'required|string',
        ]);

        $evaluation = EvaluationInitiale::findOrFail($id);
        $evaluation->update($request->all());
        return redirect()->route('admin.evaluation_initiale.index')->with('success', 'Evaluation updated successfully.');
    }

    // Remove the specified evaluation from storage
    public function destroy($id)
    {
        $evaluation = EvaluationInitiale::findOrFail($id);
        $evaluation->delete();
        return redirect()->route('admin.evaluation_initiale.index')->with('success', 'Evaluation deleted successfully.');
    }
    public function show($id)
    {
        $evaluation = EvaluationInitiale::findOrFail($id);
        $hospitalisations = Hospitalisation::all();
        return view('admin.evaluation_initiale.show', compact('evaluation', 'hospitalisations'));
    }


}
