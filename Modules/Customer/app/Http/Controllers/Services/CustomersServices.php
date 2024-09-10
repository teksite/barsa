<?php

namespace Modules\Customer\Http\Controllers\Services;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Modules\Customer\Models\Customer;
use Modules\Main\Action\FetchServiceData;
use Modules\Main\Action\ServiceResult;
use Modules\Main\Action\ServiceWrapper;
use Modules\Main\Traits\Trash\HasTrash;


class CustomersServices
{
    use HasTrash;

    const model = Customer::class;

    public function getAllCustomers()
    {
        return app(ServiceWrapper::class)(function () {
            return app(FetchServiceData::class)(Customer::class, ['title']);
        });
    }


    public function registerCustomer(array $inputs): ServiceResult
    {
        return app(ServiceWrapper::class)(function () use ($inputs) {
            cache()->forget('allCustomers');

            $inputs['active'] =isset($inputs['active']);
            $customer = Customer::query()->create($inputs);

            if (isset($inputs['attributes']))  $this->saveAttributes($inputs['attributes'], $customer);

            $customer->saveTags($inputs['tags'] ?? null);
            $customer->saveSeo($inputs);

            return $customer;

        });
    }

    public function changeCustomer(array $inputs, Customer $customer)
    {
        return app(ServiceWrapper::class)(function () use ($inputs, $customer) {
            cache()->forget('allCustomers');

            $inputs['active'] =isset($inputs['active']);
            $customer->update($inputs);

            $customer->attributesDetails()->detach();
            if (isset($inputs['attributes']))  $this->saveAttributes($inputs['attributes'], $customer);

            $customer->saveTags($inputs['tags'] ?? null);
            $customer->saveSeo($inputs);
            return $customer;
        });
    }

    public function destroyCustomer(Customer $permission)
    {
        return app(ServiceWrapper::class)(fn()=>$permission->delete());
    }


    function saveAttributes($attributes, Model|Builder $customer): void
    {
        $attributesCollection = collect($attributes ?? []);

        $attributesCollection->map(function ($values, $AttrId) use ($customer) {
            foreach ($values as $value) {
                $customer->attributesDetails()->attach($AttrId, ['value_id' => $value]);
            }
        });
    }


}
