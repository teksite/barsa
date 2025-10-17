<?php

namespace Lareon\Modules\Customer\App\Models;

use Illuminate\Database\Eloquent\Model;

class CustomerAttributeValue extends Model
{
    protected $table = 'customer_attribute_values';
    protected $fillable = ['attribute_id','value'];

    public static function rules()
    {
        return [
            'value'=>'required|string'
        ];
    }

    public function attribute()
    {
        return $this->belongsTo(CustomerAttributeTitle::class ,'attribute_id');
    }

    public function customers()
    {
        return $this->belongsToMany(Customer::class ,'customer_attributes' ,'value_id');
    }
}
