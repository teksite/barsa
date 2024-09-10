<?php

namespace Modules\Academy\Http\Requests\Client;

use Modules\Main\Http\Requests\ApiRequest;

class SaveUserTimeRequest extends ApiRequest
{

    public function rules(): array
    {
        return [
            'time' => 'required',
            'status' => 'required|in:watching,ended'
        ];
    }

    public function authorize(): bool
    {
        return true;
    }
}
