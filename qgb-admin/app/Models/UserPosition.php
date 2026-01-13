<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use App\Models\Position;

class UserPosition extends Model
{
    protected $table = 'user_positions';

    protected $fillable = [
        'tenant_id',
        'user_id',
        'position_id',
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
     * 关联职位
     */
    public function position()
    {
        return $this->belongsTo(Position::class);
    }
}
