<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Grade; // Import the Grade model
use App\Models\Corps; // Import the Grade model
use App\Models\Personne; // Import the Grade model


use Illuminate\Http\Request;

class GradeController extends Controller
{
    public function index()
    {
        $grades = Grade::with('corps')->get(); // Fetch all grades with associated corps
        $corps = Corps::all(); // Fetch all corps

        return view('admin.grades.index', compact('grades', 'corps')); // Pass both grades and corps to the view
    }
    public function getGradesByCorps($corpsId)
    {
        $grades = Grade::where('id_corps', $corpsId)->get();

        return response()->json($grades);
    }
    public function getPersonnesByGrade($gradeId)
    {
        $personnes = Personne::where('grade_id', $gradeId)->get();

        return response()->json($personnes);
    }

    public function getPersonnescorps($corpsId)
    {
        $personnes = Personne::where('id_corp', $corpsId)->get();

        return response()->json($personnes);
    }





    public function create()
    {
        $corps = Corps::all(); // Fetch all corps records
        return view('admin.grades.create', compact('corps')); // Pass corps to the create view
    }

    public function store(Request $request)
    {
        // Validate the request
        $request->validate([
            'name_fr' => 'required|string|max:255',
            'name_ar' => 'required|string|max:255',
            'name_eng' => 'nullable|string|max:255',
            'id_corps' => 'required|exists:corps,id_corps', // Ensure id_corps exists in corps table
        ]);

        // Create a new grade record
        Grade::create($request->all());

        return redirect()->route('admin.grades.index')->with('success', 'Grade created successfully.');
    }

    public function edit($id)
    {
        $grade = Grade::findOrFail($id); // Fetch the grade by ID
        $corps = Corps::all(); // Fetch all corps records
        return view('admin.grades.edit', compact('grade', 'corps')); // Pass both grade and corps to the edit view
    }

    public function update(Request $request, $id)
    {
        // Validate the request
        $request->validate([
            'name_fr' => 'required|string|max:255',
            'name_ar' => 'required|string|max:255',
            'name_eng' => 'nullable|string|max:255',
            'id_corps' => 'required|exists:corps,id_corps', // Ensure id_corps exists in corps table
        ]);

        $grade = Grade::findOrFail($id); // Find the grade
        $grade->update($request->all()); // Update the grade record

        return redirect()->route('admin.grades.index')->with('success', 'Grade updated successfully.');
    }

    public function destroy($id)
    {
        $grade = Grade::findOrFail($id); // Find the grade
        $grade->delete(); // Delete the grade record

        return redirect()->route('admin.grades.index')->with('success', 'Grade deleted successfully.');
    }
}
