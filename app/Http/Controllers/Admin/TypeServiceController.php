<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TypeService;
use Illuminate\Http\Request;

class TypeServiceController extends Controller
{
    // Display a listing of the type services
    public function index()
    {
        $typeServices = TypeService::all();
        return view('admin.type_services.index', compact('typeServices'));
    }

    // Show the form for creating a new type service
    public function create()
    {
        return view('admin.type_services.create');
    }

    // Store a newly created type service in storage
    public function store(Request $request)
    {
        $request->validate([
            'type_service' => 'required|string|max:255',
        ]);

        TypeService::create($request->all());
        return redirect()->route('admin.type_services.index')->with('success', 'Type Service created successfully.');
    }

    // Show the form for editing the specified type service
    public function edit($id)
    {
        $typeService = TypeService::findOrFail($id);
        return view('admin.type_services.edit', compact('typeService'));
    }


    // Update the specified type service in storage
    public function update(Request $request, $id)
    {
        $request->validate([
            'type_service' => 'required|string|max:255',
        ]);

        $typeService = TypeService::findOrFail($id);
        $typeService->update($request->all());
        return redirect()->route('admin.type_services.index')->with('success', 'Type Service updated successfully.');
    }

    // Remove the specified type service from storage
    public function destroy($id)
    {
        $typeService = TypeService::findOrFail($id);
        $typeService->delete();
        return redirect()->route('admin.type_services.index')->with('success', 'Type Service deleted successfully.');
    }
}
