<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Grade extends Model
{
    use HasFactory;

    protected $table = 'grades'; // Specify the table name if it's not plural of the model
    protected $primaryKey = 'id_grade'; // Custom primary key
    public $incrementing = true; // Set to false if the primary key is not auto-incrementing
    protected $keyType = 'string'; // Key type if it's not integer

    protected $fillable = [
        'name_fr', 'id_corps','name_ar','name_eng'// Fillable attributes''
    ];

    public function corps()
    {
        return $this->belongsTo(Corps::class, 'id_corps');
    }
    public function personne()
    {
        return $this->hasMany(Personne::class);
    }
}


