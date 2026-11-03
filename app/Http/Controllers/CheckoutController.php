<?php

namespace App\Http\Controllers;

use App\Http\Middleware\DeviceIdMiddleware;
use App\Models\Coupon;
use App\Models\Customer;
use App\Models\IncompleteOrder;
use App\Models\Order;
use App\Models\OrderItem;
use App\Services\Cart;
use App\Services\FacebookCapi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CheckoutController extends Controller
{
    public function show()
    {
        if (empty(Cart::items())) {
            return redirect()->route('cart')->with('error', 'Your cart is empty.');
        }

        $subtotal = Cart::subtotal();

        return view('front.checkout', [
            'items' => Cart::items(),
            'subtotal' => $subtotal,
            'breakdown' => Cart::breakdown(),
            'bankPayment' => self::bankPaymentEnabled(),
            'coupon' => self::currentCoupon(),
            'deliveryInside' => self::deliveryCharge('inside', $subtotal),
            'deliveryOutside' => self::deliveryCharge('outside', $subtotal),
            'freeMin' => self::freeShippingMin(),
        ]);
    }

    /** Online bank transfer is offered once the admin has turned it on and entered the account details. */
    public static function bankPaymentEnabled(): bool
    {
        return setting('bank_payment_enabled') === '1' && trim((string) setting('bank_payment_details')) !== '';
    }

    /** Minimum subtotal for free delivery; 0 turns the offer off. */
    public static function freeShippingMin(): float
    {
        return (float) setting('free_shipping_min', 0);
    }

    public static function deliveryCharge(string $area, float $subtotal): float
    {
        $min = self::freeShippingMin();
        if ($min > 0 && $subtotal >= $min) {
            return 0;
        }

        return (float) setting($area === 'outside' ? 'delivery_outside' : 'delivery_inside', 0);
    }

    /**
     * The applied coupon re-checked against the current cart, so the discount follows
     * quantity changes and a coupon that no longer qualifies is dropped.
     */
    public static function currentCoupon(): ?array
    {
        $applied = session('coupon');
        if (! $applied) {
            return null;
        }

        $coupon = Coupon::where('code', $applied['code'])->first();
        $subtotal = Cart::subtotal();
        if (! $coupon || ! $coupon->isValid($subtotal)) {
            session()->forget('coupon');

            return null;
        }

        $fresh = ['code' => $coupon->code, 'discount' => $coupon->discountFor($subtotal)];
        session(['coupon' => $fresh]);

        return $fresh;
    }

    public function removeCoupon()
    {
        session()->forget('coupon');

        return back()->with('success', 'Coupon removed.');
    }

    public function applyCoupon(Request $request)
    {
        $request->validate(['code' => 'required|string']);
        $coupon = Coupon::where('code', strtoupper(trim($request->code)))->first();

        if (! $coupon || ! $coupon->isValid(Cart::subtotal())) {
            return back()->with('error', 'This coupon code is invalid, expired or needs a bigger order.');
        }

        session(['coupon' => ['code' => $coupon->code, 'discount' => $coupon->discountFor(Cart::subtotal())]]);

        return back()->with('success', 'Coupon '.$coupon->code.' applied.');
    }

    public function capture(Request $request)
    {
        // Abandoned checkout tracker: upsert by session id while the customer types.
        if (empty(Cart::items())) {
            return response()->json(['ok' => false]);
        }

        $incompleteId = session('incomplete_order_id');
        $data = [
            'name' => substr((string) $request->input('name', ''), 0, 100),
            'phone' => substr((string) $request->input('phone', ''), 0, 20),
            'address' => substr((string) $request->input('address', ''), 0, 500),
            'cart' => array_values(Cart::items()),
            'cart_total' => Cart::subtotal(),
            'ip' => $request->ip(),
            'device_id' => DeviceIdMiddleware::id($request),
        ];

        if ($incompleteId && ($row = IncompleteOrder::find($incompleteId))) {
            $row->update($data);
        } else {
            $row = IncompleteOrder::create($data);
            session(['incomplete_order_id' => $row->id]);
        }

        return response()->json(['ok' => true]);
    }

    public function place(Request $request)
    {
        $items = Cart::items();
        if (empty($items)) {
            return redirect()->route('cart')->with('error', 'Your cart is empty.');
        }

        $data = $request->validate([
            'name' => 'required|string|max:100',
            'phone' => ['required', 'regex:/^01[3-9]\d{8}$/'],
            'address' => 'required|string|max:500',
            'delivery_area' => 'nullable|in:inside,outside',
            'payment_method' => ['nullable', self::bankPaymentEnabled() ? 'in:cod,bank' : 'in:cod'],
            'payment_reference' => 'required_if:payment_method,bank|nullable|string|max:60',
            'note' => 'nullable|string|max:500',
        ], [
            'phone.regex' => 'Please enter a valid 11 digit mobile number (01XXXXXXXXX).',
            'payment_reference.required_if' => 'Enter the transaction or reference number of your bank transfer.',
        ]);

        // Duplicate-order guard (Site Setting > Duplicate Order Setting):
        // reject repeat orders from the same phone within the window.
        if (setting('duplicate_block_enabled') === '1') {
            $window = max(1, (int) setting('duplicate_window_minutes', 60));
            $dup = Order::where('phone', $data['phone'])
                ->where('created_at', '>=', now()->subMinutes($window))
                ->exists();
            if ($dup) {
                return back()->withInput()->withErrors(['phone' => $this->duplicateMessage()]);
            }
        }

        $data['delivery_area'] = $data['delivery_area'] ?? 'inside';
        $subtotal = Cart::subtotal();
        $deliveryCharge = self::deliveryCharge($data['delivery_area'], $subtotal);
        $coupon = self::currentCoupon();
        $discount = $coupon['discount'] ?? 0;

        $order = DB::transaction(function () use ($data, $items, $subtotal, $deliveryCharge, $coupon, $discount, $request) {
            $customer = Customer::firstOrCreate(
                ['phone' => $data['phone']],
                ['name' => $data['name'], 'address' => $data['address']]
            );

            $order = Order::create([
                'invoice_no' => Order::generateInvoiceNo(),
                'customer_id' => $customer->id,
                'name' => $data['name'],
                'phone' => $data['phone'],
                'address' => $data['address'],
                'delivery_area' => $data['delivery_area'],
                'delivery_charge' => $deliveryCharge,
                'subtotal' => $subtotal,
                'discount' => $discount,
                'coupon_code' => $coupon['code'] ?? null,
                'total' => $subtotal + $deliveryCharge - $discount,
                'payment_method' => $data['payment_method'] ?? 'cod',
                'payment_reference' => ($data['payment_method'] ?? 'cod') === 'bank' ? $data['payment_reference'] : null,
                'note' => $data['note'] ?? null,
                'ip' => $request->ip(),
                'device_id' => DeviceIdMiddleware::id($request),
            ]);

            foreach ($items as $item) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $item['id'],
                    'product_name' => Cart::lineName($item),
                    'price' => $item['price'],
                    'qty' => $item['qty'],
                    'total' => $item['price'] * $item['qty'],
                ]);
            }

            return $order;
        });

        if ($id = session('incomplete_order_id')) {
            IncompleteOrder::whereKey($id)->delete();
            session()->forget('incomplete_order_id');
        }

        Cart::clear();
        FacebookCapi::sendPurchase($order);

        return redirect()->route('order.success', $order->invoice_no);
    }

    public static function duplicateMessage(): string
    {
        $msg = setting('duplicate_block_message');
        if (! $msg) {
            $msg = 'দুঃখিত! আপনার সংযোগ অথবা দেওয়া তথ্যে সমস্যার কারণে অর্ডারটি সম্পন্ন হয়নি। অর্ডারটি দ্রুত কনফার্ম করতে এখনই আমাদের হটলাইনে কল করুন: {hotline}';
        }

        return str_replace('{hotline}', (string) setting('hotline'), $msg);
    }

    public function success(string $invoice)
    {
        $order = Order::where('invoice_no', $invoice)->with('items')->firstOrFail();

        return view('front.success', compact('order'));
    }
}
