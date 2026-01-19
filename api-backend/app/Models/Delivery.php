<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Delivery extends Model {
    protected $fillable = ['customer_id', 'status'];
    public function customer() {
        return $this->belongsTo(Customer::class);
    }
}

