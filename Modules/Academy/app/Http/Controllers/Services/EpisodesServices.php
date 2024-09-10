<?php

namespace Modules\Academy\Http\Controllers\Services;

use Modules\Academy\Models\Course;
use Modules\Academy\Models\Episode;
use Modules\Main\Action\FetchServiceData;
use Modules\Main\Action\ServiceResult;
use Modules\Main\Action\ServiceWrapper;
use Modules\Main\Traits\Trash\HasTrash;


class EpisodesServices
{
    use HasTrash;

    const model = Episode::class;

    public function getAllEpisodes()
    {
        return app(ServiceWrapper::class)(function () {
            return app(FetchServiceData::class)(Episode::class, ['title']);
        });
    }


    public function registerEpisode(array $inputs, Course|null $course = null): ServiceResult
    {
        return app(ServiceWrapper::class)(function () use ($course, $inputs) {
            if ($course instanceof Course) {
                $episode = $course->episodes()->create($inputs);
            } else {
                $episode = Episode::query()->create($inputs);
            }

            if (isset($inputs['relative_episodes'])) $episode->relatedEpisodes()->attach($inputs['relative_episodes']);
            if (isset($inputs['relative_courses'])) $episode->relatedCourses()->attach($inputs['relative_courses']);

            $episode->saveTags($inputs['tags'] ?? null);
            $episode->saveSeo($inputs);

            return $episode;
        });
    }


    public function changeEpisode(array $inputs, Episode $episode, null|Course $course = null)
    {
        return app(ServiceWrapper::class)(function () use ($inputs, $episode, $course) {
            $episode->update($inputs);

            if (isset($inputs['relative_episodes'])) {
                $episode->relatedEpisodes()->sync($inputs['relative_episodes']);
            } else {
                $episode->relatedEpisodes()->detach();
            }
            if (isset($inputs['relative_courses'])) {
                $episode->relatedCourses()->sync($inputs['relative_courses']);
            } else {
                $episode->relatedCourses()->detach();
            }

            $episode->saveTags($inputs['tags'] ?? null);
            $episode->saveSeo($inputs);

            return $course;
        });
    }

    public function destroyEpisode(Episode $episode)
    {
        return app(ServiceWrapper::class)(fn() => $episode->delete());
    }


    public function getAllEpisodesByCourse(Course $course)
    {
        return app(ServiceWrapper::class)(function () use ($course) {
            return app(FetchServiceData::class)($course->episodes(), ['title']);
        });
    }


}
