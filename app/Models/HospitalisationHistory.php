<?php

// app/Models/HospitalisationHistory.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HospitalisationHistory extends Model
{
    use HasFactory;

    protected $fillable = [
        'hospitalisation_id', // The ID of the associated hospitalisation
        'action', // The action taken (e.g., discharge)
        'motif_sortie', // Details about the action
        'doctor_id', // The ID of the doctor who made the action
    ];

    /**
     * Relationship with Hospitalisation model
     */
    public function hospitalisation()
    {
        return $this->belongsTo(Hospitalisation::class, 'hospitalisation_id', 'hospitalisation_id');
    }


    /**
     * Relationship with User model (Doctor)
     */
    public function doctor()
    {
        return $this->belongsTo(User::class, 'doctor_id');
    }
}

