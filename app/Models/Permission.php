<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Permission extends Model
{
    protected $fillable = [

        'role',
        'management_role',
        'designation_id',
        'module_id',

        'read',
        'write',
        'update',
        'delete'

    ];
    
    public function module()
    {
        return $this->belongsTo(Module::class);
    }
}
