<?php

namespace Modules\Customer\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class NewCustomerRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            'title' => 'required|string|unique:customers,title',
            'slug' => 'required|string|unique:customers,slug',
            'body' => 'nullable|string',
            'quote' => 'nullable|string',
            'featured_image' => 'nullable|string',
            'icon' => 'nullable|string',
            'video' => 'nullable|string',
            'active' => 'boolean',

            'attributes'=>'nullable|array',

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
        return auth()->check() && auth()->user()->can('customer-create');
    }
}
