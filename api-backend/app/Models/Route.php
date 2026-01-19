<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Route extends Model {
    protected $fillable = ['user_id', 'route_date', 'total_distance', 'total_time'];
    public function stops() {
        return $this->hasMany(RouteStop::class);
    }
}

