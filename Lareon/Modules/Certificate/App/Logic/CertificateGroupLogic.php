<?php

namespace Lareon\Modules\Certificate\App\Logic;

use Illuminate\Support\Arr;
use Lareon\Modules\Certificate\App\Models\CertificateGroup;
use Teksite\Extralaravel\Traits\TrashMethods;
use Teksite\Handler\Actions\ServiceWrapper;
use Teksite\Handler\Services\FetchDataService;

class CertificateGroupLogic
{
    use TrashMethods;

    public function get(mixed $fetchData = [])
    {
        return app(ServiceWrapper::class)(function () use ($fetchData) {
            return app(FetchDataService::class)(CertificateGroup::class, ['title'], ...$fetchData);
        });
    }

    public function register(array $inputs)
    {
        return app(ServiceWrapper::class)(function () use ($inputs) {
            $group = CertificateGroup::query()->create(Arr::except($inputs, ['tag', 'meta', 'seo']));
            return $group;
        });
    }

    public function change(array $inputs, CertificateGroup $group)
    {

        return app(ServiceWrapper::class)(function () use ($inputs, $group) {
            $group->update(Arr::except($inputs, ['tag', 'meta', 'seo']));
            return $group;
        });
    }

    public function delete(CertificateGroup $group)
    {
        return app(ServiceWrapper::class)(function () use ($group) {
            $group->delete();
        });
    }

    protected function getModelClass(): string
    {
        return CertificateGroup::class;
    }


}

