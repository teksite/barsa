<?php

namespace Modules\Form\Http\Controllers\Services;

use Modules\Form\Models\Form;
use Modules\Form\Models\FormReceive;
use Modules\Main\Action\FetchServiceData;
use Modules\Main\Action\ServiceResult;
use Modules\Main\Action\ServiceWrapper;
use Modules\Main\Traits\Trash\HasTrash;


class FormReceivesServices
{
    //use HasTrash;
    const model = FormReceive::class;

    public function getAllReceives(Form $form) : ServiceWrapper|ServiceResult
    {
        return app(ServiceWrapper::class)(function () use ($form) {
            return app(FetchServiceData::class)($form->receives() ,['read_at']);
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

    public function getAllTrashes(Form $form) : ServiceWrapper|ServiceResult
    {
        return app(ServiceWrapper::class)(function () use ($form) {
            return app(FetchServiceData::class) ($form->receivesWithTrash());
        });
    }


    public function trashesCount(Form $form) : ServiceWrapper|ServiceResult
    {
        return app(ServiceWrapper::class)(function () use ($form) {
            return $form->receivesWithTrash()->count();
        });
    }

    public function restoreOneReceive($id)
    {
        return app(ServiceWrapper::class)(function () use ($id) {
           FormReceive::onlyTrashed()->find($id)->restore();
        });
    }

    public function pruneOneReceive($id) : ServiceWrapper|ServiceResult
    {
        return app(ServiceWrapper::class)(function () use ($id) {
           FormReceive::onlyTrashed()->find($id)->forceDelete();
        });
    }

    public function restoreAllReceives(Form $form): ServiceWrapper|ServiceResult
    {
        return app(ServiceWrapper::class)(function () use ($form) {
            $form->receivesWithTrash()->restore();
        });
    }

    public function wipeAllReceives(Form $form): ServiceWrapper|ServiceResult
    {
        return app(ServiceWrapper::class)(function () use ($form) {
            $form->receivesWithTrash()->forceDelete();
        });
    }
}
