<?php
namespace Lareon\Modules\Employment\App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Lareon\Modules\Employment\App\Models\Vacancy;
use Lareon\Modules\Seo\App\Models\SeoModel;
use Lareon\Modules\Tag\App\Models\Tag;

class UpdateVacancyRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return auth()->check() && auth()->user()->can('admin.vacancy.edit');
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return array_merge(Vacancy::rules(), Tag::rulesForModels(),SeoModel::rulesForModels() ,[
            'title' => ['required','string','max:255',Rule::unique('vacancies' ,'title')->ignore($this->vacancy->id)],
        ]);

    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'advantages'  => $this->has('advantages') ? $this->input('advantages') : null,
            'requirements'=> $this->has('requirements') ? $this->input('requirements') : null,
        ]);
    }

}
