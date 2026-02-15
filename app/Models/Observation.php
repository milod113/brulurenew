<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Observation extends Model
{
    use HasFactory;

    // Define the table associated with the model (if not following Laravel's convention)
    protected $table = 'observations';

    // Specify the fillable attributes
    protected $fillable = [
        'hospitalisation_id',
        'user_id',
        'titre_observation',
        'observation',
        'datetime',
    ];

    // Define relationships
    public function hospitalisation()
    {
        return $this->belongsTo(Hospitalisation::class, 'hospitalisation_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
