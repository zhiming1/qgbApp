<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Menu extends Model
{
        /**
         * The attributes that are mass assignable.
         *
         * @var list<string>
         */
        protected $fillable = [
            'tenant_id',
            'parent_id',
            'permission_id',
            'title',
            'icon',
            'path',
            'component',
            'sort',
            'visible',
        ];

        /**
         * The attributes that should be cast.
         *
         * @var array<string, string>
         */
        protected $casts = [
            'tenant_id' => 'integer',
            'parent_id' => 'integer',
            'permission_id' => 'integer',
            'sort' => 'integer',
            'visible' => 'integer',
        ];


        public function tenant()
        {
            return $this->belongsTo(Tenant::class);
        }

        public function parent()
        {
            return $this->belongsTo(Menu::class, 'parent_id');
        }

        public function permission()
        {
            return $this->belongsTo(Permission::class);
        }
}
