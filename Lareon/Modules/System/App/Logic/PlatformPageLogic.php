<?php

namespace Lareon\Modules\System\App\Logic;

use Illuminate\Support\Arr;
use Lareon\Modules\System\App\Models\PlatformPage;
use Teksite\Extralaravel\Traits\TrashMethods;
use Teksite\Handler\Actions\ServiceWrapper;
use Teksite\Handler\Services\FetchDataService;

class PlatformPageLogic
{
    use TrashMethods;

    public function get(mixed $fetchData = [])
    {
        return app(ServiceWrapper::class)(function () use ($fetchData) {
            return app(FetchDataService::class)(PlatformPage::class, ['title'], ...$fetchData);
        });
    }

    public function register(array $inputs)
    {
        return app(ServiceWrapper::class)(function () use ($inputs) {
            $page = PlatformPage::query()->create(Arr::except($inputs, ['tag', 'meta', 'seo']));
            $page->customers()->sync($inputs['customers']);
            $page->assignTags($inputs['tags'] ?? null);
            $page->saveSeo($inputs['seo'] ?? []);

            return $page;
        });
    }

    public function change(array $inputs, PlatformPage $page)
    {

        return app(ServiceWrapper::class)(function () use ($inputs, $page) {
            $page->update(Arr::except($inputs, ['tag', 'meta', 'seo']));
            $page->customers()->sync($inputs['customers']);
            $page->assignTags($inputs['tags'] ?? null);
            $page->saveSeo($inputs['seo'] ?? []);

            return $page;
        });
    }

    public function delete(PlatformPage $page)
    {
        return app(ServiceWrapper::class)(function () use ($page) {
            $page->deactiveSeo();
            $page->delete();
        });
    }

    protected function getModelClass(): string
    {
        return PlatformPage::class;
    }

}


