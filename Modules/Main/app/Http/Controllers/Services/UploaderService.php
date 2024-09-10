<?php

namespace Modules\Main\Http\Controllers\Services;

use App\Models\User;
use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Modules\Main\Action\FetchServiceData;
use Modules\Main\Action\ServiceResult;
use Modules\Main\Action\ServiceWrapper;
use Modules\Main\Models\Role;
use Modules\Main\Traits\Uploader\Uploader;

class UploaderService
{
    use Uploader;

    public function ImageUploader(array $inputs): ServiceResult
    {
        return app(ServiceWrapper::class)(function () use ( $inputs) {
                $id=Crypt::decrypt($inputs['user']);
                $path='users/'.$id;
           return $this->fileUploader($inputs['file'] ,$path);
        });
    }

}
