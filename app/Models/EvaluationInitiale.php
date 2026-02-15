<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EvaluationInitiale extends Model
{
    use HasFactory;

    // Specify the table associated with the model (optional)
    protected $table = 'evaluation_initiale';

    // Specify the primary key (optional, if not 'id')
    protected $primaryKey = 'evaluation_id';

    // Specify which attributes can be mass assignable
    protected $fillable = [
        'hospitalisation_id',
        'date_evaluation',
        'etat_general',
        'tension_arterielle',
        'frequence_cardiaque',
        'frequence_respiratoire',
        'temperature_corporelle',
        'saturation_o2',
        'douleur_eva',
        'etat_psychologique',
    ];

    // Optionally, specify attributes that should be hidden for arrays
    // protected $hidden = [];

    // Optionally, specify attributes that should be cast to native types
    protected $casts = [
        'date_admission' => 'datetime',
        'temperature_corporelle' => 'decimal:2',
        'saturation_o2' => 'decimal:2',
    ];

    // Define the relationship to the Hospitalisation model
    public function hospitalisation()
    {
        return $this->belongsTo(Hospitalisation::class, 'hospitalisation_id', 'hospitalisation_id');
    }
}
