<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class WhatsAppService
{
    protected string $apiKey;
    protected string $baseUrl;
    protected string $endpoint;
    protected int $timeout;
    protected int $connectTimeout;
    protected int $retryTimes;
    protected int $retrySleep;
    protected int $otpExpiryMinutes;

    public function __construct()
    {
        $this->apiKey = (string) config('services.cartat.api_key', '');
        $this->baseUrl = rtrim((string) config('services.cartat.base_url', 'https://api.cartat.net'), '/');
        $this->endpoint = '/' . ltrim((string) config('services.cartat.endpoint', '/message/text'), '/');
        $this->timeout = (int) config('services.cartat.timeout', 30);
        $this->connectTimeout = (int) config('services.cartat.connect_timeout', 10);
        $this->retryTimes = (int) config('services.cartat.retry_times', 1);
        $this->retrySleep = (int) config('services.cartat.retry_sleep', 500);
        $this->otpExpiryMinutes = (int) config('services.otp.expiry_minutes', 10);
    }

    /**
     * إرسال رسالة OTP عبر WhatsApp
     */
    public function sendOtp($phoneNumber, $otp, $userName = null): bool
    {
        $greeting = $userName ? "مرحباً {$userName}،" : "مرحباً،";

        $message  = "{$greeting}\n\n";
        $message .= "رمز التحقق الخاص بك هو:\n\n";
        $message .= "*{$otp}*\n\n";
        $message .= "الرمز صالح لمدة {$this->otpExpiryMinutes} دقائق.\n";
        $message .= "لا تشارك هذا الرمز مع أي شخص.\n\n";
        $message .= "منصة بعرسك 💍";

        return $this->sendMessage($phoneNumber, $message, true);
    }

    /**
     * إرسال رسالة نصية عامة
     */
    public function sendMessage($phoneNumber, $message, bool $isOtp = false): bool
    {
        try {
            $normalized = $this->normalizePhoneNumber($phoneNumber);

            if (!$normalized['valid']) {
                Log::error($isOtp ? 'WhatsApp OTP aborted: invalid phone number' : 'Cannot send WhatsApp message: invalid phone number', [
                    'original' => $phoneNumber,
                    'normalized' => $normalized,
                ]);
                return false;
            }

            if (empty($this->apiKey)) {
                Log::error($isOtp ? 'WhatsApp OTP aborted: missing CARTAT_API_KEY' : 'Cannot send WhatsApp message: missing CARTAT_API_KEY');
                return false;
            }

            $cleanPhone = $normalized['api_number'];

            Log::info($isOtp ? 'Sending WhatsApp OTP via Cartat' : 'Sending WhatsApp message via Cartat', [
                'original_phone' => $phoneNumber,
                'display_phone' => $normalized['display_number'],
                'api_phone' => $cleanPhone,
                'country_code' => $normalized['country_code'],
                'base_url' => $this->baseUrl,
                'endpoint' => $this->endpoint,
            ]);

            $response = Http::timeout($this->timeout)
                ->connectTimeout($this->connectTimeout)
                ->acceptJson()
                ->retry($this->retryTimes, $this->retrySleep)
                ->withToken($this->apiKey)
                ->post($this->baseUrl . $this->endpoint, [
                    'number' => $cleanPhone,
                    'message' => (string) $message,
                ]);

            $decodedBody = $response->json();
            $responseBody = is_array($decodedBody) ? $decodedBody : ['raw' => $response->body()];
            $providerMessage = $this->extractProviderMessage($responseBody);

            Log::info('Cartat API response', [
                'status' => $response->status(),
                'body' => $responseBody,
                'api_phone' => $cleanPhone,
            ]);

            if ($this->isSuccessfulResponse($response->status(), $responseBody)) {
                Log::info($isOtp ? 'WhatsApp OTP sent successfully via Cartat' : 'WhatsApp message sent successfully via Cartat', [
                    'api_phone' => $cleanPhone,
                    'display_phone' => $normalized['display_number'],
                ]);
                return true;
            }

            if ($response->status() === 403 && $this->isSubscriptionExpiredMessage($providerMessage)) {
                Log::error('Cartat subscription expired while sending WhatsApp message', [
                    'api_phone' => $cleanPhone,
                    'display_phone' => $normalized['display_number'],
                    'provider_message' => $providerMessage,
                ]);
                return false;
            }

            Log::error($isOtp ? 'WhatsApp OTP send failed' : 'WhatsApp message send failed', [
                'api_phone' => $cleanPhone,
                'display_phone' => $normalized['display_number'],
                'status' => $response->status(),
                'provider_message' => $providerMessage,
                'response' => $responseBody,
            ]);

            return false;
        } catch (\Throwable $e) {
            Log::error($isOtp ? 'WhatsApp OTP exception' : 'WhatsApp message send exception', [
                'phone' => $phoneNumber,
                'error' => $e->getMessage(),
            ]);
            return false;
        }
    }

    /**
     * المحافظة على التوافق مع أي كود حالي يستدعي الدالة القديمة
     * ترجع رقم API فقط أو false
     */
    public function cleanPhoneNumber($phoneNumber)
    {
        $normalized = $this->normalizePhoneNumber($phoneNumber);
        return $normalized['valid'] ? $normalized['api_number'] : false;
    }

    /**
     * التحقق من صحة رقم الهاتف
     */
    public function validatePhoneNumber($phoneNumber): bool
    {
        $normalized = $this->normalizePhoneNumber($phoneNumber);
        return $normalized['valid'];
    }

    /**
     * توحيد رقم الهاتف إلى:
     * - display_number: بصيغة +E164 للعرض والتخزين
     * - api_number: بدون +
     */
    public function normalizePhoneNumber($phoneNumber): array
    {
        $original = trim((string) $phoneNumber);

        if ($original === '') {
            return $this->invalidPhoneResult($original, 'empty_phone');
        }

        $hasLeadingPlus = str_starts_with($original, '+');
        $digitsOnly = preg_replace('/\D+/', '', $original);

        if ($digitsOnly === '') {
            return $this->invalidPhoneResult($original, 'empty_after_cleaning');
        }

        if (str_starts_with($digitsOnly, '00')) {
            $digitsOnly = substr($digitsOnly, 2);
            $hasLeadingPlus = true;
        }

        if (!$hasLeadingPlus && preg_match('/^01\d{9}$/', $digitsOnly)) {
            $digitsOnly = '20' . substr($digitsOnly, 1);
        }

        if (strlen($digitsOnly) < 10) {
            return $this->invalidPhoneResult($original, 'too_short', $digitsOnly);
        }

        if (strlen($digitsOnly) > 15) {
            return $this->invalidPhoneResult($original, 'too_long', $digitsOnly);
        }

        if (!preg_match('/^[1-9][0-9]{9,14}$/', $digitsOnly)) {
            return $this->invalidPhoneResult($original, 'invalid_e164', $digitsOnly);
        }

        $displayNumber = '+' . $digitsOnly;
        $countryCode = $this->guessCountryCode($digitsOnly);

        return [
            'valid' => true,
            'original' => $original,
            'display_number' => $displayNumber,
            'api_number' => $digitsOnly,
            'digits_only' => $digitsOnly,
            'country_code' => $countryCode,
            'reason' => null,
        ];
    }

    protected function invalidPhoneResult(string $original, string $reason, ?string $digitsOnly = null): array
    {
        return [
            'valid' => false,
            'original' => $original,
            'display_number' => null,
            'api_number' => null,
            'digits_only' => $digitsOnly,
            'country_code' => null,
            'reason' => $reason,
        ];
    }

    protected function extractProviderMessage(array $responseBody): ?string
    {
        return $responseBody['message']
            ?? $responseBody['error']
            ?? $responseBody['raw']
            ?? null;
    }

    protected function isSubscriptionExpiredMessage(?string $message): bool
    {
        if (!$message) {
            return false;
        }

        $normalized = mb_strtolower($message);
        return str_contains($normalized, 'subscription expired')
            || str_contains($normalized, 'please renew');
    }

    protected function isSuccessfulResponse(int $statusCode, array $responseBody): bool
    {
        if ($statusCode < 200 || $statusCode >= 300) {
            return false;
        }

        $status = mb_strtolower((string) ($responseBody['status'] ?? $responseBody['state'] ?? ''));
        $success = $responseBody['success'] ?? null;

        if ($status === 'error' || $status === 'failed' || $success === false) {
            return false;
        }

        return true;
    }

    protected function guessCountryCode(string $digitsOnly): ?string
    {
        $knownCodes = ['966', '965', '971', '973', '974', '968', '20'];

        foreach ($knownCodes as $code) {
            if (str_starts_with($digitsOnly, $code)) {
                return '+' . $code;
            }
        }

        return null;
    }
}
