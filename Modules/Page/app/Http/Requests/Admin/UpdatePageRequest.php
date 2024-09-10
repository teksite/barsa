<?php

namespace Modules\Page\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Modules\Main\Enums\PublishStatusEnum;

class UpdatePageRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            'title' => 'required|string',
            'body' => 'nullable',
            'excerpt' => 'nullable',
            'featured_image' => 'nullable',
            'banner' => 'nullable',
            'status' => ['required',Rule::in(array_column(PublishStatusEnum::cases(), 'value'))],

            'template'=>'nullable|string',
            'slug' => ['required', 'string', Rule::unique('pages','slug')->ignore($this->page->id)],
            'extra'=>'nullable|array',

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
        return auth()->check() && auth()->user()->can('page-create');
    }
}
