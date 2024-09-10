<?php

namespace Modules\Main\Http\Controllers\Services;

use Closure;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;
use Modules\Main\Action\FetchServiceData;
use Modules\Main\Action\ServiceResult;
use Modules\Main\Action\ServiceWrapper;
use Modules\Main\Models\Permission;


class PermissionsServices
{
    public function getAllPermissions()
    {
        return app(ServiceWrapper::class)(function () {
            return app(FetchServiceData::class)(Permission::class ,['title']);
        });
    }

    public function registerPermission(array $inputs): ServiceResult
    {
        return app(ServiceWrapper::class)(fn() => Permission::query()->create($inputs));
    }

    public function changePermission(array $inputs, Permission $permission)
    {
        return app(ServiceWrapper::class)(function () use ($inputs, $permission) {
            $permission->update($inputs);
            return $permission;
        });
    }

    public function destroyPermission(Permission $permission)
    {
        return app(ServiceWrapper::class)(function () use ($permission) {
            $permission->delete();
        });
    }


}
