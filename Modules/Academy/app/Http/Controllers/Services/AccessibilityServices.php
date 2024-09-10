<?php

namespace Modules\Academy\Http\Controllers\Services;

use App\Models\User;
use Modules\Main\Action\FetchServiceData;
use Modules\Main\Action\ServiceResult;
use Modules\Main\Action\ServiceWrapper;
use Modules\Main\Models\Role;
use Modules\Main\Traits\Trash\HasTrash;


class AccessibilityServices
{

    public function changeUserAccess(array $inputs, User $user)
    {
        return app(ServiceWrapper::class)(function () use ($inputs, $user) {
            return isset($inputs['relative_courses']) ? $user->courses()->sync($inputs['relative_courses']) : $user->courses()->detach();
        });
    }

    public function changeRoleAccess(array $inputs, Role $role)
    {
        return app(ServiceWrapper::class)(function () use ($inputs, $role) {
             isset($inputs['relative_courses']) ? $role->courses()->sync($inputs['relative_courses']) : $role->courses()->detach();
             isset($inputs['relative_groups']) ? $role->courseGroups()->sync($inputs['relative_groups']) : $role->courseGroups()->detach();
        });
    }

    public function changeRoleGroupAccess(array $inputs, Role $role)
    {
        return app(ServiceWrapper::class)(function () use ($inputs, $role) {
        });
    }

}
