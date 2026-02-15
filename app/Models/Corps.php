<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Corps extends Model
{
    use HasFactory;

    protected $table = 'corps'; // Specify the table name if it's not plural
    protected $primaryKey = 'id_corps'; // Custom primary key
    protected $fillable = [
        'name_fr', 'name_ar','name_eng'
    ];



    public function grades()
    {
        return $this->hasMany(Grade::class, 'id_corps');
    }
}
