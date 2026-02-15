<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Imagerie extends Model
{
    use HasFactory;

    protected $table = 'imageries'; // specify the table name

    protected $fillable = [
        'name', // or any other relevant fields
        'description', // optional field for a description of the imagerie
    ];

    /**
     * Get the demandes for this imagerie.
     */
    public function demandes()
    {
        return $this->hasMany(DemandeImagerie::class, 'imagerie_id');
    }
}
