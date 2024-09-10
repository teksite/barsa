<?php

namespace Modules\Menu\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class UpdateMenuItemRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            'items' => ['nullable', 'array'],
            'items.*' => ['required', 'array'],
            'items.*.url' => ['nullable', 'string'],
            'items.*.title' => ['required', 'string'],
            'items.*.subtitle' => ['nullable', 'string'],
            'items.*.position' => ['required', 'integer'],
            'items.*.classes' => ['nullable', 'string'],
            'items.*.pre_icon' => ['nullable', 'string'],
            'items.*.next_icon' => ['nullable', 'string'],
            'items.*.image' => ['nullable', 'string'],
            'items.*.id' => ['nullable', 'string'],
            'items.*.parent_id' => ['nullable', 'integer'],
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
