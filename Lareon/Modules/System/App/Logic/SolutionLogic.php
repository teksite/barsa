<?php

namespace Lareon\Modules\System\App\Logic;

use Illuminate\Support\Arr;
use Lareon\Modules\System\App\Models\Solution;
use Teksite\Extralaravel\Traits\TrashMethods;
use Teksite\Handler\Actions\ServiceWrapper;
use Teksite\Handler\Services\FetchDataService;

class SolutionLogic
{
    use TrashMethods;

    public function get(mixed $fetchData = [])
    {
        return app(ServiceWrapper::class)(function () use ($fetchData) {
            return app(FetchDataService::class)(Solution::class, ['title'], ...$fetchData);
        });
    }

    public function register(array $inputs)
    {
        return app(ServiceWrapper::class)(function () use ($inputs) {
            $solution = Solution::query()->create(Arr::except($inputs, ['tag', 'meta', 'seo']));
            $solution->customers()->sync($inputs['customers'] ?? []);
            $solution->assignTags($inputs['tags'] ?? null);
            $solution->saveSeo($inputs['seo'] ?? []);

            return $solution;
        });
    }

    public function change(array $inputs, Solution $solution)
    {
        return app(ServiceWrapper::class)(function () use ($inputs, $solution) {
            $solution->update(Arr::except($inputs, ['tag', 'meta', 'seo']));
            $solution->customers()->sync($inputs['customers'] ?? []);
            $solution->assignTags($inputs['tags'] ?? null);
            $solution->saveSeo($inputs['seo'] ?? []);

            return $solution;
        });
    }

    public function delete(Solution $solution)
    {
        return app(ServiceWrapper::class)(function () use ($solution) {
            $solution->deactiveSeo();
            $solution->delete();
        });
    }

    protected function getModelClass(): string
    {
        return Solution::class;
    }

}

