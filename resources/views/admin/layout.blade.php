<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>@yield('title', 'Dashboard') | {{ setting('site_name', 'Secure Mart') }} Admin</title>
<link rel="icon" type="image/png" href="{{ brand_favicon() }}">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/core@1.0.0/dist/css/tabler.min.css">
<style>
/* Secure Mart palette: Cadet Blue, Sea Green, Ocean Blue */
:root{--tblr-primary:#5F9EA0;--tblr-primary-rgb:95,158,160;--tblr-primary-darken:#4f8a8c;--tblr-success:#2E8B57;--tblr-success-rgb:46,139,87;--tblr-link-color:#0077BE;--tblr-link-color-rgb:0,119,190}
.navbar-vertical.navbar{background:#1E5A66 !important}
.price-toggle .btn{display:inline-flex;align-items:center;gap:6px;min-height:32px}
.price-toggle-dot{width:8px;height:8px;border-radius:50%;background:#2fb344}
.price-toggle .btn-danger .price-toggle-dot{background:#fff}
@media(max-width:575.98px){.topbar-actions{gap:8px !important}.topbar-actions .btn-sm{padding-left:9px;padding-right:9px}.visit-label{display:none}.topbar-actions .visit-btn svg{margin:0 !important}}
.navbar-vertical .nav-item.active>.nav-link,.navbar-vertical .nav-link.active{color:#7fd6a4 !important}
.btn-primary{--tblr-btn-bg:#5F9EA0;--tblr-btn-border-color:#5F9EA0;--tblr-btn-hover-bg:#4f8a8c;--tblr-btn-hover-border-color:#4f8a8c;--tblr-btn-active-bg:#467d7f}
.btn-success{--tblr-btn-bg:#2E8B57;--tblr-btn-border-color:#2E8B57;--tblr-btn-hover-bg:#257248;--tblr-btn-hover-border-color:#257248}
.filter-chips .btn.active{box-shadow:0 3px 8px rgba(95,158,160,.35)}
.avatar-initial{background:var(--tblr-primary);color:#fff;font-weight:600}
.table-img{width:42px;height:42px;object-fit:cover;border-radius:8px}

/* ---- Buttons: softer corners, real spacing, subtle depth ---- */
.btn{border-radius:9px;font-weight:600;letter-spacing:.01em;transition:transform .12s ease,box-shadow .12s ease,background-color .12s ease}
.btn:not(.btn-ghost-secondary):not(.btn-close):hover{transform:translateY(-1px);box-shadow:0 4px 10px rgba(15,23,42,.13)}
.btn:active{transform:translateY(0);box-shadow:none}
.btn-sm{border-radius:8px;padding:.32rem .7rem;font-size:.8rem}
.btn svg{vertical-align:-2px}

/* Outline buttons: lighter border, tinted hover instead of harsh fill */
.btn-outline-secondary{border-color:#d7dbe0;color:#4b5563;background:#fff}
.btn-outline-secondary:hover{background:#f1f5f9;border-color:#c3c9d1;color:#111827}
.btn-outline-primary:hover,.btn-outline-danger:hover,.btn-outline-success:hover,.btn-outline-warning:hover{color:#fff}

/* Button lists / groups: never let buttons touch each other */
.btn-list{gap:.45rem}
.btn-group{gap:.4rem}
.btn-group>.btn{border-radius:9px !important}
.btn-group>.btn:not(:first-child){margin-left:0}

/* Filter chips (All / Pending / WhatsApp Ready …) */
.filter-chips{display:flex;flex-wrap:wrap;gap:.45rem}
.filter-chips .btn{border-radius:999px;padding:.38rem .95rem;border:1px solid #dfe3e8;background:#fff;color:#475569;font-size:.83rem;box-shadow:none}
.filter-chips .btn:hover{background:#f1f5f9;border-color:#cbd5e1;color:#0f172a;transform:none;box-shadow:0 2px 6px rgba(15,23,42,.08)}
.filter-chips .btn.active{background:var(--tblr-primary);border-color:var(--tblr-primary);color:#fff;box-shadow:0 3px 8px rgba(32,107,196,.3)}
.filter-chips .btn.active .badge{background:rgba(255,255,255,.25) !important;color:#fff !important}

/* Inputs sit nicer next to the new buttons */
.form-control,.form-select{border-radius:9px}
.input-group>.form-control:not(:last-child),.input-group>.form-select:not(:last-child){border-top-right-radius:9px;border-bottom-right-radius:9px}
.input-group>.btn:not(:first-child){border-top-left-radius:9px;border-bottom-left-radius:9px;margin-left:.4rem}
.input-group{gap:0}
.card{border-radius:12px}
</style>
</head>
<body class="layout-fluid">
@php $adminUser = auth()->user(); @endphp
<div class="page">

  <aside class="navbar navbar-vertical navbar-expand-lg" data-bs-theme="dark">
    <div class="container-fluid">
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#sidebar-menu">
        <span class="navbar-toggler-icon"></span>
      </button>
      <h1 class="navbar-brand navbar-brand-autodark">
        <a href="{{ route('admin.dashboard') }}" class="text-decoration-none d-inline-block py-1"><img src="{{ brand_logo(true) }}" alt="{{ setting('site_name', 'Secure Mart') }}" style="height:auto;width:100%;max-width:190px"></a>
      </h1>
      <div class="collapse navbar-collapse" id="sidebar-menu">
        <ul class="navbar-nav pt-lg-3">

          @if($adminUser->canSection('dashboard'))
          <li class="nav-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
            <a class="nav-link" href="{{ route('admin.dashboard') }}">
              <span class="nav-link-icon"><svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12l-2 0l9 -9l9 9l-2 0"/><path d="M5 12v7a2 2 0 0 0 2 2h10a2 2 0 0 0 2 -2v-7"/><path d="M9 21v-6a2 2 0 0 1 2 -2h2a2 2 0 0 1 2 2v6"/></svg></span>
              <span class="nav-link-title">Dashboard</span>
            </a>
          </li>
          @endif

          @if($adminUser->canSection('incomplete'))
          <li class="nav-item {{ request()->routeIs('admin.incomplete.*') ? 'active' : '' }}">
            <a class="nav-link" href="{{ route('admin.incomplete.index') }}">
              <span class="nav-link-icon"><svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 11a8.1 8.1 0 0 0 -15.5 -2m-.5 -4v4h4"/><path d="M4 13a8.1 8.1 0 0 0 15.5 2m.5 4v-4h-4"/></svg></span>
              <span class="nav-link-title">Incomplete Orders</span>
            </a>
          </li>
          @endif

          @if($adminUser->canSection('orders'))
          <li class="nav-item dropdown {{ request()->routeIs('admin.orders.*') ? 'active' : '' }}">
            <a class="nav-link dropdown-toggle {{ request()->routeIs('admin.orders.*') ? 'show' : '' }}" href="#navbar-orders" data-bs-toggle="dropdown" data-bs-auto-close="false" role="button" aria-expanded="{{ request()->routeIs('admin.orders.*') ? 'true' : 'false' }}">
              <span class="nav-link-icon"><svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M6 19m-2 0a2 2 0 1 0 4 0a2 2 0 1 0 -4 0"/><path d="M17 19m-2 0a2 2 0 1 0 4 0a2 2 0 1 0 -4 0"/><path d="M17 17h-11v-14h-2"/><path d="M6 5l14 1l-1 7h-13"/></svg></span>
              <span class="nav-link-title">Orders
                @php
                  $navScopedAgent = $adminUser->isScopedCallAgent();
                  $pendingCount = \App\Models\Order::where('status', 'pending')
                      ->when($navScopedAgent, fn ($q) => $q->where('assigned_to', $adminUser->id))
                      ->when(! $navScopedAgent, fn ($q) => $q->whereNull('assigned_to'))
                      ->count();
                @endphp
                @if($pendingCount)<span class="badge bg-red text-red-fg ms-2">{{ $pendingCount }}</span>@endif
              </span>
            </a>
            <div class="dropdown-menu {{ request()->routeIs('admin.orders.*') ? 'show' : '' }}">
              @php
                $orderCounts = \App\Models\Order::when($navScopedAgent, fn ($q) => $q->where('assigned_to', $adminUser->id))
                    ->selectRaw('status, COUNT(*) as c')->groupBy('status')->pluck('c', 'status');
                $orderTotal = $orderCounts->sum();
                if (! $navScopedAgent) { $orderCounts['pending'] = $pendingCount; }
              @endphp
              <a class="dropdown-item {{ request()->routeIs('admin.orders.index') && ! request('status') ? 'active' : '' }}" href="{{ route('admin.orders.index') }}">
                All Orders <span class="badge bg-secondary-lt ms-auto">{{ $orderTotal }}</span>
              </a>
              @foreach(\App\Models\Order::statuses() as $navStatus)
                <a class="dropdown-item {{ request('status') === $navStatus ? 'active' : '' }}" href="{{ route('admin.orders.index', ['status' => $navStatus]) }}">
                  {{ ucfirst($navStatus) }} <span class="badge bg-secondary-lt ms-auto">{{ $orderCounts[$navStatus] ?? 0 }}</span>
                </a>
              @endforeach
            </div>
          </li>
          @endif

          @if($adminUser->canSection('callcenter'))
          <li class="nav-item {{ request()->routeIs('admin.call-center.*') ? 'active' : '' }}">
            <a class="nav-link" href="{{ route('admin.call-center.index') }}">
              <span class="nav-link-icon"><svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 14v-3a8 8 0 1 1 16 0v3"/><path d="M18 19c0 1.657 -2.686 3 -6 3"/><path d="M4 14a2 2 0 0 1 2 -2h1a2 2 0 0 1 2 2v3a2 2 0 0 1 -2 2h-1a2 2 0 0 1 -2 -2v-3z"/><path d="M15 14a2 2 0 0 1 2 -2h1a2 2 0 0 1 2 2v3a2 2 0 0 1 -2 2h-1a2 2 0 0 1 -2 -2v-3z"/></svg></span>
              <span class="nav-link-title">Call Center</span>
            </a>
          </li>
          @endif

          @if($adminUser->canSection('products'))
          <li class="nav-item {{ request()->routeIs('admin.products.*') ? 'active' : '' }}">
            <a class="nav-link" href="{{ route('admin.products.index') }}">
              <span class="nav-link-icon"><svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3l8 4.5l0 9l-8 4.5l-8 -4.5l0 -9l8 -4.5"/><path d="M12 12l8 -4.5"/><path d="M12 12l0 9"/><path d="M12 12l-8 -4.5"/></svg></span>
              <span class="nav-link-title">Products</span>
            </a>
          </li>
          @endif

          @if($adminUser->canSection('categories'))
          <li class="nav-item {{ request()->routeIs('admin.categories.*') ? 'active' : '' }}">
            <a class="nav-link" href="{{ route('admin.categories.index') }}">
              <span class="nav-link-icon"><svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 4h6v6h-6z"/><path d="M14 4h6v6h-6z"/><path d="M4 14h6v6h-6z"/><path d="M17 17m-3 0a3 3 0 1 0 6 0a3 3 0 1 0 -6 0"/></svg></span>
              <span class="nav-link-title">Categories</span>
            </a>
          </li>
          @endif

          @if($adminUser->canSection('reviews'))
          <li class="nav-item {{ request()->routeIs('admin.reviews.*') ? 'active' : '' }}">
            <a class="nav-link" href="{{ route('admin.reviews.index') }}">
              <span class="nav-link-icon"><svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 17.75l-6.172 3.245l1.179 -6.873l-5 -4.867l6.9 -1l3.086 -6.253l3.086 6.253l6.9 1l-5 4.867l1.179 6.873z"/></svg></span>
              <span class="nav-link-title">Reviews</span>
            </a>
          </li>
          @endif

          @if($adminUser->canSection('landing'))
          <li class="nav-item dropdown {{ request()->routeIs('admin.landing.*') ? 'active' : '' }}">
            <a class="nav-link dropdown-toggle {{ request()->routeIs('admin.landing.*') ? 'show' : '' }}" href="#navbar-landing" data-bs-toggle="dropdown" data-bs-auto-close="false" role="button" aria-expanded="{{ request()->routeIs('admin.landing.*') ? 'true' : 'false' }}">
              <span class="nav-link-icon"><svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 5a2 2 0 0 1 2 -2h14a2 2 0 0 1 2 2v14a2 2 0 0 1 -2 2h-14a2 2 0 0 1 -2 -2v-14z"/><path d="M3 9h18"/><path d="M9 13h6"/><path d="M9 17h3"/></svg></span>
              <span class="nav-link-title">Landing Page</span>
            </a>
            <div class="dropdown-menu {{ request()->routeIs('admin.landing.*') ? 'show' : '' }}">
              <a class="dropdown-item {{ request()->routeIs('admin.landing.create') ? 'active' : '' }}" href="{{ route('admin.landing.create') }}">Create</a>
              <a class="dropdown-item {{ request()->routeIs('admin.landing.index') ? 'active' : '' }}" href="{{ route('admin.landing.index') }}">Manage</a>
            </div>
          </li>
          @endif

          @if($adminUser->canSection('sliders'))
          <li class="nav-item {{ request()->routeIs('admin.sliders.*') ? 'active' : '' }}">
            <a class="nav-link" href="{{ route('admin.sliders.index') }}">
              <span class="nav-link-icon"><svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M15 8h.01"/><path d="M3 6a3 3 0 0 1 3 -3h12a3 3 0 0 1 3 3v12a3 3 0 0 1 -3 3h-12a3 3 0 0 1 -3 -3v-12z"/><path d="M3 16l5 -5c.928 -.893 2.072 -.893 3 0l5 5"/><path d="M14 14l1 -1c.928 -.893 2.072 -.893 3 0l3 3"/></svg></span>
              <span class="nav-link-title">Banner &amp; Sliders</span>
            </a>
          </li>
          @endif

          @if($adminUser->canSection('coupons'))
          <li class="nav-item {{ request()->routeIs('admin.coupons.*') ? 'active' : '' }}">
            <a class="nav-link" href="{{ route('admin.coupons.index') }}">
              <span class="nav-link-icon"><svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 15l6 -6"/><circle cx="9.5" cy="9.5" r=".5" fill="currentColor"/><circle cx="14.5" cy="14.5" r=".5" fill="currentColor"/><path d="M5 7.2a2.2 2.2 0 0 1 2.2 -2.2h1a2.2 2.2 0 0 0 1.55 -.64l.7 -.7a2.2 2.2 0 0 1 3.12 0l.7 .7a2.2 2.2 0 0 0 1.55 .64h1a2.2 2.2 0 0 1 2.2 2.2v1a2.2 2.2 0 0 0 .64 1.55l.7 .7a2.2 2.2 0 0 1 0 3.12l-.7 .7a2.2 2.2 0 0 0 -.64 1.55v1a2.2 2.2 0 0 1 -2.2 2.2h-1a2.2 2.2 0 0 0 -1.55 .64l-.7 .7a2.2 2.2 0 0 1 -3.12 0l-.7 -.7a2.2 2.2 0 0 0 -1.55 -.64h-1a2.2 2.2 0 0 1 -2.2 -2.2v-1a2.2 2.2 0 0 0 -.64 -1.55l-.7 -.7a2.2 2.2 0 0 1 0 -3.12l.7 -.7a2.2 2.2 0 0 0 .64 -1.55v-1"/></svg></span>
              <span class="nav-link-title">Coupons</span>
            </a>
          </li>
          @endif

          @if($adminUser->canSection('dealers'))
          <li class="nav-item {{ request()->routeIs('admin.dealers.*') ? 'active' : '' }}">
            <a class="nav-link" href="{{ route('admin.dealers.index') }}">
              <span class="nav-link-icon"><svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 11a3 3 0 1 0 6 0a3 3 0 0 0 -6 0"/><path d="M17.657 16.657l-4.243 4.243a2 2 0 0 1 -2.827 0l-4.244 -4.243a8 8 0 1 1 11.314 0z"/></svg></span>
              <span class="nav-link-title">Dealers</span>
            </a>
          </li>
          @php
            $newDealerApplications = \App\Models\DealerApplication::where('status', 'new')->count();
          @endphp
          <li class="nav-item {{ request()->routeIs('admin.dealer-applications.*') ? 'active' : '' }}">
            <a class="nav-link" href="{{ route('admin.dealer-applications.index') }}">
              <span class="nav-link-icon"><svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 3v4a1 1 0 0 0 1 1h4"/><path d="M17 21h-10a2 2 0 0 1 -2 -2v-14a2 2 0 0 1 2 -2h7l5 5v11a2 2 0 0 1 -2 2z"/><path d="M9 17h6"/><path d="M9 13h6"/></svg></span>
              <span class="nav-link-title">Dealer Applications</span>
              @if($newDealerApplications)<span class="badge bg-red text-white ms-2">{{ $newDealerApplications }}</span>@endif
            </a>
          </li>
          @endif

          @if($adminUser->canSection('gallery'))
          <li class="nav-item {{ request()->routeIs('admin.gallery.*') ? 'active' : '' }}">
            <a class="nav-link" href="{{ route('admin.gallery.index') }}">
              <span class="nav-link-icon"><svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M15 8h.01"/><path d="M3 6a3 3 0 0 1 3 -3h12a3 3 0 0 1 3 3v12a3 3 0 0 1 -3 3h-12a3 3 0 0 1 -3 -3v-12z"/><path d="M3 16l5 -5c.928 -.893 2.072 -.893 3 0l5 5"/><path d="M14 14l1 -1c.928 -.893 2.072 -.893 3 0l3 3"/></svg></span>
              <span class="nav-link-title">Photo Gallery</span>
            </a>
          </li>
          @endif

          @if($adminUser->canSection('notices'))
          <li class="nav-item {{ request()->routeIs('admin.notices.*') ? 'active' : '' }}">
            <a class="nav-link" href="{{ route('admin.notices.index') }}">
              <span class="nav-link-icon"><svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 8a3 3 0 0 1 0 6"/><path d="M10 8v11a1 1 0 0 1 -1 1h-1a1 1 0 0 1 -1 -1v-5"/><path d="M12 8l4.524 -3.77a.9 .9 0 0 1 1.476 .692v12.156a.9 .9 0 0 1 -1.476 .692l-4.524 -3.77h-8a1 1 0 0 1 -1 -1v-4a1 1 0 0 1 1 -1h8"/></svg></span>
              <span class="nav-link-title">Notice Board</span>
            </a>
          </li>
          @endif

          @if($adminUser->canSection('careers'))
          @php
            $newApplications = \App\Models\JobApplication::where('status', 'new')->count();
          @endphp
          <li class="nav-item {{ request()->routeIs('admin.jobs.*', 'admin.applications.*') ? 'active' : '' }}">
            <a class="nav-link" href="{{ route('admin.applications.index') }}">
              <span class="nav-link-icon"><svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 9a2 2 0 0 1 2 -2h14a2 2 0 0 1 2 2v9a2 2 0 0 1 -2 2h-14a2 2 0 0 1 -2 -2z"/><path d="M8 7v-2a2 2 0 0 1 2 -2h4a2 2 0 0 1 2 2v2"/><path d="M3 13a20 20 0 0 0 18 0"/></svg></span>
              <span class="nav-link-title">Careers</span>
              @if($newApplications)<span class="badge bg-red text-white ms-2">{{ $newApplications }}</span>@endif
            </a>
          </li>
          @endif

          @if($adminUser->canSection('users') || $adminUser->canSection('customers'))
          <li class="nav-item dropdown {{ request()->routeIs('admin.users.*', 'admin.roles.*', 'admin.permissions.*', 'admin.customers.*') ? 'active' : '' }}">
            <a class="nav-link dropdown-toggle {{ request()->routeIs('admin.users.*', 'admin.roles.*', 'admin.permissions.*', 'admin.customers.*') ? 'show' : '' }}" href="#navbar-users" data-bs-toggle="dropdown" data-bs-auto-close="false" role="button" aria-expanded="false">
              <span class="nav-link-icon"><svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 7m-4 0a4 4 0 1 0 8 0a4 4 0 1 0 -8 0"/><path d="M3 21v-2a4 4 0 0 1 4 -4h4a4 4 0 0 1 4 4v2"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/><path d="M21 21v-2a4 4 0 0 0 -3 -3.85"/></svg></span>
              <span class="nav-link-title">Users</span>
            </a>
            <div class="dropdown-menu {{ request()->routeIs('admin.users.*', 'admin.roles.*', 'admin.permissions.*', 'admin.customers.*') ? 'show' : '' }}">
              @if($adminUser->canSection('users'))
                <a class="dropdown-item {{ request()->routeIs('admin.users.*') ? 'active' : '' }}" href="{{ route('admin.users.index') }}">User</a>
                <a class="dropdown-item {{ request()->routeIs('admin.roles.*') ? 'active' : '' }}" href="{{ route('admin.roles.index') }}">Roles</a>
                <a class="dropdown-item {{ request()->routeIs('admin.permissions.*') ? 'active' : '' }}" href="{{ route('admin.permissions.index') }}">Permissions</a>
              @endif
              @if($adminUser->canSection('customers'))
                <a class="dropdown-item {{ request()->routeIs('admin.customers.*') ? 'active' : '' }}" href="{{ route('admin.customers.index') }}">Customers</a>
              @endif
            </div>
          </li>
          @endif

          @if($adminUser->canSection('customers'))
          <li class="nav-item {{ request()->routeIs('admin.product-customers.*') ? 'active' : '' }}">
            <a class="nav-link" href="{{ route('admin.product-customers.index') }}">
              <span class="nav-link-icon"><svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3l8 4.5l0 9l-8 4.5l-8 -4.5l0 -9l8 -4.5"/><path d="M12 12l8 -4.5"/><path d="M12 12l0 9"/><path d="M12 12l-8 -4.5"/><path d="M16 5.25l-8 4.5"/></svg></span>
              <span class="nav-link-title">Product Customers</span>
            </a>
          </li>
          @endif

          @if($adminUser->canSection('settings'))
          <li class="nav-item dropdown {{ request()->routeIs('admin.settings', 'admin.pages.*') ? 'active' : '' }}">
            <a class="nav-link dropdown-toggle {{ request()->routeIs('admin.settings', 'admin.pages.*') ? 'show' : '' }}" href="#navbar-settings" data-bs-toggle="dropdown" data-bs-auto-close="false" role="button" aria-expanded="false">
              <span class="nav-link-icon"><svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M10.325 4.317c.426 -1.756 2.924 -1.756 3.35 0a1.724 1.724 0 0 0 2.573 1.066c1.543 -.94 3.31 .826 2.37 2.37a1.724 1.724 0 0 0 1.065 2.572c1.756 .426 1.756 2.924 0 3.35a1.724 1.724 0 0 0 -1.066 2.573c.94 1.543 -.826 3.31 -2.37 2.37a1.724 1.724 0 0 0 -2.572 1.065c-.426 1.756 -2.924 1.756 -3.35 0a1.724 1.724 0 0 0 -2.573 -1.066c-1.543 .94 -3.31 -.826 -2.37 -2.37a1.724 1.724 0 0 0 -1.065 -2.572c-1.756 -.426 -1.756 -2.924 0 -3.35a1.724 1.724 0 0 0 1.066 -2.573c-.94 -1.543 .826 -3.31 2.37 -2.37c1 .608 2.296 .07 2.572 -1.065z"/><path d="M12 12m-3 0a3 3 0 1 0 6 0a3 3 0 1 0 -6 0"/></svg></span>
              <span class="nav-link-title">Site Setting</span>
            </a>
            <div class="dropdown-menu {{ request()->routeIs('admin.settings', 'admin.pages.*') ? 'show' : '' }}">
              @foreach(\App\Http\Controllers\Admin\SettingController::SECTIONS as $key => $label)
                <a class="dropdown-item {{ request()->routeIs('admin.settings') && request()->route('section', 'general') === $key ? 'active' : '' }}" href="{{ route('admin.settings', $key) }}">{{ $label }}</a>
              @endforeach
              <a class="dropdown-item {{ request()->routeIs('admin.pages.*') ? 'active' : '' }}" href="{{ route('admin.pages.index') }}">Create Page</a>
            </div>
          </li>

          <li class="nav-item {{ request()->routeIs('admin.blocks.*') ? 'active' : '' }}">
            <a class="nav-link" href="{{ route('admin.blocks.index') }}">
              <span class="nav-link-icon"><svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3a9 9 0 1 0 0 18a9 9 0 0 0 0 -18z"/><path d="M5.7 5.7l12.6 12.6"/></svg></span>
              <span class="nav-link-title">IP Block</span>
            </a>
          </li>
          @endif

          @if($adminUser->canSection('reports'))
          <li class="nav-item {{ request()->routeIs('admin.reports') ? 'active' : '' }}">
            <a class="nav-link" href="{{ route('admin.reports') }}">
              <span class="nav-link-icon"><svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 3v18h18"/><path d="M20 18v3"/><path d="M16 16v5"/><path d="M12 13v8"/><path d="M8 16v5"/><path d="M3 11c6 0 5 -5 9 -5s3 5 9 5"/></svg></span>
              <span class="nav-link-title">Reports</span>
            </a>
          </li>
          @endif

        </ul>
      </div>
    </div>
  </aside>

  <div class="page-wrapper">
    <header class="navbar navbar-expand-md d-print-none">
      <div class="container-xl">
        <div class="navbar-nav flex-row order-md-last align-items-center gap-3 topbar-actions ms-auto">
          @if($adminUser?->canSection('settings'))
            {{-- One-click price off / on for the whole website. --}}
            <form action="{{ route('admin.settings.prices') }}" method="POST" class="price-toggle">
              @csrf
              <button type="submit" role="switch" aria-checked="{{ prices_hidden() ? 'false' : 'true' }}" class="btn btn-sm {{ prices_hidden() ? 'btn-danger' : 'btn-outline-secondary' }}"
                title="{{ prices_hidden() ? 'Prices are hidden and ordering is closed. Click to show prices again.' : 'Click to hide every price and close online ordering.' }}">
                <span class="price-toggle-dot" aria-hidden="true"></span>
                {{ prices_hidden() ? 'Prices off' : 'Prices on' }}
              </button>
            </form>
          @endif
          @if($adminUser?->canSection('dealers'))
            {{-- One-click dealer system off / on: Find a Dealer, Dealer Price, dealership form and dealer sections. --}}
            <form action="{{ route('admin.dealers.system') }}" method="POST" class="price-toggle">
              @csrf
              <button type="submit" role="switch" aria-checked="{{ dealers_enabled() ? 'true' : 'false' }}" class="btn btn-sm {{ dealers_enabled() ? 'btn-outline-secondary' : 'btn-danger' }}"
                title="{{ dealers_enabled() ? 'Click to hide Find a Dealer and Dealer Price from the website. The dealership form stays open.' : 'The dealer system is hidden from the website. Click to show it again.' }}">
                <span class="price-toggle-dot" aria-hidden="true"></span>
                {{ dealers_enabled() ? 'Dealers on' : 'Dealers off' }}
              </button>
            </form>
          @endif
          <a href="{{ route('home') }}" target="_blank" class="btn btn-primary btn-sm visit-btn" aria-label="Visit Site">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="me-1"><path d="M3 12a9 9 0 1 0 18 0a9 9 0 0 0 -18 0"/><path d="M3.6 9h16.8"/><path d="M3.6 15h16.8"/><path d="M11.5 3a17 17 0 0 0 0 18"/><path d="M12.5 3a17 17 0 0 1 0 18"/></svg>
            <span class="visit-label">Visit Site</span>
          </a>
          <div class="dropdown">
            <a href="#" class="nav-link d-flex lh-1 text-reset p-0" data-bs-toggle="dropdown">
              <span class="avatar avatar-sm avatar-initial rounded-circle">{{ strtoupper(substr($adminUser->name ?? 'A', 0, 1)) }}</span>
              <div class="d-none d-xl-block ps-2">
                <div>{{ $adminUser->name ?? '' }}</div>
                <div class="mt-1 small text-secondary">{{ $adminUser->is_admin ? 'Super Admin' : ($adminUser->role->name ?? 'Staff') }}</div>
              </div>
            </a>
            <div class="dropdown-menu dropdown-menu-end">
              <form action="{{ route('admin.logout') }}" method="POST">
                @csrf
                <button class="dropdown-item" type="submit">Logout</button>
              </form>
            </div>
          </div>
        </div>
      </div>
    </header>

    <div class="page-body">
      <div class="container-xl">
        @if(session('success'))
          <div class="alert alert-success alert-dismissible" role="alert">
            {{ session('success') }}
            <a class="btn-close" data-bs-dismiss="alert"></a>
          </div>
        @endif
        @if(session('error'))
          <div class="alert alert-danger alert-dismissible" role="alert">
            {{ session('error') }}
            <a class="btn-close" data-bs-dismiss="alert"></a>
          </div>
        @endif
        @yield('content')
      </div>
    </div>

    <footer class="footer footer-transparent d-print-none">
      <div class="container-xl text-center text-secondary">
        {{ setting('site_name') }} Admin
      </div>
    </footer>
  </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/@tabler/core@1.0.0/dist/js/tabler.min.js"></script>
@stack('scripts')
</body>
</html>
