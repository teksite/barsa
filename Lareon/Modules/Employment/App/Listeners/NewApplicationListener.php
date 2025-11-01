<?php

namespace Lareon\Modules\Employment\App\Listeners;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Mail;
use Lareon\Modules\Employment\App\Events\NewApplicationEvent;
use Lareon\Modules\Employment\App\Mail\ReceivedAnnouncementMail;
use Lareon\Modules\Employment\App\Models\VacancyApplication;

class NewApplicationListener
{

    private const QUEUE_NAME = 'emails';

    /**
     * Create the event listener.
     */
    public function __construct()
    {

    }

    /**
     * Handle the event.
     */
    public function handle(NewApplicationEvent $event): void
    {
        $application = $event->application;
        $toEmails = [
            'hr@barsasoft.com',
            'sina.zangiband@gmail.com'
        ];

        $this->sendEmailsToAdmins($toEmails, $application);
    }

    public function sendEmailsToAdmins(array $emails, VacancyApplication $application): void
    {

        $subject = __('job application') . ' - ' . $application->vacancy_title . ' - ' . __(config('app.name'));
        $heading = "#" . __('hi');

        $introduction = [
            __("a new job opportunity (:title) request has been submitted,", ['title' => $application->vacancy_title]),
            __('please review it and notify the job applicant about their submission'),
        ];
        $action = [
            'title' => __('check it'),
            'url' => route('admin.employments.applications.edit', $application),
        ];

        $explanation = $this->generateTableDataForEmail($application->toArray());

        $content = [
            'subject' => $subject,
            'heading' => $heading,
            'introduction' => $introduction,
            'action' => $action,
            'explanation' => $explanation,
        ];

         $mail = new ReceivedAnnouncementMail($content);
        $mail->onQueue(self::QUEUE_NAME);

        foreach ($emails as $email) {
            Mail::to($email)->queue($mail);
        }


    }


    public function generateTableDataForEmail(array $details): string
    {
        $tableRows = '';
        $isEvenRow = true;

        foreach ($details as $key => $value) {
            if (in_array($key ,['formpot','vacancy_id' ,'id','updated_at','created_at','ip_address'])) continue;

            $rowStyle = $isEvenRow
                ? 'background:#9cb9d9;border-bottom:1px solid #fff'
                : 'background:#fff;border-bottom:1px solid #fff';

            $data = is_array($value) ? implode(', ', $value) : e($value);
            $data =$key ==='file' ? url($data) : $data;
            $label = __(e($key));
            $tableRows .= "<tr style='{$rowStyle}'><th style='padding:12px'>{$label}</th><td style='padding:12px'>{$data}</td></tr>";

            $isEvenRow = !$isEvenRow;
        }
        return "<table style='width:100%;border:1px solid #ccc'><tbody>{$tableRows}</tbody></table>";
    }
}
