<?php

namespace App\Http\Controllers\Reanimation;

use App\Http\Controllers\Controller;
use App\Models\Hemodynamic;
use App\Models\Hospitalisation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class HemodynamicController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $hospitalisations = Hospitalisation::with('patient')->get(); // Fetch all hospitalisations with patient data
        $hemodynamics = Hemodynamic::with('hospitalisation')->get();
        return view('reanimation.hemodynamics.index', compact('hemodynamics','hospitalisations'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $hospitalisations = Hospitalisation::all(); // Fetch all hospitalisations
        return view('reanimation.hemodynamics.create',compact('hospitalisations'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Validate the incoming request
        $validator = Validator::make($request->all(), [
            'hospitalisation_id' => 'required|exists:hospitalisations,hospitalisation_id',
            'heart_rate' => 'required|integer',
            'blood_pressure_systolic' => 'required|integer',
            'blood_pressure_diastolic' => 'required|integer',
            'hematocrit' => 'required|numeric',
            'hemoglobin' => 'required|numeric',
            'lactate' => 'required|numeric',
            'urine_output' => 'required|numeric',
            'fluid_intake' => 'required|numeric',
            'pvc' => 'required|numeric',
            'temperature' => 'required|numeric',
            'notes' => 'nullable|string',
            'date' => 'required|date',  // New validation rule
            'time' => 'required|date_format:H:i',  // New validation rule

        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        // Create a new hemodynamic record
        Hemodynamic::create($request->all());

        return redirect()->route('admin.hemodynamics.index')->with('success', 'Hemodynamic data saved successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $hemodynamic = Hemodynamic::with('hospitalisation')->findOrFail($id);
        return view('reanimation.hemodynamics.show', compact('hemodynamic'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $hospitalisations = Hospitalisation::all();
        $hemodynamic = Hemodynamic::findOrFail($id);
        return view('reanimation.hemodynamics.edit', compact('hemodynamic','hospitalisations'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        // Validate the incoming request
        $validator = Validator::make($request->all(), [
            'hospitalisation_id' => 'required|exists:hospitalisations,hospitalisation_id',
            'heart_rate' => 'required|integer',
            'blood_pressure_systolic' => 'required|integer',
            'blood_pressure_diastolic' => 'required|integer',
            'hematocrit' => 'required|numeric',
            'hemoglobin' => 'required|numeric',
            'lactate' => 'required|numeric',
            'urine_output' => 'required|numeric',
            'fluid_intake' => 'required|numeric',
            'pvc' => 'required|numeric',
            'temperature' => 'required|numeric',
            'notes' => 'nullable|string',
            'date' => 'required|date',  // New validation rule
            'time' => 'required|date_format:H:i',  // New validation rule


        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        // Find the hemodynamic record and update it
        $hemodynamic = Hemodynamic::findOrFail($id);
        $hemodynamic->update($request->all());

        return redirect()->route('admin.hemodynamics.index')->with('success', 'Hemodynamic data updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $hemodynamic = Hemodynamic::findOrFail($id);
        $hemodynamic->delete();

        return redirect()->route('admin.hemodynamics.index')->with('success', 'Hemodynamic data deleted successfully.');
    }
}
