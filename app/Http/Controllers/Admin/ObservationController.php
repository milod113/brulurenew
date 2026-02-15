<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Observation;
use App\Models\Hospitalisation;
use Illuminate\Http\Request;

class ObservationController extends Controller
{
    // Display a listing of the observations
    public function index()
    {
        $observations = Observation::with(['hospitalisation', 'user'])->get();
        return view('admin.observations.index', compact('observations'));
    }
    public function indexx()
    {
        $observations = Observation::paginate(10); // Adjust the number as needed
        return view('admin.observations.index', compact('observations'));
    }
    // Show the form for creating a new observation
    public function create()
    {
        $hospitalisations = Hospitalisation::all(); // Fetch hospitalisations for selection
        return view('admin.observations.create', compact('hospitalisations'));
    }

    public function createobservation($hospitalisation_id)
    {
        $hospitalisation = Hospitalisation::findOrFail($hospitalisation_id);

        return view('admin.observations.create_o', compact('hospitalisation'));
    }











    // Store a newly created observation
    public function store(Request $request)
    {
        $request->validate([
            'hospitalisation_id' => 'required|integer|exists:hospitalisations,hospitalisation_id',
            'user_id' => 'required|integer|exists:users,id',
            'titre_observation' => 'required|string|max:255',
            'observation' => 'required|string',
            'datetime' => 'required|date',
        ]);

        Observation::create($request->all());
        return redirect()->route('admin.observations.index')->with('success', 'Observation created successfully.');
    }

    // Display the specified observation
    public function show($id)
    {
        $observation = Observation::with(['hospitalisation'])->findOrFail($id);
        return view('admin.observations.show', compact('observation'));
    }
    public function show1($id)
    {
      // Get the current observation by hospitalisation_id
        $observation = Observation::with(['hospitalisation.patient', 'user'])
         ->where('hospitalisation_id', $id)
         ->firstOrFail();
        // Get all observations for the specified hospitalisation ID
        $allObservations = Observation::where('hospitalisation_id', $observation->hospitalisation_id)
                                      ->orderBy('datetime', 'desc')
                                      ->get();

        // Find current index and get next/previous observations
        $currentIndex = $allObservations->search(function($item) use ($observation) {
            return $item->id === $observation->id;
        });

        $previousObservation = $currentIndex > 0 ? $allObservations[$currentIndex - 1] : null;
        $nextObservation = $currentIndex < $allObservations->count() - 1 ? $allObservations[$currentIndex + 1] : null;

        // Count total observations
        $totalObservations = $allObservations->count();

        return view('admin.observations.show1', compact(
            'observation',
            'allObservations',
            'previousObservation',
            'nextObservation',
            'currentIndex',
            'totalObservations'
        ));
    }

    public function getObservation($id)
    {
        $observation = Observation::with('hospitalisation')->findOrFail($id);
        return response()->json($observation);
    }



    // Show the form for editing the specified observation
    public function edit($id)
    {
        $observation = Observation::findOrFail($id);
        $hospitalisations = Hospitalisation::all(); // Fetch hospitalisations for selection
        return view('admin.observations.edit', compact('observation', 'hospitalisations'));
    }

    // Update the specified observation
    public function update(Request $request, $id)
    {
        $request->validate([
            'hospitalisation_id' => 'required|integer|exists:hospitalisations,hospitalisation_id',
            'user_id' => 'required|integer|exists:users,id',
            'titre_observation' => 'required|string|max:255',
            'observation' => 'required|string',
            'datetime' => 'required|date',
        ]);

        $observation = Observation::findOrFail($id);
        $observation->update($request->all());
        return redirect()->route('admin.observations.index')->with('success', 'Observation updated successfully.');
    }

    // Remove the specified observation
    public function destroy($id)
    {
        $observation = Observation::findOrFail($id);
        $observation->delete();
        return redirect()->route('admin.observations.index')->with('success', 'Observation deleted successfully.');
    }
}
