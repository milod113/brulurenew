<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ActeType extends Model
{
    use HasFactory;

    protected $fillable = [
        'acte_category_id',
        'description',
        'abbreviation',

    ];

    // Relation avec catégorie
    public function category()
    {
        return $this->belongsTo(ActeCategory::class, 'acte_category_id');
    }

    // Relation avec les actes prescrits
    public function prescribedActes()
    {
        return $this->hasMany(PrescribedActe::class);
    }
}
