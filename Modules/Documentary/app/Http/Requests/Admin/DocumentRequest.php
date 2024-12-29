<?php

namespace Modules\Documentary\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Modules\Main\Enums\PublishStatusEnum;

class DocumentRequest extends FormRequest
{
    public function rules(): array
    {

        if (request()->method() == 'POST') {
            return $this->defaultRules();

        } elseif (request()->method() == 'PATCH' || request()->method() == 'PUT') {

            return array_merge($this->defaultRules(),
                [
                    'slug' => ['required', 'string', Rule::unique('documents', 'slug')->ignore($this->document->id)],
                    'order' => 'required',

                ]
            );
        }
        return [
            'nodata' => 'required|string|min:3|max:100|regex:/^[a-z0-9]+$/i',
        ];
    }


    public function authorize(): bool
    {
        if (request()->method() == 'POST') {
            return auth()->check() && auth()->user()->can("post-create");
        } elseif (request()->method() == 'PATCH' || request()->method() == 'PUT') {
            return auth()->check() && auth()->user()->can("post-edit");
        }
        return false;
    }

    public function defaultRules(): array
    {
        return [
            'title' => 'required|string',
            'body' => 'nullable',
            'featured_image' => 'nullable',
            'category_id' => 'required|exists:document_categories,id',
            'link_text' => 'nullable|string',
            'link_url' => 'nullable|string',

            'seo'=>'nullable|array',
            'seo.meta' => 'nullable|array',
            'seo.schema' => 'nullable|array',
            'seo.sitemap' => 'nullable|array',

            'tags' => 'nullable|array',

            'slug' => 'required|string|unique:documents,slug',
        ];
    }
}
