<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class SystemAnnouncement extends Notification
{
    use Queueable;

    public $title;
    public $message;
    public $icon;

    public function __construct($title, $message, $icon = '📢')
    {
        $this->title = $title;
        $this->message = $message;
        $this->icon = $icon;
    }

    public function via($notifiable)
    {
        return ['database']; // Sadece veritabanına kaydet
    }

    public function toArray($notifiable)
    {
        return [
            'title' => $this->title,
            'message' => $this->message,
            'icon' => $this->icon,
        ];
    }
}