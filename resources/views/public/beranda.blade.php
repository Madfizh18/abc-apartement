@extends('layouts.public')
@section('title', 'ABC Apartement • Pengaduan Penghuni')
@section('nav_subtitle', 'Pengaduan Penghuni (Tanpa Login)')

@section('nav_desktop')
  <button class="px-3 py-2 rounded-xl text-sm text-slate-700 hover:text-slate-900 hover:bg-slate-100 transition"
          onclick="goSection('s1')">Beranda</button>
  <button class="px-3 py-2 rounded-xl text-sm text-slate-700 hover:text-slate-900 hover:bg-slate-100 transition"
          onclick="goSection('s2')">Tentang</button>
  <button class="px-3 py-2 rounded-xl text-sm text-slate-700 hover:text-slate-900 hover:bg-slate-100 transition"
          onclick="goSection('s3')">Aksi</button>
@endsection

@section('nav_mobile')
  <div class="grid gap-2 text-sm font-semibold text-slate-700">
    <button class="px-3 py-2 rounded-xl hover:bg-slate-100 text-left" onclick="goSection('s1'); navPanel.classList.remove('show')">Beranda</button>
    <button class="px-3 py-2 rounded-xl hover:bg-slate-100 text-left" onclick="goSection('s2'); navPanel.classList.remove('show')">Tentang</button>
    <button class="px-3 py-2 rounded-xl hover:bg-slate-100 text-left" onclick="goSection('s3'); navPanel.classList.remove('show')">Aksi</button>
  </div>
@endsection

