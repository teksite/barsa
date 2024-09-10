<?php

namespace Modules\Main\Http\Controllers\Services;

use Modules\Main\Action\FetchServiceData;
use Modules\Main\Action\ServiceResult;
use Modules\Main\Action\ServiceWrapper;
use Illuminate\Support\Facades\File;


class htaccessFileServices
{
    public function getFile()
    {
        return app(ServiceWrapper::class)(function () {

            if (!file_exists(public_path(".htaccess"))) fopen(public_path(".htaccess"), "w");
            $filename = public_path(".htaccess");
            return  File::get($filename);
        });
    }

    public function changeFile(array $inputs)
    {
        return app(ServiceWrapper::class)(function () use ($inputs) {
            $filename = public_path(".htaccess");
            file_put_contents($filename, $inputs['content']);
            return  File::get($filename);
        });
    }

}
