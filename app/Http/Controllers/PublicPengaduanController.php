<?php

namespace App\Http\Controllers;

use App\Models\Pengaduan;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

use App\Models\User;
use App\Notifications\PengaduanBaruNotification;
use Illuminate\Support\Facades\Notification;

class PublicPengaduanController extends Controller
{
    public function beranda()
    {
        return view('public.beranda');
    }

    public function buat()
    {
        return view('public.buat');
    }

    public function simpan(Request $request)
    {
        $data = $request->validate([
            'nama_penghuni'      => ['required','string','min:3','max:100'],
            'no_hp'              => ['required','regex:/^(08\d{8,13}|\+62\d{8,13})$/'],
            'tower'              => ['required','in:Anggrek,Mawar,Melati'],
            'lantai'             => ['required','integer','min:1','max:60'],
            'unit'               => ['nullable','string','max:10'],
            'lokasi_keluhan'     => ['required','string','min:3','max:255'],
            'deskripsi_keluhan'  => ['required','string','min:5','max:2000'],
            'lampiran.*'         => ['nullable','file','mimes:jpg,jpeg,png,webp','max:4096'],
        ]);

        // Generate kode: ADU-2026-000123 (random 6 digit)
        $tahun = Carbon::now()->format('Y');

        do {
            $rand = str_pad((string) random_int(1, 999999), 6, '0', STR_PAD_LEFT);
            $kode = "ADU-{$tahun}-{$rand}";
        } while (Pengaduan::where('kode_pengaduan', $kode)->exists());

        $paths = [];
        if ($request->hasFile('lampiran')) {
            foreach ($request->file('lampiran') as $file) {
                $paths[] = $file->store("pengaduan/{$kode}", 'public');
            }
        }

        $pengaduan = Pengaduan::create([
            'kode_pengaduan'     => $kode,
            'nama_penghuni'      => $data['nama_penghuni'],
            'no_hp'              => $data['no_hp'],
            'tower'              => $data['tower'],
            'lantai'             => $data['lantai'],
            'unit'               => $data['unit'] ?? null,
            'lokasi_keluhan'     => $data['lokasi_keluhan'],
            'deskripsi_keluhan'  => $data['deskripsi_keluhan'],
            'status'             => 'Belum Diproses',
            'lampiran'           => $paths ?: null,
        ]);

        /**
         * ✅ NOTIFIKASI (WAJIB sebelum return)
         * sementara kirim ke semua user dulu (nanti kalau ada role admin, tinggal filter)
         */
        $admins = User::query()->get();
        Notification::send($admins, new PengaduanBaruNotification($pengaduan));

        return redirect()
            ->route('public.status.detail', $pengaduan->kode_pengaduan)
            ->with('success', "Pengaduan terkirim. Simpan ID: {$pengaduan->kode_pengaduan}");
    }

    public function cekStatusForm()
    {
        return view('public.cek-status');
    }


    
   public function cekStatus(Request $request)
{
    $data = $request->validate([
        'kode_pengaduan' => ['required','string'],
        'no_hp'          => ['required','string'],
    ], [
        'kode_pengaduan.required' => 'ID Pengaduan wajib diisi.',
        'no_hp.required'          => 'No. HP wajib diisi.',
    ]);

    $pengaduan = Pengaduan::where('kode_pengaduan', $data['kode_pengaduan'])
        ->where('no_hp', $data['no_hp'])
        ->first();

    // render halaman yang sama + kirim hasil
    return view('public.cek-status', [
        'pengaduan' => $pengaduan,
        'input'     => $data,
    ])->with($pengaduan ? [] : ['error' => 'Data tidak ditemukan. Pastikan ID & No. HP benar.']);
}


    public function statusDetail(string $kode)
    {
        $pengaduan = Pengaduan::where('kode_pengaduan', $kode)->firstOrFail();
        return view('public.status-detail', compact('pengaduan'));
    }
}
