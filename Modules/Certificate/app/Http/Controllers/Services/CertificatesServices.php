<?php

namespace Modules\Certificate\Http\Controllers\Services;

use Modules\Certificate\Models\Certificate;
use Modules\Main\Action\FetchServiceData;
use Modules\Main\Action\ServiceResult;
use Modules\Main\Action\ServiceWrapper;
use Modules\Main\Traits\Trash\HasTrash;


class CertificatesServices
{
    use HasTrash;
    const model = Certificate::class;
    public function getAllCertificates()
    {
        return app(ServiceWrapper::class)(function () {
            return app(FetchServiceData::class)(Certificate::class ,['title']);
        });
    }

    public function registerCertificate(array $inputs): ServiceResult
    {
        return app(ServiceWrapper::class)(fn ()=> Certificate::query()->create($inputs));
    }

    public function changeCertificate(array $inputs, Certificate $certificate)
    {
        return app(ServiceWrapper::class)(fn()=>$certificate->update($inputs));
    }

    public function destroyCertificate(Certificate $certificate)
    {
        return app(ServiceWrapper::class)(fn()=>$certificate->delete());
    }
}
