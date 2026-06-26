<?php

namespace App\Mail;

use Illuminate\Mail\Mailable;

class CustomerOtpMail extends Mailable
{
    public string $code;

    public function __construct(string $code)
    {
        $this->code = $code;
    }

    public function build()
    {
        return $this->subject('Tu código de verificación - Shiloh')
            ->view('emails.customer-otp');
    }
}