<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Creatinine extends Model
{
    use HasFactory;

    protected $table = 'creatinine';

    // Add 'mdrd' to the fillable attributes
    protected $fillable = ['hospitalisation_id', 'creatinine_value', 'cockcroft_gault', 'mdrd'];

    public function hospitalisation()
    {
        return $this->belongsTo(Hospitalisation::class, 'hospitalisation_id');
    }
}
