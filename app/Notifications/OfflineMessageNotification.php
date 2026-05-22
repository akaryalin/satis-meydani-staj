<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class OfflineMessageNotification extends Notification implements ShouldQueue
{
    use Queueable;

    // Intelephense Hataları (P1132) Çözümü: 'string' tipi eklendi
    protected string $senderName;
    protected string $messageContent;

    // Parametrelere de 'string' tipi eklendi
    public function __construct(string $senderName, string $messageContent)
    {
        $this->senderName = $senderName;
        $this->messageContent = $messageContent;
    }

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
                    ->subject('Satış Meydanı: Yeni Bir Mesajınız Var!')
                    ->greeting('Merhaba ' . $notifiable->name . ',')
                    ->line('Siz çevrimdışıyken **' . $this->senderName . '** size bir mesaj gönderdi:')
                    ->line('"' . \Illuminate\Support\Str::limit($this->messageContent, 50) . '"')
                    ->action('Mesajı Cevapla', url('/mesajlar'))
                    ->line('Hızlı yanıt vermek, satış şansınızı artırır!');
    }
}