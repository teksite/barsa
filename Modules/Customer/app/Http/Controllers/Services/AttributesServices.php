<?php

namespace Modules\Customer\Http\Controllers\Services;

use Modules\Customer\Models\CustomerAttributeTitle;
use Modules\Main\Action\FetchServiceData;
use Modules\Main\Action\ServiceResult;
use Modules\Main\Action\ServiceWrapper;
use Modules\Main\Traits\Trash\HasTrash;


class AttributesServices
{
    // use HasTrash;
     const model = CustomerAttributeTitle::class;

    public function getAllAttributes()
    {
        return app(ServiceWrapper::class)(function () {
            return app(FetchServiceData::class)(CustomerAttributeTitle::class ,['title']);
        });
    }

    public function registerAttribute(array $inputs): ServiceResult
    {
        return app(ServiceWrapper::class)(fn() => CustomerAttributeTitle::query()->create($inputs));
    }

    public function changeAttribute(array $inputs , CustomerAttributeTitle $attribute): ServiceResult
    {
        return app(ServiceWrapper::class)(fn() => $attribute->update($inputs));
    }


    public function destroyAttribute(CustomerAttributeTitle $attributes)
    {
        return app(ServiceWrapper::class)(fn()=>$attributes->delete());
    }

}
