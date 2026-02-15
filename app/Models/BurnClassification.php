<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BurnClassification extends Model
{
    use HasFactory;

    protected $table = 'burn_classifications';

    protected $fillable = [
        'hospitalisation_id',
        'surface_corporelle_brulee',
        'tete',
        'cou',
        'torse_ant',
        'torse_post',
        'abdomen',
        'membre_sup',
        'membre_inf',
        'mains_pieds',
        'perinee',
        'score_glascow',
        'brulures_voies_respiratoires',

    ];

    public function hospitalisation()
    {
        return $this->belongsTo(Hospitalisation::class, 'hospitalisation_id', 'hospitalisation_id');
    }
}
