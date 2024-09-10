<?php

namespace Modules\Employment\Http\Controllers\Services;

use Illuminate\Support\Arr;
use Modules\Employment\Events\NewOccupationDemandEvent;
use Modules\Employment\Models\OccupationDemand;
use Modules\Employment\Models\OccupationOpportunity;
use Modules\Main\Action\FetchServiceData;
use Modules\Main\Action\ServiceResult;
use Modules\Main\Action\ServiceWrapper;
use Modules\Main\Traits\Trash\HasTrash;
use Modules\Main\Traits\Uploader\Uploader;


class DemandsServices
{
     use HasTrash ,Uploader;
     const model = OccupationDemand::class;

    public function getAllDemands()
    {
        return app(ServiceWrapper::class)(function () {
            return app(FetchServiceData::class)(OccupationDemand::class ,['name' ,'email','phone']);
        });
    }

    public function registerDemand(array $inputs): ServiceResult
    {
        return app(ServiceWrapper::class)(function () use ($inputs) {
            $opportunity=OccupationOpportunity::find($inputs['opportunity']);
            $file = $inputs['file'];
            $resumeFile = $this->fileUploader($file , 'cv');

            $data=collect($inputs)->merge([
                'ip_address' => request()->ip(),
                'file' => $resumeFile,
                'job_title'=>$inputs['jobTitle']
            ])->forget(['opportunity','jobTitle'])->toArray();

            $demand = $opportunity->demands()->create($data);

            event(new NewOccupationDemandEvent($demand));


            return $demand;
        });
    }

    public function changeDemand(array $inputs, OccupationDemand $demand)
    {
        return app(ServiceWrapper::class)(fn ()=>$demand->update($inputs));

    }

    public function destroyDemand(OccupationDemand $demand)
    {
        return app(ServiceWrapper::class)(fn()=>$demand->delete());
    }


}
