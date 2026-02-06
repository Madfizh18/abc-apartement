<!doctype html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1,viewport-fit=cover" />
  <meta name="csrf-token" content="{{ csrf_token() }}" />
  <title>@yield('title', 'ABC Apartement • Pengaduan Penghuni')</title>

  {{-- Opsi A: Tailwind CDN --}}
  <script src="https://cdn.tailwindcss.com"></script>

  <style>
    :root{
      --hero-img: url('https://images.unsplash.com/photo-1542314831-068cd1dbfeeb?auto=format&fit=crop&w=2400&q=80');
      --section2-img: url('https://images.unsplash.com/photo-1449844908441-8829872d2607?auto=format&fit=crop&w=1600&q=80');
    }

    html, body { height:100%; }
    body{
      margin:0;
      background:#F6FAFF;
      overscroll-behavior: none;
      overflow-x: hidden;
    }

    /* ✅ prevent double scrollbar: lock body when landing uses its own scroller */
    body.lock-scroll { overflow: hidden; }

    /* ===== Global floating navbar ===== */
    .global-nav{
      position: fixed;
      top: max(14px, env(safe-area-inset-top));
      left: 0; right: 0;
      z-index: 80;
      pointer-events: none;
    }

    /* ✅ single source of truth for width/padding (match all sections) */
    .container-shell{
      max-width: 80rem; /* 1280px */
      margin: 0 auto;
      padding: 0 16px;
    }
    @media (min-width: 640px){ .container-shell{ padding: 0 24px; } }
    @media (min-width: 1024px){ .container-shell{ padding: 0 40px; } }

    .global-nav-inner{ pointer-events: auto; }

    .nav-shell{
      background: rgba(255,255,255,.82);
      border: 1px solid rgba(2,6,23,.10);
      backdrop-filter: blur(16px);
      -webkit-backdrop-filter: blur(16px);
      box-shadow: 0 18px 55px rgba(2,6,23,.10);
    }

    /* Mobile menu panel */
    .nav-panel{
      display:none;
      margin-top: 10px;
      background: rgba(255,255,255,.92);
      border: 1px solid rgba(2,6,23,.10);
      backdrop-filter: blur(16px);
      -webkit-backdrop-filter: blur(16px);
      box-shadow: 0 18px 55px rgba(2,6,23,.10);
    }
    .nav-panel.show{ display:block; }

    /* ===== Top alert (invalid only) ===== */
    .top-alert{
      position: fixed;
      top: calc(86px + env(safe-area-inset-top));
      left: 50%;
      transform: translateX(-50%);
      z-index: 90;
      width: min(720px, calc(100vw - 20px));
      display: none;
    }
    .top-alert.show{ display:block; }
    .top-alert-card{
      background: rgba(255,255,255,.92);
      border: 1px solid rgba(244,63,94,.35);
      box-shadow: 0 24px 70px rgba(15,23,42,.16);
      backdrop-filter: blur(14px);
      -webkit-backdrop-filter: blur(14px);
      border-radius: 18px;
      padding: 12px 14px;
    }

    /* ===== Landing scroll-snap ===== */
    .landing-wrap{
      height: 100dvh;
      overflow-y:auto;
      overflow-x: hidden;
      scroll-snap-type:y mandatory;
      scroll-behavior:smooth;
      padding-top: calc(88px + env(safe-area-inset-top));
      padding-bottom: calc(10px + env(safe-area-inset-bottom));
    }
    .snap-section{
      height: 100dvh;
      scroll-snap-align:start;
      scroll-snap-stop:always;
      position:relative;
      overflow: hidden;
    }

    /* Form/Status pages use body scroll */
    .page-pad{
      padding-top: calc(88px + env(safe-area-inset-top));
      padding-bottom: calc(18px + env(safe-area-inset-bottom));
    }

    /* Inputs */
    .err{ border-color: rgba(244,63,94,.65) !important; }
    .ok{ border-color: rgba(34,197,94,.35) !important; }

    /* ===== Floating tips panel ===== */
    .tips-floating{
      position: fixed;
      right: 14px;
      bottom: calc(14px + env(safe-area-inset-bottom));
      z-index: 70;
      width: min(360px, calc(100vw - 28px));
    }
    .tips-hidden{ display:none; }
    @media (max-width: 640px){
      .tips-floating{ left: 14px; right: 14px; width:auto; }
    }

    /* ===== Micro interactions ===== */
    .hero-bg{
      position:absolute; inset:0;
      background-image: var(--hero-img);
      background-size: cover;
      background-position: center;
      transform: translate3d(0,0,0) scale(1.06);
      will-change: transform;
    }
    .hero-overlay{
      position:absolute; inset:0;
      background: linear-gradient(90deg, rgba(2,6,23,.34), rgba(2,6,23,.12), rgba(2,6,23,.34));
    }
    .hero-orbs{
      position:absolute; inset:-80px;
      pointer-events:none;
      filter: blur(28px);
      opacity:.65;
      background:
        radial-gradient(circle at 15% 30%, rgba(56,189,248,.35), transparent 45%),
        radial-gradient(circle at 70% 20%, rgba(99,102,241,.25), transparent 50%),
        radial-gradient(circle at 80% 80%, rgba(16,185,129,.18), transparent 45%);
      transform: translate3d(0,0,0);
      will-change: transform;
    }

    .cta-primary{
      transform: translateY(0);
      transition: transform .18s ease, box-shadow .18s ease, background .18s ease;
      box-shadow: 0 16px 40px rgba(14,165,233,.22);
    }
    .cta-primary:hover{ transform: translateY(-2px); box-shadow: 0 22px 58px rgba(14,165,233,.28); }

    @keyframes cue {
      0%,100%{ transform: translateY(0); opacity:.85; }
      50%{ transform: translateY(-6px); opacity:1; }
    }
    .scroll-cue{ animation: cue 1.6s ease-in-out infinite; }

    .reveal{
      opacity:0;
      transform: translateY(14px);
      transition: all .6s ease;
    }
    .reveal.show{
      opacity:1;
      transform: translateY(0);
    }

    .step-card{
      transition: transform .16s ease, box-shadow .16s ease, border-color .16s ease;
      position: relative;
      overflow: hidden;
    }
    .step-card:before{
      content:"";
      position:absolute; inset:-40%;
      background: radial-gradient(circle at 20% 20%, rgba(56,189,248,.14), transparent 55%);
      opacity: 0;
      transition: opacity .18s ease;
    }
    .step-card:hover{
      transform: translateY(-2px);
      box-shadow: 0 18px 40px rgba(2,6,23,.08);
      border-color: rgba(14,165,233,.22);
    }
    .step-card:hover:before{ opacity: 1; }

    .tips-floating { display: none; }
