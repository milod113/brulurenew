<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Patient extends Model
{
    use HasFactory;

    // Specify the table associated with the model
    protected $table = 'patients';

    // Specify the primary key
    protected $primaryKey = 'patient_id';

    // Specify which attributes can be mass assignable
    protected $fillable = [
        'nom',
        'weight','expectedDiuresis',
        'diuresis_rate', // Added diuresis_rate to fillable
        'prenom',
        'date_de_naissance',
        'sexe',
        'numero_dossier_medical',
        'adresse',
        'telephone',
        'nom_contact_urgence',
        'telephone_contact_urgence',
        'allergies',
        'antecedents_medicaux',
        'antecedents_chirurgicaux',
    ];

    // Optionally, specify attributes that should be hidden for arrays
    // protected $hidden = [];

    // Optionally, specify attributes that should be cast to native types
    protected $casts = [
        'date_de_naissance' => 'date',
    ];

    /**
     * Calculate expected diuresis based on weight and diuresis rate.
     *

     */
    public function patient()
    {
        return $this->belongsTo(Patient::class, 'patient_id');
    }

}
