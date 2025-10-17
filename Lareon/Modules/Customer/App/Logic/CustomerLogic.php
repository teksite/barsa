<?php

namespace Lareon\Modules\Customer\App\Logic;

use Illuminate\Support\Arr;
use Lareon\CMS\App\Enums\ActionTypesEnum;
use Lareon\Modules\Customer\App\Models\Customer;
use Teksite\Extralaravel\Traits\TrashMethods;
use Teksite\Handler\Actions\ServiceWrapper;
use Teksite\Handler\Services\FetchDataService;

class CustomerLogic
{
    use TrashMethods;

    public function get(mixed $fetchData = [])
    {
        return app(ServiceWrapper::class)(function () use ($fetchData) {
            return app(FetchDataService::class)(Customer::class, ['title'], ...$fetchData);
        });
    }

    public function find(array $data = [])
    {
        return app(ServiceWrapper::class)(function () use ($data) {
            return Customer::query()->where($data)->first();
        });
    }

    public function register(array $inputs)
    {
        return app(ServiceWrapper::class)(function () use ($inputs) {
            $inputs['active'] = isset($inputs['active']);
            $customer = Customer::query()->create(Arr::except($inputs, ['tag', 'meta', 'seo']));
            if (isset($inputs['attributes'])) $this->saveAttributes($inputs['attributes'], $customer);

            $customer->saveSeo($inputs['seo'] ?? []);
            $customer->assignTags($inputs['tags'] ?? null);

            return $customer;
        });
    }

    public function change(array $inputs, Customer $customer)
    {

        return app(ServiceWrapper::class)(function () use ($inputs, $customer) {
            $inputs['active'] = isset($inputs['active']) && $inputs['active'] == 1;
            $customer->update(Arr::except($inputs, ['tag', 'meta', 'seo']));


            if (isset($inputs['attributes'])) $this->saveAttributes($inputs['attributes'], $customer, true);

            $customer->saveSeo($inputs['seo'] ?? []);
            $customer->assignTags($inputs['tags'] ?? null);

            return $customer;
        });
    }

    public function delete(Customer $customer)
    {
        return app(ServiceWrapper::class)(function () use ($customer) {
            $customer->deactiveSeo();
            $customer->delete();
        });
    }

    function saveAttributes($attributes, Customer $customer, bool $detach = false): void
    {
        if ($detach) $customer->attributesDetails()->detach();

        $batchData = collect($attributes)->flatMap(function ($values, $AttrId) {
            return array_map(fn($value) => ['attribute_id' => $AttrId, 'value_id' => $value], $values);
        });

        $customer->attributesDetails()->attach($batchData);
    }


    protected function getModelClass(): string
    {
        return Customer::class;
    }


}

