<?php

namespace Modules\Certificate\Http\Controllers\Services;

use Modules\Certificate\Models\Certificate;
use Modules\Certificate\Models\CertificateGroup;
use Modules\Main\Action\FetchServiceData;
use Modules\Main\Action\ServiceResult;
use Modules\Main\Action\ServiceWrapper;
use Modules\Main\Traits\Trash\HasTrash;


class GroupCertificatesServices
{
     //use HasTrash;
     //const model = Module::class;
    public function getAllGroups()
    {
        return app(ServiceWrapper::class)(function () {
            return app(FetchServiceData::class)(CertificateGroup::class ,['title']);
        });
    }

    public function registerGroup(array $inputs): ServiceResult
    {
        return app(ServiceWrapper::class)(fn ()=> CertificateGroup::query()->create($inputs));
    }

    public function changeGroup(array $inputs, CertificateGroup $group)
    {
        return app(ServiceWrapper::class)(fn()=>$group->update($inputs));
    }

    public function destroyGroup(CertificateGroup $group)
    {
        return app(ServiceWrapper::class)(fn()=>$group->delete());
    }

}
