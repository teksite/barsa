<?php

namespace Lareon\Modules\Academy\App\Logic;

use Illuminate\Support\Arr;
use Lareon\Modules\Academy\App\Models\Chapter;
use Lareon\Modules\Academy\App\Models\Course;
use Teksite\Extralaravel\Traits\TrashMethods;
use Teksite\Handler\Actions\ServiceWrapper;
use Teksite\Handler\Services\FetchDataService;

class CourseLogic
{
    use TrashMethods;

    public function get(mixed $fetchData = [])
    {
        return app(ServiceWrapper::class)(function () use ($fetchData) {
            return app(FetchDataService::class)(Course::class, ['title'], ...$fetchData);
        });
    }

    public function register(array $inputs)
    {
        return app(ServiceWrapper::class)(function () use ($inputs) {
            $inputs['order'] = Course::query()->max('order') + 1;
            $course = Course::query()->create(Arr::except($inputs, ['tag', 'meta', 'seo']));
            $course->assignTags($inputs['tags'] ?? null);
            $course->saveSeo($inputs['seo'] ?? []);

            $this->syncChapters($course, $inputs['chapters'] ?? []);

            return $course;
        });
    }

    public function change(array $inputs, Course $course)
    {

        return app(ServiceWrapper::class)(function () use ($inputs, $course) {
            $course->update(Arr::except($inputs, ['tag', 'meta', 'seo']));
            $course->assignTags($inputs['tags'] ?? null);
            $course->saveSeo($inputs['seo'] ?? []);

            $this->syncChapters($course, $inputs['chapters'] ?? []);


            return $course;
        });
    }

    public function delete(Course $course)
    {
        return app(ServiceWrapper::class)(function () use ($course) {
            $course->deactiveSeo();
            $course->delete();
        });
    }

    protected function getModelClass(): string
    {
        return Course::class;
    }


    /**
     * Sync chapters: create, update, delete
     */
    protected function syncChapters(Course $course, array $chapters): void
    {
        $existingIds = $course->chapters()->pluck('id')->toArray();
        $incomingIds = collect($chapters)->pluck('id')->filter()->toArray();

        $idsToDelete = array_diff($existingIds, $incomingIds);
        if (!empty($idsToDelete)) {
            Chapter::query()->whereIn('id', $idsToDelete)->delete();
        }

        foreach ($chapters as $chapter) {
            $title = trim($chapter ?? '');

            if ($title == '') continue;

            if (empty($chapter['id'])) {
                $course->chapters()->create(['title' => $title]);
            } else {
                $course->chapters()->where('id', $chapter['id'])->update(['title' => $title]);
            }
        }
    }

}

