<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ManagementRole extends Model
{
    protected $fillable = [
        'name'
    ];


    public function permissions()
    {
        return $this->hasMany(Permission::class,'management_role','name');
    }
}