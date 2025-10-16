<?php

namespace Modules\Customer\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Modules\Main\Enums\PublishStatusEnum;

class AttributeRequest extends FormRequest
{
    public function rules(): array
    {
        if (request()->method() == 'POST') {
            return $this->defaultRules();

        } elseif (request()->method() == 'PATCH' || request()->method() == 'PUT') {
            return [
                'title' => ['required', 'string', Rule::unique('customer_attribute_titles', 'title')->ignore($this->attribute->id)],
            ];
        }
        return [
            'nodata' => 'required|string|min:3|max:100|regex:/^[a-z0-9]+$/i',
        ];
    }


    public function authorize(): bool
    {
        return auth()->check() && auth()->user()->can('customer-edit');

    }

    public function defaultRules(): array
    {
        return [
            'title' => 'required|string|unique:customer_attribute_titles,title'

        ];
    }
}
