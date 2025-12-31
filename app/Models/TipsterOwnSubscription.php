<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class TipsterOwnSubscription extends Model
{ 
    use  SoftDeletes;
    protected $guarded = [];

    public function plandetails()
    {
        return $this->belongsTo(Subscription::class, 'plan_id', 'id');
    }


    public function tipsterdata()
    {
        return $this->belongsTo(User::class, 'tipster_id', 'id');
    }
}
