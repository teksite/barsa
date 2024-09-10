<?php

namespace Modules\Main\Http\Controllers\Services;

use Illuminate\Support\Arr;
use Modules\Main\Action\FetchServiceData;
use Modules\Main\Action\ServiceResult;
use Modules\Main\Action\ServiceWrapper;
use Modules\Main\Models\Role;


class RolesServices
{
    public function getAllRoles()
    {
        return app(ServiceWrapper::class)(function () {
            return app(FetchServiceData::class)(Role::class ,['title']);
        });
    }

    public function registerRole(array $inputs): ServiceResult
    {
        return app(ServiceWrapper::class)(function () use ($inputs) {
          $role = Role::query()->create(Arr::except($inputs , 'permissions'));
            $role->permissions()->attach($inputs['permissions']);
            return $role;
        });
    }

    public function changeRole(array $inputs, Role $role)
    {
        return app(ServiceWrapper::class)(function () use ($inputs, $role) {
            $role->update(Arr::except($inputs , 'permissions'));
            $role->permissions()->sync($inputs['permissions']);
            return $role;
        });
    }

    public function destroyRole(Role $role)
    {
        return app(ServiceWrapper::class)(function () use ($role) {
            $role->delete();
        });
    }
}
