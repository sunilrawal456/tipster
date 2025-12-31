<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Country extends Model
{
    protected $guarded = [];


    public function events()
    {
        return $this->hasMany(CreateEvent::class, 'country_id', 'id');

    }
}
