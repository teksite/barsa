<?php

namespace Lareon\Modules\Academy\App\Http\Controllers\Ajax\Admin\Episodes;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Lareon\Modules\Academy\App\Http\Controllers\Controller;
use Lareon\Modules\Academy\App\Logic\EpisodeLogic;
use Lareon\Modules\Academy\App\Models\Episode;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Throwable;

class EpisodesSyncController extends Controller
{
    public function __construct(public EpisodeLogic $logic)
    {
    }

    public function check(Request $request)
    {
        $validated = $request->validate([
            'id' => ['required', 'string', 'exists:academy_episodes,id'],
        ]);

        try {
             $nextEpisode =$this->logic->findNext($request->id)->result;

            return response()->json([
                'message' => 'success',
                'result' => 'success',
                'status' => 200,
                'data' => [
                    'url' => $nextEpisode?->path() ?? null
                ]
            ], 200);

        } catch (ModelNotFoundException) {
            return response()->json([
                'message' => 'Episode not found',
                'result' => 'not found',
                'status' => 404,
                'data' => []
            ], 404);

        } catch (Throwable $e) {
            Log::error('EpisodesSyncController Error: ', ['error' => $e]);

            return response()->json([
                'message' => 'Server error',
                'result' => 'failed',
                'status' => 500,
                'data' => []
            ], 500);
        }
    }
}
