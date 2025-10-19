<?php

namespace Lareon\Modules\Academy\App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Route;
use Lareon\CMS\App\Cast\ImageCast;
use Lareon\CMS\App\Enums\PublishStatusEnum;
use Lareon\CMS\App\Models\Scopes\PublishStatusScope;
use Lareon\Modules\Academy\App\Enums\TypeEnum;
use Lareon\Modules\Seo\App\Traits\SeoAble;
use Lareon\Modules\Tag\App\Traits\Taggable;
use Teksite\Extralaravel\Casts\SlugCast;

class Episode extends Model
{
    use SoftDeletes, Taggable, SeoAble;

    protected $table = 'academy_episodes';

    protected $fillable = ['course_id', 'order', 'chapter_id', 'title', 'slug', 'body', 'excerpt', 'featured_image', 'm3u8', 'mp4', 'file', 'duration', 'type', 'publish_status', 'published_at','clips'];

    protected static function boot(): void
    {
        parent::boot();
        static::addGlobalScope(new PublishStatusScope);
    }
    protected function casts(): array
    {
        return [
            'slug' => SlugCast::class,
            'featured_image' => ImageCast::class,
            'type' => TypeEnum::class,
            'publish_status' => PublishStatusEnum::class,
            'published_at' => 'datetime',
            'clips' => 'json',
        ];
    }

    public function path(): ?string
    {
        if ($this?->course) return route('courses.episodes.show', [$this->course, $this->slug]);
        return null;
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
        return $this->morphedByMany(Episode::class, 'model', 'academy_episode_relatives', 'episode_id');
    }

    public function relatedCourses()
    {
        return $this->morphToMany(Course::class, 'model', 'academy_course_relatives');
    }

    public function sitemapGroup(): string
    {
        return 'courses';
    }

    public function breadcrumb(): array
    {
        $breadcrumb= [];
        if (Route::has('courses.index')) $breadcrumb[__('courses')] = route('courses.index');
        if ($this->course->path()) $breadcrumb[$this->course->title] = $this->course->path();
        if (Route::has('courses.episodes.show')) $breadcrumb[$this->attributes['title']] = $this->path();

        return $breadcrumb;
    }
}
