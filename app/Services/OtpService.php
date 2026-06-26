<?php

namespace App\Services;

use App\Models\OtpCode;
use Illuminate\Support\Facades\Hash;

class OtpService
{
    public function generate(string $destination, string $purpose, string $channel = 'email'): string
    {
        $existingOtp = OtpCode::where('destination', $destination)
            ->where('purpose', $purpose)
            ->where('channel', $channel)
            ->whereNull('consumed_at')
            ->where('expires_at', '>', now())
            ->latest()
            ->first();

        // Si ya hay uno vigente, no generamos otro distinto
        if ($existingOtp) {
            // No podemos recuperar el código porque está hasheado.
            // Entonces devolvemos null y el controlador decide si bloquea o reenvía mensaje.
            return '__ACTIVE_OTP_EXISTS__';
        }

        $code = (string) random_int(100000, 999999);

        OtpCode::create([
            'channel' => $channel,
            'destination' => $destination,
            'code_hash' => Hash::make($code),
            'purpose' => $purpose,
            'attempts' => 0,
            'max_attempts' => 5,
            'expires_at' => now()->addMinutes(5),
            'ip' => request()->ip(),
            'user_agent' => request()->userAgent(),
        ]);

        return $code;
    }

    public function verify(string $destination, string $code, string $purpose, string $channel = 'email'): bool
    {
        $otp = OtpCode::where('destination', $destination)
            ->where('purpose', $purpose)
            ->where('channel', $channel)
            ->whereNull('consumed_at')
            ->latest()
            ->first();

        if (! $otp) {
            return false;
        }

        if (now()->greaterThan($otp->expires_at)) {
            return false;
        }

        if ($otp->attempts >= $otp->max_attempts) {
            return false;
        }

        if (! Hash::check($code, $otp->code_hash)) {
            $otp->increment('attempts');
            return false;
        }

        $otp->update([
            'consumed_at' => now(),
        ]);

        return true;
    }

    public function hasRecentSend(string $destination, string $purpose, string $channel = 'email', int $seconds = 60): bool
    {
        return OtpCode::where('destination', $destination)
            ->where('purpose', $purpose)
            ->where('channel', $channel)
            ->where('created_at', '>=', now()->subSeconds($seconds))
            ->exists();
    }

    public function countRecentRequests(string $destination, string $purpose, string $channel = 'email', int $minutes = 60): int
    {
        return OtpCode::where('destination', $destination)
            ->where('purpose', $purpose)
            ->where('channel', $channel)
            ->where('created_at', '>=', now()->subMinutes($minutes))
            ->count();
    }
}