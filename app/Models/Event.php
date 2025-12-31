<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Event extends Model
{
    use  SoftDeletes;
    protected $guarded = [];

    public function tipster()
    {
        return $this->belongsTo(User::class, 'tipster_id', 'id');
    }


    public function categorydata()
    {
        return $this->belongsTo(Category::class, 'category', 'id');
    }
}
