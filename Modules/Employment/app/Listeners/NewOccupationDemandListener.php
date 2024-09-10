<?php

namespace Modules\Employment\Listeners;

use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Modules\Employment\Events\NewOccupationDemandEvent;
use Modules\Main\Jobs\AdminEmailNotificationJob;

class NewOccupationDemandListener
{
    /**
     * Create the event listener.
     */
    public function __construct()
    {
        //
    }

    /**
     * Handle the event.
     */
    public function handle(NewOccupationDemandEvent $event): void
    {
        $demand = $event->demand;

        $subject = __('a new occupation demand is submitted');
        $message = [
            __("a new occupation demand is submitted based on requirements of :title", ['title' => $demand->job_title]),
        ];
        $action = [__('check it'), route('admin.occupations.demands.edit', $demand)];
        $details = $demand->toArray();

        $dataMessage = [__('details') . ":"];
        foreach ($details as $key => $value) {
            $dataMessage[] = $key . ': ' . $value;
        }

        $i=1;
        foreach (config('employment.demand_notify.emails') as $email) {
            AdminEmailNotificationJob::dispatch($email, $subject, $message, $action, $dataMessage)->delay(now()->addSeconds($i * 30));
            $i++;
        }
    }
}
