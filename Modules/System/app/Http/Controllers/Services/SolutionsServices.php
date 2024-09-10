<?php

namespace Modules\System\Http\Controllers\Services;

use Modules\Main\Action\FetchServiceData;
use Modules\Main\Action\ServiceResult;
use Modules\Main\Action\ServiceWrapper;
use Modules\Main\Traits\Trash\HasTrash;
use Modules\System\Models\Solution;


class SolutionsServices
{
    use HasTrash;
    const model = Solution::class;

    public function getAllSolutions()
    {
        return app(ServiceWrapper::class)(function () {
            return app(FetchServiceData::class)(Solution::class ,['title' ,'status' , 'created_at']);
        });
    }

    public function registerSolution(array $inputs): ServiceResult
    {
        return app(ServiceWrapper::class)(function () use ($inputs) {
            $solution = Solution::query()->create($inputs);
            $solution->saveTags($inputs['tags'] ?? null);
            $solution->saveSeo($inputs);
            return $solution;

        });
    }

    public function changeSolution(array $inputs, Solution $solution)
    {
        return app(ServiceWrapper::class)(function () use ($inputs, $solution) {
            $solution->update($inputs);
            $solution->saveTags($inputs['tags'] ?? null);
            $solution->saveSeo($inputs);
            return $solution;
        });
    }

    public function destroySolution(Solution $solution)
    {
        return app(ServiceWrapper::class)(fn()=> $solution->delete());
    }

}
