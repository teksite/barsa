<?php

namespace Modules\Catalog\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\Main\Casts\ImageCast;

class Catalog extends Model
{
    use SoftDeletes;

    protected $fillable = ['title','excerpt','featured_image','file'];

    protected $casts=[
        'featured_image'=>ImageCast::class
    ];
}
