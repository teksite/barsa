<?php

namespace Modules\Customer\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\Pivot;

// use Modules\Customer\Database\Factories\CustomerAttributeFactory;

class CustomerAttribute extends Pivot
{
    public function val()
    {
        return $this->belongsTo(CustomerAttributeValue::class,'value_id')->pluck('value')->toArray();
    }
    public function attr()
    {
        return $this->belongsTo(CustomerAttributeTitle::class,'attribute_id' )->value('value');
    }
}