.tips-floating.is-open { display: block; }

  </style>

  @stack('styles')
</head>

<body>
  {{-- NAVBAR --}}
  <div class="global-nav">
    <div class="container-shell">
      <div class="global-nav-inner">
        <div class="nav-shell rounded-2xl px-4 sm:px-5 py-3 flex items-center justify-between">
          <a href="{{ route('public.beranda') }}" class="flex items-center gap-3 text-slate-900">
            <div class="h-10 w-10 rounded-2xl bg-sky-50 border border-sky-100 grid place-items-center">
              <svg width="22" height="22" viewBox="0 0 24 24" fill="none">
                <path d="M4 10.5L12 4l8 6.5V20a1 1 0 0 1-1 1h-5v-6H10v6H5a1 1 0 0 1-1-1v-9.5Z"
                      stroke="rgba(2,6,23,.85)" stroke-width="1.6" stroke-linejoin="round"/>
              </svg>
            </div>
            <div>
              <div class="font-semibold tracking-wide leading-tight">ABC Apartement</div>
              <div id="navSub" class="text-xs text-slate-500 -mt-0.5">@yield('nav_subtitle', 'Pengaduan Penghuni (Tanpa Login)')</div>
            </div>
          </a>

          <div class="hidden md:flex items-center gap-2">
            @yield('nav_desktop')
          </div>

          <button id="navBurger" class="md:hidden h-10 w-10 rounded-xl bg-slate-100 hover:bg-slate-200 border border-slate-200 grid place-items-center">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none">
              <path d="M5 7h14M5 12h14M5 17h14" stroke="rgba(2,6,23,.7)" stroke-width="1.6" stroke-linecap="round"/>
            </svg>
          </button>
        </div>

        <div id="navPanel" class="nav-panel rounded-2xl px-4 py-3">
          @yield('nav_mobile')
        </div>
      </div>
    </div>
  </div>

  {{-- TOP ALERT --}}
  <div id="alertTop" class="top-alert">
    <div class="top-alert-card">
      <div class="flex items-start gap-3">
        <div class="h-9 w-9 rounded-2xl bg-rose-50 border border-rose-200 grid place-items-center">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none">
            <path d="M12 9v5" stroke="#e11d48" stroke-width="2" stroke-linecap="round"/>
            <path d="M12 17h.01" stroke="#e11d48" stroke-width="3" stroke-linecap="round"/>
            <path d="M10.29 3.86 1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0Z"
                  stroke="#e11d48" stroke-width="1.6" stroke-linejoin="round"/>
          </svg>
        </div>
        <div class="flex-1">
          <div class="text-sm font-semibold text-slate-900">Periksa input</div>
          <div id="alertMsg" class="mt-0.5 text-sm text-slate-600">Lengkapi data yang wajib diisi.</div>
          <div class="mt-1 text-xs text-rose-600 font-semibold">*Field merah wajib diperbaiki</div>
        </div>
        <button id="alertClose"
          class="h-9 w-9 rounded-2xl bg-slate-50 border border-slate-200 hover:bg-slate-100 text-slate-700 grid place-items-center">✕</button>
      </div>
    </div>
  </div>

  @yield('content')

  <script>
    // navbar burger
    const navBurger = document.getElementById('navBurger');
    const navPanel = document.getElementById('navPanel');
    navBurger?.addEventListener('click', () => navPanel?.classList.toggle('show'));

    // alert helpers
    const $ = (s) => document.querySelector(s);
    const alertTop = $("#alertTop");
    const alertMsg = $("#alertMsg");
    function showAlert(msg){
      if(!alertTop || !alertMsg) return;
      alertMsg.textContent = msg;
      alertTop.classList.add("show");
      clearTimeout(showAlert._t);
      showAlert._t = setTimeout(()=> alertTop.classList.remove("show"), 2400);
    }
    $("#alertClose")?.addEventListener('click', ()=> alertTop.classList.remove("show"));
  </script>

  @stack('scripts')
</body>
</html>
