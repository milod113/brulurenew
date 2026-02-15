<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Medicament extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'description','dci', 'id_famille'];

    // Define any relationships if necessary
    public function detailsPrescriptions()
    {
        return $this->hasMany(DetailsPrescription::class, 'id_medicament');
    }
    public function famille()
    {
        return $this->belongsTo(FamilleDeMedicament::class, 'id_famille');
    }


}
