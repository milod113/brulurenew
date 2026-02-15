<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ActeCategory extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'abbreviation',
    ];

    // Relation avec acte_types
    public function acteTypes()
    {
        return $this->hasMany(ActeType::class);
    }
}

