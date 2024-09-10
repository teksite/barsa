<?php

namespace Modules\Academy\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class RolesAccessRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            //
        ];
    }

    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return auth()->check() && auth()->user()->can('course-user-edit');
    }
}
