<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Commune;
use App\Models\Wilaya;
class CommuneController extends Controller
{
    // Display a listing of the communes
    public function index()
    {
        $communes = Commune::with('wilaya')->get(); // Eager load wilaya
        return view('communes.index', compact('communes'));
    }

    // Show the form for creating a new commune
    public function create()
    {
        $wilayas = Wilaya::all();
        return view('communes.create', compact('wilayas'));
    }

    // Store a newly created commune in storage
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'arabic_name' => 'required|string|max:255',
            'post_code' => 'required|string|max:10',
            'wilaya_id' => 'required|exists:wilayas,id',
            'longitude' => 'required|numeric',
            'latitude' => 'required|numeric',
        ]);

        Commune::create($validatedData);
        return redirect()->route('communes.index')->with('success', 'Commune created successfully.');
    }

    // Display the specified commune
    public function show(Commune $commune)
    {
        return view('communes.show', compact('commune'));
    }

    // Show the form for editing the specified commune
    public function edit(Commune $commune)
    {
        $wilayas = Wilaya::all();
        return view('communes.edit', compact('commune', 'wilayas'));
    }

    // Update the specified commune in storage
    public function update(Request $request, Commune $commune)
    {
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'arabic_name' => 'required|string|max:255',
            'post_code' => 'required|string|max:10',
            'wilaya_id' => 'required|exists:wilayas,id',
            'longitude' => 'required|numeric',
            'latitude' => 'required|numeric',
        ]);

        $commune->update($validatedData);
        return redirect()->route('communes.index')->with('success', 'Commune updated successfully.');
    }

    // Remove the specified commune from storage
    public function destroy(Commune $commune)
    {
        $commune->delete();
        return redirect()->route('communes.index')->with('success', 'Commune deleted successfully.');
    }
    public function getCommunesByWilaya($wilayaId)
    {
        $communes = Commune::where('wilaya_id', $wilayaId)->get(); // Retrieve communes for the given wilaya

        return response()->json($communes); // Return as JSON
    }


}
