<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/** Closes the cart, checkout and landing page orders while the admin has prices switched off. */
class EnsurePricesShown
{
    public const MESSAGE = 'এখন অনলাইনে অর্ডার নেওয়া হচ্ছে না। দাম ও অর্ডারের জন্য নিকটস্থ ডিলারের সাথে যোগাযোগ করুন।';

    public function handle(Request $request, Closure $next): Response
    {
        if (! prices_hidden()) {
            return $next($request);
        }

        if ($request->expectsJson()) {
            return response()->json(['message' => self::MESSAGE, 'redirect' => route('dealers')], 409);
        }

        return redirect()->route('dealers')->with('error', self::MESSAGE);
    }
}
