<?php

namespace Modules\Form\Models;

use Illuminate\Database\Eloquent\Model;
use Modules\Main\Casts\JsonCast;

class Form extends Model
{
    protected $fillable = ['title','body','emails','phones','urls','telegram_id',];

    protected $casts=[
        'emails'=>JsonCast::class,
        'phones'=>JsonCast::class,
        'urls'=>JsonCast::class,
    ];

    public function receives()
    {
        return $this->hasMany(FormReceive::class);
    }

    public function receivesWithTrash()
    {
        return $this->hasMany(FormReceive::class)->onlyTrashed();
    }
}
