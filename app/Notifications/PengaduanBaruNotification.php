<?php

namespace App\Notifications;

use App\Models\Pengaduan;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class PengaduanBaruNotification extends Notification
{
    use Queueable;

    public function __construct(public Pengaduan $pengaduan) {}

    public function via($notifiable): array
    {
        return ['database'];
    }

    public function toDatabase($notifiable): array
    {
        return [
            'type' => 'pengaduan_baru',
            'title' => 'Pengaduan baru masuk',
            'kode' => $this->pengaduan->kode_pengaduan,
            'id_pengaduan' => $this->pengaduan->id_pengaduan,
            'url' => route('admin.pengaduan.show', $this->pengaduan->id_pengaduan),
        ];
    }
}
