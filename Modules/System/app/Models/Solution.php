<?php

namespace Modules\System\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\Blog\Models\Article;
use Modules\Blog\Models\Category;
use Modules\Catalog\Models\Catalog;
use Modules\Customer\Models\Customer;
use Modules\Main\Casts\ImageCast;
use Modules\Main\Casts\JsonCast;
use Modules\Main\Casts\SlugCast;
use Modules\Main\Enums\PublishStatusEnum;
use Modules\Main\Models\Scopes\PublishStatusScope;
use Modules\Main\Traits\EntitiesChanged\HasEntitiesChanged;
use Modules\Main\Traits\Meta\HasMeta;
use Modules\Main\Traits\Seo\HasSeo;
use Modules\Main\Traits\Tag\HasTag;

class Solution extends Model
{
    use SoftDeletes ,HasSeo ,HasTag , HasMeta , HasEntitiesChanged;

    protected $table='system_solutions';
    protected $fillable = ['title','slug','excerpt','introduction','body','motto','video','featured_image','gallery','icon','catalog_id','category_id','article_id','features','benefits','properties','faq','template','status',];

    protected $casts=[
        'slug'=>SlugCast::class,
        'featured_image'=>ImageCast::class,
        'gallery'=>JsonCast::class,
        'faq'=>JsonCast::class,
        'features' => JsonCast::class,
        'benefits' => JsonCast::class,
        'properties' => JsonCast::class,
        'icon'=>ImageCast::class,
        'status'=>PublishStatusEnum::class
    ];

    protected static function boot()
    {
        parent::boot();
        static::addGlobalScope(new PublishStatusScope);
    }

    public function breadcrumb()
    {
        return
            [
                $this->attributes['title'] => $this->path(),
            ];
    }

    public function path()
    {
        return route('solutions.show',$this);
    }

    public function softwareGroups(){
        return $this->hasMany(SolutionGroup::class);
    }

    public function groups(){
        return $this->hasMany(SolutionGroup::class);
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
        return $this->belongsTo(Category::class ,'category_id')->select('id','title','slug');
    }

    public function article()
    {
        return $this->belongsTo(Article::class)->select(['id','title']);
    }


    public function customers()
    {
        return $this->morphToMany(Customer::class, 'model', 'customer_models', 'model_id', 'customer_id')->select('id','title','slug');
    }
}
