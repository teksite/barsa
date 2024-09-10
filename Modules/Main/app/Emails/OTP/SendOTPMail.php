<?php

namespace Modules\Main\Emails\OTP;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use Illuminate\Contracts\Queue\ShouldQueue;
use Modules\Main\Models\OneTimePassword;

class SendOTPMail extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * Create a new message instance.
     */
    public function __construct(public OneTimePassword $code)
    {
        //
    }


    /**
     * Build the message.
     */
    public function build(): self
    {
        return $this->view('main::emails.otp-mail');
    }
}
