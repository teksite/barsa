<?php

namespace Modules\Academy\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\Academy\Database\Factories\EpisodeFactory;
use Modules\Academy\Enums\CourseTypeEnum;
use Modules\Main\Casts\ImageCast;
use Modules\Main\Casts\SlugCast;
use Modules\Main\Enums\PublishStatusEnum;
use Modules\Main\Models\Scopes\PublishedAtScope;
use Modules\Main\Models\Scopes\PublishStatusScope;
use Modules\Main\Traits\Seo\Seoable;
use Modules\Main\Traits\Tag\Taggable;

class Episode extends Model
{
    use Seoable, Taggable, SoftDeletes;

    protected $fillable = ['course_id', 'order', 'chapter_id', 'title', 'slug', 'body', 'excerpt', 'featured_image', 'video', 'downloadable', 'file', 'duration', 'type', 'status', 'publish_at',];

    protected $casts = [
        'slug' => SlugCast::class,
        'featured_image' => ImageCast::class,
        'status' => PublishStatusEnum::class,
        'duration' => 'timestamp',
        'publish_at' => 'timestamp',
        'type' => CourseTypeEnum::class,
    ];
    protected static function boot()
    {
        parent::boot();
        static::addGlobalScope(new PublishedAtScope);
        static::addGlobalScope(new PublishStatusScope);

    }

    public function path()
    {
        if ($this?->course) return route('courses.episodes.show', [$this->course, $this->slug]);
        return null;
    }

    public function breadcrumb()
    {
        return
            [
                __('course') => route('courses.index'),
                $this->course->title . '(' . $this->course->group->title. ')' => $this->course->path(),
                $this->attributes['title'] => $this->path(),
            ];
    }


    public function chapter()
    {
        return $this->belongsTo(Chapter::class);
    }

    public function course()
    {
        return $this->belongsTo(Course::class);
    }

    public function relatedEpisodes()
    {
        return $this->morphedByMany(Episode::class,'model','episode_relatives','episode_id');
    }
    public function relatedCourses()
    {
        return $this->morphedByMany(Course::class,'model','episode_relatives','episode_id');
    }


      public function views()
    {
        return $this->belongsToMany(User::class, 'episode_viewed_by_user')->using(EpisodeView::class)->withPivot(['time', 'status']);
    }

    public function userView(User|int|null $user = null)
    {
        if (auth()->check()) {
            $userId = $user instanceof User ? $user->id : (is_integer($user) ? $user : auth()->user()->id);
            $view = $this->hasMany(EpisodeView::class)->where('user_id', $userId)->first();
            if ($view) {
                return $view;
            }
            return null;
        }
    }

}
