<?php

namespace Modules\Academy\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Route;
use Modules\Academy\Enums\CourseTypeEnum;
use Modules\Main\Casts\ImageCast;
use Modules\Main\Casts\SlugCast;
use Modules\Main\Enums\PublishStatusEnum;
use Modules\Main\Models\Scopes\PublishStatusScope;
use Modules\Main\Traits\EntitiesChanged\HasEntitiesChanged;
use Modules\Main\Traits\Seo\HasSeo;
use Modules\Main\Traits\Tag\HasTag;


class Course extends Model
{
    use HasSeo ,HasTag ,SoftDeletes , HasEntitiesChanged;

    protected $fillable = ['group_id','order','title','slug','body','excerpt','featured_image','duration','mentor','type','is_completed','status'];

    protected $casts=[
        'slug'=>SlugCast::class,
        'featured_image'=>ImageCast::class,
        'status' => PublishStatusEnum::class,
        'duration'=>'timestamp',
        'is_complete'=>'boolean',
        'type'=>CourseTypeEnum::class,
    ];
    protected static function boot()
    {
        parent::boot();
        static::addGlobalScope(new PublishStatusScope());
    }

    public function path()
    {
        if(Route::has('courses.show')) return route('courses.show',$this);
        return null;

    }
    public function breadcrumb()
    {
        return
            [
                __('courses') => route('courses.index'),
                $this->attributes['title'] => $this->path(),
            ];
    }

    public function group()
    {
        return $this->belongsTo(CourseGroup::class ,'group_id');
    }
    public function chapters()
    {
        return $this->hasMany(Chapter::class);
    }

    public function episodes()
    {
        return $this->hasMany(Episode::class);
    }
}
