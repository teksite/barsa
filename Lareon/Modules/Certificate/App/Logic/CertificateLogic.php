<?php

namespace Lareon\Modules\Certificate\App\Logic;

use Illuminate\Support\Arr;
use Lareon\Modules\Certificate\App\Models\Certificate;
use Teksite\Extralaravel\Traits\TrashMethods;
use Teksite\Handler\Actions\ServiceWrapper;
use Teksite\Handler\Services\FetchDataService;

class CertificateLogic
{
    use TrashMethods;

    public function get(mixed $fetchData = [])
    {
        return app(ServiceWrapper::class)(function () use ($fetchData) {
            return app(FetchDataService::class)(Certificate::class, ['title'], ...$fetchData);
        });
    }

    public function register(array $inputs)
    {
        return app(ServiceWrapper::class)(function () use ($inputs) {
            $certificate = Certificate::query()->create(Arr::except($inputs, ['tag', 'meta', 'seo']));
            return $certificate;
        });
    }

    public function change(array $inputs, Certificate $certificate)
    {

        return app(ServiceWrapper::class)(function () use ($inputs, $certificate) {
            $certificate->update(Arr::except($inputs, ['tag', 'meta', 'seo']));
            return $certificate;
        });
    }

    public function delete(Certificate $certificate)
    {
        return app(ServiceWrapper::class)(function () use ($certificate) {
            $certificate->delete();
        });
    }

    protected function getModelClass(): string
    {
        return Certificate::class;
    }


}