@section('content')
<main class="view active">
  <div class="landing-wrap">

    {{-- SECTION 1 --}}
    <section id="s1" class="snap-section overflow-hidden">
      <div class="absolute inset-0">
        <div id="heroBg" class="hero-bg"></div>
        <div id="heroOrbs" class="hero-orbs"></div>
        <div class="hero-overlay"></div>
        <div class="absolute inset-0 bg-white/10"></div>
      </div>

      <div class="relative z-20 h-full flex items-center">
        <div class="mx-auto max-w-7xl w-full px-4 sm:px-6 lg:px-10">
          <div id="heroCard"
               class="rounded-3xl p-6 sm:p-10 text-white"
               style="background: rgba(255,255,255,.12); border:1px solid rgba(255,255,255,.18); backdrop-filter: blur(18px); box-shadow:0 26px 70px rgba(0,0,0,.28);">
            <div class="grid lg:grid-cols-12 gap-8 items-start">
              <div class="lg:col-span-7">
                <div class="flex flex-wrap gap-2">
                  <span class="text-xs px-2 py-1 rounded-lg bg-white/10 border border-white/15">Tanpa Login</span>
                  <span class="text-xs px-2 py-1 rounded-lg bg-white/10 border border-white/15">Validasi Input</span>
                  <span class="text-xs px-2 py-1 rounded-lg bg-white/10 border border-white/15">Status Transparan</span>
                </div>

                <h1 class="mt-4 text-3xl sm:text-5xl font-semibold leading-tight">
                  Ajukan pengaduan hunian <span class="text-sky-200">dalam 1 menit</span>.
                </h1>
                <p class="mt-3 text-white/80 leading-relaxed max-w-xl">
                  Sistem Pengaduan Penghuni ABCapartemen
                </p>

                <div class="mt-6 flex flex-wrap gap-3">
                  <a href="{{ route('public.buat') }}"
                     class="cta-primary px-5 py-3 rounded-2xl bg-sky-500/90 hover:bg-sky-500 text-slate-900 font-semibold">
                    Buat Pengaduan
                  </a>
                  <a href="{{ route('public.status.form') }}"
                     class="px-5 py-3 rounded-2xl bg-white/10 hover:bg-white/15 border border-white/15 text-white transition">
                    Cek Status
                  </a>
                </div>
              </div>

              <div class="lg:col-span-5">
                <div class="grid sm:grid-cols-3 lg:grid-cols-1 gap-3">
                  <div class="rounded-2xl bg-white/8 border border-white/12 p-4 hover:bg-white/10 transition">
                    <div class="text-[11px] text-white/65">Form</div>
                    <div class="mt-1 text-sm font-semibold">Nama • No HP</div>
                  </div>
                  <div class="rounded-2xl bg-white/8 border border-white/12 p-4 hover:bg-white/10 transition">
                    <div class="text-[11px] text-white/65">Lokasi</div>
                    <div class="mt-1 text-sm font-semibold">Tower • Lantai</div>
                  </div>
                  <div class="rounded-2xl bg-white/8 border border-white/12 p-4 hover:bg-white/10 transition">
                    <div class="text-[11px] text-white/65">Keluhan</div>
                    <div class="mt-1 text-sm font-semibold">Lokasi • Deskripsi</div>
                  </div>
                </div>
                <p class="mt-4 text-xs text-white/75">*Simpan ID Pengaduan untuk cek status kapan pun.</p>
              </div>
            </div>
          </div>

          <div class="mt-6 flex justify-center">
            <div class="scroll-cue rounded-full bg-white/12 border border-white/15 px-4 py-2 text-xs text-white/85 backdrop-blur-xl">
              Scroll ↓
            </div>
          </div>
        </div>
      </div>
    </section>

    {{-- SECTION 2 --}}
    <section id="s2" class="snap-section">
      <div class="w-full px-2 sm:px-4 h-full flex items-center">
        <div class="w-full rounded-[34px] border border-slate-200 bg-white/70 backdrop-blur-sm shadow-[0_24px_70px_rgba(2,6,23,.08)] py-6 sm:py-8">
          <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-10">
            <div class="reveal shine rounded-3xl border border-slate-200 bg-white shadow-sm p-4 sm:p-5">
              <div class="grid lg:grid-cols-12 gap-5 items-stretch">
                <div class="lg:col-span-4">
                  <div class="rounded-2xl overflow-hidden border border-slate-200 bg-slate-50 min-h-[210px] relative">
                    <div class="absolute inset-0 bg-center bg-cover" style="background-image: var(--section2-img);"></div>
                    <div class="absolute inset-0 bg-gradient-to-br from-white/25 via-white/5 to-sky-200/15"></div>
                    <div class="absolute top-3 left-3">
                      <span class="text-[11px] px-2 py-1 rounded-lg bg-white/85 border border-slate-200 text-slate-700">
                        PT. ABC PROPERTI
                      </span>
                    </div>
                  </div>
                </div>

                <div class="lg:col-span-8 flex flex-col justify-center">
                  <h2 class="text-2xl sm:text-3xl font-semibold text-slate-900">Tentang Sistem Pengaduan</h2>
                  <p class="mt-3 text-slate-600 leading-relaxed max-w-3xl">
                    Sistem ini membantu penghuni menyampaikan keluhan tanpa login. Admin menerima pengaduan,
                    lalu memperbarui status menjadi <b>Belum Diproses</b>, <b>Diproses</b>, atau <b>Selesai</b>.
                  </p>
                  <div class="mt-4 flex flex-wrap gap-2">
                    <span class="text-xs px-3 py-1.5 rounded-full bg-sky-50 text-sky-800 border border-sky-100">Real-time di sisi admin</span>
                    <span class="text-xs px-3 py-1.5 rounded-full bg-sky-50 text-sky-800 border border-sky-100">Riwayat & laporan</span>
                    <span class="text-xs px-3 py-1.5 rounded-full bg-sky-50 text-sky-800 border border-sky-100">Internal notification</span>
                  </div>
                  <p class="mt-4 text-sm text-slate-500">
                    Penghuni menerima <b class="text-slate-700">ID Pengaduan</b> setelah submit untuk cek status kapan saja.
                  </p>
                </div>
              </div>
            </div>

            <div class="mt-6 reveal rounded-3xl border border-slate-200 bg-white shadow-sm p-6">
              <div class="flex items-center justify-between gap-4 flex-wrap">
                <div>
                  <div class="text-lg font-semibold text-slate-900">Alur Penghuni</div>
                </div>
              </div>

              <div class="mt-5 grid sm:grid-cols-2 lg:grid-cols-3 gap-5">
                @foreach([
                  ['1','Mulai','Penghuni membuka halaman pengaduan.'],
                  ['2','Isi Form','Isi data penghuni & detail keluhan.'],
                  ['3','Validasi','Sistem cek kelengkapan & format data.'],
                  ['4','Submit','Keluhan dikirim ke sistem pengaduan.'],
                  ['5','Simpan Data','Data tersimpan & sistem menghasilkan ID.'],
                  ['6','Selesai','Penghuni memantau status hingga selesai.'],
                ] as $st)
                  <div class="step-card rounded-2xl border border-slate-200 bg-white p-5">
                    <div class="flex items-center gap-3 relative z-10">
                      <div class="h-11 w-11 rounded-2xl bg-sky-50 border border-sky-100 grid place-items-center text-sky-700 font-semibold">{{ $st[0] }}</div>
                      <div class="font-semibold text-slate-900">{{ $st[1] }}</div>
                    </div>
                    <p class="mt-2 text-sm text-slate-600 relative z-10">{{ $st[2] }}</p>
                  </div>
                @endforeach
              </div>
            </div>

          </div>
        </div>
      </div>
    </section>

    {{-- SECTION 3 --}}
    <section id="s3" class="snap-section">
      <div class="w-full px-2 sm:px-4 h-full flex items-center">
        <div class="w-full rounded-[34px] border border-slate-200 bg-white/70 backdrop-blur-sm shadow-[0_24px_70px_rgba(2,6,23,.08)] py-6 sm:py-8">
          <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-10">
            <div class="text-center">
              <h2 class="text-2xl sm:text-3xl font-semibold text-slate-900">Mulai Sekarang</h2>
              <p class="mt-1 text-slate-600">Pilih aksi yang kamu butuhkan.</p>
            </div>

            <div class="mt-7 grid lg:grid-cols-12 gap-6 items-stretch">
              <div class="lg:col-span-7 rounded-3xl border border-slate-200 bg-white shadow-sm p-7">
                <div class="flex items-start justify-between gap-4">
                  <div>
                    <div class="text-xl font-semibold text-slate-900">Buat Pengaduan</div>
                    <p class="mt-2 text-slate-600">
                      Isi data penghuni & detail keluhan. Setelah submit, kamu akan mendapat ID Pengaduan.
                    </p>
                  </div>
                  <a href="{{ route('public.buat') }}"
                     class="px-4 py-2.5 rounded-2xl bg-sky-600 hover:bg-sky-700 text-white text-sm font-semibold shadow-sm">
                    Buka Form
                  </a>
                </div>
              </div>

              <div class="lg:col-span-5 rounded-3xl border border-slate-200 bg-white shadow-sm p-7">
                <div class="flex items-start justify-between gap-4">
                  <div>
                    <div class="text-xl font-semibold text-slate-900">Cek Status</div>
                    <p class="mt-2 text-slate-600">
                      Masukkan ID Pengaduan + No. HP untuk keamanan dasar.
                    </p>
                  </div>
                  <a href="{{ route('public.status.form') }}"
                     class="px-4 py-2.5 rounded-2xl bg-slate-100 hover:bg-slate-200 border border-slate-200 text-slate-900 text-sm font-semibold">
                    Buka
                  </a>
                </div>
              </div>
            </div>

            <div class="mt-6 flex justify-center">
              <div class="text-xs text-slate-500">© ABC Apartement • 2026</div>
            </div>
          </div>
        </div>
      </div>
    </section>

  </div>
