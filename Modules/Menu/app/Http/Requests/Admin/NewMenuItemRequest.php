<?php

namespace Modules\Menu\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class NewMenuItemRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            'title'=>'required|string|max:255',
            'url'=>'nullable|string|max:255',
        ];
    }

    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return auth()->check() && auth()->user()->can('menu-edit');
    }
}
