<?php

namespace Modules\Widget\Http\Controllers\Services;

use Modules\Main\Action\FetchServiceData;
use Modules\Main\Action\ServiceResult;
use Modules\Main\Action\ServiceWrapper;
use Modules\Main\Traits\Trash\HasTrash;


class ParserWidgetsServices
{
     //use HasTrash;
     //const model = Module::class;

    public function parsing(array $inputs)
    {
        return app(ServiceWrapper::class )(function () use ($inputs) {
            $label=$inputs['attributes']['label'];

            return view("widgets.$label" ,compact('inputs'))->render();
        },handler:false);
    }

}
