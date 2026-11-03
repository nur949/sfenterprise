@php
  $siteName = setting('site_name', 'SF Enterprise');
  $tagline = setting('site_tagline', 'Pollo Supreme and Nexcell batteries');
  $menuCats = \App\Models\Category::menu();
  $cartCount = \App\Services\Cart::count();
  $wishCount = count(wishlist_ids());
  $aboutPage = \App\Models\Page::where('slug', 'about-us')->where('is_active', true)->exists();
  $hotlines = array_values(array_filter(array_map('trim', explode(',', (string) setting('hotline')))));
  $tel = fn ($n) => 'tel:'.preg_replace('/[^\d+]/', '', $n);

  // Menu bar: every battery category with a dropdown of its sub-categories and brands, then the store pages.
  $brandRows = \App\Models\Product::where('is_active', true)->whereNotNull('brand')
      ->select('category_id', 'brand')->distinct()->orderBy('brand')->get();
  $menu = $menuCats->map(function ($c) use ($brandRows) {
      $ids = $c->activeChildren->pluck('id')->push($c->id)->all();
      $sub = $c->activeChildren->map(fn ($ch) => [$ch->name, route('category', $ch->slug)])->all();
      foreach ($brandRows->whereIn('category_id', $ids)->pluck('brand')->unique() as $brand) {
          $sub[] = [$brand, route('category', ['slug' => $c->slug, 'brand' => $brand])];
      }
      $sub[] = ['All '.$c->name, route('category', $c->slug)];

      return ['name' => $c->name, 'url' => route('category', $c->slug), 'on' => request()->is('category/'.$c->slug), 'sub' => $sub];
  })->all();
  $menu[] = ['name' => 'Offers', 'url' => route('collection', 'deals'), 'on' => request()->is('collection/deals'), 'sub' => [
      ['Current Deals', route('collection', 'deals')],
      ['Best Sellers', route('collection', 'best-sellers')],
      ['New Arrivals', route('collection', 'new-arrivals')],
  ]];
  if (dealers_enabled()) {
      $menu[] = ['name' => 'Dealer Price', 'url' => route('collection', 'wholesale'), 'on' => request()->is('collection/wholesale'), 'sub' => array_filter([
          ['Find a Dealer', route('dealers')],
          ['Dealer Price List', route('collection', 'wholesale')],
          ['Compare Batteries', route('compare')],
          $hotlines ? ['Call '.$hotlines[0], $tel($hotlines[0])] : null,
      ])];
  }
  $menu[] = ['name' => 'About Us', 'url' => $aboutPage ? route('page', 'about-us') : route('leadership'), 'on' => request()->is('page/about-us', 'leadership'), 'sub' => array_filter([
      $aboutPage ? ['About SF Enterprise', route('page', 'about-us')] : null,
      ['Leadership', route('leadership')],
      ['Photo Gallery', route('gallery')],
      ['Notice Board', route('notices')],
      ['Careers', route('careers')],
      ['Track Order', route('track')],
  ])];
  $half = (int) ceil(count($menu) / 2);
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>@yield('title', $siteName) | {{ $siteName }}</title>
<meta name="description" content="@yield('meta_description', $siteName.': '.$tagline.'. IPS, car, solar, easy bike and rickshaw batteries with warranty and cash on delivery across Bangladesh.')">
<meta name="theme-color" content="#081621">
<meta name="csrf-token" content="{{ csrf_token() }}">
<link rel="icon" type="image/png" href="{{ brand_favicon() }}">
<link rel="apple-touch-icon" href="{{ brand_favicon() }}">
<meta property="og:site_name" content="{{ $siteName }}">
<meta property="og:title" content="@yield('title', $siteName)">
<meta property="og:image" content="{{ brand_logo() }}">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
<link rel="preload" href="{{ asset('assets/fonts/inter-tight/InterTight-latin.woff2') }}" as="font" type="font/woff2" crossorigin>
<link rel="preload" href="{{ asset('assets/fonts/bornomala/Bornomala-Regular.ttf') }}" as="font" type="font/ttf" crossorigin>
<style>
@font-face{font-family:'Inter Tight';font-style:normal;font-weight:100 900;font-display:swap;src:url('{{ asset('assets/fonts/inter-tight/InterTight-latin-ext.woff2') }}') format('woff2');unicode-range:U+0100-02BA,U+02BD-02C5,U+02C7-02CC,U+02CE-02D7,U+02DD-02FF,U+0304,U+0308,U+0329,U+1D00-1DBF,U+1E00-1E9F,U+1EF2-1EFF,U+2020,U+20A0-20AB,U+20AD-20C0,U+2113,U+2C60-2C7F,U+A720-A7FF}
@font-face{font-family:'Inter Tight';font-style:normal;font-weight:100 900;font-display:swap;src:url('{{ asset('assets/fonts/inter-tight/InterTight-latin.woff2') }}') format('woff2');unicode-range:U+0000-00FF,U+0131,U+0152-0153,U+02BB-02BC,U+02C6,U+02DA,U+02DC,U+0304,U+0308,U+0329,U+2000-206F,U+20AC,U+2122,U+2191,U+2193,U+2212,U+2215,U+FEFF,U+FFFD}
@font-face{font-family:'Bornomala';font-style:normal;font-weight:400;font-display:swap;src:url('{{ asset('assets/fonts/bornomala/Bornomala-Regular.ttf') }}') format('truetype');unicode-range:U+0951-0952,U+0964-0965,U+0980-09FE,U+1CD0,U+1CD2,U+1CD5-1CD6,U+1CD8,U+1CE1,U+1CEA,U+1CED,U+1CF2,U+1CF5-1CF7,U+200C-200D,U+20B9,U+25CC,U+A8F1}
@font-face{font-family:'Bornomala';font-style:normal;font-weight:600 700;font-display:swap;src:url('{{ asset('assets/fonts/bornomala/Bornomala-Bold.ttf') }}') format('truetype');unicode-range:U+0951-0952,U+0964-0965,U+0980-09FE,U+1CD0,U+1CD2,U+1CD5-1CD6,U+1CD8,U+1CE1,U+1CEA,U+1CED,U+1CF2,U+1CF5-1CF7,U+200C-200D,U+20B9,U+25CC,U+A8F1}
</style>
<style>
:root{
  /* Store palette: navy header and footer, orange accent for prices and actions, blue for buy buttons */
  --main:#081621; --main-2:#102a3d;
  --accent:#ef4a23; --accent-2:#d43c18; --accent-soft:#fdebe5;
  --second:#2c3c8e; --second-2:#22306f; --second-soft:#eaecf4;
  --page:#f2f4f8; --card:#ffffff;
  --text:#111827; --muted:#6b7280; --line:#e5e7eb; --line-2:#d5d9e0;
  --ok:#15803d; --ok-soft:#e9f7ee; --star:#f59e0b;
  --r:6px; --r-lg:8px;
  --font:'Inter Tight','Bornomala','Hind Siliguri',system-ui,-apple-system,'Segoe UI',sans-serif;
  /* Names used by page styles */
  --ink:var(--main); --ink-2:#1f2a37; --ink-3:#374151;
  --red:var(--accent); --red-2:var(--accent-2); --red-soft:var(--accent-soft);
  --soft:var(--page); --soft-2:#e8ecf2; --bg:var(--page); --volt:#ffb400;
  --display:var(--font);
}
*,*::before,*::after{box-sizing:border-box}
html,body{max-width:100%;overflow-x:clip}
body{font-family:var(--font);background:var(--page);color:var(--text);font-size:15px;line-height:1.55;-webkit-font-smoothing:antialiased}
a{text-decoration:none;color:inherit}
img{max-width:100%;height:auto}
:focus-visible{outline:2px solid var(--accent);outline-offset:2px}
:lang(bn){font-family:'Bornomala',var(--font)}
.container-xl{max-width:1320px;padding-left:16px;padding-right:16px}
@media(min-width:992px){.container-xl{padding-left:8px;padding-right:8px}}
@media(min-width:992px) and (max-width:1335.98px){.container-xl{padding-left:16px;padding-right:16px}}
h1,h2,h3,h4{font-family:var(--font);letter-spacing:-.1px}
.visually-hidden-focusable:focus{position:fixed;top:8px;left:8px;z-index:3000;background:#fff;padding:8px 12px;border-radius:var(--r)}
[x-cloak]{display:none!important}
form[aria-busy=true] button{opacity:.6;pointer-events:none}

/* ---- buttons ---- */
.btn-sf{display:inline-flex;align-items:center;justify-content:center;gap:.5rem;min-height:44px;padding:0 18px;border-radius:var(--r);border:1px solid var(--accent);background:var(--accent);color:#fff;font-weight:600;font-size:15px;line-height:1;transition:background .18s,border-color .18s,color .18s;font-family:var(--font);cursor:pointer;white-space:nowrap}
.btn-sf:hover{background:var(--accent-2);border-color:var(--accent-2);color:#fff}
.btn-sf.ghost{background:#fff;color:var(--text);border-color:var(--line-2)}
.btn-sf.ghost:hover{border-color:var(--second);color:var(--second)}
.btn-sf.dark,.btn-sf.blue{background:var(--second);border-color:var(--second);color:#fff}
.btn-sf.dark:hover,.btn-sf.blue:hover{background:var(--second-2);border-color:var(--second-2)}
.btn-sf.soft{background:var(--second-soft);border-color:var(--second-soft);color:var(--second)}
.btn-sf.soft:hover{background:var(--second);border-color:var(--second);color:#fff}
.btn-sf.light{background:#fff;border-color:#fff;color:var(--main)}
.btn-sf.sm{min-height:38px;padding:0 14px;font-size:14px}
.btn-sf:disabled{opacity:.55;cursor:not-allowed}
.link-sf{display:inline-flex;align-items:center;gap:.35rem;font-weight:600;font-size:14px;color:var(--second);white-space:nowrap}
.link-sf:hover{color:var(--accent)}

/* ---- sections and titles ---- */
.sf-sec{padding-top:20px;padding-bottom:20px}
.st-title{text-align:center;margin-bottom:20px}
.st-title h2{font-size:20px;font-weight:700;color:var(--text);margin:0}
.st-title p{margin:0;color:var(--text);font-size:15px}
.sf-head{display:flex;align-items:flex-end;justify-content:space-between;gap:12px;margin-bottom:18px;flex-wrap:wrap}
.sf-head h2,.sf-h2{font-size:20px;font-weight:700;line-height:1.2;margin:0;color:var(--text)}
.sf-head p{margin:4px 0 0;color:var(--muted);max-width:60ch;font-size:14.5px}
.sf-head .tools{display:flex;align-items:center;gap:10px}
.sf-arrows{display:flex;gap:6px}
.sf-arrows button{width:38px;height:38px;border-radius:50%;border:1px solid var(--line-2);background:#fff;color:var(--text);display:flex;align-items:center;justify-content:center;transition:.18s}
.sf-arrows button:hover{background:var(--second);border-color:var(--second);color:#fff}
.sf-arrows button:disabled{opacity:.35;cursor:default;background:#fff;color:var(--text);border-color:var(--line-2)}
.box{background:var(--card);border-radius:var(--r-lg);box-shadow:0 1px 2px rgba(16,24,40,.06)}

/* ---- header ---- */
.st-header{background:var(--main);color:#fff;position:relative;z-index:41}
.st-header .inner{display:flex;align-items:center;gap:20px;min-height:64px;padding:8px 0}
.st-logo{flex:0 0 auto;display:block}
.st-logo img{height:34px;width:auto;display:block}
.sf-search{position:relative;flex:1;display:flex;align-items:center;height:40px;background:#fff;border-radius:var(--r-lg)}
.sf-search input{flex:1;min-width:0;border:0;outline:none;font-size:16px;font-family:var(--font);background:transparent;height:100%;padding:0 12px;color:var(--text);border-radius:var(--r-lg)}
.sf-search input::-webkit-search-cancel-button{display:none}
.sf-search button{width:42px;height:100%;border:0;background:none;color:var(--text);opacity:.5;display:flex;align-items:center;justify-content:center}
.sf-search button:hover{opacity:1;color:var(--accent)}
.st-links{display:flex;align-items:center;gap:20px}
.st-link{display:flex;align-items:center;gap:12px;color:#fff;min-height:44px;line-height:1.25}
.st-link svg{color:var(--accent);flex:0 0 auto}
.st-link b{display:block;font-weight:400;font-size:14px}
.st-link small{display:block;font-size:11px;opacity:.6}
.st-link:hover b{color:var(--accent)}
.st-call{display:inline-flex;align-items:center;gap:.5rem;min-height:44px;padding:0 16px;border-radius:var(--r);background:var(--second);color:#fff;font-weight:600;font-size:14px;white-space:nowrap;margin-left:4px}
.st-call:hover{background:#fff;color:var(--main)}
.st-mob{display:none;align-items:center;gap:14px;color:#fff}
.st-icon{position:relative;width:44px;height:44px;display:flex;align-items:center;justify-content:center;border:0;background:none;color:#fff;border-radius:var(--r)}
.st-icon:hover{background:rgba(255,255,255,.08)}
.st-icon .n{position:absolute;top:2px;left:0;font-size:12px;font-weight:700;color:var(--accent);line-height:1}
.st-burger{display:none}
.st-msearch{display:none}

/* ---- category menu with hover dropdowns ---- */
.st-menu{background:#fff;box-shadow:0 1px 2px rgba(16,24,40,.08);position:sticky;top:0;z-index:40}
.st-menu>div>ul{list-style:none;margin:0 auto;padding:0;display:flex;justify-content:space-between;gap:12px}
.st-menu li{position:relative}
.st-menu .top{display:block;padding:12px 0;font-weight:600;font-size:14px;color:var(--text);white-space:nowrap}
.st-menu .top:hover,.st-menu li:hover>.top,.st-menu .top.on{color:var(--accent)}
.st-drop{position:absolute;top:100%;left:0;z-index:50;width:208px;list-style:none;margin:0;padding:4px 0;background:#fff;border-top:4px solid var(--accent);box-shadow:0 4px 12px rgba(16,24,40,.12);visibility:hidden;opacity:0;transform:translateY(6px);transition:opacity .15s,transform .15s,visibility .15s}
.st-menu li.end .st-drop{left:auto;right:0}
.st-menu li:hover>.st-drop,.st-menu li:focus-within>.st-drop{visibility:visible;opacity:1;transform:none}
.st-drop a{display:block;padding:7px 16px;font-size:14px;color:var(--text)}
.st-drop a:hover,.st-drop a:focus-visible{background:var(--accent);color:#fff;outline:none}

/* ---- product card ---- */
.pc{position:relative;display:flex;flex-direction:column;background:var(--card);border-radius:var(--r-lg);box-shadow:0 1px 2px rgba(16,24,40,.08);height:100%;transition:box-shadow .18s}
.pc:hover{box-shadow:0 6px 18px rgba(16,24,40,.12)}
/* Product photos are 4:3 shots on a light backdrop: fill a 4:3 frame so every card lines up. */
.pc-media{position:relative;display:block;margin:12px 12px 0;aspect-ratio:4/3;border-radius:var(--r);overflow:hidden;background:var(--page)}
.pc-media img{width:100%;height:100%;object-fit:cover;display:block;transition:transform .3s ease}
@media (hover:hover){.pc:hover .pc-media img{transform:scale(1.04)}}
.pc-badge{position:absolute;top:18px;left:18px;z-index:2;background:#6e2594;color:#fff;font-size:12px;font-weight:500;line-height:1;padding:6px 10px;border-radius:999px}
.pc-wish{position:absolute;top:16px;right:16px;z-index:3;margin:0}
.wish-btn{width:36px;height:36px;border-radius:50%;border:0;background:#fff;color:var(--muted);display:flex;align-items:center;justify-content:center;transition:.18s;box-shadow:0 1px 3px rgba(16,24,40,.12)}
.wish-btn:hover,.wish-btn[aria-pressed=true]{color:var(--accent)}
.wish-btn[aria-pressed=true] svg{fill:currentColor}
.pc-body{display:flex;flex-direction:column;flex:1;gap:8px;padding:16px}
.pc-name{font-size:15px;font-weight:600;line-height:1.4;margin:0;display:-webkit-box;-webkit-line-clamp:1;-webkit-box-orient:vertical;overflow:hidden}
.pc-name a:hover{color:var(--accent);text-decoration:underline}
.pc-spec{margin:0;font-size:14px;color:#4b5563;display:-webkit-box;-webkit-line-clamp:3;-webkit-box-orient:vertical;overflow:hidden}
.pc-price{margin-top:auto;padding-top:4px}
.pc-price .now{font-weight:600;font-size:18px;color:var(--accent)}
.pc-price .was{font-size:13px;color:var(--muted);text-decoration:line-through;margin-left:6px}
.pc-buy{display:flex;gap:6px;margin:0}
.pc-order{flex:1;min-width:0;height:40px;border:0;border-radius:var(--r);background:var(--second-soft);color:var(--second);font-weight:600;font-size:14px;font-family:var(--font);transition:.18s}
.pc-order:hover{background:var(--second);color:#fff}
.pc-cart{flex:0 0 40px;height:40px;border:0;border-radius:var(--r);background:var(--second-soft);color:var(--second);display:flex;align-items:center;justify-content:center;transition:.18s}
.pc-cart:hover{background:var(--second);color:#fff}
.pc-order:disabled,.pc-cart:disabled{background:var(--page);color:var(--muted)}
.pc-call{display:inline-flex;align-items:center;justify-content:center;gap:6px;padding:0 10px;white-space:nowrap}
.pc-call svg{flex:0 0 auto}
.pc-ask{margin:auto 0 0;padding-top:4px;font-size:13.5px;line-height:1.5;color:var(--muted)}
.pc-retail{display:block;margin-top:2px;font-size:12.5px;color:var(--muted)}
.price-off{margin:16px 0;padding:16px 18px;background:#fff;border:1px solid var(--line);border-left:3px solid var(--accent);border-radius:var(--r)}
.price-off-h{margin:0 0 4px;font-size:16px;font-weight:700;line-height:1.4;color:var(--text)}
.price-off-s{margin:0 0 14px;font-size:14px;line-height:1.6;color:var(--muted);max-width:60ch}
.price-off-acts{display:flex;flex-wrap:wrap;gap:8px}
@media(max-width:575.98px){.price-off-acts .btn-sf{flex:1 1 100%}}
@media(max-width:359.98px){.pc-call{font-size:12px;gap:4px;padding:0 6px}}

/* ---- grids and rails ---- */
.rail{display:grid;grid-auto-flow:column;grid-auto-columns:calc((100% - 4 * 20px) / 5);gap:20px;overflow-x:auto;scroll-snap-type:x mandatory;scroll-behavior:smooth;scrollbar-width:none;overscroll-behavior-x:contain;padding:2px 2px 6px}
.rail::-webkit-scrollbar{display:none}
.rail>*{scroll-snap-align:start;min-width:0}
.pgrid{display:grid;grid-template-columns:repeat(5,minmax(0,1fr));gap:20px}

/* ---- shared bits ---- */
.sf-crumb{display:flex;flex-wrap:wrap;align-items:center;gap:8px;font-size:14px;color:var(--text);padding:20px 0 12px}
.sf-crumb a{display:inline-flex;align-items:center}
.sf-crumb a:hover{color:var(--accent);text-decoration:underline}
.sf-crumb svg{color:var(--muted)}
.sf-empty{background:#fff;border-radius:var(--r-lg);padding:56px 20px;text-align:center;color:var(--muted)}
.sf-empty svg{color:var(--line-2);margin-bottom:12px}
.sf-empty h2,.sf-empty h3{font-size:20px;color:var(--text);margin-bottom:6px}
.sf-empty p{max-width:46ch;margin:0 auto 18px}
.pagination{gap:6px;flex-wrap:wrap;justify-content:center}
.pagination .page-link{border-radius:var(--r)!important;border-color:var(--line);color:var(--text);font-size:14px;min-width:40px;min-height:40px;display:flex;align-items:center;justify-content:center}
.pagination .active .page-link{background:var(--accent);border-color:var(--accent);color:#fff}
.form-control,.form-select{font-size:16px;border-color:var(--line-2);border-radius:var(--r);min-height:44px;font-family:var(--font)}
.form-control:focus,.form-select:focus{border-color:var(--second);box-shadow:0 0 0 3px rgba(44,60,142,.12)}
.prose{color:#374151;line-height:1.75;max-width:78ch}
.prose h2,.prose h3{color:var(--text);margin:1.3em 0 .5em;font-weight:600}
.prose h2{font-size:20px}.prose h3{font-size:17px}
.prose ul{padding-left:1.2rem}
.prose li{margin-bottom:.35rem}
.prose img{border-radius:var(--r-lg)}
.acid-sw{display:flex;align-items:center;gap:8px;margin-top:8px;flex-wrap:wrap}
.acid-sw .lbl{font-size:12.5px;font-weight:600;color:var(--muted)}
.acid-sw .opts{display:inline-flex;gap:4px}
.acid-sw label{position:relative;margin:0;cursor:pointer}
.acid-sw input{position:absolute;opacity:0;pointer-events:none}
.acid-sw label span{display:inline-flex;align-items:center;min-height:34px;padding:0 10px;border:1px solid var(--line-2);border-radius:999px;font-size:13px;font-weight:500;color:var(--ink-3);background:#fff}
.acid-sw input:checked+span{background:var(--second);border-color:var(--second);color:#fff}
.acid-sw input:focus-visible+span{outline:2px solid var(--accent);outline-offset:2px}

/* ---- live search ---- */
.sf-suggest{position:absolute;top:calc(100% + 6px);left:0;right:0;background:#fff;color:var(--text);border-radius:var(--r-lg);box-shadow:0 18px 40px rgba(8,22,33,.25);z-index:60;padding:6px;max-height:70vh;overflow:auto}
.sg-item{display:grid;grid-template-columns:52px minmax(0,1fr) auto;gap:12px;align-items:center;padding:8px;border-radius:var(--r)}
.sg-item:hover,.sg-item:focus{background:var(--page)}
.sg-item img{width:52px;height:52px;object-fit:contain;border-radius:4px;background:#fff}
.sg-item b{display:block;font-weight:600;color:var(--text);font-size:14.5px;line-height:1.25}
.sg-item small{display:block;color:var(--muted);font-size:12.5px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
.sg-item em{font-style:normal;font-weight:700;color:var(--accent);font-size:14.5px;white-space:nowrap}
.sg-all{display:block;text-align:center;padding:10px;font-weight:600;font-size:14px;border-top:1px solid var(--line);margin-top:4px;color:var(--second)}
.sg-empty{padding:12px;margin:0;color:var(--muted);font-size:14px}

/* ---- footer ---- */
.st-footer{background:var(--main);color:#fff;margin-top:20px}
.st-footer .top{display:grid;grid-template-columns:minmax(0,1fr) minmax(0,2fr) minmax(0,1fr);gap:40px;padding:40px 0}
.st-footer h3{font-size:14px;font-weight:600;margin:0 0 20px;color:#fff}
.st-pill{display:flex;gap:20px;width:100%;max-width:300px;padding:12px 20px;border:1px solid rgba(255,255,255,.4);border-radius:999px;margin-bottom:20px}
.st-pill:hover{border-color:var(--accent)}
.st-pill .ic{display:flex;align-items:center;padding-right:20px;border-right:1px solid rgba(255,255,255,.4)}
.st-pill small{display:block;font-size:12px;opacity:.6}
.st-pill b{display:block;color:var(--accent);font-size:18px;font-weight:400;line-height:1.3;white-space:nowrap}
.st-footer ul{list-style:none;padding:0;margin:0;display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:20px 24px}
.st-footer li{font-size:12px;color:rgba(255,255,255,.6)}
.st-footer li+li:before{content:"";display:inline-block;width:4px;height:4px;border-radius:50%;background:currentColor;margin-right:8px;vertical-align:middle}
.st-footer li a:hover{color:var(--accent)}
.st-footer .co h4{font-size:12px;font-weight:400;margin:0 0 14px}
.st-footer .co p{font-size:12px;color:rgba(255,255,255,.6);margin:0 0 20px;line-height:1.7}
.st-footer .co a{color:var(--accent);font-size:12px}
.st-footer .mid{display:flex;align-items:center;justify-content:space-between;gap:16px;flex-wrap:wrap;padding:16px 0;border-top:1px solid rgba(255,255,255,.3);border-bottom:1px solid rgba(255,255,255,.3)}
.st-footer .pay{display:flex;align-items:center;flex-wrap:wrap;gap:10px;font-size:12px;color:rgba(255,255,255,.6)}
.st-footer .pay img{display:block;width:auto;height:40px;padding:4px 10px;background:#fff;border-radius:4px}
.st-footer .social{display:flex;gap:16px}
.st-footer .social a{display:flex;color:#fff}
.st-footer .social a:hover{color:var(--accent)}
.st-footer .copy{text-align:center;padding:16px 0;font-size:12px;color:rgba(255,255,255,.6)}
.st-footer .copy a{color:#fff}
.st-footer .copy a:hover{color:var(--accent)}

/* ---- floating buttons, toast ---- */
.st-fabs{position:fixed;right:16px;bottom:16px;z-index:1050;display:flex;flex-direction:column;gap:10px;align-items:center}
.st-fab{position:relative;width:48px;height:48px;border-radius:var(--r);border:1px solid rgba(255,255,255,.2);background:var(--main);color:#fff;display:flex;align-items:center;justify-content:center;box-shadow:0 4px 10px rgba(8,22,33,.45)}
.st-fab:hover{background:var(--second);color:#fff}
.st-fab .n{position:absolute;top:-8px;left:-8px;min-width:20px;height:20px;padding:0 5px;border-radius:10px;background:var(--accent);color:#fff;font-size:11px;font-weight:700;display:flex;align-items:center;justify-content:center;line-height:1}
.st-fab.wa{background:#25d366;border-color:#25d366;border-radius:50%}
.st-fab.wa:hover{background:#1ebe5b}
.sf-toast{position:fixed;top:16px;right:16px;z-index:2000;max-width:min(360px,calc(100vw - 32px));background:var(--main);color:#fff;padding:12px 14px;border-radius:var(--r);border-left:3px solid var(--accent);box-shadow:0 12px 30px rgba(0,0,0,.25);font-size:14.5px;transition:opacity .3s,transform .3s;display:flex;align-items:flex-start;gap:10px}
.sf-toast.err{border-left-color:#ef4444}
.sf-toast.hide{opacity:0;transform:translateY(-8px);pointer-events:none}
.sf-toast button{border:0;background:none;color:#9aa0a8;padding:2px;margin-left:auto;flex:0 0 auto}
.sf-toast button:hover{color:#fff}

/* ---- drawers: menu (left) and cart (right) ---- */
.sf-overlay{position:fixed;inset:0;background:rgba(0,0,0,.4);z-index:1090}
.sf-drawer,.st-cart{position:fixed;top:0;bottom:0;width:320px;max-width:88vw;z-index:1100;display:flex;flex-direction:column;visibility:hidden;transition:transform .2s ease,visibility .2s}
.sf-drawer{left:0;transform:translateX(-100%);background:#f8f9fb}
.st-cart{right:0;transform:translateX(100%);background:#f8f9fb}
.sf-drawer.open,.st-cart.open{transform:none;visibility:visible}
.sf-drawer .hd{display:flex;align-items:center;justify-content:space-between;padding:12px 16px;background:var(--main)}
.sf-drawer .hd img{height:30px;width:auto}
.sf-drawer .close,.st-cart .close{width:40px;height:40px;border:0;background:none;color:#fff;display:flex;align-items:center;justify-content:center;margin-right:-8px}
.sf-drawer .bd{overflow-y:auto;flex:1;padding:16px}
.sf-drawer details{border-radius:var(--r)}
.sf-drawer summary{list-style:none;display:flex;align-items:center;justify-content:space-between;min-height:44px;padding:0 12px;border-radius:var(--r);font-size:14.5px;cursor:pointer}
.sf-drawer summary::-webkit-details-marker{display:none}
.sf-drawer summary:hover{background:#eceef3}
.sf-drawer summary svg{transition:transform .15s}
.sf-drawer details[open] summary svg{transform:rotate(180deg)}
.sf-drawer details a{display:flex;align-items:center;min-height:40px;padding:0 12px 0 24px;border-radius:var(--r);font-size:14px;color:#374151}
.sf-drawer details a:hover{background:#eceef3}
.sf-drawer .plain{display:flex;align-items:center;min-height:44px;padding:0 12px;border-radius:var(--r);font-size:14.5px}
.sf-drawer .plain:hover{background:#eceef3}
.st-cart .hd{display:flex;align-items:center;justify-content:space-between;padding:12px 16px;background:var(--main);color:#fff}
.st-cart .hd h2{font-size:16px;font-weight:400;text-transform:uppercase;margin:0}
#cartMini{display:flex;flex-direction:column;flex:1;min-height:0}
.cm-items{list-style:none;margin:0;padding:0;flex:1;overflow-y:auto}
.cm-items.empty{display:flex;justify-content:center}
.cm-items li{display:flex;align-items:flex-start;gap:10px;padding:8px}
.cm-items li:hover{background:#eceef3}
.cm-items li.none{padding:12px;font-size:14px}
.cm-items li.none:hover{background:none}
.cm-items img{flex:0 0 40px;width:40px;height:40px;object-fit:contain;border-radius:var(--r);background:#fff}
.cm-items .tx{flex:1;min-width:0;font-size:14px;line-height:1.4}
.cm-items .tx a:hover{color:var(--accent)}
.cm-items small{display:block;font-size:12px;color:var(--muted)}
.cm-items p{margin:2px 0 0;font-size:13.5px;font-weight:600;text-transform:uppercase}
.cm-items form{margin:0}
.cm-items button{width:32px;height:32px;border:0;border-radius:var(--r);background:#f43f5e;color:#fff;display:flex;align-items:center;justify-content:center}
.cm-items button:hover{background:#e11d48}
.cm-promo{display:flex;margin:8px}
.cm-promo input{flex:1;min-width:0;height:40px;border:1px solid var(--line-2);border-right:0;border-radius:var(--r) 0 0 var(--r);padding:0 12px;font-size:16px;font-family:var(--font);outline:none;background:#fff}
.cm-promo button{height:40px;padding:0 16px;border:0;border-radius:0 var(--r) var(--r) 0;background:var(--second);color:#fff;font-weight:600;font-size:14px}
.cm-promo.applied{justify-content:space-between;align-items:center;background:#fff;border:1px dashed var(--ok);border-radius:var(--r);padding:8px 10px;font-size:13.5px;color:var(--ok);font-weight:600}
.cm-promo.applied button{height:auto;padding:0;background:none;color:var(--accent);font-weight:500}
.cm-row{display:flex;padding:6px 8px;font-size:14.5px}
.cm-row>*{flex:1;text-align:right}
.cm-row span{color:#6b7280}
.cm-row b{font-weight:700}
.cm-row.save b{color:var(--ok)}
.cm-row.tot{border-top:1px solid var(--line);margin-top:2px}
.cm-checkout{display:flex;align-items:center;justify-content:center;width:100%;height:48px;margin-top:8px;background:var(--accent);color:#fff;font-weight:600;font-size:15px}
.cm-checkout:hover{background:var(--accent-2);color:#fff}
.cm-checkout.off{background:var(--line-2);color:#fff}

/* ---- mobile bottom dock ---- */
.st-dock{display:none}

@media(max-width:1199.98px){
  .rail{grid-auto-columns:calc((100% - 3 * 20px) / 4)}
  .pgrid{grid-template-columns:repeat(4,minmax(0,1fr))}
  .st-links .st-link:nth-child(2){display:none}
  .st-menu .top{font-size:13.5px}
  .st-footer .top{grid-template-columns:minmax(0,1fr) minmax(0,1fr)}
  .st-footer .about{grid-column:1/-1;order:3}
}
@media(max-width:991.98px){
  .st-header{position:sticky;top:0}
  .st-header .inner{gap:12px;min-height:56px;padding:6px 0}
  .st-burger{display:flex;margin-left:-10px}
  .st-header .left{flex:1}
  .st-logo img{height:30px}
  .st-header .inner>.sf-search,.st-links,.st-call{display:none}
  .st-mob{display:flex;flex:1;justify-content:flex-end}
  .st-msearch{display:block;padding:0 0 10px}
  .st-msearch[hidden]{display:none}
  .st-msearch .sf-search{display:flex}
  .st-menu{display:none}
  .rail{grid-auto-columns:calc((100% - 2 * 16px) / 3);gap:16px}
  .pgrid{grid-template-columns:repeat(3,minmax(0,1fr));gap:16px}
  .st-dock{display:grid;grid-template-columns:repeat(5,minmax(0,1fr));position:sticky;bottom:0;z-index:1040;background:var(--main);color:#fff}
  .st-dock a,.st-dock button{position:relative;display:flex;flex-direction:column;align-items:center;justify-content:center;gap:2px;min-height:64px;border:0;background:none;color:#fff;font-size:12px;font-family:var(--font);opacity:.85}
  .st-dock a.on,.st-dock a:hover,.st-dock button:hover{opacity:1;color:var(--accent)}
  .st-dock .n{position:absolute;top:8px;left:calc(50% + 4px);min-width:17px;height:17px;padding:0 4px;border-radius:9px;background:var(--accent);color:#fff;font-size:10px;font-weight:700;display:flex;align-items:center;justify-content:center}
  .st-fabs{bottom:80px}
  .st-fabs .st-fab:not(.wa){display:none}
}
@media(max-width:767.98px){
  .rail{grid-auto-columns:calc((100% - 12px) / 2.1);gap:12px}
  .pgrid{grid-template-columns:repeat(2,minmax(0,1fr));gap:12px}
  .sf-arrows{display:none}
  .st-footer .top{grid-template-columns:minmax(0,1fr);gap:32px;text-align:center}
  .st-footer .about{order:0}
  .st-pill{margin-left:auto;margin-right:auto}
  .st-footer ul{display:flex;flex-wrap:wrap;justify-content:center;gap:14px 16px}
  .st-footer li+li:before{margin-right:6px}
  .st-footer .mid{justify-content:center}
  .st-footer .pay{justify-content:center}
}
@media(max-width:575.98px){
  body{font-size:14.5px}
  .pc-media{margin:8px 8px 0}
  .pc-body{padding:10px;gap:6px}
  .pc-name{font-size:14px;-webkit-line-clamp:2}
  .pc-spec{font-size:12.5px;-webkit-line-clamp:2}
  .pc-price .now{font-size:16px}
  .pc-price .was{display:block;margin:0}
  .pc-order{font-size:13px;height:38px}
  .pc-cart{flex-basis:38px;height:38px}
  .pc-badge{top:12px;left:12px;font-size:10.5px;padding:5px 8px}
  .pc-wish{top:10px;right:10px}
  .wish-btn{width:32px;height:32px}
}
@media(max-width:359.98px){
  .pgrid{grid-template-columns:minmax(0,1fr)}
  .rail{grid-auto-columns:calc((100% - 12px) / 1.5)}
}
.st-ticker{background:#fff;border-top:1px solid var(--line);border-bottom:1px solid var(--line)}
.tk{display:flex;align-items:stretch;min-height:40px}
.tk-label{flex:0 0 auto;display:flex;align-items:center;padding:0 14px;background:var(--accent);color:#fff;font-weight:700;font-size:14px;position:relative;z-index:1}
.tk-label:hover{color:#fff;background:var(--accent-2)}
.tk-run{flex:1 1 auto;min-width:0;overflow:hidden;display:flex;align-items:center;-webkit-mask-image:linear-gradient(90deg,transparent,#000 24px,#000 calc(100% - 24px),transparent);mask-image:linear-gradient(90deg,transparent,#000 24px,#000 calc(100% - 24px),transparent)}
.tk-track{display:flex;width:max-content;animation:tk-run var(--tk-dur,40s) linear infinite}
.tk-run:hover .tk-track,.tk-run:focus-within .tk-track{animation-play-state:paused}
.tk-list{display:flex;align-items:center;flex:0 0 auto}
.tk-list a{display:inline-flex;align-items:center;gap:6px;padding:0 28px;white-space:nowrap;font-size:14px;color:var(--text);border-left:1px solid var(--line-2)}
.tk-list a:hover{color:var(--accent)}
.tk-tag{font-weight:700}
.tk-tag.job{color:var(--second)}
.tk-tag.dealer{color:var(--ok)}
.tk-tag.notice{color:var(--accent)}
.tk-brands{display:inline-flex;align-items:center;gap:8px}
.tk-brands img{height:18px;width:auto}
@keyframes tk-run{from{transform:translateX(0)}to{transform:translateX(-50%)}}
@media(max-width:575.98px){
  .tk{min-height:36px}
  .tk-label{padding:0 10px;font-size:13px}
  .tk-list a{font-size:13px;padding-left:20px;padding-right:20px}
  .tk-brands img{height:15px}
}
@media (prefers-reduced-motion:reduce){
  *{transition:none!important;scroll-behavior:auto!important;animation:none!important}
  .tk-run{overflow-x:auto;-webkit-mask-image:none;mask-image:none}
  .tk-list[aria-hidden]{display:none}
}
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
<a href="#main" class="visually-hidden-focusable">Skip to content</a>

<div class="sf-site" x-data="site" data-cart="{{ $cartCount }}" data-wish="{{ $wishCount }}" data-search-url="{{ route('search') }}" data-mini-url="{{ route('cart.mini') }}" @sf:counts.window="onCounts" @sf:cart-open.window="openCart" @sf:cart-refresh.window="refreshCart" @keydown.escape.window="closeAll">
  {{-- Read by AJAX swaps to refresh the header counts. --}}
  <span hidden data-cart-count="{{ $cartCount }}" data-wish-count="{{ $wishCount }}"></span>

  <header class="st-header">
    <div class="container-xl container">
      <div class="inner">
        <button class="st-icon st-burger" type="button" x-ref="burger" @click="openMenu" aria-controls="sfDrawer" :aria-expanded="menuExpanded" aria-expanded="false" aria-label="Open menu">{!! icon('menu', 22) !!}</button>
        <a href="{{ route('home') }}" class="st-logo" aria-label="{{ $siteName }} home">
          <img src="{{ brand_logo(true) }}" alt="{{ $siteName }}" width="1200" height="337">
        </a>
        <form action="{{ route('search') }}" class="sf-search" role="search" @click.outside="closeSuggest">
          <input type="search" name="q" value="{{ request('q') }}" placeholder="Search" aria-label="Search batteries" autocomplete="off" @input="onSearchInput" @blur="onSearchBlur" aria-controls="sfSuggest">
          <button type="submit" aria-label="Search">{!! icon('search', 17) !!}</button>
          <div class="sf-suggest" id="sfSuggest" x-ref="suggest" x-show="suggestOpen" x-cloak aria-label="Search suggestions"></div>
        </form>
        <div class="st-links">
          <a href="{{ route('collection', 'deals') }}" class="st-link">{!! icon('flame', 20) !!}<span><b>Offers</b><small>Latest Deals</small></span></a>
          @if(dealers_enabled())
            <a href="{{ route('dealers') }}" class="st-link">{!! icon('map-pin', 20) !!}<span><b>Find a Dealer</b><small>Shops near you</small></span></a>
          @else
            <a href="{{ route('compare') }}" class="st-link">{!! icon('compare', 20) !!}<span><b>Compare</b><small>Side by side</small></span></a>
          @endif
          <a href="{{ route('track') }}" class="st-link">{!! icon('truck', 20) !!}<span><b>Track Order</b><small>Order Status</small></span></a>
        </div>
        @if($hotlines)<a href="{{ $tel($hotlines[0]) }}" class="st-call">{!! icon('phone-call', 16) !!} Call Now</a>@endif
        <div class="st-mob">
          <button type="button" class="st-icon" @click="toggleSearch" :aria-expanded="searchExpanded" aria-expanded="false" aria-controls="sfMSearch" aria-label="Search">{!! icon('search', 20) !!}</button>
          <button type="button" class="st-icon" @click="openCart" :aria-label="cartLabel" aria-label="Cart, {{ $cartCount }} items">{!! icon('cart', 21) !!}<span class="n" x-text="cartCount">{{ $cartCount }}</span></button>
        </div>
      </div>
      <div class="st-msearch" id="sfMSearch" x-show="searchOpen" x-cloak>
        <form action="{{ route('search') }}" class="sf-search" role="search">
          <input type="search" name="q" value="{{ request('q') }}" placeholder="Search" aria-label="Search batteries" x-ref="msearch">
          <button type="submit" aria-label="Search">{!! icon('search', 17) !!}</button>
        </form>
      </div>
    </div>
  </header>

  <nav class="st-menu" aria-label="Battery categories">
    <div class="container-xl container">
      <ul>
        @foreach($menu as $item)
          <li class="{{ $loop->iteration > $half ? 'end' : '' }}">
            <a href="{{ $item['url'] }}" class="top {{ $item['on'] ? 'on' : '' }}" @if($item['on']) aria-current="page" @endif>{{ $item['name'] }}</a>
            <ul class="st-drop">
              @foreach($item['sub'] as [$label, $url])
                <li><a href="{{ $url }}">{{ $label }}</a></li>
              @endforeach
            </ul>
          </li>
        @endforeach
      </ul>
    </div>
  </nav>

  @include('front.partials.announce')

  {{-- Menu drawer (mobile): one collapsible group per menu item --}}
  <div class="sf-overlay" x-show="menu" x-cloak x-transition.opacity @click="closeMenu"></div>
  <aside class="sf-drawer" :class="drawerCls" id="sfDrawer" role="dialog" aria-modal="true" aria-label="Menu">
    <div class="hd">
      <img src="{{ brand_logo(true) }}" alt="{{ $siteName }}" width="1200" height="337">
      <button type="button" class="close" x-ref="drawerClose" @click="closeMenu" aria-label="Close menu">{!! icon('x', 20) !!}</button>
    </div>
    <div class="bd">
      <a href="{{ route('home') }}" class="plain">Home</a>
      @foreach($menu as $item)
        <details>
          <summary>{{ $item['name'] }} {!! icon('chevron-down', 16) !!}</summary>
          @foreach($item['sub'] as [$label, $url])
            <a href="{{ $url }}">{{ $label }}</a>
          @endforeach
        </details>
      @endforeach
      <a href="{{ route('wishlist') }}" class="plain">Saved Batteries</a>
      @if(dealers_enabled())<a href="{{ route('dealers') }}" class="plain">Find a Dealer</a>@endif
      <a href="{{ route('gallery') }}" class="plain">Photo Gallery</a>
      <a href="{{ route('notices') }}" class="plain">Notice Board</a>
      <a href="{{ route('careers') }}" class="plain">Careers</a>
      <a href="{{ route('dealership.apply') }}" class="plain">Become a Dealer</a>
      <a href="{{ route('compare') }}" class="plain">Compare Batteries</a>
    </div>
  </aside>

  {{-- Cart drawer (right): always rendered, refreshed over AJAX after changes --}}
  <div class="sf-overlay" x-show="cart" x-cloak x-transition.opacity @click="closeCart"></div>
  <aside class="st-cart" :class="cartCls" id="sfCart" role="dialog" aria-modal="true" aria-label="Your cart">
    <div class="hd">
      <h2>Your Cart</h2>
      <button type="button" class="close" x-ref="cartClose" @click="closeCart" aria-label="Close cart">{!! icon('x', 18) !!}</button>
    </div>
    @include('front.partials.cart-mini')
  </aside>

  <div class="st-fabs">
    @if(setting('whatsapp'))
      <a class="st-fab wa" href="https://wa.me/{{ setting('whatsapp') }}" target="_blank" rel="noopener" aria-label="Chat on WhatsApp"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="#fff" aria-hidden="true"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 0 1-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 0 1-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 0 1 2.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0 0 12.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 0 0 5.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 0 0-3.48-8.413Z"/></svg></a>
    @endif
    <a href="{{ route('compare') }}" class="st-fab" aria-label="Compare batteries">{!! icon('compare', 22) !!}</a>
    <button type="button" class="st-fab" @click="openCart" :aria-label="cartLabel" aria-label="Cart, {{ $cartCount }} items">{!! icon('cart', 22) !!}<span class="n" x-text="cartCount">{{ $cartCount }}</span></button>
  </div>
</div>

<div x-data="toaster" @sf:toast.window="show" data-flash="{{ session('success') ?: session('error') }}" data-flash-error="{{ session('error') ? '1' : '0' }}">
  <div :class="cls" class="sf-toast hide" role="status" aria-live="polite">
    <span x-text="message"></span>
    <button type="button" @click="hide" aria-label="Dismiss">{!! icon('x', 14) !!}</button>
  </div>
</div>
{{-- Same flash again for AJAX page swaps; ui.js reads it from the fetched page. --}}
@if(session('success') || session('error'))<span hidden data-flash="{{ session('success') ?: session('error') }}" data-flash-error="{{ session('error') ? '1' : '0' }}"></span>@endif

<main id="main">@yield('content')</main>

<footer class="st-footer">
  <div class="container-xl container">
    <div class="top">
      <div>
        <h3>Support</h3>
        @if($hotlines)
          <a href="{{ $tel($hotlines[0]) }}" class="st-pill"><span class="ic">{!! icon('phone-call', 18) !!}</span><span><small>{{ setting('support_hours', '9 AM - 8 PM') }}</small><b>{{ $hotlines[0] }}</b></span></a>
        @endif
        <a href="https://www.google.com/maps/search/?api=1&amp;query={{ urlencode(setting('address', 'Arambagh, Dhaka')) }}" target="_blank" rel="noopener" class="st-pill"><span class="ic">{!! icon('map-pin', 18) !!}</span><span><small>Office Location</small><b>Find Our Office</b></span></a>
      </div>
      <div class="about">
        <h3>About Us</h3>
        <ul>
          @foreach($menuCats as $fc)
            <li><a href="{{ route('category', $fc->slug) }}">{{ $fc->name }}</a></li>
          @endforeach
          @if(dealers_enabled())<li><a href="{{ route('collection', 'wholesale') }}">Dealer Price</a></li>@endif
          <li><a href="{{ route('collection', 'deals') }}">Offers</a></li>
          @if(dealers_enabled())<li><a href="{{ route('dealers') }}">Find a Dealer</a></li>@endif
          <li><a href="{{ route('dealership.apply') }}">Become a Dealer</a></li>
          <li><a href="{{ route('compare') }}">Compare Batteries</a></li>
          <li><a href="{{ route('leadership') }}">Leadership</a></li>
          <li><a href="{{ route('gallery') }}">Photo Gallery</a></li>
          <li><a href="{{ route('notices') }}">Notice Board</a></li>
          <li><a href="{{ route('careers') }}">Careers</a></li>
          <li><a href="{{ route('track') }}">Track Your Order</a></li>
          @foreach(\App\Models\Page::where('is_active', true)->where('show_in_footer', true)->get(['slug', 'title']) as $fPage)
            <li><a href="{{ route('page', $fPage->slug) }}">{{ $fPage->title }}</a></li>
          @endforeach
        </ul>
      </div>
      <div class="co">
        <h3>Stay Connected</h3>
        <h4>{{ $siteName }}</h4>
        <p>Head Office: {{ setting('address', 'Arambagh, Dhaka') }}</p>
        @if(setting('email'))<p><span style="opacity:.6">Email:</span><br><a href="mailto:{{ setting('email') }}" class="text-break">{{ setting('email') }}</a></p>@endif
      </div>
    </div>
    <div class="mid">
      <div class="pay" aria-label="We accept">
        <img src="{{ asset('images/sf/pay/cod.svg') }}" alt="Cash on Delivery" width="83" height="36" loading="lazy">
        <img src="{{ asset('images/sf/pay/bkash.png') }}" alt="bKash" width="83" height="36" loading="lazy">
        <img src="{{ asset('images/sf/pay/nagad.png') }}" alt="Nagad" width="80" height="36" loading="lazy">
        <img src="{{ asset('images/sf/pay/ific.png') }}" alt="IFIC Bank" width="103" height="36" loading="lazy">
        <img src="{{ asset('images/sf/pay/dbbl.png') }}" alt="Dutch-Bangla Bank" width="188" height="36" loading="lazy">
      </div>
      <div class="social">
        @if(setting('facebook'))<a href="{{ setting('facebook') }}" target="_blank" rel="noopener" aria-label="Facebook"><svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M14 13.5h2.5l1-4H14v-2c0-1.03 0-2 2-2h1.5V2.14c-.33-.04-1.57-.14-2.88-.14C11.9 2 10 3.66 10 6.7v2.8H7v4h3V22h4z"/></svg></a>@endif
        @if(setting('whatsapp'))<a href="https://wa.me/{{ setting('whatsapp') }}" target="_blank" rel="noopener" aria-label="WhatsApp"><svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 0 0 5.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893A11.821 11.821 0 0 0 12.05 0zm5.422 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51l-.57-.01c-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347z"/></svg></a>@endif
        @if($hotlines)<a href="{{ $tel($hotlines[0]) }}" aria-label="Call us">{!! icon('phone-call', 20) !!}</a>@endif
        @if(setting('email'))<a href="mailto:{{ setting('email') }}" aria-label="Email us">{!! icon('mail', 20) !!}</a>@endif
      </div>
    </div>
    <div class="copy">
      &copy; {{ date('Y') }} {{ $siteName }}. All rights reserved. Developed by <a href="https://faraitltd.com" target="_blank" rel="noopener">Fara IT Fusion Ltd.</a>
    </div>
  </div>
</footer>

{{-- Mobile bottom dock --}}
<nav class="st-dock" aria-label="Quick links" x-data="dock" data-cart="{{ $cartCount }}" @sf:counts.window="onCounts">
  <a href="{{ route('collection', 'deals') }}" class="{{ request()->is('collection/deals') ? 'on' : '' }}">{!! icon('flame', 20) !!}<span>Offer</span></a>
  @if(dealers_enabled())
    <a href="{{ route('dealers') }}" class="{{ request()->routeIs('dealers') ? 'on' : '' }}">{!! icon('map-pin', 20) !!}<span>Dealers</span></a>
  @else
    <a href="{{ route('categories') }}" class="{{ request()->routeIs('categories') ? 'on' : '' }}">{!! icon('battery', 20) !!}<span>Batteries</span></a>
  @endif
  <a href="{{ route('compare') }}" class="{{ request()->routeIs('compare') ? 'on' : '' }}">{!! icon('compare', 20) !!}<span>Compare</span></a>
  <a href="{{ route('cart') }}" @click="openCart">{!! icon('cart', 20) !!}<span>Cart</span><span class="n" x-show="hasCart" x-text="cartCount" @if(! $cartCount) x-cloak @endif>{{ $cartCount }}</span></a>
  <a href="{{ route('track') }}" class="{{ request()->routeIs('track') ? 'on' : '' }}">{!! icon('truck', 20) !!}<span>Track</span></a>
</nav>

<script defer src="{{ asset('assets/site/ui.js') }}?v={{ filemtime(public_path('assets/site/ui.js')) }}"></script>
<script defer src="https://cdn.jsdelivr.net/npm/@alpinejs/csp@3.14.9/dist/cdn.min.js"></script>
@stack('scripts')
</body>
</html>
