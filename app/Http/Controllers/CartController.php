<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Services\Cart;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index()
    {
        $items = Cart::items();
        $ids = array_unique(array_column($items, 'id'));
        $products = Product::whereIn('id', $ids)->get()->keyBy('id');
        $suggest = Product::listed()->where('is_best_seller', true)
            ->whereNotIn('id', $ids)->inRandomOrder()->take(4)->get();

        return view('front.cart', [
            'items' => $items,
            'products' => $products,
            'subtotal' => Cart::subtotal(),
            'breakdown' => Cart::breakdown(),
            'coupon' => CheckoutController::currentCoupon(),
            'suggest' => $suggest,
        ]);
    }

    public function add(Request $request, Product $product)
    {
        $qty = max(1, min(99, (int) $request->input('qty', 1)));
        $input = $request->validate([
            'options' => 'nullable|array|max:3',
            'options.*' => 'string|in:'.implode(',', array_keys(Product::SERVICE_OPTIONS)),
            'acid' => 'nullable|in:with,without',
        ]);
        $options = $input['options'] ?? [];
        if (($input['acid'] ?? null) === 'with') {
            $options[] = 'fill';
        }
        Cart::add($product, $qty, $options);

        $pixel = [
            'name' => 'AddToCart',
            'params' => [
                'content_ids' => [(string) $product->id],
                'content_name' => $product->name,
                'content_type' => 'product',
                'value' => $product->priceWithOptions($options) * $qty,
                'currency' => 'BDT',
            ],
        ];

        // AJAX adds fire the pixel in the browser straight away instead of on the next page.
        if ($request->expectsJson() && ! $request->boolean('buy_now')) {
            return response()->json([
                'message' => $product->name.' added to your cart.',
                'cartCount' => Cart::count(),
                'pixel' => $pixel,
            ]);
        }

        // Flashed so the next rendered page fires the browser pixel event.
        session()->flash('fb_event', $pixel);

        if ($request->boolean('buy_now')) {
            return redirect()->route('checkout');
        }

        return back()->with('success', $product->name.' added to your cart.');
    }

    public function update(Request $request)
    {
        foreach ((array) $request->input('qty', []) as $key => $qty) {
            Cart::update((string) $key, (int) $qty);
        }

        return back()->with('success', 'Cart updated.');
    }

    public function acid(Request $request, string $key)
    {
        $with = $request->validate(['acid' => 'required|in:with,without'])['acid'] === 'with';
        Cart::setAcid($key, $with);

        return back()->with('success', $with ? 'Battery will come filled with electrolyte.' : 'Battery will come without electrolyte.');
    }

    /** Cart drawer body, fetched after a product is added over AJAX. */
    public function mini()
    {
        return view('front.partials.cart-mini');
    }

    public function remove(string $id)
    {
        Cart::remove($id);

        return back()->with('success', 'Item removed from your cart.');
    }
}
