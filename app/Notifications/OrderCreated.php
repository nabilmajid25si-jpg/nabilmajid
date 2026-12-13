<?php

namespace App\Notifications;

use App\Models\Order;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class OrderCreated extends Notification
{
    use Queueable;

    public function __construct(public Order $order)
    {
    }

    /**
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    /**
     * Email kondisi custom: konfirmasi saat Order baru dibuat.
     */
    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Order Baru Dibuat: ' . $this->order->order_number)
            ->greeting('Halo, ' . $notifiable->name . '!')
            ->line('Order baru berhasil dibuat dengan rincian berikut:')
            ->line('No. Order: ' . $this->order->order_number)
            ->line('Pelanggan: ' . $this->order->customer_name)
            ->line('Tanggal: ' . $this->order->order_date)
            ->line('Total: Rp ' . number_format((float) $this->order->total_amount, 0, ',', '.'))
            ->line('Status: ' . $this->order->status)
            ->action('Lihat Daftar Order', route('order.index'))
            ->salutation('Salam, Sistem Management');
    }
}
