<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FamilleDeMedicament extends Model
{
    use HasFactory;


    protected $table = 'familles_de_medicaments'; // Specify the table name if it's not plural of the model

    protected $fillable = ['name', 'description'];

    // Define the relationship with Medicament
    public function medicaments()
    {
        return $this->hasMany(Medicament::class, 'id_famille');
    }
}
