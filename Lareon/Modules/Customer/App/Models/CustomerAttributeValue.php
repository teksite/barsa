<?php

namespace Modules\Customer\Models;

use Illuminate\Database\Eloquent\Model;

class CustomerAttributeValue extends Model
{
    protected $fillable = ['attribute_id','value'];

    public function attribute()
    {
        return $this->belongsTo(CustomerAttributeTitle::class ,'attribute_id');
    }

    public function customers()
    {
        return $this->belongsToMany(Customer::class ,'customer_attributes' ,'value_id');
    }
}
