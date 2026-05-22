<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class PriceDropNotification extends Notification
{
    use Queueable;

    protected $listing;
    protected $oldPrice;
    protected $newPrice;

    public function __construct($listing, $oldPrice, $newPrice)
    {
        $this->listing = $listing;
        $this->oldPrice = $oldPrice;
        $this->newPrice = $newPrice;
    }

    public function via($notifiable)
    {
        return ['database'];
    }

    public function toDatabase($notifiable)
    {
        return [
            'listing_id' => $this->listing->id,
            'slug'       => $this->listing->slug,
            'title'      => 'Fiyat Düştü! 📉',
            'message'    => '"' . $this->listing->title . '" başlıklı favori ilanınızın fiyatı ' . number_format($this->oldPrice, 0, ',', '.') . ' TL\'den ' . number_format($this->newPrice, 0, ',', '.') . ' TL\'ye düştü!',
            'icon'       => '📉',
            'type'       => 'warning'
        ];
    }
}