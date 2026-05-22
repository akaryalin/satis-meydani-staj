<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class ListingSoldNotification extends Notification
{
    use Queueable;

    public \App\Models\Listing $listing;

    // Bildirime hangi ilanın satıldığı bilgisini gönderiyoruz
    public function __construct(\App\Models\Listing $listing)
    {
        $listing->loadMissing('user'); // Satıcının ismini çekebilmek için
        $this->listing = $listing;
    }

    // Bildirimi nereye kaydedeceğiz? Veritabanına (database)
    public function via($notifiable)
    {
        return ['database'];
    }

    // Veritabanına kaydedilecek mesajın tam içeriği ve simgesi
    public function toArray($notifiable)
    {
        return [
            'icon' => '📦',
            'type' => 'sold',
            'title' => 'Bir İlan Satıldı!',
            'message' => 'Favorilerinizdeki "' . $this->listing->title . '" ilanı satıldı ve yayından kaldırıldı.',
            'url' => url('/'), // Tıklayınca ana sayfaya veya benzer ilanlara gitsin
        ];
    }
}