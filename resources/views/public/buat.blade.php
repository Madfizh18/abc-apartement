@extends('layouts.public')
@section('title', 'ABC Apartement • Form Pengaduan')
@section('nav_subtitle', 'Form Pengaduan')

@section('nav_desktop')
  <a class="px-3 py-2 rounded-xl text-sm text-slate-700 hover:text-slate-900 hover:bg-slate-100 transition"
     href="{{ route('public.beranda') }}">Beranda</a>
  <a class="px-3 py-2 rounded-xl text-sm text-slate-700 hover:text-slate-900 hover:bg-slate-100 transition"
     href="{{ route('public.status.form') }}">Cek Status</a>
@endsection

@section('nav_mobile')
  <div class="grid gap-2 text-sm font-semibold text-slate-700">
    <a class="px-3 py-2 rounded-xl hover:bg-slate-100" href="{{ route('public.beranda') }}">Beranda</a>
    <a class="px-3 py-2 rounded-xl hover:bg-slate-100" href="{{ route('public.status.form') }}">Cek Status</a>
  </div>
@endsection

@section('content')
<main class="page-pad">
  <div class="mx-auto max-w-[1100px] px-4 sm:px-6 lg:px-10 py-8">
    <div class="rounded-[34px] border border-slate-200 bg-white shadow-sm p-6 sm:p-8">
      <div class="text-center">
        <h1 class="text-2xl sm:text-3xl font-semibold text-slate-900">Form Pengaduan</h1>
        <p class="mt-1 text-slate-600">Tanpa login. Setelah submit, anda akan menerima ID Pengaduan.</p>
      </div>

      <div class="mt-8 rounded-3xl border border-slate-200 bg-white p-6 sm:p-7">

        <div class="rounded-2xl border border-slate-200 bg-slate-50 p-4">
          <div class="text-xs font-semibold text-slate-900">Catatan validasi</div>
          <ul class="mt-2 text-[11px] leading-relaxed text-slate-600 list-disc list-inside space-y-1">
            <li>Nama minimal 3 karakter.</li>
            <li>No. HP format 08 / +62.</li>
            <li>Tower & lantai wajib diisi.</li>
            <li>Lokasi & deskripsi wajib diisi.</li>
          </ul>
        </div>

        {{-- ERROR dari backend (ditampilkan via top alert) --}}
        @if ($errors->any())
          <div class="mt-4 rounded-2xl border border-rose-200 bg-rose-50 p-4 text-sm text-rose-800">
            {{ $errors->first() }}
          </div>
        @endif

        <form id="formPengaduan" class="mt-6" method="POST" action="{{ route('public.simpan') }}" enctype="multipart/form-data">
          @csrf

          <div class="text-lg font-semibold text-slate-900">Data Penghuni</div>

          <div class="mt-5 grid gap-4">
            <div>
              <label class="text-sm text-slate-700">Nama Penghuni <span class="text-rose-600">*</span></label>
              <input id="fNama" name="nama_penghuni" value="{{ old('nama_penghuni') }}"
                class="mt-2 w-full rounded-2xl border border-slate-200 px-4 py-3.5 outline-none focus:ring-2 focus:ring-sky-200"
                placeholder="Nama lengkap"/>
              <p id="feNama" class="mt-1 text-xs text-rose-600 hidden">Nama minimal 3 karakter.</p>
            </div>

            <div>
              <label class="text-sm text-slate-700">No. HP <span class="text-rose-600">*</span></label>
              <input id="fHp" name="no_hp" value="{{ old('no_hp') }}"
                class="mt-2 w-full rounded-2xl border border-slate-200 px-4 py-3.5 outline-none focus:ring-2 focus:ring-sky-200"
                placeholder="08xxxxxxxxxx atau +62xxxxxxxxxx"/>
              <p id="feHp" class="mt-1 text-xs text-rose-600 hidden">Format No. HP tidak valid.</p>
            </div>

            <div class="grid sm:grid-cols-2 gap-4">
              <div>
                <label class="text-sm text-slate-700">Tower <span class="text-rose-600">*</span></label>
                <select id="fTower" name="tower"
                  class="mt-2 w-full rounded-2xl border border-slate-200 px-4 py-3.5 outline-none focus:ring-2 focus:ring-sky-200">
                  <option value="">Pilih</option>
                  <option value="Anggrek" @selected(old('tower')==='Anggrek')>Anggrek</option>
                  <option value="Mawar" @selected(old('tower')==='Mawar')>Mawar</option>
                  <option value="Melati" @selected(old('tower')==='Melati')>Melati</option>
                </select>
                <p id="feTower" class="mt-1 text-xs text-rose-600 hidden">Tower wajib dipilih.</p>
              </div>
              <div>
                <label class="text-sm text-slate-700">Lantai <span class="text-rose-600">*</span></label>
                <input id="fLantai" name="lantai" value="{{ old('lantai') }}"
                  class="mt-2 w-full rounded-2xl border border-slate-200 px-4 py-3.5 outline-none focus:ring-2 focus:ring-sky-200"
                  placeholder="contoh: 12"/>
                <p id="feLantai" class="mt-1 text-xs text-rose-600 hidden">Lantai wajib angka (1–50).</p>
              </div>
            </div>

            <div>
              <label class="text-sm text-slate-700">Unit (opsional)</label>
              <input id="fUnit" name="unit" value="{{ old('unit') }}"
                class="mt-2 w-full rounded-2xl border border-slate-200 px-4 py-3.5 outline-none focus:ring-2 focus:ring-sky-200"
                placeholder="contoh: 1207"/>
            </div>
          </div>

          <div class="mt-8 text-lg font-semibold text-slate-900">Detail Keluhan</div>
          <div class="mt-5 grid gap-4">
            <div>
              <label class="text-sm text-slate-700">Lokasi Keluhan <span class="text-rose-600">*</span></label>
              <input id="fLokasi" name="lokasi_keluhan" value="{{ old('lokasi_keluhan') }}"
                class="mt-2 w-full rounded-2xl border border-slate-200 px-4 py-3.5 outline-none focus:ring-2 focus:ring-sky-200"
                placeholder="contoh: Lift, Koridor, Parkir, Unit, dll"/>
              <p id="feLokasi" class="mt-1 text-xs text-rose-600 hidden">Lokasi minimal 3 karakter.</p>
            </div>

            <div>
              <label class="text-sm text-slate-700">Deskripsi Keluhan <span class="text-rose-600">*</span></label>
              <textarea id="fDesk" name="deskripsi_keluhan" rows="5"
                class="mt-2 w-full rounded-2xl border border-slate-200 px-4 py-3.5 outline-none focus:ring-2 focus:ring-sky-200"
                placeholder="Jelaskan singkat tapi jelas...">{{ old('deskripsi_keluhan') }}</textarea>
              <p id="feDesk" class="mt-1 text-xs text-rose-600 hidden">Deskripsi minimal 10 karakter.</p>
            </div>

            {{-- Upload gambar (sesuai requirement) --}}
            <div>
              <label class="text-sm text-slate-700">Upload Foto (opsional)</label>
              <input name="lampiran[]" type="file" multiple accept=".jpg,.jpeg,.png,.webp"
                class="mt-2 w-full rounded-2xl border border-slate-200 px-4 py-3.5 bg-white outline-none focus:ring-2 focus:ring-sky-200">
              <p class="mt-1 text-xs text-slate-500">Maks 4MB per file • JPG/PNG/WebP</p>
            </div>

            <div class="flex flex-wrap gap-3">
              <button id="fSubmit" type="submit"
                class="px-5 py-3 rounded-2xl bg-sky-600 hover:bg-sky-700 text-white font-semibold shadow-sm">
                Kirim Pengaduan
              </button>

              <a href="{{ route('public.status.form') }}"
                class="px-5 py-3 rounded-2xl bg-white border border-slate-200 text-slate-900 font-semibold hover:bg-slate-50">
                Punya ID? Cek Status
              </a>
            </div>
          </div>
        </form>

        {{-- Success box (jika controller mengirim session('kode_pengaduan')) --}}
        @if(session('kode_pengaduan'))
          <div class="mt-6 rounded-3xl border border-emerald-200 bg-emerald-50 p-5">
            <div class="flex items-start justify-between gap-3">
              <div>
                <div class="text-sm font-semibold text-emerald-900">Pengaduan terkirim ✅</div>
                <div class="mt-1 text-sm text-emerald-900/80">Simpan ID ini untuk cek status:</div>
                <div id="fGenId" class="mt-3 text-2xl font-semibold tracking-wide text-emerald-900">{{ session('kode_pengaduan') }}</div>
              </div>
              <button id="fCopy" type="button"
                class="px-4 py-2.5 rounded-2xl bg-white border border-emerald-200 text-emerald-900 font-semibold hover:bg-emerald-100">
                Salin ID
              </button>
            </div>
          </div>
        @endif

      </div>
    </div>
  </div>

  {{-- Floating Tips --}}
  <div id="tipsPanel" class="tips-floating is-open">
  <div class="rounded-3xl border border-slate-200 bg-white/85 backdrop-blur-sm shadow-[0_18px_55px_rgba(2,6,23,.12)] p-5">
    <div class="flex items-start justify-between gap-3">
      <div>
        <div class="text-sm font-semibold text-slate-900">Tips isi cepat</div>
      </div>

      <button type="button" data-tips-close
        class="h-9 w-9 rounded-2xl bg-slate-50 border border-slate-200 hover:bg-slate-100 grid place-items-center text-slate-700">✕</button>
    </div>

    <ul class="mt-3 text-sm text-slate-700 list-disc list-inside space-y-1">
      <li>Lokasi spesifik (contoh: “Koridor lantai 8 dekat lift”).</li>
      <li>Deskripsi: apa, kapan, dampak.</li>
      <li>Simpan ID setelah submit.</li>
    </ul>

    <button type="button" data-tips-close
      class="mt-4 w-full px-4 py-2.5 rounded-2xl bg-slate-100 hover:bg-slate-200 border border-slate-200 text-slate-900 text-sm font-semibold">
      Sembunyikan tips
    </button>
  </div>
