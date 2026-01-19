<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Customer extends Model {
    protected $fillable = ['name', 'phone', 'address', 'latitude', 'longitude'];
    public function deliveries() {
        return $this->hasMany(Delivery::class);
    }
}

