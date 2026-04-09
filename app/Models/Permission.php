<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Permission extends Model
{
    protected $table = 'ebk_permissions';
    protected $fillable = ['slug', 'nama', 'deskripsi'];

    public function roles()
    {
        return $this->hasMany(PermissionRole::class, 'permission_id');
    }
}
