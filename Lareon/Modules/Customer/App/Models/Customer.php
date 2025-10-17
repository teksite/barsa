<?php

namespace Lareon\Modules\Customer\App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Route;
use Lareon\CMS\App\Cast\ImageCast;
use Lareon\Modules\Comment\App\Traits\Commentable;
use Lareon\Modules\Seo\App\Traits\SeoAble;
use Lareon\Modules\Tag\App\Traits\Taggable;
use Teksite\Extralaravel\Casts\SlugCast;


class Customer extends Model
{
    use Taggable, SeoAble ,Commentable ,SoftDeletes;

    protected $fillable = ['title', 'slug', 'featured_image', 'video', 'body','excerpt', 'quote','active','icon'];

    protected $casts = [
        'slug' => SlugCast::class,
        'featured_image' => ImageCast::class,
        'icon' => ImageCast::class,
    ];

    public static function rules(): array
    {
        return [
            'title' => 'required|string|unique:customers,title',
            'slug' => 'required|string|unique:customers,slug',
            'excerpt' => 'nullable|string',
            'body' => 'nullable|string',
            'quote' => 'nullable|string',
            'featured_image' => 'nullable|string',
            'icon' => 'nullable|string',
            'video' => 'nullable|string',
            'active' => 'boolean',
            'attributes' => 'nullable|array',

        ];
    }
    public function path(): ?string
    {
        return $this->active == 1 && Route::has('customers.show') ? route('customers.show', $this) : null;
    }


    public function attributesDetails()
    {
        return $this->belongsToMany(CustomerAttributeTitle::class, 'customer_attributes', 'customer_id', 'attribute_id')
            ->withPivot('value_id')
            ->using(CustomerAttribute::class);
    }


    public function attributeValueIds(): array
    {
        return $this->attributesDetails->pluck('pivot.value_id')->toArray();
    }


    public function properties(bool $groupByTitle = true): array
    {
        if ($groupByTitle) {
            return $this->attributesDetails->mapToGroups(function ($attribute) {
                return [$attribute->title => $attribute->pivot->val()[0]];
            })->toArray();
        }

        return $this->attributesDetails->pluck('pivot.value')->all();
    }

    public function sitemapGroup(): string
    {
        return 'customers';
    }
}