</div>

<script>
  document.addEventListener('DOMContentLoaded', () => {
    const panel = document.getElementById('tipsPanel');
    if (!panel) return;

    const close = () => panel.classList.remove('is-open');

    // tombol X & tombol "Sembunyikan tips"
    panel.querySelectorAll('[data-tips-close]').forEach(btn => {
      btn.addEventListener('click', close);
    });
  });
</script>



  <div id="tipsShowBtn" class="tips-floating tips-hidden">
    <button type="button" onclick="toggleTips(true)"
      class="w-full px-4 py-3 rounded-2xl bg-white/85 backdrop-blur-sm border border-slate-200 shadow-[0_18px_55px_rgba(2,6,23,.12)] text-slate-900 text-sm font-semibold hover:bg-white">
      Tampilkan tips
    </button>
  </div>
</main>
@endsection

@push('scripts')
<script>
  const $ = (s) => document.querySelector(s);

  // Tips toggle (NO alert)
  function toggleTips(show){
    const panel = $("#tipsPanel");
    const btn = $("#tipsShowBtn");
    if(!panel || !btn) return;
    if(show){
      panel.classList.remove("tips-hidden");
      btn.classList.add("tips-hidden");
    } else {
      panel.classList.add("tips-hidden");
      btn.classList.remove("tips-hidden");
    }
  }

  // Default show tips silently
  toggleTips(true);

  // Front validation (biar sama seperti prototype)
  function normalizeHp(v){
    const x = (v||"").trim().replace(/\s+/g,"");
    if(x.startsWith("+62")) return "0" + x.slice(3);
    if(x.startsWith("62")) return "0" + x.slice(2);
    return x;
  }
  function validHp(v){
    const hp = normalizeHp(v);
    return /^08[0-9]{8,13}$/.test(hp);
  }
  function setFieldState(id, ok, errId){
    const el = $("#"+id);
    const msg = $("#"+errId);
    el.classList.remove("err","ok");
    if(ok){ el.classList.add("ok"); msg.classList.add("hidden"); }
    else { el.classList.add("err"); msg.classList.remove("hidden"); }
  }
  function validateForm(){
    const namaOk = $("#fNama").value.trim().length >= 3;
    const hpOk = validHp($("#fHp").value);
    const towerOk = $("#fTower").value.trim() !== "";
    const lantaiVal = $("#fLantai").value.trim();
    const lantaiOk = /^[0-9]{1,2}$/.test(lantaiVal) && Number(lantaiVal) > 0;
    const lokasiOk = $("#fLokasi").value.trim().length >= 3;
    const deskOk = $("#fDesk").value.trim().length >= 10;

    setFieldState("fNama", namaOk, "feNama");
    setFieldState("fHp", hpOk, "feHp");
    setFieldState("fTower", towerOk, "feTower");
    setFieldState("fLantai", lantaiOk, "feLantai");
    setFieldState("fLokasi", lokasiOk, "feLokasi");
    setFieldState("fDesk", deskOk, "feDesk");

    return namaOk && hpOk && towerOk && lantaiOk && lokasiOk && deskOk;
  }

  ["fNama","fHp","fTower","fLantai","fLokasi","fDesk"].forEach(id=>{
    $("#"+id)?.addEventListener("input", ()=> validateForm());
    $("#"+id)?.addEventListener("change", ()=> validateForm());
  });

  // prevent submit if invalid (alert top)
  $("#formPengaduan")?.addEventListener("submit", (e)=>{
    if(!validateForm()){
      e.preventDefault();
      showAlert("Form belum valid. Periksa field yang berwarna merah.");
    }
  });

  // copy kode pengaduan (jika ada)
  $("#fCopy")?.addEventListener("click", async ()=>{
    const txt = document.getElementById("fGenId")?.textContent?.trim();
    if(!txt) return;
    try{ await navigator.clipboard.writeText(txt); }catch(e){}
  });

  // jika ada error backend, munculin alert top juga
  @if($errors->any())
    showAlert(@json($errors->first()));
  @endif
</script>
@endpush
