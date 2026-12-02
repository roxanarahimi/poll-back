<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Province extends Model
{
    public function users()
    {
        return $this->hasMany(CopaLuck::class);
    }
}
