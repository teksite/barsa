<?php

namespace Modules\Academy\Http\Controllers\Services;

use Modules\Academy\Models\CourseGroup;
use Modules\Main\Action\FetchServiceData;
use Modules\Main\Action\ServiceResult;
use Modules\Main\Action\ServiceWrapper;
use Modules\Main\Traits\Trash\HasTrash;


class GroupsServices
{
    use HasTrash;
    const model = CourseGroup::class;

    public function getAllGroups()
    {
        return app(ServiceWrapper::class)(function () {
            return app(FetchServiceData::class)(CourseGroup::class ,['title']);
        });
    }

    public function registerGroup(array $inputs): ServiceResult
    {
        return app(ServiceWrapper::class)(fn()=> CourseGroup::query()->create($inputs));
    }

    public function changeGroup(array $inputs, CourseGroup $group)
    {
        return app(ServiceWrapper::class)(function () use ($inputs, $group) {
            $group->update($inputs);
            return $group;
        });
    }

    public function destroyGroup(CourseGroup $group)
    {
        return app(ServiceWrapper::class)(fn()=> $group->delete());
    }

}
