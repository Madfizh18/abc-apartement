<!doctype html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1,viewport-fit=cover" />
  <meta name="csrf-token" content="{{ csrf_token() }}" />
  <title>@yield('title', 'ABC Apartement • Admin Console')</title>

  {{-- Opsi A: Tailwind CDN --}}
  <script src="https://cdn.tailwindcss.com"></script>

  <style>
    :root{
      --bg:#F6FAFF;
      --ink: rgba(2,6,23,.86);
      --border: rgba(2,6,23,.10);
      --glass: rgba(255,255,255,.74);
      --topbar-h: 74px;
      --top-gap: 14px;
    }
    body { background: var(--bg); color: var(--ink); overflow-x:hidden; }
    .glass{
      background: var(--glass);
      border: 1px solid var(--border);
      backdrop-filter: blur(14px);
      -webkit-backdrop-filter: blur(14px);
      box-shadow: 0 18px 55px rgba(2,6,23,.08);
    }
    .card{
      background:#fff;
      border: 1px solid rgba(2,6,23,.08);
      box-shadow: 0 12px 36px rgba(2,6,23,.06);
    }
    .shadow-soft{ box-shadow: 0 22px 70px rgba(2,6,23,.10); }

    .status-blue  { background:#EFF6FF; border:1px solid #DBEAFE; color:#1D4ED8; }
    .status-amber { background:#FFFBEB; border:1px solid #FEF3C7; color:#B45309; }
    .status-green { background:#ECFDF5; border:1px solid #D1FAE5; color:#047857; }

    /* ===== Fixed topbar ===== */
    .topbar{
      position: fixed;
      top: max(14px, env(safe-area-inset-top));
      left: 0; right: 0;
      z-index: 60;
      pointer-events:none;
    }
    .topbar .inner{ pointer-events:auto; }

    .content-pad{
      padding-top: calc(92px + env(safe-area-inset-top));
      padding-bottom: calc(18px + env(safe-area-inset-bottom));
    }
    .sticky-safe{
      top: calc(92px + env(safe-area-inset-top) + 16px);
    }

    /* ===== Modal backdrop ===== */
    .modal-backdrop{ background: rgba(15,23,42,.38); }

    /* ===== Hide helper ===== */
    .hidden-force{ display:none !important; }

    /* ===== Table horizontal safe ===== */
    .table-wrap{ overflow:auto; -webkit-overflow-scrolling: touch; }

    /* ===== Toast ===== */
    .toast{
      position: fixed;
      z-index: 90;
      left: 50%;
      transform: translateX(-50%);
      top: calc(92px + env(safe-area-inset-top));
      width: min(680px, calc(100vw - 18px));
      display:none;
    }
    .toast.show{ display:block; }
  </style>

  @stack('styles')
</head>

<body class="min-h-screen">
  @php
    $authUser = auth()->user();
    $unreadNotifs = $authUser ? $authUser->unreadNotifications()->latest()->take(8)->get() : collect();
    $unreadCount  = $authUser ? $authUser->unreadNotifications()->count() : 0;

    // helper: label & color per type (fallback aman)
    $notifMeta = function ($n) {
      $type = class_basename($n->type ?? '');
      if ($type === 'PengaduanBaruNotification') {
        return ['label' => 'New', 'chip' => 'status-blue', 'title' => 'Pengaduan baru masuk'];
      }
      if ($type === 'StatusPengaduanNotification') {
        return ['label' => 'On', 'chip' => 'status-amber', 'title' => 'Status diperbarui'];
      }
      return ['label' => 'Info', 'chip' => 'status-green', 'title' => 'Notifikasi'];
    };
  @endphp

  <!-- ===== TOPBAR ===== -->
  <div class="topbar px-3">
    <div class="mx-auto max-w-7xl">
      <div class="inner glass rounded-2xl px-4 sm:px-5 py-3 flex items-center justify-between">
        <div class="flex items-center gap-3">
          <div class="h-10 w-10 rounded-2xl bg-sky-50 border border-sky-100 grid place-items-center">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" aria-hidden="true">
              <path d="M4 10.5L12 4l8 6.5V20a1 1 0 0 1-1 1h-5v-6H10v6H5a1 1 0 0 1-1-1v-9.5Z"
                stroke="rgba(2,6,23,.85)" stroke-width="1.6" stroke-linejoin="round"/>
            </svg>
          </div>
          <div>
            <div class="font-semibold text-slate-900 leading-tight">ABC Apartement</div>
            <div class="text-xs text-slate-500 -mt-0.5">@yield('top_subtitle', 'Admin Console')</div>
          </div>
        </div>

        <div class="flex items-center gap-2">
          <button id="btnMenu"
            class="lg:hidden h-10 w-10 rounded-xl bg-white border border-slate-200 hover:bg-slate-50 grid place-items-center"
            aria-label="Menu">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" aria-hidden="true">
              <path d="M5 7h14M5 12h14M5 17h14" stroke="rgba(2,6,23,.75)" stroke-width="1.6" stroke-linecap="round"/>
            </svg>
          </button>

          <button id="btnBell"
            class="h-10 w-10 rounded-xl bg-white border border-slate-200 hover:bg-slate-50 grid place-items-center relative"
            aria-label="Notifikasi">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" aria-hidden="true">
              <path d="M18 8a6 6 0 10-12 0c0 7-3 7-3 7h18s-3 0-3-7"
                stroke="rgba(2,6,23,.75)" stroke-width="1.6" stroke-linejoin="round"/>
              <path d="M13.73 21a2 2 0 01-3.46 0"
                stroke="rgba(2,6,23,.75)" stroke-width="1.6" stroke-linecap="round"/>
            </svg>

            {{-- dot hanya muncul kalau ada unread --}}
            <span id="notifDot"
              class="absolute -top-1 -right-1 h-3 w-3 rounded-full bg-rose-500 border-2 border-white {{ $unreadCount > 0 ? '' : 'hidden' }}"></span>
          </button>

          <a href="{{ route('admin.pengaduan.index', ['status'=>'Belum Diproses']) }}"
            class="hidden sm:inline-flex px-4 py-2.5 rounded-xl bg-sky-600 hover:bg-sky-700 text-white text-sm font-semibold">
            Lihat Pengaduan Baru
          </a>

          <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit"
              class="px-4 py-2.5 rounded-xl bg-white border border-slate-200 hover:bg-slate-50 text-slate-900 text-sm font-semibold">
              Logout
            </button>
          </form>
        </div>
      </div>
    </div>
  </div>

  <!-- ===== Toast (optional) ===== -->
  <div id="toast" class="toast">
    <div class="glass rounded-2xl px-4 py-3">
      <div class="flex items-start gap-3">
        <div id="toastIcon" class="h-9 w-9 rounded-2xl bg-sky-50 border border-sky-100 grid place-items-center text-sky-700 font-semibold">i</div>
        <div class="flex-1">
          <div id="toastTitle" class="text-sm font-semibold text-slate-900">Info</div>
          <div id="toastText" class="text-sm text-slate-600 mt-0.5">—</div>
        </div>
        <button id="toastClose" class="h-9 w-9 rounded-2xl bg-white border border-slate-200 hover:bg-slate-50 grid place-items-center">✕</button>
      </div>
    </div>
  </div>

  <!-- ===== CONTENT ===== -->
  <div class="content-pad">
    <div class="mx-auto max-w-7xl px-3 pb-10">
      <div class="grid lg:grid-cols-12 gap-4 items-start">

        {{-- Sidebar desktop --}}
        <aside class="hidden lg:block lg:col-span-3">
          <div class="card rounded-3xl p-4 sticky sticky-safe">
            <div class="flex items-center gap-3">
              <div class="h-10 w-10 rounded-2xl bg-slate-100 border border-slate-200 grid place-items-center text-slate-700 font-semibold">
                {{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 1)) }}
              </div>
              <div>
                <div class="text-sm font-semibold text-slate-900">{{ auth()->user()->name ?? 'Admin' }}</div>
                <div class="text-xs text-slate-500">{{ auth()->user()->email ?? 'admin@abcproperti.id' }}</div>
              </div>
            </div>

            <div class="mt-4 space-y-1">
              <a href="{{ route('admin.dashboard') }}"
                 class="w-full flex items-center justify-between px-3 py-2.5 rounded-2xl hover:bg-slate-50 text-slate-700 {{ request()->routeIs('admin.dashboard') ? 'bg-sky-50 text-sky-800' : '' }}">
                <span class="text-sm font-semibold">Dashboard</span>
                <span class="text-xs px-2 py-1 rounded-full bg-slate-100 border border-slate-200 text-slate-600">Home</span>
              </a>

              <a href="{{ route('admin.pengaduan.index') }}"
                 class="w-full flex items-center justify-between px-3 py-2.5 rounded-2xl hover:bg-slate-50 text-slate-700 {{ request()->routeIs('admin.pengaduan.*') ? 'bg-sky-50 text-sky-800' : '' }}">
                <span class="text-sm font-semibold">Daftar Pengaduan</span>
                <span class="text-xs px-2 py-1 rounded-full bg-sky-50 border border-sky-100 text-sky-700">Real-time</span>
              </a>

            <div class="mt-4 rounded-2xl bg-slate-50 border border-slate-200 p-3">
              <div class="text-xs font-semibold text-slate-900">Status cepat</div>
              <div class="mt-2 flex flex-wrap gap-2 text-xs">
                <span class="px-3 py-1.5 rounded-full status-blue">Belum Diproses</span>
                <span class="px-3 py-1.5 rounded-full status-amber">Diproses</span>
                <span class="px-3 py-1.5 rounded-full status-green">Selesai</span>
              </div>
            </div>
          </div>
        </aside>

        {{-- Main --}}
        <section class="lg:col-span-9 space-y-4">
          @yield('content_admin')
        </section>

      </div>
    </div>
  </div>

  {{-- NOTIFICATION POPOVER --}}
  <div id="popNotif" class="hidden fixed z-50 right-3 top-[86px] w-[360px] max-w-[calc(100vw-24px)]">
    <div class="glass rounded-3xl p-4">
      <div class="flex items-center justify-between">
        <div class="text-sm font-semibold text-slate-900">
          Notifikasi
          @if($unreadCount > 0)
            <span class="ml-2 text-xs px-2 py-1 rounded-full bg-rose-50 border border-rose-200 text-rose-700">
              {{ $unreadCount }} baru
            </span>
          @endif
        </div>
        <button id="popClose" class="h-9 w-9 rounded-2xl bg-white border border-slate-200 hover:bg-slate-50 grid place-items-center">✕</button>
      </div>

      <div class="mt-3 space-y-2 text-sm">
        @if($unreadNotifs->count() === 0)
          <div class="p-4 rounded-2xl bg-white border border-slate-200 text-slate-600">
            Belum ada notifikasi baru.
          </div>
        @else
          @foreach($unreadNotifs as $n)
            @php
              $m = $notifMeta($n);
              // coba ambil teks dari data notif (kalau ada)
              $msg = $n->data['message'] ?? $n->data['msg'] ?? null;
              $when = optional($n->created_at)->diffForHumans() ?? '';
            @endphp

            <div class="p-3 rounded-2xl bg-white border border-slate-200">
              <div class="flex items-start justify-between gap-3">
                <div>
                  <div class="font-semibold text-slate-900">{{ $m['title'] }}</div>
                  <div class="text-xs text-slate-500">
                    {{ $msg ? $msg : $when }}
                  </div>
                </div>
                <span class="text-xs px-2 py-1 rounded-full {{ $m['chip'] }}">{{ $m['label'] }}</span>
              </div>
            </div>
          @endforeach
        @endif
      </div>

      {{-- Mark all read --}}
      <form id="markAllReadForm" method="POST" action="{{ route('admin.notifications.readAll') }}">
        @csrf
        <button type="submit"
          class="mt-3 w-full px-4 py-2.5 rounded-2xl bg-slate-100 hover:bg-slate-200 border border-slate-200 text-slate-900 text-sm font-semibold">
          Tandai semua dibaca
        </button>
      </form>
    </div>
  </div>

  <script>
    // NO "$" to avoid conflict
    const qs = (s, p=document) => p.querySelector(s);

    const pop = qs("#popNotif");
    const btnBell = qs("#btnBell");
    const popClose = qs("#popClose");
    const notifDot = qs("#notifDot");

    function toggleNotif(open){
      if(!pop) return;
      if(open === true) pop.classList.remove("hidden");
      else if(open === false) pop.classList.add("hidden");
      else pop.classList.toggle("hidden");
    }

    btnBell?.addEventListener("click", (e)=>{
      e.stopPropagation();
      toggleNotif();
      // dot jangan hilang permanen di UI kalau belum mark-read, tapi boleh kamu hide saat popover dibuka
      // notifDot?.classList.add("hidden");
    });

    popClose?.addEventListener("click", (e)=>{
      e.stopPropagation();
      toggleNotif(false);
    });

    // close on outside click
    document.addEventListener("click", (e)=>{
      if(!pop) return;
      if(pop.classList.contains("hidden")) return;
      if(pop.contains(e.target) || btnBell?.contains(e.target)) return;
      toggleNotif(false);
    });

    // toast (optional)
    const toast = qs("#toast");
    qs("#toastClose")?.addEventListener("click", ()=> toast?.classList.remove("show"));
    window.adminToast = (title, text) => {
      if(!toast) return;
      qs("#toastTitle").textContent = title || "Info";
      qs("#toastText").textContent = text || "";
      toast.classList.add("show");
      clearTimeout(window.__t);
      window.__t = setTimeout(()=>toast.classList.remove("show"), 2400);
    };

    qs("#btnMenu")?.addEventListener("click", ()=>{
      adminToast("Menu", "Nanti kita bikin drawer menu mobile mengikuti desain.");
    });
  </script>

  @stack('scripts')
</body>
</html>
