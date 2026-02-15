<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Wilaya extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',         // Name of the wilaya
        'arabic_name',  // Arabic name of the wilaya
        'longitude',    // Longitude of the wilaya
        'latitude',     // Latitude of the wilaya
    ];

    // Define the relationship with Commune
    public function communes()
    {
        return $this->hasMany(Commune::class);
    }
}
