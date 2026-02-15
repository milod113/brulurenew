<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DetailsPrescription extends Model
{
    protected $fillable = ['id_prescription', 'id_medicament', 'id_forme', 'id_dosage', 'amount', 'frequency'];

    public function prescription()
    {
        return $this->belongsTo(Prescription::class, 'id_prescription');
    }

    public function medicament()
    {
        return $this->belongsTo(Medicament::class, 'id_medicament');
    }

    public function forme()
    {
        return $this->belongsTo(FormeMedicament::class, 'id_forme');
    }

    public function dosage()
    {
        return $this->belongsTo(DosageMedicament::class, 'id_dosage');
    }
}
