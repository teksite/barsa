<?php

namespace Modules\Main\Http\Requests\Auth;

use Illuminate\Foundation\Http\FormRequest;

class SendOtpRequest extends Api
{

    public function rules(): array
    {
        return [
            "usage" => "required|string|in:login,general",
            "type" => "required|string|in:web,api",
            "via" => "required|string|in:email,telegram,phone",
        ];
    }
    public function authorize(): bool
    {
        return true;
    }
}
