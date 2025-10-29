<?php

namespace Lareon\Modules\System\App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphToMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Validation\Rule;
use Lareon\CMS\App\Cast\ImageCast;
use Lareon\CMS\App\Enums\PublishStatusEnum;
use Lareon\CMS\App\Models\Scopes\PublishStatusScope;
use Lareon\Modules\Blog\App\Models\Annotation;
use Lareon\Modules\Blog\App\Models\Category;
use Lareon\Modules\Comment\App\Traits\Commentable;
use Lareon\Modules\Customer\App\Models\Customer;
use Lareon\Modules\Seo\App\Traits\SeoAble;
use Lareon\Modules\Tag\App\Traits\Taggable;
use Teksite\Extralaravel\Casts\SlugCast;

class Software extends Model
{
    use SoftDeletes, Taggable, SeoAble, Commentable;

    protected $table = 'system_software';

    protected $fillable = ['solution_id', 'title', 'slug', 'motto', 'excerpt', 'introduction', 'body', 'advantages', 'benefits', 'properties', 'video', 'banner', 'featured_image', 'icon', 'category_id', 'article_id' ,'catalog_id', 'group_id', 'faq', 'template', 'publish_status', 'published_at',];

    protected function casts(): array
    {
        return [
            'slug' => SlugCast::class,
            'faq' => 'json',
            'advantages' => 'json',
            'video' => 'json',
            'benefits' => 'json',
            'properties' => 'json',
            'featured_image' => ImageCast::class,
            'banner' => ImageCast::class,
            'icon' => ImageCast::class,
            'publish_status' => PublishStatusEnum::class,
            'published_at' => 'datetime',
        ];
    }

    public static function rules(): array
    {
        return [
            'title'=>'required|string',
            'slug'=>'required|string|unique:system_solutions,slug',
            'excerpt'=>'nullable|string',
            'introduction'=>'nullable|string',
            'body'=>'nullable|string',
            'motto'=>'nullable|string',
            'featured_image'=>'nullable|string',
            'icon'=>'nullable|string',
            'banner'=>'nullable|string',
            'category_id'=>'nullable|sometimes|exists:blog_categories,id',
            'annotation_id'=>'nullable|sometimes|exists:blog_annotations,id',
            'catalog_id'=>'nullable|sometimes|exists:catalogs,id',
            'group_id'=>'nullable|exists:system_software_groups,id',
            'customers'=>'nullable|array',
            'customers.*'=>'sometimes|exists:customers,id',

            'advantages'=>'nullable|array',
            'benefits'=>'nullable|array',
            'properties'=>'nullable|array',
            'faq' => 'nullable|array',
            'video'=>'nullable|array',


            'template'=>'nullable|string',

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
        $breadcrumb[$this->solution->title] = $this->solution->path();
        $breadcrumb[$this->attributes['title']] = $this->path();

        return $breadcrumb;
    }

    public function path(): string
    {
        return route('solutions.software.show', [$this->solution, $this]);
    }

    public function group(): BelongsTo
    {
        return $this->belongsTo(SoftwareGroup::class);
    }

    public function solution(): BelongsTo
    {
        return $this->belongsTo(Solution::class);
    }

    public function postCategory(): BelongsTo
    {
        return $this->belongsTo(Category::class, 'category_id');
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

    public function annotation(): BelongsTo
    {
        return $this->belongsTo(Annotation::class);
    }

    public function customers(): MorphToMany
    {
        return $this->morphToMany(Customer::class, 'model', 'customer_models', 'model_id', 'customer_id');
    }


    public function sitemapGroup(): string
    {
        return 'software';
    }
}
