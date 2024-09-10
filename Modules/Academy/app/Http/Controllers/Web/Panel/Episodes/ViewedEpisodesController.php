<?php

namespace Modules\Academy\Http\Controllers\Web\Panel\Episodes;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class ViewedEpisodesController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $episodes = $user->episodeViews()->paginate(20);
        return view('academy::pages.panel.viewed.index', compact('episodes'));

    }
}
