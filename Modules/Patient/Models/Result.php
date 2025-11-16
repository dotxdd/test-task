<?php

namespace Modules\Patient\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
// use Modules\Patient\Database\Factories\ResultFactory;

class Result extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = ['order_id', 'test_name', 'test_value', 'test_reference'];

    public function order() {
        return $this->belongsTo(Order::class);
    }
    
}
