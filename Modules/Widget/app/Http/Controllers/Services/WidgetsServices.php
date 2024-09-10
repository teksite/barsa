<?php

namespace Modules\Widget\Http\Controllers\Services;

use Closure;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Modules\Main\Action\FetchServiceData;
use Modules\Main\Action\ServiceResult;
use Modules\Main\Action\ServiceWrapper;
use Modules\Main\Traits\Trash\HasTrash;
use Modules\Widget\Models\Widget;


class WidgetsServices
{
    use HasTrash;

    const model = Widget::class;
    public function getAllWidgets()
    {
        return app(ServiceWrapper::class)(function () {
            return app(FetchServiceData::class)(Widget::class ,['title']);
        });
    }

    public function registerWidget(array $inputs): ServiceResult
    {
        $inputs['label']='widget_'.Str::random(3).rand(123,987);
        return app(ServiceWrapper::class)(fn() => Widget::query()->create($inputs));
    }

    public function changeWidget(array $inputs, Widget $permission)
    {
        return app(ServiceWrapper::class)(fn()=>$permission->update($inputs));
    }

    public function destroyWidget(Widget $permission)
    {
        return app(ServiceWrapper::class)(function () use ($permission) {
            $permission->delete();
        });
    }

}
