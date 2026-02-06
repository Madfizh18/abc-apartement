@extends('layouts.admin')
@section('title', 'ABC Apartement • Dashboard Admin')
@section('top_subtitle', 'Admin Console')

@section('content_admin')
  <div class="card rounded-3xl p-6 sm:p-7">
    <div class="flex items-start justify-between gap-4 flex-wrap">
      <div>
        <h1 class="text-2xl font-semibold text-slate-900">Dashboard</h1>
        <p class="mt-1 text-slate-600">Ringkasan pengaduan dan aktivitas terbaru.</p>
      </div>
      <div class="flex items-center gap-2">
        <a href="{{ route('admin.dashboard.exportPdf', ['days' => 7]) }}"
   class="px-4 py-2.5 rounded-xl bg-white border border-slate-200 hover:bg-slate-50 text-slate-900 text-sm font-semibold">
  Export PDF
</a>

        <a href="{{ route('admin.dashboard', request()->query()) }}"
           class="px-4 py-2.5 rounded-xl bg-sky-600 hover:bg-sky-700 text-white text-sm font-semibold">
          Refresh
        </a>
      </div>
    </div>

    <div class="mt-6 grid sm:grid-cols-2 lg:grid-cols-4 gap-4">
      <div class="rounded-3xl border border-slate-200 bg-white p-4">
        <div class="text-xs text-slate-500">Total</div>
        <div class="mt-1 text-2xl font-semibold text-slate-900">{{ $total ?? 0 }}</div>
        <div class="mt-2 text-xs text-slate-500">Semua pengaduan masuk</div>
      </div>
      <div class="rounded-3xl border border-slate-200 bg-white p-4">
        <div class="text-xs text-slate-500">Belum Diproses</div>
        <div class="mt-1 text-2xl font-semibold text-slate-900">{{ $belum ?? 0 }}</div>
        <div class="mt-2 text-xs text-slate-500">Butuh tindak lanjut</div>
      </div>
      <div class="rounded-3xl border border-slate-200 bg-white p-4">
        <div class="text-xs text-slate-500">Diproses</div>
        <div class="mt-1 text-2xl font-semibold text-slate-900">{{ $diproses ?? 0 }}</div>
        <div class="mt-2 text-xs text-slate-500">Sedang ditangani</div>
      </div>
      <div class="rounded-3xl border border-slate-200 bg-white p-4">
        <div class="text-xs text-slate-500">Selesai</div>
        <div class="mt-1 text-2xl font-semibold text-slate-900">{{ $selesai ?? 0 }}</div>
        <div class="mt-2 text-xs text-slate-500">Sudah terselesaikan</div>
      </div>
    </div>

    <div class="mt-6 grid lg:grid-cols-12 gap-4">
      {{-- CHART --}}
      <div class="lg:col-span-7 rounded-3xl border border-slate-200 bg-slate-50 p-5">
        <div class="flex items-center justify-between gap-3 flex-wrap">
          <div class="text-sm font-semibold text-slate-900">Tren Pengaduan</div>

          {{-- ✅ TOGGLE 7 / 30 HARI --}}
          @php $r = (int)($range ?? 7); @endphp
          <div class="inline-flex items-center gap-2">
            <a href="{{ route('admin.dashboard', array_merge(request()->query(), ['range'=>7])) }}"
               class="px-3 py-1.5 rounded-full text-xs font-semibold border
                 {{ $r === 7 ? 'bg-sky-50 border-sky-100 text-sky-700' : 'bg-white border-slate-200 text-slate-600 hover:bg-slate-50' }}">
              7 hari
            </a>
            <a href="{{ route('admin.dashboard', array_merge(request()->query(), ['range'=>30])) }}"
               class="px-3 py-1.5 rounded-full text-xs font-semibold border
                 {{ $r === 30 ? 'bg-sky-50 border-sky-100 text-sky-700' : 'bg-white border-slate-200 text-slate-600 hover:bg-slate-50' }}">
              30 hari
            </a>
          </div>
        </div>

        <div class="mt-4 rounded-2xl bg-white border border-slate-200 p-4 sm:p-5">
          <div class="h-[320px]">
            <canvas id="trendChart" class="w-full h-full"></canvas>
          </div>
        </div>
      </div>

      {{-- ACTIVITY --}}
      <div class="lg:col-span-5 rounded-3xl border border-slate-200 bg-white p-5">
        <div class="text-sm font-semibold text-slate-900">Aktivitas terbaru</div>

        <div class="mt-3 space-y-2 text-sm">
          @forelse(($terbaru ?? []) as $p)
            @php
              $chip = $p->status === 'Belum Diproses' ? 'status-blue' : ($p->status === 'Diproses' ? 'status-amber' : 'status-green');
              $chipTxt = $p->status === 'Belum Diproses' ? 'New' : ($p->status === 'Diproses' ? 'On' : 'Done');
            @endphp
            <div class="flex items-start gap-3 p-3 rounded-2xl bg-slate-50 border border-slate-200">
              <span class="mt-0.5 text-xs px-2 py-1 rounded-full {{ $chip }}">{{ $chipTxt }}</span>
              <div>
                <div class="font-semibold text-slate-900">{{ $p->kode_pengaduan }}</div>
                <div class="text-slate-600 text-xs">Tower {{ $p->tower }} • Lantai {{ $p->lantai }} • {{ $p->created_at->diffForHumans() }}</div>
              </div>
            </div>
          @empty
            <div class="text-sm text-slate-500">Belum ada aktivitas.</div>
          @endforelse
        </div>
      </div>
    </div>
  </div>
@endsection

@push('scripts')
  {{-- Chart.js CDN --}}
  <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>

  <script>
    // NO "$"
    const labels = @json($labels ?? []);
    const series = @json($series ?? []);

    const el = document.getElementById('trendChart');
    if (el) {
      const ctx = el.getContext('2d');

      // destroy previous if hot reload / livewire
      if (window.__trendChart) window.__trendChart.destroy();

      window.__trendChart = new Chart(ctx, {
        type: 'line',
        data: {
          labels,
          datasets: [{
            label: 'Pengaduan',
            data: series,
            tension: 0.35,
            fill: true,                 // ✅ area chart
            pointRadius: 3,
            pointHoverRadius: 5,
            borderWidth: 2,
          }]
        },
        options: {
          responsive: true,
          maintainAspectRatio: false,
          plugins: {
            legend: { display: false },
            tooltip: { intersect: false, mode: 'index' },
          },
          scales: {
            x: {
              grid: { display: false },
              ticks: { maxRotation: 0 }
            },
            y: {
              beginAtZero: true,
              ticks: { precision: 0 },
              grid: { drawBorder: false }
            }
          }
        }
      });
    }
  </script>
@endpush
