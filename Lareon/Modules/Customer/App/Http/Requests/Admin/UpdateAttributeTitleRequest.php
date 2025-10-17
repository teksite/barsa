<?php
namespace Lareon\Modules\Customer\App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Lareon\Modules\Customer\App\Models\CustomerAttributeTitle;

class UpdateAttributeTitleRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return auth()->check() && auth()->user()->can('admin.customer.attribute.edit');
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return array_merge( CustomerAttributeTitle::rules(),
            [
                'title' => ['required', 'string', 'max:255', Rule::unique('customer_attribute_titles', 'title')->ignore($this->attribute->id)],
            ]
        );
    }
}
