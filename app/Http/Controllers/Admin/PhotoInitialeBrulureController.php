<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\PhotoInitialeBrulure;
use App\Models\Hospitalisation;

class PhotoInitialeBrulureController extends Controller
{
    public function index()
    {
        $photos = PhotoInitialeBrulure::with('hospitalisation')->get();
        return view('admin.photos_initiales.index', compact('photos'));
    }

    public function create()
    {
        $hospitalisations = Hospitalisation::all();
        return view('admin.photos_initiales.create', compact('hospitalisations'));
    }
    public function store(Request $request)
    {
        $request->validate([
            'hospitalisation_id' => 'required|exists:hospitalisations,hospitalisation_id',
            'tete' => 'nullable|image|max:2048',
            'cou' => 'nullable|image|max:2048',
            'torse_ant' => 'nullable|image|max:2048',
            'torse_post' => 'nullable|image|max:2048',
            'abdomen' => 'nullable|image|max:2048',
            'membre_sup' => 'nullable|image|max:2048',
            'membre_inf' => 'nullable|image|max:2048',
            'mains_pieds' => 'nullable|image|max:2048',
            'perinee' => 'nullable|image|max:2048',
        ]);

        // Initialize an array to hold paths
        $data = $request->all();

        // Handle image uploads
        foreach (['tete', 'cou', 'torse_ant', 'torse_post', 'abdomen', 'membre_sup', 'membre_inf', 'mains_pieds', 'perinee'] as $field) {
            if ($request->hasFile($field)) {
                $data[$field] = $request->file($field)->store('photos', 'public');
            }
        }

        PhotoInitialeBrulure::create($data);

        return redirect()->route('admin.photos_initiales.index')->with('success', 'Photo initiale de brûlure créée avec succès.');
    }

    public function show($id)
    {
        $photo = PhotoInitialeBrulure::findOrFail($id);
        return view('admin.photos_initiales.show', compact('photo'));
    }

    public function edit($id)
    {
        $photo = PhotoInitialeBrulure::findOrFail($id);
        $hospitalisations = Hospitalisation::all();
        return view('admin.photos_initiales.edit', compact('photo', 'hospitalisations'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'hospitalisation_id' => 'required|exists:hospitalisations,hospitalisation_id',
            'tete' => 'nullable|image|max:2048',
            'cou' => 'nullable|image|max:2048',
            'torse_ant' => 'nullable|image|max:2048',
            'torse_post' => 'nullable|image|max:2048',
            'abdomen' => 'nullable|image|max:2048',
            'membre_sup' => 'nullable|image|max:2048',
            'membre_inf' => 'nullable|image|max:2048',
            'mains_pieds' => 'nullable|image|max:2048',
            'perinee' => 'nullable|image|max:2048',
        ]);

        $photo = PhotoInitialeBrulure::findOrFail($id);
        $data = $request->except('photo'); // Exclude non-existent photo attribute

        // Handle image uploads
        foreach (['tete', 'cou', 'torse_ant', 'torse_post', 'abdomen', 'membre_sup', 'membre_inf', 'mains_pieds', 'perinee'] as $field) {
            if ($request->hasFile($field)) {
                // Delete old photo if necessary
                if ($photo->$field) {
                    \Storage::disk('public')->delete($photo->$field);
                }
                $data[$field] = $request->file($field)->store('photos', 'public');
            }
        }

        $photo->update($data);

        return redirect()->route('admin.photos_initiales.index')->with('success', 'Photo initiale de brûlure mise à jour avec succès.');
    }

    public function destroy($id)
    {
        $photo = PhotoInitialeBrulure::findOrFail($id);
        // Delete all photos if necessary
        foreach (['tete', 'cou', 'torse_ant', 'torse_post', 'abdomen', 'membre_sup', 'membre_inf', 'mains_pieds', 'perinee'] as $field) {
            if ($photo->$field) {
                \Storage::disk('public')->delete($photo->$field);
            }
        }
        if ($photo->photo) {
            \Storage::disk('public')->delete($photo->photo);
        }
        $photo->delete();

        return redirect()->route('admin.photos_initiales.index')->with('success', 'Photo initiale de brûlure supprimée avec succès.');
    }
}
