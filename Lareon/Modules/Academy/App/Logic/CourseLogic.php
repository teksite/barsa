<?php

namespace Lareon\Modules\Academy\App\Logic;

use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Cache;
use Lareon\CMS\App\Models\User;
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

    public function ownedByUser(User|null $user = null ,mixed $fetchData = [])
    {
        return app(ServiceWrapper::class)(function () use ($user ,$fetchData) {
            $user ??= auth()->user();
            return auth()->user()->ownedCourses();
        });
    }

    public function register(array $inputs)
    {
        return app(ServiceWrapper::class)(function () use ($inputs) {
            $inputs['order'] = Course::query()->max('order') + 1;
            $course = Course::query()->create(Arr::except($inputs, ['tag', 'meta', 'seo']));
            $course->assignTags($inputs['tags'] ?? null);
//            $course->saveSeo($inputs['seo'] ?? []);

            $this->syncChapters($course, $inputs['chapters'] ?? []);
            Cache::forget('courses.groups');

            return $course;
        });
    }

    public function change(array $inputs, Course $course)
    {
        return app(ServiceWrapper::class)(function () use ($inputs, $course) {
            $course->update(Arr::except($inputs, ['tag', 'meta', 'seo']));
            $course->assignTags($inputs['tags'] ?? null);
//            $course->saveSeo($inputs['seo'] ?? []);

            $this->syncChapters($course, $inputs['chapters'] ?? []);

            Cache::forget('courses.groups');

            return $course;
        });
    }

    public function delete(Course $course)
    {
        return app(ServiceWrapper::class)(function () use ($course) {
//            $course->deactiveSeo();
            $course->delete();
            Cache::forget('courses.groups');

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
        $incomingIds = array_keys($chapters['ids'] ?? []);


        $idsToDelete = array_diff($existingIds, $incomingIds);

        if (!empty($idsToDelete)) {
            Chapter::query()->whereIn('id', $idsToDelete)->delete();
        }


        if (count($chapters['ids'] ?? []) == 0 || count($chapters['new']?? []) == 0) {
            $chapters['new'][] = __('chapter 1');
        }
        foreach ($chapters['ids'] ?? [] as $id => $title) {
            $title = trim($title);
            if ($title != '') {
                $course->chapters()->where('id', $id)->update(['title' => $title]);
            }
        }
        foreach ($chapters['new'] ?? [] as $key => $title) {
            $title = trim($title);
            if ($title != '') {
                $course->chapters()->create(['title' => $title]);
            }
        }
    }

}

