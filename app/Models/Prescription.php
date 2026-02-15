<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Prescription extends Model
{

    protected $table = 'prescriptions'; // Table name

    protected $fillable = [ 'date', 'id_hospitalisation', 'id_personne']; // Include id_hospitalisation

    /**
     * Get the details for the prescription.
     */
    public function detailsPrescriptions()
    {
        return $this->hasMany(DetailsPrescription::class, 'id_prescription');
    }

    /**
     * Get the hospitalisation associated with the prescription.
     */
    public function hospitalisation()
    {
        return $this->belongsTo(Hospitalisation::class, 'id_hospitalisation');
    }
    public function personne()
    {
        return $this->belongsTo(Personne::class, 'id_personne');
    }
}
