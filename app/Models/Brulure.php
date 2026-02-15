<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Brulure extends Model
{
    use HasFactory;

    // Specify the table associated with the model (optional)
    protected $table = 'brulures';

    // Specify the primary key (optional, if not 'id')
    protected $primaryKey = 'brulure_id';

    // Specify which attributes can be mass assignable
    protected $fillable = [
        'hospitalisation_id',
        'date_accident',
        'lieu_accident',
        'cause_brulure',
        'agent_responsable',
        'duree_exposition',
        'perte_connaissance',
        'premiers_soins',
        'refroidissement',
        'antiseptiques',
        'pansements_urgence',
        'autres_gestes',
    ];

    // Optionally, specify attributes that should be hidden for arrays
    // protected $hidden = [];

    // Optionally, specify attributes that should be cast to native types
    protected $casts = [
        'date_accident' => 'datetime',
        'perte_connaissance' => 'boolean',
        'refroidissement' => 'boolean',
        'antiseptiques' => 'boolean',
        'pansements_urgence' => 'boolean',
    ];

    // Define the relationship to the Hospitalisation model
    public function hospitalisation()
    {
        return $this->belongsTo(Hospitalisation::class, 'hospitalisation_id', 'hospitalisation_id');
    }
}
