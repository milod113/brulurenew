<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\RendezVous;
use App\Models\Hospitalisation;
use Illuminate\Http\Request;

class RendezVousController extends Controller
{
    public function create($hospitalisation_id)
    {
        $hospitalisation = Hospitalisation::where('hospitalisation_id', $hospitalisation_id)->with('patient')->firstOrFail();

        return view('admin.rendez_vous.create', compact('hospitalisation'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'hospitalisation_id' => 'required|exists:hospitalisations,hospitalisation_id',
            'date_rendez_vous' => 'required|date',
            'heure_rendez_vous' => 'required|date_format:H:i',
            'motif' => 'nullable|string|max:255',
            'statut' => 'required|in:en_attente,confirmé,annulé',
        ]);

        RendezVous::create([
            'hospitalisation_id' => $request->hospitalisation_id,
            'user_id' => auth()->id(),
            'date_rendez_vous' => $request->date_rendez_vous,
            'heure_rendez_vous' => $request->heure_rendez_vous,
            'motif' => $request->motif,
            'statut' => $request->statut,
        ]);

        return redirect()->route('admin.rendezvous.index')->with('success', 'Rendez-vous créé avec succès.');
    }



    public function index()
    {
        $rendezVous = RendezVous::with(['hospitalisation.patient', 'user'])
            ->orderBy('date_rendez_vous', 'asc')
            ->paginate(10);
            $hospitalisation = Hospitalisation::latest()->first(); // Example logic, adjust as needed

        return view('admin.rendez_vous.index', compact('rendezVous','hospitalisation'));
    }
 // Controller Example (RendezVousController)

public function calendar()
{
    // Fetching the events from the database
    $events = RendezVous::all()->map(function ($rdv) {
        // Assuming 'date_rendez_vous' and 'heure_rendez_vous' are fields in your table
        $start = $rdv->date_rendez_vous . 'T' . $rdv->heure_rendez_vous;

        return [
            'title' => $rdv->motif,
            'start' => $start,
        ];
    });

    return view('admin.rendez_vous.calendar', compact('events'));
}





    public function getEvents()
    {
        $events = RendezVous::all()->map(function ($rdv) {
            return [
                'title' => $rdv->motif,
                'start' => $rdv->date_rendez_vous . 'T' . $rdv->heure_rendez_vous,
                'url'   => route('admin.rendezvous.show', $rdv->id), // Optional: link to view
            ];
        });

        return response()->json($events);
    }

}


