<?php


namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BilanList extends Model
{
    use HasFactory;

    // Specify the table if it's not the plural form of the model name
    protected $table = 'bilans_list';

    // Specify the fillable properties
    protected $fillable = [
        'bilan_name',
    ];
}
