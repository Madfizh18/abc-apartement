<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pengaduan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;


class PengaduanAdminController extends Controller
{
// ...


public function dashboard(\Illuminate\Http\Request $request)
{
    $total   = \App\Models\Pengaduan::count();
    $belum   = \App\Models\Pengaduan::where('status', 'Belum Diproses')->count();
    $diproses= \App\Models\Pengaduan::where('status', 'Diproses')->count();
    $selesai = \App\Models\Pengaduan::where('status', 'Selesai')->count();

    $terbaru = \App\Models\Pengaduan::latest()->take(5)->get();

    // ✅ range 7 / 30 hari
    $range = (int) $request->query('range', 7);
    if (!in_array($range, [7, 30], true)) $range = 7;

    // ✅ data per hari (created_at)
    $start = now()->startOfDay()->subDays($range - 1);
    $rows = \App\Models\Pengaduan::selectRaw("DATE(created_at) as d, COUNT(*) as c")
        ->where('created_at', '>=', $start)
        ->groupBy('d')
        ->orderBy('d')
        ->pluck('c', 'd'); // [ '2026-02-06' => 3, ... ]

    $labels = [];
    $series = [];

    for ($i = 0; $i < $range; $i++) {
        $date = $start->copy()->addDays($i)->toDateString(); // Y-m-d
        $labels[] = \Illuminate\Support\Carbon::parse($date)->format('d M'); // tampil: 06 Feb
        $series[] = (int) ($rows[$date] ?? 0);
    }

    return view('admin.pengaduan.dashboard', compact(
        'total','belum','diproses','selesai','terbaru',
        'range','labels','series'
    ));
}

