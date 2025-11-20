<?php

namespace Lareon\Modules\Academy\App\Http\Controllers\Web\Client\Episodes;

use Illuminate\Http\Request;
use Lareon\Modules\Academy\App\Enums\TypeEnum;
use Lareon\Modules\Academy\App\Http\Controllers\Controller;
use Lareon\Modules\Academy\App\Models\Course;
use Lareon\Modules\Academy\App\Models\Episode;
use Lareon\Modules\Seo\App\Logic\SeoGeneratorLogic;

class EpisodesController extends Controller
{
    public function show(Course $course, Episode $episode)
    {
        $seo = (new SeoGeneratorLogic())->generate($episode)->result;
        $status = $this->canWatch($course, $episode);
        return view('pages.academy.episodes.show', compact('course', 'episode', 'seo', 'status'));
    }

    private function canWatch(Course $course, Episode $episode) :array
    {
        if (!$episode->m3u8) {
            return [
                'canWatch' => false,
                'message' => __('the video is not available right now. Please try again later'),
            ];
        }
        if ($course->type === TypeEnum::PUBLIC || $episode->type === TypeEnum::PUBLIC) {
            return [
                'canWatch' => true,
                'message' => '',
            ];

        }

        $user = auth()->user();

        if (!$user) {
            return [
                'canWatch' => false,
                'message' => __('to watch this video, please :rule',
                    [
                        'rule' => __('<a class="font-bold regular-secondary" href=":login">:text</a>' ,[
                            'login'=>route('login'),
                            'text'=>__('log in to your account')
                        ])
                    ]
                ),
            ];
        }

        if ($course->type === TypeEnum::VIP && $user->hasCourse($course)) {
            return [
                'canWatch' => true,
                'message' => '',
            ];
        }

        return  [
            'canWatch' => false,
            'message' => __('you dont have access to this video') . ', ' .__('you can call support crew'),
        ];


    }
}
