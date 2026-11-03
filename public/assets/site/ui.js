/*
 * SF Enterprise storefront: Alpine.js (CSP build) components and AJAX helpers.
 * Templates use plain property / method names only; anything that needs logic lives here.
 */
(function () {
  const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  const token = () => document.querySelector('meta[name="csrf-token"]')?.content || '';

  const emit = (name, detail) => window.dispatchEvent(new CustomEvent(name, {detail}));
  const toast = (message, error = false) => message && emit('sf:toast', {message, error});
  const setCounts = counts => emit('sf:counts', counts);

  // Fetch a page (following redirects) and parse it, so server-rendered regions can be swapped in.
  async function fetchPage(url, options = {}) {
    const res = await fetch(url, {
      credentials: 'same-origin',
      ...options,
      headers: {'X-Requested-With': 'XMLHttpRequest', 'Accept': 'text/html', ...(options.headers || {})},
    });
    if (!res.ok && res.status !== 422) throw new Error('HTTP ' + res.status);
    const doc = new DOMParser().parseFromString(await res.text(), 'text/html');
    return {doc, url: res.url};
  }

  // Replace each selector's element with the fresh copy; Alpine initialises the new nodes itself.
  function swap(doc, selectors) {
    selectors.forEach(sel => {
      const fresh = doc.querySelector(sel), current = document.querySelector(sel);
      if (fresh && current) current.replaceWith(fresh);
    });
    emit('sf:swapped');
  }

  // Header counts and the flash message travel with every page the server renders.
  function syncFromDoc(doc) {
    const cart = doc.querySelector('[data-cart-count]'), wish = doc.querySelector('[data-wish-count]');
    setCounts({cart: cart ? +cart.dataset.cartCount : null, wish: wish ? +wish.dataset.wishCount : null});
    const flash = doc.querySelector('[data-flash]');
    if (flash) toast(flash.dataset.flash, flash.dataset.flashError === '1');
  }

  function firePixel(pixel) {
    if (pixel && typeof window.fbq === 'function') window.fbq('track', pixel.name, pixel.params || {});
  }

  function lockScroll(on) {
    document.documentElement.style.overflow = on ? 'hidden' : '';
  }

  document.addEventListener('alpine:init', () => {
    const Alpine = window.Alpine;

    /* ---------- header, nav, drawer, live search ---------- */
    Alpine.data('site', () => ({
      menu: false,
      shop: false,
      cart: false,
      searchOpen: false,
      cartCount: 0,
      wishCount: 0,
      suggestOpen: false,
      searching: false,
      timer: null,

      init() {
        this.cartCount = +this.$root.dataset.cart || 0;
        this.wishCount = +this.$root.dataset.wish || 0;
      },
      get hasCart() { return this.cartCount > 0; },
      get hasWish() { return this.wishCount > 0; },
      get menuExpanded() { return this.menu ? 'true' : 'false'; },
      get shopExpanded() { return this.shop ? 'true' : 'false'; },
      get drawerCls() { return this.menu ? 'sf-drawer open' : 'sf-drawer'; },
      get shopCls() { return this.shop ? 'sf-shop open' : 'sf-shop'; },
      get cartCls() { return this.cart ? 'st-cart open' : 'st-cart'; },
      get searchExpanded() { return this.searchOpen ? 'true' : 'false'; },
      toggleSearch() {
        this.searchOpen = !this.searchOpen;
        if (this.searchOpen) this.$nextTick(() => this.$refs.msearch && this.$refs.msearch.focus());
      },
      get cartLabel() { return 'Cart, ' + this.cartCount + ' items'; },

      onCounts(e) {
        if (e.detail.cart !== null && e.detail.cart !== undefined) this.cartCount = e.detail.cart;
        if (e.detail.wish !== null && e.detail.wish !== undefined) this.wishCount = e.detail.wish;
      },
      openMenu() {
        this.menu = true;
        lockScroll(true);
        this.$nextTick(() => this.$refs.drawerClose && this.$refs.drawerClose.focus());
      },
      closeMenu() {
        if (!this.menu) return;
        this.menu = false;
        lockScroll(false);
        this.$refs.burger && this.$refs.burger.focus();
      },
      toggleShop() { this.shop = !this.shop; },
      openShop() { this.shop = true; },
      closeShop() { this.shop = false; },
      closeAll() { this.closeShop(); this.closeMenu(); this.closeCart(); this.closeSuggest(); },
      openCart() {
        this.closeMenu();
        this.cart = true;
        lockScroll(true);
        this.$nextTick(() => this.$refs.cartClose && this.$refs.cartClose.focus());
      },
      closeCart() {
        if (!this.cart) return;
        this.cart = false;
        lockScroll(false);
      },
      // Re-render the drawer body after an AJAX add, then show it.
      async refreshCart(e) {
        try {
          const {doc} = await fetchPage(this.$root.dataset.miniUrl);
          swap(doc, ['#cartMini']);
        } catch (err) {
          return;
        }
        if (e && e.detail && e.detail.open) this.openCart();
      },

      onSearchInput(e) {
        clearTimeout(this.timer);
        const q = e.target.value.trim();
        if (q.length < 2) { this.closeSuggest(); return; }
        this.timer = setTimeout(() => this.lookup(q), 250);
      },
      async lookup(q) {
        this.searching = true;
        try {
          const res = await fetch(this.$root.dataset.searchUrl + '?q=' + encodeURIComponent(q), {headers: {'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest'}});
          const data = await res.json();
          this.renderSuggest(data, q);
        } catch (err) {
          this.closeSuggest();
        } finally {
          this.searching = false;
        }
      },
      // Built with textContent so product names can never inject markup.
      renderSuggest(data, q) {
        const box = this.$refs.suggest;
        if (!box) return;
        box.replaceChildren();
        if (!data.items.length) {
          const p = document.createElement('p');
          p.className = 'sg-empty';
          p.textContent = 'No battery matches "' + q + '". Try a model code like NS70.';
          box.append(p);
        }
        data.items.forEach(item => {
          const a = document.createElement('a');
          a.href = item.url;
          a.className = 'sg-item';
          const img = document.createElement('img');
          img.src = item.image; img.alt = ''; img.width = 56; img.height = 42; img.loading = 'lazy';
          const text = document.createElement('span');
          const b = document.createElement('b'); b.textContent = item.name;
          const s = document.createElement('small'); s.textContent = (item.spec || '').split('|').join(' / ');
          text.append(b, s);
          const price = document.createElement('em'); price.textContent = item.price;
          a.append(img, text, price);
          box.append(a);
        });
        if (data.total > data.items.length) {
          const all = document.createElement('a');
          all.href = this.$root.dataset.searchUrl + '?q=' + encodeURIComponent(q);
          all.className = 'sg-all';
          all.textContent = 'See all ' + data.total + ' results';
          box.append(all);
        }
        this.suggestOpen = true;
      },
      closeSuggest() { this.suggestOpen = false; },
      onSearchBlur() { setTimeout(() => this.closeSuggest(), 150); },
    }));

    /* ---------- mobile bottom dock: live cart count, cart button opens the drawer ---------- */
    Alpine.data('dock', () => ({
      cartCount: 0,
      init() { this.cartCount = +this.$root.dataset.cart || 0; },
      get hasCart() { return this.cartCount > 0; },
      onCounts(e) {
        if (e.detail.cart !== null && e.detail.cart !== undefined) this.cartCount = e.detail.cart;
      },
      openCart(e) {
        e.preventDefault();
        emit('sf:cart-open');
      },
    }));

    /* ---------- toast ---------- */
    Alpine.data('toaster', () => ({
      message: '',
      error: false,
      visible: false,
      timer: null,
      init() {
        if (this.$root.dataset.flash) this.show({detail: {message: this.$root.dataset.flash, error: this.$root.dataset.flashError === '1'}});
      },
      get cls() { return 'sf-toast' + (this.error ? ' err' : '') + (this.visible ? '' : ' hide'); },
      show(e) {
        this.message = e.detail.message;
        this.error = !!e.detail.error;
        this.visible = true;
        clearTimeout(this.timer);
        this.timer = setTimeout(() => this.visible = false, 3500);
      },
      hide() { this.visible = false; },
    }));

    /* ---------- hero banner slider ---------- */
    Alpine.data('banner', () => ({
      i: 0,
      n: 0,
      paused: false,
      timer: null,
      startX: 0,
      init() {
        this.n = this.$root.querySelectorAll('.bn-slide').length;
        if (this.n > 1 && !reducedMotion) this.timer = setInterval(() => { if (!this.paused && !document.hidden) this.next(); }, 6000);
      },
      destroy() { clearInterval(this.timer); },
      render() {
        this.$root.querySelectorAll('.bn-slide').forEach((s, k) => {
          s.classList.toggle('on', k === this.i);
          s.setAttribute('aria-hidden', k === this.i ? 'false' : 'true');
          s.querySelector('a')?.setAttribute('tabindex', k === this.i ? '0' : '-1');
        });
        this.$root.querySelectorAll('.bn-dots button').forEach((d, k) => {
          d.classList.toggle('on', k === this.i);
          d.setAttribute('aria-current', k === this.i ? 'true' : 'false');
        });
      },
      next() { this.i = (this.i + 1) % this.n; this.render(); },
      prev() { this.i = (this.i - 1 + this.n) % this.n; this.render(); },
      goTo(e) { this.i = +e.currentTarget.dataset.i; this.render(); },
      pause() { this.paused = true; },
      resume() { this.paused = false; },
      touchStart(e) { this.startX = e.changedTouches[0].clientX; this.paused = true; },
      touchEnd(e) {
        const dx = e.changedTouches[0].clientX - this.startX;
        if (Math.abs(dx) > 40) dx < 0 ? this.next() : this.prev();
        this.paused = false;
      },
    }));

    /* ---------- horizontal product rail ---------- */
    Alpine.data('rail', () => ({
      atStart: true,
      atEnd: false,
      init() {
        this.$nextTick(() => this.update());
        this.onResize = () => this.update();
        window.addEventListener('resize', this.onResize);
      },
      destroy() { window.removeEventListener('resize', this.onResize); },
      update() {
        const t = this.$refs.track;
        if (!t) return;
        this.atStart = t.scrollLeft <= 4;
        this.atEnd = t.scrollLeft + t.clientWidth >= t.scrollWidth - 4;
      },
      prev() { this.$refs.track.scrollBy({left: -this.$refs.track.clientWidth * 0.9}); },
      next() { this.$refs.track.scrollBy({left: this.$refs.track.clientWidth * 0.9}); },
    }));

    /*
     * ---------- AJAX form ----------
     * data-ajax="json": POST with Accept: application/json (cart add, wishlist, review).
     * data-ajax="swap": POST, follow the redirect, swap the regions listed in data-swap.
     */
    Alpine.data('ajaxForm', () => ({
      busy: false,
      pressed: false,
      init() { this.pressed = this.$root.dataset.pressed === '1'; },
      get busyAttr() { return this.busy ? 'true' : 'false'; },
      get pressedAttr() { return this.pressed ? 'true' : 'false'; },
      // Change on a radio/checkbox submits the form (cart line acid switch).
      auto() { this.$root.requestSubmit(); },
      get wishCls() { return this.pressed ? 'wish-btn active' : 'wish-btn'; },
      onWish(e) { if (e.detail.action === this.$root.action) this.pressed = e.detail.added; },
      async send(e) {
        const form = this.$root;
        // "Buy now" goes to checkout as a normal page load.
        if (e.submitter && e.submitter.name === 'buy_now') {
          const hidden = document.createElement('input');
          hidden.type = 'hidden'; hidden.name = 'buy_now'; hidden.value = '1';
          form.append(hidden);
          form.submit();
          return;
        }
        if (this.busy) return;
        this.busy = true;
        try {
          if (form.dataset.ajax === 'swap') await this.sendSwap(form);
          else await this.sendJson(form);
        } catch (err) {
          toast('Something went wrong. Please try again.', true);
        } finally {
          this.busy = false;
        }
      },
      async sendJson(form) {
        const res = await fetch(form.action, {
          method: 'POST',
          credentials: 'same-origin',
          headers: {'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest', 'X-CSRF-TOKEN': token()},
          body: new FormData(form),
        });
        const data = await res.json().catch(() => ({}));
        if (res.status === 422) {
          const first = data.errors ? Object.values(data.errors)[0][0] : data.message;
          toast(first, true);
          return;
        }
        if (!res.ok) throw new Error('HTTP ' + res.status);
        if ('added' in data) {
          // Wishlist toggle: keep every heart for this product in step.
          emit('sf:wish', {action: form.action, added: data.added});
          setCounts({wish: data.count});
          toast(data.added ? 'Saved to your list.' : 'Removed from your list.');
          return;
        }
        if ('cartCount' in data) {
          setCounts({cart: data.cartCount});
          emit('sf:cart-refresh', {open: true});
        }
        firePixel(data.pixel);
        toast(data.message);
        if (form.dataset.reset === '1') form.reset();
      },
      async sendSwap(form) {
        const {doc} = await fetchPage(form.action, {method: 'POST', headers: {'X-CSRF-TOKEN': token()}, body: new FormData(form)});
        swap(doc, ['#cartMini', ...(form.dataset.swap || '').split(',').map(s => s.trim()).filter(Boolean)]);
        syncFromDoc(doc);
      },
    }));

    /* ---------- product buy box: services and quantity give a live price ---------- */
    Alpine.data('buyBox', () => ({
      qty: 1,
      max: 99,
      base: 0,
      extra: 0,
      init() {
        this.base = +this.$root.dataset.base || 0;
        this.max = Math.min(99, +this.$root.dataset.max || 99);
      },
      money(v) { return '৳' + Number(v).toLocaleString('en-US', {maximumFractionDigits: 2}); },
      get unit() { return Math.max(0, this.base + this.extra); },
      get showTotal() { return this.extra !== 0 || +this.qty > 1; },
      get unitLine() { return this.money(this.unit) + ' x ' + this.qty + (this.extra !== 0 ? ', with services' : ''); },
      get totalText() { return this.money(this.unit * (+this.qty || 1)); },
      recalc() {
        let sum = 0;
        this.$root.querySelectorAll('input[data-amount]:checked').forEach(i => sum += +i.dataset.amount || 0);
        this.extra = sum;
      },
      setQty(e) { this.qty = e.target.value; },
      clamp() { this.qty = Math.min(this.max, Math.max(1, Math.floor(+this.qty || 1))); },
      dec() { this.qty = Math.max(1, (+this.qty || 1) - 1); },
      inc() { this.qty = Math.min(this.max, (+this.qty || 1) + 1); },
    }));

    /* ---------- product capacity switch: swaps the page body without a reload ---------- */
    Alpine.data('variantNav', () => ({
      loading: false,
      init() {
        this.onPop = () => location.reload();
        window.addEventListener('popstate', this.onPop);
      },
      destroy() { window.removeEventListener('popstate', this.onPop); },
      get busyAttr() { return this.loading ? 'true' : 'false'; },
      async go(e) {
        const link = e.currentTarget;
        if (e.ctrlKey || e.metaKey || e.shiftKey || e.button === 1) return;
        e.preventDefault();
        if (link.getAttribute('aria-current') === 'true' || this.loading) return;
        this.loading = true;
        try {
          const {doc} = await fetchPage(link.href);
          swap(doc, ['#pdMain']);
          document.title = doc.title;
          history.pushState({variant: true}, '', link.href);
        } catch (err) {
          location.href = link.href;
        } finally {
          this.loading = false;
        }
      },
    }));
    /* ---------- product gallery ---------- */
    Alpine.data('gallery', () => ({
      cur: 0,
      n: 1,
      t: null,
      init() {
        this.n = this.$root.querySelectorAll('.pd-slide').length;
        this.onResize = () => this.snap();
        window.addEventListener('resize', this.onResize);
        document.addEventListener('fullscreenchange', this.onResize);
      },
      destroy() {
        window.removeEventListener('resize', this.onResize);
        document.removeEventListener('fullscreenchange', this.onResize);
      },
      get countLabel() { return (this.cur + 1) + ' / ' + this.n; },
      go(i) {
        const track = this.$refs.track, to = Math.max(0, Math.min(this.n - 1, i));
        track.scrollTo({left: to * track.clientWidth});
        this.setActive(to);
      },
      prev() { this.go(this.cur > 0 ? this.cur - 1 : this.n - 1); },
      next() { this.go(this.cur < this.n - 1 ? this.cur + 1 : 0); },
      pick(e) { this.go(+e.currentTarget.dataset.i); },
      onScroll() {
        clearTimeout(this.t);
        this.t = setTimeout(() => this.setActive(Math.round(this.$refs.track.scrollLeft / this.$refs.track.clientWidth)), 60);
      },
      onKey(e) {
        if (e.key === 'ArrowLeft') { e.preventDefault(); this.prev(); }
        if (e.key === 'ArrowRight') { e.preventDefault(); this.next(); }
      },
      setActive(i) {
        if (i === this.cur) return;
        this.stopMedia(this.cur);
        this.cur = i;
        this.$root.querySelectorAll('.pd-thumb').forEach((th, k) => {
          th.classList.toggle('on', k === i);
          if (k === i) {
            const row = th.parentElement;
            row.scrollLeft = th.offsetLeft - row.offsetLeft - (row.clientWidth - th.offsetWidth) / 2;
          }
        });
      },
      stopMedia(i) {
        const slide = this.$root.querySelectorAll('.pd-slide')[i];
        if (!slide) return;
        slide.querySelector('video')?.pause();
        const frame = slide.querySelector('iframe');
        if (frame) frame.remove();
        slide.querySelector('.pd-video')?.classList.remove('playing');
      },
      // The embed loads only when asked for, so the page stays light.
      play(e) {
        const box = e.currentTarget.closest('.pd-video');
        const src = box.dataset.embed;
        const frame = document.createElement('iframe');
        frame.src = src + (src.includes('?') ? '&' : '?') + 'autoplay=1';
        frame.title = 'Product video';
        frame.allow = 'autoplay; encrypted-media; picture-in-picture; fullscreen';
        frame.allowFullscreen = true;
        box.append(frame);
        box.classList.add('playing');
      },
      snap() { this.$refs.track.scrollTo({left: this.cur * this.$refs.track.clientWidth, behavior: 'instant'}); },
      full() {
        if (document.fullscreenElement) document.exitFullscreen();
        else this.$refs.stage.requestFullscreen?.();
      },
    }));

    /* ---------- generic tabs: buttons [data-i] switch panels [data-panel] ---------- */
    Alpine.data('tabset', () => ({
      i: 0,
      select(e) { this.i = +e.currentTarget.dataset.i; this.render(); },
      onKey(e) {
        const n = this.$root.querySelectorAll('[role="tab"][data-i]').length;
        if (e.key === 'ArrowRight') this.i = (this.i + 1) % n;
        else if (e.key === 'ArrowLeft') this.i = (this.i - 1 + n) % n;
        else return;
        e.preventDefault();
        this.render();
        this.$root.querySelector('[role="tab"][data-i="' + this.i + '"]')?.focus();
      },
      render() {
        // Panels carry their tab index, so one tab can show several (e.g. a picture and a product rail).
        this.$root.querySelectorAll('[data-panel]').forEach(p => { p.hidden = +p.dataset.panel !== this.i; });
        this.$root.querySelectorAll('[role="tab"][data-i]').forEach(b => {
          const on = +b.dataset.i === this.i;
          b.setAttribute('aria-selected', on ? 'true' : 'false');
          b.tabIndex = on ? 0 : -1;
        });
        emit('sf:tabchange');
      },
    }));
    /* ---------- product tabs ---------- */
    Alpine.data('tabs', () => ({
      tab: 'spec',
      order: [],
      // Tab order comes from the page, since the usage guide tab only exists on some products.
      init() { this.order = [...this.$root.querySelectorAll('[role="tab"][data-tab]')].map(b => b.dataset.tab); },
      get isDesc() { return this.tab === 'desc'; },
      get isUse() { return this.tab === 'use'; },
      get isSpec() { return this.tab === 'spec'; },
      get isFaq() { return this.tab === 'faq'; },
      get isRev() { return this.tab === 'rev'; },
      get descSel() { return this.isDesc ? 'true' : 'false'; },
      get useSel() { return this.isUse ? 'true' : 'false'; },
      get specSel() { return this.isSpec ? 'true' : 'false'; },
      get faqSel() { return this.isFaq ? 'true' : 'false'; },
      get revSel() { return this.isRev ? 'true' : 'false'; },
      select(e) { this.tab = e.currentTarget.dataset.tab; },
      jump(tab) {
        this.tab = tab;
        this.$nextTick(() => this.$refs.tabs?.scrollIntoView({behavior: reducedMotion ? 'auto' : 'smooth', block: 'start'}));
      },
      showReviews() { this.jump('rev'); },
      showSpec() { this.jump('spec'); },
      showUsage() { this.jump('use'); },
      onKey(e) {
        const n = this.order.length, k = this.order.indexOf(this.tab);
        if (e.key === 'ArrowRight') this.tab = this.order[(k + 1) % n];
        else if (e.key === 'ArrowLeft') this.tab = this.order[(k + n - 1) % n];
        else return;
        e.preventDefault();
        this.$nextTick(() => this.$root.querySelector('[data-tab="' + this.tab + '"]')?.focus());
      },
    }));
    /* ---------- YouTube video that loads the player only when play is pressed ---------- */
    // Starts muted on its own once half of it is on screen (browsers only allow muted autoplay), pauses when
    // scrolled away and resumes on return. With reduced motion it waits for the play button instead.
    Alpine.data('ytFacade', () => ({
      frame: false,
      io: null,
      init() {
        if (reducedMotion || !('IntersectionObserver' in window)) return;
        this.io = new IntersectionObserver(entries => {
          const seen = entries[0].isIntersecting;
          if (seen && !this.frame) this.load(true);
          else if (this.frame) this.command(seen ? 'playVideo' : 'pauseVideo');
        }, {threshold: 0.5});
        this.io.observe(this.$root);
      },
      destroy() { this.io?.disconnect(); },
      play() { this.load(false); },
      load(muted) {
        const box = this.$root;
        const url = new URL(box.dataset.embed);
        url.searchParams.set('enablejsapi', '1');
        url.searchParams.set('origin', location.origin);
        if (muted) {
          const id = url.pathname.split('/').pop();
          url.searchParams.set('mute', '1');
          url.searchParams.set('loop', '1');
          url.searchParams.set('playlist', id);
        }
        const frame = document.createElement('iframe');
        frame.src = url.toString();
        frame.title = box.dataset.title || 'Video';
        frame.allow = 'autoplay; encrypted-media; picture-in-picture; fullscreen';
        frame.allowFullscreen = true;
        box.replaceChildren(frame);
        this.frame = true;
      },
      command(func) {
        this.$root.querySelector('iframe')?.contentWindow?.postMessage(JSON.stringify({event: 'command', func, args: []}), '*');
      },
    }));
    /* ---------- listing: filters, sort and pagination over AJAX ---------- */
    Alpine.data('catalog', () => ({
      filters: false,
      loading: false,
      seq: 0,
      typeTimer: null,
      geoBusy: false,
      geoMsg: '',
      init() {
        this.onPop = () => this.load(location.href, false);
        window.addEventListener('popstate', this.onPop);
        if (this.$root.querySelector('[data-geo-auto]')) this.locate(true);
      },
      // Dealer page: nearest shops from the visitor's location. The point is rounded to about 1 km and
      // sent only to our own page, without changing the address, so it never lands in history or links.
      locate(auto) {
        const quiet = auto === true;
        if (!('geolocation' in navigator)) {
          if (!quiet) this.geoMsg = 'এই ব্রাউজারে লোকেশন পাওয়া যাচ্ছে না। জেলা বা থানা বেছে নিন।';
          return;
        }
        const root = this.$root;
        this.geoBusy = true;
        this.geoMsg = 'আপনার লোকেশন খোঁজা হচ্ছে...';
        navigator.geolocation.getCurrentPosition(async pos => {
          const url = new URL(root.querySelector('.dl-search').action);
          url.searchParams.set('lat', pos.coords.latitude.toFixed(2));
          url.searchParams.set('lng', pos.coords.longitude.toFixed(2));
          await this.load(url.toString(), false);
          this.geoBusy = false;
          this.geoMsg = '';
        }, () => {
          this.geoBusy = false;
          this.geoMsg = quiet ? '' : 'লোকেশন পাওয়া যায়নি। ব্রাউজারে লোকেশন চালু করুন, অথবা জেলা বা থানা বেছে নিন।';
        }, {timeout: 10000, maximumAge: 600000});
      },
      destroy() { window.removeEventListener('popstate', this.onPop); },
      get sideCls() { return this.filters ? 'ls-side-wrap open' : 'ls-side-wrap'; },
      get filtersExpanded() { return this.filters ? 'true' : 'false'; },
      get busyAttr() { return this.loading ? 'true' : 'false'; },
      openFilters() { this.filters = true; lockScroll(true); },
      closeFilters() { if (this.filters) { this.filters = false; lockScroll(false); } },
      nav(e) {
        const link = e.target.closest('a[data-nav], .pagination a');
        if (!link || e.ctrlKey || e.metaKey || e.shiftKey || e.button === 1) return;
        e.preventDefault();
        this.load(link.href, true);
      },
      sortChange(e) { this.load(e.target.value, true); },
      search(e) {
        e.preventDefault();
        const form = e.target, url = new URL(form.action);
        new FormData(form).forEach((v, k) => { if (String(v).trim() !== '') url.searchParams.set(k, v); });
        this.load(url.toString(), true);
      },
      // Dealer page: the search box and the district / thana selects always travel together.
      dealerUrl() {
        const box = this.$root.querySelector('.dl-search input[name="q"]');
        const url = new URL(this.$root.querySelector('.dl-search').action);
        const q = box ? box.value.trim() : '';
        if (q !== '') url.searchParams.set('q', q);
        this.$root.querySelectorAll('.dl-filter select').forEach(s => { if (!s.disabled && s.value !== '') url.searchParams.set(s.name, s.value); });
        return url.toString();
      },
      dealerSearch(e) {
        e.preventDefault();
        clearTimeout(this.typeTimer);
        this.load(this.dealerUrl(), true);
      },
      // Results follow the typing; a single letter is too broad to search on.
      dealerType(e) {
        clearTimeout(this.typeTimer);
        if (e.target.value.trim().length === 1) return;
        this.typeTimer = setTimeout(() => this.load(this.dealerUrl(), 'replace'), 350);
      },
      // A filter select changed: a new district starts over at "all thanas", then the list reloads.
      filterChange(e) {
        if (e.target.name === 'district' && e.target.form.elements.thana) e.target.form.elements.thana.value = '';
        clearTimeout(this.typeTimer);
        this.load(this.dealerUrl(), true);
      },
      navTo(e) { this.load(e.detail.url, true); },
      // push: true adds a history entry, 'replace' updates the address only (used while typing).
      async load(url, push) {
        const id = ++this.seq;
        // Read $root before the swap: when the trigger (a filter select) sits inside #lsSwap it is
        // detached by the swap, and $root can no longer be resolved from it.
        const root = this.$root;
        this.loading = true;
        try {
          const {doc} = await fetchPage(url);
          // A newer request was started while this one was on its way; its result wins.
          if (id !== this.seq) return;
          swap(doc, ['#lsSwap']);
          document.title = doc.title;
          if (push === 'replace') history.replaceState({}, '', url);
          else if (push) history.pushState({}, '', url);
          this.closeFilters();
          const top = root.querySelector('#lsSwap');
          if (push !== 'replace' && top && top.getBoundingClientRect().top < 0) top.scrollIntoView({behavior: reducedMotion ? 'auto' : 'smooth'});
        } catch (err) {
          if (id === this.seq) location.href = url;
        } finally {
          if (id === this.seq) this.loading = false;
        }
      },
    }));

    /* ---------- scroll reveal: children marked [data-rv] slide up once as they enter the screen ---------- */
    Alpine.data('reveal', () => ({
      init() {
        const items = [...this.$root.querySelectorAll('[data-rv]')];
        if (reducedMotion || !('IntersectionObserver' in window)) {
          items.forEach(el => el.classList.add('rv-in'));
          return;
        }
        // Items entering together get a short stagger, so a row lands one after another.
        let batch = 0, timer = null;
        this.observer = new IntersectionObserver(entries => {
          entries.forEach(entry => {
            if (!entry.isIntersecting) return;
            entry.target.style.transitionDelay = (batch++ % 8) * 70 + 'ms';
            entry.target.classList.add('rv-in');
            this.observer.unobserve(entry.target);
          });
          clearTimeout(timer);
          timer = setTimeout(() => { batch = 0; }, 120);
        }, {rootMargin: '0px 0px -40px 0px'});
        items.forEach(el => this.observer.observe(el));
      },
      destroy() { this.observer && this.observer.disconnect(); },
    }));

    /* ---------- photo gallery lightbox: reads the photos from [data-full] buttons ---------- */
    Alpine.data('lightbox', () => ({
      isOpen: false,
      i: 0,
      items: [],
      x0: null,
      init() { this.items = [...this.$root.querySelectorAll('[data-full]')]; },
      get current() { return this.items[this.i]; },
      get src() { return this.current ? this.current.dataset.full : ''; },
      get caption() { return this.current ? this.current.dataset.caption || '' : ''; },
      get hasCaption() { return this.caption !== ''; },
      get counter() { return (this.i + 1) + ' / ' + this.items.length; },
      open(e) {
        this.i = +e.currentTarget.dataset.i || 0;
        this.isOpen = true;
        lockScroll(true);
        this.$nextTick(() => this.$refs.closeBtn && this.$refs.closeBtn.focus());
      },
      close() {
        if (!this.isOpen) return;
        this.isOpen = false;
        lockScroll(false);
        this.current && this.current.focus();
      },
      next() { this.i = (this.i + 1) % this.items.length; },
      prev() { this.i = (this.i - 1 + this.items.length) % this.items.length; },
      onKey(e) {
        if (!this.isOpen) return;
        if (e.key === 'Escape') this.close();
        else if (e.key === 'ArrowRight') this.next();
        else if (e.key === 'ArrowLeft') this.prev();
      },
      touchStart(e) { this.x0 = e.changedTouches[0].clientX; },
      touchEnd(e) {
        if (this.x0 === null) return;
        const dx = e.changedTouches[0].clientX - this.x0;
        this.x0 = null;
        if (Math.abs(dx) > 50) dx < 0 ? this.next() : this.prev();
      },
    }));

    /* ---------- dual price slider ---------- */
    Alpine.data('priceRange', () => ({
      min: 0,
      max: 0,
      top: 1000,
      init() {
        this.top = +this.$root.dataset.max || 1000;
        this.min = +this.$root.dataset.min || 0;
        this.max = +this.$root.dataset.cur || this.top;
      },
      get minLabel() { return '৳' + Number(this.min).toLocaleString('en-US'); },
      get maxLabel() { return '৳' + Number(this.max).toLocaleString('en-US') + (+this.max >= this.top ? '+' : ''); },
      get fillStyle() { return 'left:' + (this.min / this.top * 100) + '%;right:' + (100 - this.max / this.top * 100) + '%'; },
      setMin(e) { this.min = +e.target.value; this.paint(); },
      setMax(e) { this.max = +e.target.value; this.paint(); },
      paint() {
        if (+this.min > +this.max) [this.min, this.max] = [this.max, this.min];
      },
      apply() {
        this.paint();
        const form = this.$root.closest('form');
        const url = new URL(form.action);
        new FormData(form).forEach((v, k) => url.searchParams.set(k, v));
        this.$dispatch('sf:nav', {url: url.toString()});
      },
    }));

    /* ---------- checkout ---------- */
    Alpine.data('checkout', () => ({
      area: 'inside',
      modal: false,
      placing: false,
      version: 0,
      timer: null,
      init() { this.area = this.$root.dataset.area || 'inside'; },
      setArea(e) { this.area = e.target.value; },
      sum() {
        const s = document.getElementById('coSummary');
        return s ? s.dataset : {};
      },
      get fee() { this.version; const d = this.sum(); return +(this.area === 'outside' ? d.outside : d.inside) || 0; },
      get total() { this.version; const d = this.sum(); return (+d.subtotal || 0) + this.fee - (+d.discount || 0); },
      get deliveryText() { return this.fee <= 0 ? 'Free' : this.money(this.fee); },
      get totalText() { return this.money(this.total); },
      get placeLabel() { return this.placing ? ' Placing order...' : ' Place order'; },
      money(v) { return '৳' + Number(v).toLocaleString('en-US', {maximumFractionDigits: 2}); },
      refresh() { this.version++; },
      normalize(v) {
        const bn = {'০': '0', '১': '1', '২': '2', '৩': '3', '৪': '4', '৫': '5', '৬': '6', '৭': '7', '৮': '8', '৯': '9'};
        return v.replace(/[০-৯]/g, d => bn[d]).replace(/\D/g, '');
      },
      validPhone(v) { const p = this.normalize(v); return p.length === 11 && p.startsWith('01'); },
      phoneBlur(e) {
        const raw = e.target.value.trim();
        if (raw === '') return;
        e.target.value = this.normalize(raw);
        if (!this.validPhone(e.target.value)) this.openModal();
      },
      openModal() { this.modal = true; this.$nextTick(() => this.$refs.modalOk && this.$refs.modalOk.focus()); },
      closeModal() { this.modal = false; this.$refs.phone && this.$refs.phone.focus(); },
      backdrop(e) { if (e.target === e.currentTarget) this.closeModal(); },
      place(e) {
        const phone = this.$refs.phone;
        phone.value = this.normalize(phone.value);
        if (!this.validPhone(phone.value)) { e.preventDefault(); this.openModal(); return; }
        for (const ref of ['name', 'address']) {
          const el = this.$refs[ref];
          if (el.value.trim() === '') { e.preventDefault(); el.focus(); el.reportValidity && el.reportValidity(); return; }
        }
        if (this.placing) { e.preventDefault(); return; }
        this.placing = true;
      },
      // Incomplete-order capture: name, phone and address as the customer types (debounced).
      capture() {
        clearTimeout(this.timer);
        this.timer = setTimeout(() => {
          const phone = this.$refs.phone.value.trim();
          if (phone.length < 6) return;
          fetch(this.$root.dataset.captureUrl, {
            method: 'POST',
            headers: {'Content-Type': 'application/json', 'X-CSRF-TOKEN': token()},
            body: JSON.stringify({name: this.$refs.name.value, phone, address: this.$refs.address.value}),
          }).catch(() => {});
        }, 1200);
      },
    }));

    /* ---------- order tracking ---------- */
    Alpine.data('track', () => ({
      loading: false,
      get busyAttr() { return this.loading ? 'true' : 'false'; },
      async search(e) {
        const form = e.target;
        const url = new URL(form.action || location.href);
        url.search = new URLSearchParams(new FormData(form)).toString();
        this.loading = true;
        try {
          const {doc} = await fetchPage(url.toString());
          swap(doc, ['#trResults']);
          history.replaceState({}, '', url);
        } catch (err) {
          form.submit();
        } finally {
          this.loading = false;
        }
      },
    }));
  });
})();
