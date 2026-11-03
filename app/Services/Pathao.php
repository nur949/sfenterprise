<?php

namespace App\Services;

use App\Models\Order;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

class Pathao
{
    private static function base(): string
    {
        return rtrim(setting('pathao_base_url') ?: 'https://api-hermes.pathao.com', '/');
    }

    public static function configured(): bool
    {
        return setting('pathao_client_id')
            && setting('pathao_client_secret')
            && setting('pathao_username')
            && setting('pathao_password')
            && setting('pathao_store_id');
    }

    // Pathao issues a short-lived bearer token; cached just under its lifetime.
    private static function token(): ?string
    {
        return Cache::remember('pathao.token', 3000, function () {
            $response = Http::timeout(20)->post(self::base().'/aladdin/api/v1/issue-token', [
                'client_id' => setting('pathao_client_id'),
                'client_secret' => setting('pathao_client_secret'),
                'username' => setting('pathao_username'),
                'password' => setting('pathao_password'),
                'grant_type' => 'password',
            ]);

            return $response->json('access_token');
        });
    }

    public static function send(Order $order): array
    {
        if (! self::configured()) {
            return [false, 'Pathao credentials not set (Site Setting > Courier API).'];
        }

        if ($order->consignment_id) {
            return [false, $order->invoice_no.' already sent to '.($order->courier_name ?: 'a courier').'.'];
        }

        try {
            $token = self::token();
            if (! $token) {
                Cache::forget('pathao.token');

                return [false, $order->invoice_no.': could not authenticate with Pathao (check credentials).'];
            }

            $response = Http::timeout(25)
                ->withToken($token)
                ->acceptJson()
                ->post(self::base().'/aladdin/api/v1/orders', [
                    'store_id' => (int) setting('pathao_store_id'),
                    'merchant_order_id' => $order->invoice_no,
                    'recipient_name' => $order->name,
                    'recipient_phone' => $order->phone,
                    'recipient_address' => $order->address,
                    'recipient_city' => (int) (setting('pathao_city_id') ?: 1),
                    'recipient_zone' => (int) (setting('pathao_zone_id') ?: 1),
                    'delivery_type' => (int) (setting('pathao_delivery_type') ?: 48),
                    'item_type' => 2,
                    'item_quantity' => max(1, (int) $order->items->sum('qty')),
                    'item_weight' => (float) (setting('pathao_item_weight') ?: 0.5),
                    'amount_to_collect' => (float) $order->total,
                    'item_description' => $order->items->pluck('product_name')->implode(', '),
                ]);

            $json = $response->json();
            $consignment = $json['data']['consignment_id'] ?? null;

            if ($response->successful() && $consignment) {
                $order->update([
                    'courier_name' => 'pathao',
                    'consignment_id' => (string) $consignment,
                    'tracking_code' => (string) $consignment,
                    'courier_status' => (string) ($json['data']['order_status'] ?? 'pending'),
                    'status' => 'shipped',
                ]);

                return [true, $order->invoice_no.' sent to Pathao (consignment '.$consignment.')'];
            }

            $msg = $json['message'] ?? ('HTTP '.$response->status());
            if (isset($json['errors'])) {
                $msg .= ' '.json_encode($json['errors']);
            }

            return [false, $order->invoice_no.': '.$msg];
        } catch (\Throwable $e) {
            return [false, $order->invoice_no.': '.$e->getMessage()];
        }
    }
}
