<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Services\Carrybee;
use App\Services\Pathao;
use App\Services\Steadfast;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class CourierController extends Controller
{
    // BD Courier fraud check: courier-wise delivery history for a phone number.
    public function fraudCheck(Request $request)
    {
        $request->validate(['phone' => 'required|string']);

        $key = setting('bdcourier_api_key');
        if (! $key) {
            return response()->json(['ok' => false, 'message' => 'BD Courier API key not set. Add it in Site Setting > Fraud Check API.']);
        }

        $phone = preg_replace('/\D/', '', $request->query('phone'));

        try {
            $response = Http::timeout(25)
                ->withToken($key)
                ->post('https://bdcourier.com/api/courier-check', ['phone' => $phone]);

            $json = $response->json();

            if (! $response->successful() || ! is_array($json)) {
                return response()->json(['ok' => false, 'message' => 'API error: HTTP '.$response->status()]);
            }

            // Normalize: courierData holds per-courier stats + summary.
            $data = $json['courierData'] ?? $json['data'] ?? $json;
            $rows = [];
            $summary = null;

            foreach ((array) $data as $courier => $stats) {
                if (! is_array($stats)) {
                    continue;
                }
                $row = [
                    'name' => ucfirst((string) $courier),
                    'total' => $stats['total_parcel'] ?? $stats['total'] ?? 0,
                    'success' => $stats['success_parcel'] ?? $stats['success'] ?? 0,
                    'cancelled' => $stats['cancelled_parcel'] ?? $stats['cancel'] ?? 0,
                    'ratio' => $stats['success_ratio'] ?? null,
                ];
                if ($row['ratio'] === null && $row['total'] > 0) {
                    $row['ratio'] = round($row['success'] / $row['total'] * 100, 2);
                }
                if (strtolower((string) $courier) === 'summary') {
                    $summary = $row;
                } else {
                    $rows[] = $row;
                }
            }

            return response()->json(['ok' => true, 'phone' => $phone, 'rows' => $rows, 'summary' => $summary]);
        } catch (\Throwable $e) {
            return response()->json(['ok' => false, 'message' => 'Request failed: '.$e->getMessage()]);
        }
    }

    public const COURIERS = [
        'steadfast' => 'Steadfast',
        'pathao' => 'Pathao',
        'carrybee' => 'Carrybee',
    ];

    // Bulk send selected orders to the chosen courier.
    public function sendCourier(Request $request)
    {
        $data = $request->validate([
            'ids' => 'required|array|min:1',
            'ids.*' => 'integer',
            'courier' => 'required|in:'.implode(',', array_keys(self::COURIERS)),
        ]);

        $service = match ($data['courier']) {
            'pathao' => Pathao::class,
            'carrybee' => Carrybee::class,
            default => Steadfast::class,
        };

        $label = self::COURIERS[$data['courier']];

        if (! $service::configured()) {
            return back()->with('error', $label.' API credentials not set. Add them in Site Setting > Courier API.');
        }

        $sent = 0;
        $failed = [];

        foreach (Order::whereIn('id', $data['ids'])->with('items')->get() as $order) {
            [$ok, $message] = $service::send($order);
            if ($ok) {
                $sent++;
            } else {
                $failed[] = $message;
            }
        }

        $msg = $sent.' order(s) sent to '.$label.'.';
        if ($failed) {
            $msg .= ' Failed: '.implode(' | ', array_slice($failed, 0, 5));
        }

        return back()->with($sent ? 'success' : 'error', $msg);
    }
}
