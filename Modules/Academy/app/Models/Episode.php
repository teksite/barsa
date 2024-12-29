<?php

namespace Modules\Academy\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\Academy\Enums\CourseTypeEnum;
use Modules\Main\Casts\ImageCast;
use Modules\Main\Casts\SlugCast;
use Modules\Main\Enums\PublishStatusEnum;
use Modules\Main\Models\Scopes\PublishStatusScope;
use Modules\Main\Traits\EntitiesChanged\HasEntitiesChanged;
use Modules\Main\Traits\Seo\HasSeo;
use Modules\Main\Traits\Tag\HasTag;

class Episode extends Model
{
    use HasTag, HasSeo, SoftDeletes, HasEntitiesChanged;

    protected $table = 'course_episodes';

    protected $fillable = ['course_id', 'order', 'chapter_id', 'title', 'slug', 'body', 'excerpt', 'featured_image', 'm3u8', 'mp4', 'file', 'duration', 'type', 'status', 'published_at',];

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
                $this->course->title . '(' . $this->course->group->title . ')' => $this->course->path() ?? $this->path(),
                $this->attributes['title'] => $this->path(),
            ];
    }


    public function chapter()
    {
        return $this->belongsTo(Chapter::class, 'course_chapter');
    }

    public function course()
    {
        return $this->belongsTo(Course::class);
    }

    public function relatedEpisodes()
    {
        return $this->morphedByMany(Episode::class, 'model', 'course_episode_relatives', 'episode_id');
    }

    public function relatedCourses()
    {
        return $this->morphToMany(Course::class, 'model', 'course_relatives');
    }


    public function views()
    {
        return $this->belongsToMany(User::class, 'course_episode_views')->using(EpisodeView::class)->withPivot(['time', 'stance']);
    }

    public function userView(User|int|null $user = null)
    {
        if (auth()->check()) {
            $userId = $user instanceof User ? $user->id : (is_integer($user) ? $user : auth()->user()->id);
            $view = $this->views()->where('user_id', $userId)->first();
            if ($view) {
                return $view;
            }
            return null;
        }
    }
}
