<?php

namespace Modules\Main\Http\Controllers\Ajax\Panel\Uploader;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Modules\Main\Http\Controllers\Services\UploaderService;
use Modules\Main\Http\Requests\Panel\UploadApiAvatarRequest;
use Modules\Main\Services\Facade\apiResponse;
use Modules\Main\Traits\Uploader\Uploader;

class UploaderController extends Controller
{
    public function __construct(public UploaderService $service)
    {
    }

    public function upload(UploadApiAvatarRequest $request)
    {
        $result = $this->service->ImageUploader($request->validated());
        return ApiResponse::response()->byResult($result)->reply();
   }
}
