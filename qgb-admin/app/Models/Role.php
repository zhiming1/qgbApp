<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\RoleGroup;
use App\Models\User;
use App\Models\Tenant;
use App\Models\Permission;

class Role extends Model
{
    protected $fillable = [
        'tenant_id',
        'group_id',
        'name',
        'label',
        'data_scope',
        'status',
    ];

    public function tenant()
    {
        return $this->belongsTo(Tenant::class);
    }

    public function group()
    {
        return $this->belongsTo(RoleGroup::class, 'group_id');
    }

    public function users()
    {
        return $this->belongsToMany(User::class, 'user_role');
    }

    public function permissions()
    {
        return $this->belongsToMany(Permission::class, 'role_permission');
    }
}
