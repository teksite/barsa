<?php
namespace Lareon\Modules\System\App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Lareon\CMS\App\Models\MetaModel;
use Lareon\Modules\Seo\App\Models\SeoModel;
use Lareon\Modules\Seo\App\Models\SeoSitemap;
use Lareon\Modules\System\App\Models\PlatformPage;
use Lareon\Modules\Tag\App\Models\Tag;

class NewPlatformPageRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return auth()->check() && auth()->user()->can('admin.software.create');
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return array_merge(PlatformPage::rules(), Tag::rulesForModels(), SeoSitemap::rulesForModels(), SeoModel::rulesForModels());
    }
}
