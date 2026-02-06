<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pengaduan extends Model
{
    protected $table = 'pengaduan';
    protected $primaryKey = 'id_pengaduan';

    protected $fillable = [
        'kode_pengaduan',
        'nama_penghuni',
        'no_hp',
        'tower',
        'lantai',
        'unit',
        'lokasi_keluhan',
        'deskripsi_keluhan',
        'status',
        'lampiran',
        'id_admin',
    ];

    protected $casts = [
        'lampiran' => 'array',
    ];

    public function admin()
    {
        return $this->belongsTo(User::class, 'id_admin');
    }
}
