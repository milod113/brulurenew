<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Commune extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',         // Name of the commune
        'arabic_name',  // Arabic name of the commune
        'post_code',    // Postal code of the commune
        'wilaya_id',    // Foreign key to the wilaya
        'longitude',    // Longitude of the commune
        'latitude',     // Latitude of the commune
    ];

    // Define the relationship with Wilaya
    public function wilaya()
    {
        return $this->belongsTo(Wilaya::class);
    }
}
