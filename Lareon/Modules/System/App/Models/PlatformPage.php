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

    public static function rules()
    {
        return [
            'title' => 'required|string',
            'motto' => 'nullable|string',
            'slug' => 'required|string|unique:system_platform_pages,slug',
            'introduction' => 'nullable|string',
            'body' => 'nullable|string',
            'excerpt' => 'nullable|string',
            'featured_image' => 'nullable|string',
            'banner' => 'nullable|string',
            'template' => 'nullable|string',
            'faq' => 'nullable|array',
            'publish_status' => ['required', 'string', Rule::in(array_column(PublishStatusEnum::cases(), 'value'))],
            'published_at' => 'nullable|date',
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
        $breadcrumb[__('systemsaz')] = route('platform.pages.index');
        $breadcrumb[$this->attributes['title']] = $this->path();

        return $breadcrumb;
    }

    public function path(): string
    {
        return route('platform.pages.show', $this);
    }

    public function sitemapGroup(): string
    {
        return 'platform';
    }
}
