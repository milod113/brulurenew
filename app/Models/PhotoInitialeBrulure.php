<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PhotoInitialeBrulure extends Model
{
    use HasFactory;

    protected $table = 'photos_initiales_brulure';

    protected $fillable = [
        'hospitalisation_id',
        'tete',
        'cou',
        'torse_ant',
        'torse_post',
        'abdomen',
        'membre_sup',
        'membre_inf',
        'mains_pieds',
        'perinee',
        'Date',
    ];

    // Define the relationship to Hospitalisation if needed
    public function hospitalisation()
    {
        return $this->belongsTo(Hospitalisation::class, 'hospitalisation_id', 'hospitalisation_id');
    }
}
