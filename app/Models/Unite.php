<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Unite extends Model
{
    protected $fillable = ['name_fr','name_ar','name_eng', 'service_id'];

    public function service()
    {
        return $this->belongsTo(Service::class);
    }
}
