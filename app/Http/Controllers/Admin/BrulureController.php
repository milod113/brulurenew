<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Brulure;
use App\Models\Hospitalisation;

use Illuminate\Http\Request;

class BrulureController extends Controller
{
    // Display a listing of the brulures
    public function index()
    {
        $brulures = Brulure::with('hospitalisation.patient')->get(); // Eager load patient data
        return view('admin.brulures.index', compact('brulures'));
    }

    // Show the form for creating a new brulure
    public function create()
    {
        // Fetch all hospitalisations to display in the dropdown
        $hospitalisations = Hospitalisation::all(); // Adjust the model name as necessary
        return view('admin.brulures.create', compact('hospitalisations'));
    }

    // Store a newly created brulure in storage
    public function store(Request $request)
    {
        $request->validate([
            'hospitalisation_id' => 'required|exists:hospitalisations,hospitalisation_id',
            'date_accident' => 'required|date',
            'lieu_accident' => 'required|string|max:255',
            'cause_brulure' => 'required|string|max:255',
            'agent_responsable' => 'nullable|string|max:255',
            'duree_exposition' => 'nullable|integer',
            'perte_connaissance' => 'boolean',
            'premiers_soins' => 'nullable|string',
            'refroidissement' => 'boolean',
            'antiseptiques' => 'boolean',
            'pansements_urgence' => 'boolean',
            'autres_gestes' => 'nullable|string',
        ]);

        Brulure::create($request->all());

        return redirect()->route('admin.brulures.index')->with('success', 'Brulure created successfully.');
    }

    // Show the form for editing the specified brulure
    public function edit($id)
    {
        $hospitalisations = Hospitalisation::all(); // Adjust the model name as necessary
        $brulure = Brulure::findOrFail($id);
        return view('admin.brulures.edit', compact('brulure','hospitalisations'));
    }

    // Update the specified brulure in storage
    public function update(Request $request, $id)
    {
        $request->validate([
            'hospitalisation_id' => 'required|exists:hospitalisations,hospitalisation_id',
            'date_accident' => 'required|date',
            'lieu_accident' => 'required|string|max:255',
            'cause_brulure' => 'required|string|max:255',
            'agent_responsable' => 'nullable|string|max:255',
            'duree_exposition' => 'nullable|integer',
            'perte_connaissance' => 'boolean',
            'premiers_soins' => 'nullable|string',
            'refroidissement' => 'boolean',
            'antiseptiques' => 'boolean',
            'pansements_urgence' => 'boolean',
            'autres_gestes' => 'nullable|string',
        ]);

        $brulure = Brulure::findOrFail($id);
        $brulure->update($request->all());

        return redirect()->route('admin.brulures.index')->with('success', 'Brulure updated successfully.');
    }

    // Remove the specified brulure from storage
    public function destroy($id)
    {
        $brulure = Brulure::findOrFail($id);
        $brulure->delete();

        return redirect()->route('admin.brulures.index')->with('success', 'Brulure deleted successfully.');
    }
    public function show($id)
    {
        $brulure = Brulure::findOrFail($id);
        $hospitalisations = Hospitalisation::all(); // Assuming you need hospitalisation data

        return view('admin.brulures.show', compact('brulure', 'hospitalisations'));
    }


}
