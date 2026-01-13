<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Department extends Model
{
    protected $fillable = [
        'tenant_id',
        'parent_id',
        'name',
        'code',
        'sort',
    ];

    public function tenant()
    {
        return $this->belongsTo(Tenant::class);
    }
    public function parent()
    {
        return $this->belongsTo(Department::class, 'parent_id');
    }

}
