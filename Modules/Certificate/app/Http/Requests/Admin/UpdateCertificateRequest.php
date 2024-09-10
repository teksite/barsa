<?php

namespace Modules\Certificate\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateCertificateRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            'group_id' => 'nullable|required|exists:certificate_groups,id',
            'title' => ['required','string',Rule::unique('certificates','title')->ignore($this->certificate->id)],
            'body' => 'nullable|string',
            'featured_image' => 'nullable|string',
        ];
    }

    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return auth()->check() && auth()->user()->can('certificate-edit');
    }
}
