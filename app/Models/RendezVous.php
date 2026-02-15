<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RendezVous extends Model
{
    use HasFactory;

    protected $table = 'rendez_vous'; // nom explicite si différent de 'rendez_vouses'

    protected $fillable = [
        'hospitalisation_id',
        'user_id',
        'date_rendez_vous',
        'heure_rendez_vous',
        'motif',
        'statut',
    ];

    public function hospitalisation()
    {
        return $this->belongsTo(Hospitalisation::class, 'hospitalisation_id', 'hospitalisation_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}

