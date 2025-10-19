<?php
namespace Lareon\Modules\Academy\App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Lareon\Modules\Academy\App\Models\Course;
use Lareon\Modules\Academy\App\Models\Episode;
use Lareon\Modules\Seo\App\Models\SeoModel;
use Lareon\Modules\Seo\App\Models\SeoSitemap;
use Lareon\Modules\Tag\App\Models\Tag;

class UpdateEpisodeRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return auth()->check() && auth()->user()->can('admin.course.edit');
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return array_merge(Episode::rulesForCourse(), Tag::rulesForModels()  ,SeoSitemap::rulesForModels() , SeoModel::rulesForModels(), [
            'slug' => ['required','string','max:255',Rule::unique('academy_episodes' ,'slug')->ignore($this->episode->id)],
        ]);
    }
}
