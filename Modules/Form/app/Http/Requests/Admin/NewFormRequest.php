<?php

namespace Modules\Form\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class NewFormRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            'title'=>'required|string|unique:forms,title|max:150',
            'body'=>'nullable|string',
            'emails'=>'nullable|string',
            'phones'=>'nullable|string',
            'urls'=>'nullable|string',
            'telegram_id'=>'nullable|string',
        ];
    }

    public function authorize(): bool
    {
        return auth()->check() && auth()->user()->can('form-create');
    }
}
