<?php

namespace Modules\System\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class UpdateSoftwareGroupRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            'title' => 'required|string',
            'body' => 'nullable|string',
            'featured_image' => 'nullable|string',
            'icon' => 'nullable|string',
        ];
    }

    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return auth()->check() && auth()->user()->can('software-edit');
    }
}
