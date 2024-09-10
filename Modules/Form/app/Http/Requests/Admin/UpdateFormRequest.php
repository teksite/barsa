<?php

namespace Modules\Form\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateFormRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            'title'=>['required','string','max:150',Rule::unique('forms','title')->ignore($this->form->id)],
            'body'=>'nullable|string',
            'emails'=>'nullable|string',
            'phones'=>'nullable|string',
            'urls'=>'nullable|string',
            'telegram_id'=>'nullable|string',
        ];
    }

    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return auth()->check() && auth()->user()->can('form-edit');
    }
}
