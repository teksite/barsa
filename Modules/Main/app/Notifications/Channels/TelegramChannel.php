<?php

namespace Modules\Main\Notifications\Channels;

use Illuminate\Notifications\Notification;

class TelegramChannel
{
    public function send(object|int $notifiable, Notification $notification): void
    {

    }
}
