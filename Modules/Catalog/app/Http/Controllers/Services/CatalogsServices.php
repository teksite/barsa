<?php

namespace Modules\Catalog\Http\Controllers\Services;

use Modules\Catalog\Models\Catalog;
use Modules\Main\Action\FetchServiceData;
use Modules\Main\Action\ServiceResult;
use Modules\Main\Action\ServiceWrapper;
use Modules\Main\Traits\Trash\HasTrash;


class CatalogsServices
{
     use HasTrash;
     const model = Catalog::class;


    public function getAllCatalogs()
    {
        return app(ServiceWrapper::class)(function () {
            return app(FetchServiceData::class)(Catalog::class ,['title']);
        });
    }

    public function registerCatalog(array $inputs): ServiceResult
    {
        return app(ServiceWrapper::class)(fn() => Catalog::query()->create($inputs));
    }

    public function changeCatalog(array $inputs, Catalog $catalog)
    {
        return app(ServiceWrapper::class)(fn()=>$catalog->update($inputs));
    }

    public function destroyCatalog(Catalog $catalog)
    {
        return app(ServiceWrapper::class)(fn()=>$catalog->delete());
    }



}
