<?php

namespace Modules\System\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\Main\Casts\ImageCast;
use Modules\Main\Casts\SlugCast;
use Modules\Main\Enums\PublishStatusEnum;
use Modules\Main\Models\Scopes\PublishStatusScope;
use Modules\Main\Traits\EntitiesChanged\HasEntitiesChanged;
use Modules\Main\Traits\Meta\HasMeta;
use Modules\Main\Traits\Seo\HasSeo;
use Modules\Main\Traits\Tag\HasTag;


class PlatformPage extends Model
{
    use SoftDeletes ,HasSeo ,HasTag , HasMeta ,HasEntitiesChanged;

    protected $table='system_platform_pages';

    protected $fillable = ['title','slug','motto','excerpt','introduction','body','banner','featured_image','template','status'];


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
