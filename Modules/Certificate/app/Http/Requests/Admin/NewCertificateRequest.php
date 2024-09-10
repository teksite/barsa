<?php

namespace Modules\Certificate\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class NewCertificateRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            'group_id' => 'nullable|required|exists:certificate_groups,id',
            'title' => 'required|string|unique:certificates,title',
            'body' => 'nullable|string',
            'featured_image' => 'nullable|string',
        ];
    }

    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return auth()->check() && auth()->user()->can('certificate-create');
    }
}
