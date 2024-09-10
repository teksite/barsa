<?php

namespace Modules\Newsletter\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateMailNewsletterRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            'stance'=>['sometimes'],
            'email'=>['required','email',Rule::unique('newsletters','email')->ignore($this->mail->id)],
        ];
    }

    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return auth()->check() && auth()->user()->can('newsletter-edit');
    }
}
