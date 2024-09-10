<?php

namespace Modules\Blog\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Modules\Main\Enums\PublishStatusEnum;

class UpdatePostRequest extends FormRequest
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
            'publish_at' => 'nullable',
            'tags'=>'nullable|array',
            'categories'=>'required|array',
            'categories.*'=>'required|exists:categories,id',
            'meta'=>'nullable|array',
            'schema'=>'nullable|array',
            'sitemap'=>'nullable|array',
            'template'=>'nullable|string',
            'pinned'=>'boolean',
            'status' => ['required',Rule::in(array_column(PublishStatusEnum::cases(), 'value'))],
            'slug' => ['required', 'string', Rule::unique('posts','slug')->ignore($this->post->id)],
        ];
    }

    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return auth()->check() && auth()->user()->can('post-edit');
    }
}
