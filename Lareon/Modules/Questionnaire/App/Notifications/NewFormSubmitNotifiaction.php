<?php

namespace Lareon\Modules\Questionnaire\App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class NewFormSubmitNotifiaction extends Notification
{
    use Queueable;

    /**
     * Create a new notification instance.
     */
    public function __construct(public array $content =[] , array|null $attachments=[])
    {
//        $this->queue = 'emails';
    }


    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        $subject=$this->content['subject'] ?? __('new form has been submitted in :site' ,['site'=>__(config('app.name'))]);
        return (new MailMessage)
            ->view('mails.formAnnouncement',['content' => $this->content])
            ->from('no-reply@barsasoft.com',$subject)
            ->subject($subject);

    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            //
        ];
    }
}
