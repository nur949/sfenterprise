<?php

namespace App\Http\Controllers;

use App\Http\Middleware\DeviceIdMiddleware;
use App\Models\Customer;
use App\Models\LandingPage;
use App\Models\Order;
use App\Models\OrderItem;
use App\Services\FacebookCapi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LandingController extends Controller
{
    public function show(string $slug)
    {
        $page = LandingPage::where('slug', $slug)->where('is_active', true)->with('product')->firstOrFail();

        // A product landing page is all price and order form; with prices off, send the visitor to the
        // product page, which points them to a nearby dealer instead.
        if (! $page->isDonation() && prices_hidden() && $page->product) {
            return redirect()->route('product', $page->product->slug);
        }

        $page->increment('views');

        return view($page->isDonation() ? 'front.landing-donation' : 'front.landing', compact('page'));
    }

    public function donate(Request $request, string $slug)
    {
        $page = LandingPage::where('slug', $slug)->where('is_active', true)->where('type', 'donation')->firstOrFail();

        $data = $request->validate([
            'name' => 'required|string|max:100',
            'phone' => ['required', 'regex:/^01[3-9]\d{8}$/'],
            'address' => 'nullable|string|max:500',
            'amount' => 'required|numeric|min:10|max:10000000',
        ], [
            'phone.regex' => 'সঠিক মোবাইল নম্বর দিন (01XXXXXXXXX)।',
        ]);

        $amount = round((float) $data['amount'], 2);

        $order = DB::transaction(function () use ($data, $page, $amount, $request) {
            $customer = Customer::firstOrCreate(
                ['phone' => $data['phone']],
                ['name' => $data['name'], 'address' => $data['address'] ?? null]
            );

            $order = Order::create([
                'invoice_no' => Order::generateInvoiceNo(),
                'customer_id' => $customer->id,
                'name' => $data['name'],
                'phone' => $data['phone'],
                'address' => ($data['address'] ?? null) ?: '—',
                'delivery_area' => 'inside',
                'delivery_charge' => 0,
                'subtotal' => $amount,
                'total' => $amount,
                'note' => 'Donation: '.$page->title,
                'ip' => $request->ip(),
                'device_id' => DeviceIdMiddleware::id($request),
            ]);

            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $page->product_id,
                'product_name' => 'Donation — '.$page->title,
                'price' => $amount,
                'qty' => 1,
                'total' => $amount,
            ]);

            $page->increment('raised_amount', $amount);
            $page->increment('donor_count');

            return $order;
        });

        FacebookCapi::sendPurchase($order);

        return redirect()->route('order.success', $order->invoice_no);
    }

    public function order(Request $request, string $slug)
    {
        $page = LandingPage::where('slug', $slug)->where('is_active', true)->with('product')->firstOrFail();

        $data = $request->validate([
            'name' => 'required|string|max:100',
            'phone' => ['required', 'regex:/^01[3-9]\d{8}$/'],
            'address' => 'required|string|max:500',
            'delivery_area' => 'required|in:inside,outside',
            'qty' => 'required|integer|min:1|max:50',
        ], [
            'phone.regex' => 'সঠিক মোবাইল নম্বর দিন (01XXXXXXXXX)।',
        ]);

        if (setting('duplicate_block_enabled') === '1') {
            $window = max(1, (int) setting('duplicate_window_minutes', 60));
            $dup = Order::where('phone', $data['phone'])
                ->where('created_at', '>=', now()->subMinutes($window))
                ->exists();
            if ($dup) {
                return back()->withInput()->withErrors(['phone' => CheckoutController::duplicateMessage()]);
            }
        }

        $price = $page->price;
        $subtotal = $price * $data['qty'];
        $charge = (float) setting($data['delivery_area'] === 'inside' ? 'delivery_inside' : 'delivery_outside', 0);

        $order = DB::transaction(function () use ($data, $page, $price, $subtotal, $charge, $request) {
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
                'delivery_charge' => $charge,
                'subtotal' => $subtotal,
                'total' => $subtotal + $charge,
                'note' => 'Landing page: '.$page->title,
                'ip' => $request->ip(),
                'device_id' => DeviceIdMiddleware::id($request),
            ]);

            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $page->product_id,
                'product_name' => $page->product->name,
                'price' => $price,
                'qty' => $data['qty'],
                'total' => $subtotal,
            ]);

            return $order;
        });

        FacebookCapi::sendPurchase($order);

        return redirect()->route('order.success', $order->invoice_no);
    }
}
