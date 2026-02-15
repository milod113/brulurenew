<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TypeService extends Model
{
    // Specify the table name if it's not the plural form of the model name
    protected $table = 'type_service'; // Optional, only if your table name doesn't follow Laravel's convention

    // Specify which attributes are mass assignable
    protected $fillable = [
        'type_service', // Add any other fields if necessary
    ];

    // Define the relationship with the Service model
    public function services()
    {
        return $this->hasMany(Service::class, 'type_service_id');
    }
}
