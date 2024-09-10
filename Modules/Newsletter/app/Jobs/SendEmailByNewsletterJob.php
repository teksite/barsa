<?php

namespace Modules\Newsletter\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Queue\Middleware\SkipIfBatchCancelled;
use Illuminate\Queue\SerializesModels;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Bus\Batchable;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Notification;
use Modules\Newsletter\Models\Newsletter;
use Modules\Newsletter\Notifications\EmailNewsletterNotification;


class SendEmailByNewsletterJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels, Batchable;

    public int $maxExceptions = 5;
    public int $tries = 5;

    public function backoff(): array
    {
        $backoff = [60];
        $tries = $this->tries;
        for ($i = 1; $i <= $tries; $i++) {
            $backoff[] = $i * 360;
        }
        return $backoff;

    }

    public function __construct(public string $emails ,public string $title , public string $content)
    {
        $this->onQueue('notification');
    }

    public function middleware(): array
    {
        return [new SkipIfBatchCancelled];
    }

    public function handle(): void
    {
        sleep(30);
        Notification::route('mail', $this->emails)->notify(new EmailNewsletterNotification($this->title ,$this->content));
    }


    public function failed(\Throwable $exception)
    {
        Log::driver('info')->info($exception->getMessage());

    }
}
