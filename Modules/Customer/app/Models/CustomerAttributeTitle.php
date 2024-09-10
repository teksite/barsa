<?php

namespace Modules\Customer\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\Customer\Database\Factories\CustomerAttributeTitleFactory;

class CustomerAttributeTitle extends Model
{

    protected $fillable = ['title'];

    public function customers()
    {
        return $this->belongsToMany(Customer::class ,'customer_attributes')->withPivot('value_id');
    }

    public function values()
    {
        return $this->hasMany(CustomerAttributeValue::class ,'attribute_id' );
    }

}
