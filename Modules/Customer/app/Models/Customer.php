<?php

namespace Modules\Customer\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\Main\Casts\ImageCast;
use Modules\Main\Casts\SlugCast;
use Modules\Main\Traits\Seo\Seoable;
use Modules\Main\Traits\Tag\Taggable;

class Customer extends Model
{
    use Seoable ,Taggable , SoftDeletes;

    protected $fillable = ['title', 'slug', 'featured_image', 'video', 'body', 'quote','active','icon',];

    protected $casts = [
        'slug' => SlugCast::class,
        'featured_image' => ImageCast::class,
    ];

    public function path()
    {
        if($this->active) return route('customers.show', $this);
        return null;
    }

    public function attributesDetails()
    {
        return $this->belongsToMany(CustomerAttributeTitle::class, 'customer_attributes' , 'customer_id', 'attribute_id')->withPivot('value_id')->using(CustomerAttribute::class);
    }

    public function AttributeValueId()
    {
        $ids = [];
        foreach ($this->attributesDetails as $attribute) {
            $ids[] = $attribute->pivot->value_id;
        }
        return $ids;
    }


    public function properties()
    {
        $values = [];

       foreach ($this->attributesDetails as $attr) {
           $values[$attr->title][] = $attr->pivot->val()[0];
       }
        return $values;
    }
    public function propertiesValues()
    {
        $values = [];

        foreach ($this->attributesDetails as $attr) {
            $values[] = $attr->pivot->val()[0];
        }
        return $values;
    }
}
