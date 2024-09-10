<?php

namespace Modules\Academy\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Route;
use Modules\Academy\Enums\CourseTypeEnum;
use Modules\Main\Casts\ImageCast;
use Modules\Main\Casts\SlugCast;
use Modules\Main\Enums\PublishStatusEnum;
use Modules\Main\Models\Scopes\PublishedAtScope;
use Modules\Main\Models\Scopes\PublishStatusScope;
use Modules\Main\Traits\Seo\Seoable;
use Modules\Main\Traits\Tag\Taggable;

class Course extends Model
{
    use Seoable ,Taggable ,SoftDeletes;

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
        static::addGlobalScope(new PublishStatusScope);
    }

    public function path()
    {
         if(Route::has('courses.show')) return route('courses.show',$this);
         else return route('courses.episodes.show',[$this , $this->episodes->first()]);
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

//    public function ownedUsers()
//    {
//        return $this->belongsToMany(User::class);
//    }
}
