<?php

namespace App\Services;

use App\Mail\CustomerOtpMail;
use Illuminate\Support\Facades\Mail;

class OtpChannelService
{
    public function __construct(
        protected BrevoSmsService $brevoSmsService
    ) {
    }

    public function send(string $channel, string $destination, string $code): void
    {
        if ($channel === 'email') {
            Mail::to($destination)->send(new CustomerOtpMail($code));
            return;
        }

        if ($channel === 'sms') {
            $this->brevoSmsService->sendOtp($destination, $code);
            return;
        }

        throw new \InvalidArgumentException('Canal no soportado.');
    }
}