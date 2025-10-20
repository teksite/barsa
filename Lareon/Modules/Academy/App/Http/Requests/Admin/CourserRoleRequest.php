<?php
namespace Lareon\Modules\Academy\App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class CourserRoleRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return auth()->check() && auth()->user()->can('admin.course.access.edit');
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'related_courses'=>'nullable|array',
            'related_courses.*'=>'nullable|exists:academy_courses,id',
            'related_groups'=>'nullable|array',
            'related_groups.*'=>'nullable|exists:academy_groups,id',
        ];
    }
}
