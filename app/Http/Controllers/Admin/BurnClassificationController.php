<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BurnClassification;
use App\Models\Hospitalisation;

use Illuminate\Http\Request;

class BurnClassificationController extends Controller
{
    // Display a listing of burn classifications
    public function index()
    {

        $hospitalisations = Hospitalisation::with('patient')->get(); // Fetch all hospitalisations with patient data
        $classifications = BurnClassification::all();
        return view('admin.classification_burn.index', compact('classifications'));


    }


    // Show the form for creating a new burn classification
    public function create()
    {
        $hospitalisations = Hospitalisation::all(); // Fetch hospitalisations for the dropdown
        return view('admin.classification_burn.create',compact('hospitalisations'));
    }

    // Store a newly created burn classification in storage

    public function store(Request $request)
    {
        // Validate the request
        $validatedData = $request->validate([
            'hospitalisation_id' => 'required|exists:hospitalisations,hospitalisation_id',
            'surface_corporelle_brulee' => 'required|numeric|min:0|max:100',
            'tete' => 'nullable|numeric',
            'cou' => 'nullable|numeric',
            'torse_ant' => 'nullable|numeric',
            'torse_post' => 'nullable|numeric',
            'abdomen' => 'nullable|numeric',
            'membre_sup' => 'nullable|numeric',
            'membre_inf' => 'nullable|numeric',
            'mains_pieds' => 'nullable|numeric',
            'perinee' => 'nullable|numeric',
            'score_glascow' => 'nullable|numeric',
            'brulures_voies_respiratoires' => 'boolean',
        ]);

        // Create a new BurnClassification
        $burnClassification = BurnClassification::create($validatedData);

        // Redirect to the index route with a success message
        return redirect()->route('admin.classification_burn.index')->with('success', 'Burn classification saved successfully!');
    }


    public function storee(Request $request)
    {
        // Validate the request
        $validatedData = $request->validate([
            'hospitalisation_id' => 'required|exists:hospitalisations,hospitalisation_id',
            'surface_corporelle_brulee' => 'required|numeric|min:0|max:100',
            'tete' => 'nullable|numeric',
            'cou' => 'nullable|numeric',
            'torse_ant' => 'nullable|numeric',
            'torse_post' => 'nullable|numeric',
            'abdomen' => 'nullable|numeric',
            'membre_sup' => 'nullable|numeric',
            'membre_inf' => 'nullable|numeric',
            'mains_pieds' => 'nullable|numeric',
            'perinee' => 'nullable|numeric',
            'score_glascow' => 'nullable|numeric',
            'brulures_voies_respiratoires' => 'required|boolean',
        ]);

        // Create a new BurnClassification
        $burnClassification = BurnClassification::create($validatedData);

        // Return a response
        return response()->json([
            'message' => 'Burn classification saved successfully!',
            'data' => $burnClassification,
        ], 201);
    }



    // Display the specified burn classification
    public function show($id)
    {
        $burnClassification = BurnClassification::findOrFail($id);
        return view('admin.classification_burn.show', compact('burnClassification'));
    }

    // Show the form for editing the specified burn classification
    public function edit($id)
    {
        $burnClassification = BurnClassification::findOrFail($id);
        return view('admin.classification_burn.edit', compact('burnClassification'));
    }

    // Update the specified burn classification in storage
    public function update(Request $request, $id)
    {
        $request->validate([
            'surface_corporelle_brulee' => 'required|numeric|min:0|max:100',
            'tete' => 'nullable|numeric|min:0|max:100',
            'cou' => 'nullable|numeric|min:0|max:100',
            'torse_ant' => 'nullable|numeric|min:0|max:100',
            'torse_post' => 'nullable|numeric|min:0|max:100',
            'abdomen' => 'nullable|numeric|min:0|max:100',
            'membre_sup' => 'nullable|numeric|min:0|max:100',
            'membre_inf' => 'nullable|numeric|min:0|max:100',
            'mains_pieds' => 'nullable|numeric|min:0|max:100',
            'score_glascow' => 'nullable|numeric|min:0|max:100',
            'perinee' => 'nullable|numeric|min:0|max:100',
            'brulures_voies_respiratoires' => 'boolean',
        ]);

        $burnClassification = BurnClassification::findOrFail($id);
        $burnClassification->update($request->all());
        return redirect()->route('classification_burn.index')->with('success', 'Burn classification updated successfully.');
    }

    // Remove the specified burn classification from storage
    public function destroy($id)
    {
        $burnClassification = BurnClassification::findOrFail($id);
        $burnClassification->delete();
        return redirect()->route('classification_burn.index')->with('success', 'Burn classification deleted successfully.');
    }
}
