<?php

namespace Lareon\Modules\Customer\App\Models;

use Illuminate\Database\Eloquent\Model;

class CustomerAttributeTitle extends Model
{
    protected $table = 'customer_attribute_titles';
    protected $fillable = ['title'];

    public static function rules(): array
    {
        return [
            'title' => 'required|string|unique:customer_attribute_titles,title'
        ];
    }

    public function customers()
    {
        return $this->belongsToMany(Customer::class, 'customer_attributes')->withPivot('value_id');
    }

    public function values()
    {
        return $this->hasMany(CustomerAttributeValue::class, 'attribute_id');
    }
}
