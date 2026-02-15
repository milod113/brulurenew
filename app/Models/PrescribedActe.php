<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PrescribedActe extends Model
{
    use HasFactory;

    protected $fillable = [
        'hospitalisation_id',
        'doctor_id',
        'acte_type_id',
        'start_time',
        'end_time',
        'times_per_day',
        'time_between_acte',
        'notes',
    ];

    /**
     * Relations
     */

    // Relation avec hospitalisation
    public function hospitalisation()
    {
        return $this->belongsTo(Hospitalisation::class, 'hospitalisation_id', 'hospitalisation_id');
    }

    // Relation avec le médecin (user)
    public function doctor()
    {
        return $this->belongsTo(User::class, 'doctor_id');
    }

    // Relation avec le type d'acte
    public function acteType()
    {
        return $this->belongsTo(ActeType::class, 'acte_type_id');
    }
}

