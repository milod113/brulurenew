<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Lit extends Model
{
    use HasFactory;

    protected $fillable = ['salle_id', 'numero', 'disponible'];

    public function salle()
    {
        return $this->belongsTo(Salle::class);
    }

    public function hospitalisation()
    {
        return $this->hasOne(Hospitalisation::class, 'id_lit')->where('sortie', false);
    }


}
