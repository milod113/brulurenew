<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ScoreDeGlascow;
use Illuminate\Http\Request;
use App\Models\Hospitalisation;

class ScoreDeGlascowController extends Controller
{
    // Display a listing of the score de Glasgow records
    public function index()
    {
        $scores = ScoreDeGlascow::with('hospitalisation.patient')->get();
        return view('admin.score_de_glascow.index', compact('scores'));
    }

    // Show the form for creating a new score de Glasgow record
    public function create()
    {
        $hospitalisations = Hospitalisation::all(); // Fetch hospitalisations for the dropdown
        return view('admin.score_de_glascow.create',compact(('hospitalisations')));
    }

    // Store a newly created score de Glasgow record
    public function store(Request $request)
    {
        $request->validate([
            'hospitalisation_id' => 'required|exists:hospitalisations,hospitalisation_id',
            'ouverture_des_yeux' => 'nullable|integer|min:1|max:4', // Keep as integer
            'reponse_verbale' => 'nullable|integer|min:1|max:5',     // Keep as integer
            'reponse_motrice' => 'nullable|integer|min:1|max:6',     // Keep as integer
            'score_total' => 'nullable|integer|min:3|max:15',        // Keep as integer
            'ouverture_des_yeuxs' => 'nullable|string|max:255',      // New string field
            'reponse_verbales' => 'nullable|string|max:255',         // New string field
            'reponse_motrices' => 'nullable|string|max:255',         // New string field
        ]);

        // Create a new ScoreDeGlascow record using the validated data
        ScoreDeGlascow::create([
            'hospitalisation_id' => $request->hospitalisation_id,
            'ouverture_des_yeux' => $request->ouverture_des_yeux,
            'reponse_verbale' => $request->reponse_verbale,
            'reponse_motrice' => $request->reponse_motrice,
            'score_total' => $request->score_total,
            'ouverture_des_yeuxs' => $request->ouverture_des_yeuxs, // New string field
            'reponse_verbales' => $request->reponse_verbales,        // New string field
            'reponse_motrices' => $request->reponse_motrices,        // New string field
        ]);

        return redirect()->route('admin.glasgow_score.index')->with('success', 'Score de Glasgow created successfully.');
    }

    // Show the specified score de Glasgow record
    public function show($id)
    {
        // Load the related hospitalisation and patient information
        $evaluation = ScoreDeGlascow::findOrFail($id);

        return view('admin.score_de_glascow.show', compact('evaluation'));
    }

    // Show the form for editing the specified score de Glasgow record
    public function edit($id)
    {
        $glasgowScore = ScoreDeGlascow::findOrFail($id); // Fetch the Glasgow score by ID
        $hospitalisations = Hospitalisation::all(); // Fetch all hospitalizations
        return view('admin.score_de_glascow.edit', compact('glasgowScore', 'hospitalisations')); // Pass the data to the view
    }

    // Update the specified score de Glasgow record
    public function update(Request $request, ScoreDeGlascow $scoreDeGlascow)
    {
        $request->validate([
            'hospitalisation_id' => 'required|exists:hospitalisations,hospitalisation_id',
            'ouverture_des_yeux' => 'nullable|integer|min:1|max:4', // Keep as integer
            'reponse_verbale' => 'nullable|integer|min:1|max:5',     // Keep as integer
            'reponse_motrice' => 'nullable|integer|min:1|max:6',     // Keep as integer
            'score_total' => 'nullable|integer|min:3|max:15',        // Keep as integer
            'ouverture_des_yeuxs' => 'nullable|string|max:255',      // New string field
            'reponse_verbales' => 'nullable|string|max:255',         // New string field
            'reponse_motrices' => 'nullable|string|max:255',         // New string field
        ]);

        // Update the ScoreDeGlascow record using the validated data
        $scoreDeGlascow->update([
            'hospitalisation_id' => $request->hospitalisation_id,
            'ouverture_des_yeux' => $request->ouverture_des_yeux,
            'reponse_verbale' => $request->reponse_verbale,
            'reponse_motrice' => $request->reponse_motrice,
            'score_total' => $request->score_total,
            'ouverture_des_yeuxs' => $request->ouverture_des_yeuxs, // New string field
            'reponse_verbales' => $request->reponse_verbales,        // New string field
            'reponse_motrices' => $request->reponse_motrices,        // New string field
        ]);

        return redirect()->route('admin.glasgow_score.index')->with('success', 'Score de Glasgow updated successfully.');
    }

    // Remove the specified score de Glasgow record
    public function destroy(ScoreDeGlascow $scoreDeGlascow)
    {
        // No need to use findOrFail, $scoreDeGlascow is already an instance
        $scoreDeGlascow->delete();
        return redirect()->route('admin.glasgow_score.index')->with('success', 'Score de Glasgow deleted successfully.');
    }
}
