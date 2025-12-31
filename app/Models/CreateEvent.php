<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CreateEvent extends Model
{
    protected $guarded = [];

    public function categorydata()
    {
        return $this->belongsTo(Category::class, 'category_id', 'id');
    }
}
