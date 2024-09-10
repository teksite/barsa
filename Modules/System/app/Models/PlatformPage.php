<?php

namespace Modules\System\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\Main\Casts\ImageCast;
use Modules\Main\Casts\JsonCast;
use Modules\Main\Casts\SlugCast;
use Modules\Main\Enums\PublishStatusEnum;
use Modules\Main\Models\MetaModel;
use Modules\Main\Models\Scopes\PublishStatusScope;
use Modules\Main\Traits\Meta\MetaData;
use Modules\Main\Traits\Seo\Seoable;
use Modules\Main\Traits\Tag\Taggable;

class PlatformPage extends Model
{
    use Taggable, Seoable ,SoftDeletes ,MetaData;

    protected $fillable = ['platform_id','title','slug','excerpt','introduction','body','banner','featured_image','template','status'];


    protected $casts = [
        'slug' => SlugCast::class,
        'featured_image' => ImageCast::class,
        'banner' => ImageCast::class,
        'status'=>PublishStatusEnum::class

    ];
    protected static function boot()
    {
        parent::boot();
        static::addGlobalScope(new PublishStatusScope);

    }

    public function platform()
    {
        return $this->belongsTo(Platform::class);
    }

    public function path()
    {
        return route('platforms.pages.show',$this);
    }
    public function breadcrumb()
    {
        return
            [
                'سیستم ساز'=>route('platforms.pages.index'),
                $this->attributes['title'] => $this->path(),
            ];
    }



}
