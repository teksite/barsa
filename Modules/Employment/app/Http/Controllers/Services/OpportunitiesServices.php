<?php

namespace Modules\Employment\Http\Controllers\Services;

use Modules\Employment\Models\OccupationOpportunity;
use Modules\Main\Action\FetchServiceData;
use Modules\Main\Action\ServiceResult;
use Modules\Main\Action\ServiceWrapper;
use Modules\Main\Traits\Trash\HasTrash;


class OpportunitiesServices
{
    use HasTrash;
    const model = OccupationOpportunity::class;

    public function getAllOpportunities()
    {
        return app(ServiceWrapper::class)(function () {
            return app(FetchServiceData::class)(OccupationOpportunity::class ,['title' ,'status']);
        });
    }

    public function registerOpportunity(array $inputs): ServiceResult
    {
        return app(ServiceWrapper::class)(function () use ($inputs) {

            $Opportunities = OccupationOpportunity::query()->create($inputs);
            $this->refactorCache();
            return $Opportunities;

        });
    }

    public function changeOpportunity(array $inputs, OccupationOpportunity $opportunity)
    {
        return app(ServiceWrapper::class)(function () use ($inputs, $opportunity) {

            $this->refactorCache();
            $opportunity->update($inputs);
            return $opportunity;
        });

    }

    public function destroyOpportunity(OccupationOpportunity $opportunity)
    {
        return app(ServiceWrapper::class)(function () use ($opportunity) {
            $this->refactorCache();
            return $opportunity->delete();
        });
    }


    private function refactorCache(): void
    {
        cache()->forget('jobOpportunities');
        $allJobOpportunities = OccupationOpportunity::all();
        cache()->put('allJobOpportunities', $allJobOpportunities, now()->addMonths(3));
    }
}
