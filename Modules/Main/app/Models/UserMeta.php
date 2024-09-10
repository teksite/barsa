<?php

namespace Modules\Main\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;


class UserMeta extends Model
{
    protected $fillable=['key' ,'value' ,'stance'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
