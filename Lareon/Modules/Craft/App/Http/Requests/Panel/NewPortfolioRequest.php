<?php

namespace Lareon\Modules\Craft\App\Http\Requests\Panel;

use Illuminate\Foundation\Http\FormRequest;
use Lareon\Modules\Craft\App\Models\Portfolio;
use Lareon\Modules\Seo\App\Models\SeoModel;
use Lareon\Modules\Seo\App\Models\SeoSitemap;
use Lareon\Modules\Tag\App\Models\Tag;

class NewPortfolioRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return auth()->check() && auth()->user()->can('panel.portfolio.create');
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return array_merge(Portfolio::rules(), Tag::rulesForModels(), SeoSitemap::rulesForModels(), SeoModel::rulesForModels(),
            ['user_id' => 'prohibited']
        );

    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'user_id' => auth()->id(),
        ]);
    }
}
