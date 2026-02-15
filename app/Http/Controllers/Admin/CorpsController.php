<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Corps; // Import the Corps model
use Illuminate\Http\Request;

class CorpsController extends Controller
{
    public function index()
    {
        $corps = Corps::all(); // Fetch all corps
        return view('admin.corps.index', compact('corps')); // Return the index view
    }
    public function indexx()
    {
        return response()->json(Corps::all());
    }



    public function create()
    {
        return view('admin.corps.create'); // Return the create view
    }

    public function store(Request $request)
    {
        // Validate the request
        $request->validate([
            'name_fr' => 'required|string|max:255',
            'name_ar' => 'required|string|max:255',
            'name_eng' => 'required|string|max:255',


        ]);

        // Create a new corps record
        Corps::create($request->all());

        return redirect()->route('admin.corps.index')->with('success', 'Corps created successfully.');
    }

    public function edit($id)
    {
        $corps = Corps::findOrFail($id); // Fetch the corps by ID
        return view('admin.corps.edit', compact('corps')); // Return the edit view
    }

    public function update(Request $request, $id)
    {
        // Validate the request
        $request->validate([
            'name_fr' => 'required|string|max:255',
            'name_ar' => 'required|string|max:255',
            'name_eng' => 'required|string|max:255',
        ]);

        $corps = Corps::findOrFail($id); // Find the corps
        $corps->update($request->all()); // Update the corps record

        return redirect()->route('admin.corps.index')->with('success', 'Corps updated successfully.');
    }

    public function destroy($id)
    {
        $corps = Corps::findOrFail($id); // Find the corps
        $corps->delete(); // Delete the corps record

        return redirect()->route('admin.corps.index')->with('success', 'Corps deleted successfully.');
    }
}
