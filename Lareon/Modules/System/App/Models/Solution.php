<?php

namespace Lareon\Modules\System\App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Lareon\CMS\App\Cast\ImageCast;
use Lareon\CMS\App\Enums\PublishStatusEnum;
use Lareon\CMS\App\Models\Scopes\PublishStatusScope;
use Lareon\Modules\Blog\App\Models\Annotation;
use Lareon\Modules\Blog\App\Models\Category;
use Lareon\Modules\Catalog\App\Models\Catalog;
use Lareon\Modules\Comment\App\Traits\Commentable;
use Lareon\Modules\Customer\App\Models\Customer;
use Lareon\Modules\Seo\App\Traits\SeoAble;
use Lareon\Modules\Tag\App\Traits\Taggable;
use Teksite\Extralaravel\Casts\SlugCast;
use Illuminate\Validation\Rule;


class Solution extends Model
{
    use SoftDeletes, Taggable, SeoAble, Commentable;

    protected $table = 'system_solutions';

    protected $fillable = ['title', 'slug', 'excerpt', 'introduction', 'body', 'motto', 'video', 'featured_image', 'gallery', 'icon', 'catalog_id', 'category_id', 'annotation_id', 'advantages', 'benefits', 'properties', 'faq', 'template', 'publish_status', 'published_at',];

    protected function casts(): array
    {
        return [
            'slug' => SlugCast::class,
            'featured_image' => ImageCast::class,
            'gallery' => 'json',
            'faq' => 'json',
            'advantages' => 'json',
            'benefits' => 'json',
            'properties' => 'json',
            'icon' => ImageCast::class,
            'publish_status' => PublishStatusEnum::class,
            'published_at' => 'datetime',
        ];
    }

    public static function rules(): array
    {
        return [
            'title' => 'required|string',
            'slug' => 'required|string|unique:system_solutions,slug',
            'excerpt' => 'nullable|string',
            'introduction' => 'nullable|string',
            'body' => 'nullable|string',
            'motto' => 'nullable|string',
            'video' => 'nullable|string',
            'featured_image' => 'nullable|string',
            'icon' => 'nullable|string',
            'gallery' => 'nullable|array',
            'gallery.*' => 'nullable|string',
            'category_id' => 'nullable|sometimes|exists:blog_categories,id',
            'annotation_id' => 'nullable|sometimes|exists:blog_annotations,id',
            'catalog_id' => 'nullable|sometimes|exists:catalogs,id',
            'customers' => 'nullable|array',
            'customers.*' => 'sometimes|exists:customers,id',

            'advantages' => 'nullable|array',
            'benefits' => 'nullable|array',
            'properties' => 'nullable|array',
            'faq' => 'nullable|array',

            'template' => 'nullable|string',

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
        $breadcrumb[$this->attributes['title']] = $this->path();

        return $breadcrumb;
    }


    public function path()
    {
        return route('solutions.show', $this);
    }


    public function groups()
    {
        return $this->hasMany(SoftwareGroup::class);
    }

    public function software()
    {
        return $this->hasMany(Software::class);

    }


    public function catalog()
    {
        return $this->belongsTo(Catalog::class);
    }

    public function postCategory()
    {
        return $this->belongsTo(Category::class, 'category_id')->select('id', 'title', 'slug');
    }


    public function relatedPostByCategory(int $limit = 5)
    {
        return $this->postCategory
            ->posts()
            ->orderBy('published_at', 'desc')->orderBy('created_at', 'desc')
            ->limit($limit)
            ->select(['id' ,'featured_image' ,'slug','title','published_at','created_at'])
            ->get();
    }

    public function annotation()
    {
        return $this->belongsTo(Annotation::class)->select(['id', 'title']);
    }


    public function customers()
    {
        return $this->morphToMany(Customer::class, 'model', 'customer_models', 'model_id', 'customer_id')->select('id', 'title', 'slug');
    }

    public function sitemapGroup(): string
    {
        return 'software';
    }
}
