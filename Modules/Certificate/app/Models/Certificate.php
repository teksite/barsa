<?php

namespace Modules\Certificate\Models;

use Illuminate\Database\Eloquent\Model;
use \Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\Main\Casts\ImageCast;


class Certificate extends Model
{
    use SoftDeletes;

    protected $fillable = ['title','featured_image','body','group_id'];

    protected $casts=[
        'featured_image' =>  ImageCast::class,
    ];

    public function group()
    {
        return $this->belongsTo(CertificateGroup::class ,'group_id');
    }
}
