<?php

namespace Modules\Certificate\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class NewGroupsRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            'title'=>'required|string|unique:certificate_groups,title',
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
