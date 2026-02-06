@extends('layouts.admin')
@section('title', 'ABC Apartement • Daftar Pengaduan')
@section('top_subtitle', 'Admin Console')

@section('content_admin')
  <div class="card rounded-3xl p-6 sm:p-7">
    <div class="flex items-start justify-between gap-4 flex-wrap">
      <div>
        <h1 class="text-2xl font-semibold text-slate-900">Daftar Pengaduan</h1>
        <p class="mt-1 text-slate-600">Filter berdasarkan status, tanggal, atau kata kunci.</p>
      </div>
      <div class="flex items-center gap-2">
        
          <a href="{{ route('admin.pengaduan.export.csv', request()->query()) }}"
   class="px-4 py-2.5 rounded-xl bg-white border border-slate-200 hover:bg-slate-50 text-slate-900 text-sm font-semibold">
  Export CSV
</a>

        
        <a href="{{ route('admin.pengaduan.index') }}"
           class="px-4 py-2.5 rounded-xl bg-sky-600 hover:bg-sky-700 text-white text-sm font-semibold">
          Refresh
        </a>
      </div>
    </div>

    {{-- FILTER --}}
    <form method="GET" action="{{ route('admin.pengaduan.index') }}" class="mt-6 grid lg:grid-cols-12 gap-3">
      <div class="lg:col-span-5">
        <input name="q" value="{{ request('q') }}"
               class="w-full rounded-2xl border border-slate-200 px-4 py-3 outline-none focus:ring-2 focus:ring-sky-200"
               placeholder="Cari ID, nama, tower, lokasi..." />
      </div>

      <div class="lg:col-span-3">
        <select name="status" class="w-full rounded-2xl border border-slate-200 px-4 py-3 outline-none focus:ring-2 focus:ring-sky-200">
          <option value="">Semua status</option>
          @foreach(['Belum Diproses','Diproses','Selesai'] as $st)
            <option value="{{ $st }}" @selected(request('status')===$st)>{{ $st }}</option>
          @endforeach
        </select>
      </div>

      <div class="lg:col-span-4 grid grid-cols-2 gap-3">
        <input type="date" name="dari" value="{{ request('dari') }}"
               class="w-full rounded-2xl border border-slate-200 px-4 py-3 outline-none focus:ring-2 focus:ring-sky-200"/>
        <input type="date" name="sampai" value="{{ request('sampai') }}"
               class="w-full rounded-2xl border border-slate-200 px-4 py-3 outline-none focus:ring-2 focus:ring-sky-200"/>
      </div>

      <div class="lg:col-span-12 flex items-center justify-between gap-3 flex-wrap">
        <div class="text-xs text-slate-500">
          Tips: gunakan pencarian / filter untuk menemukan pengaduan lebih cepat.
        </div>
        <button type="submit"
          class="px-4 py-3 rounded-2xl bg-slate-900 text-white font-semibold hover:bg-slate-800">
          Terapkan Filter
        </button>
      </div>
    </form>

    {{-- TABLE --}}
    <div class="mt-6 overflow-hidden rounded-3xl border border-slate-200 bg-white">
      <div class="table-wrap">
        <table class="w-full min-w-[860px] text-left text-sm">
          <thead class="bg-slate-50 border-b border-slate-200">
            <tr class="text-slate-600">
              <th class="px-4 py-3 font-semibold">ID</th>
              <th class="px-4 py-3 font-semibold">Penghuni</th>
              <th class="px-4 py-3 font-semibold">Lokasi</th>
              <th class="px-4 py-3 font-semibold">Status</th>
              <th class="px-4 py-3 font-semibold">Waktu</th>
              <th class="px-4 py-3 font-semibold text-right">Aksi</th>
            </tr>
          </thead>

          <tbody class="divide-y divide-slate-100">
            @forelse($pengaduan as $p)
              @php
                $chip = $p->status === 'Belum Diproses'
                  ? 'status-blue'
                  : ($p->status === 'Diproses' ? 'status-amber' : 'status-green');
              @endphp

              <tr class="hover:bg-slate-50">
                <td class="px-4 py-3 font-semibold text-slate-900">
                  {{ $p->kode_pengaduan }}
                </td>

                <td class="px-4 py-3">
                  <div class="font-semibold text-slate-900">{{ $p->nama_penghuni }}</div>
                  <div class="text-xs text-slate-500">{{ $p->no_hp }}</div>
                </td>

                <td class="px-4 py-3 text-slate-700">
                  Tower {{ $p->tower }} • Lantai {{ $p->lantai }}
                  <div class="text-xs text-slate-500">{{ $p->lokasi_keluhan }}</div>
                </td>

                <td class="px-4 py-3">
                  <span class="inline-flex items-center text-xs px-3 py-1.5 rounded-full {{ $chip }} whitespace-nowrap">
                    {{ $p->status }}
                  </span>
                </td>

                <td class="px-4 py-3 text-slate-600">
                  {{ $p->created_at->diffForHumans() }}
                </td>

                <td class="px-4 py-3 text-right">
                  <div class="inline-flex items-center gap-2">
                    <a href="{{ route('admin.pengaduan.show', $p->id_pengaduan) }}"
                      class="px-3 py-2 rounded-xl bg-white border border-slate-200 hover:bg-slate-50 text-slate-900 text-xs font-semibold">
                      Detail
                    </a>

                    <form method="POST" action="{{ route('admin.pengaduan.destroy', $p->id_pengaduan) }}"
                          onsubmit="return confirm('Hapus pengaduan {{ $p->kode_pengaduan }}? Tindakan ini tidak bisa dibatalkan.')">
                      @csrf
                      @method('DELETE')
                      <button type="submit"
                        class="px-3 py-2 rounded-xl bg-rose-50 border border-rose-200 hover:bg-rose-100 text-rose-700 text-xs font-semibold">
                        Delete
                      </button>
                    </form>
                  </div>
                </td>
              </tr>

            @empty
              <tr>
                <td colspan="6" class="px-4 py-10 text-center text-slate-500">
                  Belum ada data.
                </td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>

    {{-- PAGINATION --}}
    <div class="mt-4 flex items-center justify-between text-sm text-slate-600 flex-wrap gap-3">
      <div>
        Menampilkan {{ $pengaduan->count() }} data (Hal. {{ $pengaduan->currentPage() }} / {{ $pengaduan->lastPage() }})
      </div>
      <div class="flex items-center gap-2">
        {{ $pengaduan->onEachSide(1)->links() }}
      </div>
    </div>
  </div>
@endsection
