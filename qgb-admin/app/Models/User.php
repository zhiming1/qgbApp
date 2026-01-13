<?php

namespace App\Models;

use App\Models\Department;
use App\Models\Role;
use App\Models\Permission;
use App\Models\Tenant;
use Illuminate\Foundation\Auth\User as Authenticatable;
class User extends Authenticatable
{

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */

    // 根据你的字段自行调整
    protected $fillable = [
        'tenant_id',
        'department_id',
        'name',
        'mobile',
        'password',
        'user_type',
        'nickname',
        'email',
        'status',
        'is_super',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }
    /***********************
     *  关系定义
     ***********************/

    public function tenant()
    {
        return $this->belongsTo(Tenant::class);
    }

    public function roles()
    {
        return $this->belongsToMany(Role::class, 'user_role');
    }

    public function department()
    {
        return $this->belongsTo(Department::class);
    }

    /***********************
     *  权限相关方法
     ***********************/

    /**
     * 当前用户是否超级管理员（平台级 / 租户级你自己约定）
     */
    public function isSuperAdmin(): bool
    {
        return (bool) $this->is_super_admin;
    }
}
