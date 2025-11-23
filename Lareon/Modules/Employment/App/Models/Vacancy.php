<?php

namespace Lareon\Modules\Employment\App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Route;
use Illuminate\Validation\Rule;
use Lareon\CMS\App\Cast\ImageCast;
use Lareon\Modules\Employment\App\Enums\VacancyStatusEnum;
use Lareon\Modules\Page\App\Models\Page;
use Lareon\Modules\Seo\App\Traits\SeoAble;
use Lareon\Modules\Tag\App\Traits\Taggable;

class Vacancy extends Model
{
    use SoftDeletes, Taggable ,SeoAble;

    protected $has_sitemap=false;

    protected $fillable = ['title', 'body', 'requirements', 'advantages', 'featured_image', 'status','order',];

    protected function casts(): array
    {
        return [
            'status' => VacancyStatusEnum::class,
            'advantages' => 'json',
            'requirements' => 'json',
            'featured_image' => ImageCast::class
        ];
    }

    public static function rules() :array
    {
        return [
            'title' => 'required|string|unique:vacancies,title',
            'body' => 'nullable|string',
            'requirements' => 'nullable|array',
            'requirements.*' => 'string|nullable',
            'advantages' =>  'nullable|array',
            'advantages.*' => 'string|nullable',
            'featured_image' => 'string|nullable|max:200',
            'order' => 'nullable|numeric',
            'status' => ['required',Rule::enum(VacancyStatusEnum::class)],
        ];
    }
    public function path()
    {
        return Route::has('vacancies.show') ? route('vacancies.show', $this) : (Route::has('occupations.index') ? route('occupations.index', $this) : null);
    }

    public function applications()
    {
        return $this->hasMany(VacancyApplication::class, 'vacancy_id');
    }

    public function sitemapGroup(): string
    {
        return 'vacancies';
    }
}
