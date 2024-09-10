<?php

namespace Modules\Main\Http\Requests\Panel;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules;

class UpdateUserRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        $rules = [
            "name" => 'required|string',
            'avatar' => 'nullable|string',
            'meta' => 'array|nullable',
            'meta.*' => 'array|nullable',
            'meta.*.value' => 'nullable|string',
            'meta.*.status' => 'sometimes|in:off,on',
            //  "email" => ['required', 'string', 'email', Rule::unique('users', 'email')->ignore($this->user->id)],
            // "phone" => ['required', 'string', 'min:5', Rule::unique('users', 'phone')->ignore($this->user->id)]
        ];
        if (request()->password) $rules = array_merge($rules, ['password' => ['required', 'min:8', Rules\Password::defaults()]]);

        return $rules;
    }

    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return auth()->check() && auth()->user()->can('client-edit');
    }
}
