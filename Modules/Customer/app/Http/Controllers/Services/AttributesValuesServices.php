<?php

namespace Modules\Customer\Http\Controllers\Services;

use Modules\Customer\Models\CustomerAttributeTitle;
use Modules\Customer\Models\CustomerAttributeValue;
use Modules\Main\Action\FetchServiceData;
use Modules\Main\Action\ServiceResult;
use Modules\Main\Action\ServiceWrapper;
use Modules\Main\Traits\Trash\HasTrash;
use phpseclib3\File\ASN1\Maps\AttributeValue;


class AttributesValuesServices
{
   // use HasTrash;
    const model = AttributeValue::class;

    public function getAllValue(CustomerAttributeTitle $attribute)
    {
        return app(ServiceWrapper::class)(function () use ($attribute) {
            return app(FetchServiceData::class)($attribute->values() ,['value']);
        });
    }
    public function registerValue(array $input ,CustomerAttributeTitle $attribute)
    {
        return app(ServiceWrapper::class)(fn()=>$attribute->values()->create($input));
    }
    public function changeValue(array $input ,CustomerAttributeValue $value)
    {
        return app(ServiceWrapper::class)(fn()=>$value->update($input));
    }
    public function destrolyValue(CustomerAttributeValue $value)
    {
        return app(ServiceWrapper::class)(fn()=>$value->delete());
    }

}
