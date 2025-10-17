<?php

namespace Lareon\Modules\Customer\App\Logic;

use Illuminate\Support\Arr;
use Lareon\CMS\App\Enums\ActionTypesEnum;
use Lareon\Modules\Customer\App\Models\CustomerAttributeTitle;
use Teksite\Extralaravel\Traits\TrashMethods;
use Teksite\Handler\Actions\ServiceWrapper;
use Teksite\Handler\Services\FetchDataService;

class AttributeTitleLogic
{
    public function get(mixed $fetchData = [])
    {
        return app(ServiceWrapper::class)(function () use ($fetchData) {
            return app(FetchDataService::class)(CustomerAttributeTitle::class, ['title'], ...$fetchData);
        });
    }

    public function find(array $data = [])
    {
        return app(ServiceWrapper::class)(function () use ($data) {
            return CustomerAttributeTitle::query()->where($data)->first();
        });
    }

    public function register(array $inputs)
    {
        return app(ServiceWrapper::class)(function () use ($inputs) {
            return CustomerAttributeTitle::query()->create($inputs);
        });
    }

    public function change(array $inputs, CustomerAttributeTitle $attributeTitle)
    {

        return app(ServiceWrapper::class)(function () use ($inputs, $attributeTitle) {
            $attributeTitle->update($inputs);
            return $attributeTitle;
        });
    }

    public function delete(CustomerAttributeTitle $attributeTitle)
    {
        return app(ServiceWrapper::class)(function () use ($attributeTitle) {
            $attributeTitle->delete();
        });
    }


    protected function getModelClass(): string
    {
        return CustomerAttributeTitle::class;
    }


}

