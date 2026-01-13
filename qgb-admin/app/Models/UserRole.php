<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Tenant;
use App\Models\User;
use App\Models\Role;

class UserRole extends Model
{
    protected $table = 'user_roles';

    protected $fillable = [
        'tenant_id',
        'user_id',
        'role_id',
    ];

    /**
     * 关联租户
     */
    public function tenant()
    {
        return $this->belongsTo(Tenant::class);
    }

    /**
     * 关联用户
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * 关联角色
     */
    public function role()
    {
        return $this->belongsTo(Role::class);
    }
}
