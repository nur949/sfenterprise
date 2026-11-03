<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = auth()->user();

        if (! $user || ! $user->canAccessAdmin()) {
            return redirect()->route('admin.login');
        }

        // Section-level permission: route name admin.{section}.* must match
        // a permission module on the user's role (super admins bypass).
        $section = $this->sectionFromRoute((string) $request->route()?->getName());
        if ($section && ! $user->canSection($section)) {
            // Bare /admin with no dashboard access: send staff to a section
            // they can actually use instead of showing a 403 wall.
            if ($section === 'dashboard') {
                return redirect()->route($user->defaultAdminRoute());
            }

            abort(403, 'You do not have permission to access this section.');
        }

        return $next($request);
    }

    private function sectionFromRoute(string $routeName): ?string
    {
        if (! str_starts_with($routeName, 'admin.')) {
            return null;
        }

        $part = explode('.', $routeName)[1] ?? '';

        return match ($part) {
            'dashboard' => 'dashboard',
            'orders' => 'orders',
            'incomplete' => 'incomplete',
            'products' => 'products',
            'categories' => 'categories',
            'reviews' => 'reviews',
            'landing' => 'landing',
            'sliders' => 'sliders',
            'coupons' => 'coupons',
            'dealers', 'dealer-applications' => 'dealers',
            'gallery' => 'gallery',
            'notices' => 'notices',
            'jobs', 'applications' => 'careers',
            'customers', 'product-customers' => 'customers',
            'users', 'roles', 'permissions' => 'users',
            'settings', 'pages', 'blocks' => 'settings',
            'call-center' => 'callcenter',
            'reports' => 'reports',
            default => null, // login/logout etc.
        };
    }
}
