<?php

namespace Modules\Main\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules;

class NewUserRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            "name" => 'required|string',
            "email" => 'required|email|unique:users,email',
            "phone" => 'required|string|unique:users,phone',
            'password' => ['required', 'min:8', 'confirmed', Rules\Password::defaults()],
            'avatar'=>'nullable|string'
           // "username" => 'required|string|min:5|unique:users,username',
        ];
    }

    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return auth()->check() && auth()->user()->can('user-create');
    }
}
