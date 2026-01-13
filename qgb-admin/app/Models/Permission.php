<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\PermissionGroup;
use App\Models\Role;
use App\Models\Tenant;


class Permission extends Model
{
    protected $fillable = [
        'tenant_id',
        'group_id',
        'parent_id',
        'name',
        'display_name',
        'type',
        'route',
        'method',
        'sort',
        'status',
    ];

    public function tenant()
    {
        return $this->belongsTo(Tenant::class);
    }

    public function group()
    {
        return $this->belongsTo(PermissionGroup::class, 'group_id');
    }

    public function parent()
    {
        return $this->belongsTo(Permission::class, 'parent_id');
    }

    public function children()
    {
        return $this->hasMany(Permission::class, 'parent_id');
    }

    public function roles()
    {
        return $this->belongsToMany(Role::class, 'role_permission');
    }
}
