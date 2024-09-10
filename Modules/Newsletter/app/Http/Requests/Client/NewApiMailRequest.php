<?php

namespace Modules\Newsletter\Http\Requests\Client;

use Modules\Main\Http\Requests\ApiRequest;

class NewApiMailRequest extends ApiRequest
{

    public function rules(): array
    {
        return [
            'email' => 'required|email|unique:newsletters,email',
        ];
    }

    public function authorize(): bool
    {
        return true;
    }
}
