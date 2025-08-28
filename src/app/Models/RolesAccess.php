<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RolesAccess extends Model
{
    protected $table = 'roles_access';
    public $timestamps = false;

    protected $fillable = [
        'role_id',
        'view_id',
        'permission',
    ];
}