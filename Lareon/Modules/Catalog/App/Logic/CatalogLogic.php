<?php

namespace Lareon\Modules\Catalog\App\Logic;

use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Cache;
use Lareon\CMS\App\Enums\ActionTypesEnum;
use Lareon\Modules\Catalog\App\Models\Catalog;
use Teksite\Extralaravel\Traits\TrashMethods;
use Teksite\Handler\Actions\ServiceWrapper;
use Teksite\Handler\Services\FetchDataService;

class CatalogLogic
{
    use TrashMethods;

    public function get(mixed $fetchData = [])
    {
        return app(ServiceWrapper::class)(function () use ($fetchData) {
            return app(FetchDataService::class)(Catalog::class, ['title'], ...$fetchData);
        });
    }

    public function find(array $data =[])
    {
        return app(ServiceWrapper::class)(function () use ($data) {
            return Catalog::query()->where($data)->first();
        });
    }

    public function register(array $inputs)
    {
        return app(ServiceWrapper::class)(function () use ($inputs) {
            $catalog= Catalog::query()->create($inputs);
            $this->caching();
            return $catalog;
        });
    }

    public function change(array $inputs, Catalog $catalog)
    {

        return app(ServiceWrapper::class)(function () use ($inputs, $catalog) {
            $catalog->update($inputs);
            $this->caching();
            return $catalog;
        });
    }

    public function delete(Catalog $catalog)
    {
        return app(ServiceWrapper::class)(function () use ($catalog) {
            $catalog->delete();
            $this->caching();

        });
    }

    protected function getModelClass(): string
    {
        return Catalog::class;
    }

    private function caching()
    {
        Cache::forget('allCatalogs');
        Cache::put('allCatalogs', Catalog::query()->get(['id', 'title', 'file', 'featured_image']));
    }


}

