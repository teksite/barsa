<?php

namespace Lareon\Modules\Service\App\Logic;

use Illuminate\Support\Arr;
use Lareon\CMS\App\Enums\ActionTypesEnum;
use Lareon\CMS\App\Events\CreateOrUpdateInstanceEvent;
use Lareon\Modules\Service\App\Models\Service;
use Teksite\Extralaravel\Traits\TrashMethods;
use Teksite\Handler\Actions\ServiceWrapper;
use Teksite\Handler\Services\FetchDataService;

class ServiceLogic
{
    use TrashMethods;

    public function get(mixed $fetchData = [])
    {
        return app(ServiceWrapper::class)(function () use ($fetchData) {
            return app(FetchDataService::class)(Service::class, ['title'], ...$fetchData);
        });
    }

    public function register(array $inputs)
    {
        return app(ServiceWrapper::class)(function () use ($inputs) {
            $service = Service::query()->create(Arr::except($inputs, ['tag', 'meta', 'seo']));
            $service->portfolioGroups()->sync($inputs['group_id'] ?? []);
            $service->saveSeo($inputs['seo']??[]);
            $service->addToSitemap($inputs['seo'] ??[]);

            $service->assignTags($inputs['tags'] ?? null);
            return $service;
        });
    }

    public function change(array $inputs, Service $service)
    {
        return app(ServiceWrapper::class)(function () use ($inputs, $service) {
            $service->update(Arr::except($inputs, ['tag', 'meta', 'seo']));
            $service->portfolioGroups()->sync($inputs['group_id'] ?? []);
            $service->assignTags($inputs['tags'] ?? null);
            $service->saveSeo($inputs['seo']??[]);

            return $service;
        });
    }

    public function delete(Service $service)
    {
        return app(ServiceWrapper::class)(function () use ($service) {
            $service->deactiveSeo();
            $service->delete();
        });
    }

    protected function getModelClass(): string
    {
        return Service::class;
    }


}

