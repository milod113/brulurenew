<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\EvaluationRespiratoire;
use App\Models\Hospitalisation; // Import Hospitalisation model
use Illuminate\Http\Request;

class EvaluationRespiratoireController extends Controller
{




    // Display a listing of the evaluations
    public function index()
    {
        $evaluations = EvaluationRespiratoire::with('hospitalisation.patient')->get();
        return view('admin.evaluation_respiratoire.index', compact('evaluations'));
    }

    // Show the form for creating a new evaluation
    public function create()
    {
        $hospitalisations = Hospitalisation::all(); // Fetch all hospitalisations
        return view('admin.evaluation_respiratoire.create', compact('hospitalisations'));
    }

    // Store a newly created evaluation in storage
    public function store(Request $request)
    {
        // Validate the incoming request
        $request->validate([
            'hospitalisation_id' => 'required|exists:hospitalisations,hospitalisation_id',
            'signes_brulure_voies_aeriennes' => 'required',
            'signe_suie' => 'required',
            'enrouement' => 'required',
            'dyspnee' => 'required',
            'oxygénotherapie' => 'required',
            'oxygénotherapie_debit' => 'nullable|string|max:50',
            'toux_productive' => 'required',
            'gaz_du_sang' => 'required|string',
            'radiographie_thoracique' => 'required|string',
        ]);

        // Prepare data for insertion
        $data = [
            'hospitalisation_id' => $request->hospitalisation_id,
            'signes_brulure_voies_aeriennes' => $request->signes_brulure_voies_aeriennes === 'Oui' ? 1 : 0,
            'signe_suie' => $request->signe_suie === 'Présence' ? 1 : 0,
            'enrouement' => $request->enrouement === 'Présence' ? 1 : 0,
            'date_evaluation' => $request->date_evaluation,

            'dyspnee' => $request->dyspnee === 'Oui' ? 1 : 0,
            'oxygénotherapie' => $request->oxygénotherapie === 'Oui' ? 1 : 0,
            'oxygénotherapie_debit' => $request->oxygénotherapie_debit,
            'toux_productive' => $request->toux_productive === 'Oui' ? 1 : 0,
            'gaz_du_sang' => $request->gaz_du_sang,
            'radiographie_thoracique' => $request->radiographie_thoracique,
        ];

        // Create a new record in the database
        EvaluationRespiratoire::create($data);

        // Redirect or return response
        return redirect()->route('admin.evaluation_respiratoire.index')->with('success', 'Évaluation Respiratoire ajoutée avec succès.');
    }

    // Display the specified evaluation
    public function show($id)
    {
        $hospitalisations = Hospitalisation::all();
        $evaluation = EvaluationRespiratoire::with('hospitalisation')->findOrFail($id);
        return view('admin.evaluation_respiratoire.show', compact('evaluation','hospitalisations'));
    }

    // Show the form for editing the specified evaluation
    public function edit($id)
    {
        $evaluation = EvaluationRespiratoire::findOrFail($id);
        $hospitalisations = Hospitalisation::all();
        return view('admin.evaluation_respiratoire.edit', compact('evaluation', 'hospitalisations'));
    }

    // Update the specified evaluation in storage
    public function update(Request $request, $id)
    {
        // Validate the incoming request
        $request->validate([
            'hospitalisation_id' => 'required|exists:hospitalisations,hospitalisation_id',
            'signes_brulure_voies_aeriennes' => 'required',
            'signe_suie' => 'required',
            'enrouement' => 'required',
            'dyspnee' => 'required',
            'oxygénotherapie' => 'required',
            'oxygénotherapie_debit' => 'nullable|string|max:50',
            'toux_productive' => 'required',
            'gaz_du_sang' => 'required|string',
            'radiographie_thoracique' => 'required|string',
        ]);

        // Find the existing record
        $evaluation = EvaluationRespiratoire::findOrFail($id);

        // Prepare data for updating
        $data = [
            'hospitalisation_id' => $request->hospitalisation_id,
            'signes_brulure_voies_aeriennes' => $request->signes_brulure_voies_aeriennes === 'Oui' ? 1 : 0,
            'signe_suie' => $request->signe_suie === 'Présence' ? 1 : 0,
            'enrouement' => $request->enrouement === 'Présence' ? 1 : 0,
            'date_evaluation' => $request->date_evaluation,
            'dyspnee' => $request->dyspnee === 'Oui' ? 1 : 0,
            'oxygénotherapie' => $request->oxygénotherapie === 'Oui' ? 1 : 0,
            'oxygénotherapie_debit' => $request->oxygénotherapie_debit,
            'toux_productive' => $request->toux_productive === 'Oui' ? 1 : 0,
            'gaz_du_sang' => $request->gaz_du_sang,
            'radiographie_thoracique' => $request->radiographie_thoracique,
        ];

        // Update the existing record in the database
        $evaluation->update($data);

        // Redirect or return response
        return redirect()->route('admin.evaluation_respiratoire.index')->with('success', 'Évaluation Respiratoire mise à jour avec succès.');
    }

    // Remove the specified evaluation from storage
    public function destroy($id)
    {
        $evaluation = EvaluationRespiratoire::findOrFail($id);
        $evaluation->delete();

        return redirect()->route('admin.evaluation_respiratoire.index')->with('success', 'Évaluation respiratoire supprimée avec succès.');
    }
}
