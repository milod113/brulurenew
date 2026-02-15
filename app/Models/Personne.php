<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Personne extends Model
{
    use HasFactory;

    protected $table = 'personne'; // Specify the table name if it doesn't follow the plural convention

    protected $fillable = [
        'nom',
        'prenom',
        'date_naissance',
        'adresse',
        'grade_id','id_service',
         'image',
        'matricule','telephone','email',
    ];


    // Define relationships


    public function grade()
    {
        return $this->belongsTo(Grade::class, 'grade_id', 'id_grade');
    }





}
