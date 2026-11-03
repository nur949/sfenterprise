<!DOCTYPE html>
<html lang="bn">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>@yield('title') | {{ setting('site_name') }}</title>
<link rel="icon" type="image/png" href="{{ brand_favicon() }}">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Hind+Siliguri:wght@400;500;600;700&display=swap" rel="stylesheet">
<style>
:root{--vb-green:#0e9f6e;--vb-green-dark:#057a55;--vb-red:#e02424}
body{font-family:'Hind Siliguri','Segoe UI',sans-serif;background:#f8fafc;color:#1f2937}
a{text-decoration:none}
.price-old{color:#9ca3af;text-decoration:line-through}
.price-new{color:var(--vb-green-dark);font-weight:700}
.section-title{font-weight:700;position:relative;padding-bottom:.4rem}
.section-title:after{content:"";position:absolute;left:0;bottom:0;width:60px;height:3px;background:var(--vb-green);border-radius:2px}
.wa-float{position:fixed;bottom:22px;right:22px;z-index:1050;background:#25d366;width:54px;height:54px;border-radius:50%;display:flex;align-items:center;justify-content:center;box-shadow:0 4px 14px rgba(0,0,0,.25)}
.lp-footer{color:#9ca3af;font-size:.85rem;text-align:center;padding:1.4rem 0 2rem}
.lp-footer a{color:var(--vb-green-dark);font-weight:600}
</style>
@if(count(fb_all_pixels()))
<script>
!function(f,b,e,v,n,t,s){if(f.fbq)return;n=f.fbq=function(){n.callMethod?n.callMethod.apply(n,arguments):n.queue.push(arguments)};if(!f._fbq)f._fbq=n;n.push=n;n.loaded=!0;n.version='2.0';n.queue=[];t=b.createElement(e);t.async=!0;t.src=v;s=b.getElementsByTagName(e)[0];s.parentNode.insertBefore(t,s)}(window,document,'script','https://connect.facebook.net/en_US/fbevents.js');
@foreach(fb_all_pixels() as $pixel)
fbq('init', '{{ $pixel['id'] }}');
@endforeach
fbq('track', 'PageView');
@if(session('fb_event'))
fbq('track', @json(session('fb_event')['name']), @json(session('fb_event')['params'] ?? []));
@endif
</script>
@stack('pixel')
@endif
@if(setting('gtm_id'))
<script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src='https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);})(window,document,'script','dataLayer','{{ setting('gtm_id') }}');</script>
@endif
@if(setting('ga_id'))
<script async src="https://www.googletagmanager.com/gtag/js?id={{ setting('ga_id') }}"></script>
<script>window.dataLayer=window.dataLayer||[];function gtag(){dataLayer.push(arguments);}gtag('js',new Date());gtag('config','{{ setting('ga_id') }}');</script>
@endif
@stack('head')
</head>
<body>

@yield('content')

<footer class="lp-footer">
  <img src="{{ brand_logo() }}" alt="{{ setting('site_name') }}" style="height:80px;width:auto;display:block;margin:0 auto .6rem" loading="lazy">
  &copy; {{ date('Y') }} {{ setting('site_name') }} | হটলাইন: <a href="tel:{{ setting('hotline') }}">{{ setting('hotline') }}</a>
</footer>

<a class="wa-float" href="https://wa.me/{{ setting('whatsapp') }}" target="_blank" rel="noopener" aria-label="WhatsApp">
  <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 24 24" fill="#fff"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 0 1-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 0 1-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 0 1 2.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0 0 12.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 0 0 5.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 0 0-3.48-8.413Z"/></svg>
</a>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>
