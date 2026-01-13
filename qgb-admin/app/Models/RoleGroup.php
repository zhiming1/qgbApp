<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Tenant;
use App\Models\Role;

class RoleGroup extends Model
{

    protected $table = 'role_groups';
    protected $fillable = [
        'tenant_id',
        'name',
        'level',
        'label',
        'sort',
    ];
    public function tenant()
    {
        return $this->belongsTo(Tenant::class);
    }
    public function roles()
    {
        return $this->hasMany(Role::class, 'group_id');
    }
    
}
