<?php

namespace App\Helpers;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class FonnteHelper
{
    /**
     * Send WhatsApp message using Fonnte API.
     *
     * @param string $target
     * @param string $message
     * @return mixed
     */
    public static function sendWhatsApp($target, $message)
    {
        try {
            $token = env('FONNTE_TOKEN'); 
            
            Log::info("Fonnte: Sending to $target with token: " . substr($token, 0, 5) . "...");

            $response = Http::withHeaders([
                'Authorization' => $token,
            ])->post('https://api.fonnte.com/send', [
                'target' => $target,
                'message' => $message,
                'countryCode' => '62', 
            ]);

            Log::info("Fonnte Response: " . $response->body());

            return $response->json();
        } catch (\Exception $e) {
            Log::error('Fonnte API Error: ' . $e->getMessage());
            return ['status' => false, 'reason' => $e->getMessage()];
        }
    }
}
