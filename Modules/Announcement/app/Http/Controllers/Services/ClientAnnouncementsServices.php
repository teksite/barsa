<?php

namespace Modules\Announcement\Http\Controllers\Services;

use Carbon\Carbon;
use Modules\Announcement\Models\Announcement;
use Modules\Main\Action\FetchServiceData;
use Modules\Main\Action\ServiceResult;
use Modules\Main\Action\ServiceWrapper;
use Modules\Main\Traits\Trash\HasTrash;


class ClientAnnouncementsServices
{
    //use HasTrash;
    //const model = Module::class;

    public function getAllAnnouncements()
    {
        return app(ServiceWrapper::class)(function () {
            $user = auth()->user();
            $pinnedAnnouncements = $user->announcements()->where('pinned', true)->orderByPivot('read_at', 'asc')->latest()->get();

            $announcements = $user->announcements();

            if (isset(request()->status)) {
                if (request()->status == 'seen') {
                    $announcements = $announcements->wherePivotNotNull('read_at');
                } elseif (request()->status == 'unseen') {
                    $announcements = $announcements->wherePivotNull('read_at');
                }
            }
            $announcements = $announcements->latest()->take(10)->get();

            return ['pinned' => $pinnedAnnouncements, 'all' => $announcements];
        });
    }


    public function markAsRead(Announcement $announcement)
    {
        $this->markAnnouncementAsRead($announcement);

    }

    public function markAllAsRead(array $announcements = ['*'])
    {
        return app(ServiceWrapper::class)(function () use ($announcements) {
            if ($announcements == ['*']) {
                auth()->user()->announcements->map(function ($announce) {
                    $this->markAnnouncementAsRead($announce);
                });
            } else {
                Announcement::query()->whereIn('id', $announcements)->get()->map(function ($announce) {
                    $this->markAnnouncementAsRead($announce);
                });
            }
        });

    }


    private function markAnnouncementAsRead(Announcement $announcement)
    {
        if ($announcement->user()->pivot->read_at == null) auth()->user()->announcements()->updateExistingPivot($announcement->id, ['read_at' => Carbon::now()]);

    }


}
