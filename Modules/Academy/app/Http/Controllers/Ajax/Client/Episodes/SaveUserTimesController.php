<?php

namespace Modules\Academy\Http\Controllers\Ajax\Client\Episodes;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Modules\Academy\Http\Controllers\Services\SaveUserTimeServices;
use Modules\Academy\Http\Requests\Client\SaveUserTimeRequest;
use Modules\Academy\Models\Course;
use Modules\Academy\Models\Episode;
use Modules\Main\Services\Facade\apiResponse;

class SaveUserTimesController extends Controller
{
    public function __construct(public SaveUserTimeServices $service)
    {
    }

    public function saveTime(SaveUserTimeRequest $request, Course $course, Episode $episode)
    {
        $data = $request->validated();

        $user = auth()->id();

        $episode->views()->syncWithoutDetaching([$user => [
            'stance' => request()->status,
            'time' => request()->time,
        ]]);

        $nextUrl = false;

        if ($data['status'] == 'ended') {
            $nextEpisode = Episode::where('order', $episode->order + 1)->where('course_id', $episode->course_id)->first();
            if ($nextEpisode) $nextUrl = $nextEpisode->path();
        }


        return response()->json([
            'message' => 'data saved',
            'status' => '200',
            'data' => [],
            'nextUrl' => $nextUrl
        ])->setStatusCode(200);


    }
}
