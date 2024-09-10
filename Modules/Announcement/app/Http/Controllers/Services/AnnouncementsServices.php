<?php

namespace Modules\Announcement\Http\Controllers\Services;

use App\Models\User;
use Illuminate\Bus\Batch;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Bus;
use Illuminate\Support\Facades\Log;
use Modules\Announcement\Models\Announcement;
use Modules\Main\Action\FetchServiceData;
use Modules\Main\Action\ServiceResult;
use Modules\Main\Action\ServiceWrapper;
use Modules\Main\Jobs\Notification\UsersEmailNotificationJob;
use Modules\Main\Jobs\Notification\UsersSmsNotificationJob;
use Modules\Main\Jobs\Notification\UsersTelegramNotificationJob;
use Modules\Main\Models\Role;


class AnnouncementsServices
{
    //use HasTrash;
    //const model = Module::class;

    public function getAllAnnouncements()
    {
        return app(ServiceWrapper::class)(function () {
            return app(FetchServiceData::class)(Announcement::class, ['title']);
        });
    }

    public function registerAnnouncement(array $inputs): ServiceResult
    {
        return app(ServiceWrapper::class)(function () use ($inputs) {

            $targets=collect([]);

            if (isset($inputs['roles'])) {
                $role = Role::query()->find($inputs['roles'][0]);
                if ($role) {
                    $targets=$role->users;
                }
            }
            if (isset($inputs['users'])) {
                foreach ($inputs['users'] as $userId) {
                    $targets->push(User::find($userId));
                }
            }
            $targetUsers= $targets->unique() ;

            $inputs['creator_id'] = auth()->id();
            $inputs['pinned'] = isset($inputs['pinned']);
            $inputs['details'] = [
                'creator' => [
                    'id' => auth()->id(),
                    'name' => auth()->user()->name,
                    'email' => auth()->user()->email,
                    'phone' => auth()->user()->phone,
                ],
                'routes' => [
                    $inputs['routes']
                ],
                'roles' => $inputs['roles'] ?? '-',
                'role_users' => $targetUsers->count() ?$targetUsers->pluck('id')->toArray() : '-',
                'users' => $inputs['users'] ?? '-'
            ];
            $announcement = Announcement::query()->create(Arr::except($inputs, ['routes', 'roles', 'users']));

            $announcement->users()->attach($targetUsers->pluck('id')->toArray());

            if (in_array('email', $inputs['routes'])) $this->byEmails($targets, $inputs);

            if (in_array('sms', $inputs['routes'])) $this->bySMS($targets, $inputs);

            if (in_array('telegram', $inputs['routes'])) $this->byTelegram($targets, $inputs);

            return $announcement;
        });
    }

    public function destroyAnnouncement(Announcement $announcement)
    {
        return app(ServiceWrapper::class)(fn() => $announcement->delete());
    }


    #TODO add sms and telegram
    private function byEmails(mixed $targets, array $inputs): void
    {
        $jobBatch = collect([]);

        foreach ($targets as $target) {
            $jobBatch->push(new UsersEmailNotificationJob($target, $inputs['title'], $inputs['message']));
        }

        Bus::batch($jobBatch)->catch(function (\Throwable $exception) {
            Log::error($exception->getMessage());
        })->onQueue('notification')->before(function (Batch $batch) {
            // The batch has been created but no jobs have been added...
        })->progress(function (Batch $batch) {
            // A single job has completed successfully...
        })->then(function (Batch $batch) {
            // All jobs completed successfully...
        })->catch(function (Batch $batch, \Throwable $e) {
            // First batch job failure detected...
        })->finally(function (Batch $batch) {
            // The batch has finished executing...
        })->name('announcement')->dispatch();
    }
    private function bySMS(mixed $targets, array $inputs): void
    {
        $jobBatch = collect([]);

        foreach ($targets as $target) {
            $jobBatch->push(new UsersSmsNotificationJob($target, $inputs['title'], $inputs['message']));
        }

        Bus::batch($jobBatch)->catch(function (\Throwable $exception) {
            Log::error($exception->getMessage());
        })->onQueue('notification')->before(function (Batch $batch) {
            // The batch has been created but no jobs have been added...
        })->progress(function (Batch $batch) {
            // A single job has completed successfully...
        })->then(function (Batch $batch) {
            // All jobs completed successfully...
        })->catch(function (Batch $batch, \Throwable $e) {
            // First batch job failure detected...
        })->finally(function (Batch $batch) {
            // The batch has finished executing...
        })->name('announcement')->dispatch();
    }
    private function byTelegram(mixed $targets, array $inputs): void
    {
        $jobBatch = collect([]);

        foreach ($targets as $target) {
            $jobBatch->push(new UsersTelegramNotificationJob($target, $inputs['title'], $inputs['message']));
        }


        Bus::batch($jobBatch)->catch(function (\Throwable $exception) {
            Log::error($exception->getMessage());
        })->onQueue('notification')->before(function (Batch $batch) {
            // The batch has been created but no jobs have been added...
        })->progress(function (Batch $batch) {
            // A single job has completed successfully...
        })->then(function (Batch $batch) {
            // All jobs completed successfully...
        })->catch(function (Batch $batch, \Throwable $e) {
            // First batch job failure detected...
        })->finally(function (Batch $batch) {
            // The batch has finished executing...
        })->name('announcement')->dispatch();
    }


}
