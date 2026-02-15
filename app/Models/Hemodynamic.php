<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;


class Hemodynamic extends Model
{
    use HasFactory;

    protected $table = 'hemodynamics';

    protected $fillable = [
        'hospitalisation_id', 'heart_rate', 'blood_pressure_systolic',
        'blood_pressure_diastolic', 'hematocrit', 'hemoglobin',
        'lactate', 'urine_output', 'fluid_intake', 'pvc',
        'temperature', 'notes' ,  'date',  // New attribute
        'time'
    ];

    public function hospitalisation()
    {
        return $this->belongsTo(Hospitalisation::class, 'hospitalisation_id', 'hospitalisation_id');
    }
}

