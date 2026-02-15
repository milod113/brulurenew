<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Bilan extends Model
{
    use HasFactory;

    // Specify the table if it's not the plural form of the model name
    protected $table = 'bilans';

    // Fillable properties for mass assignment
    protected $fillable = [
        'hospitalisation_id',
        'doctor_id',
        'bilans_list_id',
        'reason',
    ];

    // Define relationships
    public function hospitalisation()
    {
        return $this->belongsTo(Hospitalisation::class, 'hospitalisation_id');
    }

    public function doctor()
    {
        return $this->belongsTo(User::class, 'doctor_id');
    }

    public function bilanList()
    {
        return $this->belongsTo(BilanList::class, 'bilans_list_id');
    }
}
