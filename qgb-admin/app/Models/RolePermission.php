<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RolePermission extends Model
{
    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'role_permissions';
    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'tenant_id',
        'role_id',
        'permission_id',
    ];
    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'tenant_id' => 'integer',
        'role_id' => 'integer',
        'permission_id' => 'integer',
    ];

    /**
     * 关联租户
     */
    public function tenant()
    {
        return $this->belongsTo(Tenant::class);
    }
    /**
     * 关联角色
     */
    public function role()
    {
        return $this->belongsTo(Role::class);
    }
    /**
     * 关联权限
     */
    public function permission()
    {
        return $this->belongsTo(Permission::class);
    }
}
