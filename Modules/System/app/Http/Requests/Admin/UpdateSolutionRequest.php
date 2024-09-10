<?php

namespace Modules\System\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Modules\Main\Enums\PublishStatusEnum;

class UpdateSolutionRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            'title'=>'required|string',
            'slug'=>['required','string',Rule::unique('solutions','slug')->ignore($this->solution->id)],
            'introduction'=>'nullable|string',
            'body'=>'nullable|string',
            'excerpt'=>'nullable|string',
            'video'=>'nullable|string',
            'featured_image'=>'nullable|string',
            'icon'=>'nullable|string',
            'motto'=>'nullable|string',
            'gallery'=>'nullable|array',
            'gallery.*'=>'nullable|string',
            'category_id'=>'nullable|sometimes|exists:categories,id',
            'catalog_id'=>'nullable|sometimes|exists:catalogs,id',
            'article_id'=>'nullable|sometimes|exists:articles,id',
            'faq' => 'nullable|array',

            'benefits'=>'nullable|array',
            'properties'=>'nullable|array',
            'features'=>'nullable|array',

            'customers'=>'nullable|array',
            'customers.*'=>'sometimes|exists:customers,id',
            'template'=>'nullable|string',

            'meta'=>'nullable|array',
            'schema'=>'nullable|array',
            'sitemap'=>'nullable|array',
            'tags'=>'nullable|array',
            'status' => ['required',Rule::in(array_column(PublishStatusEnum::cases(), 'value'))],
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
