<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ScoreDeGlascow extends Model
{
    use HasFactory;

    protected $table = 'score_de_glascow'; // Table name

    protected $fillable = [
        'hospitalisation_id',
        'ouverture_des_yeux',
        'reponse_verbale',
        'reponse_motrice',

        'ouverture_des_yeuxs',
        'reponse_verbales',
        'reponse_motrices',


        'score_total',
    ];

    // Define the relationship with the Hospitalisation model
    public function hospitalisation()
    {
        return $this->belongsTo(Hospitalisation::class, 'hospitalisation_id', 'hospitalisation_id');
    }
}
