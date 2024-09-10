<?php

namespace Modules\Menu\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Modules\Menu\Models\Menu;

class NewMenuRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
           'title'=>'required|string|min:3|max:100',
           'classes'=>'nullable|string',
        ];
    }

    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return auth()->check() && auth()->user()->can('menu-create');
    }
}
