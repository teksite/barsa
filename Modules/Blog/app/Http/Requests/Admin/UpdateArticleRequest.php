<?php

namespace Modules\Blog\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateArticleRequest extends FormRequest
{

    public function rules(): array
    {
        return [
            'title' => ['required','string',Rule::unique('articles','title')->ignore($this->article->id)],
            'excerpt' => 'nullable|string',
            'body' => 'nullable',
        ];
    }

    public function authorize(): bool
    {
        return auth()->check() && auth()->user()->can('post-edit');
    }
}
