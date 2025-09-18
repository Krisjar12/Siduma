<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;
use App\Models\Laporan;

class LaporanTerkirim extends Notification
{
    use Queueable;

    protected $laporan;

    public function __construct(Laporan $laporan)
    {
        $this->laporan = $laporan;
    }

    public function via($notifiable)
    {
        return ['mail'];
    }

    public function toMail($notifiable)
    {
        return (new MailMessage)
            ->subject('Laporan Anda Berhasil Dikirim - SIDUMA')
            ->greeting('Halo ' . ($this->laporan->nama ?? 'Pengguna Anonim'))
            ->line('Terima kasih telah mengirimkan laporan ke SIDUMA.')
            ->line('Kode laporan Anda adalah: **' . $this->laporan->kd_laporan . '**')
            ->line('Judul: ' . $this->laporan->judul_laporan)
            ->line('Kami akan segera memproses laporan Anda.')
            ->action('Lihat Status Laporan', url('/laporan/' . $this->laporan->kd_laporan))
            ->line('Terima kasih.');
    }
}
