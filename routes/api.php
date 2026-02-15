<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\BurnClassificationController;
use App\Http\Controllers\Admin\HospitalisationController;
use App\Http\Controllers\Admin\CorpsController;
use App\Http\Controllers\Admin\GradeController;
use App\Http\Controllers\Admin\PersonneController;
use App\Http\Controllers\Admin\WilayaController;
use App\Http\Controllers\Admin\CommuneController;
use App\Http\Controllers\Admin\CreatinineController;


Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::post('/brulures', [BurnClassificationController::class, 'storee']);
Route::get('/hospitalisation/{id}/age', [HospitalisationController::class, 'getPatientAge']);


Route::post('/creatinine/store', [CreatinineController::class, 'store']);



    // Grade-related routes
    Route::get('grades/{corpsId}', [GradeController::class, 'getGradesByCorps']);
    Route::get('/personnes/{gradeId}', [GradeController::class, 'getPersonnesByGrade']);
    Route::get('/perso/{corpsId}', [GradeController::class, 'getPersonnescorps']);

    Route::get('/wilayas', [WilayaController::class, 'getWilayas']);
    Route::get('/communes/wilaya/{wilayaId}', [CommuneController::class, 'getCommunesByWilaya']);
