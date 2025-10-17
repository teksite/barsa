<?php

namespace Lareon\Modules\Customer\App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Lareon\Modules\Customer\App\Models\Customer;
use Lareon\Modules\Seo\App\Models\SeoModel;
use Lareon\Modules\Seo\App\Models\SeoSitemap;
use Lareon\Modules\Tag\App\Models\Tag;

class UpdateCustomerRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return auth()->check() && auth()->user()->can('admin.customer.edit');
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return array_merge(Customer::rules(), Tag::rulesForModels(), SeoSitemap::rulesForModels(), SeoModel::rulesForModels(),
            ['title' => ['required', 'string', 'max:255', Rule::unique('customers', 'title')->ignore($this->customer->id)]],
            ['slug' => ['required', 'string', 'max:255', Rule::unique('customers', 'slug')->ignore($this->customer->id)]],
        );

    }
}
