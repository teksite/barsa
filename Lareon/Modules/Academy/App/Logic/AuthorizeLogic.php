<?php

namespace Lareon\Modules\Academy\App\Logic;

use Illuminate\Support\Arr;
use Lareon\CMS\App\Models\User;
use Teksite\Authorize\Models\Permission;
use Teksite\Authorize\Models\Role;
use Teksite\Handler\Actions\ServiceResult;
use Teksite\Handler\Actions\ServiceWrapper;
use Teksite\Handler\Services\FetchDataService;

class AuthorizeLogic
{
    private null|Permission $downloadPermission;

    public function __construct()
    {
        $this->downloadPermission = Permission::query()->where('title', 'client-episode-download')->select(['id' ,'title'])->first();

    }

    public function getUsers(mixed $fetchData = []): ServiceResult
    {
        return app(ServiceWrapper::class)(function () use ($fetchData) {
            return app(FetchDataService::class)(User::class, ['name', 'phone', 'email'], ...$fetchData);

        });
    }

    public function getRoles(mixed $fetchData = []): ServiceResult
    {
        return app(ServiceWrapper::class)(function () use ($fetchData) {
            return app(FetchDataService::class)(Role::class, ['title'], ...$fetchData);
        });
    }

    public function chaneUserAccess(User $user, array $input = [])
    {
        return app(ServiceWrapper::class)(function () use ($user, $input) {
            isset($input['related_courses']) ?
                $user->courses()->sync($input['related_courses']) :
                $user->courses()->detach();
            (isset($input['canDownload']) && $input['canDownload'] ) ?
                $user->permissions()->attach($this->downloadPermission->id):
                $user->permissions()->detach($this->downloadPermission->id);

        });
    }

    public function chaneRoleAccess(Role $role, array $inputs = [])
    {
        return app(ServiceWrapper::class)(function () use ($role, $inputs) {
            isset($inputs['related_courses']) ? $role->courses()->sync($inputs['related_courses']) : $role->courses()->detach();
            isset($inputs['related_groups']) ? $role->courseGroups()->sync($inputs['related_groups']) : $role->courseGroups()->detach();
        });
    }

}

