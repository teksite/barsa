<?php


use Illuminate\Support\Arr;
use Lareon\CMS\App\Enums\ActionTypesEnum;
use Modules\Customer\Models\CustomerAttributeValue;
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

    public function find(array $data = [])
    {
        return app(ServiceWrapper::class)(function () use ($data) {
            return CustomerAttributeValue::query()->where($data)->first();
        });
    }

    public function register(array $inputs)
    {
        return app(ServiceWrapper::class)(function () use ($inputs) {
            return CustomerAttributeValue::query()->create($inputs);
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

