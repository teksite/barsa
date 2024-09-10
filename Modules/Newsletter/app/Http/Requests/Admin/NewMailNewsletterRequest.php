<?php

namespace Modules\Newsletter\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class NewMailNewsletterRequest extends FormRequest
{

    public function rules(): array
    {
        return [
            'stance' => ['sometimes'],
            'email' => 'required|email|unique:newsletters,email',
        ];
    }

    public function authorize(): bool
    {
        return auth()->check() && auth()->user()->can('newsletter-create');
    }
}
