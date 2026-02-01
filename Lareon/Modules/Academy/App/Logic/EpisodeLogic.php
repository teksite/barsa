<?php

namespace Lareon\Modules\Academy\App\Logic;

use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Cache;
use Lareon\Modules\Academy\App\Models\Chapter;
use Lareon\Modules\Academy\App\Models\Course;
use Lareon\Modules\Academy\App\Models\Episode;
use Teksite\Extralaravel\Traits\TrashMethods;
use Teksite\Handler\Actions\ServiceWrapper;
use Teksite\Handler\Services\FetchDataService;

class EpisodeLogic
{
    use TrashMethods;

    public function get(mixed $fetchData = [])
    {
        return app(ServiceWrapper::class)(function () use ($fetchData) {
            return app(FetchDataService::class)(Episode::class, ['title'], ...$fetchData);
        });
    }

    public function getByCourse(Course $course, mixed $fetchData = [])
    {
        return app(ServiceWrapper::class)(function () use ($fetchData, $course) {
            return app(FetchDataService::class)($course->episodes(), ['title'], ...$fetchData);
        });
    }


    public function register(array $inputs)
    {
        return app(ServiceWrapper::class)(function () use ($inputs) {
            $episode = Episode::query()->create(Arr::except($inputs, ['tag', 'meta', 'seo']));
            $episode->assignTags($inputs['tags'] ?? null);
            $episode->saveSeo($inputs['seo'] ?? []);
            Cache::forget('courses.groups');

            return $episode;
        });
    }

    public function registerByCourse(array $inputs, Course $course)
    {
        return app(ServiceWrapper::class)(function () use ($inputs, $course) {
            $inputs['order'] = $inputs['order'] ?? $course->episodes()->max('order') + 1;
            $episode = $course->episodes()->create(Arr::except($inputs, ['tag', 'meta', 'seo']));
            $episode->relatedCourses()->sync($inputs['related_courses'] ?? []);
            $episode->relatedEpisodes()->sync($inputs['related_episodes'] ?? []);
            $episode->assignTags($inputs['tags'] ?? null);
            $episode->saveSeo($inputs['seo'] ?? []);
            Cache::forget('courses.groups');

            return $episode;
        });
    }

    public function change(array $inputs, Episode $episode)
    {
        return app(ServiceWrapper::class)(function () use ($inputs, $episode) {
            $episode->update(Arr::except($inputs, ['tag', 'meta', 'seo']));
            $episode->relatedCourses()->sync($inputs['related_courses'] ?? []);
            $episode->relatedEpisodes()->sync($inputs['related_episodes'] ?? []);
            $episode->assignTags($inputs['tags'] ?? null);
            $episode->saveSeo($inputs['seo'] ?? []);
            Cache::forget('courses.groups');

            return $episode;
        });
    }

    public function delete(Episode $episode)
    {
        return app(ServiceWrapper::class)(function () use ($episode) {
            $episode->deactiveSeo();
            $episode->delete();
            Cache::forget('courses.groups');

        });
    }

    public function findNext(int $id)
    {
        return app(ServiceWrapper::class)(function () use ($id) {

            $episode = Episode::findOrFail($id);

            return Episode::query()
                ->where('course_id', $episode->course_id)
                ->where('order', '>', $episode->order)
                ->orderBy('order', 'ASC')
                ->first();
        });

    }

    protected function getModelClass(): string
    {
        return Episode::class;
    }


}

