<?php

namespace Modules\Customer\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateCustomerRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            'body' => 'nullable|string',
            'quote' => 'nullable|string',
            'featured_image' => 'nullable|string',
            'icon' => 'nullable|string',
            'video' => 'nullable||string',
            'active' => 'boolean',

            'attributes'=>'nullable|array',

            'title' => ['required','string',Rule::unique('customers','title')->ignore($this->customer->id)],
            'slug' => ['required','string',Rule::unique('customers','slug')->ignore($this->customer->id)],

            'meta'=>'nullable|array',
            'schema'=>'nullable|array',
            'sitemap'=>'nullable|array',
            'tags'=>'nullable|array',
        ];
    }

    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return auth()->check() && auth()->user()->can('customer-edit');
    }
}