    public function index(Request $request)
    {
        // Validasi ringan utk filter (biar date ga ngaco)
        $request->validate([
            'q'      => ['nullable', 'string', 'max:100'],
            'status' => ['nullable', 'in:Belum Diproses,Diproses,Selesai'],
            'dari'   => ['nullable', 'date'],
            'sampai' => ['nullable', 'date'],
        ]);

        $query = Pengaduan::query();

        if ($request->filled('q')) {
            $q = trim($request->q);
            $query->where(function ($w) use ($q) {
                $w->where('kode_pengaduan', 'like', "%{$q}%")
                  ->orWhere('nama_penghuni', 'like', "%{$q}%")
                  ->orWhere('tower', 'like', "%{$q}%")
                  ->orWhere('lokasi_keluhan', 'like', "%{$q}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('dari')) {
            $query->whereDate('created_at', '>=', $request->dari);
        }

        if ($request->filled('sampai')) {
            $query->whereDate('created_at', '<=', $request->sampai);
        }

        $pengaduan = $query->latest()->paginate(10)->withQueryString();

        return view('admin.pengaduan.index', compact('pengaduan'));
    }

    public function show(int $id)
    {
        // IMPORTANT: pakai PK yang benar
        // Kalau PK kamu id_pengaduan, gunakan:
        $pengaduan = Pengaduan::where('id_pengaduan', $id)->firstOrFail();

        return view('admin.pengaduan.show', compact('pengaduan'));
    }

    public function updateStatus(Request $request, int $id)
    {
        $data = $request->validate([
            'status' => ['required', 'in:Belum Diproses,Diproses,Selesai'],
        ]);

        $pengaduan = Pengaduan::where('id_pengaduan', $id)->firstOrFail();
        $pengaduan->status   = $data['status'];
        $pengaduan->id_admin = auth()->id(); // audit siapa yang update
        $pengaduan->save();

        return back()->with('success', 'Status berhasil diperbarui.');
    }

    public function destroy(int $id)
    {
        $pengaduan = Pengaduan::where('id_pengaduan', $id)->firstOrFail();

        $this->deleteLampiranIfAny($pengaduan);

        $pengaduan->delete();

        return redirect()
            ->route('admin.pengaduan.index')
            ->with('success', 'Pengaduan berhasil dihapus.');
    }

    public function bulkDestroy(Request $request)
    {
        $ids = $request->input('ids', []);

        if (!is_array($ids) || count($ids) === 0) {
            return back()->with('error', 'Tidak ada data dipilih.');
        }

        // Optional: validasi semua ids numeric
        foreach ($ids as $id) {
            if (!is_numeric($id)) {
                return back()->with('error', 'Format ID tidak valid.');
            }
        }

        $rows = Pengaduan::whereIn('id_pengaduan', $ids)->get();

        foreach ($rows as $p) {
            $this->deleteLampiranIfAny($p);
            $p->delete();
        }

        return back()->with('success', 'Data terpilih berhasil dihapus.');
    }


public function exportCsv(Request $request): StreamedResponse
{
    // Reuse logic filter yang sama seperti index
    $query = Pengaduan::query();

    if ($request->filled('q')) {
        $q = $request->q;
        $query->where(function ($w) use ($q) {
            $w->where('kode_pengaduan', 'like', "%{$q}%")
              ->orWhere('nama_penghuni', 'like', "%{$q}%")
              ->orWhere('tower', 'like', "%{$q}%")
              ->orWhere('lokasi_keluhan', 'like', "%{$q}%");
        });
    }

    if ($request->filled('status')) {
        $query->where('status', $request->status);
    }

    if ($request->filled('dari')) {
        $query->whereDate('created_at', '>=', $request->dari);
    }

    if ($request->filled('sampai')) {
        $query->whereDate('created_at', '<=', $request->sampai);
    }

    $filename = 'pengaduan_' . now()->format('Ymd_His') . '.csv';

    return response()->streamDownload(function () use ($query) {
        $out = fopen('php://output', 'w');

        // Biar Excel Indonesia aman baca UTF-8
        fwrite($out, "\xEF\xBB\xBF");

        // Header CSV
        fputcsv($out, [
            'Kode', 'Nama Penghuni', 'No HP',
            'Tower', 'Lantai', 'Unit',
            'Lokasi Keluhan', 'Deskripsi', 'Status',
            'Dibuat', 'Update Terakhir'
        ]);

        // Ambil data (pakai cursor biar hemat memori)
        foreach ($query->latest()->cursor() as $p) {
            fputcsv($out, [
                $p->kode_pengaduan,
                $p->nama_penghuni,
                $p->no_hp,
                $p->tower,
                $p->lantai,
                $p->unit,
                $p->lokasi_keluhan,
                $p->deskripsi_keluhan,
                $p->status,
                optional($p->created_at)->format('Y-m-d H:i:s'),
                optional($p->updated_at)->format('Y-m-d H:i:s'),
            ]);
        }

        fclose($out);
    }, $filename, [
        'Content-Type' => 'text/csv; charset=UTF-8',
    ]);
}



public function exportDashboardPdf(Request $request)
{
    // angka ringkasan
    $total    = Pengaduan::count();
    $belum    = Pengaduan::where('status', 'Belum Diproses')->count();
    $diproses = Pengaduan::where('status', 'Diproses')->count();
    $selesai  = Pengaduan::where('status', 'Selesai')->count();

    // aktivitas terbaru (ambil lebih banyak biar PDF enak)
    $terbaru = Pengaduan::latest()->take(20)->get();

    // tren (7 atau 30 hari)
    $days = (int) $request->get('days', 7);
    $days = in_array($days, [7,30]) ? $days : 7;

    $start = Carbon::today()->subDays($days - 1);

    $rows = Pengaduan::query()
        ->selectRaw('DATE(created_at) as tanggal, COUNT(*) as total')
        ->whereDate('created_at', '>=', $start)
        ->groupBy('tanggal')
        ->orderBy('tanggal')
        ->get();

    // normalize biar tanggal yang ga ada tetap muncul 0
    $trend = [];
    for ($i=0; $i<$days; $i++) {
        $d = (clone $start)->addDays($i)->toDateString();
        $trend[$d] = 0;
    }
    foreach ($rows as $r) {
        $trend[$r->tanggal] = (int) $r->total;
    }

    $pdf = Pdf::loadView('admin.dashboard-pdf', [
        'days' => $days,
        'total' => $total,
        'belum' => $belum,
        'diproses' => $diproses,
        'selesai' => $selesai,
        'terbaru' => $terbaru,
        'trend' => $trend,
        'generatedAt' => now(),
    ])->setPaper('a4', 'portrait');

    return $pdf->download("dashboard-abc-apartement-{$days}hari.pdf");
}




    /**
     * Support lampiran bisa string path, atau array of path (JSON cast).
     */
    private function deleteLampiranIfAny(Pengaduan $pengaduan): void
    {
        $lampiran = $pengaduan->lampiran ?? null;

        // kalau disimpan sebagai string
        if (is_string($lampiran) && $lampiran !== '') {
            Storage::disk('public')->delete($lampiran);
            return;
        }

        // kalau disimpan sebagai array
        if (is_array($lampiran)) {
            foreach ($lampiran as $path) {
                if (is_string($path) && $path !== '') {
                    Storage::disk('public')->delete($path);
                }
            }
        }
    }
}
