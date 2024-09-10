<?php

namespace Modules\Announcement\Http\Controllers\Web\Panel\Announcements;

use App\Http\Controllers\Controller;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Modules\Announcement\Http\Controllers\Services\AnnouncementsServices;
use Modules\Announcement\Http\Controllers\Services\ClientAnnouncementsServices;
use Modules\Announcement\Models\Announcement;
use Modules\Main\Services\Facade\WebResponse;

class AnnouncementsController extends Controller implements HasMiddleware
{
    public function __construct(public ClientAnnouncementsServices $announcementsServices)
    {

    }

    public static function middleware(): array
    {
        return [
            new Middleware('can:client-announcement-read'),

        ];
    }

    public function index()
    {
        $result = $this->announcementsServices->getAllAnnouncements();
        $pinnedAnnouncements = $result->data['pinned'];
        $announcements = $result->data['all'];

        return view('announcement::pages.panel.announcements.index', compact('pinnedAnnouncements', 'announcements'));
    }


    public function show(Announcement $announcement)
    {
        $this->announcementsServices->markAsRead($announcement);
        return view('announcement::pages.panel.announcements.show', compact('announcement'));
    }



    public function readall(Request $request)
    {
        $result = $this->announcementsServices->markAllAsRead();
        return WebResponse::byResult($result ,successMessage: 'panel.success.process')->go();
    }
}
