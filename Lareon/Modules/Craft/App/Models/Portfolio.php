<?php

namespace Lareon\Modules\Craft\App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Route;
use Lareon\CMS\App\Models\User;
use Lareon\Modules\Comment\App\Traits\Commentable;
use Lareon\Modules\Seo\App\Traits\SeoAble;
use Lareon\Modules\Tag\App\Traits\Taggable;

class Portfolio extends Model
{
    use Taggable, SeoAble, Commentable;

    public $timestamps = false;
    protected $fillable = ['group_id', 'user_id', 'title', 'slug', 'body', 'featured_image', 'video', 'first_image', 'second_image', 'gallery', 'url', 'type'];

    protected $casts = [
        'gallery' => 'json'
    ];

    protected $appends = [
        'group_title',
        'user_name'
    ];


    public static function rules(): array
    {
        return [
            'group_id' => 'required|exists:portfolio_groups,id',
            'user_id' => 'required|exists:users,id',
            'slug' => 'required|string|max:255|unique:portfolios,slug',
            'title' => 'required|string|max:255',
            'body' => 'nullable|string',
            'featured_image' => 'nullable|string|max:255',
            'video' => 'nullable|string|max:255',
            'first_image' => 'nullable|string',
            'second_image' => 'nullable|string',
            'gallery' => 'sometimes|nullable|array',
            'url' => 'nullable|string',
            'type' => 'string|required|in:graphic,video,web,application',
        ];
    }

    public function path(): ?string
    {
        return Route::has('portfolios.show') ? route('portfolios.show', $this) : null;
    }

    public function breadcrumb(): array
    {
        $breadcrumb = [];
        if (Route::has('portfolios.index')) $breadcrumb[__('portfolios')] = route('portfolios.index');
        if ($this->path()) $breadcrumb[$this->attributes['title']] = $this->path();

        return $breadcrumb;
    }


    public function group(): BelongsTo
    {
        return $this->belongsTo(Group::class, 'group_id');
    }


    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class ,'user_id');

    }

    public function sitemapGroup(): string
    {
        return 'portfolios';

    }

    protected function groupTitle(): Attribute
    {
        return Attribute::make(
            get: fn($value) => $this->group?->title ?? ''
        );
    }
    protected function userName(): Attribute
    {
        return Attribute::make(
            get: fn($value) => $this->user?->name ?? ''
        );
    }
}
