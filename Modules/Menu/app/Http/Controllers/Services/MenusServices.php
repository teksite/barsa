<?php

namespace Modules\Menu\Http\Controllers\Services;

use Illuminate\Support\Str;
use Modules\Main\Action\FetchServiceData;
use Modules\Main\Action\ServiceResult;
use Modules\Main\Action\ServiceWrapper;
use Modules\Main\Traits\Trash\HasTrash;
use Modules\Menu\Models\Menu;


class MenusServices
{
     //use HasTrash;
     //const model = Module::class;
    public function getAllMenus()
    {
        return app(ServiceWrapper::class)(function () {
            return app(FetchServiceData::class)(Menu::class ,['title']);
        });
    }

    public function registerMenu(array $inputs): ServiceResult
    {
        $inputs['label']='menu_'.Str::random(3).rand(123,987);
        return app(ServiceWrapper::class)(fn() => Menu::query()->create($inputs));
    }

    public function changeMenu(array $inputs, Menu $permission)
    {
        return app(ServiceWrapper::class)(function () use ($inputs, $permission) {
            $permission->update($inputs);
            return $permission;
        });
    }

    public function destroyMenu(Menu $permission)
    {
        return app(ServiceWrapper::class)(function () use ($permission) {
            $permission->delete();
        });
    }

}
