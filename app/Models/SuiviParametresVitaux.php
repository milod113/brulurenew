<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SuiviParametresVitaux extends Model
{
    use HasFactory;

    // Specify the table associated with the model (optional)
    protected $table = 'suivi_parametres_vitaux';

    // Specify the primary key (optional, if not 'id')
    protected $primaryKey = 'suivi_parametres_vitaux_id';

    // Specify which attributes can be mass assignable
    protected $fillable = [
        'hospitalisation_id',
        'date_heure',
        'tension_arterielle',
        'frequence_cardiaque',
        'frequence_respiratoire',
        'saturation_o2',
        'diurese',
    ];

    // Optionally, specify attributes that should be hidden for arrays
    // protected $hidden = [];

    // Optionally, specify attributes that should be cast to native types
    protected $casts = [
        'date_heure' => 'datetime',
        'saturation_o2' => 'decimal:2',
    ];

    // Define the relationship to the Hospitalisation model
    public function hospitalisation()
    {
        return $this->belongsTo(Hospitalisation::class, 'hospitalisation_id', 'hospitalisation_id');
    }
}
