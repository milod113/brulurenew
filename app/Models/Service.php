<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    use HasFactory;

    // Define the fillable fields
    protected $fillable = [
        'service_ar', // Service name in Arabic
        'service_fr', // Service name in French
        'service_eng', // Service name in French

        'image',           // Image associated with the service
        'description',
        'type_service_id' // Add this line


    ];

    public function news()
    {
        return $this->hasMany(News::class);
    }

    public function doctor()
    {
        return $this->hasMany(Doctor::class);
    }



    public function personne()
    {
        return $this->hasMany(Personne::class);
    }
    public function unites()
    {
        return $this->hasMany(Unite::class);
    }
    public function contact_service()
    {
        return $this->hasMany(ContactService::class);
    }
    public function publication()
    {
        return $this->hasMany(Publication::class);
    }
    public function event()
    {
        return $this->hasMany(Event::class);
    }
    public function type_service()
    {
        return $this->belongsTo(TypeService::class, 'type_service_id');
    }

}
