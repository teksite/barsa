<?php

namespace Lareon\Modules\System\App\Logic;

use Illuminate\Support\Arr;
use Lareon\Modules\System\App\Models\SoftwareGroup;
use Lareon\Modules\System\App\Models\Solution;
use Teksite\Extralaravel\Traits\TrashMethods;
use Teksite\Handler\Actions\ServiceWrapper;
use Teksite\Handler\Services\FetchDataService;

class GroupLogic
{
    use TrashMethods;

    public function get(mixed $fetchData = [])
    {
        return app(ServiceWrapper::class)(function () use ($fetchData) {
            return app(FetchDataService::class)(SoftwareGroup::class, ['title'], ...$fetchData);
        });
    }

    public function getBySolution(Solution $solution ,mixed $fetchData = [])
    {
        return app(ServiceWrapper::class)(function () use ($fetchData ,$solution) {
            return app(FetchDataService::class)($solution->groups(), ['title'], ...$fetchData);
        });
    }



    public function register(array $inputs)
    {
        return app(ServiceWrapper::class)(function () use ($inputs) {
            $group = SoftwareGroup::query()->create($inputs);
            return $group;
        });
    }

    public function registerBySolution(array $inputs ,Solution $solution)
    {
        return app(ServiceWrapper::class)(function () use ($inputs ,$solution) {
            $group = $solution->groups()->create($inputs);
            return $group;
        });
    }


    public function change(array $inputs, SoftwareGroup $group)
    {
        return app(ServiceWrapper::class)(function () use ($inputs, $group) {
            $group->update($inputs);
            return $group;
        });
    }

    public function delete(SoftwareGroup $group)
    {
        return app(ServiceWrapper::class)(function () use ($group) {
            $group->delete();
        });
    }

    protected function getModelClass(): string
    {
        return SoftwareGroup::class;
    }

}

