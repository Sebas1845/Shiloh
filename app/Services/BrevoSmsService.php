<?php

namespace App\Services;

use Brevo\Brevo;
use Brevo\TransactionalSms\TransactionalSmsClient;
use Brevo\Types\SendTransacSms;
use Throwable;

class BrevoSmsService
{
    protected TransactionalSmsClient $api;

    public function __construct()
    {
        $apiKey = config('services.brevo.api_key');

        if (! $apiKey) {
            throw new \RuntimeException('BREVO_API_KEY no está configurada.');
        }

        $brevo = new Brevo($apiKey);

        $this->api = $brevo->transactionalSms;
    }

    public function sendOtp(string $phone, string $code): array
    {
        $normalizedPhone = $this->normalizePhone($phone);

        $sms = new SendTransacSms([
            'sender' => config('services.brevo.sms_sender', 'Shiloh'),
            'recipient' => $normalizedPhone,
            'content' => "Tu código de verificación es: {$code}",
            'type' => 'transactional',
        ]);

        try {
            $response = $this->api->sendTransacSms($sms);

            return [
                'success' => true,
                'message_id' => $response->messageId ?? null,
                'raw' => $response,
            ];
        } catch (Throwable $e) {
            return [
                'success' => false,
                'message_id' => null,
                'error' => $e->getMessage(),
            ];
        }
    }

    protected function normalizePhone(string $phone): string
    {
        $phone = preg_replace('/\D+/', '', $phone ?? '');

        if (! $phone) {
            throw new \InvalidArgumentException('El número de teléfono es inválido.');
        }

        // Si viene como 3001234567, lo convertimos a 573001234567
        if (strlen($phone) === 10 && str_starts_with($phone, '3')) {
            $phone = '57' . $phone;
        }

        return $phone;
    }
}