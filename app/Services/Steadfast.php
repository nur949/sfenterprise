<?php

namespace App\Services;

use App\Models\Order;
use Illuminate\Support\Facades\Http;

class Steadfast
{
    private const BASE = 'https://portal.packzy.com/api/v1';

    public static function configured(): bool
    {
        return setting('steadfast_api_key') && setting('steadfast_secret_key');
    }

    // Creates a consignment for one order. Returns [ok, message].
    public static function send(Order $order): array
    {
        if (! self::configured()) {
            return [false, 'Steadfast API keys not set (Site Setting > Courier API).'];
        }

        if ($order->consignment_id) {
            return [false, 'Order '.$order->invoice_no.' already sent (consignment '.$order->consignment_id.').'];
        }

        try {
            $response = Http::timeout(20)->withHeaders([
                'Api-Key' => setting('steadfast_api_key'),
                'Secret-Key' => setting('steadfast_secret_key'),
                'Content-Type' => 'application/json',
            ])->post(self::BASE.'/create_order', [
                'invoice' => $order->invoice_no,
                'recipient_name' => $order->name,
                'recipient_phone' => $order->phone,
                'recipient_address' => $order->address,
                'cod_amount' => (float) $order->total,
                'note' => $order->note,
            ]);

            $json = $response->json();

            if ($response->successful() && isset($json['consignment'])) {
                $c = $json['consignment'];
                $order->update([
                    'courier_name' => 'steadfast',
                    'consignment_id' => (string) ($c['consignment_id'] ?? ''),
                    'tracking_code' => (string) ($c['tracking_code'] ?? ''),
                    'courier_status' => (string) ($c['status'] ?? 'in_review'),
                    'status' => 'shipped',
                ]);

                return [true, $order->invoice_no.' sent (tracking '.($c['tracking_code'] ?? 'n/a').')'];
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
