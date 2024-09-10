<?php

namespace Modules\Form\Listeners;


use Modules\Form\Events\NewFormIsSubmittedEvent;
use Modules\Main\Jobs\AdminEmailNotificationJob;


class NewFormIsSubmittedListener
{

    public function __construct()
    {
        //
    }

    public function handle(NewFormIsSubmittedEvent $event): void
    {
        $form = $event->form;
        $receive = $event->receive;

        $toEmails = $form->emails;
        $subject = __('a new form is submitted');
        $message = [
            __("a new form  is submitted, the form is :title in", ['title' => $form->title]),
            __('url') . ':',
            $receive->url,
        ];
        $action = [__('check it'), route('admin.forms.receives.edit', [$form, $receive])];
        $details = $receive->data->toArray();

        $dataMessage = [__('submitted data are') . ":"];
        foreach ($details as $key => $value) {
            $data=is_array($value) ?  implode(' , ' ,  $value) : $value;
            $dataMessage[] = $key . ': ' . $data;
        }

        $i=1;
        foreach ($toEmails as $email) {
            AdminEmailNotificationJob::dispatch($email, $subject, $message, $action, $dataMessage)->delay(now()->addSeconds($i * 30));
            $i++;
        }
    }
}
