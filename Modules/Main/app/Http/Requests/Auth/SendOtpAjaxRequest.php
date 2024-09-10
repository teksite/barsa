<?php

namespace Modules\Main\Http\Requests\Auth;

use Modules\Main\Http\Requests\ApiRequest;

class SendOtpAjaxRequest extends ApiRequest
{

    public function rules(): array
    {
        return [
            "usage" => "required|string|in:login",
            "type" => "required|string|in:web,api",
            "via" => "required|string|in:email,telegram,phone",
        ];
    }

    public function authorize(): bool
    {
        return true;
    }
}
