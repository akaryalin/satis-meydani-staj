<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class QuestionNotification extends Notification
{
    use Queueable;

    public $message;
    public $url; // 🚀 YENİ: Bildirime tıklanınca gidilecek link

    public function __construct($message, $url = null)
    {
        $this->message = $message;
        $this->url = $url; // 🚀 Linki içeri alıyoruz
    }

    public function via($notifiable)
    {
        return ['database'];
    }

    public function toDatabase($notifiable)
    {
        return [
            'message' => $this->message,
            'url' => $this->url // 🚀 Veritabanına linki de kaydediyoruz
        ];
    }
}