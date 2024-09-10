<?php

namespace Modules\Main\Models;

use Illuminate\Database\Eloquent\Model;
use Modules\Main\Casts\JsonCast;

class MetaModel extends Model
{
    protected $casts=[
        'value'=>JsonCast::class,
    ];

    protected $fillable = ['key','value','stance'];

}
