<?php

namespace App\Services;

use App\Models\Order;
use Illuminate\Support\Facades\Http;

class Carrybee
{
    private static function base(): string
    {
        return rtrim(setting('carrybee_base_url') ?: 'https://api.carrybee.co', '/');
    }

    public static function configured(): bool
    {
        return (bool) setting('carrybee_api_key');
    }

    public static function send(Order $order): array
    {
        if (! self::configured()) {
            return [false, 'Carrybee API key not set (Site Setting > Courier API).'];
        }

        if ($order->consignment_id) {
            return [false, $order->invoice_no.' already sent to '.($order->courier_name ?: 'a courier').'.'];
        }

        try {
            $request = Http::timeout(25)->acceptJson()->withToken(setting('carrybee_api_key'));

            if ($secret = setting('carrybee_secret_key')) {
                $request = $request->withHeaders(['Secret-Key' => $secret]);
            }

            $response = $request->post(self::base().'/api/v1/orders', [
                'merchant_order_id' => $order->invoice_no,
                'invoice' => $order->invoice_no,
                'recipient_name' => $order->name,
                'recipient_phone' => $order->phone,
                'recipient_address' => $order->address,
                'recipient_city' => setting('carrybee_city') ?: 'Dhaka',
                'amount_to_collect' => (float) $order->total,
                'cod_amount' => (float) $order->total,
                'item_quantity' => max(1, (int) $order->items->sum('qty')),
                'item_weight' => (float) (setting('carrybee_item_weight') ?: 0.5),
                'item_description' => $order->items->pluck('product_name')->implode(', '),
                'note' => $order->note,
            ]);

            $json = $response->json();

            // Response key naming varies; accept the common shapes.
            $consignment = $json['data']['consignment_id']
                ?? $json['consignment']['consignment_id']
                ?? $json['consignment_id']
                ?? $json['data']['tracking_id']
                ?? null;

            if ($response->successful() && $consignment) {
                $tracking = $json['data']['tracking_code']
                    ?? $json['consignment']['tracking_code']
                    ?? $json['data']['tracking_id']
                    ?? $consignment;

                $order->update([
                    'courier_name' => 'carrybee',
                    'consignment_id' => (string) $consignment,
                    'tracking_code' => (string) $tracking,
                    'courier_status' => (string) ($json['data']['status'] ?? 'pending'),
                    'status' => 'shipped',
                ]);

                return [true, $order->invoice_no.' sent to Carrybee (tracking '.$tracking.')'];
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
