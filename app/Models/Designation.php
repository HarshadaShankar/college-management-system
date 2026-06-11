<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Designation extends Model
{
    protected $fillable = [
        'designation_name'
    ];

    public function designation()
    {
        return $this->hasMany(Designation::class);
    }
}
