<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Personne;
use App\Models\Corps;
use App\Models\Grade;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PersonneController extends Controller
{
    public function index(Request $request)
    {
        // Fetch all corps and grades
        $corps = Corps::all();
        $grades = Grade::all();

        // Initialize query for personnes
        $query = Personne::with('grade');

        if ($request->filled('corps_id')) {
            // Filter by corps through grades
            $query->whereHas('grade', function ($q) use ($request) {
                $q->where('id_corps', $request->corps_id);
            });
        }
        if ($request->filled('grade_id')) {
            $query->where('grade_id', $request->grade_id);
        }

        // Get filtered personnes
        $personnes = $query->get();

        // Return view with necessary data
        return view('admin.personne.index', compact('personnes', 'corps', 'grades'));
    }

    public function create()
    {
        // Fetch the necessary data
        $grades = Grade::all(); // Fetch grades
        $corps = Corps::all(); // Fetch corps data

        // Return the view with the data
        return view('admin.personne.create', compact('grades', 'corps'));
    }
    public function store(Request $request)
    {
        $request->validate([
            'nom' => 'required|string|max:255',
            'prenom' => 'required|string|max:255',
            'date_naissance' => 'required|date',
            'email' => 'nullable|string|max:255',
            'telephone' => 'nullable|string|max:255',
            'adresse' => 'required|string|max:255',
            'grade_id' => 'required|exists:grades,id_grade',
            'matricule' => 'required|string|unique:personne,matricule|max:255',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048', // Image validation
        ]);

        // Handle image upload
        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('images/personnes', 'public');
        }

        // Create a new Personne record with the validated data, including id_service
        Personne::create(array_merge($request->all(), [
            'image' => $imagePath,
            'id_service' => 1 // Set id_service to 1
        ]));

        return redirect()->route('admin.personne.index')->with('success', 'Personne created successfully.');
    }





    public function edit($id)
    {
        // Fetch the Personne by ID and all grades for the edit form
        $personne = Personne::findOrFail($id);
        $grades = Grade::all();
        $corps = Corps::all(); // Ensure you retrieve the corps data

        return view('admin.personne.edit', compact('personne', 'grades','corps'));
    }
    public function update(Request $request, $id)
    {
        $request->validate([
            'nom' => 'required|string|max:255',
            'prenom' => 'required|string|max:255',
            'date_naissance' => 'required|date',
            'email' => 'nullable|string|max:255',
            'telephone' => 'nullable|string|max:255',
            'adresse' => 'required|string|max:255',
            'grade_id' => 'required|exists:grades,id_grade',
            'id_corp' => 'required|exists:corps,id_corps',
            'matricule' => 'required|string|unique:personne,matricule,' . $id . '|max:255',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048', // Image validation
        ]);

        // Find the Personne
        $personne = Personne::findOrFail($id);

        // Handle image upload
        $imagePath = $personne->image; // Keep the current image path
        if ($request->hasFile('image')) {
            // Delete old image if it exists
            if ($imagePath) {
                Storage::disk('public')->delete($imagePath);
            }
            // Store new image
            $imagePath = $request->file('image')->store('images/personnes', 'public');
        }

        // Update the Personne record with validated data
        $personne->update(array_merge($request->all(), ['image' => $imagePath]));

        return redirect()->route('admin.personne.index')->with('success', 'Personne updated successfully.');
    }


    public function destroy($id)
    {
        // Find the Personne and delete
        $personne = Personne::findOrFail($id);
        $personne->delete();

        return redirect()->route('admin.personne.index')->with('success', 'Personne deleted successfully.');
    }
}
