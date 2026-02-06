<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <title>Dashboard PDF</title>
  <style>
    body { font-family: DejaVu Sans, sans-serif; font-size: 12px; color:#111; }
    .muted { color:#666; }
    .h1 { font-size: 18px; font-weight: 700; margin: 0 0 6px; }
    .row { width:100%; }
    .cards { margin: 12px 0 14px; }
    .card {
      display:inline-block; width: 23%; vertical-align: top;
      border:1px solid #ddd; border-radius: 8px; padding:10px; margin-right: 1%;
    }
    .card:last-child { margin-right: 0; }
    .label { font-size: 11px; color:#666; }
    .value { font-size: 20px; font-weight: 700; margin-top: 4px; }
    table { width:100%; border-collapse: collapse; margin-top: 10px; }
    th, td { border: 1px solid #ddd; padding: 8px; text-align: left; vertical-align: top; }
    th { background: #f3f4f6; }
    .small { font-size: 10px; }
  </style>
</head>
<body>
  <div class="h1">ABC Apartement — Dashboard</div>
  <div class="muted small">Generated: {{ $generatedAt->format('d M Y H:i') }} • Trend: {{ $days }} hari</div>

  <div class="cards">
    <div class="card">
      <div class="label">Total</div>
      <div class="value">{{ $total }}</div>
      <div class="muted small">Semua pengaduan masuk</div>
    </div>
    <div class="card">
      <div class="label">Belum Diproses</div>
      <div class="value">{{ $belum }}</div>
      <div class="muted small">Butuh tindak lanjut</div>
    </div>
    <div class="card">
      <div class="label">Diproses</div>
      <div class="value">{{ $diproses }}</div>
      <div class="muted small">Sedang ditangani</div>
    </div>
    <div class="card">
      <div class="label">Selesai</div>
      <div class="value">{{ $selesai }}</div>
      <div class="muted small">Sudah terselesaikan</div>
    </div>
  </div>

  <div style="margin-top:10px; font-weight:700;">Tren Pengaduan ({{ $days }} hari)</div>
  <table>
    <thead>
      <tr>
        <th style="width:35%;">Tanggal</th>
        <th>Total</th>
      </tr>
    </thead>
    <tbody>
      @foreach($trend as $tgl => $cnt)
        <tr>
          <td>{{ \Carbon\Carbon::parse($tgl)->format('d M Y') }}</td>
          <td>{{ $cnt }}</td>
        </tr>
      @endforeach
    </tbody>
  </table>

  <div style="margin-top:14px; font-weight:700;">Aktivitas Terbaru</div>
  <table>
    <thead>
      <tr>
        <th style="width:18%;">ID</th>
        <th style="width:20%;">Penghuni</th>
        <th style="width:22%;">Lokasi</th>
        <th style="width:16%;">Status</th>
        <th style="width:24%;">Waktu</th>
      </tr>
    </thead>
    <tbody>
      @forelse($terbaru as $p)
        <tr>
          <td><b>{{ $p->kode_pengaduan }}</b></td>
          <td>{{ $p->nama_penghuni }}<br><span class="muted small">{{ $p->no_hp }}</span></td>
          <td>Tower {{ $p->tower }} • Lantai {{ $p->lantai }}<br><span class="muted small">{{ $p->lokasi_keluhan }}</span></td>
          <td>{{ $p->status }}</td>
          <td>{{ $p->created_at?->format('d M Y H:i') }}</td>
        </tr>
      @empty
        <tr><td colspan="5" class="muted">Belum ada aktivitas.</td></tr>
      @endforelse
    </tbody>
  </table>
</body>
</html>
