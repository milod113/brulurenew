<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Imagerie;
use Illuminate\Http\Request;

class ImagerieController extends Controller
{
    // Display a listing of the imageries
    public function index()
    {
        $imageries = Imagerie::all();
        return view('admin.imageries.index', compact('imageries'));
    }


    // Show the form for creating a new imagerie
    public function create()
    {
        return view('admin.imageries.create');
    }

    // Store a newly created imagerie in storage
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        Imagerie::create($request->all());
        return redirect()->route('admin.imageries.index')->with('success', 'Imagerie created successfully.');
    }

    // Display the specified imagerie
    public function show($id)
    {
        $imagerie = Imagerie::findOrFail($id);
        return view('admin.imageries.show', compact('imagerie'));
    }

    // Show the form for editing the specified imagerie
    public function edit($id)
    {
        $imagerie = Imagerie::findOrFail($id);
        return view('admin.imageries.edit', compact('imagerie'));
    }

    // Update the specified imagerie in storage
    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        $imagerie = Imagerie::findOrFail($id);
        $imagerie->update($request->all());
        return redirect()->route('admin.imageries.index')->with('success', 'Imagerie updated successfully.');
    }

    // Remove the specified imagerie from storage
    public function destroy($id)
    {
        $imagerie = Imagerie::findOrFail($id);
        $imagerie->delete();
        return redirect()->route('admin.imageries.index')->with('success', 'Imagerie deleted successfully.');
    }
}
