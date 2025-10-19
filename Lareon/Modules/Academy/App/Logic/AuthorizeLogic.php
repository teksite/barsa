<?php

namespace Lareon\Modules\Academy\App\Logic;

use Illuminate\Support\Arr;
use Lareon\CMS\App\Models\User;
use Lareon\Modules\Academy\App\Models\UserCourse;
use Teksite\Authorize\Models\Permission;
use Teksite\Authorize\Models\Role;
use Teksite\Handler\Actions\ServiceResult;
use Teksite\Handler\Actions\ServiceWrapper;
use Teksite\Handler\Services\FetchDataService;

class AuthorizeLogic
{
    private ?string $downloadPermission;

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
            isset($input['relative_courses']) ?
                $user->courses()->sync($input['relative_courses']) :
                $user->courses()->detach();
dd($this->downloadPermission);
            isset($input['canDownload']) ?
                $user->permissions()->detach($this->downloadPermission->id) :
                $user->permissions()->attach($this->downloadPermission->id);

        },withHandler: false);
    }

    public function chaneRoleAccess(Role $role, array $input = [])
    {
        return app(ServiceWrapper::class)(function () use ($role, $input) {
            isset($inputs['relative_courses']) ? $role->courses()->sync($inputs['relative_courses']) : $role->courses()->detach();
            isset($inputs['relative_groups']) ? $role->courseGroups()->sync($inputs['relative_groups']) : $role->courseGroups()->detach();
        });
    }

}

