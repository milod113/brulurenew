<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Service; // Import the Service model
use App\Models\TypeService; // Import the TypeService model
use Illuminate\Support\Facades\Storage; // For file storage

class ServiceController extends Controller
{

    public function pagination(Request $request)
    {
        try {
            $perPage = 6; // Adjust as needed
            $currentPage = $request->input('page', 1);

            // Fetch random services with pagination
            $services = Service::inRandomOrder()->paginate($perPage, ['*'], 'page', $currentPage);

            if ($services->isEmpty()) {
                return response()->json([
                    'success' => false,
                    'message' => 'No services found.',
                    'data' => [],
                    'total' => 0,
                    'last_page' => 0,
                    'current_page' => $currentPage,
                ]);
            }

            $serviceList = $services->map(function ($service) {
                return [
                    'id' => $service->id,
                    'service_ar' => $service->service_ar,
                    'service_fr' => $service->service_fr,
                    'description' => $service->description,
                    // ... other attributes if needed
                ];
            });

            return response()->json([
                'success' => true,
                'data' => $serviceList,
                'total' => $services->total(),
                'last_page' => $services->lastPage(),
                'current_page' => $services->currentPage(),
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to load services. ' . $e->getMessage(),
            ], 500);
        }
    }



    // Display a listing of the services
    public function index()
    {
        // Eager load the type_service relationship
        $services = Service::with('type_service')->get();

        // Fetch all type services to pass to the view
        $typeServices = TypeService::all();

        // Map services to include type service name
        $services = $services->map(function ($service) {
            $service->type_service_name = $service->type_service
                ? $service->type_service->type_service
                : 'N/A';
            return $service;
        });

        return view('admin.services.index', compact('services', 'typeServices'));
    }

    // Return a JSON response with the services
    public function indexx()
    {
        // Eager load the type_service relationship
        $services = Service::with('type_service')->get();

        // Map the services to include relevant info
        $services = $services->map(function ($service) {
            return [
                'id' => $service->id,
                'service_ar' => $service->service_ar,
                'service_fr' => $service->service_fr,
                'description' => $service->description,

                'type_service_name' => $service->type_service
                    ? $service->type_service->type_service
                    : 'N/A',


                ];
        });

        return response()->json(['success' => true, 'data' => $services]);
    }

    // Show the form for creating a new service
    public function create()
    {
        // Fetch all type services to pass to the view
        $typeServices = TypeService::all();
        return view('admin.services.create', compact('typeServices'));
    }

    // Store a newly created service in storage
    public function store(Request $request)
    {
        // Validate the incoming request data
        $request->validate([
            'service_ar' => 'required|string|max:255',
            'service_fr' => 'required|string|max:255',
            'service_eng' => 'nullable|string|max:255',

            'type_service_id' => 'required|exists:type_service,id', // Validate type service ID
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048', // Optional image validation
            'description' => 'nullable|string',
        ]);

        // Handle image upload
        $imagePath = $request->hasFile('image')
            ? $request->file('image')->store('images/services', 'public')
            : null;

        // Create the service
        Service::create([
            'service_ar' => $request->service_ar,
            'service_fr' => $request->service_fr,
            'service_eng' => $request->service_eng,

            'type_service_id' => $request->type_service_id, // Store the type service ID
            'image' => $imagePath,
            'description' => $request->description,
        ]);

        // Redirect to services index with a success message
        return redirect()->route('admin.services.index')->with('success', 'Service created successfully.');
    }

    // Show the form for editing the specified service
    public function edit($id)
    {
        // Fetch service by ID
        $service = Service::findOrFail($id);
        // Fetch all type services to pass to the view
        $typeServices = TypeService::all();
        return view('admin.services.edit', compact('service', 'typeServices'));
    }

    // Update the specified service in storage
    public function update(Request $request, $id)
    {
        // Validate the incoming request data
        $request->validate([
            'service_ar' => 'required|string|max:255',
            'service_fr' => 'required|string|max:255',
            'service_eng' => 'nullable|string|max:255',

            'type_service_id' => 'required|exists:type_service,id', // Validate type service ID
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048', // Optional image validation
            'description' => 'nullable|string',
        ]);

        // Find the service
        $service = Service::findOrFail($id);

        // Handle image upload
        if ($request->hasFile('image')) {
            // Delete the old image if it exists
            if ($service->image) {
                Storage::disk('public')->delete($service->image);
            }
            $service->image = $request->file('image')->store('images/services', 'public'); // Store the new image
        }

        // Update the service
        $service->update([
            'service_ar' => $request->service_ar,
            'service_fr' => $request->service_fr,
            'service_eng' => $request->service_eng,

            'type_service_id' => $request->type_service_id, // Update the type service ID
            'description' => $request->description,
        ]);

        // Redirect to services index with a success message
        return redirect()->route('admin.services.index')->with('success', 'Service updated successfully.');
    }

    // Remove the specified service from storage
    public function destroy($id)
    {
        // Find the service
        $service = Service::findOrFail($id);

        // Delete the image if it exists
        if ($service->image) {
            Storage::disk('public')->delete($service->image);
        }

        // Delete the service
        $service->delete();

        // Redirect to services index with a success message
        return redirect()->route('admin.services.index')->with('success', 'Service deleted successfully.');
    }
}
