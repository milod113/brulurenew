<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FormeMedicament extends Model
{
    use HasFactory;
    protected $table = 'formes_medicaments';

    protected $fillable = ['nom'];

    public function detailsPrescriptions()
    {
        return $this->hasMany(DetailsPrescription::class, 'id_forme');
    }
}
