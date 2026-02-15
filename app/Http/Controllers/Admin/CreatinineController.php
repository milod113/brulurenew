<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Creatinine;
use App\Models\Hospitalisation;
use Illuminate\Http\Request;

class CreatinineController extends Controller
{
    public function index()
    {
        $creatinine = Creatinine::with('hospitalisation.patient')->get();
        return view('admin.creatinine.index', compact('creatinine'));
    }


    public function create()
    {
        $hospitalisations = Hospitalisation::with('patient')->get();
        return view('admin.creatinine.create', compact('hospitalisations'));
    }

    public function show($id)
    {
        // Retrieve the specific Creatinine entry by ID
        $creatinine = Creatinine::with('hospitalisation.patient')->findOrFail($id);

        return view('admin.creatinine.show', compact('creatinine'));
    }



    public function store(Request $request)
    {
        // Validate the incoming request data
        $request->validate([
            'hospitalisation_id' => 'required|integer',
            'creatinine_value' => 'required|numeric', // Ensure this matches the form
            'cockcroft_gault' => 'required|numeric',
            'mdrd' => 'required|numeric', // Validate MDRD value from the request
        ]);

        // Create a new CreatinineRecord instance and save it
        $creatinineRecord = new Creatinine();
        $creatinineRecord->hospitalisation_id = $request->hospitalisation_id;
        $creatinineRecord->creatinine_value = $request->creatinine_value; // Ensure this matches the form
        $creatinineRecord->cockcroft_gault = $request->cockcroft_gault;
        $creatinineRecord->mdrd = $request->mdrd; // Save the MDRD value from the request

        $creatinineRecord->save();

        // Return a redirect with a success message
        return redirect()->route('admin.creatinine.index')->with('success', 'Creatinine record saved successfully.');
    }






}
