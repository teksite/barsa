<?php

namespace Modules\Form\Http\Controllers\Services;

use Illuminate\Support\Arr;
use Modules\Form\Events\NewFormIsSubmittedEvent;
use Modules\Form\Models\Form;
use Modules\Main\Action\FetchServiceData;
use Modules\Main\Action\ServiceResult;
use Modules\Main\Action\ServiceWrapper;
use Modules\Main\Traits\Trash\HasTrash;


class FormClientServices
{
    //use HasTrash;
    //const model = Module::class;

    public function registerNewFormRequest(array $inputs)
    {

        return app(ServiceWrapper::class)(function () use ($inputs) {
            $form_id = ($inputs['form_id']);
            $ip = request()->ip();
            $url = $inputs['url'] ?? null;
            $form =Form::query()->find($form_id);
            if(isset($inputs['g-recaptcha-response'])){
                unset($inputs['g-recaptcha-response']);
            }

            $receive = $form->receives()->create(['data' => Arr::except($inputs, 'form_id'), 'ip_address'=>$ip ,'url'=>$url]);
            event(new NewFormIsSubmittedEvent($form , $receive));
            return $receive;
        });
    }

}
