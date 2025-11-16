<?php

namespace Modules\Patient\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
// use Modules\Patient\Database\Factories\OrderFactory;

class Order extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = ['patient_id', 'external_order_id'];

    public function patient() {
        return $this->belongsTo(Patient::class);
    }

    public function results() {
        return $this->hasMany(Result::class);
    }
    
}
