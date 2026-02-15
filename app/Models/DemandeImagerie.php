<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DemandeImagerie extends Model
{
    use HasFactory;

    protected $table = 'demande_imageries'; // specify the table name

    protected $fillable = [
        'hospitalisation_id',
        'doctor_id',
        'imagerie_id',
        'reason'
    ];

    /**
     * Get the hospitalisation associated with the demande imagerie.
     */
    public function hospitalisation()
    {
        return $this->belongsTo(Hospitalisation::class, 'hospitalisation_id');
    }

    /**
     * Get the doctor who made the demande.
     */
    public function doctor()
    {
        return $this->belongsTo(User::class, 'doctor_id');
    }

    /**
     * Get the imagerie related to the demande.
     */
    public function imagerie()
    {
        return $this->belongsTo(Imagerie::class, 'imagerie_id');
    }
}
