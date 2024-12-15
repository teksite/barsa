<?php

namespace Modules\Main\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
// use Modules\Main\Database\Factories\PermissionFactory;

class Permission extends Model
{

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = ['title','description'];

    public function roles()
    {
        return $this->belongsToMany(Role::class);
    }


}
