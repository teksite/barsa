<?php

namespace Lareon\Modules\Service\App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Route;
use Illuminate\Validation\Rule;
use Lareon\CMS\App\Cast\ImageCast;

use Lareon\Modules\Comment\App\Traits\Commentable;
use Lareon\Modules\Craft\App\Models\Group;
use Lareon\Modules\Craft\App\Models\Portfolio;
use Lareon\Modules\Seo\App\Traits\SeoAble;
use Lareon\Modules\Tag\App\Traits\Taggable;
use Lareon\Modules\Team\App\Models\Team;
use Teksite\Extralaravel\Casts\SlugCast;

class Service extends Model
{
    use  Taggable, SeoAble, Commentable ,SoftDeletes;

    protected $fillable = ['title', 'slug', 'excerpt', 'introduction', 'body', 'featured_image','banner', 'features', 'callouts', 'team_id', 'template',];

    protected $casts = [
        'slug' => SlugCast::class,
        'featured_image' => ImageCast::class,
        'features' => 'json',
        'callouts' => 'json',
    ];

    public static function rules(): array
    {
        return [
            'title' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:services,slug',
            'excerpt' => 'nullable|string',
            'introduction' => 'nullable|string',
            'body' => 'nullable|string',
            'featured_image' => 'nullable|string|max:255',
            'banner' => 'nullable|string|max:255',
            'features' => 'nullable|array',
            'callouts' => 'nullable|array',
            'team_id' => 'nullable|exists:teams,id',
            'template' => 'nullable|string',
            'group_id' => 'sometimes|array',
            'group_id.*' => 'exists:portfolio_groups,id',
        ];
    }

    public function path(): string
    {
        return route('services.show', $this);
    }

    public function breadcrumb(): array
    {
        $breadcrumb = [];
        if (Route::has('services.index')) $breadcrumb[__('services')] = route('services.index');
        if (Route::has('services.show')) $breadcrumb[$this->attributes['title']] = $this->path();

        return $breadcrumb;
    }

    public function sitemapGroup(): string
    {
        return 'services';
    }


    public function team(): BelongsTo
    {
        return $this->belongsTo(Team::class);
    }

    public function portfolioGroups(): BelongsToMany
    {
        return $this->belongsToMany(Group::class, 'portfolio_group_service', 'service_id', 'group_id');
    }

    public function portfolios(string|array $select ='portfolios.*'): BelongsToMany
    {
        return $this->belongsToMany(
            Portfolio::class,
            'portfolio_group_service',
            'service_id',
            'group_id'
        )
            ->join('portfolio_groups', 'portfolio_groups.id', '=', 'portfolio_group_service.group_id')
            ->select($select);
    }

    public function randomPortfolios(int $limit = 10): \Illuminate\Database\Eloquent\Collection
    {
        return Portfolio::query()
            ->join('portfolio_group_service', 'portfolio_group_service.group_id', '=', 'portfolios.group_id')
            ->where('portfolio_group_service.service_id', $this->id)
            ->select([
                'portfolios.id',
                'portfolios.title',
                'portfolios.featured_image',
                'portfolios.first_image',
                'portfolios.second_image',
                'portfolios.user_id',
                'portfolios.type',
                'portfolios.group_id',
            ])
            ->inRandomOrder()
            ->limit($limit)
            ->get();
    }
}
