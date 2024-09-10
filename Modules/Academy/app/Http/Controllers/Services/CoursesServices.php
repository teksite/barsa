<?php

namespace Modules\Academy\Http\Controllers\Services;

use Modules\Academy\Models\Chapter;
use Modules\Academy\Models\Course;
use Modules\Main\Action\FetchServiceData;
use Modules\Main\Action\ServiceResult;
use Modules\Main\Action\ServiceWrapper;
use Modules\Main\Traits\Trash\HasTrash;


class CoursesServices
{
    use HasTrash;

    const model = Course::class;

    public function getAllCourses()
    {
        return app(ServiceWrapper::class)(function () {
            return app(FetchServiceData::class)(Course::class, ['title']);
        });
    }

    public function registerCourse(array $inputs): ServiceResult
    {
        return app(ServiceWrapper::class)(function () use ($inputs) {
            $course = Course::query()->create($inputs);

            $newChapter = collect($inputs['chapters'])->map(fn($item) => ['title' => $item['title']])->toArray();
            $course->chapters()->createMany($newChapter);

            $course->saveTags($inputs['tags'] ?? null);
            $course->saveSeo($inputs);
            return $course;
        });
    }

    public function changeCourse(array $inputs, Course $course)
    {
        return app(ServiceWrapper::class)(function () use ($inputs, $course) {

            $this->removeUnwantedChapters($course, $inputs['chapters']);

            foreach ($inputs['chapters'] as $chapter) {
                if ($chapter['id'] === null) {
                    if ($chapter['title'] !== null) $course->chapters()->create(['title' => $chapter['title']]);
                } else {
                    $course->chapters()->find($chapter['id'])?->update(['title' => $chapter['title']]);
                }
            }

            $course->saveTags($inputs['tags'] ?? null);
            $course->saveSeo($inputs);
            return $course;
        });
    }

    public function destroyCourse(Course $course)
    {
        return app(ServiceWrapper::class)(fn() => $course->delete());
    }


    public function removeUnwantedChapters(Course $course, $newChapters): void
    {
        $preChapters = $course->chapters()->get(['id', 'title'])->toArray();

        $preIds = collect($preChapters)->pluck('id');
        $newIds = collect($newChapters)->pluck('id');

        $diffIds = $preIds->diff($newIds);

        if ($diffIds->isNotEmpty()) Chapter::query()->whereIn('id', $diffIds)->delete();
    }


}
