<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SuiviNutritionnel extends Model
{
    use HasFactory;

    protected $table = 'SuiviNutritionnel'; // Specify the table name if it's not plural

    protected $primaryKey = 'suivi_nutritionnel_id'; // Primary key

    protected $fillable = [
        'hospitalisation_id',
        'date_heure',
        'etat_nutritionnel',
        'besoin_calorique',
        'supplementation_proteique',
        'support_nutritionnel',
    ];

    // Define any relationships if necessary
    public function hospitalisation()
    {
        return $this->belongsTo(Hospitalisation::class, 'hospitalisation_id');
    }
}
