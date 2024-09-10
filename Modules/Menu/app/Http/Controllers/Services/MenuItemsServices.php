<?php

namespace Modules\Menu\Http\Controllers\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Modules\Main\Action\FetchServiceData;
use Modules\Main\Action\ServiceResult;
use Modules\Main\Action\ServiceWrapper;
use Modules\Main\Traits\Trash\HasTrash;
use Modules\Menu\Models\Menu;


class MenuItemsServices
{
     //use HasTrash;
     //const model = Module::class;
    public function getAllMenuItems(Menu $menu)
    {
        return app(ServiceWrapper::class)(function () use ($menu) {
            return app(FetchServiceData::class)(function() use ($menu) {
                return $menu->items()->where('parent_id',0)
                    ->orderBy('position')
                    ->get();
            });
        });

    }

    public function registerMenuItem(array $inputs ,  Menu $menu): ServiceResult
    {
        $max = DB::table('menu_items')->where('menu_id', $menu->id)->max('position');
        $inputs['position'] = $max ? $max + 1 :  0;
        $inputs['parent_id'] = 0;

        return app(ServiceWrapper::class)(fn() => $menu->items()->create($inputs));
    }

    public function changeMenuItems(array $inputs, Menu $menu)
    {
        return app(ServiceWrapper::class)(function () use ($menu, $inputs) {

            $items=$inputs['items'];

            foreach ($items as $item) {

                $menuItem= $menu->items()->where('id', $item['id'])->first();
                unset($item['id']);
                $menuItem?->update($item);
            }
            $exMenuItemId = $menu->items()->pluck('id')->toArray();
            $remainMenuItemId = collect($items)->pluck('id')->toArray();
            $idDiff = array_diff($exMenuItemId, $remainMenuItemId);
            $menu->items()->whereIn('id', $idDiff)->delete();
            return;
        });
    }

}
