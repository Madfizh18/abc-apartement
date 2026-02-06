<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Status Pengaduan</title>
  @vite(['resources/css/app.css','resources/js/app.js'])
</head>
<body class="bg-slate-50 min-h-screen p-6">
  <div class="max-w-3xl mx-auto bg-white border rounded-2xl p-6">
    <h1 class="text-xl font-bold">Status Pengaduan</h1>

    @if(session('success'))
      <div class="mt-4 p-3 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm">
        {{ session('success') }}
      </div>
    @endif

    <div class="mt-5 grid md:grid-cols-2 gap-4">
      <div class="p-4 rounded-2xl border bg-slate-50">
        <div class="text-xs text-slate-500">ID Pengaduan</div>
        <div class="font-semibold text-slate-900">{{ $pengaduan->kode_pengaduan }}</div>
      </div>
      <div class="p-4 rounded-2xl border bg-slate-50">
        <div class="text-xs text-slate-500">Status</div>
        <div class="font-semibold text-slate-900">{{ $pengaduan->status }}</div>
      </div>
    </div>

    <div class="mt-5 p-4 rounded-2xl border">
      <div class="text-sm font-semibold text-slate-900">Detail</div>
      <div class="mt-2 text-sm text-slate-700">
        <div><b>Nama:</b> {{ $pengaduan->nama_penghuni }}</div>
        <div><b>No HP:</b> {{ $pengaduan->no_hp }}</div>
        <div><b>Lokasi:</b> Tower {{ $pengaduan->tower }} • Lantai {{ $pengaduan->lantai }} @if($pengaduan->unit) • Unit {{ $pengaduan->unit }} @endif</div>
        <div><b>Lokasi Keluhan:</b> {{ $pengaduan->lokasi_keluhan }}</div>
        <div class="mt-2"><b>Deskripsi:</b><br/>{{ $pengaduan->deskripsi_keluhan }}</div>
      </div>
    </div>

    @if($pengaduan->lampiran)
      <div class="mt-5">
        <div class="text-sm font-semibold text-slate-900">Lampiran</div>
        <div class="mt-2 grid grid-cols-2 md:grid-cols-4 gap-3">
          @foreach($pengaduan->lampiran as $path)
            <a href="{{ asset('storage/'.$path) }}" target="_blank" class="block">
              <img src="{{ asset('storage/'.$path) }}" class="w-full h-28 object-cover rounded-xl border" />
            </a>
          @endforeach
        </div>
      </div>
    @endif

    <div class="mt-6 flex gap-3 flex-wrap">
      <a href="{{ route('public.status.form') }}" class="px-5 py-3 rounded-xl bg-white border font-semibold">Cek Status Lain</a>
      <a href="{{ route('public.beranda') }}" class="px-5 py-3 rounded-xl bg-slate-900 text-white font-semibold">Kembali</a>
    </div>
  </div>
</body>
</html>
