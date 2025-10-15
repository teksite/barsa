<?php

namespace Lareon\Modules\Craft\App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Support\Facades\Route;
use Lareon\Modules\Service\App\Models\Service;
use Teksite\Extralaravel\Casts\SlugCast;

class Group extends Model
{
    protected $table='portfolio_groups';

    protected $fillable = ['title','slug','featured_image','body','excerpt',];

    protected $casts = [
        'slug' => SlugCast::class,
    ];


    public static function rules(): array
    {
        return [
            'title' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:portfolio_groups,slug',
            'featured_image' => 'nullable|string|max:255',
            'excerpt' => 'nullable|string',
            'body' => 'nullable|string',
        ];
    }

    public function path(): ?string
    {
      return Route::has('portfolios.groups.show') ?  route('portfolios.groups.show', $this): null;
    }

    public function breadcrumb(): array
    {
        $breadcrumb = [];
        if (Route::has('portfolios.groups.index')) $breadcrumb[__('portfolios groups')] = route('portfolios.groups.index');
        if ($this->path()) $breadcrumb[$this->attributes['title']] = $this->path();

        return $breadcrumb;
    }


    public function services(): BelongsToMany
    {
        return $this->belongsToMany(Service::class , 'portfolio_group_service' ,'service_id','group_id');
    }


    public function portfolios()
    {
        return $this->hasMany(Portfolio::class,'group_id');
    }


}
