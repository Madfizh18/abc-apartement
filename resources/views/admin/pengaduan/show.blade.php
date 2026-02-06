<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Detail Pengaduan • Admin</title>
  @vite(['resources/css/app.css','resources/js/app.js'])
</head>
<body class="bg-slate-50 min-h-screen p-6">
  <div class="max-w-5xl mx-auto">
    <div class="flex items-start justify-between gap-4">
      <div>
        <h1 class="text-3xl font-bold text-slate-900">Detail Pengaduan</h1>
        <p class="text-slate-600 mt-1">{{ $pengaduan->kode_pengaduan }} • {{ $pengaduan->created_at->format('d M Y H:i') }}</p>
      </div>
      <div class="flex gap-2">
        <a href="{{ route('admin.pengaduan.index') }}" class="px-4 py-2 rounded-xl bg-white border font-semibold">Kembali</a>
      </div>
    </div>

    @if(session('success'))
      <div class="mt-5 rounded-xl border border-emerald-200 bg-emerald-50 p-4 text-emerald-800">
        {{ session('success') }}
      </div>
    @endif

    <div class="mt-6 grid md:grid-cols-3 gap-4">
      <div class="md:col-span-2 bg-white border rounded-2xl p-6">
        <div class="grid md:grid-cols-2 gap-4 text-sm">
          <div>
            <div class="text-slate-500">Nama</div>
            <div class="font-semibold">{{ $pengaduan->nama_penghuni }}</div>
          </div>
          <div>
            <div class="text-slate-500">No. HP</div>
            <div class="font-semibold">{{ $pengaduan->no_hp }}</div>
          </div>
          <div>
            <div class="text-slate-500">Lokasi Unit</div>
            <div class="font-semibold">Tower {{ $pengaduan->tower }} • Lantai {{ $pengaduan->lantai }} @if($pengaduan->unit) • Unit {{ $pengaduan->unit }} @endif</div>
          </div>
          <div>
            <div class="text-slate-500">Lokasi Keluhan</div>
            <div class="font-semibold">{{ $pengaduan->lokasi_keluhan }}</div>
          </div>
        </div>

        <div class="mt-4">
          <div class="text-slate-500 text-sm">Deskripsi</div>
          <div class="mt-1 text-slate-900">{{ $pengaduan->deskripsi_keluhan }}</div>
        </div>

        @if($pengaduan->lampiran)
          <div class="mt-6">
            <div class="text-sm font-bold">Lampiran</div>
            <div class="mt-3 grid grid-cols-2 md:grid-cols-4 gap-3">
              @foreach($pengaduan->lampiran as $path)
                <a href="{{ asset('storage/'.$path) }}" target="_blank" class="block">
                  <img src="{{ asset('storage/'.$path) }}" class="w-full h-28 object-cover rounded-xl border" />
                </a>
              @endforeach
            </div>
          </div>
        @endif
      </div>

      <div class="bg-white border rounded-2xl p-6">
        <div class="text-sm text-slate-500">Status saat ini</div>
        <div class="text-lg font-bold mt-1">{{ $pengaduan->status }}</div>

        <form class="mt-4 space-y-3" method="POST" action="{{ route('admin.pengaduan.status', $pengaduan->id_pengaduan) }}">
          @csrf
          @method('PATCH')

          <label class="text-sm font-semibold">Ubah status</label>
          <select name="status" class="w-full rounded-xl border p-3">
            @foreach(['Belum Diproses','Diproses','Selesai'] as $st)
              <option value="{{ $st }}" @selected($pengaduan->status===$st)>{{ $st }}</option>
            @endforeach
          </select>

          <button class="w-full px-4 py-3 rounded-xl bg-sky-600 text-white font-semibold">Simpan</button>
        </form>

        <form class="mt-4" method="POST" action="{{ route('admin.pengaduan.destroy', $pengaduan->id_pengaduan) }}" onsubmit="return confirm('Hapus pengaduan ini?')">
          @csrf
          @method('DELETE')
          <button class="w-full px-4 py-3 rounded-xl bg-rose-600 text-white font-semibold">Delete Pengaduan</button>
        </form>
      </div>
    </div>
  </div>
</body>
</html>
