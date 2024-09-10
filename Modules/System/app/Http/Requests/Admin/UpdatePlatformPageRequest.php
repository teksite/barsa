<?php

namespace Modules\System\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Modules\Main\Enums\PublishStatusEnum;

class UpdatePlatformPageRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            'title'=>'required|string',
            'slug'=>['required','string',Rule::unique('platform_pages','slug')->ignore($this->page->id)],
            'introduction'=>'nullable|string',
            'body'=>'nullable|string',
            'excerpt'=>'nullable|string',
            'featured_image'=>'nullable|string',
            'banner'=>'nullable|string',
            'template'=>'nullable|string',

            'meta'=>'nullable|array',
            'schema'=>'nullable|array',
            'sitemap'=>'nullable|array',
            'tags'=>'nullable|array',
            'status' => ['required',Rule::in(array_column(PublishStatusEnum::cases(), 'value'))]
        ];
    }

    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return auth()->check() && auth()->user()->can('software-edit');
    }
}
