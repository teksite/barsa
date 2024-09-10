<?php

namespace Modules\Form\Http\Controllers\Services;

use Modules\Form\Models\Form;
use Modules\Form\Models\FormReceive;
use Modules\Main\Action\FetchServiceData;
use Modules\Main\Action\ServiceResult;
use Modules\Main\Action\ServiceWrapper;
use Modules\Main\Traits\Trash\HasTrash;


class ReceivesServices
{
    use HasTrash;
    const model = FormReceive::class;

    public function getAllReceives() : ServiceWrapper|ServiceResult
    {
        return app(ServiceWrapper::class)(function () {
            return app(FetchServiceData::class)(FormReceive::class ,['read_at'] ,relation:['form']);
        });
    }

    public function markAsReadReceive(FormReceive $receive): ServiceWrapper|ServiceResult
    {
        return app(ServiceWrapper::class)(function () use ($receive) {
          if (is_null($receive->read_at))  $receive->update(['read_at'=>now() , 'user_id'=>auth()->user()->id]);
        });
    }

    public function changeReceive(array $inputs, FormReceive $receive) : ServiceWrapper|ServiceResult
    {
        return app(ServiceWrapper::class)(fn()=>$receive->update($inputs));
    }

    public function destroyReceive(FormReceive $receive): ServiceWrapper|ServiceResult
    {
        return app(ServiceWrapper::class)(fn()=>$receive->delete());
    }

}
