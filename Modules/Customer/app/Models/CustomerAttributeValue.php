<?php

namespace Modules\Customer\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\Customer\Database\Factories\CustomerAttributeValueFactory;

class CustomerAttributeValue extends Model
{
    protected $fillable = ['attribute_id','value'];

    public function attribute()
    {
        return $this->belongsTo(CustomerAttributeTitle::class ,'attribute_id');
    }
}
