<?php

namespace Lareon\Modules\System\App\Logic;

use Illuminate\Support\Arr;
use Lareon\Modules\System\App\Models\Software;
use Lareon\Modules\System\App\Models\SoftwareGroup;
use Lareon\Modules\System\App\Models\Solution;
use Teksite\Extralaravel\Traits\TrashMethods;
use Teksite\Handler\Actions\ServiceWrapper;
use Teksite\Handler\Services\FetchDataService;

class SoftwareLogic
{
    use TrashMethods;

    public function get(mixed $fetchData = [])
    {
        return app(ServiceWrapper::class)(function () use ($fetchData) {
            return app(FetchDataService::class)(Solution::class, ['title'], ...$fetchData);
        });
    }
    public function getByGroup(SoftwareGroup $group ,mixed $fetchData = [])
    {
        return app(ServiceWrapper::class)(function () use ($fetchData ,$group) {
            return app(FetchDataService::class)($group->software(), ['title'], ...$fetchData);
        });
    }
    public function getBySolution(Solution $solution ,mixed $fetchData = [])
    {
        return app(ServiceWrapper::class)(function () use ($fetchData ,$solution) {
            return app(FetchDataService::class)($solution->software(), ['title'], ...$fetchData);
        });
    }



    public function register(array $inputs)
    {
        return app(ServiceWrapper::class)(function () use ($inputs) {
            $software = Solution::query()->create(Arr::except($inputs, ['tag', 'meta', 'seo']));
            $software->customers()->sync($inputs['customers']);
            $software->assignTags($inputs['tags'] ?? null);
            $software->saveSeo($inputs['seo'] ?? []);

            return $software;
        });
    }

    public function registerByGroup(array $inputs ,SoftwareGroup $group)
    {
        return app(ServiceWrapper::class)(function () use ($inputs ,$group) {
            $inputs['solution_id']=$group->solution_id;
            $software = $group->software()->create(Arr::except($inputs, ['tag', 'meta', 'seo']));
            $software->customers()->sync($inputs['customers']);
            $software->assignTags($inputs['tags'] ?? null);
            $software->saveSeo($inputs['seo'] ?? []);

            return $software;
        });
    }

    public function registerBySolution(array $inputs ,Solution $solution)
    {

        return app(ServiceWrapper::class)(function () use ($inputs , $solution) {
            $software = $solution->software()->create(Arr::except($inputs, ['tag', 'meta', 'seo']));
            $software->customers()->sync($inputs['customers'] ?? []);
            $software->assignTags($inputs['tags'] ?? null);
            $software->saveSeo($inputs['seo'] ?? []);

            return $software;
        });
    }


    public function change(array $inputs, Software $software)
    {
        return app(ServiceWrapper::class)(function () use ($inputs, $software) {
            $software->update(Arr::except($inputs, ['tag', 'meta', 'seo']));
            $software->customers()->sync($inputs['customers'] ?? []);
            $software->assignTags($inputs['tags'] ?? null);
            $software->saveSeo($inputs['seo'] ?? []);
            return $software;
        });
    }

    public function delete(Solution $software)
    {
        return app(ServiceWrapper::class)(function () use ($software) {
            $software->deactiveSeo();
            $software->delete();
        });
    }

    protected function getModelClass(): string
    {
        return Solution::class;
    }

}

