<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Salle extends Model
{
    use HasFactory;

    protected $fillable = ['nom', 'capacite'];

    public function lits()
    {
        return $this->hasMany(Lit::class);
    }

    public function availableLitsCount()
    {
        return $this->lits()->where('disponible', true)->count();
    }

}
