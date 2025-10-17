<?php
namespace Lareon\Modules\Customer\App\Logic;


use Illuminate\Support\Arr;
use Lareon\CMS\App\Enums\ActionTypesEnum;
use Lareon\Modules\Customer\App\Models\CustomerAttributeTitle;
use Lareon\Modules\Customer\App\Models\CustomerAttributeValue;
use Teksite\Extralaravel\Traits\TrashMethods;
use Teksite\Handler\Actions\ServiceWrapper;
use Teksite\Handler\Services\FetchDataService;

class AttributeValueLogic
{
    public function get(mixed $fetchData = [])
    {
        return app(ServiceWrapper::class)(function () use ($fetchData) {
            return app(FetchDataService::class)(CustomerAttributeValue::class, ['value'], ...$fetchData);
        });
    }

    public function getByAttribute(CustomerAttributeTitle $attribute , mixed $fetchData = [])
    {
        return app(ServiceWrapper::class)(function () use ($attribute , $fetchData) {
            return app(FetchDataService::class)($attribute->values(), ['value'], ...$fetchData);
        });
    }

    public function find(array $data = [])
    {
        return app(ServiceWrapper::class)(function () use ($data) {
            return CustomerAttributeValue::query()->where($data)->first();
        });
    }

    public function register(CustomerAttributeTitle $attribute , array $inputs)
    {
        return app(ServiceWrapper::class)(function () use ($attribute, $inputs) {
            return $attribute->values()->create($inputs);
        });
    }

    public function change(array $inputs, CustomerAttributeValue $attributeValue)
    {
        return app(ServiceWrapper::class)(function () use ($inputs, $attributeValue) {
            $attributeValue->update($inputs);
            return $attributeValue;
        });
    }

    public function delete(CustomerAttributeValue $attributeValue)
    {
        return app(ServiceWrapper::class)(function () use ($attributeValue) {
            $attributeValue->delete();
        });
    }


    protected function getModelClass(): string
    {
        return CustomerAttributeValue::class;
    }


}

