<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EvaluationRespiratoire extends Model
{
    use HasFactory;

    // Specify the table associated with the model (optional)
    protected $table = 'evaluation_respiratoire';

    // Specify the primary key (optional, if not 'id')
    protected $primaryKey = 'evaluation_respiratoire_id';

    // Specify which attributes can be mass assignable
    protected $fillable = [
        'hospitalisation_id',
        'date_evaluation',
        'signes_brulure_voies_aeriennes',
        'signe_suie',
        'enrouement',
        'dyspnee',
        'oxygénotherapie',
        'oxygénotherapie_debit',
        'toux_productive',
        'gaz_du_sang',
        'radiographie_thoracique',
    ];

    // Optionally, specify attributes that should be hidden for arrays
    // protected $hidden = [];

    // Define the relationship to the Hospitalisation model
    public function hospitalisation()
    {
        return $this->belongsTo(Hospitalisation::class, 'hospitalisation_id', 'hospitalisation_id');
    }
}
