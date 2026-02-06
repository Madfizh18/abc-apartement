<!doctype html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>ABC Apartement • Admin Login</title>
  <script src="https://cdn.tailwindcss.com"></script>

  <style>
    body { background:#F6FAFF; }

    .glass {
      background: rgba(255,255,255,.78);
      border: 1px solid rgba(2,6,23,.10);
      backdrop-filter: blur(14px);
      -webkit-backdrop-filter: blur(14px);
      box-shadow: 0 22px 70px rgba(2,6,23,.10);
    }
    .blob { filter: blur(34px); opacity: .42; animation: floaty 9s ease-in-out infinite; will-change: transform; }
    .blob:nth-child(2){ animation-duration: 11s; opacity:.30; }
    .blob:nth-child(3){ animation-duration: 13s; opacity:.24; }
    @keyframes floaty { 0%,100% { transform: translate3d(0,0,0);} 50% { transform: translate3d(0,-10px,0);} }

    .focus-glow:focus {
      box-shadow: 0 0 0 6px rgba(56,189,248,.22);
      border-color: rgba(14,165,233,.45) !important;
    }
    .lift { transition: transform .18s ease, box-shadow .18s ease; }
    .lift:hover { transform: translateY(-2px); box-shadow: 0 28px 90px rgba(2,6,23,.14); }
    .icon-btn:hover { background: rgba(2,6,23,.04); }
  </style>
</head>

<body class="min-h-screen grid place-items-center px-4 py-10">

  <div class="pointer-events-none fixed inset-0 overflow-hidden">
    <div class="absolute -top-28 -left-28 h-72 w-72 rounded-full blob"
         style="background: radial-gradient(circle at 30% 30%, rgba(56,189,248,.55), transparent 60%);"></div>
    <div class="absolute top-8 -right-24 h-80 w-80 rounded-full blob"
         style="background: radial-gradient(circle at 40% 40%, rgba(99,102,241,.35), transparent 60%);"></div>
    <div class="absolute -bottom-32 left-1/3 h-96 w-96 rounded-full blob"
         style="background: radial-gradient(circle at 35% 35%, rgba(16,185,129,.18), transparent 60%);"></div>
    <div class="absolute inset-0 bg-gradient-to-b from-white/30 via-transparent to-white/45"></div>
  </div>

  <main class="relative z-10 w-full max-w-md">
    <div class="glass lift rounded-[34px] p-6 sm:p-8">

      <div class="flex items-center gap-3">
        <div class="h-12 w-12 rounded-2xl bg-sky-50 border border-sky-100 grid place-items-center">
          <svg width="24" height="24" viewBox="0 0 24 24" fill="none">
            <path d="M4 10.5L12 4l8 6.5V20a1 1 0 0 1-1 1h-5v-6H10v6H5a1 1 0 0 1-1-1v-9.5Z"
                  stroke="rgba(2,6,23,.85)" stroke-width="1.7" stroke-linejoin="round"/>
          </svg>
        </div>
        <div>
          <div class="text-slate-900 font-semibold leading-tight text-lg">ABC Apartement</div>
          <div class="text-xs text-slate-500 -mt-0.5">Admin Console</div>
        </div>
      </div>

      <div class="mt-5">
        <h1 class="text-xl sm:text-2xl font-semibold text-slate-900">Login Admin</h1>
        <p class="mt-1 text-sm text-slate-600">Masuk untuk mengelola pengaduan penghuni.</p>
      </div>

      @if ($errors->any())
        <div class="mt-4 rounded-2xl border border-rose-200 bg-rose-50 p-4">
          <div class="text-sm font-semibold text-rose-900">Login gagal</div>
          <div class="mt-1 text-sm text-rose-800/80">
            {{ $errors->first() }}
          </div>
        </div>
      @endif

      <form method="POST" action="{{ route('login') }}" class="mt-5 space-y-4">
        @csrf

        <div>
          <label class="text-sm text-slate-700 font-semibold">Email</label>
          <input name="email" type="email" required autofocus value="{{ old('email') }}"
            class="mt-2 w-full rounded-2xl border border-slate-200 bg-white/85 px-4 py-3.5 outline-none focus-glow"
            placeholder="user@email.id">
        </div>

        <div>
          <label class="text-sm text-slate-700 font-semibold">Password</label>
          <div class="mt-2 relative">
            <input id="password" name="password" type="password" required
              class="w-full rounded-2xl border border-slate-200 bg-white/85 px-4 py-3.5 pr-12 outline-none focus-glow"
              placeholder="••••••••">
            <button type="button" onclick="togglePw()"
              class="icon-btn absolute inset-y-0 right-2 my-1.5 h-10 w-10 rounded-2xl grid place-items-center border border-transparent">
              <svg id="eyeOn" width="20" height="20" viewBox="0 0 24 24" fill="none">
                <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12Z" stroke="rgba(2,6,23,.65)" stroke-width="1.6"/>
                <path d="M12 15a3 3 0 100-6 3 3 0 000 6Z" stroke="rgba(2,6,23,.65)" stroke-width="1.6"/>
              </svg>
              <svg id="eyeOff" class="hidden" width="20" height="20" viewBox="0 0 24 24" fill="none">
                <path d="M3 3l18 18" stroke="rgba(2,6,23,.55)" stroke-width="1.6" stroke-linecap="round"/>
                <path d="M2 12s3.5-7 10-7c2.4 0 4.4.7 6 1.7M22 12s-3.5 7-10 7c-2.4 0-4.4-.7-6-1.7"
                      stroke="rgba(2,6,23,.55)" stroke-width="1.6" stroke-linejoin="round"/>
                <path d="M10.5 10.5A2.5 2.5 0 0013.5 13.5" stroke="rgba(2,6,23,.55)" stroke-width="1.6" stroke-linecap="round"/>
              </svg>
            </button>
          </div>
        </div>

        <div class="flex items-center justify-between gap-3 pt-1">
          <label class="flex items-center gap-2 text-sm text-slate-600">
            <input type="checkbox" name="remember" class="h-4 w-4 rounded border-slate-300 text-sky-600">
            Remember me
          </label>

          @if (Route::has('password.request'))
            <a href="{{ route('password.request') }}" class="text-sm font-semibold text-sky-700 hover:text-sky-800">
              Lupa password?
            </a>
          @endif
        </div>

        <button type="submit"
          class="mt-1 w-full px-4 py-3.5 rounded-2xl bg-sky-600 hover:bg-sky-700 text-white font-semibold shadow-sm">
          Masuk
        </button>

        <div class="text-xs text-slate-500 text-center">
          © ABC Apartement • Admin Console
        </div>
      </form>
    </div>
  </main>

  <script>
    function togglePw(){
      const p = document.getElementById("password");
      const on = document.getElementById("eyeOn");
      const off = document.getElementById("eyeOff");
      const isPw = p.type === "password";
      p.type = isPw ? "text" : "password";
      on.classList.toggle("hidden", isPw);
      off.classList.toggle("hidden", !isPw);
    }
  </script>

</body>
</html>
