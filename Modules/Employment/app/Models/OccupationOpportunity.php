<?php

namespace Modules\Employment\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\URL;
use Modules\Main\Casts\ImageCast;
use Modules\Main\Casts\JsonCast;
use Modules\Main\Enums\PublishStatusEnum;
use Modules\Page\Models\Page;

class OccupationOpportunity extends Model
{
    use SoftDeletes;
    protected $fillable = ['title', 'body', 'requirements', 'advantages', 'featured_image', 'status',];

    protected $casts = [
        'status' => PublishStatusEnum::class,
        'advantages' => JsonCast::class,
        'requirements' => JsonCast::class,
        'featured_image'=>ImageCast::class
    ];

    public function path()
    {
        return Route::has('occupations.show') ? route('occupations.show' ,$this) : (Route::has('occupations.index') ? route('occupations.index' ,$this) : Page::query()->firstWhere('label' ,'occupations-index')?->path());
    }

    public function demands()
    {
        return $this->hasMany(OccupationDemand::class, 'opportunity_id');
    }
}
