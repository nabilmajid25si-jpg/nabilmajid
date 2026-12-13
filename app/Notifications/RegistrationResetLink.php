<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class RegistrationResetLink extends Notification
{
    use Queueable;

    public function __construct(public string $token)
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
     * Email setelah registrasi: berisi link untuk mengatur ulang password.
     */
    public function toMail(object $notifiable): MailMessage
    {
        $url = route('password.reset', [
            'token' => $this->token,
            'email' => $notifiable->email,
        ]);

        return (new MailMessage)
            ->subject('Registrasi Berhasil - Atur Password Anda')
            ->greeting('Halo, ' . $notifiable->name . '!')
            ->line('Akun Anda berhasil didaftarkan pada Sistem Management.')
            ->line('Klik tombol di bawah untuk mengatur ulang password akun Anda.')
            ->action('Reset Password', $url)
            ->line('Link ini berlaku selama 60 menit.')
            ->line('Jika Anda tidak merasa mendaftar, abaikan email ini.')
            ->salutation('Salam, Sistem Management');
    }
}
