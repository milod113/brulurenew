<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\BilanList;

class BilanListController extends Controller
{
    public function index()
    {
        $bilans = BilanList::all();
        return view('admin.bilanslist.index', compact('bilans'));
    }


    // Show the form for creating a new bilan
    public function create()
    {
        return view('admin.bilanslist.create');
    }

    // Store a newly created bilan in storage
    public function store(Request $request)
    {
        $request->validate([
            'bilan_name' => 'required|string|max:255',
        ]);

        BilanList::create($request->all());
        return redirect()->route('admin.bilanslist.index')->with('success', 'Bilan created successfully.');
    }

    // Display the specified bilan
    public function show(BilanList $bilan)
    {
        return view('bilans.show', compact('bilan'));
    }

    // Show the form for editing the specified bilan
    public function edit(BilanList $bilan) // Change to BilanList
    {
        return view('admin.bilanslist.edit', compact('bilan'));
    }

    // Update the specified bilan in storage
    public function update(Request $request, BilanList $bilan) // Change to BilanList
    {
        $request->validate([
            'bilan_name' => 'required|string|max:255',
        ]);

        $bilan->update($request->all());
        return redirect()->route('bilans.index')->with('success', 'Bilan updated successfully.');
    }

    // Remove the specified bilan from storage
    public function destroy(BilanList $bilan) // Change to BilanList
    {
        $bilan->delete();
        return redirect()->route('bilans.index')->with('success', 'Bilan deleted successfully.');
    }
}
