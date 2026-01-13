<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Tenant;
use App\Models\Role;
use App\Models\Menu;

class RoleMenu extends Model
{
    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'role_menus';

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'tenant_id',
        'role_id',
        'menu_id',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'tenant_id' => 'integer',
        'role_id' => 'integer',
        'menu_id' => 'integer',
    ];

        public function tenant()
    {
        return $this->belongsTo(Tenant::class);
    }

        public function role()
    {
        return $this->belongsTo(Role::class);
    }

        public function menu()
    {
        return $this->belongsTo(Menu::class);
    }

}
