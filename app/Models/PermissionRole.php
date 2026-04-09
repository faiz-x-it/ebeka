<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PermissionRole extends Model
{
    protected $table = 'ebk_permission_role';
    protected $fillable = ['permission_id', 'role'];

    public function permission()
    {
        return $this->belongsTo(Permission::class, 'permission_id');
    }
}
