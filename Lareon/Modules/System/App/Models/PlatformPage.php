<?php

namespace Lareon\Modules\System\App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Validation\Rule;
use Lareon\CMS\App\Cast\ImageCast;
use Lareon\CMS\App\Enums\PublishStatusEnum;
use Lareon\CMS\App\Models\Scopes\PublishStatusScope;
use Lareon\CMS\App\Traits\HasMetaModel;
use Lareon\Modules\Comment\App\Traits\Commentable;
use Lareon\Modules\Seo\App\Traits\SeoAble;
use Lareon\Modules\Tag\App\Traits\Taggable;
use Teksite\Extralaravel\Casts\SlugCast;


class PlatformPage extends Model
{
    use SoftDeletes, Taggable, SeoAble, Commentable , HasMetaModel;

    protected $table = 'system_platform_pages';

    protected $fillable = ['title', 'slug', 'motto', 'excerpt', 'introduction', 'body', 'banner', 'featured_image', 'template', 'faq', 'publish_status', 'published_at',];

    protected function casts(): array
    {
        return [
            'slug' => SlugCast::class,
            'faq' => 'json',
            'featured_image' => ImageCast::class,
            'banner' => ImageCast::class,
            'publish_status' => PublishStatusEnum::class,
            'published_at' => 'datetime',
        ];
    }


    protected static function boot(): void
    {
        parent::boot();
        static::addGlobalScope(new PublishStatusScope);
    }

    public function breadcrumb(): array
    {
        $breadcrumb = [];
        $breadcrumb[__('systemsaz')] = route('platforms.pages.index');
        $breadcrumb[$this->attributes['title']] = $this->path();

        return $breadcrumb;
    }

    public function path(): string
    {
        return route('platforms.pages.show', $this);
    }

    public function sitemapGroup(): string
    {
        return 'software';
    }
}
