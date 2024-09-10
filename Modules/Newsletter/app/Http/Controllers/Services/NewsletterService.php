<?php

namespace Modules\Newsletter\Http\Controllers\Services;

use Modules\Main\Action\FetchServiceData;
use Modules\Main\Action\ServiceResult;
use Modules\Main\Action\ServiceWrapper;
use Modules\Main\Models\Tag;
use Modules\Main\Traits\Trash\HasTrash;
use Modules\Newsletter\Models\Newsletter;


class NewsletterService
{
    //use HasTrash;
    //const model = Module::class;

    public function getAllMail()
    {
        return app(ServiceWrapper::class)(function () {
            return app(FetchServiceData::class)(Newsletter::class, ['email']);
        });
    }

    public function registerMail(array $inputs)
    {
        return app(ServiceWrapper::class)(fn() => Newsletter::query()->create($inputs));

    }

    public function changeMail(array $inputs, Newsletter $newsletter)
    {
        return app(ServiceWrapper::class)(function () use ($inputs, $newsletter) {
            isset($inputs['stance']) ?: $inputs['stance'] = 'off';
            $newsletter->update($inputs);
            return $newsletter;
        });

    }

    public function destroyMail(Newsletter $newsletter)
    {
        return app(ServiceWrapper::class)(function () use ($newsletter) {
            $newsletter->delete();
        });
    }
}
