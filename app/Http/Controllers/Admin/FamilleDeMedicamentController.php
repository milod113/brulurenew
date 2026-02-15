<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\FamilleDeMedicament;
use Illuminate\Http\Request;

class FamilleDeMedicamentController extends Controller
{
    // Display a listing of the resource
    public function index()
    {
        $familles = FamilleDeMedicament::all();
        return view('admin.familles.index', compact('familles')); // Return a view for the list
    }

    // Show the form for creating a new resource
    public function create()
    {
        return view('admin.familles.create'); // Return a view for creating a new FamilleDeMedicament
    }

    // Store a newly created resource in storage
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        $famille = FamilleDeMedicament::create($request->all());
        return redirect()->route('admin.familles.index')->with('success', 'Famille created successfully.'); // Redirect after creating
    }

    // Display the specified resource
    public function show($id)
    {
        $famille = FamilleDeMedicament::findOrFail($id);
        return view('admin.familles.show', compact('famille')); // Return a view to show a specific FamilleDeMedicament
    }

    // Show the form for editing the specified resource
    public function edit($id)
    {
        $famille = FamilleDeMedicament::findOrFail($id);
        return view('admin.familles.edit', compact('famille')); // Return a view for editing a FamilleDeMedicament
    }

    // Update the specified resource in storage
    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        $famille = FamilleDeMedicament::findOrFail($id);
        $famille->update($request->all());
        return redirect()->route('admin.familles.index')->with('success', 'Famille updated successfully.'); // Redirect after updating
    }

    // Remove the specified resource from storage
    public function destroy($id)
    {
        $famille = FamilleDeMedicament::findOrFail($id);
        $famille->delete();
        return redirect()->route('admin.familles.index')->with('success', 'Famille deleted successfully.'); // Redirect after deleting
    }
}
