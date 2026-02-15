<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Hospitalisation;
use App\Models\Lit;
use App\Models\User;

use App\Models\BilanList;
use App\Notifications\SortieNotification; // Import the notification class
use Illuminate\Support\Facades\Notification;
use App\Models\HospitalisationHistory;
use Illuminate\Http\Request;

class HospitalisationHistoryController extends Controller
{
    /**
     * Affiche l'historique de sortie pour une hospitalisation donnée.
     */
    public function index(Request $request)
    {
        $query = HospitalisationHistory::with([
            'hospitalisation.patient',
            'doctor'
        ])->orderBy('created_at', 'desc');

        // Recherche par nom ou prénom du patient
        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->whereHas('hospitalisation.patient', function ($q) use ($search) {
                $q->where('nom', 'like', '%' . $search . '%')
                  ->orWhere('prenom', 'like', '%' . $search . '%');
            });
        }

        $histories = $query->paginate(10); // Pagination 10 éléments par page

        return view('admin.hospitalisations_historiy.index', compact('histories'));
    }

    public function create()
    {
        $hospitalisations = Hospitalisation::with('patient')
            ->where('sortie', false)
            ->get();

        return view('admin.hospitalisations_historiy.create', compact('hospitalisations'));
    }

    public function createWithParameter($hospitalisation_id)
    {
        $hospitalisation = Hospitalisation::with('patient')->findOrFail($hospitalisation_id);

        return view('admin.hospitalisations_historiy.create_parameter', compact('hospitalisation'));
    }






    public function store(Request $request)
    {
        $validated = $request->validate([
            'hospitalisation_id' => 'required|exists:hospitalisations,hospitalisation_id',
            'motif_sortie' => 'required|string',
            'date_sortie' => 'required|date',
        ]);

        // Créer l'historique
        HospitalisationHistory::create([
            'hospitalisation_id' => $validated['hospitalisation_id'],
            'doctor_id' => auth()->id(),
            'motif_sortie' => $validated['motif_sortie'],
            'date_sortie' => $validated['date_sortie'],
        ]);

        // Mettre à jour l'hospitalisation
        Hospitalisation::where('hospitalisation_id', $validated['hospitalisation_id'])->update([
            'sortie' => true,
            'date_sortie' => $validated['date_sortie'],
        ]);

        // Récupérer l'hospitalisation pour libérer le lit
        $hospitalisation = Hospitalisation::where('hospitalisation_id', $validated['hospitalisation_id'])->first();

        // Libérer le lit
        if ($hospitalisation) {
            Lit::where('numero', $hospitalisation->id_lit)
                ->where('salle_id', $hospitalisation->id_salle)
                ->update(['disponible' => 1]);
        }

        $hospitalisationHistory = HospitalisationHistory::create([
            'hospitalisation_id' => $validated['hospitalisation_id'],
            'doctor_id' => auth()->id(),
            'motif_sortie' => $validated['motif_sortie'],
            'date_sortie' => $validated['date_sortie'],
        ]);

   // Send notification to the relevant users (e.g., other doctors or staff)
   $usersToNotify = User::where('role', 'secretaire')->get(); // Adjust as necessary
   Notification::send($usersToNotify, new SortieNotification($hospitalisationHistory));
        return redirect()->route('admin.hospitalisations.histories.all')->with('success', 'Historique enregistré, lit libéré.');
    }


}
