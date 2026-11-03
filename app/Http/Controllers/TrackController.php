<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;

class TrackController extends Controller
{
    public function index(Request $request)
    {
        $orders = null;
        $q = trim((string) $request->query('q', ''));

        if ($q !== '') {
            $orders = Order::where('invoice_no', $q)
                ->orWhere('phone', $q)
                ->with('items')
                ->latest()
                ->get();
        }

        return view('front.track', compact('orders', 'q'));
    }
}
