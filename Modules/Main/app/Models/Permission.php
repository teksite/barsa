<?php

namespace Modules\Main\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;

class Permission extends Model
{
    protected $fillable = ['title', 'description'];


    public function roles()
    {
        return $this->belongsToMany(Role::class);
    }

    public function users()
    {
        return $this->morphedByMany(User::class, 'authorization', 'user_authorizations');
    }


    public static function boot()
    {
        parent::boot();

        static::created(function ($permissions) {
            $superAdminRole = Role::query()->where('title', 'administrator')->first();
            if ($superAdminRole) $superAdminRole->permissions()->attach($permissions->id);

            $adminRole = Role::query()->where('title', 'admin')->first();
            if ($adminRole) $adminRole->permissions()->attach($permissions->id);
        });
    }


}
