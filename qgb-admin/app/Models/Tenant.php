<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use App\Models\Department;
use App\Models\Role;
use App\Models\Permission;

class Tenant extends Model
{
    protected $fillable = [
        'name',
        'code',
        'domain',
        'contact_name',
        'contact_email',
        'contact_mobile',
        'address',
        'logo',
        'database',
        'status',
        'database_host',
        'database_port',
        'database_username',
        'database_password'
    ];

    protected $casts = [
        'status' => 'boolean',
    ];

    public function users()
    {
        return $this->hasMany(User::class);
    }
    public function departments()
    {
        return $this->hasMany(Department::class);
    }
    public function roles()
    {
        return $this->hasMany(Role::class);
    }
    public function permissions()
    {
        return $this->hasMany(Permission::class);
    }
}
