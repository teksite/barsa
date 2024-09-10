<?php

namespace Modules\Blog\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateCategoryRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            'parent_id' => 'nullable',
            'title' => 'required|string',
            'body' => 'nullable|string',
            'featured_image' => 'nullable|string',

            'slug' => ['string' ,'string' ,Rule::unique('categories','slug')->ignore($this->Category->id)],
        ];
    }

    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return auth()->check() && auth()->user()->can('post-category-edit');
    }
}
