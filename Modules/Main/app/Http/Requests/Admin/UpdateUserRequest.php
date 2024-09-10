<?php

namespace Modules\Main\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateUserRequest extends FormRequest
{

    public function rules(): array
    {
        return [
            "name" => 'required|string',
            "email" => ['required', 'string', 'email', Rule::unique('users', 'email')->ignore($this->user->id)],
            "phone" => ['required', 'string', 'min:5', Rule::unique('users', 'phone')->ignore($this->user->id)],
            'avatar' => 'nullable|string',

            "password" => ['sometimes'],
            "max_user_creation" => 'integer|min:-1' ,

            'meta' => 'array|nullable',
            'meta.*' => 'array|nullable',
            'meta.*.value' => 'nullable|string',
            'meta.*.status' => 'sometimes|in:off,on',

            'roles' => 'required|array',
            'roles.*' => 'required|exists:roles,id',

            'permissions' => 'sometimes|array',
            'permissions.*' => 'exists:permissions,id',
        ];
    }

    public function authorize(): bool
    {
        return auth()->check() && auth()->user()->can('user-edit');
    }
}
