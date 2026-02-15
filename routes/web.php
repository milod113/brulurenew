<?php

use App\Http\Controllers\Admin\LitController;
use App\Http\Controllers\Admin\SalleController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\HospitalisationController;
use App\Http\Controllers\Admin\PatientController;
use App\Http\Controllers\Admin\TypeServiceController;
use App\Http\Controllers\Admin\ServiceController;
use App\Http\Controllers\Admin\BrulureController;
use App\Http\Controllers\Admin\EvaluationInitialeController;
use App\Http\Controllers\Admin\EvaluationRespiratoireController;
use App\Http\Controllers\Admin\BurnClassificationController;
use App\Http\Controllers\Admin\PhotoInitialeBrulureController;
use App\Http\Controllers\Admin\ScoreDeGlascowController;
use App\Http\Controllers\Admin\CorpsController;
use App\Http\Controllers\Admin\GradeController;
use App\Http\Controllers\Admin\PersonneController;
use App\Http\Controllers\Admin\MedicamentController;
use App\Http\Controllers\Admin\FamilleDeMedicamentController;
use App\Http\Controllers\Admin\ActeCategoryController;
use App\Http\Controllers\Admin\ActeTypeController;

use App\Http\Controllers\Admin\PrescriptionController;
use App\Http\Controllers\Admin\DetailsPrescriptionController;
use App\Http\Controllers\Admin\CreatinineController;
use App\Http\Controllers\Admin\RendezVousController;
use App\Http\Controllers\Admin\ScheduleController;
use App\Http\Controllers\Admin\BilanListController;
use App\Http\Controllers\Admin\BilanController;
use App\Http\Controllers\Reanimation\HemodynamicController;
use App\Http\Controllers\Admin\ImagerieController;
use App\Http\Controllers\Admin\DemandeImagerieController;
use App\Http\Controllers\Admin\ObservationController;
use App\Http\Controllers\Admin\UserController;



Route::get('/', function () {
    return view('welcome');
});

Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');
});


// Groupe avec middleware auth
Route::middleware(['auth'])->prefix('users')->name('users.')->group(function () {
    Route::get('/', [UserController::class, 'index'])->name('index');         // Liste des utilisateurs
    Route::get('/ff', [UserController::class, 'indexx'])->name('indexx');         // Liste des utilisateurs
    Route::get('/create', [UserController::class, 'create'])->name('create'); // Formulaire de création
    Route::post('/', [UserController::class, 'store'])->name('store');        // Enregistrement d'un nouvel utilisateur
    Route::get('/{id}/edit', [UserController::class, 'edit'])->name('edit');  // Formulaire d'édition
    Route::patch('/{id}', [UserController::class, 'update'])->name('update'); // Mise à jour d'un utilisateur
    Route::delete('/{id}', [UserController::class, 'destroy'])->name('destroy'); // Suppression d'un utilisateur
});



Route::prefix('admin')->name('admin.')->group(function () {
    Route::resource('observations', ObservationController::class)->except(['create', 'edit', 'show']);

    // Custom route for creating an observation with a specific hospitalisation
    Route::get('hospitalisations/{hospitalisation_id}/observations/create', [ObservationController::class, 'createobservation'])->name('observations.createobservation');
    Route::get('hospitalisations/observations/create', [ObservationController::class, 'create'])->name('observations.create');
    Route::get('observationss/{id}', [ObservationController::class, 'show'])->name('observations.show');
    Route::get('observations/{id}', [ObservationController::class, 'show1'])->name('observations.show1');
    Route::get('/admin/getobservations/{id}', [ObservationController::class, 'getObservation'])->name('observations.getobservation');
});


