<?php

namespace Modules\Announcement\Http\Controllers\Web\Admin\Announcements;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Modules\Announcement\Http\Controllers\Services\AnnouncementsServices;
use Modules\Announcement\Http\Requests\Admin\NewAnnouncementRequest;
use Modules\Announcement\Models\Announcement;
use Modules\Main\Services\Facade\WebResponse;

class AnnouncementsController extends Controller implements HasMiddleware
{
    public function __construct(public AnnouncementsServices $announcementsServices)
    {

    }

    public static function middleware(): array
    {
        return [
            new Middleware('can:announcement-read'),
            new Middleware('can:announcement-create', only: ['create', 'store']),
            new Middleware('can:announcement-edit', only: ['edit', 'update']),
            new Middleware('can:announcement-delete', only: ['destroy']),
        ];
    }

    public function index()
    {

        $results = $this->announcementsServices->getAllAnnouncements();
        $announcements = $results->data;
        return view('announcement::pages.admin.announcements.index', compact('announcements'));
    }


    public function create()
    {
        return view('announcement::pages.admin.announcements.create');
    }


    public function store(NewAnnouncementRequest $request): RedirectResponse
    {
        $result = $this->announcementsServices->registerAnnouncement($request->validated());
        return WebResponse::byResult($result, 'admin.announcements.index')->go();
    }


    public function show(Announcement $announcement)
    {
        return view('announcement::pages.admin.announcements.show', compact('announcement'));
    }


    public function edit(Announcement $announcement)
    {
        abort(404);
    }


    public function update(Request $request, Announcement $announcement): RedirectResponse
    {
      //  $result = $this->permissionsServices->changePermission($request->validated(), $permission);
      //  return WebResponse::redirect()->byResult($result, 'admin.permissions.edit')->routeParams($result->data)->go();
    }


    public function destroy(Announcement $announcement)
    {
        $result = $this->announcementsServices->destroyAnnouncement($announcement);
        return WebResponse::redirect()->byResult($result, 'admin.announcements.index')->go();
    }
}