</main>
@endsection

@push('scripts')
<script>
  // landing only: parallax + reveal + section jump
  const landing = document.querySelector(".landing-wrap");
  const heroBg = document.getElementById("heroBg");
  const heroOrbs = document.getElementById("heroOrbs");

  function goSection(id){
    const el = document.getElementById(id);
    if(!el) return;
    el.scrollIntoView({behavior:"smooth", block:"start"});
  }
  window.goSection = goSection;

  function onLandingScroll(){
    if(!landing || !heroBg || !heroOrbs) return;
    const y = landing.scrollTop;
    const p = Math.min(220, Math.max(0, y));
    heroBg.style.transform = `translate3d(0, ${p * 0.10}px, 0) scale(1.05)`;
    heroOrbs.style.transform = `translate3d(0, ${p * 0.18}px, 0)`;

    document.querySelectorAll(".reveal").forEach(el=>{
      const rect = el.getBoundingClientRect();
      if(rect.top < window.innerHeight - 120) el.classList.add("show");
    });
  }

  const io = new IntersectionObserver((entries)=>{
    entries.forEach(e=>{
      if(e.isIntersecting) e.target.classList.add("show");
    });
  }, { threshold: 0.18 });

  document.querySelectorAll(".reveal").forEach(el=> io.observe(el));
  landing?.addEventListener("scroll", onLandingScroll, {passive:true});
  onLandingScroll();
</script>
@endpush
