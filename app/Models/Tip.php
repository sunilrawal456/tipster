<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Tip extends Model
{
    protected $guarded=[];
     
    public function tipsdetail()
    {
        return $this->belongsTo(Category::class,'category_id','id');
    }
    
    
   
}
