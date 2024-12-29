<?php

namespace Modules\System\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\Blog\Models\Article;
use Modules\Blog\Models\Category;
use Modules\Customer\Models\Customer;
use Modules\Main\Casts\ImageCast;
use Modules\Main\Casts\JsonCast;
use Modules\Main\Casts\SlugCast;
use Modules\Main\Enums\PublishStatusEnum;
use Modules\Main\Traits\EntitiesChanged\HasEntitiesChanged;
use Modules\Main\Traits\Meta\HasMeta;
use Modules\Main\Traits\Seo\HasSeo;
use Modules\Main\Traits\Tag\HasTag;

class Software extends Model
{
    use SoftDeletes ,HasSeo ,HasTag , HasMeta ,HasEntitiesChanged;

    protected $table='system_software';

    protected $fillable = ['solution_id', 'title', 'slug', 'motto', 'excerpt', 'introduction', 'body', 'features', 'benefits', 'properties', 'video', 'banner', 'featured_image', 'icon', 'category_id', 'article_id','group_id', 'faq','template','status'];

    protected $casts = [
        'slug' => SlugCast::class,
        'faq' => JsonCast::class,
        'features' => JsonCast::class,
        'benefits' => JsonCast::class,
        'properties' => JsonCast::class,
        'featured_image' => ImageCast::class,
        'banner' => ImageCast::class,
        'icon' => ImageCast::class,
        'status'=>PublishStatusEnum::class

    ];

    public function path()
    {
        return route('solutions.software.show', [$this->solution, $this]);
    }

    public function breadcrumb()
    {
        return
            [
                $this->solution->title=>$this->solution->path(),
                $this->attributes['title'] => $this->path(),
            ];
    }


    public function group()
    {
        return $this->belongsTo(SolutionGroup::class);
    }

    public function solution()
    {
        return $this->belongsTo(Solution::class);
    }

    public function postCategory()
    {
        return $this->belongsTo(Category::class, 'category_id');
    }

    public function article()
    {
        return $this->belongsTo(Article::class);
    }

    public function customers()
    {
        return $this->morphToMany(Customer::class, 'model', 'customer_models', 'model_id', 'customer_id');
    }
}
