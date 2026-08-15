<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class WhatsAppService
{
    /**
     * Kirim OTP via WA Gateway
     */
    public function sendOtp(string $targetPhone, string $otp): bool
    {
        $message = "Kode OTP Login Klinik Anda adalah: *{$otp}*.\n\nJangan berikan kode ini kepada siapapun. Valid selama 5 menit.";

        // CONTOH: Integrasi HTTP Request ke WA Gateway vendor

        $response = Http::withHeaders([
            'Authorization' => env('FONTTE_KEY'),
        ])->post('https://api.fonnte.com/send', [
            'target'  => $targetPhone,
            'message' => $message,
        ]);

        return $response->successful();


        // Log sementara untuk testing lokal (Cek di storage/logs/laravel.log)
        Log::info("WA OTP Sent to {$targetPhone}: {$message}");
        return true;
    }
}