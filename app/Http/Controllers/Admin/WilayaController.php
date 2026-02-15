<?php


namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Wilaya;

class WilayaController extends Controller
{
    // Display a listing of the wilayas
    public function index()
    {
        $wilayas = Wilaya::all();
        return view('wilayas.index', compact('wilayas'));
    }

    // Show the form for creating a new wilaya
    public function create()
    {
        return view('wilayas.create');
    }

    // Store a newly created wilaya in storage
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'arabic_name' => 'required|string|max:255',
            'longitude' => 'required|numeric',
            'latitude' => 'required|numeric',
        ]);

        Wilaya::create($validatedData);
        return redirect()->route('wilayas.index')->with('success', 'Wilaya created successfully.');
    }

    // Display the specified wilaya
    public function show(Wilaya $wilaya)
    {
        return view('wilayas.show', compact('wilaya'));
    }

    // Show the form for editing the specified wilaya
    public function edit(Wilaya $wilaya)
    {
        return view('wilayas.edit', compact('wilaya'));
    }

    // Update the specified wilaya in storage
    public function update(Request $request, Wilaya $wilaya)
    {
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'arabic_name' => 'required|string|max:255',
            'longitude' => 'required|numeric',
            'latitude' => 'required|numeric',
        ]);

        $wilaya->update($validatedData);
        return redirect()->route('wilayas.index')->with('success', 'Wilaya updated successfully.');
    }

    // Remove the specified wilaya from storage
    public function destroy(Wilaya $wilaya)
    {
        $wilaya->delete();
        return redirect()->route('wilayas.index')->with('success', 'Wilaya deleted successfully.');
    }

    public function getWilayas()
    {
        $wilayas = Wilaya::all(); // Retrieve all wilayas
        return response()->json($wilayas); // Return as JSON
    }


}