Route::prefix('demande-imagery')->name('admin.demande-imagery.')->group(function () {
    Route::get('/', [DemandeImagerieController::class, 'index'])->name('index'); // List all imageries
    Route::get('/hospitalisations/{hospitalisation}/demande-imagerie', [DemandeImagerieController::class, 'demandeImagerie'])->name('demande_imagerie');
    Route::post('/hospitalisations/{hospitalisation_id}/store', [DemandeImagerieController::class, 'storeImageries'])->name('storeImageries'); // Store selected imageries
    Route::get('/create', [DemandeImagerieController::class, 'create'])->name('create'); // Show form to create a new demande imagerie
    Route::post('/', [DemandeImagerieController::class, 'store'])->name('store'); // Store a new demande imagerie
    Route::get('/{demande}/edit', [DemandeImagerieController::class, 'edit'])->name('edit'); // Show form to edit a demande imagerie
    Route::patch('/{demande}', [DemandeImagerieController::class, 'update'])->name('update'); // Update a demande imagerie
    Route::delete('/{demande}', [DemandeImagerieController::class, 'destroy'])->name('destroy'); // Delete a demande imagerie
    Route::get('/{demande}', [DemandeImagerieController::class, 'show'])->name('show'); // Show details of a demande imagerie
});





Route::prefix('admin')->name('admin.')->group(function () {
    Route::resource('imageries', ImagerieController::class);
});

Route::prefix('bilans')->name('admin.bilans.')->group(function () {
    Route::get('/', [BilanController::class, 'index'])->name('index'); // List all bilans
    Route::get('/hospitalisations/{hospitalisation}/demande-bilan', [BilanController::class, 'demandeBilan'])->name('demande_bilan');
    Route::get('/create', [BilanController::class, 'create'])->name('create'); // Show form to create a new bilan
    Route::post('/', [BilanController::class, 'store'])->name('store'); // Store a new bilan
    Route::post('/admin/bilans/{hospitalisation_id}/store', [BilanController::class, 'storeBilans'])->name('storeBilans');
    Route::get('/{bilan}/edit', [BilanController::class, 'edit'])->name('edit'); // Show form to edit a bilan
    Route::patch('/{bilan}', [BilanController::class, 'update'])->name('update'); // Update a bilan
    Route::delete('/{bilan}', [BilanController::class, 'destroy'])->name('destroy'); // Delete a bilan
    Route::get('/{bilan}', [BilanController::class, 'show'])->name('show'); // Show details of a bilan
});





