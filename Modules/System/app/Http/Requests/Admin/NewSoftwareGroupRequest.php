<?php

namespace Modules\System\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class NewSoftwareGroupRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
           'title'=>'required|string'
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
