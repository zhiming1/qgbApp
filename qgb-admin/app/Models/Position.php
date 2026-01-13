<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Tenant;
use App\Models\Department;

class Position extends Model
{
    protected $table = 'positions';

    protected $fillable = [
        'tenant_id',
        'department_id',
        'name',
        'code',
        'level',
        'sort',
        'status',
    ];

    /**
     * 关联租户
     */
    public function tenant()
    {
        return $this->belongsTo(Tenant::class);
    }

    /**
     * 关联部门
     */
    public function department()
    {
        return $this->belongsTo(Department::class);
    }

    /**
     * 关联角色
     */
    public function roles()
    {
        return $this->belongsToMany(Role::class, 'position_role', 'position_id', 'role_id');
    }
}
