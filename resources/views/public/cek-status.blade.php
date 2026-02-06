@extends('layouts.public')
@section('title', 'ABC Apartement • Cek Status')
@section('nav_subtitle', 'Cek Status Pengaduan')

@section('nav_desktop')
  <a class="px-3 py-2 rounded-xl text-sm text-slate-700 hover:text-slate-900 hover:bg-slate-100 transition"
     href="{{ route('public.beranda') }}">Beranda</a>
  <a class="px-3 py-2 rounded-xl text-sm text-slate-700 hover:text-slate-900 hover:bg-slate-100 transition"
     href="{{ route('public.buat') }}">Buat Pengaduan</a>
@endsection

@section('nav_mobile')
  <div class="grid gap-2 text-sm font-semibold text-slate-700">
    <a class="px-3 py-2 rounded-xl hover:bg-slate-100" href="{{ route('public.beranda') }}">Beranda</a>
    <a class="px-3 py-2 rounded-xl hover:bg-slate-100" href="{{ route('public.buat') }}">Buat Pengaduan</a>
  </div>
@endsection

@section('content')
<main class="page-pad">
  <div class="mx-auto max-w-[1100px] px-4 sm:px-6 lg:px-10 py-8">
    <div class="rounded-[34px] border border-slate-200 bg-white shadow-sm p-6 sm:p-8">
      <div class="text-center">
        <h1 class="text-2xl sm:text-3xl font-semibold text-slate-900">Cek Status Pengaduan</h1>
        <p class="mt-1 text-slate-600">Masukkan ID Pengaduan dan No. HP untuk keamanan dasar.</p>
      </div>

      @if ($errors->any())
        <div class="mt-6 rounded-2xl border border-rose-200 bg-rose-50 p-4 text-sm text-rose-800">
          {{ $errors->first() }}
        </div>
      @endif

      @if (session('error'))
        <div class="mt-6 rounded-2xl border border-rose-200 bg-rose-50 p-4 text-sm text-rose-800">
          {{ session('error') }}
        </div>
      @endif

      @if (session('success'))
        <div class="mt-6 rounded-2xl border border-emerald-200 bg-emerald-50 p-4 text-sm text-emerald-800">
          {{ session('success') }}
        </div>
      @endif

      <div class="mt-8 grid lg:grid-cols-12 gap-6 items-start">
        {{-- FORM --}}
        <div class="lg:col-span-6 rounded-3xl border border-slate-200 bg-white p-6">
          <div class="text-lg font-semibold text-slate-900">Form Pencarian</div>

          <form id="statusForm" method="POST" action="{{ route('public.status.cek') }}" class="mt-5 grid gap-4">
            @csrf

            <div>
              <label class="text-sm text-slate-700">ID Pengaduan</label>
              <input id="sId" name="kode_pengaduan"
                     value="{{ old('kode_pengaduan', $input['kode_pengaduan'] ?? '') }}"
                     class="mt-2 w-full rounded-2xl border border-slate-200 px-4 py-3.5 outline-none focus:ring-2 focus:ring-sky-200"
                     placeholder="contoh: ADU-2026-000123" />
              @error('kode_pengaduan')
                <div class="mt-2 text-xs text-rose-600">{{ $message }}</div>
              @enderror
            </div>

            <div>
              <label class="text-sm text-slate-700">No. HP</label>
              <input id="sHp" name="no_hp"
                     value="{{ old('no_hp', $input['no_hp'] ?? '') }}"
                     class="mt-2 w-full rounded-2xl border border-slate-200 px-4 py-3.5 outline-none focus:ring-2 focus:ring-sky-200"
                     placeholder="contoh: 08xxxxxxxxxx" />
              @error('no_hp')
                <div class="mt-2 text-xs text-rose-600">{{ $message }}</div>
              @enderror
            </div>

            <button id="sCheck" type="submit"
              class="mt-1 w-full px-5 py-4 rounded-2xl bg-sky-600 hover:bg-sky-700 text-white font-semibold shadow-sm">
              Cek Status
            </button>
          </form>
        </div>

        {{-- HASIL --}}
        <div class="lg:col-span-6 rounded-3xl border border-slate-200 bg-slate-50 p-6">
          <div class="text-lg font-semibold text-slate-900">Hasil</div>

          @if(isset($pengaduan) && $pengaduan)
            <div class="mt-4 rounded-2xl border border-slate-200 bg-white p-5">
              <div class="text-sm text-slate-500">ID Pengaduan</div>
              <div class="text-lg font-semibold text-slate-900">{{ $pengaduan->kode_pengaduan }}</div>

              <div class="mt-4 grid gap-3 text-sm">
                <div class="flex justify-between gap-3">
                  <span class="text-slate-600">Nama</span>
                  <span class="font-semibold text-slate-900">{{ $pengaduan->nama_penghuni }}</span>
                </div>

                <div class="flex justify-between gap-3">
                  <span class="text-slate-600">No. HP</span>
                  <span class="font-semibold text-slate-900">{{ $pengaduan->no_hp }}</span>
                </div>

                <div class="flex justify-between gap-3">
                  <span class="text-slate-600">Lokasi</span>
                  <span class="font-semibold text-slate-900">
                    {{ $pengaduan->tower }} • Lantai {{ $pengaduan->lantai }}@if(!empty($pengaduan->unit)) • Unit {{ $pengaduan->unit }}@endif
                  </span>
                </div>

                <div class="flex justify-between gap-3">
                  <span class="text-slate-600">Status</span>
                  <span class="font-semibold text-slate-900">{{ $pengaduan->status }}</span>
                </div>

                <div class="pt-2 border-t border-slate-200">
                  <div class="text-slate-600">Lokasi Keluhan</div>
                  <div class="font-semibold text-slate-900">{{ $pengaduan->lokasi_keluhan }}</div>
                </div>

                <div>
                  <div class="text-slate-600">Deskripsi</div>
                  <div class="font-semibold text-slate-900 whitespace-pre-line">{{ $pengaduan->deskripsi_keluhan }}</div>
                </div>

                @if(!empty($pengaduan->lampiran))
                  <div class="pt-2 border-t border-slate-200">
                    <div class="text-slate-600">Lampiran</div>
                    <div class="mt-2 grid gap-2">
                      @foreach((array) $pengaduan->lampiran as $img)
                        @if($img)
                          <a class="text-sky-700 hover:underline" target="_blank" href="{{ asset('storage/'.$img) }}">
                            Lihat gambar
                          </a>
                        @endif
                      @endforeach
                    </div>
                  </div>
                @endif

              </div>
            </div>
          @else
            <div class="mt-4 text-sm text-slate-600">
              Masukkan ID & No. HP, lalu klik “Cek Status”.
            </div>
          @endif
        </div>
      </div>
    </div>
  </div>
</main>
@endsection

@push('scripts')
<script>
  document.getElementById('statusForm')?.addEventListener('submit', (e)=>{
    const id = document.getElementById('sId')?.value?.trim();
    const hp = document.getElementById('sHp')?.value?.trim();
    if((id||'').length < 6 || (hp||'').length < 6){
      e.preventDefault();
      if (typeof showAlert === 'function') {
        showAlert("Masukkan ID Pengaduan dan No. HP terlebih dahulu.");
      }
    }
  });

  @if($errors->any())
    if (typeof showAlert === 'function') showAlert(@json($errors->first()));
  @endif

  @if(session('error'))
    if (typeof showAlert === 'function') showAlert(@json(session('error')));
  @endif
</script>
@endpush
