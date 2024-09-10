<?php

namespace Modules\Academy\Http\Controllers\Web\Client\Episodes;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\Support\Facades\Storage;
use Modules\Academy\Models\Course;
use Modules\Academy\Models\Episode;

class DownloadsController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return [
            new Middleware('can:	client-episode-download' , only:['downloadVideo']),
        ];
    }

    public function downloadVideo(Course $course, Episode $episode)
    {
        if (auth()->check() && auth()->user()->hasCourse($course)) {
            return redirect($episode->downloadable);
        }
        abort('404');
    }

    public function downloadFile(Course $course, Episode $episode)
    {
        if (auth()->check() && auth()->user()->hasCourse($course)) {
            return Storage::download(request()->path);
        }
        abort('404');
    }
}
