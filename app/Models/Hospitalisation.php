<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Hospitalisation extends Model
{
    use HasFactory;

    // Specify the table associated with the model (optional)
    protected $table = 'hospitalisations';

    // Specify the primary key (optional, if not 'id')
    protected $primaryKey = 'hospitalisation_id';

    // Specify which attributes can be mass assignable
    protected $fillable = [
        'patient_id','service_id',
        'date_admission',
        'date_sortie',
        'motif_hospitalisation',
        'service_hospitalisation',
        'id_salle',
        'id_lit',
        'medecin_traitant',
        'notes','sortie', // Add sortie here

    ];

    // Optionally, specify attributes that should be hidden for arrays
    // protected $hidden = [];

    // Optionally, specify attributes that should be cast to native types
    protected $casts = [
        'date_admission' => 'datetime',
        'date_sortie' => 'datetime',
        'sortie' => 'boolean', // Optional: Cast sortie to boolean

    ];

    // Define the relationship to the Patient model
    public function patient()
    {
        return $this->belongsTo(Patient::class, 'patient_id', 'patient_id');
    }
    public function services()
    {
        return $this->belongsTo(Service::class, 'service_id', 'id');
    }

    public function histories()
    {
        return $this->hasMany(HospitalisationHistory::class);
    }


}
