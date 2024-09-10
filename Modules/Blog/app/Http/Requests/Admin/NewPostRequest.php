<?php

namespace Modules\Blog\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Modules\Main\Enums\PublishStatusEnum;

class NewPostRequest extends FormRequest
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
            'categories'=>'required|array',
            'categories.*'=>'required|exists:categories,id',
            'status' => ['required',Rule::in(array_column(PublishStatusEnum::cases(), 'value'))],
            'meta'=>'nullable|array',
            'schema'=>'nullable|array',
            'sitemap'=>'nullable|array',
            'tags'=>'nullable|array',
            'pinned'=>'boolean',


            'template'=>'nullable|string',
            'slug' => 'required|string|unique:posts,slug',
        ];
    }

    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return auth()->check() && auth()->user()->can('post-create');
    }
}
