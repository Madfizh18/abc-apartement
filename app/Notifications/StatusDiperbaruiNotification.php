<?php

namespace App\Notifications;

use App\Models\Pengaduan;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class StatusDiperbaruiNotification extends Notification
{
    use Queueable;

    public function __construct(public Pengaduan $pengaduan, public string $statusLama) {}

    public function via($notifiable): array
    {
        return ['database'];
    }

    public function toDatabase($notifiable): array
    {
        return [
            'type' => 'status_update',
            'title' => 'Status diperbarui',
            'kode' => $this->pengaduan->kode_pengaduan,
            'from' => $this->statusLama,
            'to' => $this->pengaduan->status,
            'id_pengaduan' => $this->pengaduan->id_pengaduan,
            'url' => route('admin.pengaduan.show', $this->pengaduan->id_pengaduan),
        ];
    }
}
