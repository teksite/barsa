<?php

namespace Lareon\Modules\Academy\App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Route;
use Illuminate\Validation\Rule;
use Lareon\CMS\App\Cast\ImageCast;
use Lareon\CMS\App\Enums\PublishStatusEnum;
use Lareon\CMS\App\Models\Scopes\PublishStatusScope;
use Lareon\Modules\Academy\App\Enums\TypeEnum;
use Lareon\Modules\Seo\App\Traits\SeoAble;
use Lareon\Modules\Tag\App\Traits\Taggable;
use Teksite\Extralaravel\Casts\SlugCast;

class Course extends Model
{
    use SoftDeletes, Taggable /*, SeoAble*/;

    protected bool $has_sitemap = false;
    protected $table = 'academy_courses';

    protected $fillable = ['group_id','order','title','slug','body','excerpt','featured_image','video','duration','mentor','type','is_completed','publish_status', 'published_at'];

    protected function casts(): array
    {
        return [
            'slug' => SlugCast::class,
            'featured_image' => ImageCast::class,
            'type'=>TypeEnum::class,
            'is_completed'=>'boolean',
            'publish_status' => PublishStatusEnum::class,
            'published_at' => 'datetime',
        ];
    }

    public static function rules()
    {
        return [
            'group_id' =>'required|exists:academy_groups,id',
            'order' =>'required|numeric|min:0',
            'title' =>'required|string',
            'slug'=>'required|string|unique:academy_courses,slug',
            'body' =>'nullable',
            'excerpt' =>'nullable',
            'featured_image' =>'nullable',
            'video' =>'nullable',
            'mentor' =>'nullable',
            'is_completed' => 'sometimes|boolean',
            'type'=>['required', Rule::in(array_column(TypeEnum::cases(), 'value'))],
            'publish_status' => ['required', 'string', Rule::in(array_column(PublishStatusEnum::cases(), 'value'))],
        ];
    }

    protected static function boot(): void
    {
        parent::boot();
        static::addGlobalScope(new PublishStatusScope);
    }


    public function path(): ?string
    {
        return Route::has('courses.show') ? route('courses.show',$this) : $this->episodes()?->orderBy('order')->first()?->path();
    }

    public function firstEpisodePath(): ?string
    {
        return $this->episodes()->first()->path();
    }


    public function group()
    {
        return $this->belongsTo(CourseGroup::class ,'group_id');
    }

    public function ownedUser()
    {
        return $this->belongsToMany(Course::class ,'academy_course_user');
    }
    public function chapters()
    {
        return $this->hasMany(Chapter::class);
    }

    public function episodes()
    {
        return $this->hasMany(Episode::class);
    }

    public function sitemapGroup(): string
    {
        return 'courses';
    }

    public function breadcrumb(): array
    {
        $breadcrumb= [];
        if (Route::has('courses.index')) $breadcrumb[__('courses')] = route('courses.index');
        if (Route::has('courses.show')) $breadcrumb[$this->attributes['title']] = $this->path();

        return $breadcrumb;
    }
}
