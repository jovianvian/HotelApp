<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use App\Models\Reservasi;

class PaymentVerifiedNotification extends Notification
{
    use Queueable;

    public $reservasi;

    /**
     * Create a new notification instance.
     */
    public function __construct(Reservasi $reservasi)
    {
        $this->reservasi = $reservasi;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['database']; // Use database for now, add 'mail' later if needed
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            'title' => 'Pembayaran Diterima',
            'message' => 'Pembayaran untuk booking #' . $this->reservasi->kode_booking . ' telah diverifikasi.',
            'reservasi_id' => $this->reservasi->id,
            'kode_booking' => $this->reservasi->kode_booking,
            'type' => 'payment_verified',
            'link' => route('reservasi.show', $this->reservasi->id)
        ];
    }
}