Route::prefix('admin')->group(function () {

    // Hospitalisation routes
    Route::prefix('hospitalisations')->name('admin.hospitalisations.')->group(function () {
        Route::get('/', [HospitalisationController::class, 'index'])->name('index');


        Route::get('/create', [HospitalisationController::class, 'create'])->name('create');
        Route::post('/', [HospitalisationController::class, 'store'])->name('store');
        Route::get('/{id}/edit', [HospitalisationController::class, 'edit'])->name('edit');
        Route::patch('/{id}', [HospitalisationController::class, 'update'])->name('update');
        Route::delete('/{id}', [HospitalisationController::class, 'destroy'])->name('destroy');
        Route::get('/{id}', [HospitalisationController::class, 'show'])->name('show');
        Route::get('report/{id}', [HospitalisationController::class, 'report'])->name('report');
        Route::get('/hospitalisation/{id}/age', [HospitalisationController::class, 'getPatientAge']);
        Route::get('/get-lits-by-salle/{id}', [HospitalisationController::class, 'getLitsBySalle']);
        Route::get('/lits/salle/{id}', [HospitalisationController::class, 'showLitsBySalle'])->name('lits.par_salle');


    });

    Route::prefix('admin')->name('admin.')->group(function () {
        Route::get('hospitalisations/histories', [App\Http\Controllers\Admin\HospitalisationHistoryController::class, 'index'])
        ->name('hospitalisations.histories.all');
        Route::post('hospitalisation/histories', [App\Http\Controllers\Admin\HospitalisationHistoryController::class, 'store'])->name('hospitalisation.histories.store');
        Route::get('/hospitalisations-history/create', [App\Http\Controllers\Admin\HospitalisationHistoryController::class, 'create'])->name('hospitalisations-history.create');
        Route::get('/hospitalisations-history/create/{hospitalisation_id}', [App\Http\Controllers\Admin\HospitalisationHistoryController::class, 'createwithparameter'])->name('hospitalisations-history.createparam');


    });

    Route::prefix('rendezvous')->name('admin.rendezvous.')->group(function () {
        Route::get('/', [RendezVousController::class, 'index'])->name('index');
        Route::get('/create/{hospitalisation_id}', [RendezVousController::class, 'create'])->name('create');
        Route::post('/', [RendezVousController::class, 'store'])->name('store');
        Route::get('/{id}/edit', [RendezVousController::class, 'edit'])->name('edit');
        Route::patch('/{id}', [RendezVousController::class, 'update'])->name('update');
        Route::delete('/{id}', [RendezVousController::class, 'destroy'])->name('destroy');
        Route::get('/{id}', [RendezVousController::class, 'show'])->name('show');
        Route::get('/admin/rendezvous/calendar', [RendezVousController::class, 'calendar'])->name('calendar');
        Route::get('/rendezvous/events', [RendezVousController::class, 'getEvents'])->name('events');

    });

    Route::prefix('bilans')->name('admin.bilanslist.')->group(function () {
        Route::get('/', [BilanListController::class, 'index'])->name('index');
        Route::get('/create', [BilanListController::class, 'create'])->name('create');
        Route::post('/', [BilanListController::class, 'store'])->name('store');
        Route::get('/{id}/edit', [BilanListController::class, 'edit'])->name('edit');
        Route::patch('/{id}', [BilanListController::class, 'update'])->name('update');
        Route::delete('/{id}', [BilanListController::class, 'destroy'])->name('destroy');
        Route::get('/{id}', [BilanListController::class, 'show'])->name('show');
    });




// Start Full Calender=================================================================
Route::get('fullcalender', [ScheduleController::class, 'index']);
Route::get('/events', [ScheduleController::class, 'getEvents']);
Route::get('/schedule/delete/{id}', [ScheduleController::class, 'deleteEvent']);
Route::post('/schedule/{id}', [ScheduleController::class, 'update']);
Route::post('/schedule/{id}/resize', [ScheduleController::class, 'resize']);
Route::get('/events/search', [ScheduleController::class, 'search']);

Route::view('add-schedule', 'admin.schedule.add');
Route::post('create-schedule', [ScheduleController::class, 'create']);
// End Full Calender=================================================================





    Route::prefix('hemodynamics')->name('admin.hemodynamics.')->group(function () {
        Route::get('/', [HemodynamicController::class, 'index'])->name('index');
        Route::get('/create', [HemodynamicController::class, 'create'])->name('create');
        Route::post('/', [HemodynamicController::class, 'store'])->name('store');
        Route::get('/{id}/edit', [HemodynamicController::class, 'edit'])->name('edit');
        Route::patch('/{id}', [HemodynamicController::class, 'update'])->name('update');
        Route::delete('/{id}', [HemodynamicController::class, 'destroy'])->name('destroy');
        Route::get('/{id}', [HemodynamicController::class, 'show'])->name('show');
    });


    Route::prefix('acte-categories')->name('admin.acte-categories.')->group(function () {
        Route::get('/', [ActeCategoryController::class, 'index'])->name('index');
        Route::get('/create', [ActeCategoryController::class, 'create'])->name('create');
        Route::post('/', [ActeCategoryController::class, 'store'])->name('store');
        Route::get('/{acteCategory}/edit', [ActeCategoryController::class, 'edit'])->name('edit');
        Route::patch('/{acteCategory}', [ActeCategoryController::class, 'update'])->name('update');
        Route::delete('/{acteCategory}', [ActeCategoryController::class, 'destroy'])->name('destroy');
    });


    Route::prefix('acte-types')->name('admin.acte-types.')->group(function () {
        Route::get('/', [ActeTypeController::class, 'index'])->name('index');
        Route::get('/create', [ActeTypeController::class, 'create'])->name('create');
        Route::post('/', [ActeTypeController::class, 'store'])->name('store');
        Route::get('/{acteType}/edit', [ActeTypeController::class, 'edit'])->name('edit');
        Route::patch('/{acteType}', [ActeTypeController::class, 'update'])->name('update');
        Route::delete('/{acteType}', [ActeTypeController::class, 'destroy'])->name('destroy');
    });






// Corps routes
Route::prefix('corps')->name('admin.corps.')->group(function () {
    Route::get('/', [CorpsController::class, 'index'])->name('index');           // List all corps
    Route::get('/create', [CorpsController::class, 'create'])->name('create');   // Show form to create a new corps
    Route::post('/', [CorpsController::class, 'store'])->name('store');           // Store a new corps
    Route::get('/{id_corps}/edit', [CorpsController::class, 'edit'])->name('edit'); // Show form to edit the specified corps
    Route::put('/{id_corps}', [CorpsController::class, 'update'])->name('update'); // Update the specified corps
    Route::delete('/{id_corps}', [CorpsController::class, 'destroy'])->name('destroy'); // Delete the specified corps
});

// Grade routes
Route::prefix('grades')->name('admin.grades.')->group(function () {
    Route::get('/', [GradeController::class, 'index'])->name('index');           // List all grades
    Route::get('/create', [GradeController::class, 'create'])->name('create');   // Show form to create a new grade
    Route::post('/', [GradeController::class, 'store'])->name('store');           // Store a new grade
    Route::get('/{id_grade}/edit', [GradeController::class, 'edit'])->name('edit'); // Show form to edit the specified grade
    Route::put('/{id_grade}', [GradeController::class, 'update'])->name('update'); // Update the specified grade
    Route::delete('/{id_grade}', [GradeController::class, 'destroy'])->name('destroy'); // Delete the specified grade
});
// Personne routes
Route::prefix('personne')->name('admin.personne.')->group(function () {
    Route::get('/', [PersonneController::class, 'index'])->name('index');           // List all personnes
    Route::get('/create', [PersonneController::class, 'create'])->name('create');   // Show form to create a new personne
    Route::post('/', [PersonneController::class, 'store'])->name('store');           // Store a new personne
    Route::get('/{id}/edit', [PersonneController::class, 'edit'])->name('edit');     // Show form to edit the specified personne
    Route::put('/{id}', [PersonneController::class, 'update'])->name('update');      // Update the specified personne
    Route::delete('/{id}', [PersonneController::class, 'destroy'])->name('destroy');  // Delete the specified personne
});



    Route::prefix('glasgow_score')->name('admin.glasgow_score.')->group(function () {
        Route::get('/', [ScoreDeGlascowController::class, 'index'])->name('index');
        Route::get('/create', [ScoreDeGlascowController::class, 'create'])->name('create');
        Route::post('/', [ScoreDeGlascowController::class, 'store'])->name('store');
        Route::get('/{id}/edit', [ScoreDeGlascowController::class, 'edit'])->name('edit');
        Route::patch('/{id}', [ScoreDeGlascowController::class, 'update'])->name('update');
        Route::delete('/{id}', [ScoreDeGlascowController::class, 'destroy'])->name('destroy');
        Route::get('/{id}', [ScoreDeGlascowController::class, 'show'])->name('show');
    });



    Route::prefix('classification_burn')->name('admin.classification_burn.')->group(function () {
        Route::get('/', [BurnClassificationController::class, 'index'])->name('index');
        Route::get('/create', [BurnClassificationController::class, 'create'])->name('create');
        Route::post('/', [BurnClassificationController::class, 'store'])->name('store');
        Route::get('/{id}/edit', [BurnClassificationController::class, 'edit'])->name('edit');
        Route::patch('/{id}', [BurnClassificationController::class, 'update'])->name('update');
        Route::delete('/{id}', [BurnClassificationController::class, 'destroy'])->name('destroy');
        Route::get('/{id}', [BurnClassificationController::class, 'show'])->name('show');
    });

    Route::prefix('photos_initiales')->name('admin.photos_initiales.')->group(function () {
        Route::get('/', [PhotoInitialeBrulureController::class, 'index'])->name('index');
        Route::get('/create', [PhotoInitialeBrulureController::class, 'create'])->name('create');
        Route::post('/', [PhotoInitialeBrulureController::class, 'store'])->name('store');
        Route::get('/{id}/edit', [PhotoInitialeBrulureController::class, 'edit'])->name('edit');
        Route::patch('/{id}', [PhotoInitialeBrulureController::class, 'update'])->name('update');
        Route::delete('/{id}', [PhotoInitialeBrulureController::class, 'destroy'])->name('destroy');
        Route::get('/{id}', [PhotoInitialeBrulureController::class, 'show'])->name('show');
    });



    Route::prefix('patients')->name('admin.patients.')->group(function () {
        Route::get('/', [PatientController::class, 'index'])->name('index');
        Route::get('/create', [PatientController::class, 'create'])->name('create');
        Route::post('/', [PatientController::class, 'store'])->name('store');
        Route::get('/{id}/edit', [PatientController::class, 'edit'])->name('edit');
        Route::patch('/{id}', [PatientController::class, 'update'])->name('update');
        Route::delete('/{id}', [PatientController::class, 'destroy'])->name('destroy');
        Route::get('/{id}', [PatientController::class, 'show'])->name('show');
    });
    Route::prefix('services')->name('admin.services.')->group(function () {
        Route::get('/', [ServiceController::class, 'index'])->name('index');
        Route::get('/create', [ServiceController::class, 'create'])->name('create');
        Route::post('/', [ServiceController::class, 'store'])->name('store');
        Route::get('/{id}/edit', [ServiceController::class, 'edit'])->name('edit');
        Route::patch('/{id}', [ServiceController::class, 'update'])->name('update');
        Route::delete('/{id}', [ServiceController::class, 'destroy'])->name('destroy');
    });

    Route::prefix('admin/type-services')->name('admin.type_services.')->group(function () {
        Route::get('/', [TypeServiceController::class, 'index'])->name('index');
        Route::get('/create', [TypeServiceController::class, 'create'])->name('create');
        Route::post('/', [TypeServiceController::class, 'store'])->name('store');
        Route::get('/{id}/edit', [TypeServiceController::class, 'edit'])->name('edit');
        Route::patch('/{id}', [TypeServiceController::class, 'update'])->name('update');
        Route::delete('/{id}', [TypeServiceController::class, 'destroy'])->name('destroy');
    });


    Route::prefix('brulures')->name('admin.brulures.')->group(function () {
        Route::get('/', [BrulureController::class, 'index'])->name('index');
        Route::get('/create', [BrulureController::class, 'create'])->name('create');
        Route::post('/', [BrulureController::class, 'store'])->name('store');
        Route::get('/{id}/edit', [BrulureController::class, 'edit'])->name('edit');
        Route::patch('/{id}', [BrulureController::class, 'update'])->name('update');
        Route::delete('/{id}', [BrulureController::class, 'destroy'])->name('destroy');
        Route::get('/{id}', [BrulureController::class, 'show'])->name('show');

    });


Route::prefix('evaluation-initiale')->name('admin.evaluation_initiale.')->group(function () {
    Route::get('/', [EvaluationInitialeController::class, 'index'])->name('index');
    Route::get('/create', [EvaluationInitialeController::class, 'create'])->name('create');
    Route::post('/', [EvaluationInitialeController::class, 'store'])->name('store');
    Route::get('/{id}/edit', [EvaluationInitialeController::class, 'edit'])->name('edit');
    Route::patch('/{id}', [EvaluationInitialeController::class, 'update'])->name('update');
    Route::delete('/{id}', [EvaluationInitialeController::class, 'destroy'])->name('destroy');
    Route::get('/{id}', [EvaluationInitialeController::class, 'show'])->name('show');

});

Route::prefix('evaluation-respiratoire')->name('admin.evaluation_respiratoire.')->group(function () {
    Route::get('/', [EvaluationRespiratoireController::class, 'index'])->name('index');
    Route::get('/create', [EvaluationRespiratoireController::class, 'create'])->name('create');
    Route::post('/', [EvaluationRespiratoireController::class, 'store'])->name('store');
    Route::get('/{id}/edit', [EvaluationRespiratoireController::class, 'edit'])->name('edit');
    Route::patch('/{id}', [EvaluationRespiratoireController::class, 'update'])->name('update');
    Route::delete('/{id}', [EvaluationRespiratoireController::class, 'destroy'])->name('destroy');
    Route::get('/{id}', [EvaluationRespiratoireController::class, 'show'])->name('show');

});


Route::prefix('medicaments')->name('admin.medicaments.')->group(function () {
    Route::get('/', [MedicamentController::class, 'index'])->name('index');
    Route::get('/create', [MedicamentController::class, 'create'])->name('create');
    Route::post('/', [MedicamentController::class, 'store'])->name('store');
    Route::get('/{id}/edit', [MedicamentController::class, 'edit'])->name('edit');
    Route::patch('/{id}', [MedicamentController::class, 'update'])->name('update');
    Route::delete('/{id}', [MedicamentController::class, 'destroy'])->name('destroy');
});


Route::prefix('familles')->name('admin.familles.')->group(function () {
    Route::get('/', [FamilleDeMedicamentController::class, 'index'])->name('index');
    Route::get('/create', [FamilleDeMedicamentController::class, 'create'])->name('create');
    Route::post('/', [FamilleDeMedicamentController::class, 'store'])->name('store');
    Route::get('/{id}/edit', [FamilleDeMedicamentController::class, 'edit'])->name('edit');
    Route::put('/{id}', [FamilleDeMedicamentController::class, 'update'])->name('update');
    Route::delete('/{id}', [FamilleDeMedicamentController::class, 'destroy'])->name('destroy');
});


Route::prefix('prescriptions')->name('admin.prescriptions.')->group(function () {
    Route::get('/', [PrescriptionController::class, 'index'])->name('index');
    Route::get('/create', [PrescriptionController::class, 'create'])->name('create');
    Route::post('/', [PrescriptionController::class, 'store'])->name('store');
    Route::get('/{id}/edit', [PrescriptionController::class, 'edit'])->name('edit');
    Route::patch('/{id}', [PrescriptionController::class, 'update'])->name('update');
    Route::delete('/{id}', [PrescriptionController::class, 'destroy'])->name('destroy');
    Route::get('admin/prescriptions/{id}', [PrescriptionController::class, 'show'])->name('show');
    Route::get('admin/prescriptions/{id}/print', [PrescriptionController::class, 'print'])->name('print');
    Route::get('search', [PrescriptionController::class, 'search'])->name('search');


});

Route::prefix('details-prescriptions')->name('admin.details_prescriptions.')->group(function () {
    Route::get('/', [DetailsPrescriptionController::class, 'index'])->name('index');
    Route::get('/create/{id_prescription}', [DetailsPrescriptionController::class, 'create'])->name('create');
    Route::post('/', [DetailsPrescriptionController::class, 'store'])->name('store');
    Route::get('/{id}/edit', [DetailsPrescriptionController::class, 'edit'])->name('edit');
    Route::patch('/{id}', [DetailsPrescriptionController::class, 'update'])->name('update');
    Route::delete('/{id}', [DetailsPrescriptionController::class, 'destroy'])->name('destroy');
});


Route::prefix('creatinine')->name('admin.creatinine.')->group(function () {
    Route::get('/', [CreatinineController::class, 'index'])->name('index');
    Route::get('/create', [CreatinineController::class, 'create'])->name('create');
    Route::post('/', [CreatinineController::class, 'store'])->name('store');
    Route::get('/{id}', [CreatinineController::class, 'show'])->name('show');
    Route::delete('/{id}', [CreatinineController::class, 'destroy'])->name('destroy');
});


// Salles routes
Route::prefix('salles')->name('salles.')->group(function () {
    Route::get('/', [SalleController::class, 'index'])->name('index');           // List all salles
    Route::get('/ss', [SalleController::class, 'indexx'])->name('indexx');

    Route::get('/create', [SalleController::class, 'create'])->name('create');   // Show form to create a new salle
    Route::post('/', [SalleController::class, 'store'])->name('store');           // Store a new salle
    Route::get('/{id}/edit', [SalleController::class, 'edit'])->name('edit');     // Show form to edit the specified salle
    Route::put('/{id}', [SalleController::class, 'update'])->name('update');      // Update the specified salle
    Route::delete('/{id}', [SalleController::class, 'destroy'])->name('destroy');  // Delete the specified salle
});


// Lits routes
Route::prefix('lits')->name('lits.')->group(function () {
    Route::get('/', [LitController::class, 'index'])->name('index');             // List all lits
    Route::get('/create', [LitController::class, 'create'])->name('create');     // Show form to create a new lit
    Route::post('/', [LitController::class, 'store'])->name('store');             // Store a new lit
    Route::get('/{id}/edit', [LitController::class, 'edit'])->name('edit');       // Show form to edit the specified lit
    Route::put('/{id}', [LitController::class, 'update'])->name('update');        // Update the specified lit
    Route::delete('/{id}', [LitController::class, 'destroy'])->name('destroy');    // Delete the specified lit
});
});
