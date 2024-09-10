<?php

namespace Modules\System\Http\Controllers\Services;

use Modules\Main\Action\FetchServiceData;
use Modules\Main\Action\ServiceResult;
use Modules\Main\Action\ServiceWrapper;
use Modules\Main\Traits\Trash\HasTrash;
use Modules\System\Models\SoftwareGroup;
use Modules\System\Models\Solution;


class SoftwareGroupsServices
{
    use HasTrash;
    const model = Solution::class;

    public function getAllGroups(Solution $solution)
    {
        return app(ServiceWrapper::class)(function () use ($solution) {
            return app(FetchServiceData::class)($solution->softwareGroups() ,['title']);
        });
    }

    public function registerGroup(array $inputs ,Solution $solution): ServiceResult
    {
        return app(ServiceWrapper::class)(fn()=> $solution->softwareGroups()->create($inputs));
    }

    public function changeGroup(array $inputs, SoftwareGroup $group)
    {
        return app(ServiceWrapper::class)(function () use ($inputs, $group) {
            $group->update($inputs);
            return $group;
        });
    }

    public function destroyGroup(SoftwareGroup $group)
    {
        return app(ServiceWrapper::class)(fn()=> $group->delete());
    }
}
