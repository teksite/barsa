<?php

namespace Modules\Customer\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\Main\Casts\ImageCast;
use Modules\Main\Casts\SlugCast;
use Modules\Main\Traits\EntitiesChanged\HasEntitiesChanged;
use Modules\Main\Traits\Seo\HasSeo;
use Modules\Main\Traits\Tag\HasTag;

class Customer extends Model
{
    use HasSeo ,HasTag , SoftDeletes ,HasEntitiesChanged;

    protected $fillable = ['title', 'slug', 'featured_image', 'video', 'body','excerpt', 'quote','active','icon',];

    protected $casts = [
        'slug' => SlugCast::class,
        'featured_image' => ImageCast::class,
        'icon' => ImageCast::class,
    ];
    public function path(): ?string
    {
        return $this->active ? route('customers.show', $this) : null;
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
}
