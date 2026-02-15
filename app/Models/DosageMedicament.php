<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DosageMedicament extends Model
{
    use HasFactory;

    protected $table = 'dosages_medicaments';

    protected $fillable = ['dosage', 'unite'];

    public function detailsPrescriptions()
    {
        return $this->hasMany(DetailsPrescription::class, 'id_dosage');
    }
}
