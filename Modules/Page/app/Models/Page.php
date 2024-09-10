<?php

namespace Modules\Page\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\Main\Casts\ImageCast;
use Modules\Main\Casts\SlugCast;
use Modules\Main\Enums\PublishStatusEnum;
use Modules\Main\Models\Scopes\PublishedAtScope;
use Modules\Main\Models\Scopes\PublishStatusScope;
use Modules\Main\Traits\Meta\MetaData;
use Modules\Main\Traits\Seo\Seoable;
use Modules\Main\Traits\Tag\Taggable;


class Page extends Model
{
    use Seoable ,Taggable,SoftDeletes ,MetaData;

    protected $fillable = ['title', 'slug', 'body', 'excerpt', 'featured_image', 'template', 'banner','status'];

    protected $casts = [
        'slug' => SlugCast::class.':posts.show',
        'featured_image' => ImageCast::class,
        'banner' => ImageCast::class,
        'status' => PublishStatusEnum::class,
    ];

    public function breadcrumb()
    {
        return
            [
                $this->attributes['title'] => $this->path(),
            ];
    }

    protected static function boot()
    {
        parent::boot();
        static::addGlobalScope(new PublishStatusScope);
    }

    protected $appends = ['addressUrl'];

    public function getAddressUrlAttribute()
    {
        return $this->path();
    }

    public function path()
    {
        return route('pages.show', $this);
    }


}
