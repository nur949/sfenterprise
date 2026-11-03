<?php

namespace App\Services;

use App\Models\Order;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class FacebookCapi
{
    // Server-side Purchase event via Facebook Conversions API.
    // Fires once per configured pixel that has its own access token set.
    public static function sendPurchase(Order $order): void
    {
        if (setting('fb_capi_enabled') !== '1') {
            return;
        }

        foreach (fb_all_pixels() as $pixel) {
            if ($pixel['id'] && $pixel['token']) {
                self::sendToPixel($order, $pixel['id'], $pixel['token']);
            }
        }
    }

    private static function sendToPixel(Order $order, string $pixelId, string $token): void
    {
        try {
            $phone = preg_replace('/\D/', '', (string) $order->phone);
            if (str_starts_with($phone, '0')) {
                $phone = '88'.$phone;
            }

            $payload = [
                'data' => [[
                    'event_name' => 'Purchase',
                    'event_time' => time(),
                    'action_source' => 'website',
                    'event_source_url' => rtrim(config('app.url'), '/').'/checkout',
                    'event_id' => 'order-'.$order->invoice_no,
                    'user_data' => array_filter([
                        'ph' => [hash('sha256', $phone)],
                        'fn' => [hash('sha256', mb_strtolower(trim($order->name)))],
                        'client_ip_address' => $order->ip,
                        'client_user_agent' => request()->userAgent(),
                        // Browser pixel cookies — big lift to match quality when present.
                        'fbp' => request()->cookie('_fbp'),
                        'fbc' => request()->cookie('_fbc'),
                    ]),
                    'custom_data' => [
                        'currency' => 'BDT',
                        'value' => (float) $order->total,
                        'order_id' => $order->invoice_no,
                    ],
                ]],
            ];

            if ($testCode = setting('fb_capi_test_code')) {
                $payload['test_event_code'] = $testCode;
            }

            $response = Http::timeout(6)->post(
                "https://graph.facebook.com/v18.0/{$pixelId}/events?access_token={$token}",
                $payload
            );

            if (! $response->successful()) {
                Log::warning('FB CAPI purchase rejected: '.$response->body());
            }
        } catch (\Throwable $e) {
            Log::warning('FB CAPI purchase event failed: '.$e->getMessage());
        }
    }
}
