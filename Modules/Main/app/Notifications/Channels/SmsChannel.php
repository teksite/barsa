<?php

namespace Modules\Main\Notifications\Channels;

use Illuminate\Notifications\Notification;

class SmsChannel
{
    public function send(object|int $notifiable, Notification $notification): void
    {

    }
}
