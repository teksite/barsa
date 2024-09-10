<?php

namespace Modules\Main\Http\Requests\Admin;

use Modules\Main\Http\Requests\ApiRequest;
use Illuminate\Validation\Rules;


class NewUserApiRequest extends ApiRequest
{

    public function rules(): array
    {
        return [
            "name" => 'required|string',
            "email" => 'required|email|unique:users,email',
            "phone" => 'required|string|unique:users,phone',
            'password' => ['required', 'min:8', Rules\Password::defaults()],
            'avatar'=>'nullable|string'
            // "username" => 'required|string|min:5|unique:users,username',
        ];
    }

    public function authorize(): bool
    {
        return true;
    }
}
