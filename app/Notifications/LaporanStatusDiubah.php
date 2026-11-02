<?php

namespace App\Notifications;

use App\Models\Laporan;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class LaporanStatusDiubah extends Notification
{
    use Queueable;

    public function __construct(public Laporan $laporan) {}

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Pembaruan pengaduan '.$this->laporan->ticket_number)
            ->greeting('Halo, '.$notifiable->name)
            ->line('Status pengaduan "'.$this->laporan->judul.'" berubah menjadi '.(Laporan::STATUSES[$this->laporan->status] ?? $this->laporan->status).'.')
            ->action('Lihat perkembangan', route('laporan.show', $this->laporan->ticket_number))
            ->line('Nomor tiket: '.$this->laporan->ticket_number);
    }
}
