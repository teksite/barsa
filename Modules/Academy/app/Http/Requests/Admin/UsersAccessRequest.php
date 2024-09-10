<?php

namespace Modules\Academy\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class UsersAccessRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            'relative_courses'=>'nullable|array',
            'relative_courses.*'=>'exists:courses,id',

            'relative_groups'=>'nullable|array',
            'relative_groups.*'=>'exists:course_groups,id',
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
