<?php

namespace Lareon\Modules\Customer\App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\Pivot;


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
