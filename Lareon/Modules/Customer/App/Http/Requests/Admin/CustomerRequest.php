<?php

namespace Modules\Customer\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Modules\Main\Enums\PublishStatusEnum;

class CustomerRequest extends FormRequest
{
    public function rules(): array
    {

        if (request()->method() == 'POST') {
            return $this->defaultRules();

        } elseif (request()->method() == 'PATCH' || request()->method() == 'PUT') {

            return array_merge($this->defaultRules(),
                [
                    'title' => ['required', 'string', Rule::unique('customers', 'title')->ignore($this->customer->id)],
                    'slug' => ['required', 'string', Rule::unique('customers', 'slug')->ignore($this->customer->id)],
                ]
            );
        }
        return [
            'nodata' => 'required|string|min:3|max:100|regex:/^[a-z0-9]+$/i',
        ];
    }


    public function authorize(): bool
    {
        if (request()->method() == 'POST') {
            return auth()->check() && auth()->user()->can('customer-create');
        } elseif (request()->method() == 'PATCH' || request()->method() == 'PUT') {
            return auth()->check() && auth()->user()->can("customer-edit");
        }
        return false;
    }

    public function defaultRules(): array
    {
        return [

            'title' => 'required|string|unique:customers,title',
            'slug' => 'required|string|unique:customers,slug',
            'excerpt' => 'nullable|string',
            'body' => 'nullable|string',
            'quote' => 'nullable|string',
            'featured_image' => 'nullable|string',
            'icon' => 'nullable|string',
            'video' => 'nullable|string',
            'active' => 'boolean',
            'attributes' => 'nullable|array',

            'seo' => 'nullable|array',
            'seo.meta' => 'nullable|array',
            'seo.schema' => 'nullable|array',
            'seo.sitemap' => 'nullable|array',
            'tags' => 'nullable|array',

        ];
    }
}
