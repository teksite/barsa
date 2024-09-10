<?php

namespace Modules\Comment\Listeners;

use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Notification;
use Modules\Announcement\Models\Announcement;
use Modules\Comment\Events\NewCommentRegisteredEvent;
use Modules\Main\Jobs\AdminEmailNotificationJob;
use Modules\Main\Notifications\EmailNotification;

class NewCommentRegisteredListener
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
    public function handle(NewCommentRegisteredEvent $event): void
    {
        $comment = $event->comment;
        $subject = __('a new comment is submitted');
        $message = [
            __("a new comment is submitted in :page of :site, please check and confirm it if it is has your rules. the message details are as below",['page'=>$comment->model->title , 'site'=>config('app.name')]),
            $comment->model->title . ' : '. $comment->model->path(),
            __('author') . ' : '. $comment->name,
            __('email') . ' : '. $comment->email,
            __('message') .' : ' .$comment->message
        ];
        $action = [__('check it'), route('admin.comments.edit', $comment)];

        Notification::route('email','zb.sina@gmail.com')->notify(new EmailNotification($subject,$message,$action ));
        $announcement = Announcement::query()->create([
            'title' => $subject,
            'message' => implode(PHP_EOL,$message),
            'creator'=>null,
            'details'=>['user'=>["1"]]
        ]);
        $announcement->users()->attach(1);

    }
}
