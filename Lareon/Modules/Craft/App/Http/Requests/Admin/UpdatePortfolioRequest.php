<?php

namespace Lareon\Modules\Craft\App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Lareon\Modules\Craft\App\Models\Portfolio;
use Lareon\Modules\Seo\App\Models\SeoModel;
use Lareon\Modules\Seo\App\Models\SeoSitemap;
use Lareon\Modules\Tag\App\Models\Tag;

class UpdatePortfolioRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return auth()->check() && auth()->user()->can('admin.portfolio.edit');
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return array_merge(Portfolio::rules(), Tag::rulesForModels(), SeoSitemap::rulesForModels(), SeoModel::rulesForModels(),
            ['slug' => ['required', 'string', 'max:255', Rule::unique('portfolios', 'slug')->ignore($this->portfolio->id)]],
        );
    }

    protected function prepareForValidation(): void
    {
        if (!$this->has('group_id') && $this->route('group')) {
            $group = $this->route('group');

            $this->merge([
                'group_id' => $group->id,
            ]);
        }
    }
}
